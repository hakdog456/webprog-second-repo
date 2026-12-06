<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_admin_page(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark - User Management</title>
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

        .users-container {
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

        .users-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        .users-wrapper {
            position: relative;
            z-index: 1;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            font-family: inherit;
        }

        .users-table thead {
            background-color: rgba(107, 68, 35, 0.1);
        }

        .users-table th {
            padding: 16px 12px;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            color: #3d2f1f;
            border-bottom: 2px solid #3d2f1f;
            letter-spacing: 0.5px;
        }

        .users-table td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(61, 47, 31, 0.2);
            font-size: 14px;
            color: #3d2f1f;
        }

        .users-table tbody tr {
            transition: background-color 150ms ease;
        }

        .users-table tbody tr:hover {
            background-color: rgba(238, 232, 213, 0.3);
        }

        .users-table tbody tr:last-child td {
            border-bottom: none;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }

        .role-admin {
            background-color: rgba(156, 39, 176, 0.15);
            color: #6a1b9a;
            border: 1px solid rgba(156, 39, 176, 0.3);
        }

        .role-user {
            background-color: rgba(66, 133, 244, 0.15);
            color: #2d5aa0;
            border: 1px solid rgba(66, 133, 244, 0.3);
        }

        .row-actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 7px 16px;
            border-radius: 12px;
            border: 1px solid rgba(61, 47, 31, 0.4);
            background: rgba(238, 232, 213, 0.7);
            color: #3d2f1f;
            font-weight: 600;
            cursor: pointer;
            transition: all 150ms ease;
        }

        .action-btn:hover {
            background: rgba(107, 68, 35, 0.15);
            border-color: rgba(107, 68, 35, 0.6);
        }

        .action-btn.danger {
            border-color: rgba(198, 40, 40, 0.4);
            background: rgba(198, 40, 40, 0.1);
            color: #c62828;
        }

        .action-btn.danger:hover {
            background: rgba(198, 40, 40, 0.2);
            border-color: rgba(198, 40, 40, 0.6);
        }

        .action-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 16px;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: #efe9dd;
            border-radius: 24px;
            border: 1px solid rgba(0, 0, 0, 0.25);
            padding: 28px 30px;
            width: min(440px, 100%);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
        }

        .modal h2 {
            margin: 0 0 18px;
            color: #6b4423;
            font-family: 'Slackey';
            font-size: 24px;
        }

        .modal label {
            display: block;
            font-weight: 600;
            color: #3d2f1f;
            margin: 12px 0 6px;
            font-size: 14px;
        }

        .modal input,
        .modal select {
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid rgba(61, 47, 31, 0.3);
            background: rgba(255, 253, 245, 0.8);
            color: #3d2f1f;
            font-weight: 600;
            font-family: inherit;
            box-sizing: border-box;
        }

        .modal .modal-hint {
            font-size: 12px;
            color: rgba(61, 47, 31, 0.7);
            margin-top: 4px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .modal-message {
            margin-top: 12px;
            font-weight: 600;
            font-size: 14px;
            color: #c62828;
            display: none;
        }

        @media (max-width: 1024px) {
            .users-container {
                padding: 24px 18px;
                width: calc(100% - 36px);
            }

            .users-table th,
            .users-table td {
                padding: 12px 8px;
                font-size: 13px;
            }

            .users-table th {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
                margin-bottom: 20px;
            }

            .users-container {
                padding: 18px 12px;
                width: calc(100% - 24px);
                border-radius: 30px;
            }

            .users-table th,
            .users-table td {
                padding: 10px 6px;
                font-size: 12px;
            }

            .users-table th {
                font-size: 12px;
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

            .users-container {
                padding: 16px 10px;
                width: calc(100% - 20px);
                border-radius: 20px;
            }

            .users-table th,
            .users-table td {
                padding: 8px 4px;
            }

            .users-table th {
                font-size: 11px;
            }

            .action-btn {
                padding: 6px 10px;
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
        <h1 class="page-title">User Management</h1>

        <div class="admin-links">
            <a href="data-overview.php">Transactions</a>
            <a href="admin-payments.php">Payments</a>
            <a href="admin-users.php" class="active">Users</a>
            <a href="admin-reports.php">Reports</a>
        </div>

        <div class="filter-row">
            <button class="logout-btn" onclick="handleLogout()">Logout</button>
            <div class="filter-controls">
                <input type="search" id="userSearch" placeholder="Search..." aria-label="Search users">
            </div>
        </div>

        <div class="users-container">
            <div class="users-wrapper" id="usersContent">
                <div class="loading-message">Loading users...</div>
            </div>
        </div>
    </div>

    <!-- Edit user modal -->
    <div class="modal-overlay" id="editOverlay">
        <div class="modal" role="dialog" aria-labelledby="editTitle">
            <h2 id="editTitle">Edit User</h2>
            <form id="editForm">
                <label for="editName">Name</label>
                <input type="text" id="editName" maxlength="50" required>

                <label for="editUsername">Username</label>
                <input type="text" id="editUsername" maxlength="50" required>

                <label for="editEmail">Email</label>
                <input type="email" id="editEmail" maxlength="100">

                <label for="editPrivilege">Privilege</label>
                <select id="editPrivilege">
                    <option value="user">user</option>
                    <option value="admin">admin</option>
                </select>

                <label for="editPassword">New Password (optional)</label>
                <input type="password" id="editPassword" autocomplete="new-password">
                <div class="modal-hint">Leave blank to keep the current password. Minimum 8 characters.</div>

                <div class="modal-message" id="editMessage"></div>

                <div class="modal-actions">
                    <button type="button" class="action-btn" onclick="closeEdit()">Cancel</button>
                    <button type="submit" class="action-btn" id="editSave">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>


    <script>
        const PER_PAGE = 10;
        const state = { query: '', page: 1 };
        let meId = null;
        window.__csrfToken = '';

        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        // Load the CSRF token once; update/delete send it with every POST.
        // The server refuses calls without it.
        fetch('../csrf-token.php')
            .then(r => r.json())
            .then(data => { window.__csrfToken = data.token || ''; })
            .catch(() => {});

        // Who am I? The server answers from the session, not localStorage.
        fetch('../check-admin.php', { credentials: 'same-origin' })
            .then(r => r.json())
            .then(session => { meId = session?.user?.userId ?? null; })
            .catch(() => {});

        const render = () => {
            const contentDiv = document.getElementById('usersContent');
            let rows = window.__usersCache || [];

            const query = state.query.trim().toLowerCase();
            if (query) {
                rows = rows.filter(r => ['userId', 'name', 'username', 'email', 'privilege']
                    .map(f => String(r[f] ?? '').toLowerCase()).join(' ').includes(query));
            }

            const pageCount = Math.max(1, Math.ceil(rows.length / PER_PAGE));
            if (state.page > pageCount) state.page = pageCount;
            const slice = rows.slice((state.page - 1) * PER_PAGE, state.page * PER_PAGE);

            if (!rows.length) {
                contentDiv.innerHTML = '<div class="loading-message">No users found.</div>';
                return;
            }

            let tableHTML = `
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Privilege</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            slice.forEach(user => {
                const isMe = Number(user.userId) === Number(meId);
                tableHTML += `
                    <tr>
                        <td><strong>${user.userId}</strong>${isMe ? ' <span class="modal-hint">(you)</span>' : ''}</td>
                        <td>${esc(user.name || 'N/A')}</td>
                        <td>${esc(user.username || 'N/A')}</td>
                        <td>${esc(user.email || 'N/A')}</td>
                        <td><span class="role-badge ${user.privilege === 'admin' ? 'role-admin' : 'role-user'}">${esc(user.privilege || 'user')}</span></td>
                        <td>
                            <div class="row-actions">
                                <button class="action-btn" onclick='openEdit(${JSON.stringify({
                                    userId: user.userId,
                                    name: user.name ?? '',
                                    username: user.username ?? '',
                                    email: user.email ?? '',
                                    privilege: user.privilege ?? 'user'
                                }).replaceAll("'", "&#39;")})'>Edit</button>
                                <button class="action-btn danger" onclick="deleteUser(${user.userId})" ${isMe ? 'disabled title="You cannot delete your own account"' : ''}>Delete</button>
                            </div>
                        </td>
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

            contentDiv.innerHTML = tableHTML + pagerHTML;
            const prev = document.getElementById('prevPage');
            const next = document.getElementById('nextPage');
            if (prev) prev.addEventListener('click', () => { state.page--; render(); });
            if (next) next.addEventListener('click', () => { state.page++; render(); });
        };

        const loadUsers = async () => {
            try {
                const response = await fetch('../get-all-users.php');
                const data = await response.json();
                if (!data.success || !data.users) {
                    throw new Error(data.message || 'No users found');
                }
                window.__usersCache = data.users;
                render();
            } catch (err) {
                console.error('Error loading users:', err);
                document.getElementById('usersContent').innerHTML =
                    '<div class="error-message">Failed to load users. Please try again later.</div>';
            }
        };

        // ---------- edit ----------
        let editingId = null;

        const openEdit = (user) => {
            editingId = user.userId;
            document.getElementById('editName').value = user.name;
            document.getElementById('editUsername').value = user.username;
            document.getElementById('editEmail').value = user.email;
            const sel = document.getElementById('editPrivilege');
            sel.value = user.privilege;
            // You cannot change your own privilege (server enforces too)
            sel.disabled = Number(user.userId) === Number(meId);
            document.getElementById('editPassword').value = '';
            const msg = document.getElementById('editMessage');
            msg.style.display = 'none';
            msg.textContent = '';
            document.getElementById('editOverlay').classList.add('open');
        };

        const closeEdit = () => {
            document.getElementById('editOverlay').classList.remove('open');
            editingId = null;
        };

        document.getElementById('editOverlay').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeEdit();
        });

        document.getElementById('editForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (editingId === null) return;
            const msg = document.getElementById('editMessage');
            const saveBtn = document.getElementById('editSave');
            msg.style.display = 'none';

            const body = new FormData();
            body.append('userId', editingId);
            body.append('name', document.getElementById('editName').value.trim());
            body.append('username', document.getElementById('editUsername').value.trim());
            body.append('email', document.getElementById('editEmail').value.trim());
            body.append('privilege', document.getElementById('editPrivilege').value);
            const pw = document.getElementById('editPassword').value;
            if (pw) body.append('password', pw);
            body.append('csrf_token', window.__csrfToken || '');

            saveBtn.disabled = true;
            try {
                const response = await fetch('../update-user.php', { method: 'POST', body });
                const data = await response.json();
                if (!data.success) throw new Error(data.message || 'Failed to update user');
                closeEdit();
                loadUsers();
            } catch (err) {
                msg.textContent = err.message;
                msg.style.display = 'block';
            } finally {
                saveBtn.disabled = false;
            }
        });

        // ---------- delete ----------
        const deleteUser = async (userId) => {
            if (!confirm('Delete this user? This action cannot be undone.')) return;
            const body = new FormData();
            body.append('userId', userId);
            body.append('csrf_token', window.__csrfToken || '');
            try {
                const response = await fetch('../delete-user.php', { method: 'POST', body });
                const data = await response.json();
                if (!data.success) {
                    alert(data.message || 'Failed to delete user');
                    return;
                }
                loadUsers();
            } catch (err) {
                alert(err.message || 'Failed to delete user');
            }
        };

        // ---------- search ----------
        let searchTimer = null;
        document.getElementById('userSearch').addEventListener('input', (e) => {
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

        loadUsers();
    </script>
</body>

</html>
