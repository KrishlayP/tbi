param(
    [string]$Destination = (Join-Path $PSScriptRoot '..\.backups')
)

$ErrorActionPreference = 'Stop'
$projectRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$destinationRoot = [System.IO.Path]::GetFullPath((Join-Path $projectRoot $Destination))

if (-not $destinationRoot.StartsWith($projectRoot, [System.StringComparison]::OrdinalIgnoreCase)) {
    throw 'Backup destination must stay inside the project directory.'
}

$timestamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$backupRoot = Join-Path $destinationRoot $timestamp
New-Item -ItemType Directory -Path $backupRoot -Force | Out-Null

$sourceArchive = Join-Path $backupRoot 'source.zip'
$sourceItems = Get-ChildItem $projectRoot -Force | Where-Object {
    $_.Name -notin @('.backups', 'vendor', 'node_modules', 'storage')
}
Compress-Archive -Path $sourceItems.FullName -DestinationPath $sourceArchive -CompressionLevel Optimal

$storagePath = Join-Path $projectRoot 'storage\app'
if (Test-Path $storagePath) {
    Compress-Archive -Path $storagePath -DestinationPath (Join-Path $backupRoot 'storage-app.zip') -CompressionLevel Optimal
}

Push-Location $projectRoot
try {
    & php artisan db:backup --help *> $null
    if ($LASTEXITCODE -eq 0) {
        Write-Warning 'A database backup command exists but was not run automatically. Use the project-specific command after verifying its destination.'
    } else {
        Write-Warning 'Database dump not created automatically. Use mysqldump/pg_dump with production credentials and store the encrypted dump off-server.'
    }
} finally {
    Pop-Location
}

Get-FileHash $sourceArchive, (Join-Path $backupRoot 'storage-app.zip') -Algorithm SHA256 -ErrorAction SilentlyContinue |
    Format-Table Path, Hash -AutoSize

Write-Output "Backup created at: $backupRoot"
