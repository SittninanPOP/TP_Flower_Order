<?php
// ---------------- CONFIG ---------------- //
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

// ---------------- LOG FUNCTION ---------------- //
function writeLog($msg) {
    $logFile = __DIR__ . "/confirm_log.txt";
    $time = date("Y-m-d H:i:s");
    file_put_contents($logFile, "[$time] $msg\n", FILE_APPEND);
}

// ---------------- MAIN ---------------- //
$order_no = $_GET['order_no'] ?? '';
if (empty($order_no)) {
    writeLog("❌ ไม่มี order_no");
    die("❌ ไม่พบเลข Order");
}

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    writeLog("❌ DB Error: " . $conn->connect_error);
    die("DB Connection Failed");
}

// Update confirm
$stmt = $conn->prepare("UPDATE flower_orders 
                        SET delivery_confirmed = 1, 
                            delivery_confirmed_at = NOW(), 
                            delivery_confirmed_by = 'Flower Shop' 
                        WHERE order_no = ?");
$stmt->bind_param("s", $order_no);
if ($stmt->execute()) {
    writeLog("✅ อัปเดต DB สำเร็จ: $order_no");
} else {
    writeLog("❌ DB Update Failed: " . $stmt->error);
}
$stmt->close();

// ดึงข้อมูล order
$res = $conn->prepare("SELECT * FROM flower_orders WHERE order_no = ?");
$res->bind_param("s", $order_no);
$res->execute();
$order = $res->get_result()->fetch_assoc();
$res->close();
$conn->close();

if (!$order) {
    writeLog("❌ ไม่พบข้อมูล order_no $order_no");
    die("ไม่พบข้อมูล Order");
}

// ---------------- SEND LINE ---------------- //
$line_message = "✅ ยืนยันการส่งแล้ว\n"
              . "Order No: {$order['order_no']}\n"
              . "ลูกค้า: {$order['customer_name']}\n"
              . "วันที่ส่ง: {$order['delivery_date']} {$order['delivery_time']}";

$ch = curl_init("https://api.line.me/v2/bot/message/push");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer {$line_token}"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "to" => $line_to,
    "messages" => [[
        "type" => "text",
        "text" => $line_message
    ]]
]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
writeLog("📲 LINE RESP ($httpCode): " . $response);
ob_clean(); 

// ---------------- SEND EMAIL ---------------- //
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-6.10.0/src/Exception.php';
require __DIR__ . '/PHPMailer-6.10.0/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-6.10.0/src/SMTP.php';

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

    $mail->setFrom($smtp_username, $smtp_from_name);
    $mail->addAddress($flower_shop_email);
    $mail->addAddress($admin_email);

    $mail->isHTML(true);
    $mail->Subject = "✅ Order Confirmed - {$order['order_no']}";
    $mail->Body    = nl2br($line_message);

    $mail->send();
    writeLog("📧 Email ส่งสำเร็จ");
} catch (Exception $e) {
    writeLog("❌ Email Error: " . $mail->ErrorInfo);
}

// ---------------- UI ---------------- //
// ---------------- UI ---------------- //
echo "
<!DOCTYPE html>
<html lang='th'>
<head>
  <meta charset='UTF-8'>
  <title>ยืนยันการส่งเรียบร้อย</title>
  <link href='https://fonts.googleapis.com/css2?family=Noto+Sans+Thai&display=swap' rel='stylesheet'>
  <style>
    body {
      font-family: 'Noto Sans Thai', sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      padding: 40px;
      text-align: center;
      width: 480px;
    }
    .card h2 {
      color: #198754;
      margin-bottom: 20px;
      font-size: 22px;
    }
    .btn {
      display: inline-block;
      padding: 12px 24px;
      background: #0d6efd;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-size: 16px;
      transition: background 0.2s;
    }
    .btn:hover {
      background: #0b5ed7;
    }
  </style>
</head>
<body>
  <div class='card'>
    <h2>✅ Order {$order_no} ถูกยืนยันการส่งเรียบร้อยแล้ว</h2>
    <a href='report.php' class='btn'>🔙 กลับไปที่รายงานการสั่งดอกไม้</a>
  </div>
</body>
</html>
";

?>
