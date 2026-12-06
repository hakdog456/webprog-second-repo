(() => {
	// Get transactionID from localStorage
	const transactionID = localStorage.getItem('transactionID');

	// If no transaction ID, don't do anything
	if (!transactionID) {
		return;
	}

	// Stage routes expressed relative to the SITE ROOT, so the same table is
	// correct whether this script runs on an /admin/ page or a root-level page
	// (the old ../-relative targets broke and could redirect a page to itself).
	const ROUTES = {
		'Application Placed': 'admin/admin-review.php',
		'Application Approved': 'meet-and-greet-schedule.php',
		'Meet and Greet Scheduled': 'admin/meet-and-greet-evaluation.php',
		'Ready for Adoption': 'admin/admin-ready-for-adoption.php',
		'Paid': 'admin/admin-ready-for-adoption.php',
		'Paid - Approved': 'admin/admin-ready-for-adoption-confirmation.php',
		'Adopted-Final': 'admin/data-overview.php'
	};

	// Fetch the transaction data from the backend
	const findAdminTransaction = async () => {
		try {
			const finalResponse = await fetch(`../get-transaction-by-id.php?transactionId=${transactionID}`);
			const data = await finalResponse.json();

			// If no transaction found, go back to transactions list
			if (!data || !data.transaction) {
				if (window.location.pathname !== '/admin/data-overview.php') {
					window.location.href = '/admin/data-overview.php';
				}
				return;
			}

			const status = data.transaction.status?.trim();
			const target = ROUTES[status] || 'admin/data-overview.php';
			const targetPath = '/' + target;
			// Root-absolute href: resolves correctly from /admin/ pages too
			const targetUrl = `/${target}?transactionId=${transactionID}`;

			// Only redirect if not already on the target page (compared as
			// root-relative paths, so '/meet-and-greet-schedule.php' equals
			// itself instead of endlessly reloading = the "flashing" bug)
			const hasQueryId = new URLSearchParams(window.location.search).has('transactionId');

			if (window.location.pathname !== targetPath) {
				window.location.href = targetUrl;
			} else if (!hasQueryId) {
				// Add missing transactionId to current page without changing page otherwise
				window.location.href = targetUrl;
			}
		} catch (err) {
			console.error('Error finding transaction:', err);
			// On error, go back to transactions list (if not already there)
			if (window.location.pathname !== '/admin/data-overview.php') {
				window.location.href = '/admin/data-overview.php';
			}
		}
	};

	// Execute the routing logic
	findAdminTransaction();
})();
