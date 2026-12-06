<?php require_once __DIR__ . '/../../includes/bootstrap.php'; require_admin_page(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/global-application-styles.css">
    <title>Jurassic Bark - Ready for Adoption</title>
    <link rel="stylesheet" href="../assets/css/globalFooterNav.css">
    <script defer src="../assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/global.js'); ?>"></script>
    <script defer src="../assets/js/admin-ready-for-adoption.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/admin-ready-for-adoption.js'); ?>"></script>
    <script async src="../assets/js/check-if-admin.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/check-if-admin.js'); ?>"></script>
    <script defer src="../assets/js/admin-stage-router.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/admin-stage-router.js'); ?>"></script>
        <script defer src="../assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/load-pet-header.js'); ?>"></script>

    <style>
        
        body{
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 0;
        }

        .admin-payment-container {
            position: relative;
            overflow: hidden;
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.354);
            padding: 25px 15px 35px 50px;
            border-radius: 50px;
            position: relative;
            width: min(1262px, 100%);
            margin: 0 auto;
            max-height: 1262px;
            max-width: 1262px;
            height: min(212px, 100%);
        }


        .admin-payment-container::before {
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
            font-size: 23px;
            margin-bottom: 10px;
            color: #6b4423;
            font-weight: 400;
            letter-spacing: 0.5px;;
            font-family: "Slackey";
        }

        .detail-row {
            display: grid;
            grid-template-columns: minmax(0, 100px) minmax(0, 374px);
            column-gap: 0px; 
            margin-bottom: 6px; 
            font-size: 24px;
            color: #3d2f1f;
            line-height: 1;
            align-items: start;
        }

        .detail-label {
            font-size: 24px;
            
            display: block; 
        }

        .detail-value {
            font-size: 24px;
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

        .btn {
            font-family: inherit;
            font-size: 24px;
            padding: 10px 22px;
            border-radius: 100px;
            border: 1.5px solid #3d2f1f;
            background: rgba(163, 136, 107, 0.271);
            color: #3d2f1f;
            cursor: pointer;
            transition: background 160ms ease, border-color 120ms ease, color 120ms ease, transform 120ms ease;
            width: min(193px, 100%);
            height: min(61px, 100%);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #3d2f1f;
            border-color: #3d2f1f;
        }


        .btn-secondary {
            background: #a46345cb;
            color: #3d2f1f;
            border-color: #3d2f1f;
        }

        .btn-primary:hover {
            background: rgba(32, 27, 21, 0.271);
        }

        .btn-secondary:hover {
            background: rgba(135, 74, 46, 0.9); 
        }
    </style>
</head>
<body>
            <?php $navBase = '../'; include __DIR__ . '/../../includes/partials/nav.php'; ?>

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

                        <img src="../assets/images/svgs/application_placed.svg" class="progress-icon" alt="Application Placed">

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

                        <img src="../assets/images/svgs/meet_and_greet.svg" class="progress-icon" alt="Meet and Greet">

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

                    <div class="progress-item active current">
                        <div class="progress-step">
                            <div class="progress-circle"></div>
                        </div>

                        <img src="../assets/images/svgs/ready_for_adoption.svg" class="progress-icon" alt="Decision Made">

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

                        <img src="../assets/images/svgs/adopted.svg" class="progress-icon" alt="Adoption Finalized">

                        <div class="progress-meta">
                            <div class="progress-label">Adopted</div>
                            <div class="progress-date">—</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="admin-payment-container">
            <h3 class="section-title">Payment Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value"></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Total:</span>
                <span class="detail-value"></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value">Unpaid</span>
            </div>
        </div>

        <div class="form-actions-wrapper">
            <div class="form-actions">
                <button type="button" class="btn btn-primary">Approve</button>
                <button type="button" class="btn btn-secondary">Refund</button>
            </div>
        </div>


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
        <!-- Space for footer -->
    </div>
         <?php include __DIR__ . '/../../includes/partials/footer.php'; ?>

<script defer src="../assets/js/progress-tracker.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/progress-tracker.js'); ?>"></script>
</body>
</html>