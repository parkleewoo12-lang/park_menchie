<?php
session_start();

// Destroy ALL session data
session_unset();
session_destroy();

// Optional: also delete any remember-email (client-side)
echo "<script>
    localStorage.removeItem('jc_email');
    window.location.href = 'user_login.php'; // redirect back to login page
</script>";
exit();
?>
