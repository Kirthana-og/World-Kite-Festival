<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>World Kite Festival</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- TOP RIGHT BOXES -->
    <div class="d-flex justify-content-end gap-3 mb-4">

        <div class="bg-primary text-white p-3 rounded shadow text-center">
            <h5 class="mb-0">Session</h5>
        </div>

        <div class="bg-success text-white p-3 rounded shadow text-center">
            <h5 class="mb-0">Cookies</h5>
        </div>

        <div class="bg-warning text-dark p-3 rounded shadow text-center">
            <h5 class="mb-0">MySQL</h5>
        </div>

    </div>

    <!-- WEBSITE TITLE -->
    <h1 class="text-center text-primary">
        WORLD KITE FESTIVAL
    </h1>

    <h4 class="text-center mb-4">
        Registration Form
    </h4>

    <!-- REGISTRATION FORM -->
    <div class="card p-4 shadow">

        <form action="proses.php" method="POST">

            <label class="form-label">Name</label>
            <input type="text" name="nama" class="form-control mb-3" required>

            <label class="form-label">Age</label>
            <input type="number" name="umur" class="form-control mb-3" required>

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="form-label">Gender</label>
            <select name="jantina" class="form-select mb-3" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label class="form-label">Address</label>
            <textarea name="alamat" class="form-control mb-3" rows="3" required></textarea>

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </form>

    </div>

    <!-- SUCCESS MESSAGE -->
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-success mt-3'>";
        echo htmlspecialchars($_SESSION['message']);
        echo "</div>";

        unset($_SESSION['message']);
    }
    ?>

</div>

</body>
</html>