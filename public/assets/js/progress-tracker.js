(() => {
	// Populates the stage-page progress tracker from the REAL transaction.
	// The static markup used to ship fake "October 20, 2025" dates for every
	// visitor; this script replaces them with dates from the DB and marks
	// completed/current steps from the transaction's actual status.
	//
	// Markup contract (all stage pages):
	//   .progress-item
	//     .progress-meta > .progress-label (step name) + .progress-date

	const items = Array.from(document.querySelectorAll('.progress-tracker .progress-item'));
	if (!items.length) return;

	// '../' works from both the site root and /admin/ (browsers normalize
	// ../ on root-level pages back to the same origin root).
	const api = (name) => '../' + name;

	const fmtDate = (value) => {
		if (!value) return null;
		const d = new Date(value);
		if (isNaN(d.getTime())) return null;
		return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
	};

	// Rank of a transaction status in the adoption pipeline.
	const STATUS_RANK = {
		'Application Placed': 1,
		'Application Approved': 2,
		'Application Rejected': 2,
		'Meet and Greet Scheduled': 3,
		'Ready for Adoption': 4,
		'Paid': 5,
		'Paid - Approved': 5,
		'Adopted': 6,
		'Adopted-Final': 6,
		'Refunded': 0,
		'Cancelled': 0
	};

	// Which DB date each step label shows, and the status rank at which the
	// step counts as completed.
	const stepFor = (label) => {
		const l = (label || '').trim();
		if (l === 'Application Placed') return { rank: 1 };
		if (l === 'Meet and Greet') return { rank: 3 };
		if (l === 'Decision Made' || l === 'Ready for Adoption') return { rank: 4 };
		if (l === 'Adopted') return { rank: 6 };
		return { rank: 99 };
	};

	const render = (tx) => {
		const rank = tx ? (STATUS_RANK[(tx.status || '').trim()] ?? 1) : 0;
		const payment = tx && tx.evaluationDecoded ? tx.evaluationDecoded.payment : null;

		let lastCompleted = -1;
		const states = items.map((item, i) => {
			const label = item.querySelector('.progress-label')?.textContent.trim() || '';
			const step = stepFor(label);

			let date = null;
			if (tx) {
				if (step.rank === 1) date = fmtDate(tx.dateTimeCreated);
				else if (step.rank === 3) date = fmtDate(tx.meetGreetDateTime);
				else if (step.rank === 4) date = null; // no decision timestamp is stored
				else if (step.rank === 6) date = fmtDate(payment && payment.date);
			}

			const done = tx ? rank >= step.rank : false;
			if (done) lastCompleted = i;
			return { item, label, step, date, done };
		});

		items.forEach((item, i) => {
			const state = states[i];

			const dateEl = item.querySelector('.progress-date');
			if (dateEl) {
				// Never leave a fake hardcoded date behind: show the real
				// date, or a neutral placeholder while unknown.
				dateEl.textContent = state.date || '—';
			}

			item.classList.toggle('active', state.done);
			item.classList.toggle('current', state.done && i === Math.min(lastCompleted, items.length - 1));
		});
	};

	const resolveTx = async () => {
		// 1) Explicit transaction in the URL, or remembered from the
		//    data-overview row click.
		const explicit = new URLSearchParams(window.location.search).get('transactionId')
			|| localStorage.getItem('transactionID');
		if (explicit) {
			try {
				const res = await fetch(api('get-transaction-by-id.php') + '?transactionId=' + encodeURIComponent(explicit));
				const data = await res.json();
				if (data && data.success) {
					localStorage.setItem('transactionID', String(data.transaction.transactionId));
					return data.transaction;
				}
			} catch (err) {
				console.error('progress-tracker: failed to load transaction', err);
			}
		}

		// 2) Fall back to the user's current in-progress transaction so the
		//    tracker is still truthful for deep links that only carry petId.
		try {
			const res = await fetch(api('ensure-transaction-by-status.php') + '?status=' + encodeURIComponent('Application Placed'));
			const data = await res.json();
			if (data && data.success) {
				localStorage.setItem('transactionID', String(data.transaction.transactionId));
				return data.transaction;
			}
		} catch (err) {
			// Not signed in or no transaction yet — tracker stays neutral.
		}
		return null;
	};

	resolveTx().then(render);
})();
