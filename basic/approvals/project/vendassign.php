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
  $('#asdf').DataTable();
});
</script>
              
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                      <div class ="row">
                  <div class="col-lg-12">
                    <div class="panel panel-default">
                      <div class="panel-body">
                      <!-- uy -->
                        <div class="panel tabbed-panel panel-info">
                          
                                            <div class="panel-body">
                                                <div class="tab-content">

                <div class="table-responsive">
            <table id='asdf' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr> 
                                               <tr> 
                                                <th>Sl.no</th>
                                                <th>Project Name</th>
                                                <th>Sub Project Name</th>
                                                <th>Vendor Name</th>
                                             
                                                <th style="text-align:center;">status</th>  
                                                <th style="text-align:center;">Operations</th>  
                                            </tr> 
                                            </tr> 
                                        </thead> 
                                           <tbody>

        <?php
                
         if($_SESSION['ERP_SESS_ID'] == '90') //For Normal
              {
           
          $result = mysqli_query($con,"SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC");
            }
          if($_SESSION['ERP_SESS_ID'] == '202' || $_SESSION['ERP_SESS_ID'] == '53' || $_SESSION['ERP_SESS_ID'] == '16') //For Normal
            {
            
          $result = mysqli_query($con,"SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0'   ORDER BY x.`id` DESC");
            }              
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td><?php echo $cnt; ?></td> 
        <td><?php echo $fetchp->pname;?></td>
        <td><?php echo $fetchp->spname;?></td>
        <td>
            <?php echo $fetchp->vendor_name;?>
                
        </td>
       
       <td><?php if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove    == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove    == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetchp->first_stage_aprrove == '0' && $fetchp->second_stage_aprrove  == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove     == '0'){
                      echo "<b style='color:blue;'>PASSED</b>";
                    }
                    if($fetchp->first_stage_aprrove == '3' || $fetchp->second_stage_aprrove  == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?>
               </td>
      
        <td nowrap style="text-align:center;">
            <a href="../../basic/project/panel/vw_assignvendor.php?id=<?php echo $fetchp->ord; ?>&assignid=<?php echo $fetchp->id; ?>&get_id=pending" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>

            <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
            
        </td>
    </tr>
<?php $cnt++; } ?>

<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                  </div>
                         </div>                                    

                      </div>
                  </div>
              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
    <!-- panel body ends-->
           </div>
      </div>
  </div>