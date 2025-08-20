<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đơn mua của tôi</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #f9f9f9, #e0ecff);
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      margin-top: 40px;
      color: #333;
      font-size: 28px;
    }

    .table-container {
      width: 95%;
      margin: 40px auto;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      /* overflow-x: auto; */
    }

    table {
      border-collapse: collapse;
      width: 100%;
      min-width: 900px;
    }

    th, td {
      padding: 16px;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    tr:nth-child(even) {
      background-color: #f8f9fa;
    }

    tr:hover {
      background-color: #e9f2ff;
    }

    td {
      color: #333;
      font-size: 15px;
    }

    .status {
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
      display: inline-block;
    }

    .status.pending {
      background-color: #fff3cd;
      color: #856404;
    }

    .status.success {
      background-color: #d4edda;
      color: #155724;
    }

    .status.failed {
      background-color: #f8d7da;
      color: #721c24;
    }

    .product-img {
      width: 280px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }

    .action-buttons .btn-action {
      height: 70px;
      padding: 5px;
    }

    .action-buttons a {
      text-decoration: none;
      border-radius: 15px;
      display: block;
      background-color: #e0ecff;
      padding: 8px;
      margin-top: 5px;
      color: #000;
    }

    .action-buttons a:hover {
      background-color: rgb(156, 153, 143);
    }

    @media screen and (max-width: 768px) {
      th, td {
        font-size: 14px;
        padding: 10px;
      }

      .table-container {
        margin: 20px;
      }

      .product-img {
        width: 60px;
        height: 60px;
      }
    }

    .pagination {
      text-align: center;
      margin-top: 20px;
    }

    .pagination a {
      margin: 0 4px;
      text-decoration: none;
      padding: 6px 10px;
      border: 1px solid #007bff;
      border-radius: 6px;
      color: #007bff;
    }

    .pagination a.active {
      background-color: #007bff;
      color: white;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <h2>Đơn mua của tôi</h2>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Hình ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Giá</th>
          <th>Thời gian</th>
          <th>Trạng thái</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $user = $_SESSION['login'];
        // Tổng số đơn hàng
        $sqlCount = "SELECT COUNT(*) as total FROM orders o 
                     INNER JOIN product p ON o.idProduct = p.ProductID 
                     WHERE buyer = '$user'";
        $countResult = $p->laydulieu($sqlCount);
        $totalOrders = $countResult[0]['total'];
        $itemsPerPage = 5;
        $totalPages = ceil($totalOrders / $itemsPerPage);

        // Trang hiện tại
        $currentPage = isset($_GET['pageNum']) ? intval($_GET['pageNum']) : $totalPages;
        if ($currentPage < 1) $currentPage = 1;
        if ($currentPage > $totalPages) $currentPage = $totalPages;

        $offset = ($currentPage - 1) * $itemsPerPage;

        // Lấy dữ liệu phân trang
        $sql = "SELECT * FROM orders o 
                INNER JOIN product p ON o.idProduct = p.ProductID 
                WHERE buyer = '$user' 
                ORDER BY o.idOrder ASC 
                LIMIT $offset, $itemsPerPage";
        $result = $p->laydulieu($sql);

        if ($result) {
          foreach ($result as $row) {
            $statusClass = '';
            if ($row['status'] == 'Chờ xử lý') $statusClass = 'pending';
            else if ($row['status'] == 'Thành công') $statusClass = 'success';
            else $statusClass = 'failed';

            echo "<tr>
              <td><img src='././Project/images/{$row['productImg']}' class='product-img'></td>
              <td>{$row['productName']}</td>
              <td>{$row['productPrice']}₫</td>
              <td>{$row['time']}</td>
              <td><span class='status $statusClass'>{$row['status']}</span></td>
              <td class='action-buttons'>";
            if ($row['status'] == 'Đã xác nhận') {
              echo "<div class='btn-action'><a href='index.php?page=purchase&idOrder={$row['idOrder']}'>Đã nhận được hàng</a></div>";
            }
            if ($row['status'] == 'Chờ xử lý') {
              echo "<div class='btn-action'><a href='index.php?page=purchase&idDeleteOrder={$row['idOrder']}'>Hủy đơn hàng</a></div>";
            }
            echo "</td></tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Không có đơn hàng nào</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Phân trang -->
    <div class="pagination">
      <?php
        if ($totalPages > 1) {
          for ($i = 1; $i <= $totalPages; $i++) {
            $active = ($i == $currentPage) ? "class='active'" : "";
            echo "<a href='index.php?page=purchase&pageNum=$i' $active>$i</a>";
          }
        }
      ?>
    </div>
  </div>
</body>
</html>

<?php
// Cập nhật trạng thái: Đã nhận hàng
if (isset($_REQUEST['idOrder'])) {
  $idOrder = $_REQUEST['idOrder'];
  $sql2 = "UPDATE orders SET status = 'Thành công' WHERE idOrder = '$idOrder'";
  $result2 = $p->themxoa($sql2);
  if ($result2) {
    echo "<script>window.location.href = 'index.php?page=purchase';</script>";
  }
}

// Hủy đơn hàng
if (isset($_REQUEST['idDeleteOrder'])) {
  $idDeleteOrder = $_REQUEST['idDeleteOrder'];
  $sql3 = "UPDATE orders SET status = 'Đã hủy' WHERE idOrder = '$idDeleteOrder'";
  $result3 = $p->themxoa($sql3);
  if ($result3) {
    echo "<script>alert('Đã hủy đơn hàng thành công'); window.location.href = 'index.php?page=purchase';</script>";
  }
}
?>
