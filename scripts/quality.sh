#!/bin/sh

set -eu

echo '== SPEEL PRAHA local quality check =='
npm run lint
npm run build

# Only files git tracks or could add; ignored folders (node_modules, dist) are skipped.
duplicates=$(git ls-files --cached --others --exclude-standard -- '* 2' '* 2.*')
if [ -n "$duplicates" ]; then
  echo 'Accidental duplicate files found:'
  echo "$duplicates"
  exit 1
fi

echo 'Quality check passed.'
