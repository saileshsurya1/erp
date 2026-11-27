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
                            <table class="table table-striped" id="proid">
                                <thead> 
                                  <tr> 
                                       <th>Sl. No</th>
                                        <th>MIN No</th>
                                        <th>Date</th>
                                        <th>Project Name</th>
                                        <th>Sub Project</th>
                                        <th>Vendor</th>
                                        <th>Godown</th>
                                        <th>Status</th>
                                        <th>Operations</th>  
                                  </tr> 
                                </thead> 
                                <tbody>


<?php
  
    $pms = $_SESSION['ERP_SESS_ID']; //216

    $test = "SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, `prj_subproject` z, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`rcvd_by` = '$pms' AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on` DESC";
    $result = mysqli_query($con,$test); 
          
   
    $i=1; 
    while($fetchp=mysqli_fetch_object($result))
    {
?>
  <tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->min_no; ?></td>
    <td><?php echo $fetchp->created_on; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo $fetchp->vendor_name; ?></td>
    <td><?php echo $fetchp->inventory_name; ?></td>
     <td><?php 
       if($fetchp->first_stage_aprrove == '1'){
                  echo "<b style='color:green;'>Approved</b>";
                }
                  if($fetchp->first_stage_aprrove == '2'){
                  echo "<b style='color:orange;'>Recheck</b>";
                }
                if($fetchp->first_stage_aprrove == '0'){
                  echo "<b style='color:orange;'>Pending</b>";
                }
                 
                if($fetchp->first_stage_aprrove == '3'){
                  echo "<b style='color:red;'>Rejected </b>";
                } 
     ?></td>
    
    <td nowrap>
        <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_mtrl_issue.php?id=<?php echo $fetchp->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs">
            <b>View</b>
        </a>
      <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
      <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
    </td>
  </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>

                                </div>
<!-- /row ends here -->