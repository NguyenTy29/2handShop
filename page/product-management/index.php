   <style>
/* Toàn trang */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to right, #f9f9f9, #e0ecff);
  margin: 0;
  padding: 0;
}

/* Vùng quản lý */
.product-management {
  max-width: 1200px;
  margin: 40px auto;
  background-color: #fff;
  padding: 24px;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
}

/* Nút đăng sản phẩm */
.btn-uploadProduct {
  text-align: right;
  margin-bottom: 20px;
}

.btn-uploadProduct button {
  background-color: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 15px;
  transition: background-color 0.3s;
}

.btn-uploadProduct button:hover {
  background-color: #0056b3;
}

/* Bảng sản phẩm */
.table-product {
  width: 100%;
  border-collapse: collapse;
}

.table-product thead {
  background-color: #007bff;
  color: white;
  text-transform: uppercase;
  font-size: 13px;
  letter-spacing: 0.5px;
}

.table-product th,
.table-product td {
  padding: 14px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

.table-product tr:nth-child(even) {
  background-color: #f9f9f9;
}

.table-product tr:hover {
  background-color: #e9f2ff;
}

/* Hình ảnh sản phẩm */
.table-product img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Trạng thái */
.table-product td:nth-child(6) {
  font-weight: bold;
  color: #333;
}

/* Mô tả */
.table-product td:nth-child(7) {
  max-width: 200px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Hành động */
.table-product a {
  text-decoration: none;
  padding: 6px 10px;
  margin: 0 4px;
  border-radius: 6px;
  font-size: 14px;
  transition: 0.3s ease;
}

.table-product a:hover {
  opacity: 0.8;
}

.table-product a:first-child {
  background-color: #dc3545;
  color: white;
}

.table-product a:last-child {
  background-color: #28a745;
  color: white;
}

/* Responsive */
@media (max-width: 768px) {
  .table-product th, .table-product td {
    font-size: 13px;
    padding: 10px;
  }

  .table-product img {
    width: 60px;
    height: 60px;
  }

  .btn-uploadProduct {
    text-align: center;
  }
}
</style>

   <div class="product-management">
        <div class="btn-uploadProduct">
            <a href="index.php?page=addProduct"><button>Đăng bán sản phẩm mới</button></a>
            
        </div>
        <table class="table-product">
            <thead>
                <tr>
                    <th>ID sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Trạng thái</th>
                    <th>Mô tả</th>
                    <th>Hoạt động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $saler = $_SESSION['login'];
                $sql = "Select * from product where saler ='$saler'";
                $result = $p->laydulieu($sql);
                for($i=0;$i<count($result);$i++){
                    echo'<tr>
                    <td>'.$result[$i]['productID'].'</td>
                    <td><img src="./Project/images/'.$result[$i]['productImg'].'" alt=""></td>
                    <td>'.$result[$i]['productName'].'</td>
                    <td>'.$result[$i]['productPrice'].' đ</td>
                    <td>'.$result[$i]['productCate'].'</td>
                    <td>'.$result[$i]['trangthai'].'</td>
                    <td>'.$result[$i]['detail'].'</td>
                    <td><a href="index.php?page=product-management&iddelete='.$result[$i]['productID'].'">Xóa</a>|<a href="index.php?page=editProduct&idProEdit='.$result[$i]['productID'].'">Sửa</a></td>
                </tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
    if(isset($_REQUEST['iddelete'])){
        $iddelete = $_REQUEST['iddelete'];
        $sqlDelete = "delete from product where productID = '$iddelete'";
        $reult = $p->themxoa($sqlDelete);
        if($result){
            echo "<script>
            alert('Xóa thành công!');
            window.location.href = 'index.php?page=product-management';
        </script>";
        }
        
    }

    ?>
