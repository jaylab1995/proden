param($action)

if ($action -eq "prod") {
    Write-Host "🚀 Deploying to PRODUCTION..." -ForegroundColor Red
    git checkout main
    git merge staging
    Write-Host "Pushing to production repository..." -ForegroundColor Yellow
    git push prod main
    Write-Host "✅ Deployed to production!" -ForegroundColor Green
}
elseif ($action -eq "github") {
    Write-Host "📤 Pushing to GitHub (proden)..." -ForegroundColor Cyan
    $currentBranch = git branch --show-current
    git push origin $currentBranch
    Write-Host "✅ Pushed $currentBranch to GitHub!" -ForegroundColor Green
}
else {
    Write-Host "PRODEN Deployment"
    Write-Host "Usage: .\deploy.ps1 [prod|github]"
    Write-Host "  prod   - Deploy staging to production"
    Write-Host "  github - Push current branch to GitHub"
}
