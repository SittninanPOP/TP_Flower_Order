<?php
// DB CONFIG
$db_host = "localhost";
$db_user = "startupd_order_flower";
$db_pass = "qW2AWHY98q47xCab6YQP";
$db_name = "startupd_order_flower";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) { die("❌ Database Connect Failed: " . $conn->connect_error); }

// Summary Data
$today = date('Y-m-d');
$month = date('Y-m');
$total_all   = $conn->query("SELECT COUNT(*) AS c FROM flower_orders")->fetch_assoc()['c'];
$total_today = $conn->query("SELECT COUNT(*) AS c FROM flower_orders WHERE DATE(order_date) = '$today'")->fetch_assoc()['c'];
$total_month = $conn->query("SELECT COUNT(*) AS c FROM flower_orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'")->fetch_assoc()['c'];

$sql = "SELECT * FROM flower_orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายงานออเดอร์ - Benz Thonburi</title>

  <!-- Bootstrap + DataTables -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css" rel="stylesheet">

  <!-- ฟอนต์ -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body, h1, h2, h3, h4, h5, h6, th, td, .navbar, .card {
      font-family: 'Noto Sans Thai', sans-serif !important;
    }
    body { background: #f4f6fa; }
    .summary-card {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    table.dataTable thead th {
      background-color: #1a365d;
      color: #fff;
      text-align: center;
      font-weight: 600;
      font-size: 14px;
      padding: 12px 8px;
      vertical-align: middle;
    }
    table.dataTable tbody td {
      font-size: 14px;
      vertical-align: middle;
    }
    .table-container {
      max-height: 600px;
      overflow-y: auto;
      overflow-x: auto;
    }
    .btn {
      border-radius: 8px !important;
      font-size: 14px !important;
    }
  </style>
</head>
<body>

<!-- ✅ Top Main Menu -->
<?php include 'navbar.php'; ?>

<div class="container-fluid my-4" style="max-width:95%;">
  <h2 class="mb-4 text-center text-primary">📊 รายงานการสั่งดอกไม้</h2>

  <!-- Summary -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card summary-card text-center p-3">
        <h5>รวมทั้งหมด</h5>
        <h3 class="text-primary"><?= $total_all ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card summary-card text-center p-3">
        <h5>ออเดอร์วันนี้</h5>
        <h3 class="text-success"><?= $total_today ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card summary-card text-center p-3">
        <h5>ออเดอร์เดือนนี้</h5>
        <h3 class="text-warning"><?= $total_month ?></h3>
      </div>
    </div>
  </div>

  <!-- DataTable -->
  <div class="card p-3 table-container">
    <table id="reportTable" class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>Order No</th>
          <th>ID</th>
          <th>สาขาที่สั่งซื้อ</th>
          <th>สถานที่จัดส่ง</th>
          <th>ใบจอง (Booking)</th>
          <th>ชื่อพนักงานขาย</th>
          <th>เบอร์โทร</th>
          <th>วันที่สั่ง</th>
          <th>วันที่จัดส่ง</th>
          <th>รอบจัดส่ง</th>
          <th>อีเมลพนักงานขาย</th>
          <th>วันที่บันทึก</th>
          <th>สถานะ</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['order_no']); ?></td>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['branch']) ?></td>
              <td><?= htmlspecialchars($row['delivery_place']) ?></td>
              <td><?= htmlspecialchars($row['booking_code']) ?></td>
              <td><?= htmlspecialchars($row['customer_name']) ?></td>
              <td><?= htmlspecialchars($row['customer_phone']) ?></td>
              <td><?= htmlspecialchars($row['order_date']) ?></td>
              <td><?= htmlspecialchars($row['delivery_date']) ?></td>
              <td><?= htmlspecialchars($row['delivery_time']) ?></td>
              <td><?= htmlspecialchars($row['staff_email']) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
              <td class="text-center">
<?php
$status = htmlspecialchars($row['status']);

// ถ้ามีการยืนยันส่งแล้ว (delivery_confirmed == 1) ให้ override สถานะ
if (!empty($row['delivery_confirmed']) && $row['delivery_confirmed'] == 1) {
    echo '<span class="badge bg-success">✅ ส่งสำเร็จ</span>';
} elseif ($status === 'รอดำเนินการ') {
    echo '<span class="badge bg-primary">รอดำเนินการ</span>';
} elseif ($status === 'เลื่อนนัดส่ง') {
    echo '<span class="badge bg-warning text-dark">เลื่อนนัดส่ง</span>';
} elseif ($status === 'ยกเลิก') {
    echo '<span class="badge bg-danger">ยกเลิก</span>';
} else {
    echo '<span class="badge bg-secondary">-</span>';
}
?>
</td>
              <!-- PATCH START: ปุ่มในคอลัมน์ "จัดการ" -->
<td class="text-center">
  <!-- ปุ่มเลื่อนนัดส่ง -->
  <div class="d-flex justify-content-center gap-3">
    <button 
      class="btn btn-warning btn-sm btn-manage" 
      data-bs-toggle="modal" 
      data-bs-target="#rescheduleModal" 
      data-id="<?= $row['id']; ?>">
      เลื่อนนัดส่ง
    </button>

    <button 
      class="btn btn-danger btn-sm btn-manage" 
      data-bs-toggle="modal" 
      data-bs-target="#cancelModal" 
      data-id="<?= $row['id']; ?>">
      ยกเลิก
    </button>
  </div>
</td>
<!-- PATCH END -->

            </tr>
          <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="13" class="text-center">ไม่มีข้อมูล</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: เลื่อนนัดส่ง -->
<div class="modal fade" id="rescheduleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="update_order.php">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">เลื่อนนัดส่ง</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="text-danger fw-bold">หมายเหตุ: ต้องนัดเลื่อนล่วงหน้าอย่างน้อย 1 วันก่อนวันส่ง</p>
          <input type="hidden" name="action" value="reschedule">
          <input type="hidden" name="order_id" id="reschedule_order_id">
          <div class="mb-3">
            <label class="form-label">วันที่ใหม่</label>
            <input type="date" class="form-control" name="new_date" required>
          </div>
          <div class="mb-3">
            <label class="form-label">หมายเหตุ</label>
            <textarea class="form-control" name="note"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning">ยืนยันการเลื่อน</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: ยกเลิก -->
<div class="modal fade" id="cancelModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="update_order.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">ยกเลิกการจัดส่ง</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="text-danger fw-bold">หมายเหตุ: ต้องยกเลิกก่อนวันส่งล่วงหน้าอย่างน้อย 1 วัน</p>
          <input type="hidden" name="action" value="cancel">
          <input type="hidden" name="order_id" id="cancel_order_id">
          <div class="mb-3">
            <label class="form-label">เหตุผลการยกเลิก</label>
            <textarea class="form-control" name="cancel_reason" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">ยืนยันการยกเลิก</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>

<script>
$(document).ready(function () {
  $('#reportTable').DataTable({
    fixedHeader: true,
    scrollX: true,
    language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/th.json" }
  });
});

// ✅ จับ order_id ส่งเข้า modal
document.addEventListener("DOMContentLoaded", function(){
  var rescheduleModal = document.getElementById('rescheduleModal');
  rescheduleModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var orderId = button.getAttribute('data-id');
    document.getElementById('reschedule_order_id').value = orderId;
  });

  var cancelModal = document.getElementById('cancelModal');
  cancelModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var orderId = button.getAttribute('data-id');
    document.getElementById('cancel_order_id').value = orderId;
  });
});
</script>
</body>
</html>
<?php $conn->close(); ?>
