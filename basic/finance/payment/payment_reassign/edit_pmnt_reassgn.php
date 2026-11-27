<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
if (session_id() == "") {
    session_start();
}

if (isset($_POST['uppaysbmt'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
    //$request_no = mysqli_real_escape_string($con, $_POST['request_no']);
    $payEntId = mysqli_real_escape_string($con, $_POST['request_no']);
    $emp_code = mysqli_real_escape_string($con, $_POST['emp_code']);
    $request_by_id = $_SESSION['ERP_SESS_ID'];
    $ordr_pmnt_id = mysqli_real_escape_string($con, $_POST['ordr_pmnt_id']);
    $creditr_nm_id = mysqli_real_escape_string($con, $_POST['creditr_nm_id']);
    $reqst_amnt = mysqli_real_escape_string($con, $_POST['reqst_amnt']);
    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subproject_id = mysqli_real_escape_string($con, $_POST['subproject_id']);
    $orgn_id = mysqli_real_escape_string($con, $_POST['orgn_id']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $payreq_dt = mysqli_real_escape_string($con, $_POST['payreq_dt']);
    $assgn_dt = mysqli_real_escape_string($con, $_POST['assgn_dt']);
    $assgn_amnt = mysqli_real_escape_string($con, $_POST['assgn_amnt']);
    $bnk_accntnm_id = mysqli_real_escape_string($con, $_POST['bnk_accntnm_id']);
    $approve_status = "0";
    $stage_no = "0";
    $status = "1";
    
    if ($id != '') {
        $query = "SELECT DISTINCT a.`pr_num` FROM `fin_all_pay_request` a INNER JOIN `fin_payment_entry` b ON a.`pr_num` = b.`preqnum` LEFT JOIN `fin_payment_reassgn` r ON a.`pr_num` = r.`request_no` WHERE a.`request_for` = '$payreqfor' AND b.`id` = '$payEntId' AND a.`payreq_status` = '1' AND a.`pr_num` IS NOT NULL ORDER BY a.`pr_num` ASC";
    
        $result = mysqli_query($con, $query);
        $request_no = '';
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $request_no = $row['pr_num'];
            }
        }

    
        $updqry = mysqli_query($con, "UPDATE `fin_payment_reassgn` SET `request_no` = '$request_no', `payEntId` = '$payEntId', `request_for` = '$payreqfor', `reqst_prsn_id` = '$creditr_nm_id', `reqst_amnt` = '$reqst_amnt', `emp_code` = '$emp_code', `request_by` = '$request_by_id', `order_no` = '$ordr_pmnt_id', `prjct_id` = '$project_id', `sbprjct_id` = '$subproject_id', `org_id` = '$orgn_id', `payreq_dt` = '$payreq_dt', `assgn_dt` = '$assgn_dt', `assgn_bnk_acnm` = '$bnk_accntnm_id', `assgn_amnt` = '$assgn_amnt', `message` = '$message', `approve_status` = '$approve_status', `stage_no` = '$stage_no', `status` = '$status' WHERE `id` = '$id' ");
    }

    if ($updqry) {
        $pmntId = $id;
        $upload_dir = "reassgn_paymnt_docs/";
        $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

        $existing_files = isset($_POST['existing_files']) ? $_POST['existing_files'] : array();
        $deleted_files = isset($_POST['deleted_files']) ? $_POST['deleted_files'] : array();
        $uploaded_files = array();
        $errors = array();

        // Delete removed files from server
        foreach ($deleted_files as $deleted) {
            $file_path = $upload_dir . basename($deleted);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // Upload new files
        if (!empty($_FILES['attach']['name'][0])) {
            $total = count($_FILES['attach']['name']);
            for ($i = 0; $i < $total; $i++) {
                $file_name = $_FILES['attach']['name'][$i];
                $file_tmp = $_FILES['attach']['tmp_name'][$i];
                $file_size = $_FILES['attach']['size'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Invalid extension for $file_name.";
                    continue;
                }

                if ($file_size > 5242880) {
                    $errors[] = "$file_name is larger than 5MB.";
                    continue;
                }

                $new_name = time() . '_' . uniqid() . '.' . $file_ext;
                $dest_path = $upload_dir . $new_name;

                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $uploaded_files[] = $new_name;
                } else {
                    $errors[] = "Failed to upload $file_name.";
                }
            }
        }
        // Merge remaining existing files and newly uploaded files
        $final_attachments = array_merge(
            array_diff($existing_files, $deleted_files), // keep only the ones not deleted
            $uploaded_files // newly uploaded ones
        );

        // Convert to comma-separated string
        $final_attachment_str = implode(',', $final_attachments);

        // Now either INSERT or UPDATE based on mode
        $isUpdate = !empty($pmntId); // If pmntId is set, treat as update

        if (isset($isUpdate) && $isUpdate === true && isset($pmntId)) {
            // Update case
            $update_qry = "UPDATE fin_paymnt_reassgn_docs SET attachment='$final_attachment_str' WHERE `pmnt_id`='$pmntId'";

            if (!mysqli_query($con, $update_qry)) {
                die("Modification Failed: " . mysqli_error($con));
            } else {
                echo "Attachment updated successfully<br>";
            }
        } else {
            // Insert case
            $insert_qry = "INSERT INTO `fin_paymnt_reassgn_docs`(`pmnt_id`, `attachment`) VALUES ('$pmntId','$final_attachment_str')";

            if (!mysqli_query($con, $insert_qry)) {
                die("Failed: " . mysqli_error($con));
            } else {
                echo "Attachment inserted successfully<br>";
            }
        }
        // History Update
        $updthstry = mysqli_query($con, "UPDATE `fin_payment_reassgn_hstry_dtls` SET `check_status` = '94' WHERE `payment_id` = '$pmntId' ");

        $hold_days = '0';
        $remark = "Request Updated";
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $stage_no = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $deviceID = md5($ip_address . $userAgent);
        $message = mysqli_real_escape_string($con, $_POST['message']);

        $history_query = "INSERT INTO `fin_payment_reassgn_hstry_dtls` (`payment_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `approve_by`, `remarks`, `stage_no`, `check_status`, `ip_address`, `device_id`) VALUES ('$pmntId', '$message', '$hold_days', '$created_at', '$hold_end_date', '$request_by_id', '$remark', '$stage_no','$act_status', '$ip_address', '$deviceID')";
        $history_sql = mysqli_query($con, $history_query);

        //for notification message
        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $employeeid = $history_sql['created_by'];
            $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
            $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
            $subproject_id = mysqli_real_escape_string($con, $_POST['subproject_id']);
            $reqst_amnt = mysqli_real_escape_string($con, $_POST['reqst_amnt']);
            $req_no = mysqli_real_escape_string($con, $_POST['request_no']);
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $deptid, $reqst_amnt, $sessionid);
            $notificationmsg = "A Payment Reassignment request No: " . $req_no . " for " . $payreqfor . " having Request Amount : RS " . $reqst_amnt . " has been updated by " . $_SESSION['ERP_SESS_FULLNAME'] . " and is pending for approval";

            saveNotice($con, $pmntId, "Payment Reassign", $_POST['payreqfor'], $url, $reqst_amnt, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Payment Reassign Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='user_pmnt_reassgn.php'";
            echo "</script>";
        }
    }
}
$id = mysqli_real_escape_string($con, $_GET['id']);
if (isset($id)) {
    $result1 = mysqli_query($con, "SELECT x.*, a.`id` as ordr_pmnt_id, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`id` AS reqst_to_id, c.`fullname`, f.id as bnk_accntnm_id, f.`accnm`, g.attachment, h.`id` AS project_id, h.`pname`, i.`id` AS subproject_id, i.`spname`, s.`id` AS supplier_id, s.`supplier_name`, v.`id` AS vendor_id, v.`vendor_name`, t.`id` as trnsprt_id, t.`transport_name`, cr.id as other_id, cr.`companynm`, o.`id` AS orgn_id, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN fin_paymnt_reassgn_docs g ON x.`id` = g.`pmnt_id` WHERE x.`id`= '$id'");
    $fetch = mysqli_fetch_object($result1);
    $payreqfor = $fetch->request_for;
}
?>
<title>Edit Reassign Payment Request:SURYAM GROUP</title>
<style>
    .attachment-group button {
        height: 30px;
        margin-left: 2px;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                <h4 class="alert-success p-3 fw-bolder text-center">Edit Reassign Payment Request
                    <span class="float-right list_icon mt-1">
                        <a href="<?php echo (!empty($_SERVER['HTTP_REFERER'])) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'javascript:history.back();'; ?>" id="backButton">
                            <i class="fa-solid fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-body p-0">
                            <div class="panel-heading bg-dark mb-2">
                                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details</h5>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <?php
                                            $dt = $fetch->created_on;
                                            $datefomat = getdateformat($con); // D-M-Y
                                            $dts = date($datefomat, strtotime($dt));
                                            ?>
                                            <label for="disabledSelect">Request Date</label>
                                            <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php echo $dts; ?>" disabled>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="request_by">Request By</label>
                                        <input type="text" class="form-control" name="request_by" id="request_by" value="<?php echo $fetch->fullname; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="empcodqe">Employee Code</label>
                                        <?php
                                        $employeeid = $_SESSION['ERP_SESS_ID'];

                                        $query = "SELECT x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$employeeid' UNION SELECT x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$employeeid' ";

                                        $result = mysqli_query($con, $query);
                                        if (mysqli_num_rows($result) > 0) {
                                            $row = mysqli_fetch_assoc($result);
                                            $empcode = $row['employee_id'];
                                        } else {
                                            $empcode = 'NA';
                                        }
                                        ?>
                                        <input type="text" class="form-control" name="emp_code" id="emp_code" value="<?php echo $empcode; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Request For</label><span style="color:red">*</span>
                                        <select class="form-control select2" name="payreqfor" id="payreqfor">
                                            <option value="">--- Select Payment Request For ---</option>
                                            <?php
                                            $options = ["Supplier", "Vendor", "Transporter", "Rent", "Others", "GST", "Withdraw", "Collection", "Operator", "Charity"];
                                            foreach ($options as $opt) {
                                                $selected = ($payreqfor == $opt) ? 'selected' : '';
                                                echo '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="attachment">
                                            Attachment <span style="color:blue;">(multiple attachment)</span>
                                        </label>
                                        <!-- File input (can't be prefilled) -->
                                        <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.csv" multiple>
                                        <i style="color:#e75f5f">Accepted formats: jpeg, jpg, png, pdf, doc, docx, xls, xlsx, csv</i>
                                        <?php
                                        if (!empty($fetch->attachment)) {
                                            $attachmentArray = explode(',', $fetch->attachment);
                                            echo '<div class="attachment-preview" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">';
                                            foreach ($attachmentArray as $file) {
                                                $file = trim($file);
                                                if (!empty($file)) {
                                                    $fileUrl = 'reassgn_paymnt_docs/' . $file;
                                                    echo '<div class="attachment-item" style="position: relative; padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px; background: #f9f9f9;">';
                                                    echo '<a href="' . $fileUrl . '" target="_blank" style="font-size: 12px; color: #007bff; text-decoration: underline;">' . htmlspecialchars($file) . '</a>';
                                                    echo '<input type="hidden" name="existing_files[]" value="' . htmlspecialchars($file) . '">';

                                                    echo '<button type="button" class="btn btn-danger btn-sm remove-attachment" style="position:absolute; top:3px; right:-25px; padding:2px 6px; font-size:10px; margin-left:5px;" data-file="' . $file . '">X</button>';

                                                    echo '</div>';
                                                }
                                            }
                                            echo '</div>';
                                        }
                                        ?>
                                        <!-- Deleted files will be appended here by JS -->
                                        <div id="deleted-files-container"></div>
                                        <div id="errorattach" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="message">Message:</label><span style="color:red">*</span>
                                        <textarea class="form-control" name="message" id="message"><?php echo htmlspecialchars($fetch->message); ?></textarea>
                                        <div class="col-md-12" id="errormessage" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="messagemsg"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div id="payment_form" style="display:none;">
                                    <div class="panel-heading bg-dark mb-2">
                                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Payment Information</h5>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="request_no">Request Number</label><span style="color:red">*</span>
                                            <select id="request_no" name="request_no" class="form-control select2">
                                                <option value="">-- Select Request No --</option>
                                                <?php
                                                $current_request_no = isset($fetch->request_no) ? $fetch->request_no : '';
                                                $current_pay_ent_id = '';
                                                if (!empty($current_request_no)) {
                                                    $lookupQuery = "SELECT b.id as payEntid FROM `fin_all_pay_request` a INNER JOIN `fin_payment_entry` b ON a.`pr_num` = b.`preqnum` WHERE a.`pr_num` = '$current_request_no' LIMIT 1";
                                                    $lookupResult = mysqli_query($con, $lookupQuery);
                                                    if ($lookupRow = mysqli_fetch_assoc($lookupResult)) {
                                                        $current_pay_ent_id = $lookupRow['payEntid'];
                                                    }
                                                }

                                                if (!empty($current_request_no) && !empty($current_pay_ent_id)) {
                                                    echo "<option value='{$current_pay_ent_id}' selected>{$current_request_no}</option>";
                                                }

                                                $requestFor = isset($fetch->request_for) ? $fetch->request_for : '';

                                                if (!empty($requestFor)) {
                                                    
                                                    $allReqQuery = "SELECT a.pr_num, b.id AS payEntid FROM fin_all_pay_request a INNER JOIN fin_payment_entry b ON a.pr_num = b.preqnum WHERE a.request_for = '$requestFor' AND a.payreq_status = '1' AND a.pr_num IS NOT NULL AND b.pay_approval_stat = '2' AND a.payreq_dt >= '2024-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_reassgn r WHERE r.request_no = a.pr_num AND r.approve_status != 6) ORDER BY a.pr_num ASC";

                                                    $allReqResult = mysqli_query($con, $allReqQuery);

                                                    while ($row = mysqli_fetch_assoc($allReqResult)) {
                                                        if ($row['payEntid'] == $current_pay_ent_id) {
                                                            continue;
                                                        }

                                                        echo "<option value='{$row['payEntid']}'>{$row['pr_num']}</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <div class="col-md-12" id="errorrequest_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="request_nomsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request To: </label>
                                            <?php
                                            $rqst_prsn = "Not Available";
                                            $rqst_prsn_id = "";
                                            if (!empty($fetch->request_for)) {
                                                if ($fetch->request_for == 'Supplier') {
                                                    $rqst_prsn = $fetch->supplier_name;
                                                    $rqst_prsn_id = $fetch->supplier_id;
                                                } elseif ($fetch->request_for == 'Vendor') {
                                                    $rqst_prsn = $fetch->vendor_name;
                                                    $rqst_prsn_id = $fetch->vendor_id;
                                                } elseif ($fetch->request_for == 'Transporter') {
                                                    $rqst_prsn = $fetch->transport_name;
                                                    $rqst_prsn_id = $fetch->trnsprt_id;
                                                } else {
                                                    $rqst_prsn = $fetch->companynm;
                                                    $rqst_prsn_id = $fetch->other_id;
                                                }
                                            } 
                                            ?>
                                            <input type="hidden" id="creditr_nm_id" name="creditr_nm_id" value="<?php echo $rqst_prsn_id; ?>">
                                            <input type="text" class="form-control" id="creditr_nm" name="creditr_nm" value="<?php echo $rqst_prsn; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Request Amount (In Words): </label>
                                            <?php
                                            $amount = preg_replace("/[^0-9.]/", "", $fetch->reqst_amnt);
                                            $amountinwords = convertToIndianCurrency((float)$amount);
                                            $reqst_amnt_wrds = '₹' . $fetch->reqst_amnt . ' (' . $amountinwords . ' Only /-)';
                                            ?>
                                            <input type="hidden" id="reqst_amnt" name="reqst_amnt" value="<?php echo $fetch->reqst_amnt; ?>">
                                            <input type="text" class="form-control clblue" id="reqst_amount" name="reqst_amount" value="<?php echo $reqst_amnt_wrds; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Name: </label>
                                            <input type="hidden" id="project_id" name="project_id" value="<?php echo $fetch->project_id; ?>">
                                            <input type="text" class="form-control" id="prjct_name" name="prjct_name" value="<?php echo $fetch->pname; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Sub Project Name: </label>
                                            <input type="hidden" id="subproject_id" name="subproject_id" value="<?php echo $fetch->subproject_id; ?>">
                                            <input type="text" class="form-control" id="sprjct_name" name="sprjct_name" value="<?php echo $fetch->spname; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Organization Name: </label>
                                            <input type="hidden" id="orgn_id" name="orgn_id" value="<?php echo $fetch->orgn_id; ?>">
                                            <input type="text" class="form-control" name="org_name" id="org_name" value="<?php echo $fetch->organisation; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Order Number: </label>
                                            <input type="hidden" id="ordr_pmnt_id" name="ordr_pmnt_id" value="<?php echo $fetch->ordr_pmnt_id; ?>">
                                            <input type="text" class="form-control" id="ordr_no" name="ordr_no" value="<?php echo $fetch->order_num; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Created On: </label>
                                            <?php
                                            $dt = $fetch->payreq_dt;
                                            $datefomat = getdateformat($con); // D-M-Y
                                            $dts = date($datefomat, strtotime($dt));
                                            ?>
                                            <input type="text" class="form-control" id="payreq_dt" name="payreq_dt" value="<?php echo $dts; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Assign Date: </label>
                                            <?php
                                            $dt = $fetch->assgn_dt;
                                            $datefomat = getdateformat($con); // D-M-Y
                                            $dts = date($datefomat, strtotime($dt));
                                            ?>
                                            <input type="text" class="form-control" id="assgn_dt" name="assgn_dt" value="<?php echo $dts; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Bank Account Name: </label>
                                            <input type="hidden" id="bnk_accntnm_id" name="bnk_accntnm_id" value="<?php echo $fetch->assgn_bnk_acnm; ?>">
                                            <input type="text" class="form-control" id="bnk_accntnm" name="bnk_accntnm" value="<?php echo $fetch->accnm; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Assign Amount: </label>
                                            <?php
                                            $amount = preg_replace("/[^0-9.]/", "", $fetch->assgn_amnt);
                                            $amountinwords = convertToIndianCurrency((float)$amount);
                                            $assgn_amnt_wrds = '₹' . $fetch->assgn_amnt . ' (' . $amountinwords . ' Only /-)';
                                            ?>
                                            <input type="hidden" id="assgn_amnt" name="assgn_amnt" value="" readonly>
                                            <input type="text" class="form-control" id="assgn_amount" name="assgn_amount" value="<?php echo $assgn_amnt_wrds; ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "uppaysbmt";
                                                                } else {
                                                                    echo "paysbmt";
                                                                } ?>" id="paysbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "ADD";
                                                                                            } ?>" class="btn btn-success mr-2" style="margin-top: 10px; float: right; margin-bottom: 10px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function() {
        $("#paysbmt").click(function() {
            $("input[type='text']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("input[type='file']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function() {
                $(this).css("border-color", "");
            });
            // Validate dropdown (select element)
            $("select").on("input", function() {
                if ($(this).val() === "") { // Assuming empty value is invalid
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                }
            });

            var payreqfor = $("#payreqfor").val();
            var request_no = $("#request_no").val();
            var message = $("#message").val();

            // Checking for Blank Fields.
            if (payreqfor == '') {
                $("#payreqformsg").html("!Select Payment Request For");
                $("#errorpayreqfor").show().delay(6000).fadeOut();
                $('#payreqfor').css("border", "1px solid #ec1313");
                $('#payreqfor').focus();
                return false;
            } else if (request_no == '') {
                $("#request_nomsg").html("!Select Any Request No");
                $("#errorrequest_no").show().delay(6000).fadeOut();
                $('#request_no').css("border", "1px solid #ec1313");
                $('#request_no').focus();
                return false;
            } else if (message == '') {
                $("#messagemsg").html("!Type The Message");
                $("#errormessage").show().delay(6000).fadeOut();
                $('#message').css("border", "1px solid #ec1313");
                $('#message').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Clear all related creditor fields
        function clearRelatedFields() {
            $('#reqst_to').val('');
            $('#reqst_amount').val('');
            $('#creditr_nm').val('');
            $('#prjct_name').val('');
            $('#sprjct_name').val('');
            $('#org_name').val('');
            $('#ordr_no').val('');
            $('#ordr_no').val('');
            $('#payreq_dt').val('');
            $('#assgn_dt').val('');
            $('#assgn_amount').val('');
            $('#bnk_accntnm').val('');
        }
        $('#payreqfor').on('change', function() {
            var requestFor = $(this).val();

            if (requestFor !== '') {
                $('#payment_form').show(); // Show the shared form section

                $.ajax({
                    type: 'POST',
                    url: 'fetch_request_numbers.php',
                    data: {
                        request_for: requestFor
                    },
                    success: function(response) {
                        $('#request_no').html(response);
                        clearRelatedFields();
                    }
                });
            } else {
                $('#payment_form').hide(); // Hide form section if nothing selected
                $('#request_no').html('<option value="">-- Select Request No --</option>');
                clearRelatedFields();
            }
        });

        // Optionally show form if already selected on load
        if ($('#payreqfor').val() !== '') {
            $('#payment_form').show();
        } else {
            $('#payment_form').hide();
        }

        $('#request_no').on('change', function() {
            var requestNo = $(this).val();
            var requestFor = $('#payreqfor').val();

            if (requestNo !== '' && requestFor !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'fetch_request_details.php',
                    dataType: 'json',
                    data: {
                        request_no: requestNo,
                        request_for: requestFor
                    },
                    success: function(response) {
                        if (response.error) {
                            $('#reqst_to').val('Not Available');
                            $('#reqst_amount').val('Not Available');
                            $('#prjct_name').val('Not Available');
                            $('#sprjct_name').val('Not Available');
                            $('#org_name').val('Not Available');
                            $('#ordr_no').val('Not Available');
                            $('#payreq_dt').val('Not Available');
                            $('#creditr_nm').val('Not Available');
                            $('#assgn_dt').val('Not Available');
                            $('#assgn_amount').val('Not Available');
                            $('#bnk_accntnm').val('Not Available');

                            // Also reset hidden ID fields
                            $('#reqst_to_id').val('');
                            $('#project_id').val('');
                            $('#subproject_id').val('');
                            $('#orgn_id').val('');
                            $('#ordr_pmnt_id').val('');
                            $('#creditr_nm_id').val('');
                            $('#bnk_accntnm_id').val('');

                        } else {
                            $('#reqst_to').val(response.reqst_to || 'Not Available');
                            $('#reqst_amount').val(response.reqst_amnt_wrds || 'Not Available');
                            $('#prjct_name').val(response.prjct_name || 'Not Available');
                            $('#sprjct_name').val(response.sprjct_name || 'Not Available');
                            $('#org_name').val(response.org_name || 'Not Available');
                            $('#ordr_no').val(response.order_num || 'Not Available');
                            $('#payreq_dt').val(response.payreq_dt || 'Not Available');
                            $('#creditr_nm').val(response.creditr_nm || 'Not Available');
                            $('#reqst_amnt').val(response.payreq_amt || 'Not Available');
                            $('#assgn_dt').val(response.assign_dt || 'Not Available');
                            $('#assgn_amount').val(response.assign_amnt_wrds || 'Not Available');
                            $('#assgn_amnt').val(response.assign_amnt || 'Not Available');
                            $('#bnk_accntnm').val(response.bnk_accntnm || 'Not Available');

                            // Store IDs in hidden fields
                            $('#reqst_to_id').val(response.reqst_to_id || '');
                            $('#project_id').val(response.project_id || '');
                            $('#subproject_id').val(response.subproject_id || '');
                            $('#orgn_id').val(response.orgn_id || '');
                            $('#ordr_pmnt_id').val(response.ordr_pmnt_id || '');
                            $('#creditr_nm_id').val(response.creditr_nm_Id || '');
                            $('#bnk_accntnm_id').val(response.bnk_accntnm_id || '');

                        }
                    }
                });
            }
        });

    });
    $(document).ready(function() {
        $(document).on('click', '.Add_attachmnt', function() {
            // Validation: check if the current input has a file
            let lastInput = $('#attachmentWrapper .attachment-group').last().find('input[type="file"]');
            if (!lastInput.val()) {
                $('#attachmentmsg').text('! Provide The Attachment');
                $('#errorattachment').show().delay(4000).fadeOut();
                return;
            }

            // Remove existing remove button
            $('.RemoveLastAttachment').remove();

            let newField = `
        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 attachment-group d-flex align-items-center mb-2">
            <div class="form-group">
                <label for="message">Attachment:</label>
                <input type="file" class="form-control me-2" name="attachment[]" autocomplete="off">
            </div>
            <button type="button" class="btn btn-danger RemoveLastAttachment" style="margin-top: 20px;">-</button>
        </div>`;

            $('#attachmentWrapper').append(newField);
        });

        $(document).on('click', '.RemoveLastAttachment', function() {
            $(this).closest('.attachment-group').remove();

            // Move remove button to last if more than one exists
            if ($('.attachment-group').length > 1) {
                $('.RemoveLastAttachment').remove();
                $('.attachment-group').last().append(`
            <button type="button" class="btn btn-danger btn-sm RemoveLastAttachment" style="margin-top: 20px;">-</button>
        `);
            }
        });
    });
</script>
<script>
    $(document).on("mouseenter", "input[readonly]", function() {
        $(this).tooltip({
            title: $(this).val(),
            placement: "top"
        }).tooltip("show");
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-attachment')) {
                const fileName = e.target.getAttribute('data-file');

                // Add hidden input to track deleted file
                const deletedInput = document.createElement('input');
                deletedInput.type = 'hidden';
                deletedInput.name = 'deleted_files[]';
                deletedInput.value = fileName;

                document.getElementById('deleted-files-container').appendChild(deletedInput);

                // Remove the attachment preview visually
                e.target.parentElement.remove();
            }
        });
    });
</script>