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
        $sql = "select * from the_loai where id = '$id'";
        $result = mysqli_query($conn,$sql);
        $theloai = mysqli_fetch_assoc($result);
    ?>
    <h1>Cập nhật thể loại</h1>
    <!-- action=" link trang " -->
    <form class="khoi" action="index.php?page_layout=capnhattheloai&id=<?php echo $id ?>" method="POST">
        <div>
            <input class="the" type="text" name="tenTheLoai" value="<?php echo $theloai['ten_the_loai']?>" id="" placeholder="Tên Thể Loại">
        </div>
            
        <button class="the">Thêm</button>
    </form>

    <?php
        if(isset($_POST['tenTheLoai']))
        {
            $tenTheLoai = $_POST['tenTheLoai'];
            if(!empty($tenTheLoai)){
                //người dùng nhập đủ thông tin
                $sql = "UPDATE `the_loai` 
                SET `ten_the_loai`='$tenTheLoai' WHERE  id='$id'";
                
                $result = mysqli_query($conn,$sql);

                if($result){
                    header("Location: index.php?page_layout=theloai");
                }else{
                    echo "Cập nhật thể loại thất bại!";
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