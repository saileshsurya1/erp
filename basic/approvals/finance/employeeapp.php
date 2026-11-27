<?php   require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php //require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#bmsm').DataTable();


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
                                               <th style="text-align:center;">Sl.no</th>
                                                <th style="text-align:center;">Created By</th>
                                                <th style="text-align:center;">Created On</th>
                                                <th style="text-align:center;">Status</th>
                                                <th style="text-align:center;">Operations</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
               if($_SESSION['ERP_SESS_ID'] == '584') { 
                   $result1 = mysqli_query($con,"SELECT * FROM prj_credit_lmt_empl  WHERE  is_approve='0' AND second_is_approve ='0' AND status ='1' GROUP BY `unique_id` ORDER BY `id` DESC"); 
                // $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);
                }elseif ($_SESSION['ERP_SESS_ID'] == '1' ||$_SESSION['ERP_SESS_ID'] == '12') {
                   $result1 = mysqli_query($con,"SELECT * FROM prj_credit_lmt_empl  WHERE  is_approve='1' AND second_is_approve ='0' AND status ='1' GROUP BY `unique_id` ORDER BY `id` DESC"); 
                 // $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);

                }   
     $i=1; 
                  if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetchp=mysqli_fetch_object($result1))
        {

            ?>
             <tr> 
       <td style="text-align:center;"><?php echo $i; ?></td> 
       
        <td style="text-align:center;">
        <?php
            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
             echo $fetch_dpr_by->fullname;
        ?> 
        </td>
        <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
        <td style="text-align:center;">
            <?php 
                         if($fetchp->is_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Prabodha Kumar Dash</b>";
                           } else if($fetchp->is_approve =='1' && $fetchp->second_is_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Kamlesh K Singh/Akhilesh Kumar Singh</b>";
                           }
                           else if($fetchp->second_is_approve =='1' && $fetchp->is_approve =='1'){
                            echo "<b style='color:green;'>Approved</b>";
                           }
                           else if($fetchp->is_approve =='2'){
                            echo "<b style='color:orange;'>Rechecked</b>";
                           }
                           else if($fetchp->second_is_approve =='2'){
                            echo "<b style='color:orange;'>Rechecked</b>";
                           }else if($fetchp->is_approve =='3'){
                            echo "<b style='color:red;'>Rejected</b>";
                           }
                            else if($fetchp->second_is_approve =='3'){
                            echo "<b style='color:red;'>Rejected</b>";
                           }
            ?>
        </td>
        <td nowrap style="text-align:center;">
            <a href="../finance/vw_limit_req_emp.php?id=<?php echo $fetchp->id; ?>&unique_id=<?php echo $fetchp->unique_id; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
           
        </td>
    </tr> 
<?php $i++; }
}


 ?>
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