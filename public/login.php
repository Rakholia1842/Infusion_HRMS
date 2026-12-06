<?php
require_once "../init.php";

if (isset($_SESSION['user_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}
require_once "../includes/AuthController.php";


?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - InfusionBI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<?php if (isset($_GET['fail'])): ?>
    <div class="alert alert-danger" id="failAlert">
        <?= ($_GET['fail'] ?? '') === 'locked' ? 'Too many failed sign-ins. Please wait 15 minutes and try again.' : 'Invalid Email or Password!' ?>
    </div>
    <script>
        setTimeout(() => {
            const alertBox = document.getElementById('failAlert');
            if (alertBox) alertBox.style.display = 'none';
        }, 8000);
    </script>
<?php endif; ?>   

<div class="container mt-5">
    <h3 class="mb-3">Login</h3>
    <form method="POST" action="login.php">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary" type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
