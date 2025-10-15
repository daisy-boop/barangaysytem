<?php 
$page_title = "Home Page";
include('navbar.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="logo.png">
  <title><?php echo $page_title; ?></title>
  <style>
    /* ===== Background and Layout ===== */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('Pasig City Famous Landmarks and Historical Places.jpg') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
      color: white;
    }

    /* ===== Overlay for readability ===== */
    .overlay {
      background-color: rgba(0, 0, 0, 0.45);
      min-height: 100vh;
      padding: 40px 20px;
      text-align: center;
      margin-left: 220px; /* offset for sidebar/navbar if any */
      margin-top: 56px;   /* offset for top navbar */
    }

    /* ===== Text Styling ===== */
    h1 {
      font-size: 50px;
      color: #1E40AF;
      text-shadow: 2px 2px 4px #fff;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 35px;
      color: #3B82F6;
      text-shadow: 1px 1px 3px #fff;
      margin-top: 0;
    }

    /* ===== Mission & Vision Boxes ===== */
    .mission-vision {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      margin-top: 40px;
    }

    .box {
      background-color: rgba(59, 130, 246, 0.9);
      color: white;
      border-radius: 20px;
      padding: 30px;
      width: 320px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .box h3 {
      margin-bottom: 15px;
      font-size: 22px;
    }

    /* ===== Contact Info Section ===== */
    .contact {
      background-color: rgba(255, 255, 255, 0.9);
      color: black;
      border-radius: 15px;
      padding: 20px;
      margin: 50px auto 0;
      width: fit-content;
      text-align: left;
      line-height: 1.8;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .contact p {
      margin: 0;
    }

    .icon {
      margin-right: 8px;
    }

    /* ===== Responsive for Mobile ===== */
    @media (max-width: 768px) {
      h1 { font-size: 36px; }
      h2 { font-size: 26px; }
      .overlay { margin-left: 0; margin-top: 56px; }
      .box { width: 90%; }
    }
  </style>
</head>
<body>

<div class="overlay">
  <h1>Welcome to</h1>
  <h2><b>BARANGAY MAGANDA</b></h2>

  <div class="mission-vision">
    <div class="box">
      <h3>Mission</h3>
      <p>
        To promote good governance by delivering efficient public service, maintaining peace and order, 
        protecting the environment, and fostering community development through active citizen participation 
        and transparency.
      </p>
    </div>

    <div class="box">
      <h3>Vision</h3>
      <p>
        A peaceful, progressive, and empowered Barangay where residents live in harmony, 
        enjoy quality public services, and actively participate in building a safe and sustainable community.
      </p>
    </div>
  </div>

  <div class="contact">
    <p><span class="icon">📍</span><b>Address:</b> Barangay Maganda, Pasig City</p>
    <p><span class="icon">📞</span><b>Phone:</b> (012) 345-6789</p>
    <p><span class="icon">📧</span><b>Email:</b> barangaymaganda@gmail.com</p>
    <p><span class="icon">🕒</span><b>Office Hours:</b> Monday to Friday, 8:00 AM – 5:00 PM</p>
  </div>
</div>

</body>
</html>
