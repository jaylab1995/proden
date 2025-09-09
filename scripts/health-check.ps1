Write-Host "PRODEN System Status Check" -ForegroundColor Cyan

# Check current branch
$currentBranch = git branch --show-current
Write-Host "Current branch: $currentBranch" -ForegroundColor Yellow

# Check config file
if (Test-Path "config.php") {
    Write-Host "✅ config.php exists" -ForegroundColor Green
} else {
    Write-Host "❌ config.php missing!" -ForegroundColor Red
}

# Check important directories
$directories = @("api", "debug", "scripts", "docs")
foreach ($dir in $directories) {
    if (Test-Path $dir) {
        Write-Host "✅ $dir exists" -ForegroundColor Green
    } else {
        Write-Host "❌ $dir missing!" -ForegroundColor Red
    }
}

# Check API files
if (Test-Path "api\v1\itassess_view.php") {
    Write-Host "✅ Assessment API exists" -ForegroundColor Green
} else {
    Write-Host "❌ Assessment API missing!" -ForegroundColor Red
}

Write-Host ""
Write-Host "Quick Actions:" -ForegroundColor Cyan
Write-Host "  Switch to dev: scripts\switch-env.ps1 dev"
Write-Host "  Test at: http://localhost/proden/debug/system_check.php"
