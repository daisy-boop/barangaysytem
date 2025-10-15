<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangaydb";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    $allowed = ['Approved', 'Rejected', 'Pending'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE certificate_requests SET status=? WHERE request_id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}

// Redirect back
header("Location: documents.php");
exit;
?>
