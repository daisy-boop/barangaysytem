<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$fullname = $_SESSION['fullname'] ?? 'User';
$username = $_SESSION['username'] ?? 'User';
$user_id  = $_SESSION['user_id'] ?? 0; // Make sure your session stores user_id

// Keep the same random image across session
if (!isset($_SESSION['profile_image'])) {
    $_SESSION['profile_image'] = 'https://randomuser.me/api/portraits/' . (rand(0,1) ? 'men/' : 'women/') . rand(1,99) . '.jpg';
}
$profileImage = $_SESSION['profile_image'];

// Persistent notifications
$notifications = $_SESSION['notifications'] ?? []; // array of notifications
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="user_home.php">Barangay System</a>

    <a class="nav-link text-white fw-semibold ms-3" href="user_dashboard.php">
      <i class="bi bi-speedometer2 me-1"></i> Dashboard
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">

        <li class="nav-item">
          <a class="nav-link" href="user_request.php">
            <i class="bi bi-envelope-fill me-1"></i> User Request
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="user_resident.php">
            <i class="bi bi-person-plus-fill me-1"></i> Register Resident
          </a>
        </li>

        <!-- ✅ Persistent Notification Dropdown -->
        <li class="nav-item dropdown ms-3">
          <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-bell-fill fs-5 text-white"></i>
              <?php if(count($notifications) > 0): ?>
              <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= count($notifications) ?>
              </span>
              <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="width: 250px;">
            <?php if(!empty($notifications)): ?>
              <?php foreach($notifications as $key => $note): ?>
                <li class="dropdown-item small d-flex justify-content-between align-items-center">
                  <?= htmlspecialchars($note) ?>
                  <button class="btn-close btn-close-white btn-sm ms-2" onclick="removeNotification(<?= $key ?>)"></button>
                </li>
              <?php endforeach; ?>
            <?php else: ?>
              <li class="dropdown-item small text-center text-muted">No notifications</li>
            <?php endif; ?>
          </ul>
        </li>

        <!-- Profile Dropdown -->
        <li class="nav-item dropdown ms-2">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
             data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= htmlspecialchars($profileImage) ?>" alt="Profile" class="rounded-circle profile-image me-2">
            <span class="ms-2 text-white"><?= htmlspecialchars($fullname) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header"><?= htmlspecialchars($username) ?></h6></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<style>
.navbar {
    background-color: #4682B4;
    z-index: 1050;
}
.navbar-brand {
    font-weight: 700;
    color: #fff !important;
}
.nav-link {
    color: #fff !important;
    font-weight: 500;
    margin-right: 10px;
    transition: 0.3s;
}
.nav-link:hover {
    background-color: rgba(255, 255, 255, 0.15);
    border-radius: 8px;
}
.dropdown-menu {
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.dropdown-item:hover {
    background-color: #f1f1f1;
}
.profile-image {
    width: 35px;
    height: 35px;
    object-fit: cover;
    border: 2px solid white;
}
</style>

<script>
function removeNotification(index) {
    // Send request to PHP to remove the notification from session
    fetch('remove_notification.php?index=' + index)
        .then(response => response.text())
        .then(() => location.reload());
}
</script>
