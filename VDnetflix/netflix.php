<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="netflix.css">
</head>
<body>
    <header>
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="anh/logo.svg">
                <li class="muc dang-chon"><a class="lien-ket-muc" href="">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Nhân vật</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Mới & Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Netflix của tôi</a></li>
                <li class="muc"><a class="lien-ket-muc" href="">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <div class="tim-kiem"></div>
            <div class="thong-tin">
                <img class="avata" src="anh/tre-em.jpg" alt="">
            </div>
        </div>
    </header>

    <main>
        <div onclick="xemTrailer()" class="banner">
            <img class="banner-anh" src="anh/banner.jpg" alt="">
        </div>
        <div style="display: none" class="banner">
            <iframe class="banner-anh" src="https://www.youtube.com/embed/bssQnmgQQxE?si=jDQOockYi2kG0G5w" 
            title="YouTube video player" frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    

        <?php
            $sqlTheLoai = "select * from the_loai";
            $danhSachTheLoai = mysqli_query($conn, $sqlTheLoai);
            while($theLoai = mysqli_fetch_array($danhSachTheLoai))
                { $idTheLoai = $theLoai['id'];
                $sqlPhim = "SELECT * from phim where id = '$idTheLoai' limit 5";
                $danhSachPhim = mysqli_fetch_array($danhSachPhim);
                    {
        ?>
        <div class="danh-sach-the-loai">
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2><?php echo $theLoai['ten_the_loai'] ?></h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <!-- <img src="anh/theLoai1/poster1.webp" class="phim-poster" onclick="chonPhim(1,1)"></img> -->
                        <p><?php echo $phim['ten_phim'] ?></p>
                    </div>
                </div>
                <?php 
                    }
                ?>
        <?php 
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
            </div>            
        </div>
        
    </main>
    <script src="script.js">
    
    </script>
</body>
</html>