<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once '../../new_header.php';
   include_once ('../../workflownotif.php');
   include('../../approvalmatrixfunction.php');
?>
   <title>View Meeting Details: Suryam Group</title>
   <style type="text/css">
      .slnos {
         color: #073c74;
         font-weight: bolder;
         font-family: verdana;
         text-align: center;
         border: 1px solid #e5e5e5;
      }
      .modal-body {
         overflow-y: auto;
         overflow-x: hidden;
         max-height: 150px;
         overscroll-behavior: contain;
         text-align: center;
      }
   </style>
<?php
   $id=$_GET['id'];
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $ip_address = $_SERVER['REMOTE_ADDR'];
   if(isset($_POST['meet_update'])) {
    $members = $_POST['members'];
    $meet_type = $_POST['meet_type'];
    $startDate = trim($_POST['meet_date']);
    $startDateArray = explode('/',$startDate);
    $meet_date = $startDateArray[2]."-".$startDateArray[1]."-".$startDateArray[0];
    $comment = $_POST['comment'];
    $created_on = date('Y-m-d H:i:s');
    // for device id
      ob_start();
      system('ipconfig /all');
      $mycomsys=ob_get_contents();
      ob_clean();
      $find_mac = "Physical";
      $pmac = strpos($mycomsys, $find_mac);
      $macaddress=substr($mycomsys,($pmac+36),17);

      $delete_qry = mysqli_query($con, "DELETE FROM `master_meeting_member` WHERE `meeting_main_id`='$id'");
      foreach ($members as $member) {
         $member_query = "INSERT INTO `master_meeting_member` (`meeting_main_id`,`members`,`created_on`,`status`) VALUES ('$id','$member','$created_on','1')";
         $member_sql = mysqli_query($con, $member_query);
      }
      $query = "UPDATE `master_meeting` SET `meet_type` = '$meet_type', `meet_date` = '$meet_date', `approval_status` = '0', `approval_stage` = '0', `approved_by` = '0' WHERE `meet_id`='$id'";
      $sql = mysqli_query($con, $query);
    if($sql){

        $hstry_query = "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$id','$sessionid','$comment','Verified','0','0','$ip_address','$macaddress','$created_on','1')";
        $hstry_sql = mysqli_query($con, $hstry_query);

       $created_on = date('Y-m-d H:i:s');
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $url = 'master/meeting/meeting_approval.php';
       $menuid = getMenuById($con, $url);
       $stage_no = 0;
       $status = 0;
       $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'");
       $fetch = mysqli_fetch_object($qry);
       $deptid = getdeptid($con, $sessionid);
       $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$sessionid);
       $notificationmsg = "New Meeting is Verified  by :  " . $_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. ";
       //notification msg
       saveNotice($con, $id,"Meeting", '', $url, '', $notificationmsg, $reciever, $sessionid, $created_on);
       echo "<script>window.location.href = 'my_meeting_list.php'</script>";

    }
  }
?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> MEETING DETAILS
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1);"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <fieldset>
               <?php
                  $query = mysqli_query($con,"SELECT x.*, y.id AS m_type,y.meet_type, z.fullname AS created_by_fullname, GROUP_CONCAT(DISTINCT m.id ORDER BY m.id SEPARATOR ',') AS member_ids,GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS emp_names FROM master_meeting x JOIN master_meeting_type y ON x.meet_type = y.id JOIN mstr_emp z ON x.created_by = z.id LEFT JOIN master_meeting_member a ON x.meet_id = a.meeting_main_id LEFT JOIN mstr_emp m ON a.members = m.id WHERE x.meet_type = y.id AND x.created_by = z.id AND x.`meet_id`='$id'");
                  $fetch = mysqli_fetch_object($query);
               ?>

               <div class="form-row mt-1">
                  <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                     <p><b>Created By :</b> <?= $fetch->created_by_fullname ?><?= $fetch->approval_status ?></p>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                    <?php
                        $res = mysqli_fetch_object(mysqli_query($con,"SELECT `dept_name` FROM hr_department WHERE id= '".$fetch->dept_name."'"));
                    ?>
                     <p><b>Department : </b> <?= $res->dept_name ?></p>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <div class="input-group">
                          <b>Serial No Details<a href="#" id="meet_data" data-toggle="modal" data-target="#meetsslnoModal">
                            Click Here To See
                          </a></b>
                          <div class="modal fade" id="meetsslnoModal" tabindex="-1" role="dialog" aria-labelledby="meetsslnoModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title text-center fw-bolder" id="meetsslnoModalLabel"> Meet Type <span class="text-primary"><?php echo $fetch->meet_type; ?> </span> Sl No Details
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button></h5>
                                </div>
                                <div class="modal-body">
                                  <div id="snoContainer"  style="height: 350px;" class="p-2">
                                    <?php
                                       if($fetch->approval_status == '1'){
                                    ?>
                                    <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                       <div class="list_icon text-right">
                                          <a class="btn btn-social-icon btn-sm" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download Serial No PDF Data" onclick="pdfWithSLNOMeet()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                          <a class="btn btn-social-icon btn-sm" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Serial No Excel Data" onclick="excelWithAllForSLNOMeet()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                       </div>
                                    </div>
                                    <table class="table table-striped table-bordered table-responsive table-hover w-100">
                                       <thead class="bg-dark">
                                          <tr>
                                             <th>ID</th>
                                             <th>MEET NO</th>
                                             <th>SERIAL NO</th>
                                             <th>MEETING DATE</th>
                                             <th>MEET TYPE</th>
                                             <th>CREATED BY</th>
                                             <th>APPROVED DATE & TIME</th>
                                          </tr>
                                       </thead>
                                       <?php
                                          $slno_qry = "SELECT x.*,y.`meet_sl_no`,z.`created_on` AS approved_date,w.meet_type as m_type,m.fullname AS creator FROM master_meeting x JOIN master_meeting_sl_no y ON x.meet_id = y.meet_uid JOIN master_meeting_history z ON x.meet_id = z.meet_main_id JOIN master_meeting_type w ON x.meet_type = w.id JOIN mstr_emp m ON x.created_by = m.id WHERE z.approve_status='1' AND y.meet_uid='$id'";
                                          $sl_res = mysqli_query($con,$slno_qry);
                                          $i = 1;
                                          while($res_slno = mysqli_fetch_object($sl_res)) {
                                       ?>
                                          <tr>
                                             <td><?= $i ?></td>
                                             <td><i><?= $res_slno->meet_id ?></i></td>
                                             <td><?= $res_slno->meet_sl_no ?></td>
                                             <td><?= date('d-m-Y', strtotime($res_slno->meet_date)) ?></td>
                                             <td><?= $res_slno->m_type ?></td>
                                             <td><?= $res_slno->creator ?></td>
                                             <td><?= date('d-m-Y g:i A', strtotime($res_slno->approved_date)) ?></td>
                                          </tr>
                                       <?php $i++; } ?>
                                    </table>
                                    <?php
                                       } else {
                                    ?>
                                    <table class="table table-striped table-responsive table-hover">
                                       <?php
                                          $sl_qry = mysqli_query($con,"SELECT `meet_sl_no` FROM `master_meeting_sl_no` WHERE `meet_uid`='$id'");
                                          $count = 0;

                                          while($res_slno = mysqli_fetch_object($sl_qry)) {
                                             if ($count % 3 == 0) {
                                                   echo '<tr>';
                                             }
                                          ?>
                                             <td class="slnos"><?= $res_slno->meet_sl_no ?></td>
                                          <?php
                                             $count++;
                                             if ($count % 3 == 0) {
                                                   echo '</tr>';
                                             }
                                          }
                                          if ($count % 3 != 0) {
                                             echo '</tr>';
                                          }
                                       ?>
                                    </table>
                                    <?php } ?>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                    <p><b>Created On : </b> <?= date('d-m-Y g:i A', strtotime($fetch->created_on)) ?></p>
                  </div>
               <?php
                  if(isset($_GET['action'])){
               ?>
               <!-- <div class="row"> -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-body p-1">
                           <form name="form" method="post">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="meet_type">Meeting Type</label>
                                    <select class="form-control select2" id="meet_type" name="meet_type">
                                      <option value=""> -- Select Meeting Type -- </option>
                                      <?php
                                      $meet_types = mysqli_query($con, "SELECT `id`,`meet_type` FROM `master_meeting_type` WHERE `status`='1'");
                                      while($meet_result = mysqli_fetch_object($meet_types)) {
                                      ?>
                                       <option <?php if($meet_result->id == $fetch->m_type){echo 'selected';} ?> value="<?php echo $meet_result->id; ?>">
                                           <?php echo $meet_result->meet_type; ?>
                                       </option>
                                      <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="members">Participated Members</label>
                                    <select class="form-control select2" id="members" multiple="multiple" name="members[]">
                                       <option value=""> -- Select Employees -- </option>
                                        <?php
                                           $employee = mysqli_query($con, "SELECT b.id as empId, b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE b.status='1'");
                                           $selectedservices = explode(",", $fetch->member_ids);
                                           while ($result = mysqli_fetch_object($employee)) {
                                               $empId = $result->empId;
                                               $fullname = $result->fullname;
                                               $selected = in_array($empId, $selectedservices) ? 'selected' : '';
                                               echo '<option value="'.$empId.'" '.$selected.'>' . $fullname . '</option>';
                                           }
                                        ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                    <label for="m_date">Meet Date</label>
                                    <div class="input-group date">
                                      <input type="text" name="meet_date" id="m_date" value="<?= date('d/m/Y', strtotime($fetch->meet_date)) ?>" class="form-control timepkr" placeholder="Meet Date">
                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-11 col-md-11 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                    <label for="comment">Comments :</label>
                                    <textarea name="comment" id="comment" class="form-control" autocomplete="off"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 mt-2">
                                 <input type="submit" value="update" name="meet_update" class="btn btn-success mr-2">
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               <!-- </div> -->
               <?php } else { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="jureq">Meeting Type: </label>
                        <?php echo $fetch->meet_type; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="mdate">Meeting Date: </label>
                        <?php echo date('d-m-Y', strtotime($fetch->meet_date)); ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <b>Click to see <a href="#" id="meet_data" data-toggle="modal" data-target="#meetslModal">Participate Employees</a> </b>
                     </div>
                     <div class="modal fade" id="meetslModal" tabindex="-1" role="dialog" aria-labelledby="meetslModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title text-center fw-bolder" id="meetslModalLabel">All Participant Members Details
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                       <span aria-hidden="true">&times;</span>
                                    </button>
                                 </h5>
                              </div>
                              <div class="modal-body text-center">

                                 <?php
                                    $no_emp[] = "No Employees Found";
                                    $emp_names = isset($fetch->emp_names) ? explode(',', $fetch->emp_names) : $no_emp;
                                    foreach ($emp_names as $emp_name) {
                                 ?>
                                    <span class="p-2 fw-bolder"><?= $emp_name ?></span>
                                 <?php } ?>

                              </div>
                           </div>
                        </div>
                      </div>
                    </div>
                  </div>
               <?php } ?>
               </div>

               <?php
                  ob_start();
                  system('ipconfig /all');
                  $mycomsys=ob_get_contents();
                  ob_clean();
                  $find_mac = "Physical";
                  $pmac = strpos($mycomsys, $find_mac);
                  $macaddress=substr($mycomsys,($pmac+36),17);

                 $created_by = $fetch->created_by;
                 $url = "master/meeting/meeting_approval.php";
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->approval_stage;
                 $status = $fetch->approval_status;
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                 $empdtls = explode(',',$action_button_show);
                 if(($status != '3' && in_array($sessionid, $empdtls)) && (!isset($_GET['action']))){
               ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                              <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <?php if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                               <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                              <?php } ?>
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1">
                        <div class="tab-content p-0">
                           <div class="tab-pane fade active in" id="approvel-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqaprvlmsg">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="approval_req" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="approveactionfunction('approved','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="recheck-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqcheckmsg">
                                          <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="recheck_req" id="reqcheckmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('recheck','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="reject-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqrejlmsg">
                                          <h5 class="fw-bolder m-0">Reject Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="reject_req" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('reject','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="hold-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqholdlmsg">
                                          <h5 class="fw-bolder m-0">Hold Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="hold_req" id="reqholdlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('hold','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /.panel-body -->
               </div>
               <?php } ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                     </div>
                     <div class="panel-body">
                        <div class="panel-group" id="accordion">
                           <div class="panel panel-default">
                              <div class="panel-heading">
                                 <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                                 </h4>
                              </div>
                              <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body p-1">

                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered mb-0">
                                             <thead>
                                                <tr class="bg-success">
                                                   <th style="width: 73px;">Sl.NO</th>
                                                   <th>Status</th>
                                                   <th>Action By</th>
                                                   <th>Created Date & Time</th>
                                                   <th>Message</th>
                                                   <th>IP Address</th>
                                                   <th>Device Id</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $query_action = mysqli_query($con , "SELECT * FROM master_meeting_history WHERE meet_main_id = '$id' ORDER BY `id` DESC");
                                                     $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i;?></td>
                                                   <td class="text-warning2 fw-bolder">
                                                      <?php
                                                            if($fatch->stage_remark == NULL){
                                                               if($fatch->approve_status == 4){ echo "Hold";
                                                               }else if($fatch->approve_status == 0){ echo "Initial";
                                                               }else if($fatch->approve_status == 6){ echo "Reject";
                                                               }else if($fatch->approve_status == 3){ echo "Recheck Request";
                                                               }else if($fatch->approve_status == 2){echo "Approve";
                                                               }else if($fatch->approve_status == 1){echo "Final Approval";
                                                               }else { echo $fatch->message; }
                                                            } else {
                                                               echo $fatch->stage_remark;
                                                            }
                                                      ?>
                                                   </td>
                                                   <td><?php  $empdetailsm = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fatch->action_by'");
                                                      $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                   <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                   <td><?php echo $fatch->message;?></td>
                                                   <td><?php echo $fatch->ip_address;?></td>
                                                   <td><?php echo $fatch->device_id;?></td>
                                                </tr>
                                                <?php $i++; } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end hold or recheck status -->
            </fieldset>
         </div>
      </div>
   </section>
</div>

<!-- /# page wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script type = "text/javascript">
   function actionfunction(action, id, stageno, status, menuid, sessid, device_id) {
      if (confirm(action) == true) {
         if (action == 'reject') {
               var reqaprvlmsg = $("#reqrejlmsg").val();
               if (reqaprvlmsg == '') {
                  $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                  $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                  $('#reqrejlmsg').css("border", "1px solid #ec1313");
                  $('#reqrejlmsg').focus();
                  return false;
               } else {
                  $.ajax({
                     url: "<?php echo SITE_URL; ?>/basic/master/meeting/ajaxapprovalmeeting.php",
                     data: {
                           'reqaprvlmsg': reqaprvlmsg,
                           'id': id,
                           'action': action,
                           'status': status,
                           'stageno': stageno,
                           'menuid': menuid,
                           'device_id': device_id
                     },
                     type: 'POST',
                     success: function(data) {
                           window.location.href = "<?php echo SITE_URL; ?>/basic/master/meeting/meeting_approval.php";
                     }

                  });
               }
         } else if (action == 'recheck') {
               var reqaprvlmsg = $("#reqcheckmsg").val();
               if (reqaprvlmsg == '') {
                  $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                  $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                  $('#reqcheckmsg').css("border", "1px solid #ec1313");
                  $('#reqcheckmsg').focus();
                  return false;
               } else {
                  $.ajax({
                     url: "<?php echo SITE_URL; ?>/basic/master/meeting/ajaxapprovalmeeting.php",
                     data: {
                           'reqaprvlmsg': reqaprvlmsg,
                           'id': id,
                           'action': action,
                           'status': status,
                           'stageno': stageno,
                           'menuid': menuid,
                           'device_id': device_id
                     },
                     type: 'POST',
                     success: function(data) {
                           window.location.href = "<?php echo SITE_URL; ?>/basic/master/meeting/meeting_approval.php";
                     }

                  });
               }
         } else if (action == 'hold') {
               var reqaprvlmsg = $("#reqholdlmsg").val();
               if (reqaprvlmsg == '') {
                  $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                  $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                  $('#reqholdlmsg').css("border", "1px solid #ec1313");
                  $('#reqholdlmsg').focus();
                  return false;
               } else {
                  $.ajax({
                     url: "<?php echo SITE_URL; ?>/basic/master/meeting/ajaxapprovalmeeting.php",
                     data: {
                           'reqaprvlmsg': reqaprvlmsg,
                           'id': id,
                           'action': action,
                           'status': status,
                           'stageno': stageno,
                           'menuid': menuid,
                           'device_id': device_id
                     },
                     type: 'POST',
                     success: function(data) {
                           window.location.href = "<?php echo SITE_URL; ?>/basic/master/meeting/meeting_approval.php";
                     }

                  });
               }
         }
      } else {}
   }

   function approveactionfunction(action, id, stageno, status, menuid, sessid, device_id) {
   if (action == 'approved') {
         var confirmMsg = "Are you sure you want to approve this ?";
         if (confirm(confirmMsg)) {
            var reqaprvlmsg = $("#reqaprvlmsg").val();
            if (reqaprvlmsg == '') {
               $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
               $(".reqaprvlmsgmsg").delay(4000).fadeOut();
               $('#reqaprvlmsg').css("border", "1px solid #ec1313");
               $('#reqaprvlmsg').focus();
               return false;
            } else {
               $.ajax({
                     url: "<?php echo SITE_URL; ?>/basic/master/meeting/ajaxapprovalmeeting.php",
                     data: {
                        'reqaprvlmsg': reqaprvlmsg,
                        'id': id,
                        'action': action,
                        'status': status,
                        'stageno': stageno,
                        'menuid': menuid,
                        'device_id': device_id
                     },
                     type: 'POST',
                     success: function(data) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/master/meeting/meeting_approval.php";
                     }
               });
            }
         }
   }
   }

   function pdfWithSLNOMeet(){
      var query = "<?php echo $slno_qry; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/master/meeting/meeting_pdf_report.php?page='view'&query="+query);
   }
   function excelWithAllForSLNOMeet(){
      var query = "<?php echo $slno_qry; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/master/meeting/meeting_excel_report.php?page='view'&query="+query);
   }
</script>