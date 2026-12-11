<?php
include("./inc/auth.php");

$id = $_GET['edit_id'];
$sql = "select * from roles where id = :id";
$stm = $con->prepare($sql);
$stm->bindParam(":id", $id);
$stm->execute();
$obj = $stm->fetch(PDO::FETCH_OBJ);

// assinged roles
$rsql = "select permission_id from permission_role where role_id = :id";
$rstm = $con->prepare($rsql);
$rstm->bindParam(":id", $id);
$rstm->execute();

$assigned_roles = [];
while ($robj = $rstm->fetch(PDO::FETCH_OBJ)) {
    $assigned_roles[] = $robj->permission_id;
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
                        <form action="./roles_edit_act.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="edit_id" value="<?php echo $obj->id; ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="<?php echo $obj->title; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="level" class="form-label">Level</label>
                                    <input type="text" name="level" class="form-control" value="<?php echo $obj->level; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <label for="description" class="form-level">Description</label>
                                    <textarea name="description" class="form-control" id=""><?php echo $obj->description; ?></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-2">

                                    <div class="alert alert-info bg-light">

                                        <label for="permission_id" class="form-label">Select Permissions</label>




                                        <div class="row">
                                            <ul class="permission_list" style="padding: 10px;">




                                                <?php
                                                $sql = "select
                                                m.id as menu_id,
                                                m.title as menu_title,
                                                p.id as permission_id,
                                                p.title as permission_title
                                                from menus as m
                                                join permissions as p on m.id = p.menu_id
                                                where
                                                m.deleted_at is null
                                                and p.deleted_at is null";
                                                $stm = $con->prepare($sql);
                                                $stm->execute();
                                                $sn = 1;
                                                $prev_menu_id = "";
                                                while ($obj = $stm->fetch(PDO::FETCH_OBJ)) {
                                                ?>

                                                <?php if ($prev_menu_id != $obj->menu_id) : ?>
                                                    <h5><?php echo $obj->menu_title; ?></h5>
                                                <?php endif; ?>

                                                <li style="list-style-type: none; padding: 0px; padding-left: 20px;">
                                                    <input type="checkbox" name="permission_ids[]" id="perm_id_<?php echo $obj->permission_id;  ?>" value="<?php echo $obj->permission_id; ?>" <?php if (in_array($obj->permission_id, $assigned_roles)) {
                                                                                                                                                echo "checked";
                                                                                                                                            } ?>>
                                                    <label for="perm_id_<?php echo $obj->permission_id; ?>" class="form-label"><?php echo $obj->permission_title; ?></label>
                                                </li>

                                                    <?php $prev_menu_id = $obj->menu_id; ?>
                                                    <?php $sn++; ?>

                                                <?php } ?>

                                            </ul>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <input type="submit" value="Edit Role" class="btn btn-success">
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