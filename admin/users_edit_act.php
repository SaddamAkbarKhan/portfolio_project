<?php
include("./inc/auth.php");


try {
    // Start the transaction
    $con->beginTransaction();

    $id = $_POST['edit_id'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $role_ids = $_POST['role_ids'];
    $default_home = $_POST['default_home'];

    

    // Update user information
    $sql = "UPDATE users 
            SET
                name = :name, 
                username = :username, 
                email = :email, 
                default_home = :default_home, 
                contact = :contact ";
    if (!is_null($_POST['password']) and !empty($_POST['password'])) {

        $sql .=", password = :password";
        $password_sha1 = sha1($_POST['password']);
    }
    $sql .= " WHERE id = :id";
    $stm = $con->prepare($sql);
    $stm->bindParam(":name", $name);
    $stm->bindParam(":username", $username);
    $stm->bindParam(":email", $email);
    $stm->bindParam(":contact", $contact);
    $stm->bindParam(":default_home", $default_home);

    if (!is_null($_POST['password']) and !empty($_POST['password'])) {
        $stm->bindParam(":password", $password_sha1);
    }


    $stm->bindParam(":id", $id);
    $stm->execute();

    // Delete existing roles for the user
    $rsql = "DELETE FROM role_user WHERE user_id = :id";
    $rstm = $con->prepare($rsql);
    $rstm->bindParam(":id", $id);
    $rstm->execute();

    // Insert new roles for the user
    foreach ($role_ids as $value) {
        $sql = "INSERT INTO role_user (role_id, user_id) VALUES (:role_id, :user_id)";
        $stm = $con->prepare($sql);
        $stm->bindParam(':role_id', $value);
        $stm->bindParam(':user_id', $id);
        $stm->execute();
    }

    // Commit the transaction
    $con->commit();

    $_SESSION['success'] = "User updated successfully";
    header("Location: ./users_list.php");
} catch (PDOException $e) {
    // Roll back the transaction if something went wrong
    $con->rollBack();
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    //header("Location: ./users_list.php");
}
