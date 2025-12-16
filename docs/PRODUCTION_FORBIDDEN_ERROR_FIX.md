# KingSmart Farm - Production "Forbidden" Error Fix Guide

## Problem
You've uploaded the Laravel application to https://pms.zealotagriworks.com/ but are getting:
```
Forbidden
You don't have permission to access this resource.
```

## Root Cause
This error occurs because the web server is trying to access the Laravel application root directory instead of the `public` directory. Laravel requires all web traffic to go through the `public` directory for security and proper routing.

---

## SOLUTION OPTIONS

### ✅ OPTION 1: Root .htaccess Redirect (EASIEST - RECOMMENDED)

**This option is the simplest if you've already uploaded all files to the server.**

#### Step 1: Upload Root .htaccess File
A root `.htaccess` file has been created in your project that will automatically redirect all requests to the `public` directory.

1. **Upload the `.htaccess` file** from your project root to the server
2. Place it in the same directory where you uploaded your Laravel files
3. The file contains:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Redirect to public directory
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ /public/$1 [L,QSA]
</IfModule>
```

#### Step 2: Verify Upload
- Ensure the `.htaccess` file is visible in your file manager
- If you can't see it, enable "Show Hidden Files" in cPanel File Manager

#### Step 3: Test
- Visit https://pms.zealotagriworks.com/
- You should now see the Laravel application

---

### ✅ OPTION 2: Change Document Root in cPanel (BEST PRACTICE)

**This is the recommended long-term solution.**

#### Step 1: Access cPanel
1. Log into your cPanel account
2. Navigate to "Domains" or "Addon Domains" section

#### Step 2: Change Document Root
1. Find your domain: **pms.zealotagriworks.com**
2. Click "Manage" or "Settings"
3. Locate "Document Root" setting
4. Change the path from:
   ```
   /home/username/public_html
   ```
   to:
   ```
   /home/username/public_html/public
   ```
   (or wherever your Laravel application is located + `/public`)

#### Step 3: Save and Test
- Save the changes
- Wait 1-2 minutes for propagation
- Visit https://pms.zealotagriworks.com/

---

### ✅ OPTION 3: Restructure Files (ALTERNATIVE)

**Use this if Options 1 and 2 don't work.**

#### Step 1: Move Public Files
1. Move all files from the `public` directory to the web root (where you want the site accessed)
2. Move all other Laravel files ONE LEVEL UP from the web root (outside public access)

#### Step 2: Update index.php
Edit `index.php` (the one you moved from public folder) and update these lines:

**Old:**
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

**New:**
```php
require __DIR__.'/../../vendor/autoload.php';
$app = require_once __DIR__.'/../../bootstrap/app.php';
```

Or if Laravel files are in the same parent directory:
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

#### Step 3: Test
- Visit https://pms.zealotagriworks.com/

---

## ADDITIONAL FIXES REQUIRED

### 1. File Permissions
Ensure proper permissions are set:

```
storage/            → 755 or 775 (recursively)
bootstrap/cache/    → 755 or 775 (recursively)
public/             → 755
.env                → 644
```

**How to set in cPanel:**
1. Select the directory/file
2. Right-click → Permissions
3. Set the numeric value
4. Check "Recurse into subdirectories" for folders

### 2. Storage Symlink
Laravel requires a symbolic link from `public/storage` to `storage/app/public`.

**Option A: Using Terminal (if available)**
```bash
cd /path/to/your/application
php artisan storage:link
```

**Option B: Manual Creation**
If terminal is not available:
1. In cPanel File Manager, navigate to `public` directory
2. Create a folder called `storage`
3. Upload files directly to `storage/app/public` and access via the `public/storage` URL

**Option C: Use Provided Script**
A file `force_storage_symlink.php` has been included in your project:
1. Upload it to your public directory
2. Visit: https://pms.zealotagriworks.com/force_storage_symlink.php
3. It will attempt to create the symlink
4. Delete the file after use for security

### 3. Environment Configuration
Verify your `.env` file on the server:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://pms.zealotagriworks.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 4. Clear Cache (if you have terminal access)
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## VERIFICATION CHECKLIST

After implementing one of the solutions above, verify:

- [ ] Homepage loads without "Forbidden" error
- [ ] Login page is accessible
- [ ] CSS/JS assets load correctly
- [ ] Images display properly
- [ ] Database connection works (try logging in)
- [ ] No PHP errors displayed (check error logs if issues persist)

---

## TROUBLESHOOTING

### Issue: Still Getting "Forbidden" Error

**Check 1: Verify .htaccess Files Exist**
- Root `.htaccess` file (if using Option 1)
- `public/.htaccess` file

**Check 2: mod_rewrite is Enabled**
- Contact your hosting provider to confirm Apache mod_rewrite is enabled
- Most cPanel hosting has this enabled by default

**Check 3: File Permissions**
- Ensure `.htaccess` files have 644 permissions
- Ensure directories have 755 permissions

**Check 4: PHP Version**
- Ensure PHP 8.1 or higher is selected in cPanel
- Navigate to: Select PHP Version or MultiPHP Manager

### Issue: "500 Internal Server Error"

**Check 1: Error Logs**
- cPanel → Error Logs
- Look for specific PHP errors

**Check 2: .htaccess Syntax**
- Temporarily rename `.htaccess` to `.htaccess.bak`
- If site loads, there's a syntax issue in .htaccess

**Check 3: File Permissions**
- Verify storage and bootstrap/cache directories are writable

### Issue: "No application encryption key"

```bash
# Generate new key
php artisan key:generate

# Or manually add to .env:
APP_KEY=base64:YOUR_32_CHARACTER_BASE64_ENCODED_KEY
```

### Issue: Assets Not Loading (CSS/JS)

**Check 1: Verify Asset Path**
- Ensure `APP_URL` in `.env` matches your domain
- Example: `APP_URL=https://pms.zealotagriworks.com`

**Check 2: Run Mix/Vite Build**
```bash
npm run production
```

**Check 3: Upload Built Assets**
- Ensure `public/build/` or `public/css/` and `public/js/` directories exist
- Upload compiled assets from your local build

---

## QUICK FIX STEPS SUMMARY

**For https://pms.zealotagriworks.com/**

1. **Upload root `.htaccess` file** (included in project)
   - Location: Project root → Server root

2. **Verify `public/.htaccess` exists**
   - Location: Project public → Server public

3. **Set file permissions:**
   - storage/ → 775
   - bootstrap/cache/ → 775

4. **Create storage symlink:**
   - Run `force_storage_symlink.php` OR
   - Use: `php artisan storage:link` if terminal available

5. **Verify `.env` configuration:**
   - APP_URL=https://pms.zealotagriworks.com
   - Database credentials correct
   - APP_DEBUG=false

6. **Test the application**
   - Visit: https://pms.zealotagriworks.com
   - Try logging in
   - Check functionality

---

## FILES TO UPLOAD

Ensure these files are uploaded to your production server:

✅ Root `.htaccess` (CRITICAL for Option 1)
✅ `public/.htaccess` (CRITICAL)
✅ `.env` (configured for production)
✅ All `app/` files
✅ All `bootstrap/` files
✅ All `config/` files
✅ All `database/` files
✅ All `public/` files
✅ All `resources/` files
✅ All `routes/` files
✅ All `storage/` directories (with proper structure)
✅ All `vendor/` files (or run `composer install --no-dev`)

---

## SECURITY NOTES

After deployment, ensure:

1. **`.env` file is protected** - The new .htaccess includes protection
2. **`APP_DEBUG=false`** - Never enable debug in production
3. **Remove test files** - Delete any test scripts after use
4. **Use HTTPS** - Enable SSL certificate (Let's Encrypt available in cPanel)
5. **Regular backups** - Set up automatic backups in cPanel

---

## SUPPORT

If you continue experiencing issues after following this guide:

1. **Check Error Logs:**
   - cPanel → Error Logs
   - Look for specific error messages

2. **Contact Hosting Support:**
   - Ask them to verify:
     - mod_rewrite is enabled
     - PHP version is 8.1+
     - Required PHP extensions are installed

3. **Review Laravel Logs:**
   - `storage/logs/laravel.log` (download via FTP/File Manager)

---

## SUCCESSFUL DEPLOYMENT INDICATORS

You'll know deployment is successful when:

✅ No "Forbidden" error
✅ Login page displays correctly
✅ Can log in with credentials
✅ Dashboard loads
✅ All navigation links work
✅ Images and assets load
✅ Database operations work
✅ Forms submit properly

---

**Last Updated:** December 8, 2025
**For:** KingSmart Farm Poultry Management System
**Domain:** https://pms.zealotagriworks.com/
