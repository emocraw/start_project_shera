<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    require "../include/head.php";
    ?>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow-lg" style="width: 100%; max-width: 400px;">
            <h3 class="text-center mb-4">Login</h3>
            <img class="img-fluid mb-3" src="../assets/thumbnail_image001.png" alt="Logo">

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group mb-3">
                <label>Department</label>
                <select id='machine' name="Department" class="custom-select2 form-control" style="width: 100%;">
                    <?php
                    $machines = [
                        "QC",
                    ];
                    // echo "<option value=''>Select</option>";
                    foreach ($machines as $machine) {
                        echo "<option value='{$machine}'>{$machine}</option>";
                    }
                    ?>
                </select>
            </div>
            <button id='logInBtn' class="btn btn-primary w-100">Login</button>
            <div class="mt-3 text-danger" id="error-msg" style="display: none;">Invalid credentials!</div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../controller/login.js?v=1.0.1"></script>
</body>

</html>