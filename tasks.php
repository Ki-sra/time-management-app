<?php
// tasks.php - add/edit/delete tasks and list them with filters
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$db = getDB();

// handle simple actions via GET (for demo simplicity)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $uid]);
    header('Location: tasks.php');
    exit;
}
if (isset($_POST['add_task'])) {
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $start = $_POST['start_time'] ?? null;
    $end = $_POST['end_time'] ?? null;
    $priority = intval($_POST['priority'] ?? 1);
    $stmt = $db->prepare('INSERT INTO tasks (user_id, title, description, start_time, end_time, priority) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$uid, $title, $desc, $start ?: null, $end ?: null, $priority]);
    header('Location: tasks.php');
    exit;
}
$filter = $_GET['filter'] ?? 'all';
$where = 'user_id = ?';
$params = [$uid];
if ($filter == 'today') {
    $where .= " AND date(start_time) = date('now')";
} elseif ($filter == 'completed') {
    $where .= ' AND status = 1';
}
$stmt = $db->prepare("SELECT * FROM tasks WHERE $where ORDER BY priority DESC, start_time");
$stmt->execute($params);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tasks - Time Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">TimeManager</a>
    <div class="ms-auto">
      <a href="dashboard.php" class="btn btn-outline-secondary me-2">Dashboard</a>
      <a href="stats.php" class="btn btn-outline-secondary me-2">Statistics</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row">
    <div class="col-md-6">
      <h4>Add Task</h4>
      <form method="post">
        <div class="mb-2">
          <input class="form-control" name="title" placeholder="Title" required>
        </div>
        <div class="mb-2">
          <input class="form-control" name="description" placeholder="Description">
        </div>
        <div class="mb-2">
          <label>Start time</label>
          <input class="form-control" type="datetime-local" name="start_time">
        </div>
        <div class="mb-2">
          <label>End time</label>
          <input class="form-control" type="datetime-local" name="end_time">
        </div>
        <div class="mb-2">
          <label>Priority</label>
          <select class="form-control" name="priority">
            <option value="1">Low</option>
            <option value="2">Medium</option>
            <option value="3">High</option>
          </select>
        </div>
        <button class="btn btn-primary" name="add_task">Add task</button>
      </form>
    </div>
    <div class="col-md-6">
      <h4>Tasks</h4>
      <div class="mb-3">
        <a href="tasks.php?filter=all" class="btn btn-sm btn-outline-primary">All</a>
        <a href="tasks.php?filter=today" class="btn btn-sm btn-outline-primary">Today</a>
        <a href="tasks.php?filter=completed" class="btn btn-sm btn-outline-primary">Completed</a>
      </div>
      <?php if (count($tasks) == 0): ?>
        <div class="alert alert-info">No tasks found.</div>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach($tasks as $t): ?>
            <li class="list-group-item d-flex justify-content-between">
              <div>
                <strong><?php echo htmlspecialchars($t['title']); ?></strong>
                <div class="small text-muted"><?php echo htmlspecialchars($t['description']); ?></div>
              </div>
              <div class="text-end">
                <?php if ($t['status'] == 0): ?>
                  <a href="api/toggle_task.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-success">Done</a>
                <?php else: ?>
                  <span class="badge bg-success">Done</span>
                <?php endif; ?>
                <a href="tasks.php?delete=<?php echo $t['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
