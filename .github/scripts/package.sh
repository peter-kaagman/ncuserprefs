#!/usr/bin/env bash
set -euo pipefail

cd ncuserprefs
composer validate --no-check-lock
find lib appinfo -name '*.php' -print0 | xargs -0 -r -n1 php -l
version=$(php -r 'echo simplexml_load_file("appinfo/info.xml")->version;')
test -n "$version"
if [[ ${GITHUB_EVENT_NAME:-} == release ]]; then
    [[ "$GITHUB_REF_NAME" == "v$version" ]] || { echo "Expected tag v$version"; exit 1; }
fi

# Nextcloud autoloads OCA classes. No third-party runtime libraries are needed.
mkdir -p build/artifacts
tar -czf build/artifacts/ncuserprefs.tar.gz -C .. \
    ncuserprefs/appinfo ncuserprefs/lib ncuserprefs/img ncuserprefs/LICENSE
tar -tzf build/artifacts/ncuserprefs.tar.gz > build/contents.txt
grep -Fx ncuserprefs/appinfo/info.xml build/contents.txt
grep -Fx ncuserprefs/lib/AppInfo/Application.php build/contents.txt
