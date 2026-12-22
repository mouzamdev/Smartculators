<!DOCTYPE html>
<html lang="en">
<?php
$pageTitle = "Terms and Conditions | SmartCulator";
$pageDesc = "Read the Terms and Conditions for using SmartCulator's free online calculators. Learn about user rights, responsibilities, and legal disclaimers.";
$pageKeywords = "SmartCulator Terms, Terms and Conditions, Online Calculator Usage Policy";
$pageAuthor = "SmartCulator Team";
?>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Primary Meta Tags -->
  <title><?= $pageTitle ?></title>
  <meta name="title" content="<?= $pageTitle ?>" />
  <meta name="description" content="<?= $pageDesc ?>" />
  <meta name="keywords" content="<?= $pageKeywords ?>" />
  <meta name="author" content="<?= $pageAuthor ?>" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= $pageTitle ?>" />
  <meta property="og:description" content="<?= $pageDesc ?>" />
  <meta property="og:url" content="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />
  <meta property="og:image" content="https://www.smartculators.com/images/og-terms.jpg" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= $pageTitle ?>" />
  <meta name="twitter:description" content="<?= $pageDesc ?>" />
  <meta name="twitter:image" content="https://www.smartculators.com/images/og-terms.jpg" />

  <!-- Stylesheet -->
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
  <?php include 'header.php' ?>
<section id="blog" class="blog-section">
  <main class="terms-container">
    <section class="terms-content">
      <h1>Terms and Conditions</h1>
      <p>Last Updated: June 15, 2025</p>

      <h2>1. Introduction</h2>
      <p>Welcome to <strong>SmartCulator.com</strong>. By accessing and using our website, you agree to comply with and be bound by the following terms and conditions.</p>

      <h2>2. Use of Services</h2>
      <p>SmartCulator provides free online calculators for educational, financial, and informational purposes only. Users must not misuse the tools or use them for illegal activities.</p>

      <h2>3. Intellectual Property</h2>
      <p>All content, design, and tools on this site are the property of SmartCulator unless otherwise stated. Unauthorized use, copying, or distribution is prohibited.</p>

      <h2>4. Accuracy of Results</h2>
      <p>While we strive for accuracy, the results provided by our calculators should be considered as estimations. Always consult a professional for financial or legal decisions.</p>

      <h2>5. External Links</h2>
      <p>Our website may contain links to third-party websites. We are not responsible for the content or accuracy of those external sites.</p>

      <h2>6. Limitation of Liability</h2>
      <p>SmartCulator is not liable for any direct, indirect, incidental, or consequential damages resulting from the use or misuse of the website or tools provided.</p>

      <h2>7. Modifications</h2>
      <p>We reserve the right to update or modify these terms at any time without prior notice. Users are advised to check this page periodically for any changes.</p>

      <h2>8. Governing Law</h2>
      <p>These terms and conditions are governed by the laws of Pakistan. Any disputes shall be handled in local courts under Pakistani jurisdiction.</p>

      <h2>9. Contact Us</h2>
      <p>If you have any questions about these Terms, you can reach us at <a href="mailto:contact@smartculators.com">contact@smartculators.com</a>.</p>
    </section>
    </section>
  </main>

      <?php include 'footer.php' ?>

</body>
</html>
