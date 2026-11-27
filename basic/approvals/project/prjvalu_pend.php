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
            <th>Project Value</th>
            <th>Maintenance Cost</th>
            <th>DB Cost</th>
            <th>Supply Cost</th>
            <th>Trial Run Cost</th>
            <th>Commissioning Cost</th>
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
              
                $result = mysqli_query($con,"SELECT x.* FROM `prj_valuation` x ORDER BY x.`id`"); 
                    }
                else // For Normal
                    {
            $total_results=0;   
            if($_SESSION['ERP_SESS_ID'] == '16') { 
                $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC";
                $result = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result);
                }elseif ($_SESSION['ERP_SESS_ID'] == '202') {
                 $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id` DESC";
                 $result = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result);

                }
                
                
                }
                    
       $Error_message='';
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td><?php echo $cnt; ?></td> 
       <td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        <td><?php echo "Rs.". number_format($fetchp->project_value,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->main_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->db_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->supply_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->trial_vlu,2); ?></td>
        <td><?php echo "Rs.". number_format($fetchp->comission_vlu,2); ?></td>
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
            <a href="<?php echo SITE_URL;?>/basic/project/panel/vw_valuation.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            <?php if($fetchp->first_stage_aprrove == '2' || $fetchp->second_stage_aprrove == '2'){
            ?>
            <a href="<?php echo SITE_URL;?>/basic/project/panel/project_valuation.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
             <?php
             } ?>
            <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
            <!-- <a href="view_valuation.php?del_id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Delete</b></a> -->    
        </td>
    </tr> 
<?php $cnt++; } ?>

                                        </tbody>
                                    </table>
                                </div>
<!-- /row ends here -->