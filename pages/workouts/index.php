<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$message = isset($_GET['message']) ? $_GET['message'] : '';

$stmt = $conn->prepare(
    'SELECT w.workout_id, w.workout_name, w.duration, w.workout_date, c.category_name
     FROM Workouts w
     INNER JOIN WorkoutCategories c ON w.category_id = c.category_id
     WHERE w.user_id = ?
     ORDER BY w.workout_date DESC, w.workout_id DESC'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$workouts = $stmt->get_result();

$workoutRows = array();
$totalMinutes = 0;
$totalSessions = 0;
$latestWorkout = null;
while ($workout = $workouts->fetch_assoc()) {
    $workoutRows[] = $workout;
    $totalMinutes += (int) $workout['duration'];
    $totalSessions++;
    if ($latestWorkout === null) {
        $latestWorkout = $workout;
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<section class="hero-panel compact-hero">
    <div class="hero-copy">
        <span class="eyebrow">Workout Log</span>
        <h2>Build a record of every training session</h2>
        <p>Keep your sessions organized by category, date, and duration so your effort stays visible.</p>
    </div>
</section>

<section class="stats-grid">
    <article class="card stat-card accent-card">
        <h3>Total Sessions</h3>
        <p class="stat-number"><?php echo $totalSessions; ?></p>
        <span class="stat-note">All workouts logged</span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Total Minutes</h3>
        <p class="stat-number"><?php echo $totalMinutes; ?></p>
        <span class="stat-note">Training time recorded</span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Latest Session</h3>
        <p class="stat-number"><?php echo $latestWorkout ? htmlspecialchars($latestWorkout['workout_name']) : 'No data'; ?></p>
        <span class="stat-note"><?php echo $latestWorkout ? htmlspecialchars($latestWorkout['workout_date']) : 'Add your first workout'; ?></span>
    </article>
</section>

<section class="card feature-card">
    <div class="page-title-row">
        <div>
            <h2>Workout Management</h2>
            <p class="section-text">Add, update, or remove your workout records.</p>
        </div>
        <a class="btn" href="add.php">Add Workout</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Workout</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($workoutRows) > 0): ?>
                    <?php foreach ($workoutRows as $workout): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($workout['workout_name']); ?></td>
                            <td><span class="table-pill"><?php echo htmlspecialchars($workout['category_name']); ?></span></td>
                            <td><?php echo (int) $workout['duration']; ?> min</td>
                            <td><?php echo htmlspecialchars($workout['workout_date']); ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?php echo (int) $workout['workout_id']; ?>">Edit</a>
                                <a href="delete.php?id=<?php echo (int) $workout['workout_id']; ?>" onclick="return confirm('Are you sure you want to delete this workout?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">No workouts added yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
$stmt->close();
require_once __DIR__ . '/../../includes/footer.php';
?>
