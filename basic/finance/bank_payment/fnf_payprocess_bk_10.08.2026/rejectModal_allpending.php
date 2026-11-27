<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');

    date_default_timezone_set("Asia/Calcutta"); //- for time zone
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $current_date = date("Y-m-d H:i:s");
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    
    $action = $_REQUEST['action'];
    
    //=========== Retrive Details Of Modal data =======
    if($action === "retrive_modal_detail"){
        //-print_r($_POST); exit;
        $reqid          = htmlspecialchars($_POST['reqid']);
        $requestfor     = htmlspecialchars($_POST['requestfor']);
        $pr_num         = htmlspecialchars($_POST['pr_num']);
        
        if($requestfor=="FNF"){
            
            $sql = "SELECT `id` FROM `fin_payment_entry` WHERE `preqnum` = ? AND `trnscto` = ? ";
            $stmt2 = $con->prepare($sql);
            $stmt2->bind_param("ss", $pr_num,$requestfor); 
            $stmt2->execute();
            $res_check = $stmt2->get_result();
            
            if ($res_check->num_rows > 0) {  
                echo '<div class="alert alert-danger text-center">
                        <strong>Notice:</strong> This request cannot be rejected because it has already proceeded for assignment.
                    </div>';
            }else {
                //$status = '1';
                $stmt = $con->prepare("SELECT `payment_status`,`banking_status` FROM `hr_fnf_settlements` WHERE `id`=? AND `settlement_unique_id`=? ");
                
                $stmt->bind_param('ss', $reqid, $pr_num);
                $stmt->execute(); 
                $result = $stmt->get_result();
                $row    = $result->fetch_object();
                
                if ($result->num_rows > 0 && $row->payment_status == '0' && $row->banking_status == '0') {
                    ?>
                    <form id="rejectForm">
                        <input type="hidden" name="reqid" value="<?php echo $reqid; ?>">
                        <input type="hidden" name="fnf_setmntdetails_mainId" value="<?php echo $reqid; ?>">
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
                            <textarea id="rejectReason" name="reject_reason" class="form-control mt-1" rows="4" placeholder="Enter rejection reason..."></textarea>
                            <span id="reasonError" class="text-danger" style="display:none;">
                                Please enter a rejection reason.
                            </span>
                        </div>
                    </form>
                    <button class="btn btn-danger" onclick="submitRejectForm()">Submit</button>
                    <?php
                }else{
                    echo '<div class="alert alert-danger text-center">
                        <strong>No Record Found</strong>
                    </div>';
                }
            }
        }
    }
    
    //=========== Reject singal Details Of Modal FNF data =======
    if($action === "formSubmit_modal_detail"){
        //print_r($_POST);exit;
        $reqid          = htmlspecialchars($_POST['reqid']);
        $fnf_setmntdetails_mainId = htmlspecialchars($_POST['fnf_setmntdetails_mainId']); 
        $requestfor     = htmlspecialchars($_POST['requestfor']);
        $pr_num         = htmlspecialchars($_POST['pr_num']);
        $reject_reason  = htmlspecialchars($_POST['reject_reason']);

        $allowed = ['Supplier', 'Vendor', 'Transporter', 'Others'];
        
        if(in_array($requestfor, $allowed)){
            $con->begin_transaction();

            try {
                $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6', `current_aprvl_stage`='0' WHERE `id`='$fin_all_pay_id'");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }

                $stage_remark = 'Reject ' . $requestfor . ' From Online Section ( Request No. - ' . $pr_num . ' ) ';

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$reqid', '$fin_all_pay_id', '$reject_reason','0', '$stage_remark', '6', '$sessionid','$current_date','$ip_address','1')";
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
        }else if($requestfor=='Rent'){
            
            $rentMain_dtlsId = htmlspecialchars($_POST['rentMain_dtlsId']); 

            $con->begin_transaction();

            try {
                $allpayupqr = mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `id`='$rentMain_dtlsId'");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }
                $stage_remark = 'Reject Rent From Online Section ( Request No. - ' . $pr_num . ' ) ';
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$reqid', '$fin_all_pay_id', '$reject_reason','0', '$stage_remark', '6', '$sessionid','$current_date','$ip_address','1')";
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
        }else if($requestfor=='Operator'){
            
            $optrdetails_mainId = htmlspecialchars($_POST['optrdetails_mainId']); 

            $con->begin_transaction();

            try {
                $allpayupqr = mysqli_query($con, "UPDATE `prj_optr_payrqst` SET `status`='6' WHERE `id`='$optrdetails_mainId'");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }
                $stage_remark = 'Reject Operator From Online Section ( Request No. - ' . $pr_num . ' ) ';

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES ('$reqid', '$fin_all_pay_id', '$reject_reason','0', '$stage_remark', '6', '$sessionid','$current_date','$ip_address','1')";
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
        }else if($requestfor=='Expense'){
            $con->begin_transaction();

            try {
                $allpayupqr = mysqli_query($con, "UPDATE `exp_payment_request` SET `is_approve_show`='6' WHERE `id`='$reqid' AND `req_no`='$pr_num' ");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }
                $stage_remark = 'Reject Expense From Online Section ( Request No. - ' . $pr_num . ' ) ';

                $insertAprvlQry = "INSERT INTO `exp_pyrq_aprvl_rcrd`(`exp_pyrq_id`, `aprvl_msg`, `aprvl_stg`, `action`, `aprvr_id`, `created_on`, `approve_status`,`ip_address`,`group_id`) VALUES ('$reqid','$reject_reason','0','$stage_remark','$sessionid','$current_date','6','$ip_address','1')";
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
        }if($requestfor=='FNF'){
            $con->begin_transaction();
            try {
                $allpayupqr = mysqli_query($con, "UPDATE `hr_fnf_settlements` SET `settlement_app_status`='6' WHERE `id`='$fnf_setmntdetails_mainId'");
                if (!$allpayupqr) {
                    throw new Exception("Update Query Failed: " . mysqli_error($con));
                }
                $stage_remark = 'Reject FNF From Online Section ( Request No. - ' . $pr_num . ' ) ';

                $insertAprvlQry = "INSERT INTO `hr_fnf_settlements_approval`(`settlements_id`, `appr_status`, `stage_no`, `stage_remark`, `msg`, `act_prsn`, `act_time`, `ip_add`, `group_id`) VALUES ('$fnf_setmntdetails_mainId','6','0','$stage_remark','$reject_reason','$sessionid','$current_date','$ip_address','1')";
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
?>