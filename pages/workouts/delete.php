<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$workoutId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($workoutId > 0) {
    $stmt = $conn->prepare('DELETE FROM Workouts WHERE workout_id = ? AND user_id = ?');
    $stmt->bind_param('ii', $workoutId, $userId);
    $stmt->execute();
    $stmt->close();
}

header('Location: index.php?message=Workout deleted successfully.');
exit;
?>
