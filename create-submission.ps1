# Coalition WordPress Skills Test - Submission Packager
# Run AFTER completing WordPress install and database export.
#
# Prerequisites:
#   1. WordPress installed at http://coalitiontest.local
#   2. coalitiontest_db.sql exported to this folder (replace placeholder)
#   3. Theme activated, homepage configured

param(
    [string]$OutputZip = "e:\Webapps\project-horizon\coalition-wordpress-submission.zip"
)

$siteRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$sqlFile  = Join-Path $siteRoot "coalitiontest_db.sql"

if (-not (Test-Path $sqlFile)) {
    Write-Error "coalitiontest_db.sql not found. Export database first."
    exit 1
}

$sqlContent = Get-Content $sqlFile -Raw -ErrorAction SilentlyContinue
if ($sqlContent -match "Placeholder - Replace after") {
    Write-Error "coalitiontest_db.sql is still the placeholder. Export your real database first."
    exit 1
}

Write-Host "Creating submission zip..."
if (Test-Path $OutputZip) { Remove-Item $OutputZip -Force }

# Exclude temp/cache files from zip
$exclude = @('*.log', 'temp-wp', 'wordpress-latest.zip')
Compress-Archive -Path "$siteRoot\*" -DestinationPath $OutputZip -Force

$size = (Get-Item $OutputZip).Length / 1MB
Write-Host "Created: $OutputZip ($([math]::Round($size, 2)) MB)"

if ($size -gt 250) {
    Write-Warning "Zip exceeds 250 MB limit. Remove unnecessary files."
}
