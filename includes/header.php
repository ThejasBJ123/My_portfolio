<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getSetting('site_name', 'THEJAS BJ Portfolio'); ?></title>
    <meta name="description" content="<?php echo getSetting('hero_tagline', 'Modern Web & AI Solutions'); ?>">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap');

        :root {
            /* Theme Config */
            --primary-blue: <?php echo getSetting('primary_color', '#007bff'); ?>;
            --secondary-color: <?php echo getSetting('secondary_color', '#6c757d'); ?>;
            --bg-color: <?php echo getSetting('bg_color', '#ffffff'); ?>;
            --font-main: '<?php echo getSetting('font_family', 'Outfit'); ?>', sans-serif;
            --radius-card: <?php echo getSetting('card_radius', '15'); ?>px;
            
            /* Derived Colors */
            --dark-blue: color-mix(in srgb, var(--primary-blue), black 20%);
            --soft-blue: color-mix(in srgb, var(--primary-blue), white 90%);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.8);
        }

        body {
            font-family: var(--font-main) !important;
            background-color: var(--bg-color);
        }

        .rounded-4, .card {
            border-radius: var(--radius-card) !important;
        }
    </style>
    
    <!-- Custom Header Scripts -->
    <?php echo getSetting('header_scripts'); ?>
</head>
<body class="<?php echo getSetting('enable_dark_mode', '1') == '1' ? (isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'dark' ? 'dark-mode' : '') : ''; ?>">

<!-- Preloader -->
<?php if(getSetting('enable_preloader', '1') == '1'): ?>
<div id="preloader">
    <div class="loader"></div>
</div>
<?php endif; ?>

<!-- Scroll Progress Bar -->
<?php if(getSetting('enable_scroll_progress', '1') == '1'): ?>
<div class="scroll-progress"></div>
<?php endif; ?>

<!-- Custom Cursor Elements -->
<div class="cursor-dot"></div>
<div class="cursor-outline"></div>


<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top navbar-light bg-white border-bottom shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <span class="text-dark"><?php echo getSetting('logo_text_1', 'THEJAS'); ?></span> <?php echo getSetting('logo_text_2', 'BJ'); ?>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-medium">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="projects.php">Projects</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="designs.php">Designs</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="skills.php">Skills</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="blog.php">Blog</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="certificates.php">Certificates</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="contact.php">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center ms-lg-3 gap-2">
                <!-- Theme Toggle -->
                <?php if(getSetting('enable_dark_mode', '1') == '1'): ?>
                <div class="theme-toggle" title="Toggle Dark/Light Mode">
                    <i class="fas fa-moon"></i>
                </div>
                <?php endif; ?>

                <?php if(getSetting('show_resume_btn', '1') == '1'): ?>
                    <a href="<?php echo get_resume_url(); ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4">CV <i class="fas fa-download ms-1 small"></i></a>
                <?php endif; ?>
                <a href="contact.php" class="btn btn-primary rounded-pill px-4">Hire Me</a>
            </div>
        </div>
    </div>
</nav>
