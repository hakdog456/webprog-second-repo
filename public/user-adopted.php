<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <title>Payment - Bark Twain Adoption</title>
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/assets/js/load-pet-header.js'); ?>"></script>
    <script defer src="assets/js/user-stage-router.js?v=<?php echo filemtime(__DIR__ . '/assets/js/user-stage-router.js'); ?>"></script>

    <style>

        body{
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        
        .adoption-container {
            position: relative;
            overflow: hidden;
            background: transparent;        
            border: 1px solid rgba(0, 0, 0, 0.354);
            /* responsive padding: top/bottom and left/right scale down on narrow screens */
            padding: clamp(12px, 2.5vw, 35px) clamp(12px, 3vw, 50px);
            border-radius: 40px;
            position: relative;
            width: min(1262px, 100%);
            /* reduce top/bottom margin as width decreases */
            margin: clamp(8px, 2vh, 18px) auto;
            max-height: 1262px;
            max-width: 1262px;
            height: auto;
            box-sizing: border-box;
        }

        /* Tablet: gently reduce padding/margin and radius so the container breathes on smaller screens */
        @media (max-width: 900px) {
            .admin-ready-final-container {
                padding: clamp(10px, 2.8vw, 22px) clamp(10px, 3.2vw, 36px);
                border-radius: 28px;
                margin: clamp(6px, 2vh, 14px) auto;
            }
            .verify-text { font-size: clamp(22px, 3.2vw, 32px); margin-bottom: 28px; }
        }

        /* Mobile: compact padding/margin so content fits comfortably */
        @media (max-width: 520px) {
            .admin-ready-final-container {
                padding: clamp(8px, 4vw, 14px) clamp(8px, 4.5vw, 14px);
                border-radius: 20px;
                margin: 10px auto;
            }
            .verify-text { font-size: clamp(18px, 4.5vw, 22px); margin-bottom: 18px; }
        }


        .adoption-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }
        

        .section-title {
            text-align: center;
            font-size: 38px;
            margin-bottom: 10px;
            color: #6b4423;
            font-weight: 400;
            letter-spacing: 0.5px;;
            font-family: "Slackey";
        }

        .adoption-text {
            font-size: 24px;
            color: #4a3728;
            margin-top: 20px;
            margin-bottom: 40px;
            text-align: center;
            font-style: italic;
        }

        .form-actions-wrapper {
            width: min(1262px, 100%);
            max-width: 1262px;
            margin: 18px auto 0; 
            box-sizing: border-box;
            padding: 0 15px; 
        }

        .form-actions {
            display: flex;
            justify-content: flex-end; 
            gap: 12px;
            align-items: center;
        }

        /* Tablet: center the action buttons */
        @media (max-width: 900px) {
            .form-actions {
                justify-content: center;
            }
        }

        /* Mobile: center and stack the action buttons for better touch targets */
        @media (max-width: 520px) {
            .form-actions {
                justify-content: center;
                flex-direction: column;
                gap: 10px;
            }

            .section-title { font-size: clamp(28px, 4vw, 38px); }
            .btn { width: 100%; max-width: 320px; }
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


                    <div class="progress-item active">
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

                    <div class="progress-item active">
                        <div class="progress-step ">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="assets/images/svgs/ready_for_adoption.svg" class="progress-icon" alt="Decision Made">

                        <div class="progress-meta">
                            <div class="progress-label">Decision Made</div>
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

                        <img src="assets/images/svgs/adopted.svg" class="progress-icon" alt="Adoption Finalized">

                        <div class="progress-meta">
                            <div class="progress-label">Adopted</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                </div>
                <div class="status-message">Adoption process complete!</div> </div>
            </div>

            <div class="adoption-container">
                <div class="section-title">Congratulations!</div>
                <p class="adoption-text"> Adoption complete. You have started your tale with <span data-pet-name>your pet</span>!</p>
            </div>
            </div>
        </div>


        <!-- Space for footer -->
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

    </div>
<script defer src="assets/js/progress-tracker.js?v=<?php echo filemtime(__DIR__ . '/assets/js/progress-tracker.js'); ?>"></script>
</body>
</html>