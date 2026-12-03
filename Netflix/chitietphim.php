<?php
 $id = $_GET['id'];
 $sql = "SELECT *,p.id AS phim_id from phim p
            join dao_dien dd
            on p.dao_dien_id = dd.id
            JOIN phim_the_loai ptl 
            on p.id = ptl.phim_id
            join the_loai tl
            on tl.id = ptl.the_loai_id
            where p.id = '$id'";
 $phim = mysqli_fetch_assoc(mysqli_query($conn,$sql))
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        main{
            width:80%;
            margin:auto;
        }
        .container{
            display:flex;
            .trai{
                width:20%;
                img{
                    width:100%;
                }
            }
            .traiphai{
                width:80%;
            }
        }
    </style>
</head>
<body>
     <main>
    <h1><?php echo $phim['ten_phim'] ?></h1>
    <div class = "container">
        <div class = "trai">
    <?php 
      if(!empty($phim['poster_url'])){
          $url = "../Bai13-php/" . $phim['poster_url'];
      }else{
        $url = "../anh/notfound.webp";
      }
    ?>
        <img src="<?php echo $url ?>" alt="">
   </div>
   <div class="phai">
      <h2>Thông tin</h2>
      <h3>Đạo Diễn:<?php echo $phim['ho_ten'] ?></h3>
      <h3>Thể Loại:<?php echo $phim['ten_the_loai'] ?></h3>
   </div>
   <div style="display:flex; justify-content:center; padding:50px">
    <iframe  width="560" height="315" src="<?php echo $phim['trailer'] ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </main>
</body>
</html>
