# PRODEN Branch-Based Environment Strategy

## 🌳 Branch Structure

### **`main`** - Production Environment
- **Purpose**: Live production code
- **Deployment**: Auto-deploy to production server
- **Protection**: Requires pull request approval
- **Configuration**: Use `config.prod.php`

### **`staging`** - Testing Environment  
- **Purpose**: Pre-production testing
- **Deployment**: Deploy to staging server for final testing
- **Configuration**: Use `config.prod.php` with staging database

### **`develop`** - Development Environment
- **Purpose**: Active development and integration
- **Deployment**: Local development servers
- **Configuration**: Use `config.dev.php`

### **`feature/*`** - Feature Branches
- **Purpose**: Individual feature development
- **Example**: `feature/new-assessment-module`
- **Merge into**: `develop` branch

## 🚀 Simple Workflow

### Daily Development:
```bash
# Switch to development
git checkout develop
cp config.dev.php config.php

# Create feature branch
git checkout -b feature/my-new-feature

# Make changes, test locally
git add .
git commit -m "Add new feature"

# Push feature branch
git push origin feature/my-new-feature

# Merge back to develop when done
git checkout develop
git merge feature/my-new-feature
git push origin develop
```

### Deploy to Staging:
```bash
# Merge develop to staging for testing
git checkout staging
git merge develop
cp config.prod.php config.php
# Edit config.php to use staging database
git push origin staging
```

### Deploy to Production:
```bash
# When staging tests pass
git checkout main
git merge staging
git push origin main
# Production server pulls from main branch
```

## 🔧 Environment Configuration

### Quick Environment Switch Script

Create `switch-env.sh`:
```bash
#!/bin/bash
case $1 in
  "dev")
    git checkout develop
    cp config.dev.php config.php
    echo "✅ Switched to DEVELOPMENT environment"
    ;;
  "staging")
    git checkout staging
    cp config.prod.php config.php
    echo "✅ Switched to STAGING environment"
    echo "⚠️  Remember to update database settings for staging"
    ;;
  "prod")
    git checkout main
    cp config.prod.php config.php
    echo "✅ Switched to PRODUCTION environment"
    ;;
  *)
    echo "Usage: ./switch-env.sh [dev|staging|prod]"
    echo "Current branch: $(git branch --show-current)"
    ;;
esac
```

### PowerShell Version (`switch-env.ps1`):
```powershell
param($env)

switch ($env) {
    "dev" {
        git checkout develop
        Copy-Item config.dev.php config.php
        Write-Host "✅ Switched to DEVELOPMENT environment" -ForegroundColor Green
    }
    "staging" {
        git checkout staging
        Copy-Item config.prod.php config.php
        Write-Host "✅ Switched to STAGING environment" -ForegroundColor Yellow
        Write-Host "⚠️  Remember to update database settings for staging" -ForegroundColor Yellow
    }
    "prod" {
        git checkout main
        Copy-Item config.prod.php config.php
        Write-Host "✅ Switched to PRODUCTION environment" -ForegroundColor Red
    }
    default {
        Write-Host "Usage: .\switch-env.ps1 [dev|staging|prod]"
        Write-Host "Current branch: $(git branch --show-current)"
    }
}
```

## 📋 Branch Protection Rules (GitHub Settings)

### Main Branch Protection:
- ✅ Require pull request reviews
- ✅ Require status checks to pass
- ✅ Require branches to be up to date
- ✅ Restrict pushes to main

### Staging Branch:
- ✅ Require pull request from develop
- ✅ Allow direct pushes for hotfixes

## 🗄️ Database Strategy Per Branch

### Development (`develop` branch):
- Database: `proden_development`
- Config: `config.dev.php`
- Data: Test data, can be reset anytime

### Staging (`staging` branch):
- Database: `proden_staging`
- Config: `config.prod.php` (modified for staging DB)
- Data: Copy of production data (anonymized)

### Production (`main` branch):
- Database: `proden_production`
- Config: `config.prod.php`
- Data: Live production data

## 🔄 Deployment Commands

### Start Development:
```bash
git checkout develop
cp config.dev.php config.php
```

### Ready for Testing:
```bash
git checkout staging
git merge develop
cp config.prod.php config.php
# Edit database name to staging
```

### Deploy to Production:
```bash
git checkout main
git merge staging
git push origin main
# Production server auto-deploys
```

## 🛡️ Safety Features

### Before Production Deploy:
1. ✅ All tests pass on staging
2. ✅ Code review completed
3. ✅ Database migrations tested
4. ✅ Backup production database
5. ✅ Rollback plan ready

### Hotfix Process:
```bash
# Emergency production fix
git checkout main
git checkout -b hotfix/critical-bug-fix

# Make minimal fix
git add .
git commit -m "Hotfix: Fix critical bug"

# Deploy immediately
git checkout main
git merge hotfix/critical-bug-fix
git push origin main

# Backport to other branches
git checkout develop
git merge hotfix/critical-bug-fix
git push origin develop
```

This is **much simpler** than separate repositories and gives you all the benefits of different environments!
