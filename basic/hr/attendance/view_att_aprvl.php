<?php
   require_once('../../auth.php');
   require_once '../../new_header.php';
   include_once ('../../workflownotif.php');
   include('../../approvalmatrixfunction.php');
?>
   <title>View Attendance Details: Suryam Group</title>
<?php
   $id=$_GET['id'];
   $type=$_GET['type'];
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $ip_address = $_SERVER['REMOTE_ADDR'];
   $query = mysqli_query($con,"SELECT m.*, z.`dept_name`, y.`fullname`, k.`reporting_person`, p.`organisation`, x.`p_in_time`, x.`p_out_time`,x.`od_in_time`, x.`od_out_time` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id  AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.`id`='$id'");
   $fetch = mysqli_fetch_object($query);
   $emp_id = $fetch->mstr_emp_id;
   $cdate = $fetch->pdate;

   if(isset($_POST['manual_update'])){

      $manual_time = $_POST['manual_time'];
      $manual_msg = $_POST['manual_msg'];
      $entry_time = date('Y-m-d H:i:s');
      $outtime = $fetch->pdate.' '.$manual_time;

      $itime = $_POST['itime'];

      ob_start();
      system('ipconfig /all');
      $mycomsys=ob_get_contents();
      ob_clean();
      $find_mac = "Physical";
      $pmac = strpos($mycomsys, $find_mac);
      $macaddress=substr($mycomsys,($pmac+36),17);

      if($type == 'IN'){
         $query = "UPDATE `hr_attendance_manual_mstr` SET `m_in_time` = '$manual_time', `min_entry_time` = '$entry_time', `in_app_status` = '0', `in_stage` = '0', `in_approve_by` = '0' WHERE `id`='$id'";
         $sql = mysqli_query($con, $query);
         if($sql){
            $refid = $emp_id.'-'.$cdate.'-in';
            $hstry_query = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`, `typ`, `aprvl_status`, `aprvl_stage`, `remark`, `message`, `ip_address`, `device_id`, `created_by`, `created_on`, `status`) VALUES ('$emp_id', '$id', '$refid', '$cdate', 'in', '0', '0', 'Verified', '$manual_msg', '$ip_address', '$macaddress', '$emp_id', '$entry_time', '1')");
            $hstry_sql = mysqli_query($con, $hstry_query);
            $created_on = date('Y-m-d H:i:s');
            $url = 'hr/attendance/hr_attendance_aprvl.php';
            $menuid = getMenuById($con, $url);
            $stage = $status = 0;
            $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $emp_id);
            $prj_id=$subprj_id=$requestamt='';

            $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

            if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {

               $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
               $emplid = [];
               foreach($splrsql as $value) {
                   $emplid[] = $value['auth_emp_id'];
               }
   
               if (in_array(1, $emplid)) {
                  array_push($emplid, 42);
                  $reciever = implode(",", $emplid);
               } else {
                  $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
               }
               
            } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                  $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
            } else {
                  $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                  $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                  $dtlsparentid = $getapprovaldtls->id;
                  $employeeid = [];
                  if($getapprovaldtls->emp_type == 'IN'){

                  $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

                  $emplid = array();

                  while ($row = mysqli_fetch_object($approval_empdtls)) {
                     $emplid[] = $row->emp_id;
                  }

                  $employeeid[] = implode(",", $emplid);

                  }else{
                  $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);    
                  }
                  if($getapprovaldtls->emp_type == 'RA' ){

                     if (in_array(1, $employeeid)) {
                        array_push($employeeid, 42);
                        $reciever = implode(",", $employeeid);
                     }

                  }else{
                     $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);    
                  }
            }
            $req_date = date('d-m-Y', strtotime($cdate));
            $notificationmsg = "Manual Attendance (IN) for ".$req_date." is Verified by: ".$created_by." and pending for Approval on your side.";
            saveNotice($con, $emp_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $emp_id, $created_on);
            echo "<script>window.location.href = 'my_hr_attendance_aprvl.php'</script>";
         } else {
            echo "<script language='javascript'>alert('Database error: " . addslashes(mysqli_error($con)) . "');</script>";
         }
      } else {
         if($itime > $manual_time){
            echo "<script language='javascript'>alert('Please give appropriate OUT time or check your IN time.');</script>";
         } else {
            $query = "UPDATE `hr_attendance_manual_mstr` SET `m_out_time` = '$outtime', `mout_entry_time` = '$manual_time', `out_app_status` = '0', `out_stage` = '0', `out_approve_by` = '0' WHERE `id`='$id'";
            $sql = mysqli_query($con, $query);
            if($sql){
               $refid = $emp_id.'-'.$cdate.'-out';
               $hstry_query = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`, `typ`, `aprvl_status`, `aprvl_stage`, `remark`, `message`, `ip_address`, `device_id`, `created_by`, `created_on`, `status`) VALUES ('$emp_id', '$id', '$refid', '$cdate', 'out', '0', '0', 'Verified', '$manual_msg', '$ip_address', '$macaddress', '$emp_id', '$entry_time', '1')");
               $hstry_sql = mysqli_query($con, $hstry_query);
               $created_on = date('Y-m-d H:i:s');
               $url = 'hr/attendance/hr_attendance_aprvl.php';
               $menuid = getMenuById($con, $url);
               $stage_no = $status = 0;
               $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
               $fetch = mysqli_fetch_object($qry);
               $created_by = $fetch->fullname;
               $deptid = getdeptid($con, $emp_id);
               $prj_id=$subprj_id=$requestamt='';

               $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
               $getapproval = mysqli_fetch_object($approval_sqry);
               $parent_id = $getapproval->id;
               $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
               $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
               
               if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {

                  $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
                  $emplid = [];
                  foreach($splrsql as $value) {
                      $emplid[] = $value['auth_emp_id'];
                  }
      
                  if (in_array(1, $emplid)) {
                     array_push($emplid, 42);
                     $reciever = implode(",", $emplid);
                  } else {
                     $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
                  }
                  
               } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                     $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
               } else {
                     $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                     $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                     $dtlsparentid = $getapprovaldtls->id;
                     $employeeid = [];
                     if($getapprovaldtls->emp_type == 'IN'){
   
                     $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
   
                     $emplid = array();
   
                     while ($row = mysqli_fetch_object($approval_empdtls)) {
                        $emplid[] = $row->emp_id;
                     }
   
                     $employeeid[] = implode(",", $emplid);
   
                     }else{
                     $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);    
                     }
                     if($getapprovaldtls->emp_type == 'RA' ){
   
                        if (in_array(1, $employeeid)) {
                           array_push($employeeid, 42);
                           $reciever = implode(",", $employeeid);
                        }
   
                     }else{
                        $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);    
                     }
               }
               $req_date = date('d-m-Y', strtotime($cdate));
               $notificationmsg = "Manual Attendance (OUT) for ".$req_date." is Verified by: ".$created_by." and pending for Approval on your side.";
               saveNotice($con, $emp_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $emp_id, $created_on);
               echo "<script>window.location.href = 'my_hr_attendance_aprvl.php'</script>";
            } else {
               echo "<script language='javascript'>alert('Database error: " . addslashes(mysqli_error($con)) . "');</script>";
            }
         }
      }
   }

?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> MANUAL ATTENDANCE DETAILS
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1);"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="fw-bolder">Attendance Details</h5><hr>
            <fieldset>
               <div class="form-row p-2">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Employee Name : </b> <?= $fetch->fullname ?></p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Department : </b> <?= $fetch->dept_name ?></p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Organization : </b> <?= $fetch->organisation ?></p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Reporting Authority : </b>
                        <?php
                           $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                           $raftchrs = mysqli_fetch_object($raftch);
                           echo $raftchrs->fullname;
                        ?>
                     </p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Applied Date : </b> <?= date('d-m-Y',strtotime($fetch->pdate)) ?></p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Type : </b> <?= $type ?></p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>IN/OUT Time : </b>
                        <?php
                           if($type == 'IN') {
                              $time = strtotime($fetch->m_in_time);
                              echo ($fetch->m_in_time == '00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           } else if($type == 'OUT') {
                              $time = strtotime($fetch->m_out_time);
                              echo ($fetch->m_out_time == '00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           }
                        ?>
                     </p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>Created Date & Time : </b>
                        <?php
                           if($type == 'IN') echo date('d-m-Y h:i:s A', strtotime($fetch->min_entry_time));
                           else if($type == 'OUT')echo date('d-m-Y h:i:s A', strtotime($fetch->mout_entry_time));
                        ?>
                     </p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>IN/OUT Bio Time : </b>
                        <?php
                           if($type == 'IN') {
                              $time = strtotime($fetch->p_in_time);
                              echo ($fetch->p_in_time == '00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           } else if($type == 'OUT') {
                              $time = strtotime($fetch->p_out_time);
                              echo ($fetch->p_out_time == '00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           }
                        ?>
                     </p>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <p><b>IN/OUT OD Time : </b>
                        <?php
                           if($type == 'IN') {
                              $time = strtotime($fetch->od_in_time);
                              echo ($fetch->od_in_time == '0000-00-00 00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           } else if($type == 'OUT') {
                              $time = strtotime($fetch->od_out_time);
                              echo ($fetch->od_out_time == '0000-00-00 00:00:00') ? '00:00:00' : date('h:i:s A', $time);
                           }
                        ?>
                     </p>
                  </div>
                  <?php
                     if(isset($_GET['action'])){
                        // for check
                           if($fetch->m_in_time != '00:00:00'){
                           $intime = $fetch->m_in_time;
                           }
                           else{ $intime=''; }
                  ?>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                           <div class="panel-body p-1">
                              <form name="form" method="post">
                                 <input type="hidden" name="itime" id="inntime" value="<?= $intime ?>">
                                 <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                       <?php if($type == 'IN') { ?>
                                          <label for="man_itime">IN Time : </label>
                                          <div class="input-group date" id="">
                                             <input type="text" name="manual_time" id="man_itime" class="form-control outtime id_6" placeholder="Give Your IN Time." autocomplete="off" required>
                                              <span class="input-group-addon">
                                                 <span class="glyphicon glyphicon-calendar"></span>
                                              </span>
                                          </div>
                                       <?php } else { ?>
                                          <label for="man_otime">OUT Time : </label>
                                          <div class="input-group date" id="">
                                             <input type="text" name="manual_time" id="man_otime" class="form-control outtime id_6" placeholder="Give Your OUT Time." autocomplete="off" required>
                                              <span class="input-group-addon">
                                                 <span class="glyphicon glyphicon-calendar"></span>
                                              </span>
                                          </div>
                                       <?php } ?>
                                    </div>
                                 </div>
                                 <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                       <label for="msg">Message : </label>
                                       <textarea name="manual_msg" id="msg" class="form-control manual_msg" rows="1" placeholder="Drop any message." required></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 mt-2">
                                    <input type="submit" value="UPDATE" name="manual_update" class="btn btn-success mr-2 float-right">
                                 </div>
                              </form>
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

                 $created_by = $fetch->mstr_emp_id;
                 $url = "hr/attendance/hr_attendance_aprvl.php";
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 if($type == 'IN'){
                     $status = $fetch->in_app_status;
                     $stage = $fetch->in_stage;
                 } else {
                     $status = $fetch->out_app_status;
                     $stage = $fetch->out_stage;
                 }

                 $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                  $getapproval = mysqli_fetch_object($approval_sqry);
                  $parent_id = $getapproval->id;
         
                  $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
                  $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                  $empdtls = [];

                  if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                     $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
                     $emplid = [];
                     foreach($splrsql as $value) {
                         $emplid[] = $value['auth_emp_id'];
                     }
         
                     if (in_array(1, $emplid)) {
                         array_push($emplid, 42);
                     }
         
                     $employeeid = implode(",", $emplid);
                     $empdtls = explode(',', $employeeid);
     
                 } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type !== 'RA') {

                     $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);

                     $empdtls = explode(',',$action_button_show);
                 } else {

                     $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                     $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                     $dtlsparentid = $getapprovaldtls->id;
                     $employeeid = [];
                     if($getapprovaldtls->emp_type == 'IN'){
     
                     $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
     
                     $emplid = array();
     
                     while ($row = mysqli_fetch_object($approval_empdtls)) {
                        $emplid[] = $row->emp_id;
                     }
     
                      $employeeid[] = implode(",", $emplid);
     
                     }else{
                      $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);    
                     }
                     if($getapprovaldtls->emp_type == 'RA' ){
     
                         if (in_array(1, $employeeid)) {
                             array_push($employeeid, 42);
                         }
     
                         $employees = implode(",", $employeeid);
                         $empdtls = explode(',', $employees);
                     } else {
                        // $employeeid=getapprover($con,$menuid,$stage,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id); 
                        // $approver_array[] = $employeeid;
                        // $empdtls = explode(',', $approver_array[0]);  

                        $employees = implode(",", $employeeid);
                        $empdtls = explode(',', $employees);
                     }
                 }

                 if(($status != '1' && in_array($sessionid, $empdtls)) && (!isset($_GET['action'])) && (isset($_GET['tab']))){
               ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                              <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <?php if( $status != '4' && $status != '1' && in_array($sessionid, $empdtls)){ ?>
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
                                    <input type="button" onclick="approveactionfunction('approved','<?= $type ?>','<?= $id ?>','<?= $fetch->mstr_emp_id ?>','<?= $fetch->pdate ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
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
                                    <input type="button" onclick="actionfunction('recheck','<?= $type ?>','<?= $id ?>','<?= $fetch->mstr_emp_id ?>','<?= $fetch->pdate ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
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
                                    <input type="button" onclick="actionfunction('reject','<?= $type ?>','<?= $id ?>','<?= $fetch->mstr_emp_id ?>','<?= $fetch->pdate ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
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
                                    <input type="button" onclick="actionfunction('hold','<?= $type ?>','<?= $id ?>','<?= $fetch->mstr_emp_id ?>','<?= $fetch->pdate ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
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
                        <h5 class="fw-bolder m-0">Approver Action Message :</h5>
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
                                                   <th>Type</th>
                                                   <th>Message</th>
                                                   <th>IP Address</th>
                                                   <th>Device Id</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php 
                                                   $att_type = ($_GET['type'] == 'IN') ? 'in' : 'out' ;
                                                   $query_action = mysqli_query($con , "SELECT * FROM `hr_att_aprvl_history` WHERE `mstr_id` = '$fetch->mstr_emp_id' AND `pdate`= '$fetch->pdate' AND `typ`= '$att_type' ORDER BY `id` DESC");
                                                     $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                                ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder">
                                                         <?php
                                                               if($fatch->remark == NULL){
                                                                  if($fatch->aprvl_status == 4){ echo "Hold";
                                                                  }else if($fatch->aprvl_status == 0){ echo "Initial";
                                                                  }else if($fatch->aprvl_status == 6){ echo "Reject";
                                                                  }else if($fatch->aprvl_status == 3){ echo "Recheck Request";
                                                                  }else if($fatch->aprvl_status == 2){echo "Approve";
                                                                  }else if($fatch->aprvl_status == 1){echo "Final Approval";
                                                                  }else { echo $fatch->message; }
                                                               } else {
                                                                  echo $fatch->remark;
                                                               }
                                                         ?>
                                                      </td>
                                                      <td><?php  $empdetailsm = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fatch->created_by'");
                                                         $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                      <td><?php echo $typee = ($att_type == 'in') ? '<span class="text-success fw-bolder">IN</span>' : '<span class="text-primary fw-bolder">OUT</span>' ; ?></td>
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
    function actionfunction(action, type, id, emp_id, pdate, stageno, status, menuid, sessid, device_id) {
       var confirmMessage = '';
       if (action == 'reject') {
           confirmMessage = 'Are you sure you want to reject?';
       } else if (action == 'recheck') {
           confirmMessage = 'Are you sure you want to recheck?';
       } else if (action == 'hold') {
           confirmMessage = 'Are you sure you want to hold?';
       }

       if (confirm(confirmMessage) == true) {
           var reqaprvlmsg = '';
           if (action == 'reject') {
               reqaprvlmsg = $("#reqrejlmsg").val();
               if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqrejlmsg').css("border", "1px solid #ec1313");
                   $('#reqrejlmsg').focus();
                   return false;
               }
           } else if (action == 'recheck') {
               reqaprvlmsg = $("#reqcheckmsg").val();
               if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqcheckmsg').css("border", "1px solid #ec1313");
                   $('#reqcheckmsg').focus();
                   return false;
               }
           } else if (action == 'hold') {
               reqaprvlmsg = $("#reqholdlmsg").val();
               if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqholdlmsg').css("border", "1px solid #ec1313");
                   $('#reqholdlmsg').focus();
                   return false;
               }
           }

           $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/hr/attendance/hrajaxapproval.php",
               data: {
                   'reqaprvlmsg': reqaprvlmsg,
                   'id': id,
                   'type': type,
                   'emp_id': emp_id,
                   'pdate': pdate,
                   'action': action,
                   'status': status,
                   'stageno': stageno,
                   'menuid': menuid,
                   'device_id': device_id
               },
               type: 'POST',
               success: function(data) {
                   window.location.href = "<?php echo SITE_URL; ?>/basic/hr/attendance/hr_attendance_aprvl.php";
               },
               error: function(xhr) {
                   alert("error");
               }
           });
       } 
    }


    function approveactionfunction(action, type, id, emp_id, pdate, stageno, status, menuid, sessid, device_id) {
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
                      url: "<?php echo SITE_URL; ?>/basic/hr/attendance/hrajaxapproval.php",
                      data: {
                          'reqaprvlmsg': reqaprvlmsg,
                          'id': id,
                          'type': type,
                          'emp_id': emp_id,
                          'pdate': pdate,
                          'action': action,
                          'status': status,
                          'stageno': stageno,
                          'menuid': menuid,
                          'device_id': device_id
                      },
                      type: 'POST',
                      success: function(response) {
                        // return false;
                        // console.log(response);
                        var data = response.split('*');
                        var att_id = data[0].trim();
                        var att_type = data[1].trim();
                           if(att_id == '0'){
                              window.location.href = "<?php echo SITE_URL; ?>/basic/hr/attendance/hr_attendance_aprvl.php";
                           } else {
                              window.location.href = "<?php echo SITE_URL; ?>/basic/hr/attendance/view_att_aprvl.php?id="+att_id+"&type="+att_type+"&tab=pending";
                           }
                      },
                      error: function ( xhr ) {
                        alert("error");
                      }
                  });
              }
          }
      }
    }


</script>