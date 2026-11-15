<#
  Builds a ready-to-upload cPanel zip of this Laravel site.

  Usage (from the project folder, in PowerShell):
      .\deploy-cpanel.ps1 -AppUrl "https://your-domain.ro"

  Output: ..\cpanel-deploy\site.zip  (the source project is never modified,
  except for `npm run build`, which refreshes public/build).

  Upload site.zip into public_html (or the domain's folder), extract it, done.
  See DEPLOY.md for the cPanel steps.
#>
param(
    [Parameter(Mandatory = $true)] [string] $AppUrl,
    [string] $OutDir
)

$ErrorActionPreference = 'Stop'
$src   = Split-Path -Parent $MyInvocation.MyCommand.Path
if (-not $OutDir) { $OutDir = Join-Path (Split-Path $src -Parent) 'cpanel-deploy' }
$stage = Join-Path $OutDir 'site'
$zip   = Join-Path $OutDir 'site.zip'

function Step($n, $msg) { Write-Host "[$n/7] $msg" -ForegroundColor Cyan }
function Run($exe, [string[]] $argv) {
    & $exe @argv
    if ($LASTEXITCODE -ne 0) { throw "$exe $($argv -join ' ') failed (exit $LASTEXITCODE)" }
}

# 1. Front-end assets (needed by the Inertia pages that use @vite)
Step 1 'Building front-end assets'
Push-Location $src
try {
    if (-not (Test-Path 'node_modules')) { Run 'npm.cmd' @('ci') }
    Run 'npm.cmd' @('run', 'build')
} finally { Pop-Location }
if (Test-Path (Join-Path $src 'public\hot')) { Remove-Item (Join-Path $src 'public\hot') -Force }

# 2. Copy only what the server needs into a clean staging folder
Step 2 "Copying project to $stage"
if (Test-Path $OutDir) { Remove-Item $OutDir -Recurse -Force }
New-Item -ItemType Directory -Force $stage | Out-Null
$excludeDirs  = @('.git', '.github', '.idea', '.vscode', '.claude', 'node_modules', 'vendor', 'tests')
$excludeFiles = @('.env', '.env.backup', '.env.production', 'deploy-cpanel.ps1', 'DEPLOY.md',
                  'build-log.txt', 'deploy-log.txt', '.phpunit.result.cache', 'hot', 'database.sqlite')
robocopy $src $stage /E /NFL /NDL /NJH /NJS /NP /XD @($excludeDirs | % { Join-Path $src $_ }) /XF @excludeFiles | Out-Null
if ($LASTEXITCODE -ge 8) { throw "robocopy failed (exit $LASTEXITCODE)" }
$global:LASTEXITCODE = 0

# 3. Clean runtime leftovers (logs, compiled views, sessions, caches built on Windows)
Step 3 'Cleaning logs and caches'
$clean = @('storage\logs', 'storage\framework\views', 'storage\framework\sessions',
           'storage\framework\cache\data', 'bootstrap\cache')
foreach ($d in $clean) {
    $p = Join-Path $stage $d
    if (Test-Path $p) { Get-ChildItem $p -Force -Recurse -File | ? { $_.Name -ne '.gitignore' } | Remove-Item -Force }
}

# 4. Production .env (fresh APP_KEY, debug off)
Step 4 'Writing production .env'
$envText = Get-Content (Join-Path $src '.env.example') -Raw
$set = [ordered]@{
    'APP_NAME'       = '"BEST Courses in Spring 2027"'
    'APP_ENV'        = 'production'
    'APP_DEBUG'      = 'false'
    'APP_URL'        = $AppUrl.TrimEnd('/')
    'LOG_LEVEL'      = 'error'
    'SESSION_DRIVER' = 'file'
    'CACHE_STORE'    = 'file'
    'QUEUE_CONNECTION' = 'sync'
}
foreach ($k in $set.Keys) {
    $envText = [regex]::Replace($envText, "(?m)^$k=.*$", "$k=$($set[$k])")
}
Set-Content (Join-Path $stage '.env') $envText -NoNewline -Encoding ascii

# 5. Production PHP packages (no dev tools)
Step 5 'Installing production PHP packages'
Push-Location $stage
try {
    Run 'composer' @('install', '--no-dev', '--optimize-autoloader', '--no-interaction', '--no-progress')
    Run 'php' @('artisan', 'key:generate', '--force')
} finally { Pop-Location }

# 6. Fresh, empty SQLite database (no local test users)
Step 6 'Creating fresh database'
Push-Location $stage
try {
    New-Item -ItemType File (Join-Path $stage 'database\database.sqlite') -Force | Out-Null
    Run 'php' @('artisan', 'migrate', '--force', '--no-interaction')
    # Do NOT run config:cache here: it would bake Windows paths into the cache.
    Run 'php' @('artisan', 'optimize:clear')
    Get-ChildItem (Join-Path $stage 'storage\logs') -File | ? { $_.Name -ne '.gitignore' } | Remove-Item -Force
} finally { Pop-Location }

# 7. Zip with forward-slash paths (tar), so it extracts correctly on Linux
Step 7 "Zipping to $zip"
Push-Location $stage
try {
    $items = Get-ChildItem -Force -Name
    Run 'tar' (@('-a', '-c', '-f', $zip) + $items)
}
finally { Pop-Location }

$mb = [math]::Round((Get-Item $zip).Length / 1MB, 1)
Write-Host "DONE: $zip ($mb MB)" -ForegroundColor Green
