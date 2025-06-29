<!-- public/employee_form.php -->
<?php include '../init.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Onboarding Form</title>
    <link href="../assets/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
<div class="container">
    <h2>Employee Onboarding Form</h2>
    <form action="../core/FormHandler.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="emp_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email ID</label>
            <input type="email" name="emp_email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mobile No</label>
            <input type="text" name="emp_mobile" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ID Proof (PDF)</label>
            <input type="file" name="id_proof" accept=".pdf" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Educational Documents (ZIP)</label>
            <input type="file" name="edu_zip" accept=".zip" class="form-control" required>
        </div>
        <button type="submit" name="submit_form" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>
