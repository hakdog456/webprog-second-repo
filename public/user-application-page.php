<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark - Adoption Application</title>
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/load-pet-header.js?v=<?php echo filemtime(__DIR__ . '/assets/js/load-pet-header.js'); ?>"></script>
    <script defer src="assets/js/submit-application.js?v=<?php echo filemtime(__DIR__ . '/assets/js/submit-application.js'); ?>"></script>
    <script defer src="assets/js/user-stage-router.js?v=<?php echo filemtime(__DIR__ . '/assets/js/user-stage-router.js'); ?>"></script>
    <!-- <style>
        
        body{
            display: flex;
            align-items: center;
            flex-direction: column;
            position: relative;
            padding-bottom: 0;
        }

        /* form container: draw blended panel via ::before so children don't get blended */
        .form-container {
            position: relative;
            overflow: hidden;
            background: transparent;
            border-radius: 50px;
            border: 1px solid rgba(0, 0, 0, 0.354);
            /* responsive padding: vertical then horizontal; shrinks smoothly with viewport */
            padding: clamp(16px, 3.5vw, 35px) clamp(12px, 3vw, 50px);
            width: min(1262px, 100%);
            margin: 0 auto;
            max-width: 1262px;
            min-height: 100px;
            box-sizing: border-box;
        }

        .form-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(68, 78, 39, 0.5);
            mix-blend-mode: overlay;
            z-index: 0;
            pointer-events: none;
            border-radius: inherit;
        }

        /* Main page container: smooth, responsive outer padding so spacing decreases gradually */
        .container {
            max-width: 1500px;
            margin: 0 auto;
            position: relative; /* scope absolute-positioned decorations like the arrow */
            /* vertical then horizontal padding: shrinks smoothly with viewport */
            padding: clamp(12px, 3.2vw, 40px) clamp(10px, 2.5vw, 40px);
            box-sizing: border-box;
        }

        .form-container>* {
            position: relative;
            z-index: 1;
        }

        /* make the form a column flex container so children stack naturally
           and controls like the submit button can use align-self to position */
        .form-container > form {
            display: flex;
            flex-direction: column;
            align-items: stretch; /* ensure direct children (rows) stretch to full width */
        }

        /* Ensure each grid row fills the form width so inputs sized with
           percentage/min() can expand as intended. Some rows are given
           an inline max-width — keep that but allow the row to grow to
           the form width when no max is applied. */
        .form-row {
            width: 100%;
        }

        /* Make form groups take full width inside their grid cell so
           percentage-based input widths resolve against a known width. */
        .form-group {
            width: 100%;
        }

        /* inputs should be fully opaque — we don't want them blended with the page */
        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container input[type="tel"] {
            opacity: 1;
        }

        .section-title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 25px;
            margin-top: 35px;
            color: #6b4423;
            font-weight: bold;

            font-family: 'Slackey';
            letter-spacing: 0.3px;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        .form-row {
            display: grid;
            gap: 18px;
            margin-bottom: 18px;
        }

        .form-row-2-email-phone {
            grid-template-columns: 2fr 1.7fr;
        }

        .form-row-2 {
            grid-template-columns: 2fr 1.42fr;
        }

        .form-row-3 {
            grid-template-columns: 1fr 1fr 1.77fr;
        }

        .form-row-4 {
            grid-template-columns: 1fr 1fr 1fr 0.7fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 23px;
            font-weight: 500;
            color: #3d2f1f;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"] {
            padding: 11px 18px;
            border: 1px solid #3d2f1f;
            border-radius: 27px;
            background: rgba(238, 232, 213, 0.1);
            font-family: inherit;
            font-size: 12px;
            color: #3d2f1f;
        }

        .input-fixed {
            height: 57px;
            box-sizing: border-box;
            padding: 11px 18px;
            font-family: inherit;
            font-size: 12px;
            color: #3d2f1f;
            border: 1.5px solid #3d2f1f;
            border-radius: 100px;
            background: #ffffff;
            /* solid background so inputs remain readable */
            transition: background 160ms ease, border-color 120ms ease;
        }

        .w-302 {
            width: min(100%, 302px);
        }

        .w-305 {
            width: min(100%, 305px);
        }

        .w-188 {
            width: min(100%, 188px);
        }

        .w-519 {
            width: min(100%, 519px);
        }

        .w-638 {
            width: min(100%, 638px);
        }

        .w-1183 {
            width: min(100%, 1183px);
        }

        .w-695 {
            width: min(100%, 695px);
        }

        .w-470 {
            width: min(100%, 470px);
        }

        .w-323 {
            width: min(100%, 323px);
        }

        .w-753 {
            width: min(100%, 753px);
        }

        .form-group input::placeholder {
            color: rgba(61, 47, 31, 0.4);
        }

        .form-group input:focus,
        .input-fixed:focus {
            outline: none;
            background: transparent;
            border-color: #5a4a3a;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 0px;
            margin-top: 0px;
            padding-left: 70px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 12px;
        }


        .radio-option input[type="radio"],
        .radio-option input[type="checkbox"] {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            margin: 0;
            flex: 0 0 16px;
            display: inline-block;
            vertical-align: middle;
            border: 1px solid #3d2f1f;
            background: transparent;
            cursor: pointer;
        }


        .radio-option input[type="radio"] {
            border-radius: 50%;
        }

        .radio-option input[type="checkbox"] {
            border-radius: 4px;
        }


        .radio-option input[type="radio"]:checked {

            background-image: radial-gradient(circle, #3d2f1f 55%, transparent 56%);
            background-color: transparent;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 60% 60%;
            border-color: #3d2f1f;
        }

        .radio-option input[type="checkbox"]:checked {

            background-color: #3d2f1f;
            border-color: #3d2f1f;
        }

        .radio-option label {
            font-size: 24px;
            font-weight: normal;
            color: #3d2f1f;
        }

        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 0px;
            margin-top: 0px;
            padding-left: 70px;
        }


        .checkbox-group--centered {
            width: min(800px, 100%);
            margin-left: auto;
            margin-right: auto;
            padding-left: 0;
            align-items: flex-start;
        }

        .two-column-questions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .question-group {
            display: flex;
            flex-direction: column;
        }

        .question-label {
            font-size: 24px;
            font-weight: semibold;
            color: #3d2f1f;
            margin-bottom: 8px;
        }

        .three-column-questions {
            display: grid;

            grid-template-columns: 0.6fr 0.8fr 0.98fr;
            gap: 5px;
            align-items: start;
        }


        .other-reason-row {
            display: grid;
            grid-template-columns: 2fr 1.7fr;
            align-items: center;
            gap: 12px;
            margin-top: 6px;

        }

        .other-reason-row .radio-option {
            margin: 0;
        }

        .other-reason-row .input-fixed {
            background: rgba(238, 232, 213, 0.1);
            margin: 0;
        }
        /* Responsive adjustments: tablet and mobile */
        @media (max-width: 1024px) {
            .form-container {
                padding: 24px 18px;
                width: calc(100% - 36px);
            }
            /* collapse wide multi-column rows into two columns on tablet */
            .form-row-4 { grid-template-columns: 1fr 1fr; }
            .form-row-3 { grid-template-columns: 1fr 1fr; }
            .form-row-2, .form-row-2-email-phone { grid-template-columns: 1fr 1fr; }
            .three-column-questions { grid-template-columns: 1fr 1fr; }
            .two-column-questions { grid-template-columns: 1fr 1fr; }
            .input-fixed { width: 100%; box-sizing: border-box; }
            /* utility widths become full-width on tablet */
            .w-1183, .w-753, .w-695, .w-638, .w-519, .w-470, .w-323, .w-305, .w-302, .w-188 {
                width: 100%;
            }
        }

        @media (max-width: 560px) {
            .form-container {
                padding: 16px 14px;
                width: calc(100% - 28px);
            }
            /* stack everything on narrow screens */
            .form-row, .form-row-4, .form-row-3, .form-row-2, .form-row-2-email-phone, .three-column-questions, .two-column-questions {
                grid-template-columns: 1fr !important;
                gap: 12px;
            }
            .form-group { width: 100%; }
            .input-fixed { width: 100%; }
            .section-title { font-size: 20px; text-align: center; }
            .form-group label { font-size: 18px; }
            .checkbox-group--centered { padding-left: 0; width: 100%; }
        }

        /* submit arrow placed as the last element in the form and flows with document
           It will "hug" the right on wide screens by using margin-left:auto, and
           become a full-width, centered CTA on narrow screens. Avoid absolute so
           the button participates in layout and doesn't overlap content. */
        .form-container .submit-arrow {
            /* flow-based layout: place as the last element and push to the right */
            display: inline-flex;
            align-items: right;
            justify-content: right;
            /* place at the end of the form flow and push to the right */
            margin-top: clamp(12px, 2vw, 24px);
            align-self: flex-end; /* when the form is a column flex container */
            z-index: 1; /* above the ::before overlay (which is z-index:0) */
            background: transparent;
            border: none;
            padding: 8px;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }

        .form-container .submit-arrow:focus {
            outline: 2px solid rgba(61,47,31,0.2);
            outline-offset: 4px;
        }

        .form-container .submit-arrow .arrow-img {
            width: clamp(28px, 5vw, 48px);
            height: auto;
            display: block;
        }

        /* Narrow screens: make the button full-width and centered for easier tap target */
        @media (max-width: 560px) {
            .form-container .submit-arrow {
                display: flex;
                width: 100%;
                justify-content: center;
                margin-left: 0;
                margin-top: 12px;
                padding: 12px 0;
                border-radius: 18px;
                box-shadow: none;
                background: rgba(61,47,31,0.06);
                align-self: flex-end; /* when the form is a column flex container */
            }

            .form-container .submit-arrow .arrow-img {
                width: 36px;
            }
        }

    </style> -->
    <style>
        body {
    display: flex;
    align-items: center;
    flex-direction: column;
    position: relative;
    padding-bottom: 0;
    margin: 0;
}

.form-container {
    position: relative;
    overflow: hidden;
    background: transparent;
    border-radius: 50px;
    border: 1px solid rgba(0, 0, 0, 0.354);
    padding: 35px 50px;
    width: 100%;
    margin: 0 auto;
    max-width: 1262px;
    min-height: 100px;
    box-sizing: border-box;
}

.form-container::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(68, 78, 39, 0.5);
    mix-blend-mode: overlay;
    z-index: 0;
    pointer-events: none;
    border-radius: inherit;
}

.container {
    max-width: 1500px;
    margin: 0 auto;
    position: relative;
    padding: 40px;
    box-sizing: border-box;
    width: 100%;
}

.form-container > * {
    position: relative;
    z-index: 1;
}

.form-container > form {
    display: flex;
    flex-direction: column;
    align-items: stretch;
}

.form-row {
    width: 100%;
    display: grid;
    gap: 18px;
    margin-bottom: 18px;
}

.form-group {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-container input[type="text"],
.form-container input[type="email"],
.form-container input[type="tel"] {
    opacity: 1;
}

.section-title {
    text-align: center;
    font-size: 24px;
    margin-bottom: 25px;
    margin-top: 35px;
    color: #6b4423;
    font-weight: bold;
    font-family: 'Slackey', cursive;
    letter-spacing: 0.3px;
}

.section-title:first-child {
    margin-top: 0;
}

.form-row-2-email-phone {
    grid-template-columns: 2fr 1.7fr;
}

.form-row-2 {
    grid-template-columns: 2fr 1.42fr;
}

.form-row-3 {
    grid-template-columns: 1fr 1fr 1.77fr;
}

.form-row-4 {
    grid-template-columns: 1fr 1fr 1fr 0.7fr;
}

.form-group label {
    font-size: 23px;
    font-weight: 500;
    color: #3d2f1f;
    line-height: 1.3;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="tel"] {
    padding: 11px 18px;
    border: 1px solid #3d2f1f;
    border-radius: 27px;
    background: rgba(238, 232, 213, 0.1);
    font-family: inherit;
    font-size: 12px;
    color: #3d2f1f;
    width: 100%;
    box-sizing: border-box;
}

.input-fixed {
    height: 57px;
    box-sizing: border-box;
    padding: 11px 18px;
    font-family: inherit;
    font-size: 14px;
    color: #3d2f1f;
    border: 1.5px solid #3d2f1f;
    border-radius: 100px;
    background: #ffffff;
    transition: background 160ms ease, border-color 120ms ease;
    width: 100%;
}

/* Remove individual width classes on mobile - they'll all be 100% */
.w-302, .w-305, .w-188, .w-519, .w-638, 
.w-1183, .w-695, .w-470, .w-323, .w-753 {
    width: 100%;
    max-width: none;
}

.form-group input::placeholder {
    color: rgba(61, 47, 31, 0.4);
}

.form-group input:focus,
.input-fixed:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.9);
    border-color: #5a4a3a;
}

.radio-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
    padding-left: 70px;
}

.radio-option {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 32px;
}

.radio-option input[type="radio"],
.radio-option input[type="checkbox"] {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    margin: 0;
    flex: 0 0 20px;
    display: inline-block;
    vertical-align: middle;
    border: 2px solid #3d2f1f;
    background: transparent;
    cursor: pointer;
}

.radio-option input[type="radio"] {
    border-radius: 50%;
}

.radio-option input[type="checkbox"] {
    border-radius: 4px;
}

.radio-option input[type="radio"]:checked {
    background-image: radial-gradient(circle, #3d2f1f 55%, transparent 56%);
    background-color: transparent;
    background-repeat: no-repeat;
    background-position: center;
    background-size: 60% 60%;
    border-color: #3d2f1f;
}

.radio-option input[type="checkbox"]:checked {
    background-color: #3d2f1f;
    border-color: #3d2f1f;
}

.radio-option label {
    font-size: 20px;
    font-weight: normal;
    color: #3d2f1f;
    line-height: 1.4;
    cursor: pointer;
}

.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
    padding-left: 70px;
}

.checkbox-group--centered {
    width: 100%;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 0;
    align-items: flex-start;
}

.two-column-questions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.question-group {
    display: flex;
    flex-direction: column;
}

.question-label {
    font-size: 22px;
    font-weight: 600;
    color: #3d2f1f;
    margin-bottom: 12px;
    line-height: 1.3;
}

.three-column-questions {
    display: grid;
    grid-template-columns: 0.6fr 0.8fr 0.98fr;
    gap: 20px;
    align-items: start;
}

.other-reason-row {
    display: grid;
    grid-template-columns: 2fr 1.7fr;
    align-items: center;
    gap: 12px;
    margin-top: 6px;
}

.other-reason-row .radio-option {
    margin: 0;
}

.other-reason-row .input-fixed {
    background: rgba(238, 232, 213, 0.1);
    margin: 0;
}

.form-container .submit-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 24px;
    align-self: flex-end;
    z-index: 1;
    background: transparent;
    border: none;
    padding: 8px;
    border-radius: 999px;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    transition: transform 0.2s ease;
}

.form-container .submit-arrow:hover {
    transform: scale(1.05);
}

.form-container .submit-arrow:focus {
    outline: 2px solid rgba(61,47,31,0.2);
    outline-offset: 4px;
}

.form-container .submit-arrow .arrow-img {
    width: 48px;
    height: auto;
    display: block;
}

/* TABLET: 768px - 1024px */
@media (max-width: 1024px) {
    .container {
        padding: 30px 20px;
    }
    
    .form-container {
        padding: 30px 25px;
        border-radius: 35px;
    }
    
    .form-row-4,
    .form-row-3 {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    
    .three-column-questions {
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .section-title {
        font-size: 22px;
    }
    
    .form-group label {
        font-size: 20px;
    }
    
    .question-label {
        font-size: 20px;
    }
    
    .radio-option label {
        font-size: 18px;
    }
}

/* MOBILE: 481px - 767px */
@media (max-width: 767px) {
    body {
        /* padding-bottom: 300px; */
    }
    
    .container {
        padding: 20px 15px;
    }
    
    .form-container {
        padding: 25px 20px;
        border-radius: 25px;
    }
    
    .form-row,
    .form-row-2,
    .form-row-2-email-phone,
    .form-row-3,
    .form-row-4 {
        grid-template-columns: 1fr !important;
        gap: 16px;
    }
    
    .two-column-questions {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .three-column-questions {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .section-title {
        font-size: 20px;
        margin-top: 30px;
        margin-bottom: 20px;
    }
    
    .section-title:first-child {
        margin-top: 0;
    }
    
    .form-group label {
        font-size: 18px;
    }
    
    .question-label {
        font-size: 18px;
        margin-bottom: 10px;
    }
    
    .radio-option label {
        font-size: 17px;
    }
    
    .radio-group,
    .checkbox-group {
        padding-left: 30px;
    }
    
    .checkbox-group--centered {
        padding-left: 0;
    }
    
    .input-fixed {
        height: 52px;
        font-size: 14px;
    }
    
    .other-reason-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .form-container .submit-arrow .arrow-img {
        width: 42px;
    }
}

/* SMALL MOBILE: 320px - 480px */
@media (max-width: 480px) {
    body {
        /* padding-bottom: 200px; */
    }
    
    .container {
        padding: 15px 10px;
    }
    
    .form-container {
        padding: 20px 16px;
        border-radius: 20px;
        margin: 0 5px;
    }
    
    .form-row,
    .form-row-2,
    .form-row-2-email-phone,
    .form-row-3,
    .form-row-4 {
        grid-template-columns: 1fr !important;
        gap: 14px;
        margin-bottom: 14px;
    }
    
    .two-column-questions,
    .three-column-questions {
        grid-template-columns: 1fr;
        gap: 18px;
    }
    
    .section-title {
        font-size: 18px;
        margin-top: 25px;
        margin-bottom: 18px;
    }
    
    .section-title:first-child {
        margin-top: 0;
    }
    
    .form-group {
        gap: 8px;
    }
    
    .form-group label {
        font-size: 16px;
        font-weight: 600;
    }
    
    .question-label {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .radio-option label {
        font-size: 15px;
    }
    
    .radio-group,
    .checkbox-group {
        padding-left: 15px;
        gap: 10px;
    }
    
    .checkbox-group--centered {
        padding-left: 0;
    }
    
    .radio-option {
        min-height: 36px;
    }
    
    .radio-option input[type="radio"],
    .radio-option input[type="checkbox"] {
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
    }
    
    .input-fixed {
        height: 50px;
        font-size: 14px;
        padding: 12px 16px;
    }
    
    .other-reason-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    /* Make submit button full-width and prominent on mobile */
    .form-container .submit-arrow {
        display: flex;
        width: 100%;
        justify-content: center;
        margin-top: 20px;
        padding: 14px 0;
        border-radius: 25px;
        background: linear-gradient(135deg, rgba(107, 68, 35, 0.1), rgba(61, 47, 31, 0.08));
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        align-self: stretch;
    }
    
    .form-container .submit-arrow:active {
        transform: scale(0.98);
    }
    
    .form-container .submit-arrow .arrow-img {
        width: 40px;
    }
}

/* EXTRA SMALL: < 375px */
@media (max-width: 374px) {
    .container {
        padding: 12px 8px;
    }
    
    .form-container {
        padding: 18px 14px;
        border-radius: 18px;
    }
    
    .section-title {
        font-size: 17px;
        margin-top: 22px;
        margin-bottom: 16px;
    }
    
    .form-group label {
        font-size: 15px;
    }
    
    .question-label {
        font-size: 15px;
    }
    
    .radio-option label {
        font-size: 14px;
    }
    
    .input-fixed {
        height: 48px;
        font-size: 13px;
        padding: 10px 14px;
    }
    
    .radio-group,
    .checkbox-group {
        padding-left: 10px;
    }
    
    .form-container .submit-arrow {
        padding: 12px 0;
    }
    
    .form-container .submit-arrow .arrow-img {
        width: 36px;
    }
}
    </style>
</head>

<body>
    <!-- Space for navbar -->
    <?php include __DIR__ . '/../includes/partials/nav.php'; ?>

    <div class="container">

        <div class="header-section">
            <div class="pet-header">
                <div class="pet-image">
                </div>
                <div class="pet-info">
                </div>
            </div>
            <div class="progress-column">
                <div class="progress-tracker">

                    <div class="progress-item active current">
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


                    <div class="progress-item">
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
                <div class="status-message">Your application is being reviewed.
            </div>
            </div>
        </div>


        <div class="form-container">
            <form>
                <!-- APPLICANT INFORMATION -->
                <h3 class="section-title">Applicant Information</h3>

                <div class="form-row form-row-4">
                    <div class="form-group">
                        <label>First Name:</label>
                        <input type="text" class="input-fixed w-305" placeholder="First Name" data-field="firstName">
                    </div>
                    <div class="form-group">
                        <label>Middle Name:</label>
                        <input type="text" class="input-fixed w-305" placeholder="Middle Name" data-field="middleName">
                    </div>
                    <div class="form-group">
                        <label>Last Name:</label>
                        <input type="text" class="input-fixed w-305" placeholder="Last Name" data-field="lastName">
                    </div>
                    <div class="form-group">
                        <label>Suffix (Optional):</label>
                        <input type="text" class="input-fixed w-188" placeholder="Suffix" data-field="suffix">
                    </div>
                </div>

                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label>Occupation</label>
                        <input type="text" class="input-fixed w-305" placeholder="Occupation" data-field="occupation">
                    </div>
                    <div class="form-group">
                        <label>Employer</label>
                        <input type="text" class="input-fixed w-305" placeholder="Employer" data-field="employer">
                    </div>
                    <div class="form-group">
                        <label>Employer Address</label>
                        <input type="text" class="input-fixed w-519" placeholder="Employer Address" data-field="employerAddress">
                    </div>
                </div>

                <div class="form-row form-row-2-email-phone">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="input-fixed w-638" placeholder="Email" data-field="email">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" class="input-fixed w-519" placeholder="Phone" data-field="phone">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="input-fixed w-1183" placeholder="Address" data-field="address">
                    </div>
                </div>

                <!-- HOME ENVIRONMENT -->
                <h3 class="section-title">Home Environment</h3>

                <div class="two-column-questions">
                    <div class="question-group">
                        <div class="question-label">What type of housing do you reside in?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="housing" id="apartment">
                                <label for="apartment">Apartment/Condominium</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="housing" id="house">
                                <label for="house">House</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="housing" id="other-housing">
                                <label for="other-housing">Other</label>
                            </div>
                        </div>
                    </div>
                    <div class="question-group">
                        <div class="question-label">Do you rent this property?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="rent" id="rent-yes">
                                <label for="rent-yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="rent" id="rent-no">
                                <label for="rent-no">No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 0px;">
                    <div class="form-group" style="margin-bottom: 0px;">
                        <label>If you rent:</label>
                    </div>
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label>Landlord's Name:</label>
                            <input type="text" class="input-fixed w-695" placeholder="Landlord Name" data-field="landlordName">
                        </div>
                        <div class="form-group">
                            <label>Landlord's Phone Number</label>
                            <input type="tel" class="input-fixed w-470" placeholder="Landlord Phone" data-field="landlordPhone">
                        </div>
                    </div>
                </div>

                <div class="form-row form-row-2" style="margin-top: 0px;">
                    <div class="form-group">
                        <label>How many adults are in the household?</label>
                        <input type="text" class="input-fixed w-695" placeholder="Number of Adults" data-field="adultsInHousehold">
                    </div>
                    <div class="form-group">
                        <label>How many children are in the household?</label>
                        <input type="text" class="input-fixed w-470" placeholder="Number of Children" data-field="childrenInHousehold">
                    </div>
                </div>

                <!-- Average time field will live in the three-column questions row below
                     so all three related items share the same grid track. -->

                <div class="three-column-questions" style="margin-top: 18px;">
                    <div class="question-group">
                        <div class="question-label">Do you have other pets?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="other-pets" id="pets-yes">
                                <label for="pets-yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="other-pets" id="pets-no">
                                <label for="pets-no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="question-group">
                        <div class="question-label">Have you previously owned pets?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="prev-pets" id="prev-yes">
                                <label for="prev-yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="prev-pets" id="prev-no">
                                <label for="prev-no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group average-alone-time">
                        <label>Average time pet would be alone per day?</label>
                        <input type="text" class="input-fixed w-470" placeholder="Time alone per day" data-field="averageAloneTime">
                    </div>
                </div>

                <!-- PET PREFERENCES AND STYLE -->
                <h3 class="section-title">Pet Preferences and Style</h3>

                <div class="two-column-questions">
                    <div class="question-group">
                        <div class="question-label">Why do you want to adopt this pet?</div>
                        <div class="checkbox-group">
                            <div class="radio-option">
                                <input type="checkbox" id="companion-child">
                                <label for="companion-child">Companion for child</label>
                            </div>
                            <div class="radio-option">
                                <input type="checkbox" id="companion-pet">
                                <label for="companion-pet">Companion for other pets</label>
                            </div>
                            <div class="radio-option">
                                <input type="checkbox" id="security">
                                <label for="security">Security</label>
                            </div>
                            <div class="radio-option">
                                <input type="checkbox" id="house-pet">
                                <label for="house-pet">House pet</label>
                            </div>
                            <div class="radio-option">
                                <input type="checkbox" id="working">
                                <label for="working">Working animal/Pest control</label>
                            </div>
                            <div class="radio-option">
                                <input type="checkbox" id="breeding">
                                <label for="breeding">Breeding</label>
                            </div>
                            <div class="other-reason-row">
                                <div class="radio-option">
                                    <input type="checkbox" id="other-reason">
                                    <label for="other-reason">Other (please specify):</label>
                                </div>
                                <input type="text" class="input-fixed w-323" placeholder="Other reason" data-field="otherReason" aria-label="Other reason">
                            </div>
                        </div>
                    </div>
                    <div class="question-group">
                        <div class="question-label">Is the pet a gift for someone?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="gift" id="gift-yes">
                                <label for="gift-yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="gift" id="gift-no">
                                <label for="gift-no">No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <div class="form-group" style="margin-bottom: 0px;">
                        <label>If yes, to whom?</label>
                    </div>
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" class="input-fixed w-695" placeholder="Gift Recipient Name" data-field="giftRecipientName">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" class="input-fixed w-470" placeholder="Gift Recipient Phone" data-field="giftRecipientPhone">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 0px;">
                    <div class="question-group">
                        <div class="question-label">Are you financially prepared for vet care, food, and supplies?</div>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="financial" id="financial-yes">
                                <label for="financial-yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="financial" id="financial-no">
                                <label for="financial-no">No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AGREEMENT -->
                <h3 class="section-title section-title--tight">Agreement</h3>

                <div class="checkbox-group checkbox-group--centered">
                    <div class="radio-option">
                        <input type="checkbox" id="understand">
                        <label for="understand">I understand that this application does not guarantee adoption.</label>
                    </div>
                    <div class="radio-option">
                        <input type="checkbox" id="certify">
                        <label for="certify">I certify that the information provided is true and complete.</label>
                    </div>
                </div>

                <div class="form-row"
                    style="margin-top: 18px; max-width: 800px; margin-left: auto; margin-right: auto;">
                    <div class="form-group">
                        <label>Signature</label>
                        <input type="text" class="input-fixed w-753" placeholder="Signature" data-field="signature">
                    </div>
                </div>

                <!-- Submit arrow button placed bottom-right of the form container -->
                <button class="submit-arrow" type="button" aria-label="Submit application">
                    <img src="assets/images/svgs/arrow.svg" class="arrow-img" alt="">
                </button>
            </form>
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



<script defer src="assets/js/progress-tracker.js?v=<?php echo filemtime(__DIR__ . '/assets/js/progress-tracker.js'); ?>"></script>
</body>

</html>