<?php
/**
 * Seeder for Experience and Events/Achievements
 */
require_once 'config/db.php';

echo "<div style='font-family: sans-serif; padding: 40px; background: #f8fafc; border-radius: 20px; max-width: 800px; margin: 40px auto; shadow: 0 10px 25px rgba(0,0,0,0.05);'>";
echo "<h1 style='color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px;'>🌱 Brand OS - Experience & Events Seeder</h1>";

try {
    // ---------------------------------------------------------
    // 1. SEED WORK EXPERIENCE
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>💼 Seeding Work Experience...</h3>";
    $experiences = [
        [
            'company' => 'TechNova Solutions',
            'position' => 'Senior Full Stack Developer',
            'start_date' => '2023-01-01',
            'end_date' => null, // Current
            'description' => 'Leading the development of scalable web applications using PHP, React, and AWS. Mentoring junior developers and optimizing system architecture for high traffic.',
            'location' => 'Remote / Bangalore',
            'status' => 'active'
        ],
        [
            'company' => 'Creative Digital Agency',
            'position' => 'Web Developer & UI Designer',
            'start_date' => '2021-06-01',
            'end_date' => '2022-12-31',
            'description' => 'Built custom WordPress themes and specialized in Glassmorphism and modern UI trends. Improved site loading speeds by 40% through optimized coding practices.',
            'location' => 'Mysore, India',
            'status' => 'active'
        ],
        [
            'company' => 'Freelance Projects',
            'position' => 'Junior Web Designer',
            'start_date' => '2020-01-15',
            'end_date' => '2021-05-20',
            'description' => 'Developed small business websites and landing pages. Specialized in responsive design and basic SEO implementation.',
            'location' => 'Independent',
            'status' => 'active'
        ]
    ];

    $stmt_exp = $pdo->prepare("INSERT INTO experience (company, position, start_date, end_date, description, location, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($experiences as $exp) {
        $stmt_exp->execute([$exp['company'], $exp['position'], $exp['start_date'], $exp['end_date'], $exp['description'], $exp['location'], $exp['status']]);
    }
    echo "<p style='color: #10b981;'>✅ Work Experience seeded successfully.</p>";

    // ---------------------------------------------------------
    // 2. SEED EVENTS / ACHIEVEMENTS
    // ---------------------------------------------------------
    echo "<h3 style='color: #334155;'>🏆 Seeding Participated & Achievements...</h3>";
    $events = [
        [
            'title' => 'Global Hackathon 2025 Winner',
            'event_date' => '2025-03-15',
            'role' => 'Team Lead',
            'description' => 'First place winner for developing an AI-driven energy conservation algorithm for smart cities.',
            'thumbnail' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80',
            'status' => 'published',
            'likes_count' => 150
        ],
        [
            'title' => 'Open Source Summit Speaker',
            'event_date' => '2024-11-20',
            'role' => 'Keynote Speaker',
            'description' => 'Presented a talk on "The Evolution of Glass-Glass UI in PHP Applications" to over 500 attendees.',
            'thumbnail' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&q=80',
            'status' => 'published',
            'likes_count' => 85
        ],
        [
            'title' => 'AWS Certified Developer',
            'event_date' => '2024-05-10',
            'role' => 'Certification',
            'description' => 'Achieved official certification for building and deploying secure cloud applications.',
            'thumbnail' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&q=80',
            'status' => 'published',
            'likes_count' => 210
        ]
    ];

    $stmt_ev = $pdo->prepare("INSERT INTO events (title, event_date, role, description, thumbnail, status, likes_count) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($events as $ev) {
        $stmt_ev->execute([$ev['title'], $ev['event_date'], $ev['role'], $ev['description'], $ev['thumbnail'], $ev['status'], $ev['likes_count']]);
    }
    echo "<p style='color: #10b981;'>✅ Achievements seeded successfully.</p>";

    echo "<div style='margin-top: 40px; padding: 20px; background: #ecfdf5; border-radius: 15px; text-align: center; border: 1px solid #10b981;'>";
    echo "<h2 style='color: #065f46; margin-top: 0;'>🎉 SUCCESS!</h2>";
    echo "<p style='color: #065f46;'>Your Experience and Achievements sections are now updated with fresh data.</p>";
    echo "<a href='index.php' style='display: inline-block; padding: 12px 30px; background: #10b981; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin: 10px;'>View Results</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='margin-top: 20px; padding: 20px; background: #fef2f2; border-radius: 15px; border: 1px solid #ef4444;'>";
    echo "<p style='color: #b91c1c; font-weight: bold;'>❌ ERROR Seeding Data:</p>";
    echo "<p style='color: #b91c1c;'>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</div>";
?>
