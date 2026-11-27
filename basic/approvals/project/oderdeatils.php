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
                                                <th>Sl.no</th>
                                                <th>Project Name</th>
                                                <th>Sub Project Name</th>
                                                <th>Client Name</th>
                                                <th>Order Closing Date</th>
                                                <th>status</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr> 
                                        </thead> 
                                           <tbody>

                <?php
                
         if($_SESSION['ERP_SESS_ID'] == '90') //For Normal
              {
           
           $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' AND  y.first_stage_aprrove='0' AND y.sec_stage_approve='0' ORDER BY y.`id` DESC");
            }
           if($_SESSION['ERP_SESS_ID'] == '202'|| ($_SESSION['ERP_SESS_ID'] == '53') || ($_SESSION['ERP_SESS_ID'] == '16')) //For Normal
            {
            
         $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' AND  y.first_stage_aprrove='1' AND y.sec_stage_approve='0' ORDER BY y.`id` DESC");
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
            <?php 
                $cstmr = mysqli_query($con,"SELECT companynm FROM fin_customers WHERE id = '$fetchp->client_name' ");
                $ftch_cstmr = mysqli_fetch_object($cstmr);
                if(isset($ftch_cstmr->companynm)){
                    echo $ftch_cstmr->companynm;
                }else{
                    echo '';
                } 
            ?>
                
        </td>
        <td><?php echo $fetchp->close_date; ?></td>
        <td><?php if($fetchp->first_stage_aprrove == '1' && $fetchp->sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetchp->first_stage_aprrove == '2' || $fetchp->sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetchp->first_stage_aprrove == '0' && $fetchp->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($fetchp->first_stage_aprrove == '1' && $fetchp->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($fetchp->first_stage_aprrove == '3' || $fetchp->sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
               ?></td>
        <td nowrap style="text-align:center;">
            <a href="../../basic/project/panel/vw_orderapp.php?id=<?php echo $fetchp->id; ?>&get_id=pending" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            
            <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
            <?php
                $nqry = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE project_id = '$fetchp->id'");
                $ftcq = mysqli_num_rows($nqry);
                if($ftcq == 0){ 
            ?>
            <!--<a href="bill_material.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>-->
        <?php } ?>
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