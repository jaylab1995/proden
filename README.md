# PRODEN - Productivity Enablement System

## 📋 Overview
PRODEN (Productivity Enablement) is a comprehensive IT assessment and inventory management system designed for DSWD Field Office V. The system streamlines equipment assessment, inventory tracking, and reporting processes.

## 🌟 Features

### Assessment Module
- **Equipment Assessment**: Comprehensive IT equipment evaluation system
- **Bulk Assessment**: Process multiple equipment items simultaneously
- **Auto-Print Reports**: Generate and print assessment reports automatically
- **Status Tracking**: Monitor equipment condition and recommendations

### Inventory Management
- **Equipment Registration**: Add new equipment through assessment workflow
- **Real-time Updates**: Automatic inventory updates from assessments
- **Search & Filter**: Advanced equipment search capabilities
- **Status Management**: Track equipment lifecycle and condition

### Reporting System
- **Professional Reports**: Multi-copy assessment reports (User, Property & Supply, ICTMS)
- **Export Functionality**: Generate printable assessment documentation
- **Historical Tracking**: Complete assessment history per equipment

## 🛠️ Technologies Used

### Backend
- **PHP 8.x**: Server-side programming
- **MySQL**: Database management
- **PDO**: Database connectivity with prepared statements

### Frontend
- **HTML5/CSS3**: Modern web standards
- **JavaScript (ES6+)**: Interactive functionality
- **Bootstrap 5**: Responsive UI framework
- **jQuery**: DOM manipulation and AJAX
- **Material Icons**: Modern iconography

### Security Features
- **Session Management**: Secure user authentication
- **XSS Prevention**: Input sanitization and output escaping
- **SQL Injection Protection**: Prepared statements
- **Access Control**: Role-based permissions

## 📁 Project Structure

```
proden/
├── 📱 Core Application
│   ├── home/                  # Dashboard and main interface
│   ├── itassess/              # IT Assessment module
│   │   ├── add_assessment.php     # Assessment creation
│   │   ├── myassessment.php       # Assessment listing
│   │   └── print_assessment.php   # Report generation
│   ├── inventory/             # Equipment inventory management
│   ├── travel/                # Travel management module
│   ├── login.php              # Authentication
│   └── logout.php             # Session management
│
├── 🔧 API & Backend
│   ├── api/v1/                # REST API endpoints
│   │   ├── assessment_add.php     # Assessment creation API
│   │   ├── assessment_history.php # Equipment history API
│   │   ├── inventory_add.php      # Equipment registration API
│   │   └── ...
│   ├── db/                    # Database schemas and migrations
│   │   ├── inventory_equipment.sql    # Equipment table structure
│   │   └── assessment_*.sql           # Assessment schemas
│   └── config files          # Configuration templates
│       ├── config.dev.php        # Development settings
│       ├── config.prod.php       # Production settings
│       └── config.php.example    # Configuration template
│
├── 🎨 Assets & Resources
│   ├── assets/                # Static resources
│   │   ├── logo/                  # Organization logos
│   │   └── fonts/                 # Custom fonts
│   ├── uploads/               # User uploaded files
│   └── logs/                  # Application logs
│
├── 🛠️ Development Tools
│   ├── debug/                 # Debug scripts and development tools
│   │   ├── test_*.php             # API testing scripts
│   │   └── analyze_*.php          # Code analysis tools
│   ├── tests/                 # Test files and test data
│   └── scripts/               # Deployment and utility scripts
│       ├── deploy.ps1             # Deployment automation
│       └── switch-env.ps1         # Environment switcher
│
└── 📚 Documentation
    └── docs/                  # Project documentation
        ├── DEPLOYMENT_GUIDE.md       # Deployment instructions
        ├── ENVIRONMENT_SETUP.md      # Environment configuration
        ├── BRANCH_STRATEGY.md        # Git workflow guide
        └── DATABASE_COMPATIBILITY_RESOLUTION.md
```
├── login.php                  # Authentication
└── logout.php                 # Session termination
```

## ⚙️ Installation & Setup

### Prerequisites
- **XAMPP/WAMPP**: Apache, MySQL, PHP environment
- **PHP 8.0+**: Required for modern features
- **MySQL 5.7+**: Database server
- **Modern Browser**: Chrome, Firefox, Edge (latest versions)

### Database Setup
1. Import database schemas from `/db/` directory
2. Configure database connection in `config.php`
3. Set up required tables:
   - `inventory_equipment`
   - `it_assessments`
   - `it_assessment_equipment`

### Configuration
1. Copy `config.php.example` to `config.php`
2. Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'proden_db');
   ```

### File Permissions
- Ensure `uploads/` directory is writable
- Set appropriate permissions for log files in `logs/`

## 🚀 Usage

### Assessment Workflow
1. **Login**: Access system with valid credentials
2. **Search Equipment**: Look up existing equipment or add new items
3. **Conduct Assessment**: Fill out assessment forms with findings
4. **Generate Report**: Auto-print professional assessment reports
5. **Update Inventory**: System automatically updates equipment status

### Inventory Management
1. **Add Equipment**: Register new equipment through assessment module
2. **Track Status**: Monitor equipment condition and location
3. **Search & Filter**: Find equipment by various criteria
4. **Generate Reports**: Export equipment lists and status reports

## 🔧 Development

### Code Standards
- **PSR-12**: PHP coding standards
- **ES6+**: Modern JavaScript features
- **Responsive Design**: Mobile-first approach
- **Security Best Practices**: Input validation, output escaping

### Debug Mode
- Enable debug logging by setting `DEBUG_MODE = true` in JavaScript
- Use debug tools in `/debug/` directory for testing
- Check API responses with provided test scripts

### Testing
```bash
# Test inventory add functionality
php debug/test_inventory_add_api.php

# Comprehensive system check
php debug/comprehensive_inventory_check.php
```

## 📊 System Status

### ✅ **Completed Features**
- ✅ Assessment creation and management
- ✅ Equipment inventory integration
- ✅ Auto-print report generation
- ✅ Enhanced form validation
- ✅ Standardized error handling
- ✅ XSS prevention measures
- ✅ Database connection optimization

### 🔄 **In Progress**
- 🔄 Performance optimizations
- 🔄 Advanced reporting features
- 🔄 Mobile app integration

## 🤝 Contributing

### Development Guidelines
1. Follow PSR-12 coding standards
2. Write comprehensive comments
3. Test all new features
4. Update documentation
5. Ensure security best practices

### Branching Strategy
- `main`: Production-ready code
- `develop`: Integration branch
- `feature/*`: New feature development
- `hotfix/*`: Critical bug fixes

## 📝 License

This project is proprietary software developed for DSWD Field Office V.

## 👥 Team

**Empowered by EMPOWEREX**
- DSWD FO5 ICTMS Productivity Enablement Team
- Regional Information & Communications Technology Management Section

## 📞 Support

For technical support and inquiries:
- **Email**: ictms@dswd5.gov.ph
- **Office**: DSWD Field Office V, Buraguis, Legazpi City

---

*Last updated: September 9, 2025*
*Version: 2.0.0 - Production Ready*
