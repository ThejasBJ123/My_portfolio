<?php
/**
 * Automated Database Setup Script for XAMPP
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h1>🚀 Brand OS - Automated Setup</h1>";

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'portfolio_db';
$sql_file = 'database.sql';

try {
    // 1. Connect to MySQL without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: blue;'>🔄 Connecting to MySQL...</p>";

    // 2. Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "<p style='color: green;'>✅ Database `$dbname` created (or already exists).</p>";

    // 3. Connect to the specific database
    $pdo->exec("USE `$dbname`");

    // 4. Read and Execute SQL file
    if (file_exists($sql_file)) {
        echo "<p style='color: blue;'>🔄 Importing database schema from `$sql_file`...</p>";
        $sql = file_get_contents($sql_file);
        
        // Remove comments and split into individual statements
        // (Simplified split for most SQL files, though this can be tricky with complex SQL)
        $statements = array_filter(array_map('trim', explode(";", $sql)));

        $count = 0;
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
                $count++;
            }
        }
        echo "<p style='color: green;'>✅ Import successful! Executed $count statements.</p>";
    } else {
        echo "<p style='color: red;'>❌ ERROR: `$sql_file` not found in project root.</p>";
        exit;
    }

    echo "<hr>";
    echo "<h3 style='color: green;'>🎉 Setup Complete!</h3>";
    echo "<p>You can now access your site:</p>";
    echo "<ul>
            <li><a href='index.php'>Go to Homepage</a></li>
            <li><a href='admin/'>Go to Admin Panel</a></li>
          </ul>";
    echo "<p style='color: orange;'>⚠️ <b>Security Notice:</b> Please delete <code>install.php</code> after setup is complete.</p>";

} catch (PDOException $e) {
    echo "<p style='color: red; font-weight: bold;'>❌ SETUP FAILED: " . $e->getMessage() . "</p>";
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<p><i>Tip: If you set a password for your XAMPP MySQL root user, please edit the <code>\$password</code> variable in <code>install.php</code>.</i></p>";
    }
}

echo "</div>";
?>
