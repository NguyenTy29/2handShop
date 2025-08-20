<style>
/* Wrapper */
#chat-box.chatbox {
    display: flex;
    width: 100%;
    max-width: 1200px;
    margin: 30px auto;
    border: 1px solid #ddd;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    height: 600px;
    background: #fff;
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar */
.chatbox aside {
    width: 300px;
    background: #f8f9fa;
    border-right: 1px solid #e0e0e0;
    overflow-y: auto;
    padding: 20px;
}

.receiver {
    display: flex;
    align-items: center;
    padding: 12px 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: background 0.2s;
    cursor: pointer;
}

.receiver:hover {
    background-color: #e9ecef;
}

.receiver .avt {
    font-size: 30px;
    color: #6c757d;
    margin-right: 12px;
}

.receiver .name h3 {
    font-size: 16px;
    font-weight: 500;
    margin: 0;
    color: #212529;
}

/* Chat section */
#chat-section {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 20px;
    position: relative;
    overflow-y: auto;
}

.noti {
    text-align: center;
    color: #6c757d;
    margin-top: 200px;
}

.receiver-text,
.sender-text {
    max-width: 60%;
    padding: 10px 15px;
    margin: 10px;
    border-radius: 20px;
    font-size: 15px;
    line-height: 1.4;
    word-wrap: break-word;
}

.receiver-text {
    background: #e9ecef;
    align-self: flex-start;
    color: #212529;
}

.sender-text {
    background: #4dabf7;
    align-self: flex-end;
    color: #fff;
}

.text-box {
    position: sticky;
    /* z-index: 1000; */
    bottom: 0px;
    background: #fff;
    padding: 10px 0;
    display: flex;
    border-top: 1px solid #dee2e6;
    margin-top: auto;
}

.text-box form {
    display: flex;
    width: 100%;
    gap: 10px;
    padding: 0 20px;
}

.text-box input[type="text"] {
    flex: 1;
    padding: 10px 15px;
    border-radius: 20px;
    border: 1px solid #ced4da;
    outline: none;
    font-size: 15px;
}

.text-box button {
    background-color: #0d6efd;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.text-box button:hover {
    background-color: #0b5ed7;
}

/* Scrollbar Styling */
.chatbox aside::-webkit-scrollbar,
#chat-section::-webkit-scrollbar {
    width: 6px;
}

.chatbox aside::-webkit-scrollbar-thumb,
#chat-section::-webkit-scrollbar-thumb {
    background-color: #adb5bd;
    border-radius: 10px;
}

</style>
<div id="chat-box" class="chatbox">
    <aside>
        <?php
$user = $_SESSION['login'];
$displayedUsers = []; // Mảng để lưu các tên đã hiển thị

// Lấy danh sách người dùng mà user đã gửi tin nhắn tới
$result = $p->laydulieu("SELECT * FROM message WHERE sender = '$user'");
if ($result) {
    for ($i = 0; $i < count($result); $i++) {
        $receiver = $result[$i]['receiver'];
        if (!in_array($receiver, $displayedUsers)) {
            echo '<a href="index.php?page=chatbox&idreceiver=' . $receiver . '">
                <div class="receiver">
                    <div class="avt">
                        <i class="fa fa-user-circle" aria-hidden="true"></i>
                    </div>
                    <div class="name">
                        <h3>' . $receiver . '</h3>
                    </div>
                </div>
            </a>';
            $displayedUsers[] = $receiver;
        }
    }
}

// Lấy danh sách người dùng đã gửi tin nhắn đến user
$result2 = $p->laydulieu("SELECT * FROM message WHERE receiver = '$user'");
if ($result2) {
    for ($i = 0; $i < count($result2); $i++) {
        $sender = $result2[$i]['sender'];
        if (!in_array($sender, $displayedUsers)) {
            echo '<a href="index.php?page=chatbox&idreceiver=' . $sender . '">
                <div class="receiver">
                    <div class="avt">
                        <i class="fa fa-user-circle" aria-hidden="true"></i>
                    </div>
                    <div class="name">
                        <h3>' . $sender . '</h3>
                    </div>
                </div>
            </a>';
            $displayedUsers[] = $sender;
        }
    }
}
?>




    </aside>
    <section id="chat-section">
        <?php
        if (!isset($_REQUEST['idreceiver'])) {
            echo '  <div class="noti">
            <h2>HỘP THOẠI</h2>
        </div>';
        }else{
            
        }

        ?>

        <?php
        $sender = $_SESSION['login'];
        if (isset($_REQUEST['idreceiver'])) {
            $idreceiver = $_REQUEST['idreceiver'];

        }
        // echo $sender,$idreceiver;
        $result = $p->laydulieu("select * from message where sender = '$sender' and receiver = '$idreceiver' or sender ='$idreceiver' and receiver ='$sender';");
        for ($i = 0; $i < count($result); $i++) {
            if ($result[$i]['sender'] == $idreceiver) {
                echo '<div  class="receiver-text"><i style="font-size: 25px;" class="fa fa-user" aria-hidden="true"></i> &nbsp
                ' . $result[$i]['text'] . '
            </div>';
            } else {
                echo '<div class="sender-text">
                    ' . $result[$i]['text'] . '
                </div>';
            }
        }
        if (isset($_REQUEST['idreceiver'])) {
            echo ' <div class="text-box">
            <form action="" method="post" autocomplete="off">
                <input name="txt-text" type="text">
                <button name="btn-send" type="submit">Gửi</button>
            </form>
        </div>';
        }
        ?>



    </section>

</div>
<?php
if (isset($_REQUEST['btn-send'])) {
    $text = $_REQUEST['txt-text'];
    $result = $p->themxoa("insert into message(sender,receiver,text) VALUES('$sender','$idreceiver','$text')");
    if ($result) {
        echo "<script>
    window.location.href= 'index.php?page=chatbox&idreceiver=" . $idreceiver . "';
    
</script>";
    }
}

?>
<script>
    window.onload = function() {
        var chatBox = document.getElementById("chat-section");
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    };
</script>
