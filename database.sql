-- Updated Database for THEJAS BJ Portfolio

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Table: admins
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default_admin.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `email`, `profile_pic`, `created_at`) VALUES ('1', 'thejasbj666@gmail.com', '$2y$10$hrefyIo3wLCU9VCt4j6R/OKHkThha/X.QKP1bNXXTpCfCdGWWXpC6', 'THEJAS BJ', 'admin@example.com', 'default_admin.png', '2026-01-16 17:34:32');
INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `email`, `profile_pic`, `created_at`) VALUES ('2', 'thejas@rit.com', '$2y$10$PqVsdUdTkp8oXMWPcrK1Y./sNP8289aj/pl4DWOChar9EjuauXtW2', 'THEJAS BJ', 'thejas@rit.com', 'default_admin.png', '2026-02-04 22:16:42');

-- Table: projects
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `tech_stack` text DEFAULT NULL,
  `live_demo` varchar(255) DEFAULT NULL,
  `github_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `likes_count` int(11) DEFAULT 0,
  `status` enum('published','trash') DEFAULT 'published',
  `featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: project_gallery
DROP TABLE IF EXISTS `project_gallery`;
CREATE TABLE `project_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `project_gallery_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: skills
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` enum('Frontend','Backend','Tools','Other') NOT NULL,
  `level` int(3) DEFAULT 0,
  `years_exp` int(2) DEFAULT 0,
  `icon_class` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: designs
DROP TABLE IF EXISTS `designs`;
CREATE TABLE `designs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `video_preview` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'published',
  `likes_count` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: design_gallery
DROP TABLE IF EXISTS `design_gallery`;
CREATE TABLE `design_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `design_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `design_id` (`design_id`),
  CONSTRAINT `design_gallery_ibfk_1` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: experience
DROP TABLE IF EXISTS `experience`;
CREATE TABLE `experience` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: education
DROP TABLE IF EXISTS `education`;
CREATE TABLE `education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `institution` varchar(255) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `start_year` varchar(10) DEFAULT NULL,
  `end_year` varchar(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: events
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'published',
  `likes_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: services
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_class` varchar(255) DEFAULT 'fas fa-magic',
  `status` enum('published', 'trash') DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `services` (`id`, `title`, `description`, `icon_class`, `status`) VALUES
(1, 'Web Development', 'Building responsive, fast, and secure websites.', 'fas fa-code', 'published'),
(2, 'UI/UX Design', 'Creating intuitive and visually stunning interfaces.', 'fas fa-paint-brush', 'published'),
(3, 'AI Applications', 'Integrating AI capabilities for smart automation.', 'fas fa-robot', 'published');


-- Table: blog_posts
DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT 'THEJAS BJ',
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `likes_count` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: blog_images
DROP TABLE IF EXISTS `blog_images`;
CREATE TABLE `blog_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `blog_id` (`blog_id`),
  CONSTRAINT `blog_images_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: design_images
DROP TABLE IF EXISTS `design_images`;
CREATE TABLE `design_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `design_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `design_id` (`design_id`),
  CONSTRAINT `design_images_ibfk_1` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: project_images
DROP TABLE IF EXISTS `project_images`;
CREATE TABLE `project_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `project_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: certificates
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `issued_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `credential_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: products
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `upi_id` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `preview_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: product_gallery
DROP TABLE IF EXISTS `product_gallery`;
CREATE TABLE `product_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_gallery_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: orders
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `user_email` varchar(191) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `screenshot` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: orders_leads
DROP TABLE IF EXISTS `orders_leads`;
CREATE TABLE `orders_leads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: messages
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: testimonials
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `content` text NOT NULL,
  `rating` int(1) DEFAULT 5,
  `image` varchar(255) DEFAULT 'default_user.png',
  `status` enum('pending','approved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: media_library
DROP TABLE IF EXISTS `media_library`;
CREATE TABLE `media_library` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: site_settings
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meta_key` varchar(100) NOT NULL,
  `meta_value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meta_key` (`meta_key`)
) ENGINE=InnoDB AUTO_INCREMENT=1095 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('1', 'site_name', 'THEJAS BJ Portfolio');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('2', 'hero_title', 'Hi, I\'m  THEJAS BJ');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('3', 'hero_tagline', 'I build modern websites & AI solutions');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('4', 'whatsapp_number', '+91 82174 64429');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('5', 'email_address', 'thejasbj666@gmail.com');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('6', 'location', 'India');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('7', 'facebook_url', 'https://facebook.com/');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('8', 'twitter_url', 'https://twitter.com/');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('9', 'linkedin_url', 'https://linkedin.com/');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('10', 'github_url', 'https://github.com/');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('11', 'instagram_url', 'https://instagram.com/');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('12', 'resume_path', 'uploads/resume.pdf');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('13', 'primary_color', '#0e68c8');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('16', 'services_title', 'My Services');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('17', 'services_intro', 'Specializing in high-performance digital solutions');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('18', 'about_title', 'About Me');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('19', 'about_lead', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('20', 'about_description', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('21', 'exp_badge', '4+ Years Exp.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('23', 'contact_title', 'Get in Touch');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('24', 'contact_intro', 'wiht next minutes respones');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('28', 'site_visitors', '7');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('54', 'about_image', 'uploads/site/about_me_1768566884.jpg');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('61', 'github_username', 'ThejasBJ123');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('79', 'base_projects', '50');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('80', 'base_designs', '0');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('81', 'base_likes', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('82', 'base_visitors', '1000');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('83', 'project_offset', '0');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('84', 'client_count', '0');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('152', 'show_real_data', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('160', 'fab_icon', 'fab fa-whatsapp');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('161', 'fab_color', '#2a28d7');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('162', 'fab_link', 'https://wa.me/+91 82174 64429');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('212', 'cloudinary_cloud_name', 'dyjrixeqn');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('213', 'cloudinary_api_key', '798338513929529');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('214', 'cloudinary_api_secret', 'US_sUxevNMb_djeH9n1dj8b3el0');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('216', 'enable_dark_mode', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('217', 'enable_preloader', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('218', 'enable_scroll_progress', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('219', 'enable_newsletter', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('220', 'enable_welcome_toast', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('221', 'welcome_message', 'Welcome to my portfolio! Glad you are here.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('222', 'resume_url', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('223', 'show_resume_btn', '1');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('326', 'logo_text_1', 'THEJAS');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('327', 'logo_text_2', 'BJ');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('328', 'header_scripts', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('329', 'footer_text', 'All rights reserved.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('330', 'footer_scripts', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('339', 'currency_symbol', '₹');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('429', 'service1_title', 'Web Development');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('430', 'service1_desc', 'Building responsive, fast, and secure websites.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('431', 'service2_title', 'UI/UX Design');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('432', 'service2_desc', 'Creating intuitive and visually stunning interfaces.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('433', 'service3_title', 'AI Applications');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('434', 'service3_desc', 'Integrating AI capabilities for smart automation.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('435', 'featured_title', 'Recent Highlight');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('436', 'exp_title', 'Work Experience');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('437', 'exp_intro', 'My professional journey so far');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('457', 'newsletter_title', 'Newsletter');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('458', 'newsletter_desc', 'Subscribe to receive updates about my latest projects and tech insights.');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('492', 'designs_title', 'Design Showcase');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('493', 'designs_subtitle', 'A blend of creativity and aesthetics');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('494', 'skills_title', 'Skills & Expertise');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('495', 'skills_subtitle', 'My technical toolkit and proficiency levels');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('842', 'hero_spline', '<iframe src=\'https://my.spline.design/r4xbot-kXB8zvnKJUlVEMyEHQmtWssV/\' frameborder=\'0\' width=\'100%\' height=\'100%\'></iframe>');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('904', 'payment_upi_id', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('905', 'payment_qr_code', '');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('907', 'secondary_color', '#6c757d');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('908', 'bg_color', '#ffffff');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('909', 'card_radius', '15');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('910', 'font_family', 'Outfit');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('1080', 'resume_source', 'drive');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('1081', 'resume_drive_link', 'https://drive.google.com/file/d/1vS8sDNxm22Nxo5tZgtROGXWda1zzboqO/view?usp=drivesdk');
INSERT INTO `site_settings` (`id`, `meta_key`, `meta_value`) VALUES ('1082', 'resume_cloudinary_link', '');

-- Table: activity_log
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: coding_profiles
DROP TABLE IF EXISTS `coding_profiles`;
CREATE TABLE `coding_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_name` varchar(100) NOT NULL,
  `profile_url` varchar(255) DEFAULT NULL,
  `ranking` varchar(100) DEFAULT NULL,
  `problems_solved` varchar(50) DEFAULT NULL,
  `badge_text` varchar(100) DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT 'fas fa-code',
  `bg_color` varchar(20) DEFAULT '#ffffff',
  `text_color` varchar(20) DEFAULT '#000000',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: subscribers
DROP TABLE IF EXISTS `subscribers`;
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(191) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;