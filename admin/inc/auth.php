<?php
session_start();
include("./inc/db.php");

if(!$_SESSION['logged']){
    $_SESSION['error'] = "Un-authorized access";
    header('location:./login.php');
    die();
} 

$current_script_full = $_SERVER['SCRIPT_NAME'];
$path_elements = explode("/", $current_script_full);
// var_dump($path_elements);
$current_script = end($path_elements);

$sql = "select
                    
                    count(r.id) AS assigned
                    
                    from permission_role as pr
                    join permissions as p on pr.permission_id = p.id
                    join routes as r on r.permission_id = p.id
                    where
                    pr.role_id in (".$_SESSION['role_ids'].")
                    and r.route_script = '".$current_script."'";

$stm = $con->prepare($sql);
$stm->execute();
$perm = $stm->fetch(PDO::FETCH_OBJ);

if($perm->assigned == 0) {
    header("location:./error-page.php");
    die();
} 
?>