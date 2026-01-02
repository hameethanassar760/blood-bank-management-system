<?php
require 'db.php';
include 'header.php';
$stock = getBloodStock($mysqli);
?>
<h2>Welcome</h2>
<p>Welcome to the Blood Bank Management System. Choose a login above.</p>

<section class="cards">
  <div class="card">
    <h3>Blood Stock</h3>
    <ul>
      <?php foreach($stock as $bg => $units): ?>
        <li><?php echo e($bg) . ': ' . intval($units) . ' ml'; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php include 'footer.php'; ?>