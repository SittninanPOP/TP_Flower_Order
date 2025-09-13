<?php
// Database connection
$db_host = "localhost";
$db_user = "startupd_order_flower";
$db_pass = "qW2AWHY98q47xCab6YQP";
$db_name = "startupd_order_flower";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM flower_orders ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายงานการสั่งดอกไม้</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Noto Sans Thai', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      min-height: 70px;
    }
    h2 {
      font-weight: bold;
      color: #0d6efd;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container-fluid mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="text-center mb-4">📊 รายงานการสั่งดอกไม้</h2>
      <div class="table-responsive">
        <table id="reportTable" class="table table-striped table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>Order No</th>
              <th>ID</th>
              <th>สาขาที่สั่งซื้อ</th>
              <th>สถานที่จัดส่ง</th>
              <th>ใบจอง (Booking)</th>
              <th>ชื่อลูกค้า</th>
              <th>เบอร์โทร</th>
              <th>วันที่สั่ง</th>
              <th>วันที่จัดส่ง</th>
              <th>รอบจัดส่ง</th>
              <th>อีเมลพนักงานขาย</th>
              <th>วันที่บันทึก</th>
              <th>สถานะ</th>
              <th>จัดการ</th>
              <th>การทำงาน</th>
              <th>ดูประวัติ</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['order_no']) ?></td>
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
                  <td class="text-center">
                    <div class="d-flex justify-content-center gap-2">
                      <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                              data-bs-target="#rescheduleModal"
                              data-id="<?= $row['id'] ?>">เลื่อนนัดส่ง</button>
                      <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                              data-bs-target="#cancelModal"
                              data-id="<?= $row['id'] ?>">ยกเลิก</button>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-info">🚧 การทำงาน</span>
                  </td>
                  <td class="text-center">
                    <div class="d-flex justify-content-center">
                      <a href="history.php?order_no=<?= urlencode($row['order_no']); ?>"
                         class="btn btn-info btn-sm">
                         📜 ดูประวัติ
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#reportTable').DataTable({
        "order": [[ 1, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/th.json"
        }
    });
});
</script>
</body>
</html>
