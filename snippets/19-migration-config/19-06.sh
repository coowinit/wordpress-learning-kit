#!/bin/sh
set -eu
# 仅预演。传入旧站和新站的完整 URL。
old=${1:?请提供旧站地址}
new=${2:?请提供新站地址}
wp search-replace "$old" "$new" --skip-columns=guid --dry-run
# 正式替换前先备份并核对预演结果。
# wp search-replace "$old" "$new" --skip-columns=guid
