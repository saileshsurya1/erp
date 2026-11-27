<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   require_once '../../new_header.php';
?>
<?php
  $ip_address = $_SERVER['REMOTE_ADDR'];
  $formatted_num = '';
    $last_id_qry = mysqli_query($con, "SELECT `meet_id` FROM `master_meeting` order by `id` DESC limit 1;");
    $count = mysqli_num_rows($last_id_qry);
   if ($count >= 1) {
     $get_last_id = mysqli_fetch_object($last_id_qry);
     $req_auto_id = substr($get_last_id->meet_id, 2) + 1;
     $formatted_num = str_pad($req_auto_id, 2, '0', STR_PAD_LEFT);
   } else {
     $req_auto_id = 1;
     $formatted_num = str_pad($req_auto_id, 2, '0', STR_PAD_LEFT);
   }
    $uid = 'SI'.$formatted_num;
  if(isset($_POST['meet_store'])) {
    // echo '<pre>';print_r($_POST);exit;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $members = $_POST['members'];
    $sno_values = $_POST['sno'];
    $meet_type = $_POST['meet_type'];
    $dept_id = $_POST['dept_id'];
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
      $query = "INSERT INTO `master_meeting` (`meet_id`,`meet_type`,`meet_date`,`created_by`,`dept_name`,`approval_status`,`approval_stage`,`approved_by`,`created_on`,`status`) VALUES ('$uid','$meet_type','$meet_date','$sessionid','$dept_id','0','0','0','$created_on','1')";
      $sql = mysqli_query($con, $query);
    if($sql){
        $last_ins_id = mysqli_insert_id($con);
        foreach ($sno_values as $sno) {
            $sl_query = "INSERT INTO `master_meeting_sl_no` (`meet_uid`,`meet_sl_no`,`created_on`,`status`) VALUES ('$uid','$sno','$created_on','1')";
            $sl_sql = mysqli_query($con, $sl_query);
        }
        foreach ($members as $member) {
            $member_query = "INSERT INTO `master_meeting_member` (`meeting_main_id`,`members`,`created_on`,`status`) VALUES ('$uid','$member','$created_on','1')";
            $member_sql = mysqli_query($con, $member_query);
        }
        $hstry_query = "INSERT INTO `master_meeting_history` (`meet_main_id`,`action_by`,`message`,`stage_remark`,`approve_status`,`approve_stage`,`ip_address`,`device_id`,`created_on`,`status`) VALUES ('$uid','$sessionid','$comment','Raised','0','0','$ip_address','$macaddress','$created_on','1')";
        $hstry_sql = mysqli_query($con, $hstry_query);

       $created_on = date('Y-m-d H:i:s');
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $url = 'master/meeting/meeting_approval.php';
       $menuid = getMenuById($con, $url);
       $stage_no = 0;
       $status = 0;
       $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'");
       $fetch = mysqli_fetch_object($qry);
       $created_by = $fetch->fullname;
       $deptid = getdeptid($con, $sessionid);
       $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$sessionid);
       $notificationmsg = "New Meeting(".$uid.") is Created  by :  " . $created_by . " and pending for Approval in your side. ";
       //notification msg
       saveNotice($con, $last_ins_id,"Meeting", '', "master/meeting/meeting_approval.php", '', $notificationmsg, $reciever, $sessionid, $created_on);
       echo "<script>window.location.href = 'my_meeting_list.php'</script>";

    } else {
      echo "<script language='javascript'>alert('Database error: " . addslashes(mysqli_error($con)) . "');</script>";
   }

  }
?>

<title>Meeting Form : Suryam Group</title>
<script>
   // Form Validation
   $(document).ready(function() {
     $("#meetsubmit").click(function() {
       var members = $("#members").val();
       var meet_type = $("#meet_type").val();
       var meet_no = $("#meet_no").val();
       var m_date = $("#m_date").val();
       var comment = $("#comment").val();

       if ($.trim(members) == '') {
         $('#members').css("border", "2px solid #ec1313");
         alert("Choose Participate Members");
         $('#members').focus();
         return false;
       }else if ($.trim(meet_type) == '') {
         $('#members,#meet_type').css("border", "1px solid #D3D3D3");
         $('#meet_type').css("border", "2px solid #ec1313");
         alert("Enter meeting type for the Requirement");
         $('#meet_type').focus();
         return false;
       }else if ($.trim(meet_no) == '') {
         $('#members,#meet_type,#meet_no').css("border", "1px solid #D3D3D3");
         $('#meet_no').css("border", "2px solid #ec1313");
         alert("Enter meeting number for the Requirement");
         $('#meet_no').focus();
         return false;
       }else if ($.trim(m_date) == '') {
         $('#members,#meet_type,#meet_no,#m_date').css("border", "1px solid #D3D3D3");
         $('#m_date').css("border", "2px solid #ec1313");
         alert("Enter meeting date for the Requirement");
         $('#m_date').focus();
         return false;
       }else if ($.trim(comment) == '') {
         $('#members,#meet_type,#meet_no,#m_date,#comment').css("border", "1px solid #D3D3D3");
         $('#comment').css("border", "2px solid #ec1313");
         alert("Enter comment for the Requirement");
         $('#comment').focus();
         return false;
       }else {
         return true;
       }
     });
   });
</script>
<style>
  .modal-body {
    overflow-y: auto;
    overflow-x: hidden;
    max-height: 150px;
    overscroll-behavior: contain;
    text-align: center;
  }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">
              MEETING FORM
              <span class="float-right list_icon mt-1">
                <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
            </h4>
        </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="form-row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                           <p><b>Created By :</b> <?= $_SESSION['ERP_SESS_FULLNAME'] ?></p>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 text-right">

                          <?php
                              $name_id = $_SESSION['ERP_SESS_ID'];
                              $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$name_id'");
                              $res = mysqli_fetch_object($qry);
                              $m_ref = $res->mstr_ref_id;
                              if($m_ref == 0){
                              $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.id=y.emp_name AND y.department_id= z.id AND x.id='$name_id'");
                              } else {
                              $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.ref_id='$m_ref'");
                              }
                              $dept_data =mysqli_fetch_object($ftchmstrdata);
                              $dept_id = $dept_data->id;
                              $dept_name = $dept_data->dept_name;
                           ?>
                           <p><b>Department :</b> <?= $dept_name ?></p>
                        </div>
                        <div class="col-lg-4 col-md-0 col-sm-0 col-xs-12">
                          <input type="hidden" name="uid" id="uid" class="form-control" value="<?= $uid ?>">
                          <input type="hidden" name="dept_id" class="form-control" value="<?= $dept_id ?>">
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="members">Participated Members</label>
                              <select class="form-control select2" id="members" multiple="multiple" name="members[]">
                                    <option value=""> -- Select Employees -- </option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                    <?php } ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="meet_type">Meeting Type</label>
                              <select class="form-control select2" id="meet_type" name="meet_type">
                                <option value=""> -- Select Meeting Type -- </option>
                                <?php
                                $meet_types = mysqli_query($con, "SELECT `id`,`meet_type` FROM `master_meeting_type` WHERE `status`='1'");
                                while($meet_result = mysqli_fetch_object($meet_types)) {
                                ?>
                                <option value="<?php echo $meet_result->id; ?>"><?php echo $meet_result->meet_type; ?></option>
                                <?php } ?>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="meet_no">Meet SL No Upto</label>
                              <input type="number" name="meet_no" id="meet_no" value="" class="form-control" placeholder="Meet SL No" autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                           <div class="form-group">
                              <label for="m_date">Meet Date</label>
                              <div class="input-group date">
                                <input type="text" name="meet_date" id="m_date" class="form-control meettimepkr" placeholder="Meet Date">
                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-12">
                           <div class="form-group">
                              <label for="meet_data">Serial No Details</label>
                              <div class="input-group">
                                <a href="#" id="meet_data" onclick="getMeetNo()" data-toggle="modal" data-target="#meetslModal">
                                  Click Here To See
                                </a>
                                <div class="modal fade" id="meetslModal" tabindex="-1" role="dialog" aria-labelledby="meetslModalLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title text-center fw-bolder" id="meetslModalLabel">New Meet Sl No Details
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button></h5>
                                      </div>
                                      <div class="modal-body">
                                        <div id="snoContainer" class="p-2"></div>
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
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="comment">Comments :</label>
                              <textarea name="comment" id="comment" class="form-control" autocomplete="off"></textarea>
                           </div>
                        </div>

                         <div class="col-lg-2 col-md-2">
                            <input type="submit" name="meet_store" id="meetsubmit" value="submit" class="btn btn-success mt-3" onclick="getMeetNo()">
                         </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
  var now = new Date();
  $('.meettimepkr').datetimepicker({
	    allowInputToggle: true,
	    showClose: true,
	    showClear: true,
	    showTodayButton: true,
	    format: "DD/MM/YYYY",
	    //format: "DD/MM/YYYY hh:mm:ss A",
	    icons: {
		  time:'fa-sharp fa-solid fa-alarm-clock',
		  date:'fa-duotone fa-trash-can',
		  up:'fa fa-chevron-up',
		  down:'fa fa-chevron-down',
		  previous:'fa fa-chevron-left',
		  next:'fa fa-chevron-right',
		  today:'fa fa-chevron-up',
		  clear:'fa fa-trash',
		  close:'fa fa-close'
		},
    minDate: now,
	});

  function convertDateFormat(inputDate) {
    var dateArray = inputDate.split('/');
    var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
    if (isNaN(formattedDate.getTime())) {
      return null;
    }
    var year = formattedDate.getFullYear();
    var month = String(formattedDate.getMonth() + 1).padStart(2, '0');
    var day = String(formattedDate.getDate()).padStart(2, '0');
    var result = day + '' + month + '' + year;
    return result;
  }

  $('#meet_no').on('input', function() {
    const value = $(this).prop('value')
    $(this).prop('value', value.padStart(2, '0'))
  });

  function getMeetNo() {
    var unqid = $("#uid").val();
    var meet_type = $("#meet_type").val();
    var m_date = convertDateFormat($("#m_date").val());
    var meet_no = $("#meet_no").val();
    var sno = [];
    for (var i = 1; i <= meet_no; i++) {
      sno.push(unqid + '/' + "XXXX" + m_date.substr(-4) + '/' + i);
    }
    var container = $("#snoContainer");
    container.empty();
    sno.forEach(function(value, index) {
        var input = $("<input>").attr("type", "text").attr("name", "sno[]").attr('readonly', true).val(value)
        .css({"color":"#073c74","font-weight":"bolder","font-family":"verdana","text-align":"center","border":"none"});
        container.append(input);
    });
  }

</script>