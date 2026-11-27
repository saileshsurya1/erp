<?php
    require_once('../../auth.php');
    require_once('../../config.php');

    date_default_timezone_set("Asia/Calcutta"); //- for time zone
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $current_date = date("Y-m-d H:i:s");
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    
    $action = $_REQUEST['action'];
    
    //=========== Retrive Details Of Modal data =======
    if($action === "retrive_modal_detail"){
        
        $reqid          = htmlspecialchars($_POST['reqid']);
        $fin_all_pay_id = htmlspecialchars($_POST['fin_all_pay_id']);
        $requestfor     = htmlspecialchars($_POST['requestfor']);
        $pr_num         = htmlspecialchars($_POST['pr_num']);

        $allowed = ['Supplier', 'Vendor', 'Transporter', 'Others'];
        
        if(in_array($requestfor, $allowed)){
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
                $status = '1';
                $stmt = $con->prepare("SELECT `payment_status`,`bank_payment_sts` FROM `fin_all_pay_request` WHERE `id`=? AND `pay_request_id`=? AND `pr_num`=? AND `payreq_status`=? ");
                
                $stmt->bind_param('ssss', $fin_all_pay_id, $reqid, $pr_num, $status);
                $stmt->execute(); 
                $result = $stmt->get_result();
                $row    = $result->fetch_object();
                $payment_status   = $row->payment_status;
                $bank_payment_sts = $row->bank_payment_sts;

                if($result->num_rows > 0 && $payment_status =='0' && $bank_payment_sts=='0' ){
                    ?>
                    <form id="rejectForm">
                        <input type="hidden" name="reqid" value="<?php echo $reqid; ?>">
                        <input type="hidden" name="fin_all_pay_id" value="<?php echo $fin_all_pay_id; ?>">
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
        }else if($requestfor=='Rent'){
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
                //-- this fin_payment_request_rent_details table primary id - $fin_all_pay_id
                $status = '1';
                $stmt = $con->prepare("SELECT `payment_status`,`rnt_bank_payment_sts` FROM `fin_payment_request_rent_details` WHERE `id`=? AND `payreq_id`=? AND `rnt_rqst_num`=? AND `status`=? ");
                
                $stmt->bind_param('ssss', $fin_all_pay_id, $reqid, $pr_num, $status);
                $stmt->execute(); 
                $result = $stmt->get_result();
                $row    = $result->fetch_object();
                $payment_status   = $row->payment_status;
                $bank_payment_sts = $row->rnt_bank_payment_sts;

                if ($result->num_rows > 0 && $row->payment_status == '0' && $row->rnt_bank_payment_sts == '0') {
                    
                    $stmt_dtls = $con->prepare("SELECT `id` FROM `fin_all_pay_request` WHERE `pay_request_id`=? AND `pr_num`=? ORDER BY `id` DESC LIMIT 1");
                    $stmt_dtls->bind_param('ss', $reqid, $pr_num);
                    $stmt_dtls->execute();
                    $result_dtls = $stmt_dtls->get_result();

                    $row_dtls = null;
                    if ($result_dtls->num_rows > 0) {
                        $row_dtls = $result_dtls->fetch_object();
                    }
                    ?>
                    <form id="rejectForm">
                        <input type="hidden" name="reqid" value="<?php echo $reqid; ?>">
                        <input type="hidden" name="rentMain_dtlsId" value="<?php echo $fin_all_pay_id; ?>">
                        <input type="hidden" name="fin_all_pay_id" value="<?php echo $row_dtls ? $row_dtls->id : ''; ?>">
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
        }else if($requestfor=='Operator'){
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
                //-- this prj_optr_payrqst table primary id - $fin_all_pay_id
                //$status = '1';
                //echo "SELECT `payment_status`,`opr_bank_payment_sts` FROM `prj_optr_payrqst` WHERE `id`='$fin_all_pay_id' AND `pay_request_id`='$reqid' AND `rqstno`='$pr_num 'AND `status`=? ";
                $stmt = $con->prepare("SELECT `payment_status`,`opr_bank_payment_sts` FROM `prj_optr_payrqst` WHERE `id`=? AND `pay_request_id`=? AND `rqstno`=? ");
                
                $stmt->bind_param('sss', $fin_all_pay_id, $reqid, $pr_num);
                $stmt->execute(); 
                $result = $stmt->get_result();
                $row    = $result->fetch_object();

                if ($result->num_rows > 0 && $row->payment_status == '0' && $row->opr_bank_payment_sts == '0') {
                    
                    $stmt_dtls = $con->prepare("SELECT `id` FROM `fin_all_pay_request` WHERE `pay_request_id`=? AND `pr_num`=? ORDER BY `id` DESC LIMIT 1");
                    $stmt_dtls->bind_param('ss', $reqid, $pr_num);
                    $stmt_dtls->execute();
                    $result_dtls = $stmt_dtls->get_result();

                    $row_dtls = null;
                    if ($result_dtls->num_rows > 0) {
                        $row_dtls = $result_dtls->fetch_object();
                    }
                    ?>
                    <form id="rejectForm">
                        <input type="hidden" name="reqid"  value="<?php echo $reqid; ?>">
                        <input type="hidden" name="optrdetails_mainId" value="<?php echo $fin_all_pay_id; ?>">
                        <input type="hidden" name="fin_all_pay_id" value="<?php echo $row_dtls ? $row_dtls->id : ''; ?>">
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
        }else if($requestfor=="Expense"){
            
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
                //-- this exp_payment_request table primary id - $fin_all_pay_id
                $stmt = $con->prepare("SELECT `payment_status`,`bank_payment_sts` FROM `exp_payment_request` WHERE `id`=? AND `req_no`=? ");
                
                $stmt->bind_param('ss', $reqid, $pr_num);
                $stmt->execute(); 
                $result = $stmt->get_result();
                $row    = $result->fetch_object();

                if ($result->num_rows > 0 && $row->payment_status == '0' && $row->bank_payment_sts == '0') {
                    
                    ?>
                    <form id="rejectForm">
                        <input type="hidden" name="reqid"  value="<?php echo $reqid; ?>">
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
    if($action === "formSubmit_modal_detail"){
        //print_r($_POST);exit;
        $reqid          = htmlspecialchars($_POST['reqid']);
        $fin_all_pay_id = htmlspecialchars($_POST['fin_all_pay_id']); 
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
                
                //---Only For Other 
                if ($requestfor === 'Others') {
                    $sql = mysqli_query($con, "SELECT x.`id`,x.`oreqnum` FROM `fin_payment_request_others` x INNER JOIN `fin_payment_request` y ON x.`payreq_id`=y.`id` WHERE y.status='1' AND y.payreqfor='Others' AND y.`id`='$reqid'");
                    if (!$sql) {
                        throw new Exception("Retrived Query Failed fin_payment_request_others: " . mysqli_error($con));
                    }
                    $fetch_sqldtls = mysqli_fetch_object($sql);
                    if (!$fetch_sqldtls) {
                        throw new Exception("No record found in fin_payment_request_others and fin_payment_request for fin_payment_request_others.id: $reqid");
                    }
                    $others_reqId = $fetch_sqldtls->id;
                    
                    //--Delete record for master pfr related table 
                    
                    $getQry = mysqli_query($con, "SELECT `id` FROM `mstr_au_hi_pfr` WHERE `request_noId`='$others_reqId'");
                    if (!$getQry) {
                        throw new Exception("Retrived Query Failed mstr_au_hi_pfr: " . mysqli_error($con));
                    }
                    
                    $fetch = mysqli_fetch_object($getQry);
                    if (!$fetch) {
                        throw new Exception("No record found in mstr_au_hi_pfr for request_noId: $others_reqId");
                    }
                    $mstr_au_hi_pfr_mainId = $fetch->id;   //-- primary id of mstr_au_hi_pfr table
                    
                    $qry_mstAuPfr_histry = mysqli_query($con, "DELETE FROM `mstr_au_hi_pfr_hist` WHERE `referance_id`='$mstr_au_hi_pfr_mainId'");
                    if (!$qry_mstAuPfr_histry) {
                        throw new Exception("Delete Query Failed in this table mstr_au_hi_pfr_hist: " . mysqli_error($con));
                    }
                    
                    $qry_mstAuPfr = mysqli_query($con, "DELETE FROM `mstr_au_hi_pfr` WHERE `request_noId`='$others_reqId'");
                    if (!$qry_mstAuPfr) {
                        throw new Exception("Delete Query Failed in this table mstr_au_hi_pfr: " . mysqli_error($con));
                    }
                    
                    //-- Delete record from pfr related table 
                    
                    $getQry2 = mysqli_query($con, "SELECT `id` FROM `pfr` WHERE `fin_oth_req_id`='$others_reqId'");
                    if (!$getQry2) {
                        throw new Exception("Retrived Query Failed pfr: " . mysqli_error($con));
                    }
                    $fetch_pfr = mysqli_fetch_object($getQry2);
                    
                    if ($fetch_pfr) {
                        $pfr_mainId = $fetch_pfr->id;   //-- primary id of pfr table
                    
                        //-- Delete pfr_history
                        $qry_pfr_hist = mysqli_query($con, "DELETE FROM `pfr_history` WHERE `pfr_id`='$pfr_mainId'");
                        if (!$qry_pfr_hist) {
                            throw new Exception("Delete Query Failed in this table pfr_history: " . mysqli_error($con));
                        }
                    
                        //-- Delete pfr_details
                        $qry_pfr_dtls = mysqli_query($con, "DELETE FROM `pfr_details` WHERE `pfr_id`='$pfr_mainId'");
                        if (!$qry_pfr_dtls) {
                            throw new Exception("Delete Query Failed in this table pfr_details: " . mysqli_error($con));
                        }
                    }
                    
                    //-- Delete pfr (ALWAYS - both conditions)
                    $qry_pfr = mysqli_query($con, "DELETE FROM `pfr` WHERE `fin_oth_req_id`='$others_reqId'");
                    if (!$qry_pfr) {
                        throw new Exception("Delete Query Failed pfr table: " . mysqli_error($con));
                    }
                    
                    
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
        }
    }
    
    ?>