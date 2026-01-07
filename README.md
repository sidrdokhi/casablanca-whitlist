# CasaBlanca RolePlay Whitelist System

A complete whitelist management system for MTA:SA RolePlay servers.

## Features

### Public Features
- Whitelist application form with validation
- Application status checking by Discord or MTA Serial
- Server information display
- Responsive dark theme design

### Admin Features
- Secure admin login system
- Full application management (view, accept, reject)
- Send custom messages to applicants
- Comprehensive statistics dashboard
- Real-time charts (pie chart, bar chart)
- Filter and search applications

## Installation

### Step 1: Database Setup
1. Run the MySQL script in `install.php` once
2. Delete `install.php` after installation
3. Update `config.php` with your database credentials

### Step 2: Configuration
Edit `config.php` and update:
- Database connection settings
- Admin credentials (change default password!)
- Server information (IP, Discord invite)

### Step 3: File Permissions
Ensure proper file permissions:
- All PHP files: 644
- Configuration files: 600 (or keep in secure location)

## Default Admin Account
- Username: `admin`
- Password: `admin123` (CHANGE THIS IMMEDIATELY!)

## Security Features
- Prepared statements for SQL queries
- Password hashing (bcrypt)
- Session-based authentication
- Input sanitization and validation
- CSRF protection ready
- Rate limiting ready
- Secure headers via .htaccess

## File Structure
All files are in a single folder for easy deployment.

## Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- PDO extension
- mod_rewrite (for clean URLs)

## Customization

### Changing Theme Colors
Edit CSS variables in `style.css`:
- `--primary`: Main color
- `--secondary`: Accent color
- `--accent`: Warning/error color
- `--success`: Success color

### Modifying Forms
- Edit fields in `index.php` (application form)
- Update validation in `script.js` and `whitelist.php`

### Adding New Features
- Add new database columns in `install.php`
- Update forms and admin panel accordingly

## Support
For support, contact the server administration team via Discord.

## License
This system is developed for CasaBlanca RolePlay. Commercial use requires permission.