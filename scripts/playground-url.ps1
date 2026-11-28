param(
    [Parameter(Mandatory = $true)]
    [string]$BlueprintUrl
)

$encoded = [uri]::EscapeDataString($BlueprintUrl)
$url = "https://playground.wordpress.net/?blueprint-url=$encoded"

Write-Host ""
Write-Host "Playground URL (paste into sub_web in rezume):" -ForegroundColor Cyan
Write-Host $url
Write-Host ""

Set-Clipboard -Value $url
Write-Host "Copied to clipboard." -ForegroundColor Green
