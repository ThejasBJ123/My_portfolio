# 🐘 XAMPP Local Setup Guide

Follow these steps to set up the **Personal Brand OS** on your local XAMPP environment.

## 1. Move Project Files
Ensure your project folder is located in the XAMPP `htdocs` directory:
`C:\xampp\htdocs\portfolio`

## 2. Start XAMPP Services
1. Open the **XAMPP Control Panel**.
2. Start **Apache**.
3. Start **MySQL**.

## 3. Auto-Setup (Recommended)
I have created an automated installer for you. 
1. Open your browser and visit:
   `http://localhost/portfolio/install.php`
2. This will automatically:
   - Create the `portfolio_db` database.
   - Import all tables from `database.sql`.
   - Set up the default admin account.

## 4. Manual Setup (Alternative)
If you prefer to do it manually:
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Create a new database named `portfolio_db`.
3. Click on the database name on the left.
4. Click the **Import** tab at the top.
5. Choose the `database.sql` file from your project folder.
6. Click **Go** (at the bottom).

## 5. Verify Connection
Visit [http://localhost/portfolio/test_db.php](http://localhost/portfolio/test_db.php) to confirm everything is linked correctly.

## 6. Access the Site
- **Frontend**: [http://localhost/portfolio/](http://localhost/portfolio/)
- **Admin Panel**: [http://localhost/portfolio/admin/](http://localhost/portfolio/admin/)
  - **Email**: `thejasbj666@gmail.com`
  - **Password**: `admin123`

---
*Note: If you have changed your MySQL root password, please updated it in `config/db.php`.*
