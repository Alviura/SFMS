# Fix for "Forbidden" Error on Root Domain Access

## Problem
Accessing **https://pms.zealotagriworks.com/** shows "Forbidden" error, but **https://pms.zealotagriworks.com/force_storage_symlink.php** worked.

## Root Cause Analysis
Based on the symlink script showing path `/home/kingsmaa/public_html/pms`, your setup is:
- **Domain:** pms.zealotagriworks.com
- **App Location:** /home/kingsmaa/public_html/pms/
- **Public Directory:** /home/kingsmaa/public_html/pms/public/

The domain is pointing to a different location than where your app is installed.

---

## SOLUTION OPTIONS

### ✅ OPTION 1: Change Domain Document Root (BEST & RECOMMENDED)

This is the cleanest solution and follows Laravel best practices.

#### Steps:
1. **Log into cPanel**
2. Go to: **Domains** (or Subdomains)
3. Find: **pms.zealotagriworks.com**
4. Click: **Manage** or **Edit**
5. Change **Document Root** from:
   ```
   /home/kingsmaa/public_html
   ```
   To:
   ```
   /home/kingsmaa/public_html/pms/public
   ```
6. **Save** and wait 1-2 minutes
7. Test: Visit https://pms.zealotagriworks.com/

**This is the BEST solution!** ✅

---

### ✅ OPTION 2: Create Root .htaccess Redirect

If you can't change the document root, create an .htaccess file in the web root.

#### Where to Place:
The `.htaccess` file should go in: `/home/kingsmaa/public_html/`

#### Content:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect all requests to the pms/public directory
    RewriteCond %{REQUEST_URI} !^/pms/public/
    RewriteRule ^(.*)$ /pms/public/$1 [L,QSA]
</IfModule>
```

#### Steps:
1. Open **cPanel File Manager**
2. Navigate to: `/home/kingsmaa/public_html/`
3. Create/Edit file: `.htaccess`
4. Add the content above
5. Save
6. Test: Visit https://pms.zealotagriworks.com/

---

### ✅ OPTION 3: Create index.php Redirect (Fallback)

If .htaccess doesn't work, use a PHP redirect.

#### Steps:
1. Open **cPanel File Manager**
2. Navigate to: `/home/kingsmaa/public_html/`
3. Create file: `index.php`
4. Add this content:
```php
<?php
// Redirect to Laravel public directory
header('Location: /pms/public/');
exit;
?>
```
5. Save
6. Test: Visit https://pms.zealotagriworks.com/

---

### ✅ OPTION 4: Move Application Files (Advanced)

If none of the above work, restructure the deployment.

#### Current Structure:
```
/home/kingsmaa/public_html/          ← Domain points here
    /pms/                             ← App is here
        /app/
        /public/
        /storage/
        etc...
```

#### New Structure:
```
/home/kingsmaa/                       ← App root (outside web root)
    /kingsmart_farm/
        /app/
        /bootstrap/
        /config/
        /storage/
        etc...
    /public_html/                     ← Domain points here
        /index.php                    ← Moved from public/
        /css/                         ← Moved from public/
        /js/                          ← Moved from public/
        /.htaccess                    ← Moved from public/
        etc...
```

#### Steps:
1. Move ALL files from `pms/public/*` to `/public_html/`
2. Move `pms/` directory to `/home/kingsmaa/kingsmart_farm/`
3. Edit `/public_html/index.php` and update paths:

**Find these lines:**
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

**Change to:**
```php
require __DIR__.'/../kingsmart_farm/vendor/autoload.php';
$app = require_once __DIR__.'/../kingsmart_farm/bootstrap/app.php';
```

4. Save and test

---

## QUICK DIAGNOSIS

### Check Your Current Setup:

1. **Via cPanel File Manager, check:**
   - Where does pms.zealotagriworks.com point to?
   - Where are your Laravel files located?

2. **Via cPanel → Domains:**
   - What is the Document Root for pms.zealotagriworks.com?

3. **Expected Layout:**
   ```
   [Document Root]
       /public/
           /index.php      ← Laravel entry point
           /.htaccess      ← Laravel rewrite rules
           /build/         ← Assets
   ```

---

## IMMEDIATE FIX (Try This First)

### Test 1: Try Accessing with /pms/public/
Visit: **https://pms.zealotagriworks.com/pms/public/**

**If this works:**
- The app is installed in a subdirectory
- Use **Option 2** (root .htaccess redirect)
- OR better: Use **Option 1** (change document root)

**If this doesn't work:**
- The document root might already be pointing to pms/
- Use **Option 1** to point to pms/public/

### Test 2: Check File Location
Upload a test file:
1. Create `test.txt` in `/home/kingsmaa/public_html/`
2. Visit: https://pms.zealotagriworks.com/test.txt
3. If it shows, the domain points to public_html/
4. Delete test.txt after checking

---

## RECOMMENDED SOLUTION PATH

Based on your setup, here's what you should do:

### Step 1: Verify Document Root
1. Log into cPanel
2. Go to: Domains/Subdomains
3. Check where pms.zealotagriworks.com points

### Step 2: Apply Best Solution
- **If it points to `/public_html/`** → Use Option 2 (root .htaccess)
- **If it points to `/public_html/pms/`** → Use Option 1 (change to pms/public)
- **If you have control** → Always use Option 1 (best practice)

### Step 3: Upload Correct .htaccess
I'll create the correct files for each scenario.

---

## FILES TO UPLOAD

### For Web Root (/home/kingsmaa/public_html/.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect to pms/public subdirectory
    RewriteCond %{REQUEST_URI} !^/pms/public/
    RewriteRule ^(.*)$ /pms/public/$1 [L,QSA]
</IfModule>
```

### For App Root (/home/kingsmaa/public_html/pms/.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect to public subdirectory
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ /public/$1 [L,QSA]
</IfModule>
```

---

## VERIFICATION

After applying the fix:

✅ Visit: https://pms.zealotagriworks.com/
✅ Should show: Laravel login/home page
✅ No "Forbidden" error
✅ Assets (CSS/JS) load correctly

---

## TROUBLESHOOTING

### Still Getting Forbidden?
1. **Check .htaccess location** - Must be in correct directory
2. **Check mod_rewrite** - Must be enabled (contact host)
3. **Check file permissions** - .htaccess should be 644
4. **Clear browser cache** - Hard refresh (Ctrl+Shift+R)
5. **Check error logs** - cPanel → Error Logs

### Getting 404 errors?
- The paths in .htaccess might be wrong
- Check actual file structure in cPanel

### Assets not loading?
- Update APP_URL in .env
- Should be: `APP_URL=https://pms.zealotagriworks.com`

---

## NEED MORE HELP?

Provide these details:
1. cPanel Domains page screenshot (showing document root)
2. File Manager screenshot (showing directory structure)
3. What happens when you visit: https://pms.zealotagriworks.com/pms/public/

---

**Created:** December 8, 2025  
**For:** KingSmart Farm Deployment Issue
