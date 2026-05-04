<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weightValue = isset($_POST['weight_value']) ? (float) $_POST['weight_value'] : 0;
    $recordDate = isset($_POST['record_date']) ? $_POST['record_date'] : '';

    if ($weightValue <= 0 || $recordDate === '') {
        $errors[] = 'Enter a valid weight and date.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO WeightRecords (user_id, weight_value, record_date) VALUES (?, ?, ?)');
        $stmt->bind_param('ids', $userId, $weightValue, $recordDate);

        if ($stmt->execute()) {
            $message = 'Weight entry added successfully.';
        } else {
            $errors[] = 'Unable to save weight entry.';
        }

        $stmt->close();
    }
}

$historyStmt = $conn->prepare(
    'SELECT weight_value, record_date
     FROM WeightRecords
     WHERE user_id = ?
     ORDER BY record_date DESC, weight_id DESC'
);
$historyStmt->bind_param('i', $userId);
$historyStmt->execute();
$history = $historyStmt->get_result();

$weightEntries = array();
while ($row = $history->fetch_assoc()) {
    $weightEntries[] = $row;
}

$historyStmt->close();

$chartEntries = array_reverse($weightEntries);
$latestEntry = count($weightEntries) > 0 ? $weightEntries[0] : null;
$startingEntry = count($chartEntries) > 0 ? $chartEntries[0] : null;
$weightChange = ($latestEntry && $startingEntry) ? ((float) $latestEntry['weight_value'] - (float) $startingEntry['weight_value']) : 0;
$weightDirection = 'No change yet';

if ($latestEntry && $startingEntry) {
    if ($weightChange > 0) {
        $weightDirection = '+' . number_format($weightChange, 2) . ' kg from your first entry';
    } elseif ($weightChange < 0) {
        $weightDirection = number_format($weightChange, 2) . ' kg from your first entry';
    } else {
        $weightDirection = 'No change from your first entry';
    }
}

$chartData = array();
foreach ($chartEntries as $entry) {
    $chartData[] = array(
        'date' => $entry['record_date'],
        'weight' => (float) $entry['weight_value']
    );
}

require_once __DIR__ . '/../../includes/header.php';
?>

<section class="hero-panel compact-hero">
    <div class="hero-copy">
        <span class="eyebrow">Weight Tracking</span>
        <h2>See your physical progress over time</h2>
        <p>Every entry updates your history and the chart below so you can spot trends instead of guessing.</p>
    </div>
</section>

<section class="stats-grid">
    <article class="card stat-card accent-card">
        <h3>Latest Weight</h3>
        <p class="stat-number"><?php echo $latestEntry ? htmlspecialchars($latestEntry['weight_value']) . ' kg' : 'No data'; ?></p>
        <span class="stat-note"><?php echo $latestEntry ? htmlspecialchars($latestEntry['record_date']) : 'Add your first weight entry'; ?></span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Starting Point</h3>
        <p class="stat-number"><?php echo $startingEntry ? htmlspecialchars($startingEntry['weight_value']) . ' kg' : 'No data'; ?></p>
        <span class="stat-note"><?php echo $startingEntry ? htmlspecialchars($startingEntry['record_date']) : 'No starting record yet'; ?></span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Overall Change</h3>
        <p class="stat-number"><?php echo $latestEntry && $startingEntry ? number_format($weightChange, 2) . ' kg' : 'No data'; ?></p>
        <span class="stat-note"><?php echo htmlspecialchars($weightDirection); ?></span>
    </article>
    <article class="card stat-card accent-card">
        <h3>Total Entries</h3>
        <p class="stat-number"><?php echo count($weightEntries); ?></p>
        <span class="stat-note">Keep logging to improve the chart</span>
    </article>
</section>

<section class="dashboard-grid">
    <article class="card feature-card full-width">
        <div class="card-heading">
            <h3>Progress Graph</h3>
            <span class="muted-text">Visual trend from your recorded entries</span>
        </div>
        <div class="chart-card">
            <div id="weight-chart" class="chart-shell" data-chart="<?php echo htmlspecialchars(json_encode($chartData), ENT_QUOTES, 'UTF-8'); ?>"></div>
        </div>
    </article>
</section>

<section class="grid-two-column">
    <article class="card form-card feature-card">
        <h2>Add Weight Entry</h2>
        <p class="section-text">Log a new measurement to keep your progress curve current.</p>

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
            <label for="weight_value">Weight (kg)</label>
            <input type="number" step="0.01" min="1" id="weight_value" name="weight_value" value="<?php echo htmlspecialchars(isset($_POST['weight_value']) ? $_POST['weight_value'] : ''); ?>" required>

            <label for="record_date">Record Date</label>
            <input type="date" id="record_date" name="record_date" value="<?php echo htmlspecialchars(isset($_POST['record_date']) ? $_POST['record_date'] : date('Y-m-d')); ?>" required>

            <button type="submit" class="btn">Save Weight</button>
        </form>
    </article>

    <article class="card feature-card">
        <h2>Weight History</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Weight</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($weightEntries) > 0): ?>
                        <?php foreach ($weightEntries as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['weight_value']); ?> kg</td>
                                <td><?php echo htmlspecialchars($row['record_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="empty-state">No weight entries yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
