<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .ttk{
            background-color:aqua;
            padding: 5px;
            border :1px solid white;
        }
        .ttk:hover{
            border :1px solid black;
        }
        table{
            margin:5px;
            text-align:center;
        }
        .capnhat{
            background-color:green;
            border :1px solid white;
        }
        .capnhat:hover{
            border :1px solid black;
        }
        .xoa{
            background-color:red;
            border :1px solid white;
        }
        .xoa:hover{
            border :1px solid black;
        }
        
    </style>
</head>
<body>
    <h1>Đạo diễn</h1>
    <a class="ttk" href="index.php?page_layout=themdaodien">Thêm đạo diễn</a>
    <?php
        $sql = "select * from dao_dien";
        $result = mysqli_query($conn,$sql);
    ?>
    
    <table border>
        <tr>
            <th>ID</th>
            <th>Họ Tên</th>
            <th>Ngày Sinh</th>
            <th>Chức năng</th>
        </tr>
        <?php
            while($row = mysqli_fetch_assoc($result))
                {
        ?>
        <!-- kẹp giữa 2 đoạn php -->
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['ngay_sinh'] ?></td>
            
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatdaodien&id=<?php echo $row['id']?>">Cập nhật</a>
                <a class="xoa" href="index.php?page_layout=xoadaodien&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <!-- dấu đóng ngoặc của phía trên -->
        <?php
            }
        ?>
    </table>
</body>
</html>