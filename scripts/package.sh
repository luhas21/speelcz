#!/bin/sh
# Create speelcz-theme-<version>.zip with the version written into style.css.
# Run "npm run build" first.
set -eu

version=${1:?usage: package.sh <version>}
rm -rf build/package
mkdir -p build/package
cp -R theme/speelcz build/package/speelcz
sed -i.bak "s/^Version: .*/Version: ${version}/" build/package/speelcz/style.css
rm build/package/speelcz/style.css.bak
(cd build/package && zip -qr "../../speelcz-theme-${version}.zip" speelcz -x '*/.DS_Store')
echo "speelcz-theme-${version}.zip"
