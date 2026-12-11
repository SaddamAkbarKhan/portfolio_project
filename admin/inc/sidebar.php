<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../../index3.html" class="brand-link">
        <img src="./assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Role Base UMS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <!-- <img src="./assets/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image"> -->
            </div>
            <div class="info">
                <a href="logout.php" class="d-block" onclick="return confirmLogout();">

                    <?php if (isset($_SESSION['user_title']) && isset($_SESSION['user_name'])) : ?>
                        <div><?php echo $_SESSION['user_title']   //$_SESSION['user_name']; ?></div>
                    <?php endif; ?>

                </a>
            </div>

            <script>
                function confirmLogout() {
                    return confirm('Are you sure you want to log out?');
                }
            </script>

        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
            with font-awesome or any other icon font library -->


                <?php

                    $menu_sql = "select
                    m.id as menu_id,
                    m.title as menu_title,
                    m.icon as menu_icon,
                    p.id as permission_id, 
                    p.title as permission_title,
                    r.route_name as route_title,
                    r.route_script as route_script
                    
                    from permission_role as pr
                    join permissions as p on pr.permission_id = p.id
                    join menus as m on p.menu_id = m.id
                    join routes as r on r.permission_id = p.id
                    where
                    pr.role_id in (".$_SESSION['role_ids'].")
                    and p.show_in_menu = 1
                    and r.is_default = 1
                    order by m.menu_order asc";

                    // echo $menu_sql;
                    $m_stm = $con->prepare($menu_sql);
                    $m_stm->execute();

                    $prev_menu_id = "";
                    $sn = 1;
                    while($m = $m_stm->fetch(PDO::FETCH_OBJ)){

                        if($prev_menu_id != $m->menu_id){

                            if($sn > 1){
                                // echo "hdhdhdhddh\n";
                                echo "</ul>\n";
                                echo "</li>\n\n\n";
                            }
                            echo "<li class='nav-item'>\n";
                            echo "<a href='#' class='nav-link'>\n";
                            echo " <i class='nav-icon ".$m->menu_icon."'></i>\n";
                            echo "<p> ".$m->menu_title." <i class='right fas fa-angle-left'></i></p>\n";
                            echo "</a>\n";
                            echo "<ul class='nav nav-treeview'>\n";
                        }
                        

                        echo "<li class='nav-item'>
                                <a href='./".$m->route_script."' class='nav-link'>
                                    <i class='far fa-circle nav-icon'></i>
                                    <p>".$m->route_title."</p>
                                </a>
                            </li>\n";



                        $prev_menu_id = $m->menu_id;
                        $sn++;
                    }

            

                ?>
                </ul>
                </li>

                


                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            User Management
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./change_password.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Change Password</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./logout.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </li> -->
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>