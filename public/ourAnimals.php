<?php
// The public listing is available pets only. Adopted pets are excluded
// SERVER-SIDE so the availability truth lives in one place; consumers
// that need the full roster (admin tooling, pet headers) pass
// ?includeAdopted=1.
require_once __DIR__ . '/../includes/db.php';
$includeAdopted = isset($_GET['includeAdopted']);
$sql = 'SELECT petID AS petId, name, type, breed, age, price, details, imageDirectory, adoptedById FROM pets'
     . ($includeAdopted ? '' : ' WHERE adoptedById IS NULL OR adoptedById = 0')
     . ' ORDER BY petID DESC';
$mysqli = db_mysqli();
$result = $mysqli->query($sql);

if (isset($_GET['json'])) {
    if (!$result) {
        // Server error - never echo mysqli error text to the browser
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Could not load pets.']);
        exit;
    }
    $pets = [];
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row;
    }
    $result->free();
    header('Content-Type: application/json');
    echo json_encode($pets);
    exit;
}

// HTML branch: the same roster is embedded into #petsData below so the grid
// paints from server-rendered data instead of waiting on a ?json fetch.
$pets = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurassic Bark | Animals List</title>
    <link rel="stylesheet" href="assets/css/ourAnimals.css?v=<?php echo filemtime(__DIR__ . '/assets/css/ourAnimals.css'); ?>">
    <link rel="stylesheet" href="assets/css/global-application-styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/global-application-styles.css'); ?>">
    <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
    <script defer src="assets/js/ourAnimals.js?v=<?php echo filemtime(__DIR__ . '/assets/js/ourAnimals.js'); ?>"></script>
    <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
    <script defer src="assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/assets/js/adminNavRedirect.js'); ?>"></script>
</head>
<body>
    <div id="petsData" data-pets='<?php echo htmlspecialchars(json_encode($pets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>' hidden></div>

    <!-- Skip link: visible only when keyboard-focused, jumps past the nav -->
    <a class="skipLink" href="#mainContent">Skip to main content</a>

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
            <img src="assets/images/homeImages/Jurassic Bark.webp" alt="" width="168" height="36">
        </div>
        <div class="mainNav">
            <p><a href="index.php">Home</a></p>
            <p> <a href="aboutUs.php">About Us</a></p>
            <p> <a href="ourAnimals.php">Our Animals</a></p>
            <p><a href="contact.php">Contact Us</a></p>
            <p><a href="faqs.php">FAQs</a></p>
        </div>
        <div class="navControls">
            <!-- Search SVG -->
            <svg class="searchIcon" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18.3333 31.6667C25.6971 31.6667 31.6667 25.6971 31.6667 18.3333C31.6667 10.9695 25.6971 5 18.3333 5C10.9695 5 5 10.9695 5 18.3333C5 25.6971 10.9695 31.6667 18.3333 31.6667Z" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M35 35L27.75 27.75" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <!-- User Svg -->
            <a href="user-profile.php">
                <svg class="userIcon" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M33.3337 35V31.6667C33.3337 29.8986 32.6313 28.2029 31.381 26.9526C30.1308 25.7024 28.4351 25 26.667 25H13.3337C11.5655 25 9.86986 25.7024 8.61961 26.9526C7.36937 28.2029 6.66699 29.8986 6.66699 31.6667V35" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M19.9997 18.3333C23.6816 18.3333 26.6663 15.3486 26.6663 11.6667C26.6663 7.98477 23.6816 5 19.9997 5C16.3178 5 13.333 7.98477 13.333 11.6667C13.333 15.3486 16.3178 18.3333 19.9997 18.3333Z" stroke="#223125" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </div>
    </div>

    <div class="navMobileSlide">
        <div class="navItem">
            <a href="index.php"><p>HOME</p></a>
        </div>
        
        <div class="navItem">
            <a href="aboutUs.php"><p>ABOUT US</p></a>
        </div>

        <div class="navItem">
            <a href="ourAnimals.php"><p>OUR ANIMALS</p></a>
        </div>

        <div class="navItem">
            <a href="contact.php"><p>CONTACT US</p></a>
        </div>

        <div class="navItem">
            <a href="faqs.php"><p>FAQs</p></a>
        </div>

    </div>

    <div class="searchBarSection" id="mainContent">
        <div class="searchBar">
            <img src="assets/images/ourAnimalsImages/search.svg" alt="">
            <input type="search" id="petSearch" aria-label="Search pets" placeholder="Search pets...">
        </div>
        <div class="filterBar">
            <select id="filterSpecies" aria-label="Filter by species">
                <option value="">All species</option>
                <?php
                // Species options come from the live pets table so the filter
                // can never go stale when new species are added.
                $speciesTypes = array_values(array_unique(array_filter(array_map(
                    fn($p) => trim((string)($p['type'] ?? '')),
                    $pets
                ))));
                sort($speciesTypes, SORT_NATURAL | SORT_FLAG_CASE);
                foreach ($speciesTypes as $speciesType) {
                    echo '<option value="' . htmlspecialchars($speciesType, ENT_QUOTES, 'UTF-8') . '">'
                        . htmlspecialchars($speciesType, ENT_QUOTES, 'UTF-8') . '</option>';
                }
                ?>
            </select>
            <select id="filterAge" aria-label="Filter by age">
                <option value="">All ages</option>
                <option value="young">Under 1 year</option>
                <option value="adult">1 - 7 years</option>
                <option value="senior">8+ years</option>
            </select>
            <select id="filterStatus" aria-label="Filter by status">
                <option value="">All statuses</option>
                <option value="available">Available</option>
                <option value="adopted">Adopted</option>
            </select>
            <select id="sortBy" aria-label="Sort pets">
                <option value="newest">Newest first</option>
                <option value="name">Name A-Z</option>
                <option value="ageAsc">Age: low to high</option>
                <option value="ageDesc">Age: high to low</option>
            </select>
        </div>
    </div>

    <div class="petsList" id="petsList"></div>

    <?php $navBase = ''; include __DIR__ . '/../includes/partials/footer.php'; ?>
</body>
</html>
