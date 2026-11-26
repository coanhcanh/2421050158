<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .khoi{
            margin:auto;
            width: 15%;
            background-color: aqua;
            padding:10px;
            border-radius:10px
        }
        .the{
            display: block;
            width: 100%;
            margin: 5px auto;
            border-radius: 5px;
        }
        .gt{
            width: 25%;
        }
        h1{
            text-align:center;
        }
    </style>
</head>
<body>
    <?php
        $id = (int)$_GET['id'];

        $sqlPhim = "SELECT * FROM phim WHERE id = $id";
        $phim = mysqli_fetch_assoc(mysqli_query($conn, $sqlPhim));

        $sqlTlHienTai = "SELECT the_loai_id FROM phim_the_loai WHERE phim_id = $id LIMIT 1";
        $rowTlHienTai = mysqli_fetch_assoc(mysqli_query($conn, $sqlTlHienTai));
        $theLoaiHienTai = $rowTlHienTai ? $rowTlHienTai['the_loai_id'] : '';

        $dsTheLoai = mysqli_query($conn, "SELECT * FROM the_loai");
        $dsDaoDien = mysqli_query($conn, "SELECT * FROM dao_dien");
    ?>

    <h1>Cập nhật phim</h1>
    <form class="khoi" action="index.php?page_layout=capnhatphim&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <div>
            <input class="the" type="text" name="tenPhim" value="<?php echo $phim['ten_phim']; ?>" placeholder="Tên Phim">
        </div>
        <div>
            <input class="the" type="text" name="quocGia" value="<?php echo $phim['quoc_gia']; ?>" placeholder="Quốc Gia">
        </div>

        <div>
            <select name="theLoai">
                <?php while($row = mysqli_fetch_assoc($dsTheLoai)) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $theLoaiHienTai) echo 'selected'; ?>>
                        <?php echo $row['ten_the_loai']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <select name="daoDien">
                <?php while($row = mysqli_fetch_assoc($dsDaoDien)) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $phim['dao_dien_id']) echo 'selected'; ?>>
                        <?php echo $row['ho_ten']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <input class="the" type="date" name="nam" value="<?php echo $phim['nam']; ?>" placeholder="Năm SX">
        </div>
        <div>
            <input class="the" type="number" name="doTuoi" value="<?php echo $phim['do_tuoi']; ?>" placeholder="Độ Tuổi">
        </div>
        <div>
            <textarea class="the" name="moTa" placeholder="Mô Tả"><?php echo $phim['mo_ta']; ?></textarea>
        </div>
        <div>
            <input class="the" type="text" name="trailer" value="<?php echo $phim['trailer']; ?>" placeholder="Trailer">
        </div>
        <div>
            <input class="the" type="file" name="poster" placeholder="Poster">
            <?php if (!empty($phim['poster_url'])) { ?>
                <p>Poster hiện tại: <?php echo $phim['poster_url']; ?></p>
            <?php } ?>
        </div>

        <button type="submit" class="the">Cập nhật</button>
    </form>

    <?php
        if(isset($_POST['tenPhim']) &&
           isset($_POST['quocGia']) &&
           isset($_POST['theLoai']) &&
           isset($_POST['daoDien']) &&
           isset($_POST['nam']) &&
           isset($_POST['doTuoi']) &&
           isset($_POST['moTa']) &&
           isset($_POST['trailer']))
        {
            $tenPhim = $_POST['tenPhim'];
            $quocGia = $_POST['quocGia'];
            $theLoai = (int)$_POST['theLoai'];
            $daoDien = (int)$_POST['daoDien'];
            $nam = $_POST['nam'];
            $doTuoi = (int)$_POST['doTuoi'];
            $moTa = $_POST['moTa'];
            $trailer = $_POST['trailer'];

            if (isset($_FILES['poster']) && !empty($_FILES['poster']['name'])) {
                $poster = $_FILES['poster']['name'];
            } else {
                $poster = $phim['poster_url'];
            }

            if(!empty($tenPhim) &&
               !empty($quocGia) &&
               !empty($theLoai) &&
               !empty($daoDien) &&
               !empty($nam) &&
               !empty($doTuoi) &&
               !empty($moTa) &&
               !empty($trailer) &&
               !empty($poster))
            {
                $sql = "UPDATE `phim`
                        SET `ten_phim`='$tenPhim',
                            `quoc_gia`='$quocGia',
                            `dao_dien_id`='$daoDien',
                            `nam`='$nam',
                            `do_tuoi`='$doTuoi',
                            `mo_ta`='$moTa',
                            `trailer`='$trailer',
                            `poster_url`='$poster'
                        WHERE `id`='$id'";

                $result = mysqli_query($conn, $sql);

                if($result){
                    mysqli_query($conn, "DELETE FROM `phim_the_loai` WHERE `phim_id`='$id'");
                    mysqli_query($conn, "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$id', '$theLoai')");

                    echo "<script>window.location.href = 'index.php?page_layout=phim';</script>";
                    exit;
                } else {
                    echo "Cập nhật phim thất bại: " . mysqli_error($conn);
                }
            } else {
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>