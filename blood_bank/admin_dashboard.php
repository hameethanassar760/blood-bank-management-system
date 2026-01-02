<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='admin') {
    header('Location: admin_login.php'); exit;
}
include 'header.php';

// stats
$stock = getBloodStock($mysqli);
$totalDonors = $mysqli->query("SELECT COUNT(*) AS c FROM donors")->fetch_assoc()['c'];
$totalRequests = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests")->fetch_assoc()['c'];
$approvedRequests = $mysqli->query("SELECT COUNT(*) AS c FROM blood_requests WHERE status='approved'")->fetch_assoc()['c'];
$totalUnitsRow = $mysqli->query("SELECT SUM(units_ml) AS s FROM blood_stock")->fetch_assoc();
$totalUnits = $totalUnitsRow['s'] ?? 0;
?>
<h2>Admin Dashboard</h2>
<div class="admin-stats">
  <div class="stat">Total Donors: <?php echo intval($totalDonors); ?></div>
  <div class="stat">Total Requests: <?php echo intval($totalRequests); ?></div>
  <div class="stat">Approved Requests: <?php echo intval($approvedRequests); ?></div>
  <div class="stat">Total Blood (ml): <?php echo intval($totalUnits); ?></div>
</div>

<nav class="admin-nav">
  <a href="admin_dashboard.php">Home</a>
  <a href="admin_actions.php?action=donors">Donors</a>
  <a href="admin_actions.php?action=patients">Patients</a>
  <a href="admin_actions.php?action=donations">Donations</a>
  <a href="admin_actions.php?action=requests">Blood Requests</a>
  <a href="admin_actions.php?action=stock">Blood Stock</a>
</nav>

<?php
// show default overview (stock table)
if (!isset($_GET['action'])) {
    echo "<h3>Blood Stock</h3><table class='table'><tr><th>Group</th><th>Units (ml)</th></tr>";
    foreach($stock as $bg=>$units) {
        echo "<tr><td>".e($bg)."</td><td>".intval($units)."</td></tr>";
    }
    echo "</table>";
}
include 'footer.php';
?>