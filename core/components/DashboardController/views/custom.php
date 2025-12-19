<?php
$total_pending = 0;

$form_pending  = [];
foreach ($pending_services as $key => $value) {
  $form_pending[$value["id"]] = $value["total_pending"];
  $total_pending += $value["total_pending"];
}



$resident  = [];
$resident_total  = 0;

$resident = [
  1 => 0,
  2 => 0,
  3 => 0,
  4 => 0,
  5 => 0,
  6 => 0,
];
foreach ($total_resident as $key => $value) {
  
  if(isset($resident[$value["category"]])) {
    $resident[$value["category"]] =   $value["total"] ;
  }
}
$resident_total = array_sum($resident);

$granpresident = [];
foreach ($resident as $key => $value) {
 $granpresident[] = $value;
}

$gender = [];
foreach ($genderlist as $key => $value) {
 $gender[] = $value["total"];
}

$purokmaster = [];
for ($i=1; $i <= 19 ; $i++) { 
  $purokmaster[$i] = 0;
}

foreach ($puroklist as $key => $value) {
  $purokmaster[$value["purok"]] =   $value["total"] ;
}

$purokdata = [];
foreach ($purokmaster as  $value) {
 $purokdata[] = $value;
}




$indigencymaster = [];
for ($i=2020; $i <= 2025 ; $i++) { 
  $indigencymaster[$i] = 0;
}

foreach ($indigency as $key => $value) {
  $indigencymaster[$value["year_total"]] =   $value["total"] ;
}

$indigency_data = [];
foreach ($indigencymaster as  $value) {
 $indigency_data[] = $value;
}



$total_users = 0;

$user_type  = [];
foreach ($userrlist as $key => $value) {
  $user_type[$value["user_type"]] = $value["total"];
  $total_users += $value["total"];
}





$activemasteruser = [];
for ($i=1; $i <= 4 ; $i++) { 
  $activemasteruser[$i] = 0;
}

foreach ($activeusers as $key => $value) {
  $activemasteruser[$value["user_status"]] =   $value["total"] ;
}


$growthusermaster = [];
for ($i=1; $i <= 12 ; $i++) { 
  $growthusermaster[$i] = 0;
}

foreach ($growhtuser as $key => $value) {
  $growthusermaster[$value["month"]] =$value["total_users"] ;
}

$growthusermasterdata = [];
foreach ($growthusermaster as  $value) {
 $growthusermasterdata[] = $value;
}




$yearlyData = [];
for ($i=2020; $i <= 2025 ; $i++) { 
  $yearlyData[$i] = 0;
}

foreach ($populationresident_year as $key => $value) {
  $yearlyData[$value["year"]] =   $value["total_users"] ;
}

$monthlyData = [];
for ($i=1; $i <= 12 ; $i++) { 
  $a = 0;
  foreach ($populationresident_month as $key => $value) {
    if($value["year"] == $i) {
      $a = $value["total_users"];
    } 
  }
  $monthlyData[] = $a;

}





$indigen_no = [];
$total_indigen_no = 0;
foreach ($indigent_details as $key => $value) {
  $indigen_no[$value["category"]] =   $value["total"] ;
  $total_indigen_no += $value["total"];
}
$pur = [];
for ($i=1; $i <= 19 ; $i++) { 
  $pur[] = 0;
}
$indigentDemographicsChartData = [
  2 => $pur, //4ps
  3 => $pur,//undework
  4 => $pur,//senior
  5 => $pur,//solo
  6 => $pur,//pwed
];


foreach ($indigentDemographicsChart as $key => $value) {
  $index = ($value["purok"] - 1);
  if(isset($indigentDemographicsChartData[$value["category"]][$index])) {
    $indigentDemographicsChartData[$value["category"]][$index]= $value["total"];
  }
}


$IndigencyGrowthByPurokData = [];
for ($i=1; $i <= 19 ; $i++) { 
  $IndigencyGrowthByPurokData[] = 0;
}
foreach ($IndigencyGrowthByPurok as $key => $value) {
  $index = ($value["purok"] - 1);
  if(isset($IndigencyGrowthByPurokData[$index])) {
    $IndigencyGrowthByPurokData[$index]= $value["total"];
  }
}

$j = 1;
$IndigencyGrowthByPurokTopPurok = [];
foreach ($IndigencyGrowthByPurok as $key => $value) {
  if($j <= 5) {
     $IndigencyGrowthByPurokTopPurok['Purok'][] = 'Purok '. $value["purok"];
     $IndigencyGrowthByPurokTopPurok['total'][] = $value["total"];
  }

  $j++;
}




$pur = [];
for ($i=1; $i <= 19 ; $i++) { 
  $pur[] = 0;
}

$purokApplicationChartData = [
  1 => $pur, //id
  2 => $pur,//solo
  3 => $pur,//pwd
  4 => $pur,//senior
];

foreach ($purokApplicationChart as $key => $value) {
  $index = ($value["purok"] - 1);
  if(isset($purokApplicationChartData[$value["sub_id"]][$index])) {
    $purokApplicationChartData[$value["sub_id"]][$index]= $value["total"];
  }
}





$certPermitChartData = [];
foreach ($certPermitChart as $key => $value) {
 $certPermitChartData["label"][] = $value["name"];
 $certPermitChartData["data"][] = $value["total"];
}



$infraRequestsChartData = [];
foreach ($infraRequestsChart as $key => $value) {
 $infraRequestsChartData["label"][] = $value["name"];
 $infraRequestsChartData["data"][] = $value["total"];
}


$assistanceTypeChartData = [];
foreach ($assistanceTypeChart as $key => $value) {
 $assistanceTypeChartData["label"][] = $value["name"];
 $assistanceTypeChartData["data"][] = $value["total"];
}


$coverageChartData = [
  "APPROVED" => 0,
  "PENDING" => 0,
];
foreach ($coverageChart as $key => $value) {
  if($value["status"] =="APPROVED") {
    $coverageChartData["APPROVED"] += $value["total"];
  } else {
    $coverageChartData["PENDING"] += $value["total"];
  }
}


$complaintsChartData = [
  "APPROVED" => 0,
  "PENDING" => 0,
  "DISMISSED" => 0,
];
foreach ($complaintsChart as $key => $value) {
  if($value["status"] =="RESOLVED") {
    $complaintsChartData["APPROVED"] += $value["total"];
  } elseif($value["status"] =="DISMISSED") {
    $complaintsChartData["DISMISSED"] += $value["total"];
  } else {
    $complaintsChartData["PENDING"] += $value["total"];
  }
}

$pur = [];
for ($i=1; $i <= 19 ; $i++) { 
  $pur[] = 0;
}

$combinedPurokChartData = [
  24 => $pur, //id
  25 => $pur,//solo
  26 => $pur,//pwd
];

foreach ($combinedPurokChart as $key => $value) {
  $index = ($value["id"] - 1);
  if(isset($combinedPurokChartData[$value["sub_id"]][$index])) {
    $combinedPurokChartData[$value["sub_id"]][$index]= $value["total"];
  }
}



$impactTrackerChartData = [];
for ($i=1; $i <= 12 ; $i++) { 
  $a = 0;
  foreach ($impactTrackerChart as $key => $value) {
    if($value["month"] == $i) {
      $a = $value["avg_rate"];
    } 
  }
  $impactTrackerChartData[] = $a;
}
?>



<style>
    body {
      background: #0f0c27;
      color: white;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    .main-content {
      margin-left: 280px;
      padding: 2rem;
      min-height: 100vh;
      margin-top: 5%;
    }
    .chart-container {
      background: #2a2a4a;
      padding: 1.5rem;
      border-radius: 16px;
    }
    h4 {
      color: #ffffff;
    }

      
      .summary-card {
        flex: 1 1 18%;
        background: #202040;
        border-radius: 1rem;
        padding: 1.25rem;
        text-align: center;
      }
      .summary-card h5 {
        background: #00b4d8;
        padding: 10px 15px;
        border-radius: 999px;
        color: white;
      }
      .summary-card h6 {
        color: #a8c4ff;
        margin-top: 10px;
      }
    .top-pp-card h5 {
        background: #00b4d8;
        padding: 10px 15px;
        border-radius: 999px;
        color: white;
      }
   
       .top-pp-card {
        flex: 0 1 10%;
        border-radius: 1rem;
        padding: 0.25rem;
        text-align: center;
      }
        
    

    
  </style>

    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
      <h3 style="font-size: 1.5rem; font-weight: 600; margin-right: 1rem;">📊 Reports & Charts</h3>
      <div style="flex-grow: 1; height: 2px; background: skyblue;">
      </div>
    </div>
    <p style="color: #ccc; margin-bottom: 2rem;">
      Overview of Barangay Pala‑o’s demographics, public safety reports, assistance, and feedback across 19 Puroks.
    </p>


<!-- Top Section: Population Growth Trend (left) + Summary Cards (right) -->
<div style="margin-top: 2rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

 <!-- Left: Population Growth Trend Chart -->
<div style="flex: 2; min-width: 300px;">
  <div class="chart-container" style="height: 440px; width: 100%; position: relative; padding: 1rem; box-sizing: border-box;">

    <!-- Title and Dropdown Controls -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4>Population Growth Trend</h4>
      
      <!-- Filter + Export Buttons -->
      <div style="display: flex; gap: 10px; align-items: right !important;">
        <!-- Time Filter Dropdown -->
        <!-- Time Filter (Simple Select) -->
    <select id="timeFilter" style="
      padding: 6px 10px;
      font-size: 14px;
      border-radius: 6px;
      border: 1px solid #ccc;
      background-color: #fff;
      color: #333;
      cursor: pointer;
    ">
      <option value="yearly">Yearly</option>
      <option value="monthly">Monthly</option>
    </select>



        <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Population Growth Trend&table=users'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
    
        </div>
      
    </div>

    <!-- Chart Canvas -->
     <div  style="position:relative;  height:90%;">
      <canvas id="populationGrowthChart"></canvas>
     </div>
  </div>
</div>


  <!-- Right: Summary Cards -->
  <div style="flex: 1; display: flex; flex-direction: column; gap: 1rem; min-width: 280px;">
    <!-- Total Population -->
    <div class="summary-card">
      <h5 id="totalPopulation"><?=$resident_total?></h5>
      <h6>Total Population</h6>
    </div>

    <!-- Age Group Cards -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
      <div class="summary-card">
        <h5 id="children"> <?=isset($resident[1])?$resident[1]:0?>  </h5>
        <h6>Children <br> (0–14)</h6>
      </div>
      <div class="summary-card">
        <h5 id="youngAdults"> <?=isset($resident[2])?$resident[2]:0?>  </h5>
        <h6>Young Adults <br> (15–30)</h6>
      </div>
      <div class="summary-card">
        <h5 id="adults"><?=isset($resident[3])?$resident[3]:0?></h5>
        <h6>Adults <br> (31–59)</h6>
      </div>
      <div class="summary-card">
        <h5 id="seniors"><?=isset($resident[4])?$resident[4]:0?></h5>
        <h6>Senior Citizens <br> (60+)</h6>
      </div>
    </div>
  </div>
</div>

<!-- Bottom Section: Gender Distribution (left) + Population by Purok (right) -->
<div style="margin-top: 50px; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Left: Gender Distribution -->
  <div class="chart-container" style="flex: 1; min-width: 300px; max-width: 350px; height: 300px;">
    <h4 style="font-size: 1.1rem; margin-bottom: 1rem;">Gender Distribution</h4>
    <canvas id="genderChart" width="300" height="220" style="width: 100%; height: 220px;"></canvas>
  </div>

  <!-- Right: Population by Purok -->
  <div class="chart-container" style="flex: 2; min-width: 600px; height: 300px;">

    <!-- Header with filter + export on right -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4>Population by Purok</h4>

      <!-- Filter + Export -->
      <div style="display: flex; gap: 10px; align-items: center;">
      

        
        <div style="position: relative;">
          
          <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Population by Purok&table=users'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
        </div>
      </div>
    </div>

    <canvas id="purokChart" style="width: 100%; height: 80%;"></canvas>
  </div>
</div>





  <!-- Top Section: Chart + Summary Cards -->
<div style="margin-top: 2rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Left: Indigent Growth Rate Chart -->
 <div class="chart-container" style="flex: 1; min-width: 740px; max-width: 740px; height: 440px;">

  <!-- Header Row: Title + Filter/Export -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
    <h4 style="margin: 0;">Indigent Growth Rate</h4>

    <div style="display: flex; gap: 10px; align-items: center;">
  

        <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Indigent Growth Rate&table=users'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
    </div>
  </div>

  <!-- Chart Canvas -->
  <canvas id="indigentGrowthChart" style="width: 100%; height: 90%;"></canvas>
</div>


  <!-- Right: Summary Cards -->
  <div style="flex: 2; display: flex; flex-direction: column; gap: 1rem; min-width: 280px;">

    <!-- Top: Total Indigents -->
    <div style="display: flex; justify-content: flex-start;">
      <div class="summary-card" style="min-width: 200px;">
        <h5><?=$total_indigen_no?></h5>
        <h6>Total Indigents</h6>
      </div>
    </div>

    <!-- Row 1: Senior Citizens | Solo Parents -->
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
      <div class="summary-card">
        <h5><?=(isset($indigen_no[4])?$indigen_no[4]:0)?></h5>
        <h6>Senior Citizens <br>(60+)</h6>
      </div>
      <div class="summary-card">
        <h5 ><?=(isset($indigen_no[6])?$indigen_no[6]:0)?></h5>
        <h6>Solo <br> Parents</h6>
      </div>
    </div>

    <!-- Row 2: PWDs | 4Ps | Underemployed -->
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
      <div class="summary-card">
        <h5 ><?=(isset($indigen_no[5])?$indigen_no[5]:0)?></h5>
        <h6>PWDs</h6>
      </div>
      <div class="summary-card">
        <h5 ><?=(isset($indigen_no[3])?$indigen_no[3]:0)?></h5>
        <h6>Underemployed <br>Residents</h6>
      </div>
      <div class="summary-card">
        <h5><?=(isset($indigen_no[2])?$indigen_no[2]:0)?></h5>
        <h6>4Ps</h6>
      </div>
      
    </div>

  </div>
</div>
<div style="margin-top: 3rem;">
  <div class="chart-container" style="width: 100%; height: 350px">

    <!-- Header with Title, Filter, Export -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Indigent Demographics by Purok</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
      

         <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Indigent Demographics by Purok&table=users'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <!-- Chart -->
    <canvas id="indigentDemographicsChart" style="width: 100%; height: 90%;"></canvas>
  </div>
</div>



<!-- Bottom Section: Two Side-by-Side Charts -->
<div style="margin-top: 3rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Indigency Growth by Purok -->
  <div class="chart-container" style="flex: 1; min-width: 850px; height: 320px;">

    <!-- Header: Title + Filters -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Indigency Growth by Purok</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
      

        
         <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Indigency Growth by Purok&table=users'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <canvas id="indigentByPurokChart" style="width: 100%; height: 85%;"></canvas>
  </div>

  <!-- Top 5 Puroks – Indigent Count -->
  <div class="chart-container" style="flex: 1; min-width: 300px; height: 320px; padding: 1rem;">
    <h4 style="margin-bottom: 1rem;">Top 5 Puroks – Indigent Count</h4>
    <canvas id="topPuroksChart" style="width: 100%; height: 225px;"></canvas>
  </div>
</div>


<!-- Top Section: Chart + Summary Cards -->
<div style="margin-top: 2rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Left: Indigent Growth Rate Chart -->
<div class="chart-container" style="flex: 1; min-width: 800px; max-width: 800px; height: 660px;">

  <!-- Header: Title + Controls -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
    <h4 style="margin: 0;">Barangay Applications by Purok</h4>

    <div style="display: flex; gap: 10px; align-items: center;">
 
      <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Barangay Applications by Purok&table=resident_request&id=1'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
    </div>
  </div>

  <!-- Chart Canvas -->
  <canvas id="purokApplicationChart" style="width: 100%; height: 90%;"></canvas>
</div>



  <!-- Right: Summary Cards -->
  <div style="flex: 2; display: flex; flex-direction: column; gap: 1rem; min-width: 300px;">

    <!-- Top: Total Indigents -->
    <div style="display: flex; justify-content: flex-start;">
      <div class="summary-card" style="min-width: 200px;">
        <h5 ><?=(array_sum($purokApplicationChartData[1]) + array_sum($purokApplicationChartData[2]) + array_sum($purokApplicationChartData[3]) + array_sum($purokApplicationChartData[4]))?></h5>
        <h6>Total Brgy. Applications</h6>
      </div>
    </div>

    <!-- Row 1: Senior Citizens | Solo Parents -->
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
      <div class="summary-card">
        <h5 ><?=(array_sum($purokApplicationChartData[1]))?></h5>
        <h6>Barangay ID<br></h6>
      </div>
      <div class="summary-card">
        <h5 ><?=(array_sum($purokApplicationChartData[2]))?></h5>
        <h6>Solo Parent</h6>
      </div>
    </div>

    <!-- Row 2: PWDs | 4Ps | Underemployed -->
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
      <div class="summary-card">
        <h5><?=(array_sum($purokApplicationChartData[3]))?></h5>
        <h6>PWDs</h6>
      </div>
    
      <div class="summary-card">
        <h5><?=(array_sum($purokApplicationChartData[4]))?></h5>
        <h6>Senior Citizen</h6>
      </div>
      
    </div>
    <div class="chart-container" style="display: flex; gap: 1rem; flex-wrap: wrap; height: 250px">
  <canvas id="barangayApplicationChart" style="width: 100%; height: 100%;"></canvas>
</div>


  </div>
</div>

<div style="margin-top: 3rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Chart: Certifications & Permits -->
  <div class="chart-container" style="flex: 1; min-width: 650px; height: 320px;">

    <!-- Header with controls -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Barangay Certifications & Permits</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
        

        <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Barangay Certifications & Permits&table=resident_request&id=2'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <canvas id="certPermitChart" style="width: 100%; height: 90%;"></canvas>
  </div>

  <!-- Chart: Infrastructure Requests -->
  <div class="chart-container" style="flex: 1; min-width: 450px; height: 320px; padding: 1rem;">

    <!-- Header with controls -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Barangay Infra Requests</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
      
      <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Barangay Infra Requests&table=resident_request&id=4'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <canvas id="infraRequestsChart" style="width: 100%; height: 85%;"></canvas>
  </div>
</div>






<!-- Bottom Section: Two Side-by-Side Charts -->
<div style="margin-top: 3rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

  <!-- Types of Assistance Availed -->
  <div class="chart-container" style="flex: 1; min-width: 700px; height: 320px;">

    <!-- Header: Title + Filter & Export -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Assistance Programs</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
      

          <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Assistance Programs&table=resident_request&id=3'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <canvas id="assistanceTypeChart" style="width: 100%; height: 80%;"></canvas>
  </div>

<!-- Assistance Coverage Rate -->
<div class="chart-container" style="flex: 1; min-width: 450px; height: 320px; padding: 1rem; position: relative; display: flex; flex-direction: column;">

  <!-- Header -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
    <h4 style="margin: 0;">Assistance Coverage Rate</h4>
  </div>

  <!-- Chart + Legend Section -->
  <div style="flex: 1; display: flex; align-items: center;">
    
    <!-- Chart -->
    <div style="flex: 1; height: 100%; position: relative;height: 250px;">
      <canvas id="coverageChart" style="width: 100%; height: 100%;"></canvas>
    </div>

    <!-- Custom Legend -->
    <div id="coverageLegend" style="margin-left: 20px; font-size: 14px;">
      <div style="display: flex; align-items: center; margin-bottom: 10px;">
        <span style="display: inline-block; width: 14px; height: 14px; background-color: #06d6a0; margin-right: 8px;"></span>
        <span>Received Aid</span>
      </div>
      <div style="display: flex; align-items: center;">
        <span style="display: inline-block; width: 14px; height: 14px; background-color: #118ab2; margin-right: 8px;"></span>
        <span>Not Yet Covered</span>
      </div>
    </div>

  </div>
</div>

</div>



  


<!-- Chart Grid with Sizing -->
<div style="margin-top: 2rem; display: grid; grid-template-columns: 2fr 3fr; gap: 2rem; align-items: start;">
<!-- LEFT COLUMN -->
  <div style="display: flex; flex-direction: column; gap: 2rem;">

    <!-- Top: Complaints & Incidents Pie Chart -->
    <div class="chart-container" style="min-width: 280px; max-width: 100%; height: 270px;">
      <h4 style="margin: 0 0 10px;">Complaints & Incidents</h4>
      <div style="height: calc(100% - 40px);">
        <canvas id="complaintsChart" style="width: 100%; height: 100%;"></canvas>
      </div>
    </div>

    <!-- Bottom: Top 5 Most Peaceful Puroks -->
    <div class="chart-container" style="min-width: 280px; max-width: 100%; height: 290px; padding: 1rem;">
      <h4 style="margin-bottom: 1rem;">Top 5 Most Peaceful Puroks</h4>
          <!-- Right: Summary Cards -->
      <div style="flex: 1; display: flex; flex-direction: column; gap: 1rem; min-width: 280px;">
        <!-- Total Population -->
     


        <?php 
          $s = 1;
          foreach ($toppuroknoissue as $key => $value) {
            # code...
            if($s>=6) continue; 
            if($s == 1) {
              ?>
              <div class="top-pp-card">
                  <h5><?=$value["name"]?></h5> 
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
              <?php
            } else {
              ?>
                <div class="top-pp-card">
                 <h5><?=$value["name"]?></h5> 
                </div>
              <?php
            }
            $s++;
          }
        ?>
              </div>

      </div>
    </div>
    </div>
<!-- Right Column: Two Stacked Smaller Charts -->
<div style="display: flex; flex-direction: column; gap: 2rem; width: 730px">

  <!-- Complaints & Incidents Report by Purok -->
  <div class="chart-container" style="width: 100%; max-width: 730px; height: 590px;">

    <!-- Header with Filter + Export -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Complaints & Incidents Report by Purok</h4>

      <div style="display: flex; gap: 10px; align-items: center;">
     

         <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Complaints and Incidents Report by Purok&table=resident_request&id=6'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <!-- Chart Canvas -->
    <canvas id="combinedPurokChart" style="width: 100%; height: 100%;"></canvas>
  </div>
</div>


</div>


  


<!-- Side-by-Side Charts Container -->
<div style="display: flex; gap: 2rem; margin-top: 2rem; flex-wrap: wrap; justify-content: space-between;">

  <!-- Left: Monthly Barangay Services Rating -->
  <div class="chart-container" style="flex: 1 1 60%; min-width: 400px; height: 300px;">
    <!-- Header with Filter + Export -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Monthly Barangay Services Rating</h4>
      <div style="display: flex; gap: 10px; align-items: center;">
      

          <button  type="button"  class="exportDetails" style="
          padding: 6px 10px;
          font-size: 14px;
          border-radius: 6px;
          border: 1px solid #ccc;
          background-color: #f9f9f9;
          color: #333;
          cursor: pointer;
        "><a href="<?=$_ENV["URL_HOST"].'component/reportandcharts/exportFunctionData?name=Monthly Barangay Services Rating&table=resident_rate&id=6'?>" target="_blank" style="text-decoration: none;color:black;">📁 Export Data to Excel</a></button>
      </div>
    </div>

    <div style="height: calc(100% - 40px);">
      <canvas id="impactTrackerChart" style="width: 100%; height: 100%;"></canvas>
    </div>
  </div>

  <!-- Right: Feedback Ratings -->
  <div class="chart-container" style="flex: 1 1 35%; min-width: 200px; height: 300px;">
    <!-- Header with Filter + Export -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4 style="margin: 0;">Feedback Ratings</h4>
      
    </div>

    <div style="height: calc(100% - 40px);">
      <canvas id="feedbackChart" style="width: 100%; height: 100%;"></canvas>
    </div>
  </div>

</div>















    </div>

  </div>
</section>

<!-- Chart Rendering Script -->
<script>
  
  const summary = {
    total: 12000, children: <?=isset($resident[1])?$resident[1]:0?>, youngAdults: <?=isset($resident[2])?$resident[2]:0?>,
    adults: <?=isset($resident[3])?$resident[3]:0?>, seniors: <?=isset($resident[4])?$resident[4]:0?>, pwds: <?=isset($resident[5])?$resident[5]:0?>,
    soloParents: <?=isset($resident[6])?$resident[6]:0?>, indigents: 800
  };

  const data = {
    age: [summary.children, summary.youngAdults, summary.adults, summary.seniors],
    purok: <?=json_encode($purokdata)?>,
    feedback:  Array.from({length: 5}, () => Math.floor(Math.random(5)*5)), // Cleanliness, Security, etc.
    indigentGrowth: <?=json_encode($indigency_data)?>
  };

      // Sample data (replace with dynamic PHP or DB values if needed)
const genderData =<?=json_encode($gender)?>; // Male, Female, Others
const purokLabels = Array.from({ length: 19 }, (_, i) => `Prk. ${i + 1}`);
const indigentByPurok = Array.from({length: 19}, () => Math.floor(Math.random()*100));
const indigentDemographics = {
  seniors: <?=json_encode($indigentDemographicsChartData[4])?>,
  soloParents: <?=json_encode($indigentDemographicsChartData[6])?>,
  pwds: <?=json_encode($indigentDemographicsChartData[5])?>,
  underemployed: <?=json_encode($indigentDemographicsChartData[3])?>,
  fourPs: <?=json_encode($indigentDemographicsChartData[2])?>,
};
const incidentHeatmap = Array.from({length: 19}, () => Math.floor(Math.random()*50));
const complaintsHeatmap = Array.from({length: 19}, () => Math.floor(Math.random()*50));
const purokCompare = Array.from({length: 19}, () => Math.floor(Math.random()*300));
const labels = Array.from({ length: 19 }, (_, i) => `Prk. ${i + 1}`);
const opts = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false // 👈 disables Chart.js legend
    },
    tooltip: {
      enabled: true
    }
  }
};




  function renderSummary() {
    for (const [key, value] of Object.entries(summary)) {
      const el = document.getElementById(key);
      if (el) el.textContent = value;
    }
  }

  function renderCharts() {
    const opts = {
      responsive: true,
      plugins: { legend: { labels: { color: 'white' } } },
      scales: { x: { ticks: { color: 'white' } }, y: { ticks: { color: 'white' } } }
    };


    new Chart(document.getElementById('purokChart'), {
      type: 'bar',
      data: {
        labels: Array.from({ length: 19 }, (_, i) => `Prk. ${i + 1}`),
        datasets: [{ label: 'Residents', data: data.purok, backgroundColor: '#5e60ce' }]
      },
      options: opts
    });

    
    new Chart(document.getElementById('complaintsChart'), {
  type: 'pie',
  data: {
    labels: ['Filed', 'Resolved', 'Dismissed'],
    datasets: [{
      data: [<?=$complaintsChartData["PENDING"]?>, <?=$complaintsChartData["APPROVED"]?>, <?=$complaintsChartData["DISMISSED"]?>],
      backgroundColor: ['rgb(90, 158, 235)', ' #2ec4b6', 'rgb(191, 73, 207)']
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'right', // ⬅️ Puts legend on the right
        align: 'center',   // ⬅️ Optional: vertical center alignment
        labels: {
          boxWidth: 20,
          padding: 10
        }
      },
      
    }
  }
});

    new Chart(document.getElementById('assistChart'), {
      type: 'bar',
      data: {
        labels: ['Food Aid', 'Financial', 'Rental', 'Other'],
        datasets: [{ label: 'Beneficiaries', data: data.assistance, backgroundColor: '#8ac926' }]
      },
      options: opts
    });

    new Chart(document.getElementById('feedbackChart'), {
      type: 'bar',
      data: {
        labels: ['Cleanliness', 'Security', 'Facilities', 'Programs', 'Staff'],
        datasets: [{ label: 'Rating (out of 5)', data: data.feedback, backgroundColor: '#5e60ce' }]
      },
      options: opts
    });

    new Chart(document.getElementById('indigentGrowthChart'), {
      type: 'line',
      data: {
        labels: ['2020','2021', '2022', '2023', '2024', '2025'],
        datasets: [{ label: 'Growth %', data: data.indigentGrowth, borderColor: '#ff6f61', fill: false }]
      },
      options: opts
    });



new Chart(document.getElementById('genderChart'), {
  type: 'pie',
  data: {
    labels: ['Male', 'Female',],
    datasets: [{
      data: genderData,
      backgroundColor: ['rgb(109, 172, 255)', 'rgb(211, 99, 255)']
    }]
  },
  options: {
    responsive: false,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        labels: {
          color: 'white'
        }
      }
    }
  }
});

// Chart: Top 5 Puroks with Most Indigents
new Chart(document.getElementById('topPuroksChart'), {
  type: 'bar',
  data: {
    labels: <?=json_encode($IndigencyGrowthByPurokTopPurok["Purok"])?>,
    datasets: [{
      label: 'Indigent Count',
      data: <?=json_encode($IndigencyGrowthByPurokTopPurok["total"])?>,
      backgroundColor: 'rgb(131, 80, 252)',
      borderRadius: 5,
      barThickness: 20
    }]
  },
  options: {
    indexAxis: 'y', // Horizontal bar chart
    responsive: false,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: context => `${context.parsed.x} indigent residents`
        }
      }
    },
    scales: {
      x: {
        ticks: { beginAtZero: true, color: '#ff6f61' },
        grid: { drawTicks: false, color: '#eee' }
      },
      y: {
        ticks: { color: 'white' },
        grid: { display: false }
      }
    }
  }
});


// Chart: Assistance Coverage
new Chart(document.getElementById('coverageChart'), {
  type: 'doughnut',
  data: {
   
    datasets: [{
      data: [<?=$coverageChartData["APPROVED"]?>,<?=$coverageChartData["PENDING"]?> ],
      backgroundColor: ['#06d6a0', '#118ab2'],
      borderWidth: 0,
      borderColor: '#ffffff',
      borderWidth: 3

    }]
  },
  options: opts
});

// Chart: Types of Assistance Availed
new Chart(document.getElementById('assistanceTypeChart'), {
  type: 'bar',
  data: {
    labels: <?=json_encode($assistanceTypeChartData["label"])?>,
    datasets: [{ label: 'Beneficiaries', data: <?=json_encode($assistanceTypeChartData["data"])?>, backgroundColor: 'rgb(102, 208, 250)' }]
  },
  options: opts
});

// Chart: Indigency Growth by Purok
new Chart(document.getElementById('indigentByPurokChart'), {
  type: 'bar',
  data: {
    labels: Array.from({length: 19}, (_, i) => `Prk. ${i+1}`),
    datasets: [{ label: 'Indigent Growth', data: <?=json_encode($IndigencyGrowthByPurokData)?>, backgroundColor: 'rgb(99, 213, 248)' }]
  },
  options: opts
});

new Chart(document.getElementById('indigentDemographicsChart'), {
  type: 'line',
  data: {
    labels: purokLabels,
    datasets: [
      {
        label: 'Senior Citizens',
        data: indigentDemographics.seniors,
        borderColor: '#f4a261',
        backgroundColor: '#f4a26180',
        fill: false,
        tension: 0.1
      },
      {
        label: 'Solo Parents',
        data: indigentDemographics.soloParents,
        borderColor: '#e76f51',
        backgroundColor: '#e76f5180',
        fill: false,
        tension: 0.1
      },
      {
        label: 'PWDs',
        data: indigentDemographics.pwds,
        borderColor: '#2a9d8f',
        backgroundColor: '#2a9d8f80',
        fill: false,
        tension: 0.1
      },
      {
        label: 'Underemployed',
        data: indigentDemographics.underemployed,
        borderColor: '#264653',
        backgroundColor: '#26465380',
        fill: false,
        tension: 0.1
      },
      {
        label: '4Ps Beneficiaries',
        data: indigentDemographics.fourPs,
        borderColor: '#e9c46a',
        backgroundColor: '#e9c46a80',
        fill: false,
        tension: 0.1
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: { color: 'white' }
      }
    },
    scales: {
      x: {
        ticks: { color: 'white' },
        grid: { color: '#444' }
      },
      y: {
        beginAtZero: true,
        ticks: { color: 'white' },
        grid: { color: '#444' }
      }
    }
  }
});

new Chart(document.getElementById('combinedPurokChart'), {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [
      {
        label: 'Complaints (Month)',
        data: <?=json_encode($combinedPurokChartData[25])?>,
        backgroundColor: '#00b4d8', 
        borderRadius: 4           
      },
      {
        label: 'Incidents (Month)',
        data: <?=json_encode($combinedPurokChartData[24])?>,
        backgroundColor: '#6a4c93', 
        borderRadius: 4             
      },
      {
        label: 'Others (Month)',
        data: <?=json_encode($combinedPurokChartData[26])?>,
        backgroundColor: '#c9dd17ff', 
        borderRadius: 4             
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'top'
      },
      tooltip: {
        mode: 'index',
        intersect: false
      }
    },
    scales: {
      x: {
        stacked: false,
        title: {
          display: true,
          text: 'Purok'
        },
        grid: {
          color: '#444'  // 🟫 Set grid color for X axis
        },
        ticks: {
          color: '#ccc'  // Optional: soft white text
        }
      },
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Number of Reports'
        },
        grid: {
          color: '#444'  // 🟫 Set grid color for Y axis
        },
        ticks: {
          color: '#ccc'
        }
      }
    }
  }
});



// Chart: Population Growth
 // Mock population data
  const yearlyData = {
    labels: ['2020','2021', '2022', '2023', '2024', '2025'],
    data: <?=json_encode($yearlyData);?>
  };

  const monthlyData2 = {
    labels: [
      'Jan ', 'Feb ', 'Mar ', 'Apr ', 'May ', 'Jun ',
      'Jul ', 'Aug ', 'Sep ', 'Oct ', 'Nov ', 'Dec '
    ],
    data: <?=json_encode($monthlyData)?>
  };

  let populationChart;

  // Initial Chart
  function createPopulationChart(labels, data) {
    const ctx = document.getElementById('populationGrowthChart').getContext('2d');
    if (populationChart) {
      populationChart.destroy();
      $('#populationGrowthChart').html('');
    }; // Destroy previous chart instance if any

    populationChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Total Population',
          data: data,
          borderColor: '#90be6d',
          fill: false
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true
          }
        },
        scales: {
          y: {
            beginAtZero: false
          }
        }
      }
    });
  }

$(document).on('change', '#timeFilter', function() {

    if ($(this).val() === 'monthly') {
      createPopulationChart(monthlyData2.labels, monthlyData2.data);
    } else {
      createPopulationChart(yearlyData.labels, yearlyData.data);
    }

});
  // Chart Update Based on Filter
  function updatePopulationChart() {
    const filter = document.getElementById('timeFilter').value;
    if (filter === 'monthly') {
      createPopulationChart(monthlyData2.labels, monthlyData2.data);
    } else {
      createPopulationChart(yearlyData.labels, yearlyData.data);
    }
  }

  // Initialize with yearly by default
  window.onload = function() {
    updatePopulationChart();
  };

new Chart(document.getElementById('impactTrackerChart'), {
  type: 'line',
  data: {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [{
      label: 'Average Monthly Rating',
      data: <?=json_encode($impactTrackerChartData)?>, // should be values like [3.5, 4, 2, 5, etc.]
      borderColor: '#7209b7',
      backgroundColor: '#b5179e20',
      fill: true,
      tension: 0.3,
      pointRadius: 5,
      pointBackgroundColor: '#7209b7'
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
        min: 1,
        max: 5,
        ticks: {
          stepSize: 1,
          callback: function(value) {
            const stars = ['⭐ Poor', '⭐⭐ Fair', '⭐⭐⭐ Good', '⭐⭐⭐⭐ Very Good', '⭐⭐⭐⭐⭐ Excellent'];
            return stars[value - 1];
          },
          color: '#ccc'
        },
        title: {
          display: true,
          text: 'Rating (Stars)',
          color: '#999'
        },
        grid: {
          color: '#444'
        }
      },
      x: {
        ticks: {
          color: '#ccc'
        },
        grid: {
          color: '#444'
        }
      }
    },
    plugins: {
      tooltip: {
        callbacks: {
          label: function(context) {
            const val = context.parsed.y;
            const stars = ['⭐ Poor', '⭐⭐ Fair', '⭐⭐⭐ Good', '⭐⭐⭐⭐ Very Good', '⭐⭐⭐⭐⭐ Excellent'];
            const starLabel = stars[Math.round(val) - 1] || val;
            return `Rating: ${val} (${starLabel})`;
          }
        }
      },
      legend: {
        display: false
      },
      title: {
        display: false
      }
    }
  }
});




new Chart(document.getElementById('barangayApplicationChart'), {
  type: 'bar',
  data: {
    labels: ['Barangay ID', 'Solo Parent', 'PWD', 'Senior Citizen'],
    datasets: [{
      label: 'Applications',
      data: [
        <?=array_sum($purokApplicationChartData[1])?>,
        <?=array_sum($purokApplicationChartData[2])?>,
        <?=array_sum($purokApplicationChartData[3])?>,
        <?=array_sum($purokApplicationChartData[4])?>,
      ],
      backgroundColor: ['#00b4d8', '#ff6b6b', '#6a4c93', '#f9c74f'],
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    },
    scales: {
      x: {
        ticks: { color: 'white' },
        grid: { color: '#444' }
      },
      y: {
        beginAtZero: true,
        ticks: { color: 'white' },
        grid: { color: '#444' }
      }
    }
  }
});

new Chart(document.getElementById('certPermitChart'), {
  type: 'bar',
  data: {
    labels:  <?=json_encode($certPermitChartData["label"])?>,
    datasets: [{
      label: 'No. of Requests',
      data: <?=json_encode($certPermitChartData["data"])?>,
      backgroundColor: [
        ' #4cc9f0', 'rgb(101, 129, 255)', 'rgb(102, 68, 182)', 'rgb(169, 78, 230)', 'rgb(117, 231, 235)',
        'rgb(236, 102, 216)', 'rgb(245, 125, 195)', ' #4895ef', 'rgb(153, 93, 236)'
      ],
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    },
    scales: {
      x: { ticks: { color: 'white' }, grid: { color: '#444' } },
      y: { beginAtZero: true, ticks: { color: 'white' }, grid: { color: '#444' } }
    }
  }
});

new Chart(document.getElementById('infraRequestsChart'), {
  type: 'bar',
  data: {
    labels: <?=json_encode($infraRequestsChartData["label"])?>,
    datasets: [{
      label: 'No. of Reports',
      data: <?=json_encode($infraRequestsChartData["data"])?>,
      backgroundColor: ['rgb(175, 105, 240)', 'rgb(44, 243, 167)', 'rgb(241, 203, 113)', 'rgb(91, 169, 236)'],
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    },
    scales: {
      x: { ticks: { color: 'white' }, grid: { color: '#444' } },
      y: { beginAtZero: true, ticks: { color: 'white' }, grid: { color: '#444' } }
    }
  }
});

new Chart(document.getElementById('purokApplicationChart'), {
  type: 'line',
  data: {
    labels: purokLabels,
    datasets: [
      {
        label: 'Barangay ID',
        data: <?=json_encode($purokApplicationChartData[1])?>,
        borderColor: '#00b4d8',
        backgroundColor: '#00b4d880',
        fill: false,
        tension: 0.3
      },
      {
        label: 'Solo Parent',
        data: <?=json_encode($purokApplicationChartData[2])?>,
        borderColor: '#ff6b6b',
        backgroundColor: '#ff6b6b80',
        fill: false,
        tension: 0.3
      },
      {
        label: 'PWD',
        data: <?=json_encode($purokApplicationChartData[3])?>,
        borderColor: '#6a4c93',
        backgroundColor: '#6a4c9380',
        fill: false,
        tension: 0.3
      },
      {
        label: 'Senior Citizen',
        data: <?=json_encode($purokApplicationChartData[4])?>,
        borderColor: '#f9c74f',
        backgroundColor: '#f9c74f80',
        fill: false,
        tension: 0.3
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: {
          color: 'white'
        }
      }
    },
    scales: {
      x: {
        ticks: { color: 'white' },
        grid: { color: '#444' }
      },
      y: {
        beginAtZero: true,
        ticks: { color: 'white' },
        grid: { color: '#444' }
      }
    }
  }
});

    // --- EXPORT DROPDOWN TOGGLE ---
  function toggleExportDropdown(event) {
    event.stopPropagation(); // Prevent event from bubbling to document
    const dropdown = document.getElementById('exportDropdown');
    
    // Toggle display
    if (dropdown.style.display === 'block') {
      dropdown.style.display = 'none';
    } else {
      dropdown.style.display = 'block';
    }
  }

 // --- CLICK OUTSIDE TO CLOSE EXPORT DROPDOWN ---
  document.addEventListener('click', function (event) {
    const dropdown = document.getElementById('exportDropdown');
    const exportButton = document.getElementById('exportButton');

    if (
      dropdown &&
      !dropdown.contains(event.target) &&
      !exportButton.contains(event.target)
    ) {
      dropdown.style.display = 'none';
    }
  });

  // --- EXPORT HANDLER ---
  function exportData(type) {
    console.log("Exporting:", type);

    // Dummy behavior: show alert
    alert("Exporting data type: " + type);

    // TODO: Implement real export logic, like:
    // - window.location.href = 'export.php?type=' + type;
    // - OR generate CSV and download using JS
  }

  



  }
  

  

  renderSummary();
  renderCharts();
</script>
