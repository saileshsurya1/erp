<?php include("../../config.php"); ?>

<?php

  //$id = $_POST['p_id'];

  if(isset($_POST['ptm_typ'])) { 

$ptm_typ = $_POST['ptm_typ'];
echo '<option value="">------- Select Project --------</option>';


if($ptm_typ == 'EPC'){

 
         $prjc = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `ptype`='EPC' AND `status`='1' ");
                            

       //$prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order` x, `prj_project` y, `prj_requisition` z WHERE z.`project_name` = x.`id` AND x.`project_name` = y.`id` AND x.`status` = '1' AND z.`project_type` = 'EPC' ");

 ?>

        

        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 

                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";

                  }  ?>    

       

    

<?php } else if($ptm_typ == 'CMC'){ 



             //echo "hi";               

       $prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM  `prj_project` y, `main_pr_req` x WHERE x.`project_id`=y.`id` AND x.`status` = '1' AND x.`approval`= '2'");

 ?>

        

        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 

                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";

                  }  ?>    

<?php } else if($ptm_typ == 'RESCO CMC' || $ptm_typ == 'RESCOCMC'){              //echo "hi";               

      // $prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM  `prj_project` y, `resco_pr_req` x WHERE x.`project_id`=y.`id` AND x.`status` = '1' AND x.`approval`= '2' ");
      
      $prjc = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `ptype`='RESCO' AND `status`='1' ");

 ?>

        

        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 

                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";

                  }  ?> 





<?php }else if($ptm_typ == 'CORPORATE' || $ptm_typ == 'MANUFACTURING'){

   //$prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM  `prj_project` y, `prj_requisition` x WHERE x.`project_name`=y.`id` AND x.`status` = '1' AND x.`project_type`= 'Office'");
   
   $prjc = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `ptype`='Corporate' AND `status`='1' ");

       ?>  



   

        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 

                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";

                  }  ?>  





<?php }else if($ptm_typ == 'ASSETS'){

   $prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM  `prj_project` y, `aset_pr` x WHERE x.`status` = '1' AND x.`project`=y.`id`");

       ?>  



   

        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 

                    echo "<option value='" . $rowt->id ."'>" . $rowt->pname."</option>";

                  }  ?>  





<?php } }
if(isset($_POST['prjct_id'])) {

    $prjct_id = $_POST['prjct_id'];

    /*if($_POST['prjct_typ']=="EPC"){
    
          $prjct = mysqli_query($con,"SELECT DISTINCT z.* FROM `prj_order` x, `prj_project` y, `prj_organisation` z WHERE z.`id` = x.`orgn_name` AND x.`project_name` = y.`id` AND x.`status` = '1' AND y.`id` = '$prjct_id' ORDER BY `id` DESC LIMIT 1");
      } else{*/
        $prjct = mysqli_query($con,"SELECT DISTINCT * FROM `prj_organisation`");

        echo '<option value="">------- Select --------</option>';
     // }

 ?>

        

        <?php     while ($rowth = mysqli_fetch_object($prjct)) { 

                    echo "<option value='" . $rowth->id ."'>" . $rowth->organisation."</option>";

                  }  
 }
?>