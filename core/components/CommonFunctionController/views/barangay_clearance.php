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
      top: 55%;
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
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
    }

    .header-left {
      width: 25%;
      text-align: center;
    }

    .header-left img {
      width: 120px;
    }

    .header-right {
      width: 25%;
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .header-right img {
      width: 100px;
    }

    .header-center {
      width: 50%;
      text-align: center;
      font-size: 14px;
      line-height: 1.4;
    }

    .header-center h2 {
      margin: 5px 0;
      color: #3c0068;
    }

    .subheader {
      text-align: center;
      font-weight: bold;
      font-size: 15px;
      border-top: 3px solid #6f4ca3;
      border-bottom: 1px solid #ccc;
      padding: 8px;
      margin-bottom: 20px;
    }

    .title {
      text-align: center;
      margin-top: 20px;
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

    .underline {
      text-decoration: underline;
    }

    .signature-line {
      margin-top: 50px;
      text-align: left;
      margin-left: 60px;
    }

    .signature-line .line {
      width: 200px;
      border-bottom: 1px solid #000;
      margin-bottom: 5px;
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
    }

    .placeholder {
      display: inline-block;
      border-bottom: 1px solid black;
      min-width: 100px;
    }
  </style>


<div class="certificate-container">
  <!-- Watermark -->
  <img src="<?=$_ENV['URL_HOST']?>src/images/logos/iligan-city-logo.png" alt="Watermark" class="watermark">
  
  <!-- Header -->
  <div class="header">
    <!-- Left Logo -->
    <div class="header-left">
      <img src="<?=$_ENV['URL_HOST']?>src/images/logos/brgy-palao-logo.png" alt="Barangay Seal">
    </div>

    <!-- Center Text -->
    <div class="header-center">
      Republic of the Philippines<br>
      City of Iligan<br>
      <h2>BARANGAY PALA-O</h2>
      Telephone Nos: 221-4455<br>
      Email Address: barangaypalao2010@gmail.com
    </div>

    <!-- Right Logos Side by Side -->
    <div class="header-right">
      <img src="<?=$_ENV['URL_HOST']?>src/images/logos/bagong-pilipinas-logo.png" alt="Bagong Pilipinas">
      <img src="<?=$_ENV['URL_HOST']?>src/images/logos/iligan-city-logo.png" alt="City Seal">
    </div>
  </div>

  <!-- Subheader -->
  <div class="subheader">OFFICE OF THE PUNONG BARANGAY</div>

  <!-- Title -->
  <div class="title">BARANGAY CLEARANCE</div>
<?php 
    $birthdate = strtotime($details["birthdate"]);
    $birthdate = new DateTime(date('Y-m-d', $birthdate)); // convert timestamp to DateTime
    $today = new DateTime(); // current date
    $age = $today->diff($birthdate)->y; // get difference in years
?>
  <!-- Content -->
  <div class="content">
    <div class="highlight">TO WHOM IT MAY CONCERN:</div>
    <br>
    This is to certify that <span class="placeholder"><?=$details["full_name"]?></span>, <?=$age?> years old, <span class="highlight"><?=$details["gender"]?></span>, single, Filipino citizen, with residence and postal address at Purok <span class="placeholder"><?=$details["purok_id"]?></span>, Barangay Pala-o, Iligan City, whose specimen signature appears below has
    <br><br>
    <div class="highlight">NO pending case nor derogatory record on file in this office.</div>
    <br>
    Further certify that he is known to me to be a person of good moral character and reputation.
    <br><br>
    Issued this <?=date('jS \d\a\y \o\f F Y');?> in Barangay Pala-o, Iligan City, Philippines upon request of the interested party for <span class="placeholder">___</span> whatever legal intent it may validly serve him/her.
    <br><br><br>
    Specimens signature:
  </div>

  <!-- Signature line -->
  <div class="signature-line">
    <div class="line"></div>
    <div>Signature</div>
  </div>

</div>
