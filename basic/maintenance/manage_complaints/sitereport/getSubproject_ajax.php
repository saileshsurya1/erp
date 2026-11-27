<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php'); 

    if(isset($_POST['p_id']) && !empty($_POST['p_id'])){
        $p_id = $_POST['p_id'];
        $getsubprj = mysqli_query($con, "SELECT x.sub_proj,z.id,z.spname FROM `main_sitereports` x
                                            INNER JOIN `prj_subproject` z ON x.`sub_proj` = z.`id` 
                                            WHERE x.costcent='$p_id' GROUP BY z.id ORDER BY z.spname ASC");
        if($getsubprj->num_rows > 0){
            echo '<option value="">--Select Sub-Project--</option>';
            while($ftch_subprj = $getsubprj->fetch_object()){
                echo '<option value="'.$ftch_subprj->id.'">'.$ftch_subprj->spname.'</option>';
            }
        }else{
            echo '<option value="">No Data Found</option>';
        }
    }else{
        $getsubprj = mysqli_query($con, "SELECT x.sub_proj,z.id,z.spname FROM `main_sitereports` x
                                            INNER JOIN `prj_subproject` z ON x.`sub_proj` = z.`id` GROUP BY z.id ORDER BY z.spname ASC");
        if($getsubprj->num_rows > 0){
            echo '<option value="">--Select Sub-Project--</option>';
            while($ftch_subprj = $getsubprj->fetch_object()){
                echo '<option value="'.$ftch_subprj->id.'">'.$ftch_subprj->spname.'</option>';
            }
        }else{
            echo '<option value="">No Data Found</option>';
        }
    }
?>