#!/usr/bin/env bash
# Laravel 8.83 runs on PHP 8.1. The default php on this machine is 8.3.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")" && pwd)"
PHP81=""
if [ -x "F:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe" ]; then
  PHP81="F:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe"
elif command -v php >/dev/null 2>&1; then
  PHP81="$(command -v php)"
fi
echo "Using $PHP81"
cd "$ROOT"
"$PHP81" artisan serve --host=127.0.0.1 --port=8000
