<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='patient') header('Location: patient_login.php');
$pid = intval($_SESSION['patient_id']);
$totalMade = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests WHERE patient_id=$pid")->fetch_assoc()['c'];
$pending = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests WHERE patient_id=$pid AND status='pending'")->fetch_assoc()['c'];
$approved = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests WHERE patient_id=$pid AND status='approved'")->fetch_assoc()['c'];
$rejected = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests WHERE patient_id=$pid AND status='rejected'")->fetch_assoc()['c'];

include 'header.php';
?>
<h2>Patient Dashboard</h2>
<div class="admin-stats">
  <div class="stat">Requests Made: <?php echo intval($totalMade); ?></div>
  <div class="stat">Pending: <?php echo intval($pending); ?></div>
  <div class="stat">Approved: <?php echo intval($approved); ?></div>
  <div class="stat">Rejected: <?php echo intval($rejected); ?></div>
</div>

<nav class="admin-nav">
  <a href="patient_dashboard.php">Home</a>
  <a href="request_blood.php">Make Request</a>
  <a href="request_history.php">Request History</a>
</nav>

<p>Welcome, <?php echo e($_SESSION['patient_name']); ?></p>

<?php include 'footer.php'; ?>