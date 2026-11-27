<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
?>
<?php
//For approve action
if ($_POST['action'] == 'approved') {
    mysqli_begin_transaction($con); // Start transaction
    try {
        $parent_id = $_POST['rowid'];
        $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
        $action = $_POST['action'];
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $empid = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ipaddress = $_SERVER['REMOTE_ADDR'];
        $menuid = $_POST['menuid'];
        $stageno = $_POST['stageno'];
        $status = $_POST['status'];
        $request_amount = '';
        $req_number = '';
        $main_table = "fin_payment_entry";
        $details_table = "payment_assign_cnfm_htry";
        $approve = "status";
        $refidcol = "parent_id";
        $approvercol = "stat_msg_by";
        $project_id = '';
        $subproj_id = '';
        $accid = $_POST['accid'];
        $peid = $_POST['peid'];

        // Fetch creator
        $inf_query = mysqli_query($con, "SELECT `frst_apprv` FROM `fin_payment_entry` WHERE `id` = '$parent_id'");
        if (!$inf_query || mysqli_num_rows($inf_query) == 0) {
            throw new Exception("Unable to fetch creator information.");
        }
        $inf_get = mysqli_fetch_object($inf_query);
        $created_by = $inf_get->frst_apprv;

        $orgn_id = '';
        $deptid = getdeptid($con, $created_by);

        // Get approval details
        $resultdatas = getapprovaldetails($con, $menuid, $stageno, $request_amount, $parent_id, $status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $deptid, $created_by, $orgn_id);
        $nstatus = $resultdatas[0];
        $custage = $resultdatas[1];
        $apstatus = $resultdatas[2];
        $remark = $resultdatas[3];
        $apprvstageno = $resultdatas[4];

        // Update main table
        $updstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_stage` = '$custage', `confirmation_status` = '$nstatus' WHERE `id` = '$parent_id'");
        if (!$updstat) throw new Exception("Main table update failed: " . mysqli_error($con));

        // Insert into history table
        $detailssql = mysqli_query($con, "INSERT INTO payment_assign_cnfm_htry(`parent_id`, `aprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `aprvstg`, `hold_end_date`, `status`, `ipaddress`) 
            VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','$remark','$apprvstageno','0000-00-00','$apstatus','$ipaddress')");
        if (!$detailssql) throw new Exception("History table insert failed: " . mysqli_error($con));
        // Final approval
        if ($nstatus == '1') {
            //=====unique pmt no==========
            $cntpmtqry = mysqli_query($con, "SELECT COUNT(id) AS cnt_pmt FROM fin_payment_entry WHERE pay_approval_stat='2'");
            $cntpmtrec = mysqli_fetch_assoc($cntpmtqry);
            $cnt_pmt = $cntpmtrec['cnt_pmt'];
            $nextcnt_pmt = $cnt_pmt + 1;
            $pmt_no = "PMT" . sprintf('%08d', $nextcnt_pmt);
            $updpeqr = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pmt_no`='$pmt_no',`pay_approval_stat`='2', `confirmation_status`='$nstatus', `sec_apprv`='$stat_msg_by', `sec_apprv_date`='$created_on' WHERE `id`='$parent_id'");
            if(!$updpeqr) throw new Exception("Final update to fin_payment_entry failed: " . mysqli_error($con));
            //=====unique pmt no==========

            $pechkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
            $fthpes = mysqli_fetch_object($pechkqr);
            if ($fthpes->trnscto == "Loan Advance" && $fthpes->trnsc_type == "Credit") {
                $loanchkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='$peid'");
                $fthloan = mysqli_fetch_object($loanchkqr);
                $lid = $fthloan->loan_id;
                // Fetching sum of total debit amount which is disburse amount.
                $disbursamt = mysqli_query($con, "SELECT SUM(x.l_amount) as disburseamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Debit' AND y.pay_approval_stat='2'");

                $disbursamtrw = mysqli_num_rows($disbursamt);
                $disbursamtrs = mysqli_fetch_object($disbursamt);
                $disbursamount = $disbursamtrs->disburseamount;

                // Fetching sum of total credit amount.
                $creditamt = mysqli_query($con, "SELECT SUM(x.l_amount) as creditamount FROM fin_payment_entry_loan_adv x, fin_payment_entry y WHERE x.payent_id=y.id AND x.loan_id='$lid' AND y.trnsc_type='Credit' AND y.pay_approval_stat='2'");
                $creditamtrw = mysqli_num_rows($creditamt);
                $creditamtrs = mysqli_fetch_object($creditamt);
                $creditamount = $creditamtrs->creditamount;

                // Fetching sum of total paid amount from monthly EMI payment.
                $emipaidamt = mysqli_query($con, "SELECT SUM(amount_paid) as emipaidamount FROM hr_advloan_emi_month_details WHERE loan_id='$lid' AND pay_status='3'");
                $emipaidamtrw = mysqli_num_rows($emipaidamt);
                $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                $emipaidamount = $emipaidamtrs->emipaidamount;

                $paidmount = $creditamount + $emipaidamount;
                $pendingamt = $disbursamount - $paidmount;
                if ($disbursamtrw > 0 && ($creditamtrw > 0 || $emipaidamtrw > 0) && $disbursamount == $paidmount) {
                    //--------Update pay status as closed.
                    $updates = mysqli_query($con, "UPDATE hr_advanceloan_request SET status='0' WHERE loan_id = '$lid'");
                    if ($updates) {
                        $updates2 = mysqli_query($con, "UPDATE hr_advanceloan_cheque_details SET status='0' WHERE req_id = '$fthpes->preqnum'");
                        if(!$updates2) throw new Exception("Final update to hr_advanceloan_cheque_details failed: " . mysqli_error($con));
                        $updates3 = mysqli_query($con, "UPDATE hr_advloan_emi_month_details SET status='0' WHERE loan_id = '$lid'");
                        if(!$updates3) throw new Exception("Final update to hr_advloan_emi_month_details failed: " . mysqli_error($con));
                    }
                }
            } elseif ($fthpes->trnscto == "Salary Advance" && $fthpes->trnsc_type == "Credit") {
                $disbursamt = mysqli_query($con, "SELECT SUM(x.`esalapproved_amount`) as disburseamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`esadv_id`='$aflid' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");

                $disbursamtrw = mysqli_num_rows($disbursamt);
                $disbursamtrs = mysqli_fetch_object($disbursamt);
                $disbursamount = $disbursamtrs->disburseamount;

                // Fetching sum of total credit amount.
                $creditamt = mysqli_query($con, "SELECT SUM(x.`esalapproved_amount`) as creditamount FROM `fin_payment_entry_sal_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`esadv_id`='$aflid' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                $creditamtrw = mysqli_num_rows($creditamt);
                $creditamtrs = mysqli_fetch_object($creditamt);
                $creditamount = $creditamtrs->creditamount;

                // Fetching sum of total paid amount from monthly EMI payment.
                $emipaidamt = mysqli_query($con, "SELECT SUM(`amount_paid`) as emipaidamount FROM hr_earlysalary_emi_details WHERE `esadv_id`='$aflid' AND `espay_status`='3'");
                $emipaidamtrw = mysqli_num_rows($emipaidamt);
                $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                $emipaidamount = $emipaidamtrs->emipaidamount;

                // Fetching Approved amount .
                /*$appramt = mysqli_query($con,"SELECT `esalapproved_amount` FROM `hr_earlysalary_emi_details` WHERE `req_id`='$fetch->req_id'");
            $appramtrw = mysqli_num_rows($appramt);
            $appramtrs = mysqli_fetch_object($appramt);
                */

                $paidmount = $creditamount + $emipaidamount;
                $pendingamt = $disbursamount - $paidmount;
                if ($disbursamtrw > 0 && ($creditamtrw > 0 || $emipaidamtrw > 0) && $disbursamount == $paidmount) {
                    //--------Update pay status as closed.
                    $updates = mysqli_query($con, "UPDATE `hr_earlysalary_request` SET `status`='0' WHERE esadv_id = '$aflid'");
                    if ($updates) {
                        $updates2 = mysqli_query($con, "UPDATE `hr_earlysalary_emi_details` SET `status`='0' WHERE esadv_id = '$aflid'");
                        if(!$updates2) throw new Exception("Final update to hr_earlysalary_emi_details failed: " . mysqli_error($con));
                    }else{
                        throw new Exception("Final update to hr_earlysalary_request failed: " . mysqli_error($con));
                    }
                }
            } elseif ($fthpes->trnscto == "Asset Finance" && $fthpes->trnsc_type == "Credit") {

                // Fetching sum of total debit amount which is disburse amount.
                $disbursamt = mysqli_query($con, "SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");

                $disbursamtrw = mysqli_num_rows($disbursamt);
                $disbursamtrs = mysqli_fetch_object($disbursamt);
                $disbursamount = $disbursamtrs->disburseamount;

                // Fetching sum of total credit amount.
                $creditamt = mysqli_query($con, "SELECT SUM(x.`afll_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`astfinl_id`='$aflid' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
                $creditamtrw = mysqli_num_rows($creditamt);
                $creditamtrs = mysqli_fetch_object($creditamt);
                $creditamount = $creditamtrs->creditamount;

                // Fetching sum of total paid amount from monthly EMI payment.
                $emipaidamt = mysqli_query($con, "SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` WHERE `astfinl_id`='$aflid' AND `pay_status`='3'");
                $emipaidamtrw = mysqli_num_rows($emipaidamt);
                $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                $emipaidamount = $emipaidamtrs->emipaidamount;

                // Fetching Approved amount .
                /*$appramt = mysqli_query($con,"SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE `req_id`='$fetch->req_id'");
            $appramtrw = mysqli_num_rows($appramt);
            $appramtrs = mysqli_fetch_object($appramt);
                */

                $paidmount = $creditamount + $emipaidamount;
                $pendingamt = $disbursamount - $paidmount;
                if ($disbursamtrw > 0 && ($creditamtrw > 0 || $emipaidamtrw > 0) && $disbursamount == $paidmount) {
                    //--------Update pay status as closed.
                    $updates = mysqli_query($con, "UPDATE `hr_assetfinance_request` SET `status`='0' WHERE astfinl_id = '$aflid'");
                    if ($updates) {
                        $updates2 = mysqli_query($con, "UPDATE ` hr_assetfinance_cheque_details` SET `status`='0' WHERE af_req_id = '$afreq_id'");
                        if(!$updates2) throw new Exception("Final update to hr_assetfinance_cheque_details failed: " . mysqli_error($con));
                        $updates3 = mysqli_query($con, "UPDATE `hr_assetfinance_emi_month_details` SET `status`='0' WHERE astfinl_id = '$aflid'");
                        if(!$updates3) throw new Exception("Final update to hr_assetfinance_emi_month_details failed: " . mysqli_error($con));
                    }else{
                        throw new Exception("Final update to hr_assetfinance_request failed: " . mysqli_error($con));
                    }
                }
            }
            if ($fthpes->trnscto == "Loan Assignment") {
                $paid_on = date('Y-m-d H:i:s');
                $updatesla = mysqli_query($con, "UPDATE fin_payment_entry_term_loan SET `paid_status`='1', `paid_dt`='$paid_on' WHERE payent_id = '$peid'");
                if(!$updatesla) throw new Exception("Final update to fin_payment_entry_term_loan failed: " . mysqli_error($con));
            }
            if ($fthpes->trnscto == "LC_Processing") {
                $get_LCE_id = mysqli_query($con, "SELECT PE_lc.id, PE_lc.lc_id, PE_lc.payent_id
                                            FROM fin_payment_entry_lc AS PE_lc 
                                            LEFT JOIN fin_payment_entry AS P_Entry ON PE_lc.payent_id=P_Entry.id
                                            WHERE P_Entry.pay_assgn_stat='1' AND P_Entry.id='" . $peid . "' AND P_Entry.bankacc_id='" . $accid . "' ");
                $res_LCE_id = mysqli_fetch_object($get_LCE_id);

                $get_inv_pay = mysqli_query($con, "SELECT * FROM fin_payment_entry_lc_inv_charg WHERE lcp_id='" . $res_LCE_id->id . "' ");
                foreach ($get_inv_pay as $key => $invoice) {
                    $updt_LCAsgn_dtl = mysqli_query($con, "UPDATE `fin_lcasgn_dtls` SET `paid_status`='1',`rcrdstatus`='1', `payment_id`='" . $peid . "' WHERE `invcno`='" . $invoice['inv_no'] . "' ");
                    if(!$updt_LCAsgn_dtl) throw new Exception("Final update to fin_lcasgn_dtls failed: " . mysqli_error($con));
                    //echo "UPDATE `fin_lcasgn_dtls` SET `paid_status`='1',`rcrdstatus`='1', `payment_id`='".$peid."' WHERE `id`='".$invoice['inv_no']."' ";
                }

                $get_all_invoice =  mysqli_query($con, "SELECT Lcasgn_dtls.invcno, Lcasgn_dtls.paid_status, Lc_asgn.lcnumid
                                            FROM fin_lcasgn_dtls AS Lcasgn_dtls
                                            LEFT JOIN fin_lcasgn AS Lc_asgn ON Lcasgn_dtls.lcasgnid=Lc_asgn.id 
                                            WHERE Lc_asgn.lcnumid='" . $res_LCE_id->lc_id . "' AND Lc_asgn.aprv_status='2' ");

                $tot_count = 0;
                foreach ($get_all_invoice as $key => $all_invoice_check) {
                    if ($all_invoice_check['paid_status'] == 1 || $all_invoice_check['rcrdstatus'] == 2) //paid_status=paid or rcrdstatus=cancel
                    {
                        $tot_count += 1;
                    } else {
                        $tot_count = 0;
                    }
                }

                if ($tot_count == ($get_all_invoice->num_rows)) {
                    $updt_LCEntry = mysqli_query($con, "UPDATE `fin_lce` SET `status`='0'  WHERE `id`='" . $res_LCE_id->lc_id . "' ");
                    if(!$updt_LCEntry) throw new Exception("Final update to fin_lce failed: " . mysqli_error($con));
                }
            }
            if ($fthpes->trnscto == "Rent" && $fthpes->trnsc_type == "Debit") {
                $finrent = mysqli_query($con, "SELECT * FROM `fin_payment_entry_rent` WHERE `payent_id`='$peid'");
                $get_finrent = mysqli_fetch_object($finrent);
                $finrent1 = mysqli_query($con, "SELECT rent_emi_code,rnt_code FROM `fin_payment_request_rent_details` WHERE `rnt_rqst_num`='$fthpes->preqnum' AND `rnt_code` = '$get_finrent->rnt_code'");
                $get_finrent1 = mysqli_fetch_object($finrent1);
                $fin_rent_emi_get =   mysqli_query($con, "SELECT * FROM `rent_emi_details` WHERE `rent_code`='$get_finrent1->rnt_code' AND `rent_emi_code` = '$get_finrent1->rent_emi_code'");
                $get_rent_emi = mysqli_fetch_object($fin_rent_emi_get);
                if ($get_finrent->rent_req_amt == $get_rent_emi->paid_Amount) {
                    if ($get_rent_emi->paid_Amount == $get_rent_emi->tot_EMI_Value) {
                        $updatesRent = mysqli_query($con, "UPDATE rent_emi_details SET emi_Status = '1' WHERE `rent_code`='$get_finrent1->rnt_code' AND `rent_emi_code` = '$get_finrent1->rent_emi_code'");
                        if(!$updatesRent) throw new Exception("Final update to rent_emi_details failed: " . mysqli_error($con));
                    } else {
                        $updatesRent = mysqli_query($con, "UPDATE rent_emi_details SET emi_Status = '4' WHERE `rent_code`='$get_finrent1->rnt_code' AND `rent_emi_code` = '$get_finrent1->rent_emi_code'");
                        if(!$updatesRent) throw new Exception("Final update to rent_emi_details failed: " . mysqli_error($con));
                    }
                }
            }
        }
        // Get updated record for notification
        $entryft = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id` = '$parent_id'");
        if (!$entryft || mysqli_num_rows($entryft) == 0) {
            throw new Exception("Failed to fetch updated payment entry.");
        }
        $requestrecord = mysqli_fetch_object($entryft);
        $requestid = $requestrecord->frst_apprv;
        $cfrstatus = $requestrecord->confirmation_status;
        $req_number = $requestrecord->preqnum;

        // Send notifications after commit
        if ($cfrstatus == '1') {
            $notificationmsg = "Payment Confirmation Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $requestid, "finance/bankassign/confirmation_approval.php", '');
        } else {
            $url = 'finance/bankassign/confirmation_approval.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $requestid);
            $employeeid = getapprover($con, $menuid, $apprvstageno, $nstatus, $project_id, $subproj_id, $deptid, '', $requestid);
            $notificationmsg = "Payment Confirmation Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $employeeid, "finance/bankassign/confirmation_approval.php", '');
        }
        // Commit transaction
        mysqli_commit($con);
        echo 1;
    } catch (Exception $e) {
        mysqli_rollback($con); // Rollback on any failure
        echo $e->getMessage();
    }
}

//For reject action
if ($_POST['action'] == 'reject') {
    $parent_id = $_POST['rowid']; //id fin_payment_entry
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = '';
    $req_status = 6;
    $fnlstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_status`='6',`pay_approval_stat`='3',`sec_apprv`='$stat_msg_by',`sec_apprv_date`='$created_on' WHERE `id`='$parent_id'");

    if ($fnlstat) {
        $detailssql = mysqli_query($con, "INSERT INTO payment_assign_cnfm_htry( `parent_id`, `aprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `aprvstg`,`hold_end_date`,`status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Reject','$stageno','0000-00-00','$req_status','$ipaddress')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->frst_apprv; //created by this person
        $req_number = $requestby->preqnum;
        /*notification */
        $notificationmsg = "Payment confirmation is Rejected by " . $empname;
        sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $requestbyid, "finance/bankassign/confirmation_approval.php", '');
        /*notification */
    }
    echo 1;
}
//For recheck action
// if ($_POST['action'] == 'recheck') {
//     $parent_id = $_POST['rowid']; //row id
//     $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
//     $stat_msg_by = $_SESSION['ERP_SESS_ID'];
//     $created_on = date('Y-m-d H:i:s');
//     $ipaddress = $_SERVER['REMOTE_ADDR'];
//     $menuid = $_POST['menuid'];
//     $stageno = $_POST['stageno']; // current stage
//     $status = $_POST['status']; // current status
//     $req_status = 3;
//     $fnlstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_status`='3' WHERE `id`='$parent_id'");
//     if ($fnlstat) {
//         $detailssql = mysqli_query($con, "INSERT INTO payment_assign_cnfm_htry( `parent_id`, `aprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `aprvstg`,`hold_end_date`,`status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Recheck','$stageno','0000-00-00','$req_status','$ipaddress')");
//         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
//         $empdtls = mysqli_fetch_object($empdetails);
//         $empname = $empdtls->fullname; //Action Done by this person
//         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='" . $parent_id . "'");
//         $requestby = mysqli_fetch_object($requestbydtls);
//         $requestbyid = $requestby->frst_apprv; //created by this person
//         $req_number = $requestby->preqnum;
//         /*notification */
//         $notificationmsg = "Payment Confirmation is Rechecked by " . $empname;
//         sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $requestbyid, "finance/bankassign/confirmation_approval.php", '');
//         /*notification */
//     }
//     echo 1;
// }
//For Hold action
if ($_POST['action'] == 'hold') {
    $parent_id = $_POST['rowid']; //id fin_payment_entry
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $hold_days = $_POST['holdDays'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $req_status = 4;
    $fnlstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_status`='4' WHERE `id`='" . $parent_id . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $sql = mysqli_query($con, "INSERT INTO payment_assign_cnfm_htry( `parent_id`, `aprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `aprvstg`,`hold_end_date`,`status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','$hold_days','$created_on','$stat_msg_by','Hold','$stageno','$hold_end_date','$req_status','$ipaddress')");
        $histrorydetails = mysqli_query($con, "SELECT * FROM `payment_assign_cnfm_htry` WHERE `parent_id` = '" . $parent_id . "' AND `req_status` = '4'");
        $final_req = mysqli_fetch_object($histrorydetails);
        $last_id = $final_req->parent_id;
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->frst_apprv; //created by this person
        $req_number = $requestby->preqnum;
        /*notification */
        $notificationmsg = "Payment Confirmation is Hold by " . $empname;
        sendWfnotification($con, $notificationmsg, $last_id, "Payment Confirmation", $req_number, '', $requestbyid, "finance/bankassign/confirmation_approval.php", '');
        /*notification */
    }
    echo 1;
}
//for release action
if ($_POST['action'] == 'release') {
    $parent_id = $_POST['rowid']; //id fin_payment_entry
    $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $main_table = "fin_payment_entry";
    $details_table = "payment_assign_cnfm_htry";
    $approve = "status";
    $refidcol = "parent_id"; // parent id coulmn name in approval details table
    $approvercol = "stat_msg_by"; // approved by column name in approval details table
    if ($stageno == 0) {
        $updstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_stage` = '" . $stageno . "',`confirmation_status`='0' WHERE `id`='" . $parent_id . "'");
    } else {
        $updstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `confirmation_status`='2' WHERE `id`='" . $parent_id . "'");
    }
    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id` = '" . $parent_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $requestbyid = $requestby->frst_apprv;
        $paystatus = $requestrecord->confirmation_status;
        $req_number = $requestby->preqnum;
        if ($paystatus == '1') {
            $notificationmsg = "Payment Confirmation is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $requestbyid, "finance/payapproval_fin_payment_entry.php", '');
        } elseif ($paystatus == '2' || $paystatus == '0') {
            $notificationmsg = "Payment Confirmation is Released By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $parent_id, "Payment Confirmation", $req_number, '', $requestbyid, "finance/bankassign/confirmation_approval.php", '');
        }
        $sql = mysqli_query($con, "INSERT INTO payment_assign_cnfm_htry( `parent_id`, `aprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `aprvstg`,`hold_end_date`,`status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Release','$stageno','','95','$ipaddress')");
        if ($sql) {
            $expnmsg_sql =  "UPDATE $details_table SET `status` ='96'  WHERE parent_id = '" . $parent_id . "' AND status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}
?>