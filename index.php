<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Barber Queue - จองคิวร้านตัดผม (PHP Version)</title>
  
  <!-- ฟอนต์ Prompt, Sarabun และ Pacifico สำหรับโลโก้ Barber Queue สไตล์ลายมือตามรูปภาพ -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Prompt:wght@400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- CSS Stylesheet โทนสีชมพูพาสเทลตามรูปภาพต้นฉบับ -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- MOBILE DEVICE VIEWPORT (FRAME สไตล์ iPhone ตามรูปภาพ) -->
  <div class="device-viewport">

    <!-- Dynamic Island จำลองเคสมือถือ iPhone -->
    <div class="dynamic-island"></div>

    <!-- แถบแจ้งเตือนจำลอง Frontend & PHP Processing -->
    <div class="proto-warning-bar">
      ⚙️ โหมดจำลอง PHP Form Processing (ยังไม่มีการเชื่อมต่อฐานข้อมูล Database จริง)
    </div>

    <!-- 1. TOP HEADER BAR: กรรไกรคู่ + Barber... + กระดิ่ง -->
    <header class="app-header">
      <div class="header-left">
        <!-- ปุ่มย้อนกลับ [<] แสดงเมื่ออยู่ในหน้า Booking Form -->
        <button type="button" class="btn-back" id="btnBack" aria-label="ย้อนกลับ">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>

        <!-- โลโก้กรรไกรคู่ + ชื่อร้าน Barber Queue -->
        <a href="index.php" class="brand-title" id="brandLogo">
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
        <!-- กระดิ่งแจ้งเตือนตามรูปภาพ -->
        <button type="button" class="btn-bell" id="btnNotification" aria-label="แจ้งเตือน">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="bell-badge" id="notifBadge"></span>
        </button>
      </div>
    </header>

    <!-- 2. MAIN APPLICATION CONTENT -->
    <main class="main-wrapper">

      <!-- ===================================================================
           SCREEN 1: หน้าหลัก (Home Screen) ตรงตามรูปซ้าย 100%
           =================================================================== -->
      <section class="screen-view active" id="screen-home">
        
        <!-- แบนเนอร์ Chibi Barber ต้อนรับตามรูปซ้าย -->
        <div class="chibi-welcome-banner">
          <div class="chibi-avatar-wrap">
            <img src="images/barber-chibi.png" alt="Barber Chibi" class="chibi-avatar-img">
          </div>
          <div class="chibi-text-wrap">
            <span class="chibi-heading">สวัสดี คุณ....</span>
            <span class="chibi-subheading">เลือกบริการ</span>
            <span class="chibi-subheading">ที่คุณต้องการ</span>
          </div>
        </div>

        <!-- รายการการ์ดบริการทั้ง 4 ใบ (เหมือนในรูปซ้าย) -->
        <div class="services-card-stack" id="servicesCardStack">
          <!-- 1. ตัดผม -->
          <div class="pink-service-card">
            <div class="card-left-group">
              <div class="service-thumb-wrap">
                <img src="images/service-cut.png" alt="ตัดผม" class="service-thumb-img">
              </div>
              <div class="service-info-group">
                <span class="service-name-text">ตัดผม</span>
                <span class="service-price-text">ราคาหน้าร้าน</span>
              </div>
            </div>
            <button type="button" class="btn-book-pink" data-action="book" data-service-id="srv-1">จอง</button>
          </div>

          <!-- 2. สระ + ไดร์ -->
          <div class="pink-service-card">
            <div class="card-left-group">
              <div class="service-thumb-wrap">
                <img src="images/service-wash.png" alt="สระ + ไดร์" class="service-thumb-img">
              </div>
              <div class="service-info-group">
                <span class="service-name-text">สระ + ไดร์</span>
                <span class="service-price-text">ราคาหน้าร้าน</span>
              </div>
            </div>
            <button type="button" class="btn-book-pink" data-action="book" data-service-id="srv-2">จอง</button>
          </div>

          <!-- 3. ทำสีผม -->
          <div class="pink-service-card">
            <div class="card-left-group">
              <div class="service-thumb-wrap">
                <img src="images/service-color.png" alt="ทำสีผม" class="service-thumb-img">
              </div>
              <div class="service-info-group">
                <span class="service-name-text">ทำสีผม</span>
                <span class="service-price-text">ราคาหน้าร้าน</span>
              </div>
            </div>
            <button type="button" class="btn-book-pink" data-action="book" data-service-id="srv-3">จอง</button>
          </div>

          <!-- 4. โกนหนวด -->
          <div class="pink-service-card">
            <div class="card-left-group">
              <div class="service-thumb-wrap">
                <img src="images/service-shave.png" alt="โกนหนวด" class="service-thumb-img">
              </div>
              <div class="service-info-group">
                <span class="service-name-text">โกนหนวด</span>
                <span class="service-price-text">ราคาหน้าร้าน</span>
              </div>
            </div>
            <button type="button" class="btn-book-pink" data-action="book" data-service-id="srv-4">จอง</button>
          </div>
        </div>

      </section>

      <!-- ===================================================================
           SCREEN 2: หน้าจองคิว (ส่งข้อมูลผ่าน PHP Form Handler: process_booking.php)
           =================================================================== -->
      <section class="screen-view" id="screen-booking">

        <!-- 2.1 หน้ากรอกข้อมูลการจอง (ตรงตามรูปภาพกลาง 100%) -->
        <div class="booking-subpanel active" id="bookingFormSection">
          
          <!-- ฟอร์มส่งข้อมูลไปยัง process_booking.php ผ่านวิธี HTTP POST -->
          <form class="booking-form-card" id="bookingForm" action="process_booking.php" method="POST" novalidate>
            
            <!-- Hidden Field เก็บชื่อบริการที่ลูกค้าเลือก เพื่อส่งไปประมวลผลใน PHP -->
            <input type="hidden" name="service_name" id="inputServiceName" value="ทำสีผม">

            <!-- ส่วนแสดงบริการที่เลือกด้านบน: รูปภาพ + ชื่อบริการ + ราคาหน้าร้าน -->
            <div class="booking-header-preview" id="bookingHeaderPreview">
              <div class="booking-preview-thumb">
                <img id="previewServiceImg" src="images/service-color.png" alt="ทำสีผม">
              </div>
              <div class="booking-preview-text">
                <div class="title" id="previewServiceName">ทำสีผม</div>
                <div class="subtitle" id="previewServicePrice">ราคาหน้าร้าน</div>
              </div>
            </div>

            <!-- ช่องกรอกข้อมูล 4 ช่องสีขาวโค้งมนตามรูปกลาง -->
            <div class="booking-inputs-wrap">
              
              <!-- 1. ชื่อลูกค้า: name="customer_name" -->
              <div class="white-input-field">
                <input type="text" name="customer_name" id="inputCustomerName" class="white-pill-input" placeholder="ชื่อลูกค้า" required>
                <div class="field-error-msg" id="errCustomerName">กรุณากรอกชื่อลูกค้า</div>
              </div>

              <!-- 2. วัน/เวลา: name="time_slot" พร้อมสัญลักษณ์ v -->
              <div class="white-input-field">
                <select name="time_slot" id="selectTimeSlot" class="white-pill-select" required>
                  <option value="" disabled selected hidden>วัน/เวลา</option>
                  <option value="วันนี้ (9 พ.ย.) | 11:00 - 12:00 น.">9 พ.ย. 2569 | 11:00 - 12:00 น.</option>
                  <option value="วันนี้ (9 พ.ย.) | 17:00 - 18:00 น.">9 พ.ย. 2569 | 17:00 - 18:00 น.</option>
                  <option value="พรุ่งนี้ (10 พ.ย.) | 09:00 - 10:00 น.">10 พ.ย. 2569 | 09:00 - 10:00 น.</option>
                  <option value="พรุ่งนี้ (10 พ.ย.) | 10:00 - 11:00 น.">10 พ.ย. 2569 | 10:00 - 11:00 น.</option>
                  <option value="พรุ่งนี้ (10 พ.ย.) | 13:00 - 14:00 น.">10 พ.ย. 2569 | 13:00 - 14:00 น.</option>
                </select>
                <span class="select-arrow">v</span>
                <div class="field-error-msg" id="errTimeSlot">กรุณาเลือกวันและเวลา</div>
              </div>

              <!-- 3. เลือกช่าง: name="barber" พร้อมสัญลักษณ์ v -->
              <div class="white-input-field">
                <select name="barber" id="selectBarber" class="white-pill-select" required>
                  <option value="" disabled selected hidden>เลือกช่าง</option>
                  <option value="ช่างมิว">ช่างมิว</option>
                  <option value="ช่างท็อป">ช่างท็อป</option>
                  <option value="ช่างนนท์">ช่างนนท์</option>
                </select>
                <span class="select-arrow">v</span>
                <div class="field-error-msg" id="errBarber">กรุณาเลือกช่างตัดผม</div>
              </div>

              <!-- 4. หมายเหตุ: name="note" -->
              <div class="white-input-field">
                <input type="text" name="note" id="inputNote" class="white-pill-input" placeholder="หมายเหตุ">
              </div>

            </div>

            <!-- ข้อความชี้แจงโหมดจำลอง PHP -->
            <div style="font-size: 11px; color: #6B4E54; background: rgba(255,255,255,0.7); padding: 8px 10px; border-radius: 8px; margin-bottom: 14px;">
              ℹ️ <strong>PHP Notice:</strong> เมื่อกด "ยืนยัน" ข้อมูลจะถูกส่งไปยัง <code>process_booking.php</code> เพื่อตรวจสอบความถูกต้องฝั่ง Server (ไม่มีการบันทึก Database)
            </div>

            <!-- ปุ่ม [ ยืนยัน ] มุมล่างขวาตามรูปกลาง -->
            <div class="booking-btn-row">
              <button type="submit" class="btn-confirm-pink" id="btnSubmitBooking">ยืนยัน</button>
            </div>

          </form>

        </div>

      </section>

      <!-- ===================================================================
           SCREEN 3: หน้าคิวร้าน (Shop Queue) ในโทนสีชมพูพาสเทล
           =================================================================== -->
      <section class="screen-view" id="screen-shop-queue">
        
        <div class="shop-queue-container">
          <div style="font-weight: 700; font-size: 15px; margin-bottom: 4px;">📅 ตารางคิวร้านประจำวัน</div>

          <!-- ปุ่มลัดเลือกวัน [ วันนี้ ] [ พรุ่งนี้ ] สีชมพูพาสเทล -->
          <div class="date-filter-group">
            <button type="button" class="btn-date-filter active" id="btnQuickToday">วันนี้</button>
            <button type="button" class="btn-date-filter" id="btnQuickTomorrow">พรุ่งนี้</button>
          </div>

          <!-- แถบเลือกวันที่ในสัปดาห์ -->
          <div class="calendar-horizontal-strip" id="calendarStrip">
            <!-- Rendered by JS -->
          </div>

          <!-- รายการช่วงเวลาและสถานะคิว (ว่าง / แน่น / เต็ม) -->
          <div class="time-slots-wrapper" id="timeSlotsList">
            <!-- Rendered by JS -->
          </div>

          <div style="font-size: 11px; color: var(--pink-text-muted); text-align: center; margin-top: 8px;">
            🔒 ปกป้องข้อมูลส่วนบุคคล: แสดงเฉพาะสถานะความหนาแน่น ไม่เปิดเผยชื่อผู้อื่น
          </div>
        </div>

      </section>

      <!-- ===================================================================
           SCREEN 4: หน้าคิวของฉัน (My Queue) ในโทนสีชมพูพาสเทล
           =================================================================== -->
      <section class="screen-view" id="screen-my-queue">
        
        <!-- การ์ดคิวที่กำลังรอรับบริการ สีชมพูพาสเทล -->
        <div class="my-queue-card-pink" id="activeQueueCard">
          <div class="my-queue-top">
            <div class="queue-pill-display" style="margin-bottom: 0; padding: 4px 16px; font-size: 15px;" id="myQueueNumber">
              BQ - 9112569 - 05
            </div>
            <div class="my-queue-tag" id="myQueueStatusTag">รอคิว</div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 4px; font-size: 13px; margin-top: 10px;">
            <div>🕒 เวลา: <strong id="myQueueTime">11:00 - 12:00 น.</strong></div>
            <div>✂️ บริการ: <strong id="myQueueService">ทำสีผม</strong></div>
            <div>👤 ช่าง: <strong id="myQueueBarber">ช่างมิว</strong></div>
          </div>
        </div>

        <!-- แถบติดตามสถานะ Stepper 3 ขั้นตอน: (✓ จองคิว) ── (✓ รอคิว) ── (○ เสร็จสิ้น) -->
        <div class="stepper-box-pink">
          <div class="stepper-row">
            <div class="step-item" id="stepItem1">
              <div class="step-bubble">✓</div>
              <div class="step-text">จองคิว</div>
            </div>
            <div class="step-line-bar" id="stepLineBar1"></div>
            <div class="step-item" id="stepItem2">
              <div class="step-bubble">✓</div>
              <div class="step-text">รอคิว</div>
            </div>
            <div class="step-line-bar" id="stepLineBar2"></div>
            <div class="step-item" id="stepItem3">
              <div class="step-bubble">3</div>
              <div class="step-text">เสร็จสิ้น</div>
            </div>
          </div>
        </div>

        <!-- ปุ่มจัดการคิว [ 📅 เลื่อนคิว ] และ [ ❌ ยกเลิก ] -->
        <div class="my-actions-group">
          <button type="button" class="btn-my-reschedule" id="btnReschedule">
            <span>📅 เลื่อนคิว</span>
          </button>
          <button type="button" class="btn-my-cancel" id="btnCancelQueue">
            <span>❌ ยกเลิก</span>
          </button>
        </div>

        <!-- แถบขยายดูรายละเอียดเพิ่มเติม (Accordion) -->
        <div class="accordion-pink-box">
          <button type="button" class="accordion-pink-trigger" id="accordionTrigger">
            <span>ดูรายละเอียดเพิ่มเติม</span>
            <span id="accordionArrow">▼</span>
          </button>
          <div class="accordion-pink-panel" id="accordionPanel">
            <p><strong>วันที่นัดหมาย:</strong> <span id="detailDate">9 พฤศจิกายน 2569</span></p>
            <p><strong>ชื่อผู้จอง:</strong> <span id="detailName">คุณสมชาย ใจดี</span></p>
            <p><strong>หมายเหตุ:</strong> <span id="detailNoteText">-</span></p>
            <p style="font-size: 10.5px; color: var(--pink-text-muted); margin-top: 6px;">* สามารถเลื่อนหรือยกเลิกคิวได้ล่วงหน้าอย่างน้อย 1 ชั่วโมงก่อนถึงเวลานัดหมาย</p>
          </div>
        </div>

        <!-- กล่องแจ้งเมื่อไม่มีคิว -->
        <div id="emptyQueueBox" style="display: none; text-align: center; padding: 30px; background: white; border-radius: 16px; border: 1.5px solid var(--pink-border);">
          <div style="font-size: 36px; margin-bottom: 8px;">📭</div>
          <div style="font-weight: 700; margin-bottom: 4px;">คุณยังไม่มีคิวที่รอดำเนินการ</div>
          <p style="font-size: 12px; color: var(--pink-text-muted); margin-bottom: 12px;">สามารถเลือกบริการและจองคิวล่วงหน้าได้ทันที</p>
          <button type="button" class="btn-book-pink" onclick="document.querySelector('[data-tab=home]').click()">จองคิวเลย</button>
        </div>

      </section>

    </main>

    <!-- 3. BOTTOM NAVIGATION BAR (ตรงตามรูปภาพทั้ง 3 หน้าจอ 100%) -->
    <nav class="bottom-nav-bar">
      
      <!-- 1. หน้าหลัก (ไอคอนบ้านหลังคาหน้าจั่วสีชมพูทึบ) -->
      <button type="button" class="nav-tab-btn active" data-tab="home" title="หน้าหลัก">
        <div class="nav-tab-icon">
          <svg class="icon-home" width="22" height="22" viewBox="0 0 24 24" fill="#E48697" stroke="#E48697" stroke-width="1">
            <path d="M12 3L2 12H5V20C5 20.5523 5.44772 21 6 21H18C18.5523 21 19 20.5523 19 20V12H22L12 3Z"/>
          </svg>
        </div>
        <span class="nav-tab-label">หน้าหลัก</span>
      </button>

      <!-- 2. คิวร้าน (ไอคอนปฏิทินตารางสีดำตามรูปภาพ) -->
      <button type="button" class="nav-tab-btn" data-tab="shop-queue" title="คิวร้าน">
        <div class="nav-tab-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
            <line x1="8" y1="14" x2="8" y2="14.01"></line>
            <line x1="12" y1="14" x2="12" y2="14.01"></line>
            <line x1="16" y1="14" x2="16" y2="14.01"></line>
            <line x1="8" y1="18" x2="8" y2="18.01"></line>
            <line x1="12" y1="18" x2="12" y2="18.01"></line>
            <line x1="16" y1="18" x2="16" y2="18.01"></line>
          </svg>
        </div>
        <span class="nav-tab-label">คิวร้าน</span>
      </button>

      <!-- 3. คิวของฉัน (ไอคอนตั๋วคิว 2 ใบสีดำตามรูปภาพ) -->
      <button type="button" class="nav-tab-btn" data-tab="my-queue" title="คิวของฉัน">
        <div class="nav-tab-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1A1A1A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
            <path d="M13 5v2"></path>
            <path d="M13 17v2"></path>
            <path d="M13 11v2"></path>
          </svg>
        </div>
        <span class="nav-tab-label">คิวของฉัน</span>
      </button>

    </nav>

    <!-- 4. MODALS (DIALOGS) -->

    <!-- Modal เลื่อนคิว -->
    <div class="modal-overlay" id="modalReschedule">
      <div class="modal-pink-card">
        <div class="modal-header-row">
          <h3>📅 เลื่อนวัน/เวลานัดหมาย</h3>
          <button type="button" class="btn-close-x" data-action="close-modal">✕</button>
        </div>
        <div style="font-size: 13px; margin-bottom: 12px;">เลือกช่วงเวลาใหม่:</div>
        <select id="selectRescheduleTime" class="white-pill-select" style="border: 1px solid var(--pink-border);">
          <!-- Populate by JS -->
        </select>
        <p style="font-size: 11px; color: #9F2B48; background: #FFE4E9; padding: 6px 10px; border-radius: 6px; margin-top: 10px;">
          * เป็นการจำลองเลื่อนคิวบน Frontend (ไม่มีผลกับ Database จริง)
        </p>
        <div class="modal-pink-footer">
          <button type="button" class="btn-date-filter" data-action="close-modal">ยกเลิก</button>
          <button type="button" class="btn-confirm-pink" id="btnConfirmReschedule">ยืนยัน</button>
        </div>
      </div>
    </div>

    <!-- Modal ยกเลิกคิว -->
    <div class="modal-overlay" id="modalCancelConfirm">
      <div class="modal-pink-card">
        <div class="modal-header-row">
          <h3>❌ ยกเลิกการจองคิว</h3>
          <button type="button" class="btn-close-x" data-action="close-modal">✕</button>
        </div>
        <p style="font-size: 13px;">คุณต้องการยกเลิกการจองคิวนี้ใช่หรือไม่?</p>
        <p style="font-size: 11px; color: #9F2B48; background: #FFE4E9; padding: 6px 10px; border-radius: 6px; margin-top: 10px;">
          * เป็นการจำลองลบคิวบน Frontend (ไม่มีผลกับ Database จริง)
        </p>
        <div class="modal-pink-footer">
          <button type="button" class="btn-date-filter" data-action="close-modal">ไม่ยกเลิก</button>
          <button type="button" class="btn-my-cancel" id="btnConfirmCancel">ยืนยันยกเลิก</button>
        </div>
      </div>
    </div>

    <!-- Notification Drawer -->
    <div class="modal-overlay" id="modalNotifications">
      <div class="modal-pink-card">
        <div class="modal-header-row">
          <h3>🔔 การแจ้งเตือน</h3>
          <button type="button" class="btn-close-x" data-action="close-modal">✕</button>
        </div>
        <div id="notificationsContent" style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; max-height: 280px; overflow-y: auto;">
          <!-- Populate by JS -->
        </div>
      </div>
    </div>

    <!-- Toast Notification Box -->
    <div class="toast-box" id="toastBox">
      ข้อความแจ้งเตือน
    </div>

  </div>

  <!-- JavaScript Files -->
  <script src="js/mock-data.js"></script>
  <script src="js/app.js"></script>

</body>
</html>
