<?php
// ============================================
// Jurassic Bark - Adoption status tracker
//
// Server-driven: reads the logged-in user's transactions straight from the
// database (no localStorage routing). A signed-out visitor is sent to login.
// ============================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login_page();

$conn = db_mysqli();
$userId = current_user_id();

$applications = [];
$stmt = $conn->prepare(
    'SELECT t.transactionId, t.status, t.dateTimeCreated, t.meetGreetDateTime,
            p.petId, p.name, p.breed, p.age, p.imageDirectory
       FROM transactions t
       JOIN pets p ON p.petId = t.petId
      WHERE t.userId = ?
      ORDER BY t.dateTimeCreated DESC'
);
if ($stmt) {
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row;
    }
    $stmt->close();
}
$conn->close();

// The pipeline, in the order an application advances.
$stages = [
    'Application Placed',
    'Application Approved',
    'Meet and Greet Scheduled',
    'Ready for Adoption',
    'Paid',
    'Paid - Approved',
    'Adopted-Final',
];

function stage_index(?string $status): int
{
    global $stages;
    $status = strtolower(trim((string) $status));
    foreach ($stages as $i => $s) {
        if (strtolower($s) === $status) {
            return $i;
        }
    }
    return 0; // unknown status: treat as the first stage
}

function escape(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | My Applications</title>
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <style>
        body {
            font-family: 'Chakra Petch', sans-serif;
            background: #fdfaf3;
            min-height: 100vh;
        }

        .trackerWrap {
            width: min(1100px, 90%);
            margin: 2rem auto 4rem;
        }

        .trackerWrap h1 {
            color: #223125;
            margin: 0 0 .35rem;
        }

        .trackerWrap .intro {
            color: #4c5a51;
            margin: 0 0 2rem;
        }

        .appCard {
            background: #fff;
            border: 1px solid #223125;
            border-radius: 25px;
            padding: 1.4rem 1.6rem;
            margin-bottom: 1.6rem;
        }

        .appHeader {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .appHeader img {
            width: 86px;
            height: 86px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #444E27;
            background: #fff;
        }

        .appHeader .appInfo h2 {
            margin: 0;
            color: #223125;
            font-size: 1.25rem;
        }

        .appHeader .appInfo p {
            margin: .15rem 0 0;
            color: #4c5a51;
            font-size: .95rem;
        }

        .statusBadge {
            margin-left: auto;
            background: #444E27;
            color: #fff;
            border-radius: 100px;
            padding: .4rem 1rem;
            font-size: .85rem;
            white-space: nowrap;
        }

        .steps {
            list-style: none;
            display: flex;
            margin: 1.6rem 0 0;
            padding: 0;
            counter-reset: step;
        }

        .steps li {
            flex: 1;
            position: relative;
            text-align: center;
            font-size: .72rem;
            color: #7c8a80;
            padding-top: 34px;
        }

        /* connector line */
        .steps li:not(:first-child)::before {
            content: '';
            position: absolute;
            top: 13px;
            left: -50%;
            width: 100%;
            height: 2px;
            background: #d7ddd4;
        }

        .steps li::after {
            content: counter(step);
            counter-increment: step;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 26px;
            height: 26px;
            line-height: 24px;
            border-radius: 50%;
            border: 2px solid #d7ddd4;
            background: #fff;
            color: #7c8a80;
            font-weight: 600;
        }

        .steps li.done {
            color: #223125;
        }

        .steps li.done::before,
        .steps li.current::before {
            background: #444E27;
        }

        .steps li.done::after {
            border-color: #444E27;
            background: #444E27;
            color: #fff;
        }

        .steps li.current {
            color: #223125;
            font-weight: 600;
        }

        .steps li.current::after {
            border-color: #444E27;
            color: #444E27;
            box-shadow: 0 0 0 4px rgba(68, 78, 39, .18);
        }

        .trackerMeta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem 2.5rem;
            margin-top: 1.4rem;
            color: #4c5a51;
            font-size: .9rem;
        }

        .trackerMeta strong {
            color: #223125;
        }

        .emptyState {
            text-align: center;
            color: #4c5a51;
            background: #fff;
            border: 1px dashed #444E27;
            border-radius: 25px;
            padding: 3rem 2rem;
        }

        @media (max-width: 700px) {
            .steps li {
                font-size: .6rem;
            }

            .statusBadge {
                margin-left: 0;
            }

            .appHeader {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/partials/nav.php'; ?>

    <div class="trackerWrap" id="mainContent">
        <h1>My Applications</h1>
        <p class="intro">Track where each adoption application stands. This is loaded from your account, so it is always up to date.</p>

        <?php if (!$applications): ?>
            <div class="emptyState">
                <p>You have no adoption applications yet.</p>
                <p><a href="ourAnimals.php">Browse our animals</a> to start one.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($applications as $app):
            $idx = stage_index($app['status']);
        ?>
            <div class="appCard">
                <div class="appHeader">
                    <img src="<?= escape($app['imageDirectory']) ?>" alt="<?= escape($app['name']) ?>" width="86" height="86" loading="lazy">
                    <div class="appInfo">
                        <h2><?= escape($app['name']) ?></h2>
                        <p><?= escape($app['breed']) ?>, <?= escape((string) $app['age']) ?> yr<?= ((int) $app['age']) === 1 ? '' : 's' ?> old</p>
                    </div>
                    <span class="statusBadge"><?= escape($app['status'] ?: 'Application Placed') ?></span>
                </div>

                <ol class="steps">
                    <?php foreach ($stages as $i => $stage): ?>
                        <li class="<?= $i < $idx ? 'done' : ($i === $idx ? 'current' : '') ?>"><?= escape($stage) ?></li>
                    <?php endforeach; ?>
                </ol>

                <div class="trackerMeta">
                    <span>Applied: <strong><?= escape(date('M j, Y g:i A', strtotime($app['dateTimeCreated']))) ?></strong></span>
                    <?php if (!empty($app['meetGreetDateTime'])): ?>
                        <span>Meet &amp; greet: <strong><?= escape(date('M j, Y g:i A', strtotime($app['meetGreetDateTime']))) ?></strong></span>
                    <?php endif; ?>
                    <span>Reference #: <strong><?= escape((string) $app['transactionId']) ?></strong></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php include __DIR__ . '/../includes/partials/footer.php'; ?>
</body>
</html>
