<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $_GET['id'], $_SESSION['user_id']);
    $stmt->execute();
}
header("Location: dashboard.php");
exit();SAYA HENSEMxczcxzSS
?>