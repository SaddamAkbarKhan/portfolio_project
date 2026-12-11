<?php 

    function checkPermission($role_ids, $script_name){
        
        global $con;

        $sql = "select
                        
        count(r.id) AS assigned

        from permission_role as pr
        join permissions as p on pr.permission_id = p.id
        join routes as r on r.permission_id = p.id
        where
        pr.role_id in (".$role_ids.")
        and r.route_script = '".$script_name."'";

        $stm = $con->prepare($sql);
        $stm->execute();
        $perm = $stm->fetch(PDO::FETCH_OBJ);

        if($perm->assigned == 0){
            return false;
        }else{
            return true;
        }

    }