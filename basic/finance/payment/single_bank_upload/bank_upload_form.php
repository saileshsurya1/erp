<?php 
  require_once('../../../auth.php'); 
  require_once('../../../config.php'); 
  require_once('../../../new_header.php'); 
  include_once('../../../approvalmatrixfunction.php');
  include_once "../../../erp_reports/all_activity/function.php";   
  include('../../../workflownotif.php');
  date_default_timezone_set("Asia/Kolkata");

$id              = $_GET['id'];
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Bank Statement Validation Upload";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];

//====================================================================
// Fetch main employee and clearance data
$result = mysqli_query($con, "SELECT x.*,de.*,de.id as details_id, y.fullname AS created_by, o.organisation,pr.pname,sp.spname
                        FROM single_statement_main_details x
                        LEFT JOIN single_statement_details de ON x.id = de.parent_id
                        LEFT JOIN mstr_emp y ON x.created_by = y.id                        
                        LEFT JOIN prj_project pr ON x.project_id = pr.id 
                        LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id                       
                        LEFT JOIN prj_organisation o ON x.organization_id = o.id                        
                        WHERE x.id = '$id'" );

$fetch                 = mysqli_fetch_object($result);
$utr_number            = !empty($fetch->utr_number) ? $fetch->utr_number : '';
$date                  = $fetch->transaction_date ?? '';
$transaction_date      = ($date !== '' && $date !== '0000-00-00' && $date !== '0000-00-00 00:00:00') ? date('Y-m-d', strtotime($date)): '';
$to_account_number     = !empty($fetch->to_account_number) ? $fetch->to_account_number : '';
$amount_type           = !empty($fetch->amount_type) ? $fetch->amount_type : '';
$amount                = !empty($fetch->amount) ? $fetch->amount : '';
$closing_balance       = !empty($fetch->closing_balance) ? $fetch->closing_balance : '';
$description           = !empty($fetch->description) ? $fetch->description : '';
$details_id            = !empty($fetch->details_id) ? $fetch->details_id : '';
$payee_name            = !empty($fetch->payee_name) ? $fetch->payee_name : '';
//========================================================================
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$editMode = ($id > 0);

$oldFile = '';
if ($editMode) {
    $getOld = mysqli_query($con, "SELECT upload_file FROM single_statement_main_details WHERE id='$id'");
    $oldData = mysqli_fetch_object($getOld);
    $oldFile = $oldData->upload_file;
}
?>

<?php
//============================================Insert start
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    mysqli_begin_transaction($con);

    $organization         = mysqli_real_escape_string($con, $_POST['organization']);
    $project_id           = mysqli_real_escape_string($con, $_POST['project']);
    $subproject_id        = mysqli_real_escape_string($con, $_POST['subproject']);
    $bank_account_name    = mysqli_real_escape_string($con, $_POST['bank_name']);
    $utr_number           = mysqli_real_escape_string($con, $_POST['utr_number']);
    $transaction_date_raw = mysqli_real_escape_string($con, $_POST['transaction_date']);
    $transaction_date     = date('Y-m-d H:i:s', strtotime($transaction_date_raw . ' ' . date('H:i:s')));
    $account_number       = mysqli_real_escape_string($con, $_POST['account_number']);
    $to_account_number    = mysqli_real_escape_string($con, $_POST['to_account_number']);
    $amount_type          = mysqli_real_escape_string($con, $_POST['amount_type']);
    $amount               = mysqli_real_escape_string($con, $_POST['amount']);
    $clos_blan            = mysqli_real_escape_string($con, $_POST['clos_blan']);
    $description          = mysqli_real_escape_string($con, $_POST['description']);
    $payee_name           = mysqli_real_escape_string($con, $_POST['payee_name']);
    $created_by           = $_SESSION['ERP_SESS_ID'];
    $duplicate_type       = isset($_POST['duplicate_type']) ? intval($_POST['duplicate_type']): 0;

    $uploadFile = $oldFile; 
    if (!empty($_FILES['uploadFile']['name'])) {

        $fileName = basename($_FILES['uploadFile']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedImageExt = ['jpg', 'jpeg', 'png'];

        if (!in_array($fileExt, $allowedImageExt)) {
            echo json_encode(['status' => 'error', 'message' => 'Only image files (.jpg, .jpeg, .png) are allowed.']);
            exit;
        }
        $targetDir = "uploads/image/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $newFileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $fileName);
        $targetFile = $targetDir . $newFileName;

        if (move_uploaded_file($_FILES['uploadFile']['tmp_name'], $targetFile)) {        
          if (!empty($oldFile) && file_exists($targetDir . $oldFile)) {
              unlink($targetDir . $oldFile);
          }
          $uploadFile = $newFileName;

        } else {
          echo json_encode(['status' => 'error', 'message' => 'Image upload failed. Please try again.']);
          exit;
        }
    }
     //================= Duplicate Transaction Validation ================= */
      //   $transaction_date_only = date('Y-m-d', strtotime($transaction_date));
      //   $inputDescription      = trim($description);
      //   $inputAccountNumber    = preg_replace('/\s+/', '', trim($account_number));

      //   // Duplicate check only for new insert
        // if (!$editMode) {
        //   $transaction_date_only = date('Y-m-d', strtotime($transaction_date_raw));
         
        //   $duplicateSql = "SELECT d.id FROM single_statement_details AS d
        //       INNER JOIN single_statement_main_details AS m ON d.parent_id = m.id
        //       WHERE DATE(d.transaction_date) = '$transaction_date_only'
        //         AND d.amount = '$amount'
        //         AND LOWER(TRIM(d.amount_type)) = LOWER(TRIM('$amount_type'))
        //         AND LOWER(TRIM(d.utr_number)) = LOWER(TRIM('$utr_number'))
        //         AND LOWER(TRIM(d.account_number)) = LOWER(TRIM('$account_number'))
        //         AND LOWER(TRIM(d.description)) = LOWER(TRIM('$description'))
        //         AND m.bank_statement_app_status != 6 LIMIT 1";

        //   $duplicateResult = mysqli_query($con, $duplicateSql);
        //   if (!$duplicateResult) {
        //       throw new Exception("Duplicate check failed: " . mysqli_error($con));
        //   }
        //   if (mysqli_num_rows($duplicateResult) > 0) {
        //       mysqli_rollback($con);
        //       echo "<script>
        //           alert('This transaction already exists in the database. Duplicate entry is not allowed.');
        //           window.history.back();
        //       </script>";
        //       exit;
        //   }
        // }
    //================================================== Insert Mode
    if (!$editMode) {
      try{
         $sql_main = "INSERT INTO single_statement_main_details 
            (organization_id, bank_account_name, from_account_number, project_id, subproject_id, upload_file, bulk_import, created_by, created_on) 
            VALUES 
            ('$organization', '$bank_account_name','$account_number', '$project_id', '$subproject_id', '$uploadFile', '1', '$created_by', NOW())";
        if (!mysqli_query($con, $sql_main)) {
            throw new Exception("Main table insert failed: " . mysqli_error($con));
        }
        $main_id = mysqli_insert_id($con); 

        //======================= 2 INSERT INTO DETAILS TABLE
        $sql_detail = "INSERT INTO single_statement_details 
            (parent_id, bank_account_name, utr_number, transaction_date, 
             account_number, to_account_number, amount_type, amount, payee_name, description, closing_balance,duplicate_type, created_by, created_on) 
            VALUES ('$main_id', '$bank_account_name','$utr_number', 
             '$transaction_date', '$account_number', '$to_account_number', '$amount_type', '$amount', '$payee_name', '$description','$clos_blan','$duplicate_type', '$created_by', NOW())";

        if (!mysqli_query($con, $sql_detail)) {
            throw new Exception("Detail insert failed: " . mysqli_error($con));
        }

        $sin_detail_id = mysqli_insert_id($con);
        $unique_id     = 'SBU-' . str_pad($sin_detail_id, 3, '0', STR_PAD_LEFT);
        mysqli_query($con,"UPDATE single_statement_details SET single_bank_unique_id ='$unique_id' WHERE id='$sin_detail_id'");

        //====================================================================
        $created_on   = date('Y-m-d H:i:s');
        $page_url     = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
        $menuid       = getMenuById($con,$page_url);

        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = getdateformat($con); 
        $table           = "single_statement_details_history";
        $fieldname       = "single_statement_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $subproject_id;
        $organization_id = $organization;
        $request_amount  = $amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                        
        $notificationmsg = "Bank Statement Validation Upload Request For (Reference  Number: ".$utr_number.") Created By  ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $message        = $description;
        $ip_address     = $_SERVER['REMOTE_ADDR']; 

        mysqli_query($con, "UPDATE `single_statement_main_details` SET `bank_statemen_stage_no` = '0',`bank_statement_app_status`='0' WHERE `id`='$main_id'");
        mysqli_query($con, "INSERT INTO `single_statement_details_history`(`single_statement_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$main_id','$sessionid','0','0','$message','Raised','$created_on','$ip_address','1')");  
                  
        saveNotice($con, $main_id, "Bank Statement Validation Details", '',"finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls    = "Raised"; 
        $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        //==========================================================
        mysqli_commit($con);
        echo "
        <script>
          swal({
              title: 'Success!',
              text: 'Bank Statement Validation Details Inserted successfully!',
              type: 'success'
          }, function() {
              window.location.href = 'all_bank_upload_list.php?lo_type=my';
          });
        </script>";
          exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script>
          swal({
            title: 'Error!',
            text: '".addslashes($e->getMessage())."',
            type: 'error'
          }, function() {
            history.back();
          });
        </script>";
        exit;
      }
    }else {
      try {
          $updateMain  = "UPDATE `single_statement_main_details` SET      
          `organization_id` = '$organization', `project_id`= '$project_id', `subproject_id` = '$subproject_id',      
          `created_by`= '$created_by', `created_on` = NOW()"
          . (!empty($uploadFile) ? ", `upload_file` = '$uploadFile'" : "") . "
           WHERE id = '$id'";
        
          if (!mysqli_query($con, $updateMain)) {
              throw new Exception("Update failed: " . mysqli_error($con));
          }
           $last_id =$id;

          $updatesql = "UPDATE `single_statement_details` SET
                    `bank_account_name`= '$bank_account_name', `utr_number` = '$utr_number',
                    `transaction_date` = '$transaction_date', `account_number` = '$account_number', 
                    `to_account_number`= '$to_account_number', `amount_type`= '$amount_type', payee_name = '$payee_name',`amount`= '$amount', `description`= '$description',`closing_balance`= '$clos_blan',`created_by`= '$created_by', `created_on` = NOW()
                  WHERE parent_id = '$id'";

          if (!mysqli_query($con, $updatesql)) {
              throw new Exception("Detail update failed: " . mysqli_error($con));
          }
            
          //===============================================================
          $created_on   = date('Y-m-d H:i:s');
          $page_url     = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
          $menuid       = getMenuById($con,$page_url);

          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $stat            = 0;
          $stage_no        = 0;
          $datefomat       = getdateformat($con); //D-M-Y
          $table           = "single_statement_details_history";
          $fieldname       = "single_statement_id";
          $refid           = $last_id;
          $refcolmn        = "appr_status";
          $getfield        = "stage_remark";
          $empid           = $created_by;
          $deptid          = getdeptid($con, $empid);
          $approver_array  = array();
          $project_id      = $project_id;
          $subproj_id      = $subproject_id;
          $organization_id = $organization;
          $request_amount  = $amount;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";

          $group_id_nm     = "group_id";
          $where           = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
          $group_id        = getDbResult($con, $group_id_nm, $table, $where);

          $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);             
          $notificationmsg = "Bank Statement Validation Upload Request For (Reference Number: ".$utr_number.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
          $message         = $description;
          $ip_address      = $_SERVER['REMOTE_ADDR']; 

          mysqli_query($con, "UPDATE single_statement_details_history SET `appr_status`='94' WHERE `single_statement_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");          
          mysqli_query($con, "UPDATE single_statement_main_details SET bank_statemen_stage_no = '0',bank_statement_app_status='0',bank_statemen_approve_by='' WHERE id='$last_id'");

          $stage_remark = ($fetch->bank_statement_app_status == 0) ? 'Updated' : 'Updated';

          mysqli_query($con, "INSERT INTO `single_statement_details_history`(`single_statement_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','1')");      
          saveNotice($con, $last_id, "Bank Statement Validation Upload Details", '',"finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

          $sts_dtls = "Updated"; 
          $module_dtls = "finance/payment/single_bank_upload/bank_upload_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        //==========================================================
        mysqli_commit($con);
        echo "
        <script>
          swal({
              title: 'Success!',
              text: 'Bank Statement Validation Details Updated successfully!',
              type: 'success'
          }, function() {
              window.location.href='all_bank_upload_list.php?lo_type=my';
          });
        </script>";
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "
        <script>
          swal({
              title: 'Error!',
              text: '".addslashes($e->getMessage())."',
              type: 'error'
          }, function() {
              history.back();
          });
        </script>";
        exit;
      }
    }
  }catch (Exception $e) {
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

?>
<title>Bank Upload: Suryam</title>
<link rel="stylesheet" type="text/css" href="list.css" >

<div id="page-wrapper" class="container-fluid mt-1">
  <form name="form" id="formsubmit" method="post" enctype="multipart/form-data">
    <!--  Header -->
   <section class="top-sec">
    <div class="form-header text-center rounded p-1">
      <h4 class="form-header-title"></i><?php echo $editMode ? 'Edit Bank Statement Validation Upload Form' : 'Bank Statement Validation Upload Form'; ?></h4>
      <!-- Back button (top-right) -->
    <a href="#" onclick="location.href = document.referrer; return false;" aria-label="Go back to previous page"
      class="back-btn">
      <i class="fa-duotone fa-square-left fa-2x"></i>
    </a>
      </div>
    </section>

    <!--  BASIC DETAILS -->
    <div class="form_panel">
      <div class="section-heading">
        <h4><i class="fa fa-info-circle"></i> Basic Details</h4>
      </div>
      
      <div class="panel-body"> 
        <div class="row">

          <!-- Organization -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="organization">Organization <span style="color:red">*</span></label>
            <select name="organization" id="organization" class="form-control select2" >
                <option value="">--Select Organization--</option>
                <?php
                $result = mysqli_query($con, "SELECT id, organisation FROM prj_organisation ORDER BY organisation ASC");
                while ($org = mysqli_fetch_object($result)) {
                    $selected = ($org->id == $fetch->org_nm) ? 'selected' : '';
                    echo '<option value="' . $org->id . '" ' . $selected . '>' . $org->organisation . '</option>';
                }
                ?>
            </select>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="project">Project</label>
            <select name="project" id="project" class="form-control select2">
              <option value="">Pick A Project</option>
            </select>
          </div>
          <!-- Sub Project -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="subproject">Sub Project</label>
            <select name="subproject" id="subproject" class="form-control select2">
              <option value="">Pick A Sub Project</option>
            </select>
          </div>
          <!-- Bank Account Name -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="bank_account_name">Bank Account Name <span style="color:red">*</span></label>
            <select name="bank_account_name" id="bank_account_name" class="form-control select2">
                <option value="">Pick A Bank Account</option>
            </select>
            <input type="hidden" name="bank_name" id="bank_name">
          </div>
          <!-- Upload File -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="uploadFile">Upload File</label>
            <?php
              $isBulkImport = isset($fetch->bulk_import) && $fetch->bulk_import == 2;
              $uploadPath = $isBulkImport ? 'uploads/excel/' : 'uploads/image/';
              $acceptType = $isBulkImport ? '.xls' : '.jpg,.jpeg,.png';
              
            ?>
            <input  type="file" name="uploadFile"  id="uploadFile" class="form-control" accept="<?php echo $acceptType; ?>"<?php echo $isBulkImport ? 'disabled' : ''; ?>>
            <?php if (!empty($fetch->upload_file)) : ?>
              <div class="mt-1">
                <a href="<?php echo $uploadPath . htmlspecialchars($fetch->upload_file); ?>" 
                  target="_blank" 
                  class="text-primary" 
                  style="text-decoration: underline; font-weight: 500;">
                  <?php echo htmlspecialchars($fetch->upload_file); ?>
                </a>
              </div>
            <?php endif; ?>
          </div>          
          <?php
            $sessionid       = $_SESSION['ERP_SESS_ID'];
            $employeeDetails = getAllemployeedetails($con, $sessionid);
            $createdby       = strip_tags($employeeDetails);
          ?>
          <!-- created by  -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="Created_by">Created By <span style="color:red">*</span></label>
            <input type="text" name="Created_by" id="Created_by" class="form-control"  value="<?php echo htmlspecialchars($createdby); ?>"readonly>     
          </div>
        </div>
      </div>
    </div>
    <!--  STATEMENT DETAILS -->
    <div class="form_panel">
      <div class="panel-heading section-heading">
        <h4 class="mb-0 statement-title"><i class="fa fa-university"></i> Statement Details</h4>
      </div>
      <div class="panel-body">
        <div class="row">
          <!-- Transaction Date -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="transaction_date">Transaction Date <span style="color:red">*</span></label>
            <input type="date" name="transaction_date" id="transaction_date" class="form-control" onkeydown="return false;" onpaste="return false;" value="<?php echo $transaction_date ?>">
          </div>
          <!-- From Account Number -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="account_number">From Account Number <span style="color:red">*</span></label>
            <input type="text" name="account_number" id="account_number" class="form-control" placeholder="Enter Account Number" maxlength="18"  readonly>         
          </div>
          <!-- To Account Number -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="to_account_number">To Account Number <span style="color:red"></span></label>
            <input type="text" name="to_account_number" id="to_account_number" class="form-control" placeholder="Enter To Account Number" maxlength="18" oninput="validateAccountNumber(this)" value="<?php echo $to_account_number ?>">
            <small id="to_account_number_msg" class="form-text text-muted"></small>
          </div>
          <!-- Amount Type -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="amount_type">Amount Type <span style="color:red">*</span></label>
            <select name="amount_type" id="amount_type" class="form-control select2">
              <option value="">--Select Type--</option>
              <option value="Credit" <?php if ($amount_type == 'Credit') echo 'selected'; ?>>Credit</option>
              <option value="Debit" <?php if ($amount_type == 'Debit') echo 'selected'; ?>>Debit</option>
            </select>
          </div>
          <!-- Amount -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group ">
            <label for="amount">Amount <span style="color:red">*</span></label>
            <input type="text" step="0.01" name="amount" id="amount" class="form-control" placeholder="Enter Amount" onkeypress="return restrictAmountInput(event)" value="<?php echo $amount ?>" >
          </div>
          <!-- Closing Balance -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group ">
            <label for="amount">Closing Balance <span style="color:red">*</span></label>
            <input type="text" step="0.01" name="clos_blan" id="clos_blan" class="form-control" placeholder="Enter Amount" onkeypress="return restrictAmountInput(event)" value="<?php echo $closing_balance ?>" >
          </div>
          <!-- Payee Name -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="payee_name">Payee Name <span style="color:red">*</span></label>
            <input type="text" name="payee_name" id="payee_name" class="form-control" placeholder="Enter Payee Name" maxlength="100" value="<?php echo $payee_name ?? ''; ?>">
          </div>
          <!-- Reference Number -->
          <div class="col-lg-3 col-md-4 col-sm-6 form-group">
            <label for="utr_number">Reference Number <span style="color:red">*</span></label>
            <input type="text" name="utr_number" id="utr_number" class="form-control" placeholder="Enter Reference Number" value="<?php echo $utr_number ?>">
            <small id="utrFeedback" style="font-weight:600;"></small>
          </div>
          <!-- Description / Remark -->
          <div class="col-lg-3 col-md-6 form-group">
            <label for="description">Description / Remark</label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter description or remark..."><?php echo htmlspecialchars($description); ?></textarea>
          </div>
        </div>
        <!--  Submit Button -->
        <div class="text-right mb-4">
          <button type="submit" id="submitBtn" class="btn btn-success">
            <?php echo $editMode ? 'Update' : 'Submit'; ?>
          </button>
        </div>

      </div>
    </div>
    <input type="hidden" id="mode" name="mode" value="<?php echo isset($fetch->id) ? 'edit' : 'insert'; ?>">

    <?php if ($editMode): ?>
      <input type="hidden" id="edit_org" value="<?php echo $fetch->organization_id; ?>">
      <input type="hidden" id="edit_project" value="<?php echo $fetch->project_id; ?>">
      <input type="hidden" id="edit_subproject" value="<?php echo $fetch->subproject_id; ?>">
      <input type="hidden" id="edit_bank" value="<?php echo $fetch->bank_account_name; ?>">

    <?php endif; ?>
    <input type="hidden" id="current_detail_id" value="<?= $details_id ?>">
    <input type="hidden" name="duplicate_type" id="duplicate_type" value="0">
  </form>
</div>
<!------------------------------>
<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function restrictAmountInput(event) {
  let char = String.fromCharCode(event.which);

  //=========== Allow numbers, decimal point and minus sign
  if (!/[0-9.-]/.test(char)) {
    event.preventDefault();
    return false;
  }
  //======= Allow minus (-) only at the beginning
  if (char === '-' && event.target.selectionStart !== 0) {
    event.preventDefault();
    return false;
  }
  //========== Allow only one minus (-)
  if (char === '-' && event.target.value.includes('-')) {
    event.preventDefault();
    return false;
  }
  //============= Allow only one decimal point
  if (char === '.' && event.target.value.includes('.')) {
    event.preventDefault();
    return false;
  }

  return true;
}

function highlightField(fieldId, isError) {
  const $field = $('#' + fieldId);

  // Check if the element is a Select2
  const $select2Container = $field.next('.select2-container');

  if ($select2Container.length > 0) {
    //  It's a Select2 dropdown
    if (isError) {
      $select2Container.css({'outline': '2px solid #e74c3c','outline-offset': '-1px','z-index': '10','position': 'relative'});
    } else {
      $select2Container.css({'outline': '', 'outline-offset': '','z-index': '', 'position': '' });
    }
  } else {
    if (isError) {
      $field.css({'border': '2px solid #e74c3c','box-shadow': '0 0 4px rgba(231, 76, 60, 0.5)'});
    } else {
      $field.css({'border': '','box-shadow': ''});
    }
  }
}
</script>
<script>
  let appData = { utrs: [], existingRecords: [], loaded: false };

// ---------------------- LOAD EXISTING DATA ----------------------
async function loadAppData() {
  if (appData.loaded) return;
  try {
    const response = await fetch('get_subtype_list.php');
    if (!response.ok) throw new Error('Network error');
    const data = await response.json();

    appData.utrs = (data.utrs || []).map(u => ({id: u.id,utr: u.utr.toUpperCase().trim(), account_number: (u.account_number || "").trim()}));
    appData.existingRecords = data.existingRecords || [];
    appData.loaded = true;
            
  } catch (err) {
    console.error('Failed to load app data:', err);
    Swal.fire({
      icon: 'error',
      title: 'Server Error',
      text: 'Could not load validation data. Please refresh and try again.',
      confirmButtonColor: '#35551bff'
    });
  }
}

document.addEventListener('DOMContentLoaded', loadAppData);

function normalizeDate(date) {
  if (!date) return '';
  date = date.trim();
  const parts = date.split('-');

  if (parts[0].length === 2) {
      return `${parts[2]}-${parts[1]}-${parts[0]}`;
  }
  return date;
}

function checkDatabaseDuplicates() {
  const mode            = document.getElementById("mode").value; 
  const currentDetailId = String(document.getElementById("current_detail_id").value || "").trim(); 
  const accountNumber   = $('#account_number').val().trim().toLowerCase();
  const transactionDate = normalizeDate(document.getElementById('transaction_date').value);
  const amount          = parseFloat($('#amount').val() || 0).toFixed(2);
  const amountType      = $('#amount_type') .val().trim().toLowerCase();
  const utr             = $('#utr_number').val().trim().toLowerCase();
  const description     = $('#description').val().trim().toLowerCase();

  const duplicate = appData.existingRecords.find((dbRow, index) => {
  if (mode === "edit" && 
      String(dbRow.details_id) === String(currentDetailId)) {
      return false;
  }

    const dbAccountNumber = (dbRow.account_number || '').trim().toLowerCase();
    const dbDate          = normalizeDate(dbRow.transaction_date);
    const dbAmount        = parseFloat(dbRow.amount || 0).toFixed(2);
    const dbAmountType    = (dbRow.amount_type || '').trim().toLowerCase();
    const dbUtr           = (dbRow.utr_number || '').trim().toLowerCase();
    const dbDescription   = (dbRow.description || '') .trim().toLowerCase();

    // Compare each field
    const accountMatch     = dbAccountNumber === accountNumber;
    const dateMatch        = dbDate === transactionDate;
    const amountMatch      = dbAmount === amount;
    const amountTypeMatch  = dbAmountType === amountType;
    const utrMatch         = dbUtr === utr;
    const descriptionMatch = dbDescription === description;

    const finalMatch = accountMatch && dateMatch && amountMatch && amountTypeMatch && utrMatch &&  descriptionMatch;
    return finalMatch;
  });


  if (duplicate) {
    document.getElementById("duplicate_type").value = 1;
    const escapeHtml = (value) => {
      return String(value ?? '').replace(/[&<>"']/g, function (char) {
          return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
          }[char];
      });
    };

    const duplicateHtml = `
        <div class="bank-duplicate-content">
          <p class="bank-duplicate-message">
              This transaction already exists in the database.
              Please verify the existing transaction details before continuing.
          </p>
          <div class="bank-duplicate-wrapper">
              <table class="bank-duplicate-table">
                  <thead>
                      <tr>
                          <th>Field</th>
                          <th>Entered Details</th>
                          <th>Existing Database Details</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr>
                          <td>Account Number</td>
                          <td>${escapeHtml(accountNumber)}</td>
                          <td>${escapeHtml(duplicate.account_number)}</td>
                      </tr>
                      <tr>
                          <td>Transaction Date</td>
                          <td>${escapeHtml(transactionDate)}</td>
                          <td>${escapeHtml(normalizeDate(duplicate.transaction_date))}</td>
                      </tr>
                      <tr>
                          <td>Amount</td>
                          <td>${escapeHtml(amount)}</td>
                          <td>${escapeHtml(parseFloat(duplicate.amount || 0).toFixed(2))}</td>
                      </tr>
                      <tr>
                          <td>Amount Type</td>
                          <td>${escapeHtml(amountType.toUpperCase())}</td>
                          <td>${escapeHtml(duplicate.amount_type)}</td>
                      </tr>
                      <tr>
                          <td>Reference Number</td>
                          <td>${escapeHtml(utr)}</td>
                          <td>${escapeHtml(duplicate.utr_number)}</td>
                      </tr>
                      <tr>
                          <td>Description</td>
                          <td>${escapeHtml(description)}</td>
                          <td>${escapeHtml(duplicate.description)}</td>
                      </tr>
                  </tbody>
              </table>
          </div>
          <p class="bank-duplicate-footer">
              Do you want to continue with this transaction?
          </p>
        </div>
    `;
        Swal.fire({
          icon: 'warning',
          title: 'Duplicate Transactions Found',
          html: duplicateHtml,
          width: 750,
          showCancelButton: true,
          confirmButtonText: 'Continue to Upload',
          cancelButtonText: 'Cancel Upload',
          confirmButtonColor: '#198754',
          cancelButtonColor: '#dc3545',
          reverseButtons: true,
          allowOutsideClick: false,
          allowEscapeKey: false,
          customClass: {
              popup: 'duplicate-alert-popup',
              title: 'duplicate-alert-title',
              htmlContainer: 'duplicate-alert-html'
          }
      }).then((result) => {

        if (result.isConfirmed) {
            submitBankStatement();
        } else {
            Swal.fire({
                icon: 'info',
                title: 'Upload Cancelled',
                text: 'The transaction was not submitted.',
                confirmButtonColor: '#198754'
            });
            resetSubmitButton();
        }
      });
  } else {
      document.getElementById("duplicate_type").value = 0;
      submitBankStatement();

  }
}

function resetSubmitButton() {
  const submitBtn = document.getElementById("submitBtn");
  submitBtn.disabled = false;
  submitBtn.innerHTML = document.getElementById("mode").value === "edit" ? "Update" : "Submit";
}

function submitBankStatement() {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to submit the bank statement details?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Submit',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33'
    }).then((result) => {

        if (result.isConfirmed) {
          const submitBtn = document.getElementById("submitBtn");
          submitBtn.disabled = true;
          submitBtn.innerHTML = "Submitting...";
          document.getElementById("formsubmit").submit();

        } else {
            resetSubmitButton();
        }

    });
}
 
function validateForm() {
   const mode = document.getElementById("mode")?.value || "insert";

  const organization    = document.getElementById("organization").value.trim();
  const bankAccountName = document.getElementById("bank_account_name").value.trim();
  const uploadFile      = document.getElementById("uploadFile").value.trim();
  const utrNumber       = document.getElementById("utr_number").value.trim();
  const transactionDate = document.getElementById("transaction_date").value;
  const accountNumber   = document.getElementById("account_number").value.trim();
  const to_account_number = document.getElementById("to_account_number").value.trim();
  const amountType      = document.getElementById("amount_type").value.trim();
  const clos_blan       = document.getElementById("clos_blan").value.trim();
  const amount          = document.getElementById("amount").value.trim();
  const description     = document.getElementById("description").value.trim();
  const project         = document.getElementById("project").value.trim();
  const subproject      = document.getElementById("subproject").value.trim();
  const payeeName       = document.getElementById("payee_name").value.trim();

  
    if (organization === "") {
      highlightField("organization", true);
      Swal.fire({
      icon: 'warning',
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please select an Organization</span>',
      confirmButtonColor: '#35551bff',
      confirmButtonText: 'OK'
      });
      return false;
    } 

    // ============================  Validate Project  Sub Project dependency
    if (project !== "" && subproject === "") {
      highlightField("subproject", true);
      Swal.fire({
        icon: "warning",
        title: "Missing Field",
        html: "<span class='swal-bold-text'>Please select a Sub Project when a Project is selected.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
    if (bankAccountName === "") {
      highlightField("bank_account_name", true);
      Swal.fire({
        icon: "warning",
        title: '<span class="swal-title-red">Missing Information</span>',
        html: '<span class="swal-bold-text">Please Select a Bank Account Name.</span>',
        confirmButtonColor: "#35551bff"
      });
      return false;
    } 

    if (uploadFile !== "") {  
      const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
      if (!allowedExtensions.test(uploadFile)) {
        Swal.fire({
            icon: 'error',
            title: '<span class="swal-title-red">Invalid File Type</span>',
            html: '<span class="swal-bold-text">Only JPG, JPEG, or PNG files are allowed.</span>',
            confirmButtonColor: '#35551bff',
            confirmButtonText: 'OK'
        }).then(() => {
            document.getElementById("uploadFile").value = "";
        });

        return false; 
      }
    }

    if (transactionDate === "") {
      highlightField("transaction_date", true);
      Swal.fire({
      icon: "warning",
      title: "Missing Field",
      html: "<span class='swal-bold-text'>Please select a Transaction Date.</span>",
      confirmButtonColor: "#35551bff"
      });
      return false;
    }
    //  ============================  Validate Account Number
    
    if (to_account_number !== "") {
      if (!/^(?:[A-Za-z]*\d+[A-Za-z]*)$/.test(to_account_number) || /\d+[A-Za-z]+\d+/.test(to_account_number)) {
        highlightField("to_account_number", true);
        Swal.fire({
          icon: "error",
          title: "Invalid Account Number",
          html: "<span class='swal-bold-text'>Account Number is not a valid sequence order.</span>",
          confirmButtonColor: "#35551bff"
        });
        return false;
      }

      // ============================   Validate length (example: must be between 9 and 18 digits)
      if (to_account_number.length < 9 || to_account_number.length > 16) {
        highlightField("to_account_number", true);
        Swal.fire({
          icon: "error",
          title: "Invalid Account Number Length",
          html: "<span class='swal-bold-text'>Account Number should be between 9 and 16 digits.</span>",
          confirmButtonColor: "#35551bff"
        });
        return false;
      }

      // ============================   Prevent same Account Number and To Account Number======================
      if (accountNumber === to_account_number) {
        highlightField("to_account_number", true);
        Swal.fire({
          icon: "error",
          title: "Duplicate Account Numbers",
          html: "<span class='swal-bold-text'>From Account Number and To Account Number cannot be the same.</span>",
          confirmButtonColor: "#35551bff"
        });
        return false;
      }
    }
    //  ============================  Validate Amount Type======================
    if (amountType === "") {
      highlightField("amount_type", true);
      Swal.fire({
      icon: "warning",
      title: "Missing Field",
      html: "<span class='swal-bold-text'>Please select an Amount Type (Credit or Debit).</span>",
      confirmButtonColor: "#35551bff"
      });
      return false;
    }
    // ============================ Validate Amount=======================
    if (amount === "") {
       highlightField("amount", true);
      Swal.fire({
        icon: "warning",
        title: "Missing Field",
        html: "<span class='swal-bold-text'>Please enter the Amount.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    } else if (isNaN(amount)) {
      Swal.fire({
       
        icon: "error",
        title: "Invalid Amount",
        html: "<span class='swal-bold-text'>Please enter a valid positive amount.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
    // ============================ Validate Closing Amount=======================
    if (clos_blan === "") {
       highlightField("clos_blan", true);
      Swal.fire({
        icon: "warning",
        title: "Missing Field",
        html: "<span class='swal-bold-text'>Please enter the Closing Balance Amount.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    } else if (isNaN(clos_blan)) {
      Swal.fire({
        icon: "error",
        title: "Invalid Amount",
        html: "<span class='swal-bold-text'>Please enter a valid Closing Balance amount.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }

    //  ============================  Validate Payee Name
    if (payeeName === "") {
      highlightField("payee_name", true);
      Swal.fire({
        icon: "warning",
        title: "Missing Field",
        html: "<span class='swal-bold-text'>Please enter the Payee Name.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
    // ============================  Maximum length===========================
    if (payeeName.length > 100) {
      highlightField("payee_name", true);
      Swal.fire({
        icon: "warning",
        title: "Invalid Payee Name",
        html: "<span class='swal-bold-text'>Payee Name cannot exceed 100 characters.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
    // ============================  Allow only letters, numbers, spaces and . , & ( ) / ' -=====
    if (!/^[A-Za-z0-9 .,&()\/'-]+$/.test(payeeName)) {
      highlightField("payee_name", true);
      Swal.fire({
        icon: "error",
        title: "Invalid Payee Name",
        html: "<span class='swal-bold-text'>Payee Name contains invalid characters.<br>Only letters, numbers, spaces, . , & ( ) / ' - are allowed.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
    // ================================================= Validate Reference Number ======================
    if (utrNumber === "") {
      highlightField("utr_number", true);
      Swal.fire({
        icon: "warning",
        title: "Missing Field",
        html: "<span class='swal-bold-text'>Please enter the Reference Number.</span>",
        confirmButtonColor: "#35551bff"
      });
      return false;
    }
  
    //============================  Validate Description (Required)====================

    
  return true; 
}
$('input, select, textarea').on('input change', function() {
  highlightField(this.id, false);
  window.autoMatchResult = { matched: false };
});

$("#description").on("input", function () {
    highlightField("description", false);
});

// ---------------------- FORM SUBMIT HANDLER ----------------------
document.getElementById("formsubmit").addEventListener("submit", async function(e) {
    e.preventDefault();

    // Step 1: Validate all fields
    if (!validateForm()) {
        return false;
    }

    const submitBtn = document.getElementById("submitBtn");

    submitBtn.disabled = true;
    submitBtn.innerHTML = "Checking Duplicate...";

    // Step 2: Load database records
    if (!appData.loaded) {
        await loadAppData();
    }

    // Step 3: Stop if database records could not be loaded
    if (!appData.loaded) {
        resetSubmitButton();
        return false;
    }

    // Step 4: Check duplicates
    // This function will handle the confirmation popup.
    checkDatabaseDuplicates();
});
</script>
<script>
  function validateAccountNumber(input, rowNum = null) {
  const value = input.value.trim();
  const msg = document.getElementById(input.id + "_msg");

  if (value === "") {
    msg.innerHTML = "";
    input.style.borderColor = "";
    return;
  }

  if (!/^[A-Za-z]+[0-9]*$|^[0-9]+[A-Za-z]*$/.test(value)) {
    let reason = 'To Account Number must start with letters or numbers, and cannot switch more than once between letters and numbers.<br>No spaces or special characters allowed.';
    if (rowNum !== null) {
      Swal.fire({
        icon: 'warning',
        title: '<span style="color:red;">Invalid Data</span>',
        html: `<b>Row ${rowNum}:</b> ${reason}<br>Found: "${value}"`,
        confirmButtonColor: '#198754'
      });
    }
    msg.innerHTML = "<b style='color:red;'>Invalid format.</b>";
    input.style.borderColor = "red";
    return; 
  }

  if (value.length < 9 || value.length > 16) {
    if (rowNum !== null) {
      Swal.fire({
        icon: 'warning',
        title: '<span style="color:red;">Invalid Data</span>',
        html: `<b>Row ${rowNum}:</b> To Account Number length must be between 9 and 16 characters.<br>Found: "${value}"`,
        confirmButtonColor: '#198754'
      });
    }
    msg.innerHTML = "<b style='color:red;'>Length must be between 9–16 characters.</b>";
    input.style.borderColor = "red";
    return; 
  }

  if (typeof fromAccountNumber !== "undefined" && value === fromAccountNumber) {
    input.style.borderColor = "red";
    if (rowNum !== null) {
      Swal.fire({
        icon: "error",
        title: "Duplicate Account Numbers",
        html: `<b>Row ${rowNum}:</b> From Account Number and To Account Number cannot be the same.`,
        confirmButtonColor: "#35551bff"
      });
    }
    msg.innerHTML = "<b style='color:red;'>Cannot be same as From Account Number.</b>";
    msg.style.color = "red";
    return; 
  }

  msg.innerHTML = "<b style='color:green;'>Valid Account Number</b>";
  input.style.borderColor = "green";
}

</script>

<script>
$(document).ready(function () {
  // ========= 2Load Bank Accounts When Organization Changes =========
  $('#organization').change(function() {
    let orgId = $(this).val();
    $(this).select2('close');

    $('#project').html('<option>Loading...</option>');
    $('#subproject').html('<option value="">Pick A Sub Project</option>');
    $('#bank_account_name').html('<option>Loading...</option>');
    $('#account_number').val('');

    if (orgId !== '') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
        type: 'POST',
        data: { organisation: orgId },
        dataType: 'json',
        success: function(response) {
          $('#project').html(response.tprj || '<option>No Projects Found</option>');
          $('#bank_account_name').html(response.accounts || '<option>No Accounts Found</option>');
          $('#project').trigger('change.select2');

          let projectId = $("#edit_project").val();
          let bankName = $("#edit_bank").val(); // 

          // Pre-select project if available
          if (projectId) {
            $("#project").val(projectId).trigger('change');
          }

          // Pre-select bank by 
          if (bankName) {
            $("#bank_account_name option").filter(function() {
              return $(this).text().trim().toLowerCase() === bankName.trim().toLowerCase();
            }).prop('selected', true);

            $("#bank_account_name").trigger('change');
          }
        },
        error: function() {
          $('#project').html('<option>Error loading projects</option>');
          $('#bank_account_name').html('<option>Error loading accounts</option>');
        }
      });
    } else {
      $('#project').html('<option value="">Pick A Project</option>');
      $('#bank_account_name').html('<option value="">Pick A Bank Account</option>');
      $('#account_number').val('');
    }
  });
  

   // ========= Auto-Fill Account Number When Bank Selected =========
    $("#bank_account_name").change(function() {
    let bankId = $(this).val();
    let bankName = $("#bank_account_name option:selected").text(); 

    // Store bank name in hidden field
    $("#bank_name").val(bankName);
    $("#edit_bank_id").val(bankId);      

    if (bankId !== "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
            type: "POST",
            data: { getbankdetails: bankId },
            success: function(response) {
                try {
                    let data = JSON.parse(response);
                    $("#account_number").val(data.accntnum || "");
                    
                } catch (e) {
                    $("#account_number").val("Error reading account data");
                }
            },
            error: function() {
                $("#account_number").val("Error fetching account number");
            }
        });
    } else {
        $("#account_number").val("");
        $("#bank_name").val("");
    }
});

  // When project changes → Load subprojects
  $('#project').change(function() {
    let projectId = $(this).val();
    $('#subproject').html('<option>Loading...</option>');

    if (projectId !== '') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
        type: 'POST',
        data: { project_id: projectId },
        dataType: 'json',
        success: function(response) {
          $('#subproject').html(response.subprj);
          $('#subproject').trigger('change.select2');

          // === If edit mode, preselect saved subproject ===
          let subprojectId = $("#edit_subproject").val();
          if (subprojectId) {
            $("#subproject").val(subprojectId).trigger('change');
          }
        },
        error: function() {
          $('#subproject').html('<option>Error loading subprojects</option>');
        }
      });
    } else {
      $('#subproject').html('<option value="">Pick A Sub Project</option>');
    }
  });
  // === 5.  edit-mode ===
  let orgId = $("#edit_org").val();
  if (orgId) {
    setTimeout(() => {
      $("#organization").val(orgId).trigger("change");
    }, 300);
  }

});
</script>

