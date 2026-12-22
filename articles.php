<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SmartCulator Blog Articles</title>
  <link rel="stylesheet" href="styles.css"> <!-- Your existing CSS file -->

  <style>
    body {
      font-family: sans-serif;
      background-color: #f8f9fa;
    }

    .blog-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .blog-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .blog-header h1 {
      font-size: 36px;
      color: #007bff;
    }

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .blog-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      transition: transform 0.2s ease;
    }

    .blog-card:hover {
      transform: translateY(-5px);
    }

    .blog-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .blog-content {
      padding: 20px;
    }

    .blog-content h2 {
      font-size: 20px;
      color: #007bff;
      margin-bottom: 10px;
    }

    .blog-content p {
      font-size: 14px;
      color: #444;
    }

    .read-more {
      display: inline-block;
      margin-top: 10px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    .read-more:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php include('header.php'); ?> <!-- Navbar -->

<div class="blog-container">
  <div class="blog-header">
    <h1>📝 SmartCulator Articles & Guides</h1>
    <p>Explore smart tips, how-tos, and guides for every calculator tool we offer.</p>
  </div>
 

  <div class="blog-grid">

    <!-- Blog 1 -->
    <div class="blog-card">
      <img src="images/art1.png" alt="Scientific Calculator Article">
      <div class="blog-content">
        <h2>Best Free Online Scientific Calculator for Students & Engineers</h2>
        <p>Looking for a reliable scientific calculator online that’s fast, accurate, and free? Whether you're a university student solving trigonometric equations or an engineer working on physics formulas, having access to the best free scientific calculator can change the game.</p>
        <a href="/articles/Best-Free-Online-Scientific-Calculator.php" class="read-more">Read More →</a>
      </div>
    </div>

    <!-- Blog 2 -->
    <div class="blog-card">
      <img src="/images/art2.png" alt="EMI Article">
      <div class="blog-content">
        <h2>EMI Calculator for Home, Car & Personal Loans [No Signup Needed]</h2>
        <p>Want to calculate your monthly loan payments instantly without the hassle of registration or app downloads? You’re in the right place. Our EMI calculator helps you compute accurate EMI values for your home, car, or personal loans — completely free and user-friendly.</p>
        <a href="/articles/emi-calculator-free-online.php" class="read-more">Read More →</a>
      </div>
    </div>

    <!-- Blog 3 -->
    <div class="blog-card">
      <img src="/images/art3.png" alt="CGPA Article">
      <div class="blog-content">
        <h2>Free Currency Converter Online: Real-Time USD, EUR, INR, GBP Rates</h2>
        <p>Need to convert USD to INR, EUR to GBP, or check real-time forex rates without downloading apps or signing up? You’re in the right place. Our free currency converter tool is fast, accurate, mobile-friendly, and ad-free — perfect for freelancers, travelers, digital nomads, and traders.</p>
        <a href="/articles/Free-Currency-Converter-Online.php" class="read-more">Read More →</a>
      </div>
    </div>

    <!-- Add more blog cards here -->

  </div>
</div>

<?php include('footer.php'); ?> <!-- Footer -->

</body>
</html>
