<?php
// ---------------- CONFIG ---------------- //
$db_host = "localhost";
$db_user = "startupd_order_flower";
$db_pass = "qW2AWHY98q47xCab6YQP";
$db_name = "startupd_order_flower";

$order_no = isset($_GET['order_no']) ? $_GET['order_no'] : '';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ดึงประวัติจาก flower_orders_history ตาม order_no
$stmt = $conn->prepare("SELECT * FROM flower_orders_history WHERE order_no = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $order_no);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ประวัติการแก้ไขออเดอร์</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Noto Sans Thai', sans-serif;
      background-color: #f8f9fa;
    }
    .container-fluid {
      margin-top: 30px;
    }
    h2 {
      color: #0d6efd;
      font-weight: bold;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container-fluid">
  <div class="card p-4">
    <div class="text-center mb-4">
      <h2>📜 ประวัติการแก้ไขออเดอร์</h2>
      <p class="text-muted">Order No: <strong><?= htmlspecialchars($order_no) ?></strong></p>
    </div>

    <div class="table-responsive">
      <table id="historyTable" class="table table-striped table-bordered align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>ID</th>
            <th>ประเภทการแก้ไข</th>
            <th>หมายเหตุ</th>
            <th>วันส่งเดิม</th>
            <th>วันส่งใหม่</th>
            <th>เหตุผลการยกเลิก</th>
            <th>ผู้ดำเนินการ</th>
            <th>วันที่บันทึก</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td>
                  <?php if ($row['action_type'] === 'reschedule'): ?>
                    <span class="badge bg-warning text-dark">เลื่อนนัดส่ง</span>
                  <?php elseif ($row['action_type'] === 'cancel'): ?>
                    <span class="badge bg-danger">ยกเลิก</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">ไม่ทราบ</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['action_note'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['old_delivery_date'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['new_delivery_date'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['cancel_reason'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['staff_email'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center text-muted">ไม่มีประวัติการแก้ไข</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
    $('#historyTable').DataTable({
      "order": [[0, "desc"]],
      "language": {
        "search": "ค้นหา:",
        "lengthMenu": "แสดง _MENU_ แถว",
        "info": "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
        "paginate": {
          "first": "แรก",
          "last": "สุดท้าย",
          "next": "ถัดไป",
          "previous": "ก่อนหน้า"
        }
      }
    });
  });
</script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
