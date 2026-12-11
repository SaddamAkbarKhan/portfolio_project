<?php
include("./inc/auth.php");
?>
<?php
$id = (int) $_GET['edit_id'];
$sql = "select * from users where id = :id";
$stm = $con->prepare($sql);
$stm->bindParam(":id", $id);
$stm->execute();
$user = $stm->fetch(PDO::FETCH_OBJ);

// var_dump($user);

// assinged roles
$rsql = "select role_id from role_user where user_id = :id";
$rstm = $con->prepare($rsql);
$rstm->bindParam(":id", $id);
$rstm->execute();

$assigned_roles = [];
while ($obj = $rstm->fetch(PDO::FETCH_OBJ)) {
    $assigned_roles[] = $obj->role_id;
}
// var_dump($assigned_roles);
// die();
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
                    <h1>Edit User Detail</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit User Detail</li>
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
                <h3 class="card-title">Edit User Detail</h3>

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
                        <form action="./users_edit_act.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="edit_id" value="<?php echo $user->id ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="role_id" class="form-label">Select Multiple Roles</label>
                                    <select name="role_ids[]" multiple="multiple" id="mySelect2" class="form-control">
                                        <option value="">--Select Role--</option>
                                        <?php
                                        $sql = "select * from roles";
                                        $stm = $con->prepare($sql);
                                        $stm->execute();
                                        while ($obj = $stm->fetch(PDO::FETCH_OBJ)) {
                                        ?>

                                            <option value="<?php echo $obj->id; ?>" <?php if (in_array($obj->id, $assigned_roles)) {
                                                                                        echo "selected";
                                                                                    } ?>><?php echo $obj->title ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo $user->name; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo $user->username; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo $user->email; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="contact" class="form-label">Contact Number</label>
                                    <input type="text" name="contact" class="form-control" value="<?php echo $user->contact; ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" value="">
                                </div>
                                <div class="col-md-6">
                                    <label for="default_home" class="form-label">Default Home</label>
                                    <input type="text" name="default_home" class="form-control" value="<?php echo $user->default_home; ?>">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <input type="submit" value="Edit User" class="btn btn-success">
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
<?php include("./inc/footer.php"); ?>