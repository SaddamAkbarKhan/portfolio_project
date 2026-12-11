<?php include("./inc/auth.php"); ?>
<?php include("./inc/functions.php"); ?>

<?php include("./inc/header.php"); ?>
<?php include("./inc/sidebar.php"); ?>

<?php

    $del_permission = checkPermission($_SESSION['role_ids'], 'menu_delete.php');
    $edit_permission = checkPermission($_SESSION['role_ids'], 'menu_edit.php');
    
?>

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
                    <div class="table table-table-responsive">
                            <table class="table table-bordered ">
                                <thead>
                                    <th>S#</th>
                                    <th>Title</th>
                                    <th>icon</th>
                                    <th>url</th>
                                    <th>Description</th>
                                    <th>Menu Order</th>
                                    <th>
                                        Take Action
                                    </th>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        $sql = "select * from menus";
                                        $stm = $con->prepare($sql);
                                        $stm->execute();
                                    } catch (PDOException $e) {
                                        //throw $th;
                                        var_dump($e->getMessage());
                                    }
                                    ?>
                                    <?php
                                    $sn = 1;
                                    while ($obj = $stm->fetch(PDO::FETCH_OBJ)) { ?>
                                        <tr>
                                            <td> <?php echo $sn++; ?> </td>
                                            <td><?php echo $obj->title ?></td>
                                            <td><i class=" <?php echo $obj->icon ?>"></i></td>
                                            <td><?php echo $obj->url ?></td>
                                            <td><?php echo $obj->description ?></td>
                                            <td><?php echo $obj->menu_order; ?></td>
                                            <td>
                                            <?php if($del_permission): ?>
                                                
                                                        <a  href="./menu_delete.php?delete_id=<?php echo $obj->id; ?>" class="btn btn-danger">Delete</a>
                                                        <?php endif; ?>
                                                        <?php if($edit_permission) : ?>
                                                        <a  href="./menu_edit.php?edit_id=<?php echo $obj->id; ?>" class="btn btn-success">Edit</a>
                                                        <?php endif; ?>
                                            
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>


                        </div>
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
<?php include("./inc/footer.php"); ?>