<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php
error_reporting(0);
$erpid = $_SESSION['ERP_SESS_ID'];
$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
$res = mysqli_fetch_object($qry);
$m_ref = $res->mstr_ref_id;
if($m_ref == 0)
{
 $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
} 
else 
{
 $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");

}
$afmstrdata =mysqli_fetch_object($ftchmstrdata);
$get_adminvalue=$user='';
if (($_SESSION['ERP_SESS_ID'] == '1'))
{
 $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
}
?>
    <script>
    $(document).ready(function() {  
      $('#maintain_table').DataTable();
    });
    </script>
    <script>
      $(document).ready(function() { 
        startclock ();
      })

    </script>
    <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                             </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                   <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>DPR By</th>
                                                <th>DPR Date</th>
                                                <th>DPR Submitted On</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                             </tr> 
                                        </thead> 
                                        <tbody>
                                      <?php
                                      if($_SESSION['ERP_SESS_ID']==$get_adminvalue){
                                      $result = mysqli_query($con,"SELECT 
    special_case_dpr.*
FROM 
    special_case_dpr
LEFT JOIN 
    special_case_dpr_admin_review 
ON 
    special_case_dpr.id = special_case_dpr_admin_review.dpr_id
WHERE 
    (special_case_dpr.by_Approve_ID IS NULL OR special_case_dpr.by_Approve_ID = '')
    AND (special_case_dpr.status = '0' OR special_case_dpr.status = '2')
    AND (special_case_dpr_admin_review.userID = 'user' OR special_case_dpr_admin_review.userID IS NULL)
GROUP BY 
    special_case_dpr.pdate, 
    special_case_dpr.created_by
ORDER BY 
    special_case_dpr.pdate DESC
                                                                "); 
                                      $i=1; 
                                      while($fetch=mysqli_fetch_object($result))
                                           {
                                        $ldate = date("Y-m-d", strtotime($fetch->pdate));             
                                       ?>
                                       <tr>  
                                             <td><?php echo $i;?></td> 
                                             <td>
                                                   <?php
                                                   $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->created_by'AND status='1'");
                                                   $fetch_name = mysqli_fetch_object($name);
                                                   echo $fetch_name->fullname;
                                                   ?>
                                            </td>
                                            <td><?php echo $fetch->pdate;?></td> 
                                            <td><?php echo $fetch->created_on;?></td> 
                                            <td>
                                            <?php if($fetch->status == '0')
                                              {
                                                echo "<i style=color:#FF8C00;>Pending</i> ";
                                              }if($fetch->status == '2')
                                              {
                                                echo "<i style=color:#FF8C00;>Review</i> ";
                                              }
                                             ?>
                                                 
                                             </td>
                                             <td> 
                                            <a href="../DPR_special_case/dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->pdate; ?>&created_by=<?php echo $fetch->created_by; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
                                            </td>
                                            </tr>
                                            <?php $i++;
                                             }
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
