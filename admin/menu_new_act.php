<?php 
include("./inc/auth.php");

try {
    $title = $_POST['title'];
    $icon = $_POST['icon'];
    $url = $_POST['url'];
    $description = $_POST['description'];
    $menu_order = $_POST['menu_order'];


    $sql = "insert into menus (title, icon, url, description, menu_order) values (:title, :icon, :url, :description, :menu_order)";
    $stm = $con->prepare($sql);

    $stm->bindParam(":title", $title);
    $stm->bindParam(":icon", $icon);
    $stm->bindParam(":url", $url);
    $stm->bindParam(":description", $description);
    $stm->bindParam(":menu_order", $menu_order);

    if($stm->execute()) {
        $_SESSION['success'] = "Record has been added successfully";
    } else {
            $_SESSION['error'] = "Something went wrong, please try again later";
    }

    header("location:./menus_list.php");
    

} catch (PDOException $e) {
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./menus_list.php");
}


?>