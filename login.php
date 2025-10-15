<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ✅ Admin account (hardcoded)
    if ($username === "admin" && $password === "1234") {
        $_SESSION['authenticated'] = true;
        $_SESSION['role'] = "admin";
        $_SESSION['username'] = "Admin";
        $_SESSION['fullname'] = "System Administrator";

        // admin image (session)
        $_SESSION['profile_image'] = "https://randomuser.me/api/portraits/men/1.jpg";

        header("Location: index.php");
        exit;
    }

    // ✅ Check in database for regular users
    // Note: query includes profile_image (if the column exists it will be fetched)
    $stmt = $conn->prepare("SELECT id, first_name, last_name, username, email, password, profile_image FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['authenticated'] = true;
            $_SESSION['role'] = "user";
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['first_name'] . " " . $user['last_name'];

            // --- Profile image logic ---
            // Priority: DB stored profile_image -> session stored -> generate new and persist
            if (!empty($user['profile_image'])) {
                // Use DB value if present
                $_SESSION['profile_image'] = $user['profile_image'];
            } elseif (!empty($_SESSION['profile_image'])) {
                // already in session from previous flows
            } else {
                // generate random image (based on no DB stored value)
                $gender = rand(0,1) ? 'men' : 'women';
                $imageNumber = rand(1,99);
                $randomPic = "https://randomuser.me/api/portraits/{$gender}/{$imageNumber}.jpg";

                $_SESSION['profile_image'] = $randomPic;

                // Try to persist to DB if column exists in users table
                if (array_key_exists('profile_image', $user)) {
                    $upd = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                    if ($upd) {
                        $upd->bind_param("si", $randomPic, $user['id']);
                        $upd->execute();
                        $upd->close();
                    }
                }
            }

            header("Location: user_home.php");
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Barangay Login</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      height: 100vh;
    }

    .login-image {
      flex: 1;
      background: url('barangay.jpg') no-repeat center center;
      background-size: cover;
    }

    .login-form {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background-color: #6D94C5;
      padding: 40px;
    }

    .login-form .title {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
      color: #fff;
    }

    .form-box {
      width: 100%;
      max-width: 380px;
      padding: 35px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
    }

    .form-box h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-box input[type="text"],
    .form-box input[type="password"],
    .form-box input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin: 12px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .form-box input[type="submit"] {
      border: none;
      background: #4682B4;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      font-size: 16px;
    }

    .form-box input[type="submit"]:hover {
      background: #315f8a;
    }

    .form-footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .form-footer a {
      color: #4682B4;
      text-decoration: none;
      font-weight: bold;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div class="login-image"></div>

<div class="login-form">
  <div class="title">Barangay Management System</div>

  <div class="form-box">
    <h2>Barangay Login</h2>

    <?php if (!empty($error)): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="username" placeholder="Username or Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </form>

    <div class="form-footer">
      Don’t have an account? <a href="register.php">Register</a>
    </div>
  </div>
</div>

</body>
</html>
