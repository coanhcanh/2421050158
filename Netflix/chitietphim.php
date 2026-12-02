<?php
    $id = $_GET['id'];
    $sql = "SELECT *,p.id AS phim_id, p.*, dd.ho_ten, tl.ten_the_loai from phim p
            join dao_dien dd
            on p.dao_dien_id = dd.id
            JOIN phim_the_loai ptl 
            on p.id = ptl.phim_id
            join the_loai tl
            on tl.id = ptl.the_loai_id
             where p.id = '$id'";
    
?>