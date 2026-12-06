<?php
require_once "../init.php";

hrms_require_department(['HR', 'Admin']);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$hr_name = $_SESSION['user_uid'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../public/dashboard");
    exit;
}

$employeeId = $_POST['employee_id'] ?? null;
if (!$employeeId) {
    header("Location: ../public/dashboard?tab=approved&limit=5&fail=1");
    exit;
}

// Fetch employee details
$stmt = $pdo->prepare("SELECT es.name, es.email, oi.offer_letter_path FROM employee_submissions es
    JOIN offer_inputs oi ON es.uid = oi.uid
    WHERE es.uid = ?");
$stmt->execute([$employeeId]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee || empty($employee['offer_letter_path']) || !file_exists($employee['offer_letter_path'])) {
    header("Location: ../public/dashboard?tab=approved&limit=5&fail=2");
    exit;
}

$pdfFilePath = $employee['offer_letter_path'];
$fileName = basename($pdfFilePath);

// Mail settings come from config/config.local.php ('mail'), never from code.
// transport 'log' writes the message to log_dir instead of sending it (local testing).
$mailCfg = $hrmsConfig['mail'] ?? [];

$mail = new PHPMailer(true);
try {
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($mailCfg['from'] ?? '', $mailCfg['from_name'] ?? 'HR Department');
    $mail->addAddress($employee['email'], $employee['name']);
    $mail->isHTML(true);
    $mail->Subject = 'Offer Letter';
    $mail->Body = 'Dear ' . htmlspecialchars($employee['name']) . ',<br><br>Please find attached your offer letter.<br><br>Regards,<br>HR Department';
    $mail->addAttachment($pdfFilePath, $fileName);

    if (($mailCfg['transport'] ?? 'smtp') === 'log') {
        $mail->preSend();
        $dir = rtrim($mailCfg['log_dir'] ?? (__DIR__ . '/../mail_log'), '/\\');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/' . date('Ymd_His') . '_' . hrms_safe_segment($employeeId) . '.eml', $mail->getSentMIMEMessage());
    } else {
        $mail->isSMTP();
        $mail->Host = $mailCfg['host'] ?? '';
        $mail->SMTPAuth = true;
        $mail->Username = $mailCfg['user'] ?? '';
        $mail->Password = $mailCfg['pass'] ?? '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SMTPS on port 465
        $mail->Port = (int) ($mailCfg['port'] ?? 465);
        $mail->send();
    }

    $update = $pdo->prepare("UPDATE offer_inputs SET email_status = 'sent', hr_email_name = ? WHERE uid = ?");
    $update->execute([$hr_name, $employeeId]);

    header("Location: ../public/dashboard?tab=approved&limit=5&success=1");
    exit;
} catch (Exception $e) {
    error_log('HRMS offer mail failed: ' . $mail->ErrorInfo);
    header("Location: ../public/dashboard?tab=approved&limit=5&fail=3");
    exit;
}
