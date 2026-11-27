<?php require_once('../../auth.php'); ?>
<?php 
require_once('../../config.php'); 
require_once('../../project/panel/function.php');
$report = $_SESSION['ERP_SESS_FULLNAME'];
?>
 <?php require_once('../../workflownotif.php'); ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#maintain_table2').DataTable();
});
</script>
    <div class="tab-pane fade in" id="tab_default2">
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table2">
                                        <thead> 
                                          
                                                <tr> 

                                                <th>Sl.no</th>

                                                <th>Report Submitted By</th>

                                                <th>Project</th>

                                                <th>Sub Project</th>

                                                <th>Having Work</th>

                                                <th>Report Date</th>

                                                <th>Operations</th>  

                                            
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
      $pm = $_SESSION['ERP_SESS_ID'];

                         //$test = "SELECT x.`id` as viewid, x.*,x.`created_on` as report_date,d.`fullname`,a.`pname`,c.`spname` FROM `prj_dpr_work` x , `prj_dpr_pm` y, `mstr_emp` d, `prj_dpr_approval` b, `prj_dpr_subwork` z, `prj_project` a, `prj_subproject`c WHERE y.`pmid` = $pm AND b.`pmid` = $pm AND x.`unique_id` = z.`unique_id` AND z.`project_name` = a.`id` AND z.`sub_prj_id` = c.`id` AND x.`unique_id` = y.`unique_id` AND x.`report_submit_by` = d.`id` AND x.`status` ='1' AND x.`approve` = '0' AND x.`unique_id` = b.`unique_id` ORDER BY report_date DESC limit $start,$limit";

                        $test = "SELECT x.`id` as viewid, x.*,x.`created_on` as report_date,d.`fullname`,a.`pname`,c.`spname` FROM `prj_dpr_work` x , `prj_dpr_pm` y, `mstr_emp` d, `prj_dpr_approval` b, `prj_dpr_subwork` z, `prj_project` a, `prj_subproject`c ,`prj_manpower` p,`prj_order` q  WHERE  q.`project_name` = z.`project_name`  AND p.`prj_id` = q.`id` AND p.`project_manager`  = $pm AND x.`unique_id` = z.`unique_id` AND z.`project_name` = a.`id` AND z.`sub_prj_id` = c.`id` AND x.`unique_id` = y.`unique_id` AND x.`report_submit_by` = d.`id` AND x.`status` ='1' AND x.`approve` = '0' AND x.`unique_id` = b.`unique_id` ORDER BY report_date DESC ";



                        $result = mysqli_query($con,$test);

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND";
        }
     
      
     
   $cnt = 1;
   while($fetchp=mysqli_fetch_object($result))

        {

?>
          <tr>

                <td><?php echo $cnt; ?></td> 

                <td><?php echo $fetchp->fullname; ?></td>

                <td><?php echo $fetchp->pname; ?></td>

                <td><?php echo $fetchp->spname; ?></td>

                <td>

                    <?php 

                        $dval = $fetchp->dpr_value;

                        if($dval == 'yes'){

                            echo "<b>Yes</b>";

                        }else{

                            echo "<b>No</b>";

                        } 

                    ?>

                </td>

                <td><?php echo $fetchp->report_date; ?></td>

                <td nowrap>

                    <a href="../project/panel/view_daily_report.php?id=<?php echo $fetchp->viewid; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>



                    <!-- <a href="?uid=<?php echo $fetchp->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>



                    <button class="btn btn-danger btn-xs" id="cancel<?php echo $fetchp->unique_id;?>"><b>Cancel</b></button> -->

                </td>

            </tr>
<?php $cnt++; } ?>

                            </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
<!-- /row ends here -->