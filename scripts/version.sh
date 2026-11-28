#!/bin/sh
# Print the next theme version, derived from the newest vX.Y.Z tag.
#   version.sh stage <run number>    next patch as X.Y.Z-stage.N
#   version.sh patch|minor|major     next stable version
set -eu

latest=$(git tag -l 'v[0-9]*' --sort=-v:refname | grep -E '^v[0-9]+\.[0-9]+\.[0-9]+$' | head -n 1)
latest=${latest:-v0.0.0}

IFS=. read -r major minor patch <<VERSION
${latest#v}
VERSION

case "${1:-}" in
  stage) echo "${major}.${minor}.$((patch + 1))-stage.${2:?run number is required}" ;;
  patch) echo "${major}.${minor}.$((patch + 1))" ;;
  minor) echo "${major}.$((minor + 1)).0" ;;
  major) echo "$((major + 1)).0.0" ;;
  *) echo 'usage: version.sh stage <run>|patch|minor|major' >&2; exit 1 ;;
esac
