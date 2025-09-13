<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set("Asia/Bangkok");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-6.10.0/src/Exception.php';
require __DIR__ . '/PHPMailer-6.10.0/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-6.10.0/src/SMTP.php';

// ===== Database Config =====
$conn = new mysqli(
    "localhost",
    "startupd_order_flower",
    "qW2AWHY98q47xCab6YQP",
    "startupd_order_flower"
);
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

$action   = $_POST['action'] ?? '';
$order_id = intval($_POST['order_id'] ?? 0);

// ===== ดึงข้อมูล Order =====
$sql = "SELECT id, customer_name, delivery_date, delivery_time, staff_email 
        FROM flower_orders WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("❌ ไม่พบข้อมูล Order");
}

$order_id    = $order['id'];
$customer    = $order['customer_name'];
$delivery_d  = $order['delivery_date'];
$delivery_t  = $order['delivery_time'];
$today       = date("Y-m-d");

// ===== ฟังก์ชันตรวจสอบว่าต้องทำล่วงหน้าอย่างน้อย 1 วัน =====
function validate_one_day_rule($target_date, $today) {
    $d1 = new DateTime($today);
    $d2 = new DateTime($target_date);
    $diff = $d1->diff($d2)->days;
    return ($d2 > $d1 && $diff >= 1);
}

// ===== Action: Reschedule =====
if ($action === 'reschedule') {
    $new_date = $_POST['new_date'] ?? '';
    $note     = $_POST['note'] ?? '';

    if (!validate_one_day_rule($delivery_d, $today)) {
        die("<script>alert('❌ การเลื่อนนัดส่งต้องทำล่วงหน้าอย่างน้อย 1 วันก่อนวันส่งจริง'); window.location='report.php';</script>");
    }

    $sql = "UPDATE flower_orders 
            SET status='เลื่อนนัดส่ง', reschedule_date=?, reschedule_note=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $new_date, $note, $order_id);
    $stmt->execute();

    // ===== แจ้ง LINE =====
    $msg = "🔔 เลื่อนนัดส่ง\n"
         . "Order ID: $order_id\n"
         . "ลูกค้า: $customer\n"
         . "วันใหม่: $new_date\n"
         . "หมายเหตุ: $note";
    sendLineNotify($msg);

    // ===== แจ้ง Email =====
    $subject = "[Order $order_id] เลื่อนนัดส่ง";
    sendEmail($order['staff_email'], $subject, $msg);

// ===== Action: Cancel =====
} elseif ($action === 'cancel') {
    $reason = $_POST['cancel_reason'] ?? '';

    if (!validate_one_day_rule($delivery_d, $today)) {
        die("<script>alert('❌ การยกเลิกต้องทำล่วงหน้าอย่างน้อย 1 วันก่อนวันส่งจริง'); window.location='report.php';</script>");
    }

    $sql = "UPDATE flower_orders 
            SET status='ยกเลิก', cancel_reason=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $reason, $order_id);
    $stmt->execute();

    // ===== แจ้ง LINE =====
    $msg = "❌ ยกเลิกออเดอร์\n"
         . "Order ID: $order_id\n"
         . "ลูกค้า: $customer\n"
         . "เหตุผล: $reason";
    sendLineNotify($msg);

    // ===== แจ้ง Email =====
    $subject = "[Order $order_id] ยกเลิกออเดอร์";
    sendEmail($order['staff_email'], $subject, $msg);
}

// ===== Redirect =====
header("Location: report.php");
exit;

// ========== Function: LINE Notify ==========
function sendLineNotify($message) {
    $token = "YOUR_LINE_TOKEN"; // ✅ ใส่ LINE Token ของพี่
    $ch = curl_init("https://notify-api.line.me/api/notify");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['message' => $message]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer '.$token]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

// ========== Function: Email (M365 PHPMailer 6.x) ==========
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = "Sitthinan.sri@thonburi.com";   // ✅ อีเมลจริง
        $mail->Password = "ppchlyfmdghpjxpd";             // ✅ App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = "utf-8";

        $mail->setFrom("Sitthinan.sri@thonburi.com", "Flower Orders");
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
    }
}
?>
