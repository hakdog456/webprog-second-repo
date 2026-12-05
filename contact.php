<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jurassic Bark | Contact Us</title>
    <link rel="stylesheet" href="contact.css" />
    <script defer src="adminNavRedirect.js"></script>
    <script
      src="https://kit.fontawesome.com/a2e0ad8c1a.js"
      crossorigin="anonymous"
    ></script>
    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Slackey&display=swap"
      rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="globalFooterNav.css" />
    <script defer src="global.js"></script>
  </head>
  <body>
    <?php include 'partials/nav.php'; ?>


    <!-- Contact Section -->
    <section class="contact-section">
      <div class="contact-container">
        <div class="contact-image">
          <img src="images/Dogs image contact.png" alt="Dog background" />
        </div>
        <div class="contact-form">
          <h2>Contact us!</h2>
          <form onsubmit="return openMailto(this);">
            <label>Name:</label>
            <input type="text" name="name" placeholder="Your Name" required />

            <label>Email:</label>
            <input type="email" name="email" placeholder="Your Email" required />

            <label>Subject:</label>
            <input type="text" name="subject" placeholder="Subject" required />

            <label>Message:</label>
            <textarea rows="4" name="message" placeholder="Your Message" required></textarea>

            <div class="bottom-row">
              <p class="call">or call 0912-345-6789.</p>
              <button type="submit">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- Insert Footer -->
    <?php include 'partials/footer.php'; ?>

    <script>
      function openMailto(form) {
        const name = encodeURIComponent(form.name.value);
        const email = encodeURIComponent(form.email.value);
        const subject = encodeURIComponent(form.subject.value);
        const message = encodeURIComponent(form.message.value);

        const mailtoLink = `mailto:jurassicbark@gmail.com?subject=${subject}&body=Name: ${name}%0AEmail: ${email}%0A%0A${message}`;

        alert("Your email client will open. Please send the email from there.");
        alert("If you do not have a default mail client, please contact us at jurassicbark@gmail.com or call 0912-345-6789.")
        window.location.href = mailtoLink; // opens default email client
        return false; // prevent actual form submit
      }
    </script>
  </body>
</html>
