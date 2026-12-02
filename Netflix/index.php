<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="netflix.css">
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
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="anh/logo.svg">
                <li class="muc trangchu"><a class="lien-ket-muc" href="index.php?page_layout=trangchu">Trang chủ</a></li>
                <li class="muc nhanvat"><a class="lien-ket-muc" href="index.php?page_layout=nhanvat">Nhân vật</a></li>
                <li class="muc series"><a class="lien-ket-muc" href="index.php?page_layout=series">Series</a></li>
                <li class="muc phim"><a class="lien-ket-muc" href="index.php?page_layout=phim">Phim</a></li>
                <li class="muc moi&phobien"><a class="lien-ket-muc" href="index.php?page_layout=moi&phobien">Mới & Phổ biến</a></li>
                <li class="muc NFcuatoi"><a class="lien-ket-muc" href="index.php?page_layout=NFcuatoi">Netflix của tôi</a></li>
                <li class="muc timtheonn"><a class="lien-ket-muc" href="index.php?page_layout=timtheonn">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <div class="tim-kiem"></div>
            <div class="thong-tin">
                <img class="avata" src="anh/tre-em.jpg" alt="">
            </div>
        </div>
    </header>
    

    <?php
        if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;
                case 'chitietphim':
                    include 'chitietphim.php';
                    break;
                
                
            }
        }
    ?>


                    <div class="ket-trang">
                    <div>
                        <ul class="cot">
                            <li class="muc"><a class="lien-ket-muc" href="">Mô tả âm thanh</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Việc làm</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Tùy chọn cookie</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">1997-2026 Netflix,Inc.</a></li>
                        </ul>
                    </div>
                    <div>
                        <ul class="cot">
                            <li class="muc"><a class="lien-ket-muc" href="">Thẻ quà tặng</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Điều khoản sử dụng</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Thông tin doanh nghiệp</a></li>
                            
                        </ul>
                    </div>
                    <div>
                        <ul class="cot">
                            <li class="muc"><a class="lien-ket-muc" href="">Trung tâm đa phương tiện</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Quyền riêng tư</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Liên hệ với chúng tôi</a></li>
                            
                        </ul>
                    </div>
                    <div>
                        <ul class="cot">
                            <li class="muc"><a class="lien-ket-muc" href="">Quan hệ với nhà đầu tư</a></li>
                            <li class="muc"><a class="lien-ket-muc" href="">Thông báo pháp lý</a></li>
                        </ul>
                    </div>
                </div>
</body>
</html>