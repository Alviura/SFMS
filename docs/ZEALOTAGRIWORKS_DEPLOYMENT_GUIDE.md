# KingSmart Farm - Complete Production Deployment Guide
## For zealotagriworks.com (cPanel without SSH)

---

## 🎯 PRE-DEPLOYMENT CHECKLIST

### ✅ Files Ready
- [x] Frontend assets built (`npm run build` completed)
- [x] Production .env file created (`.env.production`)
- [x] Production .htaccess files optimized
- [x] Storage symlink helper script created
- [x] Database export script ready

---

## 📦 STEP 1: EXPORT YOUR DATABASE

### Option A: Using the Export Script (Recommended)
1. Double-click `export_database.bat` in your project root
2. This will create `database_export.sql` file
3. Keep this file ready for upload

### Option B: Manual Export via phpMyAdmin
1. Open http://localhost/phpmyadmin
2. Select your database (likely `kingsmart_farm`)
3. Click "Export" tab
4. Choose "Quick" export method
5. Click "Go" and save the SQL file

---

## 🌐 STEP 2: CREATE DATABASE IN CPANEL

1. **Login to cPanel** at https://zealotagriworks.com/cpanel or https://zealotagriworks.com:2083

2. **Navigate to MySQL Databases**
   - Find and click "MySQL Databases" icon

3. **Create New Database**
   - Database Name: `zealotag_kingsmart` (or your preferred name)
   - Click "Create Database"
   - **Note down the full database name** (usually prefixed with your cPanel username)

4. **Create Database User**
   - Username: `zealotag_kingsmart_user` (or your preferred name)
   - Generate a strong password (click "Password Generator")
   - **IMPORTANT: Copy and save these credentials securely!**
   - Click "Create User"

5. **Add User to Database**
   - Select the database you created
   - Select the user you created
   - Check "ALL PRIVILEGES"
   - Click "Make Changes"

---

## 📤 STEP 3: UPLOAD APPLICATION FILES

### Method 1: Using File Manager (For All Files)

1. **Login to cPanel File Manager**
   - Navigate to `public_html` directory

2. **Create Application Directory** (Optional but Recommended)
   - Option A: Create a subfolder like `farm` or `kingsmart`
   - Option B: Use root `public_html` directly (if this is your main site)

3. **Upload Project as ZIP**
   - Click "Upload" button
   - Drag and drop your entire `kingsmart_farm` folder as a ZIP file
   - **OR** Compress your local folder first, then upload the ZIP

4. **Extract Files**
   - Right-click the uploaded ZIP file
   - Select "Extract"
   - Wait for extraction to complete
   - Delete the ZIP file after extraction

5. **Important Files to Upload/Verify:**
   ```
   ✓ All app/ folder contents
   ✓ All public/ folder contents (including build/)
   ✓ All vendor/ folder contents
   ✓ All routes/ folder contents
   ✓ All resources/ folder contents
   ✓ All config/ folder contents
   ✓ All database/ folder contents
   ✓ All storage/ folder contents
   ✓ .env.production file
   ✓ create_storage_link.php file
   ✓ artisan file
   ✓ composer.json and composer.lock
   ```

### Method 2: Using FTP Client (Alternative)

1. **Get FTP Credentials from cPanel**
   - Go to "FTP Accounts" in cPanel
   - Use main account or create a new FTP account

2. **Use FTP Client** (FileZilla, WinSCP, etc.)
   - Host: ftp.zealotagriworks.com or your server IP
   - Username: Your cPanel username
   - Password: Your cPanel password
   - Port: 21

3. **Upload All Files**
   - Upload the entire project to the appropriate directory

---

## ⚙️ STEP 4: CONFIGURE ENVIRONMENT FILE

1. **Locate `.env.production` File**
   - In cPanel File Manager, navigate to your application root
   - Find `.env.production`

2. **Rename to `.env`**
   - Right-click `.env.production`
   - Select "Rename"
   - Change name to `.env`

3. **Edit `.env` File**
   - Right-click `.env`
   - Select "Edit"
   - Update the following values:

```env
APP_NAME="KingSmart Farm Management System"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://zealotagriworks.com

LOG_CHANNEL=stack
LOG_LEVEL=error

# Update with YOUR actual database credentials from Step 2
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=zealotag_kingsmart
DB_USERNAME=zealotag_kingsmart_user
DB_PASSWORD=your_actual_password_here

# Update with YOUR email settings
MAIL_MAILER=smtp
MAIL_HOST=mail.zealotagriworks.com
MAIL_PORT=587
MAIL_USERNAME=noreply@zealotagriworks.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@zealotagriworks.com"
MAIL_FROM_NAME="KingSmart Farm Management System"
```

4. **Generate APP_KEY** (CRITICAL!)
   - Visit: https://generate-random.org/laravel-key-generator
   - Copy the generated key (looks like: `base64:xxxxxxxxxxxx`)
   - Paste it as the `APP_KEY` value
   - **OR** Use this PHP code in a temporary file:
   ```php
   <?php
   echo 'base64:' . base64_encode(random_bytes(32));
   ```

5. **Save the file**

---

## 🗄️ STEP 5: IMPORT DATABASE

1. **Open phpMyAdmin in cPanel**
   - Find and click "phpMyAdmin" icon

2. **Select Your Database**
   - Click on the database you created (e.g., `zealotag_kingsmart`)

3. **Import SQL File**
   - Click "Import" tab
   - Click "Choose File"
   - Select your `database_export.sql` file
   - Scroll down and click "Go"
   - Wait for import to complete (may take a few minutes)

4. **Verify Import**
   - Check that all tables are created
   - You should see tables like:
     - users
     - poultry_farms
     - poultry_houses
     - poultry_batches
     - chart_of_accounts
     - etc.

---

## 🔗 STEP 6: CONFIGURE DOMAIN/SUBDOMAIN

### Option A: Main Domain Configuration

1. **Update Document Root**
   - In cPanel, go to "Domains" or "Addon Domains"
   - Edit your domain settings
   - Change Document Root to: `/home/username/public_html/kingsmart_farm/public`
   - Replace `username` with your actual cPanel username
   - Replace `kingsmart_farm` with your actual folder name if different

### Option B: Subdomain Configuration

1. **Create Subdomain**
   - Go to "Subdomains" in cPanel
   - Subdomain: `farm` or `app`
   - Document Root: Point to `/home/username/public_html/kingsmart_farm/public`
   - Click "Create"

### Option C: Subfolder Access (Quick Test)

1. **For Testing Only**
   - Place `.htaccess.root` file in your application root
   - Rename it to `.htaccess`
   - Access via: https://zealotagriworks.com/kingsmart_farm/public

---

## 🔐 STEP 7: SET FILE PERMISSIONS

1. **Set Storage Permissions**
   - Navigate to `storage` folder
   - Right-click → Permissions
   - Set to `755` or `775`
   - Check "Recurse into subdirectories"
   - Apply changes

2. **Set Bootstrap Cache Permissions**
   - Navigate to `bootstrap/cache` folder
   - Right-click → Permissions
   - Set to `755` or `775`

3. **Verify .env Permissions**
   - Navigate to `.env` file
   - Right-click → Permissions
   - Set to `644` (read-only for security)

4. **Set Public Permissions**
   - Navigate to `public` folder
   - Right-click → Permissions
   - Set to `755`

---

## 🔗 STEP 8: CREATE STORAGE SYMLINK

1. **Access the Storage Link Creator**
   - Open your browser
   - Navigate to: `https://zealotagriworks.com/create_storage_link.php`
   - OR if in subfolder: `https://zealotagriworks.com/kingsmart_farm/create_storage_link.php`

2. **Run the Script**
   - You should see a success message
   - The script creates a symlink from `public/storage` to `storage/app/public`

3. **Delete the Script**
   - Go back to cPanel File Manager
   - Delete `create_storage_link.php` for security
   - **IMPORTANT: Do not skip this step!**

---

## 🧪 STEP 9: TEST YOUR APPLICATION

1. **Access Your Site**
   - Navigate to: https://zealotagriworks.com
   - OR your configured subdomain/folder

2. **Check for Errors**
   - If you see a Laravel error page, check:
     - Database credentials in `.env`
     - File permissions
     - Storage symlink
   
3. **Common Issues & Solutions:**

   **Issue: 500 Internal Server Error**
   - Check `.env` file exists and is configured
   - Verify `APP_KEY` is set
   - Check file permissions (storage, bootstrap/cache)
   - Review error logs in cPanel

   **Issue: Database Connection Error**
   - Verify database credentials in `.env`
   - Check database exists in phpMyAdmin
   - Ensure user has privileges

   **Issue: CSS/JS Not Loading**
   - Verify `public/build/` folder exists and has files
   - Check APP_URL in `.env` matches your domain
   - Clear browser cache

   **Issue: Images Not Displaying**
   - Verify storage symlink was created
   - Check file permissions on storage folder

4. **Test Login**
   - Try to access: https://zealotagriworks.com/login
   - If you don't have a user, you may need to create one via database

---

## 👤 STEP 10: CREATE ADMIN USER (If Needed)

### Option A: Via phpMyAdmin

1. **Open phpMyAdmin**
2. **Select your database**
3. **Click on `users` table**
4. **Click "Insert" tab**
5. **Fill in the following:**
   - name: Your Name
   - email: your@email.com
   - password: Use this function:
     ```
     MD5('your_password')  // Not secure, but quick for testing
     ```
     OR for better security, generate a bcrypt hash using:
     https://bcrypt-generator.com/ (use default rounds: 10)
   - created_at: Current timestamp
   - updated_at: Current timestamp

### Option B: Create Registration Script (Temporary)

1. **Create file: `register_admin.php` in public folder**
2. **Add this code:**
```php
<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@zealotagriworks.com',
    'password' => Hash::make('YourSecurePassword123!'),
]);

echo "Admin user created successfully!<br>";
echo "Email: " . $user->email . "<br>";
echo "Password: YourSecurePassword123!<br>";
echo "<br><strong>DELETE THIS FILE IMMEDIATELY!</strong>";
?>
```
3. **Visit: https://zealotagriworks.com/register_admin.php**
4. **DELETE the file immediately after use**

---

## 🔒 STEP 11: SECURITY HARDENING

1. **Force HTTPS**
   - Already enabled in `public/.htaccess`
   - Verify by accessing http://zealotagriworks.com (should redirect to https)

2. **Enable SSL Certificate** (If not already)
   - In cPanel, go to "SSL/TLS Status"
   - Click "Run AutoSSL" for free Let's Encrypt certificate
   - Wait for certificate installation

3. **Protect Sensitive Files**
   - Verify `.env` is not accessible via browser
   - Test: https://zealotagriworks.com/.env (should show 403 Forbidden)

4. **Hide Laravel Version**
   - Already protected by `.htaccess` rules

5. **Disable PHP Error Display**
   - In cPanel → Select PHP Version → Options
   - Set `display_errors` to `Off`
   - Set `log_errors` to `On`

---

## 🎨 STEP 12: FINAL TOUCHES

1. **Clear Browser Cache**
   - Press Ctrl+Shift+Delete
   - Clear all cached images and files

2. **Test All Features**
   - ✓ Login/Logout
   - ✓ Dashboard displays correctly
   - ✓ Navigation works
   - ✓ Forms submit properly
   - ✓ File uploads work
   - ✓ Reports generate
   - ✓ All modules accessible

3. **Mobile Responsiveness**
   - Test on mobile device or browser dev tools
   - Verify all pages are responsive

4. **Setup Cron Jobs** (If needed)
   - In cPanel → Cron Jobs
   - Add Laravel scheduler:
     ```
     * * * * * cd /home/username/public_html/kingsmart_farm && php artisan schedule:run >> /dev/null 2>&1
     ```

---

## 📊 STEP 13: MONITORING & MAINTENANCE

### Daily Checks
- [ ] Check error logs: cPanel → Error Logs
- [ ] Monitor disk space usage
- [ ] Verify backups are running

### Weekly Tasks
- [ ] Review application logs: storage/logs/laravel.log
- [ ] Check database size
- [ ] Test backup restoration

### Monthly Tasks
- [ ] Update Laravel and dependencies (with testing)
- [ ] Review security logs
- [ ] Optimize database tables

---

## 🔧 TROUBLESHOOTING GUIDE

### Laravel Error Logs Location
```
storage/logs/laravel.log
```

### View in cPanel File Manager:
1. Navigate to storage/logs/
2. Right-click laravel.log → View

### Common Error Solutions

#### "No application encryption key"
```
Solution: Generate APP_KEY and add to .env
```

#### "SQLSTATE[HY000] [1045] Access denied"
```
Solution: Check DB credentials in .env
```

#### "Class 'App\Something' not found"
```
Solution: Ensure vendor/ folder is uploaded completely
```

#### "The stream or file could not be opened"
```
Solution: Set correct permissions on storage/
```

#### "Mix manifest not found"
```
Solution: Ensure public/build/ folder exists with manifest.json
```

---

## 📞 SUPPORT RESOURCES

### Laravel Documentation
- https://laravel.com/docs

### cPanel Documentation
- Contact your hosting provider for specific cPanel docs

### Community Support
- Laravel Forums: https://laracasts.com/discuss
- Stack Overflow: Tag questions with 'laravel'

---

## ✅ DEPLOYMENT SUCCESS CHECKLIST

After completing all steps, verify:

- [ ] Application loads without errors
- [ ] Login system works
- [ ] All CSS/JS loads correctly
- [ ] Database connections work
- [ ] File uploads work (test with images)
- [ ] All module pages are accessible
- [ ] Email functionality works (if configured)
- [ ] Mobile responsive design works
- [ ] HTTPS is enforced
- [ ] Admin account created and working
- [ ] Permissions are correctly set
- [ ] Sensitive files are protected
- [ ] Error logging is enabled
- [ ] Backup system is configured

---

## 🎉 CONGRATULATIONS!

Your KingSmart Farm Management System is now live at:
**https://zealotagriworks.com**

### Next Steps:
1. Create user accounts for your team
2. Configure farm-specific settings
3. Import initial data (farms, houses, inventory)
4. Train users on the system
5. Set up regular backups
6. Monitor system performance

### Default Login (If you used the sample admin creation):
- Email: admin@zealotagriworks.com
- Password: (the one you set)

**Remember to change default passwords immediately!**

---

## 📝 IMPORTANT NOTES

1. **Never commit .env file to version control**
2. **Always backup before making changes**
3. **Test updates on staging before production**
4. **Keep Laravel and dependencies updated**
5. **Monitor error logs regularly**
6. **Use strong passwords for all accounts**
7. **Enable two-factor authentication if available**

---

## 📧 NEED HELP?

If you encounter issues:
1. Check the Troubleshooting Guide above
2. Review Laravel error logs
3. Check cPanel error logs
4. Contact your hosting provider for server-related issues
5. Consult Laravel documentation

---

**Document Version:** 1.0  
**Last Updated:** December 8, 2025  
**For:** zealotagriworks.com Deployment
