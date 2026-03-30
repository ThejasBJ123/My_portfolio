# 🚀 Next-Gen Personal Brand OS (Portfolio CMS)

![Portfolio Banner](assets/img/readme_banner.png)

A high-performance, automated, and visually stunning portfolio platform built with **PHP** and **MySQL**. This project transforms a standard portfolio into a dynamic "Brand OS" featuring real-time performance tracking and a cutting-edge Glassmorphism design.

---

## ✨ Key Features

### 🎨 **Visual Excellence**
- **Glass-Glass UI**: A premium "frosted glass" aesthetic applied across all cards and sections.
- **Micro-Animations**: Floating background blobs, 3D card tilts (Vanilla-Tilt), and smooth scroll reveals (AOS).
- **Responsive Design**: Fully optimized for mobile, tablet, and ultra-wide screens.

### 📊 **Automated Dashboard (Performance Pulse)**
- **Skill Spectrum**: Real-time Radar Chart (Chart.js) visualizing your proficiency balance.
- **Productivity Pulse**: Automated tracking of upload trends (Projects, Designs, Blogs) over the last 12 months.
- **Intensity Heatmap**: GitHub-style activity grid that reflects your actual work history.

### 🛠️ **Advanced Admin Control**
- **Pages Editor**: Manage titles, taglines, Spline 3D embeds, and section toggles without touching code.
- **Resume Hub**: Dynamic source management—switch between Local PDF, Google Drive, or Cloudinary links.
- **Media Library**: Visual media management and activity logs.

### 🛍️ **Shop & Resource Hub**
- **E-commerce Ready**: Sell premium assets, code snippets, or digital services.
- **Secure Checkout**: Integrated UPI/QR payment modal with transaction ID verification and screenshot proof.

---

## 📂 Project Structure

```text
portfolio/
├── admin/                  # Secure Backend Dashboard
├── api/                    # AJAX/JSON Endpoints
├── assets/                 # Frontend Assets (CSS, JS, Images)
├── config/                 # Core Infrastructure (DB Connection, Constants)
├── includes/               # Reusable PHP Components
├── uploads/                # Dynamic Storage (Projects, Orders, Site)
├── database.sql            # Full DB Schema & Default Settings
└── index.php               # Homepage (with Pulse Dashboard)
```

---

## 🚀 Quick Start (Installation)

1. **Environment**: Use [XAMPP](https://www.apachefriends.org/) or [MAMP](https://www.mamp.info/).
2. **Database Setup**:
   - Open PHPMyAdmin and create a database named `portfolio_db`.
   - Import the `database.sql` file located in the root directory.
3. **Configuration**:
   - Update `config/db.php` if your database credentials differ.
   - Update `config/config.php` `BASE_URL` to match your local setup.

---

## 🛠️ Technology Stack
- **Backend**: PHP 8.x, MySQL (PDO)
- **Frontend**: Bootstrap 5, Vanilla CSS (Glassmorphism), Vanilla JS
- **Visuals**: Chart.js (Data Vis), Vanilla-Tilt (3D effects), AOS (Scroll animations)
- **Interactions**: FontAwesome 6, Google Fonts (Inter/Outfit)

---

## 🔗 Live Links
- **Public Page**: [http://thejasbj.free.nf/index.php](http://thejasbj.free.nf/index.php)
- **Admin Panel**: [http://thejasbj.free.nf/admin/dashboard.php](http://thejasbj.free.nf/admin/dashboard.php)
- **Test DB**: [http://thejasbj.free.nf/test_db.php](http://thejasbj.free.nf/test_db.php)

---

*Created with ❤️ by Antigravity*