param(
    [Parameter(Mandatory = $true)]
    [string]$ThemeSlug,

    [Parameter(Mandatory = $true)]
    [string]$ThemePath,

    [string]$OutputDir = "c:\laragon\www\rezome\demos\releases"
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $ThemePath)) {
    throw "Theme path not found: $ThemePath"
}

$npmCmd = Get-Command npm.cmd -ErrorAction SilentlyContinue
if ($npmCmd -and (Test-Path (Join-Path $ThemePath "package.json"))) {
    Push-Location $ThemePath
    & npm.cmd run build
    Pop-Location
}

New-Item -ItemType Directory -Force -Path $OutputDir | Out-Null

$zipPath = Join-Path $OutputDir "$ThemeSlug.zip"
if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
}

$excludeNames = @("node_modules", ".git", "package-lock.json", "MAP.md.bak")
$tempRoot = Join-Path $env:TEMP "arash-helaleh-build-$ThemeSlug"
$tempTheme = Join-Path $tempRoot $ThemeSlug

if (Test-Path $tempRoot) {
    Remove-Item $tempRoot -Recurse -Force
}

New-Item -ItemType Directory -Path $tempTheme | Out-Null

Get-ChildItem -Path $ThemePath -Force | ForEach-Object {
    if ($excludeNames -contains $_.Name) {
        return
    }
    Copy-Item -Path $_.FullName -Destination (Join-Path $tempTheme $_.Name) -Recurse -Force
}

Compress-Archive -Path $tempTheme -DestinationPath $zipPath -Force
Remove-Item $tempRoot -Recurse -Force

Write-Host ""
Write-Host "Theme ZIP created:" -ForegroundColor Green
Write-Host $zipPath
