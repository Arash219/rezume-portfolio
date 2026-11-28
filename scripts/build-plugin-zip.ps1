param(
    [Parameter(Mandatory = $true)]
    [string]$PluginSlug,

    [Parameter(Mandatory = $true)]
    [string]$PluginPath,

    [string]$OutputDir = "c:\laragon\www\rezome\demos\releases"
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $PluginPath)) {
    throw "Plugin path not found: $PluginPath"
}

New-Item -ItemType Directory -Force -Path $OutputDir | Out-Null

$zipPath = Join-Path $OutputDir "$PluginSlug.zip"
if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
}

$excludeDirs = @("node_modules", ".git", "vendor")
$tempRoot = Join-Path $env:TEMP "arash-helaleh-build-$PluginSlug"
$tempPlugin = Join-Path $tempRoot $PluginSlug

if (Test-Path $tempRoot) {
    Remove-Item $tempRoot -Recurse -Force
}

New-Item -ItemType Directory -Force -Path $tempPlugin | Out-Null

Get-ChildItem -Path $PluginPath -Force | ForEach-Object {
    if ($excludeDirs -contains $_.Name) {
        return
    }
    Copy-Item -Path $_.FullName -Destination (Join-Path $tempPlugin $_.Name) -Recurse -Force
}

Compress-Archive -Path $tempPlugin -DestinationPath $zipPath -Force
Remove-Item $tempRoot -Recurse -Force

Write-Host ""
Write-Host "Plugin ZIP created:" -ForegroundColor Green
Write-Host $zipPath
Write-Host ""
Write-Host "Next steps:"
Write-Host "1. Copy demos/plugin/blueprint.template.json to demos/$PluginSlug/blueprint.json"
Write-Host "2. Replace PLUGIN_NAME and PLUGIN_SLUG in the blueprint"
Write-Host "3. Upload releases/$PluginSlug.zip to GitHub repo arash-helaleh-demos"
