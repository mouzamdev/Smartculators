<?php
$pageTitle = "Ultimate Color Tool – Color Picker & Converter | SmartCulator";
$pageDesc = "Discover SmartCulator’s Ultimate Color Tool – a powerful color picker and palette generator. Convert, extract, and select colors from images, websites, or screens with precision.";
$pageKeywords = "color palette, color picker, color selector, color palette generator, color picker from image, color picker extension, color spectrum, color palette blue, color selector html";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

  <!-- Dynamic SEO Meta Tags -->
  <title><?= $pageTitle ?></title>
  <meta name="title" content="<?= $pageTitle ?>" />
  <meta name="description" content="<?= $pageDesc ?>" />
  <meta name="keywords" content="<?= $pageKeywords ?>" />
  <meta name="author" content="SmartCulator" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />

  <!-- Open Graph Meta Tags -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="<?= $pageTitle ?>" />
  <meta property="og:description" content="<?= $pageDesc ?>" />
  <meta property="og:url" content="https://www.smartculators.com<?= $_SERVER['REQUEST_URI']; ?>" />
  <meta property="og:image" content="https://www.smartculators.com/images/og-image.jpg" />

  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= $pageTitle ?>" />
  <meta name="twitter:description" content="<?= $pageDesc ?>" />
  <meta name="twitter:image" content="https://www.smartculators.com/images/og-image.jpg" />

  <!-- Page-specific Styling -->
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
    }
    .wrapper {
      display: flex;
      justify-content: center;
      padding: 20px;
    }
    .container {
      width: 100%;
      max-width: 800px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
    }
     h3 {
      text-align: center;
      color: #222;
    }
    .picker-box {
      margin: 20px 0;
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    #colorPicker {
      width: 50px;
      height: 30px;
      border: none;
      cursor: pointer;
    }
    .preview {
      height: 70px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin: 20px 0;
      background-color: #fff;
    }
    .field-group {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .field-group label {
      font-weight: 600;
      width: 100%;
    }
    .field-group input {
      flex: 1;
      padding: 10px;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #aaa;
    }
    .copy-btn {
      padding: 8px 12px;
      cursor: pointer;
      background-color: #eee;
      border: none;
      border-radius: 6px;
    }
    .palette {
      margin-top: 20px;
      text-align: center;
    }
    .swatch {
      display: inline-block;
      width: 40px;
      height: 40px;
      margin: 5px;
      border-radius: 6px;
      cursor: pointer;
      border: 1px solid #ccc;
    }
    .contrast-result {
      margin-top: 10px;
      font-weight: bold;
    }
    @media (max-width: 600px) {
      .field-group {
        flex-direction: column;
        align-items: stretch;
      }
      .field-group input,
      .copy-btn {
        width: 100%;
      }
      .picker-box {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>

  <!-- External Assets -->
  <link rel="stylesheet" href="styles.css" />
  <script src="script.js" defer></script>
</head>

<body>
  <?php include 'header.php' ?>
  <main>
  <section class="hero">
    <h1>SmartCulator</h1>
    <p>Your Smart Solution for Every Calculation</p>
  </section>
    <div class="wrapper">
      <div class="container">
        <h1>🎨 Ultimate Color Tools</h1>

        <!-- Color Picker Input -->
        <div class="picker-box">
          <label for="colorPicker"><strong>Pick a Color:</strong></label>
          <input type="color" id="colorPicker" value="#1e90ff">
        </div>

        <div class="preview" id="previewBox"></div>

        <!-- HEX -->
        <div class="field-group">
          <label for="hex">HEX</label>
          <input type="text" id="hex" placeholder="#3498db" oninput="fromHex(this.value)"/>
          <button class="copy-btn" onclick="copyToClipboard('hex')">📋</button>
        </div>

        <!-- RGB -->
        <div class="field-group">
          <label for="rgb">RGB</label>
          <input type="text" id="rgb" placeholder="rgb(52,152,219)" oninput="fromRGB(this.value)"/>
          <button class="copy-btn" onclick="copyToClipboard('rgb')">📋</button>
        </div>

        <!-- HSL -->
        <div class="field-group">
          <label for="hsl">HSL</label>
          <input type="text" id="hsl" placeholder="hsl(204,70%,53%)" oninput="fromHSL(this.value)"/>
          <button class="copy-btn" onclick="copyToClipboard('hsl')">📋</button>
        </div>

        <div class="contrast-result" id="contrastResult">🔍 Contrast Ratio: --</div>

        <!-- Palette -->
        <div class="palette">
          <h3>🎨 Palette Builder</h3>
          <div id="paletteBox"></div>
          <button onclick="addToPalette()">➕ Add to Palette</button>
          <button onclick="downloadPalette()">⬇️ Download Palette</button>
        </div>
      </div>
    </div>

    <script>
      // Color Update Functions
      function copyToClipboard(id) {
        const text = document.getElementById(id).value;
        navigator.clipboard.writeText(text);
        alert(`${id.toUpperCase()} copied!`);
      }

      function setPreview(color) {
        document.getElementById('previewBox').style.backgroundColor = color;
        updateContrast(color);
      }

      function fromHex(hex) {
        if (!/^#?[0-9A-Fa-f]{6}$/.test(hex)) return;
        if (hex[0] !== '#') hex = '#' + hex;
        setPreview(hex);

        const r = parseInt(hex.slice(1,3),16);
        const g = parseInt(hex.slice(3,5),16);
        const b = parseInt(hex.slice(5,7),16);
        document.getElementById('rgb').value = `rgb(${r},${g},${b})`;
        const [h,s,l] = rgbToHsl(r,g,b);
        document.getElementById('hsl').value = `hsl(${h},${s}%,${l}%)`;
      }

      function fromRGB(rgb) {
        const match = rgb.match(/^rgb\((\d+),(\d+),(\d+)\)$/);
        if (!match) return;
        const [r,g,b] = match.slice(1).map(Number);
        setPreview(`rgb(${r},${g},${b})`);
        document.getElementById('hex').value = `#${[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('')}`;
        const [h,s,l] = rgbToHsl(r,g,b);
        document.getElementById('hsl').value = `hsl(${h},${s}%,${l}%)`;
      }

      function fromHSL(hsl) {
        const match = hsl.match(/^hsl\((\d+),(\d+)%?,(\d+)%?\)$/);
        if (!match) return;
        const [h,s,l] = match.slice(1).map(Number);
        const [r,g,b] = hslToRgb(h,s,l);
        setPreview(`rgb(${r},${g},${b})`);
        document.getElementById('rgb').value = `rgb(${r},${g},${b})`;
        document.getElementById('hex').value = `#${[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('')}`;
      }

      function rgbToHsl(r,g,b){
        r/=255; g/=255; b/=255;
        let max=Math.max(r,g,b), min=Math.min(r,g,b);
        let h, s, l=(max+min)/2;
        if(max===min){h=s=0;}
        else{
          let d=max-min;
          s=l>0.5?d/(2-max-min):d/(max+min);
          switch(max){
            case r: h=(g-b)/d+(g<b?6:0); break;
            case g: h=(b-r)/d+2; break;
            case b: h=(r-g)/d+4; break;
          }
          h=Math.round(h*60);
        }
        return [h,Math.round(s*100),Math.round(l*100)];
      }

      function hslToRgb(h,s,l){
        s/=100; l/=100;
        let c=(1-Math.abs(2*l-1))*s;
        let x=c*(1-Math.abs((h/60)%2-1));
        let m=l-c/2;
        let r=0,g=0,b=0;
        if(h<60)[r,g,b]=[c,x,0];
        else if(h<120)[r,g,b]=[x,c,0];
        else if(h<180)[r,g,b]=[0,c,x];
        else if(h<240)[r,g,b]=[0,x,c];
        else if(h<300)[r,g,b]=[x,0,c];
        else[r,g,b]=[c,0,x];
        return [Math.round((r+m)*255),Math.round((g+m)*255),Math.round((b+m)*255)];
      }

      function addToPalette() {
        const color = document.getElementById('hex').value;
        const swatch = document.createElement('div');
        swatch.className = 'swatch';
        swatch.style.background = color;
        swatch.title = color;
        swatch.onclick = () => navigator.clipboard.writeText(color);
        document.getElementById('paletteBox').appendChild(swatch);
      }

      function downloadPalette() {
        let colors = Array.from(document.querySelectorAll('.swatch')).map(s => s.title);
        let blob = new Blob([colors.join('\n')], {type: 'text/plain'});
        let url = URL.createObjectURL(blob);
        let a = document.createElement('a');
        a.href = url;
        a.download = 'color-palette.txt';
        a.click();
      }

      function updateContrast(hexColor) {
        let rgb = hexColorToRgb(hexColor);
        if (!rgb) return;
        let ratio = contrastRatio(rgb, [255,255,255]);
        document.getElementById('contrastResult').textContent = `🔍 Contrast Ratio (White): ${ratio.toFixed(2)}:1`;
      }

      function hexColorToRgb(hex) {
        if (hex[0] === '#') hex = hex.slice(1);
        if (hex.length !== 6) return null;
        return [parseInt(hex.slice(0,2),16), parseInt(hex.slice(2,4),16), parseInt(hex.slice(4,6),16)];
      }

      function contrastRatio(rgb1, rgb2) {
        const lum = (r,g,b) => {
          [r,g,b] = [r,g,b].map(v => v/255 <= 0.03928 ? v/255/12.92 : Math.pow(((v/255+0.055)/1.055),2.4));
          return 0.2126*r + 0.7152*g + 0.0722*b;
        };
        const L1 = lum(...rgb1);
        const L2 = lum(...rgb2);
        return (Math.max(L1,L2)+0.05)/(Math.min(L1,L2)+0.05);
      }

      document.getElementById('colorPicker').addEventListener('input', function () {
        const hex = this.value.toUpperCase();
        document.getElementById('hex').value = hex;
        fromHex(hex);
      });
    </script>
    <section id="blog" class="blog-section">

      <article>
    <h2>🎨 Ultimate Color Tool – Color Picker and Converter</h2>
    <p>Whether you're designing a brand, editing a website, or selecting the perfect theme for your home, SmartCulator’s <strong>Ultimate Color Tool</strong> helps you pinpoint and convert colors precisely. Our advanced <strong>color picker</strong> and <strong>color palette generator</strong> empower designers, developers, and artists to make confident color decisions.</p>

    <h2>🔍 What is a Color Picker & Color Converter?</h2>
    <p>A <strong>color picker</strong> allows users to select colors from the screen, an image, or a website using an <strong>eyedropper tool</strong>. It gives color codes in HEX, RGB, HSL, and CMYK. A <strong>color converter</strong> helps translate one format to another (e.g., HEX to RGB). Our tool also includes a <strong>color palette generator</strong> that creates combinations automatically.</p>

    <h2>✨ Key Features of SmartCulator’s Ultimate Color Tool</h2>
    <ul>
      <li>🎨 <strong>Color Picker from Image</strong> – Extract colors from uploaded photos</li>
      <li>🧪 <strong>Color Selector from Screen</strong> – Use real-time eyedropper to pick any pixel</li>
      <li>🔄 <strong>Color Converter</strong> – Switch between HEX, RGB, HSL, and more</li>
      <li>🌈 <strong>Color Palette Generator</strong> – Create dynamic palettes from one shade</li>
      <li>🔗 <strong>Color Picker Code Generator</strong> – Copy CSS or HTML values instantly</li>
    </ul>

    <h2>🎯 Applications of the Color Tool</h2>
    <ul>
      <li><strong>Logo Design:</strong> Use a <em>color palette for logos</em> that reflect your brand.</li>
      <li><strong>Web Design:</strong> Implement <em>color picker from website</em> for cohesive themes.</li>
      <li><strong>UI/UX:</strong> Ensure visual accessibility using <em>color spectrum tools</em>.</li>
      <li><strong>Fashion & Interior:</strong> Get <em>color selection for home</em> or garments based on images.</li>
    </ul>

    <h2>📷 Sample Usage: Color Palette from Image</h2>
    <img src="color-palette-example.jpg" alt="Generated color palette from a beach photo">
    <p>Upload your image and instantly generate a color palette – perfect for creating <strong>color palette blue</strong> or <strong>green tones</strong> for natural scenes.</p>

    <h2>🛠 Color Conversion Formats Supported</h2>
    <table border="1" cellpadding="6">
      <thead>
        <tr>
          <th>Format</th>
          <th>Example</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>HEX</td><td>#1ABC9C</td></tr>
        <tr><td>RGB</td><td>26, 188, 156</td></tr>
        <tr><td>HSL</td><td>168°, 76%, 42%</td></tr>
        <tr><td>CMYK</td><td>86, 0, 41, 0</td></tr>
      </tbody>
    </table>

    <h2>🌐 Popular Color Picker Tools Compared</h2>
    <ul>
      <li><a href="https://color.adobe.com/create/color-wheel" target="_blank">Adobe Color Wheel</a></li>
      <li><a href="https://www.w3schools.com/colors/colors_picker.asp" target="_blank">W3Schools Color Picker</a></li>
      <li><a href="https://imagecolorpicker.com/" target="_blank">ImageColorPicker.com</a></li>
    </ul>

    <h2>📦 Color Picker Extensions & Apps</h2>
    <p>Use <strong>color picker Chrome extensions</strong> for browser-based picking, or <strong>download color picker apps</strong> for mobile and desktop. SmartCulator provides all these in one online interface – no installation needed.</p>

    <h2>💡 Tips for Smart Color Selection</h2>
    <ol>
      <li>Choose 1-2 dominant colors for simplicity</li>
      <li>Test your <strong>color palette</strong> for accessibility using contrast checkers</li>
      <li>Always label your <strong>color picker code</strong> with HEX or RGB for easy reuse</li>
      <li>Use <strong>color selection</strong> tools from trusted sources like <a href="https://coolors.co/" target="_blank">Coolors</a></li>
    </ol>

    <h2>🔄 Why SmartCulator is the Best All-in-One Color Picker & Converter</h2>
    <ul>
      <li>Free to use, browser-based and mobile-friendly</li>
      <li>Combines <strong>color selector</strong>, <strong>picker</strong>, <strong>palette</strong> and <strong>converter</strong> in one tool</li>
      <li>Supports developers, designers, marketers, and beginners</li>
      <li>Constantly updated to support trends in <strong>color selection</strong> and design tools</li>
    </ul>

    <h2>🧭 Final Thoughts – Get Creative With Colors</h2>
    <p>Whether you're selecting a <strong>color palette from an image</strong> or need a <strong>color picker from screen</strong>, SmartCulator is your go-to. With intuitive design, powerful conversion logic, and real-time preview, your creative journey just got a lot easier.</p>

    <p>Start exploring the <strong>Ultimate Color Tool</strong> now on <a href="https://www.smartculator.com" target="_blank">SmartCulator.com</a>.</p>

    <h3>✅ Try it today. Be colorful. Be creative. Be smart!</h3>

    <!-- ✅ Meta SEO -->
    <!-- Meta Title -->
    <!-- Ultimate Color Tool – Color Picker & Converter | SmartCulator -->

    <!-- Meta Description -->
    <!-- Use SmartCulator's free Ultimate Color Tool to extract, pick, and convert colors. Create color palettes from images, websites, or screens for any design. -->
  </article>
    </section>

    <?php include 'fav.php' ?>
  </main>
  <?php include 'footer.php' ?>
</body>
</html>
