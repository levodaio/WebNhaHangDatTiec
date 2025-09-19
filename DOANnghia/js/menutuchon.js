let menuData = []; // Biến lưu trữ các món ăn từ server

// Hàm để lấy dữ liệu món ăn từ server
function initMenuData() {
    fetch('getMenuData.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Không thể kết nối server');
            }
            return response.json();
        })
        .then(data => {
            console.log('Dữ liệu món ăn:', data); // Log dữ liệu nhận được
            if (!data || data.length === 0) {
                throw new Error('Không có món ăn từ server');
            }
            menuData = data; // Lưu dữ liệu vào biến menuData
            displayMenuItems(data); // Hiển thị món ăn
        })
        .catch(error => {
            console.error('Lỗi khi tải món ăn:', error);
            const popupContent = document.getElementById('popupContent');
            popupContent.innerHTML = '<p>Không có món ăn để hiển thị.</p>';
        });
}

// Hàm hiển thị các món ăn lên giao diện
function displayMenuItems(menuItems) {
    const popupContent = document.getElementById('popupContent');
    if (!popupContent) {
        console.error('Không tìm thấy phần tử popupContent');
        return;
    }

    popupContent.innerHTML = ''; // Xóa nội dung cũ

    // Duyệt qua từng món ăn và hiển thị lên giao diện
    menuItems.forEach(item => {
        const itemDiv = document.createElement('div');
        itemDiv.classList.add('menu-item');

        itemDiv.innerHTML = `
           <input type="checkbox" id="item-${item.id}" data-price="${item.price}" 
                onclick="toggleItemSelection(${item.id}, '${item.name}', ${item.price})">
            <label for="item-${item.id}">
                ${item.name} - ${Number(item.price).toLocaleString('vi-VN')} đ
            </label>
        `;
        popupContent.appendChild(itemDiv);
    });

    console.log('Danh sách món ăn đã được hiển thị');
}

// Biến lưu trữ các món ăn đã chọn
let customMenuItems = [];

// Hàm xử lý khi người dùng chọn món
function toggleItemSelection(id, name, price) {
    const itemIndex = customMenuItems.findIndex(item => item.id === id);

    if (itemIndex === -1) {
        // Nếu chưa chọn, thêm món vào danh sách
        customMenuItems.push({ id, name, price: Number(price) });
    } else {
        // Nếu đã chọn, bỏ món ra khỏi danh sách
        customMenuItems.splice(itemIndex, 1);
    }

    // Cập nhật lại danh sách món ăn đã chọn và tổng tiền
    updateCustomMenu();
    updateTotal();
}

// Hàm cập nhật danh sách món ăn đã chọn và tổng tiền
// Hàm cập nhật danh sách món ăn đã chọn và hiển thị menu tự chọn
function updateCustomMenu() {
    const menuItemsContainer = document.getElementById('customMenuItems');
    const totalElement = document.getElementById('customMenuTotal');

    if (!menuItemsContainer || !totalElement) {
        console.error('Không tìm thấy phần tử danh sách món ăn hoặc tổng tiền');
        return;
    }

    // Xóa danh sách cũ
    menuItemsContainer.innerHTML = '';

    // Thêm các món ăn đã chọn vào danh sách
    let totalPrice = 0;
    if (customMenuItems.length === 0) {
        menuItemsContainer.innerHTML = '<p>Không có món ăn nào trong menu tự chọn.</p>';
    } else {
        customMenuItems.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.classList.add('custom-menu-item');
            itemDiv.innerHTML = `
                <span>${item.name} - ${item.price.toLocaleString('vi-VN')} đ</span>
            `;
            menuItemsContainer.appendChild(itemDiv);
            totalPrice += item.price;
        });
    }

    // Cập nhật tổng tiền
    totalElement.innerText = `Tổng tiền: ${totalPrice.toLocaleString('vi-VN')} đ`;
}

// Hàm hiển thị popup để chọn món
function showMenuPopup() {
    document.querySelector('.overlay-menu').style.display = 'block';
    document.querySelector('.popup-menu').style.display = 'block';
}

// Hàm đóng popup khi chọn xong món
function hideMenuPopup() {
    document.querySelector('.overlay-menu').style.display = 'none';
    document.querySelector('.popup-menu').style.display = 'none';
}


// Hàm cập nhật tổng tiền món tự chọn
function updateCustomTotal() {
    const checkboxes = document.querySelectorAll('input[name="custom_dishes[]"]:checked');
    let total = 0;

    checkboxes.forEach(checkbox => {
        total += parseFloat(checkbox.dataset.price);
    });

    const totalElement = document.getElementById('custom-total');
    if (totalElement) {
        totalElement.innerText = total.toLocaleString('vi-VN') + " đ";
    }
}

// Hàm cập nhật tổng tiền
function updateTotal() {
    const menuSelect = document.getElementById('menuSelect');
    const quantityInput = document.getElementById('quantity');
    const totalElement = document.getElementById('total-price');

    if (!menuSelect || !quantityInput || !totalElement) {
        console.error('HTML elements are missing!');
        return;
    }

    const totals = JSON.parse(menuSelect.dataset.totals || '{}');
    const selectedValue = menuSelect.value;

    let customMenuTotal = 0;
    if (selectedValue === 'customMenu') {
        customMenuItems.forEach(item => {
            customMenuTotal += item.price;
        });
    }

    const menuTotal = selectedValue === 'customMenu' ? customMenuTotal : (totals[selectedValue] || 0);
    const quantity = parseInt(quantityInput.value) || 1;
    const total = menuTotal * quantity;

    totalElement.innerText = total.toLocaleString('vi-VN') + " đ";

    console.log({
        selectedMenu: selectedValue,
        menuTotal: menuTotal,
        customMenuItems: customMenuItems,
        quantity: quantity,
        total: total
    });
}

// Hàm thêm danh sách món tự chọn vào form trước khi submit
function appendCustomMenuToForm(form) {
    customMenuItems.forEach(item => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'custom_menu[]';
        input.value = item.id;
        form.appendChild(input);
    });
}

window.onload = function() {
    initMenuData();

    const orderForm = document.querySelector('form');
    if (orderForm) {
        orderForm.addEventListener('submit', function () {
            appendCustomMenuToForm(orderForm);
        });
    }
};


// Hiển thị thông báo khi có trong DOM
document.addEventListener('DOMContentLoaded', () => {
    const notification = document.getElementById('notification');
    const overlay = document.getElementById('overlay');

    if (notification) {
        // Hiển thị thông báo và overlay
        notification.classList.add('show');
        overlay.style.display = 'block';

        // Tự động ẩn thông báo sau 5 giây
        setTimeout(() => {
            notification.classList.remove('show'); // Gỡ lớp hiển thị
            notification.style.opacity = '0'; // Làm mờ dần
            overlay.style.display = 'none'; // Ẩn overlay

            setTimeout(() => {
                if (notification) notification.remove(); // Xóa thông báo khỏi DOM
                if (overlay) overlay.remove(); // Xóa overlay khỏi DOM
            }, 500); // Đợi hiệu ứng hoàn tất
        }, 3000);
    }
});


// Đảm bảo dichvu_id là một biến toàn cục
function updateSanhs() {
    const guestCount = document.getElementById('quantity').value;  // Lấy giá trị số khách

    // Gửi yêu cầu AJAX đến server để lấy danh sách sảnh theo số khách
    fetch(`dathang.php?dichvu_id=${dichvu_id}&guest_count=${guestCount}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Không thể kết nối server');
            }
            return response.text(); // Lấy dữ liệu dưới dạng văn bản thuần túy
        })
        .then(data => {
            console.log('Dữ liệu trả về:', data);  // Log dữ liệu nhận được từ server

            try {
                // Kiểm tra dữ liệu trả về có phải JSON không
                const jsonData = JSON.parse(data);  // Chuyển đổi thành JSON

                const sanhSelect = document.getElementById('sanhSelect');
                sanhSelect.innerHTML = '<option value="">-- Chọn sảnh --</option>';  // Xóa các sảnh cũ

                if (jsonData.length > 0) {
                    jsonData.forEach(sanh => {
                        const option = document.createElement('option');
                        option.value = sanh.sanh_id;
                        option.textContent = sanh.ten_sanh;
                        sanhSelect.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Không có sảnh phù hợp';
                    sanhSelect.appendChild(option);
                }
            } catch (error) {
                console.error('Lỗi khi phân tích JSON:', error);
                const sanhSelect = document.getElementById('sanhSelect');
                sanhSelect.innerHTML = '<option value="">Lỗi khi tải danh sách sảnhhhhhh</option>';  // Hiển thị lỗi cho người dùng
            }
        })
        .catch(error => {
            console.error('Lỗi khi tải danh sách sảnh:', error);
            const sanhSelect = document.getElementById('sanhSelect');
            sanhSelect.innerHTML = '<option value="">Không thể tải sảnh</option>';  // Hiển thị thông báo lỗi cho người dùng
        });
}

// Gọi hàm updateSanhs khi số lượng khách thay đổi
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('quantity').addEventListener('input', updateSanhs);
});