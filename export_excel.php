<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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

// สร้าง Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Flower Orders");

// หัวตาราง
$headers = [
    "Order No", "Branch", "Delivery Place", "Booking Code",
    "Customer Name", "Customer Phone", "Order Date",
    "Delivery Date", "Delivery Time", "Staff Email"
];
$col = 1;
foreach ($headers as $header) {
    $sheet->setCellValueByColumnAndRow($col, 1, $header);
    $col++;
}

// เติมข้อมูล
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $col = 1;
    foreach ($headers as $key) {
        // Map key ให้ตรงกับ DB
        $db_key = strtolower(str_replace(" ", "_", $key));
        $sheet->setCellValueByColumnAndRow($col, $rowNum, $row[$db_key] ?? "");
        $col++;
    }
    $rowNum++;
}

// Style หัวตาราง
$sheet->getStyle('A1:J1')->applyFromArray([
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'color' => ['rgb' => '0d6efd'] // น้ำเงิน Benz
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000']
        ]
    ]
]);

// Auto width
foreach (range('A', 'J') as $colID) {
    $sheet->getColumnDimension($colID)->setAutoSize(true);
}

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="flower_orders.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
