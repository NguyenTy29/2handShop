<style>
 
.acc-child{
  height: 400px;
  /* width: 300px; */
  background: #fff;
  width: 250px;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  font-family: 'Segoe UI', sans-serif;
  border: 1px solid #e0e0e0;
  position: absolute;
  /* top: 100%; */
  right: 0;
  z-index: 1000;
  margin-top: 5px;
}
.order h3 {
  font-size: 15px;
  font-weight: bold;
  color: #555;
  margin-bottom: 12px;
  border-left: 3px solid #3498db;
  padding-left: 8px;
}

.quanli {
  margin: 6px 0;
}

.quanli a {
  width: 100%;
  /* display: flex; */
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #333;
  padding: 8px 12px;
  border-radius: 6px;
  transition: all 0.2s ease;
}

.quanli a:hover {
  background-color: #f0f4ff;
  color: #007bff;
}


</style>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Chợ Siêu Rẻ </title>
  <link rel="stylesheet" href="./Project/css/styleMain.css?v=1">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-..."
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
</head>

<body>

  <div class="header">
    <nav class="navbar">
      <div class="navbar-left">
        <div class="logo">
          <a href="index.php?page=home">chợ<b>SiêuRẻ</b></a>
        </div>
        <ul class="nav-links">
          <!-- <li>Chợ Tốt</li>
        <li>Nhà Tốt</li>
        <li>Chợ Tốt Xe</li>
        <li>Việc Làm Tốt</li> -->
        </ul>
      </div>
      <div class="navbar-center">
        <select class="location-select">
          <option>Toàn Quốc</option>
          <!-- Thêm các tỉnh thành khác nếu muốn -->
        </select>
        <form action="">
          <input name="txt-search" type="text" placeholder="Tìm kiếm sản phẩm trên Chợ Tốt">
          <button type="submit" name="btn-search" class="search-btn">🔍</button>
        </form>
        
      </div>
      <div class="navbar-right">
        <a href="index.php?page=chatbox"><i class="fa fa-comments" aria-hidden="true"></i> Hộp thoại</a>
        <!-- <a href=""><i class="fa fa-shopping-cart" aria-hidden="true"></i> Giỏ hàng</a> -->
        <a href="">Trợ giúp</a>
        <div class="Acc-tools"> <label for="checkAcc"><i class="fa fa-user-circle" aria-hidden="true"></i> 
        <?php
        if(isset($_SESSION['login'])){
          $user = $_SESSION['login'];
          echo $user;
        }else{
          echo'Tài khoản';
        }
        ?>
         <i class="fa fa-chevron-down" aria-hidden="true"></i></label>
          <input hidden id="checkAcc" name="checkAcc" type="checkbox">
          <div hidden class="acc-child">
            <div class="order">
              <h3>Quản lí đơn hàng</h3>
              <div class="quanli">
                <a href="index.php?page=purchase"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Đơn mua</a>
              </div>
              <div class="quanli">
                <a href="index.php?page=order"><i class="fa fa-address-book" aria-hidden="true"></i> Đơn bán</a>
              </div>

            </div>
            <div class="order">
              <h3>Quản lí sản phẩm</h3>
              <div class="quanli">
                <a href="index.php?page=product-management"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sản phẩm của tôi</a>
              </div>
              

            </div>
            <div class="order">
              <h3>Tiện ích</h3>
              <div class="quanli">
                <a href=""><i class="fa fa-shopping-cart" aria-hidden="true"></i> Đánh giá</a>
              </div>
              <div class="quanli">
                <a href=""><i class="fa fa-address-book" aria-hidden="true"></i> Tin đăng</a>
              </div>
            </div>
            <a href="index.php?page=logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a>
          </div>
        </div>

        <button class="post-btn">📝 ĐĂNG TIN</button>
      </div>
    </nav>
  </div>
  <div class="body">
    <div class="body-main">

    