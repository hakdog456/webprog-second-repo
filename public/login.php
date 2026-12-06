<?php
session_start(); // Start session to store user info

require_once __DIR__ . '/../includes/db.php';

$conn = db_mysqli();

$error = ""; // Initialize error message

// Already logged in per the SERVER session — bounce to home. The session is
// the source of truth, not localStorage: a stale localStorage entry used to
// make login.php bounce guests (dead session) straight back to index.php, so
// the login form could never be reached. Only for GET: a successful POST
// still falls through so its JS can store localStorage + handle pendingPetId.
if ($_SERVER["REQUEST_METHOD"] === "GET" && !empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare statement to prevent SQL injection - UPDATED to include privilege
    $stmt = $conn->prepare("SELECT userId, name, username, password, privilege FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if email exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $username, $hashed_password, $privilege);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // New session ID on privilege change (blocks session fixation:
            // an attacker can't pre-plant a session id and wait for login)
            session_regenerate_id(true);

            // Successful login
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['username'] = $username;
            $_SESSION['user_email'] = $email; // used by the application confirmation email
            $_SESSION['privilege'] = $privilege; // Store privilege in session
            $_SESSION['login_success'] = true; // Flag for localStorage storage

            // Don't redirect here - let JavaScript handle it
            // header("Location: index.php");
            // exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }

    $stmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Page</title>
        <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600&family=Slackey&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
        <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
        <script defer src="assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/assets/js/adminNavRedirect.js'); ?>"></script>

    <style>
      /*Global Styles*/
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      /* Body */
      body {
        position: relative;
        background-image: url(assets/images/login-images/heather-green-1GuZ9y1qAT8-unsplash-3.webp);
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        flex-direction: column;
        min-height: 100vh;
        padding: 1rem;
        font-size: 1rem;
        padding-bottom: 0;
        padding-top: 6.25rem;
      }

      /* body has 1rem side padding; stretch the shared footer past it so the
         footer stays full-bleed like every other page */
      .HomeFooter{
        width: calc(100% + 2rem);
        margin-left: -1rem;
        margin-right: -1rem;
      }

      /* Main Frame*/
      .mainframe{
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 100%;
        gap: 2rem;
        flex-wrap: nowrap;
        padding: 3vw;
      }
      .mobile-image{
        display: none;
      }

      .cat-image{
        flex: 0 1 auto;
        width: auto;
        max-width: 60rem;
        min-width: 35rem;
        height: auto;
      }

      .cat-image img{
        mix-blend-mode: overlay;
        width: 100%;
        height: 37rem;
        object-fit: contain;
        display: block;
      }

      form{
        display: flex;
        flex-direction: column;
        border: 0.125rem solid #725134;
        width: 37.8rem;
        height: 37rem;
        border-radius: 2rem;
        padding: 2rem;
        position: relative;
        flex: 0 1 auto;
      }

      form::before{
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(68, 78, 39, 0.5);
        mix-blend-mode: overlay;
        border-radius: inherit;
        z-index: 0;
      }
      
      .maintext{
        margin-bottom: 2rem;
        position: relative;
        z-index: 1;
      }

      form h2{
        text-align: center;
        font-family: 'slackey';
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 0.5rem;
      }

      form p{
        font-family: 'chakra petch';
        font-size: 1.25rem;
        font-weight: 500;
      }

      .form-group{
        display: grid;
        grid-template-columns: 7.5rem 1fr;
        align-items: center;
        position: relative;
        width: 100%;
        gap: 1rem;
        margin-bottom: 1.5rem;
        z-index: 1;
      }

      .form-group label{
        font-family: 'slackey';
        font-size: 1.25rem;
        font-weight: 600;
        min-width: max-content;
      }

      .form-group input{
        width: 100%;
        height: 3.56rem;
        border-radius: 3rem;
        padding: 0 1.5rem;
        padding-right: 3.5rem;
        border: 0.0625rem solid #444E27;
        background-color: #ffffff00;
        font-size: 1.25rem;
        font-family: 'chakra petch';
        color: #444E27;
      }

      .form-group input:-webkit-autofill,
      .form-group input:-webkit-autofill:hover,
      .form-group input:-webkit-autofill:focus,
      .form-group input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1.875rem transparent inset !important;
        -webkit-text-fill-color: #444E27 !important;
        transition: background-color 5000s ease-in-out 0s;
      }

      .form-group input::placeholder{
        color: #444E2780;
      }

      .form-group input:focus{
        outline: none;
        background-color: rgba(255, 255, 255, 0.05);
      }

      .form-group .eyeicon{
        position: absolute;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        width: 1.5rem;
        height: 1.5rem;
        transition: opacity 0.3s ease;
        flex-shrink: 0;
      }

      .form-group .eyeicon:hover{
        opacity: 0.7;
      }

      .form-options{
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
        width: 100%;
        font-size: 1.25rem;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
        font-family: 'chakra petch';
      }

      .remember-me{
        display: flex;
        align-items: center;
        gap: 0.6rem;
      }

      .form-options input[type="checkbox"]{
        width: 1.25rem;
        height: 1.25rem;
        cursor: pointer;
        accent-color: #fafafa00;
      }

      .forgot-password a{
        color: #444E27;
        text-decoration: none;
        transition: opacity 0.3s ease;
      }

      .forgot-password a:hover{
        opacity: 0.7;
        text-decoration: underline;
      }

      .login-button{
        display: flex;
        justify-content: flex-end;
        margin-bottom: 4rem;
        position: relative;
        z-index: 1;
      }

      .login-button input{
        width: 12.5rem;
        height: 4.18rem;
        border-radius: 3rem;
        background-color: rgba(71, 50, 5, 0.27);
        color: #444E27;
        font-family: 'chakra petch';
        font-size: 1.25rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
      }

      .login-button input:hover{
        background-color: rgba(71, 50, 5, 0.55);
        transform: translateY(-0.125rem);
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.2);
      }

      .login-button input:active{
        transform: translateY(0);
        background-color: rgba(71, 50, 5, 0.65);
      }

      .signup-link{
        font-size: 1rem;
        font-weight: 500;
        position: absolute;
        bottom: 1.5rem;
        left: 2.5rem;
        font-family: 'chakra petch';
        z-index: 1;
      }

      .signup-link a{
        color: #444E27;
        font-weight: 600;
        text-decoration: none;
        transition: opacity 0.3s ease;
      }

      .signup-link a:hover{
        opacity: 0.7;
        text-decoration: underline;
      }

      /* Responsive Design */
      @media (max-width: 1200px) {
        .mainframe {
          flex-wrap: nowrap;
          gap: 1rem;
        }

        .cat-image {
          flex: 1 1 auto;
          width: auto;
          max-width: 60rem;
          min-width: 35rem;
          height: auto;
        }

        form {
          width: 37.8rem;
          min-width: 27.3rem;
          flex: 0 1 auto;
        }
      }
      @media (max-width: 1024px) {
        .mainframe {
          flex-direction: column;
          padding: 1.5rem;
        }

        .cat-image {
          display: none;
        }

        form {
          width: 90%;
          max-width: 28rem;
          height: auto;
          padding: 2rem;
          margin: 0 auto;
        }

        .form-group {
          grid-template-columns: 1fr;
          gap: 0.5rem;
          text-align: left;
        }

        .form-group label {
          font-size: 1rem;
        }

        .form-group input {
          font-size: 1rem;
          height: 3rem;
          padding-right: 3.5rem;
        }

        .form-group .eyeicon {
          right: 1rem;
          width: 1.25rem;
          height: 1.25rem;
          transform: translateY(20%);
        }

        .form-options {
          font-size: 0.875rem;
        }

        .login-button {
          justify-content: center;
          margin-bottom: 2rem;
        }

        .login-button input {
          width: 100%;
          max-width: 12rem;
        }

        .signup-link {
          position: static;
          margin-top: 1rem;
          text-align: center;
        }
      }

      @media (max-width: 768px) {
        .mainframe {
          flex-direction: column;
          padding: 1.5rem;
        }

        form {
          width: 28rem;
          max-width: 100%;
          min-width: unset;
          padding: 2rem;
          border-radius: 1.5rem;
          height: auto;
          margin-bottom: 1rem;
        }

        .form-group {
          grid-template-columns: 1fr;
          gap: 0.5rem;
          text-align: left;
        }

        .form-group label {
          margin-right: 0;
          font-size: 1rem;
        }

        .form-group input {
          font-size: 1rem;
          height: 3rem;
          padding-right: 3.5rem;
        }

        .form-group .eyeicon {
          right: 1rem;
          width: 1.25rem;
          height: 1.25rem;
        }

        .login-button {
          justify-content: center;
        }

        .login-button input {
          width: 100%;
          max-width: 12rem;
        }

        .signup-link {
          position: static;
          margin-top: 1rem;
          text-align: center;
        }
        .mobile-image {
          display: block;
          width: 33rem;
          max-width: 100%;
          margin-top: 0.3rem;
          
        }

        .mobile-image img {
          width: 100%;
          height: auto;
          object-fit: cover;
          border-radius: 1rem;
          mix-blend-mode: overlay;
        }
      }

      @media (max-width: 480px) {
        body{
          padding-bottom: 0;
        }
        form {
          width: 90%;
          padding: 1.5rem;
          border-radius: 1.5rem;
        }

        .form-group input {
          font-size: 0.9rem;
          height: 2.8rem;
          padding: 0 1rem;
          padding-right: 3rem;
        }

        .form-group .eyeicon {
          right: 0.75rem;
          width: 1.125rem;
          height: 1.125rem;
        }

        form h2 {
          font-size: 1.5rem;
        }

        .form-options {
          flex-direction: column;
          align-items: flex-start;
        }

        .forgot-password {
          align-self: flex-end;
        }
      }
      @media only screen and (max-width: 1188px) and (min-width: 930px){
        body{
          min-height: 100vh;
        }
        .HomeFooter{
          margin-top: 2.5rem;
        }

        .footerBg{
          height: auto;
          min-height: 15rem;
        }
      }
    </style>
    
    </head>
    <body>

          <?php include __DIR__ . '/../includes/partials/nav.php'; ?>


       <section class="mainframe">
        <div class="cat-image">
            <img src="assets/images/login-images/Dogs image.webp" alt="catimage" width="849" height="599" loading="lazy">
        </div>
        <form action="login.php" method="POST">
            <div class="maintext">
                <h2>Welcome Back!</h2>
                <p>Tails are wagging back in anticipation.</p>
            </div>

            <?php if (!empty($error)) : ?>
                <div class="error-message" style="color:red; margin-bottom:0.625rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <svg class="eyeicon" id="eye" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path id="eyePath1" d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z" stroke="#444E27" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path id="eyePath2" d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" stroke="#444E27" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line id="eyeSlash" x1="3" y1="3" x2="21" y2="21" stroke="#444E27" stroke-width="2" stroke-linecap="round" style="display: none;"/>
                </svg>
            </div>
            <div class="form-options">
                <!-- <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember Me</label>
                </div>
                <div class="forgot-password">
                    <a href="#">Forgot Password?</a>
                </div>
                 -->
            </div>
            <div class="login-button">
                <input type="submit" value="Login">
            </div>
            <div class="signup-link">
                <p>Don't have an account? <a href="sign-up.php">Sign Up</a></p>
            </div>
        </form>
        <div class="mobile-image">
            <img src="assets/images/login-images/Dogs image (1).webp" alt="dogimage" width="849" height="599" loading="lazy">
        </div>
    </section>

    <script>
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye');
        const eyeSlash = document.getElementById('eyeSlash');

        eyeIcon.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeSlash.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                eyeSlash.style.display = 'none';
            }
        });

        // ===== localStorage functionality =====

        // "Already logged in" is now decided server-side (see the session
        // check at the top of this file) — the PHP session is the source of
        // truth. A stale localStorage entry here used to bounce users with
        // dead sessions straight back to index.php, making the login form
        // unreachable.
        <?php if (empty($_SESSION['user_id'])): ?>
        // No server session — any stored user is stale (e.g. expired
        // session). Clear it so the nav doesn't show a login that isn't real.
        localStorage.removeItem('jurassicBark_user');
        <?php endif; ?>
    </script>

    <?php if (isset($_SESSION['login_success']) && $_SESSION['login_success']): ?>
    <script>
        // Store user data in localStorage after successful login
        const userData = {
            userId: <?php echo $_SESSION['user_id']; ?>,
            name: "<?php echo addslashes($_SESSION['user_name']); ?>",
            username: "<?php echo addslashes($_SESSION['username']); ?>",
            privilege: "<?php echo $_SESSION['privilege']; ?>",
            loginTime: new Date().toISOString()
        };
        
        localStorage.setItem('jurassicBark_user', JSON.stringify(userData));

        // Redirect after storing. If the user was sent here from a pet page
        // (pendingPetId saved by petDetails.js), continue that application
        // instead of dumping them on the homepage.
        const pendingPetId = localStorage.getItem('pendingPetId');
        if (pendingPetId && !Number.isNaN(Number(pendingPetId))) {
            localStorage.removeItem('pendingPetId');
            localStorage.setItem('petID', pendingPetId);
            window.location.href = 'user-application-page.php?petId=' + Number(pendingPetId);
        } else if (userData.privilege === 'admin') {
            // Admins land on the admin dashboard, not the user-scoped
            // My Applications page (which only shows the admin's OWN
            // applications and reads as a broken queue).
            window.location.href = 'admin/data-overview.php';
        } else {
            window.location.href = 'index.php';
        }
    </script>
    <?php 
        unset($_SESSION['login_success']); // Clear the flag
    ?>
    <?php endif; ?>

     <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    </body>
</html>