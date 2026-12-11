<?php
session_start();
 include("./inc/db.php"); ?>
<?php include("./inc/header.php"); ?>
<?php include("./inc/sidebar.php"); ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-6">
                    <h1>Create New Role</h1>
                </div>
                <div class="col-md-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">New Role</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <?php include("./inc/sess_msg.php"); ?>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Role Information</h3>
            </div>
            <div class="card-body">
                <form action="./roles_new_act.php" method="POST">

                    <!-- Basic Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label">Role Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="level" class="form-label">Role Level</label>
                            <input type="text" name="level" id="level" class="form-control">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control"></textarea>
                    </div>

                    <!-- Permissions -->
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <label class="form-label fw-bold">Assign Permissions</label>

                            <div class="row">
                                <?php
                                $sql = "SELECT 
                                            m.id AS menu_id,
                                            m.title AS menu_title,
                                            p.id AS permission_id,
                                            p.title AS permission_title
                                        FROM menus AS m
                                        JOIN permissions AS p ON m.id = p.menu_id
                                        WHERE m.deleted_at IS NULL AND p.deleted_at IS NULL
                                        ORDER BY m.title, p.title";
                                $stm = $con->prepare($sql);
                                $stm->execute();

                                $permissionsByMenu = [];
                                while ($obj = $stm->fetch(PDO::FETCH_OBJ)) {
                                    $permissionsByMenu[$obj->menu_title][] = [
                                        'id' => $obj->permission_id,
                                        'title' => $obj->permission_title
                                    ];
                                }

                                foreach ($permissionsByMenu as $menuTitle => $perms) {
                                ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="border rounded p-2 bg-light h-100">
                                            <h6 class="fw-bold"><?php echo htmlspecialchars($menuTitle); ?></h6>
                                            <?php foreach ($perms as $perm) { ?>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" name="permission_ids[]" id="perm_<?php echo $perm['id']; ?>" value="<?php echo $perm['id']; ?>">
                                                    <label class="form-check-label" for="perm_<?php echo $perm['id']; ?>">
                                                        <?php echo htmlspecialchars($perm['title']); ?>
                                                    </label>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Create Role</button>
                        <a href="./roles_list.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <div class="card-footer text-muted text-end">
                Role Management
            </div>
        </div>
    </section>
</div>

<?php include("./inc/footer.php"); ?>
