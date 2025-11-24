<?php
// stats.php - returns a simple statistics dashboard with Chart.js
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$db = getDB();

// 1) Completed vs pending
$stmt = $db->prepare('SELECT status, COUNT(*) as cnt FROM tasks WHERE user_id = ? GROUP BY status');
$stmt->execute([$uid]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pending = 0; $completed = 0;
foreach($rows as $r){
    if ($r['status'] == 0) $pending = $r['cnt'];
    else $completed = $r['cnt'];
}

// 2) Hours worked per day (last 7 days) - simple approximation using difference between start and end in hours
$days = [];
$hours = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $days[] = $d;
    $stmt = $db->prepare('SELECT start_time, end_time FROM tasks WHERE user_id = ? AND date(start_time) = ? AND start_time IS NOT NULL AND end_time IS NOT NULL');
    $stmt->execute([$uid, $d]);
    $sum = 0.0;
    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $t) {
        $s = strtotime($t['start_time']);
        $e = strtotime($t['end_time']);
        if ($s && $e && $e > $s) $sum += ($e - $s) / 3600.0;
    }
    $hours[] = round($sum, 2);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Statistics - Time Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">TimeManager</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-outline-secondary me-2">Dashboard</a>
      <a href="tasks.php" class="btn btn-outline-secondary me-2">Tasks</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-body">
          <h5>Completed vs Pending</h5>
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-body">
          <h5>Hours (last 7 days)</h5>
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
const pending = <?php echo json_encode($pending); ?>;
const completed = <?php echo json_encode($completed); ?>;
const days = <?php echo json_encode($days); ?>;
const hours = <?php echo json_encode($hours); ?>;

const ctx1 = document.getElementById('pieChart').getContext('2d');
new Chart(ctx1, {
    type: 'pie',
    data: {
        labels: ['Pending', 'Completed'],
        datasets: [{ data: [pending, completed] }]
    }
});

const ctx2 = document.getElementById('barChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: days,
        datasets: [{ label: 'Hours', data: hours }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
</body>
</html>
