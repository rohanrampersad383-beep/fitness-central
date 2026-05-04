<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $goalDescription = isset($_POST['goal_description']) ? trim($_POST['goal_description']) : '';
    $targetValue = isset($_POST['target_value']) ? (float) $_POST['target_value'] : 0;
    $targetDate = isset($_POST['target_date']) ? $_POST['target_date'] : '';

    if ($goalDescription === '' || $targetValue <= 0 || $targetDate === '') {
        $errors[] = 'All goal fields are required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO Goals (user_id, goal_description, target_value, target_date) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isds', $userId, $goalDescription, $targetValue, $targetDate);

        if ($stmt->execute()) {
            $message = 'Goal added successfully.';
        } else {
            $errors[] = 'Unable to save goal.';
        }

        $stmt->close();
    }
}

$goalStmt = $conn->prepare(
    'SELECT goal_description, target_value, target_date
     FROM Goals
     WHERE user_id = ?
     ORDER BY target_date ASC, goal_id DESC'
);
$goalStmt->bind_param('i', $userId);
$goalStmt->execute();
$goalList = $goalStmt->get_result();

$goals = array();
while ($goal = $goalList->fetch_assoc()) {
    $goalDate = strtotime($goal['target_date']);
    $today = strtotime(date('Y-m-d'));
    $daysRemaining = floor(($goalDate - $today) / 86400);
    $goal['days_remaining'] = $daysRemaining;
    $goals[] = $goal;
}

$goalStmt->close();

require_once __DIR__ . '/../../includes/header.php';
?>

<section class="hero-panel compact-hero">
    <div class="hero-copy">
        <span class="eyebrow">Goals Board</span>
        <h2>Turn intentions into dated targets</h2>
        <p>Set measurable goals and keep them visible so your routine always points somewhere specific.</p>
    </div>
</section>

<section class="goal-grid">
    <?php if (count($goals) > 0): ?>
        <?php foreach ($goals as $goal): ?>
            <article class="card goal-card">
                <span class="goal-date"><?php echo htmlspecialchars($goal['target_date']); ?></span>
                <h3><?php echo htmlspecialchars($goal['goal_description']); ?></h3>
                <p class="goal-value">Target: <?php echo htmlspecialchars($goal['target_value']); ?></p>
                <p class="goal-status">
                    <?php
                    if ($goal['days_remaining'] > 0) {
                        echo $goal['days_remaining'] . ' days remaining';
                    } elseif ($goal['days_remaining'] == 0) {
                        echo 'Due today';
                    } else {
                        echo abs($goal['days_remaining']) . ' days overdue';
                    }
                    ?>
                </p>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <article class="card goal-card empty-goal-card">
            <h3>No goals yet</h3>
            <p>Add your first measurable target below.</p>
        </article>
    <?php endif; ?>
</section>

<section class="grid-two-column">
    <article class="card form-card feature-card">
        <h2>Set a Goal</h2>
        <p class="section-text">Use a clear description, a numeric target, and a deadline.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="alert alert-success">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="goal_description">Goal Description</label>
            <input type="text" id="goal_description" name="goal_description" value="<?php echo htmlspecialchars(isset($_POST['goal_description']) ? $_POST['goal_description'] : ''); ?>" required>

            <label for="target_value">Target Value</label>
            <input type="number" step="0.01" min="1" id="target_value" name="target_value" value="<?php echo htmlspecialchars(isset($_POST['target_value']) ? $_POST['target_value'] : ''); ?>" required>

            <label for="target_date">Target Date</label>
            <input type="date" id="target_date" name="target_date" value="<?php echo htmlspecialchars(isset($_POST['target_date']) ? $_POST['target_date'] : date('Y-m-d')); ?>" required>

            <button type="submit" class="btn">Save Goal</button>
        </form>
    </article>

    <article class="card feature-card">
        <h2>Your Goals</h2>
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
                            <td colspan="3" class="empty-state">No goals added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>





