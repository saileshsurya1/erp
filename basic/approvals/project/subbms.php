<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];

function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#bmsm').DataTable();


});
</script>
               <div class="tab-pane fade in" id="tab_default2">
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="bmsm">
                                        <thead> 
                                            <tr> 
                                                <th style="text-align: left;">Sl.no</th>
                                                <th style="text-align: left;">Project Name</th>
                                                <th style="text-align: left;">Sub Project Name</th>
                                                <th style="text-align: left;">Created On</th>
                                                <th style="text-align: left;">Created By</th>
                                                <th style="text-align: left;">Status</th>
                                                <th style="text-align: left;">Operations</th>
                                           
                                            </tr> 
                                        </thead> 
                                        <tbody>

        <?php
          $z = 1;        
          if($_SESSION['ERP_SESS_ID'] == '16') //For Normal
          {
           
            $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='0' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
          }
           if($_SESSION['ERP_SESS_ID'] == '202') //For Normal
          {
            
         $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND  x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
          }


       /*if($_SESSION['ERP_SESS_ID'] == '74') //For Normal
          {


            $result = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1' AND ((first_stage_aprrove = '0' AND sec_stage_approve = '0') OR (first_stage_aprrove = '1' AND sec_stage_approve='0')) ORDER BY x.`id`");

           
          }*/
       // $sql_ftch = mysqli_query($con,"SELECT * FROM prj_billprint WHERE first_approve_status='0' AND second_approve_status ='0'  ORDER BY id DESC");
      while($fetch = mysqli_fetch_object($result)){
     ?>
        <tr>
            <td style="text-align: left;"><?php echo $z; ?></td>
            <td style="text-align: left;"><?php echo $fetch->pname;?></td>
            <td style="text-align: left;">
                <?php
                  $spr  = $fetch->sproject_id;
                  $exp = explode(",",$spr);
                  $cn  = count($exp);

                  for($ic=0;$ic<$cn;$ic++){ 
                    $ft = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$exp[$ic]' ");
                    $nf = mysqli_fetch_object($ft);
                    if(isset($nf)){
                      $ss = $nf->spname;
                      if(isset($ss)){
                        echo "<li>".$ss."</li>";
                      }
                    }
                  }
                ?>
            </td>
            <td style="text-align: left;"><?php echo $fetch->created_on; ?></td>
          <td style="text-align: left;"><?php echo empname($con,$fetch->created_by);?></td>
          <td style="text-align: left;">
                  <?php if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->sub_first_stage_aprrove == '2' || $fetch->sub_sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '0' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetch->sub_first_stage_aprrove == '1' && $fetch->sub_sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetch->sub_first_stage_aprrove == '3' || $fetch->sub_sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
             </td>
            <td style="text-align: left;">
              <a href="project/vw_subbmsapp.php?vid=<?php echo $fetch->tid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
            </td>
        </tr>
<?php $z++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
<!-- /row ends here -->