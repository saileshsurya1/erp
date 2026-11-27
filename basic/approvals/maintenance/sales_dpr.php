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

/* ── Role-based approval gating (mirrors dpr_approve.php) ── */
$appfirstid     = array('12','835','909','1037','938','1627','1533','1447','1504');
$app_final_appr = array('1','579');

$isStage1Approver = in_array($erpid, $appfirstid);
$isFinalApprover  = in_array($erpid, $app_final_appr);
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
                                      if ($isStage1Approver || $isFinalApprover) {

                                          $conditions = array();
                                          if ($isStage1Approver) {
                                              $conditions[] = "((by_Approve_ID IS NULL OR by_Approve_ID = '') AND status = '0')";
                                          }
                                          if ($isFinalApprover) {
                                              $conditions[] = "(status = '0' AND approval_stage = '1' AND location_flag = '1')";
                                          }
                                          $whereClause = implode(' OR ', $conditions);

                                          $result = mysqli_query($con,
                                              "SELECT * FROM `additional_dpr`
                                               WHERE ($whereClause)
                                               GROUP BY `pdate`, `created_by`
                                               ORDER BY `pdate` DESC");
                                          $i=1; 
                                          while($fetch=mysqli_fetch_object($result))
                                               {
                                            $ldate = date("Y-m-d", strtotime($fetch->pdate));
                                            $isFinalPending = ($fetch->approval_stage == '1' && $fetch->location_flag == '1');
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
                                                <?php if($isFinalPending)
                                                  {
                                                    echo "<i style='color:#b8530a;'>Final Approval Pending</i> ";
                                                  }
                                                  elseif($fetch->status == '0')
                                                  {
                                                    echo "<i style='color:#FF8C00;'>Pending</i> ";
                                                  }
                                                 ?>
                                                 </td>
                                                 <td> 
                                                <a href="../sales_DPR/dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->pdate; ?>&created_by=<?php echo $fetch->created_by; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
                                                </td>
                                                </tr>
                                                <?php $i++;
                                                 }
                                             }
                                                ?>

                                       </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>                          
                </div>