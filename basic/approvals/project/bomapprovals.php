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
                                                <th>Date</th>
                                                <th>sattus</th>
                                                <th style="text-align:center;">Operations</th>
                                            </tr> 
                                            </tr> 
                                        </thead> 
        <tbody>

        <?php
                    
            if($_SESSION['ERP_SESS_ID'] == '16') //For Normal
                {
        $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '0' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC";
        $result = mysqli_query($con,$test); // Modified later
              }
          if($_SESSION['ERP_SESS_ID'] == '1') //For Normal
           {
        $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC";
        $result = mysqli_query($con,$test); // Modified later
               }        
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
   <tr> 
        <td><?php echo $cnt; ?></td>
        <td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        <td><?php echo $fetchp->created_on; ?></td>
        <td>
        <?php
               
                if($fetchp->first_aprv_status == '0'){
                    echo "<b style='color:orange;'>Pending for 1st Stage Approval</b>";
                }
                elseif($fetchp->second_aprv_status == '0'){
                    echo "<b style='color:orange;'>Pending for 2nd Stage Approval</b>";
                }
            ?>
      </td>
        <td nowrap style="text-align:center;">
            <a href="../../basic/project/panel/vw_bom_details.php?id=<?php echo $fetchp->id; ?>&get_id=pending" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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