<?php 
include("./inc/auth.php");

try {
    $title = $_POST['title'];
    $level = $_POST['level'];
    $description = $_POST['description'];
    $permission_ids = $_POST['permission_ids'];

    $sql = "insert into roles (title, level, description) values (:title, :level, :description)";
    $stm = $con->prepare($sql);

    $stm->bindParam(":title", $title);
    $stm->bindParam(":level", $level);
    $stm->bindParam(":description", $description);

    if($stm->execute()) {
        //$_SESSION['success'] = "Record has been added successfully";
    } else {
           // $_SESSION['error'] = "Something went wrong, please try again later";
    }

    header("location:./roles_list.php");
    $last_id = $con->lastInsertId();
foreach( $permission_ids as $index => $value) {
    $sql = "insert into permission_role (role_id, permission_id) values (:role_id, :permission_id)";
        $stm = $con->prepare($sql);
        $stm->bindParam(':role_id', $last_id);
        $stm->bindParam(':permission_id', $value);
        $stm->execute();

}
    

} catch (PDOException $e) {
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./roles_list.php");
}


?>