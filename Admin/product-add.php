```php
<meta charset="utf-8">

<?php
require_once('../model/connect.php');
error_reporting(2);

if (isset($_GET['notimage'])) {
    $noimage = 'Vui lòng chọn hình ảnh hợp lệ!';
} else {
    $noimage = '';
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Thêm sản phẩm - MyLiShop</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* HEADER */
        .top-header {
            height: 65px;
            background: #263b50;
            display: flex;
            align-items: center;
            padding: 0 25px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #ffb84d;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: calc(100vh - 65px);
            position: fixed;
            top: 65px;
            left: 0;
            background: white;
            padding: 20px 12px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.04);
        }

        .sidebar-title {
            color: #9ba5b1;
            font-size: 12px;
            font-weight: bold;
            padding: 10px 15px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #596579;
            padding: 13px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #edf3ff;
            color: #3478e5;
        }

        .sidebar a.active {
            background: #3478e5;
            color: white;
            font-weight: bold;
        }

        .sidebar .sub-menu {
            padding-left: 35px;
            font-size: 14px;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 100px 30px 30px;
        }

        .page-title {
            font-size: 27px;
            font-weight: bold;
            color: #263b50;
            margin-bottom: 8px;
        }

        .page-description {
            color: #8993a4;
            margin-bottom: 25px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #edf0f5;
        }

        .form-card-header h5 {
            color: #263b50;
            font-weight: bold;
            margin: 0;
        }

        .form-card-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #46546a;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border: 1px solid #dce2eb;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3478e5;
            box-shadow: 0 0 0 3px rgba(52,120,229,0.1);
        }

        .form-group {
            margin-bottom: 22px;
        }

        textarea {
            resize: vertical;
        }

        input[type="file"] {
            background: #f8faff;
        }

        /* BUTTON */
        .btn-submit {
            background: #3478e5;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #2465cc;
            color: white;
        }

        .btn-reset {
            background: #eef1f5;
            color: #596579;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
        }

        .btn-reset:hover {
            background: #dce2eb;
            color: #263b50;
        }

        .btn-back {
            color: #3478e5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-back:hover {
            color: #2465cc;
        }

        .form-footer {
            padding: 20px 30px;
            background: #fff;
            border-top: 1px solid #edf0f5;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 90px 15px 20px;
            }

            .form-card-body {
                padding: 20px;
            }
        }
    </style>

</head>

<body>

    <!-- HEADER -->
    <header class="top-header">
        <div class="logo">
            MyLi<span>Shop</span>
        </div>
    </header>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="sidebar-title">Menu chính</div>

        <a href="#">▦ &nbsp; Dashboard</a>

        <a href="#">▤ &nbsp; Danh mục sản phẩm</a>

        <a href="#">▣ &nbsp; Sản phẩm</a>

        <a href="product-list.php" class="sub-menu">
            Danh sách sản phẩm
        </a>

        <a href="product-add.php" class="sub-menu active">
            Thêm sản phẩm
        </a>

        <a href="#">🛒 &nbsp; Đơn hàng</a>

        <a href="#">♟ &nbsp; Tài khoản người dùng</a>

        <a href="#">☏ &nbsp; Liên hệ</a>

    </div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <h1 class="page-title">Thêm sản phẩm</h1>

        <p class="page-description">
            Nhập thông tin để thêm sản phẩm mới vào cửa hàng.
        </p>

        <!-- FORM CARD -->
        <div class="form-card">

            <div class="form-card-header">

                <h5>Thông tin sản phẩm</h5>

            </div>

            <div class="form-card-body">

                <form action="productadd-back.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <!-- TÊN SẢN PHẨM -->
                    <div class="form-group">

                        <label class="form-label">Tên sản phẩm</label>

                        <input type="text"
                            class="form-control"
                            name="txtName"
                            placeholder="Nhập tên sản phẩm"
                            required>

                    </div>

                    <!-- DANH MỤC -->
                    <div class="form-group">

                        <label class="form-label">Danh mục sản phẩm</label>

                        <select class="form-select" name="category" required>

                            <?php

                            $sql = "SELECT * FROM categories";
                            $result = mysqli_query($conn, $sql);

                            if ($result) {

                                while ($row = mysqli_fetch_assoc($result)) {

                            ?>

                                    <option value="<?php echo $row['id']; ?>">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </option>

                            <?php
                                }
                            }
                            ?>

                        </select>

                    </div>

                    <!-- GIÁ VÀ GIẢM GIÁ -->
                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">Giá sản phẩm (VNĐ)</label>

                                <input type="number"
                                    class="form-control"
                                    name="txtPrice"
                                    placeholder="Nhập giá sản phẩm"
                                    min="20000"
                                    required>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">Phần trăm giảm giá (%)</label>

                                <input type="number"
                                    class="form-control"
                                    name="txtSalePrice"
                                    placeholder="Nhập phần trăm giảm giá"
                                    value="0"
                                    min="0"
                                    max="50">

                            </div>

                        </div>

                    </div>

                    <!-- SỐ LƯỢNG -->
                    <div class="form-group">

                        <label class="form-label">Số lượng sản phẩm</label>

                        <input type="number"
                            class="form-control"
                            name="txtNumber"
                            placeholder="Nhập số lượng sản phẩm"
                            required>

                    </div>

                    <!-- HÌNH ẢNH -->
                    <div class="form-group">

                        <label class="form-label">Hình ảnh sản phẩm</label>

                        <input type="file"
                            class="form-control"
                            name="FileImage"
                            accept="image/*"
                            required>

                        <?php if (!empty($noimage)) { ?>

                            <small class="text-danger">
                                <?php echo $noimage; ?>
                            </small>

                        <?php } ?>

                        <small class="text-muted">
                            Chọn hình ảnh sản phẩm từ máy tính.
                        </small>

                    </div>

                    <!-- TỪ KHÓA -->
                    <div class="form-group">

                        <label class="form-label">Từ khóa tìm kiếm</label>

                        <input type="text"
                            class="form-control"
                            name="txtKeyword"
                            placeholder="Nhập từ khóa tìm kiếm">

                    </div>

                    <!-- MÔ TẢ -->
                    <div class="form-group">

                        <label class="form-label">Mô tả sản phẩm</label>

                        <textarea class="form-control"
                            rows="4"
                            name="txtDescript"
                            placeholder="Nhập mô tả sản phẩm..."></textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <button type="submit"
                            name="addProduct"
                            class="btn btn-submit">
                            + Thêm sản phẩm
                        </button>

                        <button type="reset"
                            class="btn btn-reset">
                            Thiết lập lại
                        </button>

                        <a href="product-list.php"
                            class="btn-back d-flex align-items-center">
                            ← Quay lại danh sách
                        </a>

                    </div>

                </form>

            </div>

            <div class="form-footer text-muted small">
                MyLiShop - Quản lý thông tin sản phẩm
            </div>

        </div>

    </main>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
```