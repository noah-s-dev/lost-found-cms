# Quick Installation Guide

## Prerequisites

Before installing Lost & Found CMS, ensure you have:

- **PHP 7.4+** with the following extensions:
  - PDO MySQL
  - GD (for image processing)
  - Session support
- **MySQL 5.7+** or MariaDB 10.2+
- **Web Server** (Apache, Nginx, or similar)
- **Write permissions** for the uploads directory

## Step-by-Step Installation

### 1. Download and Extract

```bash
# Extract the project to your web server directory
unzip lost-found-cms.zip
cd lost-found-cms
```

### 2. Database Setup

#### Option A: Using MySQL Command Line
```bash
# Login to MySQL
mysql -u root -p

# Create database and user (optional)
CREATE DATABASE lost_found_cms;
CREATE USER 'lostfound'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON lost_found_cms.* TO 'lostfound'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Import the database schema
mysql -u root -p lost_found_cms < sql/setup.sql
```

#### Option B: Using phpMyAdmin
1. Open phpMyAdmin in your browser
2. Create a new database named `lost_found_cms`
3. Import the `sql/setup.sql` file

### 3. Configuration

Edit the database configuration in `includes/config.php`:

```php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'lost_found_cms');
define('DB_USER', 'your_username');    // Change this
define('DB_PASS', 'your_password');    // Change this
```

### 4. Set File Permissions

```bash
# Make uploads directory writable
chmod 755 uploads/
chown www-data:www-data uploads/  # For Apache on Ubuntu/Debian

# Or for other systems:
# chown apache:apache uploads/    # For Apache on CentOS/RHEL
# chown nginx:nginx uploads/      # For Nginx
```

### 5. Web Server Configuration

#### Apache (.htaccess)
Create `.htaccess` in the root directory:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# Prevent access to sensitive files
<Files "*.php">
    <RequireAll>
        Require all granted
    </RequireAll>
</Files>

<FilesMatch "^(config|auth|item)\.php$">
    Require all denied
</FilesMatch>
```

#### Nginx
Add to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}

# Security headers
add_header X-Content-Type-Options nosniff;
add_header X-Frame-Options DENY;
add_header X-XSS-Protection "1; mode=block";

# Prevent access to sensitive files
location ~ ^/includes/ {
    deny all;
}
```

### 6. Test Installation

1. Open your web browser
2. Navigate to your domain: 
   - Local development: `http://localhost/lost-found-cms/`
   - Production: `http://your-domain.com/lost-found-cms/`
3. You should see the homepage
4. Try registering a new account
5. Test reporting an item

## Verification Checklist

- [ ] Homepage loads without errors
- [ ] User registration works
- [ ] User login works
- [ ] Can report new items
- [ ] Can browse items
- [ ] Image upload works
- [ ] Search functionality works
- [ ] Responsive design works on mobile

## Common Issues and Solutions

### Database Connection Error
**Error**: "Connection error: SQLSTATE[HY000] [1045] Access denied"
**Solution**: Check database credentials in `includes/config.php`

### File Upload Error
**Error**: "Failed to move uploaded file"
**Solution**: Check uploads directory permissions:
```bash
chmod 755 uploads/
chown www-data:www-data uploads/
```

### PHP Errors
**Error**: "Call to undefined function imagecreatefromjpeg()"
**Solution**: Install GD extension:
```bash
# Ubuntu/Debian
sudo apt-get install php-gd

# CentOS/RHEL
sudo yum install php-gd

# Restart web server
sudo systemctl restart apache2  # or nginx
```

### Session Issues
**Error**: Session not working
**Solution**: Check PHP session configuration:
```bash
# Check session.save_path in php.ini
# Ensure the directory exists and is writable
```

## Security Recommendations

### Production Deployment
1. **Use HTTPS**: Install SSL certificate
2. **Change default passwords**: Use strong, unique passwords
3. **Regular updates**: Keep PHP and MySQL updated
4. **Backup**: Set up regular database backups
5. **Monitoring**: Monitor logs for suspicious activity

### Additional Security
```php
// Add to includes/config.php for production
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

## Performance Optimization

### For High Traffic
1. **Enable caching**: Use OPcache for PHP
2. **Database optimization**: Add indexes, optimize queries
3. **CDN**: Use CDN for static assets
4. **Compression**: Enable gzip compression

### PHP Configuration
```ini
; Recommended php.ini settings
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 30
memory_limit = 256M
```

## Next Steps

After successful installation:

1. **Create admin account**: Register the first user as admin
2. **Customize**: Modify colors and branding in CSS
3. **Add categories**: Add more item categories if needed
4. **Test thoroughly**: Test all functionality
5. **Go live**: Announce to your community

## Support

If you encounter issues:
1. Check the error logs
2. Review this installation guide
3. Check the main README.md for troubleshooting
4. Verify all prerequisites are met

---

**Installation complete!** Your Lost & Found CMS is ready to help your community.

