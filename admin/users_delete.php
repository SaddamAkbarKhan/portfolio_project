<?php
include("./inc/auth.php");


$id = $_GET['delete_id'];

$sql = "delete from users where id = :id";
$stm = $con->prepare($sql);

$stm->bindParam(":id", $id);

if($stm->execute()) {
    $_SESSION['success'] = "Record Deleted Successfully";
    header("location:./users_list.php");
} else {
    $_SESSION['error'] = "Something Went wrong, Please Try Again Later";
    header("location:./users_list.php");
}
?>