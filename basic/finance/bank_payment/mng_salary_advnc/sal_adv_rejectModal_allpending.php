<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// require_once('payment_ajax.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
date_default_timezone_set("Asia/Calcutta"); //- for time zone
$sessionid = $_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
// print_r($_REQUEST);
$action = $_REQUEST['action'];

//=========== Retrive Details Of Modal data =======
if ($action === "retrive_modal_detail") {

    $reqid = htmlspecialchars($_POST['reqid']);
    $requestfor = htmlspecialchars($_POST['requestfor']);
    $pr_num = htmlspecialchars($_POST['pr_num']);

    $allowed = ['Salary_Advance'];

    if ($requestfor == "Salary_Advance") {

        $sql = "SELECT `id` FROM `fin_payment_entry` WHERE `preqnum` = ? AND `trnscto` = ? ";

        $stmt2 = $con->prepare($sql);
        $stmt2->bind_param("ss", $pr_num, $requestfor);
        $stmt2->execute();
        $res_check = $stmt2->get_result();

        if ($res_check->num_rows > 0) {
            echo '<div class="alert alert-danger text-center">
                        <strong>Notice:</strong> This request cannot be rejected because it has already proceeded for assignment.
                    </div>';
        } else {
            $stmt = $con->prepare("SELECT x.payment_status,y.esadv_id FROM hr_earlysalary_request x,hr_earlysalary_emi_details y WHERE x.id=? AND y.esadv_id=? AND  x.appr_status = 1 AND x.payment_status='0' AND x.banking_status='0' AND y.esadv_id!='' ");

            $stmt->bind_param('ss', $reqid, $pr_num);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_object();

            if ($result->num_rows > 0 && $row->payment_status == '0') {

                ?>
                <form id="rejectForm">
                    <input type="hidden" name="reqid" value="<?php echo $reqid; ?>">
                    <input type="hidden" name="requestfor" value="<?php echo $requestfor; ?>">
                    <input type="hidden" name="pr_num" value="<?php echo $pr_num; ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <label><b>Request No:</b> <?= $pr_num ?></label>
                        </div>
                        <div class="col-md-6">
                            <label><b>Request For:</b> <span class="text-primary"><?= $requestfor ?></span></label>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label for="rejectReason">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea id="rejectReason" name="reject_reason" class="form-control mt-1" rows="4"
                            placeholder="Enter rejection reason..."></textarea>
                        <span id="reasonError" class="text-danger" style="display:none;">
                            Please enter a rejection reason.
                        </span>
                    </div>
                </form>
                <button class="btn btn-danger" onclick="submitRejectForm()">Submit</button>
                <?php
            } else {
                echo '<div class="alert alert-danger text-center">
                        <strong>No Record Found</strong>
                    </div>';
            }
        }
    }
}
if ($action === "formSubmit_modal_detail") {
   // print_r($_POST);// exit;
    $reqid = htmlspecialchars($_POST['reqid']);
    $requestfor = htmlspecialchars($_POST['requestfor']);
    $pr_num = htmlspecialchars($_POST['pr_num']);
    $reject_reason = htmlspecialchars($_POST['reject_reason']);

    $allowed = ['Salary_Advance'];

    if (in_array($requestfor, $allowed)) {
        if ($requestfor == 'Salary_Advance') {
            $con->begin_transaction();

            try {
                
                $allpayupqr = mysqli_query($con, "UPDATE `hr_earlysalary_request` SET `appr_status`='6' WHERE `id`='$reqid'");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }
                $stage_remark = 'Reject Salary Advance From Online Section ( Request No. - ' . $pr_num . ' ) ';

                $insertAprvlQry = "INSERT INTO `hr_earlysalary_history`(`earlysalary_id`, `app_status`, `app_stageno`, `stage_remark`, `message`, `created_by`, `cretaed_on`, `group_id`, `ip_address`, `status`) VALUES ('$reqid','6','0','$stage_remark','$reject_reason','$sessionid','$current_date','1','$ip_address','1')";

            
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if (!$insertAprvl) {
                    throw new Exception("Log Insertion Failed: " . mysqli_error($con));
                }

                $con->commit();
                echo json_encode(["status" => "success", "msg" => "Record updated and log inserted."]);

            } catch (Exception $e) {
                $con->rollback();
                echo json_encode(["status" => "error", "msg" => "Transaction Failed: " . $e->getMessage()]);
            }
        }
    }
}

?>