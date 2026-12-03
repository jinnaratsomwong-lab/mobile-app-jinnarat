/**
 * MOCK DATA FOR BARBER QUEUE WEB APPLICATION (PASTEL PINK THEME)
 * -------------------------------------------------------------
 * หมายเหตุสำคัญ (Prototype Notice):
 * ข้อมูลทั้งหมดในไฟล์นี้เป็น "ข้อมูลจำลอง (Mock Data)" สำหรับแสดงผลบน Frontend เท่านั้น
 * ไม่มีการเชื่อมต่อฐานข้อมูล (Database) หรือ Backend API จริงแต่อย่างใด
 * -------------------------------------------------------------
 */

const MockData = {
  // ข้อมูลร้านและผู้ใช้จำลอง
  currentUser: {
    name: 'คุณสมชาย ใจดี',
    phone: '081-XXX-5678',
    role: 'customer'
  },

  // 1. รายการบริการ 4 ประเภทตามรูปภาพต้นฉบับ
  services: [
    {
      id: 'srv-1',
      name: 'ตัดผม',
      category: 'Haircut',
      priceText: 'ราคาหน้าร้าน',
      estimatedPrice: '250 - 350 บาท',
      duration: '45 นาที',
      description: 'ตัดแต่งทรงผมสไตล์โมเดิร์นและวินเทจ พร้อมสระเซ็ต',
      imageSrc: 'images/service-cut.png'
    },
    {
      id: 'srv-2',
      name: 'สระ + ไดร์',
      category: 'Wash & Style',
      priceText: 'ราคาหน้าร้าน',
      estimatedPrice: '150 - 200 บาท',
      duration: '30 นาที',
      description: 'ทำความสะอาดหนังศีรษะ นวดผ่อนคลาย และไดร์จัดทรง',
      imageSrc: 'images/service-wash.png'
    },
    {
      id: 'srv-3',
      name: 'ทำสีผม',
      category: 'Hair Coloring',
      priceText: 'ราคาหน้าร้าน',
      estimatedPrice: '800 - 1,500 บาท',
      duration: '90 นาที',
      description: 'เปลี่ยนสีผมแฟชั่น ปิดผมขาว พร้อมทรีตเมนต์บำรุงเส้นผม',
      imageSrc: 'images/service-color.png'
    },
    {
      id: 'srv-4',
      name: 'โกนหนวด',
      category: 'Shave & Beard',
      priceText: 'ราคาหน้าร้าน',
      estimatedPrice: '120 - 180 บาท',
      duration: '25 นาที',
      description: 'โกนหนวดแต่งเคราแบบคลาสสิก พร้อมประคบผ้าร้อนสไตล์บาร์เบอร์',
      imageSrc: 'images/service-shave.png'
    }
  ],

  // 2. รายชื่อช่างตัดผม
  barbers: [
    { id: 'b-1', name: 'ช่างมิว', specialty: 'ออกแบบทรงผม & ทำสีแฟชั่น' },
    { id: 'b-2', name: 'ช่างท็อป', specialty: 'วินเทจคลาสสิก & โกนหนวด' },
    { id: 'b-3', name: 'ช่างนนท์', specialty: 'เซ็ตผมโมเดิร์น & ดัดวอลลุ่ม' }
  ],

  // 3. วันที่สำหรับตารางคิวร้าน (Screen 3: Calendar Strip)
  calendarDates: [
    { key: 'd-1', label: 'วันนี้', dayOfWeek: 'พ.', dateText: '9 พ.ย.', fullDate: '9 พฤศจิกายน 2569', isToday: true },
    { key: 'd-2', label: 'พรุ่งนี้', dayOfWeek: 'พฤ.', dateText: '10 พ.ย.', fullDate: '10 พฤศจิกายน 2569', isTomorrow: true },
    { key: 'd-3', label: '', dayOfWeek: 'ศ.', dateText: '11 พ.ย.', fullDate: '11 พฤศจิกายน 2569' },
    { key: 'd-4', label: '', dayOfWeek: 'ส.', dateText: '12 พ.ย.', fullDate: '12 พฤศจิกายน 2569' },
    { key: 'd-5', label: '', dayOfWeek: 'อา.', dateText: '13 พ.ย.', fullDate: '13 พฤศจิกายน 2569' }
  ],

  // 4. ช่วงเวลาและสถานะคิวร้าน (Screen 3: Time Slot Status) โทนสีชมพูพาสเทล
  shopSlotsByDate: {
    'd-1': [
      { id: 't-09', time: '09:00 - 10:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-10', time: '10:00 - 11:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-11', time: '11:00 - 12:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-13', time: '13:00 - 14:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-15', time: '15:00 - 16:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-17', time: '17:00 - 18:00 น.', status: 'available', label: 'ว่าง' }
    ],
    'd-2': [
      { id: 't-09', time: '09:00 - 10:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-10', time: '10:00 - 11:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-11', time: '11:00 - 12:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-13', time: '13:00 - 14:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-15', time: '15:00 - 16:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-17', time: '17:00 - 18:00 น.', status: 'busy', label: 'แน่น' }
    ],
    'd-3': [
      { id: 't-09', time: '09:00 - 10:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-10', time: '10:00 - 11:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-11', time: '11:00 - 12:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-13', time: '13:00 - 14:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-15', time: '15:00 - 16:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-17', time: '17:00 - 18:00 น.', status: 'busy', label: 'แน่น' }
    ],
    'd-4': [
      { id: 't-09', time: '09:00 - 10:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-10', time: '10:00 - 11:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-11', time: '11:00 - 12:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-13', time: '13:00 - 14:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-15', time: '15:00 - 16:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-17', time: '17:00 - 18:00 น.', status: 'busy', label: 'แน่น' }
    ],
    'd-5': [
      { id: 't-09', time: '09:00 - 10:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-10', time: '10:00 - 11:00 น.', status: 'busy', label: 'แน่น' },
      { id: 't-11', time: '11:00 - 12:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-13', time: '13:00 - 14:00 น.', status: 'available', label: 'ว่าง' },
      { id: 't-15', time: '15:00 - 16:00 น.', status: 'full', label: 'เต็ม' },
      { id: 't-17', time: '17:00 - 18:00 น.', status: 'available', label: 'ว่าง' }
    ]
  },

  // 5. ตัวเลือกเวลาสำหรับฟอร์มจองคิว
  bookingTimeOptions: [
    { value: 'วันนี้ (9 พ.ย.) | 11:00 - 12:00 น.', label: '9 พ.ย. 2569 | 11:00 - 12:00 น.', available: true },
    { value: 'วันนี้ (9 พ.ย.) | 17:00 - 18:00 น.', label: '9 พ.ย. 2569 | 17:00 - 18:00 น.', available: true },
    { value: 'พรุ่งนี้ (10 พ.ย.) | 09:00 - 10:00 น.', label: '10 พ.ย. 2569 | 09:00 - 10:00 น.', available: true },
    { value: 'พรุ่งนี้ (10 พ.ย.) | 10:00 - 11:00 น.', label: '10 พ.ย. 2569 | 10:00 - 11:00 น.', available: true },
    { value: 'พรุ่งนี้ (10 พ.ย.) | 13:00 - 14:00 น.', label: '10 พ.ย. 2569 | 13:00 - 14:00 น.', available: true }
  ],

  // 6. ข้อมูลคิวเริ่มต้นตามรูปที่ 3: BQ - 9112569 - 05
  initialActiveQueue: {
    queueNumber: 'BQ - 9112569 - 05',
    customerName: 'คุณสมชาย ใจดี',
    serviceName: 'ทำสีผม',
    servicePrice: 'ราคาหน้าร้าน',
    barberName: 'ช่างมิว',
    dateText: '9 พฤศจิกายน 2569',
    timeText: '11:00 - 12:00 น.',
    note: '',
    currentStep: 2, // รอคิว
    statusText: 'รอคิว',
    bookedAt: '09/11/2569 09:15 น.'
  },

  // 7. แจ้งเตือนจำลอง
  notifications: [
    {
      id: 'notif-1',
      title: 'ใกล้ถึงคิวของคุณแล้ว!',
      message: 'คิวของคุณ (BQ - 9112569 - 05) กำลังจะถึงเวลาในอีก 15 นาที กรุณาเตรียมตัวเข้ารับบริการที่ร้าน',
      timeAgo: '5 นาทีที่แล้ว',
      isUnread: true
    },
    {
      id: 'notif-2',
      title: 'ยืนยันการจองคิวสำเร็จ',
      message: 'ระบบจำลองได้ออกหมายเลขคิว BQ - 9112569 - 05 สำหรับบริการ ทำสีผม กับช่างมิว เรียบร้อยแล้ว',
      timeAgo: '1 ชั่วโมงที่แล้ว',
      isUnread: false
    }
  ]
};
