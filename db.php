<?php
// Define path to SQLite database file
$dbFile = __DIR__ . '/database.sqlite';

try {
    // Connect to SQLite database
    $pdo = new PDO("sqlite:" . $dbFile);
    // Enable exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create enquiries table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS enquiries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        fname TEXT NOT NULL,
        email TEXT NOT NULL,
        phone TEXT NOT NULL,
        department TEXT NOT NULL,
        message TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create notices table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS notices (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert dummy notices if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM notices");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO notices (message) VALUES ('AI & ML Admissions Open for 2026!')");
        $pdo->exec("INSERT INTO notices (message) VALUES ('National Tech Symposium upcoming next month.')");
        $pdo->exec("INSERT INTO notices (message) VALUES ('Placement Drives underway for final year students.')");
    }

} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>
