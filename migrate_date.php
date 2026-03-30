<?php
/**
 * Migration Script: Add project_date to projects table
 */
require_once 'config/db.php';

echo "<div style='font-family: sans-serif; padding: 20px;'>";
echo "<h1>🛠️ Database Migration</h1>";

try {
    // 1. Add project_date column
    $pdo->exec("ALTER TABLE projects ADD COLUMN project_date DATE NULL AFTER tech_stack");
    echo "<p style='color: green;'>✅ Column `project_date` added to `projects` table.</p>";

    // 2. Clear cache/Success
    echo "<hr>";
    echo "<h3 style='color: green;'>🎉 Migration Successful!</h3>";
    echo "<p>The projects table is now ready for a custom date field.</p>";
    echo "<p><a href='admin/projects/index.php'>Go to Admin</a></p>";

} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "<p style='color: orange;'>ℹ️ Notice: The `project_date` column already exists.</p>";
    } else {
        echo "<p style='color: red;'>❌ ERROR: " . $e->getMessage() . "</p>";
    }
}

echo "</div>";
?>
