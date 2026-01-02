<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='donor') {
    header('Location: donor_login.php'); exit;
}
$donor_id = intval($_SESSION['donor_id']);

// counts
$totalMade = $mysqli->query("SELECT COUNT(*) AS c FROM donations WHERE donor_id=$donor_id")->fetch_assoc()['c'];
$pending = $mysqli->query("SELECT COUNT(*) AS c FROM donations WHERE donor_id=$donor_id AND status='pending'")->fetch_assoc()['c'];
$approved = $mysqli->query("SELECT COUNT(*) AS c FROM donations WHERE donor_id=$donor_id AND status='approved'")->fetch_assoc()['c'];
$rejected = $mysqli->query("SELECT COUNT(*) AS c FROM donations WHERE donor_id=$donor_id AND status='rejected'")->fetch_assoc()['c'];

include 'header.php';
?>
<h2>Donor Dashboard</h2>
<div class="admin-stats">
  <div class="stat">Requests Made: <?php echo intval($totalMade); ?></div>
  <div class="stat">Pending: <?php echo intval($pending); ?></div>
  <div class="stat">Approved: <?php echo intval($approved); ?></div>
  <div class="stat">Rejected: <?php echo intval($rejected); ?></div>
</div>

<nav class="admin-nav">
  <a href="donor_dashboard.php">Home</a>
  <a href="donate.php">Donate Blood</a>
  <a href="donation_history.php">Donation History</a>
  <a href="request_blood.php">Request Blood</a>
  <a href="request_history.php">Request History</a>
</nav>

<p>Welcome, <?php echo e($_SESSION['donor_name']); ?></p>

<?php include 'footer.php'; ?>