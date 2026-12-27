<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Pet Adoption</title>
    <link rel="stylesheet" href="assets/css/index.css?v=<?php echo filemtime(__DIR__ . '/assets/css/index.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/index.js?v=<?php echo filemtime(__DIR__ . '/assets/js/index.js'); ?>"></script>
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/assets/js/adminNavRedirect.js'); ?>"></script>

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Slackey&display=swap" rel="stylesheet">
    
</head>
<body>

    <!-- Page Image Background -->
    <div class="homeBg1" ></div>
    <!-- <div class="homeBg2" ></div> -->
    <!-- <img src="assets/images/homeImages/home-bg-1.webp" alt="" width="768" height="2202" fetchpriority="high"> -->
    <!-- <img src="assets/images/homeImages/Home-Bg-2.webp" alt="" width="1153" height="1176" fetchpriority="high"> -->

    <?php include __DIR__ . '/../includes/partials/nav.php'; ?>


    <!-- MAIN CONTENT -->
    <!-- Home Back ground -->
    <div class="homeIntroImgBg" ></div>
    <div class="homeIntro" >
        <!-- Main Content -->
        <div class="mainContent">
            <img class="homeIntroLogo" src="assets/images/3d Logo.png" alt="Jurassic Bark 3D logo" width="518" height="419">
            <h1>
                EVERY TAIL
                <br>
                HAS A TALE
            </h1>
            <h2>Start yours today!</h2>
            <div class="startYoursBtn" >Meet Our Animals</div>
        </div>
        <!-- Blurry Branch Img -->
        <div class="blurryBranchCon">
            <img class="blurryBranchImg" src="assets/images/homeImages/blury-branch.webp" alt="" width="1536" height="1141" loading="lazy">
        </div>
    </div>


    <!-- OUT PETS -->
     <div class="ourPets">
        <!-- <div class="ourPetsHeading">
            <div class="ourPetsTitle"><h2>OUR PETS</h2></div>
            <div class="ourPetsViewMoreAnimalsBtn">View more animals</div>
        </div> -->

        <div class="ourPetsContent">
            <div class="btnCon">
                <button class="prevBtn" >&lt;</button>
            </div>
            <div class="carouselCon">
                <!-- <div class="petPic place1 ">
                    <img src="assets/images/Bark-Twaine-BEAGLE 1.png" alt="Bark Twaine, a beagle available for adoption" width="575" height="572" loading="lazy">
                </div>
                <div class="petPic place2 ">
                    <img src="assets/images/Nina-Tucker-GERMAN_SHEPHERD 1.png" alt="Nina Tucker, a German Shepherd available for adoption" width="589" height="748" loading="lazy">
                </div>
                <div class="petPic place3 ">
                    <img src="assets/images/Turing-POODLE 1.png" alt="Turing, a poodle available for adoption" width="552" height="719" loading="lazy">
                </div> -->
                <!-- <div class="petPic place3 next3"></div> -->
            </div>
            <div class="btnCon">
                <button class="nextBtn" >&gt;</button>
            </div>
        </div>
     </div>

    <!-- HOME INFORMATION -->
    <div class="homeInformation">

        <!-- Our Story -->
        <div class="ourStory">
            <div class="ourStoryimageHolder">
                <!-- side branch -->
                <img class="sideBranchImg" src="assets/images/homeImages/side-branch.webp" alt="" width="636" height="476" loading="lazy">
    
                <!-- Our Story Image Dogs -->
                <img class="ourStoryDogsImg" src="assets/images/homeImages/ourStory-Image.webp" alt="Dogs resting together at the rescue" width="834" height="633" loading="lazy">
            </div>
            <div class="ourStorycontentHolder">
                <h2>OUR STORY</h2>
                <p>Jurassic Bark began with a simple dream — to give every abandoned, neglected, or abused animal a second chance at life.
                    <br><br>
                    Founded in 2022 by a group of animal lovers in Tarlac City, we started as a small rescue initiative that helped stray dogs and cats, and eventually small animals and birds and fish to find loving homes. What began with a handful of volunteers and rescued pets has grown into a fully registered animal adoption center dedicated to saving lives every single day.
                    <br><br>
                    Our name, Jurassic Bark, reminds us of the timeless loyalty and love that animals offer — because no matter how the world changes, compassion for animals should never go extinct.
                    <br><br>
                    Today, we continue to rescue, rehabilitate, and rehome animals in need across the Philippines. Each wagging tail, healed paw, and successful adoption is a testament to what kindness, teamwork, and community can achieve.
                </p>
            </div>
        </div>

        <!-- Our Mission -->
        <div class="ourMission">
            <div class="ourMissionContentHolder">
                <h2>OUR MISSION</h2>
                <p>
                    At Jurassic Bark, our mission is to rescue, rehabilitate, and rehome animals in need, giving them the opportunity to live safe, happy, and healthy lives with loving families. 
                    <br><br>
                    We are dedicated to providing shelter, nourishment, and medical care for abandoned or abused animals, ensuring they receive the compassion and support they deserve. Beyond rescue, we strive to promote responsible pet ownership through education and community outreach, encouraging people to treat animals with kindness and respect.
                </p>
            </div>

            <div class="ourMissionImageHolder">
                <!-- Cat Image for Our Mission -->
                <img class="catImg" src="assets/images/homeImages/cat-image.webp" alt="A cat looking up, available for adoption" width="853" height="625" loading="lazy">

                <!-- Right Branch after cat -->
                <img class="rightBranchImg" src="assets/images/homeImages/BranchRight.webp" alt="" width="684" height="560" loading="lazy">

            </div>
            
        </div>
       
        <div class="adoptionProcess">

            <div class="adoptionProcessImageHolder">
                <!-- Adoption Process Image -->
                <img class="adoptionProcessImg" src="assets/images/homeImages/Adoption-Process-Panel.webp" alt="Illustrated steps of the adoption process" width="735" height="1239" loading="lazy">
            </div>

            <div class="adoptionProcessContent">
                <h2>ADOPTION PROCESS</h2>
                <p>
                    1. Find your future furry friend by browsing lovable profiles tailored to your lifestyle and home.
                    <br><br>
                    2. Tell us about your home and heart. our quick form helps match you with the perfect companion.
                    <br><br>
                    3. Once approved, your adoption fee covers vaccinations, vet care, and a fresh start for your new best friend.
                    <br><br>
                    4. Get ready to welcome your pet home with pickup instructions, starter tips, and a cozy checklist.
                    <br><br>
                    5. Stay connected with care guides, community support, and resources to help your bond grow stronger every day.
                </p>
            </div>
        </div>
        
        
    </div>

    <!-- CONTACT US -->
    <div class="contactUs">
        <div class="contactUsImageHolder" >
            <!-- Cat Contact US Picture -->
            <img class="contactUsCat" src="assets/images/homeImages/cat.webp" alt="A cat sitting next to the contact details" width="637" height="774" loading="lazy">
        </div>       

        <div class="contactUsContent" >
            <div class="contactUsForm">
                <div class="bg"></div>
                <p class="contactHead" >CONTACT US!</p>
                <div class="input">
                    <p>NAME: </p>
                    <input type="text" aria-label="Name">
                </div>
                <div class="input">
                    <p>EMAIL: </p>
                    <input type="text" aria-label="Email">
                </div>
                <div class="input">
                    <p>SUBJECT: </p>
                    <input type="text" aria-label="Subject">
                </div>
                <div id="msgInput" class="input">
                    <p>MESSAGE: </p>
                    <textarea id="msgTxtArea" name="" id=""></textarea>
                </div>
                <div class="contactUsfooter" >
                    <p class="sideText" >or call 0912-345-6789</p>
                    <button class="sendMsgBtn" >Send Message</button>
                </div>
            </div>
        </div>
    </div>


    <!-- GRASS FOOTER -->
    <div class="grassFooter"></div>
    <img class="grassFooter" src="assets/images/homeImages/grass-footer.webp" alt="" width="1537" height="805" loading="lazy">
     
     <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    

</body>
</html>
