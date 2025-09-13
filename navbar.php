<!-- navbar.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  .navbar {
    font-family: "Noto Sans Thai", sans-serif !important;
    background-color: #1a365d; /* Benz Blue */
    padding: 0.8rem 1rem;
  }
  .navbar-brand {
    font-weight: 600;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    color: #fff !important;
  }
  .navbar-brand img {
    height: 34px;
    margin-right: 10px;
  }
  .nav-link {
    font-weight: 500;
    color: #e2e8f0 !important;
    transition: color 0.2s ease;
  }
  .nav-link:hover {
    color: #90cdf4 !important; /* pastel blue hover */
  }
  .navbar-nav .nav-item {
    margin-left: 12px;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid" style="width:95%;">
    <a class="navbar-brand" href="#">
      <img src="images/logo.png" alt="Benz Thonburi Logo">
      Benz Thonburi Flower System
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="form.php">📑 แบบฟอร์มสั่งดอกไม้</a></li>
        <li class="nav-item"><a class="nav-link" href="report.php">📊 รายงานออเดอร์</a></li>
        <!-- PATCH START: เพิ่มเมนู Update Order -->
<li class="nav-item">
  <a class="nav-link" href="update_order.php">♻️ ออเดอร์ที่เลื่อน/ยกเลิก</a>
</li>
<!-- PATCH END -->
        <li class="nav-item"><a class="nav-link" href="export_excel.php">⬇ Export Excel</a></li>
        </ul>
    </div>
  </div>
</nav>
