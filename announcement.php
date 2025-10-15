<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- HANDLE CREATE ----------
if (isset($_POST['create'])) {
    $title       = $conn->real_escape_string($_POST['title']);
    $content     = $conn->real_escape_string($_POST['content']);
    $location    = $conn->real_escape_string($_POST['location']);
    $event_date  = $_POST['event_date'];
    $event_time  = $_POST['event_time'];

    if ($title && $content) {
        $conn->query("
            INSERT INTO announcements (title, content, location, event_date, event_time)
            VALUES ('$title', '$content', '$location', '$event_date', '$event_time')
        ");
        header("Location: announcement.php?success=1");
        exit;
    }
}

// ---------- HANDLE EDIT ----------
if (isset($_POST['edit'])) {
    $id          = intval($_POST['announcement_id']);
    $title       = $conn->real_escape_string($_POST['title']);
    $content     = $conn->real_escape_string($_POST['content']);
    $location    = $conn->real_escape_string($_POST['location']);
    $event_date  = $_POST['event_date'];
    $event_time  = $_POST['event_time'];

    $conn->query("
        UPDATE announcements 
        SET title='$title', content='$content', location='$location', 
            event_date='$event_date', event_time='$event_time'
        WHERE announcement_id=$id
    ");
    header("Location: announcement.php?success=2");
    exit;
}

// ---------- HANDLE DELETE ----------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM announcements WHERE announcement_id=$id");
    header("Location: announcement.php?success=3");
    exit;
}

$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Announcements</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: #f4f6f9;
      font-family: "Segoe UI", sans-serif;
    }
    .main {
      margin-left: 220px;
      padding: 30px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .table thead {
      background: #2c3e50;
      color: white;
    }
    .btn-custom {
      background-color: #2c3e50;
      color: white;
    }
    .btn-custom:hover {
      background-color: #1a252f;
    }
  </style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="main">
    <div class="container">
        <h2 class="mb-4 fw-bold text-dark">📢 Manage Announcements</h2>

        <!-- SUCCESS ALERTS -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php
                if ($_GET['success'] == 1) echo "Announcement created successfully!";
                if ($_GET['success'] == 2) echo "Announcement updated successfully!";
                if ($_GET['success'] == 3) echo "Announcement deleted successfully!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- CREATE NEW ANNOUNCEMENT -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Create New Announcement</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="text" name="title" class="form-control mb-3" placeholder="Enter announcement title" required>
                    <textarea name="content" class="form-control mb-3" placeholder="Write announcement content..." rows="4" required></textarea>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Event Date</label>
                            <input type="date" name="event_date" class="form-control mb-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Event Time</label>
                            <input type="time" name="event_time" class="form-control mb-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control mb-3" placeholder="Enter location" required>
                        </div>
                    </div>

                    <button type="submit" name="create" class="btn btn-custom px-4">Create</button>
                </form>
            </div>
        </div>

        <!-- ANNOUNCEMENTS TABLE -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">📋 All Announcements</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['title']); ?></strong></td>
                            <td>
                                <?php
                                    echo nl2br(htmlspecialchars($row['content']));
                                    if (!empty($row['event_date']) && $row['event_date'] !== '0000-00-00') {
                                        echo "<br><strong>WHEN:</strong> " . date("F d, Y", strtotime($row['event_date']));
                                    }
                                    if (!empty($row['event_time']) && $row['event_time'] !== '00:00:00') {
                                        echo "<br><strong>TIME:</strong> " . date("h:i A", strtotime($row['event_time']));
                                    }
                                    if (!empty($row['location'])) {
                                        echo "<br><strong>WHERE:</strong> " . htmlspecialchars($row['location']);
                                    }
                                ?>
                            </td>
                            <td><?= $row['created_at']; ?></td>
                            <td class="text-center">
                                <!-- Edit Button -->
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['announcement_id']; ?>">Edit</button>
                                <a href="announcement.php?delete=<?= $row['announcement_id']; ?>" onclick="return confirm('Delete this announcement?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $row['announcement_id']; ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title">✏️ Edit Announcement</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <form method="POST">
                                  <div class="modal-body">
                                      <input type="hidden" name="announcement_id" value="<?= $row['announcement_id']; ?>">
                                      <input type="text" name="title" class="form-control mb-3" value="<?= htmlspecialchars($row['title']); ?>" required>
                                      <textarea name="content" class="form-control mb-3" rows="4" required><?= htmlspecialchars($row['content']); ?></textarea>
                                      
                                      <label class="form-label">Event Date</label>
                                      <input type="date" name="event_date" class="form-control mb-3" value="<?= $row['event_date']; ?>" required>

                                      <label class="form-label">Event Time</label>
                                      <input type="time" name="event_time" class="form-control mb-3" value="<?= $row['event_time']; ?>" required>

                                      <label class="form-label">Location</label>
                                      <input type="text" name="location" class="form-control mb-3" value="<?= htmlspecialchars($row['location']); ?>" required>
                                  </div>
                                  <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                      <button type="submit" name="edit" class="btn btn-custom">Save Changes</button>
                                  </div>
                              </form>
                            </div>
                          </div>
                        </div>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
