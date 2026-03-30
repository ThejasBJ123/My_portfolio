<?php
// test_db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Testing Database Connection...</h3>";

try {
    require_once 'config/db.php';
    echo "<p style='color: green; font-weight: bold;'>✅ SUCCESS: Connected to the database!</p>";
    
    // Check if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<p>✅ Tables found: " . implode(", ", $tables) . "</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ WARNING: Connection works, but NO TABLES found. Did you import your SQL file?</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'>❌ ERROR: " . $e->getMessage() . "</p>";
}
?>