// User Profile Pet Cards - Dynamic Rendering
document.addEventListener('DOMContentLoaded', () => {
	console.log('====== User Profile JS Loaded ======');
	
	const { username, userId } = getUserId();
	console.log('User ID:', userId);
	console.log('Username:', username);

	if (!userId && !username) {
		console.error('❌ No user found in localStorage');
		document.querySelector('.pet-items').innerHTML = '<p style="text-align:center; padding:20px;">Please log in to view your pets.</p>';
		return;
	}

	// All pets from the API + the currently selected nav tab. The nav tabs
	// (All / Liked / Pending / ...) were dead href="#" links with no
	// filtering logic, so e.g. "Liked" always showed nothing.
	let allPets = [];
	let activeTab = 'All';

	const TAB_PREDICATES = {
		'All': () => true,
		// likedPetId is present whenever the likedpet row exists, even when a
		// transaction steals petSource — those still belong under Liked.
		'Liked': p => p.petSource === 'liked' || p.likedPetId != null,
		'Pending': p => ['Application Placed', 'Application Approved'].includes((p.transactionStatus || '').trim()),
		'Meet and Greet': p => (p.transactionStatus || '').trim() === 'Meet and Greet Scheduled',
		'Ready for Adoption': p => (p.transactionStatus || '').trim() === 'Ready for Adoption',
		'Adopted': p => p.petSource === 'adopted' ||
			['Paid', 'Paid - Approved', 'Adopted-Final'].includes((p.transactionStatus || '').trim()),
	};

	function renderFiltered() {
		const predicate = TAB_PREDICATES[activeTab] || TAB_PREDICATES['All'];
		const filtered = allPets.filter(predicate);
		// Tell the page's search script whether this tab is genuinely empty:
		// an empty tab shows its own "No pets in X yet." message and must not
		// also trigger the "No pets match your search." banner.
		const noResults = document.querySelector('.no-results');
		if (noResults) {
			if (filtered.length === 0) noResults.dataset.tabEmpty = '1';
			else delete noResults.dataset.tabEmpty;
		}
		if (filtered.length > 0) {
			renderPetCards(filtered);
		} else {
			renderPetCards([]);
			document.querySelector('.pet-items').innerHTML =
				`<p style="text-align:center; padding:20px;">No pets in "${activeTab}" yet.</p>`;
		}
		// Always re-run the page's search filter so the "No pets match your
		// search." banner and pagination re-sync with the freshly rendered
		// cards — a stale banner state used to stay stuck under the Liked tab.
		const searchInput = document.querySelector('.search-input');
		if (searchInput) {
			searchInput.dispatchEvent(new Event('input', { bubbles: true }));
		}
	}

	// Refetch on every tab switch: likes/statuses change after the page
	// loaded (e.g. the user just hearted a pet), so a cached allPets list
	// makes the Liked tab show nothing even though the like succeeded.
	function applyActiveTab() {
		fetch('get-user-pets.php?' + params)
			.then(res => res.json())
			.then(data => {
				if (data.success) allPets = data.pets;
				renderFiltered();
			})
			.catch(err => {
				console.error('❌ Error refetching user pets:', err);
				renderFiltered();
			});
	}

	// Wire up the nav tabs
	document.querySelectorAll('.pet-header-shell .nav-links a').forEach(link => {
		link.addEventListener('click', (e) => {
			e.preventDefault();
			const tab = link.textContent.trim();
			if (tab === activeTab) return;
			activeTab = tab;
			document.querySelectorAll('.pet-header-shell .nav-links a')
				.forEach(a => a.classList.toggle('active', a === link));
			applyActiveTab();
		});
	});
	// mark the default tab
	document.querySelector('.pet-header-shell .nav-links a')?.classList.add('active');

	// Fetch user's pets
	const params = new URLSearchParams();
	if (userId) params.append('userId', userId);
	if (username) params.append('username', username);

	fetch('get-user-pets.php?' + params)
		.then(res => res.json())
		.then(data => {
			console.log('User pets data:', data);
			if (data.success && data.pets.length > 0) {
				allPets = data.pets;
				applyActiveTab();
			} else {
				allPets = [];
				applyActiveTab();
			}
		})
		.catch(err => {
			console.error('❌ Error fetching user pets:', err);
			document.querySelector('.pet-items').innerHTML = '<p style="text-align:center; padding:20px; color:red;">Error loading pets.</p>';
		});

	function getUserId() {	
		console.log('==== getUserId ====');
		let username = localStorage.getItem('username');
		let userId = localStorage.getItem('userId');
		
		console.log('username from localStorage:', username);
		console.log('userId from localStorage:', userId);
		
		// Check for jurassicBark_user JSON
		if (!username || !userId) {
			const jurassicBarkUser = localStorage.getItem('jurassicBark_user');
			console.log('jurassicBark_user found:', !!jurassicBarkUser);
			if (jurassicBarkUser) {
				try {
					const user = JSON.parse(jurassicBarkUser);
					console.log('Parsed jurassicBark_user:', user);
					username = user.username;
					userId = user.userId;
					console.log('✅ Resolved from jurassicBark_user - username:', username, 'userId:', userId);
				} catch (e) {
					console.error('❌ Failed to parse jurassicBark_user:', e);
				}
			}
		}
		
		return { username, userId };
	}

	function renderPetCards(pets) {
		console.log('==== renderPetCards ====');
		console.log('Rendering', pets.length, 'pet cards');
		
		const petItemsContainer = document.querySelector('.pet-items');
		const petOverlayGrid = document.querySelector('.pet-overlay-grid');
		petItemsContainer.innerHTML = ''; // Clear existing hardcoded cards
		petOverlayGrid.innerHTML = ''; // Clear existing overlay cells

		pets.forEach((pet, index) => {
			let details = {};
			if (pet.details) {
				try {
					details = JSON.parse(pet.details);
				} catch (e) {
					console.warn('Failed to parse details for pet:', pet.petId);
				}
			}

			const gender = details.gender || 'Unknown';
			const ageText = pet.age > 1 ? `${pet.age} yrs. old` : `${pet.age} yr. old`;
			
			// Determine button text and navigation based on pet source and transaction status
			let buttonText = 'Know More';
			let navigationUrl = '';
			
			if (pet.petSource === 'liked') {
				buttonText = 'Know More';
				navigationUrl = 'petDetails.php';
			} else if (pet.petSource === 'adopted') {
				// Adopted pets: can have status "Paid", "Paid - Approved", "Adopted-Final"
				buttonText = 'Adopted';
				navigationUrl = 'user-adopted.php';
			} else if (pet.petSource === 'transaction') {
				// Transaction pets: check status
				const status = pet.transactionStatus || 'Unknown';
				
				if (status === 'Application Placed' || status === 'Application Approved') {
					buttonText = 'Pending';
					navigationUrl = 'user-application-page.php';
				} else if (status === 'Meet and Greet Scheduled') {
					buttonText = 'Meet and Greet';
					navigationUrl = 'user-application-page.php';
				} else if (status === 'Ready for Adoption') {
					buttonText = 'Payment';
					navigationUrl = 'user-application-page.php';
				} else {
					buttonText = status;
					navigationUrl = 'user-application-page.php';
				}
			}

			const petCard = document.createElement('article');
			petCard.className = 'pet-card';
			petCard.setAttribute('role', 'article');
			petCard.innerHTML = `
				<img src="${pet.imageDirectory}" alt="${pet.name}" class="pet-img" loading="lazy">
				<div class="pet-row">
					<span>${pet.name}</span>
					<span>${gender}</span>
				</div>
				<div class="pet-breed-age">${pet.breed}, ${ageText}</div>
				<div class="pet-actions">
					<div class="heart" role="button" tabindex="0" aria-pressed="false" aria-label="Like ${pet.name}">
						<svg class="heart-icon" viewBox="0 0 54 54" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M46.8898 10.3727C45.7406 9.22296 44.3761 8.31091 42.8743 7.68864C41.3725 7.06637 39.7629 6.74609 38.1373 6.74609C36.5117 6.74609 34.902 7.06637 33.4002 7.68864C31.8984 8.31091 30.534 9.22296 29.3848 10.3727L26.9998 12.7577L24.6148 10.3727C22.2935 8.05139 19.1451 6.7473 15.8623 6.7473C12.5795 6.7473 9.43109 8.05139 7.10978 10.3727C4.78847 12.694 3.48438 15.8424 3.48438 19.1252C3.48437 22.408 4.78847 25.5564 7.10978 27.8777L9.49478 30.2627L26.9998 47.7677L44.5048 30.2627L46.8898 27.8777C48.0395 26.7285 48.9516 25.364 49.5738 23.8623C50.1961 22.3605 50.5164 20.7508 50.5164 19.1252C50.5164 17.4996 50.1961 15.8899 49.5738 14.3882C48.9516 12.8864 48.0395 11.5219 46.8898 10.3727Z" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</div>
					<button class="pet-btn" data-pet-id="${pet.petId}" data-nav-url="${navigationUrl}">${buttonText}</button>
				</div>
			`;

			// Create corresponding overlay cell
			const overlayCell = document.createElement('div');
			overlayCell.className = 'pet-overlay-cell';

			// Heart button functionality
			const heartIcon = petCard.querySelector('.heart');
			if (heartIcon) {
				heartIcon.addEventListener('click', (e) => {
					e.preventDefault();
					e.stopPropagation();
					toggleLike(pet, heartIcon);
				});
				// Keyboard support for the heart toggle
				heartIcon.addEventListener('keydown', (e) => {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						toggleLike(pet, heartIcon);
					}
				});

				// Check if already liked
				checkIfLiked(pet, heartIcon);
			}

			// Pet button navigation
			const petBtn = petCard.querySelector('.pet-btn');
			if (petBtn) {
				petBtn.addEventListener('click', (e) => {
					e.preventDefault();
					e.stopPropagation();
					const petId = petBtn.getAttribute('data-pet-id');
					const navUrl = petBtn.getAttribute('data-nav-url');
					
					console.log('==== Pet Button Clicked ====');
					console.log('petId:', petId);
					console.log('Navigation URL:', navUrl);
					
					// Set petId in localStorage
					localStorage.setItem('petID', petId);
					console.log('✅ Set petID in localStorage:', petId);
					
					// Also store selectedPet for potential fallback
					const selectedPet = pets.find(p => p.petId == petId);
					if (selectedPet) {
						localStorage.setItem('selectedPet', JSON.stringify(selectedPet));
						console.log('✅ Set selectedPet in localStorage');
					}
					
					// Navigate
					if (navUrl) {
						console.log('Navigating to:', navUrl);
						window.location.href = navUrl;
					}
				});
			}

			petItemsContainer.appendChild(petCard);
			petOverlayGrid.appendChild(overlayCell);
		});

		console.log('✅ Pet cards and overlay cells rendered');
	}

	function checkIfLiked(pet, heartIcon) {
		const { username, userId } = getUserId();
		const petId = pet.petId;

		if (!userId && !username) {
			console.log('No user ID - skipping like check');
			return;
		}

		const params = new URLSearchParams({
			action: 'check',
			petId: petId,
			...(userId && { userId: userId }),
			...(username && !userId && { username: username })
		});

		fetch('manage-liked-pet.php?' + params)
			.then(res => res.text())
			.then(text => {
				console.log('Check like response:', text);
				try {
					const data = JSON.parse(text);
					if (data.liked) {
						console.log('✅ Pet is liked, adding class');
						heartIcon.classList.add('liked');
						heartIcon.classList.remove('unliked');
						heartIcon.setAttribute('aria-pressed', 'true');
					} else {
						console.log('❌ Pet is not liked');
					}
				} catch (e) {
					console.error('❌ Failed to parse JSON:', e);
				}
			})
			.catch(err => {
				console.error('❌ Error checking if liked:', err);
			});
	}

	function toggleLike(pet, heartIcon) {
		const { username, userId } = getUserId();
		console.log('==== toggleLike ====');
		console.log('pet:', pet);
		console.log('userId:', userId);
		console.log('username:', username);

		if (!userId && !username) {
			console.error('❌ No userId or username found! Alert: Please log in');
			jbAuthPrompt('Log in or create an account to like pets.');
			return;
		}

		const isLiked = heartIcon.classList.contains('liked');
		const action = isLiked ? 'remove' : 'add';

		const petId = pet.petId;
		console.log('petId:', petId);
		console.log('isLiked (has class):', isLiked);
		console.log('action:', action);

		const params = new URLSearchParams({
			action: action,
			petId: petId,
			...(userId && { userId: userId }),
			...(username && !userId && { username: username })
		});

		console.log('Fetching:', 'manage-liked-pet.php?' + params);
		fetch('manage-liked-pet.php?' + params)
			.then(res => {
				console.log('Response status:', res.status);
				console.log('Response headers:', res.headers);
				return res.text();
			})
			.then(text => {
				console.log('Raw response text:', text);
				try {
					const data = JSON.parse(text);
					console.log('Response data:', data);
					if (data.success) {
						console.log('✅ Successfully toggled like');
						heartIcon.classList.remove('liked', 'unliked');
						if (data.liked) {
							console.log('Adding liked class');
							heartIcon.classList.add('liked');
							heartIcon.setAttribute('aria-pressed', 'true');
							showToast(`${pet.name} added to your liked pets.`, "success");
						} else {
							console.log('Adding unliked class');
							heartIcon.classList.add('unliked');
							heartIcon.setAttribute('aria-pressed', 'false');
							showToast(`${pet.name} removed from your liked pets.`, "info");
						}
					} else {
						console.error('❌ Server returned success=false:', data);
					}
				} catch (e) {
					console.error('❌ Failed to parse JSON:', e);
					console.error('Raw text was:', text);
				}
			})
			.catch(err => console.error('❌ Error toggling like:', err));
	}
});
