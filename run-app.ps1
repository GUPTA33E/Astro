# AstroVision Application Startup Script (PowerShell)

Write-Host ""
Write-Host "============================================"
Write-Host "AstroVision Development Server Setup"
Write-Host "============================================"
Write-Host ""

# Check if PHP is installed
$phpCheck = Get-Command php -ErrorAction SilentlyContinue

if (-not $phpCheck) {
    Write-Host "ERROR: PHP is not installed or not in PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP 8.0+ first:" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Option 1: Windows PHP Download"
    Write-Host "  Visit: https://windows.php.net/download/"
    Write-Host "  Download: PHP 8.2 or 8.1 (Thread Safe version recommended)"
    Write-Host "  Extract to: C:\php"
    Write-Host "  Add to PATH: C:\php"
    Write-Host ""
    Write-Host "Option 2: XAMPP (Easiest - includes Apache, PHP, MySQL)"
    Write-Host "  Visit: https://www.apachefriends.org/"
    Write-Host "  Download and install XAMPP"
    Write-Host "  It will automatically add PHP to PATH"
    Write-Host ""
    Write-Host "Option 3: Laragon (Modern development environment)"
    Write-Host "  Visit: https://laragon.org/"
    Write-Host "  Download and install Laragon"
    Write-Host ""
    Write-Host "After installation, restart your terminal and run this script again."
    Write-Host ""
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host "✓ PHP found: " -ForegroundColor Green -NoNewline
php -v | Select-Object -First 1

Write-Host ""
Write-Host "Starting development server..." -ForegroundColor Green
Write-Host ""
Write-Host "Access the application at:" -ForegroundColor Cyan
Write-Host "  http://localhost:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press Ctrl+C to stop the server"
Write-Host ""

# Get the directory of this script
$scriptDir = Split-Path -Parent -Path $MyInvocation.MyCommand.Definition

# Start PHP built-in server with routing support
Set-Location $scriptDir
php -S localhost:8000 -t public public/router.php

Read-Host "Press Enter to exit"
