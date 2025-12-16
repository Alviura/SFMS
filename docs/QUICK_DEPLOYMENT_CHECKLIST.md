# 🚀 Quick Deployment Checklist for zealotagriworks.com

## ⚡ BEFORE YOU START (Local Machine)

- [ ] Run `export_database.bat` to create database backup
- [ ] Verify `public/build/` folder exists with assets
- [ ] Confirm all files are ready (see deployment guide)

---

## 📋 DEPLOYMENT STEPS (30-60 minutes)

### 1️⃣ Database Setup (5 mins)
- [ ] Login to cPanel (https://zealotagriworks.com/cpanel)
- [ ] Create MySQL database (e.g., `zealotag_kingsmart`)
- [ ] Create database user with strong password
- [ ] Grant ALL PRIVILEGES to user
- [ ] **WRITE DOWN:** Database name, username, password

### 2️⃣ Upload Files (15-30 mins)
- [ ] Compress your `kingsmart_farm` folder to ZIP
- [ ] Login to cPanel File Manager
- [ ] Navigate to `public_html`
- [ ] Upload ZIP file
- [ ] Extract ZIP file
- [ ] Delete ZIP file after extraction

### 3️⃣ Configure Environment (5 mins)
- [ ] Rename `.env.production` to `.env`
- [ ] Edit `.env` file
- [ ] Update database credentials (from step 1)
- [ ] Generate APP_KEY at https://generate-random.org/laravel-key-generator
- [ ] Paste APP_KEY into `.env`
- [ ] Update APP_URL to `https://zealotagriworks.com`
- [ ] Save `.env` file

### 4️⃣ Import Database (10 mins)
- [ ] Open phpMyAdmin in cPanel
- [ ] Select your database
- [ ] Click Import tab
- [ ] Choose `database_export.sql`
- [ ] Click Go and wait for completion
- [ ] Verify tables were created

### 5️⃣ Configure Domain (5 mins)
Choose ONE option:
- [ ] **Option A:** Point domain root to `/public` folder (Recommended)
- [ ] **Option B:** Create subdomain pointing to `/public`
- [ ] **Option C:** Access via subfolder for testing first

### 6️⃣ Set Permissions (3 mins)
- [ ] Set `storage/` to 755 (recursive)
- [ ] Set `bootstrap/cache/` to 755
- [ ] Set `.env` to 644
- [ ] Set `public/` to 755

### 7️⃣ Create Storage Link (2 mins)
- [ ] Visit: `https://zealotagriworks.com/create_storage_link.php`
- [ ] Verify success message
- [ ] **DELETE** `create_storage_link.php` file immediately

### 8️⃣ Test Application (5 mins)
- [ ] Visit https://zealotagriworks.com
- [ ] Verify homepage loads
- [ ] Check CSS/JS loads correctly
- [ ] Test navigation
- [ ] Attempt login (if user exists)

### 9️⃣ Create Admin User (5 mins)
Choose ONE option:
- [ ] Via phpMyAdmin (insert into users table)
- [ ] Via temporary registration script (delete after use)

### 🔟 Security & Final Checks (5 mins)
- [ ] Verify HTTPS works (should auto-redirect)
- [ ] Test that `.env` is not accessible via browser
- [ ] Enable SSL certificate if needed (Let's Encrypt)
- [ ] Delete any temporary helper files
- [ ] Test login with admin user
- [ ] Quick test of main features

---

## ✅ SUCCESS INDICATORS

You should see:
- ✓ Website loads without errors
- ✓ Laravel welcome/login page displays
- ✓ All CSS and JavaScript working
- ✓ HTTPS enabled (padlock icon)
- ✓ Can login successfully
- ✓ Dashboard accessible

---

## ❌ COMMON ISSUES & QUICK FIXES

### 500 Error
```
→ Check .env file exists
→ Verify APP_KEY is set
→ Check storage permissions
```

### Database Error
```
→ Verify database credentials in .env
→ Check database exists in phpMyAdmin
```

### CSS Not Loading
```
→ Check public/build/ folder exists
→ Verify APP_URL in .env
→ Clear browser cache
```

### Can't Login
```
→ Create admin user via phpMyAdmin
→ Check database has users table
```

---

## 📞 NEED DETAILED HELP?

See: `ZEALOTAGRIWORKS_DEPLOYMENT_GUIDE.md` for complete step-by-step instructions.

---

## 🎉 YOU'RE DONE!

Your system is live at: **https://zealotagriworks.com**

**Next Steps:**
1. Create user accounts
2. Import initial farm data
3. Train your team
4. Setup regular backups

**Document Version:** 1.0  
**Deployment Time:** ~30-60 minutes
