<?php
$pageTitle = "Disclaimer | SmartCulator";
$pageDesc = "Disclaimer for SmartCulator – Understand the limitations of online calculators, general information policy, and liability disclaimers.";
$pageKeywords = "SmartCulator Disclaimer, Online Calculator Accuracy, Liability Statement";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- SEO Meta Tags -->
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

  <!-- Styles & Scripts -->
  <link rel="stylesheet" href="styles.css" />
  <script src="script.js" defer></script>
</head>

<body>
  <?php include 'header.php' ?>

  <main class="disclaimer-container">
    <section id="blog" class="blog-section">
    <section class="disclaimer-content">
      <h1>Disclaimer</h1>
      <p>Last Updated: June 15, 2025</p>

      <h2>1. General Information</h2>
      <p>The content provided on <strong>SmartCulator.com</strong> is for general informational purposes only. All tools and calculators are intended to provide quick estimates and guidance.</p>

      <h2>2. No Professional Advice</h2>
      <p>The tools on this website do not replace professional advice. For accurate financial, legal, medical, or other expert guidance, please consult a certified professional.</p>

      <h2>3. Accuracy of Results</h2>
      <p>While we strive for accuracy, we do not guarantee the results provided by our calculators. Calculations may vary due to user input or interpretation of formulas. Use the results at your own discretion.</p>

      <h2>4. External Links</h2>
      <p>SmartCulator may contain links to external websites. We are not responsible for the content or reliability of these third-party sites.</p>

      <h2>5. Limitation of Liability</h2>
      <p>We are not liable for any direct or indirect damages resulting from the use of this website or reliance on any information or tools provided herein.</p>

      <h2>6. Consent</h2>
      <p>By using SmartCulator.com, you hereby consent to our disclaimer and agree to its terms.</p>

      <h2>7. Updates</h2>
      <p>This disclaimer may be updated at any time. We advise you to review this page regularly for changes.</p>

      <h2>8. Contact</h2>
      <p>If you have any questions regarding this disclaimer, contact us at <a href="mailto:contact@smartculators.com">contact@smartculators.com</a>.</p>
    </section>
    </section>
  </main>

   <?php include 'footer.php' ?>

</body>
</html>
