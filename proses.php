<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Database connection
$conn = @new mysqli("localhost", "root", "", "kite_festival");

if ($conn->connect_error) {
    die("Database connection failed. Please check HeidiSQL.");
}

// Get form information
$nama = trim($_POST['nama'] ?? '');
$umur = (int)($_POST['umur'] ?? 0);
$email = trim($_POST['email'] ?? '');
$jantina = $_POST['jantina'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

// Prepare database statement
$stmt = $conn->prepare(
    "INSERT INTO peserta
    (nama, umur, email, jantina, alamat)
    VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "sisss",
    $nama,
    $umur,
    $email,
    $jantina,
    $alamat
);

// Save registration
if ($stmt->execute()) {

    // SESSION
    $_SESSION['message'] =
        "You have been successfully registered!";

    $_SESSION['last_name'] = $nama;

    // COOKIES
    setcookie(
        "visitor",
        $nama,
        time() + 3600,
        "/"
    );

    header("Location: index.php");
    exit();

} else {

    echo "Registration failed: " . $stmt->error;

}

$stmt->close();
$conn->close();
?>