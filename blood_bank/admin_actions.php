<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='admin') {
    header('Location: admin_login.php'); exit;
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // update stock
    if (isset($_POST['update_stock'])) {
        $bg = e($_POST['blood_group']); $add_ml = (int)$_POST['add_ml'];
        $stmt = $mysqli->prepare("UPDATE blood_stock SET units_ml = units_ml + ? WHERE blood_group = ?");
        $stmt->bind_param('is',$add_ml, $bg);
        $stmt->execute();
        $msg = "Stock updated for $bg.";
    }
    // approve/reject request id passed
    if (isset($_POST['set_request_status'])) {
        $id = (int)$_POST['request_id']; $new = e($_POST['status']);
        // if approve, deduct from stock
        if ($new === 'approved') {
            $rq = $mysqli->query("SELECT blood_group, units_ml FROM blood_requests WHERE id=$id")->fetch_assoc();
            if ($rq) {
                $need = (int)$rq['units_ml']; $bg = $mysqli->real_escape_string($rq['blood_group']);
                $mysqli->query("UPDATE blood_stock SET units_ml = units_ml - $need WHERE blood_group = '$bg' AND units_ml >= $need");
            }
        }
        $stmt = $mysqli->prepare("UPDATE blood_requests SET status=? WHERE id=?");
        $stmt->bind_param('si',$new,$id);
        $stmt->execute();
        $msg = "Request #$id set to $new.";
    }
}

// simple render
include 'header.php';
if (!empty($msg)) echo "<p class='success'>".e($msg)."</p>";

if ($action === 'donors') {
    $res = $mysqli->query("SELECT * FROM donors");
    echo "<h3>Donors</h3><table class='table'><tr><th>Name</th><th>Blood</th><th>Mobile</th><th>Address</th><th>Ready</th></tr>";
    while ($r = $res->fetch_assoc()){
        echo "<tr><td>".e($r['first_name'].' '.$r['last_name'])."</td><td>".e($r['blood_group'])."</td><td>".e($r['mobile'])."</td><td>".e($r['address'])."</td><td>".($r['ready_to_donate']? 'Yes':'No')."</td></tr>";
    }
    echo "</table>";
}
elseif ($action === 'patients') {
    $res = $mysqli->query("SELECT * FROM patients");
    echo "<h3>Patients</h3><table class='table'><tr><th>Name</th><th>Blood</th><th>Mobile</th><th>Doctor</th></tr>";
    while ($r = $res->fetch_assoc()){
        echo "<tr><td>".e($r['first_name'].' '.$r['last_name'])."</td><td>".e($r['blood_group'])."</td><td>".e($r['mobile'])."</td><td>".e($r['doctor_name'])."</td></tr>";
    }
    echo "</table>";
}
elseif ($action === 'donations') {
    $res = $mysqli->query("SELECT d.*, donors.first_name, donors.last_name FROM donations d LEFT JOIN donors ON d.donor_id=donors.id ORDER BY d.created_at DESC");
    echo "<h3>Donations</h3><table class='table'><tr><th>Donor</th><th>Blood</th><th>Units</th><th>Age</th><th>Disease</th><th>Status</th></tr>";
    while ($r = $res->fetch_assoc()){
        echo "<tr><td>".e($r['first_name'].' '.$r['last_name'])."</td><td>".e($r['blood_group'])."</td><td>".intval($r['units_ml'])."</td><td>".intval($r['age'])."</td><td>".e($r['disease'])."</td><td>".e($r['status'])."</td></tr>";
    }
    echo "</table>";
}
elseif ($action === 'requests') {
    $res = $mysqli->query("SELECT br.*, p.first_name, p.last_name FROM blood_requests br LEFT JOIN patients p ON br.patient_id = p.id ORDER BY br.created_at DESC");
    echo "<h3>Blood Requests</h3><table class='table'><tr><th>ID</th><th>Patient</th><th>Blood</th><th>Units</th><th>Status</th><th>Action</th></tr>";
    while ($r = $res->fetch_assoc()){
        $pid = intval($r['id']);
        echo "<tr><td>{$pid}</td><td>".e($r['patient_name'])."</td><td>".e($r['blood_group'])."</td><td>".intval($r['units_ml'])."</td><td>".e($r['status'])."</td>
        <td>
          <form method='post' style='display:inline'>
            <input type='hidden' name='request_id' value='{$pid}'>
            <select name='status'>
              <option value='approved'>Approve</option>
              <option value='rejected'>Reject</option>
            </select>
            <button name='set_request_status' value='1'>Set</button>
          </form>
        </td></tr>";
    }
    echo "</table>";
}
elseif ($action === 'stock') {
    $stock = getBloodStock($mysqli);
    echo "<h3>Update Stock</h3>";
    echo "<form method='post'><label>Blood group:
          <select name='blood_group'>";
    foreach(array_keys($stock) as $bg) echo "<option>".e($bg)."</option>";
    echo "</select></label>
          <label>Add ml: <input type='number' name='add_ml' required></label>
          <button name='update_stock'>Update Stock</button></form>";
    echo "<h4>Current Stock</h4><table class='table'><tr><th>Group</th><th>Units (ml)</th></tr>";
    foreach($stock as $bg=>$units) echo "<tr><td>".e($bg)."</td><td>".intval($units)."</td></tr>";
    echo "</table>";
}
else {
    echo "<p>Select an admin action from the menu.</p>";
}
include 'footer.php';