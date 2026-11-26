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
            border-radius:10px;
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
        $id = $_GET['id'];
        $sql = "select * from dao_dien where id = '$id'";
        $result = mysqli_query($conn,$sql);
        $daodien = mysqli_fetch_assoc($result);
    ?>
    <h1>Cập nhật đạo diễn</h1>
    <!-- action=" link trang " -->
    <form class="khoi" action="index.php?page_layout=capnhatdaodien&id=<?php echo $id ?>" method="POST">
        <div>
            <input class="the" type="text" name="tenDaoDien" value="<?php echo $daodien['ho_ten']?>" id="" placeholder="Tên Đạo Diễn">
        </div>
        <div >
            <input class="the" type="date" name="ngaysinh" value="<?php echo $daodien['ngay_sinh']?>" id="" placeholder="Ngày sinh">
        </div>
        <button class="the">Cập nhật</button>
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
                $sql = "UPDATE `dao_dien` 
                SET `ho_ten`='$tenDaoDien',
                `ngay_sinh`='$ngaysinh'
                WHERE  id='$id'";
                
                $result = mysqli_query($conn,$sql);

                if($result){
                    header("Location: index.php?page_layout=daodien");
                }else{
                    echo "Cập nhật đạo diễn thất bại!";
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