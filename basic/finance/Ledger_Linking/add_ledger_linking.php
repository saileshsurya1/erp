<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
include_once('function.php');

$created_by     = $_SESSION['ERP_SESS_ID'];
$module         = "Finance";
$sub_module     = "Ledger Linking";
$sub_sub_module = "My Ledger Linking"; ?>
<?php
if (isset($_POST['crdtsbmt'])) // Add query
{
    $company_name       = mysqli_real_escape_string($con, $_POST['company_name']);
    $pan_tan_type       = mysqli_real_escape_string($con, $_POST['pan_tan_type']);
    $pan_tan            = (!empty($_POST['pan_input']) ? mysqli_real_escape_string($con, $_POST['pan_input']) : mysqli_real_escape_string($con, $_POST['tan_input']));
    $gst_treatment      = mysqli_real_escape_string($con, $_POST['gst_treatment']);
    $principal_gst      = mysqli_real_escape_string($con, $_POST['principal_gst']);
    $principal_place    = mysqli_real_escape_string($con, $_POST['principal_place']);
    $contact_person     = mysqli_real_escape_string($con, $_POST['contact_person']);
    $contact_number     = mysqli_real_escape_string($con, $_POST['contact_number']);
    $designation        = mysqli_real_escape_string($con, $_POST['designation']);
    $owner              = mysqli_real_escape_string($con, $_POST['owner']);
    $alt_contact_number = mysqli_real_escape_string($con, $_POST['alt_contact_number']);
    $msg                = mysqli_real_escape_string($con, $_POST['mymsg']);
    $created_on         = date('Y-m-d H:i:s');
    if (isset($_FILES['pan_file']) || isset($_FILES['tan_file'])) {
        $fileKey = !empty($_FILES['pan_file']['name']) ? 'pan_file' : 'tan_file';
        $fileTmp  = $_FILES[$fileKey]['tmp_name'];
        $fileName = $_FILES[$fileKey]['name'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $pantan_attachment = basename($compressedFile);
        }
    }
    if (isset($_FILES['gst_file'])) {
        $fileTmp  = $_FILES['gst_file']['tmp_name'];
        $fileName = $_FILES['gst_file']['name'];

        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $gst_attachment = basename($compressedFile);
        }
    }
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
    list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

    mysqli_begin_transaction($con);
    try {
        $pantan_result = mysqli_query($con, "SELECT pan_tan_no FROM fin_ledger_linking WHERE pan_tan_no = '$pan_tan' AND status!=6");
        $gstno_result = null;
        if (!empty($principal_gst)) {
            $gstno_result = mysqli_query($con, "SELECT gst_no FROM fin_ledger_linking WHERE gst_no = '$principal_gst' AND status!=6");
        }
        $errors = [];
        if (mysqli_num_rows($pantan_result) > 0) {
            $type = ($pan_tan_type == 0) ? 'PAN' : 'TAN';
            $errors[] = "$type number is already registered.";
        }
        if (!empty($principal_gst) && mysqli_num_rows($gstno_result) > 0) {
            $errors[] = "GST number is already registered.";
        }
        if (!empty($errors)) {
            throw new Exception(implode("\n", $errors));
        }
        $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`owner_type`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`attmt`) VALUES ('$company_name','$pan_tan_type','$pan_tan','$pantan_attachment','$gst_treatment','$principal_gst','$gst_attachment','$principal_place','$contact_person','$contact_number','$designation','$owner','$alt_contact_number','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$attachment')");
        if (!$main_query) {
            throw new Exception("Main insert failed: " . mysqli_error($con));
        }
        $last_id = mysqli_insert_id($con);
        $req_no  = "LDGRLNK_" . $last_id;
        if (!mysqli_query($con, "UPDATE `fin_ledger_linking` SET `req_no`='$req_no' WHERE `id`='$last_id'")) {
            throw new Exception("Update req_no failed: " . mysqli_error($con));
        }
        $remark        = "Request Raised";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }
        $menuurl    = "finance/Ledger_Linking/ledger_linking_approval.php";
        $menuid     = getMenuById($con, $menuurl);
        $dept_id    = getdeptid($con, $created_by);
        $reqamount  = '';
        $table      = 'fin_ledger_linking_history';
        $fieldname  = 'parent_id';
        $refid      = $last_id;
        $getfield   = "sts_remark";
        $statuscol  = 'status';
        $stage_nm   = "stage";
        $getfld_id  = 'approve_by';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $dept_id, $reqamount, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfld_id, $org_id);
        $notmsg     = "Ledger Linking : " . $req_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
        saveNotice($con, $last_id, "Ledger Linking", '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);

        // =========================
        // Activity
        // =========================
        $sub_sub_module2 = "Ledger Linking Request";
        $sts_dtls        = "Raised"; // put action status details
        $module_dtls     = "finance/Ledger_Linking/view_ledger_linking.php?id=" . $last_id;
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

        mysqli_commit($con);
        echo "<script>
                    $('#crdtsbmt').prop('disabled', true);
                  swal({
                        title: 'Success',
                        text: 'Successfully',
                        type: 'success',
                        confirmButtonColor: '#198754'
                    }, function() {
                        window.location.href = 'my_ledger_linking.php';
                    });
              </script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>
            alert(" . json_encode("Failed To Insert : " . $e->getMessage()) . ");
        </script>";
    }
}
if (isset($_POST['upcrdtsbmt'])) // Update query
{
    $id                 = mysqli_real_escape_string($con, $_GET['id']);
    $company_name       = mysqli_real_escape_string($con, $_POST['company_name']);
    $pan_tan_type       = mysqli_real_escape_string($con, $_POST['pan_tan_type']);
    $pan_tan            = (!empty($_POST['pan_input']) ? mysqli_real_escape_string($con, $_POST['pan_input']) : mysqli_real_escape_string($con, $_POST['tan_input']));
    $gst_treatment      = mysqli_real_escape_string($con, $_POST['gst_treatment']);
    $principal_gst      = mysqli_real_escape_string($con, $_POST['principal_gst']);
    $principal_place    = mysqli_real_escape_string($con, $_POST['principal_place']);
    $contact_person     = mysqli_real_escape_string($con, $_POST['contact_person']);
    $contact_number     = mysqli_real_escape_string($con, $_POST['contact_number']);
    $designation        = mysqli_real_escape_string($con, $_POST['designation']);
    $owner              = mysqli_real_escape_string($con, $_POST['owner']);
    $alt_contact_number = mysqli_real_escape_string($con, $_POST['alt_contact_number']);
    $msg                = mysqli_real_escape_string($con, $_POST['mymsg']);
    $modified_on        = date('Y-m-d H:i:s');

    if ((isset($_POST['old_pan_file']) || isset($_POST['old_tan_file'])) && (empty($_FILES['pan_file']['name']) && empty($_FILES['tan_file']['name']))) {
        $pantan_attachment = mysqli_real_escape_string($con, !empty($_POST['old_pan_file']) ? $_POST['old_pan_file'] : ($_POST['old_tan_file'] ?? ''));
    } else {
        $fileKey = !empty($_FILES['pan_file']['name']) ? 'pan_file' : 'tan_file';
        $fileTmp  = $_FILES[$fileKey]['tmp_name'];
        $fileName = $_FILES[$fileKey]['name'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $pantan_attachment = basename($compressedFile);
        }
    }
    if (isset($_POST['old_gst_file']) && empty($_FILES['gst_file']['name'])) {
        $gst_attachment = mysqli_real_escape_string($con, $_POST['old_pan_file']);
    } else {
        $fileTmp  = $_FILES['gst_file']['tmp_name'];
        $fileName = $_FILES['gst_file']['name'];

        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $uniqId      = uniqid("file_", true) . '.' . $ext;
        $uploadPath  = __DIR__ . '/uploads/';
        $destination = $uploadPath . $uniqId;

        if (move_uploaded_file($fileTmp, $destination)) {
            $compressedFile = compressFile($destination, $destination, $ext);
            $gst_attachment = basename($compressedFile);
        }
    }
    if (isset($_POST['old_file']) && empty($_FILES['file']['name'])) {
        $attachment = mysqli_real_escape_string($con, $_POST['old_file']);
    } else {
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
        $pantan_result = mysqli_query($con, "SELECT pan_tan_no FROM fin_ledger_linking WHERE pan_tan_no = '$pan_tan' AND status!=6 AND id != '$id'");
        $gstno_result = null;
        if (!empty($principal_gst)) {
            $gstno_result = mysqli_query($con, "SELECT gst_no FROM fin_ledger_linking WHERE gst_no = '$principal_gst' AND status!=6 AND id != '$id'");
        }
        $errors = [];
        if (mysqli_num_rows($pantan_result) > 0) {
            $type = ($pan_tan_type == 0) ? 'PAN' : 'TAN';
            $errors[] = "$type number is already registered.";
        }
        if (!empty($principal_gst) && mysqli_num_rows($gstno_result) > 0) {
            $errors[] = "GST number is already registered.";
        }
        if (!empty($errors)) {
            throw new Exception(implode("\n", $errors));
        }
        $main_query = mysqli_query($con, "UPDATE `fin_ledger_linking` SET `comp_name`='$company_name',`pan_tan`='$pan_tan_type',`pan_tan_no`='$pan_tan',`pantan_attmt`='$pantan_attachment',`gst_treat`='$gst_treatment',`gst_no`='$principal_gst',`gst_attmt`='$gst_attachment',`biz_place`='$principal_place',`cont_person`='$contact_person',`conn_no`='$contact_number',`desig`='$designation',`owner_type`='$owner',`cont_no`='$alt_contact_number', `status`='0', `stage`='0',`created_by`='$created_by',`created_on`='$modified_on', `attmt`='$attachment' WHERE `id`='$id'");
        if (!$main_query) {
            throw new Exception("Main update failed: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "UPDATE fin_ledger_linking_history SET status ='94'  WHERE parent_id = '$id'")) {
            throw new Exception("Update History Status failed: " . mysqli_error($con));
        }
        $remark        = "Request Updated";
        $status        = 0;
        $stage_no      = 0;
        $hold_days     = 0;
        $hold_end_date = "0000-00-00";
        $ip_address    = $_SERVER['REMOTE_ADDR'];
        $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`) VALUES ('$id','$msg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$modified_on', '$ip_address')");
        if (!$history_sql) {
            throw new Exception("History insert failed: " . mysqli_error($con));
        }

        // =========================
        // Activity
        // =========================
        $sub_sub_module2 = "Update Ledger Linking Request";
        $sts_dtls        = "Updated"; // put action status details
        $module_dtls     = "finance/Ledger_Linking/view_ledger_linking.php?id=" . $id;
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

        mysqli_commit($con);
        echo "<script>
                $('#crdtsbmt').prop('disabled', true);
                  swal({
                        title: 'Success',
                        text: 'Successfully Updated',
                        type: 'success',
                        confirmButtonColor: '#1859bbff'
                    }, function() {
                        window.location.href = 'my_ledger_linking.php';
                    });
              </script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>
            alert(" . json_encode("Failed To Update : " . $e->getMessage()) . ");
        </script>";
    }
}
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $sql = mysqli_query($con, "SELECT * FROM fin_ledger_linking WHERE id='$id'");
    $row = mysqli_fetch_object($sql);
}
?>
<title><?php if (isset($_GET['id'])) {
            echo "Update Ledger Linking Request :";
        } else {
            echo "Ledger Linking Request :";
        } ?> : Suryam Group</title>
<style>
    .span {
        color: red;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php if (isset($_GET['id'])) {
                        echo "Update Ledger Linking Request :";
                    } else {
                        echo "Ledger Linking Request :";
                    } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="my_ledger_linking.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <!-- Company Name -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="company_name">Name of the Company</label><span class="span"> *</span>
                                        <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Enter Company Name" value="<?= $row->comp_name ?? ''; ?>">
                                    </div>
                                    <div class="col-md-12" id="company_name_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="company_name_msg"></strong>
                                    </div>
                                </div>

                                <!-- Choose One -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label>PAN / TAN</label><br>
                                        <label>
                                            <input type="radio" name="pan_tan_type" id="pan_radio" value="0" <?php if (isset($_GET['id']) && $row->pan_tan == 0) echo 'checked'; ?>> <label for="pan_radio"> PAN</label> &nbsp;&nbsp;
                                            <input type="radio" name="pan_tan_type" id="tan_radio" value="1" <?php if (isset($_GET['id']) && $row->pan_tan == 1) echo 'checked'; ?>> <label for="tan_radio"> TAN</label>
                                        </label>
                                    </div>
                                </div>

                                <!-- PAN No. -->
                                <div id="pan_div" <?php if (isset($_GET['id']) && $row->pan_tan == 1) echo 'style="display:none;"'; ?>>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="pan_input">PAN No.</label><span class="span"> *</span>
                                            <input type="text" name="pan_input" id="pan_input" class="form-control upperCase" placeholder="Enter PAN No." maxlength="10" value="<?php if (isset($_GET['id']) && $row->pan_tan == 0) echo $row->pan_tan_no; ?>">
                                        </div>
                                        <div class="col-md-12" id="pan_error" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="pan_msg"></strong>
                                        </div>
                                    </div>
                                    <!-- PAN Attachment -->
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pan_file">PAN Attachment</label><span class="span"> *</span>
                                            <input type="file" name="pan_file" class="form-control pan_file attmt" id="pan_file" accept=".xls,.xlsx,.pdf,.jpg,.jpeg,.png,.doc,.docx">
                                            <input type="hidden" name="old_pan_file" id="old_pan_file" value="<?= $row->pantan_attmt ?? ''; ?>">
                                            <?php if (isset($_GET['id']) && !empty($row->pantan_attmt)) : ?>
                                                <div style="margin-top:5px;">
                                                    <a href="uploads/<?= $row->pantan_attmt; ?>" target="_blank">View Current File</a>
                                                </div>
                                            <?php endif; ?>
                                            <div class="col-md-12" id="pan_file_error" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="pan_file_msg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- TAN No. -->
                                <div id="tan_div" <?php if (isset($_GET['id']) && $row->pan_tan == 1) echo 'style="display:block;"';
                                                    else echo 'style="display:none;"'; ?>>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="tan_input">TAN No.</label><span class="span"> *</span>
                                            <input type="text" name="tan_input" id="tan_input" class="form-control upperCase" placeholder="Enter TAN No." maxlength="10" value="<?php if (isset($_GET['id']) && $row->pan_tan == 1) echo $row->pan_tan_no; ?>">
                                        </div>
                                        <div class="col-md-12" id="tan_error" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="tan_msg"></strong>
                                        </div>
                                    </div>
                                    <!-- TAN Attachment -->
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="tan_file">TAN Attachment</label><span class="span"> *</span>
                                            <input type="file" name="tan_file" class="form-control tan_file attmt" id="tan_file" accept=".xls,.xlsx,.pdf,.jpg,.jpeg,.png,.doc,.docx">
                                            <input type="hidden" name="old_tan_file" id="old_tan_file" value="<?= $row->pantan_attmt ?? ''; ?>">
                                            <?php if (isset($_GET['id']) && !empty($row->pantan_attmt)) : ?>
                                                <div style="margin-top:5px;">
                                                    <a href="uploads/<?= $row->pantan_attmt; ?>" target="_blank">View Current File</a>
                                                </div>
                                            <?php endif; ?>
                                            <div class="col-md-12" id="tan_file_error" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="tan_file_msg"></strong>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <!-- GST Treatment -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="gst_treatment">GST Treatment</label><span class="span"> *</span>
                                        <select class="form-control select2" name="gst_treatment" id="gst_treatment">
                                            <option value="">--- Select ---</option>
                                            <option value="Registered Business - Regular" <?= $row->gst_treat == 'Registered Business - Regular' ? 'selected' : ''; ?>>Registered Business - Regular</option>
                                            <option value="Registered Business - Composition" <?= $row->gst_treat == 'Registered Business - Composition' ? 'selected' : ''; ?>>Registered Business - Composition</option>
                                            <option value="Unregistered Business" <?= $row->gst_treat == 'Unregistered Business' ? 'selected' : ''; ?>>Unregistered Business</option>
                                            <option value="Consumer" <?= $row->gst_treat == 'Consumer' ? 'selected' : ''; ?>>Consumer</option>
                                            <option value="Overseas" <?= $row->gst_treat == 'Overseas' ? 'selected' : ''; ?>>Overseas</option>
                                            <option value="Special Economic Zone" <?= $row->gst_treat == 'Special Economic Zone' ? 'selected' : ''; ?>>Special Economic Zone</option>
                                            <option value="Deemed Export" <?= $row->gst_treat == 'Deemed Export' ? 'selected' : ''; ?>>Deemed Export</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="gst_treatment_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="gst_treatment_msg"></strong>
                                    </div>
                                </div>

                                <!-- Principal Business GST No. -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="principal_gst">Principal Business GST No.</label><span class="span gst_span"> *</span>
                                        <input type="text" name="principal_gst" id="principal_gst" class="form-control upperCase" placeholder="Enter GST No." value="<?= $row->gst_no ?? ''; ?>">
                                    </div>
                                    <div class="col-md-12" id="principal_gst_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="principal_gst_msg"></strong>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="gst_file">GST Attachment</label><span class="span gst_span"> *</span>
                                        <input type="file" name="gst_file" class="form-control gst_file attmt" id="gst_file" accept=".xls,.xlsx,.pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <input type="hidden" name="old_gst_file" id="old_gst_file" value="<?= $row->gst_attmt ?? ''; ?>">
                                        <?php if (isset($_GET['id']) && !empty($row->gst_attmt)) : ?>
                                            <div style="margin-top:5px;">
                                                <a href="uploads/<?= $row->gst_attmt; ?>" target="_blank">View Current File</a>
                                            </div>
                                        <?php endif; ?>
                                        <div class="col-md-12" id="gst_file_error" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="gst_file_msg"></strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Principal Place of Business -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="principal_place">Principal Place of Business</label><span class="span"> *</span>
                                        <textarea name="principal_place" id="principal_place" class="form-control" placeholder="Enter Principal Place" rows="1"><?= $row->biz_place ?? ''; ?></textarea>
                                    </div>
                                    <div class="col-md-12" id="principal_place_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="principal_place_msg"></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Contact Person -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="contact_person">Contact Person</label><span class="span"> *</span>
                                        <input type="text" name="contact_person" id="contact_person" class="form-control" placeholder="Enter Contact Person" value="<?= $row->cont_person ?? ''; ?>" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g,'')">
                                    </div>
                                    <div class="col-md-12" id="contact_person_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="contact_person_msg"></strong>
                                    </div>
                                </div>

                                <!-- Contact Number -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="contact_number">Contact Number</label><span class="span"> *</span>
                                        <input type="text" name="contact_number" id="contact_number" class="form-control number" placeholder="Enter Contact Number" maxlength="10" value="<?= $row->conn_no ?? ''; ?>">
                                    </div>
                                    <div class="col-md-12" id="contact_number_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="contact_number_msg"></strong>
                                    </div>
                                </div>

                                <!-- Designation -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="designation">Designation</label><span class="span"> *</span>
                                        <input type="text" name="designation" id="designation" class="form-control" placeholder="Enter Designation" value="<?= $row->desig ?? ''; ?>">
                                    </div>
                                    <div class="col-md-12" id="designation_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="designation_msg"></strong>
                                    </div>
                                </div>

                                <!-- Owner/Director/CEO -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="owner">Owner / Director / CEO</label><span class="span"> *</span>
                                        <select name="owner" id="owner" class="form-control select2">
                                            <option value="">-- Select --</option>
                                            <option value="Owner" <?= (isset($row->owner_type) && $row->owner_type == 'Owner') ? 'selected' : '' ?>>Owner</option>
                                            <option value="Director" <?= (isset($row->owner_type) && $row->owner_type == 'Director') ? 'selected' : '' ?>>Director</option>
                                            <option value="CEO" <?= (isset($row->owner_type) && $row->owner_type == 'CEO') ? 'selected' : '' ?>>CEO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="owner_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="owner_msg"></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Alternate Contact Number -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="alt_contact_number">Contact Number</label><span class="span"> *</span>
                                        <input type="text" name="alt_contact_number" id="alt_contact_number" class="form-control number" placeholder="Enter Contact Number" maxlength="10" value="<?= $row->cont_no ?? ''; ?>">
                                    </div>
                                    <div class="col-md-12" id="alt_contact_number_error" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="alt_contact_number_msg"></strong>
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="mymsg">Message</label><span class="span"> *</span>
                                        <textarea name="mymsg" id="mymsg" class="form-control" rows="1" placeholder="Enter Message"></textarea>
                                        <div class="col-md-12" id="mymsg_error" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="mymsg_msg"></strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Attachment -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="file">Attachment</label>
                                        <input type="file" name="file" class="form-control file attmt" id="file" value="<?= $row->attmt ?? ''; ?>" accept=".xls,.xlsx,.pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <input type="hidden" name="old_file" value="<?= $row->attmt; ?>">
                                        <?php if (isset($_GET['id']) && !empty($row->attmt)) { ?>
                                            <div style="margin-top:5px;">
                                                <a href="uploads/<?php echo $row->attmt; ?>" target="_blank">View Current File</a>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <!-- Submit Button -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group text-right mt-3">
                                        <button type="submit" <?php if (isset($_GET['id'])) {
                                                                    $name = "upcrdtsbmt";
                                                                    $value = "UPDATE";
                                                                    $class = "btn btn-primary";
                                                                } else {
                                                                    $name = "crdtsbmt";
                                                                    $value = "SUBMIT";
                                                                    $class = "btn btn-success";
                                                                } ?> id="crdtsbmt" class="<?= $class; ?>" name="<?= $name; ?>"><?= $value; ?></button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        // Regex patterns For PAN and TAN
        var panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]$/;
        var tanRegex = /^[A-Z]{4}[0-9]{5}[A-Z]$/;
        var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
        $("#crdtsbmt").click(function() {
            // e.preventDefault();
            const company_name = $("#company_name").val();
            const pan_tan_type = $("input[name='pan_tan_type']:checked").val();
            const pan_input = $("#pan_input").val();
            const tan_input = $("#tan_input").val();
            const pan_file = $("#pan_file").val();
            const old_pan_file = $("#old_pan_file").val();
            const tan_file = $("#tan_file").val();
            const old_tan_file = $("#old_tan_file").val();
            const gst_treatment = $("#gst_treatment").val();
            const principal_gst = $("#principal_gst").val();
            const gst_file = $("#gst_file").val();
            const old_gst_file = $("#old_gst_file").val();
            const principal_place = $("#principal_place").val();
            const contact_person = $("#contact_person").val();
            const contact_number = $("#contact_number").val();
            const designation = $("#designation").val();
            const owner = $("#owner").val();
            const alt_contact_number = $("#alt_contact_number").val();
            const msg = $("#mymsg").val();
            const contact_regex = /^[6-9]{1}[0-9]{9}$/;

            if (company_name == '') {
                $('#company_name_msg').html('Please Enter Company Name');
                $("#company_name_error").show().delay(6000).fadeOut();
                $('#company_name').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (pan_tan_type == '0') {
                if (pan_input === '') {
                    $('#pan_msg').html('Please Enter PAN Number');
                    $("#pan_error").show().delay(6000).fadeOut();
                    $('#pan_input').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (!panRegex.test(pan_input)) {
                    $('#pan_msg').html('Invalid PAN format (e.g. ABCDE1234F)');
                    $("#pan_error").show().delay(6000).fadeOut();
                    $("#pan_input").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (pan_file === '' && old_pan_file === '') {
                    $("#pan_file_error").show().delay(6000).fadeOut();
                    $('#pan_file_msg').html('Please upload a PAN attachment.');
                    $("#pan_file").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
            }
            if (pan_tan_type == '1') {
                if (tan_input === '') {
                    $('#tan_msg').html('Please Enter TAN Number');
                    $("#tan_error").show().delay(6000).fadeOut();
                    $('#tan_input').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (!tanRegex.test(tan_input)) {
                    $('#tan_msg').html('Invalid TAN format (e.g. BLRP12345G)');
                    $("#tan_error").show().delay(6000).fadeOut();
                    $("#tan_input").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (tan_file === '' && old_tan_file === '') {
                    $('#tan_file_msg').html('Please upload a TAN attachment.');
                    $("#tan_file_error").show().delay(6000).fadeOut();
                    $("#tan_file").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
            }
            if (gst_treatment === '') {
                $('#gst_treatment_msg').html('!Select The GST Treatment');
                $("#gst_treatment_error").show().delay(6000).fadeOut();;
                $('#gst_treatment').next('.select2-container').find('.select2-selection').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if ((gst_treatment === 'Registered Business - Regular' || gst_treatment === 'Registered Business - Composition') && principal_gst == '') {
                $('#principal_gst_msg').html('Please Enter Principal GST');
                $("#principal_gst_error").show().delay(6000).fadeOut();;
                $('#principal_gst').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if ((gst_treatment === 'Registered Business - Regular' || gst_treatment === 'Registered Business - Composition') && !gstRegex.test(principal_gst)) {
                $('#principal_gst_msg').html('Invalid GST format (e.g. 27ABCDE1234F1Z5)');
                $("#principal_gst_error").show().delay(6000).fadeOut();
                $('#principal_gst').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }

            if ((gst_treatment === 'Registered Business - Regular' || gst_treatment === 'Registered Business - Composition') && gst_file === '' && old_gst_file === '') {
                $('#gst_file_msg').html('Please upload a GST attachment.');
                $("#gst_file_error").show().delay(6000).fadeOut();
                $("#gst_file").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (principal_place == '') {
                $('#principal_place_msg').html('Please Enter Principal Place of Business');
                $("#principal_place_error").show().delay(6000).fadeOut();;
                $('#principal_place').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (contact_person == '') {
                $('#contact_person_msg').html('Please Enter Contact Person');
                $("#contact_person_error").show().delay(6000).fadeOut();;
                $('#contact_person').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (contact_number == '') {
                $('#contact_number_msg').html('Please Enter Contact Number');
                $("#contact_number_error").show().delay(6000).fadeOut();;
                $('#contact_number').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if (!contact_regex.test(contact_number)) {
                $('#contact_number_msg').html('Invalid Contact Number');
                $("#contact_number_error").show().delay(6000).fadeOut();;
                $('#contact_number').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (designation == '') {
                $('#designation_msg').html('Please Enter Designation');
                $("#designation_error").show().delay(6000).fadeOut();;
                $('#designation').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (owner == '') {
                $('#owner_msg').html('Please Select Owner / Director / CEO');
                $("#owner_error").show().delay(6000).fadeOut();;

                $('#owner').next('.select2-container').find('.select2-selection').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (alt_contact_number == '') {
                $('#alt_contact_number_msg').html('Please Enter Contact Number');
                $("#alt_contact_number_error").show().delay(6000).fadeOut();;
                $('#alt_contact_number').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if (!contact_regex.test(alt_contact_number)) {
                $('#alt_contact_number_msg').html('Invalid Contact Number');
                $("#alt_contact_number_error").show().delay(6000).fadeOut();;
                $('#alt_contact_number').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            if (msg == '') {
                $('#mymsg_msg').html('Please Enter Message');
                $("#mymsg_error").show().delay(6000).fadeOut();
                $('#mymsg').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            $("#crdtsbmt").hide();
        });
        $('#gst_treatment').on('change', function() {
            if ($(this).val() === 'Registered Business - Regular' || $(this).val() === 'Registered Business - Composition') {
                $('.gst_span').show();
            } else {
                $('.gst_span').hide();
            }
        });
        $('#gst_treatment').trigger('change');



        // for radio button
        var pan_tan = "<?php echo $row->pan_tan; ?>";
        if (!pan_tan) {
            $("#pan_radio").prop("checked", true);
        }
        $("input[name='pan_tan_type']").on("change", function() {
            if ($(this).val() == "0") {
                $("#tan_radio").prop("checked", false);
                $("#pan_radio").prop("checked", true);
                $("#pan_div").show();
                $("#tan_div").hide();
            } else if ($(this).val() == "1") {
                $("#pan_radio").prop("checked", false);
                $("#tan_radio").prop("checked", true);
                $("#pan_div").hide();
                $("#tan_div").show();
            }
        });

        // PAN validation
        id = "<?php if (isset($_GET['id'])) {
                    echo mysqli_real_escape_string($con, $_GET['id']);
                } else {
                    echo '';
                } ?>";
        $("#pan_input").on("blur", function() {
            const panVal = $(this).val().trim().toUpperCase();
            if (panVal !== "" && !panRegex.test(panVal)) {
                $('#pan_msg').html('Invalid PAN format (e.g. ABCDE1234F)');
                $("#pan_error").show().delay(4000).fadeOut();
                $(this).css("border", "1px solid #ec1313").delay(4000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
            } else if (panVal !== "" && panRegex.test(panVal)) {
                $.ajax({
                    url: 'check_pan_tan.php',
                    type: 'POST',
                    data: {
                        pan: panVal,
                        id: id,
                    },
                    success: function(response) {
                        if (parseInt(response) === 1) {
                            $('#pan_msg').html('This PAN number is already registered.');
                            $("#pan_error").show().delay(4000).fadeOut();
                            $("#pan_input").css("border", "1px solid #ec1313").delay(4000).queue(function(next) {
                                $(this).css("border", "");
                                next();
                            });
                            setTimeout(function() {
                                $("#pan_input").val('');
                            }, 6000);
                            $("#crdtsbmt").prop("disabled", true);
                        } else {
                            $("#crdtsbmt").prop("disabled", false);
                            $('#pan_error').hide();
                        }
                    },
                    error: function() {
                        console.error('Error checking PAN uniqueness.');
                        $("#crdtsbmt").prop("disabled", false); // Enable button on error
                    }
                });
            } else {
                $('#pan_error').hide();
            }
        });
        // TAN validation
        $("#tan_input").on("blur", function() {
            const tanVal = $(this).val().trim().toUpperCase();
            if (tanVal !== "" && !tanRegex.test(tanVal)) {
                $('#tan_msg').html('Invalid TAN format (e.g. BLRP12345G)');
                $("#tan_error").show().delay(4000).fadeOut();
                $(this).css("border", "1px solid #ec1313").delay(4000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
            } else if (tanVal !== "" && tanRegex.test(tanVal)) {
                $.ajax({
                    url: 'check_pan_tan.php',
                    type: 'POST',
                    data: {
                        pan: tanVal,
                        id: id,
                    },
                    success: function(response) {
                        if (parseInt(response) === 1) {
                            $('#tan_msg').html('This TAN number is already registered.');
                            $("#tan_error").show().delay(4000).fadeOut();
                            $("#tan_input").css("border", "1px solid #ec1313").delay(4000).queue(function(next) {
                                $(this).css("border", "");
                                next();
                            });
                            setTimeout(function() {
                                $("#tan_input").val('');
                            }, 6000);
                            $("#crdtsbmt").prop("disabled", true);
                        } else {
                            $("#crdtsbmt").prop("disabled", false);
                            $('#pan_error').hide();
                        }
                    },
                    error: function() {
                        console.error('Error checking PAN uniqueness.');
                        $("#crdtsbmt").prop("disabled", false); // Enable button on error
                    }
                });
            } else {
                $('#tan_error').hide();
            }
        });
        // For Duplicate Gst No.
        $("#principal_gst").on("blur", function() {
            const gstNo = $(this).val().trim().toUpperCase();
            const gstTreatment = $("#gst_treatment").val();
            if (gstTreatment === 'Registered Business - Regular' || gstTreatment === 'Registered Business - Composition') {
                if (gstNo !== "" && !gstRegex.test(gstNo)) {
                    $('#principal_gst_msg').html('Invalid GST format (e.g. 27ABCDE1234F1Z5)');
                    $("#principal_gst_error").show().delay(4000).fadeOut();
                    $(this).css("border", "1px solid #ec1313")
                        .delay(4000)
                        .queue(function(next) {
                            $(this).css("border", "");
                            next();
                        });
                    return;
                }
            }
            if (gstNo !== "") {
                $.ajax({
                    url: 'check_pan_tan.php',
                    type: 'POST',
                    data: {
                        gstNo: gstNo,
                        id: id
                    },
                    success: function(response) {
                        if (parseInt(response) === 1) {

                            $('#principal_gst_msg').html('This GST number is already registered.');
                            $("#principal_gst_error").show().delay(4000).fadeOut();

                            $("#principal_gst").css("border", "1px solid #ec1313")
                                .delay(4000)
                                .queue(function(next) {
                                    $(this).css("border", "");
                                    next();
                                });
                            setTimeout(function() {
                                $("#principal_gst").val('');
                            }, 6000);
                            $("#crdtsbmt").prop("disabled", true);
                        } else {
                            $("#crdtsbmt").prop("disabled", false);
                            $('#principal_gst_error').hide();
                        }
                    },
                    error: function() {
                        console.error('Error checking GST uniqueness.');
                        $("#crdtsbmt").prop("disabled", false);
                    }
                });
            }
        })
        // To convert PAN and TAN to uppercase
        $(".upperCase").on("input", function() {
            this.value = this.value.toUpperCase();
        });
        // To allow only numbers in contact fields
        $(".number").on("input", function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $('.attmt').on('change', function() {
            const file = this.files[0];

            if (!file) return;

            const validTypes = [
                // Images
                'image/jpeg',
                'image/png',

                // PDF
                'application/pdf',

                // Excel
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                // Word
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];

            const fileName = file.name.toLowerCase();

            const validExtensions = [
                '.jpg', '.jpeg', '.png',
                '.pdf',
                '.xls', '.xlsx',
                '.doc', '.docx'
            ];

            const isValidType = validTypes.includes(file.type);
            const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

            if (!isValidType || !isValidExtension) {
                alert('Only JPG, PNG, PDF, Excel, and Word files are allowed.');
                $(this).val(''); // reset input
            }
        });
    });
</script>