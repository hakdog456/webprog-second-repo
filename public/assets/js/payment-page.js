(() => {
	let currentTransaction = null;
	let currentAmount = 0;
	const transactionId = new URLSearchParams(window.location.search).get('transactionId');

	const payButton = document.querySelector('.pay-button');
	const totalElement = document.querySelector('.total-section span:last-child');

	const formatAmount = (value) => {
		const num = parseFloat(value);
		return Number.isFinite(num) ? `₱${num.toFixed(2)}` : '';
	};

	if (!payButton || !totalElement) {
		console.warn('Payment elements not found');
		return;
	}

	const fetchTransaction = async () => {
		try {
			let data;
			if (transactionId) {
				const response = await fetch('get-transaction-by-id.php?transactionId=' + transactionId);
				data = await response.json();
			} else {
				const response = await fetch('ensure-transaction-by-status.php?status=' + encodeURIComponent('Ready for Adoption'));
				data = await response.json();
			}

			if (!data.success) {
				console.error('Failed to fetch transaction:', data.message);
				return;
			}

			currentTransaction = data.transaction;
			console.log('Loaded transaction:', currentTransaction);

			// Set total based on pet price (fallback to userPayment)
		const amount = currentTransaction.petPrice ?? currentTransaction.userPayment;
		currentAmount = Number.isFinite(parseFloat(amount)) ? parseFloat(amount) : 0;
		if (totalElement) {
			totalElement.textContent = formatAmount(currentAmount);
		}

		// Already paid? Disable the pay button so the fee can't be charged twice.
		if (parseFloat(currentTransaction.userPayment) > 0) {
			payButton.disabled = true;
			payButton.textContent = 'Payment Already Received';
			showToast('Payment already received for this transaction.', "info");
		}
		} catch (err) {
			console.error('Failed to fetch transaction:', err);
		}
	};

	// Payment method selection: the tiles were unclickable because no
	// listener was ever attached. Clicking selects the method (highlight);
	// card-only fields only make sense for the credit-card option.
	const methodTiles = document.querySelectorAll('.payment-method');
	const cardRows = document.querySelectorAll('.payment-container .form-row');
	let selectedMethod = 'Credit Card';
	methodTiles.forEach(tile => {
		tile.addEventListener('click', () => {
			methodTiles.forEach(t => t.classList.remove('active'));
			tile.classList.add('active');
			selectedMethod = tile.querySelector('.payment-label')?.textContent.trim() || 'Credit Card';
			cardRows.forEach(row => { row.style.display = selectedMethod === 'Credit Card' ? '' : 'none'; });
			let note = document.querySelector('.method-note');
			if (selectedMethod !== 'Credit Card') {
				if (!note) {
					note = document.createElement('div');
					note.className = 'method-note';
					note.style.cssText = 'text-align:center; color:#6b5300; font-size:14px; margin:10px 0;';
					(note && payButton.closest('.payment-container'))?.insertBefore(note, payButton.closest('.payment-footer'));
				}
				note.textContent = `${selectedMethod} selected — this demo checkout only simulates the payment. Click Pay to continue.`;
			} else if (note) {
				note.remove();
			}
		});
	});
	// Highlight the credit-card tile by default
	methodTiles[0]?.classList.add('active');

	const processPayment = async () => {
		if (!currentTransaction) {
			showToast('No transaction loaded', "info");
			return;
		}

		// Send the raw number — the formatted text ("₱900.00") is rejected
		// by update-payment.php's is_numeric() check.
		const total = Number.isFinite(currentAmount) && currentAmount > 0
			? currentAmount
			: parseFloat(String(totalElement.textContent).replace(/[^\d.]/g, ''));

		if (!total || total <= 0) {
			showToast('Total amount is missing', "error");
			return;
		}

		try {
			const response = await fetch('update-payment.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					transactionId: currentTransaction.transactionId,
					total
				})
			});

			const data = await response.json();

			if (!data.success) {
				throw new Error(data.message || 'Payment failed');
			}

			const resultingStatus = data.transaction?.status?.trim();

			if (resultingStatus === 'Paid') {
				// Payment completed the Ready-for-Adoption stage — adoption finalized.
				showToast('Payment successful! Adoption finalized.', "success");
				setTimeout(() => {
					window.location.href = 'user-adopted.php?transactionId=' + currentTransaction.transactionId;
				}, 500);
			} else {
				// Paid ahead of review — the application now waits for the admin.
				showToast('Payment received! Your application is now awaiting review.', "success");
				setTimeout(() => {
					window.location.href = 'meet-greet-page.php?transactionId=' + currentTransaction.transactionId;
				}, 1200);
			}
			console.log('Updated transaction:', data.transaction);
		} catch (err) {
			console.error('Failed to process payment:', err);
			showToast(`Payment failed: ${err.message}`, "error");
		}
	};

	payButton.addEventListener('click', processPayment);

	// Load transaction on page load
	fetchTransaction();
})();
