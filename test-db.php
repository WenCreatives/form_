<?php
/**
 * One-time test: run in browser (http://localhost/form/test-db.php) to verify DB connection and insert.
 * Delete this file after confirming everything works.
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>\n";
echo "Testing database connection and insert...\n\n";

try {
    require_once __DIR__ . '/config.php';
    $conn = getDb();
    echo "OK: Connected to database '" . DB_NAME . "'\n\n";

    $testEmail = 'test_' . time() . '@example.com';
    $name = 'Test User';
    $hash = password_hash('test123', PASSWORD_DEFAULT);

    $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $testEmail, $hash);

    if ($stmt->execute()) {
        echo "OK: Insert succeeded. New row id: " . $conn->insert_id . "\n";
        echo "Check the 'users' table in phpMyAdmin - you should see the new row.\n";
    } else {
        echo "FAIL: " . $stmt->error . "\n";
    }
    $stmt->close();
    $conn->close();
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n</pre>";
echo "<p><a href='index.php'>Back to form</a></p>";
