<?php
include('navbar.php');

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ---------- FETCH COUNTS ----------
$pendingQuery = "SELECT COUNT(*) AS count FROM certificate_requests WHERE status='Pending'";
$pendingResult = $conn->query($pendingQuery);
$pendingCount = $pendingResult ? $pendingResult->fetch_assoc()['count'] : 0;

$approvedQuery = "SELECT COUNT(*) AS count FROM certificate_requests WHERE status='Approved'";
$approvedResult = $conn->query($approvedQuery);
$approvedCount = $approvedResult ? $approvedResult->fetch_assoc()['count'] : 0;

// ---------- FETCH REQUEST DATA ----------
$pendingRequests = $conn->query("SELECT * FROM certificate_requests WHERE status='Pending' ORDER BY created_at DESC");
$approvedRequests = $conn->query("SELECT * FROM certificate_requests WHERE status='Approved' ORDER BY created_at DESC");

// ---------- FIXED FILE PATH HANDLER ----------
function getDocumentPaths($filename)
{
  $uploadsFolder = '/php/barangaysystem/uploads/requests/';
  $serverPath = $_SERVER['DOCUMENT_ROOT'] . $uploadsFolder . $filename;
  $urlPath = $uploadsFolder . rawurlencode($filename);
  return [$serverPath, $urlPath];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Certificate Requests</title>
  <link rel="icon" type="image/x-icon" href="logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: "Segoe UI", sans-serif;
    }

    .main {
      margin-left: 250px;
      padding: 30px;
    }

    .card {
      border-radius: 10px;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-sm {
      border-radius: 6px;
      padding: 5px 12px;
      min-width: 80px;
    }
  </style>
</head>

<body>

  <div class="main">
    <div class="container">
      <h2 class="mb-4 fw-bold text-dark">📄 Certificate Requests</h2>

      <!-- SUMMARY CARDS -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card border-warning">
            <div class="card-body text-center">
              <h5 class="text-warning">⏳ Pending Requests</h5>
              <h2><?= $pendingCount ?></h2>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card border-success">
            <div class="card-body text-center">
              <h5 class="text-success">✅ Approved Requests</h5>
              <h2><?= $approvedCount ?></h2>
            </div>
          </div>
        </div>
      </div>

      <!-- PENDING REQUESTS -->
      <div class="card mb-4">
        <div class="card-header bg-warning text-dark">Pending Requests</div>
        <div class="card-body">
          <?php if ($pendingRequests && $pendingRequests->num_rows > 0): ?>
            <table class="table table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>Full Name</th>
                  <th>Request Type</th>
                  <th>Address</th>
                  <th>Purpose</th>
                  <th>Uploaded Document(s)</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $pendingRequests->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['fullname']); ?></td>
                    <td><?= htmlspecialchars($row['request_type']); ?></td>
                    <td><?= htmlspecialchars($row['address']); ?></td>
                    <td><?= htmlspecialchars($row['purpose']); ?></td>
                    <td>
                      <?php
                      $documents = explode(',', $row['documents']);
                      foreach ($documents as $doc) {
                        $doc = trim($doc);
                        if ($doc) {
                          echo htmlspecialchars($doc) . '<br>';
                        }
                      }
                      ?>
                    </td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button class="btn btn-info btn-sm viewBtn"
                          data-id="<?= $row['request_id']; ?>"
                          data-fullname="<?= htmlspecialchars($row['fullname'], ENT_QUOTES); ?>"
                          data-type="<?= htmlspecialchars($row['request_type'], ENT_QUOTES); ?>"
                          data-address="<?= htmlspecialchars($row['address'], ENT_QUOTES); ?>"
                          data-purpose="<?= htmlspecialchars($row['purpose'], ENT_QUOTES); ?>"
                          data-status="<?= htmlspecialchars($row['status'], ENT_QUOTES); ?>"
                          data-date="<?= htmlspecialchars($row['created_at'], ENT_QUOTES); ?>"
                          data-documents="<?= htmlspecialchars($row['documents'], ENT_QUOTES); ?>">
                          View
                        </button>
                        <a href="update_request.php?id=<?= $row['request_id']; ?>&status=Approved"
                          class="btn btn-success btn-sm">Approve</a>
                        <a href="update_request.php?id=<?= $row['request_id']; ?>&status=Rejected"
                          class="btn btn-danger btn-sm">Reject</a>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p class="text-muted">No pending requests.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- APPROVED REQUESTS -->
      <div class="card">
        <div class="card-header bg-success text-white">Approved Requests (Print)</div>
        <div class="card-body">
          <?php if ($approvedRequests && $approvedRequests->num_rows > 0): ?>
            <table class="table table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>Full Name</th>
                  <th>Request Type</th>
                  <th>Address</th>
                  <th>Purpose</th>
                  <th>Date Approved</th>
                  <th>Uploaded Document(s)</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $approvedRequests->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['fullname']); ?></td>
                    <td><?= htmlspecialchars($row['request_type']); ?></td>
                    <td><?= htmlspecialchars($row['address']); ?></td>
                    <td><?= htmlspecialchars($row['purpose']); ?></td>
                    <td><?= date('M d, Y h:i A', strtotime($row['created_at'])); ?></td>
                    <td>
                      <?php
                      $documents = explode(',', $row['documents']);
                      foreach ($documents as $doc) {
                        $doc = trim($doc);
                        if ($doc) {
                          echo htmlspecialchars($doc) . '<br>';
                        }
                      }
                      ?>
                    </td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button class="btn btn-info btn-sm viewBtn"
                          data-id="<?= $row['request_id']; ?>"
                          data-fullname="<?= htmlspecialchars($row['fullname'], ENT_QUOTES); ?>"
                          data-type="<?= htmlspecialchars($row['request_type'], ENT_QUOTES); ?>"
                          data-address="<?= htmlspecialchars($row['address'], ENT_QUOTES); ?>"
                          data-purpose="<?= htmlspecialchars($row['purpose'], ENT_QUOTES); ?>"
                          data-status="<?= htmlspecialchars($row['status'], ENT_QUOTES); ?>"
                          data-date="<?= htmlspecialchars($row['created_at'], ENT_QUOTES); ?>"
                          data-documents="<?= htmlspecialchars($row['documents'], ENT_QUOTES); ?>">
                          View
                        </button>
                        <a href="generate_certificate.php?id=<?= $row['request_id']; ?>" target="_blank"
                          class="btn btn-primary btn-sm">Print</a>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p class="text-muted">No approved requests yet.</p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>

  <!-- VIEW MODAL -->
  <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-3 shadow">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Request Details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p><strong>Full Name:</strong> <span id="viewFullname"></span></p>
          <p><strong>Request Type:</strong> <span id="viewType"></span></p>
          <p><strong>Address:</strong> <span id="viewAddress"></span></p>
          <p><strong>Purpose:</strong> <span id="viewPurpose"></span></p>
          <p><strong>Status:</strong> <span id="viewStatus"></span></p>
          <p><strong>Date Submitted:</strong> <span id="viewDate"></span></p>
          <p><strong>Uploaded Document(s):</strong></p>
          <div id="viewDocumentContainer"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const uploadsFolder = '/php/barangaysystem/uploads/requests/';

    document.querySelectorAll('.viewBtn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.getElementById('viewFullname').innerText = btn.dataset.fullname;
        document.getElementById('viewType').innerText = btn.dataset.type;
        document.getElementById('viewAddress').innerText = btn.dataset.address;
        document.getElementById('viewPurpose').innerText = btn.dataset.purpose;
        document.getElementById('viewStatus').innerText = btn.dataset.status;
        document.getElementById('viewDate').innerText = new Date(btn.dataset.date).toLocaleString();

        const container = document.getElementById('viewDocumentContainer');
        container.innerHTML = '';

        const documents = btn.dataset.documents.split(',');
        documents.forEach(file => {
          file = file.trim();
          if (file) {
            const filePath = uploadsFolder + encodeURIComponent(file);
            const ext = file.split('.').pop().toLowerCase();
            if (ext === 'pdf') {
              const iframe = document.createElement('iframe');
              iframe.src = filePath;
              iframe.width = '100%';
              iframe.height = '500px';
              iframe.style.border = '1px solid #ccc';
              container.appendChild(iframe);
            } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
              const img = document.createElement('img');
              img.src = filePath;
              img.style.maxWidth = '100%';
              img.style.height = 'auto';
              img.style.border = '1px solid #ccc';
              container.appendChild(img);
            } else {
              const link = document.createElement('a');
              link.href = filePath;
              link.target = '_blank';
              link.innerText = file;
              container.appendChild(link);
            }
            container.appendChild(document.createElement('hr'));
          }
        });

        new bootstrap.Modal(document.getElementById('viewModal')).show();
      });
    });
  </script>

</body>
</html>
