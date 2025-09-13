<?php
// ------------------ CONFIG ------------------ //
$db_host = "localhost"; 
$db_user = "startupd_order_flower";  // ใส่ user DB ของจริง
$db_pass = "qW2AWHY98q47xCab6YQP";             // ใส่ password DB ของจริง
$db_name = "startupd_order_flower";  // ชื่อ DB ที่ถูกต้อง (มี d)

// ------------------ CONNECT ------------------ //
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Debug: เช็คการเชื่อมต่อ
if ($conn->connect_error) {
    die("<h3 style='color:red'>❌ Database Connect Failed:</h3> " . $conn->connect_error);
} else {
    echo "<h3 style='color:green'>✅ Database Connect Success</h3>";
}

// ------------------ TEST INSERT ------------------ //
$sql = "INSERT INTO flower_orders 
        (branch, delivery_place, customer_name, customer_phone, order_date, delivery_date, delivery_time, work_detail, staff_email) 
        VALUES 
        ('สาขาทดสอบ', 'สำนักงานใหญ่', 'POP IT', '0812345678', '2025-09-04', '2025-09-05', '08:00', 'ทดสอบระบบ', 'test@thonburi.com')";

if ($conn->query($sql) === TRUE) {
    echo "<h3 style='color:green'>✅ Insert Test Success</h3>";
    echo "Insert ID: " . $conn->insert_id;
} else {
    echo "<h3 style='color:red'>❌ Insert Failed</h3>";
    echo "Error: " . $conn->error;
}

$conn->close();
