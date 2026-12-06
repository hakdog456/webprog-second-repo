<?php require_once __DIR__ . '/../includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jurassic Bark | FAQs</title>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600&family=Slackey&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/faqs.css?v=<?php echo filemtime(__DIR__ . '/assets/css/faqs.css'); ?>">
  <link rel="stylesheet" href="assets/css/globalFooterNav.css?v=<?php echo filemtime(__DIR__ . '/assets/css/globalFooterNav.css'); ?>">
  <script defer src="assets/js/global.js?v=<?php echo filemtime(__DIR__ . '/assets/js/global.js'); ?>"></script>
  <script defer src="assets/js/adminNavRedirect.js?v=<?php echo filemtime(__DIR__ . '/assets/js/adminNavRedirect.js'); ?>"></script>
</head>

<body>

  <?php include __DIR__ . '/../includes/partials/nav.php'; ?>


  <main>
    <div class="faq-container">
      <div class="faq-image">
        <img src="assets/images/cat image faq's.png" alt="Cat Background" width="813" height="587" loading="lazy">
      </div>

<div class="faq-box">
  <!-- inner scroll wrapper: keeps the scrollbar inset inside the box's
       rounded corners instead of hugging the curved edge -->
  <div class="faq-scroll">
  <h2>FREQUENTLY ASKED QUESTIONS</h2>

  <details>
    <summary>How can I adopt a pet from your organization?</summary>
    <p>You can visit our adoption center or check our online listings to see available pets. Once you’ve found your match, fill out the adoption form and wait for approval from our team.</p>
  </details>

  <details>
    <summary>What are the requirements for adoption?</summary>
    <p>You must be at least 18 years old, provide a valid ID, proof of residence, and agree to a short interview to ensure a good match between you and your new pet.</p>
  </details>

  <details>
    <summary>Are the pets already vaccinated and neutered?</summary>
    <p>Yes! Most of our cats and dogs are vaccinated and neutered before adoption. For small animals, fish, or birds, health checks are done and care instructions are provided.</p>
  </details>

  <details>
    <summary>Can I meet the pet before adopting?</summary>
    <p>Absolutely! We encourage meet-and-greet sessions to help you connect with the pet and make sure it’s the right fit for your lifestyle.</p>
  </details>

  <details>
    <summary>How much is the adoption fee?</summary>
    <p>Fees vary depending on the species and medical treatments done (like vaccination or neutering). This fee helps cover care, food, and shelter for the animals.</p>
  </details>

  <details>
    <summary>What should I prepare before bringing a new pet home?</summary>
    <p>Prepare a safe and comfortable space, appropriate food, and basic supplies such as a bed, cage, or tank—depending on the pet type.</p>
  </details>

  <details>
    <summary>What if I already have other pets at home?</summary>
    <p>That’s okay! We’ll help you choose a pet that can adapt well to multi-pet households and provide guidance on introducing them safely.</p>
  </details>

  <details>
    <summary>Do you also have small animals like hamsters or rabbits?</summary>
    <p>Yes! We have small pets like hamsters, rabbits, and guinea pigs available for adoption. They make great companions in smaller living spaces.</p>
  </details>

  <details>
    <summary>Are there fish and birds available for adoption too?</summary>
    <p>Definitely! We have a variety of fish (freshwater and saltwater) and birds such as parrots, cockatiels, and lovebirds ready to find loving homes.</p>
  </details>

  <details>
    <summary>What if I’m a first-time pet owner?</summary>
    <p>No worries! Our staff will walk you through everything you need to know—from food and housing to proper care and bonding tips.</p>
  </details>

  <details>
    <summary>Can I return a pet if it doesn’t work out?</summary>
    <p>If it’s not a perfect match, contact us so we can ensure the pet’s safe return and help them find another suitable home.</p>
  </details>

  <details>
    <summary>How do I know which pet suits me best?</summary>
    <p>Consider your space, time, and lifestyle. Dogs need more outdoor time, while fish and small pets require less hands-on interaction but consistent care.</p>
  </details>

  <details>
    <summary>Do you offer pet care tips or training advice?</summary>
    <p>Yes! We provide handouts and online resources for each pet type—covering feeding, cleaning, and behavior management.</p>
  </details>

  <details>
    <summary>How often should I bring my pet to the vet?</summary>
    <p>A general check-up once or twice a year is recommended. Younger or senior pets may need more frequent visits.</p>
  </details>

  <details>
    <summary>Can I volunteer or donate instead of adopting?</summary>
    <p>Of course! We always welcome volunteers and donations. Your help goes directly toward food, shelter, and medical care for the animals.</p>
  </details>

  <details>
    <summary>What should I do if I find a stray animal?</summary>
    <p>Contact us immediately or bring the animal to our shelter. We’ll check for microchips and do our best to reunite them with their owner.</p>
  </details>

  <details>
    <summary>Where are you located and what are your operating hours?</summary>
    <p>You can visit us at Tarlac State University - San Isidro Campus,
Brgy. San Isidro, Tarlac City, 2300 Tarlac. We’re open Monday to Saturday, from 9:00 AM to 5:00 PM.</p>
  </details>
  </div><!-- /.faq-scroll -->
</div>

    </div>
  </main>

  <!--Insert footer here-->
     <?php include __DIR__ . '/../includes/partials/footer.php'; ?>


</body>
</html>
