<?php 
    require_once('../../config.php');
    require_once('../../new_header.php');
    
    $getdetails     = mysqli_query($con, "SELECT * FROM hr_attendance_mstr WHERE id = '".$_GET['id']."'");
    $res_getdetails = mysqli_fetch_object($getdetails);
    $monthyear      = date('Y-m', strtotime($res_getdetails->pdate));
    
    $getEmpname     = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '".$res_getdetails->mstr_emp_id."'");
    $res_getEmpname = mysqli_fetch_object($getEmpname);
    
    $userid     = $res_getdetails->mstr_emp_id;
    $type       = $_GET['type'];
    $pdate      = $_GET['date'];
    
    $ftchdata   = mysqli_query($con,"SELECT x.* , y.fullname, z.dept_name, a.reporting_person FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` a WHERE x.`mstr_emp_id`=y.`id` AND x.`dept`=z.`id` AND x.`srvc_reg_id`=a.`id` AND `mstr_emp_id`='$userid' AND `pdate`='$pdate'");
                            
    $datars = mysqli_fetch_object($ftchdata);
   
?>
<title>Manual Punching Report</title>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                    <h4 class="">View Page</h4>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8"></div>
                <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                    <div class="list_icon text-right mt-1">
                        <a href="hr_topmanual_punchers.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <form name="form" method="post" class="forms-sample">
                        <div class="form-row mt-1">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group" style="font-size: 14px;">
                                    <label for="cmpny_nme">NAME  : </label>
                                    <?php echo $res_getEmpname->fullname; ?>                        
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group" style="font-size: 14px;">
                                    <label for="cmpny_nme">YEAR/MONTH  : </label>
                                    <?php echo $res_getdetails->pdate; ?>                        
                                </div>
                            </div>
                        </div>
                    </form>
                </div>  
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="chat-panel panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>Device ID</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                    if($type == 'IN'){
                                        $k=1; 
                                        if($datars->in_app_status == '3')
                                        { ?>
                                        <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->hr_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->hr_appr_time_in; ?></td>
                                            <td><?php echo $datars->hr_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                            <tr><td><?php echo $k+1; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_in; ?></td>
                                            <td><?php echo $datars->dept_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php }
                                        else if($datars->in_app_status == '5'){  ?>
                                        <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Rejected'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->hr_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->hr_appr_time_in; ?></td>
                                            <td><?php echo $datars->hr_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                            <tr><td><?php echo $k+1; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_in; ?></td>
                                            <td><?php echo $datars->dept_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php } 
                                        else if($datars->in_app_status == '2'){ ?>
                                            <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_in; ?></td>
                                            <td><?php echo $datars->dept_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php }
                                        else if($datars->in_app_status == '4'){ ?>
                                            <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Rejected'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_in'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_in; ?></td>
                                            <td><?php echo $datars->dept_appr_msgin; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php } ?>
                                       
                                        <?php
                                    }
                                    else if($type == 'OUT'){
                                         $k=1; 
                                        if($datars->out_app_status == '3')
                                        { ?>
                                        <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->hr_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->hr_appr_time_out; ?></td>
                                            <td><?php echo $datars->hr_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                            <tr><td><?php echo $k+1; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_out; ?></td>
                                            <td><?php echo $datars->dept_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php }
                                        else if($datars->out_app_status == '5'){ ?>
                                        <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Rejected'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->hr_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->hr_appr_time_out; ?></td>
                                            <td><?php echo $datars->hr_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                            <tr><td><?php echo $k+1; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_out; ?></td>
                                            <td><?php echo $datars->dept_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php }
                                        else if($datars->out_app_status == '2'){  ?>
                                            <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Approved'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_out; ?></td>
                                            <td><?php echo $datars->dept_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php }
                                        else if($datars->out_app_status == '4'){ ?>
                                            <tr><td><?php echo $k; ?></td>
                                            <td><?php echo 'Rejected'; ?></td>
                                            <td><?php $nameftcha = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$datars->dept_appr_by_out'"); 
                                                      $nameftchars = mysqli_fetch_object($nameftcha);
                                                      echo $nameftchars->fullname;
                                            ?></td>
                                            <td><?php echo $datars->dept_appr_time_out; ?></td>
                                            <td><?php echo $datars->dept_appr_msgout; ?></td>
                                            <td></td>
                                            <td></td></tr>
                                        <?php } ?>
                                       
                                        <?php
                                    } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                        
                     </div>
                  </div>
               </div> 
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>