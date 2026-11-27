<?php require_once('../../auth.php'); 
 require_once('../../config.php'); 
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
//error_reporting(0);
include_once "../../erp_reports/all_activity/function.php";
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  $tktqry = mysqli_query($con, "SELECT ticket_number FROM `main_complaints` ORDER BY `id` DESC");
  $trows = mysqli_num_rows($tktqry);
  $pad_length = 5;
  $pad_char = 0;

  if ($trows > 0) {
    $rows = mysqli_fetch_object($tktqry);
    
    $tktnum = $rows->ticket_number;
    $number = explode('_',$tktnum);
    $tktno = $number[1]+1;

 
  $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  // echo $str;exit();
  }
  else {
    $tktno = 1;
    $str = str_pad($tktno, $pad_length, $pad_char, STR_PAD_LEFT);
  }
  $session_id = $_SESSION['ERP_SESS_ID'];
  $ip_address = $_SERVER['REMOTE_ADDR'];
  if (isset($_POST['usrsbmt'])) {

    // --- Collect & sanitize inputs ---
    $complaintby_id = $_SESSION['ERP_SESS_ID'];
    $complaint_by   = $_SESSION['ERP_SESS_FULLNAME'];
    $costcent       = mysqli_real_escape_string($con, $_POST['costcent']);
    $sub_proj       = mysqli_real_escape_string($con, $_POST['sub_proj']);
    $ticket_number  = "SIMAIN_" . $str;
    $sid            = mysqli_real_escape_string($con, $_POST['sid']);
    $did            = mysqli_real_escape_string($con, $_POST['did']);
    $bid            = mysqli_real_escape_string($con, $_POST['bid']);
    $gpid           = mysqli_real_escape_string($con, $_POST['gpid']);
    $vid            = mysqli_real_escape_string($con, $_POST['vid']);
    $hid            = mysqli_real_escape_string($con, $_POST['hid']);
    $cuscontact     = mysqli_real_escape_string($con, $_POST['cuscontact']);
    $usdhbtt        = mysqli_real_escape_string($con, $_POST['usdhbtt']);
    $complaint      = mysqli_real_escape_string($con, $_POST['complaint']);
    $cid            = mysqli_real_escape_string($con, $_POST['cid']);
    $clsdur         = mysqli_real_escape_string($con, $_POST['clsdur']);
    $closingdt      = mysqli_real_escape_string($con, $_POST['closedt']);
    $ip_address     = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR']);

    // --- Validate clsdur ---
    if (!preg_match('/^[1-9][0-9]*$/', $clsdur)) {
      echo "<script>alert('Invalid closing duration provided.'); history.go($history);</script>";
      exit;
    }

    // --- Validate closing date ---
    $parsedDate = strtotime($closingdt);
    if (!$parsedDate) {
      echo "<script>alert('Invalid complaint register date.'); history.go($history);</script>";
      exit;
    }

    // --- Calculate closing date ---
    $closedt = date("Y-m-d", strtotime($closingdt . ' + ' . $clsdur . ' days'));

    // --- Handle file upload ---
    $bdocs = '';
    if (!empty($_FILES['bfrwrkpic']['name'])) {
      $bflnm        = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_FILENAME);
      $bextn        = pathinfo($_FILES['bfrwrkpic']['name'], PATHINFO_EXTENSION);
      $allowed_extn = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

      if (!in_array(strtolower($bextn), $allowed_extn)) {
        echo "<script>alert('Invalid file type. Only JPG, JPEG, PNG, GIF, WEBP allowed.'); history.go($history);</script>";
        exit;
      }

      $bdocs   = $_FILES['bfrwrkpic']['name'];
      $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"], '../images/beforewrk/' . $bdocs);

      if (!$movebfl) {
        echo "<script>alert('File upload failed. Please try again.'); history.go($history);</script>";
        exit;
      }
    }

    // --- Date / week ---
    $created_on = date('Y-m-d H:i:s');
    $dt         = new DateTime($created_on);
    $weekdate   = $dt->format('Y-m-d');
    $date       = new DateTime($weekdate);
    $week       = $date->format("W");

    // --- Insert main complaint ---
    $insquery = "INSERT INTO `main_complaints` 
                   (`complaintby_id`, `complaint_by`, `costcent`, `sub_proj`, `ticket_number`,
                    `sid`, `did`, `bid`, `gpid`, `vid`, `hid`, `cuscontact`, `complaint`,
                    `cid`, `clsdur`, `closedt`, `complaint_status`, `created_on`, `status`,
                    `week`, `bfrwrkpic`, `usdhbtt`)
                 VALUES
                   ('$complaintby_id','$complaint_by','$costcent','$sub_proj','$ticket_number',
                    '$sid','$did','$bid','$gpid','$vid','$hid','$cuscontact','$complaint',
                    '$cid','$clsdur','$closedt','1','$created_on','1',
                    '$week','$bdocs','$usdhbtt')";

    $sql = mysqli_query($con, $insquery);
    if (!$sql) {
      error_log("main_complaints insert failed: " . mysqli_error($con));
      echo "<script>alert('Complaint registration failed. Please try again.'); history.go($history);</script>";
      exit;
    }

    $last_idmain  = mysqli_insert_id($con);
    $request_type = "CMC Complaint";
    $request_No   = "CMCCOMP" . $last_idmain;

    // --- Log activity ---
    $module      = "Maintenance";
    $sub_module  = "ADD Complaints";
    $sts_dtls    = "Raised";
    $module_dtls = "maintenance/manage_complaints/vwcomplaint.php?id=" . $last_idmain . "&sub_proj=" . $sub_proj . "&page_id=1";
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);

    // --- FIX: Validate assigned users array ---
    if (!isset($_POST['cmplnt_assignedto']) || !is_array($_POST['cmplnt_assignedto'])) {
      echo "<script>alert('Please assign the complaint to at least one user.'); history.go($history);</script>";
      exit;
    }

    // --- FIX: Filter out empty values immediately ---
    $raw_assigned = array_filter($_POST['cmplnt_assignedto'], function($v) {
      return !empty(trim($v));
    });

    if (empty($raw_assigned)) {
      echo "<script>alert('Please assign the complaint to at least one user.'); history.go($history);</script>";
      exit;
    }

    // --- FIX: Remove duplicate assigned IDs ---
    $raw_assigned = array_unique(array_values($raw_assigned));

    $assigned_ids = [];

    foreach ($raw_assigned as $assignee) {
      $cmplnt_assignedto = mysqli_real_escape_string($con, $assignee);

      // Insert into main_complaints_assigned_to
      $inquery = "INSERT INTO `main_complaints_assigned_to`
                      (`cmplnt_assignedto`, `ticket_number`, `created_on`, `status`)
                  VALUES
                      ('$cmplnt_assignedto', '$ticket_number', '$created_on', '1')";
      $newsql = mysqli_query($con, $inquery);

      if (!$newsql) {
        error_log("main_complaints_assigned_to insert failed: " . mysqli_error($con));
        continue;
      }

      // Insert into mstr_au_hi_pfr
      $du_dt = "INSERT INTO `mstr_au_hi_pfr`
                    (`request_type`, `request_No`, `request_noId`, `responsible_person`,
                     `req_Created_dt`, `req_Due_dt`, `Reply_days`, `created_by`, `status`)
                VALUES
                    ('$request_type','$ticket_number','$last_idmain','$cmplnt_assignedto',
                     '$created_on','$closedt','$clsdur','$complaintby_id','0')";
      $sql_dudt = mysqli_query($con, $du_dt);

      if (!$sql_dudt) {
        error_log("mstr_au_hi_pfr insert failed: " . mysqli_error($con));
      }

      $referance_id = mysqli_insert_id($con);

      // Insert into mstr_au_hi_pfr_hist
      $du_dt_hist = "INSERT INTO `mstr_au_hi_pfr_hist`
                         (`referance_id`, `createdBy`, `createdOn`, `req_Due_dt`, `Reply_days`, `descp`, `ip_address`)
                     VALUES
                         ('$referance_id','$complaintby_id','$created_on','$closedt','$clsdur','Request Created','$ip_address')";
      $sql_dudt_hist = mysqli_query($con, $du_dt_hist);

      if (!$sql_dudt_hist) {
        error_log("mstr_au_hi_pfr_hist insert failed: " . mysqli_error($con));
      }

      $assigned_ids[] = intval($cmplnt_assignedto);
    }

    // Final safety check
    if (empty($assigned_ids)) {
      echo "<script>alert('No valid users assigned. Please try again.'); history.go($history);</script>";
      exit;
    }

    // --- Fetch dept heads ---
    $dept_heads       = [];
    $assigned_ids_str = implode(',', $assigned_ids);

    $ftchmstrdata = mysqli_query($con, "
      SELECT DISTINCT y.id AS empID, x.dept_head
      FROM hr_employee_service_register x
      JOIN mstr_emp y
           ON (x.ref_id = 0 AND x.emp_name = y.id)
           OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)
      WHERE y.id IN ($assigned_ids_str)
        AND y.status = '1'
    ");

    if ($ftchmstrdata) {
      while ($fetchsql = mysqli_fetch_object($ftchmstrdata)) {
        if (!empty($fetchsql->dept_head)) {
          $dept_heads[] = $fetchsql->dept_head;
        }
      }
    }

    $apprv_id = implode(',', array_merge($assigned_ids, $dept_heads));

    // --- Fetch project name ---
    $eq       = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id` = '$costcent'");
    $efq      = mysqli_fetch_object($eq);
    $prj_name = $efq ? $efq->pname : 'Unknown Project';

    // --- Send notification ---
    $msg        = "New Complaint of $ticket_number is Added by {$_SESSION['ERP_SESS_FULLNAME']} for $prj_name";
    $page_url   = "maintenance/manage_complaints/complaints_to_me.php";
    $created_id = $complaintby_id;
    $amount     = "";

    sendWfnotification($con, $msg, $last_idmain, "Complaint Register Message", $ticket_number, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>
            alert('New Complaint Added Successfully');
            window.location.href = 'givencomplaints.php';
          </script>";
    exit;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADD Complaints Form: Suryam Group</title>
</head>
<body>
  <!-- Navigation -->

  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h4 class="alert-success p-3 fw-bolder text-center">
            Complaints Request Form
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

              <form name="complaintForm" id="complaintForm" method="post" enctype="multipart/form-data">
                <input type="hidden" name="week" id="week">
                <!-- ── PROJECT ─────────────────────────────────────── -->
                <fieldset style="margin-left:10px;">
                  <legend><h5><b style="color:#752c2c;">Complaint Under Project:</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="project">Project</label>
                        <select name="costcent" id="project" class="form-control select2"
                                onchange="loadSubProject(this.value);">
                          <option value="">Project Name</option>
                          <?php
                            $qry  = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                            $fqry = mysqli_query($con, $qry);
                            while ($getqry = mysqli_fetch_object($fqry)) {
                              echo '<option value="' . $getqry->id . '">' . $getqry->pname . '</option>';
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="sub_proj">Sub Project</label>
                        <select name="sub_proj" id="sub_proj" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </fieldset>

                <!-- ── SITE DETAILS ────────────────────────────────── -->
                <fieldset style="margin-left:10px;">
                  <legend><h5><b style="color:#752c2c;">Site Details Related To Complaint:</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>State</label>
                        <select name="sid" id="sid" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>District</label>
                        <select name="did" id="did" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Block</label>
                        <select name="bid" id="bid" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Gram Panchayat</label>
                        <select name="gpid" id="gid" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Village</label>
                        <select name="vid" id="vid" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Habitat</label>
                        <select name="hid" id="hid" class="form-control select2">
                          <option value="">--No Data--</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Total Habitat</label>
                        <input type="number" class="form-control" name="ttlhbtt" id="ttlhbtt" readonly>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Assigned For Complain</label>
                        <input type="number" class="form-control" name="usdhbtt" id="usdhbtt"
                               placeholder="Number Of Units" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </fieldset>

                <!-- ── COMPLAINT DETAILS ───────────────────────────── -->
                <fieldset style="margin-left:10px;">
                  <legend><h5><b style="color:#752c2c;">Complaint Details:</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label>Customer's Contact Number</label>
                        <input type="number" class="form-control" name="cuscontact" id="cuscontact"
                               placeholder="Contact Number" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Complaint</label>
                        <textarea class="form-control" name="complaint" id="complaint"
                                  rows="4" placeholder="Briefly mention the complaint details"
                                  style="resize:none;"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label>Complaint Type</label>
                        <select name="cid" id="cid" class="form-control select2">
                          <option value="">Select Complaint</option>
                          <?php
                            $qry  = "SELECT id, cname FROM `main_complain_mstr` WHERE `status`='1' ORDER BY `id`";
                            $fqry = mysqli_query($con, $qry);
                            while ($getqry = mysqli_fetch_object($fqry)) {
                              echo '<option value="' . $getqry->id . '">' . $getqry->cname . '</option>';
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label>Closing Duration</label>
                        <div class="input-group">
                          <input type="number" class="form-control" name="clsdur" id="clsdur"
                                 placeholder="Complaint Closing Duration" autocomplete="off">
                          <span class="input-group-addon" style="font-weight:bolder;">Days</span>
                        </div>
                      </div>
                    </div>
                    <!-- Hidden: today's date as complaint register date -->
                    <input type="hidden" name="closedt" id="closedt" value="<?php echo date('Y-m-d'); ?>">
                  </div>
                </fieldset>

                <!-- ── COMPLAINT ASSIGNMENT ────────────────────────── -->
                <fieldset style="margin-left:10px;">
                  <legend><h5><b style="color:#752c2c;">Complaint Assignment:</b></h5></legend>

                  <!-- FIX 2: wrapper div where rows are appended -->
                  <div class="assignComplaint" id="assignComplaint">
                    <div class="col-lg-12 assign-row" id="assign_row_1">
                      <div class="col-lg-5">
                        <div class="form-group">
                          <label>Assign Complaint To <span style="color:red;">*</span></label>
                          <!-- FIX 3: name="cmplnt_assignedto[]" — array notation on first dropdown too -->
                          <select class="form-control select2" name="cmplnt_assignedto[]"
                                  id="cmplnt_assignedto" onchange="checkDuplicate(this, 1)">
                            <option value="">------ SELECT PROJECT &amp; SUBPROJECT FIRST ------</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label>Add More Users</label>
                          <div>
                            <!-- FIX 4: type="button" prevents accidental form submit -->
                            <button type="button" class="btn btn-primary" id="addMoreBtn">Add</button>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label>Add Complain Image</label>
                          <input type="file" name="bfrwrkpic" id="bfrwrkpic" class="form-control"
                                 accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>
                      </div>
                    </div>
                  </div><!-- /.assignComplaint -->
                </fieldset>

                <!-- ── SUBMIT ──────────────────────────────────────── -->
                <div class="col-lg-12" style="margin-top:10px; margin-bottom:20px;">
                  <!-- FIX 5: type="submit" with name="usrsbmt" so PHP isset() catches it -->
                  <input type="submit" name="usrsbmt" id="usrsbmt" value="SUBMIT"
                         class="btn btn-success mr-2" style="float:right;">
                </div>

              </form><!-- END of single form -->

            </div>
          </div>
        </div>
      </div>
    </section>
  </div><!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>
    <!-- ================================================================
     JAVASCRIPT  (placed just before </body> so DOM is ready)
     ================================================================ -->
<script>

/* ------------------------------------------------------------------
   GLOBALS
   ------------------------------------------------------------------ */
var assignRowCount = 1;   // tracks how many assignment rows exist
var maxFields      = 10;  // maximum allowed

/* ------------------------------------------------------------------
   LOAD SUB-PROJECTS when Project changes
   ------------------------------------------------------------------ */
function loadSubProject(project) {
  if (project === '') {
    $('#sub_proj').html('<option value="">---SELECT PROJECT FIRST---</option>');
    return;
  }
  $.ajax({
    url: "main_load_sub_project.php",
    data: { s_id: project },
    dataType: "json",
    type: "POST",
    success: function(data) {
      var html = '<option value="">---SELECT SUB PROJECT---</option>';
      $.each(data.arr_subproj_all, function() {
        if (this.nody === "1") {
          html += '<option value="' + this.subproj_id + '">' + this.subproj_name + '</option>';
        }
      });
      if (data.arr_subproj_all.length === 0) {
        html += '<option value="">No Data Found...</option>';
      }
      $('#sub_proj').html(html);
      // Reset downstream dropdowns
      resetDropdown('#sid', 'Select A Sub Project First');
      resetDropdown('#did', 'Select A State First');
      resetDropdown('#bid', 'Select A District First');
      resetDropdown('#gid', 'Select A Block First');
      resetDropdown('#vid', 'Select A Gram Panchayat First');
      resetDropdown('#hid', 'Select A Village First');
      $('#ttlhbtt').val('');
      resetAllAssignDropdowns();
    }
  });
}

/* ------------------------------------------------------------------
   FIX 6: Load assigned employees when Sub-Project changes
   ------------------------------------------------------------------ */
$(document).ready(function() {

  // Sub-project change → load states AND employees
  $("#sub_proj").on('change', function() {
    var sub_proj_id = $(this).val();
    var project     = $("#project").val();

    if (sub_proj_id !== '') {
      // Load states
      $.ajax({
        url: "state.php",
        data: { sub_proj: sub_proj_id, s_id: project },
        type: "POST",
        success: function(response) {
          $("#sid").html($.trim(response));
        }
      });
      // Load assigned employees into ALL current assignment dropdowns
      loadAssignedEmployees();
    } else {
      resetDropdown('#sid', 'Select A Sub Project First');
      resetAllAssignDropdowns();
    }

    // Reset downstream
    resetDropdown('#did', 'Select A State First');
    resetDropdown('#bid', 'Select A District First');
    resetDropdown('#gid', 'Select A Block First');
    resetDropdown('#vid', 'Select A Gram Panchayat First');
    resetDropdown('#hid', 'Select A Village First');
    $('#ttlhbtt').val('');
  });

  // State → District
  $("#sid").on('change', function() {
    var state_id    = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (state_id !== '') {
      $.ajax({
        url: "district.php",
        data: { sid: state_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#did").html($.trim(response)); }
      });
    } else {
      resetDropdown('#did', 'Select A State First');
    }
    resetDropdown('#bid', 'Select A District First');
    resetDropdown('#gid', 'Select A Block First');
    resetDropdown('#vid', 'Select A Gram Panchayat First');
    resetDropdown('#hid', 'Select A Village First');
    $('#ttlhbtt').val('');
  });

  // District → Block
  $("#did").on('change', function() {
    var district_id = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (district_id !== '') {
      $.ajax({
        url: "block.php",
        data: { did: district_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#bid").html($.trim(response)); }
      });
    } else {
      resetDropdown('#bid', 'Select A District First');
    }
    resetDropdown('#gid', 'Select A Block First');
    resetDropdown('#vid', 'Select A Gram Panchayat First');
    resetDropdown('#hid', 'Select A Village First');
    $('#ttlhbtt').val('');
  });

  // Block → Gram Panchayat
  $("#bid").on('change', function() {
    var block_id    = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (block_id !== '') {
      $.ajax({
        url: "gp.php",
        data: { bid: block_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#gid").html($.trim(response)); }
      });
    } else {
      resetDropdown('#gid', 'Select A Block First');
    }
    resetDropdown('#vid', 'Select A Gram Panchayat First');
    resetDropdown('#hid', 'Select A Village First');
    $('#ttlhbtt').val('');
  });

  // GP → Village
  $("#gid").on('change', function() {
    var gp_id       = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (gp_id !== '') {
      $.ajax({
        url: "village.php",
        data: { gid: gp_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#vid").html($.trim(response)); }
      });
    } else {
      resetDropdown('#vid', 'Select A Gram Panchayat First');
    }
    resetDropdown('#hid', 'Select A Village First');
    $('#ttlhbtt').val('');
  });

  // Village → Habitat
  $("#vid").on('change', function() {
    var v_id        = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (v_id !== '') {
      $.ajax({
        url: "habitat.php",
        data: { vid: v_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#hid").html($.trim(response)); }
      });
    } else {
      resetDropdown('#hid', 'Select A Village First');
    }
    $('#ttlhbtt').val('');
  });

  // Habitat → Total units
  $("#hid").on('change', function() {
    var h_id        = $(this).val();
    var sub_proj_id = $("#sub_proj").val();
    var project     = $("#project").val();
    if (h_id !== '') {
      $.ajax({
        url: "get_complain_unit.php",
        data: { hid: h_id, s_id: project, sub_proj: sub_proj_id },
        type: "POST",
        success: function(response) { $("#ttlhbtt").val($.trim(response)); }
      });
    }
  });

  // Validate usdhbtt does not exceed ttlhbtt
  $("#usdhbtt").on('blur', function() {
    var used  = parseInt($(this).val());
    var total = parseInt($("#ttlhbtt").val());
    if (!isNaN(total) && used > total) {
      alert("Assigned unit cannot be greater than " + total);
      $(this).val(total);
    }
  });

  // Validate clsdur on input
  $("#clsdur").on("input", function() {
    var val = $(this).val();
    if (val !== '' && !/^[1-9]\d*$/.test(val)) {
      alert('Provide the duration as a positive whole number (no decimals or negatives)');
      $(this).val('');
      $(this).focus();
    }
  });

  /* ----------------------------------------------------------------
     FIX 7: ADD MORE button click — type="button" prevents submission
     ---------------------------------------------------------------- */
  $("#addMoreBtn").on('click', function() {
    var project_id    = $("#project").val();
    var subproject_id = $("#sub_proj").val();

    if (!project_id || !subproject_id) {
      alert("Please select Project and Sub Project first");
      return;
    }

    // Get current options HTML from main dropdown
    var currentOptions = $('#cmplnt_assignedto').html();

    if (
      currentOptions.indexOf('SELECT PROJECT') > -1 ||
      currentOptions.indexOf('No Assigned')    > -1 ||
      currentOptions.indexOf('Loading')        > -1
    ) {
      alert("Please wait for employees to load or select a valid Project and Sub Project");
      return;
    }

    if (assignRowCount >= maxFields) {
      alert("Maximum " + maxFields + " users can be assigned.");
      return;
    }

    assignRowCount++;
    var newId = assignRowCount;

    /* FIX 8: assign-row class + unique id + onchange with checkDuplicate */
    var newRow = 
      '<div class="col-lg-12 assign-row" id="assign_row_' + newId + '" style="margin-top:20px;">' +
        '<div class="col-lg-5">' +
          '<div class="form-group">' +
            '<label>Select User</label>' +
            /* FIX 9: name="cmplnt_assignedto[]" — array brackets preserved */
            '<select class="form-control" name="cmplnt_assignedto[]" id="cmplnt_assignedto_' + newId + '" ' +
                    'onchange="checkDuplicate(this, ' + newId + ')">' +
              currentOptions +
            '</select>' +
          '</div>' +
        '</div>' +
        '<div class="col-lg-2">' +
          '<label>Action</label><br>' +
          '<button type="button" class="btn btn-danger remove-user-btn" data-id="' + newId + '">Remove</button>' +
        '</div>' +
      '</div>';

    $("#assignComplaint").append(newRow);
  });

  /* ----------------------------------------------------------------
     FIX 10: Remove row — delegated event on wrapper
     ---------------------------------------------------------------- */
  $("#assignComplaint").on("click", ".remove-user-btn", function() {
    var removeId = $(this).data('id');
    $('#assign_row_' + removeId).remove();
    // Note: do not decrement assignRowCount so IDs stay unique
  });

  /* ----------------------------------------------------------------
     FIX 11: Form submit validation
     ---------------------------------------------------------------- */
  $("#complaintForm").on('submit', function(e) {

    // Clear previous border highlights
    $('select, input, textarea').css("border", "");

    var project    = $("#project").val();
    var sub_proj   = $("#sub_proj").val();
    var sid        = $("#sid").val();
    var did        = $("#did").val();
    var bid        = $("#bid").val();
    var gid        = $("#gid").val();
    var vid        = $("#vid").val();
    var hid        = $("#hid").val();
    var usdhbtt    = $("#usdhbtt").val();
    var cuscontact = $("#cuscontact").val();
    var complaint  = $("#complaint").val();
    var clsdur     = $("#clsdur").val();
    var numbers    = /^[0-9]+$/;

    function highlight(selector, msg) {
      $(selector).css("border", "2px solid #ec1313");
      alert(msg);
      $(selector).focus();
    }

    if (project === '') {
      highlight('#project', 'Select The Project The Complaint Belongs To');
      e.preventDefault(); return false;
    }
    if (sub_proj === '') {
      highlight('#sub_proj', 'Select Subproject');
      e.preventDefault(); return false;
    }
    if (sid === '') {
      highlight('#sid', 'Select State');
      e.preventDefault(); return false;
    }
    if (did === '') {
      highlight('#did', 'Select District');
      e.preventDefault(); return false;
    }
    if (bid === '') {
      highlight('#bid', 'Select Block');
      e.preventDefault(); return false;
    }
    if (gid === '') {
      highlight('#gid', 'Select Gram Panchayat');
      e.preventDefault(); return false;
    }
    if (vid === '') {
      highlight('#vid', 'Select Village');
      e.preventDefault(); return false;
    }
    if (hid === '') {
      highlight('#hid', 'Select Habitat');
      e.preventDefault(); return false;
    }
    if (usdhbtt === '') {
      highlight('#usdhbtt', 'Provide Total Numbers Of Units For Complain');
      e.preventDefault(); return false;
    }
    if (cuscontact === '') {
      highlight('#cuscontact', "Provide Customer's Contact Number Who Lodged The Complain");
      e.preventDefault(); return false;
    }
    if (!cuscontact.match(numbers)) {
      highlight('#cuscontact', 'Provide The Correct Contact Number');
      e.preventDefault(); return false;
    }
    if (complaint === '') {
      highlight('#complaint', 'Briefly Mention About The Complain');
      e.preventDefault(); return false;
    }
    if (clsdur === '') {
      highlight('#clsdur', 'Mention the deadline or closing duration of this complaint');
      e.preventDefault(); return false;
    }
    if (!/^[1-9][0-9]*$/.test(clsdur)) {
      highlight('#clsdur', 'Provide the duration as a positive whole number (no decimals or negatives)');
      e.preventDefault(); return false;
    }

    /* FIX 12: Check that at least one assigned user is selected */
    var assignedCount = 0;
    $('select[name="cmplnt_assignedto[]"]').each(function() {
      if ($(this).val() !== '' && $(this).val() !== null) {
        assignedCount++;
      }
    });
    if (assignedCount === 0) {
      highlight('#cmplnt_assignedto', 'Assign The Complaint To At Least One Supervisor');
      e.preventDefault(); return false;
    }

    return true; // allow submit
  });

}); // end document.ready


/* ------------------------------------------------------------------
   HELPER: load employees into ALL assignment dropdowns
   ------------------------------------------------------------------ */
function loadAssignedEmployees() {
  var project_id    = $("#project").val();
  var subproject_id = $("#sub_proj").val();

  if (!project_id || !subproject_id) return;

  $.ajax({
    url: "get_assigned_employees.php",
    method: "POST",
    data: { project_id: project_id, subproject_id: subproject_id },
    dataType: 'json',
    beforeSend: function() {
      $('select[name="cmplnt_assignedto[]"]').html('<option value="">Loading...</option>');
    },
    success: function(response) {
      if (response.status === 'success') {
        var options = '<option value="">------ SELECT ------</option>';
        $.each(response.employees, function(index, employee) {
          options += '<option value="' + employee.emp_id + '">' +
                     employee.emp_name + ' (' + employee.contact_no + ')</option>';
        });
        /* FIX 13: update ALL assignment dropdowns, not just the first */
        $('select[name="cmplnt_assignedto[]"]').html(options);
      } else {
        $('select[name="cmplnt_assignedto[]"]').html('<option value="">No Assigned Employees Found</option>');
        alert(response.message);
      }
    },
    error: function() {
      $('select[name="cmplnt_assignedto[]"]').html('<option value="">Error loading employees</option>');
      alert('Error loading assigned employees. Please try again.');
    }
  });
}

/* ------------------------------------------------------------------
   HELPER: reset a dropdown to a placeholder option
   ------------------------------------------------------------------ */
function resetDropdown(selector, placeholder) {
  $(selector).html('<option value="">' + placeholder + '</option>');
}

/* ------------------------------------------------------------------
   HELPER: reset all assignment dropdowns to default state
   ------------------------------------------------------------------ */
function resetAllAssignDropdowns() {
  $('select[name="cmplnt_assignedto[]"]').html(
    '<option value="">------ SELECT PROJECT &amp; SUBPROJECT FIRST ------</option>'
  );
}

/* ------------------------------------------------------------------
   FIX 14: Duplicate check for assignment dropdowns
   ------------------------------------------------------------------ */
function checkDuplicate(selectEl, rowId) {
  var selectedValue = selectEl.value;
  if (selectedValue === '') return true;

  var allValues = [];
  $('select[name="cmplnt_assignedto[]"]').each(function() {
    if ($(this).val() !== '') {
      allValues.push($(this).val());
    }
  });

  // Count occurrences of selected value
  var count = allValues.filter(function(v) { return v === selectedValue; }).length;

  if (count > 1) {
    $(selectEl).css("border", "2px solid #ec1313");
    alert('Duplicate selection! This user is already assigned. Please choose a different user.');
    $(selectEl).val('');
    $(selectEl).focus();
    return false;
  } else {
    $(selectEl).css("border", "1px solid #D3D3D3");
    return true;
  }
}

</script>

</body>
</html>      