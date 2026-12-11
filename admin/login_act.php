<?php 

session_start();

require ("./inc/db.php");

$username = $_POST['username'];
$password = sha1($_POST['password']);


$sql = "select * from users where username = :username and password = :password ";
// die($sql);

$stm = $con->prepare($sql);
$stm->bindParam(':username', $username);
$stm->bindParam(':password', $password);

$stm->execute();
$user_count = $stm->rowCount();

if($user_count <= 0){

    $_SESSION['error'] = "Invalid credentials";
    header("location:./login.php");
    die();
}

$user = $stm->fetch(PDO::FETCH_OBJ);

// get the user assigned roles
$role_sql = "select role_id from role_user where user_id = ".$user->id."";
$role_stm = $con->prepare($role_sql);
$role_stm->execute();

while($r = $role_stm->fetch(PDO::FETCH_OBJ)){
    // echo "hrere".$r->role_id;
    $role_ids[] = $r->role_id;
}
// var_dump($role_ids);die();


$_SESSION['user_id'] = $user->id;
$_SESSION['user_name'] = $user->username;
$_SESSION['user_title'] = $user->name;
$_SESSION['role_ids'] = implode(",", $role_ids);
$_SESSION['logged']= true;


$_SESSION['success'] = "Welcome to Dashboard";
header('location:./menus_list.php');