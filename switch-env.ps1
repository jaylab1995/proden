param($env)

if ($env -eq "dev") {
    Write-Host "Switching to DEV..." -ForegroundColor Green
    git checkout develop
    Copy-Item config.dev.php config.php -Force
    Write-Host "✅ Development environment ready" -ForegroundColor Green
}
elseif ($env -eq "staging") {
    Write-Host "Switching to STAGING..." -ForegroundColor Yellow
    git checkout staging
    Copy-Item config.prod.php config.php -Force
    Write-Host "✅ Staging environment ready" -ForegroundColor Yellow
    Write-Host "⚠️  Update config.php database to 'proden_staging'" -ForegroundColor Yellow
}
else {
    Write-Host "Usage: .\switch-env.ps1 [dev|staging]"
    Write-Host "  dev     - Development branch"
    Write-Host "  staging - Staging branch"
    $currentBranch = git branch --show-current 2>$null
    if ($currentBranch) {
        Write-Host "Current: $currentBranch"
    }
}
