<?php
include("./inc/auth.php"); ?>
<?php include("./inc/header.php"); ?>
<?php include("./inc/sidebar.php"); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Blank Page</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Blank Page</li>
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
                <h3 class="card-title">Title</h3>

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
                        <form action="./permission_new_act.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="menu_id" class="form-label">Menu Id</label>
                                    <select name="menu_id" id="" class="form-control">
                                        <option value="">--Select Menu--</option>
                                        <?php
                                        $sql = "select * from menus";
                                        $stm = $con->prepare($sql);
                                        $stm->execute();
                                        while ($obj = $stm->fetch(PDO::FETCH_OBJ)) {
                                        ?>
                                            <option value="<?php echo $obj->id; ?>"><?php echo $obj->title; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id=""></textarea>
                                </div>
                                <div class="col-md-6">
                                    <!-- <label for="show_in_menu" class="form-label mt-2">Show in Menu</label> -->
                                    <div class="form-group mt-5">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch1" name="show_in_menu" value="yes" >
                                            <label class="custom-control-label" for="customSwitch1">Show in Menu</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="routes-container">
                                <div class="row route-row">
                                    <div class="col-md-4">
                                        <label for="routs_name" class="form-label">Routs Name</label>
                                        <input type="text" name="route_name[]" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="routs_script" class="form-label">Routs Script</label>
                                        <input type="text" name="route_script[]" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="is_default" class="form-label">Is Default</label>
                                        <input type="checkbox" value="1" class="form-control" name="is_default[]" checked>
                                    </div>
                                    <div class="col-md-2 mt-4">
                                        <a href="javascript:void(0)" class="btn btn-danger" onclick="removeRoute(this)">
                                            <i class="fa fa-trash"></i> Remove
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary" onclick="addRoute()">Add Route</button>
                                    <input type="submit" value="Add Permission" class="btn btn-success">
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
            <label for="routs_name" class="form-label">Routs Name</label>
            <input type="text" name="route_name[]" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="routs_script" class="form-label">Routs Script</label>
            <input type="text" name="route_script[]" class="form-control">
        </div>
        <div class="col-md-2">
            <label for="is_default" class="form-label">Is Default</label>
            <input type="checkbox" value="1" class="form-control" name="is_default[]" checked>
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