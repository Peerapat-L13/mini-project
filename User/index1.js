        const defaultNav = document.getElementById('default-navbar');
        const fixedNav = document.getElementById('fixed-navbar');
        const topBarHeight = 66;

        function handleScroll() {
            if (window.scrollY > topBarHeight) {
                defaultNav.classList.add('opacity-0');
                defaultNav.classList.remove('opacity-100');

                fixedNav.classList.add('opacity-100', 'translate-y-0');
                fixedNav.classList.remove('opacity-0', '-translate-y-full');
            } else {
                defaultNav.classList.add('opacity-100');
                defaultNav.classList.remove('opacity-0');

                fixedNav.classList.add('opacity-0', '-translate-y-full');
                fixedNav.classList.remove('opacity-100', 'translate-y-0');
            }
        }

        window.addEventListener('scroll', handleScroll);
        handleScroll();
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
