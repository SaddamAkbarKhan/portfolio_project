<?php
include("./inc/auth.php"); ?>

<?php
$id = (int) $_GET['edit_id'];
$sql = "SELECT * FROM permissions WHERE id = :id";
$stm = $con->prepare($sql);
$stm->bindParam(":id", $id);
$stm->execute();
$permission = $stm->fetch(PDO::FETCH_OBJ);

if (!$permission) {
    // Handle the case where the permission is not found
    echo "Permission not found.";
    exit;
}

// Permission Routes
$rsql = "SELECT * FROM routes WHERE permission_id = :id";
$rstm = $con->prepare($rsql);
$rstm->bindParam(":id", $id);
$rstm->execute();
$routes = $rstm->fetchAll(PDO::FETCH_OBJ); 

if ($routes === false) {
    $routes = []; // Initialize $routes as an empty array if no data is found
}
?>

<?php include("./inc/header.php"); ?>
<?php include("./inc/sidebar.php"); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) --> 
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Permission</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Permission</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <?php include("./inc/sess_msg.php"); ?>
        <!-- Default box -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Permission</h3>

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="./permission_edit_act.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="edit_id" value="<?php echo $permission->id; ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="menu_id" class="form-label">Menu Id</label>
                                    <select name="menu_id" class="form-control">
                                        <option value="">--Select Menu--</option>
                                        <?php
                                        $sql = "SELECT * FROM menus";
                                        $stm = $con->prepare($sql);
                                        $stm->execute();
                                        while ($obj = $stm->fetch(PDO::FETCH_OBJ)) {
                                        ?>
                                            <option value="<?php echo $obj->id; ?>" <?php if ($permission->menu_id == $obj->id) echo 'selected'; ?>><?php echo $obj->title; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="<?php echo $permission->title; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control"><?php echo $permission->description; ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="show_in_menu" class="form-label mt-2">Show in Menu</label>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch1" name="show_in_menu" value="yes" <?php if ($permission->show_in_menu == "1") echo 'checked'; ?>>
                                            <label class="custom-control-label" for="customSwitch1">Show in Menu</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="routes-container">
                                <?php if (!empty($routes)) : ?>
                                    <?php foreach ($routes as $route) : ?>
                                        <div class="row route-row">
                                            <div class="col-md-4">
                                                <label for="route_name" class="form-label">Route Name</label>
                                                <input type="text" name="route_name[]" class="form-control" value="<?php echo $route->route_name; ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="route_script" class="form-label">Route Script</label>
                                                <input type="text" name="route_script[]" class="form-control" value="<?php echo $route->route_script; ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="is_default" class="form-label">Is Default</label>
                                                <input type="checkbox" value="1" class="form-control" name="is_default[]" <?php if ($route->is_default == 1) echo 'checked'; ?>>
                                            </div>
                                            <div class="col-md-2 mt-4">
                                                <a href="javascript:void(0)" class="btn btn-danger" onclick="removeRoute(this)">
                                                    <i class="fa fa-trash"></i> Remove
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <a href="javascript:void(0)" class="btn btn-primary" onclick="addRoute()">
                                        <i class="fa fa-plus"></i> Add Route
                                    </a>
                                    <input type="submit" value="Update Permission" class="btn btn-success">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
            </div>
            <!-- /.card-footer-->
        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    function addRoute() {
        const routeContainer = document.getElementById('routes-container');
        const routeRow = document.createElement('div');
        routeRow.className = 'row route-row';
        routeRow.innerHTML = `
            <div class="col-md-4">
                <label for="route_name" class="form-label">Route Name</label>
                <input type="text" name="route_name[]" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="route_script" class="form-label">Route Script</label>
                <input type="text" name="route_script[]" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="is_default" class="form-label">Is Default</label>
                <input type="checkbox" value="1" class="form-control" name="is_default[]">
            </div>
            <div class="col-md-2 mt-4">
                <a href="javascript:void(0)" class="btn btn-danger" onclick="removeRoute(this)">
                    <i class="fa fa-trash"></i> Remove
                </a>
            </div>
        `;
        routeContainer.appendChild(routeRow);
    }

    function removeRoute(button) {
        // Get the route row that contains the clicked button
        const routeRow = button.closest('.route-row');
        // Remove the route row from the DOM
        routeRow.remove();
    }
</script>

<?php include("./inc/footer.php"); ?>
