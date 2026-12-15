#!/usr/bin/env bash
# Copia un SDK de este repo a su repo propio y le pone el tag de versión.
# Lo usa .github/workflows/publish-sdks.yml para Go y PHP, que se instalan
# directo desde GitHub (Go) o desde Packagist leyendo GitHub (PHP).
#
# Uso: mirror-sdk.sh <carpeta> <owner/repo> <tag>
# Requiere TOKEN con permiso de escritura (Contents: write) en <owner/repo>.
set -euo pipefail

src="$1" repo="$2" tag="$3"
: "${TOKEN:?Falta el secret SDK_REPOS_TOKEN}"

work="$(mktemp -d)"
git clone --quiet "https://x-access-token:${TOKEN}@github.com/${repo}.git" "$work"

rsync -a --delete --exclude .git "$src"/ "$work"/

cd "$work"
git config user.name "github-actions[bot]"
git config user.email "41898282+github-actions[bot]@users.noreply.github.com"
git add -A
if git diff --cached --quiet; then
  echo "Sin cambios de código en $repo; solo se agrega el tag."
else
  git commit --quiet -m "Release $tag"
fi
git tag "$tag"
git push --quiet origin HEAD:main
git push --quiet origin "$tag"
echo "Publicado $repo@$tag"
