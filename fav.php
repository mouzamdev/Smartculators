<!-- Include in <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
  h2 {
    text-align: center;
    color: #0072ff;
    margin-bottom: 20px;
  }

  .filter-buttons {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .filter-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    min-width: 100px;
    transition: background 0.3s;
  }

  .filter-btn:hover,
  .filter-btn.active {
    background-color: #0056b3;
  }

  .tool-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
    padding: 0 12px;
    max-width: 1200px;
    margin: 0 auto;
    justify-content: center;
  }

  .tool-card {
    background-color: #fff;
    padding: 16px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    text-decoration: none;
    color: #0072ff;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #eee;
    word-wrap: break-word;
  }

  .tool-card i {
    display: block;
    font-size: 1.6rem;
    margin-bottom: 8px;
    color: #0072ff;
  }

  @media (max-width: 600px) {
    .tool-card i {
      font-size: 1.4rem;
    }
  }

  @media (max-width: 500px) {
    .tool-card {
      font-size: 0.95rem;
      padding: 14px;
    }

    .tool-grid {
      padding: 0 10px;
    }
  }

  @media (max-width: 768px) {
    .tools-section {
      width: 100%;
      padding: 20px 10px;
    }
  }
</style>


<!-- Tools Section -->
<section id="tools" class="tools-section">
  <h2>Free Online Calculators</h2>

  <!-- Filter Buttons -->
 

  <!-- Tool Cards -->
  <div class="tool-grid">
    <!-- General -->
    <a href="/simple.php" class="tool-card" data-category="general">
      <i class="fas fa-calculator"></i> Simple Calculator
    </a>
    <a href="/age-calc.php" class="tool-card" data-category="general">
      <i class="fas fa-user-clock"></i> Age Calculator
    </a>
    <a href="/bmi-calc.php" class="tool-card" data-category="general">
      <i class="fas fa-weight"></i> BMI Calculator
    </a>

    <!-- Finance -->
    <a href="/emi-calc.php" class="tool-card" data-category="finance">
      <i class="fas fa-credit-card"></i> EMI Calculator
    </a>
    <a href="/gst-calc.php" class="tool-card" data-category="finance">
      <i class="fas fa-receipt"></i> GST Calculator
    </a>
    <a href="/dis-calc.php" class="tool-card" data-category="finance">
      <i class="fas fa-percent"></i> Discount Calculator
    </a>
    <a href="/currency.php" class="tool-card" data-category="finance">
      <i class="fas fa-dollar-sign"></i> Currency Converter
    </a>
    <a href="/sip-calculator.php" class="tool-card" data-category="finance">
      <i class="fas fa-piggy-bank"></i> SIP Calculator
    </a>

    <!-- Academic -->
    <a href="/percentage.php" class="tool-card" data-category="academic">
      <i class="fas fa-percent"></i> Grade Converter
    </a>
    <a href="/cgpa.php" class="tool-card" data-category="academic">
      <i class="fas fa-graduation-cap"></i> CGPA/SGPA/GPA Calculator
    </a>

    <!-- Programmer -->
    <a href="/scientific.php" class="tool-card" data-category="programmer">
      <i class="fas fa-flask"></i> Scientific Calculator
    </a>
    <a href="/bin-con.php" class="tool-card" data-category="programmer">
      <i class="fas fa-code"></i> Programmer Converter Tool
    </a>
    <a href="/unit-conv.php" class="tool-card" data-category="programmer">
      <i class="fas fa-ruler-combined"></i> Unit Converter
    </a>
    <a href="/color-pick.php" class="tool-card" data-category="programmer">
      <i class="fas fa-palette"></i> Color Picker & Converter
    </a>
  </div>
</section>

<!-- JavaScript at END -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.tool-card');

    buttons.forEach(button => {
      button.addEventListener('click', () => {
        // Remove active class from all buttons
        buttons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        const filter = button.dataset.filter;

        cards.forEach(card => {
          if (filter === 'all' || card.dataset.category === filter) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  });
</script>
