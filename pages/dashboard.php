<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];

$workoutCountStmt = $conn->prepare('SELECT COUNT(*) AS total_workouts, COALESCE(SUM(duration), 0) AS total_minutes FROM Workouts WHERE user_id = ?');
$workoutCountStmt->bind_param('i', $userId);
$workoutCountStmt->execute();
$workoutStats = $workoutCountStmt->get_result()->fetch_assoc();
$workoutCountStmt->close();

$latestWeightStmt = $conn->prepare('SELECT weight_value, record_date FROM WeightRecords WHERE user_id = ? ORDER BY record_date DESC, weight_id DESC LIMIT 1');
$latestWeightStmt->bind_param('i', $userId);
$latestWeightStmt->execute();
$latestWeight = $latestWeightStmt->get_result()->fetch_assoc();
$latestWeightStmt->close();

$weightTrendStmt = $conn->prepare(
    'SELECT weight_value, record_date
     FROM WeightRecords
     WHERE user_id = ?
     ORDER BY record_date DESC, weight_id DESC
     LIMIT 2'
);
$weightTrendStmt->bind_param('i', $userId);
$weightTrendStmt->execute();
$weightTrendResult = $weightTrendStmt->get_result();
$weightTrendRows = array();
while ($weightRow = $weightTrendResult->fetch_assoc()) {
    $weightTrendRows[] = $weightRow;
}
$weightTrendStmt->close();

$goalCountStmt = $conn->prepare('SELECT COUNT(*) AS total_goals FROM Goals WHERE user_id = ?');
$goalCountStmt->bind_param('i', $userId);
$goalCountStmt->execute();
$goalStats = $goalCountStmt->get_result()->fetch_assoc();
$goalCountStmt->close();

$upcomingGoalStmt = $conn->prepare(
    'SELECT goal_description, target_value, target_date
     FROM Goals
     WHERE user_id = ?
     ORDER BY target_date ASC, goal_id ASC
     LIMIT 1'
);
$upcomingGoalStmt->bind_param('i', $userId);
$upcomingGoalStmt->execute();
$upcomingGoal = $upcomingGoalStmt->get_result()->fetch_assoc();
$upcomingGoalStmt->close();

$weekStart = date('Y-m-d', strtotime('-6 days'));

$weeklyWorkoutStmt = $conn->prepare(
    'SELECT COUNT(*) AS weekly_workouts, COALESCE(SUM(duration), 0) AS weekly_minutes
     FROM Workouts
     WHERE user_id = ? AND workout_date >= ?'
);
$weeklyWorkoutStmt->bind_param('is', $userId, $weekStart);
$weeklyWorkoutStmt->execute();
$weeklyWorkoutStats = $weeklyWorkoutStmt->get_result()->fetch_assoc();
$weeklyWorkoutStmt->close();

$activeDaysStmt = $conn->prepare(
    'SELECT COUNT(DISTINCT workout_date) AS active_days
     FROM Workouts
     WHERE user_id = ?'
);
$activeDaysStmt->bind_param('i', $userId);
$activeDaysStmt->execute();
$activeDayStats = $activeDaysStmt->get_result()->fetch_assoc();
$activeDaysStmt->close();

$favoriteCategoryStmt = $conn->prepare(
    'SELECT c.category_name, COUNT(*) AS total_count
     FROM Workouts w
     INNER JOIN WorkoutCategories c ON w.category_id = c.category_id
     WHERE w.user_id = ?
     GROUP BY c.category_id, c.category_name
     ORDER BY total_count DESC, c.category_name ASC
     LIMIT 1'
);
$favoriteCategoryStmt->bind_param('i', $userId);
$favoriteCategoryStmt->execute();
$favoriteCategory = $favoriteCategoryStmt->get_result()->fetch_assoc();
$favoriteCategoryStmt->close();

$recentWorkoutsStmt = $conn->prepare(
    'SELECT w.workout_name, w.duration, w.workout_date, c.category_name
     FROM Workouts w
     INNER JOIN WorkoutCategories c ON w.category_id = c.category_id
     WHERE w.user_id = ?
     ORDER BY w.workout_date DESC, w.workout_id DESC
     LIMIT 5'
);
$recentWorkoutsStmt->bind_param('i', $userId);
$recentWorkoutsStmt->execute();
$recentWorkoutsResult = $recentWorkoutsStmt->get_result();
$recentWorkouts = array();
while ($workout = $recentWorkoutsResult->fetch_assoc()) {
    $recentWorkouts[] = $workout;
}

$recentWeightsStmt = $conn->prepare(
    'SELECT weight_value, record_date
     FROM WeightRecords
     WHERE user_id = ?
     ORDER BY record_date DESC, weight_id DESC
     LIMIT 5'
);
$recentWeightsStmt->bind_param('i', $userId);
$recentWeightsStmt->execute();
$recentWeightsResult = $recentWeightsStmt->get_result();
$recentWeights = array();
while ($weight = $recentWeightsResult->fetch_assoc()) {
    $recentWeights[] = $weight;
}

$goalsStmt = $conn->prepare(
    'SELECT goal_description, target_value, target_date
     FROM Goals
     WHERE user_id = ?
     ORDER BY target_date ASC, goal_id DESC'
);
$goalsStmt->bind_param('i', $userId);
$goalsStmt->execute();
$goalsResult = $goalsStmt->get_result();
$goals = array();
while ($goal = $goalsResult->fetch_assoc()) {
    $goals[] = $goal;
}

$latestWeightText = $latestWeight ? htmlspecialchars($latestWeight['weight_value']) . ' kg' : 'No data';
$focusText = $upcomingGoal
    ? 'Next milestone: ' . htmlspecialchars($upcomingGoal['goal_description']) . ' by ' . htmlspecialchars($upcomingGoal['target_date'])
    : 'Set your first goal to start building a visible progress path.';
$favoriteCategoryText = $favoriteCategory ? htmlspecialchars($favoriteCategory['category_name']) : 'No favorite yet';
$weeklyWorkouts = (int) $weeklyWorkoutStats['weekly_workouts'];
$weeklyMinutes = (int) $weeklyWorkoutStats['weekly_minutes'];
$activeDays = (int) $activeDayStats['active_days'];
$consistencyPercent = min(100, $weeklyWorkouts * 20);
$weightDeltaText = 'Add at least two weight entries to see a change.';
$weightDeltaClass = 'neutral';

if (count($weightTrendRows) >= 2) {
    $latestValue = (float) $weightTrendRows[0]['weight_value'];
    $previousValue = (float) $weightTrendRows[1]['weight_value'];
    $delta = $latestValue - $previousValue;

    if ($delta > 0) {
        $weightDeltaText = '+' . number_format($delta, 2) . ' kg since your previous entry';
        $weightDeltaClass = 'up';
    } elseif ($delta < 0) {
        $weightDeltaText = number_format($delta, 2) . ' kg since your previous entry';
        $weightDeltaClass = 'down';
    } else {
        $weightDeltaText = 'No change since your previous entry';
    }
}

$activityFeed = array();
foreach ($recentWorkouts as $workout) {
    $activityFeed[] = array(
        'date' => $workout['workout_date'],
        'label' => 'Workout',
        'title' => $workout['workout_name'],
        'detail' => $workout['category_name'] . ' - ' . (int) $workout['duration'] . ' min'
    );
}
foreach ($recentWeights as $weight) {
    $activityFeed[] = array(
        'date' => $weight['record_date'],
        'label' => 'Weight',
        'title' => $weight['weight_value'] . ' kg',
        'detail' => 'Weight record saved'
    );
}
foreach (array_slice($goals, 0, 3) as $goal) {
    $activityFeed[] = array(
        'date' => $goal['target_date'],
        'label' => 'Goal',
        'title' => $goal['goal_description'],
        'detail' => 'Target ' . $goal['target_value']
    );
}

usort($activityFeed, function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});
$activityFeed = array_slice($activityFeed, 0, 6);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero-panel">
    <div class="hero-copy">
        <span class="eyebrow">Personal Fitness Hub</span>
        <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <p>Track sessions, monitor body changes, and keep every goal in one focused space.</p>
        <div class="hero-highlights">
            <span class="pill">Latest weight: <?php echo $latestWeightText; ?></span>
            <span class="pill pill-soft"><?php echo $focusText; ?></span>
            <span class="pill pill-soft">This week: <?php echo $weeklyWorkouts; ?> workouts / <?php echo $weeklyMinutes; ?> min</span>
        </div>
    </div>
    <div class="quick-links hero-actions">
        <a class="btn" href="workouts/add.php">Add Workout</a>
        <a class="btn btn-secondary" href="weights/index.php">Track Weight</a>
        <a class="btn btn-secondary" href="goals/index.php">Manage Goals</a>
        <a class="btn btn-secondary" href="exercise_guide.php">Exercise Guide</a>
    </div>
</section>

<section class="stats-grid">
    <article class="card stat-card accent-card">
        <h3>Total Workouts</h3>
        <p class="stat-number"><?php echo (int) $workoutStats['total_workouts']; ?></p>
        <span class="stat-note">Sessions recorded in your account</span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Total Workout Minutes</h3>
        <p class="stat-number"><?php echo (int) $workoutStats['total_minutes']; ?></p>
        <span class="stat-note">Training time logged so far</span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Latest Weight</h3>
        <p class="stat-number"><?php echo $latestWeightText; ?></p>
        <span class="stat-note"><?php echo $latestWeight ? htmlspecialchars($latestWeight['record_date']) : 'Add a weight entry'; ?></span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Total Goals</h3>
        <p class="stat-number"><?php echo (int) $goalStats['total_goals']; ?></p>
        <span class="stat-note">Targets currently on your board</span>
    </article>
</section>

<section class="dashboard-grid dashboard-insights">
    <article class="card feature-card insight-card">
        <div class="card-heading">
            <h3>Momentum Snapshot</h3>
            <span class="muted-text">Your recent training rhythm</span>
        </div>
        <div class="insight-metric-grid">
            <div>
                <span class="insight-label">Workouts in last 7 days</span>
                <strong><?php echo $weeklyWorkouts; ?></strong>
            </div>
            <div>
                <span class="insight-label">Minutes in last 7 days</span>
                <strong><?php echo $weeklyMinutes; ?></strong>
            </div>
            <div>
                <span class="insight-label">Active workout days</span>
                <strong><?php echo $activeDays; ?></strong>
            </div>
            <div>
                <span class="insight-label">Most trained category</span>
                <strong><?php echo $favoriteCategoryText; ?></strong>
            </div>
        </div>
        <div class="progress-strip">
            <div class="progress-strip-fill" style="width: <?php echo $consistencyPercent; ?>%;"></div>
        </div>
        <p class="section-text dashboard-note">
            <?php if ($weeklyWorkouts > 0): ?>
                You logged activity within the last 7 days. Keep that streak moving.
            <?php else: ?>
                No workouts recorded in the last 7 days. Add a session to restart momentum.
            <?php endif; ?>
        </p>
    </article>

    <article class="card feature-card insight-card">
        <div class="card-heading">
            <h3>Weight Trend</h3>
            <a href="weights/index.php">Open tracker</a>
        </div>
        <div class="weight-trend-card">
            <p class="trend-main"><?php echo $latestWeightText; ?></p>
            <span class="trend-badge trend-<?php echo $weightDeltaClass; ?>"><?php echo htmlspecialchars($weightDeltaText); ?></span>
            <p class="section-text dashboard-note">
                <?php if ($latestWeight): ?>
                    Latest check-in on <?php echo htmlspecialchars($latestWeight['record_date']); ?>.
                <?php else: ?>
                    Add your first weight entry to build a progress trend.
                <?php endif; ?>
            </p>
        </div>
    </article>
</section>

<section class="dashboard-grid">
    <article class="card feature-card">
        <div class="card-heading">
            <h3>Recent Workouts</h3>
            <a href="workouts/index.php">View all</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentWorkouts) > 0): ?>
                        <?php foreach ($recentWorkouts as $workout): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($workout['workout_name']); ?></td>
                                <td><?php echo htmlspecialchars($workout['category_name']); ?></td>
                                <td><?php echo (int) $workout['duration']; ?> min</td>
                                <td><?php echo htmlspecialchars($workout['workout_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-state">No workouts added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card feature-card">
        <div class="card-heading">
            <h3>Recent Weight Entries</h3>
            <a href="weights/index.php">View all</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Weight</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentWeights) > 0): ?>
                        <?php foreach ($recentWeights as $weight): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($weight['weight_value']); ?> kg</td>
                                <td><?php echo htmlspecialchars($weight['record_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="empty-state">No weight records available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card feature-card">
        <div class="card-heading">
            <h3>Recent Activity</h3>
            <span class="muted-text">A quick timeline of what changed</span>
        </div>
        <div class="activity-list">
            <?php if (count($activityFeed) > 0): ?>
                <?php foreach ($activityFeed as $activity): ?>
                    <article class="activity-item">
                        <span class="activity-tag"><?php echo htmlspecialchars($activity['label']); ?></span>
                        <div class="activity-copy">
                            <strong><?php echo htmlspecialchars($activity['title']); ?></strong>
                            <span><?php echo htmlspecialchars($activity['detail']); ?></span>
                        </div>
                        <time><?php echo htmlspecialchars($activity['date']); ?></time>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No recent activity yet.</p>
            <?php endif; ?>
        </div>
    </article>

    <article class="card feature-card full-width">
        <div class="card-heading">
            <h3>Your Goals</h3>
            <a href="goals/index.php">Manage goals</a>
        </div>
        <?php if ($upcomingGoal): ?>
            <div class="section-banner">
                <strong>Upcoming target</strong>
                <span><?php echo htmlspecialchars($upcomingGoal['goal_description']); ?> - <?php echo htmlspecialchars($upcomingGoal['target_date']); ?></span>
            </div>
        <?php endif; ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Target Value</th>
                        <th>Target Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($goals) > 0): ?>
                        <?php foreach ($goals as $goal): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($goal['goal_description']); ?></td>
                                <td><?php echo htmlspecialchars($goal['target_value']); ?></td>
                                <td><?php echo htmlspecialchars($goal['target_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="empty-state">No goals set yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php
$recentWorkoutsStmt->close();
$recentWeightsStmt->close();
$goalsStmt->close();
require_once __DIR__ . '/../includes/footer.php';
?>
