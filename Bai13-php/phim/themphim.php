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
    <h1>Thêm phim</h1>
    <!-- action=" link trang " -->
    <form class="khoi" action="index.php?page_layout=themphim" method="POST" enctype="multipart/form-data">
        <div>
            <input class="the" type="text" name="tenPhim" id="" placeholder="Tên Phim">
        </div>
        <div>
            <input class="the" type="text" name="quocGia" id="" placeholder="Quốc Gia">
        </div>

        <div class="the">
            <select name="theLoai">
                <option value="">Chọn thể loại</option>
                <?php
                    $sqlTheLoai = "SELECT * FROM `the_loai`";
                    $resultTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while ($rowTL = mysqli_fetch_assoc($resultTheLoai)) {
                ?>
                    <option value="<?php echo $rowTL['id']; ?>">
                        <?php echo $rowTL['ten_the_loai']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        <div class="the">
            <select name="daoDien">
                <option value=""> Chọn đạo diễn</option>
                <?php
                    $sqlDaoDien = "SELECT * FROM `dao_dien`";
                    $resultDaoDien = mysqli_query($conn, $sqlDaoDien);
                    while ($rowDD = mysqli_fetch_assoc($resultDaoDien)) {
                ?>
                    <option value="<?php echo $rowDD['id']; ?>">
                        <?php echo $rowDD['ho_ten']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>

        <div >
            <input class="the" type="date" name="nam" id="" placeholder="Năm SX">
        </div>
        <div>
            <input class="the" type="number" name="doTuoi" id="" placeholder="Độ Tuổi">
        </div>
        <div>
            <textarea class="the" name="moTa" id="" placeholder="Mô Tả"></textarea>
        </div>
        <div>
            <input class="the" type="text" name="trailer" id="" placeholder="Trailer">
        </div>
        <div>
            <input class="the" type="file" name="poster" id="" placeholder="Poster">
        </div>
        
        <button class="the">Thêm</button>
    </form>

    <?php
        if(isset($_POST['tenPhim']) && 
           isset($_POST['quocGia']) && 
           isset($_POST['theLoai']) &&
           isset($_POST['daoDien']) && 
           isset($_POST['nam']) &&
           isset($_POST['doTuoi']) &&
           isset($_POST['moTa']) &&
           isset($_POST['trailer'])  )
        {
            $tenPhim = $_POST['tenPhim'];
            $quocGia = $_POST['quocGia'];
            $theLoai = $_POST['theLoai'];
            $daoDien = $_POST['daoDien'];
            $nam = $_POST['nam'];
            $doTuoi = $_POST['doTuoi'];
            $moTa = $_POST['moTa'];
            $trailer = $_POST['trailer'];
            $poster = $_FILES['poster']['name'];
            
            if(!empty($tenPhim) && 
                !empty($quocGia) &&
                !empty($theLoai) &&
                !empty($daoDien) && 
                !empty($nam) &&
                !empty($doTuoi) &&
                !empty($moTa) &&
                !empty($trailer) &&
                !empty($poster)
                ){
                //người dùng nhập đủ thông tin
                $sql = "INSERT INTO `phim`( `ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`, `trailer`, `poster_url`)
                                    VALUES ('$tenPhim','$quocGia','$daoDien','$nam','$doTuoi','$moTa','$trailer','$poster')";
                
                $result = mysqli_query($conn,$sql);

                if ($result) {
                $phimIdMoi = mysqli_insert_id($conn);
                $sqlTheLoaiPhim = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`)
                                   VALUES ('$phimIdMoi', '$theLoai')";
                $resultTL = mysqli_query($conn, $sqlTheLoaiPhim);

                if ($resultTL) {
                    echo "<script>window.location.href = 'index.php?page_layout=phim';</script>";
                    exit;
                } else {
                    echo "Lỗi gán thể loại: " . mysqli_error($conn);
                }
            } else {
                echo "Thêm phim thất bại!";
            }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>