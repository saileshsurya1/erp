<?php include("../../config.php"); ?>
<?php
  $p_id = $_POST['prid'];
  $sp_id = $_POST['sprid'];
	if(isset($_POST['prid']) && isset($_POST['sprid'])) { 
                                
            $newm = "SELECT x.`award_value` FROM prj_order x, prj_order_details y WHERE x.`project_name`='$p_id' AND y.`sp_name`='$sp_id' AND x.`unique_id`=y.`unique_id`";
            //echo "SELECT x.`award_value` FROM prj_order x, prj_order_details y WHERE project_name='$p_id' AND sp_name='$sp_id' AND x.`unique_id`=y.`unique_id`";
            $resm = mysqli_query($con,$newm);
            $fetchs = mysqli_fetch_object($resm);     


            $ftqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id`='$sp_id'");
            //echo "SELECT x.* FROM prj_valuation x, prj_project y, prj_subproject z WHERE x.`project_id`='$p_id' AND x.`subprj_id`='$sp_id'";
            $ftobj = mysqli_fetch_object($ftqry);

            echo $fetchs->award_value.'*'.$ftobj->comission_vlu.'*'.$ftobj->trial_vlu.'*'.$ftobj->supply_vlu.'*'.$ftobj->main_vlu;

            
          }
        ?>