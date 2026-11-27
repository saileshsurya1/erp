<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); 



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

if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id=='6'))



{

 $get_adminvalue =$_SESSION['ERP_SESS_ID']; 



 }



if ($afmstrdata->loc_type=="project")



{



  $user=$_SESSION['ERP_SESS_ID'];



}

?>

<!-- Custom CSS -->

<script>

$(document).ready(function() {  

  $('#maintain_table').DataTable();





});

</script>

 <?php if($_SESSION['ERP_SESS_ID']==$user){

?>

               <div class="tab-pane fade in" id="tab_default2">

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                            </div>

                            <div class="panel-body">

                                <div class="table-responsive">

                                   <table class="table table-striped" id="maintain_table">

                                    <thead> 

                                      <tr class="bg-dark">

                                       <th class="sn sorting">Sl.no</th>



                                       <th class="invoicenum sorting">Created Date</th>



                                       <th class="text-center rwqno sorting">DPR Number</th>



                                       <th class="text-center pi sorting">DPR Date</th>



                                       <th class="text-center piinvoicedate sorting">Raised By</th>



                                       <th class="text-center status sorting">Solved On</th>



                                       <th class="text-center platform sorting">Ageing</th>



                                       <th class="text-center engineversion sorting">Status</th>



                                       <th class="text-center operations sorting">Solved By</th>



                                       <th class="text-center viewp sorting">Operation</th>



                                       </tr>

                                    </thead> 

                                    <tbody>

                                    <?php

                                       $test = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.raised_by='$erpid' AND prj_dpr_problem.status='2' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC";

                                       $result = mysqli_query($con,$test); // Modified later

                                       $i=1; 

                                       while($fetchp=mysqli_fetch_object($result))

                                       {

                                        ?>

                                    <tr style="background-color:#f5f0f4;">

                                       <td class="sn"><?php echo $i;?></td>

                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>

                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>

                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>

                                       <td class="piinvoicedate"><?php

                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");

                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);

                                          echo $fetch_dpr_by->fullname;

                                          ?> </td>

                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>

                                        <td class="platform"><?php if($solved_on!=''){

                                          $startDate = new DateTime($created_on);

                                          $endDate = new DateTime($solved_on);

                                          $interval = $startDate->diff($endDate);

                                          echo $duration = $interval->days.' days';

                                          }else{ 

                                              $startDate1 = new DateTime($created_on);

                                              $endDate1 = new DateTime(); // Use current date as the end date

                                              $interval1 = $startDate1->diff($endDate1);

                                              echo $duration1 = $interval1->days.' days';

                                          // echo"Pending to solve";

                                          } ?>

                                       </td>

                                        <td class="engineversion"><?php

                                          if($fetchp->sstatus =='0'){

                                           echo "<b style='color:orange;'>Pending To Solve</b>";

                                          } else if($fetchp->sstatus =='1'){

                                           echo "<b style='color:green;'>Solved</b>";

                                          }

                                          else if($fetchp->sstatus =='2' ){

                                           echo "<b style='color:red;'>Pending Review For User</b>";

                                          }else if($fetchp->sstatus =='3' ){



                                            echo "<b style='color:#19c2d3;'>Closed</b>";



                                          }else if($fetchp->sstatus =='5' ){

                                           echo "<b style='color:skyblue;'>Review By User</b>";

                                          }

                                          ?></td>

                                       <td class="text-center operations">

                                          <?php

                                             if($fetchp->solved_by ==''){

                                              echo "<b style='color:orange;'>Not Solved Yet</b>";

                                             } else{

                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");

                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);

                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";

                                             }

                                             ?>

                                       </td>

                                       <td class="text-center viewp">

                                          <a href="../project/panel/view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>

                                       </td>

                                    </tr>

                                    <?php $i++;  } ?>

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

              <?php } ?>

<!-- /row ends here -->

 <?php if($_SESSION['ERP_SESS_ID']==$get_adminvalue){

?>

               <div class="tab-pane fade in" id="tab_default2">

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                            </div>

                            <div class="panel-body">

                                <div class="table-responsive">

                                   <table class="table table-striped" id="maintain_table">

                                      <thead> 

                                       <tr class="bg-dark">



                                       <th class="sn sorting">Sl.no</th>



                                       <th class="invoicenum sorting">Created Date</th>



                                       <th class="text-center rwqno sorting">DPR Number</th>



                                       <th class="text-center pi sorting">DPR Date</th>



                                       <th class="text-center piinvoicedate sorting">Raised By</th>



                                       <th class="text-center status sorting">Solved On</th>



                                       <th class="text-center platform sorting">Ageing</th>



                                       <th class="text-center engineversion sorting">Status</th>



                                       <th class="text-center operations sorting">Solved By</th>



                                       <th class="text-center viewp sorting">Operation</th>



                                      </tr>

                                     </thead> 

                                      <tbody>

 <?php

                                       $test = "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.status='0' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC";

                                       $result = mysqli_query($con,$test); // Modified later

                                       $i=1; 

                                       while($fetchp=mysqli_fetch_object($result))

                                       {

                                        ?>

                                    <tr style="background-color:#f5f0f4;">

                                       <td class="sn"><?php echo $i;?></td>

                                       <td class="invoicenum"><?php echo $created_on=$fetchp->created_on;?></td>

                                       <td class="rwqno"><?php echo $fetchp->xid;?></td>

                                       <td class="pi"><?php echo $fetchp->dpr_date;?></td>

                                       <td class="piinvoicedate"><?php

                                          $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");

                                          $fetch_dpr_by=mysqli_fetch_object($dpr_by);

                                          echo $fetch_dpr_by->fullname;

                                          ?> </td>

                                       <td class="status"><?php echo $solved_on=$fetchp->solved_on;?></td>

                                       <td class="platform"><?php if($solved_on!=''){

                                          $startDate = new DateTime($created_on);

                                          $endDate = new DateTime($solved_on);

                                          $interval = $startDate->diff($endDate);

                                          echo $duration = $interval->days.' days';

                                          }else{ 

                                              $startDate1 = new DateTime($created_on);

                                              $endDate1 = new DateTime(); // Use current date as the end date

                                              $interval1 = $startDate1->diff($endDate1);

                                              echo $duration1 = $interval1->days.' days';

                                          // echo"Pending to solve";

                                          } ?>

                                       </td>

                                       <td class="engineversion"><?php

                                          if($fetchp->sstatus =='0'){

                                           echo "<b style='color:orange;'>Pending To Solve</b>";

                                          } else if($fetchp->sstatus =='1'){

                                           echo "<b style='color:green;'>Solved</b>";

                                          }

                                          else if($fetchp->sstatus =='2' ){

                                           echo "<b style='color:red;'>Pending Review For User</b>";

                                          }else if($fetchp->sstatus =='3' ){



                                            echo "<b style='color:#19c2d3;'>Closed</b>";



                                          }else if($fetchp->sstatus =='5' ){

                                           echo "<b style='color:skyblue;'>Review By User</b>";

                                          }

                                          ?></td>

                                       <td class="text-center operations">

                                         <?php

                                             if($fetchp->solved_by ==''){

                                              echo "<b style='color:orange;'>Not Solved Yet</b>";

                                             } else{

                                             

                                              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->update_by."' ");

                                              $fetch_dpr_by=mysqli_fetch_object($dpr_by);

                                            echo "<b style='color:green'>$fetch_dpr_by->fullname</b>";

                                             }

                                             ?>

                                       </td>

                                       <td class="text-center viewp">

                                          <a href="../project/panel/view_details_problem_dpr.php?id=<?php echo $fetchp->prblmid; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>

                                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

                                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  

                                       </td>

                                    </tr>

                                    <?php $i++;  } ?>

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

              <?php } ?>