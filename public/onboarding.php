<?php
require_once "../init.php";

$successMsg = "";
$errorMsg = "";

// checking token for onboarding form
$token = $_GET['token'] ?? '';
if (!$token) {
    die("Access denied. Token missing. Connect with HR to generate Onboarding form");
}

$stmt = $pdo->prepare("SELECT * FROM onboarding_tokens 
                       WHERE token = ? AND is_used <= 10 AND NOW() <= expires_at");
$stmt->execute([$token]);
$tokenRow = $stmt->fetch();

$isused = $tokenRow['is_used'] ?? 'Not Found';  // fallback in case it's null


if (!$tokenRow) {
    die("Invalid or expired access token. Connect with HR to generate Onboarding form");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data
    $uid = 'emp_' . strtoupper(bin2hex(random_bytes(length: 4))) . time(); // Generate random uid
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $dob = $_POST['dob'];
    $joining_location = $_POST['joining_location'];
    $experience = $_POST['experience'];
    $family_contact = $_POST['family_contact'];
    $family_relation = $_POST['family_relation'];


    $currentDate = date("d_m_Y");

    // Create unique folder
    $uploadDir = '../uploads/onboarding_form' ;
    // Folder name from the typed name is cleaned so it cannot contain "../" or odd characters.
    $folderName = $currentDate . $uid . '_' . hrms_safe_segment((string) $name);
    $folderPath = $uploadDir . $folderName;
    if (!is_dir($folderPath)) {
        mkdir($folderPath, 0755, true);
    }

    // Handle file uploads: only PDF/JPG/PNG/DOC/DOCX up to 5 MB, saved under a safe name.
     function saveFile($field, $folderPath) {
        return hrms_save_upload($_FILES[$field] ?? null, $folderPath);
    }

    $resume = saveFile('resume', $folderPath);
    $experience_doc = saveFile('experience_doc', $folderPath);
    $id_proof = saveFile('id_proof', $folderPath);
    $address_proof = saveFile('address_proof', $folderPath);
    $education_docs = saveFile('education_docs', $folderPath);
    $pcc = saveFile('pcc', $folderPath);

    // Save to DB
    $stmt = $pdo->prepare("INSERT INTO employee_submissions 
        (name, email, mobile, dob, joining_location, experience, family_contact, family_relation,
         resume, experience_doc,id_proof, address_proof, education_docs, pcc, folder_path, uid, status) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,  ?, 'pending')");
    $stmt->execute([$name, $email, $mobile, $dob, $joining_location, $experience, $family_contact,
        $family_relation, $resume, $experience_doc,  $id_proof, $address_proof, $education_docs, $pcc, $folderPath, $uid]);



    // Save as CSV
    $csvFile = "$folderPath/submission.csv";
    $csvData = [
        ["Name", "Email", "Mobile", "DOB", "Joining Location", "Experience", "Family Contact", "Relation"],
        [$name, $email, $mobile, $dob, $joining_location, $experience, $family_contact, $family_relation]
    ];
    $fp = fopen($csvFile, 'w');
    foreach ($csvData as $fields) {
        fputcsv($fp, $fields);
    }
    fclose($fp);

    $successMsg = "Form submitted successfully!";
    if ($uploadErrors = hrms_upload_errors()) {
        $successMsg .= ' Some files were not saved: ' . htmlspecialchars(implode(' ', $uploadErrors))
            . ' Please send them to HR.';
    }

    
  $isused++;
    // Update the token
    $update = $pdo->prepare("UPDATE onboarding_tokens SET is_used = ?, used_at = NOW() WHERE token = ?");
    $update->execute([$isused, $token]);
    
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Onboarding</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Employee Onboarding Form</h3>
   
   <!-- input submit message  -->
    <div class="row justify-content-md-center" style="position: absolute; left: 40%; top: 10%; z-index: 1;">
    <?php if ($successMsg): 
        echo '<div id = "inputalert" class="alert alert-success">' . $successMsg  . '</div>';
    endif; ?>
    </div>
     <?php if ($successMsg): ?>
     <script>
        // Hide the alert after 10 seconds (10000 milliseconds)
        setTimeout(function () {
            const alertBox = document.getElementById('inputalert');
            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 10000);
    </script>
    <?php endif; ?>
    <!-- Input form start  -->
    <form method="post" enctype="multipart/form-data" class="bg-white p-4 shadow rounded">
        <div class="row mb-3">
            <div class="col-md-6"><label class="form-label">Name</label><input required type="text" name="name" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Email</label><input required type="email" name="email" class="form-control"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><label class="form-label">Mobile</label><input required type="tel" name="mobile" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">DOB</label><input required type="date" name="dob" class="form-control"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Joining Location</label>
                <select name="joining_location" class="form-select" required>
                    <option value="Delhi">Delhi</option>
                    <option value="Haldwani">Haldwani</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Experience</label>
                <select name="experience" class="form-select" required>
                    <option value="Fresher">Fresher</option>
                    <option value="Experienced">Experienced</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><label class="form-label">Family Contact Number</label><input type="text" name="family_contact" class="form-control"></div>
            <div class="col-md-6">
                <label class="form-label">Relation with Family Contact</label>
                <select name="family_relation" class="form-select" required>
                    <option value="Father">Father</option>
                    <option value="Mother">Mother</option>
                    <option value="Brother">Brother</option>
                    <option value="Sister">Sister</option>
                    <option value="Husband">Husband</option>
                    <option value="Wife">Wife</option>
                    <option value="Others">Others</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
            <label class="form-label">Upload Resume (Upload .doc, .docx or .pdf)</label>
            <input required type="file" name="resume" accept=".doc,.docx,.pdf" class="form-control">
            </div>
            <div class="col-md-6">
            <label class="form-label">Upload Experience Letter (Upload .doc, .docx or .pdf)</label>
            <input required type="file" name="experience_doc" accept=".doc,.docx,.pdf" class="form-control">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Upload ID Proof</label>
            <input required type="file" name="id_proof" accept="image/png, image/jpeg, .pdf, .doc, .docx" class="form-control">    
            </div>
            <div class="col-md-6">
                <label class="form-label">Upload Address Proof</label>
            <input required type="file" name="address_proof" accept="image/png, image/jpeg, .pdf, .doc, .docx" class="form-control">
            </div>
            
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Upload Educational Documents (ZIP)</label>
            <input required type="file" name="education_docs" accept=".zip, .7z" class="form-control">    
            </div>
            <div class="col-md-6">
                <label class="form-label">Police Clearance Certificate (PCC)</label>
            <input required type="file" name="pcc" accept="image/png, image/jpeg, .pdf, .doc, .docx" class="form-control">
            </div>
            
        </div>
        
        <button type="submit" class="btn btn-primary">Submit Form</button>
    </form>
</div>

<script>
    // Reset the form if the page was just submitted
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    // Optional: Reset form using JS
    document.addEventListener("DOMContentLoaded", function() {
        if (window.location.search.includes("submitted=1")) {
            document.querySelector("form").reset();
        }
    });
</script>
</body>
</html>
