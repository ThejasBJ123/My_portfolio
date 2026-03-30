<?php
/**
 * Advanced Database Seeder for Demo Data
 * Includes Projects, Designs, Skills, Certificates, and Shop Products
 */
require_once 'config/db.php';

echo "<div style='font-family: sans-serif; padding: 40px; background: #f8fafc; border-radius: 20px; max-width: 800px; margin: 40px auto; shadow: 0 10px 25px rgba(0,0,0,0.05);'>";
echo "<h1 style='color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px;'>🌱 Brand OS - Enhanced Seeder</h1>";

try {
    // 1. CLEAR OLD DEMO DATA (Optional - to avoid duplicates during testing)
    // If you want to clear old data first, uncomment the lines below:
    // $pdo->exec("DELETE FROM projects");
    // $pdo->exec("DELETE FROM designs");
    // $pdo->exec("DELETE FROM skills");
    // $pdo->exec("DELETE FROM certificates");
    // $pdo->exec("DELETE FROM products");

    // ---------------------------------------------------------
    // 2. SEED DESIGNS
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>🎨 Seeding Designs...</h3>";
    $designs = [
        [
            'title' => 'Futuristic Dashboard UI',
            'category' => 'UI/UX',
            'image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
            'description' => 'A dark-themed analytics dashboard featuring glowing borders and neon accents.',
            'status' => 'published'
        ],
        [
            'title' => 'Neo-Brutalism Web Concept',
            'category' => 'Web Design',
            'image_url' => 'https://images.unsplash.com/photo-1545235617-9465d2a55698?w=800&q=80',
            'description' => 'Experimental high-contrast layout for a local art gallery brand.',
            'status' => 'published'
        ],
        [
            'title' => 'Mobile App Micro-interactions',
            'category' => 'Interaction',
            'image_url' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800&q=80',
            'description' => 'Smooth Lottie animations for a meditation app onboarding flow.',
            'status' => 'published'
        ]
    ];

    $stmt_d = $pdo->prepare("INSERT INTO designs (title, category, image_url, description, status) VALUES (?, ?, ?, ?, ?)");
    foreach ($designs as $d) {
        $stmt_d->execute([$d['title'], $d['category'], $d['image_url'], $d['description'], $d['status']]);
    }
    echo "<p style='color: #10b981;'>✅ Designs seeded successfully.</p>";

    // ---------------------------------------------------------
    // 3. SEED CERTIFICATES
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>📜 Seeding Certificates...</h3>";
    $certs = [
        [
            'name' => 'Full Stack Web Development',
            'platform' => 'Meta (Coursera)',
            'issued_date' => '2025-08-15',
            'image_path' => 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=800&q=80',
            'credential_url' => '#'
        ],
        [
            'name' => 'Advanced Database Administration',
            'platform' => 'Oracle',
            'issued_date' => '2025-11-20',
            'image_path' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&q=80',
            'credential_url' => '#'
        ],
        [
            'name' => 'Google UX Design Professional',
            'platform' => 'Google',
            'issued_date' => '2026-01-10',
            'image_path' => 'https://images.unsplash.com/photo-1562577309-4932fdd64cd1?w=800&q=80',
            'credential_url' => '#'
        ]
    ];

    $stmt_c = $pdo->prepare("INSERT INTO certificates (name, platform, issued_date, image_path, credential_url) VALUES (?, ?, ?, ?, ?)");
    foreach ($certs as $c) {
        $stmt_c->execute([$c['name'], $c['platform'], $c['issued_date'], $c['image_path'], $c['credential_url']]);
    }
    echo "<p style='color: #10b981;'>✅ Certificates seeded successfully.</p>";

    // ---------------------------------------------------------
    // 4. SEED SHOP (PRODUCTS)
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>🛒 Seeding Shop Products...</h3>";
    $products = [
        [
            'name' => 'Premium Brand OS Source Code',
            'category' => 'Complete System',
            'price' => 1499.00,
            'upi_id' => 'thejas@upi',
            'description' => 'Full source code of this Portfolio CMS with glassmorphism UI and Admin Panel.',
            'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&q=80',
            'preview_url' => '#'
        ],
        [
            'name' => 'React Dynamic Components',
            'category' => 'Code Snippet',
            'price' => 499.00,
            'upi_id' => 'thejas@upi',
            'description' => 'Collection of 15+ animated React components using Framer Motion.',
            'thumbnail' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800&q=80',
            'preview_url' => '#'
        ],
        [
            'name' => 'E-Commerce Database Schema',
            'category' => 'Design Resource',
            'price' => 299.00,
            'upi_id' => 'thejas@upi',
            'description' => 'Optimized MySQL schema for a large scale multivendor marketplace.',
            'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=800&q=80',
            'preview_url' => '#'
        ]
    ];

    $stmt_shop = $pdo->prepare("INSERT INTO products (name, category, price, upi_id, description, thumbnail, preview_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $sh) {
        $stmt_shop->execute([$sh['name'], $sh['category'], $sh['price'], $sh['upi_id'], $sh['description'], $sh['thumbnail'], $sh['preview_url']]);
    }
    echo "<p style='color: #10b981;'>✅ Shop products seeded successfully.</p>";

    // ---------------------------------------------------------
    // 5. SEED PROJECTS (Updated with Date)
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>🚀 Seeding Projects...</h3>";
    $projects = [
        [
            'title' => 'E-Commerce Cloud Engine',
            'category' => 'Web Development',
            'description' => 'A high-performance e-commerce engine built with PHP and MySQL, featuring real-time inventory tracking.',
            'main_image' => 'https://images.unsplash.com/photo-1557821552-17105176677c?w=800&q=80',
            'tech_stack' => 'PHP, MySQL, Bootstrap 5',
            'project_date' => '2025-12-01',
            'featured' => 1
        ]
    ];

    $stmt_p = $pdo->prepare("INSERT INTO projects (title, category, description, main_image, tech_stack, project_date, featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'published')");
    foreach ($projects as $p) {
        $stmt_p->execute([$p['title'], $p['category'], $p['description'], $p['main_image'], $p['tech_stack'], $p['project_date'], $p['featured']]);
    }
    echo "<p style='color: #10b981;'>✅ Projects seeded successfully.</p>";

    echo "<div style='margin-top: 40px; padding: 20px; background: #ecfdf5; border-radius: 15px; text-align: center; border: 1px solid #10b981;'>";
    echo "<h2 style='color: #065f46; margin-top: 0;'>🎉 MISSION ACCOMPLISHED!</h2>";
    echo "<p style='color: #065f46;'>Your Brand OS is now full of beautiful content across all sections.</p>";
    echo "<a href='index.php' style='display: inline-block; padding: 12px 30px; background: #10b981; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin: 10px;'>View Frontend</a>";
    echo "<a href='admin/dashboard.php' style='display: inline-block; padding: 12px 30px; background: #3b82f6; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin: 10px;'>Go to Admin</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='margin-top: 20px; padding: 20px; background: #fef2f2; border-radius: 15px; border: 1px solid #ef4444;'>";
    echo "<p style='color: #b91c1c; font-weight: bold;'>❌ ERROR Seeding Data:</p>";
    echo "<p style='color: #b91c1c;'>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</div>";
?>
