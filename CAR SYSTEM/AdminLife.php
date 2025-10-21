<?php
session_start();
// Check if admin is logged in (Crucial security step!)
// Replace 'admin_logged_in' with your actual session key used in admin_login.php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // header('Location: admin_login.php'); // Redirect to login page
    // For demonstration, we'll allow access, but in production, this is mandatory.
    // die('Access Denied. Please log in.');
}

// 1. Database Connection Setup (Reusing logic from your snippet)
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

$pdo = null;
$users = [];
$db_error = '';

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // 2. Fetch Users for Display
    $stmt = $pdo->query("SELECT id, name, email FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $db_error = "Database connection or query failed: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="#dashboard" class="active" onclick="showSection('dashboard', this)">Dashboard</a></li>
            <li><a href="#users" onclick="showSection('users', this)">Users</a></li>
            <li><a href="#settings" onclick="showSection('settings', this)">Settings</a></li>
            <!-- Note: You need to create a functional logout.php file -->
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main">
        
        <div id="message-box" style="display: none;"></div>

        <div id="dashboard" class="section active">
            <h1>Welcome, Admin!</h1>
            <p>This is your main administrative dashboard. Use the sidebar to navigate.</p>
            <?php if ($db_error): ?>
                <div class="message-error" style="display: block; opacity: 1;"><?php echo $db_error; ?></div>
            <?php else: ?>
                 <p class="message-success" style="display: block; opacity: 1;">Successfully connected to the database.</p>
            <?php endif; ?>
            <p>Current registered users: <strong><?php echo count($users); ?></strong></p>
        </div>

        <div id="users" class="section">
            <h1>User Management</h1>
            <div class="card">
                <?php if ($db_error): ?>
                    <p class="message-error"><?php echo $db_error; ?></p>
                <?php elseif (empty($users)): ?>
                    <p>No users found in the database.</p>
                <?php else: ?>
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr data-user-id="<?php echo htmlspecialchars($user['id']); ?>">
                                    <td class="user-id-cell"><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td class="user-name-cell">
                                        <span class="display-name"><?php echo htmlspecialchars($user['name']); ?></span>
                                        <input type="text" class="edit-name" value="<?php echo htmlspecialchars($user['name']); ?>" style="display: none;">
                                    </td>
                                    <td class="user-email-cell">
                                        <span class="display-email"><?php echo htmlspecialchars($user['email']); ?></span>
                                        <input type="text" class="edit-email" value="<?php echo htmlspecialchars($user['email']); ?>" style="display: none;">
                                    </td>
                                    <td class="action-buttons">
                                        <button class="btn-edit" onclick="editUser(<?php echo htmlspecialchars($user['id']); ?>)">Edit</button>
                                        <button class="btn-update" style="display: none;" onclick="saveUser(<?php echo htmlspecialchars($user['id']); ?>)">Save</button>
                                        <button class="btn-delete" onclick="deleteUser(<?php echo htmlspecialchars($user['id']); ?>)">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

      <div id="settings" class="section">
    <h1>Settings</h1>
    <p>Customize your admin preferences below.</p>

    <label class="darkmode-toggle">
        <input type="checkbox" id="darkModeSwitch">
        <span class="toggle-slider"></span>
        Enable Dark Mode
    </label>
</div>
<script>
    const darkSwitch = document.getElementById('darkModeSwitch');

    darkSwitch.addEventListener('change', () => {
        document.body.classList.toggle('dark-mode');

        // Apply dark mode to sections
        document.querySelectorAll('.section').forEach(section => {
            section.classList.toggle('dark-mode');
        });
    });
</script>

    <script>
        // Function to display messages (success/error)
        function showMessage(message, type) {
            const box = document.getElementById('message-box');
            box.textContent = message;
            box.className = ''; // Clear previous classes
            box.classList.add(type === 'success' ? 'message-success' : 'message-error');
            box.style.display = 'block';
            box.style.opacity = '1';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                box.style.opacity = '0';
                setTimeout(() => box.style.display = 'none', 500);
            }, 5000);
        }

        // 1. Navigation Logic
        function showSection(sectionId, element) {
            // Update active state in sidebar
            document.querySelectorAll('.sidebar li a').forEach(link => {
                link.classList.remove('active');
            });
            if (element) {
                element.classList.add('active');
            }

            // Show current section, hide others
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }

        // Initialize active sidebar link on load
        document.addEventListener('DOMContentLoaded', () => {
            const currentHash = window.location.hash.substring(1) || 'dashboard';
            showSection(currentHash, document.querySelector(`.sidebar li a[href="#${currentHash}"]`));
        });

        // 2. Edit/Save Logic
        function editUser(userId) {
            const row = document.querySelector(`tr[data-user-id="${userId}"]`);
            if (!row) return;

            // Toggle between display spans and edit inputs
            row.querySelector('.display-name').style.display = 'none';
            row.querySelector('.edit-name').style.display = 'block';
            row.querySelector('.display-email').style.display = 'none';
            row.querySelector('.edit-email').style.display = 'block';

            // Toggle buttons
            row.querySelector('.btn-edit').style.display = 'none';
            row.querySelector('.btn-update').style.display = 'inline-block';
            
            row.querySelector('.edit-name').focus();
        }

        function saveUser(userId) {
            const row = document.querySelector(`tr[data-user-id="${userId}"]`);
            const newName = row.querySelector('.edit-name').value;
            const newEmail = row.querySelector('.edit-email').value;

            // Simple client-side validation
            if (!newName || !newEmail) {
                showMessage('Name and Email cannot be empty.', 'error');
                return;
            }

            // Prepare data for AJAX
            const formData = new FormData();
            formData.append('action', 'updateUser');
            formData.append('id', userId);
            formData.append('name', newName);
            formData.append('email', newEmail);

            fetch('admin_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the display spans with new data
                    row.querySelector('.display-name').textContent = newName;
                    row.querySelector('.display-email').textContent = newEmail;

                    // Toggle back to display mode
                    row.querySelector('.display-name').style.display = 'inline';
                    row.querySelector('.edit-name').style.display = 'none';
                    row.querySelector('.display-email').style.display = 'inline';
                    row.querySelector('.edit-email').style.display = 'none';

                    // Toggle buttons
                    row.querySelector('.btn-edit').style.display = 'inline-block';
                    row.querySelector('.btn-update').style.display = 'none';

                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                showMessage('An unexpected network error occurred.', 'error');
                console.error('Error:', error);
            });
        }


        // 3. Delete Logic
        function deleteUser(userId) {
            if (!window.confirm(`Are you sure you want to delete user ID ${userId}?`)) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'deleteUser');
            formData.append('id', userId);

            fetch('admin_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the row from the table
                    const row = document.querySelector(`tr[data-user-id="${userId}"]`);
                    if (row) {
                        row.remove();
                    }
                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                showMessage('An unexpected network error occurred.', 'error');
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>