<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  require_once('../../new_header.php'); 
  include_once('../../approvalmatrixfunction.php');
  include_once "../../erp_reports/all_activity/function.php";   
  include('../../workflownotif.php');
  date_default_timezone_set("Asia/Kolkata");

  //require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php');

$id              = $_GET['id'];
$module          = "Finance";
$sub_module      = "Pettycash Account Mapping";
$sub_sub_module  = " ";
$sub_sub_module2 = " ";
$sessionid       = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];


function getActiveEmployeeselectOption($con, $selected_id = '')
{
    $selectedArray = [];
    if (!empty($selected_id)) {
        $selectedArray = explode(',', $selected_id);
    }
    $query = "SELECT x.position, x.employee_id, y.id, y.fullname AS name,
                     d.dept_name, y.status
              FROM hr_employee_service_register x
              JOIN mstr_emp y ON x.emp_name = y.id
              JOIN hr_department d ON x.department_id = d.id
              WHERE x.ref_id = 0 AND y.status = '1'
              UNION
              SELECT x.position, x.employee_id, y.id, y.fullname AS name,
                     d.dept_name, y.status
              FROM hr_employee_service_register x
              JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
              JOIN hr_department d ON x.department_id = d.id
              WHERE x.ref_id <> 0 AND y.status = '1'
              ORDER BY id ASC";

    $sql = mysqli_query($con, $query);
    $options = '';
    while ($data = mysqli_fetch_object($sql)) {
        $details = $data->name;
        if (!empty($data->dept_name) && !empty($data->position)) {
            $details .= " ({$data->dept_name}, {$data->position}, {$data->employee_id})";
        }
        $selected = in_array($data->id, $selectedArray) ? 'selected' : '';
        $options .= '<option value="'.$data->id.'" '.$selected.'>'
                  . $details
                  . '</option>';
    }
    return $options;
}


////////////////////////////////////////////////////////////
// Fetch main employee and clearance data
$result = mysqli_query($con, "SELECT x.*,
                                                x.id AS patty_id,
                                                o.organisation,
                                                p.pname,
                                                sp.spname,
                                                emp.fullname  AS createdby_name,
                                                oper.fullname AS opertor_name
                                            FROM fin_patty_cash AS x
                                            LEFT JOIN prj_organisation AS o 
                                                ON x.org_id = o.id
                                            LEFT JOIN prj_project AS p 
                                                ON x.prj_id = p.id
                                            LEFT JOIN prj_subproject AS sp 
                                                ON x.subprj_id = sp.id
                                            LEFT JOIN mstr_emp AS emp 
                                                ON emp.id = x.created_by
                                            LEFT JOIN mstr_emp AS oper 
                                                ON oper.id = x.acc_operator_name
                                            WHERE x.id = '$id'" );

$fetch               = mysqli_fetch_object($result);

$acc_name           = !empty($fetch->acc_name) ? $fetch->acc_name : '';
$transaction_date   = ($fetch->transaction_date && $fetch->transaction_date != '0000-00-00') ? date('Y-m-d', strtotime($fetch->transaction_date)): '';
$acc_number         = !empty($fetch->acc_number) ? $fetch->acc_number : '';
$bank_branch        = !empty($fetch->bank_branch) ? $fetch->bank_branch : '';
$organisation       = !empty($fetch->organisation) ? $fetch->organisation : '';
$pname              = !empty($fetch->pname) ? $fetch->pname : '';
$spname             = !empty($fetch->spname) ? $fetch->spname : '';
$maxtransit_limit   = !empty($fetch->maxtransit_limit) ? $fetch->maxtransit_limit : '';
$acc_operator_name  = !empty(getAllemployeedetails($con, $fetch->acc_operator_name )) ? getAllemployeedetails($con, $fetch->acc_operator_name) : "Not Available";
$created_by         = !empty(getAllemployeedetails($con, $fetch->created_by )) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$attachment         = !empty($fetch->attchment) ? $fetch->attchment : '';
$unique_id          = !empty($fetch->unique_id) ? $fetch->unique_id : '';
$edit_version       = !empty($fetch->edit_version) ? $fetch->edit_version : '';




////////////////////////////////////////////////////////////
// Edit Mode
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$editMode = ($id > 0);

/////////////////////////// Insert Block///////////////////////////////////

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    mysqli_begin_transaction($con);

    $account_number = mysqli_real_escape_string($con, $_POST['account_number']);
    $acc_name       = mysqli_real_escape_string($con, $_POST['acc_name']);
    $bank_branch    = mysqli_real_escape_string($con, $_POST['bank_branch']);
    $account_type   = mysqli_real_escape_string($con, $_POST['account_type_id']);
    $organization   = mysqli_real_escape_string($con, $_POST['org_id']);
    $project_id     = mysqli_real_escape_string($con, $_POST['Project']);
    $sub_prj        = mysqli_real_escape_string($con, $_POST['sub_prj']);
    $max_limit      = mysqli_real_escape_string($con, $_POST['max_limit']);
    $oper_nm       = !empty($_POST['oper_nm']) ? implode(',', $_POST['oper_nm']) : '';

    $operator_name     = isset($_POST['operator_name']) ? $_POST['operator_name'] : [];
    $operator_name     = array_map('intval', $operator_name); 
    $operator_name_str = implode(',', $operator_name);

    $remark         = mysqli_real_escape_string($con, $_POST['remark']);
    $created_by     = $_SESSION['ERP_SESS_ID'];
   
    $uploadFile = null;

    if (isset($_FILES['uploadFile']) && $_FILES['uploadFile']['error'] === UPLOAD_ERR_OK) {

        $fileName = $_FILES['uploadFile']['name'];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExt = ['jpg', 'jpeg', 'png'];
        if (!in_array($fileExt, $allowedExt)) {
            die("Only jpg, jpeg, png files are allowed");
        }

        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $newFileName = time() . '_' . uniqid() . '.' . $fileExt;
        $targetPath  = $targetDir . $newFileName;

        if (!move_uploaded_file($_FILES['uploadFile']['tmp_name'], $targetPath)) {
            die("File upload failed");
        }

        $uploadFile = $newFileName; //
    }
    

    // Get next no_of_times for this patty_id
    $timesSql = mysqli_query($con, "SELECT IFNULL(MAX(no_of_times), 0) AS max_times FROM fin_patty_cash_approval WHERE patty_id = '$last_id'");

    $timesRow = mysqli_fetch_object($timesSql);
    $no_of_times = $timesRow->max_times + 1;

    $accntnum = mysqli_real_escape_string($con, $_POST['account_number']);
    $dup_sql = "SELECT id FROM fin_patty_cash WHERE acc_number = '$accntnum' AND (patty_appr_status != 6 OR edit_version > 0) LIMIT 1";

    $dup_res = mysqli_query($con, $dup_sql);

    if ($dup_res && mysqli_num_rows($dup_res) > 0) {
        throw new Exception("Account Number already exists.");
    }


    // Insert Mode
    if (!$editMode) {
      try{


         $sql_main = "INSERT INTO fin_patty_cash 
            (acc_name, acc_number, bank_branch, acc_type, org_id, prj_id, subprj_id, maxtransit_limit, acc_operator_name,oper_nm, remark, attchment, created_by, created_on, no_of_times) 
            VALUES 
            ('$acc_name', '$account_number', '$bank_branch', '$account_type', '$organization', '$project_id', '$sub_prj', '$max_limit', '$operator_name_str','$oper_nm', '$remark',  " . ($uploadFile ? "'$uploadFile'" : " '' ") . ", '$created_by', NOW(), '$no_of_times' )";
        if (!mysqli_query($con, $sql_main)) {
            throw new Exception("Main table insert failed: " . mysqli_error($con));
        }
        $main_id = mysqli_insert_id($con); 


        $unique_id = 'PAM' . str_pad($main_id, 4, '0', STR_PAD_LEFT);
        $update_sql = "UPDATE fin_patty_cash 
                    SET unique_id = '$unique_id' 
                    WHERE id = '$main_id'";

        if (!mysqli_query($con, $update_sql)) {
            throw new Exception("Unique code update failed: " . mysqli_error($con));
        }
        
        ///////////////////////////////////
        $created_on   = date('Y-m-d H:i:s');
        $page_url     = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
        $menuid       = getMenuById($con,$page_url);
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $stat         = 0;
        $stage_no     = 0;
        $datefomat    = getdateformat($con); //D-M-Y
        //  $dts = date($datefomat, strtotime($dt));
        $table           = "fin_patty_cash_approval";
        $fieldname       = "patty_id";
        $refid           = $main_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        //$deptid          = $fetch->department_id;
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $sub_prj;
        $organization_id = $organization;
        $request_amount  = $max_limit;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);


        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                        
        $notificationmsg = "Petty Cash Account request for (Unique Id: ".$unique_id.") Created By  ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR']; //-ip address

        mysqli_query($con, "UPDATE `fin_patty_cash` SET `patty_stage_no` = '0',`patty_appr_status`='0' WHERE `id`='$main_id'");

        mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$main_id','$sessionid','0','0','$message','Raised','$created_on','$ip_address','$operator_name_str','$oper_nm','$max_limit','$no_of_times','1')");  

                  
        saveNotice($con, $main_id, "Petty Cash Account Details", '',"finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised"; 
        $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);



        /////////////////////
        mysqli_commit($con);

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Petty Cash Account Details Inserted Successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => { window.location.href='all_patty_request_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }else {
      try {

            $oldQry = mysqli_query($con, "SELECT * FROM fin_patty_cash WHERE id = '$id'");

            if (!$oldQry) {
                throw new Exception('Failed to fetch old values');
            }
            $oldData = mysqli_fetch_object($oldQry);

            if ((int)$oldData->patty_appr_status === 1) {
                $historyInsert = "INSERT INTO fin_patty_cash_edit_history (patty_id, old_acc_operator_name, old_oper_nm, old_maxtransit_limit, old_attachment, old_appr_status, old_created_by, old_created_on, ip_address, old_stage_no, old_approve_by, old_remark, old_no_of_times, old_edit_version)
                VALUES('$id','{$oldData->acc_operator_name}','{$oldData->oper_nm}','{$oldData->maxtransit_limit}','{$oldData->attchment}','{$oldData->patty_appr_status}','{$oldData->created_by}','{$oldData->created_on}','$ip_address','{$oldData->patty_stage_no}','{$oldData->patty_approve_by}', '{$oldData->remark}', '{$oldData->no_of_times}', '{$oldData->edit_version}')";
        
                if (!mysqli_query($con, $historyInsert)) {
                    throw new Exception('Edit history insert failed: ' . mysqli_error($con));
                }

                
                $countSql = "SELECT COUNT(*) AS total_edit 
                FROM fin_patty_cash_edit_history 
                WHERE patty_id = '$id'";
                $countRes = mysqli_query($con, $countSql);

                if (!$countRes) {
                    throw new Exception('Edit history count failed: ' . mysqli_error($con));
                }

                $countRow = mysqli_fetch_object($countRes);           
                $new_edit_version = ($countRow->total_edit == 1) ? 1 : $countRow->total_edit;
            
                $prev_no_of_times = (int)$oldData->no_of_times;
                $new_no_of_times = $prev_no_of_times + 1;

            } else {           
                $new_edit_version = (int)$oldData->edit_version;
                $new_no_of_times = (int)$oldData->no_of_times;
            }
            ///=====================================================================
            $updateMain = "UPDATE fin_patty_cash SET
                acc_operator_name = '$operator_name_str',
                oper_nm           = '$oper_nm',
                maxtransit_limit  = '$max_limit',
                edit_version      = '$new_edit_version',
                remark            = '$remark',
                created_by        = '$created_by',
                created_on        = NOW(),
                no_of_times       = '$new_no_of_times',
                active_status     = '0'
                " . (!empty($uploadFile) ? ", attchment = '$uploadFile'" : "") . "
            WHERE id = '$id'";

        
          if (!mysqli_query($con, $updateMain)) {
              throw new Exception("Update failed: " . mysqli_error($con));
          }
           $last_id =$id;

          ////////////////////////
            $created_on   = date('Y-m-d H:i:s');
            $page_url     = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
            $menuid       = getMenuById($con,$page_url);

            $sessionid    = $_SESSION['ERP_SESS_ID'];
            $stat         = 0;
            $stage_no     = 0;
            //  $dt = $fetch->dt;
            $datefomat = getdateformat($con); //D-M-Y
            $table           = "fin_patty_cash_approval";
            $fieldname       = "patty_id";
            $refid           = $main_id;
            $refcolmn        = "appr_status";
            $getfield        = "stage_remark";
            $empid           = $created_by;
            $deptid          = getdeptid($con, $empid);
            //$deptid          = $fetch->department_id;
            $approver_array  = array();
            $project_id      = $project_id;
            $subproj_id      = $sub_prj;
            $organization_id = $organization;
            $request_amount  = $max_limit;
            $hstg_nm         = "stage_no";
            $dtlsapprovercol = "act_prsn";
            

            $group_id_nm = "group_id";
            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);

        
          $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                  
          $notificationmsg = "Petty Cash Account request for (Unique Id: ".$unique_id.")Updated By".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
          $message         = $remark;
          $ip_address      = $_SERVER['REMOTE_ADDR']; 

         mysqli_query($con, "UPDATE fin_patty_cash_approval SET `appr_status`='94' WHERE `patty_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");   

              
          $updatmn = mysqli_query($con, "UPDATE fin_patty_cash SET patty_stage_no = '0',patty_appr_status='0',patty_approve_by='' WHERE id='$last_id'");
        

            $stage_remark =  (($fetch->patty_appr_status == 3)  ? 'Updated' : 'Updated');

          $update_mnhisrty = mysqli_query($con, "INSERT INTO `fin_patty_cash_approval`(`patty_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`acc_operator`,`oper_nam`,`max_limit`,`no_of_times`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','$operator_name_str','$oper_nm','$max_limit','$new_no_of_times','1')");  

        //   if (!mysqli_query($con, $update_mnhisrty)) {
        //       throw new Exception("Update failed: " . mysqli_error($con));
        //   }
   
          saveNotice($con, $last_id, "Petty Cash Account  Details", '',"finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

          $sts_dtls = "Updated"; 
          $module_dtls = "finance/patty_acc_mapping/patty_view.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // /////////////////////////
        mysqli_commit($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Petty Cash Account Details Updated successfully!',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {  window.location.href='all_patty_request_list.php?lo_type=my'; });
        </script>";
        exit;
      } catch (Exception $e) {
        mysqli_rollback($con);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: '".addslashes($e->getMessage())."',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => { history.back(); });
        </script>";
        exit;
      }
    }
  }catch (Exception $e) {
    // Outer catch for any unexpected errors in the POST request
    mysqli_rollback($con);
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            title: 'Critical Error!',
            text: '".addslashes($e->getMessage())."',
            icon: 'error',
            confirmButtonText: 'Go Back'
        }).then(() => { history.back(); });
    </script>";
    exit;
  }
}
?>

<link rel="stylesheet" type="text/css" href="patty.css" >
<title>Petty Cash Account: Suryam</title>
<div id="page-wrapper" class="container-fluid mt-4">
  <form name="form" id="formsubmit" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">

    <!--  Header -->
    <div class="col-lg-12 text-center rounded bg-success p-1">
        <h4 class="form-header-title"></i><?php echo $editMode ? 'Edit Petty Cash Account Form' : 'Petty Cash Account Raise Form'; ?></h4>
        <a href="#" onclick="location.href = document.referrer; return false;" aria-label="Go back to previous page" class="back-btn"> <i class="fa-duotone fa-square-left fa-2x"></i></a>
    </div>
  

    <!--  BASIC DETAILS -->
    <div class="panel">
        <div class="col-lg-12 section-heading">
            <h4><i class="fa fa-info-circle"></i> Basic Details</h4>
        </div>      
        <div class="panel-body">
            <div class="row">
               <!-- Account Name -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Account Number<span class="required-star">*</span></label>
                    <select name="account_id" id="account_id" class="form-control select2" <?php echo $editMode ? 'disabled' : ''; ?>>
                        <option value="">-- Select Account Number --</option>
                        <?php
                        $sql = "SELECT id, accntnum FROM fin_bankaccount GROUP BY accntnum ORDER BY accntnum ASC";
                        $res = mysqli_query($con, $sql);

                        while ($row = mysqli_fetch_assoc($res)) {
                            $selected = ($editMode && $row['accntnum'] == $acc_number) ? 'selected' : '';
                            echo '<option value="'.(int)$row['id'].'" '.$selected.'>'
                                . htmlspecialchars($row['accntnum']) .
                                '</option>';
                        }
                        ?>
                    </select>
                </div>
                <!-- Account Name -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Account Name<span class="required-star">*</span></label>
                    <input type="text" name="acc_name" id="acc_name" class="form-control" value="<?php echo htmlspecialchars($acc_name); ?>" readonly>
                </div>
                <!-- Bank & Branch -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Bank & Branch<span class="required-star">*</span></label>
                    <input type="text" name="bank_branch" id="bank_branch" class="form-control" value="<?php echo htmlspecialchars($bank_branch); ?>" readonly>
                </div>
                <?php
                $acc_type_text = ($fetch->acc_type == 1) ? 'Bank' : (($fetch->acc_type == 2) ? 'Working Capital' : '');
                ?>
                <!-- Account Type -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Account Type<span class="required-star">*</span></label>
                    <input type="text" name="account_type" id="account_type" class="form-control" value="<?php echo $acc_type_text; ?>" readonly>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Organization</label>
                    <input type="text" id="Organization" class="form-control" value="<?php echo $organisation; ?>" readonly>
                </div>

                <!-- Project -->
                <!-- <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Project</label>
                    <select name="Project" id="Project" class="form-control select2" <?php echo $editMode ? 'disabled' : ''; ?>>
                        <option value="">--Select Project--</option>
                        <?php
                        // $result = mysqli_query($con, "SELECT id, pname FROM prj_project ORDER BY pname ASC");
                        // while ($prj = mysqli_fetch_object($result)) {
                        //     $selected = ($prj->id == $fetch->prj_id) ? 'selected' : '';
                        //     echo '<option value="'.$prj->id.'" '.$selected.'>'
                        //         . htmlspecialchars($prj->pname) .
                        //         '</option>';
                        // }
                        ?>
                    </select>            
                </div> -->
                <!-- Sub Project -->
                <!-- <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Sub Project</label>
                    <select name="sub_prj" id="sub_prj" class="form-control select2" <?php// echo $editMode ? 'disabled' : ''; ?>>
                        <option value="">--Select Sub Project--</option>
                        <?php                       
                        ?>
                    </select>
                </div> -->
                <!-- Max Transaction Limit -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Max Transaction Limit (For One Req.) <span class="required-star">*</span></label>
                    <input type="number" name="max_limit" id="max_limit" class="form-control"
                        placeholder="Enter limit" min="0" step="1" value="<?php echo htmlspecialchars($maxtransit_limit); ?>">
                </div>
                <!--- attchment ---->
                <div class="col-lg-3 col-md-8 col-sm-12 form-group">
                    <label style="margin-top:8px; display:block;">Attachment (jpg, jpeg, png)</label>
                    <input type="file" name="uploadFile" id="uploadFile" class="form-control" accept=".jpg,.jpeg,.png">
                    <?php if ($editMode && !empty($attachment)) : ?>
                        <div class="mb-2">
                            <strong>Current File:</strong>
                            <a href="uploads/image/<?php echo htmlspecialchars($attachment); ?>" target="_blank">
                                <?php echo htmlspecialchars($attachment); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- HOCP -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>HOCP Name <span class="required-star">*</span></label>
                <select name="operator_name[]" id="operator_name" class="form-control select2" multiple>                    <option value="">-- Select Operator --</option>
                    <?php echo getActiveEmployeeselectOption($con, $fetch->acc_operator_name); ?>
                    </select>
                </div>

                <!-- ACCOUNT OPERTOR -->
                <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                    <label>Account Operator Name <span class="required-star">*</span></label>
                <select name="oper_nm[]" id="oper_nm" class="form-control select2" multiple>                    <option value="">-- Select Operator --</option>
                    <?php echo getActiveEmployeeselectOption($con, $fetch->oper_nm); ?>
                    </select>
                </div>
                
                <!-- Remark -->
                <div class="col-lg-3 col-md-8 col-sm-12 form-group">
                    <label>Remark<span class="required-star">*</span></label>
                    <textarea name="remark" id="remark" class="form-control"rows="2" placeholder="Enter remark..."></textarea>
                </div>
                <input type="hidden" name="account_number" id="account_number_hidden">
                <input type="hidden" name="account_type_id" id="account_type_id">
                <input type="hidden" id="org_id_hidden" name="org_id">
                <input type="hidden" name="Project" id="prj_id_hidden">
                <input type="hidden" name="sub_prj" id="subprj_id_hidden">

            </div>
        </div>
    </div>
    <!--  Submit Button -->
    <div class="text-right mb-4">
      <button type="submit" id="submitBtn" class="btn btn-success">
        <?php echo $editMode ? 'Update' : 'Submit'; ?>
      </button>
    </div>
  </form>
</div>

<!------------------------------>

<!-------------------------->
<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    $('#account_id').on('change', function () {
        var accId = $(this).val();

        if (accId !== '') {
            $.ajax({
                url: 'fetch_bank_account.php',
                type: 'POST',
                data: { acc_id: accId },
                dataType: 'json',
                success: function (res) {
                    
                    //  DEACTIVE CHECK (MISSING EARLIER)
                    if (res.status === 'deactive') {
                        Swal.fire({
                            icon: "error",
                            title: "Account Deactivated",
                            text: res.message
                        });

                        $('#account_id').val('').trigger('change');
                        $('#acc_name, #account_type, #bank_branch').val('');
                        return;
                    }
                    //  DUPLICATE CHECK
                    if (res.status === 'exists') {
                        Swal.fire({
                            icon: "warning",
                            title: "Already Exists",
                            text: "This Account Number already has an entry. You cannot add it again."
                        });

                        $('#account_id').val('').trigger('change');
                        $('#acc_name, #account_type, #bank_branch').val('');
                        return;
                    }
                    if (res.status === 'success') {
                        $('#acc_name').val(res.data.accnm || 'Not Available');
                        $('#account_number_hidden').val(res.data.accntnum || '');
                        $('#Organization').val(res.data.organisation || 'Not Available');
                        $('#org_id_hidden').val(res.data.org_id || '');
                        $('#prj_id_hidden').val(res.prj_id);
                        $('#subprj_id_hidden').val(res.subprj_id);
                        
                        // Use the label prepared by PHP (Bank or Working Capital)
                        $('#account_type').val(res.data.acc_type_label);
                        $('#account_type_id').val(res.data.acc_type);

                        // Format the Bank/Branch string
                        let bankBranch = 'Not Available';
                        if (res.data.bnkname && res.data.branch) {
                            bankBranch = res.data.bnkname + ' - ' + res.data.branch;
                        } else if (res.data.bnkname) {
                            bankBranch = res.data.bnkname;
                        }

                        $('#bank_branch').val(bankBranch);

                        
                    } else {
                        $('#acc_name').val('Not Available');
                        $('#account_type').val('Not Available');
                        $('#bank_branch').val('Not Available');
                    }
                }

            });
        } else {
            $('#acc_name, #account_type, #bank_branch').val('');
        }
    });


    $('#operator_name').on('change', function() {
    var operatorId = $(this).val();

    // alert(operatorId);
    
    if (operatorId !== '') {
        $.ajax({
            url: 'fetch_bank_account.php',
            type: 'POST',
            data: { operator_name: operatorId }, // This triggers the operator logic in PHP
            dataType: 'json',
            success: function(res) {
                if (res) {
                    // Populate Hidden ID fields for the INSERT query
                    $('#prj_id_hidden').val(res.prj_id);
                    $('#subprj_id_hidden').val(res.subprj_id);
                    
                } else {
                    resetProjectFields();
                }
            },
            error: function() {
                resetProjectFields();
            }
        });
    } else {
        resetProjectFields();
    }
});

function resetProjectFields() {
    $('#prj_id_hidden, #subprj_id_hidden, #prj_name_display, #subprj_name_display').val('');
}

    // --- 1. Sub Project Filtering Logic ---
    // $('#Project').on('change', function () {
    //     var projectId = $(this).val();
    //     var subProjectDropdown = $('#sub_prj');

    //     if (projectId !== '') {
    //         $.ajax({
    //             url: 'fetch_bank_account.php',
    //             type: 'POST',
    //             data: { project_id: projectId }, 
    //             dataType: 'html', 
    //             success: function (options) {
    //                 subProjectDropdown.html(options);
    //                 if (subProjectDropdown.hasClass("select2-hidden-accessible")) {
    //                     subProjectDropdown.select2();
    //                 }
    //             }
    //         });
    //     } else {
    //         subProjectDropdown.html('<option value="">--SUB PROJECT--</option>');
    //     }
    // });
});
</script>
<script>
function highlightField(fieldId, isError) {
  const $field = $('#' + fieldId);
  const $select2Container = $field.next('.select2-container');

   const errorStyle = {
    'outline': '2px solid red',
    'outline-offset': '-1px',
    'box-shadow': '0 0 6px rgba(255, 0, 0, 0.6)',
    'z-index': '999',
    'position': 'relative'
  };

  const clearStyle = {
    'outline': '',
    'outline-offset': '',
    'box-shadow': '',
    'z-index': '',
    'position': ''
  };

  if ($select2Container.length > 0) {
    // For Select2 dropdown
    $select2Container.css(isError ? errorStyle : clearStyle);
  } else {
    // For normal input/select
    $field.css(isError ? errorStyle : clearStyle);
  }
}
$(document).ready(function () {

  $('input, textarea').on('input change', function () {
    highlightField(this.id, false);
  });

  $('select').on('change', function () {
    highlightField(this.id, false);
  });

});
</script>
<script>
function validateForm() {

  highlightField("account_id", false);
  highlightField("organization", false);
  highlightField("max_limit", false);
  highlightField("operator_name", false);
  highlightField("remark", false);

  var accountId = $('#account_id').val();
  var orgId     = $('#organization').val();
  var maxLimit  = $('#max_limit').val();
  var operator  = $('#operator_name').val();
  var remark    = $('#remark').val().trim();

  // Account Number
  if (accountId === "") {
    highlightField("account_id", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please select an Account Number.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }

//   // Organization
//   if (orgId === "") {
//     highlightField("organization", true);
//     Swal.fire({
//       icon: "warning",
//       title: '<span class="swal-title-red">Missing Information</span>',
//       html: '<span class="swal-bold-text">Please select an Organization.</span>',
//       confirmButtonColor: "#35551bff"
//     });
//     return false;
//   }

  // Max Transaction Limit
  if (maxLimit === "" || parseInt(maxLimit) <= 0) {
    highlightField("max_limit", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Invalid Limit</span>',
      html: '<span class="swal-bold-text">Please enter a valid Max Transaction Limit.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }

  // HOCP Name
  if (!operator || operator.length === 0) {
    highlightField("operator_name", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please select an HOCP Name.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }

  // Remark
  if (remark === "") {
    highlightField("remark", true);
    Swal.fire({
      icon: "warning",
      title: '<span class="swal-title-red">Missing Information</span>',
      html: '<span class="swal-bold-text">Please enter Remark.</span>',
      confirmButtonColor: "#35551bff"
    });
    return false;
  }
  //attchment
   let fileInput = document.getElementById("uploadFile");

  if (fileInput.files.length > 0) {
    let file = fileInput.files[0];
    let allowedExt = ["jpg", "jpeg", "png"];
    let fileName = file.name.toLowerCase();
    let ext = fileName.split('.').pop();

    if (!allowedExt.includes(ext)) {
      Swal.fire({
        icon: "error",
        title: "Invalid Attachment",
        html: "<b>Only JPG, JPEG, PNG files are allowed.</b>",
        confirmButtonColor: "#35551bff"
      });

      fileInput.value = ""; 
      return false; 
    }
  }

    // const sessionUserId = <?php// echo (int)$_SESSION['ERP_SESS_ID']; ?>;
    // if (parseInt(operator) === parseInt(sessionUserId)) {
    //     highlightField("operator_name", true);
    //     Swal.fire({
    //         icon: "warning",
    //         title: '<span class="swal-title-red">Invalid Operator</span>',
    //         html: '<span class="swal-bold-text">Account Operator cannot be the same as the logged-in user.</span>',
    //         confirmButtonColor: "#35551bff"
    //     });
    //     return false;
    // }

  return true; 
}
</script>
<script>
document.getElementById('max_limit').addEventListener('input', function (e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>




