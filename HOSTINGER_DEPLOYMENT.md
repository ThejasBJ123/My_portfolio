# 🚀 Hosting on Hostinger: Deployment Guide

This guide will help you migrate your Portfolio Brand OS from localhost/InfinityFree to **thejasbj.com** on Hostinger.

## 1. Prepare your Database
1. Log in to your **Hostinger hPanel**.
2. Go to **Databases** -> **MySQL Databases**.
3. Create a new database:
   - **Database Name**: (e.g., `u123456789_portfolio`)
   - **MySQL Username**: (e.g., `u123456789_thejas`)
   - **Password**: (Set a strong password)
4. Open **phpMyAdmin** from the Hostinger panel for the new database.
5. Click **Import** and upload your `database.sql` file from the project root.

## 2. Update Configuration
In `config/db.php`, update the Hostinger section with the credentials you just created:

```php
} elseif (strpos($_SERVER['HTTP_HOST'], 'thejasbj.com') !== false) {
    // Hostinger settings (Production)
    $host = 'localhost'; 
    $dbname = 'u123456789_portfolio'; // YOUR ACTUAL DB NAME
    $username = 'u123456789_thejas'; // YOUR ACTUAL USERNAME
    $password = 'your_hostinger_db_password'; // YOUR ACTUAL PASSWORD
}
```

## 3. Upload Files
You have two main ways to upload your files to Hostinger:

### Method A: Git Deployment (Recommended)
1. Push your latest code to your GitHub repository.
2. In Hostinger hPanel, go to **Advanced** -> **Git**.
3. Connect your GitHub repository.
4. Set the branch to `main`.
5. Deploy to the `public_html` directory.

### Method B: FTP/File Manager
1. ZIP your entire project folder (excluding `.git` and `.agent` folders).
2. Go to **Files** -> **File Manager**.
3. Go into the `public_html` folder.
4. Upload the ZIP file and **Extract** it.
5. Ensure all files are directly in `public_html` (not in a subfolder like `public_html/portfolio/`).

## 4. Final Checks
1. Visit `https://thejasbj.com`.
2. check `https://thejasbj.com/test_db.php` (if it exists) to verify the database connection.
3. log in to the admin panel at `https://thejasbj.com/admin` to ensure everything is working.

## 5. Troubleshooting (White Screen or Errors)
- Check the **error_log** in your File Manager.
- Ensure the `uploads/` folder has **Write Permissions** (755 or 775).
- If your site is not loading, ensure the **Domain DNS** is pointing to Hostinger (Hostinger will usually handle this if you bought the domain there).


