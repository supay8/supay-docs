#!/usr/bin/env bash
# Genera los SDKs oficiales de Supay desde fern/supay-v1.openapi.yml.
#
# Cada SDK queda en sdks/<lenguaje> como un proyecto completo y publicable
# (manifiesto, tests, CI), no solo el código fuente.
#
# Uso:
#   ./scripts/generate-sdks.sh                  # los 4 SDKs
#   ./scripts/generate-sdks.sh ts python        # solo algunos
#   SDK_VERSION=1.2.0 ./scripts/generate-sdks.sh
#
# Requisitos: Fern CLI y Docker.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
FERN_DIR="$ROOT/fern"
SDKS_DIR="$ROOT/sdks"
VERSION="${SDK_VERSION:-0.1.0}"
ALL=(ts python go php)

# grupo de generators.yml -> carpeta en sdks/
dir_for() {
  case "$1" in
    ts) echo typescript ;;
    *) echo "$1" ;;
  esac
}

# Go y PHP se escriben directo en sdks/ (local-file-system ya trae go.mod y
# composer.json). El resto se genera como "preview" de su registro (npm, PyPI) para obtener el proyecto completo.
uses_preview() {
  case "$1" in
    go | php) return 1 ;;
    *) return 0 ;;
  esac
}

# En modo preview el generador de TypeScript deja vacío el nombre del paquete
# en el README ("npm i -s " e import from ""). Se completa aquí.
fix_readme() {
  local group="$1" dest="$2"
  if [ "$group" = ts ]; then
    sed -i -e 's#^npm i -s $#npm i -s @supay8/sdk#' -e 's# from "";# from "@supay8/sdk";#' \
      "$dest/README.md" "$dest/reference.md"
  fi
}

# El generador de Go trata el offset como número de página: empieza en 1 y suma 1
# por página, así que se salta el primer elemento y repite los demás. Supay usa
# offset = cantidad de elementos ya leídos, así que empezamos en 0 y avanzamos
# tantos como llegaron en la página.
fix_go() {
  local dir="$1" f
  while IFS= read -r f; do
    perl -0pi -e 's/\tnext := 1\n/\tnext := 0\n/g;
                  s/\t\tnext \+= 1\n(\t\tresults := response\.Get\w+\(\)\n)/$1\t\tnext += len(results)\n/g' "$f"
  done < <(grep -rl "NewOffsetPager(" "$dir" --include=client.go)
  if grep -rq "next := 1" "$dir" --include=client.go; then
    echo "fix_go: el generador cambió el código de paginación; revisa scripts/generate-sdks.sh" >&2
    exit 1
  fi
}

groups=("$@")
[ ${#groups[@]} -eq 0 ] && groups=("${ALL[@]}")

cd "$FERN_DIR"
fern check

for group in "${groups[@]}"; do
  dest="$SDKS_DIR/$(dir_for "$group")"
  echo "==> $group -> ${dest#"$ROOT"/} (v$VERSION)"

  if uses_preview "$group"; then
    tmp="$(mktemp -d)"
    fern generate --group "$group" --local --preview --force --version "$VERSION" --output "$tmp"
    # El generador escribe en una subcarpeta (fern-<lenguaje>-sdk).
    src="$(find "$tmp" -mindepth 1 -maxdepth 1 -type d | head -n 1)"
    [ -n "$src" ] || src="$tmp"
    mkdir -p "$dest"
    rsync -a --delete --exclude node_modules --exclude dist "$src"/ "$dest"/
    rm -rf "$tmp"
    fix_readme "$group" "$dest"
  else
    fern generate --group "$group" --local --force --version "$VERSION"
    [ "$group" = go ] && fix_go "$dest"
  fi
done

echo "Listo. SDKs en ${SDKS_DIR#"$ROOT"/}/"
