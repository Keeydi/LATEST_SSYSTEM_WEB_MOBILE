<?php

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
      <h3 style="font-size: 1.5rem; font-weight: 600; margin-right: 1rem;">📊 My Performance Chart</h3>
      <div style="flex-grow: 1; height: 2px; background: skyblue;">
      </div>
    </div>


<!-- Top Section: Population Growth Trend (left) + Summary Cards (right) -->
<div style="margin-top: 2rem; display: flex; gap: 2rem; flex-wrap: wrap; align-items: flex-start;">

 <!-- Left: Population Growth Trend Chart -->
<div style="flex: 2; min-width: 300px;">
  <div class="chart-container" style="height: 440px; width: 100%; position: relative; padding: 1rem; box-sizing: border-box;">

    <!-- Title and Dropdown Controls -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
      <h4>My Attendance</h4>
      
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


 
</div>

<script>

  let populationChart;
  const yearlyData = {
    labels: [ '2023', '2024', '2025','2026'],
    data: <?=json_encode($yearlyData);?>
  };

  const monthlyData2 = {
    labels: [
      'Jan ', 'Feb ', 'Mar ', 'Apr ', 'May ', 'Jun ',
      'Jul ', 'Aug ', 'Sep ', 'Oct ', 'Nov ', 'Dec '
    ],
    data: <?=json_encode($monthlyData)?>
  };

  $(document).on('change', '#timeFilter', function() {

    if ($(this).val() === 'monthly') {
      createPopulationChart(monthlyData2.labels, monthlyData2.data);
    } else {
      createPopulationChart(yearlyData.labels, yearlyData.data);
    }

});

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
          label: 'Total Attendance',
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
</script>