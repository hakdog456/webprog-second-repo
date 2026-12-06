<?php
require_once __DIR__ . '/../includes/bootstrap.php';
// Get pet ID from URL. The site links here with ?petId=N (ourAnimals cards,
// admin data-overview); accept the legacy ?id=N too.
$petId = intval($_GET['petId'] ?? $_GET['id'] ?? 0);

// Database connection and pet fetching
$pet = null;
$error = null;

if ($petId > 0) {
    try {
        require_once __DIR__ . '/../includes/db.php';
        
        // Fetch specific pet from database
        $stmt = $pdo->prepare("SELECT petID, name, type, breed, age, price, details, imageDirectory FROM pets WHERE petID = :petId");
        $stmt->bindParam(':petId', $petId, PDO::PARAM_INT);
        $stmt->execute();
        
        $pet = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$pet) {
            $error = "Pet not found.";
        }
        
    } catch (PDOException $e) {
        // Generic message; the real error stays in the server log
        $error = "We couldn't load this pet's details right now.";
    }
} else {
    $error = "Invalid pet ID.";
}

// Parse pet details if pet exists
$details = [];
$gender = 'Unknown';
$color = 'Unknown';
$personality = 'No description available';
$vaccinated = 'Unknown';
$neutered = 'Unknown';
$coatLength = 'Unknown';

if ($pet) {
    $details = json_decode($pet['details'], true);
    if ($details) {
        $gender = isset($details['gender']) ? $details['gender'] : 'Unknown';
        $color = isset($details['color']) ? $details['color'] : 'Unknown';
        $personality = isset($details['personality']) ? $details['personality'] : 'No description available';
        $vaccinated = isset($details['vaccinated']) ? ($details['vaccinated'] ? 'Yes' : 'No') : 'Unknown';
        $neutered = isset($details['spayed_neutered']) ? ($details['spayed_neutered'] ? 'Yes' : 'No') : 'Unknown';
        $coatLength = isset($details['coat_length']) ? $details['coat_length'] : 'Unknown';
    }
}

$ageText = $pet ? ($pet['age'] > 1 ? $pet['age'] . ' years old' : $pet['age'] . ' year old') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | <?php echo $pet ? htmlspecialchars($pet['name']) : 'Pet Detail'; ?></title>
    <link rel="stylesheet" href="assets/css/petDetails.css?v=<?php echo filemtime(__DIR__ . '/assets/css/petDetails.css'); ?>">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/petDetails.js?v=<?php echo filemtime(__DIR__ . '/assets/js/petDetails.js'); ?>"></script>
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
</head>
<body>

<?php include __DIR__ . '/../includes/partials/nav.php'; ?>
    

    
    <!-- PET DETAILS -->
    <?php if ($error): ?>
        <div style="text-align: center; padding: 50px; width: 82%;">
            <h2>Error</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
            <p><a href="ourAnimals.php" style="color: #223125; text-decoration: underline;">Back to Animals List</a></p>
        </div>
    <?php elseif ($pet): ?>
    <div class="petDetailsCon">
        <div class="petDetailsBg"></div>

        <div class="imageCon">
            <div class="imageHolder">
                <img class="petImage" 
                     src="<?php echo htmlspecialchars($pet['imageDirectory']); ?>" 
                     alt="<?php echo htmlspecialchars($pet['name']); ?>"
                     onerror="this.src='assets/images/homeImages/petPics/default-pet.jpg'">        
            </div>
        </div>
        
        <div class="petContent">
            <div class="petText">
                <p class="name"><?php echo htmlspecialchars($pet['name']); ?></p>
                <div class="details">
                    <p class="petTypeText">
                        <?php echo htmlspecialchars($pet['breed']); ?> | <?php echo $ageText; ?> | <?php echo htmlspecialchars($gender); ?>
                    </p>
                    <ul class="attrList">
                        <li><span class="attrLabel">Coat Length</span><span class="attrValue"><?php echo htmlspecialchars($coatLength); ?></span></li>
                        <li><span class="attrLabel">Color</span><span class="attrValue"><?php echo htmlspecialchars($color); ?></span></li>
                        <li><span class="attrLabel">Vaccinated</span><span class="attrValue"><?php echo htmlspecialchars($vaccinated); ?></span></li>
                        <li><span class="attrLabel">Neutered/Spayed</span><span class="attrValue"><?php echo htmlspecialchars($neutered); ?></span></li>
                    </ul>
                    <p class="petDesc"><?php echo htmlspecialchars($personality); ?></p>
                    <p class="fee">Adoption Fee: <strong>₱<?php echo number_format($pet['price'], 2); ?></strong></p>
                </div>
            </div>

            <div class="petControls">
                <img class="heartIcon" src="assets/images/ourAnimalsImages/heart icon.svg" alt="">
                <div class="adoption" >
                    <div class="adoptionBg"></div>
                    <p class="adoptionText">Considering <?php echo htmlspecialchars($pet['name']); ?> for adoption?</p>
                    <a href="user-application-page.php?petId=<?php echo $pet['petID']; ?>" class="adoptionBtn">Apply Now</a>
                    <a href="faqs.php">
                        <div class="adoptionBtn">Read FAQs</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Pet Details Con For media Breakage -->
        <div id="bottomAdoption" class="adoption" >
            <div class="bottomAdoptionBg adoptionBg"></div>
            <p class="bottomAdoptionText adoptionText">Considering <?php echo htmlspecialchars($pet['name']); ?> for adoption?</p>
            <a href="user-application-page.php?petId=<?php echo $pet['petID']; ?>" class="bottomAdoptionBtn adoptionBtn">Apply Now</a>
            <a href="faqs.php">
                <div class="bottomAdoptionBtn adoptionBtn">Read FAQs</div>
            </a>
        </div>
            
    </div>
    <?php endif; ?>


     <?php include __DIR__ . '/../includes/partials/footer.php'; ?>


</body>
</html>