# Landing Page vs Laravel App Issue - DIAGNOSIS & FIX

## 🔍 Current Situation

You're seeing:
1. **Homepage:** A marketing landing page for "Zealot Agriworks" (purple theme)
2. **Login page (/login):** "Not Found" error

## ❗ The Problem

The domain **pms.zealotagriworks.com** is currently loading a **static landing/marketing page**, NOT your Laravel application.

Your Laravel app files are uploaded to:
```
/home/zealotagr/public_html/cwp_1516c1182244d33224132a7a8b8d34a/
```

But the domain is likely pointing to a different directory or there's another index file taking precedence.

---

## 🔧 DIAGNOSIS STEPS

### Step 1: Check What's Being Loaded

In **cPanel File Manager**, navigate to where the domain points and look for:
- `index.html` 
- `index.htm`
- `index.php` (not Laravel's)

These files will load BEFORE Laravel's `public/index.php`.

### Step 2: Identify the Marketing Page Location

The purple "Zealot Agriworks" page you're seeing is likely in:
- `/home/zealotagr/public_html/` (root)
- OR another subdirectory

---

## ✅ SOLUTIONS

### SOLUTION 1: Change Domain Document Root (RECOMMENDED)

Make the domain point directly to your Laravel public directory:

1. **cPanel** → **Domains**
2. Find **pms.zealotagriworks.com**
3. Click **Manage** or **Edit**
4. Set **Document Root** to:
   ```
   /home/zealotagr/public_html/cwp_1516c1182244d33224132a7a8b8d34a/public
   ```
5. **Save** and wait 1-2 minutes
6. Test: **https://pms.zealotagriworks.com/**
   - Should now show Laravel login page (white/clean design)
   - NOT the purple marketing page

---

### SOLUTION 2: Remove/Rename Conflicting Files

If you can't change document root:

#### Find the Current Index Files:
1. Open **cPanel File Manager**
2. Navigate to where **pms.zealotagriworks.com** currently points
3. Look for these files in the root:
   - `index.html`
   - `index.htm`  
   - `index.php` (if it's not Laravel's)

#### Rename or Delete:
- **Rename** them (add `.bak` extension):
  - `index.html` → `index.html.bak`
  - `index.htm` → `index.htm.bak`
- Or **Move** them to a backup folder
- Or **Delete** them if not needed

#### Then:
The `.htaccess` file you uploaded should redirect to `/public/` directory where your Laravel app is.

---

### SOLUTION 3: Create Subdomain for Laravel App

If the main domain needs to keep the landing page:

1. Create a **subdomain**: `app.pms.zealotagriworks.com` or `dashboard.pms.zealotagriworks.com`
2. Point its document root to:
   ```
   /home/zealotagr/public_html/cwp_1516c1182244d33224132a7a8b8d34a/public
   ```
3. Use this URL for your Laravel application
4. Keep the marketing page on the main domain

---

## 🧪 TESTING

### What You Should See After Fix:

**BEFORE (Current - Wrong):**
- Homepage: Purple "Zealot Agriworks" marketing page
- /login: "Not Found"

**AFTER (Correct - Laravel):**
- Homepage: Laravel welcome page OR redirect to login
- /login: White/clean Laravel login form with email & password fields

### Laravel Login Page Should Show:
- Clean, minimal design (not purple marketing theme)
- Email field
- Password field
- "Remember Me" checkbox
- "Login" button
- Possibly "Forgot Password?" link

---

## 🔍 VERIFY YOUR CURRENT SETUP

### Quick Check:
1. In **cPanel → Domains** section:
   - What is the **Document Root** for pms.zealotagriworks.com?
   - Write it down

2. In **File Manager**, navigate to that document root:
   - What files do you see?
   - Is there an `index.html` or `index.htm`?
   - Do you see `app/`, `bootstrap/`, `public/` folders?

3. Check the `.htaccess` file:
   - Does it exist in the document root?
   - What does it contain?

---

## 📋 ACTION PLAN

Based on your setup, here's what to do:

### Option A: If you want Laravel as the main site
1. **cPanel → Domains** → Edit pms.zealotagriworks.com
2. Change document root to include `/public` at the end
3. Save and test

### Option B: If you want to keep the landing page
1. Create a subdomain for the Laravel app
2. Point it to the Laravel public directory
3. Access your app via the subdomain

### Option C: Remove landing page files
1. Find and rename/delete index.html, index.htm
2. Let .htaccess redirect to /public/
3. Test

---

## ⚠️ IMPORTANT NOTES

### The Landing Page is NOT Part of Your Laravel App
- The purple Zealot Agriworks page is a separate marketing site
- Your Laravel application is the farm management system
- They should be separated or one should replace the other

### Expected Laravel Routes:
```
/               → Home/Dashboard (after login) or redirect to /login
/login          → Login form
/register       → Registration form (if enabled)
/dashboard      → User dashboard after login
/admin          → Admin panel
/poultry/*      → Poultry management routes
/dairy/*        → Dairy management routes
```

### If /login Still Shows "Not Found":
1. Ensure public/.htaccess is uploaded
2. Check mod_rewrite is enabled (ask hosting)
3. Check file permissions (public/.htaccess should be 644)
4. Clear browser cache (Ctrl+Shift+R)
5. Check Laravel error logs: storage/logs/laravel.log

---

## 🎯 RECOMMENDED IMMEDIATE ACTION

**Best Solution:** Change the domain document root to point to your Laravel public folder.

**Steps:**
1. cPanel → Domains
2. Edit pms.zealotagriworks.com  
3. Document Root: `/home/zealotagr/public_html/cwp_1516c1182244d33224132a7a8b8d34a/public`
4. Save
5. Wait 2 minutes
6. Visit: https://pms.zealotagriworks.com/
7. Should see Laravel login page

This is the cleanest, most secure, and Laravel-recommended setup.

---

**Created:** December 8, 2025  
**Issue:** Domain showing landing page instead of Laravel app  
**Status:** Awaiting document root configuration
