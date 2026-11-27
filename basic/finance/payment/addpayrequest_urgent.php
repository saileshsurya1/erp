<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once('../../new_header.php');
?>
<?php
if (isset($_POST['paysbmt'])) // Add query
{
    $reqbyid = $_SESSION['ERP_SESS_ID'];
    $reqby = $_SESSION['ERP_SESS_FULLNAME'];
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);
    $payreqdt = date('Y-m-d H:i:s');
    $insqry = mysqli_query($con, "INSERT INTO `fin_payment_request` (`payreqdt`, `reqbyid`, `reqby`, `empcode`, `payreqfor`, `created_on`, `status`) VALUES ('$payreqdt', '$reqbyid', '$reqby', '$empcode', '$payreqfor', '$payreqdt', '1')");
    $last_payreq_id = mysqli_insert_id($con);
    if ($insqry) {
        if ($payreqfor == "Supplier") {   // If Request For is 'Supplier'
            $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
            $dcbal = mysqli_real_escape_string($con, $_POST['dcbal']);
            $crlim = mysqli_real_escape_string($con, $_POST['crlim']);
            $prjctnm = mysqli_real_escape_string($con, $_POST['prj_id']);
            $sprjctnm = mysqli_real_escape_string($con, $_POST['sprj_id']);
            $po_num = mysqli_real_escape_string($con, $_POST['po_num']);
            $podt = mysqli_real_escape_string($con, $_POST['podt']);
            $poamt = mysqli_real_escape_string($con, $_POST['poamt']);
            $lcamt = mysqli_real_escape_string($con, $_POST['lcamt']);
            $chequeamt = mysqli_real_escape_string($con, $_POST['chequeamt']);
            $creditamt = mysqli_real_escape_string($con, $_POST['creditamt']);
            $trnsprtamt = mysqli_real_escape_string($con, $_POST['trnsprtamt']);
            $inspcamt = mysqli_real_escape_string($con, $_POST['inspcamt']);
            $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
            $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
            $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
            $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);
            $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
            $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);
            $splrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier` (`payreq_id`, `splrnm`, `dcbal`, `crlim`, `prjctnm`,`sprjctnm`, `po_num`, `podt`, `poamt`,`lcamt`,`chequeamt`,`creditamt`, `trnsprtamt`, `inspcamt`, `total_pramt`, `ttl_reqamt`, `ttl_paid_amt`, `ttl_balance`, `ttl_trns_amt`, `final_req_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$splrnm', '$dcbal', '$crlim', '$prjctnm','$sprjctnm', '$po_num', '$podt', '$poamt','$lcamt','$chequeamt','$creditamt', '$trnsprtamt', '$inspcamt', '$total_pramt', '$ttl_reqamt', '$ttl_paid_amt', '$ttl_balance', '$ttl_trns_amt', '$final_req_amt', '$reqmsg', '1','$bank_str')");
            $last_splr_req_id = mysqli_insert_id($con);
            if ($splrinqr) {
                // PR Details Insertion
                $sprqr = mysqli_query($con, "SELECT `sreqnum` FROM `fin_payment_request_supplier_pr` ORDER BY `id` DESC LIMIT 1");
                if (mysqli_num_rows($sprqr) > 0) {
                    $fthsrn = mysqli_fetch_object($sprqr);
                    $srnnum = explode('S/PR', $fthsrn->sreqnum);
                    $snmbr = $srnnum[1] + 1;
                } else {
                    $snmbr = 1;
                }

                $cnt_pr = count($_POST['prnum']);

                $rnums = array();
                $sbprjs = array();
                $tbms = array();
                for ($i = 0; $i < $cnt_pr; $i++) {
                    $sreqnum = 'S/PR' . $snmbr;
                    $prnum = mysqli_real_escape_string($con, $_POST['prnum'][$i]);
                    $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
                    $subprjid = mysqli_real_escape_string($con, $_POST['subprjid'][$i]);
                    $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm'][$i]);
                    $pramt = mysqli_real_escape_string($con, $_POST['pramt'][$i]);
                    $reqamt = mysqli_real_escape_string($con, $_POST['reqamt'][$i]);
                    $paid_amt = mysqli_real_escape_string($con, $_POST['paid_amt'][$i]);
                    $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal'][$i]);
                    $prinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_pr` (`payreq_id`, `splr_req_id`, `sreqnum`,`po_num`,`prnum`, `subprj`,`subprjid`,`bmsnm`,`pramt`, `reqamt`, `paid_amt`, `remain_bal`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$sreqnum','$po_num','$prnum', '$subprj','$subprjid','$bmsnm','$pramt', '$reqamt', '$paid_amt', '$remain_bal')");
                    $rnums[] = $sreqnum;
                    $sbprjs[] = $subprj;
                    $tbms[] = $bmsnm;

                    $snmbr++;
                }
                // End of PR Details Insertion
                // Transportaion Details Insertion
                $stprqr = mysqli_query($con, "SELECT `streqnum` FROM `fin_payment_request_supplier_transport` ORDER BY `id` DESC LIMIT 1");
                if (mysqli_num_rows($stprqr) > 0) {
                    $fthstrn = mysqli_fetch_object($stprqr);
                    $strnum = explode('ST/PR', $fthstrn->streqnum);
                    $stnmbr = $strnum[1] + 1;
                } else {
                    $stnmbr = 1;
                }

                $cnt_tr = count($_POST['trns_rsn']);
                $streqs = array();
                for ($j = 0; $j < $cnt_tr; $j++) {
                    $streqnum = 'ST/PR' . $stnmbr;
                    $trns_rsn = mysqli_real_escape_string($con, $_POST['trns_rsn'][$j]);
                    $trans_req = mysqli_real_escape_string($con, $_POST['trans_req'][$j]);
                    if($trans_req != '0' && trim($trans_req) != ''){
                    $trnsinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_transport` (`payreq_id`, `splr_req_id`, `streqnum`, `trns_rsn`, `trans_req`,`po_num`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$streqnum', '$trns_rsn', '$trans_req','$po_num')");

                    $streqs[] = $streqnum;

                    $stnmbr++;
                    }else{

                    }
                }
                // End of Transportaion Details Insertion
                $allrqs = array_merge($rnums, $streqs);
                $allsrn = implode('#', $allrqs);
                $allsps = implode('#', $sbprjs);
                $allbms = implode('#', $tbms);
                $chkcnt = count(explode('#', $allsrn));
                  if($chkcnt > 1){
                    $mltpr_cnt = 1;
                  }else{
                    $mltpr_cnt = 0;
                  }
                // Insert Into All Payment Request for Approval
                $url = 'finance/payapproval_supplier.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num); // get organisation id
                $currency = getDtls($con, 'currency', 'prj_po_order', 'po_no', $po_num); // get organisation id
                
                $uploadDir = "uploads/supplierpayment/"; // Directory to store files
                // File upload handling
                $uploadedFiles = [];
                // Other Attachments (Multiple)
                if (!empty($_FILES['other_attach']['name'][0])) {  
                    foreach ($_FILES["other_attach"]["tmp_name"] as $key => $tmp_name) {
                        $fileName = basename($_FILES["other_attach"]["name"][$key]); // Original file name
                        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION); // Get file extension
                        $newFileName = time() . rand(1000, 9999) . "." . $fileExt; // Unique filename
                        $filePath = $uploadDir . $newFileName; // Full file path
                        // echo $filePath;exit; returns ../uploads/supplierpayment/17422127549672.jpg
                        // Move the uploaded file
                        if (move_uploaded_file($tmp_name, $filePath)) {
                            $uploadedFiles[] = $newFileName;
                        }
                    }
                }

                // Convert uploaded file names to a comma-separated string
                $attachments = implode(",", $uploadedFiles);
                
                $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`,`attachments`) VALUES ('$last_payreq_id','$organisation_id','$reqbyid', '$mltpr_cnt', '$allsrn', '$payreqdt', '$payreqfor', '$last_splr_req_id', '$splrnm', '$prnum','$prjctnm', '$sprjctnm', '$allbms', '$final_req_amt', '', 'Credit','0','0','0','1','$currency','$attachments')");
                $last_all_pay_id = mysqli_insert_id($con);

                $msg_suplr = "Supplier: $allsrn Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_suplr','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                if ($insertAprvl) {
                    /*notification */
                    $last_hist_all_pay_id = mysqli_insert_id($con);
                    $res = mysqli_query($con, "select `id` from prj_subproject where pid = '" . $prjctnm . "'");
                    $subprojectdetails = mysqli_fetch_object($res);
                    $subprojectid = $subprojectdetails->id; // get sub project id for notification
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjctnm,$sprjctnm, $deptid, $final_req_amt, $reqbyid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Supplier having Request Amount : RS " . $final_req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/payapproval_supplier.php", '');
                    /*notification */
                    $msg = "Payment Request for Supplier Added Successfully";
                }
            }
        } else if ($payreqfor == "Vendor") { // If Request For is 'Vendor'
            $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
            $VndCrlimit = mysqli_real_escape_string($con, $_POST['vndCrlimitValue']); //15-07-2024 Sreedhar
            $VendImpsBal = mysqli_real_escape_string($con, $_POST['totIn-processVend']); //24-08-2024 Sreedhar
            $VendClosingBal = mysqli_real_escape_string($con, $_POST['balance_vend']); //24-08-2024 Sreedhar
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);  // 09-08-2024 Sreedhar 
            $BalanceAmountSubprj = mysqli_real_escape_string($con, $_POST['BalanceAmountSubprj']); // 09-08-2024 Sreedhar 
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']); // 24-08-2024 Sreedhar 
            $subprj_Incvalue = mysqli_real_escape_string($con, $_POST['subprj_Incvalue']); // 24-08-2024 Sreedhar 
            $VndDrCrbal = mysqli_real_escape_string($con, $_POST['dtcrbal']);
            $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
            $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
            $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
            $JoCrLimit = mysqli_real_escape_string($con, $_POST['jobCrlimit']); // 24-08-2024 Sreedhar 
            $JoImpsBal = mysqli_real_escape_string($con, $_POST['prosAmnt']); // 24-08-2024 Sreedhar 
            $JoClosingBal = mysqli_real_escape_string($con, $_POST['amtpend']); // 24-08-2024 Sreedhar 
            $workval = mysqli_real_escape_string($con, $_POST['workval']);
            $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
            $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $org_name_id = mysqli_real_escape_string($con, $_POST['org_name_id']);

            function formatBalance($balance)
            {
                $balance = trim($balance);
                if (strpos($balance, 'Dr') !== false) {
                    $numericValue = str_replace('Dr', '', $balance);
                } elseif (strpos($balance, 'Cr') !== false) {
                    $numericValue = str_replace('Cr', '', $balance);
                } else {
                    $numericValue = $balance;
                }
                $numericValue = trim($numericValue);
                $finalValue = (float)$numericValue;
                return $finalValue;
            }
            $VndCrlimit = formatBalance($VndCrlimit);
            $VndDrCrbal = formatBalance($VndDrCrbal);
            $VendImpsBal = formatBalance($VendImpsBal);
            $VendClosingBal = formatBalance($VendClosingBal);
            $jobodrval = formatBalance($jobodrval);
            $JoCrLimit = formatBalance($JoCrLimit);
            $JoImpsBal = formatBalance($JoImpsBal);
            $JoClosingBal = formatBalance($JoClosingBal);
            $workval = formatBalance($workval);
            $invcval = formatBalance($invcval);
            $paidamt = formatBalance($paidamt);

            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor` (`payreq_id`, `prjnm`,`vendornm`, `VndCrlimit`, `VndDrCrbal`, `VendImpsBal`, `VendClosingBal`, `jobodrnum`, `jobodrval`, `JoCrLimit`, `JoImpsBal`, `JoClosingBal`, `workval`, `invcval`, `paidamt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id','$prjnm', '$vendornm', '$VndCrlimit', '$VndDrCrbal', '$VendImpsBal', '$VendClosingBal', '$jobodrnum', '$jobodrval','$JoCrLimit','$JoImpsBal','$JoClosingBal', '$workval', '$invcval', '$paidamt',  '$reqmsg', '1','$bank_str')"); /// Modified and correct vernsion Sree 24-08-2024

            $last_vndr_req_id = mysqli_insert_id($con);
            if ($vndrinqr) {
                function generateShortUniqueID($prefix = "V/PR", $iteration)
                {
                    $shortTimestamp = substr(round(microtime(true) * 1000), -6);
                    $randomString = substr(str_shuffle("0123456789"), 0, 3);
                    return $prefix . $iteration . $shortTimestamp . $randomString;
                }
                $uniqueVreqnum = generateShortUniqueID("V/PR", $last_vndr_req_id);
                $subprjQuery = mysqli_query($con, "SELECT vreqnum FROM `fin_payment_request_vendor_subprj` WHERE `vreqnum` = '$uniqueVreqnum'");
                if ($subprjQuery) {
                    if (mysqli_num_rows($subprjQuery) > 0) {
                        $vreqnum = $uniqueVreqnum . $last_vndr_req_id;
                    } else {
                        $vreqnum = $uniqueVreqnum;
                    }
                }

                $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
                $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
                $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
                $subprj_val = mysqli_real_escape_string($con, $_POST['subprj_val']);
                $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
                if ($amt_paid == '') $amt_paid = 0;
                $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);
                $final_req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
                if (isset($_POST['rate_contract_qty'])) {
                    $rate_contract_qty = mysqli_real_escape_string($con, $_POST['rate_contract_qty']); //rate contract only
                } else {
                    $rate_contract_qty = '0';
                }
                $payable_amt = 0;  //15-07-2024 Sreedhar
                $tds_val = 0; //15-07-2024 Sreedhar
                $tds_cent = 0; //15-07-2024 Sreedhar

                $sprjDRCRbalance = formatBalance($sprjDRCRbalance);
                $SprjCrL = formatBalance($SprjCrL);
                $BalanceAmountSubprj = formatBalance($BalanceAmountSubprj);
                $subprj_Incvalue = formatBalance($subprj_Incvalue);
                $subprj_val = formatBalance($subprj_val);
                $amt_paid = formatBalance($amt_paid);
                $remain_bal = formatBalance($remain_bal);
                $final_req_amt = formatBalance($final_req_amt);


                $spinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_vendor_subprj` (`payreqid`, `vndr_req_id`, `vreqnum`, `subprjid`,`sprjDrCrBlnc`,`sprjCrLimit`,`sprjImpBlnc`, `sprjClosingBlnc`, `bmsid`, `work_desc`, `subprj_val`, `amt_paid`, `remain_bal`, `req_amt`, `tds_cent`, `tds_val`, `payable_amt`,`rate_contract_qty`, `status`) VALUES ('$last_payreq_id', '$last_vndr_req_id', '$vreqnum', '$subprjid','$sprjDRCRbalance','$SprjCrL','$BalanceAmountSubprj','$subprj_Incvalue', '$bmsid', '$work_desc', '$subprj_val', '$amt_paid', '$remain_bal', '$final_req_amt','$tds_cent','$tds_val', '$payable_amt',  '$rate_contract_qty', '1')");   /// Modified and correct vernsion Sree 24-08-2024

                if ($spinqr) {
                    $url = 'finance/payapproval_vendor.php';
                    $menuid = getMenuById($con, $url); // provide menu id
                    $currency = '';
                    $amt_range_id = 0;  //15-07-2024 Sreedhar
                    // Insert Into All Payment Request for Approval

                    $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$org_name_id','$reqbyid', '0', '$vreqnum', '$payreqdt', '$payreqfor', '$last_vndr_req_id', '$vendornm', '$jobodrnum', '$subprjid', '$bmsid', '$final_req_amt', '$amt_range_id', 'Credit', '0', '0','0','1','$currency')");

                    if ($aprvlqr) {
                        $lastInsertAllpayId = mysqli_insert_id($con);
                        echo "INSERT INTO `fin_payreq_aprvl_msg`( `payreqid`, `allpayreqid`, `reqaprvlmsg`,  `stage_remark`, `payreq_status`, `stat_msg_by`,  `created_on`, `ipaddress`) VALUES ('$last_payreq_id','$lastInsertAllpayId','$reqmsg','Raised','0','$reqbyid','$payreqdt','$ipAddress')";
                        $sqlinsert = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg`( `payreqid`, `allpayreqid`, `reqaprvlmsg`,  `stage_remark`, `payreq_status`, `stat_msg_by`,  `created_on`, `ipaddress`) VALUES ('$last_payreq_id','$lastInsertAllpayId','$reqmsg','Raised','0','$reqbyid','$payreqdt','$ipAddress')");

                        /*notification */
                        $projectid = '';
                        $subprojectid = ''; // get sub project id for notification
                        $deptid = getdeptid($con, $reqbyid);
                        $stage_no = 0;
                        $status = 0;
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, $projectid, $subprojectid, $deptid, $final_req_amt, $reqbyid);
                        $notificationmsg = "Payment Request for Vendor having Request Amount : RS " . $final_req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                        sendWfnotification($con, $notificationmsg, $lastInsertAllpayId, "Vendor", '', '', $employeeid, $url, '');
                        /*notification */
                        $msg = "Payment Request for Vendor Added Successfully";
                    }
                }
            } else {
                $deletError = mysqli_query($con, "DELETE FROM fin_payment_request WHERE id = '$last_payreq_id'");
            }
        } else if ($payreqfor == "Transporter") { // If Request For is 'Transporter'
            $trnqr = mysqli_query($con, "SELECT treqnum FROM `fin_payment_request_transporter`ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($trnqr) > 0) {
                $fthtrn = mysqli_fetch_object($trnqr);
                $trqnum = explode('T/PR', $fthtrn->treqnum);
                $tnmbr = $trqnum[1] + 1;
            } else {
                $tnmbr = 1;
            }

            $treqnum = 'T/PR' . $tnmbr;
            $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']);
            $cr_lmt = mysqli_real_escape_string($con, $_POST['cr_lmt']);
            $dt_cr_bal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
            $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
            $plc_from = mysqli_real_escape_string($con, $_POST['plc_from']);
            $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
            $distance = mysqli_real_escape_string($con, $_POST['distance']);
            $material = mysqli_real_escape_string($con, $_POST['material']);
            $mat_weight = mysqli_real_escape_string($con, $_POST['mat_weight']);
            $srvc_typ = mysqli_real_escape_string($con, $_POST['srvc_typ']);
            $lorry_model = mysqli_real_escape_string($con, $_POST['lorry_model']);
            $dala_type = mysqli_real_escape_string($con, $_POST['dala_type']);
            $carry_cap = mysqli_real_escape_string($con, $_POST['carry_cap']);
            $amount = mysqli_real_escape_string($con, $_POST['amount']);
            $rate_per_km = mysqli_real_escape_string($con, $_POST['rate_per_km']);
            $rate_per_kg = mysqli_real_escape_string($con, $_POST['rate_per_kg']);
            $adv_cent = mysqli_real_escape_string($con, $_POST['adv_cent']);
            $adv_amnt = mysqli_real_escape_string($con, $_POST['adv_amnt']);
            $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
            $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            // File upload configuration
            $errors = array();
            $uploaded_files = array();

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.";
                    continue; // Skip this file
                }

                // Validate file size (2MB)
                if ($file_sizes[$key] > 2097152) {
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                    continue; // Skip this file
                }

                // Set upload path
                //$upload_path = $upload_dir . basename($file_name);
                $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Upload the file
                if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                    $uploaded_files[] = $new_file_name;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Store filenames in the database if no errors
            if (empty($errors)) {
                $attachment_paths = implode(",", $uploaded_files);
                echo "Files uploaded successfully!";
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
            $trnsinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_transporter` (`payreq_id`, `treqnum`, `trnsprtnm`, `cr_lmt`, `dt_cr_bal`, `prjid`, `subprj_id`, `bms_id`, `po_no`, `plc_from`, `place_to`, `distance`, `material`, `mat_weight`, `srvc_typ`, `lorry_model`, `dala_type`, `carry_cap`, `amount`, `rate_per_km`, `rate_per_kg`, `adv_cent`, `adv_amnt`, `final_amnt`, `rqst_amnt`,`attachments`, `reqmsg`,`beneficiary_details`, `status`) VALUES ('$last_payreq_id', '$treqnum', '$trnsprtnm', '$cr_lmt', '$dt_cr_bal', '$prjid', '$subprj_id', '$bms_id', '$po_no', '$plc_from', '$place_to', '$distance', '$material', '$mat_weight', '$srvc_typ', '$lorry_model', '$dala_type', '$carry_cap', '$amount', '$rate_per_km', '$rate_per_kg', '$adv_cent', '$adv_amnt', '$final_amnt', '$rqst_amnt','$attachment_paths', '$reqmsg','$bank_str', '1')");

            $last_trns_req_id = mysqli_insert_id($con);

            if ($trnsinqr) {
                // Insert Into All Payment Request for Approval
                $amt_range = 0;
                $url = 'finance/payapproval_transporter.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; 
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$treqnum', '$payreqdt', '$payreqfor', '$last_trns_req_id', '$trnsprtnm', '$po_no','$prjid', '$subprj_id', '$bms_id', '$rqst_amnt', '$amt_range', 'Credit','0','0','0','1','$currency')");

                $last_all_pay_id = mysqli_insert_id($con);
                $msg_trans = "Transporter: $treqnum Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_trans','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if ($insertAprvl) {
                    /*notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid,$subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Transport having Request No. "  .$treqnum . " Amount : RS " . $rqst_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_trns_req_id, "Transport", '', '', $employeeid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for Transporter Added Successfully";
                }
            }

        } else if ($payreqfor == "Collection") { // If Request For is 'Collection'
            $clctnqr = mysqli_query($con, "SELECT creqnum FROM `fin_payment_request_collection` ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($clctnqr) > 0) {
                $fthcl = mysqli_fetch_object($clctnqr);
                $crqnum = explode('C/PR', $fthcl->creqnum);
                $cnmbr = $crqnum[1] + 1;
            } else {
                $cnmbr = 1;
            }
            $creqnum = 'C/PR' . $cnmbr;
            $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
            $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
            $crdtbal = mysqli_real_escape_string($con, $_POST['crdtbal']);
            $rqst_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            // File upload configuration
            $uploaded_files = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $upload_dir = "uploads/collectionpayment/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Check file extension
                if (!in_array($file_ext, $allowed_extensions)) {
                    echo '<script>alert("Extension not allowed for file ' . $file_name . '. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv."); window.history.back();</script>';
                    exit; // Stop execution and return to the previous page
                }

                // Validate file size (5MB)
                if ($file_sizes[$key] > 5242880) { // 5MB = 5 * 1024 * 1024
                    echo '<script>alert("File size must be less than or equal to 5 MB for file ' . $file_name . '"); window.history.back();</script>';
                    exit; // Stop execution and return to the previous page
                }
            }

            // Process file upload
            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Generate a unique file name
                $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Upload the file
                if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                    $uploaded_files[] = $new_file_name;
                } else {
                    echo '<script>alert("Error uploading file ' . $file_name . '"); window.history.back();</script>';
                    exit; // Stop execution and return to the previous page
                }
            }

            // Store filenames in the database if files were uploaded
            if (!empty($uploaded_files)) {
                $attachment_paths = implode(",", $uploaded_files);
                // echo '<script>alert("Files uploaded successfully!"); </script>';
            }

            $clninqr = mysqli_query($con, "INSERT INTO `fin_payment_request_collection` (`payreq_id`, `creqnum`, `dbtr_typ`, `client_nm`, `crdtbal`, `rqst_amnt`,`attachments`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$creqnum', '$dbtr_typ', '$client_nm', '$crdtbal', '$rqst_amnt','$attachment_paths', '$reqmsg', '1','$bank_str')");

            $last_cln_req_id = mysqli_insert_id($con);
            if ($clninqr) {
                $url = 'finance/payapproval_collectionr.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; // get organisation id
                $amt_range = 0;
                // Insert Into All Payment Request for Approval
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$creqnum', '$payreqdt', '$payreqfor', '$last_cln_req_id', '$client_nm', '','$prjid', '$subprj_id', '', '$rqst_amnt', '$amt_range', 'Credit','0','0','0','1','$currency')");

                /*notification */
                $last_all_pay_id = mysqli_insert_id($con);

                $msg = "Payment Request for Collection Added Successfully";
                $msg_coll = "Collection: $creqnum Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_coll','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if ($insertAprvl) {
                    /*notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid,$subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $notificationmsg = "Payment Request for Collection having Request No. "  .$creqnum . " Amount : RS " . $rqst_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_cln_req_id, "Collection", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for Collection Added Successfully";
                }
            }
        }else if ($payreqfor == "GST") { // If Request For is 'GST'
            $gstqr = mysqli_query($con, "SELECT greqnum FROM `fin_payment_request_gst` ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($gstqr) > 0) {
                $fthgst = mysqli_fetch_object($gstqr);
                $grqnum = explode('G/PR', $fthgst->greqnum);
                $gnmbr = $grqnum[1] + 1;
            } else {
                $gnmbr = 1;
            }
            $greqnum = 'G/PR' . $gnmbr;
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
            $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
            $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
            $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
            $todt = mysqli_real_escape_string($con, $_POST['todt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];

            // File upload configuration
            $errors = array();
            $uploaded_files = array();

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.";
                    continue; // Skip this file
                }

                // Validate file size (2MB)
                if ($file_sizes[$key] > 2097152) {
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                    continue; // Skip this file
                }

                // Set upload path
                //$upload_path = $upload_dir . basename($file_name);
                $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Upload the file
                if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                    $uploaded_files[] = $new_file_name;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Store filenames in the database if no errors
            if (empty($errors)) {
                $attachment_paths = implode(",", $uploaded_files);
                echo "Files uploaded successfully!";
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
            $gstinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_gst` (`payreq_id`, `greqnum`, `orgnstn`, `statenm`, `gstin`, `amnt`, `fromdt`, `todt`,`attachments`, `reqmsg`, `status`) VALUES ('$last_payreq_id', '$greqnum', '$orgnstn', '$statenm', '$gstin', '$amnt', '$fromdt', '$todt','$attachment_paths', '$reqmsg', '1')");
            $last_gst_req_id = mysqli_insert_id($con);
            if ($gstinqr) {
                // Insert Into All Payment Request for Approval
                $url = 'finance/payapproval_gst.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; // get organisation id
                $amt_range = 0;
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`,`project_id`, `sub_prj`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$greqnum', '$payreqdt', '$payreqfor', '$last_gst_req_id', '$prjid', '$subprj_id', '$amnt', '$amt_range', 'Credit', '0', '0', '0', '1','$currency')");

                /*notification */
                $last_all_pay_id = mysqli_insert_id($con);
                
                $msg = "Payment Request for GST Added Successfully";
                $msg_gst = "GST: $greqnum Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_gst','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if ($insertAprvl) {
                    /*notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid,$subprj_id, $deptid, $amnt, $reqbyid);
                    $notificationmsg = "Payment Request for GST having Request No. "  .$greqnum . " Amount : RS " . $amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_gst_req_id, "GST", '', '', $employeeid, "finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for GST Added Successfully";
                }
            }
        } else if ($payreqfor == "Withdraw") { // If Request For is 'Withdraw'
            $wthdrwqr = mysqli_query($con, "SELECT wreqnum FROM `fin_payment_request_withdraw` ORDER BY `id` DESC LIMIT 1");

            if (mysqli_num_rows($wthdrwqr) > 0) {
                $fthwd = mysqli_fetch_object($wthdrwqr);
                $wrqnum = explode('W/PR', $fthwd->wreqnum);
                $wnmbr = $wrqnum[1] + 1;
            } else {
                $wnmbr = 1;
            }

            $wreqnum = 'W/PR' . $wnmbr;
            $drwrnm = mysqli_real_escape_string($con, $_POST['drwrnm']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $req_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];

            // File upload configuration
            $errors = array();
            $uploaded_files = array();

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.";
                    continue; // Skip this file
                }

                // Validate file size (2MB)
                if ($file_sizes[$key] > 2097152) {
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                    continue; // Skip this file
                }

                // Set upload path
                //$upload_path = $upload_dir . basename($file_name);
                $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Upload the file
                if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                    $uploaded_files[] = $new_file_name;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Store filenames in the database if no errors
            if (empty($errors)) {
                $attachment_paths = implode(",", $uploaded_files);
                echo "Files uploaded successfully!";
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
            $wdinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_withdraw` (`payreq_id`, `wreqnum`, `drwrnm`, `req_amnt`,`attachments`, `reqmsg`, `status`) VALUES ('$last_payreq_id', '$wreqnum', '$drwrnm', '$req_amnt','$attachment_paths', '$reqmsg', '1')");
            $last_ow_req_id = mysqli_insert_id($con);

            if ($wdinqr) {
                $url = 'finance/payapproval_withdraw.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; // get organisation id
                $amt_range = 0;
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`,`project_id`, `sub_prj`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$wreqnum', '$payreqdt', '$payreqfor', '$last_ow_req_id','$drwrnm', '$prjid', '$subprj_id', '$req_amnt', '$amt_range', 'Credit','0', '0', '0', '1','$currency')");
                
                $last_all_pay_id = mysqli_insert_id($con);
                
                $msg = "Payment Request for Withdraw Added Successfully";
                $msg_withd = "Withdraw: $wreqnum Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_withd','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                /*notification */
                if ($insertAprvl) {
                $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid,$subprj_id, $deptid, $req_amnt, $reqbyid);
                $notificationmsg = "Payment Request for Withdraw having Request No. "  .$wreqnum . " Amount : RS " . $req_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                sendWfnotification($con, $notificationmsg, $last_ow_req_id, "Withdraw", '', '', $employeeid, "finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php", '');
                /*notification */
                $msg = "Payment Request for Withdraw Added Successfully";
                }
            }
        } else if ($payreqfor == "Rent") { // If Request For is 'Rent'
            $rent_tbl_id = $_POST['rent_tbl_id'];
            $updt_dt = $_POST['updt_dt'];
            $dt_up = mysqli_query($con, "UPDATE `rent_entry_details` SET `pymnt_dt`='$updt_dt' WHERE `id`='$rent_tbl_id' ");
            $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
            $year = mysqli_real_escape_string($con, $_POST['year']);
            $month = mysqli_real_escape_string($con, $_POST['month']);
            $type = mysqli_real_escape_string($con, $_POST['type']);
            $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
            $ttl_rate = mysqli_real_escape_string($con, $_POST['ttl_rate']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];

            // File upload configuration
            $errors = array();
            $uploaded_files = array();

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $upload_dir = "uploads/rentpayment/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.";
                    continue; // Skip this file
                }

                // Validate file size (5MB)
                if ($file_sizes[$key] > 5242880) {
                    $errors[] = "File size must be less than or equal to 5 MB for file $file_name.";
                    continue; // Skip this file
                }

                // Set upload path
                //$upload_path = $upload_dir . basename($file_name);
                $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Upload the file
                if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                    $uploaded_files[] = $new_file_name;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Store filenames in the database if no errors
            if (empty($errors)) {
                $attachment_paths = implode(",", $uploaded_files);
                echo "Files uploaded successfully!";
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
            $rnt_ins = mysqli_query($con, "INSERT INTO `fin_payment_request_rent`(`payreq_id`, `org_id`, `year`, `month`, `type`, `purpose`, `ttl_rate`,`attachments`,`reqmsg`, `status`) VALUES ('$last_payreq_id', '$org_id', '$year', '$month', '$type', '$purpose', '$ttl_rate','$attachment_paths', '$reqmsg', '1')");
           
            $last_rnt_req_id = mysqli_insert_id($con);
            if ($rnt_ins) {
                if (isset($_POST['rnt_chk_bx'])) {
                    $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
                    if (mysqli_num_rows($rnt_c) > 0) {
                        $rnt = mysqli_fetch_object($rnt_c);
                        $rnt_nm = explode('R/PR', $rnt->rnt_rqst_num);
                        $at_nm = $rnt_nm[1] + 1;
                    } else {
                        $at_nm = 1;
                    }

                    $chkbx = count($_POST['rnt_chk_bx']);
                    for ($i = 0; $i < $chkbx; $i++) {
                        $rnt_rqst_num = 'R/PR' . $at_nm;
                        $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code'][$i]);
                        $rnt_pymnt_dt = date('Y-m-d', strtotime(mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt'][$i])));
                        $client = mysqli_real_escape_string($con, $_POST['client'][$i]);
                        $p_id  = mysqli_real_escape_string($con, $_POST['p_id'][$i]);
                        $sp_id = mysqli_real_escape_string($con, $_POST['sp_id'][$i]);
                        $rate = mysqli_real_escape_string($con, $_POST['rate'][$i]);
                        $dtls_entry = mysqli_query($con, "INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$last_payreq_id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");

                        $all_rqst[] = $rnt_rqst_num;
                        $at_nm++;
                    }
                }
                $rqst_all = implode('#', $all_rqst);
                $chkcnt = count(explode('#', $rqst_all));
                if ($chkcnt > 1) {
                    $mltpr_cnt = 1;
                } else {
                    $mltpr_cnt = 0;
                }
                $url = 'finance/payapproval_rent.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; 
                $apprid = '';
                $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$org_id','$reqbyid', '$mltpr_cnt','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1','$currency')");

                $last_all_pay_id = mysqli_insert_id($con);
                $msg = "Payment Request for Rent Added Successfully";
                $msg_rent = "Rent: $rnt_rqst_num Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_rent','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";
                
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                /*notification */
                if ($insertAprvl) {
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, $rate, $reqbyid);
                    $allqry = mysqli_query($con,"SELECT pr_num,payreq_amt FROM fin_all_pay_request WHERE pay_request_id=$last_payreq_id");
                    $allqryfetch = mysqli_fetch_object($allqry);
                    //$last_id = $last_vndr_req_id;
                    // $notificationmsg = "Payment Request for Supplier having Request Amount : RS " . $rate . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                    // sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $employeeid, $url, '');

                    $notificationmsg = "Payment Request for Rent having Request No. "  .$allqryfetch->pr_num . " Amount : RS " . $allqryfetch->payreq_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_rnt_req_id, "Rent", '', '', $employeeid, "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for Rent Added Successfully";
                }
            }
        } else if ($payreqfor == "charity") {
            $org = count($_POST['org_id']);
            for ($i = 0; $i < $org; $i++) {
                $org_id = $_POST['org_id'][$i];
                $time = $_POST['year'];
                $type = $_POST['p_id'][$i];
                $rate = mysqli_real_escape_string($con, $_POST['rate']);
                $charity_id = $_POST['charity_id'][$i];
                $ttl_rate = $_POST['ttl_rate'];
                $charity_ins = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES 
           ('$last_payreq_id',$org_id,'$time','$rate','$charity_id')");
            }
            $irr = count($_POST['org_id_irr']);
            for ($i = 0; $i < $irr; $i++) {
                $time = $_POST['year'];
                $org_id_irr = $_POST['org_id_irr'][$i];
                $amount_irr = $_POST['amount_irr'][$i];
                $charity_ins_all = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES 
           ('$last_payreq_id', '$org_id_irr', '$time','$amount_irr','0')");
                $last_rnt_req_id = mysqli_insert_id($con);
            }

            $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_charity` ORDER BY `id` DESC LIMIT 1");

            $last_num = mysqli_fetch_object($rnt_c);
            $last_no = $last_num->id;

            $total_no = $last_no + 1;

            $rqst_all = 'CH/PR' . $total_no;

            $message = mysqli_real_escape_string($con, $_POST['message']);
            //insert query
            $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`stage_no`,`status`) VALUES 
         ('$last_payreq_id','$org_id','$reqbyid', '0','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1')");
            /*notification */
            $last_all_pay_id = mysqli_insert_id($con);
            $employeeid = getDtls($con, 'payreq_by_id', 'fin_all_pay_request', 'id', $last_all_pay_id); // get employee id
            $deptid = getdeptid($con, $employeeid);
            $stage_no = 0;
            $status = 0;
            $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, $rate);
            $notificationmsg = "Payment Request for Charity having Request Amount : RS " . $rate . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
            sendWfnotification($con, $notificationmsg, $last_all_pay_id, "Charity", '', '', $employeeid, "finance/payapproval_charity.php", '');
            /*notification */
            $msg = "Payment Request for Charity Added Successfully";
        } else if ($payreqfor == "Others") {
            $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($othrqr) > 0) {
                $fthothr = mysqli_fetch_object($othrqr);
                $orqnum = explode('O/PR', $fthothr->oreqnum);
                $onmbr = $orqnum[1] + 1;
            } else {
                $onmbr = 1;
            }
            $oreqnum = 'O/PR' . $onmbr;
            $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['reqst_amt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);

            //////--------------------------------------- Sreedhar Panigrahi modified one---------- ////////
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $pfr_comp_time = $_POST['pfr_comp_time'];


            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);
            $othrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_others` (`payreq_id`, `oreqnum`, `othrhead`,`prjid`,`subprj_id`,`prtclr`, `reqst_amt`,`res_person`,`pfr_comp_time`, `reqmsg`, `status`) VALUES ('$last_payreq_id', '$oreqnum', '$othrhead','$prjid','$subprj_id','$prtclr', '$reqst_amt','$res_person','$pfr_comp_time','$reqmsg', '1')");

            $last_othr_req_id = mysqli_insert_id($con);
            $lid = $last_othr_req_id;


            // ------------------ file uplod by Sreedhar modified code ----------------------///////////////////////////

            $errors = array();
            $file_names = $_FILES['image']['name'];
            $file_sizes = $_FILES['image']['size'];
            $file_tmps = $_FILES['image']['tmp_name'];

            // Define allowed extensions
            // $allowed_extensions = array("jpeg", "jpg", "jfif", "pjpeg", "pjp", "png");
            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");


            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(end(explode('.', $file_name)));
                if (in_array($file_ext, $allowed_extensions) === false) {
                    $errors[] = "Extension not allowed for file $file_name. Please choose a JPEG or PNG file.";
                }

                if ($file_sizes[$key] > 8989898889) { // 2 MB
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $upload_dir = "uploads/otherpayment/";
                    $upload_path = $upload_dir . $file_name;

                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $upload_path;
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }
            if (empty($errors)) {
                // Construct a comma-separated list of file paths to store in the database
                $attachment_paths = implode(",", $uploaded_files);

                // Assuming $con is your database connection
                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths' WHERE id='$lid'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            } else {
                // Handle errors
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
            // image coding end
            if ($othrinqr) {
                // Insert Into All Payment Request for Approval
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$oreqnum', '$payreqdt', '$payreqfor', '$last_othr_req_id', '$prtclr', 'NA', 'NA', 'NA', '$reqst_amt', '$apprid', 'Credit', '0', '0', '0', '1')");
                /*notification */
                $last_all_pay_id = mysqli_insert_id($con);
                $employeeid = getDtls($con, 'payreq_by_id', 'fin_all_pay_request', 'id', $last_all_pay_id); // get employee id
                $deptid = getdeptid($con, $employeeid);
                $stage_no = 0;
                $status = 0;
                $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, $reqst_amt);
                $notificationmsg = "Payment Request for Others having Request Amount : RS " . $reqst_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                sendWfnotification($con, $notificationmsg, $last_all_pay_id, "Others", '', '', $employeeid, "finance/payapproval_others.php", '');
                /*notification */

                $msg = "Payment Request for Others Added Successfully";
            }
        }
    }
    echo "<script>";
    echo "document.location='mngmypayreq.php?msg=" . $msg . "'";
    echo "</script>";
}
?>
<?php
if (isset($_POST['uppaysbmt'])) // Update query
{
    $id = $_GET['id'];
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);

    $up = mysqli_query($con, "UPDATE `fin_payment_request` SET `payreqfor`='$payreqfor' WHERE `id`='$id'");

    if ($up) {
        //////////////////////////// Start of Update of Supplier Details ////////////////////////////
        if ($payreqfor == "Supplier") {
            $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
            $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
            $po_num = mysqli_real_escape_string($con, $_POST['po_num']);
            $podt = mysqli_real_escape_string($con, $_POST['podt']);
            $poamt = mysqli_real_escape_string($con, $_POST['poamt']);
            $trnsprtamt = mysqli_real_escape_string($con, $_POST['trnsprtamt']);
            $inspcamt = mysqli_real_escape_string($con, $_POST['inspcamt']);
            $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
            $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
            $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
            $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);
            $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
            $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $splrupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `splrnm`='$splrnm', `prjctnm`='$prjctnm', `po_num`='$po_num', `podt`='$podt', `poamt`='$poamt', `trnsprtamt`='$trnsprtamt', `inspcamt`='$inspcamt', `total_pramt`='$total_pramt', `ttl_reqamt`='$ttl_reqamt', `ttl_paid_amt`='$ttl_paid_amt', `ttl_balance`='$ttl_balance', `ttl_trns_amt`='$ttl_trns_amt', `final_req_amt`='$final_req_amt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");

            if ($splrupqr) {

                // PR Details Update
                $cnt_pr = count($_POST['prnum']);

                for ($i = 0; $i < $cnt_pr; $i++) {
                    $sreqnum = mysqli_real_escape_string($con, $_POST['sreqnum'][$i]);
                    // $prnum = mysqli_real_escape_string($con, $_POST['prnum'][$i]);
                    // $subprj = mysqli_real_escape_string($con, $_POST['subprj'][$i]);
                    // $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm'][$i]);
                    // $pramt = mysqli_real_escape_string($con, $_POST['pramt'][$i]);
                    $reqamt = mysqli_real_escape_string($con, $_POST['reqamt'][$i]);
                    $paid_amt = mysqli_real_escape_string($con, $_POST['paid_amt'][$i]);
                    $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal'][$i]);

                    $prupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `reqamt`='$reqamt', `paid_amt`='$paid_amt', `remain_bal`='$remain_bal' WHERE `sreqnum`='$sreqnum' AND `payreq_id`='$id'");

                    if ($prupqr) {
                        // Transportation Details Update
                        $cnt_tr = count($_POST['trns_rsn']);

                        for ($x = 0; $x < $cnt_tr; $x++) {
                            $st_req = mysqli_real_escape_string($con, $_POST['st_req'][$x]);
                            $trns_rsn = mysqli_real_escape_string($con, $_POST['trns_rsn'][$x]);
                            $trans_req = mysqli_real_escape_string($con, $_POST['trans_req'][$x]);

                            $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `trns_rsn`='$trns_rsn', `trans_req`='$trans_req' WHERE `streqnum`='$st_req' AND `payreqid`='$id'");
                        }
                        // End of Transportation Details Update

                        // Total Approval Stage
                        $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `maxamt`>=$final_req_amt LIMIT 1");
                        $totalstg = mysqli_fetch_object($cnt_stg_qr);
                        $amtrng_id = $totalstg->id;
                        $total_aprv_stg = $totalstg->total_stage;

                        // Update In Payment Approval Table
                        $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$final_req_amt', `amt_range_id`='$amtrng_id', `total_aprv_stage`='$total_aprv_stg' WHERE `pay_request_id`='$id'");

                        /*notification */
                        $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '" . $final_req_amt . "' AND `maxamt` > '" . $final_req_amt . "'");
                        $se = mysqli_num_rows($maxamount);
                        if ($se > 0) {
                            $totalstg = mysqli_fetch_object($maxamount);
                            $amid = $totalstg->id;
                            $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
                            $emplid = array();
                            foreach ($splrsql as $key => $value) {
                                $emplid[] = $value['empnm'];
                            }
                            $employeeid = implode(",", $emplid);
                            $last_id = $last_splr_req_id;
                            $notificationmsg = "Payment Request for Supplier having Request Amount : RS " . $final_req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                            sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/payapproval_supplier.php", '');
                        }
                        /*notification */

                        $msg = "Payment Request for Supplier Updated Successfully";
                    }
                }
            }
        }
        //////////////////////////// End of Update of Supplier Details ////////////////////////////

        //////////////////////////// Start of Update of Vendor Details ////////////////////////////
        else if ($payreqfor == "Vendor") {
            $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
            $crlimit = mysqli_real_escape_string($con, $_POST['crlimit']);
            $dtcrbal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
            $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
            $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
            $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);
            $workval = mysqli_real_escape_string($con, $_POST['workval']);
            $invcval = mysqli_real_escape_string($con, $_POST['invcval']);
            $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
            $amtpend = mysqli_real_escape_string($con, $_POST['amtpend']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);

            $vndrupqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `vendornm`='$vendornm', `crlimit`='$crlimit', `dtcrbal`='$dtcrbal', `prjnm`='$prjnm', `jobodrnum`='$jobodrnum', `jobodrval`='$jobodrval', `workval`='$workval', `invcval`='$invcval', `paidamt`='$paidamt', `amtpend`='$amtpend', `reqmsg`='$reqmsg' WHERE `payreq_id`= '$id'");

            if ($vndrupqr) {
                $getvid = mysqli_query($con, "SELECT `id` as vid FROM `fin_payment_request_vendor` WHERE `payreq_id`='$id'");
                $fthvid = mysqli_fetch_object($getvid);
                $vid = $fthvid->vid;

                $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
                $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
                $work_desc = mysqli_real_escape_string($con, $_POST['work_desc']);
                $subprj_val = mysqli_real_escape_string($con, $_POST['subprj_val']);
                $amt_paid = mysqli_real_escape_string($con, $_POST['amt_paid']);
                $remain_bal = mysqli_real_escape_string($con, $_POST['remain_bal']);
                $req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
                // $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
                // $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
                // $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);

                $spupqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `subprjid`='$subprjid', `bmsid`='$bmsid', `work_desc`='$work_desc', `subprj_val`='$subprj_val', `amt_paid`='$amt_paid', `remain_bal`='$remain_bal', `req_amt`='$req_amt' WHERE `id`='$vid'");

                if ($spupqr) {

                    // Total Approval Stage
                    $cntstgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `maxamt`>=$req_amt LIMIT 1");
                    $gettotalstg = mysqli_fetch_object($cntstgqr);
                    $amt_range_id = $gettotalstg->id;
                    $total_aprv_stage = $gettotalstg->total_stage;

                    // Update In Payment Approval Table
                    $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$req_amt', `amt_range_id`='$amt_range_id', `total_aprv_stage`='$total_aprv_stage' WHERE `pay_request_id`='$id'");

                    /*notification */
                    $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '" . $req_amt . "' AND `maxamt` > '" . $req_amt . "'");
                    $se = mysqli_num_rows($maxamount);
                    if ($se > 0) {
                        $totalstg = mysqli_fetch_object($maxamount);
                        $amid = $totalstg->id;
                        $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
                        $emplid = array();
                        foreach ($splrsql as $key => $value) {
                            $emplid[] = $value['empnm'];
                        }
                        $employeeid = implode(",", $emplid);
                        $last_id = $last_splr_req_id;
                        $notificationmsg = "Payment Request for Vendor having Request Amount : RS " . $req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                        sendWfnotification($con, $notificationmsg, $last_id, "Vendor", '', '', $employeeid, "finance/payapproval_vendor.php", '');
                    }
                    /*notification */

                    $msg = "Payment Request for Vendor Updated Successfully";
                }
            }
        }
        //////////////////////////// End of Update of Vendor Details ////////////////////////////
        else if ($payreqfor == "Transporter") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']);
            $cr_lmt = mysqli_real_escape_string($con, $_POST['cr_lmt']);
            $dt_cr_bal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
            $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
            $plc_from = mysqli_real_escape_string($con, $_POST['plc_from']);
            $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
            $distance = mysqli_real_escape_string($con, $_POST['distance']);
            $material = mysqli_real_escape_string($con, $_POST['material']);
            $mat_weight = mysqli_real_escape_string($con, $_POST['mat_weight']);
            $srvc_typ = mysqli_real_escape_string($con, $_POST['srvc_typ']);
            $lorry_model = mysqli_real_escape_string($con, $_POST['lorry_model']);
            $dala_type = mysqli_real_escape_string($con, $_POST['dala_type']);
            $carry_cap = mysqli_real_escape_string($con, $_POST['carry_cap']);
            $amount = mysqli_real_escape_string($con, $_POST['amount']);
            $rate_per_km = mysqli_real_escape_string($con, $_POST['rate_per_km']);
            $rate_per_kg = mysqli_real_escape_string($con, $_POST['rate_per_kg']);
            $adv_cent = mysqli_real_escape_string($con, $_POST['adv_cent']);
            $adv_amnt = mysqli_real_escape_string($con, $_POST['adv_amnt']);
            $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
            $rqst_amnt = mysqli_real_escape_string($con, $_POST['rqst_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            // File upload configuration
            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/";

            // Ensure upload directory exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $uploaded_files = [];

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name.";
                }

                if ($file_sizes[$key] > 2097152) { // 2 MB
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $new_file_name; // Store only filename, not full path
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_transporter SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            }

            // If update fails, maintain old attachments
            if (!$result) {
                $attachment_paths3 = implode(",", $oldattachemnt);
                $update_query = "UPDATE fin_payment_request_transporter SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                mysqli_query($con, $update_query);
            }
           
            $updateqry = mysqli_query($con,"UPDATE `fin_payment_request_transporter` SET `trnsprtnm`='$trnsprtnm',`cr_lmt`='$cr_lmt',`dt_cr_bal`='$dt_cr_bal',`prjid`='$prjid',`subprj_id`='$subprj_id',`bms_id`='$bms_id',`po_no`='$po_no',`plc_from`='$plc_from',`place_to`='$place_to',`distance`='$distance',`material`='$material',`mat_weight`='$mat_weight',`srvc_typ`='$srvc_typ',`lorry_model`='$lorry_model',`dala_type`='$dala_type',`carry_cap`='$carry_cap',`amount`='$amount',`rate_per_km`='$rate_per_km',`rate_per_kg`='$rate_per_kg',`adv_cent`='$adv_cent',`adv_amnt`='$adv_amnt',`final_amnt`='$final_amnt',`rqst_amnt`='$rqst_amnt',`reqmsg`='$reqmsg',`beneficiary_details`='$bank_str',`status`= '1' WHERE `payreq_id`='$id'");
            
            if($updateqry){
                $updateaprvlqr = mysqli_query($con,"UPDATE `fin_all_pay_request` SET `organisation_id`='$orgnstn',`party_name`= '$trnsprtnm',`order_num`='$po_no',`project_id`='$prjid', `sub_prj`='$subprj_id', `bms`='$bms_id', `payreq_amt`='$rqst_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con,"SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $treqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_trans = "Transporter: $treqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_trans', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                
                $expnmsg_sql=  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '".$id."'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/payapproval_transporter.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Transporter having Request No. "  .$treqnum . " Amount: RS $rqst_amnt Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');
                    /* Notification */

                    $msg = "Payment Request for Transporter Update Successfully";
                    echo "<script>";
                    echo "window.location.href = '../payment/mngmypayreq.php';";
                    echo "</script>";

                }
            }
        }
        //////////////////////////// End of Update of Transporter Details ////////////////////////////
        else if ($payreqfor == "GST") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
            $amnt = mysqli_real_escape_string($con, $_POST['amnt']);
            $fromdt = mysqli_real_escape_string($con, $_POST['fromdt']);
            $todt = mysqli_real_escape_string($con, $_POST['todt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];

            // File upload configuration
            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/";

            // Ensure upload directory exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $uploaded_files = [];

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name.";
                }

                if ($file_sizes[$key] > 2097152) { // 2 MB
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $new_file_name; // Store only filename, not full path
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_gst SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            }

            // If update fails, maintain old attachments
            if (!$result) {
                $attachment_paths3 = implode(",", $oldattachemnt);
                $update_query = "UPDATE fin_payment_request_gst SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                mysqli_query($con, $update_query);
            }
            
            $updateqry = mysqli_query($con,"UPDATE `fin_payment_request_gst` SET `orgnstn`='$orgnstn',`statenm`='$statenm',`gstin`='$gstin',`amnt`='$amnt',`fromdt`='$fromdt',`todt`='$todt',`reqmsg`='$reqmsg',`status`='1' WHERE `payreq_id`='$id'");
           
            if($updateqry){
                $updateaprvlqr = mysqli_query($con,"UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con,"SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $gstreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;
                $msg_gst = "GST: $gstreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_gst', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                
                $expnmsg_sql=  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '".$id."'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/payapproval_gst.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for GST having Request No. "  .$gstreqnum . " Amount: RS " . $amnt . " Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "GST", '', '', $employeeid, "finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php", '');
                    /* Notification */

                    $msg = "Payment Request for GST Update Successfully";
                    echo "<script>";
                    echo "window.location.href = '../payment/mngmypayreq.php';";
                    echo "</script>";

                }
            }
        }
        //////////////////////////// End of Update of GST Details ////////////////////////////

        //////////////////////////// Start of Update of Withdraw ////////////////////////////
        else if ($payreqfor == "Withdraw") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $drwrnm = mysqli_real_escape_string($con, $_POST['drwrnm']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $req_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];

            // File upload configuration
            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/";

            // Ensure upload directory exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $uploaded_files = [];

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name.";
                }

                if ($file_sizes[$key] > 2097152) { // 2 MB
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $new_file_name; // Store only filename, not full path
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_withdraw SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            }

            // If update fails, maintain old attachments
            if (!$result) {
                $attachment_paths3 = implode(",", $oldattachemnt);
                $update_query = "UPDATE fin_payment_request_withdraw SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                mysqli_query($con, $update_query);
            }
            
            $updateqry = mysqli_query($con,"UPDATE `fin_payment_request_withdraw` SET `drwrnm`='$drwrnm', `req_amnt`='$req_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");

            if($updateqry){
                $updateaprvlqr = mysqli_query($con,"UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn',`party_name`='$drwrnm',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$req_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con,"SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $witdreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_witd = "Withdraw: $witdreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_witd', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                
                $expnmsg_sql=  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '".$id."'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/payapproval_withdraw.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Withdraw having Request No. "  .$witdreqnum . " Amount : RS " . $req_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Withdraw", '', '', $employeeid, "finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php", '');
                    /* Notification */

                    $msg = "Payment Request for Withdraw Update Successfully";
                    echo "<script>";
                    echo "window.location.href = '../payment/mngmypayreq.php';";
                    echo "</script>";

                }
            }

        }
        //////////////////////////// End of Update of Withdraw ////////////////////////////

        //////////////////////////// Start of Update of Collection ////////////////////////////
        else if ($payreqfor == "Collection") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
            $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
            $crdtbal = mysqli_real_escape_string($con, $_POST['crdtbal']);
            $rqst_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            // File upload configuration
            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/collectionpayment/";

            // Ensure upload directory exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $uploaded_files = [];

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name.";
                }

                if ($file_sizes[$key] > 5242880) { // 5 MB
                    $errors[] = "File size must be less than or equal to 5 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $new_file_name; // Store only filename, not full path
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_collection SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            }

            // If update fails, maintain old attachments
            if (!$result) {
                $attachment_paths3 = implode(",", $oldattachemnt);
                $update_query = "UPDATE fin_payment_request_collection SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                mysqli_query($con, $update_query);
            }
            
            $clnupqr = mysqli_query($con,"UPDATE `fin_payment_request_collection` SET `dbtr_typ`='$dbtr_typ', `client_nm`='$client_nm', `crdtbal`='$crdtbal', `rqst_amnt`='$rqst_amnt', `reqmsg`='$reqmsg',`beneficiary_details`='$bank_str' WHERE `payreq_id`='$id'");

            if ($clnupqr) {
                $updateaprvlqr = mysqli_query($con,"UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn', `party_name`='$client_nm',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$rqst_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con,"SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $collecreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_collec = "Collection: $collecreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_collec', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                
                $expnmsg_sql=  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '".$id."'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/payapproval_collection.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Collection having Request No. "  .$collecreqnum . " Amount : RS " . $rqst_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Collection", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');
                    /* Notification */

                    $msg = "Payment Request for Collection Update Successfully";
                    echo "<script>";
                    echo "window.location.href = '../payment/mngmypayreq.php';";
                    echo "</script>";

                }
            }
        }
        //////////////////////////// End of Update of Collection ////////////////////////////

        //////////////////////////// Start of Update of Rent ////////////////////////////
        else if ($payreqfor == "Rent") {

            $ttl_rate = mysqli_real_escape_string($con, $_POST['ttl_rate']);

            $up_rn = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `ttl_rate` = '$ttl_rate' WHERE `payreq_id` ='$id' ");

            $ft_rn = mysqli_query($con, "SELECT `id` FROM `fin_payment_request_rent` WHERE `payreq_id` ='$id' ");
            $rnt_ft_up = mysqli_fetch_object($ft_rn);
            $last_rnt_req_id = $rnt_ft_up->id;
            if ($up_rn) {
                $del_qry = mysqli_query($con, "DELETE FROM `fin_payment_request_rent_details` WHERE `payreq_id`='$id' ");

                if (isset($_POST['rnt_chk_bx'])) {
                    $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` ORDER BY `id` DESC LIMIT 1");
                    if (mysqli_num_rows($rnt_c) > 0) {
                        $rnt = mysqli_fetch_object($rnt_c);
                        $rnt_nm = explode('R/PR', $rnt->rnt_rqst_num);
                        $at_nm = $rnt_nm[1] + 1;
                    } else {
                        $at_nm = 1;
                    }

                    $chkbx = count($_POST['rnt_chk_bx']);

                    for ($i = 0; $i < $chkbx; $i++) {
                        $rnt_rqst_num = 'R/PR' . $at_nm;
                        $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code'][$i]);
                        $rnt_pymnt_dt = mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt'][$i]);
                        $client = mysqli_real_escape_string($con, $_POST['client'][$i]);
                        $p_id = mysqli_real_escape_string($con, $_POST['p_id'][$i]);
                        $sp_id = mysqli_real_escape_string($con, $_POST['sp_id'][$i]);
                        $rate = mysqli_real_escape_string($con, $_POST['rate'][$i]);

                        $dtls_entry = mysqli_query($con, "INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");

                        $all_rqst[] = $rnt_rqst_num;
                        $at_nm++;
                    }
                }
                $rqst_all = implode('#', $all_rqst);

                // Total Approval Stage
                $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `maxamt` >= $ttl_rate LIMIT 1");
                $totalstg = mysqli_fetch_object($cnt_stg_qr);
                $amtrng_id = $totalstg->id;
                $total_aprv_stg = $totalstg->total_stage;

                // Insert Into All Payment Request for Approval
                $saprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `pr_num`='$rqst_all',`payreq_amt`='$ttl_rate',`amt_range_id`='$amtrng_id',`total_aprv_stage`='$total_aprv_stg' WHERE `pay_request_id`='$id' ");
                /*notification */
                $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '" . $rate . "' AND `maxamt` > '" . $rate . "'");
                $se = mysqli_num_rows($maxamount);
                if ($se > 0) {
                    $totalstg = mysqli_fetch_object($maxamount);
                    $amid = $totalstg->id;
                    $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
                    $emplid = array();
                    foreach ($splrsql as $key => $value) {
                        $emplid[] = $value['empnm'];
                    }
                    $employeeid = implode(",", $emplid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Rent having Request Amount : RS " . $rate . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $employeeid, "finance/payapproval_rent.php", '');
                }
                /*notification */
                $msg = "Payment Request for Rent Updated Successfully";
            }
        }
        //////////////////////////// End of Update of Rent ////////////////////////////////


        //////////////////////////// Start of Update of Others ////////////////////////////
        else if ($payreqfor == "Others") {
            $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['reqst_amt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $pfr_comp_time = $_POST['pfr_comp_time'];
            $othrupqr = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `othrhead`='$othrhead',`prjid`='$prjid',`subprj_id`='$subprj_id', `prtclr`='$prtclr', `reqst_amt`='$reqst_amt',`res_person`='$res_person', `pfr_comp_time`='$pfr_comp_time',`reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");
            // image uploading section 
            $oldattachemnt = $_POST['attchfile'];

            $errors = array();
            $file_names = $_FILES['image']['name'];
            $file_sizes = $_FILES['image']['size'];
            $file_tmps = $_FILES['image']['tmp_name'];

            // Define allowed extensions
            // $allowed_extensions = array("jpeg", "jpg", "jfif", "pjpeg", "pjp", "png");
            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");


            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(end(explode('.', $file_name)));
                if (in_array($file_ext, $allowed_extensions) === false) {
                    $errors[] = "Extension not allowed for file $file_name. Please choose a JPEG or PNG file.";
                }

                if ($file_sizes[$key] > 8989898889) { // 2 MB
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                }

                if (empty($errors)) {
                    $upload_dir = "uploads/otherpayment/";
                    $upload_path = $upload_dir . $file_name;
                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $upload_path;
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }
            if (empty($errors)) {
                $combined_files = [];

                if (!empty($oldattachemnt)) {
                    $combined_files = array_merge($combined_files, $oldattachemnt);
                    print_r($combined_files);
                }
                if (!empty($uploaded_files)) {
                    $combined_files = array_merge($combined_files, $uploaded_files);
                }
                $attachment_paths3 = implode(",", $combined_files);
                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);
                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            }

            if (!$result) {
                $attachment_paths3 = implode(",", $oldattachemnt);
                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);
            }
            // image uploading section end
            if ($othrupqr) {
                // Total Approval Stage
                $sg_cnt = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `maxamt`>=$reqst_amt LIMIT 1");
                $ttlsg = mysqli_fetch_object($sg_cnt);
                $amnt_rg = $ttlsg->id;
                $ttlaprvsg = $ttlsg->total_stage;

                // Update In Payment Approval Table
                $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id`='$orgnstn',`payreq_amt`='$reqst_amt', `amt_range_id`='$amnt_rg', `total_aprv_stage`='$ttlaprvsg' WHERE `pay_request_id`='$id'");
                /*notification */
                $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `minamt` < '" . $reqst_amt . "' AND `maxamt` > '" . $reqst_amt . "'");
                $se = mysqli_num_rows($maxamount);
                if ($se > 0) {
                    $totalstg = mysqli_fetch_object($maxamount);
                    $amid = $totalstg->id;
                    $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_others` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='1' ORDER BY x.`id` ASC");
                    $emplid = array();
                    foreach ($splrsql as $key => $value) {
                        $emplid[] = $value['empnm'];
                    }
                    $employeeid = implode(",", $emplid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Others having Request Amount : RS " . $reqst_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Others", '', '', $employeeid, "finance/payapproval_others.php", '');
                }
                /*notification */
                $msg = "Payment Request for Others Updated Successfully";
            }
        }
        //////////////////////////// End of Update of Others ////////////////////////////
    }
}
?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id`
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_request` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
}
?>



<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h3 class="m-1">
                    <?php if (isset($_GET['id'])) {
                        echo "Update Payment Request";
                    } else {
                        echo "Add Payment Request";
                    } ?>
                </h3>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a onClick="<?php if (isset($msg)) {
                                    echo 'javascript:history.go(-2)';
                                } else {
                                    echo 'javascript:history.go(-1)';
                                } ?>"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <?php if (isset($msg)) {
                                echo "<i style=color:#33D15B;>" . $msg . "</i>";
                            } ?>
                            <?php if (!isset($_GET['id'])) { ?>
                                <span style="font-size: 11px; font-weight: bolder; color: #8e7038;">*Payment Request Number Will Be
                                    Generated Automatically</span>
                            <?php } ?>
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="disabledSelect">Request Date</label>

                                            <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->payreqdt;
                                                                                                                            } else {
                                                                                                                                echo date('Y-m-d');
                                                                                                                            } ?>" disabled>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="reqby">Request By</label>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $empid = $row->reqbyid;
                                                $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
                                                $fthempnm = mysqli_fetch_object($empqr);
                                            }
                                            ?>
                                            <input type="text" class="form-control" name="reqby" id="reqby" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $fthempnm->fullname;
                                                                                                                    } else {
                                                                                                                        echo $_SESSION['ERP_SESS_FULLNAME'];
                                                                                                                    } ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset>
                                        <div class="form-group">
                                            <label for="empcodqe">Employee Code</label>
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
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="payreqfor">Payment Type</label>
                                    <select class="form-control" name="emergency" id="emergency">
                                    <?php if (isset($_GET['id'])) {
                                        $emerg = $row->emergency_pay;
                                    } else {
                                        $emerg = '';
                                    }?>
                                    <option value="">---Select---</option>
                                    <option value="0" <?php echo ($emerg == '0') ? 'selected' : ''; ?>>Normal Payment</option>
                                    <option value="1" <?php echo ($emerg == '1') ? 'selected' : ''; ?>>Urgent Payment</option>
                                    </select>
                                </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" id="payment_request_for" <?php if(!isset($_GET['id'])) { ?> style="display:none" <?php } ?>>
                                <div class="form-group">
                                    <label for="payreqfor">Payment Request For</label>
                                    <select class="form-control normal" name="payreqfor" id="payreqfor">
                                    <?php
                                    if (isset($_GET['id'])) {
                                        echo "<option value='$row->payreqfor'>" . $row->payreqfor . "</option>";
                                    } ?>
                                        <option value="">--- Select Payment Request For ---</option>
                                        
                                    </select>
                                </div>
                                <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                </div>
                                </div>
                                <input type="hidden" id="reqbyid" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>" />
                                <input type="hidden" id="hidrid" value="<?php if (isset($_GET['id'])) {
                                                                            echo $_GET['id'];
                                                                        } ?>" readonly />
                                <div id="showForm"></div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                            echo "uppaysbmt";
                                                                        } else {
                                                                            echo "paysbmt";
                                                                        } ?>" id="paysbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                        echo "UPDATE";
                                                                                                    } else {
                                                                                                        echo "ADD";
                                                                                                    } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;display:none">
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
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<!-- Form fetching according to the dropdown selection -->
<script>
    function showPayReqForms() {
        var trnsctyp = $("#payreqfor").val();
        if ((trnsctyp == "tVendor")) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/Vendor_payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block'); // Sreedhar 22-12-2023
                }
            });
        } else if ((trnsctyp == "Vendor")) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/Vendor_payreq.php",
                data: {
                    type: trnsctyp
                },
                type: 'GET',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });
        } else if (trnsctyp == 'Supplier') {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });

        }
        else if (trnsctyp == 'Transporter') {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/transport_payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });

        }
        else if (trnsctyp == 'GST') { 

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/gstPayment/gstpayreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });

        }
        else if (trnsctyp == 'Withdraw') { 
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/withdrawPayment/withdrawpayreq.php",
                    <?php if (isset($_GET['id'])) { ?>
                        data: {
                            prid: <?php echo $_GET['id']; ?>,
                            type: trnsctyp
                        },
                        type: 'GET',
                    <?php } else { ?>
                        data: {
                            type: trnsctyp
                        },
                    <?php } ?>
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#showForm").html(resp);
                        $("#paysbmt").css('display', 'block');
                    }
                });
        }else if (trnsctyp == 'Collection') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });
        } else if (trnsctyp == 'Rent') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/rent_payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });
        }
        else if ((trnsctyp == 'Others')  || (trnsctyp == 'charity')) {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/payreq.php",
                <?php if (isset($_GET['id'])) { ?>
                    data: {
                        prid: <?php echo $_GET['id']; ?>,
                        type: trnsctyp
                    },
                    type: 'GET',
                <?php } else { ?>
                    data: {
                        type: trnsctyp
                    },
                <?php } ?>
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block'); // Sreedhar 22-12-2023
                }
            });

        } else if (trnsctyp == "optrpy" || trnsctyp == "Operator") {
            var trnsctyp = "Operator";
            var rid;
            if ($("#hidrid").val() != "") {
                rid = $("#hidrid").val();
            } else {
                rid = "N";
            }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/optr_payreq.php",
                type: 'GET',
                data: {
                    prid: trnsctyp,
                    id: rid
                },
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                }
            });
        } else {
            $("#showForm").html('');
            $("#paysbmt").css('display', 'none');
        }
    }
    $("#emergency").change(function () {
        $("#paysbmt").css('display', 'none');
        var selectedValue = $(this).val();
        if(selectedValue != ''){
        $("#payment_request_for").css("display", "block"); 
        $("#showForm").html('');
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/get_req_for.php",
            type: 'GET',
            data: { type: selectedValue }, // Fix data format
            success: function (response) {
                var res = $.trim(response);
                $("#payreqfor").html(res);
            },
            error: function () {
                alert("Failed to fetch data");
            }
        });
        }else{
        $("#payment_request_for").css("display", "none"); 
        $("#showForm").html('');
        $("#paysbmt").css('display', 'none');
        }
    });
</script>
<?php if (isset($_GET['id'])) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            showPayReqForms();
        });
    </script>
<?php } ?>
<!-- End of form fetching according to the dropdown selection -->