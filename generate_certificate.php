<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

// ✅ Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb"; // correct database
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Validate and fetch request
if (!isset($_GET['id'])) {
    die("Missing request ID.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM certificate_requests WHERE request_id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$request = $result->fetch_assoc();

if (!$request) {
    die("Invalid request.");
}

$certificateType = $request['request_type'];
$residentName    = $request['fullname'];
$requestDate     = date("F j, Y", strtotime($request['created_at']));
$address         = $request['address'];
$purpose         = $request['purpose'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($certificateType) ?> - Barangay Certificate</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: #fff;
  font-family: "Times New Roman", serif;
  margin: 0;
  padding: 40px;
  display: flex;
  justify-content: center;
}

.certificate {
  width: 850px;
  border: 5px double #2c3e50;
  border-radius: 10px;
  padding: 60px;
  background-color: #fff;
  box-shadow: 0px 6px 12px rgba(0,0,0,0.2);
  text-align: center;
  position: relative;
}

.header {
  text-align: center;
  margin-bottom: 30px;
}

.header h5 {
  font-weight: normal;
  margin: 0;
  font-size: 15px;
}

.header h2 {
  font-weight: bold;
  font-size: 20px;
  margin: 5px 0;
}

.header img {
  width: 90px;
  height: 90px;
  position: absolute;
  top: 40px;
  left: 60px;
}

.certificate h1 {
  text-transform: uppercase;
  font-size: 26px;
  font-weight: bold;
  margin: 30px 0;
  text-decoration: underline;
}

.certificate p {
  font-size: 18px;
  text-align: justify;
  line-height: 1.8;
  margin: 20px 0;
}

.footer {
  margin-top: 60px;
  display: flex;
  justify-content: space-between;
  padding: 0 40px;
}

.footer div {
  text-align: center;
  width: 45%;
}

.footer u {
  font-weight: bold;
}

.btn-print {
  margin-top: 30px;
}

@media print {
  body * {
    visibility: hidden;
  }
  .certificate, .certificate * {
    visibility: visible;
  }
  .certificate {
    position: absolute;
    top: 0;
    left: 0;
    transform: none;
    box-shadow: none;
    border: none;
    width: 100%;
    padding: 60px;
  }
  .btn-print {
    display: none;
  }
}
</style>
</head>
<body>

<div class="certificate">
  <!-- ✅ Barangay Header -->
  <div class="header">
    <img src="logo.png" alt="Barangay Logo"> <!-- replace with your logo file -->
    <h5>Republic of the Philippines</h5>
    <br>
    <h5>National Capital Region (NCR)</h5>
    <h5>City/Municipality of Pasig</h5>
    <br>
    <h2>Barangay Maganda</h2>
    <h5>Office of the Barangay Captain</h5>
  </div>

  <h1><?= strtoupper(htmlspecialchars($certificateType)) ?></h1>

  <?php if ($certificateType === "Barangay Clearance"): ?>
    <p>This is to certify that <b><?= htmlspecialchars($residentName) ?></b>, residing at <b><?= htmlspecialchars($address) ?></b>, has been issued a Barangay Clearance upon his/her request on <b><?= $requestDate ?></b>. This certification attests that the above-named individual has no derogatory record within the Barangay and is in good standing. The clearance was requested for the purpose of <b><?= htmlspecialchars($purpose) ?></b>. This certification is issued for legal, employment, travel, or other official purposes.</p>

  <?php elseif ($certificateType === "Certificate of Residency" || $certificateType === "Barangay Residency"): ?>
    <p>This is to certify that <b><?= htmlspecialchars($residentName) ?></b>, residing at <b><?= htmlspecialchars($address) ?></b>, is a bona fide resident of this Barangay. The above-named individual has requested this certificate on <b><?= $requestDate ?></b> for the purpose of <b><?= htmlspecialchars($purpose) ?></b>. This certification is issued for verification of residency and may be used for official or legal transactions.</p>

  <?php elseif ($certificateType === "Certificate of Indigency" || $certificateType === "Barangay Indigency"): ?>
    <p>This is to certify that <b><?= htmlspecialchars($residentName) ?></b>, residing at <b><?= htmlspecialchars($address) ?></b>, is considered part of an indigent family within this Barangay. This certification is issued upon request on <b><?= $requestDate ?></b> for the purpose of <b><?= htmlspecialchars($purpose) ?></b>. It may be used to avail government assistance, scholarships, or medical benefits.</p>

  <?php elseif ($certificateType === "Barangay Permit"): ?>
    <p>This is to certify that <b><?= htmlspecialchars($residentName) ?></b>, residing at <b><?= htmlspecialchars($address) ?></b>, has been granted a Barangay Permit by the Barangay Council on <b><?= $requestDate ?></b>. This permit was issued for the purpose of <b><?= htmlspecialchars($purpose) ?></b> and authorizes the bearer to conduct lawful activities within the jurisdiction of this Barangay.</p>
  <?php endif; ?>

  <div class="footer">
    <div>
      <p><u>Ara Leah Baguinon</u><br><b>Barangay Captain</b></p>
    </div>
    <div>
      <p><u>Daisyre Pastoril</u><br><b>Secretary</b></p>
    </div>
  </div>

  <button class="btn btn-dark btn-print" onclick="window.print()">🖨️ Print Certificate</button>
</div>

</body>
</html>
