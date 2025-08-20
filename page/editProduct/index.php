<form action="#" method="post" enctype="multipart/form-data">
<div class="addProduct">
<h2>SỬA SẢN PHẨM</h2>

<?php
if(isset($_REQUEST['idProEdit'])){
    $idProEdit = $_REQUEST['idProEdit'];
    $sql = "select * from product where productID = '$idProEdit'";
    $result = $p->laydulieu($sql);
}

?>
<div class="newPro">
    <p>Tên sản phẩm :</p>
    <input value="<?php
    echo $result[0]['productName'];
    ?>" name="txt-name" type="text">
</div>
<div class="newPro">
    <p>Danh mục sản phẩm :</p>
    <input value="<?php
    echo $result[0]['productCate'];
    ?>" name="txt-cate" type="text">
</div>
<div class="newPro">
    <p>Giá sản phẩm :</p>
    <input value="<?php
    echo $result[0]['productPrice'];
    ?>" name="txt-price" type="text">
</div>
<div class="newPro">
    <p>Trạng thái :</p>
    <input value="<?php
    echo $result[0]['trangthai'];
    ?>" name="txt-trangthai" type="text">
</div>
<div class="newPro">
    <p>Hình ảnh sản phẩm :</p>
    <input value="<?php
    echo $result[0]['productImg'];
    ?>" name="img" type="file">
</div>
<div class="newPro">
    <p>Mô tả sản phẩm :</p>
    <textarea name="txt-detail" id="">
<?php
    echo $result[0]['detail'];
    ?>
    </textarea>
</div>
<div class="submit-btn">
    <button name="btnEdit" type="submit">Sửa sản phẩm</button>
</div>
</div>
</form>
<?php
    if(isset($_REQUEST['btnEdit'])){
        $name = $_REQUEST['txt-name'];
        $cate = $_REQUEST['txt-cate'];
        $price = $_REQUEST['txt-price'];
        $detail = $_REQUEST['txt-detail'];
        $trangthai =$_REQUEST['txt-trangthai'];
        // $saler =$_SESSION['login'];
        $img = basename($_FILES['img']['name']);
        $target_name = './Project/images/';
        $taget_full =  $target_name . $img;
        move_uploaded_file($_FILES['img']['tmp_name'], $taget_full);
        $result= $p->themxoa( "update product set productName = '$name',productCate ='$cate',productPrice='$price',trangthai = '$trangthai',productImg ='$img',detail='$detail'  where productID ='$idProEdit'");
        if($result){
            echo "<script>
            alert('Chỉnh sửa sản phẩm thành công!');
            window.location.href = 'index.php?page=product-management';
        </script>"; 
        }
    }
?>