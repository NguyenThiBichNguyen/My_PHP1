```php
<?php
require_once(__DIR__ . '/../model/connect.php');

error_reporting(2);

// Thông báo
if (isset($_GET['ps'])) {
    echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
}
if (isset($_GET['pf'])) {
    echo "<script>alert('Không thể xóa sản phẩm!');</script>";
}
if (isset($_GET['addps'])) {
    echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
}
if (isset($_GET['addpf'])) {
    echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm - MyLiShop</title>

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

        /* CARD */
        .product-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid #edf0f5;
        }

        .card-title {
            color: #263b50;
            font-size: 18px;
            font-weight: bold;
        }

        /* SEARCH */
        .search-box {
            width: 260px;
            border-radius: 8px;
            padding: 10px 14px;
            border: 1px solid #dce2eb;
        }

        .search-box:focus {
            border-color: #3478e5;
            box-shadow: 0 0 0 3px rgba(52,120,229,0.1);
        }

        /* BUTTON */
        .btn-add {
            background: #3478e5;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
        }

        .btn-add:hover {
            background: #2465cc;
            color: white;
        }

        .btn-edit {
            background: #e9f1ff;
            color: #3478e5;
            border: none;
            border-radius: 6px;
        }

        .btn-edit:hover {
            background: #3478e5;
            color: white;
        }

        .btn-delete {
            background: #fff0f0;
            color: #e34b4b;
            border: none;
            border-radius: 6px;
        }

        .btn-delete:hover {
            background: #e34b4b;
            color: white;
        }

        /* TABLE */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f1f5fb;
            color: #536176;
            font-size: 13px;
            text-transform: uppercase;
            padding: 16px 10px;
            border-bottom: 1px solid #e5eaf1;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 10px;
            vertical-align: middle;
            color: #596579;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #f8faff;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product-name {
            min-width: 170px;
            color: #263b50 !important;
            font-weight: 600;
            text-align: left;
        }

        .sale-badge {
            background: #fff0f0;
            color: #e34b4b;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: bold;
        }

        .card-footer {
            padding: 15px 20px;
            background: white;
            color: #8993a4;
            font-size: 13px;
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

            .search-box {
                width: 100%;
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

        <a href="product-list.php" class="sub-menu active">
            Danh sách sản phẩm
        </a>

        <a href="product-add.php" class="sub-menu">
            Thêm sản phẩm
        </a>

        <a href="#">🛒 &nbsp; Đơn hàng</a>

        <a href="#">♟ &nbsp; Tài khoản người dùng</a>

        <a href="#">☏ &nbsp; Liên hệ</a>

    </div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <h1 class="page-title">Danh sách sản phẩm</h1>

        <p class="page-description">
            Quản lý và theo dõi thông tin các sản phẩm trong cửa hàng.
        </p>

        <!-- PRODUCT CARD -->
        <div class="product-card">

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <h5 class="card-title mb-0">
                        Thông tin sản phẩm
                    </h5>

                    <div class="d-flex gap-2 flex-wrap">

                        <input type="text"
                            id="searchInput"
                            class="form-control search-box"
                            placeholder="Tìm kiếm sản phẩm...">

                        <a href="product-add.php" class="btn-add">
                            + Thêm sản phẩm
                        </a>

                    </div>

                </div>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover text-center align-middle" id="productTable">

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên sản phẩm</th>
                                <th>Mã danh mục</th>
                                <th>Hình ảnh</th>
                                <th>Giá</th>
                                <th>Giảm giá</th>
                                <th>Chỉnh sửa</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            $sql = "SELECT * FROM products ORDER BY id DESC";

                            $result = mysqli_query($conn, $sql);

                            if ($result) {

                                while ($row = mysqli_fetch_assoc($result)) {

                                    $thumbImage = "";

                                    if (!empty($row['image'])) {
                                        $thumbImage = "../" . $row['image'];
                                    }

                            ?>

                                    <tr>

                                        <td>
                                            <?php echo $row['id']; ?>
                                        </td>

                                        <td class="product-name">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </td>

                                        <td>
                                            <?php echo $row['category_id']; ?>
                                        </td>

                                        <td>

                                            <?php if (!empty($thumbImage)) { ?>

                                                <img src="<?php echo htmlspecialchars($thumbImage); ?>"
                                                    class="product-image"
                                                    alt="Ảnh sản phẩm">

                                            <?php } else { ?>

                                                <span class="text-muted">Chưa có ảnh</span>

                                            <?php } ?>

                                        </td>

                                        <td class="fw-bold text-dark">
                                            <?php echo number_format($row['price']); ?> đ
                                        </td>

                                        <td>
                                            <span class="sale-badge">
                                                <?php echo $row['saleprice']; ?>%
                                            </span>
                                        </td>

                                        <td>
                                            <a href="product-edit.php?idProduct=<?php echo $row['id']; ?>"
                                                class="btn btn-edit btn-sm px-3">
                                                Sửa
                                            </a>
                                        </td>

                                        <td>
                                            <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                                class="btn btn-delete btn-sm px-3"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">
                                                Xóa
                                            </a>
                                        </td>

                                    </tr>

                            <?php

                                }

                            } else {

                                echo '<tr>
                                    <td colspan="8" class="text-danger">
                                        Lỗi truy vấn: ' .
                                    htmlspecialchars(mysqli_error($conn)) .
                                    '</td>
                                </tr>';

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer">
                Danh sách sản phẩm trong hệ thống MyLiShop
            </div>

        </div>

    </main>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SEARCH -->
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {

            let keyword = this.value.toLowerCase();

            let rows = document.querySelectorAll("#productTable tbody tr");

            rows.forEach(function(row) {

                let productName = row.cells[1].textContent.toLowerCase();

                if (productName.includes(keyword)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }

            });

        });
    </script>

</body>
</html>
```
