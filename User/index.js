    
// navbar ตอนเลื่อนลงมา
    const defaultNav = document.getElementById('default-navbar');
    const fixedNav = document.getElementById('fixed-navbar');
    const topBarHeight = 66; // ความสูงของ Top Bar (h-[66px])

    function handleScroll() {
        // window.scrollY คือระยะที่ผู้ใช้เลื่อนหน้าจอลงมา
        if (window.scrollY > topBarHeight) {
            // เลื่อนลงเกิน Top Bar แล้ว: ซ่อน Default, แสดง Fixed
            defaultNav.classList.add('hidden');
            fixedNav.classList.remove('hidden');
        } else {
            // ยังไม่เลื่อน หรือเลื่อนกลับขึ้นไป: แสดง Default, ซ่อน Fixed
            defaultNav.classList.remove('hidden');
            fixedNav.classList.add('hidden');
        }
    }

    // เรียกใช้ฟังก์ชัน handleScroll ทุกครั้งที่มีการเลื่อนหน้าจอ
    window.addEventListener('scroll', handleScroll);

    // เรียกใช้ครั้งแรกเมื่อโหลดหน้า เพื่อตรวจสอบตำแหน่งเริ่มต้น
    handleScroll();

    document.addEventListener('DOMContentLoaded', () => {
    const decrementBtn = document.getElementById('decrement-btn');
    const incrementBtn = document.getElementById('increment-btn');
    const quantityDisplay = document.getElementById('quantity-display');
    
    // กำหนดค่าเริ่มต้นและขีดจำกัด
    const minQuantity = 1;
    const maxQuantity = 100;

// เพิ่มลดจำนวนสินค้า
    function updateQuantity(delta) {
        let currentQuantity = parseInt(quantityDisplay.value);
        let newQuantity = currentQuantity + delta;

        // ตรวจสอบให้อยู่ในช่วงที่กำหนด
        if (newQuantity >= minQuantity && newQuantity <= maxQuantity) {
            quantityDisplay.value = newQuantity;
        }
        
        // ปิดใช้งานปุ่มลบ ถ้าถึงค่าต่ำสุดแล้ว
        decrementBtn.disabled = newQuantity <= minQuantity;
        // ปิดใช้งานปุ่มบวก ถ้าถึงค่าสูงสุดแล้ว
        incrementBtn.disabled = newQuantity >= maxQuantity;
    }

    // Event Listener สำหรับปุ่มลด
    decrementBtn.addEventListener('click', () => {
        updateQuantity(-1);
    });

    // Event Listener สำหรับปุ่มเพิ่ม
    incrementBtn.addEventListener('click', () => {
        updateQuantity(1);
    });
    
    // เรียกใช้ครั้งแรกเพื่อตั้งค่าปุ่ม disabled ให้ถูกต้อง
    updateQuantity(0);
    });
// เลื่อน logo ยาว
    const swiper = new Swiper('.swiper', {

    speed: 1100,
    loop: true,
    autoplay: { delay: 6000},
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });


//เพิ่มลด จำนวนสินค้า
    document.addEventListener('DOMContentLoaded', () => {

    // ---------------------------------------------
    // 1. ฟังก์ชันหลักสำหรับเพิ่ม/ลดจำนวน
    // ---------------------------------------------
    function updateQuantity(inputId, change) {
        const inputElement = document.getElementById(inputId);
        
        if (!inputElement) {
            console.error(`Input element with ID ${inputId} not found.`);
            return;
        }

        let currentValue = parseInt(inputElement.value);
        let min = parseInt(inputElement.min) || 1; // ค่าต่ำสุดคือ 1 ถ้าไม่ได้กำหนด

        // คำนวณค่าใหม่
        let newValue = currentValue + change;

        // ตรวจสอบไม่ให้ต่ำกว่าค่าต่ำสุดที่กำหนด (min)
        if (newValue < min) {
            newValue = min;
        }

        // อัพเดตค่าในช่อง input
        inputElement.value = newValue;

        // TODO: ในการทำงานจริง ต้องเรียกฟังก์ชันคำนวณราคารวม (Total Price) ที่นี่
        // เช่น calculateCartTotals(); 
    }

    // ---------------------------------------------
    // 2. การผูก Event Listener เข้ากับปุ่ม + และ -
    // ---------------------------------------------
    
    // ดึงปุ่มทั้งหมดที่มี class 'plus-btn' (ปุ่มเพิ่ม)
    const plusButtons = document.querySelectorAll('.plus-btn');
    
    // ดึงปุ่มทั้งหมดที่มี class 'minus-btn' (ปุ่มลด)
    const minusButtons = document.querySelectorAll('.minus-btn');

    // ผูก Event Listener เข้ากับปุ่มเพิ่ม (+)
    plusButtons.forEach(button => {
        button.addEventListener('click', () => {
            // ดึง ID ของ input ที่เกี่ยวข้องจาก data-input-id
            const inputId = button.getAttribute('data-input-id');
            updateQuantity(inputId, 1); // เพิ่มจำนวน 1
        });
    });

    // ผูก Event Listener เข้ากับปุ่มลด (-)
    minusButtons.forEach(button => {
        button.addEventListener('click', () => {
            // ดึง ID ของ input ที่เกี่ยวข้องจาก data-input-id
            const inputId = button.getAttribute('data-input-id');
            updateQuantity(inputId, -1); // ลดจำนวน 1
        });
    });
});
