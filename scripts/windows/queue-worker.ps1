$ErrorActionPreference = "Stop"
$AppPath = Split-Path -Parent (Split-Path -Parent $PSScriptRoot)
Set-Location $AppPath
php artisan queue:work database --queue=default,notifications,exports,media,zoho,backups --tries=3 --timeout=120 --sleep=3
