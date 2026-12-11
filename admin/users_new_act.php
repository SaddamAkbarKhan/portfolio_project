<?php
include("./inc/auth.php");

// transaction start
$con->beginTransaction();

try {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = sha1($_POST['password']);
    $role_ids = $_POST['role_ids'];
    $default_home = $_POST['default_home'];


    $sql = "insert into users (name, username, email, contact, password, default_home) values (:name, :username, :email, :contact, :password, :default_home)";
    $stm = $con->prepare($sql);

    $stm->bindParam(":name", $name);
    $stm->bindParam(":username", $username);
    $stm->bindParam(":email", $email);
    $stm->bindParam(":contact", $contact);
    $stm->bindParam(":password", $password);
    $stm->bindParam(":default_home", $default_home);


    if ($stm->execute()) {
        //$_SESSION['success'] = "Record has been added successfully";
    } else {
        //$_SESSION['error'] = "Something went wrong, please try again later";
    }
    $last_id = $con->lastInsertId();
    // echo $last_id;

    foreach ($role_ids as $index => $value) {
        $sql = "insert into role_user (role_id, user_id) values (:role_id, :user_id)";
        $stm = $con->prepare($sql);
        $stm->bindParam(':role_id', $value);
        $stm->bindParam(':user_id', $last_id);
        $stm->execute();
    }


    // transactin commit
    $con->commit();

    $_SESSION['success'] = "User created successfully";
    header("location:./users_list.php");
} catch (PDOException $e) {
    // transaction roleback
    $con->rollBack();
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./users_new.php");
}
