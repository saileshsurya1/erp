<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
include_once "../../erp_reports/all_activity/function.php";
//error_reporting(0);
?>
<title>Procurement Form: Suryam Group</title>

<?php
/*
=====================================================================
  RUN THIS ALTER QUERY ONCE IN YOUR DATABASE (only needed once):

  ALTER TABLE `main_pr_req_detail`
    ADD COLUMN `amount`       DECIMAL(15,2) DEFAULT 0.00 AFTER `qty`,
    ADD COLUMN `total_amount` DECIMAL(15,2) DEFAULT 0.00 AFTER `amount`,
    ADD COLUMN `prj_stock`    DECIMAL(15,2) DEFAULT 0.00 AFTER `total_amount`,
    ADD COLUMN `org_stock`    DECIMAL(15,2) DEFAULT 0.00 AFTER `prj_stock`;
=====================================================================
*/
?>

<style>
table.append_feild {
  table-layout: fixed;
  width: 100%;
  min-width: 960px;
}

table.append_feild th,
table.append_feild td {
  padding: 4px 3px;
  vertical-align: middle;
  font-size: 12px;
  overflow: hidden;
}

table.append_feild th:nth-child(1),  table.append_feild td:nth-child(1)  { width: 17%; }  /* Materials */
table.append_feild th:nth-child(2),  table.append_feild td:nth-child(2)  { width: 11%; }  /* Description */
table.append_feild th:nth-child(3),  table.append_feild td:nth-child(3)  { width: 6%;  }  /* UOM */
table.append_feild th:nth-child(4),  table.append_feild td:nth-child(4)  { width: 7%;  }  /* HSN */
table.append_feild th:nth-child(5),  table.append_feild td:nth-child(5)  { width: 6%;  }  /* QTY */
table.append_feild th:nth-child(6),  table.append_feild td:nth-child(6)  { width: 10%; }  /* Project Wise Stock */
table.append_feild th:nth-child(7),  table.append_feild td:nth-child(7)  { width: 12%; }  /* Organisation Wise Stock */
table.append_feild th:nth-child(8),  table.append_feild td:nth-child(8)  { width: 8%;  }  /* Rate (amount) */
table.append_feild th:nth-child(9),  table.append_feild td:nth-child(9)  { width: 9%;  }  /* Total Amount */
table.append_feild th:nth-child(10), table.append_feild td:nth-child(10) { width: 4%;  }  /* +/X button */

table.append_feild .form-control {
  width: 100% !important;
  font-size: 12px;
  height: 30px;
  padding: 3px 5px;
  box-sizing: border-box;
}

table.append_feild textarea.form-control {
  height: 30px;
  resize: none;
}

table.append_feild .select2-container {
  width: 100% !important;
}
table.append_feild .select2-container .select2-selection--single {
  height: 30px !important;
}
table.append_feild .select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: 28px !important;
  font-size: 12px;
}
table.append_feild .select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 28px !important;
}

table.append_feild .form-group { margin-bottom: 0; }

/* Total amount field styling */
.total_amount {
  background-color: #f0f4f8 !important;
  font-weight: 700;
  color: #1a56a0;
  text-align: right !important;
}
</style>

<?php
if (isset($_GET['p_id'])) {
  $id = $_GET['p_id'];
  $data = mysqli_query($con, "SELECT * FROM `main_pr_req` WHERE  id ='$id'");
  $fetch = mysqli_fetch_object($data);
}
?>
<?php
$menulink_url = 'maintenance/cmc_procurement/cmc_pr_approval.php';
$menuid = getMenuById($con, $menulink_url);
$prsnid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];
$deptid = getdeptid($con, $prsnid);
?>

<?php
/* ============================================================
   INSERT
   ============================================================ */
if (isset($_POST['submit_cmcpr'])) {
  $qu = "SELECT id FROM main_pr_req ORDER BY id DESC LIMIT 1";
  $qu_con = mysqli_query($con, $qu);
  $fetch_ser = mysqli_fetch_object($qu_con);
  if ($fetch_ser->id != '') {
    $ser_id = $fetch_ser->id + 1;
  } else {
    $ser_id = 1;
  }
  $string = "CMCPR00";
  $auto_ser = $string . $ser_id;
  $project = $_POST['project'];
  $sub_project = $_POST['sub_project'];
  $message = mysqli_real_escape_string($con, $_POST['msg']);
  $shipping_location = mysqli_real_escape_string($con, $_POST['shp_loc']);
  $contact_person = $_POST['con_person'];
  $mobile = mysqli_real_escape_string($con, $_POST['co_per']);
  $updated_by = $_SESSION['ERP_SESS_ID'];
  $org = $_POST['organisation'];
  $created_on = date('Y-m-d H:i:s A');
  $unique = date("Ymdhis");
  $approve_status = 0;
  $approved_by = 0;
  $apprv_stage = 0;
  $remark = 'Request Raised';
  $message_his = "Procurement request Added Successfully";

  $sql = "INSERT INTO main_pr_req (`unique_id`,`org`, `project_id`, `subprj_id`, `cmcpr_no`,`placed_by`, `message`, `shipping`,`contact_person`,`contact_no`,`status`,`present_date`,`approved_status`) VALUES ('$unique ','$org','$project', '$sub_project','$auto_ser','$updated_by', '$message', '$shipping_location', '$contact_person', '$mobile','1','$created_on','0')";

  $sql2 = mysqli_query($con, $sql);
  $last_insert = mysqli_insert_id($con);

  $module = "Maintenance";
  $sub_module = "CMC Procurement";
  $sts_dtls = "Raised";
  $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $last_insert;
  storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

  $total = count($_POST['mat_name']);
  $grand_ttl= 0;
  for ($i = 0; $i < $total; $i++) {
    $add_item       = $_POST['mat_name'][$i];
    $add_item_desc  = mysqli_real_escape_string($con, $_POST['itemdesc'][$i]);
    $add_item_uom   = $_POST['uom'][$i];
    $add_item_hsn   = $_POST['hsn'][$i];
    $add_item_qty   = mysqli_real_escape_string($con, $_POST['qty'][$i]);
    $add_item_amt   = mysqli_real_escape_string($con, isset($_POST['amount'][$i])       ? $_POST['amount'][$i]       : 0);
    $add_item_total = mysqli_real_escape_string($con, isset($_POST['total_amount'][$i]) ? $_POST['total_amount'][$i] : 0);
    $add_item_prjst = mysqli_real_escape_string($con, isset($_POST['prj_stock'][$i])    ? $_POST['prj_stock'][$i]    : 0);
    $add_item_orgst = mysqli_real_escape_string($con, isset($_POST['org_stock'][$i])    ? $_POST['org_stock'][$i]    : 0);

    if (isset($_POST['mat_name'][$i]) && $add_item != '') {
      $sql3 = "INSERT INTO main_pr_req_detail (`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`, `qty`, `amount`, `total_amount`, `prj_stock`, `org_stock`, `insert_date`) 
               VALUES ('$unique','$last_insert','$add_item','$add_item_desc','$add_item_uom','$add_item_hsn','$add_item_qty','$add_item_amt','$add_item_total','$add_item_prjst','$add_item_orgst','$created_on')";
      $sql4 = mysqli_query($con, $sql3);
       $grand_ttl += (float)$add_item_total;
    }
  }
  $updt_ttl="UPDATE main_pr_req SET grand_total='$grand_ttl' WHERE id='$last_insert'";
  $updt_ttlqry = mysqli_query($con, $updt_ttl);

  $squeryl = mysqli_query($con, "INSERT INTO `main_approval_accept`(`rel_id`, `dtlmsg`,`status`, `approve_by`, `approve_dt`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$last_insert','$message_his','$approve_status','$prsnid','$created_on','$remark','$apprv_stage','$ip_address','','')");

  $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project);
  $efq = mysqli_fetch_object($eq);
  $prj_name = $efq->pname;
  $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . $sub_project);
  $efqs = mysqli_fetch_object($eqs);
  $sprj_name = $efqs->spname;

  if ($sql2) {
    $get_tbl = "main_approval_accept";
    $frngky = "rel_id";
    $main_id = "id";
    $frntbl_app = "approve_by";
    $frntbl_sts = "status";
    $frntbl_stg = "apvl_stage";

    $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $sub_project, $deptid, '', $prsnid, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app);
    $approver_ids = explode(',', $employeeid);
    $notificationmsg = "New CMC Procurement Number: " . $auto_ser . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name . " & " . $sprj_name . " and is Pending for Approval from your Side";
    foreach ($approver_ids as $approver_id) {
      saveNotice($con, $last_insert, "CMC Procurement", "", "maintenance/cmc_procurement/cmc_pr_approval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
    }
  }
  if ($sql2) {
    $msg = "Procurement request created successfully";
    echo "<script>alert('$msg'); window.location.href = 'cmc_procrument_user.php';</script>";
  } else {
    $msgel = "Unsuccessful in creating procurement request...retry again";
    echo "<script>alert('$msgel');</script>";
  }
}
?>

<?php
/* ============================================================
   UPDATE
   ============================================================ */
if (isset($_GET['p_id'])) {
  $id = $_GET['p_id'];
  if (isset($_POST['update_cmcpr'])) {
    $project = $_POST['project'];
    $sub_project = $_POST['sub_project'];
    $message = mysqli_real_escape_string($con, $_POST['msg']);
    $shipping_location = mysqli_real_escape_string($con, $_POST['shp_loc']);
    $contact_person = $_POST['con_person'];
    $mobile = mysqli_real_escape_string($con, $_POST['co_per']);
    $updated_by = $_SESSION['ERP_SESS_ID'];
    $org = $_POST['organisation'];
    $created_on = date('Y-m-d H:i:s A');
    $unique = date("Ymdhis");
    $approve_status = 0;
    $approved_by = 0;
    $apprv_stage = 0;
    $remark = 'Request Updated';
    $message_his = "Procurement request Updated Successfully";

    $update = mysqli_query($con, "UPDATE main_pr_req SET `project_id`='$project',`subprj_id`='$sub_project',`message`='$message',`shipping`='$shipping_location',`contact_person`='$contact_person',`contact_no`='$mobile',`approved_status`='0',`update_date` = '$created_on' WHERE `id`='$id'");

    $module = "Maintenance";
    $sub_module = "CMC Procurement";
    $sts_dtls = "Updated";
    $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);
    $grand_ttl= 0;
    $total = count($_POST['mat_name']);
    for ($i = 0; $i < $total; $i++) {
      $add_item       = $_POST['mat_name'][$i];
      $add_item_desc  = mysqli_real_escape_string($con, $_POST['itemdesc'][$i]);
      $add_item_uom   = $_POST['uom'][$i];
      $add_item_hsn   = $_POST['hsn'][$i];
      $add_item_qty   = mysqli_real_escape_string($con, $_POST['qty'][$i]);
      $add_item_amt   = mysqli_real_escape_string($con, isset($_POST['amount'][$i])       ? $_POST['amount'][$i]       : 0);
      $add_item_total = mysqli_real_escape_string($con, isset($_POST['total_amount'][$i]) ? $_POST['total_amount'][$i] : 0);
      $add_item_prjst = mysqli_real_escape_string($con, isset($_POST['prj_stock'][$i])    ? $_POST['prj_stock'][$i]    : 0);
      $add_item_orgst = mysqli_real_escape_string($con, isset($_POST['org_stock'][$i])    ? $_POST['org_stock'][$i]    : 0);

      if (isset($_POST['mat_en'][$i]) && $_POST['mat_en'][$i] != '') {
        $id_no = $_POST['mat_en'][$i];
        $update_app = mysqli_query($con, "UPDATE main_pr_req_detail SET `material`='$add_item',`description`='$add_item_desc',`uom`='$add_item_uom',`hsn`='$add_item_hsn',`qty`='$add_item_qty',`amount`='$add_item_amt',`total_amount`='$add_item_total',`prj_stock`='$add_item_prjst',`org_stock`='$add_item_orgst' WHERE `id`='$id_no'");
        $grand_ttl += (float)$add_item_total;
      } else {
        $data_1 = mysqli_query($con, "SELECT * FROM `main_pr_req` WHERE id='$id'");
        $fetch_d = mysqli_fetch_object($data_1);
        $unique = $fetch_d->unique_id;
        $created_on_insert = date('Y-m-d');
        $sql3 = "INSERT INTO main_pr_req_detail (`unique_id`, `rel_id`, `material`, `description`, `uom`, `hsn`, `qty`, `amount`, `total_amount`, `prj_stock`, `org_stock`, `insert_date`) 
                 VALUES ('$unique','$id','$add_item','$add_item_desc','$add_item_uom','$add_item_hsn','$add_item_qty','$add_item_amt','$add_item_total','$add_item_prjst','$add_item_orgst','$created_on_insert')";
        $sql4 = mysqli_query($con, $sql3);
        $grand_ttl += (float)$add_item_total;
      }
    }
    $updt_ttl="UPDATE main_pr_req SET grand_total='$grand_ttl' WHERE id='$id'";
    $updt_ttlqry = mysqli_query($con, $updt_ttl);

    $squeryl = mysqli_query($con, "INSERT INTO `main_approval_accept`(`rel_id`, `dtlmsg`,`status`, `approve_by`, `approve_dt`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$approve_status','$prsnid','$created_on','$remark','$apprv_stage','$ip_address','','')");

    if ($update) {
      $ordmsg_sql = "UPDATE `main_approval_accept` SET status='94' WHERE rel_id='" . $id . "'";
      $sqlmsg = mysqli_query($con, $ordmsg_sql);

      $squeryl = mysqli_query($con, "INSERT INTO `main_approval_accept`(`rel_id`, `dtlmsg`, `approve_by`, `approve_dt`, `status`, `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$prsnid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address','','')");

      $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project);
      $efq = mysqli_fetch_object($eq);
      $prj_name = $efq->pname;
      $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . $sub_project);
      $efqs = mysqli_fetch_object($eqs);
      $sprj_name = $efqs->spname;

      $get_tbl = "main_approval_accept";
      $frngky = "rel_id";
      $main_id = "id";
      $frntbl_app = "approve_by";
      $frntbl_sts = "status";
      $frntbl_stg = "apvl_stage";

      $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $sub_project, $deptid, '', $prsnid, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app);
      $approver_ids = explode(',', $employeeid);
      $notificationmsg = "CMC Procurement Number: " . $fetch->cmcpr_no . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name . " & " . $sprj_name . " and is Pending for Approval from your Side";
      foreach ($approver_ids as $approver_id) {
        saveNotice($con, $id, "CMC Procurement", "", "maintenance/cmc_procurement/cmc_pr_approval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
      }

      $msg = "Procurement request updated successfully";
      echo "<script>alert('$msg'); window.location.href = 'cmc_procrument_user.php';</script>";
    } else {
      $msgel = "Unsuccessful in updating procurement request...retry again";
      echo "<script>alert('$msgel');</script>";
    }
  }
}
?>

<!-- Navigation -->
<div id="page-wrapper">
  <section class="top-sec col-lg-12">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3 fw-bolder text-center">
          Procurement Request Form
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
            <form name="form" method="post" class="forms-sample">
              <div class="col-lg-12"><br>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="orgnisation">Organisation</label>
                    <select name="organisation" id="organisation" class="form-control org select2">
                      <option value=''>--SELECT ORGANISATION--</option>
                      <?php
                      if (isset($_GET['p_id'])) {
                        $eq = "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org'";
                        $efq = mysqli_query($con, $eq);
                        $select = "selected";
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->organisation . '</option>';
                        }
                      } else {
                        $org = "SELECT * FROM `prj_organisation` WHERE `status`='1'";
                        $orgco = mysqli_query($con, $org);
                        while ($org_name = mysqli_fetch_object($orgco)) {
                          echo '<option value="' . $org_name->id . '">' . $org_name->organisation . '</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="project">Project</label>
                    <select name="project" id="project" class="form-control project select2">
                      <option value=''>--SELECT PROJECT--</option>
                      <?php
                      if (isset($_GET['p_id'])) {
                        $eq = "SELECT * FROM `prj_project` WHERE `id`='$fetch->project_id'";
                        $efq = mysqli_query($con, $eq);
                        $select = "selected";
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->pname . '</option>';
                        }
                        $eq = "SELECT * FROM `prj_project` WHERE `status`='1'";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '">' . $egq->pname . '</option>';
                        }
                      } else {
                        $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '">' . $egq->pname . '</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3">
                  <div class="form-group" id="sub">
                    <label for="sub_project">Sub Project</label>
                    <select name="sub_project" id="sub_p" class="form-control select2">
                      <?php
                      if (isset($_GET['p_id'])) {
                        $eq = "SELECT * FROM `prj_subproject` WHERE `id`='$fetch->subprj_id'";
                        $efq = mysqli_query($con, $eq);
                        $select = "selected";
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->spname . '</option>';
                        }
                      } else {
                      ?>
                        <option>--Select-Sub-Project--</option>
                      <?php
                      }
                      ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="table-responsive" style="overflow: unset;">
                <table class="table table-striped append_feild">
                  <thead>
                    <tr>
                      <th>Materials</th>
                      <th>Description</th>
                      <th>UOM</th>
                      <th>HSN</th>
                      <th>QTY</th>
                      <th>Project Wise Stock</th>
                      <th>Organisation Wise Stock</th>
                      <th>Rate</th>
                      <th>Amount</th>
                      <th id="add_append_button"><button class="btn btn-primary btn-xs add_append_button">+</button></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if (isset($_GET['p_id'])) {
                      /* ===== EDIT MODE ===== */
                      $mat_data  = mysqli_query($con, "SELECT * FROM `main_pr_req_detail` WHERE `rel_id` = '$id'");
                      $mat_data1 = mysqli_query($con, "SELECT project_id,subprj_id FROM `main_pr_req` WHERE `id` = '$id'");
                      $fetch_data1 = mysqli_fetch_object($mat_data1);
                      $p_id = $fetch_data1->project_id;
                      $s_id = $fetch_data1->subprj_id;
                      $i = 1;

                      if (mysqli_num_rows($mat_data) > 0) {
                        while ($fetch_data = mysqli_fetch_object($mat_data)) {
                          $prjqry    = "SELECT * FROM `prj_material` where `status`='1' AND `id` = '$fetch_data->material' ORDER BY `material_name` ASC";
                          $fetprjqry = mysqli_query($con, $prjqry);
                          $select    = "selected";
                          $getprj    = mysqli_fetch_object($fetprjqry);
                          $currentId = $getprj->id;
                    ?>
                      <tr>
                        <td>
                          <select name="mat_name[]" id="mat_name<?php echo $i; ?>" class="form-control mat_name select2"
                                  data-row="<?php echo $i; ?>"
                                  data-project="<?php echo $p_id; ?>"
                                  data-org="<?php echo $fetch->org; ?>">
                            <?php
                            $sql1 = "SELECT x.id as xid,y.material_name,z.*  FROM prj_order x,prj_material_info y,prj_material z WHERE x.project_name = '$p_id' AND  x.id = y.project_id AND y.sub_id = '$s_id' AND y.material_name = z.id";
                            $res1 = mysqli_query($con, $sql1);
                            if (mysqli_num_rows($res1) > 0) {
                              while ($row = mysqli_fetch_object($res1)) {
                                $sel = ($row->id == $currentId) ? ' selected' : '';
                                echo "<option value='{$row->id}'{$sel}>{$row->material_name}</option>";
                              }
                            }
                            $sql2q = "SELECT y.id, y.material_name FROM main_material_add x JOIN prj_material y ON x.material = y.id WHERE x.project_id = '$p_id' AND x.subproject_id = '$s_id'";
                            $res2  = mysqli_query($con, $sql2q);
                            if (mysqli_num_rows($res2) > 0) {
                              while ($row = mysqli_fetch_object($res2)) {
                                $sel = ($row->id == $currentId) ? ' selected' : '';
                                echo "<option value='{$row->id}'{$sel}>{$row->material_name}</option>";
                              }
                            }
                            ?>
                          </select>
                          <input type="hidden" name="mat_en[]" id="mat_en" value="<?php echo $fetch_data->id; ?>">
                        </td>
                        <td>
                          <div class="form-group">
                            <textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1"><?php echo $fetch_data->description; ?></textarea>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="uom[]" id="uom<?php echo $i; ?>" class="form-control uom" autocomplete="off" value="<?php echo $fetch_data->uom; ?>" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="hsn[]" id="hsn<?php echo $i; ?>" class="form-control hsn" autocomplete="off" value="<?php echo $fetch_data->hsn; ?>" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="qty[]" id="qty<?php echo $i; ?>" class="form-control qty" autocomplete="off" value="<?php echo $fetch_data->qty; ?>">
                          </div>
                        </td>
                        <!-- Project Wise Stock -->
                        <td>
                          <div class="form-group">
                            <input type="text" name="prj_stock[]" id="prj_stock<?php echo $i; ?>"
                                   class="form-control prj_stock" readonly
                                   value="<?php echo isset($fetch_data->prj_stock) ? $fetch_data->prj_stock : ''; ?>"
                                   data-material="<?php echo $fetch_data->material; ?>"
                                   data-project="<?php echo $p_id; ?>">
                          </div>
                        </td>
                        <!-- Organisation Wise Stock -->
                        <td>
                          <div class="form-group">
                            <input type="text" name="org_stock[]" id="org_stock<?php echo $i; ?>"
                                   class="form-control org_stock" readonly
                                   value="<?php echo isset($fetch_data->org_stock) ? $fetch_data->org_stock : ''; ?>"
                                   data-material="<?php echo $fetch_data->material; ?>"
                                   data-org="<?php echo $fetch->org; ?>">
                          </div>
                        </td>
                        <!-- Rate -->
                        <td>
                          <div class="form-group">
                            <input type="text" name="amount[]" id="amount<?php echo $i; ?>"
                                   class="form-control amount" autocomplete="off"
                                   value="<?php echo isset($fetch_data->amount) ? $fetch_data->amount : ''; ?>"
                                   placeholder="0.00">
                          </div>
                        </td>
                        <!-- Total Amount -->
                        <td>
                          <div class="form-group">
                            <input type="text" name="total_amount[]" id="total_amount<?php echo $i; ?>"
                                   class="form-control total_amount" readonly
                                   value="<?php echo isset($fetch_data->total_amount) ? $fetch_data->total_amount : ''; ?>"
                                   placeholder="0.00">
                          </div>
                        </td>
                        <td></td>
                      </tr>
                    <?php
                          $i++;
                        }
                      }
                    } else {
                    /* ===== NEW MODE ===== */
                    ?>
                      <tr id="append">
                        <td style="width: 300px;">
                          <div class="form-group" id="material">
                            <select name="mat_name[]" id="mat_name1" class="form-control mat_name">
                              <option value="">Select</option>
                            </select>
                          </div>
                          <input type="hidden" name="mat_en[]" id="mat_en">
                        </td>
                        <td>
                          <div class="form-group">
                            <textarea name="itemdesc[]" id="itemdesc" class="form-control" rows="1"></textarea>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="uom[]" id="uom1" class="form-control uom" autocomplete="off" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="hsn[]" id="hsn1" class="form-control hsn" autocomplete="off" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="qty[]" id="qty1" class="form-control qty" autocomplete="off">
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="prj_stock[]" id="prj_stock1" class="form-control prj_stock" readonly placeholder="--">
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="org_stock[]" id="org_stock1" class="form-control org_stock" readonly placeholder="--">
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="amount[]" id="amount1" class="form-control amount" autocomplete="off" placeholder="0.00">
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input type="text" name="total_amount[]" id="total_amount1" class="form-control total_amount" readonly placeholder="0.00">
                          </div>
                        </td>
                        <td></td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tbody>
                </table>
              </div>

              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="message">Message</label>
                    <textarea name="msg" id="pe_msg" class="form-control" rows="2"><?php if (isset($_GET['p_id'])) { echo $fetch->message; } ?></textarea>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="shp_loc">Shipping Location</label>
                    <textarea name="shp_loc" id="shp_loc" class="form-control" rows="2"><?php if (isset($_GET['p_id'])) { echo $fetch->shipping; } ?></textarea>
                  </div>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="con_person">Contact Person</label>
                    <select name="con_person" id="con_person" class="form-control con_person">
                      <?php
                      if (isset($_GET['p_id'])) {
                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id` = '$fetch->contact_person' order by `fullname` ASC";
                        $efq = mysqli_query($con, $eq);
                        $select = "selected";
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->fullname . '(' . $egq->designation . ')</option>';
                        }
                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='" . $_SESSION['ERP_SESS_ID'] . "' order by `fullname` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                        }
                      } else {
                      ?>
                        <option value=''>Type to Select Name</option>
                      <?php
                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='" . $_SESSION['ERP_SESS_ID'] . "' order by `fullname` ASC";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="con_per">Phone Number</label>
                    <input type="text" name="co_per" id="co_per" class="form-control"
                           onkeypress="return validateNumber(event);"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                           autocomplete="off"
                           value="<?php if (isset($_GET['p_id'])) { echo $fetch->contact_no; } ?>">
                  </div>
                </div>
              </div>
              <br>

              <div class="col-lg-12 col-md-2 col-sm-2 col-xs-12 text-right">
                <div class="form-group">
                  <?php if (isset($_GET["p_id"])) { ?>
                    <input type="submit" name="update_cmcpr" id="update_cmcpr" value="UPDATE" class="btn btn-success mt-3">
                  <?php } else { ?>
                    <input type="submit" name="submit_cmcpr" id="submit_cmcpr" value="SUBMIT" class="btn btn-success mt-3">
                  <?php } ?>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<!-- ============================================================
     UNIFIED STOCK FETCH FUNCTION
     Single function used by ALL rows — new, edit, and appended.
     Calls get_material_stock.php with material_id, project_id, org_id
     ============================================================ -->
<script>
function fetchMaterialStock(materialId, projectId, orgId, rowIndex) {
    if (!materialId || materialId == '' || materialId == '0') {
        $('#prj_stock' + rowIndex).val('--');
        $('#org_stock' + rowIndex).val('--');
        return;
    }
    $.ajax({
        url: 'get_material_stock.php',
        type: 'POST',
        data: {
            material_id: materialId,
            project_id:  projectId || 0,
            org_id:      orgId     || 0
        },
        dataType: 'json',
        success: function(data) {
            $('#prj_stock' + rowIndex).val(
                data.prj_stock !== undefined ? data.prj_stock : '--'
            );
            $('#org_stock' + rowIndex).val(
                data.org_stock !== undefined ? data.org_stock : '--'
            );
        },
        error: function() {
            $('#prj_stock' + rowIndex).val('--');
            $('#org_stock' + rowIndex).val('--');
        }
    });
}

// ── SHARED helper: wire UOM + HSN + stock fetch for any row index ──
function wireRowChange(rowIndex) {
    $('#mat_name' + rowIndex).off('change.matrow').on('change.matrow', function() {
        var material  = $(this).val();
        var matText   = $(this).find('option:selected').text(); // ← capture name
        var projectId = $("#project").val();
        var orgId     = $("#organisation").val();
        var $self     = $(this); // ← keep reference

        if (material != '' && material != null) {
            // Fetch UOM
            $.ajax({
                url: "cmcmaterialdetails.php",
                type: 'POST',
                data: { pid: material },
                success: function(data) {
                    $('#uom' + rowIndex).val($.trim(data));
                }
            });

            // Fetch HSN
            $.ajax({
                url: "cmcmaterialdetails.php",
                type: 'POST',
                data: { hid: material },
                success: function(data) {
                    $('#hsn' + rowIndex).val($.trim(data));
                }
            });

            // Fetch stock
            fetchMaterialStock(material, projectId, orgId, rowIndex);

            // ✅ KEY FIX: force Select2 to show selected text after all AJAX
            setTimeout(function() {
                $self.val(material).trigger('change.select2');
            }, 100);

        } else {
            $('#uom' + rowIndex).val('');
            $('#hsn' + rowIndex).val('');
            $('#prj_stock' + rowIndex).val('--');
            $('#org_stock' + rowIndex).val('--');
        }
    });
}</script>

<!-- ============================================================
     PROJECT CHANGE — load sub-projects
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
  $("#project").change(function() {
    var project = $("#project").val();
    if (project != '') {
      $.ajax({
        url: "cmclistingsub.php",
        data: { s_id: project },
        type: 'POST',
        success: function(data) {
          var sd = $.trim(data);
          $("#sub").html(sd);
          $('#sub_project, #sub_p').select2({ width: '100%' });
        }
      });
    }
  });
});
</script>

<!-- ============================================================
     SUB-PROJECT CHANGE — load materials for row 1 (new mode)
     FIXED: after materials load, wireRowChange(1) is called so
     that selecting a material on row 1 fetches UOM, HSN & stock.
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
 $(document).on('change', '#sub_p, #sub_project', function() {
    var project    = $("#project").val();
    var subproject = $(this).val();
    if (project != '') {
        $.ajax({
            url: "cmc_procrument_subproject.php",
            data: { m_id: project, m_d: subproject, ide: 1, ze: 1 },
            type: 'POST',
            success: function(data) {
                // ✅ FIX: destroy Select2 BEFORE replacing HTML
                if ($('#mat_name1').data('select2')) {
                    $('#mat_name1').select2('destroy');
                }

                $("#material").html($.trim(data));

                // ✅ FIX: init Select2 AFTER new HTML is in DOM
                $('#mat_name1').select2({ width: '100%' });

                // ✅ FIX: wire change AFTER init
                wireRowChange(1);
            }
        });
    }
});
});
</script>

<!-- ============================================================
     EDIT MODE — wire change handler for every pre-rendered row
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
  <?php if (isset($_GET['p_id']) && isset($i) && $i > 1): ?>
  for (var ri = 1; ri <= <?php echo ($i - 1); ?>; ri++) {
    wireRowChange(ri);
  }
  <?php endif; ?>
});
</script>

<!-- ============================================================
     TOTAL AMOUNT CALCULATION  (qty * rate = total amount)
     ============================================================ -->
<script type="text/javascript">
function calcTotalAmount(rowIndex) {
  var qty    = parseFloat($('#qty'    + rowIndex).val()) || 0;
  var amount = parseFloat($('#amount' + rowIndex).val()) || 0;
  var total  = (qty * amount).toFixed(2);
  $('#total_amount' + rowIndex).val(total);
}

$(document).ready(function() {
  // Catch input on ANY qty or amount field across all row types
  $(document).on('input', 'input[id^="qty"], input[id^="amount"]', function() {
    var id  = $(this).attr('id');
    var idx = '';
    if (id.indexOf('qty') === 0) {
      idx = id.replace('qty', '');
    } else if (id.indexOf('amount') === 0) {
      idx = id.replace('amount', '');
    }
    if (idx !== '') {
      calcTotalAmount(idx);
    }
  });

  // Edit mode: recalculate all existing rows on page load
  <?php if (isset($_GET['p_id']) && isset($i) && $i > 1): ?>
  for (var ei = 1; ei <= <?php echo ($i - 1); ?>; ei++) {
    calcTotalAmount(ei);
  }
  <?php endif; ?>
});
</script>

<!-- ============================================================
     ORGANISATION CHANGE — re-fetch org stock for ALL rendered rows
     ============================================================ -->
<script>
$(document).on('change', '#organisation', function() {
    var orgId     = $(this).val();
    var projectId = $("#project").val();

    $('input[id^="prj_stock"]').each(function() {
        var rowIndex   = $(this).attr('id').replace('prj_stock', '');
        var selectEl   = $('#mat_name' + rowIndex);
        var materialId = selectEl.length ? selectEl.val() : $(this).data('material');
        if (materialId && materialId != '') {
            fetchMaterialStock(materialId, projectId, orgId, rowIndex);
        }
    });
});
</script>

<!-- ============================================================
     ADD ROW (+) BUTTON
     FIXED: wireRowChange() called after material options load so
     selecting a material on any appended row fetches stock.
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
  var max_fields1 = 100;
  var wrapper1    = $(".append_feild");
  var add_button1 = $(".add_append_button");
  var x = 1;
  var y = 9000;

  $(add_button1).click(function(e) {
    e.preventDefault();
    if (x < max_fields1) {
      var current_y  = y;
      var project    = $("#project").val();
      var subproject = $("#sub_project").val() || $("#sub_p").val();

      var newRow = `
        <tr id="append">
          <td>
            <div class="form-group" id="material${current_y}" data-id="${current_y}">
              <select name="mat_name[]" id="mat_name${current_y}" class="form-control mat_name" style="width:100%">
                <option value="">Select</option>
              </select>
            </div>
          </td>
          <td><div class="form-group"><textarea name="itemdesc[]" class="form-control" rows="1"></textarea></div></td>
          <td><div class="form-group"><input type="text" name="uom[]" id="uom${current_y}" class="form-control uom" readonly></div></td>
          <td><div class="form-group"><input type="text" name="hsn[]" id="hsn${current_y}" class="form-control hsn" readonly></div></td>
          <td><div class="form-group"><input type="text" name="qty[]" id="qty${current_y}" class="form-control qty"></div></td>
          <td><div class="form-group"><input type="text" name="prj_stock[]" id="prj_stock${current_y}" class="form-control prj_stock" readonly placeholder="--"></div></td>
          <td><div class="form-group"><input type="text" name="org_stock[]" id="org_stock${current_y}" class="form-control org_stock" readonly placeholder="--"></div></td>
          <td><div class="form-group"><input type="text" name="amount[]" id="amount${current_y}" class="form-control amount" placeholder="0.00"></div></td>
          <td><div class="form-group"><input type="text" name="total_amount[]" id="total_amount${current_y}" class="form-control total_amount" readonly placeholder="0.00"></div></td>
          <td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>
        </tr>`;

      $(wrapper1).append(newRow);
      x++;
      y++;

      $('#mat_name' + current_y).select2({ width: '100%' });

      if (project !== "") {
        $.ajax({
          url: "cmc_procrument_subproject.php",
          type: 'POST',
          data: { m_id: project, m_d: subproject, ide: current_y },
          success: function(data) {
    // ✅ destroy before replacing HTML
    if ($('#mat_name' + current_y).data('select2')) {
        $('#mat_name' + current_y).select2('destroy');
    }

    $("#material" + current_y).html($.trim(data));

    // ✅ init AFTER HTML is in DOM
    $('#mat_name' + current_y).select2({ width: '100%' });

    // ✅ wire AFTER init
    wireRowChange(current_y);
}
        });
      } else {
        // No project yet — still wire so stock fetches when project chosen later
        wireRowChange(current_y);
      }
    }
  });

  /* Remove row */
  $(wrapper1).on("click", ".remove_field", function(e) {
    e.preventDefault();
    $(this).closest('tr').remove();
    x--;
  });
});
</script>

<!-- ============================================================
     DUPLICATE MATERIAL PREVENTION
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
  function removeDuplicateMaterials() {
    const materials = {};
    let hasDuplicate = false;
    $("select[name='mat_name[]']").each(function() {
      const $row = $(this).closest("tr");
      const selectedVal = $(this).val();
      if (selectedVal) {
        if (materials[selectedVal]) {
          $row.remove();
          hasDuplicate = true;
        } else {
          materials[selectedVal] = true;
        }
      }
    });
    if (hasDuplicate) {
      alert("Duplicate material selected! The duplicate row has been removed.");
    }
  }
  $(document).on("change", "select[name='mat_name[]']", function() {
    removeDuplicateMaterials();
  });
  $("form[name='form']").on("submit", function(e) {
    let values = [];
    let hasDuplicate = false;
    $("select[name='mat_name[]']").each(function() {
      let val = $(this).val();
      if (val && values.includes(val)) { hasDuplicate = true; }
      else if (val) { values.push(val); }
    });
    if (hasDuplicate) {
      alert("Duplicate materials found. Please fix before submitting.");
      e.preventDefault();
    }
  });
});
</script>

<!-- ============================================================
     FORM VALIDATION ON SUBMIT / UPDATE
     ============================================================ -->
<script>
$(document).ready(function() {
  $("#submit_cmcpr,#update_cmcpr").click(function() {
    var organisation = $("#organisation").val();
    var project      = $("#project").val();
    var sub_project  = $("#sub_project").val() || $("#sub_p").val();
    var mat_name     = $("#mat_name1").val();
    var itemdesc     = $("#itemdesc").val();
    var qty          = $("#qty1").val();
    var msg          = $("#pe_msg").val();
    var shp_loc      = $("#shp_loc").val();
    var con_person   = $("#con_person").val();
    var co_per       = $("#co_per").val();
    var numbers      = /^[0-9]+\.?[0-9]*$/;

    if (organisation == '') {
      $('#organisation').css("border", "2px solid #ec1313");
      alert("Select the organisation name"); $('#organisation').focus(); return false;
    } else if (project == '') {
      $('#project').css("border", "2px solid #ec1313");
      alert("Select the project name"); $('#project').focus(); return false;
    } else if (sub_project == '') {
      $('#sub_project, #sub_p').css("border", "2px solid #ec1313");
      alert("Select subproject name"); return false;
    } else if (mat_name == '') {
      alert("Select material name"); return false;
    } else if (itemdesc == '') {
      $('#itemdesc').css("border", "2px solid #ec1313");
      alert("Select item description"); $('#itemdesc').focus(); return false;
    } else if (qty == '') {
      alert("Select Quantity"); return false;
    } else if (!qty.match(numbers)) {
      alert("Select Quantity in number"); return false;
    } else if (msg == '') {
      $('#pe_msg').css("border", "2px solid #ec1313");
      alert("Enter Your message"); $('#pe_msg').focus(); return false;
    } else if (shp_loc == '') {
      $('#shp_loc').css("border", "2px solid #ec1313");
      alert("Enter Your shipping location"); $('#shp_loc').focus(); return false;
    } else if (con_person == '') {
      $('#con_person').css("border", "2px solid #ec1313");
      alert("Select contact person name"); return false;
    } else if (co_per == '') {
      $('#co_per').css("border", "2px solid #ec1313");
      alert("Enter Your contact number"); return false;
    } else if (!co_per.match(numbers)) {
      alert("Provide a valid contact number"); return false;
    } else if (co_per.length != 10) {
      alert("Please enter valid 10 digit mobile number!"); return false;
    } else {
      return true;
    }
  });
});
</script>

<!-- ============================================================
     SELECT2 & SELECTIZE INIT
     ============================================================ -->
<script type="text/javascript">
$(document).ready(function() {
  $('#mat_name1').select2({ width: '100%' });
  $('#con_person').selectize({ sortField: 'text' });
});
</script>