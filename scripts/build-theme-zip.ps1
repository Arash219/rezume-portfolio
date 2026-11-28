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

$resolvedTheme = (Resolve-Path -LiteralPath $ThemePath).Path.TrimEnd('\', '/')
$excludeAny    = @("node_modules", ".git")
$excludeRoot   = @("vendor")
$excludeFiles  = @("package-lock.json", "MAP.md.bak", ".gitignore")

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, [System.IO.Compression.ZipArchiveMode]::Create)
try {
    $files = Get-ChildItem -LiteralPath $resolvedTheme -Recurse -File -Force | Where-Object {
        $rel = $_.FullName.Substring($resolvedTheme.Length).TrimStart('\', '/')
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
        $relPosix  = $f.FullName.Substring($resolvedTheme.Length).TrimStart('\', '/').Replace('\', '/')
        $entryName = "$ThemeSlug/$relPosix"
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
Write-Host "POSIX-compliant Theme ZIP created:" -ForegroundColor Green
Write-Host $zipPath
