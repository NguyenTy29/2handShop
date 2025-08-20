<?php
// PHP xử lý phía trên (giữ nguyên)
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Quản lý đơn hàng</title>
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
      max-width: 1100px;
      margin: 40px auto;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      overflow-x: auto;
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
.btn-action{
        height: 50px;
        padding: 5px;
    }
    .action-buttons a{
      
      width: 100px;
        text-decoration: none;
        border-radius: 15px;
        display: block;
        background-color: #e0ecff;
        
      }
          .action-buttons a:hover{
            background-color:rgb(156, 153, 143);
          }
    @media screen and (max-width: 768px) {
      th, td {
        font-size: 14px;
        padding: 10px;
      }

      .table-container {
        margin: 20px;
      }
    }
  </style>
</head>

<body>
  <h2>Quản lý đơn hàng</h2>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Mã đơn hàng</th>
          <th>Người bán</th>
          <th>Khách hàng</th>
          <th>Mã sản phẩm</th>
          <th>Sản phẩm</th>
          <th>Giá</th>
          <th>Tên khách hàng</th>
          <th>Điện thoại</th>
          <th>Địa chỉ</th>
          <th>Trạng thái</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $user = $_SESSION['login'];
        $sql = "SELECT * FROM orders o INNER JOIN product p ON o.idProduct = p.ProductID WHERE seller = '$user'";
        $result = $p->laydulieu($sql);
        if ($result) {
          foreach ($result as $row) {
            // Đặt class trạng thái tương ứng
            $statusClass = '';
            if ($row['status'] == 'Chờ xử lý') $statusClass = 'pending';
            else if ($row['status'] == 'Thành công') $statusClass = 'success';
            else $statusClass = 'failed';

            echo "<tr>
              <td>{$row['idOrder']}</td>
              <td>{$row['seller']}</td>
              <td>{$row['buyer']}</td>
              <td>{$row['productID']}</td>
              <td>{$row['productName']}</td>
              <td>".number_format($row['productPrice'])."đ</td>
              <td>{$row['nameClient']}</td>
              <td>{$row['sdtClient']}</td>
              <td>{$row['addressClient']}</td>
              <td><span class='status $statusClass'>{$row['status']}</span></td>

              
            ";
            
            if($row['status']== 'Chờ xử lý'){
                echo"<td><div class='action-buttons'> <div class='btn-action'>
              <a href='index.php?page=order&idProductConfirm=".$row['idOrder']."'>Xác nhận đơn hàng</a>
              </div>
              <div class='btn-action'>
              <a href='index.php?page=order&idProductDelete=".$row['idOrder']."'>Hủy đơn hàng</a>
              </div></div></td>";
            }
            echo "</tr>";
          }
         
         
        } else {
          echo "<tr><td colspan='7'>Không có đơn hàng nào</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>

</html>

<?php
// PHP xử lý phía dưới (nếu có)
if(isset($_REQUEST['idProductConfirm'])){
  $idProductConfirm = $_REQUEST['idProductConfirm'];
  $sql3 = "update orders set status = 'Đã xác nhận' where idOrder ='$idProductConfirm'";
  $result3 = $p->themxoa($sql3);
  if($result3){
    echo "<script>
          alert('Xác nhận đơn thành công!');
          window.location.href = 'index.php?page=order';
      </script>";
  }
}
if(isset($_REQUEST['idProductDelete'])){
  $idProductDelete = $_REQUEST['idProductDelete'];
  $sql3 = "update orders set status = 'Đã hủy' where idOrder ='$idProductDelete'";
  $result3 = $p->themxoa($sql3);
  if($result3){
    echo "<script>
          alert('Hủy đơn thành công!');
          window.location.href = 'index.php?page=order';
      </script>";
  }
}
?>
