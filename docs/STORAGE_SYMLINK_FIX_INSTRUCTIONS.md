# Storage Symlink Fix Instructions
## For https://pms.zealotagriworks.com/

## Current Status
✅ **GOOD NEWS**: Site is now accessible! "Forbidden" error is fixed.
❌ **Needs Fix**: Storage symlink creation failed

---

## Problem
The `public/storage` directory already exists as a regular folder, preventing the symlink from being created.

---

## SOLUTION - Choose One Method:

### METHOD 1: Manual Delete + Re-run Script (EASIEST)

#### Step 1: Delete the Existing Directory
1. Log into **cPanel File Manager**
2. Navigate to: `/public_html/pms/public/` (or wherever your app is)
3. Find the **`storage`** folder/directory
4. **Right-click** → **Delete**
5. Confirm deletion

#### Step 2: Re-run the Symlink Script
1. Visit: https://pms.zealotagriworks.com/force_storage_symlink.php
2. It should now succeed in creating the symlink
3. Verify you see "✓ Symlink created successfully"

#### Step 3: Delete the Script (SECURITY)
1. Go back to cPanel File Manager
2. Navigate to: `/public_html/pms/public/`
3. Delete: **`force_storage_symlink.php`**
4. This is critical for security!

---

### METHOD 2: Using cPanel Terminal (IF AVAILABLE)

If your hosting has Terminal access:

```bash
# Navigate to your application directory
cd /home/kingsmaa/public_html/pms

# Remove the existing storage directory
rm -rf public/storage

# Create the symlink
php artisan storage:link

# Verify it was created
ls -la public/ | grep storage
```

Expected output: `storage -> ../storage/app/public`

**After success, delete the force_storage_symlink.php file!**

---

### METHOD 3: Using SSH (IF AVAILABLE)

If you have SSH access:

```bash
# SSH into your server
ssh your_username@your_server

# Navigate to application
cd /home/kingsmaa/public_html/pms

# Remove existing directory
rm -rf public/storage

# Create symlink
php artisan storage:link

# Exit
exit
```

**After success, delete the force_storage_symlink.php file!**

---

### METHOD 4: Alternative Solution (If symlink keeps failing)

If symlink creation continues to fail, you can store files directly in `public/avatars`:

#### Option A: Create Manual Directory Structure
1. In cPanel File Manager, go to `public/`
2. Create folder: **`avatars`**
3. Set permissions to **755**

#### Option B: Modify Configuration
Some hosting environments don't support symlinks. In this case, you can:
1. Upload files directly to `public/avatars` or `public/uploads`
2. Update your file upload code to use these paths directly

---

## VERIFICATION STEPS

After completing the fix:

### Check 1: Verify Symlink Exists
In cPanel File Manager:
- Go to `public/` directory
- You should see `storage` (it may show as a link icon or different color)
- If you click it, it should go to `../storage/app/public`

### Check 2: Test File Uploads
1. Log into your application
2. Try uploading a profile picture or any file
3. Verify the file appears correctly
4. Check that images load properly

### Check 3: Security
- [ ] Confirm `force_storage_symlink.php` is DELETED from public folder
- [ ] Verify uploaded files are accessible via browser
- [ ] Check file permissions are correct (755 for directories, 644 for files)

---

## IMPORTANT NOTES

### Why Symlinks Matter
Laravel uses symlinks to:
- Keep storage files outside the web root for security
- Make them accessible via `public/storage` URL
- Separate private files from public files

### If Symlinks Don't Work
Some shared hosting environments disable symlink creation. If this is your case:

**Workaround:**
1. Store files directly in `public/uploads` or `public/avatars`
2. Update your controllers to use these paths
3. This is less secure but works on restricted hosting

**Ask Your Host:**
- If symlinks can be enabled
- If `php artisan` commands can be run
- What their recommended file storage approach is

---

## TROUBLESHOOTING

### Issue: "Permission Denied" when deleting
**Solution:** 
- Check file permissions
- Try selecting the folder, right-click → Permissions → Set to 777 temporarily
- Delete the folder
- (Don't forget to set proper permissions after)

### Issue: Symlink still fails after deletion
**Solution:**
- Use cPanel Terminal or SSH (Methods 2 or 3)
- OR use the alternative direct storage method (Method 4)

### Issue: Files upload but don't display
**Solution:**
- Check `APP_URL` in `.env` matches your domain exactly
- Verify file permissions in `storage/app/public/`
- Check browser console for 404 errors on file URLs

---

## CURRENT SERVER PATH

Based on the script output, your application is at:
```
/home/kingsmaa/public_html/pms
```

Your storage directories:
```
Storage: /home/kingsmaa/public_html/pms/storage/app/public
Public:  /home/kingsmaa/public_html/pms/public/storage
```

---

## NEXT STEPS SUMMARY

1. ✅ Site is accessible (Forbidden error fixed)
2. ⏳ Delete `public/storage` directory via cPanel File Manager
3. ⏳ Re-run force_storage_symlink.php
4. ⏳ Delete force_storage_symlink.php for security
5. ⏳ Test file uploads
6. ✅ All done!

---

## SUCCESS INDICATORS

You'll know everything is working when:
- ✅ Site loads without errors
- ✅ Can log in successfully
- ✅ Images and assets display
- ✅ File uploads work
- ✅ No storage-related errors in logs
- ✅ force_storage_symlink.php is deleted

---

**Last Updated:** December 8, 2025
**Status:** Main issue (Forbidden error) resolved. Storage symlink pending manual cleanup.
