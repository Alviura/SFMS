# KingSmart Farm - cPanel Production Deployment Guide

## Pre-Deployment Checklist

### 1. Files Prepared for Production
- [x] Production environment file created (`.env.production`)
- [x] Composer dependencies optimized for production
- [x] Laravel configurations cached
- [x] Assets compiled and optimized
- [x] Production setup script created

## Step-by-Step Deployment Instructions

### Phase 1: Prepare Your cPanel Environment

#### 1.1 Database Setup
1. **Create MySQL Database:**
   - Go to cPanel → MySQL Databases
   - Create a new database (e.g., `your_username_kingsmart`)
   - Create a database user with full privileges
   - Note down the database name, username, and password

#### 1.2 Domain Configuration
1. **Determine your domain structure:**
   - Main domain: `https://yourdomain.com`
   - Or subdomain: `https://farm.yourdomain.com`
   - Or subfolder: `https://yourdomain.com/farm`

### Phase 2: Upload Files to cPanel

#### 2.1 Create Application Directory
1. **Navigate to File Manager** in cPanel
2. **Go to public_html** (or your domain's root directory)
3. **Create a new folder** called `kingsmart_farm` (or your preferred name)

#### 2.2 Upload Project Files
1. **Create a ZIP file** of your entire project directory
2. **Upload the ZIP file** to the `kingsmart_farm` folder
3. **Extract the ZIP file** in the File Manager
4. **Move all files** from the extracted folder to the parent directory
5. **Delete the empty extracted folder** and ZIP file

#### 2.3 Alternative: Direct Upload
If your hosting provider limits ZIP file size:
1. Upload files in batches using File Manager
2. Upload the following directories/files:
   - `app/` directory
   - `bootstrap/` directory
   - `config/` directory
   - `database/` directory
   - `public/` directory
   - `resources/` directory
   - `routes/` directory
   - `storage/` directory
   - `vendor/` directory (if already generated)
   - `.env.production` file
   - `artisan` file
   - `composer.json` and `composer.lock`
   - All other root files

### Phase 3: Configure Environment

#### 3.1 Environment Configuration
1. **Rename `.env.production`** to `.env`
2. **Edit the `.env` file** with your production settings:

```env
APP_NAME="KingSmart Farm"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_server
MAIL_PORT=587
MAIL_USERNAME=your_email@yourdomain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="KingSmart Farm"
```

#### 3.2 Application Key Generation
If you need to generate a new application key:
1. Go to cPanel → Terminal (if available)
2. Run: `php artisan key:generate`
3. Or manually generate a key using online Laravel key generators

### Phase 4: Set File Permissions

#### 4.1 Required Permissions
Set the following permissions using cPanel File Manager:

1. **storage/** directory and all subdirectories: `755` or `775`
2. **bootstrap/cache/** directory: `755` or `775`
3. **public/** directory: `755`
4. **.env** file: `644`
5. **All PHP files**: `644`

#### 4.2 How to Set Permissions in cPanel
1. Select the directory/file
2. Right-click → Permissions
3. Set the appropriate numeric permissions
4. Check "Recurse into subdirectories" for directories

### Phase 5: Database Migration

#### 5.1 Import Database Structure
Since you don't have terminal access, you'll need to manually import the database:

1. **Export your local database:**
   - Run `php artisan migrate --seed` locally
   - Export the database structure and data using phpMyAdmin or similar tool

2. **Import to production database:**
   - Go to cPanel → phpMyAdmin
   - Select your production database
   - Import the SQL file

#### 5.2 Alternative: Manual Table Creation
If you prefer to start fresh:
1. Use cPanel phpMyAdmin to create tables manually
2. Run the application and let Laravel handle migrations (if terminal access becomes available)

### Phase 6: Web Server Configuration

#### 6.1 Document Root Configuration
**Important:** The document root should point to the `public` directory, not the application root.

**Option 1: Subdomain Setup (Recommended)**
1. Create a subdomain in cPanel
2. Set the document root to `/path/to/kingsmart_farm/public`

**Option 2: Main Domain Setup**
1. Move contents of `public/` directory to `public_html/`
2. Move all other application files one level up (outside public_html)
3. Update `index.php` paths accordingly

**Option 3: Subfolder Setup**
1. Create .htaccess in the application root with redirect rules

#### 6.2 .htaccess Configuration
Ensure the `public/.htaccess` file exists with proper Laravel rewrite rules:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Handle Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### Phase 7: Final Configuration

#### 7.1 PHP Configuration
Ensure your cPanel account has:
- PHP 8.1 or higher
- Required PHP extensions (most cPanel hosting includes these):
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - Fileinfo

#### 7.2 Composer Dependencies (If Terminal Available)
If you have terminal access:
```bash
cd /path/to/your/application
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Phase 8: Testing and Verification

#### 8.1 Initial Testing
1. Visit your application URL
2. Check if the homepage loads without errors
3. Test user registration/login
4. Verify database connections work
5. Test key application features

#### 8.2 Error Debugging
If you encounter issues:

1. **Check Error Logs:**
   - cPanel → Error Logs
   - Look for PHP and Apache errors

2. **Common Issues:**
   - **500 Internal Server Error:** Check file permissions, .htaccess file
   - **Database Connection Error:** Verify database credentials
   - **Missing Dependencies:** Upload vendor directory or enable terminal access
   - **Asset Loading Issues:** Check public directory structure

### Phase 9: Security Hardening

#### 9.1 Production Security
1. **Disable Debug Mode:** Ensure `APP_DEBUG=false` in `.env`
2. **Hide Sensitive Files:** Add to `.htaccess`:
```apache
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

3. **SSL Certificate:** Enable SSL through cPanel or Let's Encrypt

#### 9.2 Regular Maintenance
1. **Backup Database:** Set up automatic database backups in cPanel
2. **Monitor Logs:** Regularly check error logs
3. **Update Dependencies:** Keep Laravel and packages updated

## Troubleshooting Common Issues

### Issue 1: "No application encryption key has been specified"
**Solution:** Generate a new application key and update `.env` file

### Issue 2: "The stream or file could not be opened"
**Solution:** Check permissions for `storage/` and `bootstrap/cache/` directories

### Issue 3: "Class not found" errors
**Solution:** Upload the complete `vendor/` directory or run `composer install`

### Issue 4: Database connection refused
**Solution:** Verify database credentials and server hostname in `.env`

### Issue 5: Assets not loading (CSS/JS)
**Solution:** Check if files exist in `public/build/` and verify URL paths

## Support and Additional Resources

### Getting Help
1. Check Laravel documentation: https://laravel.com/docs
2. Review cPanel documentation provided by your hosting provider
3. Contact your hosting provider's support for server-specific issues

### Backup Strategy
1. **Database:** Use cPanel backup tools or phpMyAdmin export
2. **Files:** Download complete application files periodically
3. **Automated:** Set up cPanel automatic backups if available

---

**Note:** This guide assumes standard cPanel hosting. Some steps may vary depending on your hosting provider's specific cPanel configuration. Always consult your hosting provider's documentation for provider-specific instructions.
