(() => {
	let currentTransaction = null;
	const transactionId = new URLSearchParams(window.location.search).get('transactionId');

	const approveBtn = document.querySelector('.btn-primary');
	const rejectBtn = document.querySelector('.btn-secondary');
	const verifyText = document.querySelector('.verify-text');

	const fetchPetName = async (petId) => {
		if (!petId) return null;
		try {
			const res = await fetch('../ourAnimals.php?json=1&includeAdopted=1');
			const pets = await res.json();
			const pet = Array.isArray(pets)
				? pets.find(p => p.petId == petId || p.petID == petId)
				: null;
			return pet?.name || null;
		} catch (err) {
			console.error('Failed to fetch pet list:', err);
			return null;
		}
	};

	if (!approveBtn || !rejectBtn) {
		console.warn('Action buttons not found');
		return;
	}

	const fetchTransaction = async () => {
		try {
			let data;
			if (transactionId) {
				const response = await fetch('../get-transaction-by-id.php?transactionId=' + transactionId);
				data = await response.json();
			} else {
				const response = await fetch('../ensure-transaction-by-status.php?status=' + encodeURIComponent('Paid - Approved'));
				data = await response.json();
			}

			if (!data.success) {
				console.error('Failed to fetch transaction:', data.message);
				return;
			}

			currentTransaction = data.transaction;
			console.log('Loaded transaction:', currentTransaction);

			// Try to populate the name from evaluation if available
			if (verifyText) {
				const evaluation = typeof currentTransaction.evaluation === 'string'
					? JSON.parse(currentTransaction.evaluation || '{}')
					: (currentTransaction.evaluationDecoded || currentTransaction.evaluation || {});

				const appInfo = evaluation.applicantInfo || {};
				const adopterName = appInfo.firstName 
					? `${appInfo.firstName} ${appInfo.lastName || ''}`.trim()
					: '[name]';

				const petId = currentTransaction.petId || currentTransaction.petID;
				const petName = await fetchPetName(petId) || 'this pet';

				verifyText.textContent = `Verify and approve ${petName}'s adoption to ${adopterName}?`;
			}
		} catch (err) {
			console.error('Failed to fetch transaction:', err);
		}
	};

	const updateStatus = async (newStatus) => {
		if (!currentTransaction) {
			showToast('No transaction loaded', "info");
			return;
		}

		try {
			const response = await fetch('../update-transaction-status.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					transactionId: currentTransaction.transactionId,
					status: newStatus
				})
			});

			const data = await response.json();

			if (!data.success) {
				throw new Error(data.message || 'Update failed');
			}

			showToast(`Status updated to: ${newStatus}`, "success");
			console.log('Updated transaction:', data.transaction);

			// Reload or redirect as needed
			setTimeout(() => {
				window.location.href = 'admin-review.php';
			}, 500);
		} catch (err) {
			console.error('Failed to update status:', err);
			showToast(`Could not update status: ${err.message}`, "error");
		}
	};

	approveBtn.addEventListener('click', () => {
		updateStatus('Adopted-Final');
	});

	rejectBtn.addEventListener('click', () => {
		updateStatus('Application Rejected');
	});

	// Load transaction on page load
	fetchTransaction();
})();
