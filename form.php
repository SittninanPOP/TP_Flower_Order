<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>Order Flower List | Benz Thonburi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- ฟอนต์ -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;700&display=swap" rel="stylesheet">
  <style>
    body, input, textarea, button, label, select {
      font-family: 'Noto Sans Thai', sans-serif !important;
    }
    body {
      margin: 0;
      background: #f4f6fa;
      color: #333;
    }

    .container {
      width: 95%;
      max-width: 680px;
      margin: 30px auto;
      background: #fff;
      border-radius: 16px;
      padding: 32px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .logo {
      text-align: center;
      margin-bottom: 20px;
    }
    .logo img {
      height: 70px;
    }

    h2 {
      text-align: center;
      margin-bottom: 24px;
      color: #1a365d;
      font-size: 22px;
      font-weight: 600;
    }

    /* Form Layout */
    .form-group {
      margin-bottom: 24px; /* ✅ เว้นระยะทุก field */
    }

    label {
      font-weight: 500;
      display: block;
      margin-bottom: 8px;
      color: #222;
      font-size: 15px;
    }

    input, textarea, select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: border 0.2s, box-shadow 0.2s;
    }
    input:focus, textarea:focus, select:focus {
      border-color: #1a365d;
      box-shadow: 0 0 0 3px rgba(26,54,93,0.15);
      outline: none;
    }

    /* Radio Group */
    .radio-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .radio-option {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #fafafa;
      cursor: pointer;
      transition: all 0.25s ease;
    }
    .radio-option:hover {
      border-color: #1a365d;
      background: #f9fcff;
    }
    .radio-option input[type="radio"] {
      flex-shrink: 0;
      width: 20px;
      height: 20px;
      accent-color: #1a365d;
    }
    .radio-option span {
      font-size: 15px;
      color: #333;
    }
    .radio-option input[type="text"] {
      flex: 1;
      margin-top: 0;
      padding: 6px 10px;
      font-size: 14px;
    }

    /* Button */
    button {
      width: 100%;
      margin-top: 10px;
      padding: 14px;
      border: none;
      background: #1a365d;
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    button:hover {
      background: #27498f;
      box-shadow: 0 6px 12px rgba(26,54,93,0.25);
    }

    .footer {
      text-align: center;
      margin-top: 20px;
      color: #aaa;
      font-size: 12px;
    }
  </style>
</head>
<body>
  <!-- Top Menu -->
  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="logo">
      <img src="https://form.mythonburi.com/images/tp-logo.png" alt="Benz Thonburi Logo">
    </div>
    <h2>Order Flower List</h2>
    <form action="process.php" method="POST">

      <!-- Q1 -->
      <div class="form-group">
        <label>1. สถานที่จัดซื้อ *</label>
        <div class="radio-group">
          <label class="radio-option">
            <input type="radio" name="branch" value="บริษัท ธนบุรีพานิช จำกัด (สาขาลุมพินี) เลขที่ 1024 ถนนพระราม 4 แขวงทุ่งมหาเมฆ เขตสาทร กรุงเทพมหานคร 10120" required>
            <span>บริษัท ธนบุรีพานิช จำกัด (สาขาลุมพินี) เลขที่ 1024 ถนนพระราม 4 แขวงทุ่งมหาเมฆ เขตสาทร กรุงเทพมหานคร 10120</span>
          </label>
          <label class="radio-option">
            <input type="radio" name="branch" value="บริษัท ธนบุรีพานิช จำกัด (สาขางามวงศ์วาน) เลขที่ 198 ถนนงามวงศ์วาน แขวงทุ่งสองห้อง เขตหลักสี่ กรุงเทพมหานคร 10210">
            <span>บริษัท ธนบุรีพานิช จำกัด (สาขางามวงศ์วาน) เลขที่ 198 ถนนงามวงศ์วาน แขวงทุ่งสองห้อง เขตหลักสี่ กรุงเทพมหานคร 10210</span>
          </label>
          <label class="radio-option">
            <input type="radio" name="branch" value="อื่นๆ">
            <span>อื่นๆ:</span>
            <input type="text" name="branch_other" placeholder="โปรดระบุ">
          </label>
        </div>
      </div>

      <!-- Q2 -->
      <div class="form-group">
        <label>2. สถานที่จัดส่ง *</label>
        <div class="radio-group">
          <label class="radio-option">
            <input type="radio" name="delivery_place" value="สาขาลุมพินี" required>
            <span>สาขาลุมพินี</span>
          </label>
          <label class="radio-option">
            <input type="radio" name="delivery_place" value="สาขางามวงศ์วาน">
            <span>สาขางามวงศ์วาน</span>
          </label>
          <label class="radio-option">
            <input type="radio" name="delivery_place" value="อื่นๆ">
            <span>อื่นๆ:</span>
            <input type="text" name="delivery_place_other" placeholder="โปรดระบุ">
          </label>
        </div>
      </div>

      <!-- Q3 -->
      <div class="form-group">
        <label>3. ใบจอง (Booking) *</label>
        <input type="text" name="booking_code" required placeholder="Booking Code (A-Z, 0-9 เท่านั้น)" pattern="[A-Za-z0-9]+" title="กรอกได้เฉพาะตัวอักษรภาษาอังกฤษและตัวเลข">
      </div>

      <!-- Q4 -->
      <div class="form-group">
        <label>4. ชื่อพนักงานขาย *</label>
        <input type="text" name="customer_name" required placeholder="เช่น คุณสมชาย">
      </div>

      <!-- Q5 -->
      <div class="form-group">
        <label>5. หมายเลขโทรศัพท์ *</label>
        <input type="text" name="customer_phone" required placeholder="เช่น 0812345678">
      </div>

      <!-- Q6 -->
      <div class="form-group">
        <label>6. วันที่สั่งซื้อ *</label>
        <input type="date" name="order_date" required>
      </div>

      <!-- Q7 -->
      <div class="form-group">
        <label>7. วันที่ให้จัดส่งดอกไม้ *</label>
        <input type="date" name="delivery_date" required>
      </div>

      <!-- Q8 -->
      <div class="form-group">
        <label>8. รอบการจัดส่ง *</label>
        <div class="radio-group">
          <label class="radio-option">
            <input type="radio" name="delivery_time" value="08:00" required>
            <span>08:00</span>
          </label>
          <label class="radio-option">
            <input type="radio" name="delivery_time" value="13:00">
            <span>13:00</span>
          </label>
        </div>
      </div>

      <!-- Q9 -->
      <div class="form-group">
        <label>9. อีเมลพนักงานขาย (สำหรับส่งสำเนา) *</label>
        <input type="email" name="staff_email" required placeholder="example@company.com">
      </div>

      <button type="submit">ส่งข้อมูล</button>
    </form>
    <div class="footer">
      © 2025 Thonburi Group. All rights reserved.
    </div>
  </div>
</body>
</html>
