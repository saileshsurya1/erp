<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

if (isset($_POST['paysbmt'])) {
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
    // $request_no = mysqli_real_escape_string($con, $_POST['request_no']);
    
    $payEntId = mysqli_real_escape_string($con, $_POST['request_no']);
    
    $emp_code = mysqli_real_escape_string($con, $_POST['emp_code']);
    $request_by_id = $_SESSION['ERP_SESS_ID'];
    $ordr_pmnt_id = mysqli_real_escape_string($con, $_POST['ordr_pmnt_id']);
    $creditr_nm_id = mysqli_real_escape_string($con, $_POST['creditr_nm_id']);
    $reqst_amnt = mysqli_real_escape_string($con, $_POST['reqst_amnt']);
    $project_id = mysqli_real_escape_string($con, $_POST['project_id']);
    $subproject_id = mysqli_real_escape_string($con, $_POST['subproject_id']);
    $orgn_id = mysqli_real_escape_string($con, $_POST['orgn_id']);
    $created_on = date('Y-m-d H:i:s');
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $payreq_dt = mysqli_real_escape_string($con, $_POST['payreq_dt']);
    $assgn_dt = mysqli_real_escape_string($con, $_POST['assgn_dt']);
    $assgn_amnt = mysqli_real_escape_string($con, $_POST['assgn_amnt']);
    $bnk_accntnm_id = mysqli_real_escape_string($con, $_POST['bnk_accntnm_id']);
    $approve_status = "0";
    $stage_no = "0";
    $status = "1";

   $query = "SELECT DISTINCT a.`pr_num` FROM `fin_all_pay_request` a INNER JOIN `fin_payment_entry` b ON a.`pr_num` = b.`preqnum` LEFT JOIN `fin_payment_reassgn` r ON a.`pr_num` = r.`request_no` WHERE a.`request_for` = '$payreqfor' AND b.id='$payEntId' AND a.`payreq_status` = '1' AND a.`pr_num` IS NOT NULL AND (r.`id` IS NULL OR r.`approve_status` = 6) AND b.pay_approval_stat = '2' ORDER BY a.`pr_num` ASC";
    
    $result = mysqli_query($con, $query);
    $request_no = '';
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $request_no = $row['pr_num'];
        }
    }

    $insqry = mysqli_query($con, "INSERT INTO `fin_payment_reassgn`(`request_no`,`payEntId`, `request_for`, `reqst_prsn_id`, `reqst_amnt`, `emp_code`, `request_by`, `order_no`, `prjct_id`, `sbprjct_id`, `org_id`, `created_on`, `payreq_dt`, `assgn_dt`, `assgn_bnk_acnm`, `assgn_amnt`, `message`, `approve_status`, `stage_no`, `status`) VALUES ('$request_no','$payEntId', '$payreqfor', '$creditr_nm_id', '$reqst_amnt', '$emp_code', '$request_by_id', '$ordr_pmnt_id', '$project_id', '$subproject_id', '$orgn_id', '$created_on', '$payreq_dt', '$assgn_dt', '$bnk_accntnm_id', '$assgn_amnt', '$message', '$approve_status', '$stage_no', '$status')");
    if ($insqry) {
        $pmntId = mysqli_insert_id($con);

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

        // Merge new uploads and existing files (excluding deleted)
        $final_attachments = array_merge($existing_files, $uploaded_files);
        $attachment_str = implode(",", $final_attachments);

        // Now either INSERT or UPDATE based on mode
        if (isset($isUpdate) && $isUpdate === true && isset($pmntId)) {
            // Update case
            $update_qry = "UPDATE fin_paymnt_reassgn_docs SET attachment='$attachment' WHERE `pmnt_id`='$pmntId'";
            mysqli_query($con, $update_qry);
        } else {
            // Insert case (you MUST write the actual INSERT query)
            $insert_qry = "INSERT INTO `fin_paymnt_reassgn_docs`(`pmnt_id`, `attachment`) VALUES ('$pmntId','$attachment_str')";
            mysqli_query($con, $insert_qry);
        }

        // History Insert
        $hold_days = '0';
        $remark = "Request Added";
        $hold_end_date = '0000-00-00';
        $act_status = '0';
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
            $notificationmsg = "A Payment Reassignment request No: ". $req_no ." for " . $payreqfor . " having Request Amount : RS " . $reqst_amnt . " has been raised by " . $_SESSION['ERP_SESS_FULLNAME'] . " and is pending for approval";

            saveNotice($con, $pmntId, "Payment Reassign", $_POST['payreqfor'], $url, $reqst_amnt, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Payment Reassign Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='user_pmnt_reassgn.php'";
            echo "</script>";
        }
    }
}
?>
<title>Add Reassign Payment Request:SURYAM GROUP</title>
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
                <h4 class="alert-success p-3 fw-bolder text-center">Add Reassign Payment Request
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
                                    <div class="form-group">
                                        <label for="disabledSelect">Request Date</label>
                                        <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php echo date('Y-m-d'); ?>" disabled>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="request_by">Request By</label>
                                        <input type="text" class="form-control" name="request_by" id="request_by" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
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
                                            <option value="Supplier" <?php if ($payreqfor == 'Supplier') echo 'selected'; ?>>Supplier</option>
                                            <option value="Vendor" <?php if ($payreqfor == 'Vendor') echo 'selected'; ?>>Vendor</option>
                                            <option value="Transporter" <?php if ($payreqfor == 'Transporter') echo 'selected'; ?>>Transporter</option>
                                            <option value="Rent" <?php if ($payreqfor == 'Rent') echo 'selected'; ?>>Rent</option>
                                            <option value="Others" <?php if ($payreqfor == 'Others') echo 'selected'; ?>>Others</option>
                                            <option value="GST" <?php if ($payreqfor == 'GST') echo 'selected'; ?>>GST</option>
                                            <option value="Withdraw" <?php if ($payreqfor == 'Withdraw') echo 'selected'; ?>>Withdraw</option>
                                            <option value="Collection" <?php if ($payreqfor == 'Collection') echo 'selected'; ?>>Collection</option>
                                            <option value="Operator" <?php if ($payreqfor == 'Operator') echo 'selected'; ?>>Operator</option>
                                            <option value="Charity" <?php if ($payreqfor == 'Charity') echo 'selected'; ?>>Charity</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="attachment">Attachment <span style="color:blue;">(multiple attachment)</span></label>

                                        <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.csv" multiple>
                                        <i style="color:#e75f5f">Accepted formats: jpeg, jpg, png, pdf, doc, docx, xls, xlsx, csv</i>

                                        <?php
                                        if (isset($other->attachment) && !empty($other->attachment)) {
                                            $attachment = explode(',', $other->attachment);
                                            echo '<div class="attachment-preview" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">';
                                            foreach ($attachment as $attachments) {
                                                $attachments = trim($attachments);
                                                if (!empty($attachments)) {
                                                    $fileUrl = 'reassgn_paymnt_docs/' . $attachments;
                                                    $ext = strtolower(pathinfo($attachments, PATHINFO_EXTENSION));
                                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                    echo '<div class="attachment-item" style="position: relative; width: 100px;">';
                                                    if ($isImage) {
                                                        echo '<img src="' . $fileUrl . '" style="width: 100%; height: auto; border: 1px solid #ccc;">';
                                                    } else {
                                                        echo '<a href="' . $fileUrl . '" target="_blank">' . $attachments . '</a>';
                                                    }
                                                    echo '<input type="hidden" name="existing_files[]" value="' . $attachments . '">';
                                                    echo '<button type="button" class="btn btn-danger btn-sm remove-attachment" style="position:absolute;top:5px;right:5px;" data-file="' . $attachments . '">X</button>';
                                                    echo '</div>';
                                                }
                                            }
                                            echo '</div>';
                                        }
                                        ?>

                                        <div id="errorattach" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="message">Message:</label><span style="color:red">*</span>
                                        <textarea class="form-control" name="message" id="message"></textarea>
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
                                            </select>
                                            <div class="col-md-12" id="errorrequest_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="request_nomsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request To: </label>
                                            <input type="hidden" id="creditr_nm_id" name="creditr_nm_id">
                                            <input type="text" class="form-control" id="creditr_nm" name="creditr_nm" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Request Amount (In Words): </label>
                                            <input type="hidden" id="reqst_amnt" name="reqst_amnt">
                                            <input type="text" class="form-control clblue" id="reqst_amount" name="reqst_amount" value="" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Name: </label>
                                            <input type="hidden" id="project_id" name="project_id">
                                            <input type="text" class="form-control" id="prjct_name" name="prjct_name" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Sub Project Name: </label>
                                            <input type="hidden" id="subproject_id" name="subproject_id">
                                            <input type="text" class="form-control" id="sprjct_name" name="sprjct_name" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Organization Name: </label>
                                            <input type="hidden" id="orgn_id" name="orgn_id">
                                            <input type="text" class="form-control" name="org_name" id="org_name" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Order Number: </label>
                                            <input type="hidden" id="ordr_pmnt_id" name="ordr_pmnt_id">
                                            <input type="text" class="form-control" id="ordr_no" name="ordr_no" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Created On: </label>
                                            <input type="text" class="form-control" id="payreq_dt" name="payreq_dt" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Assign Date: </label>
                                            <input type="text" class="form-control" id="assgn_dt" name="assgn_dt" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Bank Account Name: </label>
                                            <input type="hidden" id="bnk_accntnm_id" name="bnk_accntnm_id">
                                            <input type="text" class="form-control" id="bnk_accntnm" name="bnk_accntnm" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Assign Amount: </label>
                                            <input type="hidden" id="assgn_amnt" name="assgn_amnt" value="" readonly>
                                            <input type="text" class="form-control" id="assgn_amount" name="assgn_amount" value="" readonly>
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

            $("input[type='file']").on("input", function() {
                $(this).css("border-color", "");
            });
            $("textarea").on("input", function() {
                $(this).css("border-color", "");
            });
            // Validate dropdowns on button click
            $("select").each(function() {
                if ($(this).val() === "") {
                    $(this).css("border-color", "red").css("background-color", "#ffdddd");
                    isValid = false;
                } else {
                    $(this).css("border-color", "").css("background-color", "");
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
                            $('#assgn_amount').val(response.assign_amnt_wrds || 'Not Available');
                            $('#assgn_dt').val(response.assign_dt || 'Not Available');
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
    // Remove existing attachment from view and form before submission
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.remove-attachment').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var parent = this.closest('.attachment-item');
                var fileName = this.getAttribute('data-file');

                if (parent) {
                    parent.remove();
                }

                // Create hidden input to track deleted files
                var hiddenInput = document.createElement("input");
                hiddenInput.type = "hidden";
                hiddenInput.name = "deleted_files[]";
                hiddenInput.value = fileName;
                document.querySelector("form").appendChild(hiddenInput);
            });
        });
    });
</script>