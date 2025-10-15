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
$db = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";

// ✅ Get logged-in user's full name
$fullname = $_SESSION['fullname'] ?? '';

// ✅ Check if user exists and verified
$residentQuery = "SELECT * FROM residents WHERE CONCAT(first_name, ' ', last_name) = ?";
$stmt = $conn->prepare($residentQuery);
$stmt->bind_param("s", $fullname);
$stmt->execute();
$residentResult = $stmt->get_result();
$residentData = $residentResult->fetch_assoc();

$isResident = $residentResult->num_rows > 0;
$isVerified = ($isResident && isset($residentData['verify']) && strtolower($residentData['verify']) === 'verified');
$stmt->close();

// ✅ Handle new request submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && $isResident && $isVerified) {
    $fullname = trim($_POST['fullname']);
    $address = trim($_POST['address']);
    $purpose = trim($_POST['purpose']);
    $request_type = trim($_POST['request_type']);

    // ✅ Prevent duplicate pending requests for the same document
    $check = $conn->prepare("SELECT * FROM certificate_requests WHERE fullname = ? AND request_type = ? AND status = 'Pending'");
    $check->bind_param("ss", $fullname, $request_type);
    $check->execute();
    $duplicate = $check->get_result()->num_rows > 0;
    $check->close();

    if ($duplicate) {
        $error = "⚠️ You already have a pending request for $request_type.";
    } else {
        // ✅ File upload validation
        if (empty($_FILES['documents']['name'][0]) || count($_FILES['documents']['name']) < 2) {
            $error = "⚠️ Please upload at least 2 supporting documents.";
        } else {
            $uploadDir = "uploads/requests/";
            if (!is_dir($uploadDir))
                mkdir($uploadDir, 0777, true);

            $uploadedFiles = [];
            $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];

            foreach ($_FILES['documents']['tmp_name'] as $key => $tmpName) {
                if (!empty($tmpName)) {
                    $fileType = mime_content_type($tmpName);
                    if (in_array($fileType, $allowedTypes)) {
                        $fileName = time() . "_" . basename($_FILES['documents']['name'][$key]);
                        $filePath = $uploadDir . $fileName;
                        if (move_uploaded_file($tmpName, $filePath)) {
                            $uploadedFiles[] = $fileName;
                        }
                    }
                }
            }

            if (count($uploadedFiles) >= 2) {
                $fileList = implode(",", $uploadedFiles);
                $stmt = $conn->prepare("INSERT INTO certificate_requests (fullname, request_type, address, purpose, documents, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
                $stmt->bind_param("sssss", $fullname, $request_type, $address, $purpose, $fileList);
                if ($stmt->execute()) {
                    $success = "✅ Your request for $request_type has been submitted successfully!";
                } else {
                    $error = "❌ Error submitting request.";
                }
                $stmt->close();
            } else {
                $error = "⚠️ Please upload valid document files.";
            }
        }
    }
}

// ✅ Fetch user's requests
$stmt = $conn->prepare("SELECT * FROM certificate_requests WHERE fullname = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $fullname);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Barangay Document Request</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom right, #e8f0ff, #f9fcff);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding-top: 70px;
        }

        h3 {
            color: #1e4d92;
            font-weight: 700;
            text-align: center;
            margin-top: 30px;
            margin-bottom: 25px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 800px;
            margin: 0 auto 40px auto;
        }

        .card-item {
            border-radius: 15px;
            background: #fff;
            text-align: center;
            padding: 30px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .card-item:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-select {
            border: none;
            color: #fff;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-blue {
            background-color: #3C8DBC;
        }

        .btn-pink {
            background-color: #D462C4;
        }

        .btn-green {
            background-color: #5CB85C;
        }

        .btn-red {
            background-color: #D9534F;
        }

        .btn-select:hover {
            opacity: 0.85;
        }

        .table-container {
            max-width: 900px;
            margin: 0 auto 50px auto;
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        table th {
            background: #1e4d92;
            color: #fff;
            text-align: center;
        }

        table td {
            text-align: center;
            vertical-align: middle;
        }

        .badge {
            font-size: 0.9em;
            padding: 6px 12px;
            border-radius: 8px;
        }

        .badge.Pending {
            background: #ffc107;
            color: #000;
        }

        .badge.Approved {
            background: #28a745;
        }

        .badge.Rejected {
            background: #dc3545;
        }
    </style>
</head>

<body>
    <?php include 'user_nav.php'; ?>

    <div class="container">
        <h3>Request Barangay Documents</h3>

        <?php if ($success): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <div class="card-grid">
            <div class="card-item">
                <h5>Barangay Indigency</h5>
                <button class="btn-select btn-blue" onclick="checkResident('Barangay Indigency')">Select</button>
            </div>
            <div class="card-item">
                <h5>Barangay Permit</h5>
                <button class="btn-select btn-pink" onclick="checkResident('Barangay Permit')">Select</button>
            </div>
            <div class="card-item">
                <h5>Barangay Residency</h5>
                <button class="btn-select btn-red" onclick="checkResident('Barangay Residency')">Select</button>
            </div>
            <div class="card-item">
                <h5>Barangay Clearance</h5>
                <button class="btn-select btn-green" onclick="checkResident('Barangay Clearance')">Select</button>
            </div>
        </div>

        <div class="table-container">
            <h5 class="mb-3 text-center fw-bold text-primary">My Requests</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Request Type</th>
                            <th>Full Name</th>
                            <th>Address</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Date Requested</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['request_type']) ?></td>
                                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td><?= htmlspecialchars($row['purpose']) ?></td>
                                    <td><span
                                            class="badge <?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
                                    </td>
                                    <td><?= date('M d, Y h:i A', strtotime($row['created_at'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ✅ Request Modal -->
    <div class="modal fade" id="requestModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Submit Request</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Document Type</label>
                            <input type="text" name="request_type" id="modalRequestType" class="form-control" readonly
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control"
                                value="<?= htmlspecialchars($fullname) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Enter your address"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Purpose</label>
                            <input type="text" name="purpose" class="form-control" placeholder="Enter purpose" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload supporting documents</label>
                            <input type="file" name="documents[]" class="form-control" multiple
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <input type="file" name="documents[]" class="form-control" multiple
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-muted">Upload at least 2 documents (JPG, PNG, PDF)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ✅ JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const isResident = <?= json_encode($isResident) ?>;
        const isVerified = <?= json_encode($isVerified) ?>;

        function checkResident(type) {
            if (!isResident) {
                alert("⚠️ You need to register as a resident before making a request.");
                return;
            }
            if (!isVerified) {
                alert("⚠️ You are not yet verified as a resident. Please wait for verification.");
                return;
            }
            const modal = new bootstrap.Modal(document.getElementById('requestModal'));
            document.getElementById('modalRequestType').value = type;
            modal.show();
        }
    </script>
</body>

</html>