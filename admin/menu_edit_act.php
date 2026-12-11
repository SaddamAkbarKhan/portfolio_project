<?php 
include("./inc/auth.php");


try {
    $id = $_POST['edit_id'];
    $title = $_POST['title'];
    $icon = $_POST['icon'];
    $url = $_POST['url'];
    $description = $_POST['description'];
    $menu_order = $_POST['menu_order'];
    
$sql = "update menus 
                set
                title = :title,
                icon = :icon,
                url = :url,
                description = :description,
                menu_order = :menu_order
                where id = :id";

$stm = $con->prepare($sql);
$stm->bindParam(":title", $title);
$stm->bindParam(":icon", $icon);
$stm->bindParam(":url", $url);
$stm->bindParam(":description", $description);
$stm->bindParam(":menu_order", $menu_order);
$stm->bindParam(":id", $id);

if($stm->execute()){
    $_SESSION['success'] = "Record has been updated successfully";
}else{
    $_SESSION['error'] = "Something went wrong, please try again later";
}

header("location:./menus_list.php");

} catch (\Throwable $th) {
    //throw $th;
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./menus_list.php");
}

?>