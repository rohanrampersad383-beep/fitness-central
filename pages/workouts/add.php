<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$errors = [];
$categoryResult = $conn->query('SELECT category_id, category_name FROM WorkoutCategories ORDER BY category_name ASC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $categoryId = isset($_POST['category_id']) ? (int) $_POST['category_id'] : 0;
    $workoutName = isset($_POST['workout_name']) ? trim($_POST['workout_name']) : '';
    $duration = isset($_POST['duration']) ? (int) $_POST['duration'] : 0;
    $workoutDate = isset($_POST['workout_date']) ? $_POST['workout_date'] : '';

    if ($categoryId <= 0 || $workoutName === '' || $duration <= 0 || $workoutDate === '') {
        $errors[] = 'All fields are required and duration must be greater than 0.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            'INSERT INTO Workouts (user_id, category_id, workout_name, duration, workout_date)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('iisis', $userId, $categoryId, $workoutName, $duration, $workoutDate);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?message=Workout added successfully.');
            exit;
        }

        $errors[] = 'Unable to add workout.';
        $stmt->close();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<section class="card form-card">
    <h2>Add Workout</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="workout_name">Workout Name</label>
        <input type="text" id="workout_name" name="workout_name" value="<?php echo htmlspecialchars(isset($_POST['workout_name']) ? $_POST['workout_name'] : ''); ?>" required>

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            <?php while ($category = $categoryResult->fetch_assoc()): ?>
                <option value="<?php echo (int) $category['category_id']; ?>" <?php echo (isset($_POST['category_id']) && (int) $_POST['category_id'] === (int) $category['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="duration">Duration (minutes)</label>
        <input type="number" id="duration" name="duration" min="1" value="<?php echo htmlspecialchars(isset($_POST['duration']) ? $_POST['duration'] : ''); ?>" required>

        <label for="workout_date">Workout Date</label>
        <input type="date" id="workout_date" name="workout_date" value="<?php echo htmlspecialchars(isset($_POST['workout_date']) ? $_POST['workout_date'] : date('Y-m-d')); ?>" required>

        <div class="button-row">
            <button type="submit" class="btn">Save Workout</button>
            <a class="btn btn-secondary" href="index.php">Back</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
