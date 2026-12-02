<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        ul{
            list-style: none;
            display: flex;
            gap:20px;
            background-color:blue;
            padding: 10px;
            
        }
        a{
            text-decoration:none;
            color:white;
            border-radius: 25px;
            border :1px solid blue;
        }
        a:hover{
            border :1px solid white;
        }
    </style>
</head>
<body>
    <?php
        session_start();
        if(!isset($_SESSION['dangnhap'])){
            header("Location: dangnhap.php");
        }
        include 'connect.php';
    ?>

    <header>
        <nav>
            <ul>
                <li><a href="index.php?page_layout=trangchu">Trang chủ</a></li>
                <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
                <li><a href="index.php?page_layout=theloai">Thể loại</a></li>
                <li><a href="index.php?page_layout=phim">Phim</a></li>
                <li><a href="index.php?page_layout=daodien">Đạo diễn</a></li>
                <li><a href="index.php?page_layout=dangxuat">Đăng xuất</a></li>
            </ul>
        </nav>
    </header>

    <?php
        if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;


                case 'taikhoan':
                    include 'tai-khoan/taikhoan.php';
                    break;
                case 'themtaikhoan':
                    include 'tai-khoan/themtaikhoan.php';
                    break;
                case 'capnhattaikhoan':
                    include 'tai-khoan/capnhattaikhoan.php';
                    break;
                case 'xoataikhoan':
                    include 'tai-khoan/xoataikhoan.php';
                    break;


                case 'theloai':
                    include 'the-loai/theloai.php';
                    break;
                case 'themtheloai':
                    include 'the-loai/themtheloai.php';
                    break;
                case 'capnhattheloai':
                    include 'the-loai/capnhattheloai.php';
                    break;
                case 'xoatheloai':
                    include 'the-loai/xoatheloai.php';
                    break;


                case 'phim':
                    include 'phim/phim.php';
                    break;
                case 'themphim':
                    include 'phim/themphim.php';
                    break;
                case 'capnhatphim':
                    include 'phim/capnhatphim.php';
                    break;
                case 'xoaphim':
                    include 'phim/xoaphim.php';
                    break;


                case 'daodien':
                    include 'dao-dien/daodien.php';
                    break;
                case 'themdaodien':
                    include 'dao-dien/themdaodien.php';
                    break;
                case 'capnhatdaodien':
                    include 'dao-dien/capnhatdaodien.php';
                    break;
                case 'xoadaodien':
                    include 'dao-dien/xoadaodien.php';
                    break;

                case 'dangxuat':
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            }
        }
    ?>
</body>
</html>