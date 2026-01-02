<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Blood Bank Management</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <h1>Blood Bank Management</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="patient_login.php">Patient</a>
      <a href="donor_login.php">Donor</a>
      <a href="admin_login.php">Admin</a>
      <?php if(isset($_SESSION['user_type'])): ?>
        <a href="logout.php">Logout</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">