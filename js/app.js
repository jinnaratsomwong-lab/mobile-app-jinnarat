/**
 * ==========================================================================
 * BARBER QUEUE - APPLICATION LOGIC (PASTEL PINK THEME)
 * ==========================================================================
 * ควบคุม UI/UX ให้ตรงตามรูปภาพ 100% พร้อมระบบจองคิวจำลอง (Frontend Prototype)
 * ==========================================================================
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. STATE MANAGEMENT
  const AppState = {
    currentTab: 'home', // 'home' | 'booking' | 'shop-queue' | 'my-queue'
    selectedService: MockData.services[2], // ค่าเริ่มต้นเป็น 'ทำสีผม' ตามรูปกลาง
    activeQueue: { ...MockData.initialActiveQueue },
    selectedDateKey: 'd-1',
    notifications: [...MockData.notifications]
  };

  // 2. DOM CACHING
  const DOM = {
    // Navigation & Header
    brandLogo: document.getElementById('brandLogo'),
    btnBack: document.getElementById('btnBack'),
    btnNotification: document.getElementById('btnNotification'),
    notifBadge: document.getElementById('notifBadge'),
    navTabBtns: document.querySelectorAll('.nav-tab-btn'),
    screenViews: document.querySelectorAll('.screen-view'),

    // Screen 1: Home
    servicesCardStack: document.getElementById('servicesCardStack'),

    // Screen 2: Booking Form & Ticket
    bookingFormSection: document.getElementById('bookingFormSection'),
    bookingTicketSection: document.getElementById('bookingTicketSection'),
    inputServiceName: document.getElementById('inputServiceName'),
    previewServiceImg: document.getElementById('previewServiceImg'),
    previewServiceName: document.getElementById('previewServiceName'),
    previewServicePrice: document.getElementById('previewServicePrice'),
    bookingForm: document.getElementById('bookingForm'),
    inputCustomerName: document.getElementById('inputCustomerName'),
    selectTimeSlot: document.getElementById('selectTimeSlot'),
    selectBarber: document.getElementById('selectBarber'),
    inputNote: document.getElementById('inputNote'),
    errCustomerName: document.getElementById('errCustomerName'),
    errTimeSlot: document.getElementById('errTimeSlot'),
    errBarber: document.getElementById('errBarber'),
    btnSubmitBooking: document.getElementById('btnSubmitBooking'),

    // Ticket Elements
    ticketQueueNumber: document.getElementById('ticketQueueNumber'),
    ticketDateText: document.getElementById('ticketDateText'),
    ticketTimeText: document.getElementById('ticketTimeText'),
    ticketServiceName: document.getElementById('ticketServiceName'),
    ticketBarberName: document.getElementById('ticketBarberName'),
    btnTicketFinish: document.getElementById('btnTicketFinish'),

    // Screen 3: Shop Queue
    btnQuickToday: document.getElementById('btnQuickToday'),
    btnQuickTomorrow: document.getElementById('btnQuickTomorrow'),
    calendarStrip: document.getElementById('calendarStrip'),
    timeSlotsList: document.getElementById('timeSlotsList'),

    // Screen 4: My Queue
    activeQueueCard: document.getElementById('activeQueueCard'),
    emptyQueueBox: document.getElementById('emptyQueueBox'),
    myQueueNumber: document.getElementById('myQueueNumber'),
    myQueueTime: document.getElementById('myQueueTime'),
    myQueueService: document.getElementById('myQueueService'),
    myQueueBarber: document.getElementById('myQueueBarber'),
    myQueueStatusTag: document.getElementById('myQueueStatusTag'),
    stepItem1: document.getElementById('stepItem1'),
    stepItem2: document.getElementById('stepItem2'),
    stepItem3: document.getElementById('stepItem3'),
    stepLineBar1: document.getElementById('stepLineBar1'),
    stepLineBar2: document.getElementById('stepLineBar2'),
    btnReschedule: document.getElementById('btnReschedule'),
    btnCancelQueue: document.getElementById('btnCancelQueue'),
    accordionTrigger: document.getElementById('accordionTrigger'),
    accordionPanel: document.getElementById('accordionPanel'),
    accordionArrow: document.getElementById('accordionArrow'),
    detailDate: document.getElementById('detailDate'),
    detailName: document.getElementById('detailName'),
    detailNoteText: document.getElementById('detailNoteText'),

    // Modals
    modalReschedule: document.getElementById('modalReschedule'),
    selectRescheduleTime: document.getElementById('selectRescheduleTime'),
    btnConfirmReschedule: document.getElementById('btnConfirmReschedule'),
    modalCancelConfirm: document.getElementById('modalCancelConfirm'),
    btnConfirmCancel: document.getElementById('btnConfirmCancel'),
    modalNotifications: document.getElementById('modalNotifications'),
    notificationsContent: document.getElementById('notificationsContent'),
    toastBox: document.getElementById('toastBox')
  };

  // 3. INITIALIZATION
  function init() {
    populateDropdowns();
    renderCalendarStrip();
    renderTimeSlots(AppState.selectedDateKey);
    renderActiveQueue();
    renderNotifications();
    setupEvents();
  }

  // 4. DROPDOWNS POPULATION
  function populateDropdowns() {
    // Populate Time Slots Dropdown
    if (DOM.selectTimeSlot) {
      DOM.selectTimeSlot.innerHTML = `<option value="" disabled selected hidden>วัน/เวลา</option>` +
        MockData.bookingTimeOptions.map(opt => `
          <option value="${opt.value}">${opt.label}</option>
        `).join('');
    }

    // Populate Barber Dropdown
    if (DOM.selectBarber) {
      DOM.selectBarber.innerHTML = `<option value="" disabled selected hidden>เลือกช่าง</option>` +
        MockData.barbers.map(barber => `
          <option value="${barber.name}">${barber.name}</option>
        `).join('');
    }

    // Populate Reschedule Dropdown
    if (DOM.selectRescheduleTime) {
      DOM.selectRescheduleTime.innerHTML = MockData.bookingTimeOptions.map(opt => `
        <option value="${opt.value}">${opt.label}</option>
      `).join('');
    }
  }

  // 5. CALENDAR & TIME SLOTS (SCREEN 3)
  function renderCalendarStrip() {
    if (!DOM.calendarStrip) return;

    DOM.calendarStrip.innerHTML = MockData.calendarDates.map(d => `
      <div class="date-pill-item ${d.key === AppState.selectedDateKey ? 'active' : ''}" data-key="${d.key}">
        <div class="day">${d.label ? d.label : d.dayOfWeek}</div>
        <div class="num">${d.dateText}</div>
      </div>
    `).join('');
  }

  function renderTimeSlots(dateKey) {
    if (!DOM.timeSlotsList) return;

    const slots = MockData.shopSlotsByDate[dateKey] || MockData.shopSlotsByDate['d-1'];
    DOM.timeSlotsList.innerHTML = slots.map(slot => `
      <div class="slot-pink-card">
        <div style="font-weight: 600; font-size: 13.5px; color: #111;">🕒 ${slot.time}</div>
        <span class="status-pill ${slot.status}">${slot.label}</span>
      </div>
    `).join('');
  }

  function setShopDate(dateKey) {
    AppState.selectedDateKey = dateKey;
    if (DOM.btnQuickToday) DOM.btnQuickToday.classList.toggle('active', dateKey === 'd-1');
    if (DOM.btnQuickTomorrow) DOM.btnQuickTomorrow.classList.toggle('active', dateKey === 'd-2');
    renderCalendarStrip();
    renderTimeSlots(dateKey);
  }

  // 6. MY QUEUE RENDERING (SCREEN 4)
  function renderActiveQueue() {
    const queue = AppState.activeQueue;

    if (!queue) {
      if (DOM.activeQueueCard) DOM.activeQueueCard.style.display = 'none';
      if (document.querySelector('.stepper-box-pink')) document.querySelector('.stepper-box-pink').style.display = 'none';
      if (document.querySelector('.my-actions-group')) document.querySelector('.my-actions-group').style.display = 'none';
      if (document.querySelector('.accordion-pink-box')) document.querySelector('.accordion-pink-box').style.display = 'none';
      if (DOM.emptyQueueBox) DOM.emptyQueueBox.style.display = 'block';
      return;
    }

    if (DOM.emptyQueueBox) DOM.emptyQueueBox.style.display = 'none';
    if (DOM.activeQueueCard) DOM.activeQueueCard.style.display = 'block';
    if (document.querySelector('.stepper-box-pink')) document.querySelector('.stepper-box-pink').style.display = 'block';
    if (document.querySelector('.my-actions-group')) document.querySelector('.my-actions-group').style.display = 'flex';
    if (document.querySelector('.accordion-pink-box')) document.querySelector('.accordion-pink-box').style.display = 'block';

    if (DOM.myQueueNumber) DOM.myQueueNumber.textContent = queue.queueNumber;
    if (DOM.myQueueTime) DOM.myQueueTime.textContent = queue.timeText;
    if (DOM.myQueueService) DOM.myQueueService.textContent = queue.serviceName;
    if (DOM.myQueueBarber) DOM.myQueueBarber.textContent = queue.barberName;
    if (DOM.myQueueStatusTag) DOM.myQueueStatusTag.textContent = queue.statusText;

    // Stepper logic
    updateStepper(queue.currentStep);

    // Accordion details
    if (DOM.detailDate) DOM.detailDate.textContent = queue.dateText;
    if (DOM.detailName) DOM.detailName.textContent = queue.customerName;
    if (DOM.detailNoteText) DOM.detailNoteText.textContent = queue.note || 'ไม่มีหมายเหตุ';
  }

  function updateStepper(step) {
    [DOM.stepItem1, DOM.stepItem2, DOM.stepItem3].forEach(item => {
      if (item) item.className = 'step-item';
    });
    if (DOM.stepLineBar1) DOM.stepLineBar1.className = 'step-line-bar';
    if (DOM.stepLineBar2) DOM.stepLineBar2.className = 'step-line-bar';

    if (step >= 1 && DOM.stepItem1) DOM.stepItem1.classList.add('completed');
    if (step === 2) {
      if (DOM.stepLineBar1) DOM.stepLineBar1.classList.add('active');
      if (DOM.stepItem2) DOM.stepItem2.classList.add('active');
    } else if (step >= 3) {
      if (DOM.stepLineBar1) DOM.stepLineBar1.classList.add('active');
      if (DOM.stepItem2) DOM.stepItem2.classList.add('completed');
      if (DOM.stepLineBar2) DOM.stepLineBar2.classList.add('active');
      if (DOM.stepItem3) DOM.stepItem3.classList.add('completed');
    }
  }

  // 7. NOTIFICATIONS
  function renderNotifications() {
    if (!DOM.notificationsContent) return;
    DOM.notificationsContent.innerHTML = AppState.notifications.map(n => `
      <div style="background: var(--pink-bg); padding: 8px 10px; border-radius: 8px; border: 1px solid var(--pink-border);">
        <div style="font-weight: 700; color: #111; display: flex; justify-content: space-between;">
          <span>${n.title}</span>
          <span style="font-size: 10px; color: var(--pink-text-muted);">${n.timeAgo}</span>
        </div>
        <div style="font-size: 11.5px; color: var(--pink-text-dark); margin-top: 2px;">${n.message}</div>
      </div>
    `).join('');
  }

  // 8. NAVIGATION (SPA TAB SWITCH)
  function switchTab(tabId) {
    AppState.currentTab = tabId;

    // สลับ View
    DOM.screenViews.forEach(v => v.classList.remove('active'));
    const target = document.getElementById(`screen-${tabId}`);
    if (target) target.classList.add('active');

    // อัปเดต Bottom Navigation Highlight
    DOM.navTabBtns.forEach(btn => {
      if (btn.getAttribute('data-tab') === tabId) {
        btn.classList.add('active');
        // เปลี่ยนไอคอนบ้านเป็นสีชมพูทึบ
        const homeIcon = btn.querySelector('.icon-home');
        if (homeIcon) {
          homeIcon.setAttribute('fill', '#E48697');
          homeIcon.setAttribute('stroke', '#E48697');
        }
      } else {
        btn.classList.remove('active');
        const homeIcon = btn.querySelector('.icon-home');
        if (homeIcon) {
          homeIcon.setAttribute('fill', 'none');
          homeIcon.setAttribute('stroke', '#1A1A1A');
        }
      }
    });

    // ปุ่มย้อนกลับ [<] แสดงเฉพาะเมื่ออยู่ในหน้า Booking
    if (tabId === 'booking') {
      DOM.btnBack.style.display = 'block';
    } else {
      DOM.btnBack.style.display = 'none';
    }

    if (tabId === 'my-queue') renderActiveQueue();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // 9. BOOKING FLOW (SCREEN 2)
  function startBooking(serviceId) {
    const srv = MockData.services.find(s => s.id === serviceId) || MockData.services[2];
    AppState.selectedService = srv;

    // อัปเดตการ์ดพรีวิวบริการด้านบนฟอร์ม
    if (DOM.inputServiceName) DOM.inputServiceName.value = srv.name;
    if (DOM.previewServiceImg) DOM.previewServiceImg.src = srv.imageSrc;
    if (DOM.previewServiceName) DOM.previewServiceName.textContent = srv.name;
    if (DOM.previewServicePrice) DOM.previewServicePrice.textContent = srv.priceText;

    // ล้างฟอร์ม
    resetForm();

    // แสดงหน้าฟอร์ม (2.1) ซ่อนหน้าตั๋ว (2.2)
    DOM.bookingFormSection.classList.add('active');
    DOM.bookingTicketSection.classList.remove('active');

    switchTab('booking');
  }

  function resetForm() {
    if (DOM.bookingForm) DOM.bookingForm.reset();
    clearErrors();
    // Default values
    if (DOM.selectTimeSlot) DOM.selectTimeSlot.selectedIndex = 1; // 11:00 - 12:00 น.
    if (DOM.selectBarber) DOM.selectBarber.selectedIndex = 1; // ช่างมิว
  }

  function clearErrors() {
    [DOM.errCustomerName, DOM.errTimeSlot, DOM.errBarber].forEach(el => {
      if (el) el.classList.remove('show');
    });
  }

  function validateForm() {
    let isValid = true;
    clearErrors();

    const name = DOM.inputCustomerName.value.trim();
    if (!name || name.length < 2) {
      if (DOM.errCustomerName) DOM.errCustomerName.classList.add('show');
      isValid = false;
    }

    if (!DOM.selectTimeSlot.value) {
      if (DOM.errTimeSlot) DOM.errTimeSlot.classList.add('show');
      isValid = false;
    }

    if (!DOM.selectBarber.value) {
      if (DOM.errBarber) DOM.errBarber.classList.add('show');
      isValid = false;
    }

    return isValid;
  }

  function handleBookingSubmit(e) {
    if (!validateForm()) {
      e.preventDefault();
      showToast('กรุณากรอกข้อมูลให้ครบถ้วน');
      return;
    }

    // หากเปิดผ่าน Web Server (XAMPP / http:) ให้ปล่อยฟอร์มส่งข้อมูลไปยัง process_booking.php
    if (window.location.protocol.startsWith('http')) {
      // ให้อัปเดตค่า inputServiceName ล่าสุดก่อน submit
      if (DOM.inputServiceName && AppState.selectedService) {
        DOM.inputServiceName.value = AppState.selectedService.name;
      }
      return; // ปล่อยให้ Browser ทำการ HTTP POST ตามปกติไปยัง process_booking.php
    }

    // กรณีเปิดผ่าน file:// โดยไม่ผ่าน Web Server ให้ใช้ Client-Side Mock SPA ต่อไป
    e.preventDefault();

    // สร้างหมายเลขคิวตามรูปขวา: BQ - 9112569 - 05
    const queueNo = 'BQ - 9112569 - 05';
    const srvName = AppState.selectedService ? AppState.selectedService.name : 'ทำสีผม';
    const barber = DOM.selectBarber.value || 'ช่างมิว';
    const rawTime = DOM.selectTimeSlot.value;
    const timeParts = rawTime ? rawTime.split('|') : ['9 พฤศจิกายน 2569', '11:00 - 12:00 น.'];
    const dateText = timeParts[0] ? timeParts[0].trim().replace('วันนี้ (9 พ.ย.)', '9 พฤศจิกายน 2569').replace('พรุ่งนี้ (10 พ.ย.)', '10 พฤศจิกายน 2569') : '9 พฤศจิกายน 2569';
    const timeText = timeParts[1] ? timeParts[1].trim() : '11:00 - 12:00 น.';

    const newQueue = {
      queueNumber: queueNo,
      customerName: DOM.inputCustomerName.value.trim(),
      serviceName: srvName,
      servicePrice: 'ราคาหน้าร้าน',
      barberName: barber,
      dateText: dateText,
      timeText: timeText,
      note: DOM.inputNote.value.trim() || '-',
      currentStep: 2, // รอคิวตามรูป
      statusText: 'รอคิว',
      bookedAt: 'เพิ่งจองสักครู่ (จำลอง)'
    };

    AppState.activeQueue = newQueue;

    // แสดงในหน้าบัตรคิว (Screen 2.2) ตามรูปขวา
    if (DOM.ticketQueueNumber) DOM.ticketQueueNumber.textContent = queueNo;
    if (DOM.ticketDateText) DOM.ticketDateText.textContent = dateText;
    if (DOM.ticketTimeText) DOM.ticketTimeText.textContent = timeText;
    if (DOM.ticketServiceName) DOM.ticketServiceName.textContent = srvName;
    if (DOM.ticketBarberName) DOM.ticketBarberName.textContent = barber;

    // สลับไปยังหน้าบัตรคิว (รูปขวา)
    DOM.bookingFormSection.classList.remove('active');
    DOM.bookingTicketSection.classList.add('active');

    showToast('ออกหมายเลขคิวสำเร็จ (Prototype)');
  }

  // 10. EVENT LISTENERS
  function setupEvents() {
    // Header & Logo
    if (DOM.brandLogo) {
      DOM.brandLogo.addEventListener('click', (e) => {
        e.preventDefault();
        switchTab('home');
      });
    }

    // ปุ่มย้อนกลับ [<]
    if (DOM.btnBack) {
      DOM.btnBack.addEventListener('click', () => {
        switchTab('home');
      });
    }

    // Bottom Navigation
    DOM.navTabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const tab = btn.getAttribute('data-tab');
        if (tab) switchTab(tab);
      });
    });

    // ปุ่ม [ จอง ] ในหน้าหลัก
    if (DOM.servicesCardStack) {
      DOM.servicesCardStack.addEventListener('click', (e) => {
        const bookBtn = e.target.closest('[data-action="book"]');
        if (bookBtn) {
          const srvId = bookBtn.getAttribute('data-service-id');
          startBooking(srvId);
        }
      });
    }

    // ฟอร์มกดยืนยัน (Screen 2.1)
    if (DOM.bookingForm) {
      DOM.bookingForm.addEventListener('submit', handleBookingSubmit);
    }

    // ปุ่ม [ เสร็จสิ้น ] ในหน้าบัตรคิว (Screen 2.2) -> ไปหน้า คิวของฉัน
    if (DOM.btnTicketFinish) {
      DOM.btnTicketFinish.addEventListener('click', () => {
        switchTab('my-queue');
      });
    }

    // Screen 3: ปุ่มเลือกวัน
    if (DOM.btnQuickToday) {
      DOM.btnQuickToday.addEventListener('click', () => setShopDate('d-1'));
    }
    if (DOM.btnQuickTomorrow) {
      DOM.btnQuickTomorrow.addEventListener('click', () => setShopDate('d-2'));
    }
    if (DOM.calendarStrip) {
      DOM.calendarStrip.addEventListener('click', (e) => {
        const pill = e.target.closest('.date-pill-item');
        if (pill) {
          const key = pill.getAttribute('data-key');
          setShopDate(key);
        }
      });
    }

    // Screen 4: Accordion
    if (DOM.accordionTrigger) {
      DOM.accordionTrigger.addEventListener('click', () => {
        const isShow = DOM.accordionPanel.classList.toggle('show');
        if (DOM.accordionArrow) {
          DOM.accordionArrow.textContent = isShow ? '▲' : '▼';
        }
      });
    }

    // Screen 4: เลื่อนคิว
    if (DOM.btnReschedule) {
      DOM.btnReschedule.addEventListener('click', () => openModal(DOM.modalReschedule));
    }
    if (DOM.btnConfirmReschedule) {
      DOM.btnConfirmReschedule.addEventListener('click', () => {
        const val = DOM.selectRescheduleTime.value;
        if (AppState.activeQueue && val) {
          const parts = val.split('|');
          AppState.activeQueue.dateText = parts[0] ? parts[0].trim() : '10 พ.ย. 2569';
          AppState.activeQueue.timeText = parts[1] ? parts[1].trim() : '10:00 - 11:00 น.';
          AppState.activeQueue.statusText = 'เลื่อนคิวแล้ว';
          renderActiveQueue();
          closeModal(DOM.modalReschedule);
          showToast('เลื่อนคิวเรียบร้อย (Prototype)');
        }
      });
    }

    // Screen 4: ยกเลิกคิว
    if (DOM.btnCancelQueue) {
      DOM.btnCancelQueue.addEventListener('click', () => openModal(DOM.modalCancelConfirm));
    }
    if (DOM.btnConfirmCancel) {
      DOM.btnConfirmCancel.addEventListener('click', () => {
        AppState.activeQueue = null;
        renderActiveQueue();
        closeModal(DOM.modalCancelConfirm);
        showToast('ยกเลิกคิวเรียบร้อย (Prototype)');
      });
    }

    // กระดิ่งแจ้งเตือน
    if (DOM.btnNotification) {
      DOM.btnNotification.addEventListener('click', () => {
        openModal(DOM.modalNotifications);
      });
    }

    // ปิด Modal ทั่วไป
    document.querySelectorAll('[data-action="close-modal"]').forEach(btn => {
      btn.addEventListener('click', () => {
        const modal = btn.closest('.modal-overlay');
        if (modal) closeModal(modal);
      });
    });

    // Real-time input validation
    if (DOM.inputCustomerName) {
      DOM.inputCustomerName.addEventListener('input', () => {
        if (DOM.inputCustomerName.value.trim().length >= 2) {
          DOM.errCustomerName.classList.remove('show');
        }
      });
    }
    if (DOM.selectTimeSlot) {
      DOM.selectTimeSlot.addEventListener('change', () => {
        if (DOM.selectTimeSlot.value) DOM.errTimeSlot.classList.remove('show');
      });
    }
    if (DOM.selectBarber) {
      DOM.selectBarber.addEventListener('change', () => {
        if (DOM.selectBarber.value) DOM.errBarber.classList.remove('show');
      });
    }
  }

  // Helpers
  function openModal(modalEl) {
    if (modalEl) modalEl.classList.add('show');
  }

  function closeModal(modalEl) {
    if (modalEl) modalEl.classList.remove('show');
  }

  function showToast(msg) {
    if (!DOM.toastBox) return;
    DOM.toastBox.textContent = msg;
    DOM.toastBox.classList.add('show');
    setTimeout(() => {
      DOM.toastBox.classList.remove('show');
    }, 2500);
  }

  // Start app
  init();
});
