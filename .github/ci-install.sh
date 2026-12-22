#!/usr/bin/env bash
set -euo pipefail

# Keep the full runtime matrix without installing vulnerable legacy PDF renderers.
php_version=$(php -r 'echo PHP_VERSION_ID;')
if (( php_version < 70400 )); then
    composer remove --dev --no-update dompdf/dompdf
fi
if (( php_version < 80200 )); then
    composer remove --dev --no-update tecnickcom/tcpdf
fi
composer install --ansi --prefer-dist --no-interaction --no-progress
