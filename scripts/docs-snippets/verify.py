#!/usr/bin/env python3
"""Ejecuta cada ejemplo de la documentación en los 7 SDKs y comprueba la petición.

Para cada ejemplo de `examples.yml` y cada lenguaje:
  1. genera el snippet (el mismo que ve el lector),
  2. lo envuelve en un programa real cambiando solo la URL base,
  3. lo ejecuta contra un servidor de prueba que responde según el contrato OpenAPI,
  4. compara la petición recibida (método, ruta, query, cuerpo y API key) con la esperada.

Requiere: Go, Node.js (npx), Python 3 y Docker (Java, .NET, Ruby y PHP corren en contenedores).

Uso:
    python3 scripts/docs-snippets/verify.py                 # los 7 lenguajes
    python3 scripts/docs-snippets/verify.py ts py           # solo algunos
Lenguajes: ts py go java cs rb php
"""
from __future__ import annotations

import datetime as dt
import json
import os
import pathlib
import re
import shutil
import subprocess
import sys
import tempfile
import threading
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import parse_qsl, urlsplit

sys.path.insert(0, str(pathlib.Path(__file__).parent))
import generate as gen  # noqa: E402

PORT = 4010
STUB = f"http://127.0.0.1:{PORT}"
API_KEY = "sup_test_verify"
ROOT = gen.ROOT
SDKS = gen.SDKS
UID = f"{os.getuid()}:{os.getgid()}"
CACHE = pathlib.Path(os.environ.get("SNIPPETS_CACHE", pathlib.Path(tempfile.gettempdir()) / "supay-snippets"))


# ------------------------------------------------------------ servidor de prueba
def fake(schema: dict, depth: int = 0):
    name = gen.ref_name(schema)
    if name:
        return fake(gen.SCHEMAS[name], depth)
    if "enum" in schema:
        return schema["enum"][0]
    t = schema.get("type")
    if t == "array":
        return [fake(schema["items"], depth + 1)] if depth < 4 else []
    if t == "object" or "properties" in schema:
        if "properties" not in schema:
            return {}
        req = schema.get("required", [])
        return {k: fake(v, depth + 1) for k, v in schema["properties"].items() if k in req or depth < 2}
    if t == "string":
        fmt = schema.get("format")
        return {"date-time": "2026-10-01T14:00:00Z", "date": "2026-10-01",
                "uuid": "00000000-0000-0000-0000-000000000001"}.get(fmt, "texto")
    if t == "integer":
        return 1
    if t == "number":
        return 1.5
    if t == "boolean":
        return True
    return None


ROUTES = []
for key, op in gen.OPS.items():
    rx = "^" + re.sub(r"{\w+}", "[^/]+", op["path"]) + "$"
    ROUTES.append((op["http"], re.compile(rx), op))

LOG: list[dict] = []
MARK = {"name": None}


class Handler(BaseHTTPRequestHandler):
    def log_message(self, *a):
        pass

    def _handle(self):
        url = urlsplit(self.path)
        length = int(self.headers.get("Content-Length") or 0)
        raw = self.rfile.read(length) if length else b""
        if url.path.startswith("/__mark/"):
            MARK["name"] = url.path.split("/")[-1]
            return self._send(200, b"{}")
        LOG.append({"mark": MARK["name"], "method": self.command, "path": url.path,
                    "query": dict(parse_qsl(url.query)), "body": raw.decode() or None,
                    "apiKey": self.headers.get(gen.API_KEY_HEADER)})
        if "NO_EXISTE" in url.path:
            return self._send(404, json.dumps({"error": {
                "code": "NOT_FOUND", "message": "La factura no existe.", "requestId": "req_prueba"}}).encode())
        for method, rx, op in ROUTES:
            if method == self.command and rx.match(url.path):
                q = dict(parse_qsl(url.query))
                if op["path"].endswith("/pdf") or op["path"].endswith("/xml"):
                    return self._send(200, b"%PDF-1.4 prueba", "application/octet-stream")
                data = fake(op["response_schema"])
                if op["paged"] and int(q.get("offset") or 0) > 0:
                    data["items"] = []
                return self._send(200, json.dumps(data).encode())
        self._send(404, b'{"code":"NOT_FOUND"}')

    def _send(self, code, body, ctype="application/json"):
        self.send_response(code)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    do_GET = do_POST = do_PUT = do_PATCH = do_DELETE = _handle


# ----------------------------------------------------------------- comparación
def norm(v):
    if isinstance(v, dict):
        return {k: norm(x) for k, x in v.items() if x is not None}
    if isinstance(v, list):
        return [norm(x) for x in v]
    if isinstance(v, bool):
        return v
    if isinstance(v, (int, float)):
        return float(v)
    if isinstance(v, str) and re.fullmatch(r"\d{4}-\d\d-\d\dT[\d:.]+(Z|[+-]\d\d:\d\d)", v):
        return dt.datetime.fromisoformat(v.replace("Z", "+00:00")).timestamp()
    return v


def check(name: str, ex: dict, entries: list[dict]) -> str | None:
    op = gen.OPS[ex["op"]]
    if not entries:
        return "no llegó ninguna petición"
    e = entries[0]
    path = op["path"]
    for p, v in (ex.get("path") or {}).items():
        path = path.replace("{" + p + "}", str(v))
    errs = []
    if e["method"] != op["http"]:
        errs.append(f"método {e['method']} != {op['http']}")
    if e["path"] != path:
        errs.append(f"ruta {e['path']} != {path}")
    if op["auth"] and e["apiKey"] != API_KEY:
        errs.append(f"API key {e['apiKey']!r}")
    want_q = {k: gen.num(v) if isinstance(v, (int, float)) else str(v) for k, v in (ex.get("query") or {}).items()}
    got_q = {k: v for k, v in e["query"].items() if not (k == "offset" and v == "0")}
    if got_q != want_q:
        errs.append(f"query {got_q} != {want_q}")
    if ex.get("body"):
        try:
            got = json.loads(e["body"] or "null")
        except json.JSONDecodeError:
            got = e["body"]
        if norm(got) != norm(ex["body"]):
            errs.append(f"cuerpo\n      recibido: {json.dumps(got, ensure_ascii=False)}\n"
                        f"      esperado: {json.dumps(ex['body'], ensure_ascii=False)}")
    return "; ".join(errs) or None


# ----------------------------------------------------------------- utilidades
def run(cmd, cwd=None, timeout=900, env=None, quiet=False):
    res = subprocess.run(cmd, cwd=cwd, capture_output=True, text=True, timeout=timeout,
                         env={**os.environ, **(env or {})})
    if res.returncode != 0 and not quiet:
        raise RuntimeError(f"$ {' '.join(map(str, cmd))}\n{res.stdout[-4000:]}\n{res.stderr[-4000:]}")
    return res


def docker(image, mounts, workdir, script, timeout=1800):
    cmd = ["docker", "run", "--rm", "--network", "host", "-u", UID, "-e", "HOME=/tmp",
           "-e", f"SUPAY_API_KEY={API_KEY}", "-w", workdir]
    for host, ctr in mounts:
        cmd += ["-v", f"{host}:{ctr}"]
    return run(cmd + [image, "sh", "-c", script], timeout=timeout)


def fresh(path: pathlib.Path) -> pathlib.Path:
    shutil.rmtree(path, ignore_errors=True)
    path.mkdir(parents=True)
    return path


def stale(cache: pathlib.Path, sdk: pathlib.Path) -> bool:
    """True si el SDK cambió desde que se preparó esta caché (y deja la nueva huella)."""
    import hashlib
    h = hashlib.sha256()
    for f in sorted(sdk.rglob("*")):
        if f.is_file() and not {"node_modules", "dist", "vendor", "build", "bin", "obj"} & set(f.parts):
            h.update(f"{f.relative_to(sdk)}:{f.stat().st_size}:{f.stat().st_mtime_ns}".encode())
    stamp = cache.parent / f".{cache.name}.stamp"
    if stamp.exists() and stamp.read_text() == h.hexdigest():
        return False
    stamp.parent.mkdir(parents=True, exist_ok=True)
    stamp.write_text(h.hexdigest())
    return True


def ident(name: str) -> str:
    return "ex_" + name.replace("-", "_")


def mark_lines(lang: str, name: str) -> str:
    url = f"{STUB}/__mark/{name}"
    return {
        "ts": f'await fetch("{url}", {{ method: "POST" }});\n',
        "py": f'import urllib.request\nurllib.request.urlopen(urllib.request.Request("{url}", method="POST"))\n',
        "rb": f'require "net/http"\nNet::HTTP.post(URI("{url}"), "")\n',
        "php": f"file_get_contents('{url}', false, stream_context_create(['http' => ['method' => 'POST']]));\n",
    }[lang]


def summarize(lang: str, data: dict, out: str, names: list[str]) -> list[str]:
    fails = []
    for name in names:
        ex = data.get(name)
        # Los bloques fijos (como `client`) no hacen peticiones: basta con que compilen y terminen bien.
        err = check(name, ex, [e for e in LOG if e["mark"] == name]) if ex else None
        if not ex and not re.search(rf"^EXIT {re.escape(name)} ", out, re.M):
            err = "no se ejecutó"
        m = re.search(rf"^EXIT {re.escape(name)} (\d+)$", out, re.M)
        if m and m.group(1) != "0":
            err = (err + "; " if err else "") + f"el programa terminó con código {m.group(1)}"
        if err:
            fails.append(f"  ✗ {lang} {name}: {err}")
    return fails


# ------------------------------------------------------------------- lenguajes
def ts(data, snips):
    work = CACHE / "ts"
    sdk = CACHE / "ts-sdk"
    if stale(sdk, SDKS / "typescript") or not (sdk / "dist").exists():
        fresh(sdk)
        shutil.rmtree(work, ignore_errors=True)
        shutil.copytree(SDKS / "typescript", sdk, dirs_exist_ok=True,
                        ignore=shutil.ignore_patterns("node_modules", "dist"))
        run(["npx", "-y", "pnpm@9", "install", "--silent"], cwd=sdk)
        run(["npx", "-y", "pnpm@9", "build"], cwd=sdk)
    if not (work / "node_modules").exists():
        fresh(work)
        (work / "package.json").write_text(json.dumps({"type": "module", "private": True}))
        run(["npm", "i", "-s", "typescript@5", "tsx@4", "@types/node@22", str(sdk)], cwd=work)
    ex = fresh(work / "ex")
    for n, s in snips.items():
        code = s["ts"].replace("apiKey: process.env.SUPAY_API_KEY })", f'apiKey: process.env.SUPAY_API_KEY, baseUrl: "{STUB}" }})')
        lines = code.split("\n")
        idx = max(i for i, ln in enumerate(lines) if ln.startswith("import ")) + 1
        lines.insert(idx, mark_lines("ts", n))
        (ex / f"{n}.ts").write_text("\n".join(lines) + "\nexport {};\n")
    (work / "tsconfig.json").write_text(json.dumps({"compilerOptions": {
        "strict": True, "target": "ES2022", "module": "NodeNext", "moduleResolution": "NodeNext",
        "noEmit": True, "skipLibCheck": True}, "include": ["ex/*.ts"]}))
    run(["npx", "tsc", "-p", "."], cwd=work)
    out = []
    for n in snips:
        r = run(["npx", "tsx", f"ex/{n}.ts"], cwd=work, env={"SUPAY_API_KEY": API_KEY}, quiet=True, timeout=60)
        out.append(f"EXIT {n} {r.returncode}" + ("" if r.returncode == 0 else "\n" + r.stderr[-800:]))
    return "\n".join(out)


def py(data, snips):
    work = CACHE / "py"
    venv = work / "venv"
    if stale(work, SDKS / "python") or not venv.exists():
        fresh(work)
        run([sys.executable, "-m", "venv", str(venv)])
        run([str(venv / "bin/pip"), "install", "-q", str(SDKS / "python"), "mypy"])
    ex = fresh(work / "ex")
    for n, s in snips.items():
        code = s["py"].replace('Supay(api_key=os.environ["SUPAY_API_KEY"])', f'Supay(api_key=os.environ["SUPAY_API_KEY"], base_url="{STUB}")')
        (ex / f"{n}.py").write_text(mark_lines("py", n) + code + "\n")
    run([str(venv / "bin/mypy"), "--ignore-missing-imports", "--no-error-summary", "--scripts-are-modules", "."],
        cwd=ex)
    out = []
    for n in snips:
        r = run([str(venv / "bin/python"), f"{n}.py"], cwd=ex, env={"SUPAY_API_KEY": API_KEY}, quiet=True)
        out.append(f"EXIT {n} {r.returncode}" + ("" if r.returncode == 0 else "\n" + r.stderr[-800:]))
    return "\n".join(out)


def go(data, snips):
    work = fresh(CACHE / "go")
    (work / "go.mod").write_text(
        f"module snips\n\ngo 1.21\n\nrequire github.com/supay8/supay-go v0.0.0\n\n"
        f"replace github.com/supay8/supay-go => {SDKS / 'go'}\n")
    names = []
    for n, s in snips.items():
        imports, _, body = s["go"].partition(")\n")
        imports = imports.replace("import (", "import (\n\t\"github.com/supay8/supay-go/option\"")
        body = body.replace('client.New(option.WithAPIKey(os.Getenv("SUPAY_API_KEY")))', f'client.New(option.WithAPIKey(os.Getenv("SUPAY_API_KEY")), option.WithBaseURL("{STUB}"))')
        if n in gen.STATIC:  # solo crea el cliente: Go no admite variables sin usar
            body += "\n_ = client\n"
        if imports.count('"github.com/supay8/supay-go/option"') > 1:
            imports = imports.replace('\t"github.com/supay8/supay-go/option"\n', "", 1)
        indented = "\n".join("\t" + ln if ln else "" for ln in body.strip("\n").split("\n"))
        (work / f"{ident(n)}.go").write_text(f"package main\n\n{imports})\n\nfunc {ident(n)}() {{\n{indented}\n}}\n")
        names.append(n)
    cases = "\n".join(f'\tcase "{n}":\n\t\t{ident(n)}()' for n in names)
    (work / "main.go").write_text(
        'package main\n\nimport (\n\t"net/http"\n\t"os"\n)\n\nfunc main() {\n'
        f'\thttp.Post("{STUB}/__mark/"+os.Args[1], "text/plain", nil)\n'
        f"\tswitch os.Args[1] {{\n{cases}\n\tdefault:\n\t\tpanic(\"ejemplo desconocido\")\n\t}}\n}}\n")
    run(["go", "mod", "tidy"], cwd=work)
    run(["go", "vet", "."], cwd=work)
    run(["go", "build", "-o", "snips", "."], cwd=work)
    out = []
    for n in names:
        r = run(["./snips", n], cwd=work, env={"SUPAY_API_KEY": API_KEY}, quiet=True, timeout=60)
        out.append(f"EXIT {n} {r.returncode}" + ("" if r.returncode == 0 else "\n" + r.stderr[-800:]))
    return "\n".join(out)


def java(data, snips):
    work = CACHE / "java"
    if stale(work, SDKS / "java") or not (work / "build.gradle").exists():
        fresh(work)
        shutil.copytree(SDKS / "java", work, dirs_exist_ok=True,
                        ignore=shutil.ignore_patterns("build", ".gradle"))
        with open(work / "build.gradle", "a") as f:
            f.write("\ntask copyDeps(type: Copy) { from configurations.runtimeClasspath; into 'build/deps' }\n")
    pkg = fresh(work / "src/main/java/snippets")
    names = list(snips)
    for n in names:
        lines = snips[n]["java"].split("\n")
        imports = [ln for ln in lines if ln.startswith("import ")]
        body = [ln for ln in lines if not ln.startswith("import ")]
        body = [ln.replace(".build();", f'.url("{STUB}").build();') if "Supay supay = Supay.builder()" in ln else ln for ln in body]
        cls = "Ex" + "".join(p.title() for p in n.split("-"))
        indented = "\n".join("        " + ln if ln else "" for ln in "\n".join(body).strip("\n").split("\n"))
        (pkg / f"{cls}.java").write_text(
            "package snippets;\n\n" + "\n".join(imports) +
            f"\n\npublic class {cls} {{\n    public static void run() throws Exception {{\n{indented}\n    }}\n}}\n")
    cases = "\n".join(f'            case "{n}": Ex{"".join(p.title() for p in n.split("-"))}.run(); break;' for n in names)
    (pkg / "Main.java").write_text(
        "package snippets;\n\nimport java.net.HttpURLConnection;\nimport java.net.URL;\n\n"
        "public class Main {\n    public static void main(String[] args) throws Exception {\n"
        f'        HttpURLConnection c = (HttpURLConnection) new URL("{STUB}/__mark/" + args[0]).openConnection();\n'
        '        c.setRequestMethod("POST"); c.getResponseCode();\n'
        f"        switch (args[0]) {{\n{cases}\n            default: throw new IllegalArgumentException(args[0]);\n"
        "        }\n    }\n}\n")
    loop = " ; ".join(f'java -cp "build/libs/*:build/deps/*" snippets.Main {n} >/dev/null 2>/tmp/e; '
                      f'echo "EXIT {n} $?"; tail -c 600 /tmp/e' for n in names)
    gh = CACHE / "gradle-home"
    gh.mkdir(exist_ok=True)
    r = docker("eclipse-temurin:17-jdk", [(work, "/w"), (gh, "/gh")], "/w",
               f"export GRADLE_USER_HOME=/gh; ./gradlew -q jar copyDeps -x javadoc && {loop}")
    return r.stdout + r.stderr


def cs(data, snips):
    work = CACHE / "cs"
    sdk = CACHE / "cs-sdk"
    if stale(sdk, SDKS / "dotnet") or not sdk.exists():
        shutil.rmtree(sdk, ignore_errors=True)
        shutil.copytree(SDKS / "dotnet", sdk, ignore=shutil.ignore_patterns("bin", "obj"))
    fresh(work)
    proj = next((sdk / "src/SupaySdk").glob("*.csproj")).relative_to(CACHE)
    (work / "Snips.csproj").write_text(
        '<Project Sdk="Microsoft.NET.Sdk">\n  <PropertyGroup>\n    <OutputType>Exe</OutputType>\n'
        "    <TargetFramework>net9.0</TargetFramework>\n    <ImplicitUsings>enable</ImplicitUsings>\n"
        "    <Nullable>enable</Nullable>\n    <TreatWarningsAsErrors>false</TreatWarningsAsErrors>\n"
        f'  </PropertyGroup>\n  <ItemGroup>\n    <ProjectReference Include="../{proj}" />\n'
        "  </ItemGroup>\n</Project>\n")
    names = list(snips)
    for n in names:
        lines = snips[n]["cs"].split("\n")
        usings = [ln for ln in lines if ln.startswith("using ") and ln.endswith(";") and "var" not in ln]
        body = [ln for ln in lines if ln not in usings]
        body = [ln.replace('GetEnvironmentVariable("SUPAY_API_KEY"))', f'GetEnvironmentVariable("SUPAY_API_KEY"), new ClientOptions {{ BaseUrl = "{STUB}" }})')
                for ln in body]
        indented = "\n".join("        " + ln if ln else "" for ln in "\n".join(body).strip("\n").split("\n"))
        (work / f"{ident(n)}.cs").write_text(
            "\n".join(usings) + f"\n\nnamespace Snips;\n\npublic static class {ident(n)}\n{{\n"
            f"    public static async Task Run()\n    {{\n{indented}\n    }}\n}}\n")
    cases = "\n".join(f'    case "{n}": await Snips.{ident(n)}.Run(); break;' for n in names)
    (work / "Program.cs").write_text(
        f'await new HttpClient().PostAsync("{STUB}/__mark/" + args[0], null);\n'
        f"switch (args[0])\n{{\n{cases}\n    default: throw new ArgumentException(args[0]);\n}}\n")
    loop = " ; ".join(f'dotnet bin/out/Snips.dll {n} >/dev/null 2>/tmp/e; echo "EXIT {n} $?"; tail -c 600 /tmp/e'
                      for n in names)
    r = docker("mcr.microsoft.com/dotnet/sdk:9.0", [(CACHE, "/c")], "/c/cs",
               "export DOTNET_CLI_HOME=/tmp DOTNET_NOLOGO=1 NUGET_PACKAGES=/c/nuget; "
               f"dotnet build -c Release -o bin/out -v q -nologo 2>&1 | grep -E 'error|rror\\(s\\)' ; {loop}")
    if "error CS" in r.stdout:
        raise RuntimeError(r.stdout[-6000:])
    return r.stdout + r.stderr


def rb(data, snips):
    ex = fresh(CACHE / "rb")
    for n, s in snips.items():
        code = s["rb"].replace('Supay.new(api_key: ENV.fetch("SUPAY_API_KEY"))', f'Supay.new(api_key: ENV.fetch("SUPAY_API_KEY"), base_url: "{STUB}")')
        (ex / f"{n}.rb").write_text(mark_lines("rb", n) + code + "\n")
    loop = " ; ".join(f'ruby -I/sdk/lib {n}.rb >/dev/null 2>/tmp/e; echo "EXIT {n} $?"; tail -c 600 /tmp/e'
                      for n in snips)
    r = docker("ruby:3.3", [(SDKS / "ruby", "/sdk:ro"), (ex, "/ex")], "/ex", loop)
    return r.stdout + r.stderr


def php(data, snips):
    sdk = CACHE / "php-sdk"
    if stale(sdk, SDKS / "php") or not (sdk / "vendor").exists():
        fresh(sdk)
        shutil.copytree(SDKS / "php", sdk, dirs_exist_ok=True, ignore=shutil.ignore_patterns("vendor"))
        docker("composer:2", [(sdk, "/sdk")], "/sdk", "composer install -q --no-dev --no-interaction && composer require -q --no-interaction guzzlehttp/guzzle:^7.4")
    ex = fresh(CACHE / "php")
    for n, s in snips.items():
        code = s["php"].replace("new Supay(apiKey: getenv('SUPAY_API_KEY'));", f"new Supay(apiKey: getenv('SUPAY_API_KEY'), options: ['baseUrl' => '{STUB}']);")
        code = code.replace("<?php\n", "<?php\n\nrequire '/sdk/vendor/autoload.php';\n" + mark_lines("php", n), 1)
        (ex / f"{n}.php").write_text(code + "\n")
    loop = " ; ".join(f'php {n}.php >/dev/null 2>/tmp/e; echo "EXIT {n} $?"; tail -c 600 /tmp/e' for n in snips)
    r = docker("composer:2", [(sdk, "/sdk:ro"), (ex, "/ex")], "/ex", loop)
    return r.stdout + r.stderr


RUNNERS = {"ts": ts, "py": py, "go": go, "java": java, "cs": cs, "rb": rb, "php": php}


def main(argv):
    langs = argv or list(RUNNERS)
    import yaml
    data = yaml.safe_load(gen.EXAMPLES.read_text())["examples"]
    snips = {n: gen.render(n, ex) for n, ex in data.items()}
    snips.update({n: v for n, v in gen.STATIC.items() if n != "install"})
    CACHE.mkdir(parents=True, exist_ok=True)
    server = ThreadingHTTPServer(("127.0.0.1", PORT), Handler)
    threading.Thread(target=server.serve_forever, daemon=True).start()
    failures = []
    for lang in langs:
        LOG.clear()
        MARK["name"] = None
        print(f"→ {lang} ({len(snips)} ejemplos)", flush=True)
        try:
            out = RUNNERS[lang](data, snips)
        except Exception as e:  # noqa: BLE001
            failures.append(f"  ✗ {lang}: no compila o no se pudo preparar\n{e}")
            print(failures[-1], flush=True)
            continue
        fails = summarize(lang, data, out, list(snips))
        for f in fails:
            name = f.split()[2].rstrip(":")
            m = re.search(rf"^EXIT {re.escape(name)} [1-9]\d*\n(.*?)(?=^EXIT |\Z)", out, re.M | re.S)
            if m and m.group(1).strip():
                f += "\n      " + m.group(1).strip().replace("\n", "\n      ")[-700:]
            print(f, flush=True)
        failures += fails
        print(f"  {'✓' if not fails else '✗'} {lang}: {len(snips) - len(fails)}/{len(snips)} correctos", flush=True)
    server.shutdown()
    if failures:
        print(f"\n{len(failures)} fallos")
        return 1
    print("\nTodos los ejemplos funcionan en todos los lenguajes.")
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
