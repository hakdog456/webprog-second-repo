<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/assets/js/load-pet-header.js'); ?>"></script>
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/user-stage-router.js?v=<?php echo filemtime(__DIR__ . '/assets/js/user-stage-router.js'); ?>"></script>
        <script defer src="assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/assets/js/load-pet-header.js'); ?>"></script>

    <title>Meet and Greet - Jurassic Bark</title>
    <style>

        body{
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 0;
        }
        
        .details-container {
            position: relative; /* stacking context for pseudo-element */
            overflow: hidden; /* clip the pseudo-element to rounded corners */
            background: transparent; /* actual color drawn by ::before */
            border: 1px solid rgba(0, 0, 0, 0.354);
            padding: 15px 15px 35px 50px;
            border-radius: 50px;
            position: relative;
            width: min(1262px, 100%);
            margin: 0 auto;
            max-height: 1262px;
            max-width: 1262px;
            height: min(1262px, 100%);
        }

        .details-container::before {
            content: "";
            position: absolute;
            inset: 0; /* fill the container */
            background: rgba(68, 78, 39, 0.5); /* original container color */
            mix-blend-mode: overlay; /* blend with page background */
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        .section-title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 35px;
            color: #6b4423;
            font-weight: 400;
            letter-spacing: 0.5px;;
            font-family: "Slackey";
        }

        .detail-row {
            display: grid;
            grid-template-columns: minmax(0, 100px) minmax(0, 524px);
            column-gap: 20px; 
            margin-bottom: -2px; 
            font-size: 24px;
            color: #3d2f1f;
            line-height: 1.6;
            align-items: start;
        }

        .detail-label {
            
            display: block; 
        }

        .detail-value {
            font-weight: 600;
            display: block; 
            word-break: break-word; 
        }

        @media (max-width: 700px) {
            .detail-row {
                grid-template-columns: 1fr; 
            }
            .detail-value { margin-top: 4px; }
        }
    </style>
</head>
<body>
            <?php include __DIR__ . '/../includes/partials/nav.php'; ?>

    
    <div class="container">
        <!-- Space for header, pet info, and progress tracker -->
        
        <div class="header-section">
            <div class="pet-header">
                <div class="pet-image">
                </div>
                <div class="pet-info">

                </div>
            </div>
            <div class="progress-column">
                <div class="progress-tracker">

                    <div class="progress-item active">
                        <div class="progress-step">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="assets/images/svgs/application_placed.svg" class="progress-icon" alt="Application Placed">

                        <div class="progress-meta">
                            <div class="progress-label">Application Placed</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                    <div class="progress-connector">
                        <svg width="100%" height="2" viewBox="0 0 100 2" preserveAspectRatio="none" aria-hidden="true"
                            focusable="false">
                            <line x1="0" x2="100" y1="1" y2="1" stroke="#3d2f1f" stroke-width="1" stroke-linecap="round" />
                        </svg>
                    </div>


                    <div class="progress-item active current">
                        <div class="progress-step">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="assets/images/svgs/meet_and_greet.svg" class="progress-icon" alt="Meet and Greet">

                        <div class="progress-meta">
                            <div class="progress-label">Meet and Greet</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                    <div class="progress-connector">
                        <svg width="100%" height="2" viewBox="0 0 100 2" preserveAspectRatio="none" aria-hidden="true"
                            focusable="false">
                            <line x1="0" x2="100" y1="1" y2="1" stroke="#3d2f1f" stroke-width="1" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="progress-item">
                        <div class="progress-step">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="assets/images/svgs/ready_for_adoption.svg" class="progress-icon" alt="Decision Made">

                        <div class="progress-meta">
                            <div class="progress-label">Ready for Adoption</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                    <div class="progress-connector">
                        <svg width="100%" height="2" viewBox="0 0 100 2" preserveAspectRatio="none" aria-hidden="true"
                            focusable="false">
                            <line x1="0" x2="100" y1="1" y2="1" stroke="#3d2f1f" stroke-width="1" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="progress-item">
                        <div class="progress-step">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="assets/images/svgs/adopted.svg" class="progress-icon" alt="Adoption Finalized">

                        <div class="progress-meta">
                            <div class="progress-label">Adopted</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                </div>
                <div class="status-message" id="mg-status">Loading…
            </div>
            </div>
        </div>


        <div class="details-container">
            <h3 class="section-title">Meet and Greet Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value" id="mg-date">Loading…</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Time:</span>
                <span class="detail-value" id="mg-time">Loading…</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Location:</span>
                <span class="detail-value" id="mg-location">Loading…</span>
            </div>
        </div>

        <script>
        (() => {
            const dateEl = document.getElementById('mg-date');
            const timeEl = document.getElementById('mg-time');
            const locationEl = document.getElementById('mg-location');
            const statusEl = document.getElementById('mg-status');
            const fallbackText = 'To be decided by admin';

            // Resolve the current pet's name the same way load-pet-header.js
            // does (cached selectedPet if it matches the URL petId, else the
            // pets API) so the banner never shows a hardcoded name.
            const resolvePetName = async () => {
                const petID = new URLSearchParams(window.location.search).get('petId')
                    || new URLSearchParams(window.location.search).get('petID')
                    || localStorage.getItem('petID');
                try {
                    const cached = localStorage.getItem('selectedPet');
                    if (cached && petID) {
                        const pet = JSON.parse(cached);
                        if ((pet.petId == petID || pet.petID == petID) && pet.name) return pet.name;
                    }
                    if (petID) {
                        const res = await fetch('../ourAnimals.php?json=1&includeAdopted=1');
                        const pets = await res.json();
                        const pet = pets.find(p => p.petId == petID || p.petID == petID);
                        if (pet && pet.name) return pet.name;
                    }
                } catch (e) {
                    console.warn('Could not resolve pet name', e);
                }
                return 'the pet';
            };

            // Only claim the meet and greet "has been set" when the admin
            // actually scheduled one. submit-application.php auto-stamps
            // meetGreetDateTime = dateTimeCreated on apply, so a date equal
            // to the creation time is NOT a real booking; and this page is
            // also routed to while the transaction is still 'Application
            // Placed', where nothing is scheduled at all.
            const setStatusMessage = (petName, hasMeet, pending) => {
                if (hasMeet) {
                    statusEl.textContent = `Your meet and greet with ${petName} has been set!`;
                } else if (pending) {
                    statusEl.textContent = `Your meet and greet with ${petName} is being scheduled — the admin is still deciding the date and details.`;
                } else {
                    statusEl.textContent = `Your meet and greet with ${petName} is yet to be scheduled — we'll update this page once the admin sets a date.`;
                }
            };

            const fillFields = (tx) => {
                if (!tx) return;
                let meet = tx.meetGreetDateTime || '';
                let location = tx.location || '';

                // If evaluation has meet and greet info, prefer it when fields are empty.
                const evalData = typeof tx.evaluation === 'string'
                    ? JSON.parse(tx.evaluation || '{}')
                    : (tx.evaluationDecoded || tx.evaluation || {});
                if (!meet && evalData && evalData.meetAndGreet && evalData.meetAndGreet.date) {
                    meet = evalData.meetAndGreet.date;
                }
                if (!location && evalData && evalData.meetAndGreet && evalData.meetAndGreet.location) {
                    location = evalData.meetAndGreet.location;
                }

                let dateText = fallbackText;
                let timeText = fallbackText;
                if (meet) {
                    const [d, t] = meet.split(' ');
                    dateText = d || fallbackText;
                    if (t) {
                        const [hh, mm] = t.split(':');
                        timeText = (hh && mm) ? `${hh}:${mm}` : t;
                    }
                }

                dateEl.textContent = dateText;
                timeEl.textContent = timeText;
                locationEl.textContent = location || fallbackText;
            };

            const loadMeetGreet = async () => {
                let petName = 'the pet';
                let hasMeet = false;
                let pending = false; // transaction in the M&G stage but no real date yet
                try {
                    const status = encodeURIComponent('Meet and Greet Scheduled');
                    const res = await fetch(`ensure-transaction-by-status.php?status=${status}`);
                    const text = await res.text();
                    const data = text ? JSON.parse(text) : null;
                    if (!data || !data.success || !data.transaction) {
                        console.warn('No meet and greet transaction found');
                        dateEl.textContent = fallbackText;
                        timeEl.textContent = fallbackText;
                        locationEl.textContent = fallbackText;
                    } else {
                        const tx = data.transaction;
                        fillFields(tx);
                        pending = true;
                        const evalData = typeof tx.evaluation === 'string'
                            ? JSON.parse(tx.evaluation || '{}')
                            : (tx.evaluationDecoded || tx.evaluation || {});
                        const evalDate = evalData && evalData.meetAndGreet && evalData.meetAndGreet.date;
                        // apply auto-stamps meetGreetDateTime ~at creation time
                        // (server/DB clocks can skew hours apart, so compare
                        // instead of matching); a REAL booking is a future date.
                        const isFutureDate = tx.meetGreetDateTime && tx.dateTimeCreated
                            && (Date.parse(String(tx.meetGreetDateTime).replace(' ', 'T'))
                                - Date.parse(String(tx.dateTimeCreated).replace(' ', 'T'))) > 60000;
                        hasMeet = Boolean((tx.meetGreetDateTime && isFutureDate) || evalDate);
                    }
                } catch (err) {
                    console.error('Failed to load meet and greet details', err);
                    dateEl.textContent = fallbackText;
                    timeEl.textContent = fallbackText;
                    locationEl.textContent = fallbackText;
                }
                petName = await resolvePetName();
                setStatusMessage(petName, hasMeet, pending);
            };

            loadMeetGreet();
        })();
        </script>

            </div>

        <div style="position:fixed; bottom:20px; right:20px; display:flex; gap:2px; align-items:center; z-index:9999;">
        <a href="admin-review.php" aria-label="Page 1" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">1</a>
        <a href="meet-and-greet-schedule.php" aria-label="Page 2" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">2</a>
        <a href="meet-and-greet-evaluation.php" aria-label="Page 3" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">3</a>
        <a href="admin-ready-for-adoption.php" aria-label="Page 4" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">4</a>
        <a href="admin-ready-for-adoption-confirmation.php" aria-label="Page 5" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">5</a>

    </div>
    <div style="position:fixed; bottom:40px; right:20px; display:flex; gap:2px; align-items:center; z-index:9999;">
        <a href="user-application-page.php" aria-label="Page 1" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">1</a>
        <a href="meet-greet-page.php" aria-label="Page 2" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">2</a>
        <a href="payment-page.php" aria-label="Page 3" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">3</a>
        <a href="user-adopted.php" aria-label="Page 4" style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; text-decoration:none; color:#fff; background:#6e6e6e; font-weight:600; font-size:14px; box-shadow:0 4px 10px rgba(0,0,0,0.12);">4</a>
    </div>

         <?php include __DIR__ . '/../includes/partials/footer.php'; ?>


    

        <!-- Space for footer -->
    </div>
<script defer src="assets/js/progress-tracker.js?v=<?php echo filemtime(__DIR__ . '/assets/js/progress-tracker.js'); ?>"></script>
</body>
</html>