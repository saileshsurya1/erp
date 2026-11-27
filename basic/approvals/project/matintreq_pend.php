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
                                                <th>Req No</th>
                                                <th>Req Date</th>
                                                <th>Project Name</th>
                                                <th>Sub Project</th>
                                                <th>Billing Milestone</th>
                                                <th>Requested By</th>
                                                <th>Vendor</th>
                                                <th>Godown</th>
                                                <th>Mat. Status</th>
                                                <th>App.Status</th>
                                                <th>Operations</th>  
                                          </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
         $slq2=mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office')");
        while($rows=mysqli_fetch_assoc($slq2)){
         $entryemp[]  = $rows['empID'];
         }

        if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
          {
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on`");

          }
        else // For Normal
          {
            
            $pms = $_SESSION['ERP_SESS_ID'];
            $test = "SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.req_by = $pms AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on`";
            $result = mysqli_query($con,$test); 
          }
        
          
    
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
        $reqt = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as req_total FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`req_no` = $fetchp->req_no AND x.`unique_id` = y.`unique_id` ");
            $freqt = mysqli_fetch_object($reqt);
            $smt = $freqt->req_total;

            $isst = mysqli_query($con,"SELECT SUM(issued_qty) as ist FROM prj_mtrl_issue_details WHERE reqno = $fetchp->req_no ");
            $fisst = mysqli_fetch_object($isst);
            $imt = $fisst->ist;

            if($smt == $imt){
                //continue;
                $val= "<b style='color:green'>Completed</b>";
            } else{
                $val= "<b style='color:orange'>In Progress</b>";
            }
?>
  <tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->req_no; ?></td>
    <td><?php echo $fetchp->date_req; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo $fetchp->sub_bms; ?></td>
    <td><?php echo $fetchp->fullname; ?></td>
    <td><?php echo $fetchp->vendor_name; ?></td>
    <td><?php echo $fetchp->inventory_name; ?></td>
   
    <td>
        <?php
            echo $val;
        ?>
    </td>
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
      <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_mtrl_rqst.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
     
    </td>
  </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
<!-- /row ends here -->