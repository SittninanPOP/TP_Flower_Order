<?php
require __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

// Database config
$db_host = "localhost";
$db_user = "startupd_order_flower";
$db_pass = "qW2AWHY98q47xCab6YQP";
$db_name = "startupd_order_flower";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// Query
$sql = "SELECT order_no, branch, delivery_place, booking_code, customer_name, customer_phone, order_date, delivery_date, delivery_time, staff_email 
        FROM flower_orders ORDER BY id DESC";
$result = $conn->query($sql);

// HTML
$html = '
<h2 style="text-align:center; font-family:dejavusans;">📦 รายงานการสั่งดอกไม้</h2>
<table border="1" cellspacing="0" cellpadding="6" width="100%" style="border-collapse:collapse; font-family:dejavusans;">
<thead>
<tr style="background-color:#0d6efd; color:#fff; text-align:center;">
  <th>Order No</th>
  <th>Branch</th>
  <th>Delivery Place</th>
  <th>Booking Code</th>
  <th>Customer Name</th>
  <th>Customer Phone</th>
  <th>Order Date</th>
  <th>Delivery Date</th>
  <th>Delivery Time</th>
  <th>Staff Email</th>
</tr>
</thead>
<tbody>
';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td style="text-align:center;">' . htmlspecialchars($row['order_no']) . '</td>
        <td>' . htmlspecialchars($row['branch']) . '</td>
        <td>' . htmlspecialchars($row['delivery_place']) . '</td>
        <td>' . htmlspecialchars($row['booking_code']) . '</td>
        <td>' . htmlspecialchars($row['customer_name']) . '</td>
        <td>' . htmlspecialchars($row['customer_phone']) . '</td>
        <td style="text-align:center;">' . htmlspecialchars($row['order_date']) . '</td>
        <td style="text-align:center;">' . htmlspecialchars($row['delivery_date']) . '</td>
        <td style="text-align:center;">' . htmlspecialchars($row['delivery_time']) . '</td>
        <td>' . htmlspecialchars($row['staff_email']) . '</td>
    </tr>';
}

$html .= '</tbody></table>';

// Create PDF
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L', // A4 แนวนอน
    'default_font' => 'dejavusans' // รองรับภาษาไทย
]);

$mpdf->SetTitle("Flower Orders Report");
$mpdf->WriteHTML($html);

// Output
$mpdf->Output("flower_orders.pdf", "D");
exit;
