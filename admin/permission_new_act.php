<?php
include("./inc/auth.php");


// Start the transaction
$con->beginTransaction();

try {
    //ternary Operater simplest 
    //$show_in_menu = isset($_POST["show_in_menu"]) && $_POST["show_in_menu"] === "yes" ? 1 : 0;

    $show_in_menu = 0;
    if (isset($_POST["show_in_menu"]) and $_POST["show_in_menu"] == "yes") {
        $show_in_menu = 1;
    }
    $menu_id = $_POST['menu_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Prepare the insert statement for the permission table
    $sql = "INSERT INTO permissions (menu_id, title, description, show_in_menu) VALUES (:menu_id, :title, :description, :show_in_menu)";
    $stm = $con->prepare($sql);

    // Bind parameters
    $stm->bindParam(":menu_id", $menu_id);
    $stm->bindParam(":title", $title);
    $stm->bindParam(":description", $description);
    $stm->bindParam(":show_in_menu", $show_in_menu);

    // Execute the statement
    if ($stm->execute()) {
        $_SESSION['success'] = "Record has been added successfully";
    } else {
        $_SESSION['error'] = "Something went wrong, please try again later";
    }

    // Get the last inserted ID from the permission table
    $last_id = $con->lastInsertId();

    // Check if there are routes to be inserted
    if (isset($_POST['route_name']) && is_array($_POST['route_name'])) {
        $route_name = $_POST['route_name'];

        foreach ($route_name as $sn => $value) {
            $route_name_value = $_POST['route_name'][$sn];
            $route_script = $_POST['route_script'][$sn];
            $is_default = isset($_POST['is_default'][$sn]) ? $_POST['is_default'][$sn] : '0';

            // Prepare the insert statement for the routes table
            $sql = "INSERT INTO routes (permission_id, route_name, route_script, is_default) 
                    VALUES (:permission_id, :route_name, :route_script, :is_default)";
            $stm = $con->prepare($sql);

            // Bind parameters
            $stm->bindParam(':permission_id', $last_id);
            $stm->bindParam(':route_name', $route_name_value);
            $stm->bindParam(':route_script', $route_script);
            $stm->bindParam(':is_default', $is_default);

            // Execute the statement
            $stm->execute();
        }
    }

    // Commit the transaction
    $con->commit();

    $_SESSION['success'] = "Permission Added successfully";
    header("location:./permission_list.php");
    exit;

} catch (PDOException $e) {
    // Rollback the transaction
    $con->rollBack();
    $_SESSION['error'] = "Something went wrong, please try again later";
    var_dump($e->getMessage());
    header("location:./permission_new.php");
    exit;
}
?>