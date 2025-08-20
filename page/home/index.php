<?php
session_start(); // IMPORTANT: Ensure this is called only ONCE and before ANY output. If already in main index.php, remove from here.
?>
<style>
  .pagination {
    margin-top: 30px;
    text-align: center;
  }

  .pagination a {
    display: inline-block;
    margin: 0 5px;
    padding: 8px 14px;
    background: #f4f4f4;
    border-radius: 6px;
    color: #333;
    text-decoration: none;
    transition: background 0.3s;
    border: 1px solid #ddd;
  }

  .pagination a:hover {
    background: #007bff;
    color: white;
  }

  .pagination a.active {
    background: #007bff;
    color: white;
    font-weight: bold;
  }

  /*box info */
  .chotot-info-box {
    background: linear-gradient(to right, #fffbea, #ffe69c);
    border: 1px solid #ffe08a;
    border-radius: 10px;
    padding: 20px;
    margin: 40px auto;
    width: 90%;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    font-family: sans-serif;
  }

  .chotot-info-box h2 {
    color: #000;
    font-size: 22px;
    margin-bottom: 10px;
  }

  .chotot-info-box p {
    margin: 8px 0;
    line-height: 1.6;
    color: #333;
  }

  .chotot-info-box ul {
    padding-left: 20px;
    margin: 10px 0;
    color: #333;
  }

  .chotot-info-box ul li {
    margin-bottom: 6px;
  }

  .chotot-info-box button {
    margin-top: 10px;
    background: #fff3cd;
    border: 1px solid #ffecb5;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
  }

  /* từ khóa phổ biến */
  .popular-keywords-box {
    background: #fffefc;
    border-top: 4px solid #fcd34d;
    border-radius: 10px;
    padding: 20px;
    margin: 30px auto;
    width: 90%;
    font-family: sans-serif;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
  }

  .popular-keywords-box h3 {
    font-size: 20px;
    color: #333;
    margin-bottom: 15px;
  }

  .keywords-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px;
  }

  .keywords-grid ul {
    list-style: disc;
    padding-left: 20px;
    margin: 0;
  }

  .keywords-grid li {
    margin-bottom: 8px;
    color: #444;
  }

  /* css ô chatbox nhanh ngoài trang  chủ */
  
#chat-container {
  /* width: 100%; */
    width: 320px;
    max-height: 500px;
    position: fixed;
    bottom: 80px;
    right: 20px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    font-family: 'Segoe UI', sans-serif;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    z-index: 1000;
}

/* Header chat */
#chat-header {
    background-color: #3498db;
    color: white;
    padding: 12px 16px;
    font-weight: bold;
    font-size: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#chat-header span {
    cursor: pointer;
    font-size: 16px;
}

/* Vùng tin nhắn */
#chat-messages {
  width: 100%;
    flex: 1;
    overflow-y: auto;
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background-color: #f9f9f9;
    scroll-behavior: smooth;
}

/* Tin nhắn trái - admin */
.chat-message.left {
    /* width: 100%; */
    display: flex;
    justify-content: flex-start;
}

/* Tin nhắn phải - user */
.chat-message.right {
    display: flex;
    justify-content: flex-end;
}

/* Bong bóng chung */
.bubble {
    max-width: 75%;
    padding: 10px 14px;
    border-radius: 18px;
    font-size: 14px;
    line-height: 1.5;
    word-break: break-word;
    white-space: pre-wrap;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    position: relative;
}

/* Bong bóng admin */
.chat-message.left .bubble {
    background-color: #eef1f5;
    color: #333;
    border-top-left-radius: 4px;
}

/* Bong bóng người dùng */
.chat-message.right .bubble {
    background-color: #3498db;
    color: #fff;
    border-top-right-radius: 4px;
}

/* Thanh nhập tin nhắn */
.chat-form {
    display: flex;
    border-top: 1px solid #ddd;
    padding: 10px;
    background: #fff;
}

.chat-form input[type="text"] {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 20px;
    font-size: 14px;
    outline: none;
}

.chat-form button {
    background-color: #3498db;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 20px;
    margin-left: 10px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s ease-in-out;
}

.chat-form button:hover {
    background-color: #2980b9;
}


</style>

<div class="cate-list">
  <div class="banner-slideshow">
    <div class="slides">
      <img src="./Project/images/05cca3a73b31789c414b0592be1787a7-2893641460692669751.jpg" alt="Banner Image 3">
      <img src="./Project/images/7b54ee77e2941a92f048256b4e239a01-2920163717687671870.jpg" alt="Banner Image 1">
      <img src="./Project/images/86004bd119e9d07e376413ebace4373b-2883913672886655493.jpg" alt="Banner Image 2">
    </div>
  </div>
  <div class="cate">
    <div class="cate-child">
      <img src="./Project/images/1000.webp" alt="" width="100px">
      <a href="">
        <h4>Bất động sản</h4>
      </a>
    </div>
    <div class="cate-child">
      <img src="./Project/images/1000.webp" alt="" width="100px">
      <a href="">
        <h4>Bất động sản</h4>
      </a>
    </div>
    <div class="cate-child">
      <img src="./Project/images/1000.webp" alt="" width="100px">
      <a href="">
        <h4>Bất động sản</h4>
      </a>
    </div>
    <div class="cate-child">
      <img src="./Project/images/1000.webp" alt="" width="100px">
      <a href="">
        <h4>Bất động sản</h4>
      </a>
    </div>
    <div class="cate-child">
      <img src="./Project/images/1000.webp" alt="" width="100px">
      <a href="">
        <h4>Bất động sản</h4>
      </a>
    </div>

  </div>

</div>
<div class="product-list">
  <?php
  // Mặc định trang hiện tại là 1 nếu chưa có tham số page_num
  $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
  $limit = 10;
  $offset = ($page - 1) * $limit;

  // Lấy tổng số sản phẩm để tính tổng số trang
  $totalResult = $p->laydulieu("SELECT COUNT(*) as total FROM product");
  $total = $totalResult[0]['total'];
  $totalPages = ceil($total / $limit);
if(isset($_REQUEST['btn-search'])){
          $txtSearch = $_REQUEST['txt-search'];
          $sql = "select * from  product where productName like '%$txtSearch%'";
        }else{
          $sql = "SELECT * FROM product LIMIT $limit OFFSET $offset";
        }
  // Lấy danh sách sản phẩm theo phân trang
  $result = $p->laydulieu($sql);

  // Hiển thị sản phẩm
  if ($result) {
    foreach ($result as $row) {
      echo '<a href="index.php?page=product-detail&idproduct=' . $row['productID'] . '">';
      echo '<div class="product-child">
                    <div class="product-img">
                        <img src="./Project/images/' . $row['productImg'] . '" alt="">
                    </div>
                    <div class="product-name">
                        <h4>' . $row['productName'] . '</h4>
                    </div>
                    <div class="product-price">
                        <h3>' . number_format($row['productPrice']) . ' đ</h3>
                    </div>
                </div>';
      echo '</a>';
    }
  } else {
    echo "<p>Không có sản phẩm nào.</p>";
  }

  // Hiển thị phân trang
  if ($totalPages > 1) {
    echo '<div class="pagination">';
    for ($i = 1; $i <= $totalPages; $i++) {
      $active = ($i == $page) ? 'active' : '';
      echo "<a class='$active' href='index.php?page=home&page_num=$i'>$i</a>";
    }
    echo '</div>';
  }
  ?>
</div>
<div class="chotot-info-box">
  <h2>Chợ Siêu rẻ - Chợ Mua Bán, Rao Vặt Trực Tuyến Hàng Đầu Của Người Việt</h2>
  <p>Chợ Siêu rẻ chính thức gia nhập thị trường Việt Nam vào đầu năm 2025, với mục đích tạo ra cho bạn một kênh rao vặt trung gian, kết nối người mua với người bán lại với nhau bằng những giao dịch cực kỳ đơn giản, tiện lợi, nhanh chóng, an toàn, mang đến hiệu quả bất ngờ.</p>

  <p>Đến nay, Chợ Siêu rẻ tự hào là Website rao vặt được ưa chuộng hàng đầu Việt Nam. Hàng ngàn món hàng từ <strong>Bất động sản</strong>, <strong>Nhà cửa</strong>, <strong>Xe cộ</strong>, <strong>Đồ điện tử</strong>, <strong>Thú cưng</strong>, <strong>Vật dụng cá nhân</strong>... đến <strong>tìm việc làm</strong>, <strong>thông tin tuyển dụng</strong>, <strong>các dịch vụ</strong> - du lịch được đăng tin, rao bán trên Chợ Siêu rẻ.</p>

  <p>Với Chợ Siêu rẻ, bạn có thể dễ dàng mua bán, trao đổi bất cứ một loại mặt hàng nào, dù đó là đồ cũ hay đồ mới với nhiều lĩnh vực:</p>
  <ul>
    <li><strong>Bất động sản:</strong> Cho thuê, Mua bán nhà đất, căn hộ chung cư, văn phòng mặt bằng kinh doanh...</li>
    <li><strong>Phương tiện di lại:</strong> Mua bán ô tô, xe máy cũ độ bền cao, giá cả hợp lý, giấy tờ đầy đủ.</li>
    <li><strong>Đồ dùng cá nhân:</strong> Quần áo, giày dép, túi xách, đồng hồ...</li>
    <li><strong>Đồ điện tử:</strong> Điện thoại di động, máy tính bảng, laptop, tivi, loa, amply, máy giặt, tủ lạnh...</li>
    <li><strong>Vật nuôi, thú cưng:</strong> Gà, chó (poodle, pug...), mèo (mèo Anh, mèo Munchkin...), cá, hamster...</li>
    <li><strong>Tuyển dụng:</strong> Hàng triệu công việc hấp dẫn, phù hợp tại <em>Việc Làm Tốt</em>.</li>
    <li><strong>Dịch vụ, du lịch:</strong> Khách sạn, máy bay, vé xe, tour du lịch, voucher ưu đãi.</li>
    <li><strong>Đồ ăn, thực phẩm:</strong> Các món ăn được chế biến thơm ngon, an toàn, giá hợp lý.</li>
  </ul>

  <p>Mỗi người trong chúng ta đều có những sản phẩm đã qua sử dụng và không cần dùng tới nữa. Vậy còn chần chờ gì nữa mà không để nó trở nên giá trị hơn với người khác.</p>
  <p>Chúc các bạn có những trải nghiệm mua bán tuyệt vời trên Chợ Siêu rẻ.</p>

  <!-- <button onclick="toggleBoxInfo(this)">Thu gọn</button> -->
</div>
<div class="popular-keywords-box">
  <h3>Các từ khóa phổ biến</h3>
  <div class="keywords-grid">
    <ul>
      <li>Điện Thoại iPhone</li>
      <li>Máy tính để bàn giá rẻ</li>
      <li>Micro cũ</li>
      <li>Máy tính để bàn cũ</li>
      <li>Macbook</li>
    </ul>
    <ul>
      <li>Dàn karaoke cũ</li>
      <li>Ống kính (lens) cũ</li>
      <li>Tai Nghe Cũ</li>
      <li>Máy Tính Bảng Cũ</li>
      <li>iPhone 12 Pro Max cũ</li>
    </ul>
    <ul>
      <li>Tivi cũ giá rẻ</li>
      <li>Máy ảnh cũ</li>
      <li>Amply</li>
      <li>Laptop Cũ</li>
    </ul>
    <ul>
      <li>Điện thoại Samsung Cũ</li>
      <li>Máy quay cũ</li>
      <li>Loa Cũ</li>
      <li>Điện Thoại Cũ</li>
    </ul>
  </div>
</div>



<!-- Chat Icon -->
<!-- <div id="chat-icon" onclick="toggleChat(true)">
  💬
</div> -->

<!-- Chat Box -->
<div id="chat-container" style="display: none;">
  <div id="chat-header">Chat với Admin <span onclick="toggleChat(false)" style="cursor:pointer;">✖</span></div>
  <div id="chat-messages">
    <?php
    // Ensure session is started at the very top of your main index.php or a core include file
    // If not, uncomment the session_start() at the very top of this file.

    echo "<!-- Debugging Session Login: ";
    var_dump(isset($_SESSION['login']) ? $_SESSION['login'] : 'Session login not set');
    echo " -->";

    if (isset($_SESSION['login'])) {
        $sender = $_SESSION['login'];
        $receiver = 'admin'; // Target admin user

        $sql_messages = "SELECT * FROM message WHERE (sender='{$p->connect()->real_escape_string($sender)}' AND receiver='{$p->connect()->real_escape_string($receiver)}') OR (sender='{$p->connect()->real_escape_string($receiver)}' AND receiver='{$p->connect()->real_escape_string($sender)}') ORDER BY timestamp ASC";
        
        echo "<!-- Debugging SQL Query: ";
        var_dump($sql_messages);
        echo " -->";
        
        $messages_result = $p->laydulieu($sql_messages);

        echo "<!-- Debugging Messages Result: ";
        var_dump($messages_result);
        echo " -->";

        if ($messages_result) {
            foreach ($messages_result as $msg) {
                $message_text = htmlspecialchars($msg['text']);
                if ($msg['sender'] == $sender) { // Current user's message
                    echo '<div class="chat-message right"><div class="bubble">'.nl2br($message_text).'</div></div>';
                } else { // Admin's message
                    echo '<div class="chat-message left"><div class="bubble">'.nl2br($message_text).'</div></div>';
                }
            }
        } else {
            echo "<!-- No messages found or error in query. -->";
        }
    } else {
        echo '<p style="text-align:center; padding:10px;">Vui lòng <a href="index.php?page=login">đăng nhập</a> để chat.</p>';
    }
    ?>
  </div>
  <?php if (isset($_SESSION['login'])): ?>
  <form method="POST" action="index.php?page=home&chat=open#chat-messages" class="chat-form" autocomplete="off">
    <input type="text" name="text" placeholder="Nhập tin nhắn..." required>
    <button type="submit" name="send">Gửi</button>
  </form>
  <?php endif; ?>
</div>
<script>
  function toggleChat(scrollToBottom = false) {
    const chatBox = document.getElementById("chat-container");
    const chatIcon = document.getElementById("chat-icon");
    const isOpen = chatBox.style.display === "flex";

    chatBox.style.display = isOpen ? "none" : "flex";
    // chatIcon.style.display = isOpen ? "block" : "none"; // Optional: hide icon when chat is open

    if (!isOpen && scrollToBottom) { // If opening and scrollToBottom is true
        setTimeout(() => {
            const chatMessages = document.getElementById("chat-messages");
            if(chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 100); // Ensure content is visible before scrolling
    }
  }

  // Check if chat should be open on page load (e.g., after sending a message)
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('chat') === 'open') {
        toggleChat(true); // Open chat and scroll to bottom
    }

    // Initial scroll to bottom if chat messages are already visible (e.g. if not display:none initially for some reason)
    const chatMessages = document.getElementById("chat-messages");
    if (chatMessages && document.getElementById("chat-container").style.display === 'flex') {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
  });

</script>
<?php
if (isset($_REQUEST['send']) && isset($_SESSION['login'])) {
  $text = $_REQUEST['text'];
  $current_user_sender = $_SESSION['login'];
  $admin_receiver = 'admin';

  if (trim($text) != '') {
    // Again, ensure $p->themxoa sanitizes inputs, or sanitize here.
    // $text_escaped = $p->connect()->real_escape_string($text);
    // $current_user_sender_escaped = $p->connect()->real_escape_string($current_user_sender);
    // $admin_receiver_escaped = $p->connect()->real_escape_string($admin_receiver);

    $sql_insert_message = "INSERT INTO message(sender, receiver, text) VALUES ('{$current_user_sender}', '{$admin_receiver}', '{$p->connect()->real_escape_string($text)}')";
    $result1 = $p->themxoa($sql_insert_message);
    if($result1){
       // Redirect to keep the chat open and scroll to the new message
       echo "<script>
            window.location.href = 'index.php?page=home&chat=open#chat-messages';
        </script>";
       exit; // Important to prevent further script execution
    }
  }
}
?>
<script>
window.onload = function() {
    const chatBox = document.getElementById('chat-messages');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
}

</script>