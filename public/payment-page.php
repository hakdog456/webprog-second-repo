<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
        <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/payment-page.js?v=<?php echo filemtime(__DIR__ . '/assets/js/payment-page.js'); ?>"></script>
    <script defer src="assets/js/user-stage-router.js?v=<?php echo filemtime(__DIR__ . '/assets/js/user-stage-router.js'); ?>"></script>
        <script defer src="assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/assets/js/load-pet-header.js'); ?>"></script>


    <title>Payment - Jurassic Bark</title>
    <style>

                body{
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 0;
        }

        .payment-container {
            position: relative; /* stacking context for pseudo-element */
            overflow: hidden; /* clip the pseudo-element to rounded corners */
            background: transparent; /* actual color drawn by ::before */
            border: 1px solid rgba(0, 0, 0, 0.354);
            padding: 35px 15px 35px 60px;
            border-radius: 50px;
            position: relative;
            
            width: min(1262px, 100%);
            max-width: 1262px;
            /* height is content-driven: a fixed 637px box + overflow:hidden
               clipped the footer (Pay button) once the sandbox notice was
               added. min-height keeps the original look, overflow can grow. */
            min-height: 637px;
            margin: 0 auto 40px;
        }

        .payment-container::before {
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
            font-size: 23px;
            margin-bottom: 15px;
            color: #6b4423;
            font-weight: 400;
            letter-spacing: 0.5px;;
            font-family: "Slackey";
        }

        .payment-methods {
            display: grid;
            
            grid-template-columns: repeat(3, 304px);
            gap: 25px;
            margin: 0 auto 35px;
            justify-content: center; 
        }

        .payment-method {
            background: rgba(180, 170, 140, 0);
            
            width: min(304px, 100%);
            height: 185px;
            padding: 20px;
            border-radius: 42px;
            border: 2px solid #5a4a3a;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-sizing: border-box;
        }

        
        @media (max-width: 980px) {
            .payment-methods {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 16px;
            }
            .payment-method {
                width: 100%;
                height: auto;
                padding: 16px;
            }
        }

        .payment-method.active {
            background: rgba(120, 130, 100, 0.7);
            border-color: #3d2f1f;
        }

        .payment-method:hover {
            background: rgba(160, 150, 120, 0.3);
        }

        .payment-icon {
            width: 50px;
            height: 50px;
            color: #4a3728;
        }

        .payment-label {
            font-size: 24px;
            font-weight: bold;
            color: #3d2f1f;
        }

        .form-row {
            display: grid;
            gap: 65px;
            margin-bottom: 25px;
        }

        .form-row-2 {
            grid-template-columns: 1fr 0.7fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 24px;
            font-weight: bold;
            color: #4a3728;
        }

        .form-group input {
            padding: 14px 20px;
            border: 2px solid #5a4a3a;
            border-radius: 25px;
            background: rgba(238, 232, 213, 0);
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #3d2f1f;
        }

        
        .w-579 { width: min(100%, 579px); height: 57px; box-sizing: border-box; }
        .w-407 { width: min(100%, 407px); height: 57px; box-sizing: border-box; }

        .form-group input:focus {
            outline: none;
            background: rgba(238, 232, 213, 0.7);
            border-color: #3d2f1f;
        }

        .payment-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 25px;
            margin-top: 0px;
            margin-right: 50px;
        }

        .total-section {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #3d2f1f;
        }

        .total-section span:last-child {
            font-size: 24px;
            margin-right: 10px;
        }

        .total-section span {
            font-size: 24px;
            margin-right: 60px;
        }

        .pay-button {
            padding: 14px 50px;
            border: 2px solid #5a4a3a;
            border-radius: 35px;
            background: rgba(193, 192, 150, 0);
            font-family: 'Courier New', monospace;
            font-size: 24px;
            font-weight: bold;
            color: #3d2f1f;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pay-button:hover {
            background: rgba(160, 150, 120, 0.9);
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

                    <div class="progress-item active current">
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
                <div class="status-message">Your meet-and-greet went great! Let's finalize your pet adoption.
            </div>
            </div>
        </div>

        <div class="payment-container">
            <!-- Sandbox notice: no real payment gateway is wired up. The
                 amount is taken from the database and the transaction is
                 marked Paid locally. Remove this notice only when a real
                 gateway (with keys kept OUT of the repo) is integrated. -->
            <div class="sandbox-notice" role="note" style="background:#fff4d6; border:1px solid #e0b400; color:#6b5300; padding:10px 14px; border-radius:8px; margin-bottom:18px; font-size:14px; text-align:center;">
                <strong>Test mode</strong> — this is a demo checkout. No real payment is processed and no card details are stored or sent anywhere.
            </div>
            <h3 class="section-title">Payment Method</h3>
            
            <div class="payment-methods">
                <div class="payment-method">
                    <img src="assets/images/svgs/credit_card.svg" class="payment-icon" viewBox="0 0 24 24" alt="Credit card payment option">
                    <div class="payment-label">Credit Card</div>
                </div>
                
                <div class="payment-method">
                    <img src="assets/images/svgs/gcash.svg" class="payment-icon" viewBox="0 0 24 24" fill="none" alt="GCash payment option">
                    <div class="payment-label">GCash</div>
                </div>
                
                <div class="payment-method">
                    <img src="assets/images/svgs/bank_transfer.svg" class="payment-icon" viewBox="0 0 24 24" fill="none" alt="Bank transfer payment option">
                    <div class="payment-label">Bank Transfer</div>
                </div>
            </div>

            <div class="form-row form-row-2">
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" class="w-579" placeholder="1234 5678 9012 3456" aria-label="Card number">
                </div>
                <div class="form-group">
                    <label>Expiry Date</label>
                    <input type="text" class="w-407" placeholder="MM/YY" aria-label="Card expiry date">
                </div>
            </div>

            <div class="form-row form-row-2">
                <div class="form-group">
                    <label>Card Holder Name</label>
                    <input type="text" class="w-579" placeholder="John Doe" aria-label="Cardholder name">
                </div>
                <div class="form-group">
                    <label>CVV</label>
                    <input type="text" class="w-407" placeholder="123" aria-label="Card verification code">
                </div>
            </div>

            <div class="payment-footer">
                <div class="total-section">
                    <span>Total</span>
                    <span>₱1000.00</span>
                </div>
                <button class="pay-button">Pay</button>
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
     <?php include __DIR__ . '/../includes/partials/footer.php'; ?>


     


<script defer src="assets/js/progress-tracker.js?v=<?php echo filemtime(__DIR__ . '/assets/js/progress-tracker.js'); ?>"></script>
</body>
</html>