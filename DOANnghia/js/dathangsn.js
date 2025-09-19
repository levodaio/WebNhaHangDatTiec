const customMenuBoxAlt = document.getElementById('customMenuBoxAlt');
const customMenuTotalAlt = document.getElementById('customMenuTotalAlt');
const bookingTotal = document.getElementById('bookingTotal');
let customTotalAlt = 0;
let perPersonTotalAlt = 0;

// Danh sách món ăn cho Menu A và Menu B
const menuAItems = [
    { name: 'Trà chanh muối', price: 25000 },
    { name: 'Salad củ quả', price: 30000 },
    { name: 'Burger vị bò', price: 30000 }
];
const menuBItems = [
    { name: 'Lẩu hải sản', price: 45000 },
    { name: 'Cocktail dâu tây', price: 23000 },
    { name: 'Cà phê sữa', price: 20000 }
];

// Danh sách món ăn cho thực đơn tự chọn
const menuItemsAlt = [
    { name: 'Trà chanh muối', price: 25000, selected: false },
    { name: 'Salad củ quả', price: 30000, selected: false },
    { name: 'Burger vị bò', price: 30000, selected: false },
    { name: 'Lẩu hải sản', price: 45000, selected: false },
    { name: 'Cocktail dâu tây', price: 23000, selected: false },
    { name: 'Cà phê sữa', price: 20000, selected: false },
    { name: 'Sinh tố xoài', price: 30000, selected: false },
    { name: 'Bánh mì thịt', price: 15000, selected: false },
    { name: 'Xôi gà', price: 35000, selected: false },
    { name: 'Bánh bao', price: 10000, selected: false }
];

// Hiển thị popup chọn món
function showMenuPopupAlt() {
    const popupContentAlt = document.getElementById('popupContentAlt');
    popupContentAlt.innerHTML = ''; 
    menuItemsAlt.forEach((item, index) => {
        const itemElement = document.createElement('div');
        itemElement.className = 'popup-item-alt';
        itemElement.innerHTML = `
            <span>${item.name} - ${item.price.toLocaleString()} đ</span>
            <input type="checkbox" id="item-${index}" ${item.selected ? 'checked' : ''} onchange="toggleItemAlt(${index})">
        `;
        popupContentAlt.appendChild(itemElement);
    });

    document.querySelector('.overlay-menu-alt').style.display = 'flex';
    document.querySelector('.popup-menu-alt').style.display = 'block';
}

// Ẩn popup chọn món
function hideMenuPopupAlt() {
    document.querySelector('.popup-menu-alt').style.display = 'none';
    document.querySelector('.overlay-menu-alt').style.display = 'none';
}

// Thay đổi trạng thái món ăn
function toggleItemAlt(index) {
    menuItemsAlt[index].selected = !menuItemsAlt[index].selected;
    updateTotalAlt();
}

// Cập nhật tổng tiền cho thực đơn tùy chọn
function updateTotalAlt() {
    customTotalAlt = menuItemsAlt.reduce((total, item) => item.selected ? total + item.price : total, 0);
    customMenuTotalAlt.innerText = `Tổng tiền: ${customTotalAlt.toLocaleString()} đ`;
}

// Cập nhật thực đơn đã chọn
function updateCustomMenuAlt() {
    const customMenuEntriesAlt = document.getElementById('customMenuEntriesAlt');
    customMenuEntriesAlt.innerHTML = '';
    menuItemsAlt.forEach(item => {
        if (item.selected) {
            const menuItem = document.createElement('div');
            menuItem.className = 'menu-entry';
            menuItem.innerHTML = `<span><img src="images/checked.png" alt="checked icon"> ${item.name}</span><span>${item.price.toLocaleString()} đ</span>`;
            customMenuEntriesAlt.appendChild(menuItem);
        }
    });
    hideMenuPopupAlt();
    updateOrderTotalAlt();
}

// Cập nhật tổng tiền đơn hàng và các món ăn cho Menu A hoặc Menu B
function updateOrderTotalAlt() {
    const menuChoice = document.getElementById('menuChoice').value;
    const quantity = parseInt(document.getElementById('people-count').value) || 1;
    let baseTotal = 0;

    if (menuChoice === 'menuA') {
        baseTotal = 135000;
    } else if (menuChoice === 'menuB') {
        baseTotal = 88000;
    } else if (menuChoice === 'customMenu') {
        baseTotal = customTotalAlt;
    }
    
    perPersonTotalAlt = baseTotal * quantity;
    bookingTotal.innerText = `Tổng tiền: ${perPersonTotalAlt.toLocaleString()} đ`;
}

// Đặt hàng và hiển thị thông tin đơn hàng
function placeOrderAlt() {
    const quantity = document.getElementById('people-count').value;
    const dateTime = document.getElementById('date-schedule').value;
    const note = document.getElementById('remarks').value;
    const total = bookingTotal.innerText.split(": ")[1];
    const menuChoice = document.getElementById('menuChoice').value;

    if (!quantity || !dateTime || total === '0 đ') {
        alert('Vui lòng điền đầy đủ thông tin và chọn ít nhất một món ăn.');
        return;
    }

    document.getElementById('popupQuantityAlt').innerText = quantity;
    document.getElementById('popupDateTimeAlt').innerText = new Date(dateTime).toLocaleString("vi-VN");
    document.getElementById('popupNoteAlt').innerText = note || "Không có";
    document.getElementById('popupSubTotalAlt').innerText = total;

    const popupMenuAlt = document.getElementById('popupMenuAlt');
    popupMenuAlt.innerHTML = '';
    let selectedMenuItemsAlt = [];

    if (menuChoice === 'menuA') {
        selectedMenuItemsAlt = menuAItems;
    } else if (menuChoice === 'menuB') {
        selectedMenuItemsAlt = menuBItems;
    } else {
        selectedMenuItemsAlt = menuItemsAlt.filter(item => item.selected);
    }

    selectedMenuItemsAlt.forEach(item => {
        const menuItem = document.createElement('div');
        menuItem.className = 'menu-entry';
        menuItem.innerHTML = `${item.name} - ${item.price.toLocaleString()} đ`;
        popupMenuAlt.appendChild(menuItem);
    });

    document.querySelector('.overlay-alt').style.display = 'block';
    document.querySelector('.popup-alt').style.display = 'block';
}

// Ẩn popup đơn hàng
function hideOrderPopupAlt() {
    document.querySelector('.overlay-alt').style.display = 'none';
    document.querySelector('.popup-alt').style.display = 'none';
}

// Xử lý thay đổi lựa chọn menu
function handleMenuChangeAlt() {
    updateOrderTotalAlt();
}

document.getElementById('people-count').addEventListener('input', updateOrderTotalAlt);
