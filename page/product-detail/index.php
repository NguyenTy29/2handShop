<style>
    /* Basic Reset & Body */
    body { /* Assuming this page might be included in a larger layout with its own body styles */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background-color: #f4f6f8;
        color: #333;
    }

    .product-detail-page-container { /* Add a wrapper for the whole page if needed */
        max-width: 1100px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    /* Image Zoom Styling */
    .image-zoom-container {
        width: 100%; /* Adjust as needed, e.g., 400px */
        max-width: 450px; /* Max width of the zoom area */
        /* height: 400px; */ /* Optional: Set a fixed height or make it responsive */
        overflow: hidden;
        position: relative;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        cursor: zoom-in; /* Indicate zoom capability */
        margin-bottom: 15px; /* Space below main image */
    }

    #mainProductImage {
        display: block;
        width: 100%;
        height: auto;
        transition: transform 0.3s ease; /* Smooth zoom transition */
        transform-origin: center center; /* Default origin */
        border-radius: 10px; /* Match container's radius if image is flush */
    }

    .image-zoom-container:hover #mainProductImage {
        transform: scale(1.75); /* Zoom level, adjust as desired */
    }
    
    .img-child {
        display: flex;
        gap: 10px;
        margin-top: 10px;
        flex-wrap: wrap; /* Allow wrapping if many small images */
    }

    .img-child img {
        width: 80px; /* Adjust size of thumbnails */
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.3s ease, transform 0.2s ease;
    }

    .img-child img:hover {
        border-color: #007bff; /* Highlight on hover */
        transform: scale(1.05);
    }
    
    .saler {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fdfdfd;
    /* padding: 16px 20px; */
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    /* margin-top: 24px; */
    gap: 16px;
    flex-wrap: wrap;
}

.saler-infor {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
    min-width: 250px;
}

.saler-infor .img {
    font-size: 32px;
    color: #3f51b5;
    background-color: #e8eaf6;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.infor-detail h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.infor-detail p {
    margin: 2px 0;
    font-size: 14px;
    color: #666;
}

.rate {
    text-align: right;
    min-width: 100px;
}

.rate h2 {
    margin: 0;
    font-size: 20px;
    color: #ff9800;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
}

.rate a {
    font-size: 13px;
    color: #007BFF;
    text-decoration: none;
    display: inline-block;
    margin-top: 4px;
}

.rate a:hover {
    text-decoration: underline;
}
.infor-product section .buy {
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 10px;
  margin-top: 20px;
}

.infor-product section .buy .phone,
.infor-product section .buy .chat,
.infor-product section .buy .btnBuy {
  flex: 1 1 30%;
  background-color: #ff5722;
  height: 50px;
  color: #fff;
  text-align: center;
  line-height: 50px;
  border-radius: 8px;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.infor-product section .buy .btnBuy {
  background-color: #ffc107;
  color: #000;
}

.infor-product section .buy .chat:hover,
.infor-product section .buy .phone:hover,
.infor-product section .buy .btnBuy:hover {
  opacity: 0.8;
  cursor: pointer;
}

.buy .chat a,
.btnBuy a {
  display: block;
  color: inherit;
  text-decoration: none;
  width: 100%;
  height: 100%;
}


.detail {
  padding: 20px;
  background-color: #ffffff;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
  max-width: 1000px;
  margin: 30px auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.detail h2 {
  text-align: center;
  color: #ff5722;
  font-size: 28px;
  margin-bottom: 20px;
  font-weight: bold;
}

.detail .content {
  font-size: 16px;
  line-height: 1.6;
  color: #333;
  padding: 10px;
}

.detail img {
  max-width: 100%;
  height: auto;
  display: block;
  margin: 15px auto;
  border-radius: 10px;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

/* Comments Section Styling */
.comments-section {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.comments-section h3 {
    font-size: 22px;
    color: #333;
    margin-bottom: 20px;
}

.comment-form textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
    margin-bottom: 10px;
    min-height: 80px;
    font-family: inherit;
    font-size: 15px;
}

.comment-form button {
    background-color: #007bff;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.comment-form button:hover {
    background-color: #0056b3;
}

.comment-list {
    margin-top: 20px;
    list-style-type: none;
    padding: 0;
}

.comment-item {
    background-color: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    border: 1px solid #eef;
}

.comment-item .comment-author {
    font-weight: bold;
    color: #0056b3;
    margin-bottom: 5px;
}

.comment-item .comment-date {
    font-size: 0.85em;
    color: #777;
    margin-bottom: 8px;
}

.comment-item .comment-text {
    font-size: 1em;
    line-height: 1.5;
    color: #444;
}
.no-comments {
    color: #777;
    font-style: italic;
}

</style>
<?php
if(isset($_REQUEST['idproduct'])){
    $idpro = $_REQUEST['idproduct'];
}

$commentMessage = '';
// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    if (isset($_SESSION['login']) && !empty(trim($_POST['comment_text']))) {
        $user_username = $_SESSION['login'];
        $product_id_comment = $p->connect()->real_escape_string($idpro);
        $comment_text = $p->connect()->real_escape_string(trim($_POST['comment_text']));

        $insertCommentSql = "INSERT INTO product_comments (product_id, user_username, comment_text) VALUES ('$product_id_comment', '$user_username', '$comment_text')";
        
        if ($p->themxoa($insertCommentSql)) {
            $commentMessage = "<p style='color:green;'>Bình luận của bạn đã được gửi.</p>";
            // Optional: Redirect to clear POST data and prevent re-submission on refresh
            // header("Location: index.php?page=product-detail&idproduct=" . $idpro . "#comments-section");
            // exit;
        } else {
            $commentMessage = "<p style='color:red;'>Lỗi: Không thể gửi bình luận.</p>";
        }
    } elseif (!isset($_SESSION['login'])) {
        $commentMessage = "<p style='color:red;'>Vui lòng đăng nhập để bình luận.</p>";
    } else {
        $commentMessage = "<p style='color:red;'>Vui lòng nhập nội dung bình luận.</p>";
    }
}

// Fetch product details
$sql = "select * from product p inner join thongtincanhan t on p.saler = t.username where productID = '$idpro'";
$result = $p->laydulieu($sql);

// Fetch comments for this product
$fetchCommentsSql = "SELECT pc.*, tc.ten as commenter_name FROM product_comments pc JOIN taikhoan tc ON pc.user_username = tc.username WHERE pc.product_id = '".$p->connect()->real_escape_string($idpro)."' ORDER BY pc.created_at DESC";
$comments = $p->laydulieu($fetchCommentsSql);

?>
<div class="infor-product">
    <aside style="max-width: 450px; width: 100%;"> 
        <?php
        // Main image with zoom container
        echo '<div class="image-zoom-container">';
        echo '<img src="./Project/images/'.$result[0]['productImg'].'" alt="'.$result[0]['productName'].'" id="mainProductImage">';
        echo '</div>';
        ?>
        <div class="img-child">
        <?php
        // Displaying child images - assuming they might be different in a real scenario
        // For now, using the same image. If different, loop through an array of images.
        $image_path = './Project/images/'.$result[0]['productImg'];
        $product_name_alt = htmlspecialchars($result[0]['productName']);
        for ($i = 0; $i < 4; $i++) { // Assuming 4 thumbnails
            echo '<img src="'.$image_path.'" alt="Thumbnail '.($i+1).' for '.$product_name_alt.'" onclick="document.getElementById(\'mainProductImage\').src=this.src">';
        }
        ?>
        </div>
    </aside>
    <section>
        <div class="product-name">
            <?php
            echo'<h2>'.$result[0]['productName'].'</h2>';
            ?>
            
        </div>
        <div class="product-price">
        <?php
            echo'<h2>'.number_format($result[0]['productPrice']) .' đ</h2>';
            echo'<h2 style="text-transform: uppercase;">'.$result[0]['trangthai'] .'</h2>';
            ?>
        
        </div>
        <p><i class="fa fa-map-marker" aria-hidden="true"></i>  Daklak</p>
        <p><i class="fa fa-calendar" aria-hidden="true"></i>  5 ngày trước</p>
    <div class="buy">
        <div class="phone">
            <?php
            echo'Số điện thoại : '.$result[0]['sdt'].'';
            ?>
            
        </div>
        <!-- <div class="chat"> -->
            <?php
            if(isset($_REQUEST['idproduct'])){
                $idpro = $_REQUEST['idproduct'];
            }
            $sql = "select * from product where productID ='$idpro'; ";
            $nameSaler = $p->laydulieu($sql); 
            if($nameSaler[0]['saler']!= $_SESSION['login']){
                echo'<div class="chat"><a href="index.php?page=chatbox&idreceiver='.$nameSaler[0]['saler'].'">Chat</a></div>';
            }
            ?>
            
        <!-- </div> -->
        
    </div>
    
    <?php
        if($nameSaler[0]['saler']!= $_SESSION['login']){
                echo'<div class="btnBuy"><a href="index.php?page=pay&idProductBuy='.$nameSaler[0]['productID'].'">Mua</a></div>';
            }
    ?>
    
    <div class="saler">
        <div class="saler-infor">
            <div class="img">
            <i class="fa fa-users" aria-hidden="true"></i>
            </div>
            <div class="infor-detail">
                <?php
                echo' <h5>'.$result[0]['ten'].'</h5>';
                ?>
               
                <p>Phản hồi : 90%</p>
                <p><i class="fa fa-circle" aria-hidden="true"></i> Hoạt động 3 giờ trước</p>
            </div>
        </div>
        <div class="rate">
            <h2>4.9 <i class="fa fa-star" aria-hidden="true"></i></h2>
            <a href="">99 đánh giá</a>
           
        </div>
    </div>
    <div class="detail">
        <h2>Mô tả chi tiết</h2>
        
        <?php
            echo'<p>'.$result[0]['detail'].'</p>';
        ?>
    </div>
    </section>
</div>

<!-- Comments Section -->
<div class="comments-section" id="comments-section">
    <h3>Bình luận về sản phẩm</h3>

    <?php if (!empty($commentMessage)) echo $commentMessage; ?>

    <?php if (isset($_SESSION['login'])): ?>
        <form method="POST" action="index.php?page=product-detail&idproduct=<?= htmlspecialchars($idpro) ?>#comments-section" class="comment-form">
            <textarea name="comment_text" placeholder="Viết bình luận của bạn..." required></textarea>
            <button type="submit" name="submit_comment">Gửi bình luận</button>
        </form>
    <?php else: ?>
        <p>Vui lòng <a href="index.php?page=login">đăng nhập</a> để để lại bình luận.</p>
    <?php endif; ?>

    <ul class="comment-list">
        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $comment): ?>
                <li class="comment-item">
                    <p class="comment-author"><?= htmlspecialchars($comment['commenter_name'] ?: $comment['user_username']) ?></p>
                    <p class="comment-date"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></p>
                    <p class="comment-text"><?= nl2br(htmlspecialchars($comment['comment_text'])) ?></p>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-comments">Chưa có bình luận nào cho sản phẩm này.</p>
        <?php endif; ?>
    </ul>
</div>
<!-- End Comments Section -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.image-zoom-container');
    const img = document.getElementById('mainProductImage');

    if (container && img) {
        container.addEventListener('mousemove', function(e) {
            // Calculate mouse position relative to the container
            const rect = container.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Convert to percentage
            const xPercent = (x / container.offsetWidth) * 100;
            const yPercent = (y / container.offsetHeight) * 100;

            // Set transform-origin
            img.style.transformOrigin = `${xPercent}% ${yPercent}%`;
        });

        // Optional: Reset transform-origin when mouse leaves
        container.addEventListener('mouseleave', function() {
            img.style.transformOrigin = 'center center';
        });
    }

    // Thumbnail click functionality (already in your echo for thumbnails)
    // document.querySelectorAll('.img-child img').forEach(thumbnail => {
    //     thumbnail.addEventListener('click', function() {
    //         if(img) {
    //             img.src = this.src; // Update main image source
    //         }
    //     });
    // });
});
</script>