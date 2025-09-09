# PRODEN Deployment Guide

## Environment Strategy

### Two-Repository Approach (Recommended)

#### Production Repository: `proden-prod`
- **Purpose**: Live production system
- **Access**: Limited to production admins only
- **Updates**: Only stable, tested releases
- **Branch**: `main` (production-ready code only)

#### Development Repository: `proden-dev` 
- **Purpose**: Development and testing
- **Access**: Development team
- **Updates**: Daily development work
- **Branches**: `main`, `feature/*`, `hotfix/*`

## Setup Instructions

### Step 1: Create Both Repositories on GitHub

1. **Production Repository:**
   - Name: `proden-prod`
   - Visibility: **Private**
   - Description: "PRODEN Production - IT Assessment System"

2. **Development Repository:**
   - Name: `proden-dev` 
   - Visibility: **Private**
   - Description: "PRODEN Development - IT Assessment System"

### Step 2: Environment-Specific Configuration

#### Production Environment (`config.prod.php`)
```php
<?php
// Production Database Configuration
$config = [
    'db_host' => 'your-prod-server.com',
    'db_name' => 'proden_production',
    'db_user' => 'prod_user',
    'db_pass' => 'secure_prod_password',
    'environment' => 'production',
    'debug_mode' => false,
    'error_reporting' => false,
    'log_level' => 'error',
    'session_secure' => true,
    'base_url' => 'https://proden.yourcompany.com'
];
?>
```

#### Development Environment (`config.dev.php`)
```php
<?php
// Development Database Configuration
$config = [
    'db_host' => 'localhost',
    'db_name' => 'proden_development', 
    'db_user' => 'dev_user',
    'db_pass' => 'dev_password',
    'environment' => 'development',
    'debug_mode' => true,
    'error_reporting' => true,
    'log_level' => 'debug',
    'session_secure' => false,
    'base_url' => 'http://localhost/proden'
];
?>
```

### Step 3: Deployment Workflow

#### Development to Production Process:
1. **Develop** in `proden-dev` repository
2. **Test** thoroughly in development environment
3. **Create release** when features are stable
4. **Deploy** to `proden-prod` repository
5. **Update** production server

#### Git Workflow:
```bash
# Development work
git clone https://github.com/jaylab1995/proden-dev.git
cd proden-dev
git checkout -b feature/new-assessment-module
# ... make changes ...
git add .
git commit -m "Add new assessment module"
git push origin feature/new-assessment-module
# Create pull request

# Production deployment
git clone https://github.com/jaylab1995/proden-prod.git
cd proden-prod
git remote add dev https://github.com/jaylab1995/proden-dev.git
git fetch dev
git merge dev/main
git push origin main
```

## Option 2: Single Repository with Branches

### Branch Strategy:
- `main` - Production code
- `develop` - Development integration
- `feature/*` - New features
- `hotfix/*` - Production fixes

### Environment Configuration:
- Use environment variables or config switching
- Same codebase, different configurations

## Security Considerations

### Production Environment:
- ✅ SSL/HTTPS required
- ✅ Debug mode disabled  
- ✅ Error display disabled
- ✅ Secure session settings
- ✅ Database user with minimal permissions
- ✅ Regular backups
- ✅ Access logging

### Development Environment:
- ✅ Debug mode enabled
- ✅ Detailed error reporting
- ✅ Test database (never production data)
- ✅ Development tools accessible
- ✅ Relaxed security for testing

## Database Strategy

### Production Database:
- Name: `proden_production`
- User: Limited permissions (no DROP, CREATE)
- Backups: Daily automated backups
- Access: VPN or IP-restricted

### Development Database:
- Name: `proden_development`
- User: Full permissions for testing
- Data: Sample/anonymized data only
- Reset: Can be refreshed from production (anonymized)

## File Structure Example:

```
proden/
├── config/
│   ├── config.prod.php      # Production config
│   ├── config.dev.php       # Development config
│   └── config.example.php   # Template
├── scripts/
│   ├── deploy-prod.sh       # Production deployment
│   └── setup-dev.sh         # Development setup
└── docs/
    ├── DEPLOYMENT_GUIDE.md
    └── ENVIRONMENT_SETUP.md
```

## Quick Setup Commands

After creating both repositories:

```bash
# Setup development environment
git remote add prod https://github.com/jaylab1995/proden-prod.git
git remote add dev https://github.com/jaylab1995/proden-dev.git

# Push current code to development
git push dev main

# When ready for production
git push prod main
```
