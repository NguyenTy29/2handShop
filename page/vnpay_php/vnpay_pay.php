<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tạo mới đơn hàng</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .order-form {
            max-width: 600px;
            margin: 50px auto;
        }
        .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff;
            color: white;
            font-size: 1.25rem;
        }
        .form-check {
            margin-bottom: 10px;
        }
        .btn-primary {
            width: 100%;
        }
        footer.footer {
            text-align: center;
            margin-top: 40px;
            color: #888;
        }
    </style>
</head>
<body>

<?php require_once("./config.php"); ?>

<div class="container order-form">
    <div class="card">
        <div class="card-header text-center">
            Tạo mới đơn hàng
        </div>
        <div class="card-body">
            <form action="./vnpay_create_payment.php" method="post">
                <div class="mb-3">
                    <label for="amount" class="form-label">Số tiền</label>
                    <input class="form-control" id="amount" name="amount" type="number" min="1" max="100000000" value="10000" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Chọn phương thức thanh toán</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="bankCode" value="" id="method1" checked>
                        <label class="form-check-label" for="method1">Cổng thanh toán VNPAYQR (Chuyển hướng)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="bankCode" value="VNPAYQR" id="method2">
                        <label class="form-check-label" for="method2">Ứng dụng hỗ trợ VNPAYQR</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="bankCode" value="VNBANK" id="method3">
                        <label class="form-check-label" for="method3">Thẻ ATM / Tài khoản nội địa</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="bankCode" value="INTCARD" id="method4">
                        <label class="form-check-label" for="method4">Thẻ quốc tế</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngôn ngữ giao diện thanh toán</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="language" value="vn" id="lang1" checked>
                        <label class="form-check-label" for="lang1">Tiếng Việt</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="language" value="en" id="lang2">
                        <label class="form-check-label" for="lang2">English</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Thanh toán</button>
            </form>
        </div>
    </div>
</div>

<footer class="footer">
    <p>&copy; VNPAY 2020</p>
</footer>

<!-- JS (Optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
