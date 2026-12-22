# SmartCulator – Free Online Calculators & Converters (PHP, HTML, CSS, JavaScript)

SmartCulator is a responsive **online calculator website** with 14 free tools for students, professionals and small businesses, including a **scientific calculator, EMI calculator, GST calculator, CGPA calculator, BMI calculator, currency converter and unit converter**.

**Live site:** https://www.smartculators.com

## Tools

### General and student calculators
- **Simple Calculator** for everyday arithmetic
- **Scientific Calculator** with trigonometry, logarithms and roots
- **Age Calculator** by date of birth
- **BMI Calculator** (Body Mass Index)
- **Percentage and Grade Converter** for marks, grades and CGPA
- **CGPA / SGPA / GPA Calculator**
- **Unit Converter** for length, weight, temperature, speed and area

### Finance tools
- **EMI Calculator** for home, car and personal loans
- **SIP and SWP Calculator** for mutual fund planning
- **GST Calculator**
- **Discount Calculator**
- **Currency Converter** with live exchange rates

### Programmer and design tools
- **Binary, Decimal and Hexadecimal Converter**
- **Color Picker and Color Code Converter** (HEX, RGB, HSL)

## Tech Stack
- PHP (shared header and footer)
- HTML5, CSS3, vanilla JavaScript
- Apache `.htaccess` (HTTPS redirect, clean URLs, caching, compression)
- [ExchangeRate-API](https://www.exchangerate-api.com/) for currency rates

## Run Locally
1. Install PHP.
2. Clone the repository and open the folder:
   ```bash
   git clone https://github.com/YOUR-USERNAME/smartculators.git
   cd smartculators
   ```
3. Start the built-in server:
   ```bash
   php -S localhost:8000
   ```
4. Open http://localhost:8000

## Currency Converter Setup
Get a key from ExchangeRate-API and replace `YOUR_API_KEY` in `currency.php`. The key is used in browser JavaScript, so visitors can see it. Do not commit your real key.

## Contact
contact@smartculators.com
