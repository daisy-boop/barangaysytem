<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

$fullname = $_SESSION['fullname'] ?? 'User';

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch announcements
$announcements = [];
$result = $conn->query("SELECT `announcement_id`, `title`, `content`, `location`, `event_date`, `event_time`, `created_at` FROM `announcements` ORDER BY `created_at` DESC");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}

// Barangay officials
$officials = [
    ['position' => 'Punong Barangay', 'name' => 'Ara Leah D. Baguinon', 'img' => 'ara.jpg'],
    ['position' => 'Kagawad', 'name' => 'Bea P. Castillon', 'img' => 'bea.jpg'],
    ['position' => 'Kagawad', 'name' => 'Kaye M. Ermeje', 'img' => 'kaye.jpg'],
    ['position' => 'Kagawad', 'name' => 'David John L. Donor', 'img' => 'david.jpg'],
    ['position' => 'Secretary', 'name' => 'Daisyre M. Pastoril', 'img' => 'daisy.jpg']
];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home</title>
  <link rel="icon" type="image/x-icon" href="logo.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to bottom right, #e8f0ff, #f9fcff);
    font-family: 'Segoe UI', sans-serif;
    padding-top: 70px;
}

/* Navbar profile icon */
.profile-icon {
    color: #fff;
    font-size: 1.5rem;
    cursor: pointer;
}

/* Cards */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
}

/* Officials section */
.officials-container {
    flex: 1;
    min-width: 300px;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    max-height: 80vh;
    overflow-y: auto;
    padding-right: 10px;
}

.officials-container::-webkit-scrollbar {
    width: 6px;
}
.officials-container::-webkit-scrollbar-thumb {
    background-color: rgba(0,0,0,0.2);
    border-radius: 3px;
}

.officials-container h2 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #2c3e50;
}

/* Official cards */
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

/* Grid layout for officials (2 columns on large screens) */
.officials-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
}
@media (min-width: 992px) {
    .officials-grid {
        grid-template-columns: 1fr 1fr;
    }
}

/* Scrollable announcements */
.announcements-container {
    max-height: 80vh;
    overflow-y: auto;
    padding-right: 10px;
}
</style>
</head>
<body>

<?php include 'user_nav.php'; ?>

<div class="container mt-4">
    <div class="row">
        <!-- Announcements (Left) -->
        <div class="col-lg-6 mb-4">
            <h3 class="text-primary mb-4 text-center">Announcements</h3>
            <div class="announcements-container">
                <?php if (!empty($announcements)): ?>
                    <?php foreach($announcements as $ann): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($ann['title']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars($ann['content'])) ?></p>
                            <p class="mb-1"><strong>Location:</strong> <?= htmlspecialchars($ann['location']) ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?= date('M d, Y', strtotime($ann['event_date'])) ?></p>
                            <p class="mb-1"><strong>Time:</strong> <?= date('h:i A', strtotime($ann['event_time'])) ?></p>
                            <small class="text-muted">Posted on <?= date('M d, Y', strtotime($ann['created_at'])) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">No announcements available.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Officials (Right) -->
        <div class="col-lg-6 mb-4">
            <div class="officials-container">
                <h2>Barangay Officials</h2>

                <?php
                // Separate Punong Barangay from others
                $punongBarangay = null;
                $otherOfficials = [];
                foreach($officials as $off) {
                    if($off['position'] === 'Punong Barangay') {
                        $punongBarangay = $off;
                    } else {
                        $otherOfficials[] = $off;
                    }
                }
                ?>

                <div class="officials-grid">
                    <?php if($punongBarangay): ?>
                    <div class="official-card">
                        <img src="<?= htmlspecialchars($punongBarangay['img']) ?>" alt="<?= htmlspecialchars($punongBarangay['name']) ?>">
                        <div class="info">
                            <div class="position"><?= htmlspecialchars($punongBarangay['position']) ?></div>
                            <div class="name"><?= htmlspecialchars($punongBarangay['name']) ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php foreach($otherOfficials as $off): ?>
                    <div class="official-card">
                        <img src="<?= htmlspecialchars($off['img']) ?>" alt="<?= htmlspecialchars($off['name']) ?>">
                        <div class="info">
                            <div class="position"><?= htmlspecialchars($off['position']) ?></div>
                            <div class="name"><?= htmlspecialchars($off['name']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
