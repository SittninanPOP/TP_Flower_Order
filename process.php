<?php
// ---------------- CONFIG ---------------- //

// Database Config
$db_host = "localhost"; 
$db_user = "startupd_order_flower";  
$db_pass = "qW2AWHY98q47xCab6YQP";             
$db_name = "startupd_order_flower";  

// LINE Messaging API Config
$line_token = "HFnQl3BuZwBXBThP9Pem6Wt8mOpoXnqbpH0lTOS0Yu2lrnpxANMYfF7M+LaivFsw6KFWnYj2oP6a7saPWTbXAZ17rnXfbge3eg1xCkzMxTkL6UegAbHJ1dmCRfV1KDGmhUZSkpPfFZ8sPIUNygbHfgdB04t89/1O/w1cDnyilFU=";  
$line_to    = "U54f3f4a25d0f02b0757b5c1f3de57fcd";         

// SMTP Config
$smtp_host = "smtp.office365.com";
$smtp_port = 587;
$smtp_username = "Sitthinan.sri@thonburi.com";  
$smtp_password = "ppchlyfmdghpjxpd";            
$smtp_from_name = "Benz Thonburi System";
$admin_email = "sitthinan.sri@thonburi.com";
$flower_shop_email = "sitthinanpop@hotmail.com";

// ---------------- GET FORM DATA ---------------- //
$branch        = $_POST['branch'] ?? '';
$branch_other  = $_POST['branch_other'] ?? '';
$delivery_place = $_POST['delivery_place'] ?? '';
$delivery_place_other = $_POST['delivery_place_other'] ?? '';
$booking_code  = $_POST['booking_code'] ?? '';   // ✅ ฟิลด์ใหม่
$customer_name = $_POST['customer_name'] ?? '';
$customer_phone = $_POST['customer_phone'] ?? '';
$order_date    = $_POST['order_date'] ?? '';
$delivery_date = $_POST['delivery_date'] ?? '';
$delivery_time = $_POST['delivery_time'] ?? '';
$staff_email   = $_POST['staff_email'] ?? '';

// Fix custom input
if ($branch === "อื่นๆ" && !empty($branch_other)) {
    $branch = $branch_other;
}
if ($delivery_place === "อื่นๆ" && !empty($delivery_place_other)) {
    $delivery_place = $delivery_place_other;
}

// ---------------- SAVE TO DATABASE ---------------- //
$db_success = false;
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if (!$conn->connect_error) {

    // Generate Order No
    $res = $conn->query("SELECT order_no FROM flower_orders ORDER BY id DESC LIMIT 1");
    if ($row = $res->fetch_assoc() and !empty($row['order_no'])) {
    $last_no = intval(substr($row['order_no'], -4)); // เอาเลขท้าย 4 หลัก
    $new_no = str_pad($last_no + 1, 4, "0", STR_PAD_LEFT);
    } else {
    $new_no = "0001";
    }
    $order_no = "FLOW-" . $new_no;


   //$stmt = $conn->prepare("INSERT INTO flower_orders 
   //(branch, delivery_place, booking_code, customer_name, customer_phone, order_date, delivery_date, delivery_time, staff_email) 
   //VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
   //$stmt->bind_param("sssssssss", $branch, $delivery_place, $booking_code, $customer_name, $customer_phone, $order_date, $delivery_date, $delivery_time, $staff_email);
   $stmt = $conn->prepare("INSERT INTO flower_orders 
(order_no, branch, delivery_place, booking_code, customer_name, customer_phone, order_date, delivery_date, delivery_time, staff_email) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssssss", 
    $order_no, $branch, $delivery_place, $booking_code, 
    $customer_name, $customer_phone, $order_date, $delivery_date, 
    $delivery_time, $staff_email
);

$db_success = $stmt->execute();
$stmt->close();

}
$conn->close();

// ---------------- SEND LINE ---------------- //
$line_success = false;
$line_message = "📦 Order No: $order_no\n"
              . "⭐ Order Flower\n"
              . "สาขาที่สั่งซื้อ: $branch\n"
              . "สถานที่ส่ง: $delivery_place\n"
              . "ใบจอง (Booking): $booking_code\n"
              . "ชื่อลูกค้า: $customer_name\n"
              . "เบอร์โทร: $customer_phone\n"
              . "วันที่สั่ง: $order_date\n"
              . "วันส่ง: $delivery_date $delivery_time\n"
              . "พนักงาน: $staff_email\n"
              . "\n👉 ยืนยันการส่ง: https://form.mythonburi.com/confirm.php?order_no=$order_no";



$messageData = [
    "to" => $line_to,
    "messages" => [[
        "type" => "text",
        "text" => $line_message
    ]]
];

$ch = curl_init("https://api.line.me/v2/bot/message/push");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $line_token
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($messageData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode == 200) {
    $line_success = true;
}

// ---------------- SEND EMAIL ---------------- //
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-6.10.0/src/Exception.php';
require __DIR__ . '/PHPMailer-6.10.0/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-6.10.0/src/SMTP.php';

$email_success = false;
$email_error = "";

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $smtp_host;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_username;
    $mail->Password   = $smtp_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $smtp_port;
    $mail->CharSet    = "UTF-8";
    $mail->SMTPDebug  = 0;

    $mail->setFrom($smtp_username, $smtp_from_name);

    $mail->addAddress($staff_email);
    $mail->addAddress($flower_shop_email);
    $mail->addAddress($admin_email);

    $mail->isHTML(true);
    $mail->Subject = "Order Flower - $order_no ($customer_name)";
    $mail->Body    = nl2br($line_message);

    $mail->send();
    $email_success = true;
} catch (Exception $e) {
    $email_success = false;
    $email_error = $mail->ErrorInfo;
}

// ---------------- RESULT POPUP ---------------- //
$all_success = $db_success && $line_success;
$status_color = $all_success ? "green" : "red";
$status_icon  = $all_success ? "✔" : "✖";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการส่งข้อมูล</title>
    <style>
        body { background: #999; font-family: "Noto Sans Thai", sans-serif; }
        .popup { background: #fff; width: 400px; margin: 100px auto; padding: 30px; border-radius: 12px; text-align: center; }
        .popup h2 { color: <?= $status_color ?>; }
        .popup .icon { font-size: 60px; color: <?= $status_color ?>; }
        .success { color: green; }
        .fail { color: red; }
    </style>
</head>
<body>
    <div class="popup">
        <div class="icon"><?= $status_icon ?></div>
        <h2>ผลการส่งข้อมูล</h2>
        <p>บันทึกฐานข้อมูล: <?= $db_success ? "<span class='success'>✔ สำเร็จ</span>" : "<span class='fail'>✖ ไม่สำเร็จ</span>" ?></p>
        <p>ส่ง LINE Messaging API: <?= $line_success ? "<span class='success'>✔ สำเร็จ</span>" : "<span class='fail'>✖ ไม่สำเร็จ</span>" ?></p>
        <p>ส่ง Email: <?= $email_success ? "<span class='success'>✔ สำเร็จ</span>" : "<span class='fail'>✖ ไม่สำเร็จ ($email_error)</span>" ?></p>
        <button onclick="window.location.href='form.php'">กลับไปฟอร์ม</button>
    </div>
</body>
</html>
