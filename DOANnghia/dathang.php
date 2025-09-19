<?php
session_start();

include './db/connect.php'; 
//


if (!isset($_GET['dichvu_id']) || empty($_GET['dichvu_id'])) {
    die("Không tìm thấy dịch vụ nào được chọn.");
}
$dichvu_id = (int)$_GET['dichvu_id']; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login/login.php");
    exit();
}
// kiểm tra phiên xác định người dùng đăng nhập
$user_id = (int)$_SESSION['user_id']; 



$menuQuery = "SELECT menu_id, menu_name FROM tbl_menu WHERE dichvu_id = :dichvu_id AND is_temporary = 0";
$stmt = $pdo->prepare($menuQuery);
$stmt->execute(['dichvu_id' => $dichvu_id]);
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
//td và ma,tvds td của dịch vụ


$menuItems = [];
foreach ($menus as $menu) {
    $menu_id = $menu['menu_id'];
    $itemQuery = "
        SELECT s.sanpham_id, s.sanpham_name AS item_name, s.sanpham_gia AS price, s.sanpham_image 
        FROM menu_dishes md
        JOIN tbl_sanpham s ON md.sanpham_id = s.sanpham_id 
        WHERE md.menu_id = :menu_id
    ";
    $stmt = $pdo->prepare($itemQuery);
    $stmt->execute(['menu_id' => $menu_id]);
    $menuItems[$menu_id] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
//lấy ds món ăn của thực đơn



$menuTotals = [];
foreach ($menus as $menu) {
    $menu_id = $menu['menu_id'];
    $totalQuery = "
        SELECT SUM(s.sanpham_gia) AS total_price
        FROM menu_dishes md
        JOIN tbl_sanpham s ON md.sanpham_id = s.sanpham_id
        WHERE md.menu_id = :menu_id
    ";
    $stmt = $pdo->prepare($totalQuery);
    $stmt->execute(['menu_id' => $menu_id]);
    $menuTotals[$menu_id] = $stmt->fetchColumn();
}
//tings tổng giá món ăn thực đon



$hallQuery = "SELECT halls_id, halls_name FROM halls";
$stmt = $pdo->prepare($hallQuery);
$stmt->execute();
$halls = $stmt->fetchAll(PDO::FETCH_ASSOC);
// 





// xử lý người dùng 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    try {
        $date_time = $_POST['date_time'];
        $guest_count = (int)$_POST['guest_count'];
        $note = $_POST['note'];//ghi chú
        $menu_selection = $_POST['menu_selection'];
        $hall_id = (int)$_POST['hall_id'];

        // 
        $date = date('Y-m-d', strtotime($date_time));
        $time = date('H:i:s', strtotime($date_time));
        $hour = (int)date('H', strtotime($time));

        $timeSlot = '';
        if ($hour >= 7 && $hour <= 12) {
            $timeSlot = 'morning';
        } elseif ($hour >= 17 && $hour <= 20) {
            $timeSlot = 'afternoon';
        } else {
            die("Thời gian đặt không hợp lệ. Chỉ được đặt trong khung giờ sáng (7h-12h) hoặc chiều (17h-20h).");
        }

        // kiểm tra sảnh 
        $checkHallQuery = "
            SELECT * 
            FROM orders 
            WHERE hall_id = :hall_id
              AND DATE(order_date) = :date
              AND (
                  ABS(TIMESTAMPDIFF(HOUR, order_date, :date_time)) < 5
                  OR TIME(order_date) = TIME(:time)
              )
        ";
        $stmt = $pdo->prepare($checkHallQuery);
        $stmt->execute([
            'hall_id' => $hall_id,
            'date' => $date,
            'date_time' => $date_time,
            'time' => $time
        ]);

        if ($stmt->rowCount() > 0) {
            die("Sảnh đã được đặt trong khoảng thời gian này. Vui lòng chọn sảnh hoặc thời gian khác.");
        }

        $custom_menu = isset($_POST['custom_menu']) ? $_POST['custom_menu'] : [];

        $mahang = rand(100, 999);

        // Tính tổng tiền
        $total_price = 0;
        $menu_id = null;

        if ($menu_selection != 'customMenu') {
            // 
            $menu_id = $menu_selection;
            $menu_price = $menuTotals[$menu_selection] ?? 0; 
            $total_price = $menu_price * $guest_count; 
        } else {
            // thêm thực đơn và món ăn tạm thời
            if (!empty($custom_menu)) {
                $menuQuery = "INSERT INTO tbl_menu (dichvu_id, menu_name, is_temporary) VALUES (:dichvu_id, 'Menu tự chọn', 1)";
                $stmt = $pdo->prepare($menuQuery);
                $stmt->execute(['dichvu_id' => $dichvu_id]);
                $menu_id = $pdo->lastInsertId();

                
                foreach ($custom_menu as $item_id) {
                    $insertDishQuery = "INSERT INTO menu_dishes (menu_id, sanpham_id) VALUES (:menu_id, :sanpham_id)";
                    $stmt = $pdo->prepare($insertDishQuery);
                    $stmt->execute(['menu_id' => $menu_id, 'sanpham_id' => $item_id]);

                    $itemQuery = "SELECT sanpham_gia FROM tbl_sanpham WHERE sanpham_id = :sanpham_id";
                    $stmt = $pdo->prepare($itemQuery);
                    $stmt->execute(['sanpham_id' => $item_id]);
                    $item_price = $stmt->fetchColumn();

                    $total_price += $item_price;
                }
                $total_price *= $guest_count; // Nhân với số lượng bàn
            } else {
                die("Vui lòng chọn ít nhất một món ăn cho Menu tự chọn.");
            }
        }

        //thêm vào csdl
        $orderQuery = "INSERT INTO orders (user_id, service_id, hall_id, mahang, order_date, guest_count, total_price, notes, menu_id) 
                       VALUES (:user_id, :service_id, :hall_id, :mahang, :order_date, :guest_count, :total_price, :notes, :menu_id)";
        $stmt = $pdo->prepare($orderQuery);
        $stmt->execute([
            'user_id' => $user_id,
            'service_id' => $dichvu_id,
            'hall_id' => $hall_id,
            'mahang' => $mahang,
            'order_date' => $date_time,
            'guest_count' => $guest_count,
            'total_price' => $total_price,
            'notes' => $note,
            'menu_id' => $menu_id
        ]);

        $order_id = $pdo->lastInsertId(); 

        // chọn thực đơn có sẵn thêm tất cả vào đơn ha
        if ($menu_selection != 'customMenu') {
            $itemQuery = "
                SELECT s.sanpham_id
                FROM menu_dishes md
                JOIN tbl_sanpham s ON md.sanpham_id = s.sanpham_id
                WHERE md.menu_id = :menu_id
            ";
            $stmt = $pdo->prepare($itemQuery);
            $stmt->execute(['menu_id' => $menu_selection]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($items as $item) {
                $insertOrderItemQuery = "INSERT INTO order_items (order_id, sanpham_id, menu_id) VALUES (:order_id, :sanpham_id, :menu_id)";
                $stmt = $pdo->prepare($insertOrderItemQuery);
                $stmt->execute([
                    'order_id' => $order_id,
                    'sanpham_id' => $item['sanpham_id'],
                    'menu_id' => $menu_id
                ]);
            }
        }

        //thêm món ăn đã chọn vào 
        if (!empty($custom_menu)) {
            foreach ($custom_menu as $sanpham_id) {
                $insertOrderItemQuery = "INSERT INTO order_items (order_id, sanpham_id, menu_id) VALUES (:order_id, :sanpham_id, :menu_id)";
                $stmt = $pdo->prepare($insertOrderItemQuery);
                $stmt->execute([
                    'order_id' => $order_id,
                    'sanpham_id' => $sanpham_id,
                    'menu_id' => $menu_id
                ]);
            }
        }

        // luu và thông báo chuyển về
        $_SESSION['success_message'] = "Đặt đơn thành công, chờ duyệt!";
        header("Location: dathang.php?dichvu_id=$dichvu_id");
        exit();
    } catch (PDOException $e) {
        die("Lỗi khi đặt hàng. Chi tiết lỗi: " . $e->getMessage());
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/2.5.0/remixicon.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="js/mainxin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/11.css">
    <link rel="stylesheet" type="text/css" href="css/header.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
    <script type="text/javascript" src="/js/menutuchon.js"></script>
    <title>Web Dịch Vụ Nấu Ăn Nhà Hàng</title>
</head>
<body>

<!--  -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="overlay" id="overlay"></div>
    <div class="notification" id="notification">
        <?= htmlspecialchars($_SESSION['success_message']); ?>
        <?php unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>
    <?php include("pages/header.php"); ?>
    <main>
    <section class="main-container">
        <div class="menus-wrapper">
            <!--kiểm tra danh sah thực đơn xem có dl ko  -->
            <?php if (!empty($menus)): ?>
                <?php foreach ($menus as $menu): ?>
                    <?php 
                    $menu_id = $menu['menu_id'];
                    $menu_name = htmlspecialchars($menu['menu_name']);
                    $totalPrice = $menuTotals[$menu_id] ?? 0;
                    ?>



                    <div class="menu-container">
                        <div class="menu-header"><?= $menu_name; ?></div>


                        <?php if (!empty($menuItems[$menu_id])): ?>
                            <!--hiển thị món ăn  -->
                            <?php foreach ($menuItems[$menu_id] as $item): ?>
                                <?php 
                                $item_name = htmlspecialchars($item['item_name']);
                                $item_price = number_format($item['price'], 0, ',', '.');
                                $imagePath = !empty($item['sanpham_image']) ? "images/" . htmlspecialchars($item['sanpham_image']) : "images/default.jpg";
                                ?>

                                <div class="menu-item">
                                    <span>
                                        <img src="<?= $imagePath; ?>" alt="Hình ảnh món ăn" class="menu-item-img">
                                        <?= $item_name; ?>
                                    </span>
                                    <span><?= $item_price; ?> đ</span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Không có món ăn trong thực đơn này.</p>
                        <?php endif; ?>

                        <!--  -->
                        <div class="menu-footer">
                            <strong>Tổng tiền:</strong> <?= number_format($totalPrice, 0, ',', '.'); ?> đ
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Không có thực đơn nào để hiển thị.</p>
            <?php endif; ?>

            <!-- tùy chọn thực đơn tự chọn -->
            <div class="menu-container" id="customMenuContainer">
                <div class="menu-header">Menu tự chọn</div>
                <div class="menu-items" id="customMenuItems"></div>
                <div class="total" id="customMenuTotal">Tổng tiền: 0 đ</div>
                <div class="add-menu-button" onclick="showMenuPopup()">
                    <img src="images/add.png" alt="add icon"> Thêm món ăn
                </div>
            </div>

            <!-- Popup chọn món -->
            <div class="overlay-menu" onclick="hideMenuPopup()"></div>
            <div class="popup-menu">
                <h3>Chọn Món</h3>
        
                <div id="popupContent" class="popup-content"></div>
                <div class="popup-footer">
                    <button onclick="updateCustomMenu(); hideMenuPopup();">Cập nhật</button>
                </div>
            </div>
        </div>

        <div class="order-form">
                <h2>Đặt Đơn</h2>
                <form action="dathang.php?dichvu_id=<?= $dichvu_id ?>" method="POST">
                    <label for="date-time">Thời gian</label>
                    <input type="datetime-local" id="date-time" name="date_time" required>

                    <label for="quantity">Số bàn</label>
                    <input type="number" id="quantity" name="guest_count" min="1" value="1" oninput="updateTotal()" required>


                    <label for="menuSelect">Chọn Menu</label>

                    <!-- lấy ds td từ menus -->
                    <select id="menuSelect" name="menu_selection" data-totals='<?= json_encode($menuTotals) ?>'
                        onchange="updateTotal()">
                        <option value="" selected>-- Chọn menu --</option>
                            <?php
                            foreach ($menus as $menu) {
                                echo "<option value='{$menu['menu_id']}'>{$menu['menu_name']}</option>";
                            }
                            ?>
                        <option value="customMenu">Menu tự chọn</option>
                            
                    </select>

                <label for="hall">Chọn Sảnh</label>

                <!--hiển thị ds sảnh để nd lựa chọn-->
                <select id="hall" name="hall_id" required>
                    <option value="" selected>-- Chọn sảnh --</option>
                    <?php foreach ($halls as $hall): ?>
                        <option value="<?= $hall['halls_id']; ?>"><?= htmlspecialchars($hall['halls_name']); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="note">Ghi chú</label>
                <textarea id="note" name="note"></textarea>

                <h6>Tổng tiền: <span id="total-price">0 đ</span></h6>
                <button type="submit" name="place_order">Đặt đơn</button>
            </form>
        </div>
    </section>
</main>

</body>

</body>
<?php
include './pages/footer.php';
?>
</html>