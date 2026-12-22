<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartCulator</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: sans-serif;
    }

    header {
      background-color: rgb(0, 171, 255);
      color: #fff;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      position: relative;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 15px;
    }

    .nav-links li {
      position: relative;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      padding: 8px 12px;
      display: block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #0b93d5;
      z-index: 10;
      top: 100%;
      left: 0;
      min-width: 200px;
    }

    .dropdown-content li a {
      padding: 10px;
    }

    .dropdown:hover .dropdown-content,
    .dropdown:focus-within .dropdown-content {
      display: block;
    }

    /* Hamburger */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 4px;
    }

    .hamburger div {
      width: 25px;
      height: 3px;
      background-color: white;
    }

    /* Responsive Mobile Styles */
    @media (max-width: 768px) {
      .hamburger {
        display: flex;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        background-color: rgb(0, 171, 255);
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        padding: 10px 0;
        z-index: 99;
      }

      .nav-links.active {
        display: flex;
      }

      .dropdown-content {
        position: static;
        background-color: #1b9ddf;
      }

      .dropdown:hover .dropdown-content {
        display: none;
      }

      .dropdown.open .dropdown-content {
        display: block;
      }
    }

    
  .logo {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  transition: transform 0.3s ease;
}

.logo:hover {
  transform: scale(1.02);
}

.logo-icon {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: filter 0.3s ease;
}

.logo:hover .logo-icon {
  filter: drop-shadow(0 0 6px rgba(0, 123, 255, 0.4));
}

.logo-text {
  font-size: 24px;
  font-weight: bold;
  color: white;
  font-family: sans-serif;
}

@media (max-width: 768px) {
  .logo-icon {
    width: 36px;
    height: 36px;
  }
  .logo-text {
    font-size: 18px;
  }
}
  </style>
</head>
<body>

<header>
  <nav class="navbar">
        <a href="/index.php" class="logo">
  <div class="logo-icon">
    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="12" cy="12" r="12" fill="#007BFF"/>
      <rect x="6.5" y="5" width="11" height="14" rx="1.5" fill="white"/>
      <line x1="7.5" y1="8" x2="16.5" y2="8" stroke="#007BFF" stroke-width="1.5"/>
      <circle cx="8.5" cy="11" r="1" fill="#007BFF"/>
      <circle cx="11.5" cy="11" r="1" fill="#007BFF"/>
      <circle cx="14.5" cy="11" r="1" fill="#007BFF"/>
      <circle cx="8.5" cy="14" r="1" fill="#007BFF"/>
      <circle cx="11.5" cy="14" r="1" fill="#007BFF"/>
      <circle cx="14.5" cy="14" r="1" fill="#007BFF"/>
    </svg>
  </div>
  <span class="logo-text">SmartCulator</span>
</a>

    <div class="hamburger" onclick="toggleMenu()">
      <div></div>
      <div></div>
      <div></div>
    </div>
    <ul class="nav-links">
      <li><a href="/"><strong>Home</strong></a></li>

      <li class="dropdown">
        <a href="#" onclick="toggleDropdown(event)"><strong>🧮 General Calculators</strong></a>
        <ul class="dropdown-content">
          <li><a href="/simple.php"><b>Simple Calculator</b></a></li>
           <li><a href="/scientific.php"><b>Scientific Calculator</b></a></li>
          <li><a href="/age-calc.php"><b>Age Calculator</b></a></li>
          <li><a href="/bmi-calc.php"><b>BMI Calculator</b></a></li>
          <li><a href="/percentage.php"><b>Percentage & Grade Converter</b></a></li>
         
          <li><a href="/unit-conv.php"><b>All-in-One Unit Converter</b></a></li>
          <li><a href="/cgpa.php"><b>CGPA/SGPA/GPA Calculator</b></a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#" onclick="toggleDropdown(event)"><strong>💰 Finance Tools </strong></a>
        <ul class="dropdown-content">
          <li><a href="/emi-calc.php"><b>EMI Calculator</b></a></li>
          <li><a href="/gst-calc.php"><b>GST Calculator</b></a></li>
          <li><a href="/dis-calc.php"><b>Discount Calculator</b></a></li>
          <li><a href="/currency.php"><b>Currency Converter</b></a></li>
          <li><a href="/sip-calculator.php"><b>SIP Calculator</b></a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#" onclick="toggleDropdown(event)"><strong>💻 Programmer Tools</strong></a>
        <ul class="dropdown-content">
          <li><a href="/scientific.php"><b>Scientific Calculator</b></a></li>
          <li><a href="/bin-con.php"><b>Binary, Decimal, Hex Converter</b></a></li>
          <li><a href="/color-pick.php"><b>All-in-One Color Picker & Converter</b></a></li>
        </ul>
      </li>

    <li><a href="/articles.php"><strong>Articles</strong></a></li>

      <li><a href="/contact.php"><strong>Contact</strong></a></li>
      <li><a href="/about.php"><strong>About</strong></a></li>
    </ul>
  </nav>
</header>

<script>
  function toggleMenu() {
    document.querySelector('.nav-links').classList.toggle('active');
  }

  function toggleDropdown(event) {
    event.preventDefault();
    const dropdown = event.target.closest('.dropdown');
    dropdown.classList.toggle('open');
  }
</script>

</body>
</html>
