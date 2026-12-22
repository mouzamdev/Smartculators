<?php
$pageTitle = "Contact Us | SmartCulator – Reach Our Calculator Experts";
$pageDesc = "Have questions about SmartCulator's online tools? Contact us via email or fill out the form. We respond quickly to all queries.";
$pageKeywords = "Contact SmartCulator, calculator support, online tools, SmartCulator team, feedback, email support";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Dynamic SEO Meta Tags -->
  <title><?= $pageTitle ?></title>
  <meta name="title" content="<?= $pageTitle ?>" />
  <meta name="description" content="<?= $pageDesc ?>" />
  <meta name="keywords" content="<?= $pageKeywords ?>" />
  <meta name="author" content="SmartCulator Team" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />

  <!-- Open Graph (Facebook, LinkedIn) -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= $pageTitle ?>" />
  <meta property="og:description" content="<?= $pageDesc ?>" />
  <meta property="og:url" content="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />
  <meta property="og:image" content="https://www.smartculators.com/images/og-image.jpg" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= $pageTitle ?>" />
  <meta name="twitter:description" content="<?= $pageDesc ?>" />
  <meta name="twitter:image" content="https://www.smartculators.com/images/og-image.jpg" />

  <!-- External CSS & JS -->
  <link rel="stylesheet" href="styles.css" />
  <script src="script.js" defer></script>
</head>

<body>

  <?php include 'header.php' ?>

  <main>
    <section class="contact-section">
      <div class="container">
        <h1>Contact Us</h1>
        <p>Have questions, feedback, or suggestions? We're here to help. Reach out to us through the form below or email us directly.</p>

        <form action="mailto:contact@smartculators.com" method="POST" enctype="text/plain" class="contact-form">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" required />

          <label for="email">Your Email</label>
          <input type="email" id="email" name="email" required />

          <label for="message">Your Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>

          <button type="submit">Send Message</button>
        </form>

        <p>You can also email us directly at: <a href="mailto:contact@smartculators.com">contact@smartculators.com</a></p>
      </div>
    </section>
  </main>

      <?php include 'footer.php' ?>

</body>
</html>
