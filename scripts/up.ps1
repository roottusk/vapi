# Quick local spin-up for vAPI (Windows PowerShell)
Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"
Set-Location (Split-Path $PSScriptRoot -Parent)

Write-Host "Building and starting vAPI (docker compose)..."
docker compose up -d --build

Write-Host ""
Write-Host "App:        http://localhost:8888/vapi"
Write-Host "phpMyAdmin: http://localhost:8889"
Write-Host "MySQL:      localhost:3306 (user/pass vapi / vapi123456)"
Write-Host ""
Write-Host "Import Postman files from .\postman\"
Write-Host "Set Postman env host to localhost:8888"
