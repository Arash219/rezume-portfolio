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

$resolvedPlugin = (Resolve-Path -LiteralPath $PluginPath).Path.TrimEnd('\', '/')
$excludeAny     = @("node_modules", ".git")
$excludeRoot    = @("vendor")
$excludeFiles   = @("package-lock.json", "MAP.md.bak", ".gitignore")

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, [System.IO.Compression.ZipArchiveMode]::Create)
try {
    $files = Get-ChildItem -LiteralPath $resolvedPlugin -Recurse -File -Force | Where-Object {
        $rel = $_.FullName.Substring($resolvedPlugin.Length).TrimStart('\', '/')
        $segments = $rel -split '[\\/]'
        if ($excludeRoot -contains $segments[0]) { return $false }
        foreach ($seg in $segments) {
            if ($excludeAny -contains $seg) { return $false }
        }
        if ($excludeFiles -contains $_.Name) { return $false }
        if ($_.Name -match '\.(bak|zip|rar|node)$') { return $false }
        return $true
    }

    foreach ($f in $files) {
        $relPosix  = $f.FullName.Substring($resolvedPlugin.Length).TrimStart('\', '/').Replace('\', '/')
        $entryName = "$PluginSlug/$relPosix"
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
            $zip,
            $f.FullName,
            $entryName,
            [System.IO.Compression.CompressionLevel]::Optimal
        ) | Out-Null
    }
} finally {
    $zip.Dispose()
}

Write-Host ""
Write-Host "POSIX-compliant Plugin ZIP created:" -ForegroundColor Green
Write-Host $zipPath
