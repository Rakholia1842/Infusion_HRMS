<?php
require_once "../init.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$hr_name = $_SESSION['user_uid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = $_POST['employee_id'] ?? null;
    
    if (!$employeeId) {
        header("Location: public/dashboard?tab=approved&limit=5&fail=1");
        die("Invalid Employee ID");
    }

    // Fetch employee details
    $stmt = $pdo->prepare("SELECT es.name, es.email, oi.offer_letter_path FROM employee_submissions es 
    join offer_inputs oi ON es.uid = oi.uid
    WHERE es.uid = ?");
    $stmt->execute([$employeeId]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee || empty($employee['offer_letter_path']) || !file_exists($employee['offer_letter_path'])) {
        
        header("Location: public/dashboard?tab=approved&limit=5&fail=2");
        die("Employee or Offer Letter not found.");
    }

    $pdfFilePath = $employee['offer_letter_path'];
    $fileName = basename($pdfFilePath);

    // Send email with existing PDF
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'connect@unityinfusion.com';
        $mail->Password = '1254@Asdxz';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Use SMTPS for port 465
        $mail->Port = 465;

        $mail->setFrom('connect@unityinfusion.com', 'HR Department');
        $mail->addAddress($employee['email'], $employee['name']);

        $mail->isHTML(true);
        $mail->Subject = 'Offer Letter';
        $mail->Body = "Dear {$employee['name']},<br><br>Please find attached your offer letter.<br><br>Regards,<br>HR Department";
        $mail->addAttachment($pdfFilePath, $fileName);

        $mail->send();

        // Update status in DB (optional)
        $update = $pdo->prepare("UPDATE offer_inputs SET email_status = 'sent', hr_email_name = ? WHERE uid = ?");
        $update->execute([$hr_name, $employeeId] );

        echo "✅ Offer letter sent successfully to {$employee['email']}";
        header("Location: ../public/dashboard?tab=approved&limit=5&success=1");
        exit;
    } catch (Exception $e) {
        header("Location: ../public/dashboard??tab=approved&limit=5&fail=3");
        echo "❌ Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Invalid request.";
    header("Location: ../public/");
    exit;
}
?>
