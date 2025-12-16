# 🚨 Profile Image Upload Issue - Quick Fix

## The Problem
Profile images work on local development but **DON'T display on live server** (https://pms.kingsmartfarm.com/profile)

## The Solution
**Missing storage symlink on production server**

---

## ⚡ FASTEST FIX (2 minutes)

### Step 1: Upload the Fix File
Upload `fix_storage_link.php` to your server's root directory (same folder as `index.php`)

### Step 2: Run the Fix
Open your browser and visit:
```
https://pms.kingsmartfarm.com/fix_storage_link.php
```

### Step 3: Follow Instructions
The script will automatically:
- ✅ Create missing directories
- ✅ Create the storage symlink
- ✅ Set correct permissions
- ✅ Test everything

### Step 4: Delete the Fix File
**⚠️ IMPORTANT:** After the fix works, delete `fix_storage_link.php` from your server

### Step 5: Test It
1. Go to https://pms.kingsmartfarm.com/profile
2. Click "Change Photo"
3. Upload an image
4. Verify it displays correctly ✅

---

## 🔧 Alternative: SSH Method

If you have SSH access:
```bash
cd /path/to/your/project
php artisan storage:link
```

---

## ❓ Why This Happens

**Laravel stores files in:** `storage/app/public/avatars/`  
**But serves them from:** `public/storage/avatars/`

A **symbolic link** connects these two directories. Your local development has this link, but the live server doesn't.

---

## 📖 Need More Details?

See the complete guide: **STORAGE_FIX_GUIDE.md**

---

## ✅ Success Indicators

After the fix, you should see:
- Profile images upload successfully
- Images display immediately
- No 404 errors in browser console
- Direct URL works: `https://pms.kingsmartfarm.com/storage/avatars/yourimage.jpg`

---

## 🆘 Still Not Working?

1. Check file permissions (should be 755 for directories)
2. Clear your browser cache
3. Check Laravel logs: `storage/logs/laravel.log`
4. See troubleshooting in `STORAGE_FIX_GUIDE.md`

---

**Quick Support Checklist:**
- [ ] Uploaded fix_storage_link.php
- [ ] Ran the script in browser
- [ ] Saw "SUCCESS" message
- [ ] Deleted fix_storage_link.php
- [ ] Tested image upload
- [ ] Image displays correctly
- [ ] Cleared browser cache

**That's it!** 🎉
