// Fetch pets from ourAnimals.php and render dynamically
let allPets = [];

// Escape HTML so a pet name/breed containing markup can never inject
// script into the page (stored XSS via the admin pet form).
function escapeHtml(value) {
	return String(value ?? '')
		.replaceAll('&', '&amp;')
		.replaceAll('<', '&lt;')
		.replaceAll('>', '&gt;')
		.replaceAll('"', '&quot;')
		.replaceAll("'", '&#39;');
}

document.addEventListener('DOMContentLoaded', () => {
	const petsList = document.getElementById('petsList');
	const searchBar = document.querySelector('.searchBar');
	let searchInput = searchBar.querySelector('input');
	if (!searchInput) {
		searchInput = document.createElement('input');
		searchInput.type = 'text';
		searchInput.placeholder = 'Search pets...';
		searchInput.style = 'border:none;outline:none;background:transparent;width:90%;font-size:1.1em;padding:0.5em;';
		searchBar.appendChild(searchInput);
	}

	// includeAdopted=1: adopted pets must be in allPets or the status
	// filter ("Adopted") can never match and adopted pets just vanish
	// from the grid instead of showing with their Adopted tag.
	fetch('ourAnimals.php?json=1&includeAdopted=1')
		.then(res => res.json())
		.then(pets => {
			allPets = pets;
			applyFilters();
		})
		.catch(() => {
			petsList.innerHTML = '<p>Failed to load pets.</p>';
		});

	// ---------- Search / filter / sort ----------
	// All controls funnel through applyFilters() so they combine cleanly.
	function parseDetails(pet) {
		let details = {};
		if (pet.details) {
			try { details = JSON.parse(pet.details); } catch {}
		}
		return details;
	}

	function ageBand(pet) {
		const n = Number(pet && pet.age) || 0;
		if (n < 1) return 'young';
		if (n <= 7) return 'adult';
		return 'senior';
	}

	function applyFilters() {
		const query = searchInput.value.trim().toLowerCase();
		const species = (document.getElementById('filterSpecies') || {}).value || '';
		const age = (document.getElementById('filterAge') || {}).value || '';
		const status = (document.getElementById('filterStatus') || {}).value || '';
		const sort = (document.getElementById('sortBy') || {}).value || 'newest';

		let pets = allPets.filter(pet => {
			const details = parseDetails(pet);
			const gender = details.gender || '';
			const text = [pet.name, pet.type, pet.breed, gender, pet.age, pet.price, pet.imageDirectory]
				.map(x => String(x).toLowerCase()).join(' ');
			if (query && !text.includes(query)) return false;
			if (species && String(pet.type || '').toLowerCase() !== species.toLowerCase()) return false;
			if (age && ageBand(pet) !== age) return false;
			const isAdopted = !!(pet.adoptedById || pet.adoptedbyId);
			if (status === 'available' && isAdopted) return false;
			if (status === 'adopted' && !isAdopted) return false;
			return true;
		});

		pets = pets.slice().sort((a, b) => {
			switch (sort) {
				case 'name':
					return String(a.name || '').localeCompare(String(b.name || ''), undefined, { sensitivity: 'base' });
				case 'ageAsc':
					return (Number(a.age) || 0) - (Number(b.age) || 0);
				case 'ageDesc':
					return (Number(b.age) || 0) - (Number(a.age) || 0);
				case 'newest':
				default:
					return (Number(b.petId || b.petID) || 0) - (Number(a.petId || a.petID) || 0);
			}
		});

		renderPets(pets);
	}

	searchInput.addEventListener('input', applyFilters);
	['filterSpecies', 'filterAge', 'filterStatus', 'sortBy'].forEach(id => {
		const el = document.getElementById(id);
		if (el) el.addEventListener('change', applyFilters);
	});

	function renderPets(pets) {
		petsList.innerHTML = '';
		pets.forEach(pet => {
			let details = {};
			if (pet.details) {
				try { details = JSON.parse(pet.details); } catch {}
			}
			const gender = details.gender || 'Unknown';
			const ageText = pet.age > 1 ? `${pet.age} yrs. old` : `${pet.age} yr. old`;
			const petCard = document.createElement('div');
			petCard.className = 'petCard';
			petCard.innerHTML = `
				<div class="petCardBg"></div>
				<div class="petPicCon">
					<img src="${escapeHtml(pet.imageDirectory)}" alt="${escapeHtml(pet.name)}" loading="lazy">
				</div>
				<div class="petDetails">
					<p class="petName">${escapeHtml(pet.name)}${pet.adoptedById ? ' <span class="adoptedTag">Adopted</span>' : ''}</p>
					<p class="petGender">${escapeHtml(gender)}</p>
					<p class="petType">${escapeHtml(pet.breed)}, ${escapeHtml(ageText)}</p>
				</div>
				<div class="buttons">
					<img class="heartBtn" role="button" tabindex="0" aria-pressed="false" aria-label="Like ${escapeHtml(pet.name)}" src="/assets/images/ourAnimalsImages/heart icon.svg" alt="">
					<a href="petDetails.php?petId=${Number(pet.petId || pet.petID)}">
						<div class="knowMoreBtn"><p>Know More</p></div>
					</a>
				</div>
			`;
			// Heart button functionality
			const heartBtn = petCard.querySelector('.heartBtn');
			if (heartBtn) {
				heartBtn.addEventListener('click', (e) => {
					e.preventDefault();
					e.stopPropagation();
					toggleLike(pet, heartBtn);
				});
				// Keyboard support for the heart toggle
				heartBtn.addEventListener('keydown', (e) => {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						toggleLike(pet, heartBtn);
					}
				});
				// Check if pet is already liked
				checkIfLiked(pet, heartBtn);
			}
			// Know More button click — the anchor href already carries ?petId=N;
			// this just remembers the id as a fallback for pages that read it.
			const knowMoreBtn = petCard.querySelector('.knowMoreBtn');
			if (knowMoreBtn) {
				knowMoreBtn.addEventListener('click', () => {
					localStorage.setItem('petID', String(pet.petId || pet.petID || ''));
				});
			}
			petsList.appendChild(petCard);
		});
	}

	function getUserId() {
		let username = localStorage.getItem('username');
		let userId = localStorage.getItem('userId');
		console.log('==== getUserId ====');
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
		
		console.log('Final result - username:', username, 'userId:', userId);
		return { username, userId: parseInt(userId) || 0 };
	}

	function checkIfLiked(pet, heartBtn) {
		const { username, userId } = getUserId();
		console.log('==== checkIfLiked ====');
		console.log('pet:', pet);
		console.log('userId:', userId);
		console.log('username:', username);
		if (!userId && !username) {
			console.log('❌ No userId or username found, returning early');
			return;
		}
		
		const petId = pet.petId || pet.petID;
		console.log('petId for check:', petId);
		const params = new URLSearchParams({
			action: 'check',
			petId: petId,
			...(userId && { userId: userId }),
			...(username && !userId && { username: username })
		});
		console.log('Fetching:', 'manage-liked-pet.php?' + params);
		fetch('manage-liked-pet.php?' + params)
			.then(res => {
				console.log('Response status:', res.status);
				return res.json();
			})
			.then(data => {
				console.log('Response data:', data);
				if (data.liked) {
					console.log('✅ Pet is liked, adding class');
					heartBtn.classList.add('liked');
					heartBtn.classList.remove('unliked');
				} else {
					console.log('❌ Pet is not liked');
				}
			})
			.catch(err => {
				console.error('❌ Error checking if liked:', err);
			});
	}

	function toggleLike(pet, heartBtn) {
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

		const isLiked = heartBtn.classList.contains('liked');
		const action = isLiked ? 'remove' : 'add';
		
		const petId = pet.petId || pet.petID;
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
						heartBtn.classList.remove('liked', 'unliked');
						if (data.liked) {
							console.log('Adding liked class');
							heartBtn.classList.add('liked');
						} else {
							console.log('Adding unliked class');
							heartBtn.classList.add('unliked');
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
