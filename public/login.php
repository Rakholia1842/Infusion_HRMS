<?php
require_once "../init.php";
if (isset($_SESSION['hr_logged_in'])) {
    header("Location: dashboard");
    exit;
}
require_once "../includes/HrAuth.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>HR Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Invalid login Alert -->
<?php if (isset($_GET['fail'])): ?>
    <div class="alert alert alert-danger" id="successAlert">
        Invalid Email or Password!
    </div>

    <script>
        // Hide the alert after 10 seconds (10000 milliseconds)
        setTimeout(function() {
            const alertBox = document.getElementById('successAlert');
            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 10000);
    </script>
<?php endif; ?>   

<div class="container mt-5">
    <h3 class="mb-3">HR Login</h3>
    <form method="POST" action="../public/login.php">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="hr_email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="hr_password" class="form-control" required>
        </div>
        <button class="btn btn-primary" type="submit" name="login_hr">Login</button>
    </form>
</div>
</body>
</html>
