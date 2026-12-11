<?php include("./inc/auth.php"); ?>
<?php include("./inc/functions.php"); ?>
<?php include("./inc/header.php"); ?>
<?php include("./inc/sidebar.php"); ?>

<?php

$del_permission = checkPermission($_SESSION['role_ids'], 'users_delete.php');
$edit_permission = checkPermission($_SESSION['role_ids'], 'users_edit.php');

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
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Default Home</th>
                                    <th>
                                        Take Action
                                    </th>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        $sql = "select * from users";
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
                                            <td><?php echo $obj->name ?></td>
                                            <td><?php echo $obj->username ?></td>
                                            <td><?php echo $obj->email ?></td>
                                            <td><?php echo $obj->contact ?></td>
                                            <td><?php echo $obj->default_home; ?></td>

                                            <td>

                                                <?php if ($del_permission) : ?>

                                                    <a class="btn btn-danger" href="./users_delete.php?delete_id=<?php echo $obj->id; ?>">Delete</a>
                                                <?php endif; ?>

                                                <?php if ($edit_permission) : ?>
                                                    <a class="btn btn-success" href="./users_edit.php?edit_id=<?php echo $obj->id; ?>">Edit</a>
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