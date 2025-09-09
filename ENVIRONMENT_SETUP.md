# Environment Setup Scripts

## Quick Setup for Different Environments

### Development Environment Setup

```bash
# Clone development repository
git clone https://github.com/jaylab1995/proden-dev.git proden-dev
cd proden-dev

# Setup development configuration
cp config.dev.php config.php

# Create development database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS proden_development;"
mysql -u root -p -e "CREATE USER IF NOT EXISTS 'dev_user'@'localhost' IDENTIFIED BY 'dev_password';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON proden_development.* TO 'dev_user'@'localhost';"

# Import database structure
mysql -u dev_user -p proden_development < db/normalized_database_schema.sql
```

### Production Environment Setup

```bash
# Clone production repository
git clone https://github.com/jaylab1995/proden-prod.git proden-prod
cd proden-prod

# Setup production configuration
cp config.prod.php config.php
# Edit config.php with actual production values

# Create production database (run on production server)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS proden_production;"
mysql -u root -p -e "CREATE USER IF NOT EXISTS 'prod_user'@'localhost' IDENTIFIED BY 'secure_password';"
mysql -u root -p -e "GRANT SELECT, INSERT, UPDATE, DELETE ON proden_production.* TO 'prod_user'@'localhost';"

# Import database structure
mysql -u prod_user -p proden_production < db/normalized_database_schema.sql
```

## Environment Switching Script

Create a simple script to switch between environments:

```bash
#!/bin/bash
# switch-env.sh

if [ "$1" = "dev" ]; then
    echo "Switching to development environment..."
    cp config.dev.php config.php
    echo "Development environment activated"
elif [ "$1" = "prod" ]; then
    echo "Switching to production environment..."
    cp config.prod.php config.php
    echo "Production environment activated"
else
    echo "Usage: ./switch-env.sh [dev|prod]"
fi
```

## Deployment Process

### Development to Production Workflow:

1. **Develop and test** in development environment
2. **Commit changes** to development repository
3. **Create release branch** when ready for production
4. **Test thoroughly** in staging environment (optional)
5. **Merge to production** repository
6. **Deploy to production** server

### Commands:

```bash
# Development work
git add .
git commit -m "Add new feature"
git push origin develop

# Ready for production
git checkout main
git merge develop
git tag v2.0.1
git push origin main --tags

# Deploy to production repository
cd ../proden-prod
git remote add dev ../proden-dev
git fetch dev
git merge dev/main
git push origin main
```

## Configuration Management

### Environment Variables (Alternative Approach)

Instead of separate config files, you can use environment variables:

```php
<?php
// config.php - Single file approach

$config = [
    'db_host' => $_ENV['DB_HOST'] ?? 'localhost',
    'db_name' => $_ENV['DB_NAME'] ?? 'proden_development',
    'db_user' => $_ENV['DB_USER'] ?? 'dev_user',
    'db_pass' => $_ENV['DB_PASS'] ?? 'dev_password',
    'environment' => $_ENV['APP_ENV'] ?? 'development',
    'debug_mode' => $_ENV['DEBUG_MODE'] ?? true,
    'base_url' => $_ENV['BASE_URL'] ?? 'http://localhost/proden',
];
?>
```

### .env Files:

```bash
# .env.development
APP_ENV=development
DB_HOST=localhost
DB_NAME=proden_development
DB_USER=dev_user
DB_PASS=dev_password
DEBUG_MODE=true
BASE_URL=http://localhost/proden

# .env.production
APP_ENV=production
DB_HOST=prod-server.com
DB_NAME=proden_production
DB_USER=prod_user
DB_PASS=secure_password
DEBUG_MODE=false
BASE_URL=https://proden.yourcompany.com
```

## Security Checklist

### Development Environment:
- ✅ Separate database from production
- ✅ Debug mode enabled for troubleshooting
- ✅ Test data only (no real sensitive information)
- ✅ Access restricted to development team

### Production Environment:
- ✅ Debug mode disabled
- ✅ HTTPS enforced
- ✅ Database user with minimal permissions
- ✅ Regular security updates
- ✅ Backup strategy implemented
- ✅ Monitoring and logging enabled
- ✅ Access restricted to authorized personnel only
