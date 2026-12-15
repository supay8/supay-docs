#!/usr/bin/env python3
"""Genera los ejemplos de código de la documentación en 8 pestañas.

Lee `examples.yml` (qué llama cada ejemplo) y el contrato OpenAPI (rutas,
tipos y campos obligatorios) y escribe un bloque <CodeBlocks> con cURL,
TypeScript, Python, Go, Java, .NET, Ruby y PHP.

En las páginas MDX, cada ejemplo va entre dos marcadores:

    {/* <snippet emit-basic> */}
    ...lo que haya aquí se reemplaza...
    {/* </snippet> */}

Uso:
    python3 scripts/docs-snippets/generate.py           # actualiza las páginas
    python3 scripts/docs-snippets/generate.py --check   # falla si algo está desactualizado
    python3 scripts/docs-snippets/generate.py --dump DIR  # escribe cada ejemplo por lenguaje (para pruebas)
"""
from __future__ import annotations

import json
import pathlib
import re
import shutil
import subprocess
import sys

import yaml

ROOT = pathlib.Path(__file__).resolve().parents[2]
SPEC = ROOT / "fern" / "supay-v1.openapi.yml"
EXAMPLES = pathlib.Path(__file__).with_name("examples.yml")
PAGES = ROOT / "fern" / "docs" / "pages"
SDKS = ROOT / "sdks"
BASE_URL = "https://api.supay.dev"
API_KEY_HEADER = "X-API-Key"
API_KEY_ENV = "SUPAY_API_KEY"
INLINE_MAX = 76

LANGS = [
    ("curl", "bash", "cURL"),
    ("ts", "typescript", "TypeScript"),
    ("py", "python", "Python"),
    ("go", "go", "Go"),
    ("java", "java", "Java"),
    ("cs", "csharp", ".NET"),
    ("rb", "ruby", "Ruby"),
    ("php", "php", "PHP"),
]

spec = yaml.safe_load(SPEC.read_text())
SCHEMAS = spec["components"]["schemas"]


# --------------------------------------------------------------------- nombres
def snake(s: str) -> str:
    return re.sub(r"(?<=[a-z0-9])([A-Z])", r"_\1", s).lower()


def pascal(s: str) -> str:
    return s[0].upper() + s[1:]


GO_INITIALISMS = {"ACL", "API", "ASCII", "CPU", "CSS", "DNS", "EOF", "GUID", "HTML", "HTTP", "HTTPS", "ID", "IP",
                  "JSON", "LHS", "QPS", "RAM", "RHS", "RPC", "SLA", "SMTP", "SQL", "SSH", "TCP", "TLS", "TTL",
                  "UDP", "UI", "UID", "UUID", "URI", "URL", "UTF8", "VM", "XML", "XMPP", "XSRF", "XSS"}


def go_name(s: str) -> str:
    """Nombre exportado de Go con siglas en mayúsculas (posId → PosID, downloadXml → DownloadXML)."""
    words = re.findall(r"[A-Z]?[a-z0-9]+|[A-Z]+(?![a-z])", pascal(s))
    out = []
    for w in words:
        if w.upper() in GO_INITIALISMS:
            out.append(w.upper())
        elif w.endswith("s") and w[:-1].upper() in GO_INITIALISMS:
            out.append(w[:-1].upper() + "s")
        else:
            out.append(w[:1].upper() + w[1:])
    return "".join(out)


def enum_member(value: str, style: str) -> str:
    words = [w for w in re.split(r"[_\-\s]+", value) if w]
    if style == "upper":
        return "_".join(w.upper() for w in words)
    return "".join(w[:1].upper() + w[1:].lower() for w in words)


# ---------------------------------------------------------------------- tipos
def ref_name(s: dict) -> str | None:
    if "$ref" in s:
        return s["$ref"].split("/")[-1]
    if "allOf" in s and len(s["allOf"]) == 1 and "$ref" in s["allOf"][0]:
        return s["allOf"][0]["$ref"].split("/")[-1]
    return None


def kind(s: dict) -> tuple:
    """Tipo simplificado: ('model', Name) ('enum', Name) ('array', k) ('map',) o un escalar."""
    name = ref_name(s)
    if name:
        target = SCHEMAS[name]
        if "enum" in target:
            return ("enum", name)
        if target.get("type") == "array":
            return ("array", kind(target["items"]))
        return ("model", name)
    t = s.get("type")
    if t == "array":
        return ("array", kind(s["items"]))
    if t == "object" or (t is None and "additionalProperties" in s):
        return ("map",)
    if t == "string":
        return ("datetime",) if s.get("format") == "date-time" else ("string",)
    if t == "integer":
        return ("int64",) if s.get("format") == "int64" else ("int",)
    if t == "number":
        return ("float",)
    if t == "boolean":
        return ("bool",)
    return ("any",)


def guess_kind(v) -> tuple:
    """Tipo de un valor dentro de un mapa libre (campo `data`)."""
    if isinstance(v, bool):
        return ("bool",)
    if isinstance(v, int):
        return ("int",)
    if isinstance(v, float):
        return ("float",)
    if isinstance(v, dict):
        return ("map",)
    if isinstance(v, list):
        return ("array", guess_kind(v[0]) if v else ("string",))
    return ("string",)


def fields_of(model: str) -> tuple[dict, list]:
    sc = SCHEMAS[model]
    return sc.get("properties", {}), sc.get("required", [])


# ------------------------------------------------------------------ operaciones
OPS: dict[str, dict] = {}
for path, item in spec["paths"].items():
    for method, op in item.items():
        if not isinstance(op, dict) or "x-fern-sdk-method-name" not in op or op.get("x-fern-ignore"):
            continue
        key = f'{op["x-fern-sdk-group-name"]}.{op["x-fern-sdk-method-name"]}'
        params = [p for p in op.get("parameters", []) if "in" in p]
        body = op.get("requestBody", {}).get("content", {}).get("application/json", {}).get("schema")
        resp = (op.get("responses", {}).get("200") or op.get("responses", {}).get("201") or {})
        rschema = next(iter(resp.get("content", {}).values()), {}).get("schema", {})
        OPS[key] = {
            "group": op["x-fern-sdk-group-name"],
            "method": op["x-fern-sdk-method-name"],
            "http": method.upper(),
            "path": path,
            "path_params": re.findall(r"{(\w+)}", path),
            "query": {p["name"]: p["schema"] for p in params if p["in"] == "query"},
            "body": ref_name(body) if body else None,
            "paged": "x-fern-pagination" in op,
            "response": ref_name(rschema) if rschema else None,
            "response_schema": rschema,
            "auth": op.get("security", spec.get("security", [])) != [],
        }


def item_type(op: dict) -> str | None:
    """Nombre del tipo de cada elemento en una respuesta de lista."""
    rs = op["response_schema"]
    name = ref_name(rs)
    sc = SCHEMAS[name] if name else rs
    if op["paged"]:
        sc = sc["properties"]["items"]
    if sc.get("type") == "array":
        return ref_name(sc["items"])
    return None


def wrapper_name(op: dict) -> str:
    return pascal(op["method"]) + pascal(op["group"]) + "Request"


class Call:
    """Un ejemplo ya resuelto contra el contrato."""

    def __init__(self, name: str, ex: dict):
        self.name = name
        self.op = OPS[ex["op"]]
        self.path = ex.get("path", {}) or {}
        self.query = ex.get("query", {}) or {}
        self.body = ex.get("body") or {}
        res = ex.get("result", "print")
        self.result, _, self.filename = res.partition(":")
        self.var = ex.get("var") or ("invoice" if self.result in ("invoice", "switch", "errors", "options") else "result")
        self.fields = ex.get("fields", [])
        self.cases = ex.get("cases", [])
        missing = set(self.op["path_params"]) - set(self.path)
        if missing:
            raise SystemExit(f"{name}: faltan parámetros de ruta {missing}")

    # tipos de cada campo del cuerpo / consulta
    def body_fields(self) -> list[tuple[str, object, tuple, bool]]:
        if not self.body:
            return []
        props, req = fields_of(self.op["body"])
        return [(k, v, kind(props[k]), k in req) for k, v in self.body.items()]

    def query_fields(self) -> list[tuple[str, object, tuple, bool]]:
        return [(k, v, kind(self.op["query"][k]), False) for k, v in self.query.items()]

    def path_fields(self) -> list[tuple[str, object, tuple, bool]]:
        return [(k, self.path[k], ("string",), True) for k in self.op["path_params"]]

    @property
    def request_class(self) -> str:
        return self.op["body"] or wrapper_name(self.op)

    @property
    def has_params(self) -> bool:
        return bool(self.op["path_params"] or self.op["query"] or self.op["body"])


# --------------------------------------------------------------------- formato
def block(open_: str, items: list[str], close: str, ind: str, level: int, sep: str = ",",
          trailing: bool = True, inline_open: str | None = None, inline_close: str | None = None,
          inline_ok: bool = True, inline_sep: str = ", ") -> str:
    if not items:
        return (inline_open if inline_open is not None else open_) + (inline_close if inline_close is not None else close)
    if inline_ok and all("\n" not in i for i in items):
        one = (inline_open if inline_open is not None else open_) + inline_sep.join(items) + (
            inline_close if inline_close is not None else close)
        if len(ind * level) + len(one) <= INLINE_MAX:
            return one
    pad = ind * (level + 1)
    lines = [pad + it + (sep if (trailing or n < len(items) - 1) else "") for n, it in enumerate(items)]
    return open_ + "\n" + "\n".join(lines) + "\n" + ind * level + close


def num(v) -> str:
    if isinstance(v, float) and v.is_integer():
        return str(int(v))
    return str(v)


def jstr(v) -> str:
    return json.dumps(str(v), ensure_ascii=False)


def is_complex(k: tuple) -> bool:
    return k[0] in ("model", "map") or (k[0] == "array" and is_complex(k[1]))


# ================================================================= lenguajes
class Lang:
    ind = "    "

    def __init__(self, call: Call):
        self.c = call
        self.imports: set[str] = set()


# ------------------------------------------------------------------ TypeScript
class TS(Lang):
    ind = "  "

    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            props, _ = fields_of(k[1])
            return self.obj([(f, x, kind(props[f])) for f, x in v.items()], lvl)
        if t == "map":
            return self.obj([(f, x, guess_kind(x)) for f, x in v.items()], lvl)
        if t == "array":
            return block("[", [self.val(x, k[1], lvl + 1) for x in v], "]", self.ind, lvl,
                         inline_ok=not is_complex(k[1]))
        if t in ("int", "int64", "float"):
            return num(v)
        if t == "bool":
            return "true" if v else "false"
        return jstr(v)

    def key(self, f):
        return f if re.fullmatch(r"[A-Za-z_$][\w$]*", f) else jstr(f)

    def obj(self, items, lvl):
        rendered = [f"{self.key(f)}: {self.val(x, k, lvl + 1)}" for f, x, k in items]
        return block("{", rendered, "}", self.ind, lvl, inline_open="{ ", inline_close=" }",
                     inline_ok=not any(is_complex(k) for _, _, k in items))

    def render(self):
        c = self.c
        fields = c.path_fields() + c.query_fields() + c.body_fields()
        args = self.obj([(f, v, k) for f, v, k, _ in fields], 0) if fields else ""
        call = f"supay.{c.op['group']}.{c.op['method']}({args})"
        head = ['import { Supay } from "supay";']
        out: list[str] = []
        if c.result == "errors":
            head = ['import { Supay, SupayError } from "supay";']
            out += ["try {", f"  const {c.var} = await {call};", f"  console.log({c.var}.status);",
                    "} catch (err) {", "  if (err instanceof SupayError) {",
                    "    console.log(err.statusCode, err.body); // 404 { error: { code, message, ... } }",
                    "  } else {", "    throw err;", "  }", "}"]
        elif c.result == "options":
            call = call[:-1] + ", { timeoutInSeconds: 30, maxRetries: 2 })"
            out += [f"const {c.var} = await {call};", f"console.log({c.var}.status);"]
        elif c.result == "file":
            head.append('import { writeFile } from "node:fs/promises";')
            out += [f"const file = await {call};",
                    f'await writeFile("{c.filename}", Buffer.from(await file.arrayBuffer()));']
        elif c.result == "list":
            coll = c.var + "s"
            loop = "for await" if c.op["paged"] else "for"
            out += [f"const {coll} = await {call};", "",
                    f"{loop} (const {c.var} of {coll}) {{",
                    f"  console.log({', '.join(f'{c.var}.{f}' for f in c.fields)});", "}"]
        elif c.result == "switch":
            out += [f"const {c.var} = await {call};", "", f"switch ({c.var}.status) {{"]
            for statuses, note in c.cases:
                out += [f'  case "{st}":' for st in statuses] + [f"    // {note}", "    break;"]
            out.append("}")
        elif c.result == "invoice":
            out += [f"const {c.var} = await {call};", f"console.log({c.var}.id, {c.var}.status);"]
        else:
            out += [f"const {c.var} = await {call};", f"console.log({c.var});"]
        return "\n".join(head + ["", "const supay = new Supay({ apiKey: process.env.SUPAY_API_KEY });", ""] + out)


# ---------------------------------------------------------------------- Python
class PY(Lang):
    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            self.imports.add(k[1])
            props, _ = fields_of(k[1])
            items = [f"{snake(f)}={self.val(x, kind(props[f]), lvl + 1)}" for f, x in v.items()]
            return block(f"{k[1]}(", items, ")", self.ind, lvl,
                         inline_ok=not any(is_complex(kind(props[f])) for f in v))
        if t == "map":
            items = [f"{jstr(f)}: {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return block("{", items, "}", self.ind, lvl)
        if t == "array":
            return block("[", [self.val(x, k[1], lvl + 1) for x in v], "]", self.ind, lvl,
                         inline_ok=not is_complex(k[1]))
        if t in ("int", "int64", "float"):
            return num(v)
        if t == "bool":
            return "True" if v else "False"
        if t == "datetime":
            self.imports.add("datetime")
            return f"datetime.fromisoformat({jstr(v)})"
        return jstr(v)

    def render(self):
        c = self.c
        fields = c.path_fields() + c.query_fields() + c.body_fields()
        args = [f"{snake(f)}={self.val(v, k, 1)}" for f, v, k, _ in fields]
        fn = f"supay.{snake(c.op['group'])}.{snake(c.op['method'])}"
        call = block(fn + "(", args, ")", self.ind, 0, inline_ok=not any(is_complex(k) for _, _, k, _ in fields))
        out: list[str] = []
        extra = []
        if c.result == "errors":
            extra.append("from supay.core.api_error import ApiError")
            out += ["try:", f"    {c.var} = {call}", f"    print({c.var}.status)", "except ApiError as e:",
                    "    print(e.status_code, e.body)  # 404 {'error': {'code': ..., 'message': ...}}"]
        elif c.result == "options":
            call = call[:-1] + ', request_options={"timeout": 30, "max_retries": 2})'
            out += [f"{c.var} = {call}", f"print({c.var}.status)"]
        elif c.result == "file":
            out += [f'with open("{c.filename}", "wb") as f:',
                    f"    for chunk in {call.replace(chr(10), chr(10) + '    ')}:",
                    "        f.write(chunk)"]
        elif c.result == "list":
            v = snake(c.var)
            out += [f"for {v} in {call}:", f"    print({', '.join(f'{v}.{snake(f)}' for f in c.fields)})"]
        elif c.result == "switch":
            out += [f"{c.var} = {call}", "", f"match {c.var}.status:"]
            for statuses, note in c.cases:
                out += ["    case " + " | ".join(f'"{st}"' for st in statuses) + ":", f"        pass  # {note}"]
        elif c.result == "invoice":
            out += [f"{c.var} = {call}", f"print({c.var}.id, {c.var}.status)"]
        else:
            v = snake(c.var)
            out += [f"{v} = {call}", f"print({v})"]
        head = ["import os"]
        if "datetime" in self.imports:
            head.append("from datetime import datetime")
        head.append("")
        types = sorted(i for i in self.imports if i != "datetime")
        head.append("from supay import " + ", ".join(["Supay"] + types))
        head += extra
        return "\n".join(head + ["", 'supay = Supay(api_key=os.environ["SUPAY_API_KEY"])', ""] + out)


# -------------------------------------------------------------------------- Go
class GO(Lang):
    ind = "\t"

    def val(self, v, k, lvl, required=True, elide=False):
        t = k[0]
        if t == "model":
            self.imports.add("supay")
            props, req = fields_of(k[1])
            items = [f"{go_name(f)}: {self.val(x, kind(props[f]), lvl + 1, f in req)}" for f, x in v.items()]
            prefix = "" if elide else f"&supay.{go_name(k[1])}"
            return block(prefix + "{", items, "}", self.ind, lvl,
                         inline_ok=not any(is_complex(kind(props[f])) for f in v))
        if t == "map":
            items = [f"{jstr(f)}: {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return block("map[string]any{", items, "}", self.ind, lvl)
        if t == "array":
            sub = k[1]
            if sub[0] == "model":
                self.imports.add("supay")
                typ = f"[]*supay.{go_name(sub[1])}"
            elif sub[0] == "enum":
                typ = f"[]supay.{go_name(sub[1])}"
            else:
                typ = "[]" + {"string": "string", "int": "int", "int64": "int64", "float": "float64",
                              "bool": "bool"}.get(sub[0], "any")
            return block(typ + "{", [self.val(x, sub, lvl + 1, True, elide=True) for x in v], "}",
                         self.ind, lvl, inline_ok=not is_complex(sub))
        if t == "enum":
            self.imports.add("supay")
            const = f"supay.{go_name(k[1])}{enum_member(str(v), 'pascal')}"
            return const if required else const + ".Ptr()"
        if t == "datetime":
            self.imports.add("supay")
            expr = f"supay.MustParseDateTime({jstr(v)})"
            return expr if required else f"supay.Time({expr})"
        lit = {"int": num, "int64": num, "float": num}.get(t, None)
        if lit:
            s = lit(v)
        elif t == "bool":
            s = "true" if v else "false"
        else:
            s = jstr(v)
        if required:
            return s
        self.imports.add("supay")
        helper = {"string": "String", "int": "Int", "int64": "Int64", "float": "Float64", "bool": "Bool"}[t]
        return f"supay.{helper}({s})"

    def render(self):
        c = self.c
        op = c.op
        call_args = "ctx"
        if c.has_params:
            self.imports.add("supay")
            items = []
            for f, v, k, req in c.path_fields() + c.query_fields() + c.body_fields():
                items.append(f"{go_name(f)}: {self.val(v, k, 1, req)}")
            req_lit = block(f"&supay.{go_name(c.request_class)}{{", items, "}", self.ind, 0,
                            inline_ok=not any(is_complex(k) for _, _, k, _ in c.body_fields()))
            call_args = f"ctx, {req_lit}"
        call = f"client.{go_name(op['group'])}.{go_name(op['method'])}({call_args})"
        fatal = ["if err != nil {", "\tlog.Fatal(err)", "}"]
        std = {"context", "log", "os"}
        out: list[str] = []
        sdk_imports: list[str] = []
        if c.result == "errors":
            std |= {"errors", "fmt"}
            sdk_imports.append('\t"github.com/supay8/supay-go/core"')
            out += [f"{c.var}, err := {call}", "if err != nil {", "\tvar apiErr *core.APIError",
                    "\tif errors.As(err, &apiErr) {", "\t\tfmt.Println(apiErr.StatusCode, err) // 404 y el mensaje",
                    "\t\treturn", "\t}", "\tlog.Fatal(err)", "}", f"fmt.Println({c.var}.Status)"]
        elif c.result == "options":
            std |= {"fmt", "time"}
            sdk_imports.append('\t"github.com/supay8/supay-go/option"')
            call = call[:-1] + ", option.WithMaxAttempts(3))"
            out += ["ctx, cancel := context.WithTimeout(ctx, 30*time.Second)", "defer cancel()", "",
                    f"{c.var}, err := {call}", *fatal, f"fmt.Println({c.var}.Status)"]
        elif c.result == "file":
            std |= {"io", "os"}
            out += [f"file, err := {call}", *fatal,
                    f'out, err := os.Create("{c.filename}")', *fatal, "defer out.Close()",
                    "if _, err := io.Copy(out, file); err != nil {", "\tlog.Fatal(err)", "}"]
        elif c.result == "list":
            std.add("fmt")
            printed = ", ".join(f"{c.var}.{go_name(f)}" for f in c.fields)
            if op["paged"]:
                out += [f"page, err := {call}", *fatal, "",
                        "iter := page.Iterator()", "for iter.Next(ctx) {",
                        f"\t{c.var} := iter.Current()", f"\tfmt.Println({printed})", "}",
                        "if err := iter.Err(); err != nil {", "\tlog.Fatal(err)", "}"]
            else:
                out += [f"{c.var}s, err := {call}", *fatal, "",
                        f"for _, {c.var} := range {c.var}s {{", f"\tfmt.Println({printed})", "}"]
        elif c.result == "switch":
            rtype = op["response"]
            out += [f"{c.var}, err := {call}", *fatal, "", f"switch {c.var}.Status {{"]
            for statuses, note in c.cases:
                out += ["case " + ", ".join(f"supay.{go_name(rtype)}Status{enum_member(st, 'pascal')}" for st in statuses) + ":",
                        f"\t// {note}"]
            out.append("}")
        elif c.result == "invoice":
            std.add("fmt")
            out += [f"{c.var}, err := {call}", *fatal, f"fmt.Println({c.var}.ID, {c.var}.Status)"]
        else:
            std.add("fmt")
            out += [f"{c.var}, err := {call}", *fatal, f"fmt.Println({c.var})"]
        imports = [f'\t"{m}"' for m in sorted(std)] + [""]
        if "supay" in self.imports:
            imports.append('\tsupay "github.com/supay8/supay-go"')
        imports.append('\t"github.com/supay8/supay-go/client"')
        sdk_imports = [i for i in sdk_imports if "option" not in i]
        imports.append('\t"github.com/supay8/supay-go/option"')
        imports += sdk_imports
        body = ["ctx := context.Background()", 'client := client.New(option.WithAPIKey(os.Getenv("SUPAY_API_KEY")))', ""] + out
        return "\n".join(["import ("] + imports + [")", ""] + gofmt(body))


def gofmt(body: list[str]) -> list[str]:
    """Alinea el código como gofmt (si está instalado) metiéndolo en un main temporal."""
    if not shutil.which("gofmt"):
        return body
    src = "package main\n\nfunc main() {\n" + "\n".join("\t" + ln if ln else "" for ln in body) + "\n}\n"
    res = subprocess.run(["gofmt"], input=src, capture_output=True, text=True)
    if res.returncode != 0:
        raise SystemExit("gofmt falló:\n" + res.stderr + src)
    lines = res.stdout.split("\n")
    inner = lines[lines.index("func main() {") + 1: len(lines) - 1 - lines[::-1].index("}")]
    return [ln[1:] if ln.startswith("\t") else ln for ln in inner]


# ------------------------------------------------------------------------ Java
JAVA_SRC = SDKS / "java" / "src" / "main" / "java"


def java_import(name: str) -> str:
    hits = list(JAVA_SRC.rglob(f"{name}.java"))
    if len(hits) != 1:
        raise SystemExit(f"Java: no encuentro la clase {name} ({len(hits)} resultados)")
    return ".".join(hits[0].relative_to(JAVA_SRC).with_suffix("").parts)


class JAVA(Lang):
    def builder(self, model: str, items: list[tuple[str, object, tuple]], required: list[str], lvl: int):
        self.imports.add(model)
        order = [x for x in items if x[0] in required] + [x for x in items if x[0] not in required]
        if not order:
            return f"{model}.builder().build()"
        calls = [f".{f}({self.val(v, k, lvl + 1)})" for f, v, k in order]
        one = f"{model}.builder()" + "".join(calls) + ".build()"
        if "\n" not in one and len(self.ind * lvl) + len(one) <= INLINE_MAX:
            return one
        pad = self.ind * (lvl + 1)
        return f"{model}.builder()\n" + "\n".join(pad + x for x in calls) + f"\n{pad}.build()"

    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            props, req = fields_of(k[1])
            return self.builder(k[1], [(f, x, kind(props[f])) for f, x in v.items()], req, lvl)
        if t == "map":
            self.imports.add("java.util.Map")
            items = [f"{jstr(f)}, {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return block("Map.of(", items, ")", self.ind, lvl, trailing=False)
        if t == "array":
            self.imports.add("java.util.List")
            return block("List.of(", [self.val(x, k[1], lvl + 1) for x in v], ")", self.ind, lvl,
                         trailing=False, inline_ok=not is_complex(k[1]))
        if t == "enum":
            self.imports.add(k[1])
            return f"{k[1]}.{enum_member(str(v), 'upper')}"
        if t == "datetime":
            self.imports.add("java.time.OffsetDateTime")
            return f"OffsetDateTime.parse({jstr(v)})"
        if t == "int64":
            return f"{num(v)}L"
        if t == "float":
            return f"{float(v)}"
        if t == "int":
            return num(v)
        if t == "bool":
            return "true" if v else "false"
        return jstr(v)

    def render(self):
        c = self.c
        op = c.op
        args = [jstr(c.path[p]) for p in op["path_params"]]
        extra = c.query_fields() + c.body_fields()
        if extra:
            req = fields_of(op["body"])[1] if op["body"] else []
            args.append(self.builder(c.request_class, [(f, v, k) for f, v, k, _ in extra], req, 1))
        call = block(f"supay.{op['group']}().{op['method']}(", args, ")", self.ind, 0, trailing=False,
                     inline_sep=", ")
        out: list[str] = []
        rtype = op["response"]
        if c.result == "errors":
            self.imports |= {"dev.supay.core.SupayApiException", rtype}
            out += ["try {", f"    {rtype} {c.var} = {call};", f"    System.out.println({c.var}.getStatus());",
                    "} catch (SupayApiException e) {",
                    '    System.out.println(e.statusCode() + " " + e.body()); // 404 {error={code=..., message=...}}',
                    "}"]
        elif c.result == "options":
            self.imports |= {"dev.supay.core.RequestOptions", rtype}
            call = call[:-1] + ", RequestOptions.builder().timeout(30).build())"
            out += [f"{rtype} {c.var} = {call};", f"System.out.println({c.var}.getStatus());"]
        elif c.result == "file":
            self.imports |= {"java.io.InputStream", "java.nio.file.Files", "java.nio.file.Paths",
                             "java.nio.file.StandardCopyOption"}
            out += [f"try (InputStream file = {call}) {{",
                    f'    Files.copy(file, Paths.get("{c.filename}"), StandardCopyOption.REPLACE_EXISTING);', "}"]
        elif c.result == "list":
            it = item_type(op)
            self.imports.add(it)
            getters = ' + " " + '.join(f"{c.var}.get{pascal(f)}()" for f in c.fields)
            out += [f"for ({it} {c.var} : {call}) {{", f"    System.out.println({getters});", "}"]
        else:
            self.imports.add(rtype)
            out.append(f"{rtype} {c.var} = {call};")
            if c.result == "switch":
                out += ["", f"switch ({c.var}.getStatus().getEnumValue()) {{"]
                for statuses, note in c.cases:
                    out += [f"    case {st}:" for st in statuses] + [f"        // {note}", "        break;"]
                out += ["    default:", "        break;", "}"]
            elif c.result == "invoice":
                out.append(f'System.out.println({c.var}.getId() + " " + {c.var}.getStatus());')
            else:
                out.append(f"System.out.println({c.var});")
        imps = sorted({i if "." in i else java_import(i) for i in self.imports} | {"dev.supay.Supay"})
        head = [f"import {i};" for i in imps]
        return "\n".join(head + ["", 'Supay supay = Supay.builder().apiKey(System.getenv("SUPAY_API_KEY")).build();', ""] + out)


# ------------------------------------------------------------------------ .NET
class CS(Lang):
    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            props, _ = fields_of(k[1])
            items = [f"{pascal(f)} = {self.val(x, kind(props[f]), lvl + 1)}" for f, x in v.items()]
            return self.init(f"new {k[1]}", items, lvl, not any(is_complex(kind(props[f])) for f in v))
        if t == "map":
            items = [f"[{jstr(f)}] = {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return self.init("new Dictionary<string, object?>", items, lvl, False)
        if t == "array":
            sub = k[1]
            typ = sub[1] if sub[0] in ("model", "enum") else {"string": "string", "int": "int",
                                                               "float": "double"}.get(sub[0], "object")
            return self.init(f"new List<{typ}>", [self.val(x, sub, lvl + 1) for x in v], lvl,
                             not is_complex(sub))
        if t == "enum":
            return f"{k[1]}.{enum_member(str(v), 'pascal')}"
        if t == "datetime":
            return f"DateTime.Parse({jstr(v)})"
        if t in ("int", "int64", "float"):
            return num(v)
        if t == "bool":
            return "true" if v else "false"
        return jstr(v)

    def init(self, head, items, lvl, inline_ok):
        if not items:
            return head + "()"
        return block(head + "\n" + self.ind * lvl + "{", items, "}", self.ind, lvl,
                     inline_open=head + " { ", inline_close=" }", inline_ok=inline_ok)

    def render(self):
        c = self.c
        op = c.op
        args = ""
        if c.has_params:
            items = [f"{pascal(f)} = {self.val(v, k, 1)}" for f, v, k, _ in
                     c.path_fields() + c.query_fields() + c.body_fields()]
            args = self.init(f"new {c.request_class}", items, 0,
                             not any(is_complex(k) for _, _, k, _ in c.body_fields()))
        call = f"await supay.{pascal(op['group'])}.{pascal(op['method'])}Async({args})"
        out: list[str] = []
        if c.result == "errors":
            out += ["try", "{", f"    var {c.var} = {call};", f"    Console.WriteLine({c.var}.Status);", "}",
                    "catch (SupayApiException e)", "{",
                    '    Console.WriteLine($"{e.StatusCode} {e.Body}"); // 404 y el cuerpo del error', "}"]
        elif c.result == "options":
            call = call[:-1] + ", new RequestOptions { Timeout = TimeSpan.FromSeconds(30), MaxRetries = 2 })"
            out += [f"var {c.var} = {call};", f"Console.WriteLine({c.var}.Status);"]
        elif c.result == "file":
            out += [f"await using var file = {call};",
                    f'await using var output = File.Create("{c.filename}");',
                    "await file.CopyToAsync(output);"]
        elif c.result == "list":
            loop = "await foreach" if op["paged"] else "foreach"
            printed = " ".join("{" + f"{c.var}.{pascal(f)}" + "}" for f in c.fields)
            out += [f"var {c.var}s = {call};", "", f"{loop} (var {c.var} in {c.var}s)", "{",
                    f'    Console.WriteLine($"{printed}");', "}"]
        elif c.result == "switch":
            enum = op["response"] + "Status"
            out += [f"var {c.var} = {call};", "", f"switch ({c.var}.Status.Value)", "{"]
            for statuses, note in c.cases:
                out += [f"    case {enum}.Values.{enum_member(st, 'pascal')}:" for st in statuses]
                out += [f"        // {note}", "        break;"]
            out.append("}")
        elif c.result == "invoice":
            out += [f"var {c.var} = {call};", f'Console.WriteLine($"{{{c.var}.Id}} {{{c.var}.Status}}");']
        else:
            out += [f"var {c.var} = {call};", f"Console.WriteLine({c.var});"]
        return "\n".join(["using SupaySdk;", "", 'var supay = new Supay(Environment.GetEnvironmentVariable("SUPAY_API_KEY"));', ""] + out)


# ------------------------------------------------------------------------ Ruby
class RB(Lang):
    ind = "  "

    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            props, _ = fields_of(k[1])
            items = [f"{snake(f)}: {self.val(x, kind(props[f]), lvl + 1)}" for f, x in v.items()]
            return block("{", items, "}", self.ind, lvl, inline_open="{ ", inline_close=" }",
                         inline_ok=not any(is_complex(kind(props[f])) for f in v))
        if t == "map":
            items = [f"{jstr(f)} => {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return block("{", items, "}", self.ind, lvl, inline_open="{ ", inline_close=" }")
        if t == "array":
            return block("[", [self.val(x, k[1], lvl + 1) for x in v], "]", self.ind, lvl,
                         inline_ok=not is_complex(k[1]))
        if t in ("int", "int64", "float"):
            return num(v)
        if t == "bool":
            return "true" if v else "false"
        return jstr(v)

    def render(self):
        c = self.c
        op = c.op
        fields = c.path_fields() + c.query_fields() + c.body_fields()
        args = [f"{snake(f)}: {self.val(v, k, 1)}" for f, v, k, _ in fields]
        fn = f"supay.{snake(op['group'])}.{snake(op['method'])}"
        call = block(fn + "(", args, ")", self.ind, 0, inline_ok=not any(is_complex(k) for _, _, k, _ in fields)) \
            if args else fn
        out: list[str] = []
        if c.result == "errors":
            out += ["begin", f"  {c.var} = {call}", f"  puts {c.var}.status",
                    "rescue Supay::Errors::ResponseError => e", '  puts "#{e.code} #{e.message}" # 404 y el mensaje', "end"]
        elif c.result == "options":
            call = call[:-1] + ", request_options: { timeout_in_seconds: 30 })"
            out += [f"{c.var} = {call}", f"puts {c.var}.status"]
        elif c.result == "file":
            out.append(f'File.binwrite("{c.filename}", {call})')
        elif c.result == "list":
            v = snake(c.var)
            # El SDK de Ruby deja como hashes las respuestas que son un arreglo sin envoltorio.
            access = (lambda f: f'{v}["{f}"]') if not op["paged"] else (lambda f: f"{v}.{snake(f)}")
            printed = " ".join("#{" + access(f) + "}" for f in c.fields)
            out += [f"{call}.each do |{v}|", f'  puts "{printed}"', "end"]
        elif c.result == "switch":
            out += [f"{c.var} = {call}", "", f"case {c.var}.status"]
            for statuses, note in c.cases:
                out += ["when " + ", ".join(f'"{st}"' for st in statuses), f"  # {note}"]
            out.append("end")
        elif c.result == "invoice":
            out += [f"{c.var} = {call}", f'puts "#{{{c.var}.id}} #{{{c.var}.status}}"']
        else:
            v = snake(c.var)
            out += [f"{v} = {call}", f"puts {v}.to_h"]
        return "\n".join(['require "supay"', "", 'supay = Supay.new(api_key: ENV.fetch("SUPAY_API_KEY"))', ""] + out)


# ------------------------------------------------------------------------- PHP
PHP_SRC = SDKS / "php" / "src"


def php_import(name: str) -> str:
    hits = list(PHP_SRC.rglob(f"{name}.php"))
    if len(hits) != 1:
        raise SystemExit(f"PHP: no encuentro la clase {name} ({len(hits)} resultados)")
    return "Supay\\" + "\\".join(hits[0].relative_to(PHP_SRC).with_suffix("").parts)


class PHP(Lang):
    def val(self, v, k, lvl):
        t = k[0]
        if t == "model":
            self.imports.add(k[1])
            props, _ = fields_of(k[1])
            items = [f"'{f}' => {self.val(x, kind(props[f]), lvl + 1)}" for f, x in v.items()]
            return block(f"new {k[1]}([", items, "])", self.ind, lvl,
                         inline_ok=not any(is_complex(kind(props[f])) for f in v))
        if t == "map":
            items = [f"'{f}' => {self.val(x, guess_kind(x), lvl + 1)}" for f, x in v.items()]
            return block("[", items, "]", self.ind, lvl)
        if t == "array":
            return block("[", [self.val(x, k[1], lvl + 1) for x in v], "]", self.ind, lvl,
                         inline_ok=not is_complex(k[1]))
        if t == "datetime":
            self.imports.add("DateTime")
            return f"new DateTime({self.s(v)})"
        if t in ("int", "int64", "float"):
            return num(v)
        if t == "bool":
            return "true" if v else "false"
        return self.s(v)

    @staticmethod
    def s(v) -> str:
        return "'" + str(v).replace("\\", "\\\\").replace("'", "\\'") + "'"

    def render(self):
        c = self.c
        op = c.op
        args = [self.s(c.path[p]) for p in op["path_params"]]
        extra = c.query_fields() + c.body_fields()
        if extra:
            self.imports.add(c.request_class)
            items = [f"'{f}' => {self.val(v, k, 2)}" for f, v, k, _ in extra]
            args.append(block(f"new {c.request_class}([", items, "])", self.ind, 1,
                              inline_ok=not any(is_complex(k) for _, _, k, _ in extra)))
        call = block(f"$supay->{op['group']}->{op['method']}(", args, ")", self.ind, 0)
        out: list[str] = []
        if c.result == "errors":
            self.imports.add("Supay\\Exceptions\\SupayApiException")
            out += ["try {", f"    ${c.var} = {call};", f"    echo ${c.var}->getStatus(), PHP_EOL;",
                    "} catch (SupayApiException $e) {",
                    "    echo $e->getCode(), ' ', json_encode($e->getBody()), PHP_EOL; // 404 y el cuerpo del error", "}"]
        elif c.result == "options":
            call = call[:-1] + ", options: ['timeout' => 30.0, 'maxRetries' => 2])"
            out += [f"${c.var} = {call};", f"echo ${c.var}->getStatus(), PHP_EOL;"]
        elif c.result == "file":
            out.append(f"file_put_contents('{c.filename}', {call});")
        elif c.result == "list":
            printed = ", ' ', ".join(f"${c.var}->get{pascal(f)}()" for f in c.fields)
            out += [f"foreach ({call} as ${c.var}) {{", f"    echo {printed}, PHP_EOL;", "}"]
        elif c.result == "switch":
            out += [f"${c.var} = {call};", "", f"switch (${c.var}->getStatus()) {{"]
            for statuses, note in c.cases:
                out += [f"    case '{st}':" for st in statuses] + [f"        // {note}", "        break;"]
            out.append("}")
        elif c.result == "invoice":
            out += [f"${c.var} = {call};", f"echo ${c.var}->getId(), ' ', ${c.var}->getStatus(), PHP_EOL;"]
        else:
            out += [f"${c.var} = {call};", f"echo ${c.var}, PHP_EOL;"]
        uses = sorted({i if i == "DateTime" or "\\" in i else php_import(i) for i in self.imports} | {"Supay\\Supay"})
        return "\n".join(["<?php", ""] + [f"use {u};" for u in uses] + ["", "$supay = new Supay(apiKey: getenv('SUPAY_API_KEY'));", ""] + out)


# ------------------------------------------------------------------------ cURL
def render_curl(c: Call) -> str:
    op = c.op
    path = op["path"]
    for p in op["path_params"]:
        path = path.replace("{" + p + "}", str(c.path[p]))
    lines = [f"curl {BASE_URL}{path}"]
    if op["http"] == "GET" and c.query:
        lines[0] = f"curl -G {BASE_URL}{path}"
    elif op["http"] != "GET" and not c.body:
        lines[0] = f"curl -X {op['http']} {BASE_URL}{path}"
    elif c.query:
        lines[0] += "?" + "&".join(f"{k}={v}" for k, v in c.query.items())
    if op["auth"]:
        lines.append(f'-H "{API_KEY_HEADER}: ${API_KEY_ENV}"')
    if op["http"] == "GET":
        for k, v in c.query.items():
            v = num(v) if isinstance(v, (int, float)) else str(v)
            flag = "-d" if re.fullmatch(r"[\w.,:-]+", v) else "--data-urlencode"
            lines.append(f'{flag} "{k}={v}"' if flag != "-d" else f"-d {k}={v}")
    if c.body:
        lines.append('-H "Content-Type: application/json"')
        body = json.dumps(c.body, ensure_ascii=False, indent=2).replace("\n", "\n  ")
        lines.append("-d '" + body.replace("'", "'\\''") + "'")
    if c.result == "file":
        lines.append(f"-o {c.filename}")
    if c.result == "options":
        lines[0] = lines[0].replace("curl ", "curl --max-time 30 --retry 2 ", 1)
    if c.result == "errors":
        lines[0] = lines[0].replace("curl ", "curl --fail-with-body ", 1)
        return ("# --fail-with-body: si la API responde 4xx o 5xx, curl termina con error\n"
                "# y muestra el cuerpo con el detalle (code, message, field...).\n" + " \\\n  ".join(lines))
    return " \\\n  ".join(lines)


RENDERERS = {"ts": TS, "py": PY, "go": GO, "java": JAVA, "cs": CS, "rb": RB, "php": PHP}


def render(name: str, ex: dict) -> dict[str, str]:
    c = Call(name, ex)
    out = {"curl": render_curl(c)}
    for lang, cls in RENDERERS.items():
        out[lang] = cls(c).render()
    return out


def codeblocks(snips: dict[str, str]) -> str:
    parts = ["<CodeBlocks>"]
    for lang, fence, title in LANGS:
        parts.append(f'```{fence} title="{title}"\n{snips[lang]}\n```')
    parts.append("</CodeBlocks>")
    return "\n\n".join(parts)


MARK = re.compile(
    r"(?P<indent>[ \t]*)\{/\* <snippet (?P<name>[\w-]+)(?: lang=(?P<lang>\w+))?> \*/\}\n"
    r"(?:(?![ \t]*\{/\* </?snippet[ >])[^\n]*\n)*"  # líneas que no son otro marcador
    r"[ \t]*\{/\* </snippet> \*/\}")


def methods_table(lang: str) -> str:
    """Tabla de recursos y métodos con los nombres de cada lenguaje."""
    groups: dict[str, list[str]] = {}
    for op in OPS.values():
        groups.setdefault(op["group"], []).append(op["method"])
    order = ["invoices", "siat", "catalogs", "pos", "branches", "system"]
    resource = {
        "ts": lambda g: f"supay.{g}", "py": lambda g: f"supay.{snake(g)}", "go": lambda g: f"client.{go_name(g)}",
        "java": lambda g: f"supay.{g}()", "cs": lambda g: f"supay.{pascal(g)}", "rb": lambda g: f"supay.{snake(g)}",
        "php": lambda g: f"$supay->{g}",
    }[lang]
    method = {
        "ts": lambda m: m, "py": snake, "go": go_name, "java": lambda m: m, "cs": lambda m: pascal(m) + "Async",
        "rb": snake, "php": lambda m: m,
    }[lang]
    rows = ["| Recurso | Métodos |", "| --- | --- |"]
    for g in sorted(groups, key=lambda g: order.index(g) if g in order else len(order)):
        rows.append(f"| `{resource(g)}` | " + ", ".join(f"`{method(m)}`" for m in groups[g]) + " |")
    return "\n".join(rows)


def single(snips: dict[str, str], lang: str) -> str:
    """Un solo bloque de código (para las páginas de cada SDK)."""
    fence = next(f for k, f, _ in LANGS if k == lang)
    return f"```{fence}\n{snips[lang]}\n```"

# Bloques fijos (no salen del contrato).
STATIC = {
    "install": {
        "curl": "# cURL ya viene instalado en macOS, Linux y Windows 10 o superior.\ncurl --version",
        "ts": "npm install supay",
        "py": "pip install supay",
        "go": "go get github.com/supay8/supay-go",
        "java": "// build.gradle\nimplementation(\"dev.supay:supay:0.1.0\")",
        "cs": "dotnet add package Supay",
        "rb": "bundle add supay",
        "php": "composer require supay/supay guzzlehttp/guzzle",
    },
    "client": {
        "curl": "curl https://api.supay.dev/v1/pos \\\n  -H \"X-API-Key: $SUPAY_API_KEY\"",
        "ts": 'import { Supay } from "supay";\n\nconst supay = new Supay({\n  apiKey: process.env.SUPAY_API_KEY,\n  // Solo si usas tu propio servidor (por defecto, Supay Cloud):\n  baseUrl: "http://localhost:8081",\n});',
        "py": 'import os\n\nfrom supay import Supay\n\nsupay = Supay(\n    api_key=os.environ["SUPAY_API_KEY"],\n    # Solo si usas tu propio servidor (por defecto, Supay Cloud):\n    base_url="http://localhost:8081",\n)',
        "go": 'import (\n\t"os"\n\n\t"github.com/supay8/supay-go/client"\n\t"github.com/supay8/supay-go/option"\n)\n\nclient := client.New(\n\toption.WithAPIKey(os.Getenv("SUPAY_API_KEY")),\n\t// Solo si usas tu propio servidor (por defecto, Supay Cloud):\n\toption.WithBaseURL("http://localhost:8081"),\n)',
        "java": 'import dev.supay.Supay;\n\nSupay supay = Supay.builder()\n    .apiKey(System.getenv("SUPAY_API_KEY"))\n    // Solo si usas tu propio servidor (por defecto, Supay Cloud):\n    .url("http://localhost:8081")\n    .build();',
        "cs": 'using SupaySdk;\n\nvar supay = new Supay(\n    Environment.GetEnvironmentVariable("SUPAY_API_KEY"),\n    // Solo si usas tu propio servidor (por defecto, Supay Cloud):\n    new ClientOptions { BaseUrl = "http://localhost:8081" }\n);',
        "rb": 'require "supay"\n\nsupay = Supay.new(\n  api_key: ENV.fetch("SUPAY_API_KEY"),\n  # Solo si usas tu propio servidor (por defecto, Supay Cloud):\n  base_url: "http://localhost:8081",\n)',
        "php": "<?php\n\nuse Supay\\Supay;\n\n$supay = new Supay(\n    apiKey: getenv('SUPAY_API_KEY'),\n    // Solo si usas tu propio servidor (por defecto, Supay Cloud):\n    options: ['baseUrl' => 'http://localhost:8081'],\n);",
    },
}


def main(argv: list[str]) -> int:
    data = yaml.safe_load(EXAMPLES.read_text())["examples"]
    rendered = {n: render(n, ex) for n, ex in data.items()}
    dumpable = dict(rendered)
    rendered.update(STATIC)

    if argv[:1] == ["--dump"]:
        out = pathlib.Path(argv[1])
        ext = {"curl": "sh", "ts": "ts", "py": "py", "go": "go", "java": "java", "cs": "cs", "rb": "rb",
               "php": "php"}
        for n, snips in dumpable.items():
            for lang, code in snips.items():
                d = out / lang
                d.mkdir(parents=True, exist_ok=True)
                (d / f"{n}.{ext[lang]}").write_text(code + "\n")
        (out / "examples.json").write_text(json.dumps(
            {n: {"op": ex["op"], "http": OPS[ex["op"]]["http"], "path": OPS[ex["op"]]["path"],
                 "pathParams": ex.get("path", {}), "query": ex.get("query", {}), "body": ex.get("body"),
                 "result": ex.get("result", "print")} for n, ex in data.items()}, ensure_ascii=False, indent=2))
        return 0

    check = argv[:1] == ["--check"]
    used, stale = set(), []
    for page in sorted(PAGES.rglob("*.mdx")):
        text = page.read_text()

        def repl(m: re.Match) -> str:
            name, indent = m["name"], m["indent"]
            if name == "methods":
                used.add(name)
                body = methods_table(m["lang"])
                body = "\n".join((indent + ln) if ln else ln for ln in body.split("\n"))
                return f"{indent}{{/* <snippet methods lang={m['lang']}> */}}\n{body}\n{indent}{{/* </snippet> */}}"
            if name not in rendered:
                raise SystemExit(f"{page.relative_to(ROOT)}: el ejemplo '{name}' no existe en examples.yml")
            used.add(name)
            lang = m["lang"]
            if lang and lang not in rendered[name]:
                raise SystemExit(f"{page.relative_to(ROOT)}: lenguaje '{lang}' desconocido en '{name}'")
            body = single(rendered[name], lang) if lang else codeblocks(rendered[name])
            body = "\n".join((indent + ln) if ln else ln for ln in body.split("\n"))
            tag = f"{name} lang={lang}" if lang else name
            return f"{indent}{{/* <snippet {tag}> */}}\n{body}\n{indent}{{/* </snippet> */}}"

        new = MARK.sub(repl, text)
        if new != text:
            stale.append(page.relative_to(ROOT))
            if not check:
                page.write_text(new)
    unused = sorted(set(rendered) - used - set(STATIC))
    used.discard("methods")
    if unused:
        print("Ejemplos sin usar en ninguna página:", ", ".join(unused))
    if check and stale:
        print("Ejemplos desactualizados en:", *stale, sep="\n  ")
        print("Ejecuta: python3 scripts/docs-snippets/generate.py")
        return 1
    print(f"{'Revisadas' if check else 'Actualizadas'} {len(stale) if not check else len(used)} "
          f"{'páginas' if not check else 'referencias'}; {len(used)} ejemplos en uso.")
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
