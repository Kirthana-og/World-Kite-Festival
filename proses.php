<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "kite_festival");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// GET FORM DATA
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$email = $_POST['email'];
$jantina = $_POST['jantina'];
$alamat = $_POST['alamat'];

// INSERT DATA INTO MYSQL
$stmt = $conn->prepare(
    "INSERT INTO peserta (nama, umur, email, jantina, alamat)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param("sisss", $nama, $umur, $email, $jantina, $alamat);

if ($stmt->execute()) {

    // SESSION
    $_SESSION['message'] = "Registration Successful!";

    // COOKIES
    setcookie("visitor", $nama, time() + 3600, "/");

    header("Location: index.php");
    exit();

} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>