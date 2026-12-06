<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_admin_page(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | Update Animal</title>
    <link rel="stylesheet" href="../assets/css/global-application-styles.css">
    <link rel="stylesheet" href="../assets/css/globalFooterNav.css">
    <style>
        body {
            background: #DEDCCA;
            font-family: "Chakra Petch", sans-serif;
            color: #223125;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
            position: relative;
        }

        .formContainer {
            width: 87%;
            max-width: 1200px;
            background: rgba(224, 215, 195, 0.8);
            border: 2px solid #444E27;
            border-radius: 50px;
            padding: 60px;
            margin: 40px 0;
            position: relative;
        }

        .formBg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: #444E27;
            mix-blend-mode: overlay;
            border-radius: 50px;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .formTitle {
            font-size: 48px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
        }

        .formContent {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .imageSection {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .imageUploadBox {
            width: 100%;
            aspect-ratio: 1;
            border: 2px dashed #444E27;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .imageUploadBox img.preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .imageUploadBox .placeholder {
            text-align: center;
            color: #444E27;
        }

        .imageUploadBox .placeholder svg {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }

        .detailsSection {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .formGroup {
            display: flex;
            flex-direction: column;
        }

        .formGroup label {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .formGroup input,
        .formGroup select,
        .formGroup textarea {
            padding: 12px 20px;
            border: 1px solid #444E27;
            border-radius: 100px;
            background: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            outline: none;
        }

        .formGroup textarea {
            border-radius: 25px;
            resize: vertical;
            min-height: 120px;
        }

        .formGroup input:focus,
        .formGroup select:focus,
        .formGroup textarea:focus {
            background: rgba(255, 255, 255, 0.9);
        }

        .checkboxGroup {
            display: flex;
            gap: 30px;
            align-items: center;
            margin-top: 8px;
        }

        .checkboxGroup label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
        }

        .checkboxGroup input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .formActions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .submitBtn, .cancelBtn {
            padding: 15px 60px;
            border: 1px solid #444E27;
            border-radius: 100px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submitBtn {
            background: #444E27;
            color: #E0D7C3;
        }

        .submitBtn:hover {
            background: #556339;
            transform: translateY(-2px);
        }

        .cancelBtn {
            background: #E0D7C3;
            color: #444E27;
        }

        .cancelBtn:hover {
            background: #d0c0b3;
            transform: translateY(-2px);
        }

        .loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loadingOverlay p {
            color: white;
            font-size: 24px;
            background: #444E27;
            padding: 20px 40px;
            border-radius: 10px;
        }

        @media only screen and (max-width: 1000px) {
            .formContainer {
                padding: 40px;
            }

            .formContent {
                grid-template-columns: 1fr;
            }

            .formTitle {
                font-size: 36px;
            }
        }

        @media only screen and (max-width: 730px) {
            .formContainer {
                padding: 20px;
                border-radius: 25px;
            }

            .formTitle {
                font-size: 28px;
            }

            .formGroup label {
                font-size: 16px;
            }

            .submitBtn, .cancelBtn {
                padding: 12px 40px;
                font-size: 18px;
            }
        }
    </style>
    <script defer src="../assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/global.js'); ?>"></script>
    <script defer src="../assets/js/check-if-admin.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/check-if-admin.js'); ?>"></script>
</head>
<body>

    <?php $navOurAnimalsHref = 'adminAnimals.php'; $navBase = '../'; include __DIR__ . '/../../includes/partials/nav.php'; ?>


    <!-- UPDATE ANIMAL FORM -->
    <div class="formContainer">
        <div class="formBg"></div>
        <h1 class="formTitle">Update Animal</h1>
        
        <form id="updateAnimalForm" class="formContent">
            <input type="hidden" id="csrfToken" name="csrf_token" value="">
            <input type="hidden" id="petId" name="petId">
            <input type="hidden" id="currentImagePath" name="currentImagePath">
            
            <div class="imageSection">
                <div class="imageUploadBox" onclick="document.getElementById('imageInput').click()">
                    <img class="preview" id="imagePreview">
                    <div class="placeholder" id="placeholder" style="display: none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                        <p>Add Image</p>
                    </div>
                </div>
                <input type="file" id="imageInput" accept="image/*" style="display: none;">
            </div>

            <div class="detailsSection">
                <div class="formGroup">
                    <label>Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="formGroup">
                    <label>Breed:</label>
                    <input type="text" id="breed" name="breed" required>
                </div>

                <div class="formGroup">
                    <label>Age:</label>
                    <input type="number" id="age" name="age" min="0" required>
                </div>

                <div class="formGroup">
                    <label>Gender:</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="formGroup">
                    <label>Type:</label>
                    <select id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Small Animal">Small Animal</option>
                    </select>
                </div>

                <div class="formGroup">
                    <label>Coat Length:</label>
                    <select id="coatLength" name="coatLength">
                        <option value="">Select Coat Length</option>
                        <option value="Short">Short</option>
                        <option value="Medium">Medium</option>
                        <option value="Long">Long</option>
                    </select>
                </div>

                <div class="formGroup">
                    <label>Color:</label>
                    <input type="text" id="color" name="color">
                </div>

                <div class="formGroup">
                    <label>Price (₱):</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>
                </div>

                <div class="formGroup">
                    <label>Medical Status:</label>
                    <div class="checkboxGroup">
                        <label>
                            <input type="checkbox" id="vaccinated" name="vaccinated">
                            Vaccinated
                        </label>
                        <label>
                            <input type="checkbox" id="spayedNeutered" name="spayedNeutered">
                            Spayed/Neutered
                        </label>
                    </div>
                </div>

                <div class="formGroup">
                    <label>Description:</label>
                    <textarea id="personality" name="personality" placeholder="Tell us about this pet's personality..."></textarea>
                </div>
            </div>

            <div class="formActions">
                <button type="submit" class="submitBtn">Update</button>
                <button type="button" class="cancelBtn" onclick="window.location.href='adminAnimals.php'">Cancel</button>
            </div>
        </form>
    </div>

    <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>


    <script>
        let imageChanged = false;

        // Load the CSRF token from the server and put it in the form.
        // The server refuses ../update-pet.php POSTs without it.
        fetch('../csrf-token.php')
            .then(r => r.json())
            .then(data => {
                document.getElementById('csrfToken').value = data.token;
            })
            .catch(() => {});

        // Load pet data on page load
        document.addEventListener('DOMContentLoaded', async () => {
            const urlParams = new URLSearchParams(window.location.search);
            const petId = urlParams.get('petId');

            if (!petId) {
                showToast('No pet ID provided', "error");
                window.location.href = 'adminAnimals.php';
                return;
            }

            try {
                const response = await fetch(`../get-pet.php?petId=${petId}`);
                const result = await response.json();

                if (result.success && result.pet) {
                    populateForm(result.pet);
                } else {
                    showToast('Failed to load pet data', "error");
                    window.location.href = 'adminAnimals.php';
                }
            } catch (error) {
                jbFlash('Error loading pet: ' + error.message, "error");
                window.location.href = 'adminAnimals.php';
            }
        });

        function populateForm(pet) {
            document.getElementById('petId').value = pet.petID;
            document.getElementById('name').value = pet.name;
            document.getElementById('breed').value = pet.breed;
            document.getElementById('age').value = pet.age;
            document.getElementById('type').value = pet.type;
            document.getElementById('price').value = pet.price;
            document.getElementById('currentImagePath').value = pet.imageDirectory;

            // Show current image
            if (pet.imageDirectory) {
                document.getElementById('imagePreview').src = pet.imageDirectory;
                document.getElementById('imagePreview').style.display = 'block';
            }

            // Parse and populate details
            let details = {};
            try {
                details = JSON.parse(pet.details);
            } catch (e) {
                console.error('Failed to parse details');
            }

            if (details.gender) document.getElementById('gender').value = details.gender;
            if (details.coat_length) document.getElementById('coatLength').value = details.coat_length;
            if (details.color) document.getElementById('color').value = details.color;
            if (details.vaccinated !== undefined) document.getElementById('vaccinated').checked = details.vaccinated;
            if (details.spayed_neutered !== undefined) document.getElementById('spayedNeutered').checked = details.spayed_neutered;
            if (details.personality) document.getElementById('personality').value = details.personality;
        }

        // Image preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                imageChanged = true;
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                    document.getElementById('placeholder').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });

        // Form submission
        document.getElementById('updateAnimalForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData();
            
            formData.append('petId', document.getElementById('petId').value);
            formData.append('name', document.getElementById('name').value);
            formData.append('breed', document.getElementById('breed').value);
            formData.append('age', document.getElementById('age').value);
            formData.append('type', document.getElementById('type').value);
            formData.append('price', document.getElementById('price').value);

            // Only append image if it was changed
            if (imageChanged) {
                const imageFile = document.getElementById('imageInput').files[0];
                if (imageFile) {
                    formData.append('image', imageFile);
                }
            } else {
                formData.append('currentImagePath', document.getElementById('currentImagePath').value);
            }

            // Details object
            const details = {
                gender: document.getElementById('gender').value,
                coat_length: document.getElementById('coatLength').value || null,
                color: document.getElementById('color').value || null,
                vaccinated: document.getElementById('vaccinated').checked,
                spayed_neutered: document.getElementById('spayedNeutered').checked,
                personality: document.getElementById('personality').value || null
            };
            formData.append('details', JSON.stringify(details));

            // CSRF token from the hidden field (server rejects POSTs without it)
            formData.append('csrf_token', document.getElementById('csrfToken').value);

            try {
                const response = await fetch('../update-pet.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Pet updated successfully!', "success");
                    window.location.href = 'adminAnimals.php';
                } else {
                    showToast('Failed to update pet: ' + (result.message || 'Unknown error'), "error");
                }
            } catch (error) {
                showToast('Error updating pet: ' + error.message, "error");
            }
        });
    </script>
</body>
</html>