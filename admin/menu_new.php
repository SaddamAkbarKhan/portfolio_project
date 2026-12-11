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
                    <h1>Add New Menu</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Add New Menu</li>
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
                <h3 class="card-title">Add New Menu</h3>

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
                        <form action="./menu_new_act.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Menu Title</label>
                                    <input type="text" name="title" id="" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="icon" class="form-label">Icon</label>
                                    <textarea name="icon" class="form-control" id="" placeholder="Only Write FontAwesome Class"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <!-- <div class="col-md-12">
                                    <select name="hh" id="mySelect2"  multiple="multiple" class="form-control">
                                        <option value="">f</option>
                                        <option value="">h</option>
                                    </select>
                                </div> -->
                                <div class="col-md-6">
                                    <label for="url" class="form-label">URL</label>
                                    <textarea name="url" id="" class="form-control"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="" class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label for="menu_order" class="form-label">Menu Order(Optional)</label>
                                    <input type="number" name="menu_order" id="" class="form-control" placeholder="Enter Menu Order">
                                </div>
                                <div class="col-md-6"></div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <input type="submit" value="Add Menu" class="btn btn-success">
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