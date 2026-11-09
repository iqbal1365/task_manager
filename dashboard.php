<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Create Task
if (isset($_POST['add_task'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $desc);
        $stmt->execute();
    }
}

// Update Status (Mark Complete)
if (isset($_GET['complete'])) {
    $task_id = $_GET['complete'];
    $stmt = $conn->prepare("UPDATE tasks SET status = 'Completed' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// Retrieve Tasks
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tasks = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>

    <!-- Create Form -->
    <div class="card mb-4 p-3">
        <h5>Add New Task</h5>
        <form action="" method="POST">
            <div class="mb-2">
                <input type="text" name="title" class="form-control" placeholder="Task Title" required>
            </div>
            <div class="mb-2">
                <textarea name="description" class="form-control" placeholder="Task Description"></textarea>
            </div>
            <button type="submit" name="add_task" class="btn btn-primary btn-sm">Add Task</button>
        </form>
    </div>

    <!-- Retrieve List -->
    <h5>Your Tasks</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($task = $tasks->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td><?= htmlspecialchars($task['description']) ?></td>
                <td><span class="badge bg-<?= $task['status'] == 'Completed' ? 'success' : 'warning' ?>"><?= $task['status'] ?></span></td>
                <td>
                    <?php if($task['status'] != 'Completed'): ?>
                        <a href="dashboard.php?complete=<?= $task['id'] ?>" class="btn btn-sm btn-success">Done</a>
                    <?php endif; ?>
                    <a href="delete.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>