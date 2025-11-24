<?php
// init_db.php
// Run this once to create the SQLite database and default tables.
// After running, you can delete or keep this file.

$dbFile = __DIR__ . '/data/app.db';
if (file_exists($dbFile)) {
    echo "Database already exists at data/app.db\n";
    echo "If you want to reset, delete the file and run this script again.\n";
    exit;
}
if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}

try {
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // users table
    $db->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // tasks table
    $db->exec("CREATE TABLE tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        description TEXT,
        start_time DATETIME,
        end_time DATETIME,
        status INTEGER DEFAULT 0, -- 0 pending, 1 completed
        priority INTEGER DEFAULT 1, -- 1 low,2 med,3 high
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id)
    );");

    // Insert test user (password: password123)
    $password = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $stmt->execute(['Test User', 'test@example.com', $password]);

    echo "Database created and test user added (test@example.com / password123).\n";
    echo "data/app.db created.\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>