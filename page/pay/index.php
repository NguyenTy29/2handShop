<?php
// class onlineCheckoutControllẻ
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Thông Tin Mua Hàng</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #e0eafc, #cfdef3);
      /* display: flex; */
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .form-container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 24px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-container label {
      display: block;
      margin-bottom: 8px;
      color: #555;
      font-weight: 600;
    }

    .form-container input[type="text"],
    .form-container input[type="tel"],
    .form-container textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: border 0.3s ease;
    }

    .form-container input:focus,
    .form-container textarea:focus {
      border-color: #007BFF;
      outline: none;
    }

    .payment-options {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .payment-options label {
      font-weight: 500;
      color: #444;
    }

    .form-container button {
      margin-top: 10px;
      width: 100%;
      padding: 14px;
      background-color: #007BFF;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .form-container button:hover {
      background-color: #0056b3;
    }

    .btn-atm {
      margin-top: 10px;
      width: 100%;
      padding: 14px;
      background-color: #28a745; /* Green color for ATM button */
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
      text-align: center; /* Ensure text is centered if it's an <a> tag */
      display: block; /* Make <a> tag behave like a button */
      text-decoration: none; /* Remove underline from <a> tag */
    }

    .btn-atm:hover {
      background-color: #1e7e34; /* Darker green on hover */
    }

    .table-container {
      width: 100%;
      max-width: 900px;
      margin: 40px auto;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }

    thead {
      background-color: #f8f9fa;
    }

    th,
    td {
      padding: 16px;
      border-bottom: 1px solid #eee;
      font-size: 16px;
    }

    th {
      color: #333;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .product-img {
      width: 280px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #ddd;
    }

    /* Trạng thái đơn hàng (nếu dùng sau này) */
    .pending {
      color: #ff9800;
      font-weight: bold;
    }

    .success {
      color: #4caf50;
      font-weight: bold;
    }

    .failed {
      color: #f44336;
      font-weight: bold;
    }
    .btn-momo{
      margin-top: 10px;
      width: 100%;
      padding: 14px;
      background-color: #007BFF;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    /* Responsive */
    @media (max-width: 600px) {

      th,
      td {
        padding: 12px 8px;
        font-size: 14px;
      }

      .product-img {
        width: 60px;
        height: 60px;
      }
    }

    @media (max-width: 600px) {
      .form-container {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Hình ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Giá</th>

        </tr>
      </thead>
      <tbody>
        <?php
        if (isset($_REQUEST['idProductBuy'])) {
          $idProductBuy = $_REQUEST['idProductBuy'];
        }
        $sql = "SELECT * FROM product  WHERE productID = '$idProductBuy'";
        $result = $p->laydulieu($sql);
        if ($result) {
          foreach ($result as $row) {
            $statusClass = '';
            if ($row['status'] == 'Chờ xử lý') $statusClass = 'pending';
            else if ($row['status'] == 'Thành công') $statusClass = 'success';
            else $statusClass = 'failed';

            echo "<tr>
              <td><img src='././Project/images/{$row['productImg']}' alt='Sản phẩm' class='product-img'></td>
              <td>{$row['productName']}</td>
              <td>" . number_format($row['productPrice']) . "₫</td>
              ";
          }
        } else {
          echo "<tr><td colspan='5'>Không có đơn hàng nào</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
  <div class="form-container">
    <h2>Thông Tin Mua Hàng</h2>
    <form method="post">
      <div class="form-group">
        <label for="name">Tên của bạn</label>
        <input type="text" id="name" name="txt-name" placeholder="Nhập tên..." required />
      </div>
      <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input type="tel" id="phone" name="txt-phone" placeholder="Nhập số điện thoại..." required />
      </div>
      <div class="form-group">
        <label for="address">Địa chỉ giao hàng</label>
        <textarea id="address" name="txt-address" placeholder="Nhập địa chỉ..." rows="3" required></textarea>
      </div>

      <!-- Phương thức thanh toán -->
      <div class="form-group">
        <label>Phương thức thanh toán</label>
        <div class="payment-options">
          <label><button type="submit" name="btn-order" value="cod" required> Thanh toán khi nhận hàng</label>
          <!-- Placeholder for existing MoMo button if any, or you can add it similarly -->
          <!-- <button type="submit" name="btn-momo" class="btn-momo">Thanh toán MoMo</button> -->
          
          <!-- ATM Button will be moved below MoMo form -->

        </div>
      </div>
      
      <!-- <button name="btn-pay" type="submit">Đặt hàng</button> -->
    </form>
    <form class="" method="POST" target="_blank" enctype="application/x-www-form-urlencoded" action="Project/page/xulythanhtoanmomo/index.php">
       <!-- <label><button type="submit" name="momo" value="Thanh toán momo QR code"> Thanh toán qua MoMo</label> -->
        <input type="submit" name="momo" class="btn-momo" value="Thanh toán momo QR code" id="">
   </form>

   <a href="index.php?page=vnpay_php&idProductBuy=<?= htmlspecialchars($idProductBuy) ?>" class="btn-atm">Thanh toán ATM</a>

  </div>
</body>

</html>

<?php
if (isset($_REQUEST['btn-order'])) {
  $name = $_REQUEST['txt-name'];
  $sdt = $_REQUEST['txt-phone'];
  $address = $_REQUEST['txt-address'];
  // $method =  $_REQUEST['payment_method'];
  $method =  'Ship cod';

  if (isset($_REQUEST['idProductBuy'])) {
    $idProduct = $_REQUEST['idProductBuy'];
  }
  $sql1 =  "select * from product where productID = '$idProduct'";
  $result1 = $p->laydulieu($sql1);
  if ($result1) {
    $seller  = $result1[0]['saler'];
    $buyer = $_SESSION['login'];
    $status = 'Chờ xử lý';
  }
  $sql2 =  "insert into orders(seller,buyer,idProduct,status,nameClient,sdtClient,addressClient,paymentMethod) Values('$seller','$buyer','$idProduct','$status','$name','$sdt','$address','$method')";
  $result2 =  $p->themxoa($sql2);
  if ($result2) {
    echo '<script>
    alert("Đặt hàng thành công");
    window.location.href = "index.php?page=purchase";
</script>';
  }
} elseif (isset($_REQUEST['btn-momo'])) {

 
}

?>