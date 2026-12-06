<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_admin_page(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | Manage Animals</title>
    <link rel="stylesheet" href="../assets/css/ourAnimals.css">
    <link rel="stylesheet" href="../assets/css/global-application-styles.css">
    <link rel="stylesheet" href="../assets/css/globalFooterNav.css">
    <style>
        .adminPetCard {
            position: relative;
        }
        
        .adminButtons {
            margin-top: 5%;
            width: 83%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        
        .editBtn, .deleteBtn {
            height: 61px;
            flex: 1;
            border: 1px solid #444E27;
            background: #E0D7C3;
            border-radius: 100px;
            mix-blend-mode: multiply;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 1000;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .editBtn:hover {
            background: #d0c0b3;
            transform: translateY(-2px);
        }
        
        .deleteBtn {
            background: #d9a6a0;
        }
        
        .deleteBtn:hover {
            background: #c99690;
            transform: translateY(-2px);
        }
        
        .addPetBtn {
            position: fixed;
            bottom: 40px;
            right: 40px;
            width: 70px;
            height: 70px;
            background: #444E27;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .addPetBtn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0,0,0,0.4);
        }
        
        .addPetBtn::before,
        .addPetBtn::after {
            content: '';
            position: absolute;
            background: #E0D7C3;
        }
        
        .addPetBtn::before {
            width: 4px;
            height: 35px;
        }
        
        .addPetBtn::after {
            width: 35px;
            height: 4px;
        }
        
        .closeBtn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            background: rgba(68, 78, 39, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
            color: #444E27;
            transition: all 0.3s ease;
        }
        
        .closeBtn:hover {
            background: rgba(68, 78, 39, 0.4);
            transform: rotate(90deg);
        }
        
        @media only screen and (max-width: 1000px) {
            .editBtn, .deleteBtn {
                height: 54px;
                font-size: 20px;
            }
            
            .addPetBtn {
                width: 60px;
                height: 60px;
                bottom: 30px;
                right: 30px;
            }
        }
        
        @media only screen and (max-width: 730px) {
            .editBtn, .deleteBtn {
                height: 29px;
                font-size: 12px;
            }
            
            .addPetBtn {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
            }
            
            .addPetBtn::before {
                height: 25px;
                width: 3px;
            }
            
            .addPetBtn::after {
                width: 25px;
                height: 3px;
            }
        }
    </style>
    <script defer src="../assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/global.js'); ?>"></script>
    <script defer src="../assets/js/check-if-admin.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/check-if-admin.js'); ?>"></script>
</head>
<body>

    <?php $navOurAnimalsHref = 'adminAnimals.php'; $navBase = '../'; include __DIR__ . '/../../includes/partials/nav.php'; ?>


    <!-- SEARCH BAR -->
    <div class="searchBarSection">
        <div class="searchBar">
            <img src="../assets/images/ourAnimalsImages/search.svg" alt="">
        </div>
    </div>

    <!-- PETS LIST -->
    <div class="petsList" id="petsList"></div>

    <!-- ADD PET BUTTON -->
    <div class="addPetBtn" onclick="window.location.href='addAnimal.php'"></div>

    <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>


    <script>
        let allPets = [];

        // Load the CSRF token once; deletePet sends it with every POST.
        // The server refuses ../delete-pet.php calls without it.
        fetch('../csrf-token.php')
            .then(r => r.json())
            .then(data => { window.__csrfToken = data.token; })
            .catch(() => {});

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

            // Fetch all pets (including adopted ones for admin)
            fetch('../get-all-pets-admin.php')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        allPets = data.pets;
                        renderPets(allPets);
                    } else {
                        petsList.innerHTML = '<p>Failed to load pets.</p>';
                    }
                })
                .catch(() => {
                    petsList.innerHTML = '<p>Failed to load pets.</p>';
                });

            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.trim().toLowerCase();
                if (!query) {
                    renderPets(allPets);
                    return;
                }
                const filtered = allPets.filter(pet => {
                    let details = {};
                    if (pet.details) {
                        try { details = JSON.parse(pet.details); } catch {}
                    }
                    const gender = details.gender || '';
                    const text = [pet.name, pet.type, pet.breed, gender, pet.age, pet.price]
                        .map(x => String(x).toLowerCase()).join(' ');
                    return text.includes(query);
                });
                renderPets(filtered);
            });
        });

        function renderPets(pets) {
            const petsList = document.getElementById('petsList');
            petsList.innerHTML = '';
            
            pets.forEach(pet => {
                let details = {};
                if (pet.details) {
                    try { details = JSON.parse(pet.details); } catch {}
                }
                const gender = details.gender || 'Unknown';
                const ageText = pet.age > 1 ? `${pet.age} yrs. old` : `${pet.age} yr. old`;
                
                const petCard = document.createElement('div');
                petCard.className = 'petCard adminPetCard';
                petCard.innerHTML = `
                    <div class="petCardBg"></div>
                    <div class="closeBtn" onclick="deletePet(${pet.petID})">×</div>
                    <div class="petPicCon">
                        <img src="${pet.imageDirectory}" alt="${pet.name}" onerror="this.src='../assets/images/homeImages/petPics/default-pet.jpg'">
                    </div>
                    <div class="petDetails">
                        <p class="petName">${pet.name}</p>
                        <p class="petGender">${gender}</p>
                        <p class="petType">${pet.breed}, ${ageText}</p>
                    </div>
                    <div class="adminButtons">
                        <div class="editBtn" onclick="editPet(${pet.petID})">
                            <p>Update</p>
                        </div>
                    </div>
                `;
                
                petsList.appendChild(petCard);
            });
        }

        function editPet(petId) {
            window.location.href = `updateAnimal.php?petId=${petId}`;
        }

        function deletePet(petId) {
            if (!confirm('Are you sure you want to delete this pet? This action cannot be undone.')) {
                return;
            }

            fetch('../delete-pet.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ petId: petId, csrfToken: window.__csrfToken || '' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    jbFlash('Pet deleted successfully!', 'success');
                    location.reload();
                } else {
                    showToast('Failed to delete pet: ' + (data.message || 'Unknown error'), "error");
                }
            })
            .catch(err => {
                showToast('Error deleting pet: ' + err.message, "error");
            });
        }
    </script>
</body>
</html>