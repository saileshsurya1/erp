<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#proid').DataTable();


});
</script>
<div class="table-responsive">
<table id='proid' class="table table-striped" width="100%">
    <thead> 
        <tr> 
            <th>Sl.no</th>
            <th>Project Name</th>
            <th>Sub Project Name</th>
            <th>Created By</th>
            <th>Created On</th>
            <th>Status</th>
            <th style="text-align:center;">Operations</th>  
        </tr> 
    </thead> 
    <tbody>


<?php
// Pagination

        if(isset($_GET['project_name'])) // For Search
            {
        $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
      
        $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' GROUP by z.prj_vill_id  ORDER BY y.`id`"); 
            }
        else // For Normal
            {
        $total_results=0;    
        if($_SESSION['ERP_SESS_ID'] == '16') {  
        $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='0' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
        $result = mysqli_query($con,$test2); // Modified later
        $total_results = mysqli_num_rows($result);
        }elseif ($_SESSION['ERP_SESS_ID'] == '202') {
        $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='1' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
        $result = mysqli_query($con,$test2); // Modified later
        $total_results = mysqli_num_rows($result);
        }
        

        
        }
 $Error_message='';

if($total_results == 0) // Set For Record Not Found 
{
    $Error_message="NO RECORDS FOUND.";
}
else{
$cnt = 1;
while($fetchp=mysqli_fetch_object($result))
{
?>
<tr> 
<td><?php echo $cnt; ?></td> 
<td><?php echo $fetchp->pname; ?></td>
<td><?php echo $fetchp->spname; ?></td>
<td><?php echo getEmpName($con,$fetchp->created_by); ?></td>
<td><?php echo $fetchp->created_on; ?></td>
<td><?php 
   if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '1'){
              echo "<b style='color:green;'>Approved</b>";
            }
              if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){
              echo "<b style='color:orange;'>Recheck</b>";
            }
            if($fetchp->first_stage_aprrove == '0' && $fetchp->second_stage_aprrove == '0'){
              echo "<b style='color:orange;'>Pending</b>";
            }
             if($fetchp->first_stage_aprrove == '1' && $fetchp->second_stage_aprrove == '0'){
              echo "<b style='color:orange;'>PASSED</b>";
            }
            if($fetchp->first_stage_aprrove == '3' || $fetchp->second_stage_aprrove == '3'){
              echo "<b style='color:red;'>Rejected </b>";
            } 
 ?></td>
<td nowrap style="text-align:center;">
    <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_village_qty.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
    <?php if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){
    ?>
    <a href="<?php echo SITE_URL;?>/basic/project/panel/edit_village_qty.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
    <?php
     } ?>
  
    <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
  
</td>
</tr>
<?php $cnt++; } }?>

                                </tbody>
                            </table>
                        </div>
<!-- /row ends here -->