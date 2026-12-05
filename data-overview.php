<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark - Transactions</title>
    <link rel="stylesheet" href="global-application-styles.css">
    <link rel="stylesheet" href="globalFooterNav.css">
    <script defer src="global.js"></script>
    <script defer src="adminNavRedirect.js"></script>

    <style>
        body {
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 500px;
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
            margin-bottom: 40px;
            margin-top: 35px;
            color: #6b4423;
            font-weight: bold;
            font-family: 'Slackey';
            letter-spacing: 0.3px;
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

        .transactions-container {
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

        .transactions-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        .transactions-wrapper {
            position: relative;
            z-index: 1;
        }

        /* Table Styling */
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            font-family: inherit;
        }

        .transactions-table thead {
            background-color: rgba(107, 68, 35, 0.1);
        }

        .transactions-table th {
            padding: 16px 12px;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            color: #3d2f1f;
            border-bottom: 2px solid #3d2f1f;
            letter-spacing: 0.5px;
        }

        .transactions-table td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(61, 47, 31, 0.2);
            font-size: 14px;
            color: #3d2f1f;
        }

        .transactions-table tbody tr {
            transition: background-color 150ms ease;
            cursor: pointer;
        }

        .transactions-table tbody tr:hover {
            background-color: rgba(238, 232, 213, 0.3);
        }

        .transactions-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            min-width: 140px;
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

        /* Responsive */
        @media (max-width: 1024px) {
            .transactions-container {
                padding: 24px 18px;
                width: calc(100% - 36px);
            }

            .transactions-table th,
            .transactions-table td {
                padding: 12px 8px;
                font-size: 13px;
            }

            .transactions-table th {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
                margin-bottom: 30px;
            }

            .transactions-container {
                padding: 18px 12px;
                width: calc(100% - 24px);
                border-radius: 30px;
            }

            .transactions-table th,
            .transactions-table td {
                padding: 10px 6px;
                font-size: 12px;
            }

            .transactions-table th {
                font-size: 12px;
            }

            .status-badge {
                padding: 5px 10px;
                font-size: 11px;
                min-width: 110px;
            }
        }

        @media (max-width: 560px) {
            .page-title {
                font-size: 22px;
                margin-bottom: 20px;
            }

            .transactions-container {
                padding: 16px 10px;
                width: calc(100% - 20px);
                border-radius: 20px;
            }

            .transactions-table {
                font-size: 11px;
            }

            .transactions-table th,
            .transactions-table td {
                padding: 8px 4px;
            }

            .transactions-table th {
                font-size: 11px;
            }

            .status-badge {
                padding: 4px 8px;
                font-size: 10px;
                min-width: 90px;
            }
        }

        /* Loading State */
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
    <?php $showUserProfileLink = false; include 'partials/nav.php'; ?>


    <div class="container">
        <h1 class="page-title">Data Overview</h1>

        <div class="filter-row">
            <button class="logout-btn" onclick="handleLogout()">Logout</button>
            <div class="filter-controls">
                <label for="datasetSelect">Show:</label>
                <select id="datasetSelect">
                    <option value="transactions">Transactions</option>
                    <option value="users">Users</option>
                    <option value="pets">Pets</option>
                </select>
            </div>
        </div>

        <div class="transactions-container">
            <div class="transactions-wrapper" id="transactionsContent">
                <div class="loading-message">Loading transactions...</div>
            </div>
        </div>
    </div>

    <?php include 'partials/footer.php'; ?>


    <script>
        const renderTransactions = (transactions) => {
            const contentDiv = document.getElementById('transactionsContent');
            if (!transactions.length) {
                contentDiv.innerHTML = '<div class="loading-message">No transactions found.</div>';
                return;
            }

            let tableHTML = `
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Pet ID</th>
                            <th>Pet Name</th>
                            <th>User ID</th>
                            <th>User Name</th>
                            <th>Username</th>
                            <th>Created Date</th>
                            <th>Meet & Greet Date</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            transactions.forEach(tx => {
                const statusClass = getStatusClass(tx.status);
                const createdDate = new Date(tx.dateTimeCreated).toLocaleDateString();
                const meetGreetDate = tx.meetGreetDateTime ? new Date(tx.meetGreetDateTime).toLocaleDateString() : 'N/A';
                const payment = tx.userPayment > 0 ? `₱${Number(tx.userPayment).toLocaleString()}` : 'Pending';

                tableHTML += `
                    <tr onclick="handleRowClick(${tx.transactionId})">
                        <td><strong>${tx.transactionId}</strong></td>
                        <td>${tx.petId}</td>
                        <td>${tx.petName || 'N/A'}</td>
                        <td>${tx.userId}</td>
                        <td>${tx.userName || 'N/A'}</td>
                        <td>${tx.username || 'N/A'}</td>
                        <td>${createdDate}</td>
                        <td>${meetGreetDate}</td>
                        <td><span class="status-badge ${statusClass}">${tx.status}</span></td>
                        <td>${tx.location || 'N/A'}</td>
                        <td>${payment}</td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
            `;

            contentDiv.innerHTML = tableHTML;
        };

        const renderUsers = (users) => {
            const contentDiv = document.getElementById('transactionsContent');
            if (!users.length) {
                contentDiv.innerHTML = '<div class="loading-message">No users found.</div>';
                return;
            }

            let tableHTML = `
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Privilege</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            users.forEach(user => {
                tableHTML += `
                    <tr>
                        <td><strong>${user.userId}</strong></td>
                        <td>${user.name || 'N/A'}</td>
                        <td>${user.username || 'N/A'}</td>
                        <td>${user.email || 'N/A'}</td>
                        <td>${user.privilege || 'N/A'}</td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
            `;

            contentDiv.innerHTML = tableHTML;
        };

        const renderPets = (pets) => {
            const contentDiv = document.getElementById('transactionsContent');
            if (!pets.length) {
                contentDiv.innerHTML = '<div class="loading-message">No pets found.</div>';
                return;
            }

            let tableHTML = `
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Pet ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Breed</th>
                            <th>Age</th>
                            <th>Price</th>
                            <th>Adopted By</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            pets.forEach(pet => {
                const price = pet.price ? `₱${Number(pet.price).toLocaleString()}` : 'N/A';
                const adopter = pet.adoptedById ? `${pet.adoptedById} - ${pet.adoptedByName || 'Name not set'}` : '—';
                tableHTML += `
                    <tr onclick="handlePetRowClick(${pet.petId})">
                        <td><strong>${pet.petId}</strong></td>
                        <td>${pet.name || 'N/A'}</td>
                        <td>${pet.type || 'N/A'}</td>
                        <td>${pet.breed || 'N/A'}</td>
                        <td>${pet.age ?? 'N/A'}</td>
                        <td>${price}</td>
                        <td>${adopter}</td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
            `;

            contentDiv.innerHTML = tableHTML;
        };

        const loadTransactions = async () => {
            try {
                const response = await fetch('get-all-transactions.php');
                const data = await response.json();
                if (!data.success || !data.transactions) {
                    throw new Error(data.message || 'No transactions found');
                }
                window.__transactionsCache = data.transactions;
                renderTransactions(data.transactions);
            } catch (err) {
                console.error('Error loading transactions:', err);
                document.getElementById('transactionsContent').innerHTML = 
                    '<div class="error-message">Failed to load transactions. Please try again later.</div>';
            }
        };

        const loadUsers = async () => {
            try {
                const response = await fetch('get-all-users.php');
                const data = await response.json();
                if (!data.success || !data.users) {
                    throw new Error(data.message || 'No users found');
                }
                renderUsers(data.users);
            } catch (err) {
                console.error('Error loading users:', err);
                document.getElementById('transactionsContent').innerHTML = 
                    '<div class="error-message">Failed to load users. Please try again later.</div>';
            }
        };

        const loadPets = async () => {
            try {
                const response = await fetch('get-all-pets.php');
                const data = await response.json();
                if (!data.success || !data.pets) {
                    throw new Error(data.message || 'No pets found');
                }
                window.__petsCache = data.pets;
                renderPets(data.pets);
            } catch (err) {
                console.error('Error loading pets:', err);
                document.getElementById('transactionsContent').innerHTML = 
                    '<div class="error-message">Failed to load pets. Please try again later.</div>';
            }
        };

        const datasetSelect = document.getElementById('datasetSelect');
        datasetSelect.addEventListener('change', (e) => {
            const value = e.target.value;
            document.getElementById('transactionsContent').innerHTML = '<div class="loading-message">Loading...</div>';
            if (value === 'users') {
                loadUsers();
            } else if (value === 'pets') {
                loadPets();
            } else {
                loadTransactions();
            }
        });

        const getStatusClass = (status) => {
            switch (status?.trim()) {
                case 'Application Placed':
                    return 'status-placed';
                case 'Application Approved':
                    return 'status-approved';
                case 'Ready for Adoption':
                    return 'status-ready';
                case 'Adopted-Final':
                    return 'status-adopted';
                default:
                    return 'status-placed';
            }
        };

        const handleRowClick = (transactionId) => {
            // Store the transaction ID in localStorage
            localStorage.setItem('transactionID', transactionId);
            const tx = (window.__transactionsCache || []).find(t => t.transactionId === transactionId);
            if (tx) localStorage.setItem('petID', tx.petId);
            // Redirect to admin pages (the router will determine which one)
            window.location.href = 'admin-review.php';
        };

        const handlePetRowClick = (petId) => {
            const pets = window.__petsCache || [];
            const pet = pets.find(p => Number(p.petId) === Number(petId));
            if (pet) {
                localStorage.setItem('selectedPet', JSON.stringify(pet));
            }
            localStorage.setItem('petID', petId);
            window.location.href = `petDetails.php?petId=${petId}`;
        };

        const handleLogout = () => {
            // Server-side session destroy (localStorage cache cleared too)
            localStorage.removeItem('username');
            localStorage.removeItem('jurassicBark_user');
            window.location.href = 'logout.php';
        };

        // Load default dataset when page loads
        loadTransactions();
    </script>
</body>

</html>
