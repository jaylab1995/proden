# PRODEN File Organization Guide

## 📂 Quick Navigation

### 🚀 **Want to start development?**
```bash
# Use these commands from project root
scripts\switch-env.ps1 dev      # Switch to development
scripts\switch-env.ps1 staging  # Switch to staging
scripts\deploy.ps1 github       # Push to GitHub
scripts\deploy.ps1 prod         # Deploy to production
```

### 📁 **Looking for specific files?**

**Core Application Files:**
- `home/` - Main dashboard
- `itassess/` - IT assessments
- `inventory/` - Equipment management
- `travel/` - Travel management
- `login.php` & `logout.php` - Authentication

**Configuration:**
- `config.dev.php` - Development settings
- `config.prod.php` - Production settings
- `config.php.example` - Configuration template

**API & Backend:**
- `api/v1/` - REST API endpoints
- `db/` - Database schemas

**Development Tools:**
- `scripts/` - Deployment scripts
- `debug/` - Debug and testing tools
- `tests/` - Test files

**Documentation:**
- `docs/` - All project documentation
- `README.md` - Project overview

### 🔧 **Development Workflow:**

1. **Start development:**
   ```bash
   scripts\switch-env.ps1 dev
   ```

2. **Make changes in appropriate folders:**
   - Frontend: `home/`, `itassess/`, `inventory/`, `travel/`
   - API: `api/v1/`
   - Database: `db/`

3. **Test your changes:**
   ```bash
   scripts\switch-env.ps1 staging
   ```

4. **Deploy when ready:**
   ```bash
   scripts\deploy.ps1 prod
   ```

### 📚 **Documentation Index:**

- `docs/DEPLOYMENT_GUIDE.md` - How to deploy
- `docs/ENVIRONMENT_SETUP.md` - Environment configuration
- `docs/BRANCH_STRATEGY.md` - Git workflow
- `docs/DATABASE_COMPATIBILITY_RESOLUTION.md` - Database issues

### 🛡️ **Security Note:**

These files are **automatically excluded** from Git (sensitive data):
- `config.php` - Contains database passwords
- `logs/` - Application logs
- `uploads/` - User uploaded files

## 📋 **Quick Commands Reference:**

```bash
# Environment switching
scripts\switch-env.ps1 dev      # Development mode
scripts\switch-env.ps1 staging  # Testing mode

# Git operations  
git status                      # Check current state
git add .                       # Stage all changes
git commit -m "Your message"    # Commit changes

# Deployment
scripts\deploy.ps1 github       # Push to GitHub
scripts\deploy.ps1 prod         # Deploy to production
```
