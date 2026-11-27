<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
include_once('status_submit.php');
$created_by = $_SESSION['ERP_SESS_ID'];
?>
<?php
if (isset($_POST['crdtsbmt'])) // Add query
{
  $random = date("Ymdhis");
  $emp_name_spcl = mysqli_real_escape_string($con, $_POST['emp_name']);
  $crdt_amt_spcl = mysqli_real_escape_string($con, $_POST['amount']);
  $crdt_amt_spcl = number_format((float)$crdt_amt_spcl, 2, '.', '');
  $from_date     =  mysqli_real_escape_string($con, $_POST['from_date']);
  $to_date       =  mysqli_real_escape_string($con, $_POST['to_date']);
  $mymsg         =  mysqli_real_escape_string($con, $_POST['mymsg']);
  $created_on    = date('Y-m-d H:i:s');

  if (isset($_FILES['file'])) {
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileName = $_FILES['file']['name'];
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $uniqId      = uniqid("file_", true) . '.' . $ext;
    $uploadPath  = __DIR__ . '/uploads/';
    $destination = $uploadPath . $uniqId;

    if (move_uploaded_file($fileTmp, $destination)) {
      $compressedFile = compressFile($destination, $destination, $ext);
      $attachment = basename($compressedFile);
    }
  }
  mysqli_begin_transaction($con);
  try {
    $main_query = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl` (`created_by`,`unique_id`,`type`,`emp_name_spcl`,`crdt_amt_spcl`,`from_date`,`to_date`,`attmt`,`mymsg`,`created_on`,`status`,`apv_status`,`stage_no`) VALUES ('$created_by','$random','0','$emp_name_spcl','$crdt_amt_spcl','$from_date','$to_date','$attachment','$mymsg','$created_on','1','0','0')");

    if (!$main_query) {
      throw new Exception("Main insert failed: " . mysqli_error($con));
    }
    $last_id = mysqli_insert_id($con);
    $req_no = "EMPCRl_" . $last_id;
    if (!mysqli_query($con, "UPDATE `prj_credit_lmt_empl` SET `req_no`='$req_no' WHERE `id`='$last_id'")) {
      throw new Exception("Update req_no failed: " . mysqli_error($con));
    }
    // History Table Data Insert Santosh 1/08/2025
    $stage_name = 0;
    $message = "Employee Credit Limit No: $req_no Has Been Added Successfully";
    $status = 0;
    $stage_no = 0;
    $hold_days = 0;
    $remark   =  "Request Raised";
    $hold_end_date = "0000-00-00";
    $group_id = 1;
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $history_sql = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`approve_date`,`stage_name`,`stage_no`,`hold_days`,`remark`,`hold_end_date`,`group_id`,`ip_address`) VALUES ('$last_id','$message','$created_by','$status','$created_on','$stage_name','$hold_days','$stage_no','$remark','$hold_end_date','$group_id','$ip_address')");

    if (!$history_sql) {
      throw new Exception("History insert failed: " . mysqli_error($con));
    }
    $menuurl = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
    $url = "finance/CreditLimit/EmployeeCrL/employeecrapproval.php";
    $menuid = getMenuById($con, $menuurl);
    $dept_id = getdeptid($con, $created_by);
    $reqamount = $crdt_amt_spcl;
    //   Get Approver Santosh 01/08/2025
    $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $dept_id, $reqamount, $created_by);
    //   After Getting Approver Santosh 01/08/2025
    $status_type = "Added";
    $notmsg = "Employee Credit Limit Request No:" . $req_no . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
    saveNotice($con, $last_id, "Employee Credit Limit", '0', $url, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
    // All Activity Details
    $module = "Finance";
    $sub_module = "Credit Limit";
    $sub_sub_module = "Employee Credit Limit";
    $sub_sub_module2 = "Individual Credit Limit";
    $sts_dtls = "Raised"; // put action status details
    $module_dtls = "finance/CreditLimit/EmployeeCrL/View_emp_credit_limit.php?id=" . $last_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
    mysqli_commit($con);
    echo '<script>
                  alert("Employee Credit Limit Generated Successfully.");
                  window.location.href = "employeecrlist.php";
              </script>';
  } catch (Exception $e) {
    mysqli_rollback($con);
    echo '<script>
        alert("Failed To Insert");
      </script>';
  }
}
?>
<?php
// Santosh 05/08/2025
if (isset($_POST['upcrdtsbmt'])) // Update query
{
  $id = $_GET['id'];
  $emp_name = mysqli_real_escape_string($con, $_POST['emp_name']);
  $amount = mysqli_real_escape_string($con, $_POST['amount']);
  $from_date = mysqli_real_escape_string($con, $_POST['from_date']);
  $to_date = mysqli_real_escape_string($con, $_POST['to_date']);
  $mymsg = mysqli_real_escape_string($con, $_POST['mymsg']);
  $apv_status = 0;
  $stage_no = 0;

  $attachment = isset($_POST['old_file']) ? $_POST['old_file'] : '';
  if (!empty($_FILES['file']['name'])) {
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileName = $_FILES['file']['name'];
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $uniqId      = uniqid("file_", true) . '.' . $ext;
    $uploadPath  = __DIR__ . '/uploads/';
    $destination = $uploadPath . $uniqId;

    if (move_uploaded_file($fileTmp, $destination)) {
      $compressedFile = compressFile($destination, $destination, $ext);
      $attachment = basename($compressedFile);
    }
  }

  $stmt = $con->prepare("UPDATE prj_credit_lmt_empl SET emp_name_spcl=?,crdt_amt_spcl=?,from_date=?,to_date=?,mymsg=?,apv_status=?, stage_no=? ,attmt=? WHERE id=?");
  $stmt->bind_param("sssssiisi", $emp_name, $amount, $from_date, $to_date, $mymsg, $apv_status, $stage_no, $attachment, $id);

  $success = $stmt->execute();

  // $update_query = mysqli_query($con, "UPDATE fin_opening_balance SET orgnsn='$orgnsn', prj_name = '$prjctnm', sprj_name = '$sbprjctnm', opnbalfor = '$opnbalfor',  seltypname = '$seltypname', amt_type = '$amt_type', opnbalamt = '$opnbalamt' , opnbal_date = '$opnbal_date', apv_status = '$apv_status', stage_no = '$stage_no' WHERE id = '$id'");
  // print_r($update_query);exit;

  if ($success) {
    $history_recheck =  mysqli_query($con, "UPDATE prj_credit_lmt_empl_approve SET status ='94'  WHERE prjm_id = '$id'");
    if ($history_recheck) {
      $stage_name = 0;
      $message = "Employee Credit Limit No: EMPCRl_" . $id . "Has Been Updated Successfully";
      $status = 0;
      $created_on = date('Y-m-d H:i:s');
      $stage_no = 0;
      $hold_days = 0;
      $remark   =  "Request Updated";
      $hold_end_date = "0000-00-00";
      $group_id = 1;
      $ip_address = $_SERVER['REMOTE_ADDR'];

      $insert_history = mysqli_query($con, "INSERT INTO `prj_credit_lmt_empl_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`status`,`approve_date`,`stage_name`,`stage_no`,`hold_days`,`remark`,`hold_end_date`,`group_id`,`ip_address`) VALUES ('$id','$message','$created_by','$status','$created_on','$stage_name','$hold_days','$stage_no','$remark','$hold_end_date','$group_id','$ip_address')");
      if ($insert_history) {
        // All Activity Details
        $module = "Finance";
        $sub_module = "Credit Limit";
        $sub_sub_module = "Employee Credit Limit";
        $sub_sub_module2 = "Individual Credit Limit";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/CreditLimit/EmployeeCrL/View_emp_credit_limit.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        echo '<script>
                  alert("Employee Credit Limit Updated Successfully.");
                  window.location.href = "employeecrlist.php";
              </script>';
      }
    }
  }
}
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data   = mysqli_query($con, "SELECT emp_name_spcl,crdt_amt_spcl,from_date,to_date,mymsg,attmt FROM `prj_credit_lmt_empl` WHERE id = '$id'");
  $row        = mysqli_fetch_object($get_data);
  $emp_id     = $row->emp_name_spcl;
  $emp_name   = getAllemployeedetails($con, $row->emp_name_spcl);
  $from_date  = $row->from_date;
  $to_date    = $row->to_date;
  $amount     = $row->crdt_amt_spcl;
  $mymsg      = $row->mymsg;
  $attachment = $row->attmt;
}
?>
<title><?php if (isset($_GET['id'])) {
          echo "Update Credit Limit Request Individual :";
        } else {
          echo "Credit Limit Request Individual :";
        } ?> : Suryam Group</title>
<link rel="stylesheet" href="overall.css">
<div id="wrapper">
  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <h4 class="alert-success p-3 fw-bolder text-center">
          <?php if (isset($_GET['id'])) {
            echo "Update Employee Credit Limit Individual Request :";
          } else {
            echo "Employee Credit Limit Individual Request :";
          } ?>
          <span class="float-right list_icon mt-1">
            <a href="employeecrlist.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="panel-body p-1">
        <form id="creditForm" class="form-row" method="post" enctype="multipart/form-data">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
              <label class="pl-2" style="animation: blink 1.5s infinite; color: #9c1111;">
                <strong><i>Kindly don't refresh the page while submitting the credit limit request form.</i></strong>
              </label>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="emp_name">Select Employee Name</label>
                <select id="emp_name" name="emp_name" class="form-control select2">
                  <option value="">Select Employee</option>
                  <?php if (isset($_GET['id'])) { ?>
                    <option value="<?= $emp_id; ?>" selected><?= $emp_name; ?></option>
                    <?php
                    $sql = "SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' and y.id!=$emp_id UNION SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' and y.id!=$emp_id ORDER BY id ASC";
                    $query = mysqli_query($con, $sql);
                    while ($data = mysqli_fetch_object($query)) {
                      if ($data->id == '0') {
                        $optionName = "Other";
                      } else {
                        $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
                      }
                    ?>
                      <option value="<?php echo $data->id; ?>"> <?php echo $optionName; ?></option>
                    <?php }
                  } else {
                    $sql = "SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC";
                    $query = mysqli_query($con, $sql);
                    while ($data = mysqli_fetch_object($query)) {
                      if ($data->id == '0') {
                        $optionName = "Other";
                      } else {
                        $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
                      }
                    ?>
                      <option value="<?php echo $data->id; ?>"> <?php echo $optionName; ?></option>
                  <?php }
                  } ?>
                </select>
              </div>
              <div class="col-md-12" id="empError"
                style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;"
                  id="empMsg"></strong>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="from_date">From Date</label>
                <input type="date" name="from_date" id="from_date" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $from_date;
                                                                                                                                                      } ?>" onkeydown="return false"
                  onpaste="return false">
              </div>
              <div class="col-md-12" id="from_dateError"
                style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;"
                  id="from_dateMsg"></strong>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="to_date">To Date (Expiry Date)</label>
                <input type="date" name="to_date" id="to_date" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $to_date;
                                                                                                                                                  } ?>" onkeydown="return false"
                  onpaste="return false">
              </div>
              <div class="col-md-12" id="to_dateError"
                style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;"
                  id="to_dateMsg"></strong>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="amount">Amount</label>
                <input type="text" name="amount" onKeyPress="return validateNumber(event)" id="amount" placeholder="Amount" class="form-control" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                              echo $amount;
                                                                                                                                                                            } ?>">
              </div>
              <div class="col-md-12" id="amountError"
                style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;"
                  id="amountMsg"></strong>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="mymsg">Message</label>
                <textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"><?php if (isset($_GET['id'])) {
                                                                                                                        echo htmlspecialchars($mymsg);
                                                                                                                      } ?></textarea>
              </div>
              <div class="col-md-12" id="mymsgError"
                style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;"
                  id="errMsg"></strong>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="file">Attachment</label>
                <input type="file" name="file" class="form-control file" id="file"
                  value="<?php if (isset($_GET['id'])) {
                            echo $attachment;
                          } ?>">
                <?php if (isset($_GET['id']) && !empty($attachment)) { ?>
                  <div style="margin-top:5px;">
                    <a href="uploads/<?php echo $attachment; ?>" target="_blank">
                      View Current File
                    </a>
                    <input type="hidden" name="old_file"
                      value="<?php echo $attachment; ?>">
                  </div>
                <?php } ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 mt-2">
              <div class="form-group text-right mt-1">
                <input type="submit" id="crdtsbmt" <?php
                                                    if (isset($_GET['id'])) {
                                                      $name = "upcrdtsbmt";
                                                      $value = "UPDATE";
                                                      $class = "btn btn-primary";
                                                    } else {
                                                      $name = "crdtsbmt";
                                                      $value = "ADD";
                                                      $class = "btn btn-success";
                                                    }
                                                    ?> name="<?php echo $name ?>" value="<?php echo $value ?>" class="<?php echo $class ?>" style="float:right;">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
  $(document).ready(function() {
    $("#crdtsbmt").click(function() {
      var emp_name = $("#emp_name").val();
      var from_date = $("#from_date").val();
      var to_date = $("#to_date").val();
      var amount = $("#amount").val();
      var msg = $('#mymsg').val();

      if (emp_name == '') {
        $("#empMsg").html("! Please select an employee name");
        $("#empError").show().delay(6000).fadeOut();
        $('#emp_name').css("border", "1px solid #ec1313");
        $('#emp_name').focus();
        return false;
      } else if (from_date == '') {
        $("#from_dateMsg").html("! Please select a from date");
        $("#from_dateError").show().delay(6000).fadeOut();
        $('#from_date').css("border", "1px solid #ec1313");
        $('#from_date').focus();
        return false;
      } else if (to_date == '') {
        $("#to_dateMsg").html("! Please select a to date");
        $("#to_dateError").show().delay(6000).fadeOut();
        $('#to_date').css("border", "1px solid #ec1313");
        $('#to_date').focus();
        return false;
      } else if (from_date && to_date && new Date(from_date) > new Date(to_date)) {
        $("#to_dateMsg").html("! From date cannot be later than To date.");
        $("#to_dateError").show().delay(6000).fadeOut();
        $('#to_date').css("border", "1px solid #ec1313");
        $('#to_date').focus();
        return false;
      } else if (amount == '') {
        $("#amountMsg").html("! Please enter a amount");
        $("#amountError").show().delay(6000).fadeOut();
        $('#amount').css("border", "1px solid #ec1313");
        $('#amount').focus();
        return false;
      } else if (isNaN(amount) || parseFloat(amount) <= 0) {
        $("#amountMsg").html("! Amount must be a valid number");
        $("#amountError").show().delay(6000).fadeOut();
        $('#amount').css("border", "1px solid #ec1313").focus();
        return false;
      } else if (msg == '') {
        $("#errMsg").html("! Please enter a message");
        $("#mymsgError").show().delay(6000).fadeOut();
        $('#mymsg').css("border", "1px solid #ec1313");
        $('#mymsg').focus();
        return false;
      } else {
        return true;
      }
    });
  });

  $(function() {
    $('#from_date').on('change', function() {
      var from = $(this).val();
      $('#to_date').attr('min', from);
    });

    $('#to_date').on('change', function() {
      var to = $(this).val();
      $('#from_date').attr('max', to);
    });
  });

  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
      return true;
    } else if (key < 48 || key > 57) {
      return false;
    } else {
      return true;
    }
  };
</script>
<script type="text/javascript">
  $('#crdt_amt_spcl').keypress(function(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode == 8 || charCode == 37) {
      return true;
    } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
      return false;
    } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
      return false;
    }
    return true;
  });
</script>