<?php
$pageTitle = "Privacy Policy | SmartCulator – Free Online Calculators";
$pageDesc = "Read the privacy policy of SmartCulator. Learn how we collect, use, and protect your personal data when you use our free online calculator tools.";
$pageKeywords = "SmartCulator Privacy Policy, Data Protection, Cookie Policy, User Information";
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
  <meta name="author" content="SmartCulator" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />

  <!-- Open Graph (Facebook & LinkedIn) -->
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

  <main>
    <section id="blog" class="blog-section">
    <section class="privacy-policy">
      <div class="container">
        <h1>Privacy Policy</h1>
        <p>Last Updated: June 15, 2025</p>

        <p>At <strong>SmartCulator</strong> (https://smartculator.com), we value your privacy. This Privacy Policy outlines how we collect, use, and protect your information when you use our free online calculators.</p>

        <h2>1. Information We Collect</h2>
        <p>We do not collect personal data like names or emails for basic tool usage. However, when you contact us or subscribe to updates, we may collect your email address or name voluntarily.</p>

        <h2>2. Log Data & Cookies</h2>
        <p>Like many websites, we collect standard log data such as browser type, pages visited, and time spent using Google Analytics. We also use cookies to improve user experience.</p>

        <h2>3. How We Use Your Information</h2>
        <ul>
          <li>To provide and maintain calculator services</li>
          <li>To improve performance and user experience</li>
          <li>To respond to your queries or feedback</li>
          <li>For analytics and performance monitoring</li>
        </ul>

        <h2>4. Third-Party Services</h2>
        <p>We may use trusted third-party services such as Google AdSense and Google Analytics which may collect and use your data under their own privacy policies.</p>

        <h2>5. Your Data Rights</h2>
        <p>You have the right to request deletion of your personal data that we may have, and can manage cookie preferences via your browser settings.</p>

        <h2>6. External Links</h2>
        <p>Our website may contain links to external sites. We are not responsible for their content or privacy practices.</p>

        <h2>7. Children’s Privacy</h2>
        <p>SmartCulator does not knowingly collect information from children under 13. If we discover such data, we will delete it immediately.</p>

        <h2>8. Changes to This Policy</h2>
        <p>We may update this policy occasionally. Changes will be reflected on this page with a new "Last Updated" date.</p>

        <h2>9. Contact Us</h2>
        <p>If you have any questions regarding this Privacy Policy, please email us at <a href="mailto:contact@smartculators.com">contact@smartculators.com</a>.</p>
      </div>
    </section>
    </section>
  </main>
    <?php include 'footer.php' ?>


</body>
</html>
