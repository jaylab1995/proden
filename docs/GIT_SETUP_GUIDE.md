# Git Setup Commands for PRODEN Project

## After installing Git, follow these steps:

### Step 1: Open Git Bash or Command Prompt
Navigate to your project directory:
```bash
cd "C:\xampp\htdocs\proden"
```

### Step 2: Configure Git (First time only)
```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

### Step 3: Initialize Git Repository
```bash
git init
```

### Step 4: Add all files to staging
```bash
git add .
```

### Step 5: Create initial commit
```bash
git commit -m "Initial commit: PRODEN v2.0.0 - Complete assessment and inventory system"
```

### Step 6: Create GitHub Repository
1. Go to https://github.com
2. Click "New repository" (green button)
3. Repository name: `proden-system`
4. Description: `PRODEN - Productivity Enablement System for IT Assessment and Inventory Management`
5. Choose "Public" or "Private" 
6. DON'T initialize with README (we already have one)
7. Click "Create repository"

### Step 7: Connect Local Repository to GitHub
Replace 'yourusername' with your actual GitHub username:
```bash
git remote add origin https://github.com/yourusername/proden-system.git
git branch -M main
git push -u origin main
```

### Step 8: Future Updates
When you make changes to your code:
```bash
# Check what files changed
git status

# Add specific files or all changes
git add filename.php
# OR add all changes
git add .

# Commit with descriptive message
git commit -m "Add new feature: auto-print functionality"

# Push to GitHub
git push
```

## Common Git Commands

### Check repository status
```bash
git status
```

### View commit history
```bash
git log --oneline
```

### Create a new branch for features
```bash
git checkout -b feature/new-feature-name
```

### Switch back to main branch
```bash
git checkout main
```

### Pull latest changes from GitHub
```bash
git pull
```

### Remove files from repository (but keep locally)
```bash
git rm --cached filename
```

## Security Notes

✅ The .gitignore file will automatically exclude:
- config.php (contains database passwords)
- log files
- uploaded files
- temporary files
- IDE settings

❌ NEVER commit these files:
- config.php (contains sensitive database credentials)
- .env files
- backup files with real data
- log files with sensitive information

## Repository Settings

After creating the repository, consider:

1. **Add collaborators**: Settings → Manage access → Invite a collaborator
2. **Enable Issues**: For bug tracking and feature requests
3. **Set up branch protection**: Settings → Branches → Add rule
4. **Add topics/tags**: For better discoverability

## Recommended Repository Structure

```
proden-system/
├── README.md              ← Project documentation
├── .gitignore            ← Files to ignore
├── config.php.example   ← Configuration template
├── LICENSE               ← Project license
├── CHANGELOG.md          ← Version history
└── [all your project files]
```

## Best Practices

1. **Commit often**: Small, focused commits with clear messages
2. **Use descriptive commit messages**: 
   - ✅ "Fix auto-print dialog timing issue"
   - ❌ "fixed stuff"
3. **Use branches**: For new features or major changes
4. **Write good README**: Help others understand your project
5. **Keep sensitive data out**: Use .gitignore and example config files
