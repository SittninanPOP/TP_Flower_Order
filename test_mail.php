<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-6.10.0/src/Exception.php';
require __DIR__ . '/PHPMailer-6.10.0/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-6.10.0/src/SMTP.php';

$mail = new PHPMailer(true);

// SMTP Config
$smtp_host = "smtp.office365.com";
$smtp_port = 587;
$smtp_username = "Sitthinan.sri@thonburi.com";
$smtp_password = "Thonburi*";  // ถ้าใช้ MFA ต้องสร้าง App Password
$smtp_from = "Sitthinan.sri@thonburi.com";
$smtp_from_name = "Benz Thonburi System";

// Recipient (ใส่อีเมลที่ต้องการทดสอบ)
$test_email = "Sitthinan.sri@thonburi.com";

try {
    $mail->isSMTP();
    $mail->Host       = $smtp_host;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_username;
    $mail->Password   = $smtp_password;
    $mail->SMTPSecure = 'tls';
    $mail->Port       = $smtp_port;
    $mail->CharSet    = "UTF-8";

    $mail->setFrom($smtp_from, $smtp_from_name);
    $mail->addAddress($test_email);

    $mail->isHTML(true);
    $mail->Subject = "📌 Test Email from Benz Thonburi System";
    $mail->Body    = "<h3>สวัสดีครับ</h3><p>นี่คืออีเมลทดสอบการส่งจาก <b>PHPMailer + Microsoft 365 SMTP</b></p>";

    $mail->send();
    echo "✅ Email ส่งสำเร็จไปที่ $test_email";
} catch (Exception $e) {
    echo "❌ ส่ง Email ไม่สำเร็จ. Error: {$mail->ErrorInfo}";
}
