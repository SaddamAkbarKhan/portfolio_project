<?php 
include("./inc/auth.php");


try {
    // Start transaction
    $con->beginTransaction();

    $id = $_POST['edit_id'];

    $show_in_menu = 0;
    if (isset($_POST["show_in_menu"]) && $_POST["show_in_menu"] == "yes") {
        $show_in_menu = 1;
    }

    $menu_id = $_POST['menu_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Update permission
    $sql = "UPDATE permissions 
            SET 
                menu_id = :menu_id,
                title = :title,
                description = :description,
                show_in_menu = :show_in_menu
            WHERE id = :id";
    $stm = $con->prepare($sql);
    $stm->bindParam(":menu_id", $menu_id);
    $stm->bindParam(":title", $title);
    $stm->bindParam(":description", $description);
    $stm->bindParam(":show_in_menu", $show_in_menu);
    $stm->bindParam(":id", $id);

    $stm->execute();

    // Delete existing routes
    $del_sql = "DELETE FROM routes WHERE permission_id = :id";
    $del_stm = $con->prepare($del_sql);
    $del_stm->bindParam(":id", $id);
    $del_stm->execute();

    // Insert new routes
    if (isset($_POST['route_name']) && is_array($_POST['route_name'])) {
        $route_names = $_POST['route_name'];

        foreach ($route_names as $index => $value) {
            $sql = "INSERT INTO routes (permission_id, route_name, route_script, is_default) 
                    VALUES (:permission_id, :route_name, :route_script, :is_default)";
            $stm = $con->prepare($sql);

            $route_name_value = $_POST['route_name'][$index];
            $route_script = $_POST['route_script'][$index];
            $is_default = isset($_POST['is_default'][$index]) ? $_POST['is_default'][$index] : '0';
            $stm->bindParam(":permission_id", $id);
            $stm->bindParam(":route_name", $route_name_value);
            $stm->bindParam(":route_script", $route_script);
            $stm->bindParam(":is_default", $is_default);
            
            $stm->execute();
        }
    }

    // Commit transaction
    $con->commit();
    $_SESSION['success'] = "Permissions Updated Successfully";
    header("location:./permission_list.php");

} catch (Exception $e) {
    // Rollback transaction in case of an error
    $con->rollBack();
    $_SESSION['error'] = "Something went wrong, please try again later";
    error_log($e->getMessage()); // Log error message to server log
    header("location:./permission_list.php");
}
?>