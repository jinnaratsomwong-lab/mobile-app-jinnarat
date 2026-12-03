<?php
/**
 * ==========================================================================
 * BARBER QUEUE - PHP FORM HANDLER (process_booking.php)
 * ==========================================================================
 * ทำหน้าที่:
 * 1. รับข้อมูลจากฟอร์มจองคิวผ่าน HTTP POST
 * 2. ตรวจสอบความถูกต้องของข้อมูลฝั่งเซิร์ฟเวอร์ (Server-Side Validation)
 * 3. แสดงผลหน้าบัตรคิวดิจิทัล (Booking Ticket) ในธีมชมพูพาสเทลเดิม 100%
 * 4. ป้องกันช่องโหว่ XSS (Cross-Site Scripting) ด้วย htmlspecialchars()
 * 
 * ข้อกำหนดสำคัญ (System Notice):
 * - ใช้ Vanilla PHP ล้วน ไม่ใช้ Framework
 * - ยังไม่มีการเชื่อมต่อกับ Database ข้อมูลจึงเป็นการประมวลผลจำลองเท่านั้น
 * ==========================================================================
 */

// 1. ตรวจสอบว่าผู้ใช้ส่งข้อมูลมาด้วยวิธี HTTP POST หรือไม่
// หากมีคนพยายามเปิดไฟล์นี้ตรงๆ ผ่าน URL (GET Method) จะไม่ให้เข้าถึง
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // ส่งผู้ใช้กลับไปยังหน้าแรก index.php
    header("Location: index.php");
    exit;
}

// 2. รับค่าจากฟอร์มผ่านตัวแปร Global $_POST พร้อมตัดช่องว่างหัว-ท้ายด้วย trim()
$customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
$service_name  = isset($_POST['service_name'])  ? trim($_POST['service_name'])  : 'ตัดผม';
$time_slot     = isset($_POST['time_slot'])     ? trim($_POST['time_slot'])     : '';
$barber        = isset($_POST['barber'])        ? trim($_POST['barber'])        : '';
$note          = isset($_POST['note'])          ? trim($_POST['note'])          : '';

// 3. ตรวจสอบความถูกต้องของข้อมูลฝั่งเซิร์ฟเวอร์ (Server-Side Validation)
// สร้างตัวแปร Array เพื่อเก็บข้อความแจ้งเตือนข้อผิดพลาด
$errors = [];

// 3.1 ตรวจสอบชื่อลูกค้า: ห้ามเป็นค่าว่าง และต้องมีความยาวอย่างน้อย 2 ตัวอักษร
if (empty($customer_name)) {
    $errors[] = "กรุณากรอกชื่อลูกค้า";
} elseif (mb_strlen($customer_name, 'UTF-8') < 2) {
    $errors[] = "ชื่อลูกค้าต้องมีความยาวอย่างน้อย 2 ตัวอักษร";
} elseif (mb_strlen($customer_name, 'UTF-8') > 50) {
    $errors[] = "ชื่อลูกค้าต้องมีความยาวไม่เกิน 50 ตัวอักษร";
}

// 3.2 ตรวจสอบบริการ: ต้องไม่เป็นค่าว่าง
if (empty($service_name)) {
    $errors[] = "กรุณาเลือกบริการที่ต้องการ";
}

// 3.3 ตรวจสอบวัน/เวลา: ต้องเลือกจากตัวเลือก
if (empty($time_slot)) {
    $errors[] = "กรุณาเลือกวันและเวลาที่ต้องการรับบริการ";
}

// 3.4 ตรวจสอบช่างตัดผม: ต้องเลือกช่าง
if (empty($barber)) {
    $errors[] = "กรุณาเลือกช่างตัดผม";
}

// 4. แยกข้อความวันที่และเวลาออกจาก time_slot เพื่อนำไปแสดงผล
$dateText = '9 พฤศจิกายน 2569';
$timeText = '11:00 - 12:00 น.';

if (!empty($time_slot)) {
    $parts = explode('|', $time_slot);
    if (isset($parts[0])) {
        $rawDate = trim($parts[0]);
        // แปลงข้อความย่อให้เป็นภาษาทางการ
        $rawDate = str_replace(['วันนี้ (9 พ.ย.)', 'พรุ่งนี้ (10 พ.ย.)'], ['9 พฤศจิกายน 2569', '10 พฤศจิกายน 2569'], $rawDate);
        $dateText = $rawDate;
    }
    if (isset($parts[1])) {
        $timeText = trim($parts[1]);
    }
}

// 5. สร้างหมายเลขคิวจำลองฝั่ง PHP รูปแบบ BQ - 9112569 - XX
// ใช้ฟังก์ชัน rand() เพื่อสุ่มตัวเลข 2 หลัก เช่น 05, 12, 88
$randomSuffix = str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT);
$queueNumber = "BQ - 9112569 - " . $randomSuffix;
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>ผลการจองคิว - Barber Queue (PHP)</title>
  
  <!-- ฟอนต์ Prompt, Sarabun และ Pacifico -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Prompt:wght@400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- CSS Stylesheet เดียวกับหน้าหลัก รักษา UI ชมพูพาสเทลเดิม 100% -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- MOBILE DEVICE VIEWPORT (FRAME สไตล์ iPhone ตามรูปภาพ) -->
  <div class="device-viewport">

    <!-- Dynamic Island จำลองเคสมือถือ iPhone -->
    <div class="dynamic-island"></div>

    <!-- แถบแจ้งเตือนจำลองสถานะ -->
    <div class="proto-warning-bar">
      ⚙️ ผลการประมวลผลฝั่งเซิร์ฟเวอร์ (Vanilla PHP)
    </div>

    <!-- 1. TOP HEADER BAR: กรรไกรคู่ + Barber... + กระดิ่ง -->
    <header class="app-header">
      <div class="header-left">
        <a href="index.php" class="brand-title">
          <div class="brand-scissors">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="6" cy="6" r="3"></circle>
              <circle cx="6" cy="18" r="3"></circle>
              <line x1="20" y1="4" x2="8.12" y2="15.88"></line>
              <line x1="14.47" y1="14.48" x2="20" y2="20"></line>
              <line x1="8.12" y1="8.12" x2="12" y2="12"></line>
            </svg>
          </div>
          <span class="brand-name">Barber Queue</span>
        </a>
      </div>

      <div class="header-right">
        <a href="index.php" class="btn-bell" aria-label="แจ้งเตือน">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
        </a>
      </div>
    </header>

    <!-- 2. MAIN APPLICATION CONTENT -->
    <main class="main-wrapper">

      <?php if (!empty($errors)): ?>
        <!-- ===================================================================
             กรณีที่ 1: ตรวจพบข้อผิดพลาดฝั่งเซิร์ฟเวอร์ (Validation Failed)
             =================================================================== -->
        <div class="booking-form-card" style="margin-top: 16px;">
          <div style="text-align: center; margin-bottom: 14px;">
            <div style="font-size: 40px; margin-bottom: 8px;">⚠️</div>
            <h2 style="font-size: 17px; font-weight: 700; color: #991B1B;">พบข้อผิดพลาดในการส่งข้อมูล</h2>
            <p style="font-size: 12.5px; color: #4A3337; margin-top: 4px;">เซิร์ฟเวอร์ตรวจพบข้อมูลไม่ครบถ้วนหรือไม่ถูกต้อง:</p>
          </div>

          <!-- แสดงรายการข้อผิดพลาด ป้องกัน XSS ด้วย htmlspecialchars -->
          <ul style="background: #FFFFFF; border-radius: 12px; padding: 14px 18px 14px 34px; margin-bottom: 16px; color: #991B1B; font-size: 13px; line-height: 1.6;">
            <?php foreach ($errors as $err): ?>
              <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
          </ul>

          <!-- ปุ่มย้อนกลับไปแก้ไข -->
          <div style="text-align: center;">
            <a href="javascript:history.back()" class="btn-confirm-pink" style="display: inline-block; text-decoration: none;">
              ⬅️ ย้อนกลับไปแก้ไข
            </a>
          </div>
        </div>

      <?php else: ?>
        <!-- ===================================================================
             กรณีที่ 2: ข้อมูลผ่านการตรวจสอบเรียบร้อย (Validation Passed)
             แสดงผลหน้าบัตรคิวดิจิทัลตรงตามรูปภาพขวา 100%
             =================================================================== -->
        <div class="ticket-screen-layout">
          
          <!-- ตราสัญลักษณ์เช็คถูก Rosette Scalloped Stamp Seal สีชมพูกุหลาบตามรูปภาพ -->
          <div class="rosette-check-badge">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M50 0C52.7 5.5 58.7 8.3 64.7 6.9C70.3 5.6 76.1 9.4 77.8 15.1C79.7 21 85.3 24.8 91.3 24.7C97 24.6 101.4 29.5 101.2 35.2C101 41.3 105 46.5 110.3 49.3C115.3 52 117.4 58 115 63.3C112.5 69 114.4 75.7 119.2 79.4C123.7 82.9 123.7 89.6 119.2 93.1C114.4 96.8 112.5 103.5 115 109.2C117.4 114.5 115.3 120.5 110.3 123.2C105 126 101 131.2 101.2 137.3C101.4 143 97 147.9 91.3 147.8C85.3 147.7 79.7 151.5 77.8 157.4C76.1 163.1 70.3 166.9 64.7 165.6C58.7 164.2 52.7 167 50 172.5C47.3 167 41.3 164.2 35.3 165.6C29.7 166.9 23.9 163.1 22.2 157.4C20.3 151.5 14.7 147.7 8.7 147.8C3 147.9 -1.4 143 -1.2 137.3C-1 131.2 -5 126 -10.3 123.2C-15.3 120.5 -17.4 114.5 -15 109.2C-12.5 103.5 -14.4 96.8 -19.2 93.1C-23.7 89.6 -23.7 82.9 -19.2 79.4C-14.4 75.7 -12.5 69 -15 63.3C-17.4 58 -15.3 52 -10.3 49.3C-5 46.5 -1 41.3 -1.2 35.2C-1.4 29.5 3 24.6 8.7 24.7C14.7 24.8 20.3 21 22.2 15.1C23.9 9.4 29.7 5.6 35.3 6.9C41.3 8.3 47.3 5.5 50 0Z" transform="translate(50, 50) scale(0.55) translate(-50, -86)" fill="#E48697"/>
              <path d="M30 50L44 64L72 36" stroke="#FFFFFF" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>

          <!-- ข้อความ "หมายเลขคิว" -->
          <div class="ticket-label-heading">หมายเลขคิว</div>

          <!-- แถบแคปซูลหมายเลขคิว เช่น BQ - 9112569 - 05 ป้องกัน XSS -->
          <div class="queue-pill-display">
            <?= htmlspecialchars($queueNumber, ENT_QUOTES, 'UTF-8'); ?>
          </div>

          <!-- รายการสรุป 4 แถวพร้อมไอคอนสีชมพูตามรูปขวา ป้องกัน XSS ทุกฟิลด์ -->
          <div class="ticket-summary-list">
            
            <!-- 1. วันที่ -->
            <div class="ticket-summary-row">
              <span class="summary-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E48697" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
              </span>
              <span class="summary-label">วันที่:</span>
              <span class="summary-value"><?= htmlspecialchars($dateText, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <!-- 2. เวลา -->
            <div class="ticket-summary-row">
              <span class="summary-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E48697" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
              </span>
              <span class="summary-label">เวลา:</span>
              <span class="summary-value"><?= htmlspecialchars($timeText, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <!-- 3. บริการ -->
            <div class="ticket-summary-row">
              <span class="summary-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E48697" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="6" cy="6" r="3"></circle>
                  <circle cx="6" cy="18" r="3"></circle>
                  <line x1="20" y1="4" x2="8.12" y2="15.88"></line>
                  <line x1="14.47" y1="14.48" x2="20" y2="20"></line>
                  <line x1="8.12" y1="8.12" x2="12" y2="12"></line>
                </svg>
              </span>
              <span class="summary-label">บริการ:</span>
              <span class="summary-value"><?= htmlspecialchars($service_name, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <!-- 4. ช่าง -->
            <div class="ticket-summary-row">
              <span class="summary-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E48697" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
              </span>
              <span class="summary-label">ช่าง:</span>
              <span class="summary-value"><?= htmlspecialchars($barber, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <!-- 5. ชื่อลูกค้า (ข้อมูลผู้รับบริการ) -->
            <div class="ticket-summary-row">
              <span class="summary-icon">👤</span>
              <span class="summary-label">ผู้จอง:</span>
              <span class="summary-value"><?= htmlspecialchars($customer_name, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <!-- 6. หมายเหตุ (ถ้ามี) -->
            <?php if (!empty($note)): ?>
            <div class="ticket-summary-row">
              <span class="summary-icon">📝</span>
              <span class="summary-label">หมายเหตุ:</span>
              <span class="summary-value"><?= htmlspecialchars($note, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <?php endif; ?>

          </div>

          <!-- ข้อความชี้แจงสำคัญตามข้อกำหนด (ห้ามอ้างว่าบันทึกจริง) -->
          <div style="background: #FFE4E9; border: 1px solid #FBCED7; border-radius: 10px; padding: 10px 14px; font-size: 11px; color: #9F2B48; text-align: left; margin-bottom: 20px; line-height: 1.5; max-width: 290px;">
            ⚠️ <strong>ข้อความจำลองฝั่งเซิร์ฟเวอร์ (Server-Side Demo):</strong><br>
            ข้อมูลผ่านการประมวลผลและตรวจสอบโดย PHP เรียบร้อยแล้ว แต่ยังไม่มีการเชื่อมต่อฐานข้อมูล (Database) ข้อมูลนี้จึงยังไม่ได้ถูกบันทึกจริงในระบบ
          </div>

          <!-- ปุ่ม [ เสร็จสิ้น / กลับสู่หน้าหลัก ] แถบกว้างสีชมพูกุหลาบตามรูปขวา -->
          <a href="index.php" class="btn-finish-pink" style="display: block; text-decoration: none;">
            เสร็จสิ้น
          </a>

        </div>
      <?php endif; ?>

    </main>

    <!-- 3. BOTTOM NAVIGATION BAR (ตรงตามรูปภาพ) -->
    <nav class="bottom-nav-bar">
      <!-- 1. หน้าหลัก -->
      <a href="index.php" class="nav-tab-btn active" title="หน้าหลัก" style="text-decoration: none;">
        <div class="nav-tab-icon">
          <svg class="icon-home" width="22" height="22" viewBox="0 0 24 24" fill="#E48697" stroke="#E48697" stroke-width="1">
            <path d="M12 3L2 12H5V20C5 20.5523 5.44772 21 6 21H18C18.5523 21 19 20.5523 19 20V12H22L12 3Z"/>
          </svg>
        </div>
        <span class="nav-tab-label">หน้าหลัก</span>
      </a>

      <!-- 2. คิวร้าน -->
      <a href="index.php" class="nav-tab-btn" title="คิวร้าน" style="text-decoration: none;">
        <div class="nav-tab-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
        </div>
        <span class="nav-tab-label">คิวร้าน</span>
      </a>

      <!-- 3. คิวของฉัน -->
      <a href="index.php" class="nav-tab-btn" title="คิวของฉัน" style="text-decoration: none;">
        <div class="nav-tab-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
            <path d="M13 5v2"></path>
            <path d="M13 17v2"></path>
            <path d="M13 11v2"></path>
          </svg>
        </div>
        <span class="nav-tab-label">คิวของฉัน</span>
      </a>
    </nav>

  </div>

</body>
</html>
