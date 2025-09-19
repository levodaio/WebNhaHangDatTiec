// Các biến và danh sách món ăn
const birthdayCustomMenuBox = document.getElementById('birthdayCustomMenuBox');
const birthdayCustomMenuTotal = document.getElementById('birthdayCustomMenuTotal');
const birthdayBookingTotal = document.getElementById('birthdayBookingTotal');
let customTotalBirthday = 0;

const menuXItems = [
    { name: 'Trà chanh mật ong', price: 25000 },
    { name: 'Salad rau củ', price: 30000 },
    { name: 'Burger vị bò', price: 30000 }
];
const menuYItems = [
    { name: 'Lẩu nấm', price: 45000 },
    { name: 'Cocktail trái cây', price: 23000 },
    { name: 'Cà phê sữa', price: 20000 }
];

const menuItemsBirthday = [
    { name: 'Trà chanh mật ong', price: 25000, selected: false },
    { name: 'Salad rau củ', price: 30000, selected: false },
    { name: 'Burger vị bò', price: 30000, selected: false },
    { name: 'Lẩu nấm', price: 45000, selected: false },
    { name: 'Cocktail trái cây', price: 23000, selected: false },
    { name: 'Cà phê sữa', price: 20000, selected: false },
    { name: 'Nước cam', price: 20000, selected: false },
    { name: 'Bánh mì thịt', price: 15000, selected: false },
    { name: 'Xôi gấc', price: 35000, selected: false },
    { name: 'Bánh bao chay', price: 10000, selected: false }
];

// Hiển thị popup chọn món
function showBirthdayMenuPopup() {
    const birthdayPopupContent = document.getElementById('birthdayPopupContent');
    birthdayPopupContent.innerHTML = ''; 
    menuItemsBirthday.forEach((item, index) => {
        const itemElement = document.createElement('div');
        itemElement.className = 'birthday-popup-item';
        itemElement.innerHTML = `
            <span>${item.name} - ${item.price.toLocaleString()} đ</span>
            <input type="checkbox" id="birthday-item-${index}" ${item.selected ? 'checked' : ''} onchange="toggleBirthdayItem(${index})">
        `;
        birthdayPopupContent.appendChild(itemElement);
    });

    document.querySelector('.birthday-overlay-menu').style.display = 'flex';
    document.querySelector('.birthday-popup-menu').style.display = 'block';
}

// Ẩn popup chọn món
function hideBirthdayMenuPopup() {
    document.querySelector('.birthday-popup-menu').style.display = 'none';
    document.querySelector('.birthday-overlay-menu').style.display = 'none';
}

// Thay đổi trạng thái món ăn
function toggleBirthdayItem(index) {
    menuItemsBirthday[index].selected = !menuItemsBirthday[index].selected;
    updateBirthdayTotal();
}

// Cập nhật tổng tiền cho thực đơn tùy chọn
function updateBirthdayTotal() {
    customTotalBirthday = menuItemsBirthday.reduce((total, item) => item.selected ? total + item.price : total, 0);
    birthdayCustomMenuTotal.innerText = `Tổng tiền: ${customTotalBirthday.toLocaleString()} đ`;
}

// Cập nhật thực đơn đã chọn
function updateBirthdayCustomMenu() {
    const birthdayCustomMenuEntries = document.getElementById('birthdayCustomMenuEntries');
    birthdayCustomMenuEntries.innerHTML = '';
    menuItemsBirthday.forEach(item => {
        if (item.selected) {
            const menuItem = document.createElement('div');
            menuItem.className = 'birthday-menu-entry';
            menuItem.innerHTML = `<span><img src="images/checked.png" alt="checked icon"> ${item.name}</span><span>${item.price.toLocaleString()} đ</span>`;
            birthdayCustomMenuEntries.appendChild(menuItem);
        }
    });
    hideBirthdayMenuPopup();
    updateBirthdayOrderTotal();
}

// Cập nhật tổng tiền đơn hàng và các món ăn cho Menu X hoặc Menu Y
function updateBirthdayOrderTotal() {
    const menuChoice = document.getElementById('birthday-menu-choice').value;
    const guestCount = parseInt(document.getElementById('birthday-guest-count').value) || 1;
    let baseTotal = 0;

    if (menuChoice === 'menuX') {
        baseTotal = 135000;
    } else if (menuChoice === 'menuY') {
        baseTotal = 250000;
    } else if (menuChoice === 'birthdayCustomMenu') {
        baseTotal = customTotalBirthday;
    }
    
    const totalCost = baseTotal * guestCount;
    birthdayBookingTotal.innerText = `Tổng tiền: ${totalCost.toLocaleString()} đ`;
}

// Đặt hàng và hiển thị thông tin đơn hàng
function placeBirthdayOrder() {
    const guestCount = document.getElementById('birthday-guest-count').value;
    const eventTime = document.getElementById('birthday-date').value;
    const remarks = document.getElementById('birthday-remarks').value;
    const total = birthdayBookingTotal.innerText.split(": ")[1];
    const menuChoice = document.getElementById('birthday-menu-choice').value;

    if (!guestCount || !eventTime || total === '0 đ') {
        alert('Vui lòng điền đầy đủ thông tin và chọn ít nhất một món ăn.');
        return;
    }

    document.getElementById('birthdayPopupQuantity').innerText = guestCount;
    document.getElementById('birthdayPopupDateTime').innerText = new Date(eventTime).toLocaleString("vi-VN");
    document.getElementById('birthdayPopupNote').innerText = remarks || "Không có";
    document.getElementById('birthdayPopupSubTotal').innerText = total;

    const birthdayPopupMenu = document.getElementById('birthdayPopupMenu');
    birthdayPopupMenu.innerHTML = '';
    let selectedItems = [];

    if (menuChoice === 'menuX') {
        selectedItems = menuXItems;
    } else if (menuChoice === 'menuY') {
        selectedItems = menuYItems;
    } else {
        selectedItems = menuItemsBirthday.filter(item => item.selected);
    }

    selectedItems.forEach(item => {
        const menuItem = document.createElement('div');
        menuItem.className = 'birthday-menu-entry';
        menuItem.innerHTML = `${item.name} - ${item.price.toLocaleString()} đ`;
        birthdayPopupMenu.appendChild(menuItem);
    });

    document.querySelector('.birthday-overlay').style.display = 'block';
    document.querySelector('.birthday-popup').style.display = 'block';
}

// Ẩn popup đơn hàng
function hideBirthdayOrderPopup() {
    document.querySelector('.birthday-overlay').style.display = 'none';
    document.querySelector('.birthday-popup').style.display = 'none';
}

// Xử lý thay đổi lựa chọn menu
function handleBirthdayMenuChange() {
    updateBirthdayOrderTotal();
}

document.getElementById('birthday-guest-count').addEventListener('input', updateBirthdayOrderTotal);
