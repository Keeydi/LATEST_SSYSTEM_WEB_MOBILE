
  <style>
    .certificate-container {
      width: 850px;
      margin: auto;
      padding: 40px;
      border: 10px solid #6f4ca3;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      position: relative;
      background-color: white;
      overflow: hidden;
    }

    .watermark {
      position: absolute;
      top: 63%;
      left: 50%;
      width: 400px;
      opacity: 0.08;
      transform: translate(-50%, -50%);
      z-index: 0;
    }

    .header, .subheader, .title, .content, .footer {
      position: relative;
      z-index: 1;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(to right, #ffc107, #6f4ca3);
      color: white;
      padding: 10px 20px;
    }

    .triangle-logos {
      width: 110px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      grid-template-rows: auto auto;
      position: relative;
    }

    .triangle-logos img {
      width: 80px; /* Increased logo size */
    }

    .logo-top {
      grid-column: 1 / 3;
      justify-self: center;
      align-self: center;
    }

    .logo-left {
      grid-column: 1;
      justify-self: start;
    }

    .logo-right {
      grid-column: 2;
      justify-self: end;
    }

    .header-center {
      flex: 1;
      text-align: center;
      margin-left: -70px; /* Push center text more center visually */
    }

    .header-center div {
      font-size: 16px;
      line-height: 1.4;
    }

    .header-center h2 {
      font-size: 20px;
      color: #3c0068;
      margin: 5px 0;
    }

    .subheader {
      background-color: #3c0068;
      color: white;
      text-align: center;
      padding: 10px;
      font-weight: bold;
    }

    .title {
      text-align: center;
      margin-top: 40px;
      font-size: 22px;
      font-weight: bold;
      text-transform: uppercase;
    }

    .content {
      font-size: 16px;
      margin: 30px;
      line-height: 1.8;
    }

    .content .highlight {
      font-weight: bold;
    }

    .content .italic {
      font-style: italic;
    }

    .content .underline {
      text-decoration: underline;
    }

    .footer {
      margin-top: 60px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
    }

    .footer .signature {
      text-align: right;
      font-weight: bold;
    }

    .seal {
      color: #a073c1;
      font-style: italic;
      text-align: left;
      margin-top: 30px;
    }

    .placeholder {
      display: inline-block;
      border-bottom: 1px solid black;
      min-width: 100px;
    }
  </style>

    <div class="certificate-container">
        <!-- Watermark -->
        <img src="iligan-city-logo.png" alt="Watermark" class="watermark">
      
        <!-- Header -->
        <div class="header">
          <!-- Logos in Triangle on Left -->
          <div class="triangle-logos">
            <img src="<?=$_ENV['URL_HOST']?>src/images/logos/iligan-city-logo.png" alt="Top Logo" class="logo-top">
            <img src="<?=$_ENV['URL_HOST']?>src/images/logos/brgy-palao-logo.png" alt="Left Logo" class="logo-left">
            <img src="<?=$_ENV['URL_HOST']?>src/images/logos/bagong-pilipinas-logo.png" alt="Right Logo" class="logo-right">
          </div>
      
          <!-- Centered Header Text -->
          <div class="header-center">
            <div>
              Republic of the Philippines<br>
              City of Iligan
            </div>
            <h2>BARANGAY PALA-O</h2>
          </div>
        </div>
      
        <!-- Subheader -->
        <div class="subheader">
          OFFICE OF THE PUNONG BARANGAY<br>
          📞 221-4455 | 📧 barangaypalao2010@gmail.com
        </div>

  <!-- Title -->
  <div class="title">BARANGAY CERTIFICATE</div>
  <div class="subtitle">(PROOF OF INCOME)</div>
<?php 
    $birthdate = strtotime($details["birthdate"]);
    $birthdate = new DateTime(date('Y-m-d', $birthdate)); // convert timestamp to DateTime
    $today = new DateTime(); // current date
    $age = $today->diff($birthdate)->y; // get difference in years
?>
  <!-- Content -->
  <div class="content">
    <div class="to-whom">TO WHOM IT MAY CONCERN :</div>

    This is to certify that <span class="placeholder"><?=$details["full_name"]?></span>, 
    <span class="placeholder"><?=$age?></span> years old, is a Bonafide resident of Purok 
    <span class="placeholder"><?=$details["purok_id"]?></span>, Barangay Pala-o, Iligan City, up to date.<br><br>

    Further certify that as per personal declaration, the above-mentioned name is a 
    <span class="highlight">DELIVERYMAN of ILIGAN RIDERS</span> with a monthly income of 
    Twelve Thousand Pesos (<span class="income">Php 12,000.00</span>).<br><br>

    This certification is being issued upon request of the above-named person for 
    <span class="placeholder">Loan Purposes</span>.<br><br>

    Issued this <?=date('jS \d\a\y \o\f F Y');?> in Barangay Pala-o, Iligan City, Philippines.
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="seal">Barangay Seal</div>
    <div class="signature">
      (Name & Signature)<br>Punong Barangay
    </div>
  </div>
</div>
