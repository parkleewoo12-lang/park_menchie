<?php
session_start();

// ✅ Optional: Require admin login/check
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     echo json_encode(['success' => false, 'message' => 'Access denied. Please log in.']);
//     exit;
// }

// ✅ Database Connection
$host = 'localhost';
$db  = 'jp_carshow_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// ✅ Identify action (update or delete)
$action = $_POST['action'] ?? '';

if ($action === 'updateUser') {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];

    // ✅ Secure query
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $success = $stmt->execute([$name, $email, $id]);

    echo json_encode([
        'success' => $success,
        'message' => $success ? 'User updated successfully.' : 'Failed to update user.'
    ]);
    exit;
}

if ($action === 'deleteUser') {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $success = $stmt->execute([$id]);

    echo json_encode([
        'success' => $success,
        'message' => $success ? 'User deleted successfully.' : 'Failed to delete user.'
    ]);
    exit;
}

// ✅ Fallback for invalid actions
echo json_encode(['success' => false, 'message' => 'Invalid action request.']);
exit;

?>
