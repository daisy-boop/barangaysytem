<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not authenticated
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ✅ ADD BLOTTER RECORD */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_blotter'])) {
    $date = $_POST['date'];
    $complainant = $_POST['complainant'];
    $respondent = $_POST['respondent'];
    $incident_type = $_POST['incident_type'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO blotter (date, complainant, respondent, incident_type, location, description, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $date, $complainant, $respondent, $incident_type, $location, $description, $status);
    $stmt->execute();
    echo "<script>alert('Blotter record added successfully!'); window.location.href='blotter.php';</script>";
}

/* ✅ EDIT STATUS */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_blotter'])) {
    $blotter_id = $_POST['blotter_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE blotter SET status=? WHERE blotter_id=?");
    $stmt->bind_param("si", $status, $blotter_id);
    $stmt->execute();
    echo "<script>alert('Status updated successfully!'); window.location.href='blotter.php';</script>";
}

/* ✅ DELETE RECORD */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM blotter WHERE blotter_id='$id'");
    echo "<script>alert('Blotter record deleted successfully!'); window.location.href='blotter.php';</script>";
}

/* ✅ FETCH DATA */
$sql = "SELECT * FROM blotter ORDER BY date DESC";
$result = $conn->query($sql);

/* ✅ COUNT SUMMARY */
$count_active = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Active'")->fetch_assoc()['total'];
$count_schedule = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Schedule'")->fetch_assoc()['total'];
$count_settled = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Settled'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Barangay Blotter Dashboard</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f5f5f5;
    }
    .content {
      margin-left: 240px;
      padding: 30px;
    }
    h2 {
      font-weight: bold;
      margin-bottom: 25px;
      text-align: center;
    }
    .summary-boxes {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-bottom: 30px;
    }
    .summary-box {
      flex: 1;
      max-width: 250px;
      text-align: center;
      padding: 20px;
      border-radius: 10px;
      color: white;
      font-weight: bold;
      font-size: 18px;
    }
    .summary-active { background-color: #e74c3c; }
    .summary-schedule { background-color: #f39c12; }
    .summary-settled { background-color: #27ae60; }

    table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
    }
    th {
      background-color: #0b6980;
      color: white;
      text-align: center;
      vertical-align: middle;
    }
    td {
      text-align: center;
      vertical-align: middle;
    }

    .action-buttons {
      display: flex;
      justify-content: center;
      gap: 8px;
    }

    .status-active { background-color: #e74c3c; color: white; border-radius: 5px; padding: 3px 8px; }
    .status-schedule { background-color: #f39c12; color: white; border-radius: 5px; padding: 3px 8px; }
    .status-settled { background-color: #27ae60; color: white; border-radius: 5px; padding: 3px 8px; }
  </style>
</head>
<body>

  <?php include('navbar.php'); ?>

  <div class="content">
    <h2>Barangay Blotter</h2>

    <div class="summary-boxes">
      <div class="summary-box summary-active">Active Cases: <?php echo $count_active; ?></div>
      <div class="summary-box summary-schedule">Schedule: <?php echo $count_schedule; ?></div>
      <div class="summary-box summary-settled">Settled: <?php echo $count_settled; ?></div>
    </div>

    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Blotter / Incident Complaint</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBlotterModal">+ Add Blotter Record</button>
      </div>

      <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Date</th>
              <th>Complainant</th>
              <th>Respondent</th>
              <th>Incident Type</th>
              <th>Location</th>
              <th>Description</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['date']); ?></td>
                  <td><?php echo htmlspecialchars($row['complainant']); ?></td>
                  <td><?php echo htmlspecialchars($row['respondent']); ?></td>
                  <td><?php echo htmlspecialchars($row['incident_type']); ?></td>
                  <td><?php echo htmlspecialchars($row['location']); ?></td>
                  <td><?php echo htmlspecialchars($row['description']); ?></td>
                  <td>
                    <?php if ($row['status'] === 'Active'): ?>
                      <span class="status-active">Active</span>
                    <?php elseif ($row['status'] === 'Schedule'): ?>
                      <span class="status-schedule">Schedule</span>
                    <?php else: ?>
                      <span class="status-settled">Settled</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="action-buttons">
                      <button class="btn btn-warning btn-sm" 
                              data-bs-toggle="modal" 
                              data-bs-target="#editModal"
                              data-id="<?php echo $row['blotter_id']; ?>"
                              data-status="<?php echo $row['status']; ?>">
                        Edit
                      </button>
                      <a href="blotter.php?delete=<?php echo $row['blotter_id']; ?>" 
                         class="btn btn-danger btn-sm" 
                         onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="8" class="text-center">No blotter records found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ✅ ADD BLOTTER MODAL -->
  <div class="modal fade" id="addBlotterModal" tabindex="-1" aria-labelledby="addBlotterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="addBlotterModalLabel">Add Blotter Record</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Incident Type</label>
                <input type="text" name="incident_type" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Complainant</label>
                <input type="text" name="complainant" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Respondent</label>
                <input type="text" name="respondent" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Status</label>
                <select name="status" class="form-select" required>
                  <option value="Active">Active</option>
                  <option value="Schedule">Schedule</option>
                  <option value="Settled">Settled</option>
                </select>
              </div>
              <div class="col-12 mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_blotter" class="btn btn-primary">Save Record</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ✅ EDIT STATUS MODAL -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Blotter Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST">
          <div class="modal-body">
            <input type="hidden" name="blotter_id" id="edit_id">
            <label for="status">Change Status</label>
            <select name="status" id="edit_status" class="form-select" required>
              <option value="Active">Active</option>
              <option value="Schedule">Schedule</option>
              <option value="Settled">Settled</option>
            </select>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="edit_blotter" class="btn btn-warning">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Auto-fill Edit modal with selected data
    var editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var id = button.getAttribute('data-id');
      var status = button.getAttribute('data-status');
      document.getElementById('edit_id').value = id;
      document.getElementById('edit_status').value = status;
    });
  </script>

</body>
</html>
