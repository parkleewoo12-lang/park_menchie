<?php
// signup.php
// Include your actual database info
$host = 'localhost';        // usually stays 'localhost'
$db   = 'jp_carshow_db';    // your database name
$user = 'root';             // your MySQL username
$pass = '';                 // leave blank if using XAMPP default
$charset = 'utf8mb4';

// Setup PDO connection
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "✅ Connected to database!";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate inputs
    if (empty($name) || empty($email) || empty($password)) {
        die("⚠️ Please fill in all fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("⚠️ Invalid email format.");
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        die("⚠️ This email is already registered. Please log in instead.");
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user into database
    try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hashedPassword]);
} catch (PDOException $e) {
    die("Insert error: " . $e->getMessage());
}

    echo "<script>
        alert('✅ Signup successful! Welcome, $name!');
        window.location.href = 'index.html';
    </script>";
} else {
    // Redirect if accessed directly
    header("Location: signup.html");
    exit();
}
?>
