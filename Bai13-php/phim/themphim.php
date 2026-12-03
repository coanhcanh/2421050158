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
            <input class="the" type="file" name="fileToUpload" id="" placeholder="Poster">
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
            $poster = $_FILES['fileToUpload']['name'];
            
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

        #########Bắt đầu xử lý thêm ảnh
                // Xử lý ảnh
                $target_dir = "upload/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Kiểm tra xem file ảnh có hợp lệ không
                if(isset($_POST["submit"])) {
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if($check !== false) {
                        $uploadOk = 1;
                    } else {
                        echo "File không phải là ảnh.";
                        $uploadOk = 0;
                    }
                }

                // Kiểm tra nếu file đã tồn tại
                if (file_exists($target_file)) {
                    echo "File này đã tồn tại trên hệ thông";
                    $uploadOk = 2;
                }

                // Kiểm tra kích thước file
                // if ($_FILES["fileToUpload"]["size"] > 500000) {
                //     echo "File quá lớn";
                //     $uploadOk = 0;
                // }

                // Cho phép các định dạng file ảnh nhất định
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif" && $imageFileType != "webp") {
                    echo "Chỉ những file JPG, JPEG, PNG, GIF & WEBP mới được chấp nhận.";
                    $uploadOk = 0;
                }
                
                #########Kết thúc xử lý ảnh
                if($uploadOk == 0){
                    echo "File của bạn chưa được tải lên";
                }
                else{
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                 
                        #code cũ
                    }
                }

                //người dùng nhập đủ thông tin
                $sql = "INSERT INTO `phim`( `ten_phim`, `quoc_gia`, `dao_dien_id`, `nam`, `do_tuoi`, `mo_ta`, `trailer`, `poster_url`)
                                    VALUES ('$tenPhim','$quocGia','$daoDien','$nam','$doTuoi','$moTa','$trailer','$target_file')";
                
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