<?php
require_once __DIR__ . '/../../config/config.php';
if (!is_admin_logged_in()) {
    redirect(BASE_URL . 'admin/index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - THEJAS BJ Portfolio</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f0f2f5; }
        .sidebar { width: 260px; height: 100vh; position: fixed; left: 0; top: 0; background: #fff; color: #333; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.05); overflow-y: auto; }
        .sidebar .nav-link { color: #666; padding: 10px 20px; font-weight: 500; border-radius: 10px; margin: 2px 15px; display: flex; align-items: center; transition: 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #eef6ff; color: #007bff; }
        .sidebar .nav-link i { width: 25px; font-size: 1.1rem; }
        .sidebar-header { padding: 15px 30px 5px; font-size: 0.75rem; font-weight: 700; color: #adb5bd; text-transform: uppercase; letter-spacing: 1px; }
        .main-content { margin-left: 260px; padding: 30px; }
        .navbar-admin { margin-left: 260px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.05); padding: 15px 30px; }
        .card-stat { border: none; border-radius: 15px; background: #fff; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .cursor-pointer { cursor: pointer !important; }
        
        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-track { background: #f1f1f1; }
        .sidebar::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #ccc; }

        @media (max-width: 992px) {
            .sidebar { left: -260px; transition: 0.3s; }
            .sidebar.active { left: 0; }
            .main-content, .navbar-admin { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="p-4">
        <h4 class="fw-bold text-primary mb-0">ADMIN PANEL</h4>
        <p class="small text-muted mb-0">THEJAS BJ Portfolio</p>
    </div>
    
    <ul class="nav flex-column mb-5">
        <li class="sidebar-header">Core</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'dashboard.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </li>

        <li class="sidebar-header">Portfolio Work</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/projects/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/projects/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i> Projects
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/designs/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/designs/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-palette"></i> Designs
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/skills/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/skills/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-tools"></i> Skills
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/services/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/services/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-magic"></i> Services
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/coding_profiles/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/coding_profiles/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-code-branch"></i> Coding Profiles
            </a>
        </li>

        <li class="sidebar-header">Resume & Bio</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/experience/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/experience/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> Experience
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/education/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/education/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i> Education
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/events/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/events/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-medal"></i> Achievements
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/certificates/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/certificates/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-certificate"></i> Certificates
            </a>
        </li>

        <li class="sidebar-header">Content & Media</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/blog/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/blog/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-blog"></i> Blog Posts
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/pages-editor/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/pages-editor/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-edit"></i> Pages Editor
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/media/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/media/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-photo-video"></i> Media Storage
            </a>
        </li>

        <li class="sidebar-header">Shop & Orders</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/shop/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/shop/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> Shop Resources
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/orders/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/orders/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i> Orders & Leads
            </a>
        </li>

        <li class="sidebar-header">Interactions</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/messages/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/messages/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Messages
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/subscribers/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/subscribers/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Subscribers
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/testimonials/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/testimonials/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-quote-left"></i> Testimonials
            </a>
        </li>

        <li class="sidebar-header">System</li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>admin/settings/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/settings/') !== false ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="<?php echo BASE_URL; ?>admin/logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>

<!-- Header -->
<nav class="navbar-admin d-flex justify-content-between align-items-center">
    <div><h5 class="mb-0 fw-bold text-muted">Welcome, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></h5></div>
    <div class="d-flex align-items-center">
        <img src="<?php echo BASE_URL; ?>assets/img/admin_avatar.png" class="rounded-circle me-2" width="35" height="35">
        <span class="fw-medium">Admin</span>
    </div>
</nav>

<div class="main-content">
