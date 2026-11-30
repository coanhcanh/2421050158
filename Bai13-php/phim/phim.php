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
    <h1>Phim</h1>
    <a class="ttk" href="index.php?page_layout=themphim">Thêm phim</a>
    <?php
        $sql = "SELECT p.id AS phim_id, p.*, dd.ho_ten, tl.ten_the_loai from phim p
        join dao_dien dd
        on p.dao_dien_id = dd.id
        JOIN phim_the_loai ptl 
        on p.id = ptl.phim_id
        join the_loai tl
        on tl.id = ptl.the_loai_id
        ";
        $result = mysqli_query($conn,$sql);
    ?>
    
    <table border>
        <tr>
            <th>ID</th>
            <th>Tên phim</th>
            <th>Quốc gia</th>
            <th>Thể loại</th>
            <th>Đạo diễn</th>
            <th>Năm</th>
            <th>Độ tuổi</th>
            <th>Mô tả</th>
            <th>Trailer</th>
            <th>Poster</th>
            <th>Chức năng</th>
        </tr>
        <?php
            while($row = mysqli_fetch_assoc($result))
                {
        ?>
        <!-- kẹp giữa 2 đoạn php -->
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['quoc_gia'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['nam'] ?></td>
            <td><?php echo $row['do_tuoi'] ?></td>
            <td><?php echo $row['mo_ta'] ?></td>
            <td><?php echo $row['trailer'] ?></td>
            <td><img src="<?php echo $row['poster_url'] ?>" width="100"></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatphim&id=<?php echo $row['id']?>">Cập nhật</a>
                <a class="xoa" href="index.php?page_layout=xoaphim&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <!-- dấu đóng ngoặc của phía trên -->
        <?php
            }
        ?>
    </table>
</body>
</html>