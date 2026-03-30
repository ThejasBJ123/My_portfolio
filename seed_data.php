<?php
/**
 * Database Seeder for Demo Data
 */
require_once 'config/db.php';

echo "<div style='font-family: sans-serif; padding: 20px;'>";
echo "<h1>🌱 Seeding Demo Data...</h1>";

try {
    // 1. Clear existing demo-like data (Optional - let's just append)
    
    // 2. Demo Projects
    $projects = [
        [
            'title' => 'E-Commerce Cloud Engine',
            'category' => 'Web Development',
            'description' => 'A high-performance e-commerce engine built with PHP and MySQL, featuring real-time inventory tracking and dynamic pricing algorithms.',
            'main_image' => 'https://images.unsplash.com/photo-1557821552-17105176677c?w=800&q=80',
            'tech_stack' => 'PHP, MySQL, Bootstrap 5, Chart.js',
            'live_demo' => '#',
            'github_link' => '#',
            'featured' => 1
        ],
        [
            'title' => 'AI Resume Analyzer',
            'category' => 'AI Solutions',
            'description' => 'Automated tool that uses NLP to scan resumes and match them against job descriptions with a percentage score.',
            'main_image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&q=80',
            'tech_stack' => 'Python, Flask, OpenAI API',
            'live_demo' => '#',
            'github_link' => '#',
            'featured' => 0
        ],
        [
            'title' => 'Glassmorphism UI Kit',
            'category' => 'UI/UX Design',
            'description' => 'A premium collection of frosted-glass components for modern web applications.',
            'main_image' => 'https://images.unsplash.com/photo-1558655146-d09347e92766?w=800&q=80',
            'tech_stack' => 'Figma, CSS3, JavaScript',
            'live_demo' => '#',
            'github_link' => '#',
            'featured' => 0
        ]
    ];

    $stmt_p = $pdo->prepare("INSERT INTO projects (title, category, description, main_image, tech_stack, live_demo, github_link, featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'published')");
    foreach ($projects as $p) {
        $stmt_p->execute([$p['title'], $p['category'], $p['description'], $p['main_image'], $p['tech_stack'], $p['live_demo'], $p['github_link'], $p['featured']]);
    }
    echo "<p style='color: green;'>✅ Projects seeded.</p>";

    // 3. Demo Skills
    $skills = [
        ['name' => 'PHP/MySQL', 'category' => 'Backend', 'level' => 90],
        ['name' => 'JavaScript (ES6)', 'category' => 'Frontend', 'level' => 85],
        ['name' => 'Python/Flask', 'category' => 'Backend', 'level' => 75],
        ['name' => 'Modern CSS/SCSS', 'category' => 'Frontend', 'level' => 95],
        ['name' => 'Figma Design', 'category' => 'Tools', 'level' => 80],
        ['name' => 'Git/GitHub', 'category' => 'Tools', 'level' => 90]
    ];

    $stmt_s = $pdo->prepare("INSERT INTO skills (name, category, level, status) VALUES (?, ?, ?, 'active')");
    foreach ($skills as $s) {
        $stmt_s->execute([$s['name'], $s['category'], $s['level']]);
    }
    echo "<p style='color: green;'>✅ Skills seeded.</p>";

    // 4. Testimonials
    $testimonials = [
        [
            'name' => 'John Carter',
            'position' => 'CTO @ TechFlow',
            'content' => 'Thejas is a brilliant developer. The glassmorphism design he implemented for our dashboard was beyond our expectations!',
            'rating' => 5
        ],
        [
            'name' => 'Sarah Jenkins',
            'position' => 'Design Lead',
            'content' => 'Exceptional attention to detail. The performance metrics and automated tracking features are a game changer.',
            'rating' => 5
        ]
    ];

    $stmt_t = $pdo->prepare("INSERT INTO testimonials (name, position, content, rating, status) VALUES (?, ?, ?, ?, 'approved')");
    foreach ($testimonials as $t) {
        $stmt_t->execute([$t['name'], $t['position'], $t['content'], $t['rating']]);
    }
    echo "<p style='color: green;'>✅ Testimonials seeded.</p>";

    // 5. Blog Posts
    $blogs = [
        [
            'title' => 'The Future of Glassmorphism in 2026',
            'slug' => 'future-of-glassmorphism',
            'excerpt' => 'Why frosted glass is still the king of premium UI design...',
            'content' => 'Full article content about modern UI trends and how to implement glassmorphism using pure CSS.',
            'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=800&q=80'
        ],
        [
            'title' => 'Optimizing PHP for Extreme Speed',
            'slug' => 'optimizing-php-speed',
            'excerpt' => 'How we achieved 100/100 Lighthouse scores with raw PHP...',
            'content' => 'A deep dive into PDO optimization, caching, and server-side rendering for modern portfolios.',
            'image' => 'https://images.unsplash.com/photo-1587620962725-abab7fe55159?w=800&q=80'
        ]
    ];

    $stmt_b = $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, image, status) VALUES (?, ?, ?, ?, ?, 'active')");
    foreach ($blogs as $b) {
        $stmt_b->execute([$b['title'], $b['slug'], $b['excerpt'], $b['content'], $b['image']]);
    }
    echo "<p style='color: green;'>✅ Blog posts seeded.</p>";

    echo "<hr>";
    echo "<h3 style='color: green;'>🚀 Demo Data successfully injected!</h3>";
    echo "<p><a href='index.php'>Visit Homepage</a> to see the results.</p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ ERROR Seeding Data: " . $e->getMessage() . "</p>";
}

echo "</div>";
?>
