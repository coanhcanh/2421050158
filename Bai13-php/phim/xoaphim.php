<?php
    $id = (int)$_GET['id'];

    if ($id > 0) {
        $sqlXoaPhimTheLoai = "DELETE FROM `phim_the_loai` WHERE `phim_id` = '$id'";
        mysqli_query($conn, $sqlXoaPhimTheLoai);

        $sqlXoaPhim = "DELETE FROM `phim` WHERE `id` = '$id'";
        mysqli_query($conn, $sqlXoaPhim);
    }

    echo "<script>window.location.href = 'index.php?page_layout=phim';</script>";
    exit;
?>