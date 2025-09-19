// JavaScript code remains the same as provided previously
// include showPopup, hidePopup,
    // Hiển thị danh sách món ăn trong popup khi nhấn "Thêm món ăn"
    const customMenuContainer = document.getElementById('customMenuContainer');
    const customMenuTotal = document.getElementById('customMenuTotal');
    let customTotal = 0;

    // Danh sách món ăn có thể thêm vào menu tự chọn
    const menuItems = [
        { name: 'Trà chanh muối', price: 25000, selected: false },
        { name: 'Salad củ quả', price: 30000, selected: false },
        { name: 'Burger vị bò', price: 30000, selected: false },
        { name: 'Lẩu hải sản', price: 45000, selected: false },
        { name: 'Cocktail dâu tây', price: 23000, selected: false },
        { name: 'Cà phê sữa', price: 20000, selected: false },
        { name: 'Sinh tố xoài', price: 30000, selected: false },
        { name: 'Bánh mì thịt', price: 15000, selected: false },
        { name: 'Xôi gà', price: 35000, selected: false },
        { name: 'Bánh bao', price: 10000, selected: false },
        { name: 'Mì xào hải sản', price: 40000, selected: false },
        { name: 'Trà táo bạc hà', price: 45000, selected: false }
    ];

    function showPopup() {
        const popup = document.querySelector('.popup');
        const overlay = document.querySelector('.overlay');
        const popupContent = document.getElementById('popupContent');
        popupContent.innerHTML = '';

        menuItems.forEach((item, index) => {
            const itemElement = document.createElement('div');
            itemElement.className = 'popup-item';
            itemElement.innerHTML = `
                <span>${item.name} - ${item.price.toLocaleString()} đ</span>
                <input type="checkbox" id="item-${index}" ${item.selected ? 'checked' : ''} onchange="toggleItem(${index})">
            `;
            popupContent.appendChild(itemElement);
        });

        overlay.style.display = 'block';
        popup.style.display = 'block';
    }

    function hidePopup() {
        document.querySelector('.popup').style.display = 'none';
        document.querySelector('.overlay').style.display = 'none';
    }

    function toggleItem(index) {
        menuItems[index].selected = !menuItems[index].selected;
        updateTotal();
    }

    function updateTotal() {
        customTotal = menuItems.reduce((total, item) => item.selected ? total + item.price : total, 0);
        customMenuTotal.innerText = `Tổng tiền: ${customTotal.toLocaleString()} đ`;
    }

    function updateCustomMenu() {
        customMenuContainer.innerHTML = '<div class="menu-header">Menu tự chọn</div>';
        menuItems.forEach(item => {
            if (item.selected) {
                const menuItem = document.createElement('div');
                menuItem.className = 'menu-item';
                menuItem.innerHTML = `<span><img src="images/checked.png" alt="checked icon"> ${item.name}</span><span>${item.price.toLocaleString()} đ</span>`;
                customMenuContainer.appendChild(menuItem);
            }
        });
        const totalItem = document.createElement('div');
        totalItem.className = 'total';
        totalItem.innerText = `Tổng tiền: ${customTotal.toLocaleString()} đ`;
        customMenuContainer.appendChild(totalItem);
        hidePopup();
    }

    function handleMenuChange() {
        const menuSelect = document.getElementById('menuSelect');
        const selectedMenu = menuSelect.value;
        let total = 0;

        switch (selectedMenu) {
            case 'menu1':
                total = 85000;
                break;
            case 'menu2':
                total = 88000;
                break;
            case 'menu3':
                total = 80000;
                break;
            case 'customMenu':
                total = customTotal;
                break;
        }
        document.getElementById('orderTotal').innerText = `Tổng tiền: ${total.toLocaleString()} đ`;
    }

    function placeOrder() {
        const menuSelect = document.getElementById('menuSelect');
        const selectedMenu = menuSelect.options[menuSelect.selectedIndex].text;
        const orderTotal = document.getElementById('orderTotal').innerText;
        alert(`Bạn đã đặt đơn cho ${selectedMenu}\n${orderTotal}`);
    }
