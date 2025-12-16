# Final Steps After Moving Files to public_html

## ✅ What You've Done

You moved all contents from `/home/zealolag/pms/public/` to `/home/zealolag/public_html/`

## 📁 Current Structure

```
/home/zealolag/
├── pms/                          ← Laravel application
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env
│   └── ... (other Laravel files)
│
└── public_html/                  ← Public web directory
    ├── index.php                 ← NEEDS TO BE UPDATED!
    ├── .htaccess
    ├── css/
    ├── js/
    ├── build/
    └── ... (other public files)
```

---

## 🔧 STEP 1: Update index.php File

The `index.php` file in `/home/zealolag/public_html/` needs to be updated to point to the Laravel app in the `pms` folder.

### Current File Structure:
Your `index.php` currently has:
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

### Update It To:
```php
require __DIR__.'/../pms/vendor/autoload.php';
$app = require_once __DIR__.'/../pms/bootstrap/app.php';
```

### Also Update This Line:
**Find:**
```php
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
```

**Change To:**
```php
if (file_exists($maintenance = __DIR__.'/../pms/storage/framework/maintenance.php')) {
```

### How to Update:

**Option 1: Edit in cPanel File Manager**
1. Open **cPanel File Manager**
2. Navigate to `/home/zealolag/public_html/`
3. Right-click **index.php** → **Edit**
4. Make the three changes above
5. **Save** the file

**Option 2: Upload the Updated File**
1. I've created `index_for_public_html.php` in your project
2. **Upload it** to `/home/zealolag/public_html/`
3. **Rename** your current `index.php` to `index.php.backup`
4. **Rename** `index_for_public_html.php` to `index.php`

---

## 🔧 STEP 2: Recreate Storage Symlink

Since you moved the public files, the storage symlink is broken.

### Option A: Using Terminal (if available)
```bash
cd /home/zealolag/public_html
ln -s ../pms/storage/app/public storage
```

### Option B: Using force_storage_symlink.php Script

1. **Edit** the script at `/home/zealolag/pms/force_storage_symlink.php`
2. **Update** the paths:

```php
$targetPath = '/home/zealolag/pms/storage/app/public';
$linkPath = '/home/zealolag/public_html/storage';
```

3. **Move** the script to `/home/zealolag/public_html/`
4. Visit: `https://pms.zealotagriworks.com/force_storage_symlink.php`
5. **Delete** the script after success

### Option C: Manual Directory (if symlinks don't work)

If symlinks aren't supported:
1. Create folder: `/home/zealolag/public_html/storage/`
2. Upload files directly there
3. Update your controllers to save files to this location

---

## 🔧 STEP 3: Verify .htaccess File

Ensure `/home/zealolag/public_html/.htaccess` exists and contains:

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

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

---

## 🔧 STEP 4: Check File Permissions

Set proper permissions:

```
/home/zealolag/pms/storage/          → 775 (recursively)
/home/zealolag/pms/bootstrap/cache/  → 775 (recursively)
/home/zealolag/public_html/          → 755
/home/zealolag/pms/.env              → 644
```

---

## 🔧 STEP 5: Update .env File

Verify your `/home/zealolag/pms/.env` file has:

```env
APP_URL=https://pms.zealotagriworks.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

---

## 🧪 TESTING

After completing the steps above:

1. **Visit:** https://pms.zealotagriworks.com/
   - Should show Laravel login page
   - NO "Forbidden" error
   - NO purple landing page

2. **Test /login route:**
   - Should show login form
   - NO "Not Found" error

3. **Check assets:**
   - CSS should load
   - JS should load
   - Images should display

4. **Try logging in:**
   - Should work without errors

---

## ✅ VERIFICATION CHECKLIST

- [ ] Updated index.php with correct paths (`../pms/vendor/autoload.php`)
- [ ] Recreated storage symlink pointing to `../pms/storage/app/public`
- [ ] Verified .htaccess exists in public_html
- [ ] Set proper file permissions
- [ ] Checked .env file settings
- [ ] Tested homepage loads
- [ ] Tested /login works
- [ ] Verified assets (CSS/JS) load
- [ ] Tested login functionality
- [ ] Deleted force_storage_symlink.php (if used)

---

## 🚨 TROUBLESHOOTING

### Issue: "Class not found" errors
**Solution:** 
- Verify paths in index.php are correct
- Check that `/home/zealolag/pms/vendor/` directory exists

### Issue: "No such file or directory"
**Solution:**
- Verify the `pms` folder exists at `/home/zealolag/pms/`
- Check all Laravel files are in the `pms` folder

### Issue: Assets (CSS/JS) not loading
**Solution:**
- Check `APP_URL` in .env matches your domain
- Verify public files are in `/home/zealolag/public_html/`
- Check file permissions

### Issue: Storage files not accessible
**Solution:**
- Recreate the storage symlink
- OR use manual storage directory

---

## 📊 Expected File Structure After All Steps

```
/home/zealolag/
├── pms/                          ← Laravel app (secure, not web accessible)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   │   └── app/
│   │       └── public/          ← Actual storage location
│   ├── vendor/
│   ├── .env
│   └── ... 
│
└── public_html/                  ← Web root (publicly accessible)
    ├── index.php                 ← Updated to point to ../pms/
    ├── .htaccess
    ├── storage/                  ← Symlink to ../pms/storage/app/public
    ├── css/
    ├── js/
    ├── build/
    └── ...
```

---

## 🎯 QUICK SUMMARY

**Three critical updates needed:**

1. **Edit `/home/zealolag/public_html/index.php`**
   - Change `__DIR__.'/../vendor'` to `__DIR__.'/../pms/vendor'`
   - Change `__DIR__.'/../bootstrap'` to `__DIR__.'/../pms/bootstrap'`
   - Change `__DIR__.'/../storage'` to `__DIR__.'/../pms/storage'`

2. **Recreate storage symlink:**
   - From: `/home/zealolag/public_html/storage`
   - To: `/home/zealolag/pms/storage/app/public`

3. **Test:**
   - Visit https://pms.zealotagriworks.com/
   - Should work!

---

**Created:** December 8, 2025  
**Status:** Files moved, needs path updates in index.php
