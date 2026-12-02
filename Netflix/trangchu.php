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
    <style>
        .trangchu{
            background-color: #4e4b52;
        }
    </style>
</head>
<body>
    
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
        $sqlTheLoai="select*from the_loai";
        $danhSachTheLoai=mysqli_query($conn,$sqlTheLoai);
        while($theLoai=mysqli_fetch_array($danhSachTheLoai)){
            $idTheLoai=$theLoai['id'];
            $sqlPhim="SELECT *,p.id AS phim_id, p.*, dd.ho_ten, tl.ten_the_loai from phim p
            join dao_dien dd
            on p.dao_dien_id = dd.id
            JOIN phim_the_loai ptl 
            on p.id = ptl.phim_id
            join the_loai tl
            on tl.id = ptl.the_loai_id
             where tl.id = '$idTheLoai' limit 5";
            $danhSachPhim = mysqli_query($conn,$sqlPhim);
            while($phim=mysqli_fetch_array($danhSachPhim)){
        
        ?>
        
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2><?php echo $theLoai['ten_the_loai'] ?></h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        if(!empty($phim['poster_url'])) {
                            $url = "../Bai13-php/" . $phim['poster_url'];
                        }
                        else{
                            $url = "../Bai13-php/upload/notfound.jpg";
                        }
                        ?>
                        <img src="<?php echo $url ?>" alt="" width="300px">
                        <p><?php echo $phim['ten_phim'] ?></p>
                        
                    </div>
                </div>
                </div>
                <?php 
                    }
                ?>
        <?php 
            }
        ?>

                         
                
            </div>            
        </div>
        
    </main>
    <script src="script.js">
    
    </script>
</body>
</html>