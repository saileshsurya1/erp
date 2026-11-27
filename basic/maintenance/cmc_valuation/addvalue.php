<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
include_once "../../erp_reports/all_activity/function.php";
?>
<?php
$menulink_url = 'maintenance/cmc_valuation/value_evaluation_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $prsnid); //- department id
?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id']; 
}

$msg1 = ""; // initialize so alert isn't blank

if (isset($_POST['unitsbmt'])) {
  // Basic sanitization / required checks
  $project = isset($_POST['project']) ? $_POST['project'] : null;
  $sub_project = isset($_POST['sub_project']) ? $_POST['sub_project'] : null;
  $prjmco = isset($_POST['prjmco']) ? $_POST['prjmco'] : null;
  $unit = isset($_POST['unitval']) ? $_POST['unitval'] : null;
  $gst = isset($_POST['gst']) ? $_POST['gst'] : null;
  $basic_amount = isset($_POST['basicamount']) ? $_POST['basicamount'] : null;
  $gstamount = isset($_POST['GSTamount']) ? $_POST['GSTamount'] : null;
  $cmc_per = isset($_POST['per']) ? $_POST['per'] : null;
  $mode = isset($_POST['mode']) ? $_POST['mode'] : null;
  $message = isset($_POST['msg']) ? mysqli_real_escape_string($con, $_POST['msg']) : '';
  $billing_name = isset($_POST['billing_name']) ? $_POST['billing_name'] : '';
  $completion_dt = isset($_POST['c_date']) ? trim($_POST['c_date']) : '';

  // Validate and convert date safely
  $completion_date = null;
  if (!empty($completion_dt)) {
      $dtObj = DateTime::createFromFormat('d/m/Y', $completion_dt);
      if ($dtObj !== false) {
          $completion_date = $dtObj->format('Y-m-d');
      } else {
          // invalid date format
          $msg1 = "Invalid completion date format. Use DD/MM/YYYY.";
          echo "<script>alert('{$msg1}');</script>";
          exit; // stop further processing until corrected
      }
  }

  $date = date('y-m-d');
  $created_on = date('Y-m-d H:i:s'); // better format
  $empid = isset($_SESSION['ERP_SESS_ID']) ? $_SESSION['ERP_SESS_ID'] : 0;

  // Ensure required fields exist
  if (empty($project) || empty($sub_project)) {
      echo "<script>alert('Project and Subproject are required.');</script>";
      exit;
  }

  $approve_status = 0;
  $approved_by = 0;
  $apprv_stage = 0;
  $remark = 'Request Raised';
  $message_his = "CMC Valuation request Added Successfully";

  // Check for existing record (and make sure query succeeded)
  $check_sql = "SELECT id FROM main_valuation_add WHERE project_id='" . mysqli_real_escape_string($con, $project) . "' AND subproject_id='" . mysqli_real_escape_string($con, $sub_project) . "' AND approved_status!='6'";
  $check = mysqli_query($con, $check_sql);
  if ($check === false) {
      // show DB error and stop
      $dberr = mysqli_error($con);
      echo "<script>alert('DB Error (check): ". addslashes($dberr) ."');</script>";
      exit;
  }
  $checkrows = mysqli_num_rows($check);
  if ($checkrows > 0) {
    $msg1 = "Project valuation already exists!..";
    echo "<script>alert('". addslashes($msg1) ."');</script>";
  } else {
      $org_id=$_POST['org_id'];
    // build insert safely (escaping values)
    $ins_project = mysqli_real_escape_string($con, $project);
    $ins_subproject = mysqli_real_escape_string($con, $sub_project);
    $ins_prjmco = mysqli_real_escape_string($con, $prjmco);
    $ins_unit = mysqli_real_escape_string($con, $unit);
    $ins_gst = mysqli_real_escape_string($con, $gst);
    $ins_basic = mysqli_real_escape_string($con, $basic_amount);
    $ins_gstamount = mysqli_real_escape_string($con, $gstamount);
    $ins_cmc_per = mysqli_real_escape_string($con, $cmc_per);
    $ins_mode = mysqli_real_escape_string($con, $mode);
    $ins_message = mysqli_real_escape_string($con, $message);
    $ins_billing_name = mysqli_real_escape_string($con, $billing_name);
    $ins_completion_date = $completion_date ? "'$completion_date'" : "NULL";

    $insert_sql = "INSERT INTO `main_valuation_add`
      (`project_id`,`org_id`,`subproject_id`,`prjmco`,`unit_value`,`gst`,`basic_amount`,`gst_amount`,`cmc_per`,`mode`,`message`,`billing_name`,`completion_date`,`status`,`present_date`,`create_by`,`approved_status`)
      VALUES
      ('$ins_project','$org_id','$ins_subproject','$ins_prjmco','$ins_unit','$ins_gst','$ins_basic','$ins_gstamount','$ins_cmc_per','$ins_mode','$ins_message','$ins_billing_name', $ins_completion_date ,'1','$created_on','$empid','0')";

    $prj_details_insert = mysqli_query($con, $insert_sql);
    $last_id = mysqli_insert_id($con);
    $unique_id = "MAINVAL" . $last_id;

// Update the record with the unique_id
   $update_sql = "UPDATE `main_valuation_add` 
               SET `unique_id` = '$unique_id' 
               WHERE `id` = '$last_id'";
               $update_result = mysqli_query($con, $update_sql);
    // Store activity
    $module = "Maintenance";
    $sub_module = "CMC Valuation";
    $sts_dtls = "Raised";
    $module_dtls = "maintenance/cmc_valuation/vw_cmc_valuation.php?id=" . $last_id;

    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address ?? '', $prsnid ?? '');

    // Insert approval record
    $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,`hold_days`,`hold_end_date`) VALUES ('$last_id','$message_his','$approve_status','" . ($prsnid ?? 0) . "','$created_on','$ins_message','$apprv_stage','" . ($ip_address ?? '') . "','','')");
    if ($squeryl === false) {
        echo "<script>alert('DB Error (approval insert): " . addslashes(mysqli_error($con)) . "');</script>";
        exit;
    }

    // Fetch project names
    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . intval($project));
    if ($eq && mysqli_num_rows($eq) > 0) {
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
    } else {
        $prj_name = '';
    }

    $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . intval($sub_project));
    if ($eqs && mysqli_num_rows($eqs) > 0) {
        $efqs = mysqli_fetch_object($eqs);
        $sprj_name = $efqs->spname;
    } else {
        $sprj_name = '';
    }

    // Get approvers and send notifications
    $get_tbl = "main_valuation_aprrove";
    $frngky = "prjm_id";
    $main_id = "id";
    $frntbl_app = "approve_by";
    $frntbl_sts = "status";
    $frntbl_stg = "apvl_stage";

    $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $sub_project, $deptid, '', $prsnid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app);

    $approver_ids = explode(',', $employeeid);
    $notificationmsg = "New Valuation Of : " . $prj_name . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " & " . $sprj_name . " and is Pending for Approval from your Side";

    foreach ($approver_ids as $approver_id) {
      saveNotice($con, $last_id, "CMC Valuation", "", "maintenance/cmc_valuation/value_evaluation_approval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
    }

    // Success message
    $msg = "CMC Valuation is created successfully";
    echo "<script>
            alert('". addslashes($msg) ."');
            window.location.href = 'value_evaluation_user.php';
        </script>";
  }
}

if (isset($_GET['id'])) {
   $id = $_GET['id']; 
  if (isset($_POST['unitupdate'])) {
    $org_id=$_POST['org_id'];
    $project = $_POST['project'];
    $sub_project = $_POST['sub_project'];
    $prjmco = $_POST['prjmco'];
    $unit = $_POST['unitval'];
    $gst = $_POST['gst'];
    $basic_amount = $_POST['basicamount'];
    $gstamount = $_POST['GSTamount'];
    $cmc_per = $_POST['per'];
    $mode = $_POST['mode'];
    $message = mysqli_real_escape_string($con, $_POST['msg']);
    $billing_name = $_POST['billing_name'];
    $completion_dt =  $_POST['c_date'];
    $completion_date = DateTime::createFromFormat('d/m/Y', $completion_dt)->format('Y-m-d');
    $date = date('y-m-d');
    $created_on = date('Y-m-d h:i:s A');
    $empid = $_SESSION['ERP_SESS_ID'];
    $approve_status = 0;
    $approved_by = 0;
    $apprv_stage = 0;
    $remark = 'Request Updated';
    $message_his = "CMC Valuation Updated Successfully";
    $prj_details_update = mysqli_query($con, "UPDATE `main_valuation_add` SET `project_id`= '$project',`org_id`='$org_id', `subproject_id`= '$sub_project',`prjmco`='$prjmco',`unit_value`='$unit',`gst`='$gst',`basic_amount`='$basic_amount',`gst_amount`='$gstamount',`cmc_per`='$cmc_per',`mode`='$mode',`message`='$message',`billing_name`='$billing_name',`completion_date`='$completion_date',`present_date`='$created_on',`create_by`='$empid',`approved_status`='0' WHERE `id` = '$id'");

    $module ="Maintenance";
    $sub_module = "CMC Valuation"; 
    $sts_dtls = "Updated"; // put action status details
    $module_dtls = "maintenance/cmc_valuation/vw_cmc_valuation.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

    //$squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$approve_status','$prsnid','$created_on','$remark','$apprv_stage','$ip_address','','')");

    if ($prj_details_update) {
      //- for approval statust change---
      $ordmsg_sql =  "UPDATE `main_valuation_aprrove` SET status='94'  WHERE id = ". $id.")";
      $sqlmsg = mysqli_query($con, $ordmsg_sql);

      $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$approve_status','$prsnid','$created_on','$message','$apprv_stage','$ip_address','','')");

      $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project);
      $efq = mysqli_fetch_object($eq);
      $prj_name = $efq->pname;
      $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . $sub_project);
      $efqs = mysqli_fetch_object($eqs);
      $sprj_name = $efqs->spname;

      $get_tbl = "main_valuation_aprrove";
      $frngky = "prjm_id";
      $main_id = "id";
      $frntbl_app = "approve_by";
      $frntbl_sts = "status";
      $frntbl_stg = "apvl_stage";

      $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $sub_project, $deptid, '', $prsnid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app);
      $approver_ids = explode(',', $employeeid);

      $notificationmsg = "New Valuation Of : " . $prj_name . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " & " . $sprj_name . " and is Pending for Approval from your Side";

      //  print_r($approver_ids);exit;
      foreach ($approver_ids as $approver_id) {
        saveNotice($con, $id, "CMC Valuation", "", "maintenance/cmc_valuation/value_evaluation_approval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
      }
      if ($prj_details_update) {
        $msg = "CMC Valuation request updated successfully";
        echo "<script>
          alert('$msg');
          window.location.href = 'value_evaluation_user.php';
      </script>";
      } else {
        $msgel = "Unsuccessful in updating CMC Valuation request...retry again";
        echo "<script>alert('$msgel');</script>";
      }
    }
  }
}
?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['id'];
  $fetch = mysqli_query($con, "SELECT * FROM `main_valuation_add` where `id`=" . $id);
  $get_res = mysqli_fetch_object($fetch);
}
if (isset($_GET['idp'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['idp'];
  $fetch = mysqli_query($con, "SELECT * FROM `prj_valuation` where `id`=" . $id);
  $get_res = mysqli_fetch_object($fetch);
}
?>
<style>
    .req:after {
        content: " *";
        color: red;
        font-weight: bold;
    }
</style>

<script type="text/javascript">
  $(document).ready(function() {
    $("#project").change(function() {
      var project = $("#project").val();
      if (project != '') {
        $.ajax({
          url: "sub_project.php",
          data: {
            s_id: project
          },
          type: 'POST',
          success: function(data) {
            var sd = $.trim(data);
            $("#sub").html(sd);
            $('#sub_project').select2({ width: '100%' });
          }
        });
      }
    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    $("#gst").change(function() {
      var unit = parseFloat($("#unitval").val());
      var gst = parseFloat($("#gst").val());
      var basic = parseFloat((unit * 100) / (100 + gst)).toFixed(2);

      var gst_amount = parseFloat(unit - basic).toFixed(2);
      // alert(gst_amount);
      $("#GSTamount").val(gst_amount);
      $("#basicamount").val(basic);

    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    $("#unitval").keyup(function() {
      var unit = parseFloat($("#unitval").val());
      var gst = parseFloat($("#gst").val());
      var basic = parseFloat((unit * 100) / (100 + gst)).toFixed(2);

      var gst_amount = parseFloat(unit - basic).toFixed(2);
      // alert(gst_amount);
      $("#GSTamount").val(gst_amount);
      $("#basicamount").val(basic);

    });
  });
</script>
<script type="text/javascript">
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

<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3 fw-bolder text-center">
          CMC Value Evaluation Update Form
          <span class="float-right list_icon mt-1">
            <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
        <div class="panel panel-default">
          <div class="panel-body p-1">
            <form name="form" method="post" class="forms-sample" enctype='multipart/form-data'>
              <div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">
                <fieldset>
                  <div class="col-lg-12">
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="project" class="req">Project</label>
                        <select name="project" id="project" class="form-control state select2">
                          <option value="">--Select Project Name--</option>
                          <?php if (isset($_GET['id'])) {
                              $eq = "SELECT id,pname FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                              $efq = mysqli_query($con, $eq);
                              $select = "selected";
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->pname . '</option>';
                              }
                              $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '">' . $egq->pname . '</option>';
                              }
                          } elseif (isset($_GET['idp'])) {
                              $eq = "SELECT id,pname FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                              $efq = mysqli_query($con, $eq);
                              $select = "selected";
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->pname . '</option>';
                              }
                              $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '">' . $egq->pname . '</option>';
                              }
                          } else {
                              $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                              $efq = mysqli_query($con, $eq);
                              while ($egq = mysqli_fetch_object($efq)) {
                                //   $select = '';
                                //   if ($egq->id == $ftch_dtl->sub_type) {
                                //     $select = 'selected';
                                //   }
                                  echo '<option value="' . $egq->id . '">' . $egq->pname . '</option>';
                                }
                              }
                          ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-lg-3">
                      <div class="form-group" id="sub">
                        <label for="sub_project" class="req">Sub Project</label>
                        <select name="sub_project" id="sub_project" class="form-control select2">
                          <option value="">--Select-Sub-Project--</option>
                          <?php if (isset($_GET['id'])) {
                              $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$get_res->subproject_id'";
                              $efq = mysqli_query($con, $eq);
                              $select = "selected";
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->spname . '</option>';
                              }
                          } 
                          elseif (isset($_GET['idp'])) {
                              $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$get_res->subprj_id'";
                              $efq = mysqli_query($con, $eq);
                              $select = "selected";
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->spname . '</option>';
                              }
                          } 
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="prjmco" class="req">Project Maintenance Cost</label>
                        <input type="text" name="prjmco" id="prjmco" class="form-control" onkeypress="return validateNumber(event);" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->prjmco;
                        } elseif (isset($_GET["idp"])) {
                            if ($get_res->unit_cost == "0.00") {
                                echo $get_res->main_value;
                            } else {
                                $unt_val = $get_res->main_value;
                                $results = mysqli_query(
                                    $con,
                                    "SELECT SUM(z.qty) AS totalqty FROM prj_order_add z, `prj_order_details` y, prj_order x WHERE x.`project_name` = '$get_res->project_id' AND y.`sp_name` = '$get_res->subprj_id' AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id`"
                                );

                                if ($results) {
                                    $rowbase = mysqli_fetch_assoc($results);
                                    $sums = $rowbase["totalqty"];
                                    echo $ttl_unt = $unt_val * $sums;
                                    $ttl_unt = $unt_val * $sums;
                                    $formatted_ttl_unt = number_format($ttl_unt, 2); // Format $ttl_unt with 2 decimal places

                                    echo $formatted_ttl_unt;
                                } else {
                                    echo "Error executing the query: " . mysqli_error($con);
                                }
                            }
                        } ?>" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="billing_name" class="req">Billing Name</label>
                        <input type="hidden" name="org_id" id="org_id" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->org_id;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->org_id;
                        }?>">
                        <input type="text" class="form-control" name="billing_name" id="billing_name" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->billing_name;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->main_bill_name;
                        } ?>" placeholder="Bill Name" autocomplete='off'>
                      </div>
                    </div>
                    <div class="col-lg-2">
                          <div class="form-group mb-1 ">
                                        <label for="c_date" class="req">Start Date</label>
                                        <div class="input-group date">
                                            <input type="text" name="c_date" id="c_date" class="form-control timepkr" placeholder="DD/MM/YYYY" autocomplete="off" 
                                           value="<?php if ($_GET["id"]) {
                                           echo date('d/m/Y', strtotime($get_res->completion_date));  } ?>" onkeydown="return false;" onpaste="return false;">
                                     <span class="input-group-addon">
                                   <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                              </span>
                         </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="unitval" class="req">Billing Per Unit</label>
                        <input type="text" name="unitval" id="unitval" class="form-control" onkeypress="return validateNumber(event);" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->unit_value;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->main_vlu;
                        } ?>" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="gst" class="req">GST%</label>
                        <select name="gst" id="gst" class="form-control select2">
                          <?php if (isset($_GET["id"])) {
                              echo "<option value='" . $get_res->gst . "'>" . $get_res->gst . "</option>";
                          } elseif (isset($_GET["idp"])) {
                              echo "<option value='" . $get_res->main_gst . "'>" . $get_res->main_gst . "</option>";
                          } ?>
                          <option value="">--SELECT--</option>
                          <!-- <option value="0">0%</option> -->
                          <option value="5">5%</option>
                          <option value="12">12%</option>
                          <option value="18">18%</option>
                          <option value="28">28%</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="basicamount" class="req">Basic Amount</label>
                        <input type="text" name="basicamount" id="basicamount" class="form-control  " onkeypress="return validateNumber(event);" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->basic_amount;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->main_basic;
                        } ?>" autocomplete="off" readonly>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="GSTamount" class="req">GST Amount</label>
                        <input type="text" name="GSTamount" id="GSTamount" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->gst_amount;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->main_gst_val;
                        } ?>" class="form-control" readonly>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                       <label for="per" class="req">CMC Period(in Years)</label>
                        <input type="text" name="per" id="per" class="form-control" onkeypress="return validateNumber(event);" value="<?php if (isset($_GET["id"])) {
                            echo $get_res->cmc_per;
                        } elseif (isset($_GET["idp"])) {
                            echo $get_res->main_time;
                        } ?>" autocomplete="off" maxlength="2">
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="mode" class="req">Mode</label>
                        <select name="mode" id="mode" class="form-control select2">
                          <?php if (isset($_GET["id"])) {
                              echo "<option value='" . $get_res->mode . "'>" . $get_res->mode . "</option>";
                          } elseif (isset($_GET["idp"])) {
                              echo "<option value='" . $get_res->select_main_mode . "'>" . $get_res->select_main_mode . "</option>";
                          } ?>
                          <option value="">--SELECT--</option>
                          <option value="Monthly">Monthly</option>
                          <option value="Quarterly">Quarterly</option>
                          <option value="Half Yearly">Half Yearly</option>
                          <option value="Yearly">Yearly</option>
                        </select>
                      </div>
                    </div>
                     <div class="col-lg-4">
                      <div class="form-group">
                        <label for="msg" class="req">Message</label>
                        <textarea name="msg" id="msg" class="form-control" rows="2"><?php if (isset($_GET['id'])) {
                            echo $get_res->message;
                        } ?></textarea>
                      </div>
                    </div>
                  </div>
                </fieldset>
                <div class="col-lg-12 col-md-2 col-sm-2 col-xs-12 text-right">
                <div class="form-group">
                    <?php if (isset($_GET["id"])) { ?>
                      <input type="submit" name="unitupdate" id="unitupdate" value="UPDATE" class="btn btn-success mt-3">
                    <?php } else { ?>
                      <input type="submit" name="unitsbmt" id="unitsbmt" value="SUBMIT" class="btn btn-success mt-3">
                    <?php } ?>
                  </div>
                </div>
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
    $(document).ready(function() {
        $('.c_date').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },

        });
    });
</script>
<script type="text/javascript">
  $(document).ready(function () {
    // validate on form submit (not button click)
    $('form').on('submit', function (e) {
      // gather values (trim numbers where needed, and trim message)
      var project       = $("#project").val();
      var sub_project   = $("#sub_project").val();
      var prjmco        = $('#prjmco').val().trim().replace(/,/g, '');
      var unitval       = $('#unitval').val().trim().replace(/,/g, '');
      var Gst           = $("#gst").val();
      var basic         = $("#basicamount").val();
      var gstamount     = $("#GSTamount").val();
      var per           = $("#per").val();
      var mode          = $("#mode").val();
      var billing_name  = $("#billing_name").val();
      var date          = $("#c_date").val();
      var message       = ($("#msg").val() || '').trim(); // <-- key change

      // reset borders
      $("input, select, textarea").css("border", "1px solid #D3D3D3");
      $('.select2-selection').css("border", "1px solid #D3D3D3");

      // Project
      if (!project) {
        $('#project').next('.select2').find('.select2-selection').css("border", "2px solid #ec1313");
        alert("Please Select Project");
        $('#project').select2('open');
        e.preventDefault(); return false;
      }

      // Sub Project
      if (!sub_project) {
        $('#sub_project').next('.select2').find('.select2-selection').css("border", "2px solid #ec1313");
        alert("Please Select Sub-Project");
        $('#sub_project').select2('open');
        e.preventDefault(); return false;
      }

      // Project maintenance cost
      if (!prjmco) {
        $('#prjmco').css("border", "2px solid #ec1313");
        alert("Please Enter Project Maintenance Cost");
        $('#prjmco').focus();
        e.preventDefault(); return false;
      }
      var moneyRegex = /^\d+(\.\d{1,2})?$/;
      if (!moneyRegex.test(prjmco)) {
        $('#prjmco').css("border", "2px solid #ec1313");
        alert("Please enter a valid numeric amount (e.g., 10425.00)");
        $('#prjmco').focus();
        e.preventDefault(); return false;
      }

      // Billing Name
      if (!billing_name) {
        $('#billing_name').css("border", "2px solid #ec1313");
        alert("Please Enter Billing Name");
        $('#billing_name').focus();
        e.preventDefault(); return false;
      }
      if (/^[^A-Za-z0-9]+$/.test(billing_name)) {
        $('#billing_name').css("border", "2px solid #ec1313");
        alert("Billing Name cannot contain only special characters");
        $('#billing_name').focus();
        e.preventDefault(); return false;
      }

      // Start Date
      if (!date) {
        $('#c_date').css("border", "2px solid #ec1313");
        alert("Please Enter Start Date");
        $('#c_date').focus();
        e.preventDefault(); return false;
      }

      // Unit value
      if (!unitval) {
        $('#unitval').css("border", "2px solid #ec1313");
        alert("Please Enter the Unit Value");
        $('#unitval').focus();
        e.preventDefault(); return false;
      }
      if (!moneyRegex.test(unitval)) {
        $('#unitval').css("border", "2px solid #ec1313");
        alert("Please enter a valid numeric unit value (e.g., 250.50)");
        $('#unitval').focus();
        e.preventDefault(); return false;
      }
      if (parseFloat(unitval) > parseFloat(prjmco)) {
        $('#unitval').css("border", "2px solid #ec1313");
        alert("Unit Value should be less than Project Maintenance Cost");
        $('#unitval').focus();
        e.preventDefault(); return false;
      }

      // GST
      if (!Gst) {
        $('#gst').next('.select2').find('.select2-selection').css("border", "2px solid #ec1313");
        alert("Please Enter GST");
        $('#gst').select2('open');
        e.preventDefault(); return false;
      }

      // CMC Period
      if (!/^\d{1,3}$/.test(per || '')) {
        $('#per').css("border", "2px solid #ec1313");
        alert("CMC Period must be a number with 1 or 2 digits only");
        $('#per').focus();
        e.preventDefault(); return false;
      }

      // Mode
      if (!mode) {
        $('#mode').next('.select2').find('.select2-selection').css("border", "2px solid #ec1313");
        alert("Please Select Mode");
        $('#mode').select2('open');
        e.preventDefault(); return false;
      }

      // Message (the actual fix)
    //   if (message.length === 0) {
    //     $('#msg').css("border", "2px solid #ec1313");
    //     alert("Please Enter Message");
    //     $('#msg').focus();
    //     e.preventDefault(); return false;
    //   }

      // optional: write back the trimmed message so no leading/trailing spaces get saved
      $('#msg').val(message);

      // allow submit
      return true;
    });

    // keep your other keypress restrictions as-is
    $('#per').on('input', function () {
      this.value = this.value.replace(/\D/g, '').slice(0, 3);
    });
  });
</script>
<script>
$(document).on('change', '#project', function () {
  const pid = $(this).val();
  // reset first
  $('#org_id, #org_name').val('');

  if (!pid) return;

  $.ajax({
    url: 'get_project_org.php',
    type: 'POST',
    dataType: 'json',
    data: { project_id: pid },
    success: function (res) {
      if (res && res.org_id) {
        $('#org_id').val(res.org_id);
      } else {
        console.warn('No organisation mapped to this project.');
      }
    },
    error: function () {
      console.error('Failed to fetch organisation.');
    }
  });
});
</script>
