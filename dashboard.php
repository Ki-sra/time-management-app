<?php
// dashboard.php - shows today's tasks and quick stats
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];

$db = getDB();
// today's tasks
$stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ? AND date(start_time) = date('now') ORDER BY priority DESC, start_time");
$stmt->execute([$uid]);
$today_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// summary stats
$stmt = $db->prepare('SELECT COUNT(*) as total FROM tasks WHERE user_id = ?');
$stmt->execute([$uid]);
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $db->prepare('SELECT COUNT(*) as completed FROM tasks WHERE user_id = ? AND status = 1');
$stmt->execute([$uid]);
$completed = $stmt->fetch(PDO::FETCH_ASSOC)['completed'];

$productivity = $total ? round($completed / $total * 100, 1) : 0;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Time Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">TimeManager</a>
    <div class="ms-auto">
      <a href="tasks.php" class="btn btn-outline-primary me-2">Tasks</a>
      <a href="stats.php" class="btn btn-outline-secondary me-2">Statistics</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row">
    <div class="col-md-8">
      <h4>Today's Tasks</h4>
      <?php if (count($today_tasks) == 0): ?>
        <div class="alert alert-info">No tasks for today. <a href="tasks.php">Add one</a></div>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach($today_tasks as $t): ?>
            <li class="list-group-item d-flex justify-content-between align-items-start">
              <div>
                <div class="fw-bold"><?php echo htmlspecialchars($t['title']); ?></div>
                <div class="small text-muted"><?php echo htmlspecialchars($t['description']); ?></div>
                <div class="small"><?php echo $t['start_time'] ? $t['start_time'] : '-'; ?> - <?php echo $t['end_time'] ? $t['end_time'] : '-'; ?></div>
              </div>
              <div>
                <?php if ($t['status'] == 0): ?>
                  <a href="api/toggle_task.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-success">Mark done</a>
                <?php else: ?>
                  <span class="badge bg-success">Completed</span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5>Summary</h5>
          <p>Total tasks: <strong><?php echo $total; ?></strong></p>
          <p>Completed: <strong><?php echo $completed; ?></strong></p>
          <p>Productivity: <strong><?php echo $productivity; ?>%</strong></p>
          <a href="tasks.php" class="btn btn-primary">Manage tasks</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
