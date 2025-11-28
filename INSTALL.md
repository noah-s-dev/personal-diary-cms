# Installation Guide - Personal Diary CMS

This guide provides step-by-step instructions for installing and configuring the Personal Diary CMS on various platforms.

## Quick Start

For experienced users who want to get started quickly:

1. Create a MySQL database and import `sql/setup.sql`
2. Configure database settings in `config/database.php`
3. Point your web server to the `public` directory
4. Access the application and register a new account

## Detailed Installation

### Prerequisites

Before installing, ensure your system meets these requirements:

- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher (or MariaDB 10.2+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Operating System**: Linux, Windows, or macOS

### Step 1: Download the Application

#### Option A: Download ZIP
1. Download the latest release from the project repository
2. Extract the ZIP file to your desired location
3. Rename the folder to `personal-diary-cms`

#### Option B: Git Clone
```bash
git clone <repository-url> personal-diary-cms
cd personal-diary-cms
```

### Step 2: Database Setup

#### Using MySQL Command Line
1. Log into MySQL:
```bash
mysql -u root -p
```

2. Create the database:
```sql
CREATE DATABASE personal_diary_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Create a dedicated user (recommended):
```sql
CREATE USER 'diary_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON personal_diary_cms.* TO 'diary_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

4. Import the database schema:
```bash
mysql -u diary_user -p personal_diary_cms < sql/setup.sql
```

#### Using phpMyAdmin
1. Open phpMyAdmin in your browser
2. Click "New" to create a new database
3. Name it `personal_diary_cms`
4. Set collation to `utf8mb4_unicode_ci`
5. Click "Import" tab
6. Choose the `sql/setup.sql` file
7. Click "Go" to import

#### Using MySQL Workbench
1. Open MySQL Workbench
2. Connect to your MySQL server
3. Create a new schema named `personal_diary_cms`
4. Right-click the schema and select "Table Data Import Wizard"
5. Select the `sql/setup.sql` file
6. Follow the wizard to complete the import

### Step 3: Configuration

#### Database Configuration
Edit `config/database.php` with your database details:

```php
<?php
// Database configuration
define('DB_HOST', 'localhost');        // Your MySQL host
define('DB_NAME', 'personal_diary_cms'); // Database name
define('DB_USER', 'diary_user');       // Database username
define('DB_PASS', 'secure_password_here'); // Database password
define('DB_CHARSET', 'utf8mb4');
?>
```

#### Application Configuration
Edit `config/config.php` to customize settings:

```php
// Application settings
define('APP_NAME', 'Personal Diary CMS');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/personal-diary-cms'); // Change to your domain and project path

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// For production, set to 0
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Step 4: Web Server Configuration

#### Apache Setup

1. **Virtual Host Configuration**
Create a new virtual host file (e.g., `/etc/apache2/sites-available/diary.conf`):

```apache
<VirtualHost *:80>
    ServerName diary.local
    DocumentRoot /path/to/personal-diary-cms/public
    
    <Directory /path/to/personal-diary-cms/public>
        AllowOverride All
        Require all granted
        DirectoryIndex index.php
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/diary_error.log
    CustomLog ${APACHE_LOG_DIR}/diary_access.log combined
</VirtualHost>
```

2. **Enable the site**:
```bash
sudo a2ensite diary.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

3. **Add to hosts file** (for local development):
```bash
echo "127.0.0.1 diary.local" | sudo tee -a /etc/hosts
```

#### Nginx Setup

1. **Server Block Configuration**
Create `/etc/nginx/sites-available/diary`:

```nginx
server {
    listen 80;
    server_name diary.local;
    root /path/to/personal-diary-cms/public;
    index index.php index.html;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;

    # Main location
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny access to sensitive files
    location ~ /\. {
        deny all;
    }

    location ~ /(config|includes|sql)/ {
        deny all;
    }

    # Logs
    access_log /var/log/nginx/diary_access.log;
    error_log /var/log/nginx/diary_error.log;
}
```

2. **Enable the site**:
```bash
sudo ln -s /etc/nginx/sites-available/diary /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 5: File Permissions

Set appropriate permissions for security:

```bash
# Navigate to the application directory
cd /path/to/personal-diary-cms

# Set directory permissions
find . -type d -exec chmod 755 {} \;

# Set file permissions
find . -type f -exec chmod 644 {} \;

# Make sure the web server can access public files
chmod -R 755 public/

# If you plan to add file uploads, create and set permissions for uploads directory
mkdir -p public/uploads
chmod 755 public/uploads
```

### Step 6: Testing the Installation

1. **Access the application**:
   - Open your browser and navigate to `http://diary.local` (or your configured domain)
   - You should see the landing page

2. **Test registration**:
   - Click "Get Started" or "Register"
   - Create a new account with valid information
   - Verify you can log in successfully

3. **Test functionality**:
   - Create a new diary entry
   - Edit an existing entry
   - Test search and filtering
   - Verify all pages load correctly

4. **Test demo account** (optional):
   - Username: `admin`
   - Password: `admin123`

## Platform-Specific Instructions

### XAMPP (Windows/Mac/Linux)

1. **Install XAMPP** from https://www.apachefriends.org/
2. **Start Apache and MySQL** from the XAMPP control panel
3. **Extract the application** to `xampp/htdocs/personal-diary-cms`
4. **Create database** using phpMyAdmin at `http://localhost/phpmyadmin`
5. **Import** the `sql/setup.sql` file
6. **Configure** database settings in `config/database.php`
7. **Access** the application at `http://localhost/personal-diary-cms/public`

### WAMP (Windows)

1. **Install WAMP** from http://www.wampserver.com/
2. **Start WAMP** and ensure all services are running (green icon)
3. **Extract the application** to `wamp64/www/personal-diary-cms`
4. **Create database** using phpMyAdmin
5. **Import** the database schema
6. **Configure** the application
7. **Access** at `http://localhost/personal-diary-cms/public`

### MAMP (Mac)

1. **Install MAMP** from https://www.mamp.info/
2. **Start MAMP** servers
3. **Extract the application** to `MAMP/htdocs/personal-diary-cms`
4. **Create database** using phpMyAdmin
5. **Import** the database schema
6. **Configure** the application
7. **Access** at `http://localhost:8888/personal-diary-cms/public`

### Docker (Advanced)

Create a `docker-compose.yml` file:

```yaml
version: '3.8'
services:
  web:
    image: php:7.4-apache
    ports:
      - "8080:80"
    volumes:
      - ./:/var/www/html
    depends_on:
      - db
    environment:
      - DB_HOST=db
      - DB_NAME=personal_diary_cms
      - DB_USER=root
      - DB_PASS=rootpassword

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: rootpassword
      MYSQL_DATABASE: personal_diary_cms
    volumes:
      - ./sql/setup.sql:/docker-entrypoint-initdb.d/setup.sql
    ports:
      - "3306:3306"
```

Run with:
```bash
docker-compose up -d
```

## Production Deployment

### Security Checklist

1. **Change default credentials**:
   - Remove or change the demo admin account
   - Use strong database passwords

2. **Enable HTTPS**:
   - Obtain SSL certificate (Let's Encrypt recommended)
   - Configure web server for HTTPS
   - Update `APP_URL` in configuration

3. **Disable debug mode**:
   ```php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

4. **Set restrictive permissions**:
   ```bash
   chmod -R 644 personal-diary-cms/
   chmod -R 755 personal-diary-cms/public/
   ```

5. **Database security**:
   - Use dedicated database user with minimal privileges
   - Enable MySQL security features
   - Regular backups

6. **Web server security**:
   - Hide server information
   - Disable directory listing
   - Configure security headers

### Performance Optimization

1. **Enable PHP OPcache**:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=4000
   ```

2. **Configure MySQL**:
   - Optimize `my.cnf` settings
   - Enable query cache
   - Regular maintenance

3. **Web server optimization**:
   - Enable gzip compression
   - Configure caching headers
   - Optimize static file serving

## Troubleshooting

### Common Issues

#### "Database connection failed"
- Check database credentials in `config/database.php`
- Verify MySQL service is running
- Test database connection manually

#### "Permission denied" errors
- Check file and directory permissions
- Ensure web server user can read files
- Verify database user permissions

#### "Page not found" errors
- Check web server configuration
- Verify document root points to `public` directory
- Enable URL rewriting (mod_rewrite for Apache)

#### Session issues
- Check PHP session configuration
- Verify session directory is writable
- Clear browser cookies and cache

### Getting Help

If you encounter issues:

1. Check the main README.md file
2. Review error logs (web server and PHP)
3. Verify all requirements are met
4. Test with demo account first
5. Contact support with specific error messages

## Maintenance

### Regular Tasks

1. **Database backups**:
   ```bash
   mysqldump -u diary_user -p personal_diary_cms > backup_$(date +%Y%m%d).sql
   ```

2. **Update dependencies**:
   - Keep PHP, MySQL, and web server updated
   - Monitor security advisories

3. **Log monitoring**:
   - Review error logs regularly
   - Monitor for suspicious activity

4. **Performance monitoring**:
   - Check database performance
   - Monitor disk space usage
   - Review access logs

### Backup Strategy

1. **Database backups**: Daily automated backups
2. **File backups**: Regular backups of application files
3. **Configuration backups**: Backup configuration files
4. **Test restores**: Regularly test backup restoration

---

This installation guide should help you get the Personal Diary CMS up and running on your system. For additional support, please refer to the main README.md file or contact the development team.

