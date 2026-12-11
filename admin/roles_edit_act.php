<?php 
include("./inc/auth.php");


try {
    
    $id = $_POST['edit_id'];
    $title = $_POST['title'];
    $level = $_POST['level'];
    $description = $_POST['description'];
    $permission_ids = $_POST['permission_ids'];
    

    $sql = "update roles 
                        set
                        title = :title,
                        level = :level,
                        description = :description
                        where id = :id";

            $stm = $con->prepare($sql);

            $stm->bindParam(':title', $title);
            $stm->bindParam(':level', $level);
            $stm->bindParam(':description', $description);
            $stm->bindParam(':id', $id);

            if($stm->execute()){
                $_SESSION['success'] = "Record has been updated successfully";
            }else{
                $_SESSION['error'] = "Something went wrong, please try again later";
            }

            header("location:./roles_list.php");
 // Delete existing roles for the user
 $rsql = "DELETE FROM permission_role WHERE role_id = :id";
 $rstm = $con->prepare($rsql);
 $rstm->bindParam(":id", $id);
 $rstm->execute();

 foreach( $permission_ids as $index => $value) {
    $sql = "insert into permission_role (role_id, permission_id) values (:role_id, :permission_id)";
        $stm = $con->prepare($sql);
        $stm->bindParam(':role_id', $id);
        $stm->bindParam(':permission_id', $value);
        $stm->execute();

}

} catch (PDOException $e) {
    //throw $th;
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./roles_list.php");
}

?>