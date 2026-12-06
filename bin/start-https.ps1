# RPLANTERZ local HTTPS via Cloudflare quick tunnel (camera / phone testing).
# Usage:  powershell -ExecutionPolicy Bypass -File .\bin\start-https.ps1
# Optional: -Port 8000

param(
    [int]$Port = 8000
)

$ErrorActionPreference = 'Stop'
$Root = Split-Path -Parent $PSScriptRoot
$Cloudflared = Join-Path $PSScriptRoot 'cloudflared.exe'
$LocalUrl = "http://127.0.0.1:$Port"

if (-not (Test-Path $Cloudflared)) {
    Write-Host "Missing cloudflared: $Cloudflared" -ForegroundColor Red
    Write-Host "Download from https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/"
    exit 1
}

Set-Location $Root

function Test-PortOpen([int]$TestPort) {
    try {
        $client = New-Object System.Net.Sockets.TcpClient
        $async = $client.BeginConnect('127.0.0.1', $TestPort, $null, $null)
        $ok = $async.AsyncWaitHandle.WaitOne(400)
        if ($ok -and $client.Connected) {
            $client.EndConnect($async) | Out-Null
            $client.Close()
            return $true
        }
        $client.Close()
    } catch {}
    return $false
}

Write-Host ""
Write-Host "RPLANTERZ HTTPS tunnel" -ForegroundColor Green
Write-Host "======================"
Write-Host "Local app:  $LocalUrl"
Write-Host "Cloudflare: quick tunnel -> public https://*.trycloudflare.com"
Write-Host ""

if (-not (Test-PortOpen $Port)) {
    Write-Host "Starting php artisan serve on 127.0.0.1:$Port ..." -ForegroundColor Cyan
    Start-Process -FilePath 'php' -ArgumentList @('artisan', 'serve', "--host=127.0.0.1", "--port=$Port") -WorkingDirectory $Root -WindowStyle Minimized
    $ready = $false
    for ($i = 0; $i -lt 30; $i++) {
        Start-Sleep -Milliseconds 400
        if (Test-PortOpen $Port) {
            $ready = $true
            break
        }
    }
    if (-not $ready) {
        Write-Host "Laravel did not start on port $Port." -ForegroundColor Red
        exit 1
    }
    Write-Host "Laravel is up." -ForegroundColor Green
} else {
    Write-Host "Laravel already listening on port $Port." -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Starting cloudflared... Copy the https://....trycloudflare.com URL below for phone/camera." -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop the tunnel (Laravel window stays open if it was started here)." -ForegroundColor DarkGray
Write-Host ""

& $Cloudflared tunnel --url $LocalUrl
