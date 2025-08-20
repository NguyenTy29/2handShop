<form action="#" method="post" enctype="multipart/form-data">
<div class="addProduct">
<h2>ĐĂNG TẢI SẢN PHẨM</h2>
<div class="newPro">
    <p>Tên sản phẩm :</p>
    <input name="txt-name" type="text">
</div>
<div class="newPro">
    <p>Danh mục sản phẩm :</p>
    <input name="txt-cate" type="text">
</div>
<div class="newPro">
    <p>Giá sản phẩm :</p>
    <input name="txt-price" type="text">
</div>
<div class="newPro">
    <p>Hình ảnh sản phẩm :</p>
    <input name="img" type="file">
</div>
<div class="newPro">
    <p>Mô tả sản phẩm :</p>
    <textarea  name="txt-detail" id="">

    </textarea>
</div>
<div class="submit-btn">
    <button name="btnAdd" type="submit">Thêm sản phẩm</button>
</div>
</div>
</form>
<?php
    if(isset($_REQUEST['btnAdd'])){
        $name = $_REQUEST['txt-name'];
        $cate = $_REQUEST['txt-cate'];
        $price = $_REQUEST['txt-price'];
        $detail = $_REQUEST['txt-detail'];
        $trangthai ='còn hàng';
        $saler =$_SESSION['login'];
        $img = basename($_FILES['img']['name']);
        $target_name = './Project/images/';
        $taget_full =  $target_name . $img;
        move_uploaded_file($_FILES['img']['tmp_name'], $taget_full);
        $result= $p->themxoa( "insert into product(productName,productPrice,productImg,productCate,saler,trangthai,detail)VALUES ('$name','$price','$img','$cate','$saler','$trangthai','$detail');");
        if($result){
            echo "<script>
            alert('Đăng tải sản phẩm mới thành công!');
            window.location.href = 'index.php?page=product-management';
        </script>"; 
        }
    }
?>