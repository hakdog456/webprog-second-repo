<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin_page();

$conn = db_mysqli();

// ----- aggregates -----
$stats = [];

// Users
$stats['totalUsers'] = (int) $conn->query('SELECT COUNT(*) c FROM users')->fetch_assoc()['c'];
$stats['totalAdmins'] = (int) $conn->query("SELECT COUNT(*) c FROM users WHERE privilege = 'admin'")->fetch_assoc()['c'];

// Pets
$stats['totalPets'] = (int) $conn->query('SELECT COUNT(*) c FROM pets')->fetch_assoc()['c'];
$stats['availablePets'] = (int) $conn->query('SELECT COUNT(*) c FROM pets WHERE adoptedById IS NULL')->fetch_assoc()['c'];
$stats['adoptedPets'] = (int) $conn->query('SELECT COUNT(*) c FROM pets WHERE adoptedById IS NOT NULL')->fetch_assoc()['c'];

// Transactions by status
$statusCounts = [];
$res = $conn->query('SELECT status, COUNT(*) c FROM transactions GROUP BY status ORDER BY c DESC');
while ($row = $res->fetch_assoc()) {
    $statusCounts[$row['status']] = (int) $row['c'];
}
$stats['statusCounts'] = $statusCounts;
$stats['totalTransactions'] = array_sum($statusCounts);

// Pets by type
$typeCounts = [];
$res = $conn->query('SELECT type, COUNT(*) c FROM pets GROUP BY type ORDER BY c DESC');
while ($row = $res->fetch_assoc()) {
    $typeCounts[$row['type']] = (int) $row['c'];
}
$stats['typeCounts'] = $typeCounts;

// Payment totals live in the evaluation JSON under "payment"
$collected = 0.0;
$paidCount = 0;
$pendingPayments = 0;
$paidStates = ['Paid', 'Paid-Approved', 'Adopted-Final'];
$res = $conn->query("SELECT status, userPayment, evaluation FROM transactions");
while ($row = $res->fetch_assoc()) {
    // userPayment alone is only the price snapshot taken at application
    // time — it never marks a transaction as paid by itself.
    $evaluation = json_decode($row['evaluation'] ?? '', true) ?? [];
    $payment = is_array($evaluation['payment'] ?? null) ? $evaluation['payment'] : [];
    $rawTotal = $payment['total'] ?? null;
    $amount = null;
    if ($rawTotal !== null && $rawTotal !== '') {
        $amount = (float) preg_replace('/[^0-9.]/', '', (string) $rawTotal);
    }
    $isPaid = (($payment['status'] ?? '') === 'Paid') || ($payment === [] && in_array($row['status'], $paidStates, true));
    if ($isPaid) {
        if ($amount === null && (float) $row['userPayment'] > 0) {
            $amount = (float) $row['userPayment'];
        }
        $collected += (float) $amount;
        $paidCount++;
    } else {
        $pendingPayments++;
    }
}
$stats['collected'] = $collected;
$stats['paidCount'] = $paidCount;
$stats['pendingPayments'] = $pendingPayments;

// This month activity
$stats['appsThisMonth'] = (int) $conn->query('SELECT COUNT(*) c FROM transactions WHERE dateTimeCreated >= DATE_FORMAT(NOW(), "%Y-%m-01")')->fetch_assoc()['c'];
$stats['finalThisMonth'] = (int) $conn->query("SELECT COUNT(*) c FROM transactions WHERE status = 'Adopted-Final' AND dateTimeCreated >= DATE_FORMAT(NOW(), '%Y-%m-01')")->fetch_assoc()['c'];

$conn->close();

// Adaptive max for the bar scales
$maxStatus = $statusCounts ? max($statusCounts) : 1;
$maxType = $typeCounts ? max($typeCounts) : 1;

$peso = fn($n) => '₱' . number_format((float) $n, 2);

$statusClass = [
    'Application Placed'   => 'status-placed',
    'Application Approved' => 'status-approved',
    'Ready for Adoption'   => 'status-ready',
    'Adopted-Final'        => 'status-adopted',
    'Application Rejected' => 'status-rejected',
    'Cancelled'            => 'status-rejected',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark - Reports</title>
    <link rel="stylesheet" href="../assets/css/global-application-styles.css">
    <link rel="stylesheet" href="../assets/css/globalFooterNav.css">
    <script defer src="../assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/global.js'); ?>"></script>
    <script defer src="../assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/adminNavRedirect.js'); ?>"></script>

    <style>
        body {
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 0;
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
            position: relative;
            padding: clamp(12px, 3.2vw, 40px) clamp(10px, 2.5vw, 40px);
            box-sizing: border-box;
        }

        .page-title {
            text-align: center;
            font-size: 36px;
            margin-bottom: 24px;
            margin-top: 35px;
            color: #6b4423;
            font-weight: bold;
            font-family: 'Slackey';
            letter-spacing: 0.3px;
        }

        .admin-links {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .admin-links a {
            padding: 9px 20px;
            border-radius: 14px;
            border: 1px solid rgba(61, 47, 31, 0.4);
            background: rgba(238, 232, 213, 0.7);
            color: #3d2f1f;
            font-weight: 600;
            text-decoration: none;
            transition: all 150ms ease;
        }

        .admin-links a:hover,
        .admin-links a.active {
            background: rgba(107, 68, 35, 0.15);
            border-color: rgba(107, 68, 35, 0.6);
        }

        .report-actions {
            display: flex;
            justify-content: center;
            margin-bottom: 22px;
        }

        .logout-btn {
            padding: 10px 20px;
            border-radius: 14px;
            border: 1px solid rgba(198, 40, 40, 0.4);
            background: rgba(198, 40, 40, 0.1);
            color: #c62828;
            font-weight: 600;
            cursor: pointer;
            transition: all 150ms ease;
        }

        .logout-btn:hover {
            background: rgba(198, 40, 40, 0.2);
            border-color: rgba(198, 40, 40, 0.6);
        }

        .reports-container {
            position: relative;
            overflow: hidden;
            background: transparent;
            border-radius: 50px;
            border: 1px solid rgba(0, 0, 0, 0.354);
            padding: clamp(16px, 3.5vw, 35px) clamp(12px, 3vw, 50px);
            width: min(1400px, 100%);
            margin: 0 auto;
            max-width: 1400px;
            box-sizing: border-box;
        }

        .reports-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        .reports-wrapper {
            position: relative;
            z-index: 1;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: rgba(238, 232, 213, 0.65);
            border: 1px solid rgba(61, 47, 31, 0.25);
            border-radius: 20px;
            padding: 18px 16px;
            text-align: center;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #6b4423;
            font-family: 'Slackey';
        }

        .stat-card .stat-label {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #3d2f1f;
        }

        .stat-card.highlight {
            background: rgba(107, 68, 35, 0.12);
            border-color: rgba(107, 68, 35, 0.5);
        }

        .report-section {
            margin-bottom: 28px;
        }

        .report-section h2 {
            margin: 0 0 14px;
            font-size: 20px;
            color: #6b4423;
            font-family: 'Slackey';
        }

        .bar-row {
            display: grid;
            grid-template-columns: 170px 1fr 46px;
            align-items: center;
            gap: 12px;
            margin-bottom: 9px;
        }

        .bar-label {
            font-weight: 600;
            font-size: 14px;
            color: #3d2f1f;
            text-align: right;
        }

        .bar-track {
            height: 20px;
            background: rgba(61, 47, 31, 0.12);
            border-radius: 12px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 12px;
            background: rgba(107, 68, 35, 0.55);
            min-width: 4px;
            transition: width 300ms ease;
        }

        .bar-fill.c-approved { background: rgba(52, 168, 83, 0.55); }
        .bar-fill.c-ready    { background: rgba(251, 188, 5, 0.6); }
        .bar-fill.c-adopted  { background: rgba(156, 39, 176, 0.5); }
        .bar-fill.c-rejected { background: rgba(234, 67, 53, 0.5); }

        .bar-count {
            font-weight: 700;
            font-size: 14px;
            color: #3d2f1f;
        }

        .empty-note {
            font-style: italic;
            color: rgba(61, 47, 31, 0.7);
            padding: 8px 0;
        }

        @media (max-width: 1024px) {
            .reports-container {
                padding: 24px 18px;
                width: calc(100% - 36px);
            }

            .bar-row {
                grid-template-columns: 130px 1fr 40px;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
                margin-bottom: 20px;
            }

            .reports-container {
                padding: 18px 12px;
                width: calc(100% - 24px);
                border-radius: 30px;
            }

            .bar-row {
                grid-template-columns: 100px 1fr 34px;
                gap: 8px;
            }

            .bar-label {
                font-size: 12px;
            }
        }

        @media (max-width: 560px) {
            .page-title {
                font-size: 22px;
                margin-bottom: 16px;
            }

            .reports-container {
                padding: 16px 10px;
                width: calc(100% - 20px);
                border-radius: 20px;
            }

            .bar-label {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <?php $showUserProfileLink = false; $navBase = '../'; include __DIR__ . '/../../includes/partials/nav.php'; ?>


    <div class="container">
        <h1 class="page-title">Reports</h1>

        <div class="admin-links">
            <a href="data-overview.php">Transactions</a>
            <a href="admin-payments.php">Payments</a>
            <a href="admin-users.php">Users</a>
            <a href="admin-reports.php" class="active">Reports</a>
        </div>

        <div class="report-actions">
            <button class="logout-btn" onclick="window.location.href='../logout.php'; localStorage.removeItem('username'); localStorage.removeItem('jurassicBark_user');">Logout</button>
        </div>

        <div class="reports-container">
            <div class="reports-wrapper">
                <div class="stat-grid">
                    <div class="stat-card highlight">
                        <div class="stat-value"><?php echo htmlspecialchars($peso($stats['collected'])); ?></div>
                        <div class="stat-label">Total Collected</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['totalUsers']; ?></div>
                        <div class="stat-label">Registered Users</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['totalPets']; ?></div>
                        <div class="stat-label">Pets Listed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['availablePets']; ?></div>
                        <div class="stat-label">Available Pets</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['adoptedPets']; ?></div>
                        <div class="stat-label">Pets Adopted</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['totalTransactions']; ?></div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['appsThisMonth']; ?></div>
                        <div class="stat-label">Applications This Month</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo (int) $stats['finalThisMonth']; ?></div>
                        <div class="stat-label">Finalized This Month</div>
                    </div>
                </div>

                <div class="report-section">
                    <h2>Applications by Status</h2>
                    <?php if (!$statusCounts): ?>
                        <div class="empty-note">No applications yet.</div>
                    <?php else: foreach ($statusCounts as $status => $count):
                        $cls = $statusClass[$status] ?? '';
                        $pct = round(($count / $maxStatus) * 100); ?>
                        <div class="bar-row">
                            <div class="bar-label"><?php echo htmlspecialchars($status); ?></div>
                            <div class="bar-track"><div class="bar-fill <?php echo $cls; ?>" style="width: <?php echo $pct; ?>%;"></div></div>
                            <div class="bar-count"><?php echo (int) $count; ?></div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>

                <div class="report-section">
                    <h2>Pets by Type</h2>
                    <?php if (!$typeCounts): ?>
                        <div class="empty-note">No pets listed yet.</div>
                    <?php else: foreach ($typeCounts as $type => $count):
                        $pct = round(($count / $maxType) * 100); ?>
                        <div class="bar-row">
                            <div class="bar-label"><?php echo htmlspecialchars($type ?: 'Unknown'); ?></div>
                            <div class="bar-track"><div class="bar-fill" style="width: <?php echo $pct; ?>%;"></div></div>
                            <div class="bar-count"><?php echo (int) $count; ?></div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>

                <div class="report-section">
                    <h2>Payments</h2>
                    <div class="bar-row">
                        <div class="bar-label">Paid</div>
                        <div class="bar-track"><div class="bar-fill c-approved" style="width: <?php echo $stats['totalTransactions'] ? round(($stats['paidCount'] / max(1, $stats['totalTransactions'])) * 100) : 0; ?>%;"></div></div>
                        <div class="bar-count"><?php echo (int) $stats['paidCount']; ?></div>
                    </div>
                    <div class="bar-row">
                        <div class="bar-label">Pending</div>
                        <div class="bar-track"><div class="bar-fill c-ready" style="width: <?php echo $stats['totalTransactions'] ? round(($stats['pendingPayments'] / max(1, $stats['totalTransactions'])) * 100) : 0; ?>%;"></div></div>
                        <div class="bar-count"><?php echo (int) $stats['pendingPayments']; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>
</body>

</html>
