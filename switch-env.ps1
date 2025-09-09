param($env)

# PRODEN Environment Switcher
# Usage: .\switch-env.ps1 [dev|staging|prod]

switch ($env) {
    "dev" {
        Write-Host "🔄 Switching to DEVELOPMENT environment..." -ForegroundColor Cyan
        git checkout develop
        if (Test-Path "config.dev.php") {
            Copy-Item config.dev.php config.php -Force
            Write-Host "✅ Switched to DEVELOPMENT environment" -ForegroundColor Green
            Write-Host "📍 Branch: develop" -ForegroundColor Gray
            Write-Host "🗄️  Database: proden_development (localhost)" -ForegroundColor Gray
            Write-Host "🐛 Debug mode: ENABLED" -ForegroundColor Gray
        } else {
            Write-Host "❌ config.dev.php not found!" -ForegroundColor Red
        }
    }
    "staging" {
        Write-Host "🔄 Switching to STAGING environment..." -ForegroundColor Cyan
        git checkout staging
        if (Test-Path "config.prod.php") {
            Copy-Item config.prod.php config.php -Force
            Write-Host "✅ Switched to STAGING environment" -ForegroundColor Yellow
            Write-Host "📍 Branch: staging" -ForegroundColor Gray
            Write-Host "⚠️  Remember to update config.php database settings for staging!" -ForegroundColor Yellow
            Write-Host "🗄️  Change db_name to 'proden_staging'" -ForegroundColor Yellow
        } else {
            Write-Host "❌ config.prod.php not found!" -ForegroundColor Red
        }
    }
    "prod" {
        Write-Host "🔄 Switching to PRODUCTION environment..." -ForegroundColor Cyan
        git checkout main
        if (Test-Path "config.prod.php") {
            Copy-Item config.prod.php config.php -Force
            Write-Host "✅ Switched to PRODUCTION environment" -ForegroundColor Red
            Write-Host "📍 Branch: main" -ForegroundColor Gray
            Write-Host "🗄️  Database: proden_production" -ForegroundColor Gray
            Write-Host "🛡️  Security: ENABLED" -ForegroundColor Gray
            Write-Host "⚠️  WARNING: You are now in PRODUCTION mode!" -ForegroundColor Red
        } else {
            Write-Host "❌ config.prod.php not found!" -ForegroundColor Red
        }
    }
    "status" {
        $currentBranch = git branch --show-current
        Write-Host "📊 Current Environment Status:" -ForegroundColor Cyan
        Write-Host "📍 Branch: $currentBranch" -ForegroundColor Gray
        
        if (Test-Path "config.php") {
            $configContent = Get-Content config.php -Raw
            if ($configContent -match "'environment'\s*=>\s*'([^']+)'") {
                $envName = $matches[1]
                Write-Host "🌍 Environment: $envName" -ForegroundColor Gray
            }
            if ($configContent -match "'db_name'\s*=>\s*'([^']+)'") {
                $dbName = $matches[1]
                Write-Host "🗄️  Database: $dbName" -ForegroundColor Gray
            }
        } else {
            Write-Host "❌ No config.php found!" -ForegroundColor Red
        }
        
        Write-Host ""
        Write-Host "Available commands:" -ForegroundColor White
        Write-Host "  .\switch-env.ps1 dev      - Switch to development" -ForegroundColor Gray
        Write-Host "  .\switch-env.ps1 staging  - Switch to staging" -ForegroundColor Gray
        Write-Host "  .\switch-env.ps1 prod     - Switch to production" -ForegroundColor Gray
    }
    default {
        Write-Host "🔧 PRODEN Environment Switcher" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "Usage: .\switch-env.ps1 [dev|staging|prod|status]" -ForegroundColor White
        Write-Host ""
        Write-Host "Environments:" -ForegroundColor White
        Write-Host "  dev      - Development environment (debug on, local DB)" -ForegroundColor Green
        Write-Host "  staging  - Staging environment (testing with prod-like settings)" -ForegroundColor Yellow
        Write-Host "  prod     - Production environment (secure, live database)" -ForegroundColor Red
        Write-Host "  status   - Show current environment status" -ForegroundColor Cyan
        Write-Host ""
        
        $currentBranch = git branch --show-current 2>$null
        if ($currentBranch) {
            Write-Host "Current branch: $currentBranch" -ForegroundColor Gray
        }
    }
}
