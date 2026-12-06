<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | About Us</title>
    <link rel="stylesheet" href="assets/css/aboutUs.css?v=<?php echo filemtime(__DIR__ . '/assets/css/aboutUs.css'); ?>">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/aboutUs.js?v=<?php echo filemtime(__DIR__ . '/assets/js/aboutUs.js'); ?>"></script>
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/assets/js/adminNavRedirect.js'); ?>"></script>

</head>
<body>

    <?php include __DIR__ . '/../includes/partials/nav.php'; ?>



    <!-- Our Story -->
    <div class="ourStory">

        <div class="ourStoryContent">
            <h2>Our Story</h2>
            <p>Jurassic Bark began with a simple dream — to give every abandoned, neglected, or abused animal a second chance at life.
                <br><br>
                Founded in 2022 by a group of animal lovers in Tarlac City, we started as a small rescue initiative that helped stray dogs and cats, and eventually small animals and birds and fish to find loving homes. What began with a handful of volunteers and rescued pets has grown into a fully registered animal adoption center dedicated to saving lives every single day.
                <br><br>
                Our name, Jurassic Bark, reminds us of the timeless loyalty and love that animals offer — because no matter how the world changes, compassion for animals should never go extinct.
                <br><br>
                Today, we continue to rescue, rehabilitate, and rehome animals in need across the Philippines. Each wagging tail, healed paw, and successful adoption is a testament to what kindness, teamwork, and community can achieve.
            </p>
        </div>

        <img class="ourStoryImg" src="assets/images/aboutUsImages/ourStoryCatImage.webp" alt="" width="954" height="886" loading="lazy">
    </div>

    <div class="ourMissionSection">
        <div class="ourMission">
            <h2>OUR MISSION</h2>
            <p>
                At Jurassic Bark, our mission is to rescue, rehabilitate, and rehome animals in need, giving them the opportunity to live safe, happy, and healthy lives with loving families. 
            </p>
        </div>
        <p class="ourMissionBottom" >
            We are dedicated to providing shelter, nourishment, and medical care for abandoned or abused animals, ensuring they receive the compassion and support they deserve. Beyond rescue, we strive to promote responsible pet ownership through education and community outreach, encouraging people to treat animals with kindness and respect.
        </p>
    </div>

    <div class="meetOurTeam">
        <div class="heading">
            <h2>Meet our team</h2>
        </div>
        <div class="teamCards">

            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Bamba.webp" alt="" width="700" height="700" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">BAMBA, Charmaine</p>
                    <p class="position">UI/UX Design</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Jarren pic.webp" alt="" width="3000" height="2962" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">BERGUNDO, Jarren</p>
                    <p class="position">Developer</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/CLAVERIA-1x1.webp" alt="" width="600" height="600" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">CLAVERIA, Chantelle</p>
                    <p class="position">Documentation</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Dustin Gualberto 1x1 picture.webp" alt="" width="882" height="882" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">GUALBERTO, Dustin</p>
                    <p class="position">Developer</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Manlutac-ME-1x1.webp" alt="" width="300" height="300" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">MANLUTAC, Mennard</p>
                    <p class="position">UI/UX / Developer</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Carl.webp" alt="" width="320" height="320" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">MULDONG, Carl </p>
                    <p class="position">Developer</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/TESORERO - 1x1 pic.webp" alt="" width="300" height="300" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">TESORERO, Ron</p>
                    <p class="position">Documentation</p>
                </div>
            </div>
            <div class="card">
                <div class="cardBg"></div>
                <div class="profile">
                    <img src="assets/images/aboutUsImages/1x1pictures/Villapana, Christian Hope.webp" alt="" width="600" height="600" loading="lazy">
                </div>
                <div class="details">
                    <p class="name">VILLAPANA, Hope</p>
                    <p class="position">Developer</p>
                </div>
            </div>
           
        </div>
    </div>

    
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    
    
</body>
</html>
