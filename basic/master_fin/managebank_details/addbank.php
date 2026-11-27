<?php
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
    require_once('../../new_header.php'); 
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php'); 
    
    //Rashmi's Activity start
    include_once("../../erp_reports/all_activity/function.php");
    
    $module          = "Master Data";
    $sub_module      = "Finance";
    $sub_sub_module  = "Manage Bank Account";
    
    $ip_address      = $_SERVER['REMOTE_ADDR'];
    $sessionid       = $_SESSION['ERP_SESS_ID'];
    //Rashmi's Activity end
?>
<?php
    if (isset($_POST['bnksbmt'])){// Add query
        $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
        $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']); 
        $aliasname = mysqli_real_escape_string($con, $_POST['aliasname']); 
        $branch = mysqli_real_escape_string($con, $_POST['branch']);
        $accnum = mysqli_real_escape_string($con, $_POST['accnum']);
        $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
        $location = mysqli_real_escape_string($con, $_POST['location']);
        $cifno = mysqli_real_escape_string($con, $_POST['cifno']);
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $updated_at = date('Y-m-d H:i:s'); 
        $devremarks = mysqli_real_escape_string($con, $_POST['devremarks']);
        $check=mysqli_query($con,"SELECT * FROM fin_bank WHERE orgname='$orgname' AND nickname ='$bnkname' AND bnkname='$aliasname' AND branch='$branch' AND accnum='$accnum' AND ifsc='$ifsc' AND cifno='$cifno' AND `status` != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0){
            $msg="Bank Account Number Already Exists....";
        }else{
            $query = "INSERT INTO `fin_bank` (`orgname`, `nickname`, `cifno`, `bnkname`, `branch`, `accnum`, `ifsc`, `location`, `chequebook`, `account_doc`, `passbook`, `created_on`, `created_by`, `status`, `updated_at`, `stage_no`,`approved_by`,`remark`) VALUES ('$orgname','$bnkname','$cifno','$aliasname', '$branch', '$accnum','$ifsc','$location','','','','$created_on','$created_by', '0','$updated_at','0','0','$devremarks')";
            $sql = mysqli_query($con, $query);
            $insid = $con->insert_id;
            
            $allowed_ext = ['pdf', 'doc', 'png', 'jpg', 'jpeg', 'csv', 'xls', 'xlsx', 'jfif', 'gif', 'bmp', 'tiff', 'svg', 'webp'];
            //chequebook upload
            $chqattachment = array();
            foreach ($_FILES['chequebook']['name'] as $i => $chequebook){
                $chqfile = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_FILENAME); 
                $chqext = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_EXTENSION);
                if (in_array(strtolower($chqext), $allowed_ext)) {
                    $cheque_attch = $chqfile . '-' . time() . '.' . $chqext;
                    move_uploaded_file($_FILES["chequebook"]["tmp_name"][$i], '../bankaccountdetails/' . $cheque_attch);
                    $chqattachment[] = $cheque_attch;
                }
            }
            $nchqattachment = implode(",", $chqattachment);
            //account opening document upload 
            $accattachment = array();
            foreach ($_FILES['account_doc']['name'] as $ac => $accdoc) {
                $accfile = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_FILENAME); 
                $accext = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_EXTENSION);
                if (in_array(strtolower($accext), $allowed_ext)) {
                    $account_attch = $accfile . '-' . time() . '.' . $accext;
                    move_uploaded_file($_FILES["account_doc"]["tmp_name"][$ac], '../bankaccountdetails/' . $account_attch);
                    $accattachment[] = $account_attch;
                }
            }
            $naccattachment = implode(",", $accattachment);
            //passbook upload
            $passattachment = array();
            foreach ($_FILES['passbook']['name'] as $p => $passbook) {
                $passfile = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_FILENAME); // Returns Filename without extention
                $passext = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_EXTENSION); // Returns extention without Filename
                if (in_array(strtolower($passext), $allowed_ext)) {
                    $passbook_attch = $passfile . '-' . time() . '.' . $passext;
                    move_uploaded_file($_FILES["passbook"]["tmp_name"][$p], '../bankaccountdetails/' . $passbook_attch);
                    $passattachment[] = $passbook_attch;
                }
            }
            $npassattachment = implode(",", $passattachment);

            $queryf = "UPDATE `fin_bank` SET `chequebook`= '$nchqattachment',`account_doc`= '$naccattachment',`passbook`='$npassattachment'  WHERE id = '$insid'";
            $sqlf = mysqli_query($con, $queryf);
          
            if ($sql){
                //$last_inserted_id = mysqli_insert_id($con);
                $history_message = "Bank Account Number: $accnum added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "NULL"; 
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $ip_address = getenv("REMOTE_ADDR");
                $history_query = "INSERT INTO `fin_bank_history_details` (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`) VALUES ('$insid', '$history_message', '$hold_days', '$created_at', '$created_by', '$remark', '$stage_no', '$hold_end_date', '$approve_status','$ip_address')";
                $history_sql = mysqli_query($con, $history_query);
                if ($history_sql){
                    if (isset($_POST['moredoc']) && $_POST['moredoc'] == "YES") {
                        if (!empty($_POST['moredoc_label']) && is_array($_POST['moredoc_label'])) { 
                            $total_labels = count(array_unique($_POST['moredoc_label']));
                            if ($total_labels > 0) {
                                for ($i = 0; $i < $total_labels; $i++) {
                                    $label = mysqli_real_escape_string($con, $_POST['moredoc_label'][$i]);
                                    $stagechk = mysqli_query($con, "SELECT * FROM `fin_bank_moredocs` WHERE parent_id = '$insid' AND document_name='$label'");
                                    $chkcount = mysqli_num_rows($stagechk);
                                    
                                    if ($chkcount > 0) {
                                        continue;
                                    }
                    
                                   
                                    $querydoc = "INSERT INTO `fin_bank_moredocs`(`parent_id`, `document_name`, `attachment`, `status`) 
                                                 VALUES ('$insid','$label','','1')";
                                    $sqldoc = mysqli_query($con, $querydoc);
                                    $insdocid = $con->insert_id;
                    
                                    if (!empty($_FILES['moreattachment']['name'][$i])) {
                                        $mdocfile = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_FILENAME);
                                        $mdocext = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_EXTENSION);
                                        
                                        if (in_array(strtolower($mdocext), $allowed_ext)) {
                                            $moreattachment = $mdocfile . '-' . time() . '.' . $mdocext;
                                            move_uploaded_file($_FILES["moreattachment"]["tmp_name"][$i], '../bankaccountdetails/' . $moreattachment);
                                    
                                            // Update the attachment field
                                            $queryupmdoc = "UPDATE `fin_bank_moredocs` SET `attachment`='$moreattachment' WHERE id = '$insdocid'";
                                            $sqlupmdoc = mysqli_query($con, $queryupmdoc);
                                        }
                                    }
                                }
                            }
                        }
                    }
                    // ///*******notification add*********///
                    $page_url = "master_fin/managebank_details/mngbankaccount.php";
                    $menuid = getMenuById($con, $page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $insid;
                    $approval_date = date("Y-m-d H:i:s");
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $dept_id, $reqstamnt, $empid);
                    $status_type = "Added";
                    $notmsg = "Bank Account Number. " . $accnum . " added by " . $_SESSION['ERP_SESS_FULLNAME'] . " is awaiting for First Stage Approval";
                     saveNotice($con, $refdata1, "Bank Account Number", '', "master_fin/managebank_details/viewbankaccount.php?id=$refdata1&menuid=$menuid", $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    //Rashmi's Activity start
                    $sts_dtls = "Raised";
                    $module_dtls = "master_fin/managebank_details/viewbankaccount.php?id=" . $insid;
                    $sub_sub_module2 = "Add Bank Account Number Details";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                    //Rashmi's Activity end
                    // /*notification */
                    echo "<script>alert('Bank Account Number Details Added Successfully.')</script>";
                    echo "<script>";
                    echo "document.location='mngbankaccount.php'";
                    echo "</script>";
                }
            }
        }

    }
?>
<?php
    if (isset($_POST['upbnksbmt'])) // Update query
    {
        $id = $_GET['id'];
        $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
        $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
        $aliasname = mysqli_real_escape_string($con, $_POST['aliasname']);
        $branch = mysqli_real_escape_string($con, $_POST['branch']);
        $accnum = mysqli_real_escape_string($con, $_POST['accnum']);
        $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
        $location = mysqli_real_escape_string($con, $_POST['location']);
        $cifno = mysqli_real_escape_string($con, $_POST['cifno']);
        $updated_at = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $devremarks = mysqli_real_escape_string($con, $_POST['devremarks']);

        $up = "UPDATE `fin_bank` SET `orgname`='$orgname',`nickname`='$bnkname', `bnkname`='$aliasname', `branch`='$branch',`accnum`='$accnum', `ifsc`='$ifsc', `location`='$location',`cifno`='$cifno',`updated_at`='$updated_at',`status`='0',`approved_by` = '0',`remark` = '$devremarks' WHERE `id`=" . $id;
        $upsql = mysqli_query($con, $up);

        $sql_fetch = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id` = $id");
        $fetch = mysqli_fetch_object($sql_fetch);

        $chequebookfile = $fetch->chequebook;
        $account_docfile = $fetch->account_doc;
        $passbookfile = $fetch->passbook;

        $allowed_ext = ['pdf', 'doc', 'png', 'jpg', 'jpeg', 'csv', 'xls', 'xlsx', 'jfif', 'gif', 'bmp', 'tiff', 'svg', 'webp'];

        $chqattachment = [];
        $accattachment = [];
        $passattachment = [];

        if (!empty(array_filter($_FILES['chequebook']['name']))) {
            foreach (explode(',', $chequebookfile) as $newchqfile) {
                if (file_exists('../bankaccountdetails/' . $newchqfile)) {
                    unlink('../bankaccountdetails/' . $newchqfile);
                }
            }
            foreach ($_FILES['chequebook']['name'] as $i => $chequebook) {
                $chqfile = pathinfo($chequebook, PATHINFO_FILENAME);
                $chqext = pathinfo($chequebook, PATHINFO_EXTENSION);
                if (in_array(strtolower($chqext), $allowed_ext)) {
                    $cheque_attch = $chqfile . '-' . time() . '.' . $chqext;
                    move_uploaded_file($_FILES['chequebook']['tmp_name'][$i], '../bankaccountdetails/' . $cheque_attch);
                    $chqattachment[] = $cheque_attch;
                }
            }
        } else {
            $chqattachment = explode(',', $chequebookfile);
        }

        if (!empty(array_filter($_FILES['account_doc']['name']))) {
            foreach (explode(',', $account_docfile) as $newaccfile) {
                if (file_exists('../bankaccountdetails/' . $newaccfile)) {
                    unlink('../bankaccountdetails/' . $newaccfile);
                }
            }
            foreach ($_FILES['account_doc']['name'] as $ac => $accdoc) {
                $accfile = pathinfo($accdoc, PATHINFO_FILENAME);
                $accext = pathinfo($accdoc, PATHINFO_EXTENSION);
                if (in_array(strtolower($accext), $allowed_ext)) {
                    $account_attch = $accfile . '-' . time() . '.' . $accext;
                    move_uploaded_file($_FILES['account_doc']['tmp_name'][$ac], '../bankaccountdetails/' . $account_attch);
                    $accattachment[] = $account_attch;
                }
            }
        } else {
            $accattachment = explode(',', $account_docfile);
        }

        if (!empty(array_filter($_FILES['passbook']['name']))) {
            foreach (explode(',', $passbookfile) as $newpassfile) {
                if (file_exists('../bankaccountdetails/' . $newpassfile)) {
                    unlink('../bankaccountdetails/' . $newpassfile);
                }
            }
            foreach ($_FILES['passbook']['name'] as $p => $passbook) {
                $passfile = pathinfo($passbook, PATHINFO_FILENAME);
                $passext = pathinfo($passbook, PATHINFO_EXTENSION);
                if (in_array(strtolower($passext), $allowed_ext)) {
                    $passbook_attch = $passfile . '-' . time() . '.' . $passext;
                    move_uploaded_file($_FILES['passbook']['tmp_name'][$p], '../bankaccountdetails/' . $passbook_attch);
                    $passattachment[] = $passbook_attch;
                }
            }
        } else {
            $passattachment = explode(',', $passbookfile);
        }

        $nchqattachment = implode(",", $chqattachment);
        $naccattachment = implode(",", $accattachment);
        $npassattachment = implode(",", $passattachment);

        $queryf = "UPDATE `fin_bank` SET `chequebook`= '$nchqattachment', `account_doc`= '$naccattachment', `passbook`= '$npassattachment' WHERE id = '$id'";
        $sqlf = mysqli_query($con, $queryf);

        
        $historyMessage = "Bank Account: ".$accnum." updated successfully. ";
        $holdDays = 0; 
        $createdAt = date('Y-m-d H:i:s');
        $createdBy = $_SESSION['ERP_SESS_ID'];
        $remark =  "Updated Bank Account Number";
        $stageNo = 0; 
        $holdEndDate = null; 
        $approveStatus = 0; 
        $parent_id = $id;
        $ip_address = getenv("REMOTE_ADDR");
        
        $historyQuery = "INSERT INTO `fin_bank_history_details` (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`) VALUES ('$parent_id', '$historyMessage', '$holdDays', '$createdAt', '$createdBy', '$remark', '$stageNo', '$holdEndDate', '$approveStatus','$ip_address')";
        $historySql = mysqli_query($con, $historyQuery);

        if ($upsql && $historySql) {
             if (isset($_POST['moredoc']) && $_POST['moredoc'] == 'NO') {
                $deleteQuery = "DELETE FROM `fin_bank_moredocs` WHERE `parent_id` = '$id'";
                mysqli_query($con, $deleteQuery);
            } else if (!empty($_POST['moredoc_label']) && is_array($_POST['moredoc_label'])) {
                $total_labels = count($_POST['moredoc_label']);
            
                $existingDataQuery = "SELECT `id`, `document_name`, `attachment` FROM `fin_bank_moredocs` WHERE parent_id = '$id'";
                $result = mysqli_query($con, $existingDataQuery);
                $existingData = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $existingData[$row['document_name']] = $row;
                }
            
                for ($i = 0; $i < $total_labels; $i++) {
                    $label = mysqli_real_escape_string($con, $_POST['moredoc_label'][$i]);
            
                    if (isset($existingData[$label])) {
                        $existingId = $existingData[$label]['id'];
                        $existingAttachment = $existingData[$label]['attachment'];
                        $newAttachment = $existingAttachment;
            
                        if (!empty($_FILES['moreattachment']['name'][$i])) {
                            $mdocfile = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_FILENAME);
                            $mdocext = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_EXTENSION);
            
                            if (in_array(strtolower($mdocext), $allowed_ext)) {
                                $newAttachment = $mdocfile . '-' . time() . '.' . $mdocext;
                                $upload_path = '../bankaccountdetails/' . $newAttachment;
            
                                if (move_uploaded_file($_FILES["moreattachment"]["tmp_name"][$i], $upload_path)) {
                                    $queryUpdate = "UPDATE `fin_bank_moredocs` SET `attachment` = '$newAttachment' WHERE id = '$existingId'";
                                    mysqli_query($con, $queryUpdate);
                                }
                            }
                        }
                    } else {
                        $querydoc = "INSERT INTO `fin_bank_moredocs` (`parent_id`, `document_name`, `attachment`, `status`) 
                                     VALUES ('$id', '$label', '', '1')";
                        $sqldoc = mysqli_query($con, $querydoc);
            
                        if ($sqldoc) {
                            $insdocid = mysqli_insert_id($con);
                            if (!empty($_FILES['moreattachment']['name'][$i])) {
                                $mdocfile = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_FILENAME);
                                $mdocext = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_EXTENSION);
            
                                if (in_array(strtolower($mdocext), $allowed_ext)) {
                                    $moreattachment = $mdocfile . '-' . time() . '.' . $mdocext;
                                    $upload_path = '../bankaccountdetails/'. $moreattachment;
            
                                    if (move_uploaded_file($_FILES["moreattachment"]["tmp_name"][$i], $upload_path)) {
                                      echo  $queryupmdoc = "UPDATE `fin_bank_moredocs` SET `attachment` = '$moreattachment' WHERE id = '$insdocid'";exit;
                                        mysqli_query($con, $queryupmdoc);
                                    }
                                }
                            }
                        } else {
                            echo "Error inserting document: " . mysqli_error($con);
                        }
                    }
                }
            }
            ///*******notification add*********///
            $page_url = "master_fin/managebank_details/mngbankaccount.php";
            $menuid = getMenuById($con, $page_url); 
            $empid = $_SESSION['ERP_SESS_ID']; 
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $refdata1 = $id;
            $approval_date = date("Y-m-d H:i:s");
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $dept_id, $reqstamnt, $empid);
            $status_type = "Updated";
            $notmsg = "Bank Account Number. " . $accnum . " updated by " . $_SESSION['ERP_SESS_FULLNAME'] . " is awaiting for First Stage Approval";
             saveNotice($con, $refdata1, "Bank Account Number", '', "master_fin/managebank_details/viewbankaccount.php?id=$refdata1&menuid=$menuid", $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
            //Rashmi's Activity start
            $sts_dtls = "Updated";
            $module_dtls = "master_fin/managebank_details/viewbankaccount.php?id=" . $id;
            $sub_sub_module2 = "Update Bank Account Number Details";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity end
            /*notification */
            echo "<script>alert('Bank Account Number Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mngbankaccount.php'";
            echo "</script>";
        }
    }
?>
<?php
    if (isset($_GET['id'])) // Fetch query w.r.t `id`
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con, "SELECT `id`, `orgname`, `nickname`, `cifno`, `bnkname`, `branch`, `accnum`, `ifsc`, `location`, `chequebook`, `account_doc`, `passbook`, `created_on`, `created_by`, `status`, `updated_at`, `stage_no`, `approved_by`,`remark` FROM `fin_bank` WHERE `id`=" . $id);
        $row = mysqli_fetch_object($fetch);
        
        $moreDocsQuery = mysqli_query($con, "SELECT `id`, `parent_id`, `document_name`, `attachment`, `status` FROM `fin_bank_moredocs` WHERE `parent_id` = $id");
        $moreDocs = [];
        while ($doc = mysqli_fetch_object($moreDocsQuery)) {
            $moreDocs[] = $doc;
        }
    }
?>
<title><?php if (isset($_GET['id'])) {echo "Update Bank Account Number";} else {echo "Add Bank Account Number";} ?> : Suryam Group</title>
<style>
    .error-field {
        border-color: red !important;
        box-shadow: 0 0 5px red;
    }

    .error-message {
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Update Bank Account Number Details"; } else { echo "Add Bank Account Number Details" ;} ?>
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="orgname">Organisation Name:</label>
                                        <select class="form-control select2" name="orgname" id="orgname">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $org = $row->orgname;
                                                $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE
                                                    `id`='$org'");
                                                $fchorg = mysqli_fetch_object($gtorg);
                                                echo "<option value='" . $fchorg->id . "'>" . $fchorg->organisation . "</option>";
                                            }
                                            ?>
                                            <option value="">--- Select Organisation Name ---</option>
                                            <?php
                                            $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE
                                                    `status`='1'");
                                            while ($fthorg = mysqli_fetch_object($getorgs)) {
                                                echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                            }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errororgname" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="orgnamemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="nknm">Bank Name:</label>
                                        <select name="bnkname" id="bnkname" class="form-control select2">
                                            <?php if (isset($_GET['id'])) {
                                                $nicknbn = $row->nickname; // bank id
                                                $getnkm = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`='$nicknbn' ORDER BY `bankname` ASC");
                                                $fetnkm = mysqli_fetch_object($getnkm);
                                                echo "<option value='" . $fetnkm->id . "'>" . $fetnkm->bankname . "</option>";
                                            } ?>
                                            <option value="">---Select Bank Name---</option>
                                            <?php
                                            $slbnkm = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `status`='1' ORDER BY `bankname` ASC");
                                            while ($fetnknm = mysqli_fetch_object($slbnkm)) {
                                                echo "<option value='" . $fetnknm->id . "'>" . $fetnknm->bankname . "</option>";
                                            }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorbnkname" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="bnknamemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="aliasname">Alias Name:</label>
                                        <input list="banks" class="form-control" name="aliasname" id="aliasname" value="<?php if (isset($_GET['id'])) {echo $row->bnkname;} ?>" placeholder="Name of The Bank..." autocomplete='off'>
                                        <div class="col-md-12" id="erroraliasname" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="aliasnamemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="branch">Branch Name:</label>
                                        <input type="text" class="form-control" name="branch" id="branch" value="<?php if (isset($_GET['id'])) {echo $row->branch;} ?>" placeholder="Name of The Branch..." autocomplete='off'>
                                        <div class="col-md-12" id="errorbranch" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="branchmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="accnum">Account Number:</label>
                                        <input type="text" class="form-control" name="accnum" id="accnum" value="<?php if (isset($_GET['id'])) {echo $row->accnum;} ?>" placeholder="Mention The Account Number..." autocomplete='off' onkeypress="return isNumber(event)">
                                        <div class="col-md-12" id="erroraccnum" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="accnummsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ifsc">IFSC Code:</label>
                                        <input type="text" class="form-control" name="ifsc" id="ifsc" value="<?php if (isset($_GET['id'])) {echo $row->ifsc;} ?>" placeholder="IFSC Code of The Branch..." autocomplete='off'>
                                        <div class="col-md-12" id="errorifsc" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="ifscmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="location">Location:</label>
                                        <select name="location" class="form-control select2" id="location" required>
                                            <?php
                                            if (isset($_GET['id'])) { // Only for Update Purpose

                                                $locqry = mysqli_query($con, "SELECT * FROM `fin_location` WHERE `id` = " . $row->location . " and `status`='1' ORDER BY `lname` ASC");
                                                $getloc = mysqli_fetch_object($locqry);

                                                echo '<option value="' . $getloc->id . '">' . $getloc->lname . '</option>';
                                            }
                                            ?>
                                            <option>--- Location of The Branch ---</option>
                                            <?php
                                            $lctnqry = "SELECT * FROM `fin_location` where `status`='1' ORDER BY `lname` ASC";
                                            $fetlctnqry = mysqli_query($con, $lctnqry);

                                            while ($getlctn = mysqli_fetch_object($fetlctnqry)) {
                                                echo '<option value="' . $getlctn->id . '">' . $getlctn->lname . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorlocation" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="locationmsg"></span>
                                        </div>
                                    </div>
                                </div>   
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cifno">CIF No/ CRN No:</label>
                                        <input type="text" name="cifno" id="cifno" class="form-control" value="<?php if (isset($_GET['id'])) {echo $row->cifno;} ?>" placeholder="CIF No/ CRN No..." autocomplete="off">
                                        <div class="col-md-12" id="errorcifno" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="cifnomsg"></span>
                                        </div>
                                    </div>
                                </div> 
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cifno">Cheque Book:</label>
                                        <input type="file" name="chequebook[]" id="chequebook" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="<?php if (isset($_GET['id'])) {echo $row->chequebook;} ?>" multiple>
                                        <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                        <div class="col-md-12" id="errorchkbook" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="chkbookmsg"></span>
                                        </div>
                                        <?php if (!empty($row->chequebook)) { ?>
                                            <div>Existing Cheque Book: <a href="bankaccountdetails/<?php echo $row->chequebook; ?>" target="_blank"><?php echo $row->chequebook; ?></a></div>
                                        <?php } ?>
                                    </div>
                                </div> 
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cifno">Account Opening Document:</label>
                                        <input type="file" name="account_doc[]" id="account_doc" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" multiple>
                                        <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                        <div class="col-md-12" id="erroraccdoc" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="accdocmsg"></span>
                                        </div>
                                        <?php if (!empty($row->account_doc)) { ?>
                                            <div>Existing Account Opening Document: <a href="bankaccountdetails/<?php echo $row->account_doc; ?>" target="_blank"><?php echo $row->account_doc; ?></a></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cifno">Passbook:</label>
                                        <input type="file" name="passbook[]" id="passbook" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" multiple>
                                        <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                        <div class="col-md-12" id="errorpassbook" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="passbookmsg"></span>
                                        </div>
                                        <?php if (!empty($row->passbook)) { ?>
                                            <div>Existing Passbook: <a href="bankaccountdetails/<?php echo $row->passbook; ?>" target="_blank"><?php echo $row->passbook; ?></a></div>
                                        <?php } ?>
                                    </div>
                                </div>    
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cifno">Do you want to upload more documents:</label><br>
                                        <input type="radio" name="moredoc" class="moredoc" value="YES" style="padding: 5px;" <?= !empty($moreDocs) ? 'checked' : '' ?>> YES
                                        <input type="radio" name="moredoc" class="moredoc" value="NO" style="padding: 5px;" <?= empty($moreDocs) ? 'checked' : '' ?>> NO
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px; display: <?= !empty($moreDocs) ? 'block' : 'none' ?>;" id="moredocdiv">
                                
                                    <div id="newmoredoc" >
                                        <?php if(isset($_GET['id']) ){
                                            if(!empty($moreDocs)){
                                                foreach ($moreDocs as $index => $attch) { ?>
                                                <div class="row" style="margin-top: 10px;" id="append">
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <label for="more doc">Document Name:</label>
                                                            <input type="text" name="moredoc_label[]" class="form-control" placeholder="Document Name" value="<?= $attch->document_name ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <label for="">Upload Document</label>
                                                            <input type="file" name="moreattachment[]" class="form-control" accept=".jpg, .jpeg, .png">
                                                            <?php if (!empty($attch->attachment)) { ?>
                                                                <div>Existing Document: 
                                                                    <a href="../bankaccountdetails/<?= htmlspecialchars($attch->attachment) ?>" target="_blank"><?= htmlspecialchars($attch->attachment) ?></a>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2" style="padding-top: 15px;">
                                                        <?php if ($index === 0) { ?>
                                                            <button type="button" class="btn btn-primary" id="addmore"><strong>+</strong></button>
                                                        <?php } else { ?>
                                                            <button type="button" class="btn btn-danger btn-xs " id="remove">X</button>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <?php 
                                                } 
                                            }else{
                                                ?>
                                                <div class="row" style="margin-top: 10px;" id="append">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="more doc">Document Name:</label>
                                                        <input type="text" id ="moredoc_label" name="moredoc_label[]" class="form-control" placeholder="Document Name" value="<?= $attch->document_name ?>">
                                                    </div>
                                                    <div class="col-md-12" id="errormore doc" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="more docmsg"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Upload Document</label>
                                                        <input type="file" id="moreattachment" name="moreattachment[]" class="form-control" accept=".jpg, .jpeg, .png" require>
                                                        <?php if (!empty($attch->attachment)) { ?>
                                                            <div>Existing Document: 
                                                                <a href="../bankaccountdetails/<?= htmlspecialchars($attch->attachment) ?>" target="_blank"><?= htmlspecialchars($attch->attachment) ?></a>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-12" id="errormoreattachment" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="moreattachmentmsg"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2" style="padding-top: 15px;">
                                                    
                                                        <button type="button" class="btn btn-primary" id="addmore"><strong>+</strong></button>
                                                    
                                                </div>
                                            </div>
                                                <?php
                                            }
                                        }else{
                                            ?>
                                            <div class="row" style="margin-top: 10px;" id="append">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="more doc">Document Name:</label>
                                                        <input type="text" id ="moredoc_label" name="moredoc_label[]" class="form-control" placeholder="Document Name" value="<?= $attch->document_name ?>">
                                                    </div>
                                                    <div class="col-md-12" id="errormore doc" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="more docmsg"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="">Upload Document</label>
                                                        <input type="file" id="moreattachment" name="moreattachment[]" class="form-control" accept=".jpg, .jpeg, .png" require>
                                                        <?php if (!empty($attch->attachment)) { ?>
                                                            <div>Existing Document: 
                                                                <a href="../bankaccountdetails/<?= htmlspecialchars($attch->attachment) ?>" target="_blank"><?= htmlspecialchars($attch->attachment) ?></a>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="col-md-12" id="errormoreattachment" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="moreattachmentmsg"></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2" style="padding-top: 15px;">
                                                    
                                                        <button type="button" class="btn btn-primary" id="addmore"><strong>+</strong></button>
                                                    
                                                </div>
                                            </div>
                                            <?php 
                                        } ?>
                                    </div>       
                                </div>   
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="devremarks">Remark:</label><br>
                                            <textarea class="form-control" name="devremarks" id="devremarks" placeholder="Enter Remarks..." autocomplete="off"><?php if (isset($_GET['id'])) {echo $row->remark;} ?></textarea>
                                        </div>
                                        <div class="col-md-12" id="errordevremarks" style="display:none;" align="center">
                                            <span style="color:red;font-size: 12px;" id="devremarksmsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if (isset($_GET['id'])) {echo "upbnksbmt";} else {echo "bnksbmt";} ?>" id="bnksbmt" value="<?php if (isset($_GET['id'])) {echo "UPDATE";} else {echo "ADD";} ?>" class="btn btn-success mr-2" style="margin-left: auto; display: block; width: fit-content;width: 100px;">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"></form>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        // //form validation
         $("#bnksbmt").click(function() {
            var orgname = $("#orgname").val();
            var bnkname = $("#bnkname").val();
            var aliasname = $("#aliasname").val();
            var branch = $("#branch").val();
            var accnum = $("#accnum").val();
            var ifsc = $("#ifsc").val();
            var location = $("#location").val();
            var cifno = $("#cifno").val();
            var chequebook = $("#chequebook").val();
            var account_doc = $("#account_doc").val();
            var passbook = $("#passbook").val();
            var radiobtn = $("input[name='moredoc']:checked").val();
            var devremark = $("#devremarks").val();
            // Checking for Blank Fields.

            const productsD = document.getElementsByName("moredoc_label[]");
            const attachments = document.getElementsByName("moreattachment[]");

            var isEditMode = "<?php echo isset($_GET['id']) ? 'true' : 'false'; ?>";

            if (orgname == '') {
                $("#orgnamemsg").html("! Select Organisation");
                $("#errororgname").show().delay(6000).fadeOut();
                $('#orgname').css("border", "1px solid #ec1313");
                $("#orgname").delay(5000).css("border", "1px solid #ccc");
                $('#orgname').focus();
                return false;
            }if (bnkname == '') {
                $("#bnknamemsg").html("! Select Bank Name");
                $("#errorbnkname").show().delay(6000).fadeOut();
                $('#bnkname').css("border", "1px solid #ec1313");
                $("#bnkname").delay(5000).css("border", "1px solid #ccc");
                $('#bnkname').focus();
                return false;
            }if (aliasname == '') {
                $("#aliasnamemsg").html("! Enter Alias Name Of Bank");
                $("#erroraliasname").show().delay(6000).fadeOut();
                $('#aliasname').css("border", "2px solid #ec1313");
                $('#aliasname').focus();
                setTimeout(function() {
                $('#aliasname').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }if (branch == '') {
                $("#branchmsg").html("! Enter The Branch Name");
                $("#errorbranch").show().delay(6000).fadeOut();
                $('#branch').css("border", "2px solid #ec1313");
                $('#branch').focus();
                setTimeout(function() {
                $('#branch').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }if (accnum == '') {
                $("#accnummsg").html("! Provide The Account Number");
                $("#erroraccnum").show().delay(6000).fadeOut();
                $('#accnum').css("border", "2px solid #ec1313");
                $('#accnum').focus();
                setTimeout(function() {
                $('#accnum').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }if (ifsc == '') {
                $("#ifscmsg").html("! Enter the IFSC Code of the Branch");
                $("#errorifsc").show().delay(6000).fadeOut();
                $('#ifsc').css("border", "2px solid #ec1313");
                $('#ifsc').focus();
                setTimeout(function() {
                $('#ifsc').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }if (location == '' || location === '--- Location of The Branch ---') {
                $("#locationmsg").html("! Enter the Location Where the Branch exists");
                $("#errorlocation").show().delay(6000).fadeOut();
                $('#location').css("border", "1px solid #ec1313");
                $('#location').focus();
                return false;
            }if (cifno == '') {
                $("#cifnomsg").html("! Enter the CIF No/ CRN No");
                $("#errorcifno").show().delay(6000).fadeOut();
                $('#cifno').css("border", "2px solid #ec1313");
                $('#cifno').focus();
                setTimeout(function() {
                $('#cifno').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }if (isEditMode === 'false') {
                if (chequebook == '') {
                    $("#chkbookmsg").html("! Provide Chequebook attachment");
                    $("#errorchkbook").show().delay(6000).fadeOut();
                    $('#chequebook').css("border", "2px solid #ec1313");
                    $('#chequebook').focus();
                    setTimeout(function() {
                        $('#chequebook').css("border", "1px solid #ccc");
                    }, 5000);
                    return false;
                }
                if (account_doc == '') {
                    $("#accdocmsg").html("! Provide account opening documents ");
                    $("#erroraccdoc").show().delay(6000).fadeOut();
                    $('#account_doc').css("border", "2px solid #ec1313");
                    $('#account_doc').focus();
                    setTimeout(function() {
                        $('#account_doc').css("border", "1px solid #ccc");
                    }, 5000);
                    return false;
                }
                if (passbook == '') {
                    $("#passbookmsg").html("! Provide passbook attachment");
                    $("#errorpassbook").show().delay(6000).fadeOut();
                    $('#passbook').css("border", "2px solid #ec1313");
                    $('#passbook').focus();
                    setTimeout(function() {
                        $('#passbook').css("border", "1px solid #ccc");
                    }, 5000);
                    return false;
                }
            }if(radiobtn =='YES'){
                for (let i = 0; i < productsD.length; i++) {
                    if (productsD[i].value.trim() === '') {  // Trim to remove extra spaces
                        $("#moredocmsg").html("! Enter the other document name.");
                        $("#errormoredoc").show().delay(6000).fadeOut();
                        $(productsD[i]).css("border", "2px solid #ec1313").focus();
                        setTimeout(() => $(productsD[i]).css("border", "1px solid #ccc"), 5000);
                        return false;
                    }
                    if (isEditMode === 'false' && attachments[i].files.length === 0) {
                        $("#moreattachmentmsg").html("! Provide other attachment.");
                        $("#errormoreattachment").show().delay(6000).fadeOut();
                        $(attachments[i]).css("border", "2px solid #ec1313").focus();
                        setTimeout(() => $(attachments[i]).css("border", "1px solid #ccc"), 5000);
                        return false;
                    }
                }
            }if (devremark == '') {
                $("#devremarksmsg").html("! Enter the remark.");
                $("#errordevremarks").show().delay(6000).fadeOut();
                $('#devremarks').css("border", "2px solid #ec1313");
                $('#devremarks').focus();
                setTimeout(function() {
                $('#devremarks').css("border", "1px solid #ccc");
                }, 5000);
                return false;
            }else {
                return true;
            }
        });

            var wrapper = $("#newmoredoc");
            var add_button = $("#addmore");
            var x = 1;
            $(add_button).click(function(e) {
                x++;
                $(wrapper).append('<div class="row" style="margin-top: 10px;" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="moredoc_label[]" id="moredoc_label" class="form-control " placeholder="Document Name"><div class="col-md-12" id="errormdoc" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="emdoc"></strong></div></div></div><div class="col-lg-4"><div class="form-group"><input type="file" name="moreattachment[]" id="moreattachment" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" ><strong style="color:red;font-size: 12px;" id="emessage"></strong></div></div><button type="button" class="btn btn-danger" id="remove"><strong>X</strong></button></div></div></div>');
            });
            $(wrapper).on("click", "#remove", function(e) { //user click on remove text
                $(this).parent('#append').remove();
                x--;
            });

    });
        // function for numeric and decimal valution.
        function isNumber(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31 &&
                (charCode < 48 || charCode > 57))
                return false;

            return true;
        }
</script>
<script>
    $(document).ready(function() {
        $(".moredoc").click(function() {
            var moredoc = $(this).val();
            // alert(moredoc);
            if ($('input[name="moredoc"]:checked').val() === "YES") {
                $("#moredocdiv").show();
            }
            $(document).on("change", ".moredoc", function() {
                if ($(this).val() === "YES") {
                    $("#moredocdiv").slideDown();
                } else {
                    $("#moredocdiv").slideUp();
                }
            });
        });
    
    });
</script>