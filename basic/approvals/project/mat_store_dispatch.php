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
                                                <th>Date</th>
                                                <th>Req By</th>
                                                <th>From Store</th>
                                                <th>To Store</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.*, d.`fullname`,y.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` d, `prj_inventory` y WHERE x.`req_by_id` = d.`id` AND x.`frm_str` = y.`id` and x.`aprv_status`='0' AND (x.`first_stage_aprrove`='0' OR x.`second_stage_aprrove`='0') ORDER BY x.`req_no` DESC");

          
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->req_no; ?></td>
            <td><?php echo $fetchp->req_dt; ?></td>
            <td><?php echo $fetchp->fullname; ?></td>
            <td><?php echo $fetchp->inventory_name; ?></td>
            <td>
                <?php
                    $tst = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetchp->to_str' ");
                    $fth = mysqli_fetch_object($tst);
                    echo $fth->inventory_name; 
                ?>
            </td>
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
            
            <td nowrap>
                <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_str_mtrl.php?id=<?php echo $fetchp->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              
            </td>
        </tr> 




        <?php $i++; } ?>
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