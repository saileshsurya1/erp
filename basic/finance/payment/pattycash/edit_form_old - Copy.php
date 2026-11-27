<?php 
  require_once('../../../auth.php'); 
  require_once('../../../config.php'); 
  require_once('../../../new_header.php'); 
  include_once('../../../approvalmatrixfunction.php');
  include_once "../../../erp_reports/all_activity/function.php";   
  include_once("get_head_list.php"); 
  include('../../../workflownotif.php');
  include('../supplierPayment/modelsForDetailsViewPage.php');

    include("vendorajx.php");
    include("supplierajax.php");
    include("transportajax.php");
    include("debtorajax.php");
    include("empajax.php");

  //require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');

$id              = $_GET['id'];
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "PettyCash Request";
$sub_sub_module2 = "";
$sessionid       = $_SESSION['ERP_SESS_ID'];


////////////////////////////////////////////////////////////
// Fetch main employee and clearance data
$result = mysqli_query($con, "SELECT x.*, o.organisation,pr.pname,sp.spname,fp.bank_branch,fp.acc_name,fp.acc_type
                        FROM 
                            fin_patty_cash_request x  
                        LEFT JOIN 
                            fin_patty_cash fp ON fp.acc_number = x.patty_acc_number                 
                        LEFT JOIN 
                            mstr_emp y ON x.created_by = y.id
                        
                        LEFT JOIN 
                            prj_project pr ON x.prj_id = pr.id 
                        LEFT JOIN 
                            prj_subproject sp ON x.subprj_id = sp.id                       
                        LEFT JOIN 
                            prj_organisation o ON x.org_id = o.id                        
                        WHERE 
                            x.id = '$id'" );

$fetch                = mysqli_fetch_object($result);
$employee_code        = !empty($fetch->employee_code) ? $fetch->employee_code : '';
$request_by_raw       = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$request_by           = strip_tags($request_by_raw);

//=============================================
$patty_operator = "Not Available";
if (!empty($fetch->patty_operator)) {
    $operatorIds = explode(',', $fetch->patty_operator);
    $operatorList = [];
    foreach ($operatorIds as $index => $empId) {
        $empId = trim($empId);
        if (!empty($empId)) {
            $empDetails = getAllemployeedetails($con, $empId);

            if (!empty($empDetails)) {
                $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
            }
        }
    }
    if (!empty($operatorList)) {
        $patty_operator = implode('<br>', $operatorList);
    }
}
//================================================
$account_operator_name = '';
if (!empty($fetch->acc_oper)) {
    $operatorIds = explode(',', $fetch->acc_oper);
    $operatorList = [];
    foreach ($operatorIds as $index => $empId) {
        $empId = trim($empId);
        if (!empty($empId)) {
            $empDetails = getAllemployeedetails($con, $empId);

            if (!empty($empDetails)) {
                $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
            }
        }
    }
    $account_operator_name = implode("\n", $operatorList);
}
//================================================

$request_date         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d', strtotime($fetch->created_on)): '';
$patty_acc_number     = !empty($fetch->patty_acc_number) ? $fetch->patty_acc_number : '';
$amount_type          = !empty($fetch->amount_type) ? $fetch->amount_type : '';
$payment_request_for  = !empty($fetch->payment_request_for) ? $fetch->payment_request_for : '';
$payment_type         = !empty($fetch->payment_type) ? $fetch->payment_type : '';
$organisation         = !empty($fetch->organisation) ? $fetch->organisation : '';
$pname                = !empty($fetch->pname) ? $fetch->pname : '';
$spname               = !empty($fetch->spname) ? $fetch->spname : '';
$project_id           = !empty($fetch->prj_id) ? $fetch->prj_id    : '';
$subproject_id        = !empty($fetch->subprj_id) ? $fetch->subprj_id : '';
$bank_branch          = !empty($fetch->bank_branch) ? $fetch->bank_branch : '';
$acc_name             = !empty($fetch->acc_name) ? $fetch->acc_name : '';
$patty_maxlimit       = !empty($fetch->patty_maxlimit) ? $fetch->patty_maxlimit : '';
$acc_type             = !empty($fetch->acc_type) ? $fetch->acc_type : '';
$req_amount           = !empty($fetch->req_amount) ? $fetch->req_amount : '';
$old_payment_snap     = !empty($fetch->payment_snap) ? $fetch->payment_snap : '';
$old_telegram_attch   = !empty($fetch->telegram_attchment) ? $fetch->telegram_attchment : '';
$old_other_attch      = !empty($fetch->other_attchmnet) ? $fetch->other_attchmnet : '';
$unique_id            = !empty($fetch->unique_id) ? $fetch->unique_id : '';
$old_appr_status       = (int)$fetch->patty_pay_appr_status;



$acc_type_text = '';
if ($acc_type == '1') {
    $acc_type_text = 'Bank';
} elseif ($acc_type == '2') {
    $acc_type_text = 'Working Capital';
} else {
    $acc_type_text = 'Not Available';
}

    // $inprocess_amount = 0;
    // $available_balance = 0;

    // if (!empty($patty_acc_number)) {

    //     //  In-process = other pending requests ONLY
    //     $qryIn = mysqli_query($con, "SELECT IFNULL(SUM(req_amount), 0) AS inprocess_amount
    //         FROM fin_patty_cash_request
    //         WHERE patty_acc_number = '$patty_acc_number'
    //         AND patty_pay_appr_status NOT IN (6)  
    //         AND id != '$id'");

    //     $rowIn = mysqli_fetch_assoc($qryIn);
    //     $inprocess_amount = (float)$rowIn['inprocess_amount'];

    //     //  Available balance (optional but correct)
    //     $available_balance = (float)$patty_maxlimit - $inprocess_amount;
    //     if ($available_balance < 0) {
    //         $available_balance = 0;
    //     }
    // }

////////////////////////////////////////////////////////////
// Edit Mode
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$editMode = ($id > 0);

// $readonlyProject = $editMode ? 'disabled' : '';
// $readonlySubProject = $editMode ? 'disabled' : '';


/////////////////////////// Insert Block///////////////////////////////////

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    mysqli_begin_transaction($con);

    $pattycash_reqfor   = isset($_POST['pattycash_reqfor']) ? (int)$_POST['pattycash_reqfor'] : 0;
    $payment_type       = isset($_POST['payment_type']) ? (int)$_POST['payment_type'] : 0;
    $org_id             = isset($_POST['org_id']) ? (int)$_POST['org_id'] : 0;
    $prj_id             = isset($_POST['project']) ? (int)$_POST['project'] : 0;
    $sub_id             = isset($_POST['subproject']) ? (int)$_POST['subproject'] : 0;
    $head               = isset($_POST['othrhead']) ? (int)$_POST['othrhead'] : 0;
    $patty_operator     = mysqli_real_escape_string($con, $_POST['patty_operator_id']);
    $max_limit          = isset($_POST['max_limit']) ? (int)$_POST['max_limit'] : 0;
    $payment_creditor   = isset($_POST['payment_creditor']) ? (int)$_POST['payment_creditor'] : 0;
    $patty_acc_number   = isset($_POST['account_id']) ? mysqli_real_escape_string($con, $_POST['account_id']) : '';
    $req_amount         = isset($_POST['reqAmnt'])? mysqli_real_escape_string($con, $_POST['reqAmnt']): '0.00';
    $inprocess_amount   = isset($_POST['hid_inprocess_amount'])? mysqli_real_escape_string($con, $_POST['hid_inprocess_amount']): '0.00';
    $available_balance  = isset($_POST['hid_available_balance'])? mysqli_real_escape_string($con, $_POST['hid_available_balance']): '0.00';
    $approved_amount    = isset($_POST['hid_approved_amount'])? mysqli_real_escape_string($con, $_POST['hid_approved_amount']): '0.00';
    $remark_msg             = isset($_POST['remark']) ? mysqli_real_escape_string($con, $_POST['remark']) : '';
    $created_by         = $_SESSION['ERP_SESS_ID'];
    
      $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
      $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
      $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
      $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
      $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
      $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
      
        if ($req_amount > $subprj_Incvalue) {
            $validation_msg = "While the request processed the requested amount ($req_amount) exceeds the balance amount ($subprj_Incvalue). ";
        } else {
            $validation_msg = "While the request processed the requested amount ($req_amount) does not exceed the balance amount ($subprj_Incvalue). ";
        }
        
        
        $remark = $remark_msg . ' | ' . $validation_msg;

    /* ================= BACKEND VALIDATION ================= */
        if ($org_id <= 0) {
            throw new Exception('Please select an Organisation.');
        }

        if ($prj_id <= 0) {
            throw new Exception('Please select a Project.');
        }

        if ($sub_id <= 0) {
            throw new Exception('Please select a Sub Project.');
        }
    //==============================

    // ================= ATTACHMENT HANDLING (EDIT SAFE) =================

        $telegram_attchment = $old_telegram_attch;
        $other_attchmnet = $old_other_attch;

        $uploadPath = "uploads/";
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        function uploadFile($fileKey, $oldFile, $uploadPath) {
            if (!empty($_FILES[$fileKey]['name'])) {
                $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\._-]/', '_', $_FILES[$fileKey]['name']);
                $target = $uploadPath . $fileName;

                if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $target)) {
                    // Optional: delete old file
                    if (!empty($oldFile) && file_exists($uploadPath . $oldFile)) {
                        unlink($uploadPath . $oldFile);
                    }
                    return $fileName;
                }
            }
            return $oldFile; // keep old if no new upload
        }

        // Upload each attachment
        $telegram_attchment = uploadFile('telegram_attchment', $old_telegram_attch, $uploadPath);
        $other_attchmnet    = uploadFile('other_attchmnet', $old_other_attch, $uploadPath);

 

    // update Mode
    // ================= EDIT MODE =================
    if ($editMode) {

        $updateSql = "UPDATE fin_patty_cash_request SET
                payment_request_for = '$pattycash_reqfor',
                payment_type         = '$payment_type', 
                patty_acc_number     = '$patty_acc_number',               
                prj_id               = '$prj_id',
                subprj_id            = '$sub_id',
                org_id               = '$org_id',               
                head                 = '$head',
                payment_creditor     = '$payment_creditor',
                patty_operator       = '$patty_operator',
                patty_maxlimit       = '$max_limit',
                req_amount           = '$req_amount',
                inprocess_amount     = '$inprocess_amount',
                available_balance    = '$available_balance',
                approved_amount      = '$approved_amount',
                telegram_attchment   = '$telegram_attchment',
                other_attchmnet      = '$other_attchmnet',
                remark               = '$remark',
                created_by           = '$created_by',
                created_on           = NOW(),
                subprj_value         = '$subprj_value',
                SprjCrL              = '$SprjCrL',
                SprjCrLId            = '$SprjCrLId',
                sprjDRCRbalance      = '$sprjDRCRbalance',
                totInprcesAmntSubprjwise = '$totInprcesAmntSubprjwise',
                subprj_Incvalue      = '$subprj_Incvalue'
            WHERE id = '$id'";

        if (!mysqli_query($con, $updateSql)) {
            throw new Exception('Failed to update Petty Cash request.');
        }

        $main_id =$id;


        /////////////////////////////////////////////////////////////
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
        $menuid          = getMenuById($con,$page_url);
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = getdateformat($con); //D-M-Y
        $table           = "fin_patty_cash_request_approval";
        $fieldname       = "patty_pay_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $prj_id;
        $subproj_id      = $sub_id;
        $organization_id = $org_id;
        $request_amount  = $req_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";

        $group_q      = mysqli_query($con, "SELECT group_id FROM fin_patty_cash_request_approval WHERE id = '$refid'");
        $group_row    = mysqli_fetch_object($group_q);
        $group_id     = $group_row->group_id;
        $group_id_nm  = "group_id";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                
        $notificationmsg = "Petty Cash Request Upload request for (Request No: ".$unique_id.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $ip_address      = $_SERVER['REMOTE_ADDR']; 

        mysqli_query($con, "UPDATE fin_patty_cash_request_approval SET `appr_status`='94' WHERE `patty_pay_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");          
        mysqli_query($con, "UPDATE fin_patty_cash_request SET patty_pay_stageno = '0',patty_pay_appr_status='0',patty_pay_approve_by='' WHERE id='$main_id'");

        $stage_remark = ($old_appr_status == 0) ? 'Updated' : 'Recheck Updated';

        mysqli_query($con, "INSERT INTO `fin_patty_cash_request_approval`(`patty_pay_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`) VALUES ('$main_id','$sessionid','0','0','$remark_msg','$stage_remark','$created_on','$ip_address')");      
        saveNotice($con, $main_id, "Petty Cash Request Upload  Details", '',"finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Updated"; 
        $$module_dtls = "finance/payment/pattycash/patty_payment_view.php?id=" . $main_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        
        ///////////////////////////////////
        mysqli_commit($con);
        echo "
        <script>
        swal({
            title: 'Success!',
            text: 'Petty Cash request updated successfully.',
            type: 'success'
        }, function() {
            window.location.href = 'pattycash_payment_list.php?lo_type=my';
        });
        </script>";
        exit;
    }

    
  }catch (Exception $e) {
    // Outer catch for any unexpected errors in the POST request
    mysqli_rollback($con);
    echo "
    <script>
    swal({
        title: 'Critical Error!',
        text: '".addslashes($e->getMessage())."',
        type: 'error'
    }, function() {
        history.back();
    });
    </script>";
    exit;
  }
}
  //get the head name
  function getHeadDropdown($con, $head = '') {
    $options = "<option value=''>-- Select Head --</option>";

    $query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status = '1' 
                AND lnkwith != 'Indivisual' AND lnkwith != '' ORDER BY subtypenm ASC";

    $result = mysqli_query($con, $query);

    while ($row = mysqli_fetch_object($result)) {
        $selected = ($row->id == $head) ? 'selected' : '';
        $options .= "<option value='{$row->id}' {$selected}>{$row->subtypenm}</option>";
    }
    return $options;
}
?>
<style>
.swal-bold-text{
    font-weight: bold;
    font-size: 16px;
    color: #333; 
}
.swal-title-red {
    font-weight: bold;
    font-size: 18px;
    color: red;
}
.header-content {
    flex-grow: 1;
    text-align: center;
}
.header-content h4, .header-content h5 {
    margin: 0;
    line-height: 1.2;
}
.required-star {
    color: red;
    margin-left: 3px;
    font-weight: bold;
    font-size: 16px;
}

.form-header {
    position: relative;           
    padding: 12px;      
    background: #f8f9fa;          
    border-radius: 0.375rem;
    background: linear-gradient(90deg, #e8f5e9 0%, #d0f0d0 100%);
     box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}
.back-btn {
    position: absolute;
    top: 50%;
    right: 1rem;
    transform: translateY(-50%);
     color: #007bff;
    text-decoration: none;
    z-index: 10;
}
.form-header-title {
    font-weight: bold;
    font-size: 20px;
    color: #155724;
    letter-spacing: 0.5px;
}
.current-file {
    display: block;
    margin-top: 4px;
    font-size: 10px;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}

.current-file a {
    color: #0d6efd; 
    font-weight: 600;
    text-decoration: none;
}

.current-file a:hover {
    text-decoration: underline;
}

.is-invalid {
    border: 1.5px solid #dc3545 !important;
    background-color: #f8d7da !important;
}

.select2-container--default .select2-selection--single.is-invalid {
    border: 1.5px solid #dc3545 !important;
    background-color: #f8d7da !important;
}
.account-box {
    border: 1px solid #dee2e6;
    background: #f8f9fa;
    border-radius: 6px;
    padding: 12px 16px;
}

.account-box .account-value {
    font-weight: 600;
    color:blue;
    letter-spacing: 0.5px;
}
.textb{
    color:blue;
    font-weight: bold;
}

</style>
<title>PettyCash: Suryam</title>
<div id="page-wrapper" class="container-fluid mt-4">
  <form name="form" id="formsubmit" method="post" enctype="multipart/form-data">

    <!--  Header -->
   <section class="top-sec mb-4">
    <div class="form-header text-center rounded p-1">
        <h4 class="form-header-title mb-0"></i>Edit PettyCash Form</h4>
        <a href="#" onclick="location.href = document.referrer; return false;" aria-label="Go back to previous page" class="back-btn"><i class="fa-duotone fa-square-left fa-2x"></i></a>
      </div>
    </section>
    <div class="panel">
      <div class="panel-body">
        <div class="row">
            <div class="col-lg-3 col-sm-6 divFildPCl">
                <label class="required-label">Request Date<span class="required-star">*</span></label>
                <input type="text" class="form-control" name="request_date" value="<?php echo date('d-m-Y'); ?>"  readonly>
            </div>
            <div class="col-lg-3 col-sm-6 divFildPCl">
                <label class="required-label">Request By<span class="required-star">*</span></label>
                <input type="text" class="form-control"  name="request_by_display" value="<?php echo $request_by ?>"  readonly>
            </div>
            <div class="col-lg-3 col-sm-6 divFildPCl">
                <label class="required-label">Employee Code<span class="required-star">*</span></label>
                <input type="text" class="form-control"  name="employee_code_display" value="<?php echo $employee_code; ?>"  readonly>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Payment Req. For<span class="required-star">*</span></label>
                <select class="form-control select2" name="pattycash_reqfor" id="pattycash_reqfor" required>
                    <option value="">--- Select ---</option>
                    <option value="1" <?php echo ($payment_request_for == '1') ? 'selected' : ''; ?>> Petty Cash</option>
                </select>
            </div>
        </div>
        <!-- ROW 1 -->
        <div class="row">           
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Payment Type<span class="required-star">*</span></label>
                <select class="form-control select2" name="payment_type" id="payment_type" required>
                    <option value="">--- Select ---</option>
                    <option value="1" <?php echo ($payment_type == '1') ? 'selected' : ''; ?>>Normal </option>
                </select>
            </div>
             <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                <label class="required-label">Petty Cash Account Number<span class="required-star">*</span></label>
                <select name="account_id" id="account_id" class="form-control select2">
                    <option value="">-- Select Account Number --</option>
                    <?php
                        $approvedAccounts = [];
                        $sql = "SELECT DISTINCT pc.acc_number FROM fin_patty_cash pc INNER JOIN fin_patty_cash_approval pca 
                                ON pca.patty_id = pc.id WHERE pca.appr_status = '1' 
                                AND FIND_IN_SET('$sessionid', pc.acc_operator_name) > 0  
                                ORDER BY pc.acc_number ASC";
                        $res = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($res)) {
                            $approvedAccounts[] = $row['acc_number'];
                            $selected = ($row['acc_number'] == $patty_acc_number) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($row['acc_number']) . '" ' . $selected . '>'
                                . htmlspecialchars($row['acc_number']) .
                                '</option>';
                        }
                        if (!empty($patty_acc_number) && !in_array($patty_acc_number, $approvedAccounts)) {
                            echo '<option value="' . htmlspecialchars($patty_acc_number) . '" selected>
                                    ' . htmlspecialchars($patty_acc_number) . ' (Previously Selected)
                                </option>';
                        }
                    ?>
                </select>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Organisation <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="organisation" value="<?php echo htmlspecialchars($organisation); ?>" readonly>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                <label for="project" class="required-label">
                    Project<span class="required-star">*</span>
                </label>
                <select name="project" id="project" class="form-control select2">
                    <option value="">Pick A Project</option>
                    <?php
                    $query = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE status = '1' ORDER BY pname ASC");
                    while ($row = mysqli_fetch_assoc($query)) {
                        $selected = ($project_id == $row['id']) ? "selected" : "";
                        echo '<option value="'.$row['id'].'" '.$selected.'>'
                            .htmlspecialchars($row['pname']).
                            '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        <!-- ROW 2 -->
        <div class="row">         
            <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                <label for="subproject" class="required-label">Sub Project<span class="required-star">*</span></label>
                <select name="subproject" id="subproject" class="form-control select2" <?php echo $readonlySubProject; ?>>
                    <option value="">Pick A Sub Project</option>
                    <?php if ($subproject_id && $spname): ?>
                        <option value="<?php echo $subproject_id; ?>" selected>
                            <?php echo htmlspecialchars($spname); ?>
                        </option>
                    <?php endif; ?>
                </select>               
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                <label for="othrhead" class="required-label">Head<span class="required-star">*</span></label>
                <select class="form-control select2" name="othrhead" id="othrhead">
                <?php echo getHeadDropdown($con, $fetch->head); ?>
                </select>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Payment Credited To<span class="required-star">*</span></label>
                <select class="form-control select2" id="credit_to" name="payment_creditor">
                    <option value="">--- Select ---</option>
                </select>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Account Name<span class="required-star">*</span></label>
                <input type="text" class="form-control" id="account_name" value="<?php echo htmlspecialchars($acc_name); ?>" readonly>
            </div>       
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label id="lblCreditLimit">Credit Limit</label>
                    <div id="creditLimitContainer">                               
                    </div>
                </div>
            </div>   
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label id="lblDrCr">Debit/Credit Balance</label>
                    <div id="drcrContainer">                            
                    </div>
                </div>
            </div>                     
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label id="lblInprocess">Inprocess Amount </label>
                    <div id="inprocessContainer">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                <div class="form-group">
                    <label id="lblBalance">Available Balance </label>
                    <div  id="balanceContainer">
                    </div>
                    <div class="col-md-12" id="errorvendbal" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="vendbalmmsg"></strong>
                    </div>
                </div>
            </div>
        </div>
        <!--  Row 4 -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Value </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                    </div>
                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                    </div>
                </div>
            </div>          
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                    </div>
                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                    </div>
                </div>
            </div>          
            <!--  -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
            </div>
        </div>
        <!-- ROW 3 -->
        <div class="row">
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Bank & Branch<span class="required-star">*</span></label>
                <input type="text" class="form-control" id="bank_branch" value="<?php echo htmlspecialchars($bank_branch); ?>" readonly>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Account Type<span class="required-star">*</span></label>
                <input type="text" class="form-control" id="acc_type" value="<?php echo htmlspecialchars($acc_type_text); ?>" readonly>
            </div>
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">HOCP Name<span class="required-star">*</span></label>
                <textarea class="form-control" id="acc_operator"  name="patty_operator" rows="4" readonly
                    style="resize:none;"><?php echo htmlspecialchars(str_replace('<br>', "\n", $patty_operator)); ?></textarea>
            </div>
             <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Account Operator Name<span class="required-star">*</span></label>
                <textarea class="form-control" id="accoperator"  name="acc_operator" rows="4" readonly style="resize:none;"><?php echo htmlspecialchars(str_replace('<br>', "\n", $account_operator_name)); ?></textarea>
            </div>
        </div>
        <!-- ROW 4 -->
        <div class="row">  
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Max Transaction Limit(Per Transaction)<span class="required-star">*</span></label>
                <input type="text" class="form-control" id="max_limit" name="max_limit" value="<?php echo htmlspecialchars($patty_maxlimit); ?>" readonly>
            </div>         
            <div class="col-lg-3 col-sm-6 form-group">
                <label class="required-label">Request Amount<span class="required-star">*</span></label>
                <input type="text" class="form-control" id="reqAmnt" name="reqAmnt" value="<?php echo htmlspecialchars($req_amount); ?>">
            </div>
            <div class="col-lg-3 col-sm-6 form-group  position-relative">
                <label class="required-label">Telegram Approval Attachment<span class="required-star">*</span></label>
                <input type="file" class="form-control" id="telegram_attchment" name="telegram_attchment" accept=".jpg, .jpeg, .png">
                <?php if (!empty($old_telegram_attch)): ?>
                    <small class="d-block mt-1 text-dark">
                        <strong class="text-dark">Current File:</strong>                       
                        <a href="uploads/<?php echo htmlspecialchars($old_telegram_attch); ?>"
                        target="_blank" class="text-primary fw-bold" style="font-size: 10px; line-height: 1.4;">
                            <?php echo htmlspecialchars($old_telegram_attch); ?>
                        </a>
                    </small>
                <?php endif; ?>
            </div> 
             <div class="col-lg-3 col-sm-6 form-group">
                <label>Other Attachment</label>
                <input type="file" class="form-control" id="other_attchmnet" name="other_attchmnet" accept=".jpg, .jpeg, .png">
                <?php if (!empty($old_other_attch)): ?>
                    <small class="d-block mt-1 text-dark">
                        <strong class="text-dark">Current File:</strong>
                        <a href="uploads/<?php echo htmlspecialchars($old_other_attch); ?>"
                        target="_blank"
                        class="text-primary fw-bold"
                        style="font-size: 10px; line-height: 1.4;">
                            <?php echo htmlspecialchars($old_other_attch); ?>
                        </a>
                    </small>
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6 form-group">
                <label>Remark<span class="required-star">*</span></label>
                <textarea class="form-control" rows="2"  name="remark"></textarea>
            </div>
        </div>
        <!-- ROW 5 -->
        <div class="row">  
            <input type="hidden" id="operator_id" name="acc_operator_id"  value="<?php echo htmlspecialchars($fetch->acc_oper); ?>">
            <input type="hidden" id="acc_operator_id" name="patty_operator_id"  value="<?php echo htmlspecialchars($fetch->patty_operator); ?>">
            <input type="hidden" id="org_id" name="org_id" value="<?php echo $fetch->org_id ?>">
            <input type="hidden" name="project" id="project_id_display" value="<?php echo $fetch->prj_id ?>" >
            <input type="hidden" name="subproject" id="subproject_id_display" value="<?php echo $fetch->subprj_id ?>">
            <input type="hidden" name="request_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
            <input type="hidden" name="request_date" value="<?php echo date('Y-m-d'); ?>">
            <input type="hidden" name="employee_code" value="<?php echo $employee_code; ?>">
            <input type="hidden" id="edit_creditor" value="<?php echo $fetch->payment_creditor; ?>">
            <!-- <input type="hidden" id="available_balance_for_validation" name="available_balance_for_validation" value="<?php// echo number_format($available_balance, 2, '.', ''); ?>">
            <input type="hidden" id="hid_inprocess_amount" name="hid_inprocess_amount" value="<?php// echo (float)$inprocess_amount; ?>">
            <input type="hidden" id="hid_available_balance" name="hid_available_balance" value="<?php// echo (float)$available_balance; ?>">
            <input type="hidden" id="hid_approved_amount" name="hid_approved_amount" value="<?php// echo (float)$used_amount; ?>"> -->
            <input type="hidden" name="prid" id = "prid" value="<?php echo $_GET['id']; ?>">
        </div>
      </div>
    </div>
    <!--  Submit Button -->
    <div class="text-right mb-4">
      <button type="button" id="submitBtn" class="btn btn-success">
        <?php echo $editMode ? 'Update' : 'Submit'; ?>
      </button>
    </div>
  </form>
</div>
<!------------------------------>
<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function loadHeadContainers() {
    let headId = $("#othrhead").val();
    let headName = $("#othrhead option:selected").text().trim().toUpperCase();
    // Change Labels
    $("#lblCreditLimit").text("Credit Limit (" + headName + ")");
    $("#lblDrCr").text("Debit/Credit Balance (" + headName + ")");
    $("#lblInprocess").text("Inprocess Amount (" + headName + ")");
    $("#lblBalance").text("Available Balance (" + headName + ")");
    // Clear Existing Containers
    $("#creditLimitContainer").empty();
    $("#drcrContainer").empty();
    $("#inprocessContainer").empty();
    $("#balanceContainer").empty();

    if (headName == "WORK VENDOR") {
        $("#inprocessContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="totInprocessVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                <input type="hidden" name="pendingtoApprove" id="pendingtoApprove">
                <input type="hidden" name="pendingtoAsign" id="pendingtoAsign">
                <input type="hidden" name="bankimport" id="bankimport">
                <input type="hidden" name="AdjPending" id="AdjPending">
                <input type="hidden" name="JrnlExpPending" id="JrnlExpPending">
                <input type="hidden" name="directDbitJoL" id="directDbitJoL">
            </div>
        `);
        $("#creditLimitContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" name="vndCrlimitValueSW" id="vndCrlimitValueSW" class="form-control pointer-cursor" onclick="extractDetails(1, 'Vcrlimit')" data-toggle="modal" data-target="#myModal2" readonly>
                <input type="hidden" name="vndCrlimitValue" id="vndCrlimitValue">
                <input type="hidden" name="VendorcrlimitID" id="VendorcrlimitID">
            </div>
        `);
        $("#drcrContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control pointer-cursor" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly onclick="showvendorledger()">
                <input type="hidden" name="dtcrbal" id="vdt_cr_bal">
            </div>
        `);
        $("#balanceContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="hidden" class="form-control" name="balance_vend" id="balance_vend" placeholder="0.00" readonly>
                <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
            </div>
        `);
    }
    else if (headName == "MATERIAL SUPPLIER") {
        $("#creditLimitContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="crlim" id="crlim" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(1, 'suplrCreditLimit_dtls')">
                <input type="hidden" name="Suplrcrlim" id="Suplrcrlim">
                <input type="hidden" name="suplr_ovralid" id="suplr_ovralid">
            </div>
        `);
        $("#drcrContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="dcbal" id="dcbal" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2"onclick="showSupplierledger()">
                <input type="hidden" name="suplr_dcbal" id="suplr_dcbal">
            </div>
        `);
        $("#inprocessContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="inprocessAmntS" id="inprocessAmntS" placeholder="0.00" autocomplete="off" readonly onclick="detialmodels(3, 'detailsView')" data-toggle="modal" data-target="#myModal2">
                <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
            </div>
        `);
        $("#balanceContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
    }
    else if (headName == "TRANSPORTER") {
        $("#creditLimitContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" name="cr_lmt" id="crlim" class="form-control pointer-cursor" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(1, 'trnsCreditLimit_dtls')">
                <input type="hidden" name="Trnsprtcrlim" id="Trnsprtcrlim">
                <input type="hidden" name="Trnsprt_crlmtid" id="trnsid">
            </div>
        `);
        $("#drcrContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" name="dt_cr_bal" id="trandt_cr_bal" class="form-control pointer-cursor" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="showtransporterledger()">
                <input type="hidden" name="trnsprt_dcbal" id="trnsprt_dcbal">
            </div>
        `);
        $("#inprocessContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="inprocessAmntT" id="inprocessAmntT" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(3, 'detailsView')">
                <input type="hidden" class="form-control" name="pendingtoAsignT" id="pendingtoAsignT" placeholder="approved but not paied" readonly>
                <input type="hidden" class="form-control" name="pendingtoApproveT" id="pendingtoApproveT" placeholder="Raised  but not approved" readonly>
                <input type="hidden" name="bankimportT" id="bankimportT" value="" class="form-control">
                <input type="hidden" name="inpamST" id="inpamST" value="" class="form-control">
                <input type="hidden" name="adjPenT" id="adjPenT" value="" class="form-control">
                <input type="hidden" name="jrnlExpPenT" id="jrnlExpPenT" value="" class="form-control">
                <input type="hidden" name="DirDbPenT" id="DirDbPenT" value="" class="form-control">
                <input type="hidden" name="chqReqapvednotcnclT" id="chqReqapvednotcnclT" value="" class="form-control">
            </div>
        `);
        $("#balanceContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="balnceAmntTrnsprt" id="balnceAmntTrnsprt" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
    }
    else if ( headName == "EPC DEBTORS" || headName == "MANUFACTURE DEBTORS" || headName == "MEDICAL DEBTOR"){
        $("#creditLimitContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="crdlmt" id="crdlmt" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(1, 'epcCreditLimit_dtls')">
                <input type="hidden" name="epc_crlmtid" id="epc_crlmtid">
            </div>
        `);  
        $("#drcrContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="crdtbal" id="crdtbal" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
        $("#inprocessContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="inprsamt" id="inprsamt" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
        $("#balanceContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="blnce" id="blnce"
                    placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
    }
    else if (headName == "SALARY" || headName == "SALARY & EMPLOYEE WAGES" || headName == "EMPLOYEE ADVANCE" || headName == "MEDICAL ALLOWNCES" || headName == "HOUSE RENT ALLOWNCES" || headName == "SPECIAL ALLOWENCES") {
        $("#creditLimitContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="crdlmt" id="crdlmt" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
        $("#drcrContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="dbtcdtblncchk" id="dbtcdtblncchk" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal" onclick="showempledger()">
                <input type="hidden" name="dbtcdtblnc" id="dbtcdtblnc">
            </div>
        `);
        $("#inprocessContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control pointer-cursor" name="inprogamnt" id="inprogamnt" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal"
                    <?php if (isset($_GET['id'])) { ?>
                        onclick="edtshowinprocessrcd('', 'alledInprocessDetails')"
                    <?php } else { ?>
                        onclick="showinprocessrcd('', 'allInprocessDetails')"
                    <?php } ?>>                
                <input type="hidden" name="pendingtoApprove" id="pendingtoApprove">
                <input type="hidden" name="bankimport" id="bankimport">
                <input type="hidden" name="pendingtoAsignDtls" id="pendingtoAsignDtls">
            </div>
        `);
        $("#balanceContainer").html(`
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="avalamnt" id="avalamnt" placeholder="0.00" autocomplete="off" readonly>
            </div>
        `);
    }
    if (headId != "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
            type: "POST",
            data: {othrhead: headId},
            success: function (response) {
                $("#credit_to").html(response);
                $("#credit_to").trigger("change.select2");
                // Edit page selected creditor
                var selectedCreditor = $("#edit_creditor").val();
                if (selectedCreditor != "") {
                    $("#credit_to").val(selectedCreditor).trigger("change");
                }
            },
            error: function () {
                $("#credit_to").html("<option value=''>Error loading payee list</option>");
            }
        });
    } else {
        $("#credit_to").html("<option value=''>--- Select ---</option>");
    }
}
$(document).ready(function () {
    $('.select2').select2();
    // Edit page - load containers immediately
    loadHeadContainers();
    // Change Head
    $("#othrhead").on("change", function () {
        loadHeadContainers();
    });
});

document.getElementById('reqAmnt').addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1'); 
    });
var editProjectId = "<?php echo $project_id; ?>";
var editSubProjectId = "<?php echo $subproject_id; ?>";

$(document).ready(function () {
    let payeeLoading = false; // IMPORTANT: declare flag
    $('.select2').select2({ width: '100%' });
    // ================= EDIT MODE AUTO LOAD =================
    if ($('#account_id').val()) {
        $('#account_id').trigger('change');
    }
    // ================= ACCOUNT CHANGE =================
    $('#account_id').on('change', function () {
        let acc = $(this).val();
        if (!acc) return;
        $.ajax({
            url: "fetch_payee_name.php",
            type: "POST",
            dataType: "json",
            data: { account_id: acc },
            success: function (res) {
                $('#account_name').val(res.acc_name);
                $('#bank_branch').val(res.bank_branch);
                $('#acc_type').val(res.acc_type);
                $('#acc_operator').val(res.acc_operator);
                $('#acc_operator_id').val(res.acc_operator_id);
                $('#max_limit').val(res.max_limit);
                $('#organisation').val(res.organisation);
                $('#org_id').val(res.org_id);
                $("#inprocess_amount").val(res.inprocess_amount);
                $("#available_balance").val(res.available_balance);
                $('#available_balance_for_validation').val(res.available_balance);
                $("#hid_inprocess_amount").val(res.inprocess_amount);
                $("#hid_available_balance").val(res.available_balance);
                $("#hid_approved_amount").val(res.used_amount);
            }
        });
    });
    // ================= LOAD SUB PROJECT =================
    $('#project').on('change', function () {
        let projectId = $(this).val();
        // Always reset subproject first
        $('#subproject').html('<option value="">Pick A Sub Project</option>');
        $('#subproject').val('').trigger('change');
        if (!projectId) return;
        $.ajax({
            url: "fetch_payee_name.php",
            type: "POST",
            data: { project_id: projectId },
            success: function (res) {
                $('#subproject').html(res);
                if (editSubProjectId) {
                    $('#subproject').val(editSubProjectId).trigger('change');
                }
            }
        });
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            data: {
                action: 'getProjectReportValueNew',
                p_id: projectId
            },
            beforeSend: function() {
                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
            },
            type: 'POST',
            success: function(response) {
                $("#Loader").html('');
                // Parse the JSON response
                var parsedResponse = JSON.parse(response);              
                // 1. PROJECT DETAILS (From ProjectDtls array)
                // ==========================================
                $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);
                // 2. THE MAIN TOTALS (From totals array)
                // ==========================================
                // Your A, B, C, D metrics
                $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                // The Overall Balances
                $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);
                // The Dr/Cr Balances
                $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);
                // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);
                // ==========================================
                // 3. DEBUG LEDGER SAVING (For Note 2!)
                // ==========================================
                // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
            }
        });
    });
    $('#project').on('change', function () {
        let projectId = $(this).val();
        $('#project_id_display').val(projectId);
    });
    // When subproject changes
    $('#subproject').on('change', function () {
        let subId = $(this).val();
        $('#subproject_id_display').val(subId);
    });
    // ======= HEAD PRESELECTION =======
    let editHeadId = "<?php echo $fetch->head; ?>"; // Saved head id
    if (editHeadId) {
        $('#othrhead').val(editHeadId).trigger('change.select2');
    }
    // ======= CREDIT TO (PAYEE) PRESELECTION =======
    let editPayeeId = $('#edit_creditor').val(); // Saved payee id
    if (editPayeeId && editHeadId) {
        payeeLoading = true;
        $("#submitBtn").prop('disabled', true);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
            type: "POST",
            data: { othrhead: editHeadId },
            success: function(response) {
                $("#credit_to").html(response);
                $("#credit_to").val(editPayeeId).trigger('change.select2');
            },
            complete: function() {
                payeeLoading = false;
                $("#submitBtn").prop('disabled', false);
            }
        });
    }

    // ======= HEAD CHANGE EVENT =======
    $("#othrhead").change(function() {
        let headId = $(this).val();
        if (!headId) {
            $("#credit_to").html("<option value=''>--- Select ---</option>");
            return;
        }
        payeeLoading = true;
        $("#submitBtn").prop('disabled', true);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
            type: "POST",
            data: { othrhead: headId },
            success: function(response) {
                $("#credit_to").html(response);
                $("#credit_to").val('').trigger('change.select2');
            },
            error: function() {
                $("#credit_to").html("<option value=''>Error loading payee list</option>");
            },
            complete: function() {
                payeeLoading = false;
                $("#submitBtn").prop('disabled', false);
                $("#credit_to").next('.select2-container').find('.select2-selection').removeClass('is-invalid');
            }
        });
    });

});
</script>
<script>
    let isCheckingUTR = false;
    let utrIsUnique = true;
    $('#submitBtn').on('click', function (e) {
    $('input[name="utr_no"]').trigger('blur'); 
    let errors = [];
    // clear old errors
    $('.is-invalid').removeClass('is-invalid');
    function markInvalid(id) {
        $('#' + id).addClass('is-invalid');
        $('#' + id).next('.select2-container').find('.select2-selection').addClass('is-invalid');
    }
    function isEmpty(id) {
        return $('#' + id).val() === null || $('#' + id).val().trim() === '';
    }
    // ===== VALIDATION =====
    if (isEmpty('pattycash_reqfor')) {errors.push('Payment Request For is required'); markInvalid('pattycash_reqfor');
    }
    if (isEmpty('payment_type')) {errors.push('Payment Type is required'); markInvalid('payment_type');
    }
    if (isEmpty('account_id')) {errors.push('Petty Cash Account Number is required'); markInvalid('account_id');
    }
    if (isEmpty('organisation')) {errors.push('Organisation is required'); markInvalid('organisation');
    }
    if (isEmpty('project')) {errors.push('Project is required'); markInvalid('project');
    }
    if (isEmpty('subproject')) {errors.push('Sub Project is required'); markInvalid('subproject');
    }
    if (isEmpty('othrhead')) {errors.push('Head is required'); markInvalid('othrhead');
    }
    if (isEmpty('credit_to')) {errors.push('Payment Credited To is required'); markInvalid('credit_to');
    }
    if (isEmpty('reqAmnt')) {errors.push('Request Amount is required'); markInvalid('reqAmnt');
    } else {
        let reqAmount = parseFloat($('#reqAmnt').val());
        let available_balance_for_validation = parseFloat($('#available_balance_for_validation').val());
        let remaining = available_balance_for_validation.toFixed(2);
        let maxLimitValue = parseFloat($('#max_limit').val()) || 0;
        if (reqAmount <= 0) {errors.push('Request Amount must be greater than 0'); markInvalid('reqAmnt');
        }
        if (reqAmount > maxLimitValue) {
            errors.push(`Request Amount (₹${reqAmount}) cannot exceed the Max Transaction Limit (₹${maxLimitValue})`);
             markInvalid('reqAmnt');
        }

    }
    // ===== IMAGE VALIDATION (Edit Page) =====
    const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
    // Select the file inputs
    let telegramAttach = $('input[name="telegram_attchment"]')[0];
    let otherAttach = $('input[name="other_attchmnet"]')[0];

    // Validate Telegram Approval Attachment (if a new file is chosen)
    if (telegramAttach.files.length > 0) {
        if (!allowedExtensions.exec(telegramAttach.value)) {
            markInvalid('telegram_attchment');
            Swal.fire('Invalid File', 'Telegram Attachment must be an image (JPG or PNG).', 'error');
            return;
        }
    }
    // Validate Other Attachment (if a new file is chosen)
    if (otherAttach.files.length > 0) {
        if (!allowedExtensions.exec(otherAttach.value)) {
            markInvalid('other_attchmnet');
            Swal.fire('Invalid File', 'Other Attachment must be an image (JPG or PNG).', 'error');
            return;
        }
    }
    if ($('textarea[name="remark"]').val().trim() === '') {
        errors.push('Remark is required');
        $('textarea[name="remark"]').addClass('is-invalid');
    }
    // ===== SHOW ERRORS =====
    if (errors.length > 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            html: `
                <ul style="text-align:left; color:#dc3545; font-weight:500; padding-left:20px;">
                    ${errors.map(e => `<li>${e}</li>`).join('')}
                </ul>`,
            confirmButtonText: 'OK'
        });
        return;
    }
    // ===== CONFIRMATION =====
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to update this Petty Cash request?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $('#submitBtn').prop('disabled', true); 
            $('#submitBtn').text('Processing...');  
            $('#formsubmit')[0].submit();
        }
    });
});
$(document).on('input change', 'input, textarea, select', function () {
    $(this).removeClass('is-invalid');
    $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
});
</script>
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>
<script>
    function extractDetails(usrtype, clickedInputField) {
        var p_no = $('#project').val();
        var prid = $("#prid").val();
    
        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subprj_id').val();

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();            
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable2 = $('#subprj_id').val();
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable2 = $('#subprj_id').val();
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
                pageType: prid,
                requestType: "Petty_Cash",
            },

            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    }
                }

            }
        });
    }
    
    function DetailsViewofThis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
            var prid = $("#prid").val();
            var p_no = $('#project').val();
            //alert(splrnm);
            $("#invdtlmodhead3").html(Types);
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: 'DetailsViewofThis',
                    subAction: category,
                    p_no: p_no,
                    pageType: prid,
                    requestType: "Petty_Cash",
                },
                success: function(res) {
                    $("#invdtlmodbdy3").html(res);
                }
            });
    }
    
    $(document).ready(function() {
        var prid = $("#prid").val();
        var prjctid = $("#project").val();
        if(prid){
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                data: { action: "getProjectReportValueNew", p_id: prjctid,pageType: prid,requestType: "Other",},
                
                type: 'POST',
                success: function(response) {
                  $("#Loader").html('');
        
                  // Parse the JSON response
                  var parsedResponse = JSON.parse(response);
        
                  // ==========================================
                  // 1. PROJECT DETAILS (From ProjectDtls array)
                  // ==========================================
                  $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                  $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                  $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                  $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);
        
                  // ==========================================
                  // 2. THE MAIN TOTALS (From totals array)
                  // ==========================================
                  // Your A, B, C, D metrics
                  $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                  $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                  $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                  $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
        
                  // The Overall Balances
                  $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                  $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);
        
                  // The Dr/Cr Balances
                  $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                  $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);
        
                  // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                  $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);
        
                  // ==========================================
                  // 3. DEBUG LEDGER SAVING (For Note 2!)
                  // ==========================================
                  // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                  // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                  // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                  sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                },
                error: function(xhr, status, error){
                    console.error('AJAX 3 Error:', error);
                }
            });
        }
    });
</script>






