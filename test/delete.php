<?php
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location:login.php");
}

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $user_id=$_SESSION['id'];

    $sql=$conn->prepare("DELETE FROM courses1 WHERE id=? AND user_id=?");
    $sql->bind_param("ii",$id,$user_id);

    if($sql->execute()){
        header("Location:viewcourse.php");
    }
}
?>