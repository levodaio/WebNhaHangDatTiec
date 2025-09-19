const listImages = document.querySelector('.list-images'); // Sửa lại đúng tên của lớp
const imgs = document.querySelectorAll('.gallery-image'); 
const btnLeft = document.querySelector('.btn-left');
const btnRight = document.querySelector('.btn-right');

const length = imgs.length;
let current = 0;

// Hàm chuyển hình ảnh
const handleChangeSlide = () => {
    const width = imgs[0].offsetWidth; // Lấy chiều rộng của ảnh đầu tiên

    // Kiểm tra vị trí ảnh cuối và quay lại ảnh đầu
    if (current === length - 1) {
        current = 0;
        listImages.style.transform = `translateX(0px)`;
    } else { 
        current++;
        listImages.style.transform = `translateX(${width * -current}px)`;
    }
};

// Lặp tự động sau mỗi 4 giây
let handleEventChangeSlide = setInterval(handleChangeSlide, 4000);

// Sự kiện khi bấm nút phải
btnRight.addEventListener('click', () => {
    clearInterval(handleEventChangeSlide); 
    handleChangeSlide();
    handleEventChangeSlide = setInterval(handleChangeSlide, 4000); 
});

// Sự kiện khi bấm nút trái
btnLeft.addEventListener('click', () => {
    clearInterval(handleEventChangeSlide);

    if (current === 0) {
        current = length - 1;
        const width = imgs[0].offsetWidth;
        listImages.style.transform = `translateX(${width * -current}px)`;
    } else {
        current--;
        const width = imgs[0].offsetWidth;
        listImages.style.transform = `translateX(${width * -current}px)`;
    }
    
    handleEventChangeSlide = setInterval(handleChangeSlide, 4000);
});
