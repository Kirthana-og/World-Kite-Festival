<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Database connection
$conn = @new mysqli("localhost", "root", "", "kite_festival");

$dbConnected = !$conn->connect_error;

$info = $_GET['info'] ?? '';

?>

<!DOCTYPE html>
<html>
<head>
    <title>World Kite Festival</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- THREE FUNCTIONAL BUTTONS -->
    <div class="d-flex justify-content-end gap-3 mb-4">

        <a href="index.php?info=session"
           class="btn btn-primary shadow">
            Session
        </a>

        <a href="index.php?info=cookies"
           class="btn btn-success shadow">
            Cookies
        </a>

        <a href="index.php?info=mysql"
           class="btn btn-warning shadow">
            MySQL
        </a>

    </div>

    <!-- BUTTON INFORMATION -->
    <?php if ($info == "session") { ?>

        <div class="alert alert-primary">
            <h5>Session Information</h5>
            Session is active.

            <p class="mb-0">
                Registered user:
                <?php echo htmlspecialchars($_SESSION['last_name'] ?? 'No registration yet'); ?>
            </p>
        </div>

    <?php } ?>

    <?php if ($info == "cookies") { ?>

        <div class="alert alert-success">
            <h5>Cookies Information</h5>

            <?php
            if (isset($_COOKIE['visitor'])) {
                echo "Saved visitor: " . htmlspecialchars($_COOKIE['visitor']);
            } else {
                echo "No visitor cookie found yet.";
            }
            ?>
        </div>

    <?php } ?>

    <?php if ($info == "mysql") { ?>

        <?php if ($dbConnected) { ?>

            <div class="alert alert-warning">
                <h5>MySQL Status</h5>
                Database connected successfully!
            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                <h5>MySQL Status</h5>
                Database connection failed.
                Please check your HeidiSQL database.
            </div>

        <?php } ?>

    <?php } ?>

    <!-- SUCCESS NOTIFICATION -->
    <?php if (isset($_SESSION['message'])) { ?>

        <div class="alert alert-success alert-dismissible fade show">
            <strong>✓ </strong>
            <?php echo htmlspecialchars($_SESSION['message']); ?>

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>

        <?php unset($_SESSION['message']); ?>

    <?php } ?>

    <!-- WEBSITE TITLE -->
    <h1 class="text-center text-primary mt-4">
        WORLD KITE FESTIVAL
    </h1>

    <h4 class="text-center mb-4">
        Registration Form
    </h4>

    <!-- REGISTRATION FORM -->
    <div class="card p-4 shadow">

        <form action="proses.php" method="POST">

            <label class="form-label">Name</label>

            <input type="text"
                   name="nama"
                   class="form-control mb-3"
                   required>

            <label class="form-label">Age</label>

            <input type="number"
                   name="umur"
                   class="form-control mb-3"
                   min="1"
                   required>

            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   required>

            <label class="form-label">Gender</label>

            <select name="jantina"
                    class="form-select mb-3"
                    required>

                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>

            </select>

            <label class="form-label">Address</label>

            <textarea name="alamat"
                      class="form-control mb-3"
                      rows="3"
                      required></textarea>

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
if ($dbConnected) {
    $conn->close();
}
?>