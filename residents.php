<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ✅ Delete Resident
if (isset($_GET['delete_id'])) {
  $delete_id = intval($_GET['delete_id']);
  $stmt = $conn->prepare("DELETE FROM residents WHERE resident_id = ?");
  $stmt->bind_param("i", $delete_id);
  if ($stmt->execute()) {
    echo "<script>alert('Resident deleted successfully!'); window.location.href='residents.php';</script>";
    exit;
  } else {
    echo "<script>alert('Error deleting resident.');</script>";
  }
  $stmt->close();
}

// ✅ Verify Resident
if (isset($_GET['verify_id'])) {
  $verify_id = intval($_GET['verify_id']);
  $stmt = $conn->prepare("UPDATE residents SET verify = 'Verified' WHERE resident_id = ?");
  $stmt->bind_param("i", $verify_id);
  $stmt->execute();
  echo "<script>alert('Resident verified successfully!'); window.location.href='residents.php';</script>";
  exit;
}

// ✅ Reject Resident
if (isset($_GET['reject_id'])) {
  $reject_id = intval($_GET['reject_id']);
  $stmt = $conn->prepare("UPDATE residents SET verify = 'Rejected' WHERE resident_id = ?");
  $stmt->bind_param("i", $reject_id);
  $stmt->execute();
  echo "<script>alert('Resident rejected successfully!'); window.location.href='residents.php';</script>";
  exit;
}

// ✅ Fetch Residents
$sql = "SELECT * FROM residents";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Barangay Residents</title>
  <link rel="icon" type="image/x-icon" href="logo.png">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      color: #333;
    }
    .content {
      margin-left: 250px;
      padding: 40px;
    }
    .content-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .search-input {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 220px;
      font-size: 14px;
    }
    .btn {
      padding: 8px 16px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }
    .btn-primary {
      background: #3498db;
      color: white;
    }
    .btn-primary:hover {
      background: #2980b9;
    }
    .btn-danger {
      background: #e74c3c;
      color: white;
    }
    .btn-danger:hover {
      background: #c0392b;
    }
    .btn-view {
      background: #2ecc71;
      color: white;
      margin-right: 5px;
    }
    .btn-view:hover {
      background: #27ae60;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }
    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
    }
    th {
      background: #3498db;
      color: white;
    }
    tr:hover {
      background: #f9f9f9;
    }
    .resident-photo {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #3498db;
    }
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content {
      background: white;
      padding: 20px;
      border-radius: 10px;
      width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      animation: fadeIn 0.3s;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .form-grid label {
      font-size: 14px;
      font-weight: bold;
      margin-bottom: 6px;
      display: block;
    }
    .form-grid input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      background: #f9f9f9;
      box-sizing: border-box;
    }
    .modal-close {
      float: right;
      cursor: pointer;
      font-size: 18px;
      font-weight: bold;
      color: #666;
    }
    .modal-close:hover {
      color: #000;
    }
    @media (max-width: 600px) {
      .form-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>

<body>

  <?php include 'navbar.php'; ?>

  <div class="content">
    <div class="content-header">
      <h2>Residents</h2>
      <div class="header-right">
        <input type="text" id="searchInput" class="search-input" placeholder="Search resident...">
      </div>
    </div>

    <table id="residentsTable">
      <thead>
        <tr>
          <th>Photo</th>
          <th>First Name</th>
          <th>Middle Name</th>
          <th>Last Name</th>
          <th>Age</th>
          <th>Birthday</th>
          <th>Status</th>
          <th>Gender</th>
          <th>Mobile Number</th>
          <th>Street</th>
          <th>Voter</th>
          <th>Verify</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <?php
              // ✅ Use session fallback or resident photo
              $photo_name = $row['photo'] ?: ($_SESSION['profile_image'] ?? "https://randomuser.me/api/portraits/men/1.jpg");
              $photo_src = (filter_var($photo_name, FILTER_VALIDATE_URL)) ? $photo_name : 'uploads/' . $photo_name;
            ?>
            <tr>
              <td><img src="<?= htmlspecialchars($photo_src) ?>" class="resident-photo" alt="Photo"></td>
              <td><?= htmlspecialchars($row['first_name']) ?></td>
              <td><?= htmlspecialchars($row['middle_name']) ?></td>
              <td><?= htmlspecialchars($row['last_name']) ?></td>
              <td><?= htmlspecialchars($row['age']) ?></td>
              <td><?= date("m/d/Y", strtotime($row['birthday'])) ?></td>
              <td><?= htmlspecialchars($row['civil_status']) ?></td>
              <td><?= htmlspecialchars($row['gender']) ?></td>
              <td><?= htmlspecialchars($row['mobile_number']) ?></td>
              <td><?= htmlspecialchars($row['street']) ?></td>
              <td><?= htmlspecialchars($row['voter_status']) ?></td>
              <td>
                <?php if ($row['verify'] === 'Verified'): ?>
                  <span style="color:green;font-weight:bold;">Verified</span>
                <?php elseif ($row['verify'] === 'Rejected'): ?>
                  <span style="color:red;font-weight:bold;">Rejected</span>
                <?php else: ?>
                  <span style="color:orange;font-weight:bold;">Pending</span>
                <?php endif; ?>
              </td>
              <td>
                <button class="btn btn-view" onclick='viewResident(<?= json_encode($row) ?>)'>View</button>
                <a href="?delete_id=<?= $row['resident_id'] ?>" onclick="return confirm('Delete this resident?');">
                  <button class="btn btn-danger">Delete</button>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="13">No residents found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Resident Modal -->
  <div class="modal" id="viewResidentModal">
    <div class="modal-content" style="width:700px;max-height:90vh;">
      <span class="modal-close" onclick="closeModal('viewResidentModal')">✖</span>

      <div style="text-align:center;margin-bottom:20px;">
        <img id="residentPhoto" src="https://randomuser.me/api/portraits/men/1.jpg"
          style="width:100px;height:100px;border-radius:50%;object-fit:cover;">
        <h3 id="residentFullName" style="margin-top:10px;font-size:20px;">Resident Name</h3>
        <hr style="margin-top:20px;">
      </div>

      <div class="form-grid">
        <div><label>Full Name</label><input type="text" id="view_full_name" readonly></div>
        <div><label>Gender</label><input type="text" id="view_gender" readonly></div>
        <div><label>Age</label><input type="text" id="view_age" readonly></div>
        <div><label>Birthday</label><input type="text" id="view_birthday" readonly></div>
        <div><label>Civil Status</label><input type="text" id="view_civil_status" readonly></div>
        <div><label>Street / Purok</label><input type="text" id="view_street" readonly></div>
        <div><label>Voter Status</label><input type="text" id="view_voter" readonly></div>
        <div><label>Mobile Number</label><input type="text" id="view_mobile" readonly></div>
      </div>

      <div style="text-align:center;margin-top:25px;">
        <a id="verifyLink" href="#"><button id="verifyBtn" class="btn btn-primary" style="width:150px;">Verify</button></a>
        <a id="rejectLink" href="#" style="margin-left:10px;"><button id="rejectBtn" class="btn btn-danger" style="width:150px;">Reject</button></a>
      </div>
    </div>
  </div>

  <script>
    function openModal(id){ document.getElementById(id).style.display = "flex"; }
    function closeModal(id){ document.getElementById(id).style.display = "none"; }

    function viewResident(data){
      document.getElementById("residentFullName").textContent = `${data.first_name} ${data.middle_name} ${data.last_name}`;
      document.getElementById("view_full_name").value = `${data.first_name} ${data.middle_name} ${data.last_name}`;
      document.getElementById("view_gender").value = data.gender;
      document.getElementById("view_age").value = data.age;
      document.getElementById("view_birthday").value = data.birthday;
      document.getElementById("view_civil_status").value = data.civil_status;
      document.getElementById("view_street").value = data.street;
      document.getElementById("view_voter").value = data.voter_status;
      document.getElementById("view_mobile").value = data.mobile_number;

      const photo = data.photo ? (data.photo.startsWith('http') ? data.photo : 'uploads/' + data.photo) : "https://randomuser.me/api/portraits/men/1.jpg";
      document.getElementById("residentPhoto").src = photo;

      const verifyBtn = document.getElementById("verifyBtn");
      const rejectBtn = document.getElementById("rejectBtn");
      const verifyLink = document.getElementById("verifyLink");
      const rejectLink = document.getElementById("rejectLink");

      if (data.verify === "Verified") {
        verifyBtn.textContent = "Already Verified";
        verifyBtn.disabled = true;
        rejectBtn.style.display = "none";
      } else if (data.verify === "Rejected") {
        verifyBtn.style.display = "none";
        rejectBtn.textContent = "Already Rejected";
        rejectBtn.disabled = true;
      } else {
        verifyBtn.textContent = "Verify";
        verifyBtn.disabled = false;
        verifyLink.href = "?verify_id=" + data.resident_id;
        rejectBtn.style.display = "inline-block";
        rejectBtn.disabled = false;
        rejectLink.href = "?reject_id=" + data.resident_id;
      }

      openModal('viewResidentModal');
    }

    document.getElementById("searchInput").addEventListener("keyup", function(){
      const filter = this.value.toLowerCase();
      document.querySelectorAll("#residentsTable tbody tr").forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
  </script>

</body>
</html>
