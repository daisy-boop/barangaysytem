<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not authenticated
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

// ✅ Database connection (UPDATED)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb"; // ✅ Updated database name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Helper function to safely fetch counts
function fetch_count($conn, $sql) {
    $res = $conn->query($sql);
    if (!$res) {
        error_log("SQL Error: " . $conn->error . " in query: " . $sql);
        return 0;
    }
    $row = $res->fetch_assoc();
    return isset($row['total']) ? intval($row['total']) : 0;
}

// ✅ Dynamic counts from residents table
$totalResidents = fetch_count($conn, "SELECT COUNT(*) AS total FROM residents");
$totalVoters = fetch_count($conn, "SELECT COUNT(*) AS total FROM residents WHERE voter_status = 'Yes'");
$totalElderly = fetch_count($conn, "SELECT COUNT(*) AS total FROM residents WHERE age >= 60");
$totalSingleParents = fetch_count($conn, "SELECT COUNT(*) AS total FROM residents WHERE LOWER(civil_status) LIKE '%single parent%'");

// ✅ Barangay officials (static for display)
$officials = [
    ['position' => 'Punong Barangay', 'name' => 'Ara Leah D. Baguinon', 'img' => 'ara.jpg'],
    ['position' => 'Kagawad', 'name' => 'Bea P. Castillon', 'img' => 'bea.jpg'],
    ['position' => 'Kagawad', 'name' => 'Kaye M. Ermeje', 'img' => 'kaye.jpg'],
    ['position' => 'Kagawad', 'name' => 'David John L. Donor', 'img' => 'david.jpg'],
    ['position' => 'Secretary', 'name' => 'Daisyre M. Pastoril', 'img' => 'daisy.jpg']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Barangay Dashboard</title>
    <link rel="icon" type="image/x-icon" href="logo.png">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: #f0f2f5;
      color: #333;
    }

    .main {
      margin-left: 220px;
      padding: 30px;
    }

    h1 {
      font-size: 32px;
      margin-bottom: 30px;
      color: #2c3e50;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 50px;
    }

    .card {
      flex: 1;
      min-width: 220px;
      padding: 25px;
      background: linear-gradient(135deg, #ffffff, #e6f2ff);
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .card h2 {
      margin: 10px 0;
      font-size: 28px;
      color: #007bff;
    }

    .card p {
      font-size: 16px;
      color: #555;
    }

    .dashboard-bottom {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }

    .chart-container, .officials-container {
      flex: 1;
      min-width: 300px;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .chart-container {
      height: 400px;
    }

    .officials-container h2 {
      font-size: 22px;
      margin-bottom: 15px;
      color: #2c3e50;
    }

    .official-card {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 10px;
      background: #f9f9f9;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }

    .official-card:hover {
      transform: translateY(-3px);
    }

    .official-card img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 5px;
      margin-right: 15px;
      border: 1px solid #ddd;
    }

    .official-card .info {
      display: flex;
      flex-direction: column;
    }

    .official-card .position {
      font-weight: bold;
      color: #2c3e50;
    }

    .official-card .name {
      color: #333;
    }
  </style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="main">
  <h1>📊 Barangay Dashboard</h1>

  <div class="cards">
    <div class="card">
      <h2><?php echo $totalResidents; ?></h2>
      <p>Total Residents</p>
    </div>
    <div class="card">
      <h2><?php echo $totalVoters; ?></h2>
      <p>Total Voters</p>
    </div>
    <div class="card">
      <h2><?php echo $totalElderly; ?></h2>
      <p>Total Elderly (60+)</p>
    </div>
    <div class="card">
      <h2><?php echo $totalSingleParents; ?></h2>
      <p>Total Single Parents</p>
    </div>
  </div>

  <div class="dashboard-bottom">
    <div class="chart-container">
      <canvas id="statsLineChart"></canvas>
    </div>

    <div class="officials-container">
      <h2>🏛️ Barangay Officials</h2>
      <?php foreach($officials as $off): ?>
      <div class="official-card">
        <img src="<?php echo $off['img']; ?>" alt="<?php echo $off['name']; ?>">
        <div class="info">
          <span class="position"><?php echo $off['position']; ?></span>
          <span class="name"><?php echo $off['name']; ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('statsLineChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(54, 162, 235, 0.4)');
    gradient.addColorStop(1, 'rgba(54, 162, 235, 0)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Residents', 'Voters', 'Elderly (60+)', 'Single Parents'],
        datasets: [{
          label: 'Barangay Statistics',
          data: [
            <?php echo $totalResidents; ?>,
            <?php echo $totalVoters; ?>,
            <?php echo $totalElderly; ?>,
            <?php echo $totalSingleParents; ?>
          ],
          backgroundColor: gradient,
          borderColor: '#007bff',
          borderWidth: 3,
          pointBackgroundColor: '#007bff',
          pointBorderColor: '#fff',
          pointHoverRadius: 8,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: true, position: 'top' },
          title: {
            display: true,
            text: 'Barangay Resident Data Analysis',
            font: { size: 18 }
          }
        },
        scales: {
          y: { beginAtZero: true, title: { display: true, text: 'Number of People' }, ticks: { precision: 0 } },
          x: { title: { display: true, text: 'Category' } }
        }
      }
    });
  </script>
</div>
</body>
</html>
