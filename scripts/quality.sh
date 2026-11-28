#!/bin/sh

set -eu

echo '== SPEEL PRAHA local quality check =='
npm run lint
npm run build

duplicates=$(find . -type f -name '* 2.*' -not -path './.git/*' -not -path './node_modules/*')
if [ -n "$duplicates" ]; then
  echo 'Accidental duplicate files found:'
  echo "$duplicates"
  exit 1
fi

echo 'Quality check passed.'
