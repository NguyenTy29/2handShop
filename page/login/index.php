
<link rel="stylesheet" href="./Project/css/styleLogin.css">
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Online Login Form Responsive Widget Template :: w3layouts</title>
<!-- Meta tag Keywords -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Online Login Form Responsive Widget,Login form widgets, Sign up Web forms , Login signup Responsive web form,Flat Pricing table,Flat Drop downs,Registration Forms,News letter Forms,Elements" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Meta tag Keywords -->
<!-- css files -->
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" /> <!-- Style-CSS --> 
<link rel="stylesheet" href="css/font-awesome.css"> <!-- Font-Awesome-Icons-CSS -->
<!-- //css files -->
<!-- online-fonts -->
<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Dosis:200,300,400,500,600,700,800&amp;subset=latin-ext" rel="stylesheet">
<!-- //online-fonts -->
</head>
<body>
<!-- main -->
<div class="center-container">
	<!--header-->
	<div class="header-w3l">
		<h1>Đăng Nhập</h1>
	</div>
	<!--//header-->
	<div class="main-content-agile">
		<div class="sub-main-w3">	
			<div class="wthree-pro">
				<h2>Login Quick</h2>
			</div>
			<form action="#" method="post">
				<div class="pom-agile">
					<input placeholder="User name" name="txt-username" class="user" type="text" required="">
					<span class="icon1"><i class="fa fa-user" aria-hidden="true"></i></span>
				</div>
				<div class="pom-agile">
					<input  placeholder="Password" name="txt-password" class="pass" type="password" required="">
					<span class="icon2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
				</div>
				<div class="sub-w3l">
					<h6><a href="#">Forgot Password?</a></h6>
					<h6><a href="index.php?page=signup">SignUp</a></h6>
					<div class="right-w3l">
						<input name="Btn-login" type="submit" value="Login">
					</div>
				</div>
			</form>
		</div>
	</div>
	<!--//main-->
	<!--footer-->
	<div class="footer">
		<p>&copy;  | Design by <a href="http://https://www.facebook.com/xkyzero47.com">Nguyễn Ngọc Ty</a></p>
	</div>
	<!--//footer-->
</div>
</body>
</html>

<?php
	include('./Project/class/cls.php');
	$p = new classdata();
	if(isset($_REQUEST['Btn-login'])){
		$username = $_REQUEST['txt-username'];
		$password = $_REQUEST['txt-password'];
		$_SESSION['login']  = $p->checklogin($username,$password);
		if($_SESSION['login']){
			$user = $_SESSION['login'];
			echo $user;
			$sql = "select * from taikhoan where username = '$user'";
			$result = $p->laydulieu($sql);
			$_SESSION['typeLogin'] =$result[0]['type'];
			if($_SESSION['typeLogin']=='admin'){
			header('Location: index.php?page=admin' );

			}else{
				header('Location: index.php?page=home' );
			}
		}
	}
?>