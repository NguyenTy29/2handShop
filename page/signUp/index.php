<!DOCTYPE HTML>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="./Project/css/styleLogin.css">
    <link rel="stylesheet" href="css/font-awesome.css">
    <link href="//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="center-container">
        <div class="header-w3l">
            <h1>Đăng Ký Tài Khoản</h1>
        </div>
        <div class="main-content-agile">
            <div class="sub-main-w3">
                <div class="wthree-pro">
                    <h2>Sign Up</h2>
                </div>
                <form action="" method="post">
                    <div class="pom-agile">
                        <input placeholder="User name" name="txt-username" class="user" type="text" required="">
                        <span class="icon1"><i class="fa fa-user" aria-hidden="true"></i></span>
                    </div>
                    <div class="pom-agile">
                        <input placeholder="Password" name="txt-password" class="pass" type="password" required="">
                        <span class="icon2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
                    </div>
                    <div class="pom-agile">
                        <input placeholder="Nhập lại mật khẩu" name="txt-confirm" class="pass" type="password" required="">
                        <span class="icon2"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    </div>
                    <div class="right-w3l">
                        <input name="Btn-signup" type="submit" value="Sign Up">
                    </div>
                    <?php if ($msg != ''): ?>
                        <p style="color: red; text-align:center; margin-top: 10px;"><?= $msg ?></p>
                    <?php endif; ?>
                </form>
                <div style="text-align:center; margin-top: 10px;">
                    <a href="index.php?page=login">Đã có tài khoản? Đăng nhập</a>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>Thiết kế bởi <a href="https://www.facebook.com/xkyzero47">Nguyễn Ngọc Ty</a></p>
        </div>
    </div>
</body>

</html>
<?php
$msg = '';
if (isset($_REQUEST['Btn-signup'])) {
    $username = $_REQUEST['txt-username'];
    $password = $_REQUEST['txt-password'];
    $confirm = $_REQUEST['txt-confirm'];
    $type = 'user';

    if ($password !== $confirm) {
        echo '<script>
    alert("Mật khẩu không khớp. Vui lòng nhập lại.");
</script>';
        // $msg = "Mật khẩu không khớp. Vui lòng nhập lại.";
    } else {
        $check_sql = "SELECT * FROM taikhoan WHERE username = '$username'";
        $check_result = $p->laydulieu($check_sql);
        if ($check_result && count($check_result) > 0) {
            echo '<script>
    alert("Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.");
</script>';
            // $msg = "Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.";
        } else {
            $insert_sql = "INSERT INTO taikhoan (username, password, type) VALUES ('$username', '$password', '$type')";
            if ($p->themxoa($insert_sql)) {
                echo '<script>
    alert("Đăng ký thành công! Bạn có thể đăng nhập.");
</script>';
                // $msg = "Đăng ký thành công! Bạn có thể đăng nhập.";
            } else {
                echo '<script>
    alert("Lỗi trong quá trình đăng ký.");
</script>';
                // $msg = "Lỗi trong quá trình đăng ký.";
            }
        }
    }
}
?>