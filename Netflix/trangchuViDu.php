<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <style>
        .trangchu{
            background-color: #4e4b52;
        }
    </style>
</head>
<body>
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
        $sqlTL = "SELECT * FROM `the_loai`";
        $resultTL = mysqli_query($conn, $sqlTL);

        while ($rowTL = mysqli_fetch_assoc($resultTL)) {
        $idTL = (int)$rowTL['id'];
    ?>
        <div class="danh-sach-the-loai">
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2><?php echo $rowTL['ten_the_loai'] ?></h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">

            <?php
                $sqlP = "SELECT p.*
                                 FROM `phim` p
                                 INNER JOIN `phim_the_loai` ptl ON p.`id` = ptl.`phim_id`
                                 WHERE ptl.`the_loai_id` = $idTL";
                $resultP = mysqli_query($conn, $sqlP);

                while ($rowP = mysqli_fetch_assoc($resultP)) 
                    {
                        $idPhim = (int)$rowP['id'];
                        $posterUrl = $rowP['poster_url'];
                    $tenPhim = $rowP['ten_phim'];
            ?>
                
                <img src="../Bai13-php/<?php echo $rowP['poster_url'] ?>" class="phim-poster" onclick="chonPhim(<?php echo $idPhim; ?>)"></img>
            <?php
                }
            ?>
                    </div>
                </div>  
            </div>
        </div>

    <?php
        }
    ?>

<script>
    const danhSachPhim = {
        <?php
        $sqlAllPhim = "SELECT `id`, `poster_url`, `trailer` FROM `phim`";
    $resAllPhim = mysqli_query($conn, $sqlAllPhim);
    while ($p = mysqli_fetch_assoc($resAllPhim)) {
        $id = (int)$p['id'];
        $poster = $p['poster_url'];
        $trailer = $p['trailer'];
        echo "    $id: { poster: \"../Bai13-php/$poster\", trailer: \"$trailer\" },\n";
    }
        ?>
    };

function xemTrailer() {
// Ẩn banner ảnh
document.getElementsByClassName("banner")[0].style.display = "none";
// Hiển thị khung trailer
document.getElementsByClassName("banner")[1].style.display = "block";
}
function chonPhim(idPhim) {
    const phim = danhSachPhim[idPhim];
    if (!phim) return;

    document.getElementsByClassName("banner-anh")[0].src = phim.poster;
    if (phim.trailer) {
        document.getElementsByTagName("iframe")[0].src = phim.trailer;
    }
    document.getElementsByClassName("banner")[0].style.display = "block";
    document.getElementsByClassName("banner")[1].style.display = "none";
}

</script>
</body>
</html>