(() => {
	// Get petID from the URL query (?petId=N) first, then localStorage
	const qs = new URLSearchParams(window.location.search);
	let petID = qs.get('petId') || qs.get('petID') || localStorage.getItem('petID');
	let username = localStorage.getItem('username');
	
	// If username not found, try to get it from jurassicBark_user JSON
	if (!username) {
		const jurassicBarkUser = localStorage.getItem('jurassicBark_user');
		if (jurassicBarkUser) {
			try {
				const user = JSON.parse(jurassicBarkUser);
				username = user.username;
				console.log('[user-stage-router] Got username from jurassicBark_user:', username);
			} catch (e) {
				console.error('[user-stage-router] Failed to parse jurassicBark_user:', e);
			}
		}
	}
	
	console.log('[user-stage-router] init', { petID, username });

	// Get current page filename
	const currentPage = window.location.pathname.split('/').pop() || 'index.php';

	// If either is missing, redirect to application page as default.
	// Keep the query string so a ?petId=N deep link survives the redirect.
	// Never redirect if we're already ON the application page — that loops.
	if ((!petID || !username) && currentPage !== 'user-application-page.php') {
		window.location.href = 'user-application-page.php' + (petID ? `?petId=${petID}` : window.location.search);
		console.warn('Missing petID or username, redirecting to application page');
		return;
	}

	console.log('[user-stage-router] currentPage', currentPage);

	// Fetch the transaction data from the backend
	const findUserTransaction = async () => {
		try {
			// Call a PHP endpoint to find the transaction
			const response = await fetch('get-transaction-by-pet-user.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					petID: Number(petID),
					username: username
				})
			});
			console.log('[user-stage-router] fetch status', response.status);

			const data = await response.json();
			console.log('[user-stage-router] response data', data);

			// If no transaction found, go to application page
			if (!data || !data.transaction) {
				console.warn('[user-stage-router] no transaction found, redirecting to application');
				// Only redirect if not already on the target page
				if (currentPage !== 'user-application-page.php') {
					window.location.href = 'user-application-page.php';
				}
				return;
			}

			const transaction = data.transaction;
			const status = transaction.status?.trim();
			let targetPage = 'user-application-page.php';
			console.log('[user-stage-router] transaction status', status);

			// Determine target page based on status
			if (status === "Application Placed" || status === 'Application Approved' || status === 'Meet and Greet Scheduled') {
				targetPage = 'meet-greet-page.php';
			} else if (status === 'Ready for Adoption') {
				targetPage = 'payment-page.php';
			} else if (status === 'Adopted-Final' || status === "Paid" || status === "Paid - Approved") {
				targetPage = 'user-adopted.php';
			}

			console.log('[user-stage-router] targetPage', targetPage, 'currentPage', currentPage);

			// Only redirect if not already on the target page
			if (currentPage !== targetPage) {
				console.log('[user-stage-router] redirecting to', targetPage);
				window.location.href = targetPage;
			}
		} catch (err) {
			console.error('Error finding transaction:', err);
			// On error, go to application page as default (if not already there)
			if (currentPage !== 'user-application-page.php') {
				window.location.href = 'user-application-page.php';
			}
		}
	};

	// Execute the routing logic
	findUserTransaction();
})();
