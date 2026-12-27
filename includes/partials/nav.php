<?php
// Shared navigation bar.
// Optional vars BEFORE the include:
//   $navBase             - relative prefix for links/assets ('' from public/, '../' from public/admin/)
//   $navOurAnimalsHref   - where 'Our Animals' points (default 'ourAnimals.php'; admin pages pass 'adminAnimals.php')
//   $showUserProfileLink - hide the user-icon link (default shown)

// The "My Applications" link needs the session; auth.php is require_once so
// pages that already loaded it are unaffected, and pages that didn't (static
// pages) still get session_start() + current_user_id() defined.
$navBase = $navBase ?? '';
require_once __DIR__ . '/../auth.php';
?>
<!-- Skip link: visible only when keyboard-focused, jumps past the nav -->
    <a class="skipLink" href="#mainContent">Skip to main content</a>
<!-- NAV BAR -->
    <div class="nav">
        <!-- Burger menu button for mobile -->
        <div class="burgerMenuCon" >
            <div class="burgerMenuBtn" >
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>

        <div class="navLogo">
            <img src="<?php echo $navBase; ?>assets/images/homeImages/Jurassic Bark.webp" alt="">
        </div>
        <div class="mainNav">
            <p><a href="<?php echo $navBase; ?>index.php">Home</a></p>
            <p> <a href="<?php echo $navBase; ?>aboutUs.php">About Us</a></p>
            <p> <a href="<?php echo htmlspecialchars($navBase . ($navOurAnimalsHref ?? 'ourAnimals.php')); ?>">Our Animals</a></p>
            <p><a href="<?php echo $navBase; ?>contact.php">Contact Us</a></p>
            <p><a href="<?php echo $navBase; ?>faqs.php">FAQs</a></p>
            <?php if (current_user_id() !== 0): ?>
            <p><a href="<?php echo $navBase; ?>my-applications.php">My Applications</a></p>
            <?php endif; ?>
            <?php if (is_admin()): ?>
            <p><a href="<?php echo $navBase; ?>logout.php">Logout</a></p>
            <?php endif; ?>
        </div>
        <div class="navControls">

            <!-- User Svg -->
            <?php if ($showUserProfileLink ?? true): ?><a href="<?php echo $navBase; ?>user-profile.php"><?php endif; ?>
                <svg class="userIcon" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M33.3337 35V31.6667C33.3337 29.8986 32.6313 28.2029 31.381 26.9526C30.1308 25.7024 28.4351 25 26.667 25H13.3337C11.5655 25 9.86986 25.7024 8.61961 26.9526C7.36937 28.2029 6.66699 29.8986 6.66699 31.6667V35" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M19.9997 18.3333C23.6816 18.3333 26.6663 15.3486 26.6663 11.6667C26.6663 7.98477 23.6816 5 19.9997 5C16.3178 5 13.333 7.98477 13.333 11.6667C13.333 15.3486 16.3178 18.3333 19.9997 18.3333Z" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            <?php if ($showUserProfileLink ?? true): ?></a><?php endif; ?>

        </div>
    </div>

    <div class="navMobileSlide">
        <div class="navItem">
            <a href="<?php echo $navBase; ?>index.php"><p>HOME</p></a>
        </div>
        
        <div class="navItem">
            <a href="<?php echo $navBase; ?>aboutUs.php"><p>ABOUT US</p></a>
        </div>

        <div class="navItem">
            <a href="<?php echo htmlspecialchars($navBase . ($navOurAnimalsHref ?? 'ourAnimals.php')); ?>"><p>OUR ANIMALS</p></a>
        </div>

        <div class="navItem">
            <a href="<?php echo $navBase; ?>contact.php"><p>CONTACT US</p></a>
        </div>

        <div class="navItem">
            <a href="<?php echo $navBase; ?>faqs.php"><p>FAQs</p></a>
        </div>

        <?php if (is_admin()): ?>
        <div class="navItem">
            <a href="<?php echo $navBase; ?>logout.php"><p>LOGOUT</p></a>
        </div>
        <?php endif; ?>
    </div>
