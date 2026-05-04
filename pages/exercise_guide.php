<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$exerciseGuide = array(
    'chest' => array(
        'label' => 'Chest',
        'subcategories' => array(
            'upper-chest' => array(
                'label' => 'Upper Chest',
                'exercises' => array(
                    array('name' => 'Incline Push-ups', 'description' => 'Push-up variation that shifts more work to the upper chest.', 'type' => 'Home'),
                    array('name' => 'Incline Dumbbell Press', 'description' => 'Incline pressing movement using dumbbells for upper chest focus.', 'type' => 'Gym'),
                    array('name' => 'Incline Bench Press', 'description' => 'Barbell incline press for upper chest size and strength.', 'type' => 'Gym')
                )
            ),
            'middle-chest' => array(
                'label' => 'Middle Chest',
                'exercises' => array(
                    array('name' => 'Push-ups', 'description' => 'Classic bodyweight press that targets the middle chest.', 'type' => 'Home'),
                    array('name' => 'Flat Dumbbell Press', 'description' => 'Flat pressing movement for balanced chest development.', 'type' => 'Gym'),
                    array('name' => 'Bench Press', 'description' => 'Heavy compound chest press for strength and mass.', 'type' => 'Gym')
                )
            ),
            'lower-chest' => array(
                'label' => 'Lower Chest',
                'exercises' => array(
                    array('name' => 'Decline Push-ups', 'description' => 'Push-up variation that emphasizes the lower chest.', 'type' => 'Home'),
                    array('name' => 'Chest Dips', 'description' => 'Leaning dip variation that strongly targets the lower chest.', 'type' => 'Gym'),
                    array('name' => 'Decline Bench Press', 'description' => 'Decline pressing movement for lower chest emphasis.', 'type' => 'Gym')
                )
            )
        )
    ),
    'back' => array(
        'label' => 'Back',
        'subcategories' => array(
            'lats' => array(
                'label' => 'Lats',
                'exercises' => array(
                    array('name' => 'Doorway Towel Row', 'description' => 'Row variation using a towel and stable anchor for lat engagement.', 'type' => 'Home'),
                    array('name' => 'Lat Pulldown', 'description' => 'Machine or cable movement that targets the lats.', 'type' => 'Gym'),
                    array('name' => 'Pull-ups', 'description' => 'Vertical pulling exercise for back width and upper-body strength.', 'type' => 'Gym')
                )
            ),
            'upper-back' => array(
                'label' => 'Upper Back / Traps / Rhomboids',
                'exercises' => array(
                    array('name' => 'Superman Hold', 'description' => 'Bodyweight hold that trains posture muscles in the upper back.', 'type' => 'Home'),
                    array('name' => 'Face Pull', 'description' => 'Cable movement for the rear delts, traps, and upper back.', 'type' => 'Gym'),
                    array('name' => 'Seated Cable Row', 'description' => 'Row variation that targets the middle and upper back.', 'type' => 'Gym')
                )
            ),
            'lower-back' => array(
                'label' => 'Lower Back',
                'exercises' => array(
                    array('name' => 'Bird Dog', 'description' => 'Core stability movement that trains the lower back with control.', 'type' => 'Home'),
                    array('name' => 'Back Extension', 'description' => 'Lower-back strengthening movement using a bench or machine.', 'type' => 'Gym'),
                    array('name' => 'Romanian Deadlift', 'description' => 'Hip hinge exercise that heavily loads the posterior chain and lower back.', 'type' => 'Gym')
                )
            )
        )
    ),
    'shoulders' => array(
        'label' => 'Shoulders',
        'subcategories' => array(
            'anterior-deltoid' => array(
                'label' => 'Front Delts (Anterior Head)',
                'exercises' => array(
                    array('name' => 'Pike Push-ups', 'description' => 'Bodyweight pressing movement that emphasizes the front delts.', 'type' => 'Home'),
                    array('name' => 'Front Raise', 'description' => 'Isolation lift that targets the front part of the shoulder.', 'type' => 'Gym'),
                    array('name' => 'Overhead Press', 'description' => 'Compound shoulder press that strongly trains the anterior delts.', 'type' => 'Gym')
                )
            ),
            'lateral-deltoid' => array(
                'label' => 'Side Delts (Lateral Head)',
                'exercises' => array(
                    array('name' => 'Wall Lateral Raise', 'description' => 'Controlled home variation to isolate the side delts with light resistance.', 'type' => 'Home'),
                    array('name' => 'Dumbbell Lateral Raise', 'description' => 'Classic side delt exercise for wider shoulders.', 'type' => 'Gym'),
                    array('name' => 'Cable Lateral Raise', 'description' => 'Cable variation that keeps constant tension on the side delts.', 'type' => 'Gym')
                )
            ),
            'posterior-deltoid' => array(
                'label' => 'Rear Delts (Posterior Head)',
                'exercises' => array(
                    array('name' => 'Prone Rear Delt Raise', 'description' => 'Rear delt bodyweight or light-resistance movement done face down.', 'type' => 'Home'),
                    array('name' => 'Reverse Pec Deck', 'description' => 'Machine exercise that isolates the rear delts.', 'type' => 'Gym'),
                    array('name' => 'Bent-over Reverse Fly', 'description' => 'Free-weight rear delt exercise with a bent-over position.', 'type' => 'Gym')
                )
            )
        )
    ),
    'biceps' => array(
        'label' => 'Biceps',
        'subcategories' => array(
            'long-head' => array(
                'label' => 'Long Head',
                'exercises' => array(
                    array('name' => 'Close-grip Towel Curl', 'description' => 'Narrow-grip curl variation that shifts more tension to the long head.', 'type' => 'Home'),
                    array('name' => 'Incline Dumbbell Curl', 'description' => 'Curl done on an incline bench to stretch and emphasize the long head.', 'type' => 'Gym'),
                    array('name' => 'Close-grip Barbell Curl', 'description' => 'Barbell curl with a narrower grip for long-head bias.', 'type' => 'Gym')
                )
            ),
            'short-head' => array(
                'label' => 'Short Head',
                'exercises' => array(
                    array('name' => 'Wide-grip Curl with Bands', 'description' => 'Wider curl position that places more emphasis on the inner biceps.', 'type' => 'Home'),
                    array('name' => 'Wide-grip EZ-bar Curl', 'description' => 'Curl variation that biases the short head of the biceps.', 'type' => 'Gym'),
                    array('name' => 'Concentration Curl', 'description' => 'Strict curl variation for squeezing the short head.', 'type' => 'Gym')
                )
            ),
            'brachialis' => array(
                'label' => 'Brachialis',
                'exercises' => array(
                    array('name' => 'Reverse Backpack Curl', 'description' => 'Reverse-grip curling movement using a bag or light home resistance.', 'type' => 'Home'),
                    array('name' => 'Hammer Curl', 'description' => 'Neutral-grip curl that targets the brachialis and overall arm thickness.', 'type' => 'Gym'),
                    array('name' => 'Reverse Curl', 'description' => 'Overhand curl that strongly challenges the brachialis and forearms.', 'type' => 'Gym')
                )
            )
        )
    ),
    'triceps' => array(
        'label' => 'Triceps',
        'subcategories' => array(
            'long-head' => array(
                'label' => 'Long Head',
                'exercises' => array(
                    array('name' => 'Overhead Chair Extension', 'description' => 'Home tricep extension movement using light resistance overhead.', 'type' => 'Home'),
                    array('name' => 'Overhead Dumbbell Extension', 'description' => 'Overhead movement that stretches and trains the long head.', 'type' => 'Gym'),
                    array('name' => 'Skull Crushers', 'description' => 'Lying tricep extension that heavily loads the long head.', 'type' => 'Gym')
                )
            ),
            'lateral-head' => array(
                'label' => 'Lateral Head',
                'exercises' => array(
                    array('name' => 'Diamond Push-ups', 'description' => 'Close-hand push-up that places extra stress on the outer triceps.', 'type' => 'Home'),
                    array('name' => 'Tricep Pushdown', 'description' => 'Cable movement that strongly targets the lateral head.', 'type' => 'Gym'),
                    array('name' => 'Straight-bar Pushdown', 'description' => 'Pushdown variation that helps isolate the outer triceps.', 'type' => 'Gym')
                )
            ),
            'medial-head' => array(
                'label' => 'Medial Head',
                'exercises' => array(
                    array('name' => 'Close-grip Floor Press', 'description' => 'Pressing movement on the floor that keeps tension on the triceps.', 'type' => 'Home'),
                    array('name' => 'Reverse-grip Pushdown', 'description' => 'Cable pushdown variation that helps emphasize the medial head.', 'type' => 'Gym'),
                    array('name' => 'Close-grip Bench Press', 'description' => 'Compound pressing movement that builds all three tricep heads.', 'type' => 'Gym')
                )
            )
        )
    ),
    'forearms' => array(
        'label' => 'Forearms',
        'subcategories' => array(
            'forearm-flexors' => array(
                'label' => 'Forearm Flexors',
                'exercises' => array(
                    array('name' => 'Towel Squeeze Holds', 'description' => 'Grip drill that trains wrist flexors and crushing strength.', 'type' => 'Home'),
                    array('name' => 'Wrist Curl', 'description' => 'Isolation exercise for the forearm flexors.', 'type' => 'Gym'),
                    array('name' => 'Farmer Carry', 'description' => 'Loaded carry that challenges grip and forearm endurance.', 'type' => 'Gym')
                )
            ),
            'forearm-extensors' => array(
                'label' => 'Forearm Extensors',
                'exercises' => array(
                    array('name' => 'Rubber Band Finger Extensions', 'description' => 'Simple home movement that trains the forearm extensors.', 'type' => 'Home'),
                    array('name' => 'Reverse Wrist Curl', 'description' => 'Isolation lift for the top side of the forearm.', 'type' => 'Gym'),
                    array('name' => 'Behind-the-back Wrist Curl', 'description' => 'Wrist-focused movement that builds forearm endurance and size.', 'type' => 'Gym')
                )
            ),
            'brachioradialis' => array(
                'label' => 'Brachioradialis',
                'exercises' => array(
                    array('name' => 'Hammer Towel Curl', 'description' => 'Neutral-grip home curl that helps train the brachioradialis.', 'type' => 'Home'),
                    array('name' => 'Hammer Curl', 'description' => 'Classic neutral-grip curl for forearm and arm thickness.', 'type' => 'Gym'),
                    array('name' => 'Reverse EZ-bar Curl', 'description' => 'Reverse curl variation that strongly involves the brachioradialis.', 'type' => 'Gym')
                )
            )
        )
    ),
    'legs' => array(
        'label' => 'Legs',
        'subcategories' => array(
            'quads' => array(
                'label' => 'Quads',
                'exercises' => array(
                    array('name' => 'Bodyweight Squats', 'description' => 'Foundational lower-body movement that heavily trains the quads.', 'type' => 'Home'),
                    array('name' => 'Wall Sit', 'description' => 'Static quad-focused hold using bodyweight only.', 'type' => 'Home'),
                    array('name' => 'Leg Extension', 'description' => 'Machine exercise that isolates the quadriceps.', 'type' => 'Gym')
                )
            ),
            'hamstrings' => array(
                'label' => 'Hamstrings',
                'exercises' => array(
                    array('name' => 'Single-leg Hip Hinge', 'description' => 'Balance and hinge drill that challenges the hamstrings.', 'type' => 'Home'),
                    array('name' => 'Glute Bridge Walkout', 'description' => 'Bodyweight movement that increases hamstring tension.', 'type' => 'Home'),
                    array('name' => 'Lying Leg Curl', 'description' => 'Machine-based hamstring isolation exercise.', 'type' => 'Gym')
                )
            ),
            'glutes' => array(
                'label' => 'Glutes',
                'exercises' => array(
                    array('name' => 'Glute Bridge', 'description' => 'Simple home movement for glute activation and strength.', 'type' => 'Home'),
                    array('name' => 'Bulgarian Split Squat', 'description' => 'Single-leg lower-body exercise that heavily trains the glutes.', 'type' => 'Gym'),
                    array('name' => 'Hip Thrust', 'description' => 'Primary glute-building exercise using a bench and weight.', 'type' => 'Gym')
                )
            ),
            'calves' => array(
                'label' => 'Calves',
                'exercises' => array(
                    array('name' => 'Standing Calf Raises', 'description' => 'Bodyweight or loaded calf movement for the lower leg.', 'type' => 'Home'),
                    array('name' => 'Single-leg Calf Raise', 'description' => 'Harder calf variation using one leg at a time.', 'type' => 'Home'),
                    array('name' => 'Seated Calf Raise', 'description' => 'Machine or loaded calf exercise for focused lower-leg work.', 'type' => 'Gym')
                )
            )
        )
    ),
    'abs' => array(
        'label' => 'Abs',
        'subcategories' => array(
            'upper-abs' => array(
                'label' => 'Upper Abs',
                'exercises' => array(
                    array('name' => 'Crunches', 'description' => 'Classic abdominal exercise that targets the upper abs.', 'type' => 'Home'),
                    array('name' => 'Sit-ups', 'description' => 'Traditional core movement for upper ab development.', 'type' => 'Home'),
                    array('name' => 'Cable Crunch', 'description' => 'Weighted abdominal movement performed on a cable machine.', 'type' => 'Gym')
                )
            ),
            'lower-abs' => array(
                'label' => 'Lower Abs',
                'exercises' => array(
                    array('name' => 'Reverse Crunch', 'description' => 'Lower-ab exercise using a controlled hip lift.', 'type' => 'Home'),
                    array('name' => 'Leg Raises', 'description' => 'Lower-ab movement performed lying down or hanging.', 'type' => 'Home'),
                    array('name' => 'Hanging Knee Raise', 'description' => 'Gym-based abdominal exercise with strong lower-ab involvement.', 'type' => 'Gym')
                )
            ),
            'obliques' => array(
                'label' => 'Obliques',
                'exercises' => array(
                    array('name' => 'Side Plank', 'description' => 'Stability exercise that targets the obliques and side core.', 'type' => 'Home'),
                    array('name' => 'Russian Twist', 'description' => 'Rotational core movement for the obliques.', 'type' => 'Home'),
                    array('name' => 'Cable Woodchopper', 'description' => 'Rotational cable exercise for the obliques and core.', 'type' => 'Gym')
                )
            )
        )
    )
);

$selectedGroup = isset($_GET['group']) ? $_GET['group'] : '';
$selectedSubcategory = isset($_GET['subcategory']) ? $_GET['subcategory'] : '';

$groupData = '';
$subcategoryData = '';
$pageTitle = 'Choose a muscle group';
$pageDescription = 'Start by selecting the body area you want to train.';
$exerciseList = array();
$breadcrumbs = array(
    array('label' => 'Muscle Groups', 'url' => 'exercise_guide.php')
);

if ($selectedGroup !== '' && isset($exerciseGuide[$selectedGroup])) {
    $groupData = $exerciseGuide[$selectedGroup];
    $pageTitle = $groupData['label'];
    $pageDescription = 'Browse available exercise options for this muscle group.';
    $breadcrumbs[] = array(
        'label' => $groupData['label'],
        'url' => 'exercise_guide.php?group=' . urlencode($selectedGroup)
    );

    if (isset($groupData['subcategories'])) {
        $pageDescription = 'Choose a section inside ' . $groupData['label'] . ' to view exercises.';

        if ($selectedSubcategory !== '' && isset($groupData['subcategories'][$selectedSubcategory])) {
            $subcategoryData = $groupData['subcategories'][$selectedSubcategory];
            $exerciseList = $subcategoryData['exercises'];
            $pageTitle = $groupData['label'] . ' - ' . $subcategoryData['label'];
            $pageDescription = 'Exercises for ' . $subcategoryData['label'] . '.';
            $breadcrumbs[] = array(
                'label' => $subcategoryData['label'],
                'url' => 'exercise_guide.php?group=' . urlencode($selectedGroup) . '&subcategory=' . urlencode($selectedSubcategory)
            );
        }
    } else {
        $exerciseList = $groupData['exercises'];
        $pageTitle = $groupData['label'] . ' Exercises';
        $pageDescription = 'Exercises for ' . $groupData['label'] . ' training.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero-panel compact-hero">
    <div class="hero-copy">
        <span class="eyebrow">Exercise Guide</span>
        <h2><?php echo htmlspecialchars($pageTitle); ?></h2>
        <p><?php echo htmlspecialchars($pageDescription); ?></p>
    </div>
    <div class="quick-links hero-actions">
        <a class="btn btn-secondary" href="dashboard.php">Back to Dashboard</a>
    </div>
</section>

<section class="card feature-card">
    <div class="guide-breadcrumbs">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
            <?php if ($index > 0): ?>
                <span class="breadcrumb-separator">/</span>
            <?php endif; ?>
            <a href="<?php echo htmlspecialchars($crumb['url']); ?>"><?php echo htmlspecialchars($crumb['label']); ?></a>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($selectedGroup === '' || !isset($exerciseGuide[$selectedGroup])): ?>
    <section class="goal-grid">
        <?php foreach ($exerciseGuide as $groupKey => $group): ?>
            <article class="card goal-card guide-card">
                <span class="goal-date">Muscle Group</span>
                <h3><?php echo htmlspecialchars($group['label']); ?></h3>
                <p class="goal-status">View exercises and training options for <?php echo htmlspecialchars($group['label']); ?>.</p>
                <a class="btn guide-btn" href="exercise_guide.php?group=<?php echo urlencode($groupKey); ?>">Open</a>
            </article>
        <?php endforeach; ?>
    </section>
<?php elseif ($groupData !== '' && isset($groupData['subcategories']) && $selectedSubcategory === ''): ?>
    <section class="goal-grid">
        <?php foreach ($groupData['subcategories'] as $subcategoryKey => $subcategory): ?>
            <article class="card goal-card guide-card">
                <span class="goal-date">Subcategory</span>
                <h3><?php echo htmlspecialchars($subcategory['label']); ?></h3>
                <p class="goal-status">Open exercise options for <?php echo htmlspecialchars($subcategory['label']); ?>.</p>
                <a class="btn guide-btn" href="exercise_guide.php?group=<?php echo urlencode($selectedGroup); ?>&subcategory=<?php echo urlencode($subcategoryKey); ?>">View Exercises</a>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="goal-grid">
        <?php foreach ($exerciseList as $exercise): ?>
            <article class="card goal-card guide-card exercise-card">
                <span class="goal-date"><?php echo htmlspecialchars($exercise['type']); ?></span>
                <h3><?php echo htmlspecialchars($exercise['name']); ?></h3>
                <p class="exercise-description"><?php echo htmlspecialchars($exercise['description']); ?></p>
                <p class="goal-status"><strong>Type:</strong> <?php echo htmlspecialchars($exercise['type']); ?></p>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
