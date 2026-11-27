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
                                                <th>PMR No</th>
                                                <th>Date</th>
                                                <th>Project Name</th>
                                                <th>Sub Project</th>
                                                <th>BMS</th>
                                                <th>Issued By</th>
                                                 <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.`id`,x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f , prj_inventory inv WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id` AND x.`first_stage_aprrove`='0'  AND x.`godown_id`=inv.`id` AND inv.`godown_incharge`='".$_SESSION['ERP_SESS_ID']."' ORDER BY x.`created_on`");

          
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->pmr_no; ?></td>
            <td><?php echo $fetchp->date_req; ?></td>
            <td><?php echo $fetchp->pname; ?></td>
            <td><?php echo $fetchp->spname; ?></td>
            <td><?php echo $fetchp->sub_bms; ?></td>
            <td><?php echo $fetchp->fullname; ?></td>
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
              <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_mtrl_gdwn_dtls.php?id=<?php echo $fetchp->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

            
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