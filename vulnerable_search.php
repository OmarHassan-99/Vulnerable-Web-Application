<?php
// Enable error reporting for demonstration purposes
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database path in the same directory
$dbFile = __DIR__ . '/database.sqlite';
$dsn = 'sqlite:' . $dbFile;

try {
    // Connect to the SQLite database
    $pdo = new PDO($dsn);
    
    // REQUIREMENT: Enable PDO exception errors so that malformed SQL syntax errors are printed
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // REQUIREMENT: Auto-Initialize Database
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        password TEXT NOT NULL
    )");

    // Check if data exists, if not insert dummy data
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        $pdo->exec("INSERT INTO users (username, password) VALUES ('admin', 'FLAG{sqli_is_fun_123}')");
        $pdo->exec("INSERT INTO users (username, password) VALUES ('johndoe', 'password123')");
        $pdo->exec("INSERT INTO users (username, password) VALUES ('janedoe', 'qwerty')");
    }

} catch (PDOException $e) {
    die("Database connection/initialization failed: " . $e->getMessage());
}

$results = [];
$errorMsg = '';
$query = '';

// Handle Search
if (isset($_GET['username'])) {
    $username = $_GET['username'];
    
    // REQUIREMENT: Intentional Vulnerability
    // Direct concatenation of user input into the SQL query string
    $query = "SELECT id, username, password FROM users WHERE username = '$username'";

    try {
        // Execute the vulnerable query
        $stmt = $pdo->query($query);
        if ($stmt) {
            // REQUIREMENT: Fetch results to display them
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        // Displaying SQL syntax errors for error-based SQLi testing
        $errorMsg = "SQL Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Search - Educational SQLi Target</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; }
        .warning { background-color: #fff3cd; color: #856404; padding: 10px; border-radius: 4px; border: 1px solid #ffeeba; margin-bottom: 20px; font-size: 0.9em; }
        .search-form { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; }
        input[type="submit"] { padding: 10px 20px; background-color: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        input[type="submit"]:hover { background-color: #c0392b; }
        .results, .error, .query-log { margin-top: 20px; padding: 15px; border-radius: 4px; }
        .results { background-color: #e8f4f8; border: 1px solid #b8daff; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .query-log { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; font-family: monospace; word-break: break-all; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h2>User Search Database</h2>
    <div class="warning">
        <strong>⚠️ Educational Target:</strong> This application is deliberately vulnerable to SQL Injection. Do not deploy outside of an isolated local testing environment.
    </div>
    
    <form class="search-form" method="GET" action="">
        <input type="text" name="username" placeholder="Enter username to search..." value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>">
        <input type="submit" value="Search">
    </form>

    <?php if (!empty($query)): ?>
        <div class="query-log">
            <strong>Executed Query:</strong><br>
            <?php echo htmlspecialchars($query); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorMsg)): ?>
        <div class="error">
            <strong>Database Error (Error-Based SQLi):</strong><br>
            <?php echo htmlspecialchars($errorMsg); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['username']) && empty($errorMsg)): ?>
        <div class="results">
            <h3>Search Results:</h3>
            <?php if (count($results) > 0): ?>
                <table>
                    <tr><th>ID</th><th>Username</th><th>Password</th></tr>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['password'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No users found matching that username.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
