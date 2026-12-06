<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_admin_page(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark - Payments</title>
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

        .filter-row {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin: 0 0 14px;
            color: #3d2f1f;
            font-weight: 600;
        }

        .filter-row select {
            padding: 10px 14px;
            border-radius: 14px;
            border: 1px solid rgba(61, 47, 31, 0.3);
            background: rgba(238, 232, 213, 0.6);
            color: #3d2f1f;
            font-weight: 600;
            cursor: pointer;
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

        .filter-controls {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .filter-controls input[type="search"] {
            padding: 10px 14px;
            border-radius: 14px;
            border: 1px solid rgba(61, 47, 31, 0.3);
            background: rgba(238, 232, 213, 0.6);
            color: #3d2f1f;
            font-weight: 600;
            font-family: inherit;
            min-width: 200px;
        }

        .pager {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 18px 0 4px;
            font-weight: 600;
            color: #3d2f1f;
        }

        .pager button {
            padding: 8px 18px;
            border-radius: 14px;
            border: 1px solid rgba(61, 47, 31, 0.4);
            background: rgba(238, 232, 213, 0.7);
            color: #3d2f1f;
            font-weight: 600;
            cursor: pointer;
        }

        .pager button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .payments-container {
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

        .payments-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        .payments-wrapper {
            position: relative;
            z-index: 1;
        }

        .payments-table {
            width: 100%;
            border-collapse: collapse;
            font-family: inherit;
        }

        .payments-table thead {
            background-color: rgba(107, 68, 35, 0.1);
        }

        .payments-table th {
            padding: 16px 12px;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            color: #3d2f1f;
            border-bottom: 2px solid #3d2f1f;
            letter-spacing: 0.5px;
        }

        .payments-table td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(61, 47, 31, 0.2);
            font-size: 14px;
            color: #3d2f1f;
        }

        .payments-table tbody tr {
            transition: background-color 150ms ease;
        }

        .payments-table tbody tr:hover {
            background-color: rgba(238, 232, 213, 0.3);
        }

        .payments-table tbody tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            min-width: 110px;
        }

        .status-placed {
            background-color: rgba(66, 133, 244, 0.15);
            color: #2d5aa0;
            border: 1px solid rgba(66, 133, 244, 0.3);
        }

        .status-approved {
            background-color: rgba(52, 168, 83, 0.15);
            color: #2d7a3d;
            border: 1px solid rgba(52, 168, 83, 0.3);
        }

        .status-ready {
            background-color: rgba(251, 188, 5, 0.15);
            color: #9d6d00;
            border: 1px solid rgba(251, 188, 5, 0.3);
        }

        .status-adopted {
            background-color: rgba(156, 39, 176, 0.15);
            color: #6a1b9a;
            border: 1px solid rgba(156, 39, 176, 0.3);
        }

        .status-rejected {
            background-color: rgba(234, 67, 53, 0.15);
            color: #a52714;
            border: 1px solid rgba(234, 67, 53, 0.3);
        }

        .pay-paid {
            background-color: rgba(52, 168, 83, 0.15);
            color: #2d7a3d;
            border: 1px solid rgba(52, 168, 83, 0.3);
        }

        .pay-pending {
            background-color: rgba(251, 188, 5, 0.15);
            color: #9d6d00;
            border: 1px solid rgba(251, 188, 5, 0.3);
        }

        .payments-summary {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 18px;
            font-weight: 700;
            color: #3d2f1f;
            font-size: 15px;
        }

        @media (max-width: 1024px) {
            .payments-container {
                padding: 24px 18px;
                width: calc(100% - 36px);
            }

            .payments-table th,
            .payments-table td {
                padding: 12px 8px;
                font-size: 13px;
            }

            .payments-table th {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
                margin-bottom: 20px;
            }

            .payments-container {
                padding: 18px 12px;
                width: calc(100% - 24px);
                border-radius: 30px;
            }

            .payments-table th,
            .payments-table td {
                padding: 10px 6px;
                font-size: 12px;
            }

            .payments-table th {
                font-size: 12px;
            }

            .status-badge {
                padding: 5px 10px;
                font-size: 11px;
                min-width: 90px;
            }

            .filter-row {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-controls {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 560px) {
            .page-title {
                font-size: 22px;
                margin-bottom: 16px;
            }

            .payments-container {
                padding: 16px 10px;
                width: calc(100% - 20px);
                border-radius: 20px;
            }

            .payments-table th,
            .payments-table td {
                padding: 8px 4px;
            }

            .payments-table th {
                font-size: 11px;
            }
        }

        .loading-message {
            text-align: center;
            padding: 40px;
            font-size: 18px;
            color: #3d2f1f;
            font-style: italic;
        }

        .error-message {
            text-align: center;
            padding: 40px;
            font-size: 16px;
            color: #c62828;
            background-color: rgba(198, 40, 40, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(198, 40, 40, 0.2);
        }
    </style>
</head>

<body>
    <?php $showUserProfileLink = false; $navBase = '../'; include __DIR__ . '/../../includes/partials/nav.php'; ?>


    <div class="container">
        <h1 class="page-title">Payments</h1>

        <div class="admin-links">
            <a href="data-overview.php">Transactions</a>
            <a href="admin-payments.php" class="active">Payments</a>
            <a href="admin-users.php">Users</a>
            <a href="admin-reports.php">Reports</a>
        </div>

        <div class="filter-row">
            <button class="logout-btn" onclick="handleLogout()">Logout</button>
            <div class="filter-controls">
                <label for="payFilter">Show:</label>
                <select id="payFilter">
                    <option value="all">All</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                </select>
                <input type="search" id="paySearch" placeholder="Search..." aria-label="Search payments">
            </div>
        </div>

        <div class="payments-container">
            <div class="payments-wrapper" id="paymentsContent">
                <div class="loading-message">Loading payments...</div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>


    <script>
        const PER_PAGE = 10;
        const state = { filter: 'all', query: '', page: 1 };

        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const peso = (n) => `₱${Number(n).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        const getTxClass = (status) => {
            switch (status?.trim()) {
                case 'Application Placed': return 'status-placed';
                case 'Application Approved': return 'status-approved';
                case 'Ready for Adoption': return 'status-ready';
                case 'Adopted-Final': return 'status-adopted';
                case 'Application Rejected':
                case 'Cancelled': return 'status-rejected';
                default: return 'status-placed';
            }
        };

        const render = () => {
            const contentDiv = document.getElementById('paymentsContent');
            let rows = window.__paymentsCache || [];

            const query = state.query.trim().toLowerCase();
            if (query) {
                rows = rows.filter(r => ['transactionId', 'petName', 'userName', 'username', 'method', 'reference', 'txStatus']
                    .map(f => String(r[f] ?? '').toLowerCase()).join(' ').includes(query));
            }
            if (state.filter === 'paid') rows = rows.filter(r => r.payStatus === 'Paid');
            if (state.filter === 'pending') rows = rows.filter(r => r.payStatus !== 'Paid');

            const paidRows = (window.__paymentsCache || []).filter(r => r.payStatus === 'Paid');
            const totalPaid = paidRows.reduce((sum, r) => sum + (Number(r.amount) || 0), 0);

            const pageCount = Math.max(1, Math.ceil(rows.length / PER_PAGE));
            if (state.page > pageCount) state.page = pageCount;
            const slice = rows.slice((state.page - 1) * PER_PAGE, state.page * PER_PAGE);

            const summary = `
                <div class="payments-summary">
                    <span>Total collected: ${peso(totalPaid)}</span>
                    <span>Paid: ${paidRows.length}</span>
                    <span>Pending: ${(window.__paymentsCache || []).length - paidRows.length}</span>
                </div>`;

            if (!rows.length) {
                contentDiv.innerHTML = summary + '<div class="loading-message">No payments found.</div>';
                return;
            }

            let tableHTML = `
                <table class="payments-table">
                    <thead>
                        <tr>
                            <th>TX ID</th>
                            <th>Pet</th>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Paid On</th>
                            <th>Payment</th>
                            <th>Transaction</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            slice.forEach(p => {
                const amount = p.amount !== null && p.amount !== undefined ? peso(p.amount) : '—';
                const paidOn = p.paidDate ? esc(p.paidDate) : '—';
                tableHTML += `
                    <tr>
                        <td><strong>${p.transactionId}</strong></td>
                        <td>${esc(p.petName || 'N/A')}</td>
                        <td>${esc(p.userName || p.username || 'N/A')}</td>
                        <td>${amount}</td>
                        <td>${esc(p.method || '—')}</td>
                        <td>${esc(p.reference || '—')}</td>
                        <td>${paidOn}</td>
                        <td><span class="status-badge ${p.payStatus === 'Paid' ? 'pay-paid' : 'pay-pending'}">${esc(p.payStatus)}</span></td>
                        <td><span class="status-badge ${getTxClass(p.txStatus)}">${esc(p.txStatus || 'N/A')}</span></td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
            `;

            let pagerHTML = '';
            if (rows.length > PER_PAGE) {
                pagerHTML = `
                    <div class="pager">
                        <button id="prevPage" ${state.page <= 1 ? 'disabled' : ''}>Prev</button>
                        <span>Page ${state.page} of ${pageCount} (${rows.length} rows)</span>
                        <button id="nextPage" ${state.page >= pageCount ? 'disabled' : ''}>Next</button>
                    </div>
                `;
            }

            contentDiv.innerHTML = summary + tableHTML + pagerHTML;
            const prev = document.getElementById('prevPage');
            const next = document.getElementById('nextPage');
            if (prev) prev.addEventListener('click', () => { state.page--; render(); });
            if (next) next.addEventListener('click', () => { state.page++; render(); });
        };

        const loadPayments = async () => {
            try {
                const response = await fetch('../get-all-payments.php');
                const data = await response.json();
                if (!data.success || !data.payments) {
                    throw new Error(data.message || 'No payments found');
                }
                window.__paymentsCache = data.payments;
                render();
            } catch (err) {
                console.error('Error loading payments:', err);
                document.getElementById('paymentsContent').innerHTML =
                    '<div class="error-message">Failed to load payments. Please try again later.</div>';
            }
        };

        document.getElementById('payFilter').addEventListener('change', (e) => {
            state.filter = e.target.value;
            state.page = 1;
            render();
        });

        let searchTimer = null;
        document.getElementById('paySearch').addEventListener('input', (e) => {
            state.query = e.target.value;
            state.page = 1;
            clearTimeout(searchTimer);
            searchTimer = setTimeout(render, 200);
        });

        const handleLogout = () => {
            localStorage.removeItem('username');
            localStorage.removeItem('jurassicBark_user');
            window.location.href = '../logout.php';
        };

        loadPayments();
    </script>
</body>

</html>
