<?php
// Test script to verify database connection and setup
// Access this file at: http://localhost/goalpost/test_connection.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>GoalPost Database Connection Test</h1>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;} .success{color:green;} .error{color:red;} .info{color:blue;} pre{background:#fff;padding:10px;border-radius:5px;}</style>";

// Test 1: Check if config file exists
echo "<h2>1. Config File Check</h2>";
if (file_exists('config.php')) {
    echo "<p class='success'>✓ config.php found</p>";
    require_once 'config.php';
} else {
    echo "<p class='error'>✗ config.php not found!</p>";
    exit;
}

// Test 2: Database connection
echo "<h2>2. Database Connection</h2>";
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        echo "<p class='error'>✗ Connection failed: " . $conn->connect_error . "</p>";
        echo "<p class='info'>Make sure MySQL is running on port 3307</p>";
        exit;
    } else {
        echo "<p class='success'>✓ Connected to MySQL successfully</p>";
        echo "<p class='info'>Host: " . DB_HOST . "</p>";
        echo "<p class='info'>User: " . DB_USER . "</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Exception: " . $e->getMessage() . "</p>";
    exit;
}

// Test 3: Check if database exists
echo "<h2>3. Database Check</h2>";
$db_selected = $conn->select_db(DB_NAME);
if (!$db_selected) {
    echo "<p class='error'>✗ Database '" . DB_NAME . "' not found!</p>";
    echo "<p class='info'>Please run the database_setup.sql script in phpMyAdmin</p>";
    exit;
} else {
    echo "<p class='success'>✓ Database '" . DB_NAME . "' exists</p>";
}

// Test 4: Check if tables exist
echo "<h2>4. Tables Check</h2>";
$tables = ['users', 'goals'];
$all_tables_exist = true;

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<p class='success'>✓ Table '$table' exists</p>";
        
        // Get column count
        $cols = $conn->query("SELECT COUNT(*) as count FROM information_schema.columns WHERE table_schema = '" . DB_NAME . "' AND table_name = '$table'");
        $col_count = $cols->fetch_assoc()['count'];
        echo "<p class='info'>&nbsp;&nbsp;&nbsp;└─ $col_count columns</p>";
    } else {
        echo "<p class='error'>✗ Table '$table' not found!</p>";
        $all_tables_exist = false;
    }
}

if (!$all_tables_exist) {
    echo "<p class='info'>Please run the database_setup.sql script</p>";
    exit;
}

// Test 5: Check users table structure
echo "<h2>5. Users Table Structure</h2>";
$result = $conn->query("DESCRIBE users");
echo "<pre>";
echo str_pad("Field", 20) . str_pad("Type", 20) . str_pad("Key", 10) . "\n";
echo str_repeat("-", 50) . "\n";
while ($row = $result->fetch_assoc()) {
    echo str_pad($row['Field'], 20) . 
         str_pad($row['Type'], 20) . 
         str_pad($row['Key'], 10) . "\n";
}
echo "</pre>";

// Test 6: Check goals table structure
echo "<h2>6. Goals Table Structure</h2>";
$result = $conn->query("DESCRIBE goals");
echo "<pre>";
echo str_pad("Field", 20) . str_pad("Type", 20) . str_pad("Key", 10) . "\n";
echo str_repeat("-", 50) . "\n";
while ($row = $result->fetch_assoc()) {
    echo str_pad($row['Field'], 20) . 
         str_pad($row['Type'], 20) . 
         str_pad($row['Key'], 10) . "\n";
}
echo "</pre>";

// Test 7: Count records
echo "<h2>7. Data Check</h2>";
$user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$goal_count = $conn->query("SELECT COUNT(*) as count FROM goals")->fetch_assoc()['count'];
echo "<p class='info'>Users in database: $user_count</p>";
echo "<p class='info'>Goals in database: $goal_count</p>";

// Test 8: PHP version and extensions
echo "<h2>8. PHP Environment</h2>";
echo "<p class='info'>PHP Version: " . phpversion() . "</p>";
echo "<p class='info'>MySQLi Extension: " . (extension_loaded('mysqli') ? '✓ Loaded' : '✗ Not loaded') . "</p>";
echo "<p class='info'>JSON Extension: " . (extension_loaded('json') ? '✓ Loaded' : '✗ Not loaded') . "</p>";

// Test 9: File permissions
echo "<h2>9. File Permissions</h2>";
$files = ['index.html', 'config.php', 'auth.php', 'goals.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo "<p class='success'>✓ $file (permissions: $perms)</p>";
    } else {
        echo "<p class='error'>✗ $file not found</p>";
    }
}

echo "<h2>✅ All Tests Completed!</h2>";
echo "<p class='success'>If all tests passed, your GoalPost application is ready to use!</p>";
echo "<p class='info'>Access your app at: <a href='index.html'>http://localhost/goalpost/index.html</a></p>";

$conn->close();
?>
