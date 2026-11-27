<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');

require_once('../../../new_header.php');
include('rent_function.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>

<?php
if (isset($_POST['uppaysbmt'])) {
    mysqli_begin_transaction($con); // Start transaction

    try {
        $reqbyid = $_SESSION['ERP_SESS_ID'];
        $reqby = $_SESSION['ERP_SESS_FULLNAME'];
        $id = mysqli_real_escape_string($con, $_POST['EditId_payreqId']);
        $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
        $payreqdt = date('Y-m-d H:i:s');
        $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
        $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
        $year = mysqli_real_escape_string($con, $_POST['year']);
        $month = mysqli_real_escape_string($con, $_POST['month']);
        $type = mysqli_real_escape_string($con, $_POST['type']);
        $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
        $ttl_rate = mysqli_real_escape_string($con, $_POST['ttl_rate']);
        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $ipaddress = $_SERVER['REMOTE_ADDR'];

        $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
        $errors = array();
        $file_names = $_FILES['attach']['name'];
        $file_sizes = $_FILES['attach']['size'];
        $file_tmps = $_FILES['attach']['tmp_name'];

        $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
        $upload_dir = "../uploads/rentpayment/";

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $uploaded_files = [];
        foreach ($file_names as $key => $file_name) {
            if (empty($file_name)) continue; // Skip if no file selected

            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($file_ext, $allowed_extensions)) {
                throw new Exception("Extension not allowed for file $file_name.");
            }
            if ($file_sizes[$key] > 5242880) {
                throw new Exception("File size must be less than or equal to 5 MB for file $file_name.");
            }

            $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
            $upload_path = $upload_dir . $new_file_name;

            if (!move_uploaded_file($file_tmps[$key], $upload_path)) {
                throw new Exception("Error uploading file $file_name.");
            }

            $uploaded_files[] = $new_file_name;
        }


        $combined_files = array_merge($oldattachemnt, $uploaded_files);
        $attachment_paths3 = implode(",", $combined_files);
        $update_query = "UPDATE fin_payment_request_rent SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
        if (!mysqli_query($con, $update_query)) throw new Exception("Failed to update attachments");

        $updateqry = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `org_id`='$org_id', `year`='$year', `month`='$month',`type`='$type',`purpose`='$purpose',`ttl_rate`='$ttl_rate',`reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
        if (!$updateqry) throw new Exception("Failed to update fin_payment_request_rent");

        $ft_rn = mysqli_query($con, "SELECT `id` FROM `fin_payment_request_rent` WHERE `payreq_id` ='$id' ");
        $rnt_ft_up = mysqli_fetch_object($ft_rn);
        $last_rnt_req_id = $rnt_ft_up->id;

        // Reverse Old Impact
        $sqlFetch3 = mysqli_query($con, "SELECT rnt_code, rent_emi_code, rate FROM fin_payment_request_rent_details WHERE payreq_id = '$id'");
        while ($row = mysqli_fetch_assoc($sqlFetch3)) {
            $rnt_code = $row['rnt_code'];
            $rent_emi_code = $row['rent_emi_code'];
            $rate = $row['rate'];

            $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rent_emi_code' AND rent_code='$rnt_code'");
            while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                $EmiId = $row2['id'];
                $tot_EMI_Value = $row2['tot_EMI_Value'];
                $paid_Amount = $row2['paid_Amount'];
                $paidAmountLatest = $paid_Amount - $rate;
                $emi_Status = ($paidAmountLatest == 0) ? 0 : (($paidAmountLatest < $tot_EMI_Value) ? 2 : 3);
                $latestEmiBalance = $tot_EMI_Value - $paidAmountLatest;

                if (!mysqli_query($con, "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId'"))
                    throw new Exception("Failed to reverse EMI impact");
            }
        }

        if (!mysqli_query($con, "DELETE FROM `fin_payment_request_rent_details` WHERE `payreq_id`='$id'"))
            throw new Exception("Failed to delete old rent details");

        $all_rqst = [];

        if (isset($_POST['rnt_chk_bx']) && !empty($_POST['rnt_chk_bx'])) {
            // Get latest request number
            $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
            $at_nm = (mysqli_num_rows($rnt_c) > 0) ? (explode('R/PR', mysqli_fetch_object($rnt_c)->rnt_rqst_num)[1] + 1) : 1;

            // Loop through selected rent checkboxes
            foreach ($_POST['rnt_chk_bx'] as $index => $rateValue) {
                $rnt_rqst_num = 'R/PR' . $at_nm;

                $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code'][$index]);
                $rnt_pymnt_dt = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt'][$index])));
                $client = mysqli_real_escape_string($con, $_POST['client'][$index]);
                $p_id = mysqli_real_escape_string($con, $_POST['p_id'][$index]);
                $sp_id = mysqli_real_escape_string($con, $_POST['sp_id'][$index]);
                $rate = mysqli_real_escape_string($con, $_POST['rate'][$index]);
                $rent_emi_code = mysqli_real_escape_string($con, $_POST['rent_emi_code'][$index]);
                $rent_tbl_id = mysqli_real_escape_string($con, $_POST['rent_tbl_id'][$index]); // optional if needed
                $updt_dt = mysqli_real_escape_string($con, $_POST['updt_dt'][$index]);

                // Insert into request details table
                $insert_sql = "INSERT INTO `fin_payment_request_rent_details` (`payreq_id`, `last_rnt_req_id`, `rnt_rqst_num`, `rnt_code`, `rent_emi_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$id', '$last_rnt_req_id', '$rnt_rqst_num', '$rnt_code', '$rent_emi_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')";

                if (!mysqli_query($con, $insert_sql)) {
                    throw new Exception("Failed to insert rent detail: " . mysqli_error($con));
                }

                // Update EMI record
                $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rent_emi_code'");
                while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                    $EmiId = $row2['id'];
                    $paidAmountLatest = $row2['paid_Amount'] + $rate;
                    $emi_Status = ($paidAmountLatest == 0) ? 0 : (($paidAmountLatest < $row2['tot_EMI_Value']) ? 2 : 3);
                    $latestEmiBalance = $row2['tot_EMI_Value'] - $paidAmountLatest;

                    $update_sql = "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId'";

                    if (!mysqli_query($con, $update_sql)) {
                        throw new Exception("Failed to update EMI details: " . mysqli_error($con));
                    }
                }

                $all_rqst[] = $rnt_rqst_num;
                $at_nm++;
            }
        }


        $rqst_all = implode('#', $all_rqst);
        $mltpr_cnt = (count($all_rqst) > 1) ? 1 : 0;

        if (!mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$org_id',`is_multiple_prnum` = '$mltpr_cnt',`pr_num`='$rqst_all',`payreq_amt`='$ttl_rate',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'"))
            throw new Exception("Failed to update pay request");

        $prfetch = mysqli_fetch_object(mysqli_query($con, "SELECT id,pr_num,payreq_amt FROM fin_all_pay_request WHERE `pay_request_id`='$id'"));
        $msg_rent = "Rent: $prfetch->pr_num Has Been Updated Successfully.";

        if (!mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$prfetch->id', '$msg_rent', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')"))
            throw new Exception("Approval log insert failed");

        mysqli_query($con, "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '$id'");

        // Send Notification
        $deptid = getdeptid($con, $reqbyid);
        $menuid = getMenuById($con, 'finance/payapproval_rent.php');
        $employeeid = getapprover($con, $menuid, 0, 0, '', '', $deptid, $ttl_rate, $reqbyid);
        $notificationmsg = "Payment Request for Rent having Request No. $prfetch->pr_num Amount: RS $prfetch->payreq_amt Updated By $reqby is pending for 1st stage approval";
        sendWfnotification($con, $notificationmsg, $id, "Rent", '', '', $employeeid, "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php", '');

        mysqli_commit($con); // ✅ COMMIT if all successful
        echo "<script>alert('Updated Sucessfully !');window.location.href = '../mngmypayreq.php';</script>";
        exit;
    } catch (Exception $e) {
        mysqli_rollback($con); // ❌ ROLLBACK on error
        echo "Transaction failed: " . $e->getMessage();
        exit;
    }
}
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_request` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
} else {
    echo "<script>alert('Error while Edit');history.go(-1);</script>";
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h3 class="m-1"> Update Payment Request </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="disabledSelect">Request Date</label>

                                            <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php echo $row->payreqdt; ?>" disabled>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="reqby">Request By</label>
                                            <?php
                                            $empid = $row->reqbyid;
                                            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
                                            $fthempnm = mysqli_fetch_object($empqr);
                                            ?>
                                            <input type="text" class="form-control" name="reqby" id="reqby" value="<?php echo $fthempnm->fullname; ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset>
                                        <div class="form-group">
                                            <label for="empcode">Employee Code</label>
                                            <?php
                                            $emp_id = getemployeedetails($con, $_SESSION['ERP_SESS_ID']);
                                            if (preg_match('/^(.*?)\((.*?),(.*?),(.*?)\)$/', $emp_id, $matches)) {
                                                $empcode = trim($matches[3]);
                                            } else {
                                                $empcode = 'NA';
                                            }
                                            ?>
                                            <input type="text" class="form-control" name="empcode" id="empcode" value="<?php echo $empcode; ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Request For</label>
                                        <select class="form-control" name="payreqfor" id="payreqfor">
                                            <?php echo "<option value='$row->payreqfor'>" . $row->payreqfor . "</option>";  ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                    </div>
                                </div>
                                <input type="hidden" id="reqbyid" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" />
                                <input type="hidden" id="hidrid" value="<?php echo $_GET['id']; ?>" readonly />
                                <div id="showForm">
                                    <?php
                                    $fthcoll = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id`='$id'");
                                    $srow = mysqli_fetch_object($fthcoll);
                                    ?>
                                    <div class="row mt-2">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Update Rent Payment Details</h4>
                                        </div>
                                        <div class="form-row">
                                            <!-- Sreedhar 22-05-2025 -->
                                            <input type="hidden" id="EditId_payreqId" name='EditId_payreqId' value="<?php echo $id; ?>">
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="orgnstn">Organisation <span style="color:red">*</span></label>
                                                    <select class="form-control select2" name="org_id" id="org_id">
                                                        <?php
                                                        $orgid = mysqli_real_escape_string($con, $srow->org_id);
                                                        $gtorgnm = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='$orgid' LIMIT 1");

                                                        if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {
                                                            echo "<option value='" . $fthorgnm->id . "' selected>" . $fthorgnm->organisation . "</option>";
                                                        }

                                                        $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid' ORDER BY `organisation` ASC");
                                                        while ($fthorg = mysqli_fetch_object($orgqr)) {
                                                            echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <label for="year">Year <span style="color:red">*</span></label>
                                                <select name="year" class="form-control rentdetails select2" id="year">
                                                    <?php
                                                    echo "<option value='" . htmlspecialchars($srow->year, ENT_QUOTES) . "' selected>" . htmlspecialchars($srow->year, ENT_QUOTES) . "</option>";
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="erroryear" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <label for="month">Payment Month <span style="color:red">*</span></label>
                                                <select name="month" class="form-control rentdetails select2" id="month">
                                                    <option value="">--Select--</option>
                                                    <?php
                                                    $months = [
                                                        '01' => 'January',
                                                        '02' => 'February',
                                                        '03' => 'March',
                                                        '04' => 'April',
                                                        '05' => 'May',
                                                        '06' => 'June',
                                                        '07' => 'July',
                                                        '08' => 'August',
                                                        '09' => 'September',
                                                        '10' => 'October',
                                                        '11' => 'November',
                                                        '12' => 'December'
                                                    ];

                                                    $selectedMonth = isset($srow->month) ? $srow->month : null;

                                                    // If editing and a month is already selected, display it first
                                                    if ($selectedMonth && isset($months[$selectedMonth])) {
                                                        echo "<option value='$selectedMonth' selected>{$months[$selectedMonth]}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errormonth" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="monthmsg"></strong>
                                                </div>
                                            </div>


                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:block;color:red;font-size: 12px;" id="rent_month_dtls">
                                                <label for="type">Payment For Rent Period(Month)</label>
                                                <input class="form-control rentdetails" id="rentmonth" value="<?php echo getPreviousMonth($srow->month); ?>" style="color:red;font-size: 12px;font-weight:500;" readonly>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <label for="type">Type <span style="color:red">*</span></label>
                                                <select name="type" class="form-control rentdetails select2" id="type">
                                                    <?php
                                                    $selectedType = isset($srow->type) ? $srow->type : '';
                                                    if (!empty($selectedType)) {
                                                        echo "<option value='$selectedType'>$selectedType</option>";
                                                    }

                                                    $rnt_type = mysqli_query($con, "SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                                                    while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                                                        if ($typ_ftch->rent_type !== $selectedType) {
                                                            echo "<option value='$typ_ftch->rent_type'>$typ_ftch->rent_type</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="typemsg"></strong>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <label for="purpose">Purpose <span style="color:red">*</span></label>
                                                <select name="purpose" class="form-control rentdetails select2" id="purpose">
                                                    <?php
                                                    $selectedPurpose = isset($srow->purpose) ? $srow->purpose : '';
                                                    if (!empty($selectedPurpose)) {
                                                        echo "<option value='$selectedPurpose'>$selectedPurpose</option>";
                                                    }

                                                    $rnt_pr = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                                                    while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                                                        if ($pr_ftch->purpose !== $selectedPurpose) {
                                                            echo "<option value='" . $pr_ftch->purpose . "'>" . $pr_ftch->purpose . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="purposemsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span style="color:red">*</span></label>

                                                    <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($srow->attachments) ?>">
                                                    <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="attachment-preview" style="display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 15px; margin-top: 15px; padding-bottom: 10px;">
                                                            <?php
                                                            $attachments = explode(',', $srow->attachments);
                                                            foreach ($attachments as $attachment) {
                                                                $attachment = trim($attachment);
                                                                if (!empty($attachment)) {
                                                                    $fileUrl = "../uploads/rentpayment/" . $attachment;
                                                                    $fileExtension = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
                                                                    $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);

                                                                    echo '<div class="attachment-item" style="position: relative; width: 100px; flex: 0 0 auto;">';

                                                                    if ($isImage) {
                                                                        echo '<img src="' . $fileUrl . '" alt="' . $attachment . '" style="width: 100%; height: auto; border: 1px solid #ccc;">';
                                                                    } else {
                                                                        echo '<a href="' . $fileUrl . '" target="_blank" style="display:block; width: 100px;">' . $attachment . '</a>';
                                                                    }

                                                                    echo '<button type="button" class="btn btn-danger btn-sm remove-attachment" 
                                                                                data-file="' . $attachment . '" 
                                                                                style="position: absolute; top: 5px; right: 5px; padding: 0 6px;">X</button>';
                                                                    echo '</div>';
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12" id="errorattach" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_bind" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="rent_bindmsg"></strong>
                                        </div>
                                        <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_amount" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="rent_amountmsg"></strong>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12" id="rent_bind"></div>
                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reqmsg">Message <span style="color:red">*</span></label>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php echo $srow->reqmsg; ?></textarea>
                                            </div>
                                            <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                                <span style="color:red;font-size: 12px;" id="reqmsgmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="submit" name="uppaysbmt" id="paysbmt" value="UPDATE" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="Loader"></div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<!-- Form fetching according to the dropdown selection -->


<script type="text/javascript">
    $(document).ready(function() {
        $("#paysbmt").click(function() {
            var org_id = $("#org_id").val();
            var year = $("#year").val();
            var month = $("#month").val();
            var type = $("#type").val();
            var purpose = $("#purpose").val();
            var attachment = $("#attach").val();
            var reqmsg = $("#reqmsg").val();
            var existingAttachments = $("input[name='attchfile[]']").filter(function() {
            return $(this).val() !== '';
            }).length;
            var checkamnt = $('input[type="text"].ttl_rate').val();
            // Checking for Blank Fields.
            if (org_id == '') {
                $("#org_idmsg").html("! Select Organisation");
                $("#errororg_id").show().delay(6000).fadeOut();
                $('#org_id').css("border", "1px solid #ec1313");
                $('#org_id').focus();
                return false;
            } else if (year == '') {
                $("#yearmsg").html("! Select year");
                $("#erroryear").show().delay(6000).fadeOut();
                $('#year').css("border", "1px solid #ec1313");
                $('#year').focus();
                return false;
            } else if (month == '') {
                $("#monthmsg").html("! Select Month");
                $("#errormonth").show().delay(6000).fadeOut();
                $('#month').css("border", "1px solid #ec1313");
                $('#month').focus();
                return false;
            } else if (type == '') {
                $("#typemsg").html("! Select Type");
                $("#errortype").show().delay(6000).fadeOut();
                $('#type').css("border", "1px solid #ec1313");
                $('#type').focus();
                return false;
            } else if (purpose == '') {
                $("#purposemsg").html("! Select Purpose");
                $("#errorpurpose").show().delay(6000).fadeOut();
                $('#purpose').css("border", "1px solid #ec1313");
                $('#purpose').focus();
                return false;
            } else if ($('input[type=checkbox]:checked').length == 0) {
                $("#rent_bindmsg").html("! Select One Rent option Atleast");
                $("#errorrent_bind").show().delay(6000).fadeOut();
                $('#rent_bind').focus();
                return false;
            } else if (checkamnt == 0.00) {
                $("#rent_amountmsg").html("! Total amount cannot be equal to zero take atleast one rent details");
                $("#errorrent_amount").show().delay(6000).fadeOut();
                return false;
            } else if (attachment == '' && existingAttachments == 0) {
                $('#attach').css("border", "2px solid #ec1313");
                $("#attachmsg").html("! Kindly choose any attachment");
                $("#errorattach").show().delay(1000).fadeOut();
                $('#attach').focus();
                return false;
            } else if (reqmsg == '') {
                $("#reqmsgmsg").html("! Provide Request Message");
                $("#errorreqmsg").show().delay(6000).fadeOut();
                $('#reqmsg').css("border", "1px solid #ec1313");
                $('#reqmsg').focus();
                return false;
            } else {
                // Additional File Validation (Extension and Size Check)
                const allowedExtensions = ['jpeg', 'jpg', 'png', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'csv'];
                const maxFileSize = 2 * 1024 * 1024; // 2 MB
                const fileInput = document.getElementById('attach');
                const files = fileInput.files;
                let errorMessages = [];

                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let fileExt = file.name.split('.').pop().toLowerCase();

                    // Validate file extension
                    if (!allowedExtensions.includes(fileExt)) {
                        errorMessages.push(`Extension not allowed for file ${file.name}. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.`);
                    }

                    // Validate file size
                    if (file.size > maxFileSize) {
                        errorMessages.push(`File size must be less than or equal to 2 MB for file ${file.name}.`);
                    }
                }

                if (errorMessages.length > 0) {
                    alert(errorMessages.join('\n'));
                    event.preventDefault(); // Stop form from submitting
                    return false; // Prevent the form submission
                }
                
                $('form[name="form"]').on('submit', function() {
                    $('.rnt_chk_bx').each(function() {
                        const idx = $(this).data('idx');
                        const isChecked = $(this).is(':checked');

                        // Disable fields in unchecked rows
                        if (!isChecked) {
                            $('#rnt_code' + idx).prop('disabled', true);
                            $('#rnt_pymnt_dt' + idx).prop('disabled', true);
                            $('#client' + idx).prop('disabled', true);
                            $('#p_id' + idx).prop('disabled', true);
                            $('#sp_id' + idx).prop('disabled', true);
                            $('#rate' + idx).prop('disabled', true);
                            $('#rent_emi_code' + idx).prop('disabled', true);
                            $('#updt_dt' + idx).prop('disabled', true);
                            $('#rent_tbl_id' + idx).prop('disabled', true);
                        }
                    });
                });

                return true; // Proceed with form submission
            }
        });
    });
</script>
<!-- End of Form Validation -->
<script>
    $(document).ready(function() {
        $("#org_id").change(function() {
            if ($(this).val() != '') {
                $('#year').attr('disabled', false);
                $('#month').attr('disabled', false);
                $('#type').attr('disabled', false);
                $('#purpose').attr('disabled', false);
            }
        })
        getMonthName('<? echo $srow->month ?>')
    })
</script>

<script>
    $(document).ready(function() {
        RentEMIdetails();

        $(".rentdetails").change(function() {
            let org = $("#org_id").val();
            let yr = $("#year").val();
            let mnth = $("#month").val();
            let typ = $("#type").val();
            let prps = $("#purpose").val();
            let EditId_payreqId = $("#EditId_payreqId").val();

            if (org && yr && mnth && typ && prps) {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/get_rnt_pymnt_rqst.php",
                    type: "POST",
                    data: {
                        org_id: org,
                        yr_nm: yr,
                        mnth_nm: mnth,
                        type: typ,
                        purpose: prps,
                        EditId_payreqId: EditId_payreqId,
                    },
                    beforeSend: function() {
                        $("#Loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left: 0; right: 0; margin: 0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                    },
                    success: function(response) {
                        $("#Loader").empty();
                        $("#rent_bind").html($.trim(response));
                        rebindRentCheckboxLogic();
                    },
                    error: function(xhr, status, error) {
                        $("#Loader").empty();
                        alert("Error while loading rent EMI data.");
                    },
                });
            } else {
                $("#rent_bind").html("");
            }
        });

        // $('#month').change(function() {
        //     const monthnum = $("#month").val();
        //     $("#rent_month_dtls").show();
        //     getMonthName(monthnum);
        // });

        const selectedYear = $('#year').val();
        for (let i = new Date().getFullYear(); i > 2000; i--) {
            if (i != selectedYear) {
                $('#year').append($('<option />').val(i).html(i));
            }
        }

        // Run initial logic
        rebindRentCheckboxLogic();
    });

    // function getMonthName(monthNumber) {
    //     const date = new Date();
    //     date.setMonth(monthNumber - 1);
    //     const monthName = date.toLocaleString('en-IN', {
    //         month: 'long'
    //     });
    //     $("#rentmonth").val(monthName);
    // }
        $('#month').change(function() {
           var monthnum = $("#month").val() - 1;
           var monthname = getMonthName(monthnum);
           $("#rent_month_dtls").show();
           $("#rentmonth").val(monthname);
        });
   
        function getMonthName(monthNumber) { // Function used to get month name from number
           const date = new Date();
           date.setMonth(monthNumber - 1);
   
           return date.toLocaleString(undefined, { month: 'long' });
        }


    function rebindRentCheckboxLogic() {
        $('#choose_rnt_code').off('click').on('click', function() {
            const isChecked = $(this).is(':checked');
            $('.rnt_chk_bx').prop('checked', isChecked).trigger('change');
        });

        $('.rnt_chk_bx').off('change').on('change', function() {
            const idx = $(this).data('idx');
            const enable = $(this).is(':checked');
            toggleRentFields(idx, enable);
            updateTotalRent();
        });

        // Trigger change for pre-checked checkboxes
        $('.rnt_chk_bx:checked').each(function() {
            $(this).trigger('change');
        });
    }

    function toggleRentFields(idx, enable) {
        const fields = [
            '#rnt_code', '#rnt_pymnt_dt', '#client', '#p_id',
            '#sp_id', '#rate', '#rent_emi_code', '#updt_dt', '#rent_tbl_id'
        ];

        fields.forEach(function(fieldPrefix) {
            $(`${fieldPrefix}${idx}`).prop('disabled', !enable);
        });
    }
</script>

<script>
    function RentEMIdetails() {
        const org = $("#org_id").val();
        const yr = $("#year").val();
        const mnth = $("#month").val();
        const typ = $("#type").val();
        const prps = $("#purpose").val();
        const EditId_payreqId = $("#EditId_payreqId").val();

        if (org && yr && mnth && typ && prps) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/get_rnt_pymnt_rqst.php",
                type: "POST",
                data: {
                    org_id: org,
                    yr_nm: yr,
                    mnth_nm: mnth,
                    type: typ,
                    purpose: prps,
                    EditId_payreqId: EditId_payreqId,
                },
                beforeSend: function() {
                    $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left: 0; right: 0; margin: 0 auto;"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
                },
                success: function(response) {
                    $("#Loader").empty();
                    $("#rent_bind").html($.trim(response));
                    rebindRentCheckboxLogic();
                },
                error: function(xhr, status, error) {
                    $("#Loader").empty();
                    alert("Error while loading Rent EMI data.");
                },
            });
        } else {
            $("#rent_bind").html("");
        }
    }
</script>

<script>
    function updateTotalRent() {
        let total = 0;
        $('.rnt_chk_bx:checked').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#ttl_rate').val(total.toFixed(2));
    }

    function handleRentCheckboxChange(idx, enable) {
        $('#rnt_code' + idx + ', #rnt_pymnt_dt' + idx + ', #client' + idx + ', #p_id' + idx + ', #sp_id' + idx + ', #rate' + idx + ', #rent_emi_code' + idx + ', #updt_dt' + idx + ', #rent_tbl_id' + idx).prop('disabled', !enable);
        if (!enable) {
            $('#choose_rnt_code').prop('checked', false);
        }
        updateTotalRent();
    }

    $(document).ready(function() {
        $('#choose_rnt_code').on('click', function() {
            const isChecked = $(this).is(':checked');
            $('.rnt_chk_bx').prop('checked', isChecked).trigger('change');
        });

        $('.rnt_chk_bx').on('change', function() {
            const idx = $(this).data('idx');
            const enable = $(this).is(':checked');
            handleRentCheckboxChange(idx, enable);
            updateTotalRent();
        });

        $('.rnt_chk_bx:checked').each(function() {
            $(this).trigger('change');
        });

        updateTotalRent();
    });
</script>




<script type="text/javascript">
    $(document).ready(function() {
        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth() + 1; // getMonth() returns 0-11

        // Populate the year dropdown
        for (let i = currentYear; i > 2000; i--) {
            $('#year').append($('<option />').val(i).html(i));
        }

        // Function to update months while keeping the selected one
        function updateMonths(selectedYear, selectedMonth) {
            $('#month').prop('disabled', false);
            $('#month').find('option').not(':first').remove(); // Remove previous months

            let monthExists = false; // To track if the previous selection exists in the new list

            for (let i = 1; i <= 12; i++) {
                if (selectedYear == 2025 && i >= currentMonth) {
                    continue; // Skip future months if it's 2025
                }
                let monthValue = i < 10 ? '0' + i : i; // Format month as '01', '02', etc.
                let monthName = new Date(2000, i - 1, 1).toLocaleString('default', {
                    month: 'long'
                });
                let option = $('<option />').val(monthValue).html(monthName);

                // Check if this month was previously selected
                if (monthValue == selectedMonth) {
                    option.prop('selected', true);
                    monthExists = true;
                }

                $('#month').append(option);
            }

            // If the previous selected month is no longer valid, reset selection
            if (!monthExists) {
                $('#month').val('');
            }
        }

        // Initial check if a year is already selected (e.g., during editing)
        let selectedYear = $('#year').val();
        let selectedMonth = $('#month').val();
        if (selectedYear) {
            updateMonths(selectedYear, selectedMonth);
        }

        // Year change event
        $('#year').change(function() {
            let selectedYear = $(this).val();
            let selectedMonth = $('#month').val(); // Save the selected month
            updateMonths(selectedYear, selectedMonth);
        });
    });
</script>

<!--attachment Script below-->
<script>
    $(document).ready(function() {
        $(".remove-attachment").click(function() {
            var fileToRemove = $(this).data("file");
            var parentDiv = $(this).closest(".attachment-item");
            var parqId = $("#EditId_payreqId").val();

            if (confirm("Are you sure you want to remove this file?")) {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/rent_function.php",
                    type: "POST",
                    data: {
                        file: fileToRemove,
                        payreq_id: parqId,
                        action: "delete_attachment"
                    },
                    success: function(response) {
                        if (response.trim() === "success") {
                            parentDiv.remove();
                            location.reload();
                        } else {
                            alert("Error removing file. Please try again.");
                        }
                    }
                });
            }
        });
    });
</script>