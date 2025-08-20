<?php
$addAccountMessage = ''; // For displaying messages directly

// Handle Add Account Submission
if (isset($_GET['action']) && $_GET['action'] == 'add_account_submit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['confirm_password']) && isset($_POST['type'])) {
        $username = trim($_POST['username']);
        $raw_password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $type = $_POST['type'];

        if (empty($username) || empty($raw_password) || empty($confirm_password) || empty($type)) {
            $addAccountMessage = "<p style='color:red;'>Vui lòng điền đầy đủ thông tin.</p>";
        } elseif ($raw_password !== $confirm_password) {
            $addAccountMessage = "<p style='color:red;'>Lỗi: Mật khẩu và xác nhận mật khẩu không khớp.</p>";
        } else {
            // Check if username already exists
            $checkSql = "SELECT username FROM taikhoan WHERE username = '".$p->connect()->real_escape_string($username)."'"; // Sanitize username for query
            $existingUser = $p->laydulieu($checkSql);

            if (count($existingUser) > 0) {
                $addAccountMessage = "<p style='color:red;'>Lỗi: Tên đăng nhập '".htmlspecialchars($username)."' đã tồn tại.</p>";
            } else {
                // IMPORTANT: Hash the password in a real application!
                // $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);
                $password_to_store = $raw_password; // Using raw password for now, REPLACE with $hashed_password
                
                $insertSql = "INSERT INTO taikhoan (username, password, type) VALUES ('".$p->connect()->real_escape_string($username)."', '".$p->connect()->real_escape_string($password_to_store)."', '".$p->connect()->real_escape_string($type)."')";
                $result = $p->themxoa($insertSql);

                if ($result == 1) {
                    $_SESSION['add_account_message'] = "<p style='color:green;'>Thêm tài khoản '".htmlspecialchars($username)."' thành công!</p>";
                    header("Location: index.php?page=admin#account"); // Redirect to show the account tab
                    exit;
                } else {
                    $addAccountMessage = "<p style='color:red;'>Lỗi: Không thể thêm tài khoản. (Có thể do lỗi CSDL)</p>";
                }
            }
        }
    } else {
        $addAccountMessage = "<p style='color:red;'>Dữ liệu không hợp lệ từ form.</p>";
    }
}

// Fetch data for tables AFTER potential redirect from form submission
$products = $p->getTableData("product");
$orders = $p->getTableData("orders");
$accounts = $p->getTableData("taikhoan");
$profiles = $p->getTableData("thongtincanhan");

// Prepare data for statistics
$totalUsers = count($accounts);
$totalOrders = count($orders);
$successfulOrdersCount = 0;
$pendingOrdersCount = 0;
$totalRevenue = 0; // Keep for now, can be removed if not displayed
$orderStatusCounts = []; // For the pie chart
// $totalExpenses = 0; // REMOVED for general stats
// $totalProfit = 0;   // REMOVED for general stats

// Calculate revenue and order status counts
if (!empty($orders) && !empty($products)) {
    foreach ($orders as $order) {
        $current_order_status_raw = isset($order['status']) ? $order['status'] : 'Không xác định';
        $current_order_status_normalized = strtolower(trim($current_order_status_raw));

        if (!isset($orderStatusCounts[$current_order_status_raw])) {
            $orderStatusCounts[$current_order_status_raw] = 0;
        }
        $orderStatusCounts[$current_order_status_raw]++;

        if ($current_order_status_normalized == 'thành công') {
            $successfulOrdersCount++;
            // Revenue calculation for general stats (if needed, e.g. if a total revenue box remains)
            // If no general revenue box, this specific revenue sum can be removed.
            if (isset($order['idProduct'])) {
                foreach ($products as $product) {
                    if ($product['productID'] == $order['idProduct'] && isset($product['productPrice'])) {
                        $price = str_replace(',', '', $product['productPrice']);
                        if (is_numeric($price)) {
                            $totalRevenue += (float)$price; // This sum is for general if displayed
                        }
                        break;
                    }
                }
            }
            // NO $totalExpenses calculation here for general stats
        } elseif ($current_order_status_normalized == 'chờ xử lý') {
            $pendingOrdersCount++;
        }
    }
}
// $totalProfit = $totalRevenue - $totalExpenses; // REMOVED for general stats

// Get selected user for specific statistics
$selected_user_username = isset($_GET['selected_user']) ? $_GET['selected_user'] : null;

// Initialize user-specific stats variables
$user_totalOrders = 0;
$user_successfulOrdersCount = 0;
$user_pendingOrdersCount = 0;
$user_totalRevenue = 0;
$user_orderStatusCounts = [];
$user_sales_revenue = 0; // Revenue when the selected user is the SELLER

if ($selected_user_username && !empty($orders) && !empty($products)) {
    foreach ($orders as $order) {
        $isBuyer = (isset($order['buyer']) && $order['buyer'] == $selected_user_username);
        $isSeller = (isset($order['seller']) && $order['seller'] == $selected_user_username);

        // Increment total orders if user is buyer OR seller
        if ($isBuyer || $isSeller) {
            $user_totalOrders++;

            $current_order_status_normalized_for_success_check = strtolower(trim(isset($order['status']) ? $order['status'] : 'Không xác định'));
            if ($current_order_status_normalized_for_success_check == 'thành công') {
                $user_successfulOrdersCount++;
            }

            // Populate userOrderStatusCounts if user is buyer OR seller
            $user_current_order_status_raw_for_pie = isset($order['status']) ? $order['status'] : 'Không xác định';
            if (!isset($user_orderStatusCounts[$user_current_order_status_raw_for_pie])) {
                $user_orderStatusCounts[$user_current_order_status_raw_for_pie] = 0;
            }
            $user_orderStatusCounts[$user_current_order_status_raw_for_pie]++;
        }

        // Stats for when the selected user is the BUYER (for spending, PENDING purchase counts)
        if ($isBuyer) {
            $user_current_order_status_normalized_for_buyer_logic = strtolower(trim(isset($order['status']) ? $order['status'] : 'Không xác định'));

            if ($user_current_order_status_normalized_for_buyer_logic == 'thành công') {
                if (isset($order['idProduct'])) {
                    foreach ($products as $product) {
                        if ($product['productID'] == $order['idProduct'] && isset($product['productPrice'])) {
                            $price = str_replace(',', '', $product['productPrice']);
                            if (is_numeric($price)) {
                                $user_totalRevenue += (float)$price; // This is user's spending
                            }
                            break;
                        }
                    }
                }
            } elseif ($user_current_order_status_normalized_for_buyer_logic == 'chờ xử lý') {
                $user_pendingOrdersCount++;
            }
        }

        // Stats for when the selected user is the SELLER (for their sales revenue)
        if ($isSeller) {
            $seller_order_status_normalized = strtolower(trim(isset($order['status']) ? $order['status'] : 'Không xác định'));
            if ($seller_order_status_normalized == 'thành công') {
                if (isset($order['idProduct'])) {
                    foreach ($products as $product) {
                        if ($product['productID'] == $order['idProduct'] && isset($product['productPrice'])) {
                            $price = str_replace(',', '', $product['productPrice']);
                            if (is_numeric($price)) {
                                $user_sales_revenue += (float)$price;
                            }
                            break;
                        }
                    }
                }
            }
        }
    }
}
// $user_totalProfit = $user_totalRevenue - $user_totalExpenses; // REMOVED

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        .header,
        .footer {
            display: none;
        }

        * {
            margin: 0 auto;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            height: 100%;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 30px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .sidebar a.active-nav { /* Style for the active sidebar link */
            background: #1abc9c; 
            font-weight: bold;
        }

        .main {
            margin-left: 220px;
            padding: 20px;
        }

        .tab {
            display: none; /* Default hide tabs */
        }

        .tab.active {
            display: block; /* Show active tab */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #3498db;
            color: white;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .btn-delete {
            display: inline-block;
            padding: 6px 12px;
            background-color: #e74c3c;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }
        .btn-add {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none; /* Ensure it looks like a button */
            cursor: pointer;
        }

        .btn-add:hover {
            background-color: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }
        /* Styles for form elements within tabs for better spacing */
        .tab form label {
            display: inline-block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .tab form input[type="text"],
        .tab form input[type="password"],
        .tab form select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        .tab form input[type="submit"] {
            margin-top: 10px;
        }

    </style>
    <script>
        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            const activeTab = document.getElementById(tabName);
            if (activeTab) {
                activeTab.classList.add('active');

                // Update active class on sidebar links
                document.querySelectorAll('.sidebar a').forEach(link => {
                    link.classList.remove('active-nav');
                    if(link.getAttribute('href') === '#' + tabName) {
                        link.classList.add('active-nav');
                    }
                });
            }
        }

        window.onload = () => {
            let defaultTab = 'product'; // Default tab
            if (window.location.hash) {
                const hashTab = window.location.hash.substring(1);
                if (document.getElementById(hashTab) && document.getElementById(hashTab).classList.contains('tab')) {
                    defaultTab = hashTab;
                }
            }
            showTab(defaultTab);
            // Ensure the correct sidebar link is highlighted on page load
            const currentHash = window.location.hash || ('#' + defaultTab);
            document.querySelectorAll('.sidebar a').forEach(link => {
                if (link.getAttribute('href') === currentHash) {
                    link.classList.add('active-nav');
                }
            });
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Add Chart.js CDN -->
</head>

<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#product" onclick="showTab('product'); return false;">Sản phẩm</a>
        <a href="#order" onclick="showTab('order'); return false;">Đơn hàng</a>
        <a href="#account" onclick="showTab('account'); return false;">Tài khoản</a>
        <a href="#profile" onclick="showTab('profile'); return false;">Thông tin cá nhân</a>
        <a href="#stats" onclick="showTab('stats'); return false;">Thống kê</a>
       
        <!-- Removed: <a href="index.php?page=admin&action=add_account_form">Thêm tài khoản mới</a> -->
    </div>

    <div class="main">
        <div id="product" class="tab">
            <h2>Danh sách sản phẩm</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Người bán</th>
                    <th>Trạng thái</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
                <?php if (!empty($products)): foreach ($products as $pr): ?>
                    <tr>
                        <td><?= htmlspecialchars($pr['productID']) ?></td>
                        <td><?= htmlspecialchars($pr['productName']) ?></td>
                        <td><?= htmlspecialchars($pr['productPrice']) ?></td>
                        <td><?= htmlspecialchars($pr['productCate']) ?></td>
                        <td><?= htmlspecialchars($pr['saler']) ?></td>
                        <td><?= htmlspecialchars($pr['trangthai']) ?></td>
                        <td><?= htmlspecialchars($pr['detail']) ?></td>
                        <td>
                            <a class="btn-delete"
                                href="index.php?page=admin&idProDelete=<?= htmlspecialchars($pr['productID']) ?>"
                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="8">Không có sản phẩm nào.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div id="order" class="tab">
            <h2>Danh sách đơn hàng</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Người bán</th>
                    <th>Người mua</th>
                    <th>ID Sản phẩm</th>
                    <th>Trạng thái</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Thanh toán</th>
                    <th>Hành động</th>
                </tr>
                <?php if(!empty($orders)): foreach ($orders as $o): ?>
                    <tr>
                        <td><?= htmlspecialchars($o['idOrder']) ?></td>
                        <td><?= htmlspecialchars($o['seller']) ?></td>
                        <td><?= htmlspecialchars($o['buyer']) ?></td>
                        <td><?= htmlspecialchars($o['idProduct']) ?></td>
                        <td><?= htmlspecialchars($o['status']) ?></td>
                        <td><?= htmlspecialchars($o['nameClient']) ?></td>
                        <td><?= htmlspecialchars($o['sdtClient']) ?></td>
                        <td><?= htmlspecialchars($o['addressClient']) ?></td>
                        <td><?= htmlspecialchars($o['paymentMethod']) ?></td>
                        <td>
                            <a class="btn-delete"
                                href="index.php?page=admin&idOrderDelete=<?= htmlspecialchars($o['idOrder']) ?>"
                                onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="10">Không có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div id="account" class="tab">
            <?php
            // Display success message from session (after redirect)
            if (isset($_SESSION['add_account_message'])) {
                echo $_SESSION['add_account_message'];
                unset($_SESSION['add_account_message']); // Clear the message
            }
            // Display error message (if not redirected, from current page load attempt)
            if (!empty($addAccountMessage)) {
                echo $addAccountMessage;
            }
            ?>
            
            <h2 style="margin-top:15px;">Thêm tài khoản mới</h2>
            <form action="index.php?page=admin&action=add_account_submit#account" method="POST" style="margin-bottom: 30px; padding: 15px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px;">
                <div>
                    <label for="username_add">Tên đăng nhập:</label>
                    <input type="text" id="username_add" name="username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                <div>
                    <label for="password_add">Mật khẩu:</label>
                    <input type="password" id="password_add" name="password" required>
                </div>
                <div>
                    <label for="confirm_password_add">Nhập lại mật khẩu:</label>
                    <input type="password" id="confirm_password_add" name="confirm_password" required>
                </div>
                <div>
                    <label for="type_add">Loại tài khoản:</label>
                    <select id="type_add" name="type">
                        <option value="user" <?= (isset($_POST['type']) && $_POST['type'] == 'user') || !isset($_POST['type']) ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= (isset($_POST['type']) && $_POST['type'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div>
                    <input type="submit" name="submit_add_account" value="Thêm tài khoản" class="btn-add">
                </div>
            </form>

            <h2>Tài khoản người dùng</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password (should be hidden/hashed)</th>
                    <th>Loại</th>
                    <th>Hành động</th>
                </tr>
                <?php if(!empty($accounts)): foreach ($accounts as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['idAcc']) ?></td>
                        <td><?= htmlspecialchars($a['username']) ?></td>
                        <td><?= htmlspecialchars($a['password']) ?></td> <!-- Reminder: Do not display raw passwords -->
                        <td><?= htmlspecialchars($a['type']) ?></td>
                        <td>
                            <a class="btn-delete"
                                href="index.php?page=admin&idAccDelete=<?= htmlspecialchars($a['idAcc']) ?>#account"
                                onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5">Không có tài khoản nào.</td></tr>
                <?php endif; ?>
            </table>
        </div>
        
        <div id="stats" class="tab">
            <h2>Thống kê chi tiết</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #fff; flex-basis: 200px; text-align: center;">
                    <h4>Tổng số người dùng</h4>
                    <p style="font-size: 24px; font-weight: bold;"><?= $totalUsers ?></p>
                </div>
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #fff; flex-basis: 200px; text-align: center;">
                    <h4>Tổng số đơn hàng</h4>
                    <p style="font-size: 24px; font-weight: bold;"><?= $totalOrders ?></p>
                </div>
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #fff; flex-basis: 200px; text-align: center;">
                    <h4>Đơn hàng thành công</h4>
                    <p style="font-size: 24px; font-weight: bold; color: green;"><?= $successfulOrdersCount ?></p>
                </div>
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px; background-color: #fff; flex-basis: 200px; text-align: center;">
                    <h4>Đơn hàng đang xử lý</h4>
                    <p style="font-size: 24px; font-weight: bold; color: orange;"><?= $pendingOrdersCount ?></p>
                </div>
            </div>
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;"> 
                <div style="width: 100%; max-width: 500px; margin: 20px 0; padding: 15px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px; height: 380px;">
                    <h3>Biểu đồ trạng thái đơn hàng (Tổng quan)</h3>
                    <canvas id="orderStatusPieChart" height="300"></canvas>
                </div>
            </div>

            <div style="margin-top: 30px; margin-bottom: 20px; padding: 15px; background-color: #f0f8ff; border: 1px solid #cce5ff; border-radius: 5px;">
                <h4>Thống kê theo người dùng cụ thể:</h4>
                <form method="GET" action="index.php#stats" id="userStatsForm">
                    <input type="hidden" name="page" value="admin">
                    <label for="selected_user_dropdown">Chọn người dùng:</label>
                    <select name="selected_user" id="selected_user_dropdown" onchange="document.getElementById('userStatsForm').submit();" style="padding: 5px; border-radius: 3px;">
                        <option value="">-- Xem tổng quan --</option>
                        <?php
                        // Ensure $accounts is available and is an array
                        if (isset($accounts) && is_array($accounts)) {
                            $userAccounts = array_filter($accounts, function($acc) { 
                                return isset($acc['type']) && $acc['type'] == 'user' && isset($acc['username']); 
                            });
                            foreach ($userAccounts as $account): 
                        ?>
                            <option value="<?= htmlspecialchars($account['username']) ?>" <?= (isset($selected_user_username) && $selected_user_username == $account['username']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($account['username']) ?>
                            </option>
                        <?php 
                            endforeach; 
                        }
                        ?>
                    </select>
                    <noscript><input type="submit" value="Xem"></noscript>
                </form>
            </div>

            <?php if (isset($selected_user_username) && $selected_user_username): ?>
            <div class="user-stats-details" style="margin-top: 20px; padding: 20px; background-color: #e9f2ff; border: 1px solid #b3d7ff; border-radius: 8px;">
                <h3>Thống kê chi tiết cho: <?= htmlspecialchars($selected_user_username) ?></h3>
                <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                    <div style="border: 1px solid #ccc; padding: 10px; border-radius: 4px; background-color: #f9f9f9; flex-basis: 180px; text-align: center;">
                        <h5>Tổng đơn hàng</h5>
                        <p style="font-size: 20px; font-weight: bold;"><?= $user_totalOrders ?></p>
                    </div>
                    <div style="border: 1px solid #ccc; padding: 10px; border-radius: 4px; background-color: #f9f9f9; flex-basis: 180px; text-align: center;">
                        <h5>ĐH thành công</h5>
                        <p style="font-size: 20px; font-weight: bold; color: green;"><?= $user_successfulOrdersCount ?></p>
                    </div>
                    <div style="border: 1px solid #ccc; padding: 10px; border-radius: 4px; background-color: #f9f9f9; flex-basis: 180px; text-align: center;">
                        <h5>ĐH đang xử lý</h5>
                        <p style="font-size: 20px; font-weight: bold; color: orange;"><?= $user_pendingOrdersCount ?></p>
                    </div>
                    <div style="border: 1px solid #ccc; padding: 10px; border-radius: 4px; background-color: #f9f9f9; flex-basis: 250px; text-align: center;">
                        <h5>Tổng chi tiêu (ĐH thành công)</h5>
                        <p style="font-size: 20px; font-weight: bold; color: #2980b9;"><?= number_format($user_totalRevenue, 0, ',', '.') ?> ₫</p>
                    </div>
                    <div style="border: 1px solid #ccc; padding: 10px; border-radius: 4px; background-color: #f9f9f9; flex-basis: 250px; text-align: center;">
                        <h5>Doanh thu Bán Hàng (ĐH thành công)</h5>
                        <p style="font-size: 20px; font-weight: bold; color: #16a085;"><?= number_format($user_sales_revenue, 0, ',', '.') ?> ₫</p>
                    </div>
                </div>

                <?php if (!empty($user_orderStatusCounts)): ?>
                <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
                    <div style="width: 100%; max-width: 450px; margin: 20px 0; padding: 15px; background-color: #fff; border: 1px solid #ddd; border-radius: 5px; height: 360px;">
                        <h4>Biểu đồ trạng thái đơn hàng (<?= htmlspecialchars($selected_user_username) ?>)</h4>
                        <canvas id="userOrderStatusPieChart" height="290"></canvas>
                    </div>
                </div>
                <?php else: ?>
                <p>Không có dữ liệu đơn hàng cho người dùng này để vẽ biểu đồ.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <script>
            // Delay chart rendering until tab is shown or DOM is fully ready for it
            function renderOrderStatusChart() {
                const statsTab = document.getElementById('stats');
                if (statsTab && statsTab.classList.contains('active')) { // Only render if tab is active
                    const ctxPie = document.getElementById('orderStatusPieChart');
                    if (!ctxPie) return; // If canvas not found
                    
                    // Check if a chart instance already exists and destroy it
                    if (window.myOrderStatusPieChart instanceof Chart) {
                        window.myOrderStatusPieChart.destroy();
                    }

                    const orderStatusData = <?= json_encode($orderStatusCounts) ?>;
                    const labels = Object.keys(orderStatusData);
                    const dataValues = Object.values(orderStatusData);
                    
                    const backgroundColors = [
                        'rgba(255, 99, 132, 0.7)',  // Red
                        'rgba(54, 162, 235, 0.7)', // Blue
                        'rgba(255, 206, 86, 0.7)', // Yellow
                        'rgba(75, 192, 192, 0.7)', // Green
                        'rgba(153, 102, 255, 0.7)',// Purple
                        'rgba(255, 159, 64, 0.7)', // Orange
                        'rgba(199, 199, 199, 0.7)',// Grey
                        'rgba(83, 109, 254, 0.7)'  // Indigo
                    ];
                    const borderColors = backgroundColors.map(color => color.replace('0.7', '1'));

                    window.myOrderStatusPieChart = new Chart(ctxPie.getContext('2d'), {
                        type: 'pie',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Số lượng đơn hàng (Tổng quan)', // Updated Label for clarity
                                data: dataValues,
                                backgroundColor: backgroundColors.slice(0, labels.length),
                                borderColor: borderColors.slice(0, labels.length),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Phân bổ trạng thái đơn hàng (Tổng quan)' // Updated Title
                                }
                            }
                        }
                    });
                }
            }
            
            function renderUserOrderStatusChart() {
                const statsTab = document.getElementById('stats');
                // Ensure a user is selected and there's data to display
                if (statsTab && statsTab.classList.contains('active') && <?= json_encode((isset($selected_user_username) && $selected_user_username && !empty($user_orderStatusCounts))) ?>) {
                    const ctxUserPie = document.getElementById('userOrderStatusPieChart');
                    if (!ctxUserPie) return;

                    // Destroy existing chart instance if it exists
                    if (window.myUserOrderStatusPieChart instanceof Chart) {
                        window.myUserOrderStatusPieChart.destroy();
                    }

                    const userOrderStatusData = <?= json_encode($user_orderStatusCounts) ?>;
                    const userLabels = Object.keys(userOrderStatusData);
                    const userDataValues = Object.values(userOrderStatusData);
                    const selectedUserNameForChart = <?= json_encode($selected_user_username) ?>; // For chart title

                    const backgroundColors = [
                        'rgba(75, 192, 192, 0.7)', // Teal
                        'rgba(255, 159, 64, 0.7)', // Orange
                        'rgba(153, 102, 255, 0.7)',// Purple
                        'rgba(255, 99, 132, 0.7)',  // Red
                        'rgba(54, 162, 235, 0.7)', // Blue
                        'rgba(255, 206, 86, 0.7)', // Yellow
                        'rgba(120, 220, 150, 0.7)'  // Custom Green
                    ];
                    const borderColors = backgroundColors.map(color => color.replace('0.7', '1'));

                    window.myUserOrderStatusPieChart = new Chart(ctxUserPie.getContext('2d'), {
                        type: 'pie',
                        data: {
                            labels: userLabels,
                            datasets: [{
                                label: 'Số lượng đơn hàng (' + selectedUserNameForChart + ')',
                                data: userDataValues,
                                backgroundColor: backgroundColors.slice(0, userLabels.length),
                                borderColor: borderColors.slice(0, userLabels.length),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Phân bổ trạng thái đơn hàng (' + selectedUserNameForChart + ')'
                                }
                            }
                        }
                    });
                } else if (window.myUserOrderStatusPieChart instanceof Chart) {
                    // If no user selected or no data, destroy any existing user chart
                    window.myUserOrderStatusPieChart.destroy();
                }
            }
            
            const originalShowTab = window.showTab;
            window.showTab = function(tabName) {
                originalShowTab(tabName);
                if (tabName === 'stats') {
                    renderOrderStatusChart(); 
                    renderUserOrderStatusChart(); 
                }
            };

            // Also render if stats tab is active on load (e.g. from hash)
            document.addEventListener('DOMContentLoaded', function() {
                if (document.getElementById('stats') && document.getElementById('stats').classList.contains('active')) {
                    renderOrderStatusChart();
                    renderUserOrderStatusChart();
                }
            });
            </script>
        </div>

        <div id="profile" class="tab">
            <h2>Thông tin cá nhân</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>SĐT</th>
                    <th>Username</th>
                    <th>Hành động</th>
                </tr>
                <?php if(!empty($profiles)): foreach ($profiles as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['idthongtin']) ?></td>
                        <td><?= htmlspecialchars($t['ten']) ?></td>
                        <td><?= htmlspecialchars($t['sdt']) ?></td>
                        <td><?= htmlspecialchars($t['username']) ?></td>
                        <td>
                            <a class="btn-delete"
                               href="index.php?page=admin&idProfileDelete=<?= htmlspecialchars($t['idthongtin']) ?>"
                               onclick="return confirm('Bạn có chắc muốn xóa thông tin này?');">Xóa</a>
                            | <!-- Consider using CSS for spacing or a button for "Sửa" -->
                            <a class="btn-add" style="background-color: #3498db; padding: 6px 12px;"
                               href="index.php?page=editProfile&id=<?= htmlspecialchars($t['idthongtin']) ?>">Sửa</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5">Không có thông tin cá nhân nào.</td></tr>
                <?php endif; ?>
            </table>
        </div>
       
    </div>

</body>

</html>
<?php
// Delete actions - should be processed at the top like the add account, before any HTML output, if they redirect.
// For simplicity of this edit, keeping them here. Ideally, all actions that modify data and redirect
// should be handled before the HTML starts.

if (isset($_REQUEST['idProDelete'])) {
    $idProDelete = $_REQUEST['idProDelete'];
    // Basic input validation/sanitization is recommended here
    $sql = "delete from product where productID = '$idProDelete'"; // Use prepared statements to prevent SQL injection
    $result = $p->themxoa($sql);
    if ($result) {
        $_SESSION['admin_message'] = 'Xóa sản phẩm thành công!';
        echo "<script>
                alert('Xóa sản phẩm thành công!');
                window.location.href = 'index.php?page=admin#product';
            </script>";
    } else {
        echo "<script>alert('Lỗi: Không thể xóa sản phẩm.'); window.location.href = 'index.php?page=admin#product';</script>";
    }
    exit;
}
if (isset($_REQUEST['idOrderDelete'])) {
    $idOrderDelete = $_REQUEST['idOrderDelete'];
    $sql = "DELETE FROM orders WHERE idOrder = '$idOrderDelete'"; // Use prepared statements
    $result = $p->themxoa($sql);
    if ($result) {
         echo "<script>
                alert('Xóa đơn hàng thành công!');
                window.location.href = 'index.php?page=admin#order';
            </script>";
    } else {
        echo "<script>alert('Lỗi: Không thể xóa đơn hàng.'); window.location.href = 'index.php?page=admin#order';</script>";
    }
    exit;
}
if (isset($_REQUEST['idAccDelete'])) {
    $idAccDelete = $_REQUEST['idAccDelete'];
    $sql = "DELETE FROM taikhoan WHERE idAcc = '$idAccDelete'"; // Use prepared statements
    $result = $p->themxoa($sql);
    if ($result) {
        echo "<script>
            alert('Xóa tài khoản thành công!');
            window.location.href = 'index.php?page=admin#account';
        </script>";
    } else {
         echo "<script>alert('Lỗi: Không thể xóa tài khoản.'); window.location.href = 'index.php?page=admin#account';</script>";
    }
    exit;
}
if (isset($_REQUEST['idProfileDelete'])) {
    $idProfileDelete = $_REQUEST['idProfileDelete'];
    $sql = "DELETE FROM thongtincanhan WHERE idthongtin = '$idProfileDelete'"; // Use prepared statements
    $result = $p->themxoa($sql);
    if ($result) {
        echo "<script>
            alert('Xóa thông tin cá nhân thành công!');
            window.location.href = 'index.php?page=admin#profile';
        </script>";
    } else {
        echo "<script>alert('Lỗi: Không thể xóa thông tin cá nhân.'); window.location.href = 'index.php?page=admin#profile';</script>";
    }
    exit;
}
?>