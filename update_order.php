<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set("Asia/Bangkok");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . "/PHPMailer-6.10.0/src/PHPMailer.php";
require __DIR__ . "/PHPMailer-6.10.0/src/SMTP.php";
require __DIR__ . "/PHPMailer-6.10.0/src/Exception.php";

// ========================
// Config (จาก process.php)
// ========================
$db_host = "localhost"; 
$db_user = "startupd_order_flower";  
$db_pass = "qW2AWHY98q47xCab6YQP";             
$db_name = "startupd_order_flower";  

$line_token = "HFnQl3BuZwBXBThP9Pem6Wt8mOpoXnqbpH0lTOS0Yu2lrnpxANMYfF7M+LaivFsw6KFWnYj2oP6a7saPWTbXAZ17rnXfbge3eg1xCkzMxTkL6UegAbHJ1dmCRfV1KDGmhUZSkpPfFZ8sPIUNygbHfgdB04t89/1O/w1cDnyilFU=";  
$line_to    = "U54f3f4a25d0f02b0757b5c1f3de57fcd";         

$smtp_host = "smtp.office365.com";
$smtp_port = 587;
$smtp_username = "Sitthinan.sri@thonburi.com";  
$smtp_password = "ppchlyfmdghpjxpd";            
$smtp_from_name = "Benz Thonburi System";
$admin_email = "sitthinan.sri@thonburi.com";
$flower_shop_email = "sitthinanpop@hotmail.com";

$log_file = __DIR__ . "/update_debug.log";

// ========================
// Database connect
// ========================
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    file_put_contents($log_file, date("Y-m-d H:i:s") . " DB ERROR: " . $conn->connect_error . "\n", FILE_APPEND);
    die("DB Error: " . $conn->connect_error);
}

// ========================
// ฟังก์ชันส่ง LINE (จาก process.php)
// ========================
function sendLineNotify($line_token, $line_to, $message, $log_file) {
    $url = "https://api.line.me/v2/bot/message/push";
    $headers = [
        "Content-Type: application/json",
        "Authorization: Bearer " . $line_token
    ];
    $data = [
        "to" => $line_to,
        "messages" => [
            ["type" => "text", "text" => $message]
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    file_put_contents($log_file, date("Y-m-d H:i:s") . " LINE RESP: HTTP $httpcode $result\n", FILE_APPEND);
}

// ========================
// ฟังก์ชันส่ง Email
// ========================
function sendEmail($smtp_host, $smtp_port, $smtp_username, $smtp_password, $smtp_from_name, $toEmails, $subject, $body, $log_file) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $smtp_host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp_username;
        $mail->Password   = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $smtp_port;
        $mail->CharSet    = "UTF-8";

        $mail->setFrom($smtp_username, $smtp_from_name);
        foreach ($toEmails as $email) {
            $mail->addAddress($email);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = nl2br($body);

        if ($mail->send()) {
            file_put_contents($log_file, date("Y-m-d H:i:s") . " EMAIL OK\n", FILE_APPEND);
        } else {
            file_put_contents($log_file, date("Y-m-d H:i:s") . " EMAIL FAIL: " . $mail->ErrorInfo . "\n", FILE_APPEND);
        }
    } catch (Exception $e) {
        file_put_contents($log_file, date("Y-m-d H:i:s") . " EMAIL EXCEPTION: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}

// ========================
// Logic update order
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $action   = $_POST['action'];

    $res = $conn->query("SELECT * FROM flower_orders WHERE id=$order_id");
    $order = $res->fetch_assoc();

    if ($order) {
        $today = new DateTime();
        $delivery = new DateTime($order['delivery_date']);
        $diff = $today->diff($delivery)->days;

        if ($delivery > $today && $diff >= 1) {
            if ($action === 'reschedule') {
                $new_date = $_POST['new_date'];
                $note = $_POST['note'];
                $action_type = "เลื่อนนัดส่ง";
                $action_note = "กำหนดส่งใหม่: $new_date | หมายเหตุ: $note";
                $reschedule_date = $new_date;
                $cancel_reason = null;
            } else {
                $reason = $_POST['cancel_reason'];
                $action_type = "ยกเลิก";
                $action_note = "เหตุผล: $reason";
                $reschedule_date = null;
                $cancel_reason = $reason;
            }

            // insert ลง flower_orders_update
            $stmt = $conn->prepare("INSERT INTO flower_orders_update 
              (order_no, branch, delivery_place, booking_code, customer_name, customer_phone, order_date, delivery_date, delivery_time, work_detail, staff_email, created_at, status, action_type, action_note, reschedule_date, cancel_reason) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssssssssss",
              $order['order_no'], $order['branch'], $order['delivery_place'], $order['booking_code'], $order['customer_name'], $order['customer_phone'],
              $order['order_date'], $order['delivery_date'], $order['delivery_time'], $order['work_detail'], $order['staff_email'],
              $order['created_at'], $order['status'], $action_type, $action_note, $reschedule_date, $cancel_reason
            );
            if ($stmt->execute()) {
                file_put_contents($log_file, date("Y-m-d H:i:s") . " INSERT OK: " . $order['order_no'] . "\n", FILE_APPEND);
            } else {
                file_put_contents($log_file, date("Y-m-d H:i:s") . " INSERT FAIL: " . $stmt->error . "\n", FILE_APPEND);
            }

            // ลบจากตารางหลัก
            if ($conn->query("DELETE FROM flower_orders WHERE id=$order_id")) {
                file_put_contents($log_file, date("Y-m-d H:i:s") . " DELETE OK: " . $order_id . "\n", FILE_APPEND);
            } else {
                file_put_contents($log_file, date("Y-m-d H:i:s") . " DELETE FAIL: " . $conn->error . "\n", FILE_APPEND);
            }

            // ข้อความแจ้งเตือน
            if ($action === 'reschedule') {
                $msg = "📢 อัพเดตออเดอร์\nOrder No: {$order['order_no']}\nลูกค้า: {$order['customer_name']}\nเลื่อนวันส่งใหม่: {$new_date}\nหมายเหตุ: {$note}";
            } else {
                $msg = "📢 อัพเดตออเดอร์\nOrder No: {$order['order_no']}\nลูกค้า: {$order['customer_name']}\nยกเลิกออเดอร์\nเหตุผล: {$reason}";
            }

            // ส่ง LINE (ใช้โค้ดจาก process.php)
            sendLineNotify($line_token, $line_to, $msg, $log_file);

            // ส่ง Email
            sendEmail(
                $smtp_host, $smtp_port, $smtp_username, $smtp_password, $smtp_from_name,
                [$admin_email, $flower_shop_email],
                "อัพเดตออเดอร์ - {$action_type}",
                $msg,
                $log_file
            );

            header("Location: update_order.php?success=1");
            exit;
        } else {
            echo "<script>alert('❌ ต้องเลื่อน/ยกเลิกอย่างน้อย 1 วันก่อนวันส่ง');window.location='report.php';</script>";
            exit;
        }
    } else {
        file_put_contents($log_file, date("Y-m-d H:i:s") . " ORDER NOT FOUND: " . $order_id . "\n", FILE_APPEND);
    }
}

// ========================
// Query แสดงข้อมูล
// ========================
$result = $conn->query("SELECT * FROM flower_orders_update ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>Update Order</title>
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap + DataTable -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <style>
    body { font-family: 'Noto Sans Thai', sans-serif; background-color: #f5f6fa; }
    .container-fluid { max-width: 95%; margin-top: 20px; }
    table.dataTable thead th { background-color: #002d62; color: white; text-align: center; }
    table.dataTable td { vertical-align: middle; }
    .badge { font-size: 0.9rem; padding: 6px 12px; }
    table.dataTable,
    table.dataTable th,
    table.dataTable td,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
      font-family: 'Noto Sans Thai', sans-serif !important;
    }
  </style>
  
</head>
<head>
 <style>
    .navbar {
        min-height: 40px !important;
        padding-top: 0px !important;
        padding-bottom: 15px !important;
    }
  </style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container-fluid">
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="text-center mb-4">
        <h2 class="fw-bold" style="color:#0d6efd; font-family: 'Noto Sans Thai', sans-serif;">
          ♻️ ออเดอร์ที่เลื่อน/ยกเลิก
        </h2>
      </div>
      <div class="table-responsive">
        <table id="updateOrdersTable" class="table table-striped table-bordered align-middle">
          <thead>
            <tr>
              <th>Order No</th>
              <th>สาขา</th>
              <th>สถานที่ส่ง</th>
              <th>Booking</th>
              <th>ชื่อลูกค้า</th>
              <th>เบอร์โทร</th>
              <th>วันที่สั่ง</th>
              <th>วันส่งเดิม</th>
              <th>เวลา</th>
              <th>พนักงาน</th>
              <th>สถานะเดิม</th>
              <th>ประเภทการแก้ไข</th>
              <th>รายละเอียดการอัพเดต</th>
              <th>วันเลื่อนใหม่</th>
              <th>เหตุผลยกเลิก</th>
              <th>วันที่บันทึก</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['order_no']); ?></td>
                <td><?= htmlspecialchars($row['branch']); ?></td>
                <td><?= htmlspecialchars($row['delivery_place']); ?></td>
                <td><?= htmlspecialchars($row['booking_code']); ?></td>
                <td><?= htmlspecialchars($row['customer_name']); ?></td>
                <td><?= htmlspecialchars($row['customer_phone']); ?></td>
                <td><?= htmlspecialchars($row['order_date']); ?></td>
                <td><?= htmlspecialchars($row['delivery_date']); ?></td>
                <td><?= htmlspecialchars($row['delivery_time']); ?></td>
                <td><?= htmlspecialchars($row['staff_email']); ?></td>
                <td class="text-center">
<?php if (!empty($row['delivery_confirmed']) && $row['delivery_confirmed'] == 1): ?>
  <span class="badge bg-success">✅ ส่งสำเร็จ</span>
<?php elseif ($row['status'] == 'รอดำเนินการ'): ?>
  <span class="badge bg-secondary">รอดำเนินการ</span>
<?php elseif ($row['status'] == 'เลื่อนนัดส่ง'): ?>
  <span class="badge bg-warning text-dark">เลื่อนนัดส่ง</span>
<?php elseif ($row['status'] == 'ยกเลิก'): ?>
  <span class="badge bg-danger">ยกเลิก</span>
<?php else: ?>
  <span class="badge bg-info">-</span>
<?php endif; ?>
</td>

                <td><?= htmlspecialchars($row['action_type']); ?></td>
                <td><?= htmlspecialchars($row['action_note']); ?></td>
                <td><?= htmlspecialchars($row['reschedule_date']); ?></td>
                <td><?= htmlspecialchars($row['cancel_reason']); ?></td>
                <td><?= htmlspecialchars($row['created_at']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function () {
    $('#updateOrdersTable').DataTable({
      scrollX: true,
      order: [[0, 'desc']]
    });
  });
</script>

</body>
</html>
