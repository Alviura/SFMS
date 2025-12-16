# 🔧 Profile Image Upload Fix Guide

## Problem Description

Profile images are uploading successfully on **local development** but **not displaying on the live server** at `https://pms.kingsmartfarm.com/profile`.

## Root Cause

The issue is caused by a **missing symbolic link** on the live server. Laravel stores uploaded files in `storage/app/public` but serves them from `public/storage`. A symbolic link connects these two directories, and it's missing on your production server.

---

## 🚀 Quick Fix (Recommended)

### Method 1: Using the Fix Script

1. **Upload the fix script** to your live server:
   - Upload `fix_storage_link.php` to the root directory (same location as `index.php`)
   
2. **Run the script** by visiting:
   ```
   https://pms.kingsmartfarm.com/fix_storage_link.php
   ```

3. **Follow the on-screen instructions** - the script will:
   - Check if storage directories exist
   - Create necessary directories if missing
   - Attempt to create the symbolic link
   - Test write permissions
   - Provide detailed status and instructions

4. **⚠️ IMPORTANT: Delete the fix script** immediately after running it for security

5. **Test the fix**:
   - Go to https://pms.kingsmartfarm.com/profile
   - Upload a new avatar image
   - Verify the image displays correctly

---

### Method 2: Using SSH (if you have access)

If you have SSH access to your server:

```bash
cd /path/to/your/project
php artisan storage:link
```

This is the standard Laravel command to create the storage symlink.

---

### Method 3: Manual Fix via cPanel/File Manager

If the automated script fails:

1. **Login to cPanel/File Manager**

2. **Navigate to your project root directory**

3. **Create the symlink manually:**
   - If your hosting supports symlinks via File Manager:
     - Right-click in the `public` folder
     - Select "Create Symbolic Link"
     - Link name: `storage`
     - Target: `../storage/app/public`

4. **If symlinks are not supported**, see "Alternative Solutions" below

---

## 🔍 Verification Steps

After applying the fix, verify it worked:

1. **Check the symlink exists:**
   - Look for `public/storage` folder
   - It should be a symbolic link (often shown with an arrow icon)

2. **Test file upload:**
   - Go to https://pms.kingsmartfarm.com/profile
   - Click "Change Photo"
   - Upload an image
   - The image should display immediately

3. **Check file locations:**
   - Uploaded file should be in: `storage/app/public/avatars/`
   - Accessible via: `https://pms.kingsmartfarm.com/storage/avatars/filename.jpg`

---

## 🔄 Alternative Solutions (If Symlinks Are Not Supported)

Some shared hosting providers disable symlink functionality. If that's your case:

### Option A: Store Files Directly in Public

Modify `app/Http/Controllers/ProfileController.php`:

```php
// Instead of:
$avatarFile->storeAs('avatars', $avatarName, 'public');

// Use:
$avatarFile->move(public_path('avatars'), $avatarName);

// And update the avatar URL:
'avatar_url' => asset('avatars/' . $avatarName)
```

### Option B: Use a Cron Job to Sync Files

Create a cron job that runs every minute to copy files:

```bash
*/1 * * * * rsync -av /path/to/storage/app/public/ /path/to/public/storage/
```

### Option C: Contact Your Hosting Provider

Ask them to:
- Enable symlink support for your account
- Create the symlink for you manually
- Provide alternative file storage solutions

---

## 📋 Troubleshooting

### Issue: "Permission Denied" Error

**Solution:**
```bash
# Set correct permissions
chmod -R 755 storage/app/public
chmod -R 755 public/storage
```

### Issue: Files Upload But Don't Display

**Possible causes:**
1. Wrong file path in code
2. .htaccess blocking access
3. Incorrect permissions

**Check:**
- Can you access the file directly? 
  `https://pms.kingsmartfarm.com/storage/avatars/filename.jpg`
- Check browser console for 404 errors
- Verify the file exists in `storage/app/public/avatars/`

### Issue: Symlink Points to Wrong Location

**Solution:**
```bash
# Remove incorrect symlink
rm public/storage

# Create correct symlink
ln -s ../storage/app/public public/storage
```

### Issue: "Function symlink() is disabled"

Your hosting provider has disabled symlinks. Use Alternative Solutions above.

---

## 🔐 Security Notes

1. **Delete `fix_storage_link.php`** after running it
2. Ensure `storage` directory is not publicly accessible
3. Only `public/storage` should be web-accessible
4. Set appropriate file permissions (755 for directories, 644 for files)

---

## 📊 Understanding Laravel Storage

```
Project Root
│
├── public/
│   ├── storage/  ← Symlink to storage/app/public (web-accessible)
│   │   └── avatars/
│   │       └── 1234567890_1.jpg (accessible via URL)
│   └── index.php
│
└── storage/
    ├── app/
    │   └── public/  ← Actual storage location (not web-accessible)
    │       └── avatars/
    │           └── 1234567890_1.jpg (actual file)
    └── logs/
```

**How it works:**
- Files are stored in `storage/app/public/avatars/`
- Accessed via `public/storage/avatars/` (through symlink)
- URL: `https://yourdomain.com/storage/avatars/filename.jpg`

---

## 📞 Getting Help

If you continue to experience issues:

1. Check the error logs:
   - `storage/logs/laravel.log`
   - cPanel Error Logs

2. Enable debug mode temporarily (`.env`):
   ```
   APP_DEBUG=true
   ```

3. Check browser console for JavaScript errors

4. Verify file permissions are correct

5. Contact your hosting provider's support

---

## ✅ Expected Results After Fix

- ✅ Profile images upload successfully
- ✅ Images display immediately after upload
- ✅ Images persist across sessions
- ✅ Images accessible via direct URL
- ✅ No 404 errors in browser console
- ✅ Files stored in `storage/app/public/avatars/`
- ✅ Files accessible via `public/storage/avatars/`

---

## 🎯 Quick Checklist

- [ ] Uploaded `fix_storage_link.php` to server
- [ ] Ran the fix script via browser
- [ ] Reviewed the script output
- [ ] Verified symlink exists in `public/storage`
- [ ] Tested image upload on profile page
- [ ] Confirmed image displays correctly
- [ ] Deleted `fix_storage_link.php` from server
- [ ] Checked file permissions (755 for directories)
- [ ] Tested on multiple browsers
- [ ] Cleared browser cache

---

## 📝 Notes for Future Deployments

When deploying to a new server, always remember to:

1. Run `php artisan storage:link` (or use the fix script)
2. Set correct file permissions
3. Verify .htaccess is configured correctly
4. Test file uploads before going live
5. Add storage link creation to your deployment script

---

**Last Updated:** January 10, 2025  
**Status:** Ready for Production Use
