<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php'); 

    if(isset($_POST['p_id']) && !empty($_POST['p_id'])){
        $p_id = $_POST['p_id'];
        $getsubprj = mysqli_query($con, "SELECT x.subprj_id,z.id,z.spname FROM `chqissueentry` x
                                            INNER JOIN `prj_subproject` z ON x.`subprj_id` = z.`id` 
                                            WHERE x.prj_id='$p_id' AND x.subprj_id> 0 AND x.`approvestatus`='1' GROUP BY z.id ORDER BY z.spname ASC");
        if($getsubprj->num_rows > 0){
            echo '<option value="">--Select Sub-Project--</option>';
            while($ftch_subprj = $getsubprj->fetch_object()){
                echo '<option value="'.$ftch_subprj->id.'">'.$ftch_subprj->spname.'</option>';
            }
        }else{
            echo '<option value="">No Data Found</option>';
        }
    }else{
        $getsubprj = mysqli_query($con, "SELECT x.subprj_id,z.id,z.spname FROM `chqissueentry` x
                                            INNER JOIN `prj_subproject` z ON x.`subprj_id` = z.`id` AND x.subprj_id> 0 AND x.`approvestatus`='1' GROUP BY z.id ORDER BY z.spname ASC");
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