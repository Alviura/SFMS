# Fix "Forbidden" Error on https://zealotagriworks.com/

## 🔴 Current Problem
You're getting:
```
Forbidden
You don't have permission to access this resource.
```

## 📊 Root Causes & Solutions

The "Forbidden" error occurs when Apache cannot access or display the directory. This happens in Laravel because:
1. **No index file in the root** - The server is looking for an index file but finding only Laravel directories (app, config, etc.)
2. **Directory browsing disabled** - Apache won't show directory listings
3. **Wrong document root** - Server is pointing to Laravel root instead of `public/` directory

---

## ✅ SOLUTION 1: Change Document Root (RECOMMENDED - BEST PRACTICE)

This is the **proper Laravel deployment method** and most secure.

### Steps:

#### 1. Login to cPanel
- Go to your hosting cPanel for zealotagriworks.com

#### 2. Find Domain Settings
- Navigate to **"Domains"** or **"Addon Domains"** section
- Look for **zealotagriworks.com**

#### 3. Edit Document Root
- Click **"Manage"** or **"Edit"** next to the domain
- Find the **"Document Root"** field
- Change it to point to your Laravel **public** directory

**Example paths:**
```
WRONG: /home/username/public_html/
WRONG: /home/username/zealotagriworks.com/

CORRECT: /home/username/public_html/public/
CORRECT: /home/username/zealotagriworks.com/public/
CORRECT: /home/username/zealotagriworks_com/public/
```

The exact path depends on where you uploaded your files. Add `/public` to the end.

#### 4. Save and Test
- Click **Save**
- Wait 1-2 minutes for changes to propagate
- Visit: **https://zealotagriworks.com/**
- Should now show Laravel application (login page or welcome screen)

---

## ✅ SOLUTION 2: Upload Root .htaccess File (QUICK FIX)

If you can't change the document root, use this method.

### Steps:

#### 1. Verify Your File Structure
Your server should have this structure:
```
/home/username/public_html/  (or wherever domain points)
├── .htaccess                 ← UPLOAD THIS (from project root)
├── .env
├── artisan
├── composer.json
├── app/
├── bootstrap/
├── config/
├── database/
├── public/                   ← Laravel public directory
│   ├── index.php
│   ├── .htaccess
│   ├── css/
│   ├── js/
│   └── ...
├── resources/
├── routes/
├── storage/
└── vendor/
```

#### 2. Upload Root .htaccess
The file `.htaccess` in your project root contains:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect all requests to the public directory
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ /public/$1 [L,QSA]
</IfModule>
```

**Upload this file to the same directory where you uploaded:**
- artisan
- composer.json
- app folder
- bootstrap folder
- etc.

#### 3. Show Hidden Files (Important!)
In cPanel File Manager:
- Click **"Settings"** (top right)
- Check **"Show Hidden Files (dotfiles)"**
- Click **Save**

#### 4. Verify Upload
- Navigate to where you uploaded Laravel files
- You should see `.htaccess` file
- It should be at the SAME level as `app/`, `public/`, `artisan`, etc.

#### 5. Test
- Visit: **https://zealotagriworks.com/**
- Should redirect to `public/` and show Laravel app

---

## ✅ SOLUTION 3: Move Public Contents (ALTERNATIVE)

Use this only if Solutions 1 & 2 don't work.

### Steps:

#### 1. Restructure Files

**Move everything FROM `public/` directory TO the web root:**
```
Move these files from /public/ to root:
- index.php
- .htaccess
- css/ folder
- js/ folder
- build/ folder
- images/ folder
- All other public files
```

**Keep Laravel files one level up (outside public access):**
```
/home/username/
├── laravel/               ← Move Laravel files here (secure)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   └── vendor/
│
└── public_html/          ← Only public files here
    ├── index.php         ← From public/
    ├── .htaccess         ← From public/
    ├── css/              ← From public/
    ├── js/               ← From public/
    └── ...
```

#### 2. Update index.php

Open `index.php` (now in web root) and update the paths:

**Find these lines:**
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

**Change to:**
```php
require __DIR__.'/../laravel/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
```

**Also find:**
```php
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
```

**Change to:**
```php
if (file_exists($maintenance = __DIR__.'/../laravel/storage/framework/maintenance.php')) {
```

*(Replace `laravel` with whatever you named the folder)*

#### 3. Test
- Visit: **https://zealotagriworks.com/**

---

## 🔧 ADDITIONAL REQUIRED STEPS

After fixing the "Forbidden" error, complete these steps:

### 1. Set File Permissions

**Using cPanel File Manager:**

| Directory/File | Permission | Recursive? |
|----------------|------------|------------|
| `storage/` | 755 or 775 | Yes ✅ |
| `bootstrap/cache/` | 755 or 775 | Yes ✅ |
| `public/` | 755 | No |
| `.env` | 644 | No |
| `.htaccess` | 644 | No |

**How to set:**
1. Right-click on folder/file
2. Select **"Change Permissions"**
3. Enter numeric value (e.g., 755)
4. Check **"Recurse into subdirectories"** for folders
5. Click **Change Permissions**

### 2. Create Storage Symlink

Laravel needs a symbolic link from `public/storage` to `storage/app/public`.

**Option A: Command Line (if available)**
```bash
cd /path/to/your/application
php artisan storage:link
```

**Option B: Use Provided Script**
1. Upload `force_storage_symlink.php` to your `public/` directory
2. Visit: `https://zealotagriworks.com/force_storage_symlink.php`
3. Should display "Symlink created successfully!"
4. **Delete the script** after use for security

**Option C: Manual Directory (if symlinks not supported)**
1. Create folder: `public/storage/`
2. Manually upload files to this folder when needed

### 3. Verify .env Configuration

Edit `.env` file on the server:

```env
APP_NAME="KingSmart Farm"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://zealotagriworks.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# IMPORTANT: Generate a new key if not set
APP_KEY=base64:your_32_character_key_here
```

**Generate APP_KEY if needed:**
```bash
php artisan key:generate
```

### 4. Clear Caches (if terminal access available)

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
```

---

## 🧪 TESTING CHECKLIST

After implementing the fix, verify:

- [ ] **Homepage loads** - No "Forbidden" error
- [ ] **Login page accessible** - Visit `/login`
- [ ] **CSS loads** - Check browser dev tools (F12)
- [ ] **JavaScript works** - Check console for errors
- [ ] **Images display** - Look for broken image icons
- [ ] **Database connection** - Try logging in
- [ ] **Routes work** - Navigate through the application

---

## 🚨 TROUBLESHOOTING

### Still Getting "Forbidden" Error?

**Check 1: Verify File Location**
- Ensure files are uploaded to the correct directory
- Confirm `.htaccess` is in the right place

**Check 2: Show Hidden Files**
- Enable "Show Hidden Files" in cPanel
- Verify `.htaccess` files are visible

**Check 3: Check Apache Modules**
Contact hosting support to verify:
- `mod_rewrite` is enabled
- `.htaccess` files are allowed (AllowOverride All)

**Check 4: File Permissions**
- `.htaccess` files should be 644
- Directories should be 755
- Files should be 644

**Check 5: PHP Version**
- Ensure PHP 8.1+ is selected
- cPanel → **"Select PHP Version"** or **"MultiPHP Manager"**

### Getting "500 Internal Server Error"?

**Check error logs:**
1. cPanel → **"Error Logs"**
2. Or download: `storage/logs/laravel.log`

**Common causes:**
- Wrong file permissions on storage/
- Missing APP_KEY in .env
- Syntax error in .htaccess
- PHP version incompatibility

**Fix:**
1. Set storage/ to 775
2. Generate APP_KEY: `php artisan key:generate`
3. Check .htaccess syntax
4. Verify PHP version is 8.1+

### Assets Not Loading (CSS/JS)?

**Check 1: APP_URL**
- Ensure `.env` has: `APP_URL=https://zealotagriworks.com`
- No trailing slash!

**Check 2: Build Assets**
- Upload the `public/build/` directory
- Or run: `npm run production` locally and upload

**Check 3: Clear Browser Cache**
- Press: `Ctrl + Shift + R` (hard refresh)
- Or clear browser cache completely

### Database Connection Errors?

**Check .env file:**
```env
DB_CONNECTION=mysql
DB_HOST=localhost  # or 127.0.0.1
DB_PORT=3306
DB_DATABASE=your_actual_database_name
DB_USERNAME=your_actual_database_user
DB_PASSWORD=your_actual_password
```

**Verify in cPanel:**
1. Go to **MySQL Databases**
2. Confirm database exists
3. Confirm user has privileges
4. Note the exact names (case-sensitive!)

---

## 📝 QUICK REFERENCE

### Option 1 (Best): Change Document Root
```
cPanel → Domains → Edit zealotagriworks.com
Document Root: /home/username/your_path/public/
Save → Wait 2 minutes → Test
```

### Option 2 (Quick): Upload .htaccess
```
Upload .htaccess to Laravel root (same level as artisan)
Enable "Show Hidden Files" in cPanel
Verify it's visible
Test site
```

### Option 3 (Alternative): Move Public Files
```
Move public/* to web root
Move other Laravel files one level up
Edit index.php paths
Test site
```

---

## 🎯 RECOMMENDED APPROACH

**Follow these steps in order:**

1. ✅ **Try Solution 1 first** (Change Document Root)
   - Most secure
   - Laravel best practice
   - Easiest to maintain

2. ✅ **If Solution 1 not possible**, try Solution 2 (.htaccess redirect)
   - Good security
   - Quick to implement

3. ✅ **Only use Solution 3** if hosting doesn't support the others
   - More maintenance required
   - Still secure if done correctly

---

## 📞 SUPPORT

If you still can't resolve the issue:

1. **Check hosting documentation** - Look for "Laravel deployment" guides
2. **Contact hosting support** - They can verify server configuration
3. **Check Laravel logs** - Download `storage/logs/laravel.log` for errors
4. **Check Apache error logs** - Available in cPanel

---

## ✅ SUCCESS INDICATORS

**You'll know it's working when:**
- ✅ No "Forbidden" error
- ✅ Laravel login page displays
- ✅ Clean, professional design (not error page)
- ✅ Can navigate to /login, /register, etc.
- ✅ CSS and JavaScript load properly
- ✅ Can log in successfully
- ✅ Dashboard loads after login
- ✅ All navigation works

---

## 🔐 SECURITY REMINDERS

After successful deployment:

- [ ] Set `APP_DEBUG=false` in .env
- [ ] Delete test scripts (force_storage_symlink.php, etc.)
- [ ] Verify `.env` is not publicly accessible
- [ ] Enable HTTPS/SSL certificate
- [ ] Set up automatic backups
- [ ] Keep Laravel and dependencies updated

---

**Created:** December 8, 2025  
**For:** https://zealotagriworks.com/  
**Status:** Forbidden Error - Awaiting Fix Implementation
