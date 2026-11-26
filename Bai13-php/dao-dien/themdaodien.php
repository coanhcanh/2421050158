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
    <h1>Thêm đạo diễn</h1>
    <!-- action=" link trang " -->
    <form class="khoi" action="index.php?page_layout=themdaodien" method="POST">
        <div>
            <input class="the" type="text" name="tenDaoDien" id="" placeholder="Tên Đạo Diễn">
        </div>
        <div >
            <input class="the" type="date" name="ngaysinh" id="" placeholder="Ngày sinh">
        </div>
        <button class="the">Thêm</button>
    </form>

    <?php
        if(isset($_POST['tenDaoDien']) && 
           isset($_POST['ngaysinh']))
        {
            $tenDaoDien = $_POST['tenDaoDien'];
            $ngaysinh = $_POST['ngaysinh'];
            if(!empty($tenDaoDien) && 
                !empty($ngaysinh)
                ){
                //người dùng nhập đủ thông tin
                $sql = "INSERT INTO `dao_dien`( `ho_ten`, `ngay_sinh`) VALUES ('$tenDaoDien','$ngaysinh')";
                
                $result = mysqli_query($conn,$sql);

                if($result){
                    header("Location: index.php?page_layout=daodien");
                }else{
                    echo "Thêm người dùng thất bại!";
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