<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['authenticated']) || $_SESSION['role'] !== "user") {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$user_id = $_SESSION['user_id'] ?? null;
$userData = [];
$residentData = null;

// Fetch user data
if ($user_id) {
    $stmt = $conn->prepare("SELECT first_name, last_name, username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $userData = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Match with resident table
    if (!empty($userData['first_name']) && !empty($userData['last_name'])) {
        $stmt = $conn->prepare("SELECT * FROM residents WHERE first_name = ? AND last_name = ?");
        $stmt->bind_param("ss", $userData['first_name'], $userData['last_name']);
        $stmt->execute();
        $residentData = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

$registrationDone = false;

// ✅ If user edits info, update and set verify to Pending again
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_submit'])) {
    $fields = ['first_name', 'middle_name', 'last_name', 'age', 'birthday', 'civil_status', 'gender', 'mobile_number', 'street', 'voter_status'];
    foreach ($fields as $field) {
        $$field = $_POST[$field] ?? '';
    }

    $verify = 'Pending';

    $stmt = $conn->prepare("UPDATE residents SET first_name=?, middle_name=?, last_name=?, age=?, birthday=?, civil_status=?, gender=?, mobile_number=?, street=?, voter_status=?, verify=? WHERE resident_id=?");
    $stmt->bind_param("sssisssssssi", $first_name, $middle_name, $last_name, $age, $birthday, $civil_status, $gender, $mobile_number, $street, $voter_status, $verify, $residentData['resident_id']);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Information updated and sent for re-verification.');window.location='user_resident.php';</script>";
    exit;
}

// ✅ Registration form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {
    $fields = ['first_name', 'middle_name', 'last_name', 'age', 'birthday', 'civil_status', 'gender', 'mobile_number', 'street', 'voter_status'];
    foreach ($fields as $field) {
        $$field = $_POST[$field] ?? '';
    }

    // Random photo
    $genderLower = strtolower($gender);
    $num = rand(0, 99);
    $photo_name = ($genderLower === "female") ?
        "https://randomuser.me/api/portraits/women/$num.jpg" :
        "https://randomuser.me/api/portraits/men/$num.jpg";
    $_SESSION['profile_image'] = $photo_name;

    $verify = 'Pending';
    $sql = "INSERT INTO residents (first_name,middle_name,last_name,age,birthday,civil_status,gender,mobile_number,street,voter_status,verify,photo)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissssssss", $first_name, $middle_name, $last_name, $age, $birthday, $civil_status, $gender, $mobile_number, $street, $voter_status, $verify, $photo_name);

    if ($stmt->execute())
        $registrationDone = true;
    else
        echo "<script>alert('❌ Error submitting registration: " . $conn->error . "');</script>";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Resident Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: "Segoe UI", sans-serif;
            padding-top: 90px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            border: none;
        }

        .card-header {
            background: #3498db;
            color: white;
            border-radius: 15px 15px 0 0;
            text-align: center;
            font-weight: bold;
            font-size: 1.4rem;
            padding: 15px;
        }

        .profile-pic {
            display: block;
            margin: 20px auto;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3498db;
        }

        .verified-text {
            text-align: center;
            color: #2ecc71;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn-submit {
            background-color: #3498db;
            border: none;
            width: 100%;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            color: white;
        }

        .btn-submit:hover {
            background-color: #2980b9;
        }

        .verification-message {
            text-align: center;
            padding: 60px 20px;
        }

        .verification-message i {
            font-size: 80px;
            color: #2ecc71;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <?php include 'user_nav.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="card p-4">
            <div class="card-header">Resident Registration</div>
            <div class="card-body">

                <?php if ($residentData && $residentData['verify'] === 'Verified'): ?>
                    <!-- ✅ Verified view with info -->
                    <img src="<?= htmlspecialchars($residentData['photo']) ?>" class="profile-pic">
                    <div class="verified-text"><i class="bi bi-check-circle-fill"></i> Verified</div>
                    <h5 class="text-center mt-3 mb-4">
                        <?= htmlspecialchars($residentData['first_name'] . " " . $residentData['last_name']) ?></h5>

                    <table class="table table-bordered">
                        <tr>
                            <th>Age</th>
                            <td><?= htmlspecialchars($residentData['age']) ?></td>
                        </tr>
                        <tr>
                            <th>Birthday</th>
                            <td><?= htmlspecialchars($residentData['birthday']) ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?= htmlspecialchars($residentData['gender']) ?></td>
                        </tr>
                        <tr>
                            <th>Civil Status</th>
                            <td><?= htmlspecialchars($residentData['civil_status']) ?></td>
                        </tr>
                        <tr>
                            <th>Mobile Number</th>
                            <td><?= htmlspecialchars($residentData['mobile_number']) ?></td>
                        </tr>
                        <tr>
                            <th>Street / Purok</th>
                            <td><?= htmlspecialchars($residentData['street']) ?></td>
                        </tr>
                        <tr>
                            <th>Voter Status</th>
                            <td><?= htmlspecialchars($residentData['voter_status']) ?></td>
                        </tr>
                    </table>

                    <form method="post">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="collapse"
                            data-bs-target="#editForm">Edit Information</button>

                        <div id="editForm" class="collapse mt-3">
                            <div class="alert alert-info">Editing your info will set your verification status back to
                                <strong>Pending</strong>.</div>
                            <div class="row g-3">
                                <?php foreach (['first_name', 'middle_name', 'last_name', 'age', 'birthday', 'civil_status', 'gender', 'mobile_number', 'street', 'voter_status'] as $field): ?>
                                    <div class="col-md-6">
                                        <label class="form-label"><?= ucwords(str_replace('_', ' ', $field)) ?></label>
                                        <input type="<?= $field === 'birthday' ? 'date' : 'text' ?>" name="<?= $field ?>"
                                            class="form-control" value="<?= htmlspecialchars($residentData[$field]) ?>"
                                            required>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit" name="edit_submit" class="btn btn-success mt-4 w-100">Save
                                Changes</button>
                        </div>
                    </form>

                <?php elseif ($registrationDone): ?>
                    <div class="verification-message">
                        <i class="bi bi-check-circle-fill"></i>
                        <h3>Thank you for registering!</h3>
                        <p>Please wait while we verify your information.</p>
                    </div>

                <?php else: ?>
                    <!-- Registration Form -->
                    <form method="POST">
                        <div class="row g-3">
                            <?php
                            $fields = [
                                'first_name' => 'First Name',
                                'middle_name' => 'Middle Name',
                                'last_name' => 'Last Name',
                                'age' => 'Age',
                                'birthday' => 'Birthday',
                                'gender' => 'Gender',
                                'civil_status' => 'Civil Status',
                                'mobile_number' => 'Mobile Number',
                                'street' => 'Street / Purok',
                                'voter_status' => 'Voter Status'
                            ];
                            foreach ($fields as $name => $label):
                                ?>
                                <div class="col-md-6">
                                    <label class="form-label"><?= $label ?></label>
                                    <?php if ($name === 'gender'): ?>
                                        <select name="gender" class="form-select" required>
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    <?php elseif ($name === 'civil_status'): ?>
                                        <select name="civil_status" class="form-select" required>
                                            <option>Single</option>
                                            <option>Married</option>
                                            <option>Widowed</option>
                                            <option>Separated</option>
                                            <option>Single Parent</option>
                                        </select>
                                    <?php elseif ($name === 'voter_status'): ?>
                                        <select name="voter_status" class="form-select" required>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    <?php else: ?>
                                        <input type="<?= $name === 'birthday' ? 'date' : 'text' ?>" name="<?= $name ?>"
                                            class="form-control" required>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="submit" name="register" class="btn-submit mt-4">Submit Registration</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>