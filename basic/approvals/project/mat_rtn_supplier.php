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
                                                <th>SMRN No</th>
                                                <th>Date</th>
                                                <th>Issued By</th>
                                                <th>Supplier</th>
                                                <th>Consignment No</th>
                                                <th>Vehicle No</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
        $get_appv = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office'  UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office')");
         while($appvstatus = mysqli_fetch_object($get_appv))
         {
          $rcvd_by  = $appvstatus->empID;
          $entryemp[]=$rcvd_by;
         }


         if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.*, d.`fullname`, e.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` d, `prj_supplier` e WHERE x.`created_by` = d.`id` AND x.`suplr_id` = e.`id`  AND x.`first_stage_aprrove`='0'  ORDER BY x.`smrn_no` DESC");

          
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->smrn_no; ?></td>
            <td><?php echo $fetchp->req_date; ?></td>
            <td><?php echo $fetchp->fullname; ?></td>
            <td><?php echo $fetchp->supplier_name; ?></td>
            <td><?php echo $fetchp->cnsgn_no; ?></td>
            <td><?php echo $fetchp->vhcl; ?></td>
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
                <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_mtrl_rtrn_dtls.php?id=<?php echo $fetchp->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
               
            </td>
        </tr> 






        <?php $i++; } } ?>
        <?php // Error Message For Record Not Found.
            if(isset($Error_message))
            {
                echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
            }
        ?>
                                        </tbody>
                                    </table>

                                </div>
<!-- /row ends here -->