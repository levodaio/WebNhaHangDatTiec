// Hàm cập nhật danh sách món tự chọn vào giao diện và tính tổng tiền
function updateCustomMenu() {
    const customMenuItemsContainer = document.getElementById("customMenuItems");
    customMenuItemsContainer.innerHTML = ""; // Xóa danh sách món hiện tại

    let total = 0; // Tổng tiền menu tự chọn
    const selectedItems = menuItems.filter(item => item.selected); // Lọc các món đã chọn

    selectedItems.forEach(item => {
        const price = parseFloat(item.price) || 0; // Chuyển giá sang số thực
        const menuItemElement = document.createElement("div");
        menuItemElement.className = "menu-item";
        menuItemElement.dataset.itemId = item.item_id; // Lưu ID món ăn
        menuItemElement.dataset.price = price; // Lưu giá món ăn

        // Hiển thị tên và giá của món
        menuItemElement.innerHTML = `
            <span>${item.item_name}</span>
            <span>${price.toLocaleString("vi-VN", { style: "currency", currency: "VND" })}</span>
        `;

        customMenuItemsContainer.appendChild(menuItemElement);
        total += price; // Cộng giá món vào tổng tiền
    });

    // Hiển thị tổng tiền menu tự chọn
    document.getElementById("customMenuTotal").innerText = `Tổng tiền: ${total.toLocaleString("vi-VN", { style: "currency", currency: "VND" })}`;

    // Cập nhật giá trị JSON cho input ẩn
    document.getElementById("custom_items_input").value = JSON.stringify(
        selectedItems.reduce((acc, item) => {
            acc[item.item_id] = 1; // Lưu số lượng mặc định là 1 (có thể sửa nếu cần số lượng)
            return acc;
        }, {})
    );

    updateOrderTotal(); // Cập nhật tổng tiền của đặt đơn
    hideMenuPopup(); // Đóng popup
}

// Hàm cập nhật danh sách sảnh khi thay đổi số lượng bàn
function updateSanhs() {
    const guestCount = document.getElementById("quantity").value || 1;
    const sanhSelect = document.getElementById("sanhSelect");

    console.log(`Số bàn gửi lên: ${guestCount}`);
    fetch(`getSanhs.php?guest_count=${guestCount}`)
        .then(response => response.text())
        .then(html => {
            console.log("Dữ liệu trả về:", html);
            sanhSelect.innerHTML = html;
        })
        .catch(error => {
            console.error("Lỗi cập nhật danh sách sảnh:", error);
            sanhSelect.innerHTML = "<option value=''>Lỗi tải dữ liệu</option>";
        });
}


// Gán sự kiện thay đổi số lượng bàn
document.getElementById("quantity").addEventListener("input", function () {
    const guestCount = parseInt(this.value) || 0;
    if (guestCount > 0) {
        updateSanhs(); // Gọi hàm cập nhật danh sách sảnh
    } else {
        document.getElementById("sanhSelect").innerHTML = "<option value=''>Số bàn không hợp lệ</option>";
    }
});

// Hàm cập nhật tổng tiền đặt đơn (bao gồm cả menu tự chọn và số lượng người)
function updateOrderTotal() {
    const menuSelect = document.getElementById("menuSelect"); // Dropdown chọn menu
    const guestCountInput = document.getElementById("quantity"); // Input số lượng người
    const totalPriceDisplay = document.getElementById("orderTotal"); // Phần hiển thị tổng tiền

    const selectedMenuId = menuSelect.value; // Lấy menu_id đã chọn
    const guestCount = parseInt(guestCountInput.value) || 0; // Số lượng khách
    let totalPrice = 0;

    if (selectedMenuId === "customMenu") {
        // Nếu là menu tự chọn
        const customMenuTotalText = document.getElementById("customMenuTotal").innerText;
        const customMenuPrice = parseInt(customMenuTotalText.replace(/\D/g, "")) || 0; // Lấy tổng tiền từ menu tự chọn
        totalPrice = customMenuPrice * guestCount; // Tổng tiền = giá menu tự chọn × số lượng người
    } else {
        // Nếu là menu có sẵn
        const menuPrices = JSON.parse(menuSelect.dataset.totals);
        const menuPrice = menuPrices[selectedMenuId] || 0;
        totalPrice = menuPrice * guestCount; // Tổng tiền = giá menu có sẵn × số lượng người
    }

    // Hiển thị tổng tiền đặt đơn
    totalPriceDisplay.innerText = `Tổng tiền: ${totalPrice.toLocaleString("vi-VN", {
        style: "currency",
        currency: "VND"
    })}`;
}

// Hiển thị popup thêm món ăn
function showMenuPopup() {
    const popupContent = document.getElementById("popupContent");
    popupContent.innerHTML = ""; // Xóa nội dung popup cũ

    // Hiển thị danh sách món ăn
    menuItems.forEach((item, index) => {
        const itemElement = document.createElement("div");
        itemElement.className = "popup-item";
        itemElement.innerHTML = `
            <span>${item.item_name} - ${item.price.toLocaleString("vi-VN", { style: "currency", currency: "VND" })}</span>
            <input type="checkbox" id="item-${index}" data-id="${item.item_id}" ${item.selected ? "checked" : ""} onchange="toggleItem(${index})">
        `;
        popupContent.appendChild(itemElement);
    });

    // Hiển thị popup
    document.querySelector(".overlay-menu").style.display = "flex";
    document.querySelector(".popup-menu").style.display = "block";
}

// Ẩn popup chọn món
function hideMenuPopup() {
    document.querySelector(".popup-menu").style.display = "none";
    document.querySelector(".overlay-menu").style.display = "none";
}

// Thay đổi trạng thái chọn/deselect món ăn
function toggleItem(index) {
    menuItems[index].selected = !menuItems[index].selected; // Đổi trạng thái chọn món
}

// Sự kiện submit form
const orderForm = document.querySelector("form");
orderForm.addEventListener("submit", function (e) {
    updateOrderTotal(); // Cập nhật tổng tiền trước khi gửi form

    // Kiểm tra menu tự chọn nếu không có món nào được chọn
    const menuSelect = document.getElementById("menuSelect");
    if (menuSelect.value === "customMenu" && document.getElementById("custom_items_input").value === "{}") {
        alert("Bạn chưa chọn món cho menu tự chọn!");
        e.preventDefault(); // Ngăn gửi form
    }

    // Kiểm tra số lượng người
    const quantity = parseInt(document.getElementById("quantity").value) || 0;
    if (quantity <= 0) {
        alert("Vui lòng nhập số lượng người hợp lệ!");
        e.preventDefault();
    }
});

// Gán sự kiện thay đổi menu hoặc số lượng người
document.getElementById("menuSelect").addEventListener("change", updateOrderTotal);
document.getElementById("quantity").addEventListener("input", function () {
    const guestCount = parseInt(this.value) || 0;
    if (guestCount > 0) {
        updateSanhs(); // Gọi hàm cập nhật danh sách sảnh
    } else {
        document.getElementById("sanhSelect").innerHTML = "<option value=''>Số bàn không hợp lệ</option>";
    }
});

// Khởi tạo cập nhật tổng tiền
updateOrderTotal();

