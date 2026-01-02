<?php
// admin_login.php
// Plain-text password login (INSECURE — testing only)

require 'db.php'; // db.php should define $mysqli and function e(), and handle session_start()

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize username but NOT the password (we want the raw password for plain-text compare)
    $username = e($_POST['username']);
    $password = $_POST['password']; // raw

    // prepare and fetch admin row
    $stmt = $mysqli->prepare("SELECT id, password, name FROM admins WHERE username = ?");
    if (!$stmt) {
        $err = "DB prepare failed: " . $mysqli->error;
    } else {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        // Plain-text comparison (INSECURE)
        if ($res && $password === $res['password']) {
            // Successful login
            $_SESSION['user_type'] = 'admin';
            $_SESSION['admin_id']   = $res['id'];
            $_SESSION['admin_name'] = $res['name'];
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $err = "Invalid username or password.";
        }
    }
}

include 'header.php';
?>

<h2>Admin Login</h2>

<?php if (!empty($err)): ?>
  <p class="error"><?php echo e($err); ?></p>
<?php endif; ?>

<form method="post" autocomplete="off">
  <label>
    Username
    <input type="text" name="username" required>
  </label>

  <label>
    Password
    <input type="password" name="password" required>
  </label>

  <button type="submit">Login</button>
</form>

<?php include 'footer.php'; ?>