<?php
// Only start session if none exists
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f6fa;
    }

    /* SIDEBAR */
    .sidebar {
      height: 100vh;
      width: 220px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #e3eefc; /* light solid blue-gray */
      border-right: 1px solid #cbd5e1;
      display: flex;
      flex-direction: column;
      padding: 20px 0;
    }

    /* LOGO */
    .sidebar .logo-link img {
      width: 100px;
      height: auto;
      margin: 0 auto 20px auto; /* center logo */
      display: block;
    }

    /* LINKS (exclude logo) */
    .sidebar a:not(.logo-link) {
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      color: #333;
      background-color: transparent; /* ensure no overlay */
      transition: background-color 0.3s, color 0.3s;
    }

    .sidebar a:not(.logo-link):hover {
      background-color: #6cb2eb; /* hover blue */
      color: white;
      border-radius: 5px;
    }

    /* LOGOUT */
    .sidebar .logout {
      margin-top: 150px; /* push logout to bottom dynamically */
      padding-top: 20px;
      border-top: 1px solid #cbd5e1;
    }

    .sidebar .logout a {
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      color: #333;
      background-color: transparent;
      transition: background-color 0.3s, color 0.3s;
    }

    .sidebar .logout a:hover {
      background-color: #dc3545;
      color: white;
      border-radius: 5px;
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <!-- Barangay Logo linking to index.php -->
  <a href="index.php" class="logo-link">
    <img src="logo.png" alt="Barangay Logo">
  </a>    

  <!-- Navigation -->
  <a href="dashboard.php">Dashboard</a>
  <a href="announcement.php">Announcement</a>
  <a href="documents.php">Documents</a>
  <a href="residents.php">Resident Information</a>
  <a href="blotter.php">Blotter</a>

  <!-- Logout -->
  <div class="logout">
    <a href="logout.php">Logout</a>
  </div>
</div>

</body>
</html>
