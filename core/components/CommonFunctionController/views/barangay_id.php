
  <style>
 

    .id-container {
      width: 500px;
      height: 378px;
      border: 8px solid #6f4ca3;
      padding: 15px;
      background: linear-gradient(to bottom right, #e4d5f7, #ffffff);
      box-shadow: 0 0 18px rgba(0, 0, 0, 0.25);
      margin: auto;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-radius: 10px;
      position: relative;
      overflow: hidden;
    }

    .watermark {
      position: absolute;
      top: 70%;
      left: 50%;
      width: 150px;
      opacity: 0.06;
      transform: translate(-50%, -50%);
      z-index: 0;
    }

    .header {
      display: flex;
      align-items: center;
      background: linear-gradient(to right, #ffc107, #6f4ca3);
      color: white;
      padding: 10px 15px;
      border-radius: 5px;
      z-index: 1;
    }

    .header-logos {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      margin-right: 12px;
    }

    .header-logos img:nth-child(1) {
      width: 65px;
    }

    .header-logos img:nth-child(2),
    .header-logos img:nth-child(3) {
      width: 50px;
    }

    .header-center {
      text-align: center;
      font-size: 12px;
      line-height: 1.4;
      flex: 1;
    }

    .header-center h2 {
      margin: 1px 0;
      font-size: 16px;
      color: white;
    }

    .subheader {
      background-color: #3c0068;
      color: white;
      text-align: center;
      padding: 8px;
      font-weight: bold;
      font-size: 14px;
      border-radius: 3px;
      margin-top: 6px;
      z-index: 1;
    }

    .info-section {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
      flex-grow: 1;
      z-index: 1;
    }

    .photo-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 1;
    }

    .photo {
      width: 110px;
      height: 130px;
      border: 1px solid #aaa;
      background-color: #eee;
      text-align: center;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
    }

    .id-number {
      margin-top: 15px;
      font-size: 13px;
      font-weight: bold;
      color: #3c0068;
    }
    .details {
  width: 60%;
  font-size: 13px;
  padding-left: 0;
  line-height: 1.6;
  transform: translateX(-20px);
}


    .row {
      display: flex;
      gap: 10px;
    }

    .row .column {
      flex: 1;
    }

    .label {
      font-weight: bold;
    }

    .footer {
      display: flex;
      justify-content: flex-end;
      align-items: flex-end;
      z-index: 1;
      padding-top: -50px;
    }

    .official-signature {
      text-align: center;
      font-size: 12px;
      font-weight: bold;
      border-top: 1px solid #333;
      padding-top: 3px;
      width: 170px;
      margin-top: -10px;
    }
  </style>


<div class="id-container">
  <!-- Watermark -->
  <img src="iligan-city-logo.png" alt="Watermark" class="watermark">

  <!-- Header -->
  <div class="header">
    <!-- Logos in triangle style -->
    <div class="header-logos">
      <img src="<?=$_ENV['URL_HOST']?>src/images/logos/bagong-pilipinas-logo.png" alt="Bagong Pilipinas">
      <div style="display: flex; gap: 3px;">
        <img src="<?=$_ENV['URL_HOST']?>src/images/logos/brgy-palao-logo.png" alt="Brgy Logo">
        <img src="<?=$_ENV['URL_HOST']?>src/images/logos/iligan-city-logo.png" alt="Iligan City">
      </div>
    </div>

    <!-- Center text -->
    <div class="header-center">
      Republic of the Philippines<br>
      City of Iligan<br>
      <h2>BARANGAY PALA-O</h2>
      Tel. No: <?=$_ENV['APP_NUMBER']?><br>
      <?=$_ENV['APP_EMAIL']?>
    </div>
  </div>

  <!-- Subheader -->
  <div class="subheader">OFFICIAL BARANGAY IDENTIFICATION CARD</div>

  <!-- Info Section -->
  <div class="info-section">
    <!-- Photo + ID Number -->
    <div class="photo-wrapper">
      <div class="photo">1x1 Photo<br>Here</div>
      <div class="id-number">ID No: <?= date('Y-m-d') .'-'. $details["added_by"]?></div>
    </div>

    <!-- Personal Details -->
    <div class="details">
      <div><span class="label">Name:</span> <?=$details["full_name"]?></div>
      <div><span class="label">Address:</span> <?=$details["purok_name"]?>, Brgy. Pala-o</div>
      <div class="row">
        <div class="column"><span class="label">Birthdate:</span> <?=$details["birthdate"]?></div>
        <div class="column"><span class="label">Sex:</span> <?=$details["gender"]?></div>
      </div>
      <div><span class="label">Contact No:</span>  <?=$details["contact_no"]?></div>
      <div><span class="label">Emergency Contact:</span> </div>
    </div>
  </div>

  <!-- Footer Signature -->
  <div class="footer">
    <div class="official-signature">
      (Punong Barangay Name)<br>Punong Barangay
    </div>
  </div>
</div>

