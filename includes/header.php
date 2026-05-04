<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Central</title>
    <link rel="stylesheet" href="/Fitness%20Central/assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
    <script src="/Fitness%20Central/assets/js/app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrapper">
            <div class="brand-block">
                <a href="/Fitness%20Central/pages/dashboard.php" class="brand-link">
                    <img src="/Fitness%20Central/assets/images/logo.png" alt="Fitness Central logo" class="brand-logo">
                    <div class="brand-text">
                        <p class="tagline">Track workouts, weight, and goals in one place.</p>
                    </div>
                </a>
            </div>
            <nav>
                <ul class="nav-links">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="/Fitness%20Central/pages/dashboard.php">Dashboard</a></li>
                        <li><a href="/Fitness%20Central/pages/workouts/index.php">Workouts</a></li>
                        <li><a href="/Fitness%20Central/pages/weights/index.php">Weight</a></li>
                        <li><a href="/Fitness%20Central/pages/goals/index.php">Goals</a></li>
                        <li><a href="/Fitness%20Central/pages/exercise_guide.php">Exercise Guide</a></li>
                        <li><a href="/Fitness%20Central/pages/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/Fitness%20Central/pages/register.php">Register</a></li>
                        <li><a href="/Fitness%20Central/pages/login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container page-content">
