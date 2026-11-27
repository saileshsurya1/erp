<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";
$con_datefomat = getdateformat($con);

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
        if ($payreqfor == "Supplier") {
            // If Request For is 'Supplier'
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
            $inprocessAmntS = mysqli_real_escape_string($con, $_POST['inprocessAmntS']);
            $total_pramt = mysqli_real_escape_string($con, $_POST['total_pramt']);
            $ttl_reqamt = mysqli_real_escape_string($con, $_POST['ttl_reqamt']);
            $ttl_paid_amt = mysqli_real_escape_string($con, $_POST['ttl_paid_amt']);
            $ttl_balance = mysqli_real_escape_string($con, $_POST['ttl_balance']);

            $po_paid_amnt = str_replace(',', '', $_POST['po_paid']);
            $po_paidamnt = number_format((float)$po_paid_amnt, 4, '.', ''); // 4 decimals
            $po_paid = mysqli_real_escape_string($con, $po_paidamnt);

            $po_inprocess_amnt = str_replace(',', '', $_POST['po_inprocess']);
            $po_inprocessamnt = number_format((float)$po_inprocess_amnt, 4, '.', '');
            $po_inprocess = mysqli_real_escape_string($con, $po_inprocessamnt);

            $balance_amnt = str_replace(',', '', $_POST['balance']); // remove commas
            $balanceamnt = number_format((float)$balance_amnt, 4, '.', ''); // format to 4 decimals
            $balance = mysqli_real_escape_string($con, $balanceamnt);

            $po_req_amnt = mysqli_real_escape_string($con, $_POST['po_req_amnt']);

            $ttl_trns_amt = mysqli_real_escape_string($con, $_POST['ttl_trns_amt']);
            $final_req_amt = mysqli_real_escape_string($con, $_POST['final_req_amt']);
            $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);

            $project_id = mysqli_real_escape_string($con, $_POST['prjctnm']);
            $subproject_id = mysqli_real_escape_string($con, $_POST['subproject']);

            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue_SW = str_replace(',', '', $_POST['subprj_Incvalue']);
            $balance_amount = str_replace(',', '', $_POST['balnceAmntSuplr']);

            $currency     = mysqli_real_escape_string($con, $_POST['currency']);     // Santosh 14-07-2026
            $exchangerate = mysqli_real_escape_string($con, !empty($_POST['exchangerate']) ? $_POST['exchangerate'] : '1'); // Santosh 14-07-2026
            $po_balance     = mysqli_real_escape_string($con, $_POST['po_balance']);

            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            if ($final_req_amt <= $subprj_Incvalue_SW && $final_req_amt <= $balance && $final_req_amt <= $balance_amount) {
                //if (in_array($project_id, ['263', '223', '130', '6']) || ($final_req_amt <= $subprj_Incvalue_SW && $final_req_amt <= $balance && $final_req_amt <= $balance_amount)){

                // Santosh 04-09-2026
                mysqli_begin_transaction($con);

                try {

                    if (empty($currency)) {
                        throw new Exception("Currency cannot be empty.");
                    }

                    $splrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier` (`payreq_id`, `splrnm`, `dcbal`, `crlim`, `prjctnm`,`sprjctnm`,`prj_id`,`sprj_id`,`prj_value_amnt`,`prj_credit_lmt_amnt`,`prj_drCr_blnc_amnt`,`prj_inprcs_amnt`,`prj_blnc_amnt`, `po_num`, `podt`, `poamt`,`currency_cd`,`ex_rate`,`po_balance`,`lcamt`,`chequeamt`,`creditamt`, `trnsprtamt`, `inspcamt`, `total_pramt`, `ttl_reqamt`, `ttl_paid_amt`, `ttl_balance`, `ttl_trns_amt`,`po_paid`,`po_inprocess`,`balance`,`po_req_amnt`,`inprocessAmntS`,`balnceAmntSuplr`, `final_req_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$splrnm', '$dcbal', '$crlim', '$prjctnm','$sprjctnm', '$project_id','$subproject_id','$subprj_value','$SprjCrL','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue_SW','$po_num', '$podt', '$poamt','$currency','$exchangerate','$po_balance','$lcamt','$chequeamt','$creditamt', '$trnsprtamt', '$inspcamt', '$total_pramt', '$ttl_reqamt', '$ttl_paid_amt', '$ttl_balance', '$ttl_trns_amt','$po_paid','$po_inprocess','$balance','$po_req_amnt','$inprocessAmntS','$balance_amount', '$final_req_amt', '$reqmsg', '1','$bank_str')");

                    $last_splr_req_id = mysqli_insert_id($con);

                    if (!$splrinqr) {
                        throw new Exception("Supplier INSERT failed: ");
                    }

                    // PR Details Insertion
                    $sprqr = mysqli_query($con, "SELECT `sreqnum` FROM `fin_payment_request_supplier_pr` ORDER BY `id` DESC LIMIT 1");
                    if (!$sprqr) {
                        throw new Exception(
                            "PR Number SELECT failed | MySQL Error No: " . mysqli_errno($con) . " | Error: " . mysqli_error($con)
                        );
                    }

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

                    /**
                     * Santosh | 03-09-2026
                     * To store total PO request amount before adding of currency exchange rate
                     */
                    $req_amt = 0;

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
                        $pr_process_amountt = str_replace(',', '', $_POST['process_amt'][$i]);
                        $pr_procs_amt = number_format((float)$pr_process_amountt, 4, '.', '');
                        $pr_process_amt = $pr_procs_amt;

                        if ($reqamt != '0' && trim($reqamt) != '') {
                            // Santosh | 04-09-2026
                            $req_amt += (float) $reqamt;

                            $prinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_pr` (`payreq_id`, `splr_req_id`, `sreqnum`,`po_num`,`prnum`, `subprj`,`subprjid`,`bmsnm`,`pramt`, `reqamt`,`process_amt`, `paid_amt`, `remain_bal`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$sreqnum','$po_num','$prnum', '$subprj','$subprjid','$bmsnm','$pramt', '$reqamt','$pr_process_amt', '$paid_amt', '$remain_bal')");

                            if (!$prinsqr) {
                                throw new Exception("PR INSERT failed at iteration " . ($i + 1) . " | Error: " . mysqli_error($con));
                            }

                            $rnums[]  = $sreqnum;
                            $sbprjs[] = $subprj;
                            $tbms[]   = $bmsnm;

                            $snmbr++;
                        }
                    }

                    // Santosh | 04-09-2026
                    $updateReqAmt = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `req_amt` = '$req_amt' WHERE `id` = '$last_splr_req_id'");

                    if (!$updateReqAmt) {
                        throw new Exception("Request Amount UPDATE failed | Error: " . mysqli_error($con));
                    }

                    // End of PR Details Insertion
                    // Transportaion Details Insertion
                    $stprqr = mysqli_query($con, "SELECT `streqnum` FROM `fin_payment_request_supplier_transport` ORDER BY `id` DESC 
                    LIMIT 1");
                    if (!$stprqr) {
                        throw new Exception(
                            "Transportaion Request Number SELECT failed | MySQL Error No: " . mysqli_errno($con) . " | Error: " . mysqli_error($con)
                        );
                    }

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
                        if ($trans_req != '0' && trim($trans_req) != '') {
                            $trnsinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_transport` (`payreq_id`, `splr_req_id`, `streqnum`, `trns_rsn`, `trans_req`,`po_num`) VALUES ('$last_payreq_id', '$last_splr_req_id', '$streqnum', '$trns_rsn', '$trans_req','$po_num')");

                            if (!$trnsinsqr) {
                                throw new Exception("Transportation INSERT failed at iteration " . ($j + 1) . " | Error: " . mysqli_error($con));
                            }

                            $streqs[] = $streqnum;

                            $stnmbr++;
                        } else {
                        }
                    }

                    // End of Transportaion Details Insertion
                    $allrqs = array_merge($rnums, $streqs);
                    $allsrn = implode('#', $allrqs);
                    $allsps = implode('#', $sbprjs);
                    $allbms = implode('#', $tbms);
                    $chkcnt = count(explode('#', $allsrn));
                    if ($chkcnt > 1) {
                        $mltpr_cnt = 1;
                    } else {
                        $mltpr_cnt = 0;
                    }
                    // Insert Into All Payment Request for Approval
                    $url = 'finance/payapproval_supplier.php';
                    $menuid = getMenuById($con, $url); // provide menu id
                    $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num); // get organisation id
                    //$currency = getDtls($con, 'currency', 'prj_po_order', 'po_no', $po_num); // get organisation id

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

                    $last_id_qry = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request` ORDER BY `id` DESC LIMIT 1");
                    if ($last_id_qry && mysqli_num_rows($last_id_qry) >= 1) {
                        $get_last_id = mysqli_fetch_object($last_id_qry);
                        $splr_id = $get_last_id->id + 1;
                    } else {
                        $splr_id = 1;
                    }

                    $rand_numb = rand(10, 99); // Random 2-digit number
                    $req_no_suplr = 'SPR/' . $splr_id . $rand_numb;

                    $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`currency`,`attachments`) VALUES ('$last_payreq_id','$organisation_id','$reqbyid', '$mltpr_cnt', '$req_no_suplr', '$payreqdt', '$payreqfor', '$last_splr_req_id', '$splrnm', '$prnum','$prjctnm', '$sprjctnm', '$allbms', '$final_req_amt', '', 'Credit','0','0','0','1','$currency','$attachments')");
                    $last_all_pay_id = mysqli_insert_id($con);

                    if (!$saprvlqr) {
                        throw new Exception("All Pay INSERT failed: " . mysqli_error($con));
                    }

                    $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_suplr','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress','1')";
                    $insertAprvl = mysqli_query($con, $insertAprvlQry);

                    if (!$insertAprvl) {
                        throw new Exception("Approval Message INSERT failed: " . mysqli_error($con));
                    }

                    $msg_suplr = "Supplier: $req_no_suplr Has Been Added Successfully.";

                    /*notification */
                    $last_hist_all_pay_id = mysqli_insert_id($con);
                    $res = mysqli_query($con, "select `id` from prj_subproject where pid = '" . $prjctnm . "'");
                    $subprojectdetails = mysqli_fetch_object($res);
                    $subprojectid = $subprojectdetails->id; // get sub project id for notification
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjctnm, $sprjctnm, $deptid, $final_req_amt, $reqbyid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Supplier having Request Amount : RS " . $final_req_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/payapproval_supplier.php", '');
                    /*notification */
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Supplier";
                    $sts_dtls = "Raised"; // put action status details 
                    $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $last_all_pay_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
                    mysqli_commit($con);
                    echo '<script>
                            swal({
                                title: "Success!",
                                text: "Payment Request for Supplier Added Successfully",
                                icon: "success",
                                confirmButtonColor: "#077017"
                            }, function () {
                                window.location.replace("../payment/mngmypayreq.php");
                            });
                        </script>';
                } catch (Exception $e) {

                    mysqli_rollback($con);
                    echo '<script>
                            swal({
                                title: "Error!",
                                text: ' . json_encode($e->getMessage()) . ',
                                icon: "error",
                                confirmButtonColor: "#d33"
                            }, function () {
                                window.location.replace("../payment/mngmypayreq.php");
                            });
                        </script>';
                    exit;
                }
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
            $trnsprtnm = mysqli_real_escape_string($con, $_POST['trnsprtnm']); //
            $cr_lmt = mysqli_real_escape_string($con, $_POST['cr_lmt']); //
            $dt_cr_bal = mysqli_real_escape_string($con, $_POST['dt_cr_bal']); //
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']); //
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']); //
            $bms_id = mysqli_real_escape_string($con, $_POST['bms_id']);
            $po_no = mysqli_real_escape_string($con, $_POST['po_no']); //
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

            $inprocessAmntS = mysqli_real_escape_string($con, $_POST['inprocessAmntS']); //
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            $balance_amount = str_replace(',', '', $_POST['balnceAmntTrnsprt']);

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

                // Validate file size (8MB)
                if ($file_sizes[$key] > 8388608) {
                    $errors[] = "File size must be less than or equal to 8 MB for file $file_name.";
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
            $trnsinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_transporter` (`payreq_id`, `treqnum`, `trnsprtnm`, `cr_lmt`, `dt_cr_bal`, `prjid`, `subprj_id`, `bms_id`, `po_no`,`inprocessAmntS`,`subprj_value`,`SprjCrL`,`sprjDRCRbalance`,`totInprcesAmntSubprjwise`,`subprj_Incvalue`,`balance_amount`, `plc_from`, `place_to`, `distance`, `material`, `mat_weight`, `srvc_typ`, `lorry_model`, `dala_type`, `carry_cap`, `amount`, `rate_per_km`, `rate_per_kg`, `adv_cent`, `adv_amnt`, `final_amnt`, `rqst_amnt`,`attachments`, `reqmsg`,`beneficiary_details`, `status`) VALUES ('$last_payreq_id', '$treqnum', '$trnsprtnm', '$cr_lmt', '$dt_cr_bal', '$prjid', '$subprj_id', '$bms_id', '$po_no','$inprocessAmntS','$subprj_value','$SprjCrL','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue','$balance_amount', '$plc_from', '$place_to', '$distance', '$material', '$mat_weight', '$srvc_typ', '$lorry_model', '$dala_type', '$carry_cap', '$amount', '$rate_per_km', '$rate_per_kg', '$adv_cent', '$adv_amnt', '$final_amnt', '$rqst_amnt','$attachment_paths', '$reqmsg','$bank_str', '1')");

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
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`)
      VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_trans','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress','1')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if ($insertAprvl) {
                    /*notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $last_id = $last_splr_req_id;
                    $notificationmsg = "Payment Request for Transport having Request No. " . $treqnum . " Amount : RS " . $rqst_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_trns_req_id, "Transport", '', '', $employeeid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for Transporter Added Successfully";

                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Transporter";
                    $sts_dtls = "Raised"; // put action status details
                    $module_dtls = "finance/payment/transporterPayment/transporter_view.php?id=" . $last_all_pay_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
                }
            }
        } else if ($payreqfor == "Collection") { // If Request For is 'Collection'
            try {
                if (!mysqli_begin_transaction($con)) {
                    throw new Exception("Transaction Start Failed : " . mysqli_error($con));
                }

                $clctnqr = mysqli_query($con, "SELECT creqnum FROM `fin_payment_request_collection` ORDER BY `id` DESC LIMIT 1");
                if (!$clctnqr) {
                    throw new Exception(mysqli_error($con));
                }

                if (mysqli_num_rows($clctnqr) > 0) {
                    $fthcl = mysqli_fetch_object($clctnqr);
                    $crqnum = explode('C/PR', $fthcl->creqnum);
                    $cnmbr = $crqnum[1] + 1;
                } else {
                    $cnmbr = 1;
                }
                $creqnum   = 'C/PR' . $cnmbr;


                // ================= VARIABLES =================
                $dbtr_typ  = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
                $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
                $crdlmt    = mysqli_real_escape_string($con, $_POST['crdlmt']);
                $crdtbal   = mysqli_real_escape_string($con, $_POST['crdtbal']);
                $inprsamt  = mysqli_real_escape_string($con, $_POST['inprsamt']);
                $blnce     = mysqli_real_escape_string($con, $_POST['blnce']);
                $rqst_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
                $reqmsg    = mysqli_real_escape_string($con, $_POST['reqmsg']);
                $orgnstn   = mysqli_real_escape_string($con, $_POST['orgnstn']);
                $prjid     = mysqli_real_escape_string($con, $_POST['prjid']);
                $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
                $ipaddress = $_SERVER['REMOTE_ADDR'];
                $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
                $bank_str = serialize($bankdetails_arr);

                // File upload configuration
                $uploaded_files = array();
                $file_names = $_FILES['attach']['name'];
                $file_sizes = $_FILES['attach']['size'];
                $file_tmps  = $_FILES['attach']['tmp_name'];

                $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

                $upload_dir = "uploads/collectionpayment/";

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                foreach ($file_names as $key => $file_name) {
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    // Check file extension
                    if (!in_array($file_ext, $allowed_extensions)) {
                        throw new Exception("Invalid extension : " . $file_name);
                    }

                    // Validate file size (5MB)
                    if ($file_sizes[$key] > 5242880) { // 5MB = 5 * 1024 * 1024
                        throw new Exception("File too large : " . $file_name);
                    }
                }

                // Process file upload
                foreach ($file_names as $key => $file_name) {
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    // Generate a unique file name
                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;

                    // Upload the file
                    if (!move_uploaded_file($file_tmps[$key], $upload_path)) {
                        throw new Exception("Upload failed : " . $new_file_name);
                    }
                    $uploaded_files[] = $new_file_name;
                }

                $attachment_paths = '';

                // Store filenames in the database if files were uploaded
                if (!empty($uploaded_files)) {
                    $attachment_paths = implode(",", $uploaded_files);
                }

                // ================= COLLECTION TABLE =================
                $clninqr = mysqli_query($con, "INSERT INTO `fin_payment_request_collection` (`payreq_id`, `creqnum`, `dbtr_typ`, `client_nm`, `crdlmt`, `inprsamt`,  `crdtbal`, `blnce`, `rqst_amnt`,`attachments`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$last_payreq_id', '$creqnum', '$dbtr_typ', '$client_nm', '$crdlmt', '$inprsamt' , '$crdtbal', '$blnce', '$rqst_amnt','$attachment_paths', '$reqmsg', '1','$bank_str')");

                if (!$clninqr) {
                    throw new Exception(mysqli_error($con));
                }

                // ================= LAST INSERT ID =================
                $last_cln_req_id = mysqli_insert_id($con);

                $url = 'finance/payapproval_collectionr.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = ''; // get organisation id
                $amt_range = 0;

                // ================= ALL PAYMENT REQUEST =================
                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$creqnum', '$payreqdt', '$payreqfor', '$last_cln_req_id', '$client_nm', '','$prjid', '$subprj_id', '', '$rqst_amnt', '$amt_range', 'Credit','0','0','0','1','$currency')");

                if (!$aprvlqr) {
                    throw new Exception(mysqli_error($con));
                }

                // ================= LAST INSERT ID =================
                $last_all_pay_id = mysqli_insert_id($con);

                // ================= APPROVAL MSG =================
                $msg_coll       = "Collection: $creqnum Has Been Added Successfully.";

                // ================= COLLECTION HISTORY TABLE =================
                $insertAprvl    = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`) VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_coll','0', 'Raised', '0', '$reqbyid','$payreqdt', '$ipaddress','1')");

                if (!$insertAprvl) {
                    throw new Exception(mysqli_error($con));
                }

                mysqli_commit($con);

                // ================= NOTIFICATION =================
                $deptid   = getdeptid($con, $reqbyid);
                $stage_no = 0;
                $status   = 0;

                $employeeid      = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                $notificationmsg = "Payment Request for Collection having Request No. "  . $creqnum . " Amount : RS " . $rqst_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";

                sendWfnotification($con, $notificationmsg, $last_cln_req_id, "Collection", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');

                //========================= 
                //         Activity
                // =========================
                $module          = "Finance";
                $sub_module      = "Payment";
                $sub_sub_module  = "My Payment Request";
                $sub_sub_module2 = "Add Payment Request";
                $sts_dtls        = "Raised"; // put action status details
                $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $last_payreq_id;
                $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_module2);
                /*notification */
                $msg = "Payment Request for Collection Added Successfully";
                echo '<script>
                                    swal({
                                          title: "Success!",
                                          text: "' . addslashes($msg) . '",
                                          icon: "success",
                                          confirmButtonColor: "#077017"
                                    }, function () {
                                          window.location.replace("mngmypayreq.php");
                                    });
                                    </script>';
            } catch (Exception $e) {

                mysqli_rollback($con);
                $msg = addslashes($e->getMessage());

                echo "<script>
                                    swal({
                                    title: 'Error!',
                                    text: '$msg',
                                    type: 'error',
                                    confirmButtonColor: '#d70606'
                                    }, function () {
                                          window.location.replace('mngmypayreq.php');
                                    });
                              </script>";
            }
        } else if ($payreqfor == "Collection1") { // If Request For is 'Collection'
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
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $notificationmsg = "Payment Request for Collection having Request No. "  . $creqnum . " Amount : RS " . $rqst_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_cln_req_id, "Collection", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');
                    /*notification */
                    $msg = "Payment Request for Collection Added Successfully";
                }
            }
        } else if ($payreqfor == "GST") { // If Request For is 'GST'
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
                $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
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
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                    $notificationmsg = "Payment Request for GST having Request No. "  . $greqnum . " Amount : RS " . $amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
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
                $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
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
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $req_amnt, $reqbyid);
                    $notificationmsg = "Payment Request for Withdraw having Request No. "  . $wreqnum . " Amount : RS " . $req_amnt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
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

                        $rent_emi_code = mysqli_real_escape_string($con, $_POST['rent_emi_code'][$i]); //#sreedhar

                        $dtls_entry = mysqli_query($con, "INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`,`rent_emi_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$last_payreq_id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code','$rent_emi_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");


                        // Sreedhar Code End hear 21-05-2025
                        $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rent_emi_code'");

                        if ($sqlForDetis) {
                            while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                                $EmiId = $row2['id'];
                                $tot_EMI_Value = $row2['tot_EMI_Value'];
                                $paid_Amount = $row2['paid_Amount'];

                                $paidAmountLatest = $paid_Amount + $rate;

                                if ($paidAmountLatest == 0) {
                                    $emi_Status = 0;
                                } elseif ($paidAmountLatest > 0 && $paidAmountLatest < $tot_EMI_Value) {
                                    $emi_Status = 2;
                                } elseif ($paidAmountLatest == $tot_EMI_Value) {
                                    $emi_Status = 3;
                                }

                                $latestEmiBalance = $tot_EMI_Value - $paidAmountLatest;

                                $updateQuery = mysqli_query($con, "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId'");
                            }
                        }
                        // Sreedhar Code End hear 21-05-2025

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
                $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                $menuid = getMenuById($con, $url); // provide menu id
                $currency = '';
                $apprid = '';
                $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`, `status`,`currency`) VALUES ('$last_payreq_id','$org_id','$reqbyid', '$mltpr_cnt','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1','$currency')");

                $last_all_pay_id = mysqli_insert_id($con);
                $msg = "Payment Request for Rent Added Successfully";
                $msg_rent = "Rent: $rqst_all Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`) VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_rent','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress')";

                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                /*notification */
                if ($insertAprvl) {
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, $rate, $reqbyid);
                    $allqry = mysqli_query($con, "SELECT pr_num,payreq_amt FROM fin_all_pay_request WHERE pay_request_id=$last_payreq_id");
                    $allqryfetch = mysqli_fetch_object($allqry);


                    //$last_id = $last_vndr_req_id;
                    // $notificationmsg = "Payment Request for Supplier having Request Amount : RS " . $rate . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . "is pending for 1st stage approval";
                    // sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $employeeid, $url, '');

                    $notificationmsg = "Payment Request for Rent having Request No. "  . $allqryfetch->pr_num . " Amount : RS " . $allqryfetch->payreq_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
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
                $charity_ins = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES ('$last_payreq_id',$org_id,'$time','$rate','$charity_id')");
            }
            $irr = count($_POST['org_id_irr']);
            for ($i = 0; $i < $irr; $i++) {
                $time = $_POST['year'];
                $org_id_irr = $_POST['org_id_irr'][$i];
                $amount_irr = $_POST['amount_irr'][$i];
                $charity_ins_all = mysqli_query($con, "INSERT INTO `fin_payment_request_charity` (`payreq_id`, `org_id`, `year`, `amount`, `charity_id`) VALUES ('$last_payreq_id', '$org_id_irr', '$time','$amount_irr','0')");
                $last_rnt_req_id = mysqli_insert_id($con);
            }

            $rnt_c = mysqli_query($con, "SELECT * FROM `fin_payment_request_charity` ORDER BY `id` DESC LIMIT 1");

            $last_num = mysqli_fetch_object($rnt_c);
            $last_no = $last_num->id;

            $total_no = $last_no + 1;

            $rqst_all = 'CH/PR' . $total_no;

            $message = mysqli_real_escape_string($con, $_POST['message']);
            //insert query
            $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`,`payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`stage_no`,`status`) VALUES  ('$last_payreq_id','$org_id','$reqbyid', '0','$rqst_all','$payreqdt','$payreqfor','$last_rnt_req_id','$ttl_rate','$apprid','Credit', '0', '0', '0', '1')");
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
        } else if ($payreqfor == "Others") { //// If Request For is 'Others'
            $url = 'finance/payapproval_others.php';
            $menuid = getMenuById($con, $url);
            $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` ORDER BY `id` DESC LIMIT 1");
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
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            if ($prjid == '186') {
                $orgnstn = 4;
            }
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $req_msg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            //////--------------------------------------- Sreedhar Panigrahi modified one---------- ////////
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $pfr_comp_time = $_POST['pfr_comp_time'];
            //10.04.2026
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            //end
            $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency']);
            if ($reqst_amt > $subprj_Incvalue) {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) exceeds the balance amount ($subprj_Incvalue). ";
            } else {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) does not exceed the balance amount ($subprj_Incvalue). ";
            }

            $reqmsg = $req_msg . ' | ' . $validation_msg;

            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            $othrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_others` (`payreq_id`, `oreqnum`, `othrhead`,`prjid`,`subprj_id`,`prtclr`, `reqst_amt`,`res_person`,`pfr_comp_time`,`beneficiary_details`,`subprj_value`,`SprjCrL`,`SprjCrLId`,`sprjDRCRbalance`,`totInprcesAmntSubprjwise`,`subprj_Incvalue` , `reqmsg`, `status`,`payment_type`) VALUES ('$last_payreq_id', '$oreqnum', '$othrhead','$prjid','$subprj_id','$prtclr', '$reqst_amt','$res_person','$pfr_comp_time','$bank_str','$subprj_value','$SprjCrL','$SprjCrLId','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue','$reqmsg', '1','1')");

            $last_othr_req_id = mysqli_insert_id($con);
            $lid = $last_othr_req_id;


            //img upload code in other payment request during add by sreedhar
            // $errors = array();
            // $uploaded_files = array();
            // $file_names = $_FILES['attach']['name'];
            // $file_sizes = $_FILES['attach']['size'];
            // $file_tmps = $_FILES['attach']['tmp_name'];

            // // Define allowed extensions
            // $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            // $files_uploaded = false;

            // foreach ($file_names as $key => $file_name) {
            //     if (!empty($file_name)) {
            //         $files_uploaded = true;
            //         $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            //         if (!in_array($file_ext, $allowed_extensions)) {
            //             $errors[] = "Extension not allowed for file $file_name.";
            //             continue;
            //         }

            //         if ($file_sizes[$key] > 2 * 1024 * 1024) { // 2 MB
            //             $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
            //             continue;
            //         }

            //         $upload_dir = "uploads/otherpayment/";
            //         $upload_path = $upload_dir . basename($file_name);

            //         if (move_uploaded_file($file_tmps[$key], $upload_path)) {
            //             $uploaded_files[] = $upload_path;
            //         } else {
            //             $errors[] = "Error uploading file $file_name.";
            //         }
            //     }
            // }

            // if (empty($errors)) {
            //     if ($files_uploaded) {
            //         $attachment_paths = implode(",", $uploaded_files);
            //     } else {
            //         $attachment_paths = '';
            //     }

            //     $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths' WHERE id='$lid'";
            //     $result = mysqli_query($con, $update_query);

            //     if ($result) {
            //         echo "Files uploaded successfully!";
            //     } else {
            //         echo "Error updating the database.";
            //     }
            // } else {
            //     foreach ($errors as $error) {
            //         echo $error . "<br>";
            //     }
            // }
            //attachment upload code in other payment request during add 
            $errors = array();
            $uploaded_files = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            // Define allowed extensions
            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $files_uploaded = false;

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (!empty($file_name)) {
                    $files_uploaded = true;
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if (!in_array($file_ext, $allowed_extensions)) {
                        $errors[] = "Extension not allowed for file $file_name.";
                        continue;
                    }

                    if ($file_sizes[$key] > 2 * 1024 * 1024) { // 2 MB
                        $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                        continue;
                    }

                    $upload_dir = "uploads/otherpayment/";
                    $timestamp = date("Ymd_His");
                    $new_file_name = $timestamp . "_$key." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $upload_path;
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                if ($files_uploaded) {
                    $attachment_paths = implode(",", $uploaded_files);
                } else {
                    $attachment_paths = '';
                }

                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths' WHERE id='$lid'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            } else {
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }

            // image coding end
            if ($othrinqr) {
                $apprid = '';
                // Insert Into All Payment Request for Approval

                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`payment_type`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$oreqnum', '$payreqdt', '$payreqfor', '$last_othr_req_id', '$prtclr', 'NA','$prjid', '$subprj_id', 'NA', '$reqst_amt', '$apprid', 'Credit', '0', '0', '0', '1','1')");

                $last_all_pay_id = mysqli_insert_id($con);
                $msg = "Payment Request for Others Added Successfully";
                $msg_other = "Request No.: $oreqnum For Other Payment request Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`)
        VALUES('$last_payreq_id', '$last_all_pay_id', '$reqmsg','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress','1')";

                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                /*notification */
                if ($insertAprvl) {
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $reqst_amt, $reqbyid);
                    $allqry = mysqli_query($con, "SELECT pr_num,payreq_amt FROM fin_all_pay_request WHERE pay_request_id=$last_payreq_id");
                    $allqryfetch = mysqli_fetch_object($allqry);
                    $notificationmsg = "Payment Request for Others having Request No. "  . $allqryfetch->pr_num . " Amount : RS " . $allqryfetch->payreq_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Others";
                    $sts_dtls = "Raised"; // put action status details 
                    $module_dtls = "finance/payment/otherPayment/otherpayreq_view.php?id=" . $last_all_pay_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
                    sendWfnotification($con, $notificationmsg, $last_othr_req_id, "Others", '', '', $employeeid, "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php", '');
                    /*notification */
                    //$msg = "Payment Request for Others Added Successfully";
                    echo "<script>alert('Payment Request for Others Added Successfully!');</script>";
                }
            }
        } else if ($payreqfor == "dd") { // If Request For is 'DD'
            // Generate unique ID for DD
            $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency']);
            $ddqr = mysqli_query($con, "SELECT unique_id FROM `fin_payment_request_dd` ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($ddqr) > 0) {
                $fthdd = mysqli_fetch_object($ddqr);
                $dduniq = explode('DD/', $fthdd->unique_id);
                $ddnmbr = $dduniq[1] + 1;
            } else {
                $ddnmbr = 1;
            }
            $unique_id = 'DD/' . $ddnmbr;

            // Get form fields
            $organization_name = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $dd_head = mysqli_real_escape_string($con, $_POST['othrhead']);
            $beneficiary_name = mysqli_real_escape_string($con, $_POST['prtclr']);
            $project = mysqli_real_escape_string($con, $_POST['prjid']);
            $sub_project = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $amount = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $payable_branch = mysqli_real_escape_string($con, $_POST['payable_branch']);
            $remark = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $prj_value_amnt = mysqli_real_escape_string($con, $_POST['prj_value_amnt']);
            $prj_credit_lmt_amnt = mysqli_real_escape_string($con, $_POST['prj_credit_lmt_amnt']);
            $prj_drCr_blnc_amnt = mysqli_real_escape_string($con, $_POST['prj_drCr_blnc_amnt']);
            $prj_inprcs_amnt = mysqli_real_escape_string($con, $_POST['prj_inprcs_amnt']);
            $prj_blnc_amnt = mysqli_real_escape_string($con, $_POST['prj_blnc_amnt']);
            // New Modification 19/06/2026
            $dd_accntno = mysqli_real_escape_string($con, $_POST['dd_accntno'] ?? '');
            $dd_banknm = mysqli_real_escape_string($con, $_POST['dd_banknm'] ?? '');
            $dd_bnkifsc = mysqli_real_escape_string($con, $_POST['dd_bnkifsc'] ?? '');
            $dd_ciforcrno = mysqli_real_escape_string($con, $_POST['dd_ciforcrno'] ?? '');

            $ipaddress = $_SERVER['REMOTE_ADDR'];


            // File upload handling for DD
            $uploadDir = "uploads/ddpayment/";
            $uploadedFiles = [];

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Handle multiple attachments
            if (!empty($_FILES['attach']['name'][0])) {
                $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
                foreach ($_FILES["attach"]["tmp_name"] as $key => $tmp_name) {
                    $fileName = basename($_FILES["attach"]["name"][$key]);
                    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                    $newFileName = time() . rand(1000, 9999) . "." . $fileExt;
                    $filePath = $uploadDir . $newFileName;

                    if (in_array(strtolower($fileExt), $allowed_extensions)) {
                        if (move_uploaded_file($tmp_name, $filePath)) {
                            $uploadedFiles[] = $newFileName;
                        }
                    }
                }
            }

            // Convert uploaded file names to comma-separated string
            $attachment = implode(",", $uploadedFiles);
            $dd_created_on = date('Y-m-d H:i:s');

            // Insert into fin_payment_request_dd (auto-increment id)

            $ddinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_dd`
                        (`payreq_id`, `unique_id`, `organization_name`, `dd_head`, `beneficiary_name`,
                         `project`, `sub_project`, `amount`, `payable_branch`, `remark`, `attachment`,
                         `prj_value_amnt`, `prj_credit_lmt_amnt`, `prj_drCr_blnc_amnt`, `prj_inprcs_amnt`, `prj_blnc_amnt`,
                         `dd_accntno`, `dd_banknm`, `dd_bnkifsc`, `dd_ciforcrno`, `status`, `created_on`)
                        VALUES
                        ('$last_payreq_id', '$unique_id', '$organization_name', '$dd_head', '$beneficiary_name',
                         '$project', '$sub_project', '$amount', '$payable_branch', '$remark', '$attachment',
                         '$prj_value_amnt', '$prj_credit_lmt_amnt', '$prj_drCr_blnc_amnt', '$prj_inprcs_amnt', '$prj_blnc_amnt',
                         '$dd_accntno', '$dd_banknm', '$dd_bnkifsc', '$dd_ciforcrno', '1', '$dd_created_on')");
            $last_dd_req_id = mysqli_insert_id($con);
            $lid = $last_dd_req_id;

            if ($ddinqr) {
                // Insert into fin_dd_pay_request for approval
                $menu_url = 'finance/payment/ddPayment/pending_payment_request_dd.php';
                $menuid = getMenuById($con, $menu_url);
                $currency = '';
                $amt_range = 0;

                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_dd_pay_request` 
                              (`pay_request_id`, `organisation_id`, `payreq_by_id`, 
                               `pr_num`, `payreq_dt`, `request_for`, `party_name`, 
                               `project_id`, `sub_prj`, `payreq_amt`,
                               `payreq_status`, `payment_status`, `current_aprvl_stage`, `status`,`emergency_pay`) 
                              VALUES 
                              ('$last_payreq_id', '$organization_name', '$reqbyid','$unique_id', 
                               '$payreqdt', '$payreqfor', '$beneficiary_name', 
                               '$project', '$sub_project', '$amount',
                              '0', '0', '0', '0','$emergency_pay')");
                $last_all_pay_id = mysqli_insert_id($con);

                if ($aprvlqr && $last_all_pay_id) {
                    $msg_dd = "DD: $unique_id Has Been Added Successfully.";
                    $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`
                                    (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,
                                     `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`, `group_id`)
                                    VALUES('$last_payreq_id', '$last_all_pay_id', '$msg_dd', '0', 'Raised', 
                                     '0', '$reqbyid', '$payreqdt', '$ipaddress', '1')";
                    $insertAprvl = mysqli_query($con, $insertAprvlQry);

                    if ($insertAprvl) {
                        // Send notification
                        $deptid = getdeptid($con, $reqbyid);
                        $stage_no = 0;
                        $status = 0;
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, $project, $sub_project, $deptid, $amount, $reqbyid);
                        $notificationmsg = "Payment Request for DD having Request No. " . $unique_id . " Amount : RS " . $amount . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                        sendWfnotification($con, $notificationmsg, $last_dd_req_id, "DD", '', '', $employeeid, "finance/Pending_apvl_payReq/DD_pending_apvl/DD_payRequest.php", '');

                        // Store activity
                        $module = "Finance";
                        $sub_module = "Payment";
                        $sub_sub_module = "Payment Approvals";
                        $sub_sub_sub_module = "DD";
                        $sts_dtls = "Raised";
                        $module_dtls = "finance/payment/ddPayment/dd_view.php?id=" . $last_all_pay_id;
                        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                        $msg = "Payment Request for DD Added Successfully";
                        echo "<script>
                                    swal({
                                          title: 'Success',
                                          text: 'Payment Request DD added successfully',
                                          type: 'success'
                                    }, function() {
                                          window.location.href='" . SITE_URL . "/basic/finance/payment/ddPayment/my_payment_request_dd.php';
                                    });
                                    </script>";
                        exit;
                    }
                } else {
                    $msg = "Error in adding Payment Request for DD";
                    echo "<script>
                                    swal({
                                          title: 'Error',
                                          text: 'Error in adding Payment Request DD',
                                          type: 'error'
                                    }, function() {
                                          window.location.href='" . SITE_URL . "/basic/finance/payment/ddPayment/my_payment_request_dd.php';
                                    });
                                    </script>";
                    exit;
                }
            }
            // **************************** Payment Request for DD Ends Here *************************************

        } else if ($payreqfor == "Security") { //// If Request For is 'Security'
            $url = 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php';
            $menuid = getMenuById($con, $url);
            $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` ORDER BY `id` DESC LIMIT 1");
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
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            if ($prjid == '186') {
                $orgnstn = 4;
            }
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $req_msg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $pfr_comp_time = $_POST['pfr_comp_time'];
            //10.04.2026
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            //end
            $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency']);
            if ($reqst_amt > $subprj_Incvalue) {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) exceeds the balance amount ($subprj_Incvalue). ";
            } else {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) does not exceed the balance amount ($subprj_Incvalue). ";
            }

            $reqmsg = $req_msg . ' | ' . $validation_msg;

            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            $othrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_others` (`payreq_id`, `oreqnum`, `othrhead`,`prjid`,`subprj_id`,`prtclr`, `reqst_amt`,`res_person`,`pfr_comp_time`,`beneficiary_details`,`subprj_value`,`SprjCrL`,`SprjCrLId`,`sprjDRCRbalance`,`totInprcesAmntSubprjwise`,`subprj_Incvalue` , `reqmsg`, `status`,`payment_type`) VALUES ('$last_payreq_id', '$oreqnum', '$othrhead','$prjid','$subprj_id','$prtclr', '$reqst_amt','$res_person','$pfr_comp_time','$bank_str','$subprj_value','$SprjCrL','$SprjCrLId','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue','$reqmsg', '1','2')");

            $last_othr_req_id = mysqli_insert_id($con);
            $lid = $last_othr_req_id;

            //attachment upload code in Security payment request during add 
            $errors = array();
            $uploaded_files = array();
            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps = $_FILES['attach']['tmp_name'];

            // Define allowed extensions
            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");

            $files_uploaded = false;

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (!empty($file_name)) {
                    $files_uploaded = true;
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if (!in_array($file_ext, $allowed_extensions)) {
                        $errors[] = "Extension not allowed for file $file_name.";
                        continue;
                    }

                    if ($file_sizes[$key] > 2 * 1024 * 1024) { // 2 MB
                        $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                        continue;
                    }

                    $upload_dir = "uploads/otherpayment/";
                    $timestamp = date("Ymd_His");
                    $new_file_name = $timestamp . "_$key." . $file_ext;
                    $upload_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmps[$key], $upload_path)) {
                        $uploaded_files[] = $upload_path;
                    } else {
                        $errors[] = "Error uploading file $file_name.";
                    }
                }
            }

            if (empty($errors)) {
                if ($files_uploaded) {
                    $attachment_paths = implode(",", $uploaded_files);
                } else {
                    $attachment_paths = '';
                }

                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths' WHERE id='$lid'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";
                }
            } else {
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }

            // image coding end
            if ($othrinqr) {
                $apprid = '';
                // Insert Into All Payment Request for Approval

                $aprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`,`payment_status`,`current_aprvl_stage`,`status`,`payment_type`) VALUES ('$last_payreq_id','$orgnstn','$reqbyid', '0', '$oreqnum', '$payreqdt', 'Others', '$last_othr_req_id', '$prtclr', 'NA','$prjid', '$subprj_id', 'NA', '$reqst_amt', '$apprid', 'Credit', '0', '0', '0', '1','2')");

                $last_all_pay_id = mysqli_insert_id($con);
                $msg = "Payment Request for Others (Security) Added Successfully";
                $msg_other = "Request No.: $oreqnum For Others (Security) Payment request Has Been Added Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`,`group_id`)
                VALUES('$last_payreq_id', '$last_all_pay_id', '$reqmsg','0', 'Raised', '0', '$reqbyid','$payreqdt','$ipaddress','1')";

                $insertAprvl = mysqli_query($con, $insertAprvlQry);
                /*notification */
                if ($insertAprvl) {
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    //$employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $reqst_amt, $reqbyid);
                    $employeeid = "";
                    $allqry = mysqli_query($con, "SELECT pr_num,payreq_amt FROM fin_all_pay_request WHERE pay_request_id=$last_payreq_id");
                    $allqryfetch = mysqli_fetch_object($allqry);
                    $notificationmsg = "Payment Request for Others (Security) having Request No. "  . $allqryfetch->pr_num . " Amount : RS " . $allqryfetch->payreq_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Security";
                    $sts_dtls = "Raised"; // put action status details 
                    $module_dtls = "finance/payment/otherPayment/otherpayreq_view.php?id=" . $last_all_pay_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
                    sendWfnotification($con, $notificationmsg, $last_othr_req_id, "Security", '', '', $employeeid, "finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php", '');
                    /*notification */
                    //$msg = "Payment Request for Security Added Successfully";
                    echo "<script>alert('Payment Request for Others (Security) Added Successfully!');</script>";
                }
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

            $currency     = mysqli_real_escape_string($con, $_POST['currency']);     // Santosh 14-07-2026
            $exchangerate = mysqli_real_escape_string($con, !empty($_POST['exchangerate']) ? $_POST['exchangerate'] : '1'); // Santosh 14-07-2026

            $splrupqr = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `splrnm`='$splrnm', `prjctnm`='$prjctnm', `po_num`='$po_num', `podt`='$podt', `poamt`='$poamt',`currency_cd`='$currency',`ex_rate`='$exchangerate', `trnsprtamt`='$trnsprtamt', `inspcamt`='$inspcamt', `total_pramt`='$total_pramt', `ttl_reqamt`='$ttl_reqamt', `ttl_paid_amt`='$ttl_paid_amt', `ttl_balance`='$ttl_balance', `ttl_trns_amt`='$ttl_trns_amt', `final_req_amt`='$final_req_amt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");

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
                        $allpayupqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_amt`='$final_req_amt', `amt_range_id`='$amtrng_id', `total_aprv_stage`='$total_aprv_stg',`emergency_pay`='$emergency_pay' WHERE `pay_request_id`='$id'");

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

            $inprocessAmntS = mysqli_real_escape_string($con, $_POST['inprocessAmntS']); //
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            $balance_amount = str_replace(',', '', $_POST['balnceAmntTrnsprt']);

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

                if ($file_sizes[$key] > 8388608) { // 8 MB
                    $errors[] = "File size must be less than or equal to 8 MB for file $file_name.";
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

            $updateqry = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `trnsprtnm`='$trnsprtnm',`cr_lmt`='$cr_lmt',`dt_cr_bal`='$dt_cr_bal',`prjid`='$prjid',`subprj_id`='$subprj_id',`bms_id`='$bms_id',`po_no`='$po_no',`inprocessAmntS` = '$inprocessAmntS',`subprj_value` = '$subprj_value',`SprjCrL` = '$SprjCrL',`sprjDRCRbalance` = '$sprjDRCRbalance',`totInprcesAmntSubprjwise` = '$totInprcesAmntSubprjwise',`subprj_Incvalue` = '$subprj_Incvalue',`balance_amount` = '$balance_amount',`plc_from`='$plc_from',`place_to`='$place_to',`distance`='$distance',`material`='$material',`mat_weight`='$mat_weight',`srvc_typ`='$srvc_typ',`lorry_model`='$lorry_model',`dala_type`='$dala_type',`carry_cap`='$carry_cap',`amount`='$amount',`rate_per_km`='$rate_per_km',`rate_per_kg`='$rate_per_kg',`adv_cent`='$adv_cent',`adv_amnt`='$adv_amnt',`final_amnt`='$final_amnt',`rqst_amnt`='$rqst_amnt',`reqmsg`='$reqmsg',`beneficiary_details`='$bank_str',`status`= '1' WHERE `payreq_id`='$id'");

            if ($updateqry) {
                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id`='$orgnstn',`party_name`= '$trnsprtnm',`order_num`='$po_no',`project_id`='$prjid', `sub_prj`='$subprj_id', `bms`='$bms_id', `payreq_amt`='$rqst_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $treqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_trans = "Transporter: $treqnum Has Been Updated Successfully.";
                $expnmsg_sql = "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94' WHERE payreqid = '" . $id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_trans', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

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
                    $notificationmsg = "Payment Request for Transporter having Request No. " . $treqnum . " Amount: RS $rqst_amnt Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Transporter", '', '', $employeeid, "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php", '');
                    /* Notification */

                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Transporter";
                    $sts_dtls = "Update"; // put action status details
                    $module_dtls = "finance/payment/transporterPayment/transporter_view.php?id=" . $id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                    $msg = "Payment Request for Transporter Update Successfully";
                    echo "<script>
                        ";
                    echo "window.location.href = '../payment/mngmypayreq.php';";
                    echo "
                  </script>";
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

            $updateqry = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `orgnstn`='$orgnstn',`statenm`='$statenm',`gstin`='$gstin',`amnt`='$amnt',`fromdt`='$fromdt',`todt`='$todt',`reqmsg`='$reqmsg',`status`='1' WHERE `payreq_id`='$id'");

            if ($updateqry) {
                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $gstreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;
                $msg_gst = "GST: $gstreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_gst', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                $expnmsg_sql =  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for GST having Request No. "  . $gstreqnum . " Amount: RS " . $amnt . " Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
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

            $updateqry = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `drwrnm`='$drwrnm', `req_amnt`='$req_amnt', `reqmsg`='$reqmsg' WHERE `payreq_id`='$id'");

            if ($updateqry) {
                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn',`party_name`='$drwrnm',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$req_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $witdreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_witd = "Withdraw: $witdreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`) VALUES ('$id', '$allpayid', '$msg_witd', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                $expnmsg_sql =  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Withdraw having Request No. "  . $witdreqnum . " Amount : RS " . $req_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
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
            try {
                if (!mysqli_begin_transaction($con)) {
                    throw new Exception("Transaction Start Failed : " . mysqli_error($con));
                }

                // ================= VARIABLES =================
                $reqbyid   = $_SESSION['ERP_SESS_ID'];
                $payreqdt  = date('Y-m-d H:i:s');
                $dbtr_typ  = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
                $client_nm = mysqli_real_escape_string($con, $_POST['client_nm']);
                $crdlmt    = mysqli_real_escape_string($con, $_POST['crdlmt']);
                $crdtbal   = mysqli_real_escape_string($con, $_POST['crdtbal']);
                $inprsamt  = mysqli_real_escape_string($con, $_POST['inprsamt']);
                $blnce     = mysqli_real_escape_string($con, $_POST['blnce']);
                $rqst_amnt = mysqli_real_escape_string($con, $_POST['req_amnt']);
                $reqmsg    = mysqli_real_escape_string($con, $_POST['reqmsg']);
                $orgnstn   = mysqli_real_escape_string($con, $_POST['orgnstn']);
                $prjid     = mysqli_real_escape_string($con, $_POST['prjid']);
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

                    if (empty($file_name)) {
                        continue;
                    }

                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if (!in_array($file_ext, $allowed_extensions)) {
                        throw new Exception("Invalid extension : " . $file_name);
                    }

                    if ($_FILES['attach']['size'][$key] > 5242880) {
                        throw new Exception("File too large : " . $file_name);
                    }

                    $new_file_name = time() . "_" . uniqid() . "." . $file_ext;

                    $upload_path = $upload_dir . $new_file_name;

                    if (!move_uploaded_file($_FILES['attach']['tmp_name'][$key], $upload_path)) {
                        throw new Exception("Upload failed : " . $file_name);
                    }

                    $uploaded_files[] = $new_file_name;
                }

                $combined_files = array_merge($oldattachemnt, $uploaded_files);

                $attachment_paths3 = implode(",", $combined_files);

                // ================= UPDATE COLLECTION =================

                $result = mysqli_query($con, "UPDATE fin_payment_request_collection SET attachments='$attachment_paths3', dbtr_typ='$dbtr_typ', client_nm='$client_nm', crdlmt='$crdlmt', inprsamt='$inprsamt', crdtbal='$crdtbal', blnce='$blnce', rqst_amnt='$rqst_amnt', reqmsg='$reqmsg', beneficiary_details='$bank_str' WHERE payreq_id='$id'");
                if (!$result) {
                    throw new Exception(mysqli_error($con));
                }

                // ================= UPDATE PAY REQUEST =================

                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn', `party_name`='$client_nm',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$rqst_amnt',`current_aprvl_stage`='0',`payreq_status`='0' WHERE `pay_request_id`='$id'");
                if (!$updateaprvlqr) {
                    throw new Exception(mysqli_error($con));
                }

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                if (!$prqry) {
                    throw new Exception(mysqli_error($con));
                }
                $prfetch      = mysqli_fetch_object($prqry);
                $collecreqnum = $prfetch->pr_num;
                $allpayid     = $prfetch->id;

                $msg_collec = "Collection: $collecreqnum Has Been Updated Successfully.";

                $insertAprvl = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`, `group_id`) VALUES ('$id', '$allpayid', '$msg_collec', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress','1')");
                if (!$insertAprvl) {
                    throw new Exception(mysqli_error($con));
                }

                $expnmsg_sql =   mysqli_query($con, "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $id . "'");
                if (!$expnmsg_sql) {
                    throw new Exception(mysqli_error($con));
                }

                // ========================= Activity Log =========================
                $module          = "Finance";
                $sub_module      = "Payment";
                $sub_sub_module  = "My Payment Request";
                $sub_sub_module2 = "Update Payment Request";
                $sts_dtls        = "Raised"; // put action status details
                $module_dtls     = "finance/payment/collectionPayment/collection_view.php?id=" . $last_all_pay_id;
                $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_module2);

                if (!$storeActivity) {
                    throw new Exception("Failed To Raise Activity : " . mysqli_error($con));
                }

                mysqli_commit($con);

                //echo "1";
                /* Notification */
                $deptid         = getdeptid($con, $reqbyid);
                $url            = 'finance/payapproval_collection.php';
                $menuid         = getMenuById($con, $url);
                $stage_no       = 0;
                $status         = 0;
                $employeeid     = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                $last_id         = $id;
                $notificationmsg = "Payment Request for Collection having Request No. "  . $collecreqnum . " Amount : RS " . $rqst_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                sendWfnotification($con, $notificationmsg, $last_id, "Collection", '', '', $employeeid, "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php", '');
                /* Notification */

                $msg = "Payment Request for Collection Update Successfully";
                echo "<script>";
                echo "window.location.href = '../payment/mngmypayreq.php';";
                echo "</script>";
            } catch (Exception $e) {

                mysqli_rollback($con);

                $msg = $e->getMessage();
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

                // Sreedhar Code Started Hear 21-05-2025
                $sqlFetch3 = mysqli_query($con, "SELECT rnt_code, rent_emi_code, rate FROM fin_payment_request_rent_details WHERE payreq_id = '$id'");
                if ($sqlFetch3) {
                    while ($row = mysqli_fetch_assoc($sqlFetch3)) {
                        $rnt_code = $row['rnt_code'];
                        $rent_emi_code = $row['rent_emi_code'];
                        $rate = $row['rate'];

                        $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rent_emi_code' AND rent_code='$rnt_code'");

                        if ($sqlForDetis) {

                            while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                                $EmiId = $row2['id'];
                                $tot_EMI_Value = $row2['tot_EMI_Value'];
                                $paid_Amount = $row2['paid_Amount'];

                                $paidAmountLatest = $paid_Amount - $rate;

                                if ($paidAmountLatest == 0) {
                                    $emi_Status = 0;
                                } elseif ($paidAmountLatest > 0 && $paidAmountLatest < $tot_EMI_Value) {
                                    $emi_Status = 2;
                                } elseif ($paidAmountLatest == $tot_EMI_Value) {
                                    $emi_Status = 3;
                                }

                                $latestEmiBalance = $tot_EMI_Value - $paidAmountLatest;

                                $updateQuery = mysqli_query($con, "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId'");
                            }
                        }
                    }
                }
                // Sreedhar Code End hear 21-05-2025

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

                        $rent_emi_code = mysqli_real_escape_string($con, $_POST['rent_emi_code'][$i]); //#sreedhar

                        $dtls_entry = mysqli_query($con, "INSERT INTO `fin_payment_request_rent_details`(`payreq_id`, `last_rnt_req_id`,`rnt_rqst_num` ,`rnt_code`,`rent_emi_code`, `rnt_pymnt_dt`, `client`, `p_id`, `sp_id`, `rate`, `status`) VALUES ('$id', '$last_rnt_req_id', '$rnt_rqst_num','$rnt_code','$rent_emi_code', '$rnt_pymnt_dt', '$client', '$p_id', '$sp_id', '$rate', '1')");

                        // Sreedhar Code End hear 21-05-2025
                        $sqlForDetis = mysqli_query($con, "SELECT id, paid_Amount, tot_EMI_Value FROM rent_emi_details WHERE rent_emi_code = '$rent_emi_code'");

                        if ($sqlForDetis) {
                            while ($row2 = mysqli_fetch_assoc($sqlForDetis)) {
                                $EmiId = $row2['id'];
                                $tot_EMI_Value = $row2['tot_EMI_Value'];
                                $paid_Amount = $row2['paid_Amount'];

                                $paidAmountLatest = $paid_Amount + $rate;

                                if ($paidAmountLatest == 0) {
                                    $emi_Status = 0;
                                } elseif ($paidAmountLatest > 0 && $paidAmountLatest < $tot_EMI_Value) {
                                    $emi_Status = 2;
                                } elseif ($paidAmountLatest == $tot_EMI_Value) {
                                    $emi_Status = 3;
                                }

                                $latestEmiBalance = $tot_EMI_Value - $paidAmountLatest;

                                $updateQuery = mysqli_query($con, "UPDATE rent_emi_details SET paid_Amount = '$paidAmountLatest', emi_blnce = '$latestEmiBalance', emi_Status = '$emi_Status' WHERE id = '$EmiId'");
                            }
                        }
                        // Sreedhar Code End hear 21-05-2025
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
                    sendWfnotification($con, $notificationmsg, $last_id, "Rent", '', '', $employeeid, "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php", '');
                }
                /*notification */
                $msg = "Payment Request for Rent Updated Successfully";
            }
        }
        //////////////////////////// End of Update of Rent ////////////////////////////////

        //////////////////////////// Start of Update of Others ////////////////////////////
        else if ($payreqfor == "Others") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $req_msg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            if ($prjid == '186') {
                $orgnstn = 4;
            }
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $pfr_comp_time = $_POST['pfr_comp_time'];


            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            //10.04.2026
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            //end 
            if ($reqst_amt > $subprj_Incvalue) {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) exceeds the balance amount ($subprj_Incvalue). ";
            } else {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) does not exceed the balance amount ($subprj_Incvalue). ";
            }

            $reqmsg = $req_msg . ' | ' . $validation_msg;

            // File upload configuration
            //   $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            //   $errors = [];
            //   $uploaded_files = [];

            //   $file_names = $_FILES['attach']['name'];
            //   $file_sizes = $_FILES['attach']['size'];
            //   $file_tmps  = $_FILES['attach']['tmp_name'];

            //   $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            //   $upload_dir = "uploads/otherpayment/";
            //   $max_file_size = 2 * 1024 * 1024; // 2 MB

            //   foreach ($file_names as $key => $file_name) {
            //       $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            //       $file_size = $file_sizes[$key];
            //       $file_tmp  = $file_tmps[$key];

            //       // Check file extension
            //       if (!in_array($file_ext, $allowed_extensions)) {
            //           $errors[] = "Extension not allowed for file $file_name. Allowed: " . implode(', ', $allowed_extensions);
            //           continue;
            //       }

            //       // Check file size
            //       if ($file_size > $max_file_size) {
            //           $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
            //           continue;
            //       }

            //       // Attempt to upload file
            //       $upload_path = $upload_dir . basename($file_name);
            //       if (move_uploaded_file($file_tmp, $upload_path)) {
            //           $uploaded_files[] = $upload_path;
            //       } else {
            //           $errors[] = "Error uploading file $file_name.";
            //       }
            //   }

            //   // Proceed only if no errors
            //   if (empty($errors)) {
            //       $combined_files = array_merge($oldattachemnt, $uploaded_files);
            //       $attachment_paths3 = implode(",", $combined_files);

            //       $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
            //       $result = mysqli_query($con, $update_query);

            //       if ($result) {
            //           echo "Files uploaded successfully!";
            //       } else {
            //           echo "Error updating the database.";

            //           // Revert to old attachments on failure
            //           $attachment_paths3 = implode(",", $oldattachemnt);
            //           $revert_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
            //           mysqli_query($con, $revert_query);
            //       }
            //   } else {
            //       // Display errors
            //       foreach ($errors as $error) {
            //           echo "<p style='color:red;'>$error</p>";
            //       }
            //   }
            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = [];
            $uploaded_files = [];

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps  = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/otherpayment/";
            $max_file_size = 2 * 1024 * 1024; // 2 MB

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $file_size = $file_sizes[$key];
                $file_tmp  = $file_tmps[$key];

                // Check file extension
                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed: " . implode(', ', $allowed_extensions);
                    continue;
                }

                // Check file size
                if ($file_size > $max_file_size) {
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                    continue;
                }

                // Rename file

                $timestamp = date("Ymd_His");
                $new_file_name = $timestamp . "_$key." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Attempt to upload file
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $uploaded_files[] = $upload_path;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Proceed only if no errors
            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";

                    // Revert to old attachments on failure
                    $attachment_paths3 = implode(",", $oldattachemnt);
                    $revert_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                    mysqli_query($con, $revert_query);
                }
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo "<p style='color:red;'>$error</p>";
                }
            }

            $clnupqr = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `othrhead`='$othrhead', `prjid`='$prjid', `subprj_id`='$subprj_id',`prtclr`='$prtclr', `reqst_amt`='$reqst_amt',`res_person`='$res_person',`pfr_comp_time`='$pfr_comp_time', `reqmsg`='$reqmsg',`beneficiary_details`='$bank_str',`subprj_value` = '$subprj_value' ,`SprjCrL` = '$SprjCrL' ,`SprjCrLId` = '$SprjCrLId',`sprjDRCRbalance` =  '$sprjDRCRbalance',`totInprcesAmntSubprjwise` = '$totInprcesAmntSubprjwise' ,`subprj_Incvalue` = '$subprj_Incvalue' WHERE `payreq_id`='$id'");

            if ($clnupqr) {
                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn', `party_name`='$prtclr',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$reqst_amt',`current_aprvl_stage`='0',`payreq_status`='0',`emergency_pay`='$emergency_pay' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $othersreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_collec = "Others Req no.: $othersreqnum Has Been Updated Successfully.";

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`,`group_id`) VALUES ('$id', '$allpayid', '$reqmsg', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress','1')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                $expnmsg_sql =  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/payapproval_others.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $rqst_amnt, $reqbyid);
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Others having Request No. "  . $othersreqnum . " Amount : RS " . $rqst_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Others", '', '', $employeeid, "finance/Pending_apvl_payReq/Other_pending_apvl/Other_payRequest.php", '');
                    /* Notification */
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Others";
                    $sts_dtls = "Update"; // put action status details 
                    $module_dtls = "finance/payment/otherPayment/otherpayreq_view.php?id=" . $id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                    echo "<script>
                                    alert('Payment Request for Others Updated Successfully!');
                                    window.location.href = '../payment/mngmypayreq.php';
                                </script>";
                }
            }
        }
        //////////////////////////// End of Update of Others /////////////////////////////

        //////////////////////////// Start of Update of DD Abhilash *********///////////////////
        else if ($payreqfor == "dd") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $emergency_pay = mysqli_real_escape_string($con, $_POST['emergency']);

            $organization_name = mysqli_real_escape_string($con, $_POST['orgnstn']);
            $project = mysqli_real_escape_string($con, $_POST['prjid']);
            $sub_project = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $dd_head = mysqli_real_escape_string($con, $_POST['othrhead']);
            $beneficiary_name = mysqli_real_escape_string($con, $_POST['prtclr']);
            $amount = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $payable_branch = mysqli_real_escape_string($con, $_POST['payable_branch']);
            $remark = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $prj_value_amnt = mysqli_real_escape_string($con, $_POST['prj_value_amnt']);
            $prj_credit_lmt_amnt = mysqli_real_escape_string($con, $_POST['prj_credit_lmt_amnt']);
            $prj_drCr_blnc_amnt = mysqli_real_escape_string($con, $_POST['prj_drCr_blnc_amnt']);
            $prj_inprcs_amnt = mysqli_real_escape_string($con, $_POST['prj_inprcs_amnt']);
            $prj_blnc_amnt = mysqli_real_escape_string($con, $_POST['prj_blnc_amnt']);
            // New Modification 19/06/2026
            $dd_accntno = mysqli_real_escape_string($con, $_POST['dd_accntno'] ?? '');
            $dd_banknm = mysqli_real_escape_string($con, $_POST['dd_banknm'] ?? '');
            $dd_bnkifsc = mysqli_real_escape_string($con, $_POST['dd_bnkifsc'] ?? '');
            $dd_ciforcrno = mysqli_real_escape_string($con, $_POST['dd_ciforcrno'] ?? '');

            // File upload handling Ã¢â‚¬â€ merge existing with new
            $oldattachment = isset($_POST['attchfile']) ? implode(',', array_filter((array)$_POST['attchfile'])) : '';
            $uploadDir = "uploads/ddpayment/";
            $uploadedFiles = [];

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!empty($_FILES['attach']['name'][0])) {
                $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
                foreach ($_FILES["attach"]["tmp_name"] as $key => $tmp_name) {
                    $fileName = basename($_FILES["attach"]["name"][$key]);
                    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                    if (in_array(strtolower($fileExt), $allowed_extensions)) {
                        $newFileName = time() . rand(1000, 9999) . "." . $fileExt;
                        $filePath = $uploadDir . $newFileName;
                        if (move_uploaded_file($tmp_name, $filePath)) {
                            $uploadedFiles[] = $newFileName;
                        }
                    }
                }
            }

            $allFiles = array_filter(array_merge(
                array_filter(explode(',', $oldattachment)),
                $uploadedFiles
            ));
            $attachment = implode(",", $allFiles);

            // Update fin_payment_request_dd
            $ddupqr = mysqli_query($con, "UPDATE `fin_payment_request_dd` SET
                        `organization_name`='$organization_name',
                        `dd_head`='$dd_head',
                        `beneficiary_name`='$beneficiary_name',
                        `project`='$project',
                        `sub_project`='$sub_project',
                        `amount`='$amount',
                        `payable_branch`='$payable_branch',
                        `remark`='$remark',
                        `attachment`='$attachment',
                        `prj_value_amnt`='$prj_value_amnt',
                        `prj_credit_lmt_amnt`='$prj_credit_lmt_amnt',
                        `prj_drCr_blnc_amnt`='$prj_drCr_blnc_amnt',
                        `prj_inprcs_amnt`='$prj_inprcs_amnt',
                        `prj_blnc_amnt`='$prj_blnc_amnt',
                        `dd_accntno`='$dd_accntno',
                        `dd_banknm`='$dd_banknm',
                        `dd_bnkifsc`='$dd_bnkifsc',
                        `dd_ciforcrno`='$dd_ciforcrno'
                        WHERE `payreq_id`='$id'");

            if ($ddupqr) {
                // Update fin_dd_pay_request
                mysqli_query($con, "UPDATE `fin_dd_pay_request` SET
                              `organisation_id`='$organization_name',
                              `project_id`='$project',
                              `sub_prj`='$sub_project',
                              `payreq_amt`='$amount',
                              `party_name`='$beneficiary_name',
                              `current_aprvl_stage`='0',
                              `payreq_status`='0'
                              WHERE `pay_request_id`='$id'");

                // Fetch pr_num and allpayid for message
                $prqry = mysqli_query($con, "SELECT id, pr_num FROM `fin_dd_pay_request` WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $ddreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                // Mark old approval messages as updated
                mysqli_query($con, "UPDATE `fin_payreq_aprvl_msg` SET `payreq_status`='94' WHERE `payreqid`='$id'");

                // Insert new approval message
                $msg_dd = "DD Req no.: $ddreqnum Has Been Updated Successfully.";
                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`
                              (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,
                               `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`)
                              VALUES ('$id', '$allpayid', '$msg_dd', '0', 'Update and Raised',
                               '0', '$reqbyid', '$payreqdt', '$ipaddress')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if ($insertAprvl) {
                    // Send notification
                    $menu_url = "finance/payment/ddPayment/pending_payment_request_dd.php";
                    $menuid = getMenuById($con, $menu_url);
                    $deptid = getdeptid($con, $reqbyid);
                    $stage_no = 0;
                    $status = 0;
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project, $sub_project, $deptid, $amount, $reqbyid);
                    $notificationmsg = "Payment Request for DD having Request No. " . $ddreqnum . " Amount : RS " . $amount . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $id, "DD", '', '', $employeeid, "finance/Pending_apvl_payReq/DD_pending_apvl/DD_payRequest.php", '');

                    // Store activity
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "DD";
                    $sts_dtls = "Update";
                    $module_dtls = "finance/payment/ddPayment/dd_view.php?id=" . $id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                    echo "<script>
                        alert('Payment Request for DD Updated Successfully!');
                        window.location.href='" . SITE_URL . "/basic/finance/payment/ddPayment/my_payment_request_dd.php';
                    </script>";
                }
            }
        }
        //////////////////////////// End of Update of DD ////////////////////////////
        
                else if ($payreqfor == "Security") {
            $reqbyid = $_SESSION['ERP_SESS_ID'];
            $payreqdt = date('Y-m-d H:i:s');
            $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
            $prtclr = mysqli_real_escape_string($con, $_POST['prtclr']);
            $reqst_amt = mysqli_real_escape_string($con, $_POST['req_amnt']);
            $req_msg = mysqli_real_escape_string($con, $_POST['reqmsg']);
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
            $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
            $orgnstn = mysqli_real_escape_string($con, $_POST['orgnstn']);
            if ($prjid == '186') {
                $orgnstn = 4;
            }
            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $res_person = mysqli_real_escape_string($con, $_POST['res_person']);
            $pfr_comp_time = $_POST['pfr_comp_time'];


            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);

            //10.04.2026
            $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
            $SprjCrL = mysqli_real_escape_string($con, $_POST['SprjCrL']);
            $SprjCrLId = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
            $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
            $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
            $subprj_Incvalue = str_replace(',', '', $_POST['subprj_Incvalue']);
            //end 
            if ($reqst_amt > $subprj_Incvalue) {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) exceeds the balance amount ($subprj_Incvalue). ";
            } else {
                $validation_msg = "While the request processed the requested amount ($reqst_amt) does not exceed the balance amount ($subprj_Incvalue). ";
            }

            $reqmsg = $req_msg . ' | ' . $validation_msg;

            $oldattachemnt = isset($_POST['attchfile']) ? (array) $_POST['attchfile'] : [];
            $errors = [];
            $uploaded_files = [];

            $file_names = $_FILES['attach']['name'];
            $file_sizes = $_FILES['attach']['size'];
            $file_tmps  = $_FILES['attach']['tmp_name'];

            $allowed_extensions = array("jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv");
            $upload_dir = "uploads/otherpayment/";
            $max_file_size = 2 * 1024 * 1024; // 2 MB

            foreach ($file_names as $key => $file_name) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $file_size = $file_sizes[$key];
                $file_tmp  = $file_tmps[$key];

                // Check file extension
                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = "Extension not allowed for file $file_name. Allowed: " . implode(', ', $allowed_extensions);
                    continue;
                }

                // Check file size
                if ($file_size > $max_file_size) {
                    $errors[] = "File size must be less than or equal to 2 MB for file $file_name.";
                    continue;
                }

                // Rename file

                $timestamp = date("Ymd_His");
                $new_file_name = $timestamp . "_$key." . $file_ext;
                $upload_path = $upload_dir . $new_file_name;

                // Attempt to upload file
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $uploaded_files[] = $upload_path;
                } else {
                    $errors[] = "Error uploading file $file_name.";
                }
            }

            // Proceed only if no errors
            if (empty($errors)) {
                $combined_files = array_merge($oldattachemnt, $uploaded_files);
                $attachment_paths3 = implode(",", $combined_files);

                $update_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                $result = mysqli_query($con, $update_query);

                if ($result) {
                    echo "Files uploaded successfully!";
                } else {
                    echo "Error updating the database.";

                    // Revert to old attachments on failure
                    $attachment_paths3 = implode(",", $oldattachemnt);
                    $revert_query = "UPDATE fin_payment_request_others SET attachments='$attachment_paths3' WHERE `payreq_id`='$id'";
                    mysqli_query($con, $revert_query);
                }
            } else {
                // Display errors
                foreach ($errors as $error) {
                    echo "<p style='color:red;'>$error</p>";
                }
            }

            $clnupqr = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `othrhead`='$othrhead', `prjid`='$prjid', `subprj_id`='$subprj_id',`prtclr`='$prtclr', `reqst_amt`='$reqst_amt',`res_person`='$res_person',`pfr_comp_time`='$pfr_comp_time', `reqmsg`='$reqmsg',`beneficiary_details`='$bank_str',`subprj_value` = '$subprj_value' ,`SprjCrL` = '$SprjCrL' ,`SprjCrLId` = '$SprjCrLId',`sprjDRCRbalance` =  '$sprjDRCRbalance',`totInprcesAmntSubprjwise` = '$totInprcesAmntSubprjwise' ,`subprj_Incvalue` = '$subprj_Incvalue' WHERE `payreq_id`='$id'");

            if ($clnupqr) {
                $updateaprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$orgnstn', `party_name`='$prtclr',`project_id`='$prjid',`sub_prj`='$subprj_id',`payreq_amt`='$reqst_amt',`current_aprvl_stage`='0',`payreq_status`='0',`emergency_pay`='$emergency_pay' WHERE `pay_request_id`='$id'");

                $prqry = mysqli_query($con, "SELECT id,pr_num FROM fin_all_pay_request WHERE `pay_request_id`='$id'");
                $prfetch = mysqli_fetch_object($prqry);
                $othersreqnum = $prfetch->pr_num;
                $allpayid = $prfetch->id;

                $msg_collec = "Others (Security) Req no.: $othersreqnum Has Been Updated Successfully.";
                
                $expnmsg_sql =  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`,`group_id`) VALUES ('$id', '$allpayid', '$reqmsg', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress','1')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);



                if ($insertAprvl) {
                    //echo "1";
                    /* Notification */
                    $deptid = getdeptid($con, $reqbyid);
                    $url = 'finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = 0;
                    $status = 0;
                    //$employeeid = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $reqst_amt, $reqbyid);
                    $employeeid = "";
                    $last_id = $id;
                    $notificationmsg = "Payment Request for Others (Security) having Request No. "  . $othersreqnum . " Amount : RS " . $rqst_amnt . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                    sendWfnotification($con, $notificationmsg, $last_id, "Security", '', '', $employeeid, "finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php", '');
                    /* Notification */
                    $module = "Finance";
                    $sub_module = "Payment";
                    $sub_sub_module = "Payment Approvals";
                    $sub_sub_sub_module = "Security";
                    $sts_dtls = "Update"; // put action status details 
                    $module_dtls = "finance/payment/securityPayment/securitypayreq_view.php?id=" . $id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                    echo "<script>
                            alert('Payment Request for Others (Security) Updated Successfully!');
                            window.location.href = '../payment/mngmypayreq.php';
                        </script>";
                }
            }
        }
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
                            <!--Sreedhar added form id Please don't remove 30-10-2026-->
                            <form name="form" method="post" class="forms-sample" id="request_form" enctype="multipart/form-data">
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
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <fieldset disabled>
                                        <div class="form-group">
                                            <label for="empcode">Employee Code</label>
                                            <?php
                                            $eqr = mysqli_query($con, "SELECT `emp_cre_id` FROM `hr_assign_department` WHERE `empname_id`='$_SESSION[ERP_SESS_ID]'");
                                            if (mysqli_num_rows($eqr) > 0) {
                                                $fthecd = mysqli_fetch_object($eqr);
                                                $ecd = $fthecd->emp_cre_id;
                                            } else {
                                                $ecd = 'NA';
                                            }
                                            ?>
                                            <input type="text" class="form-control" name="empcode" id="empcode" value="<?php if (isset($_GET['id'])) {
                                                                                                                            echo $row->empcode;
                                                                                                                        } else {
                                                                                                                            echo $ecd;
                                                                                                                        } ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Request For</label>
                                        <select class="form-control" name="payreqfor" id="payreqfor">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo "<option value='$row->payreqfor'>" . $row->payreqfor . "</option>";
                                            } else {
                                            ?>
                                                <option value="">--- Select Payment Request For ---</option>
                                                <option value="Rent2">New Rent sp</option>
                                                <option value="ARent">Advance Rent</option> 
                                                <?php
                                                $supplier = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Supplier'); // get supplier id
                                                $str = str_replace(' ', '', $supplier);
                                                $array = explode(',', $str);
                                                $supID = array_map('trim', $array);

                                                $vender = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Vendor'); // get Vendor id
                                                $vstr = str_replace(' ', '', $vender);
                                                $varray = explode(',', $vstr);
                                                $venID = array_map('trim', $varray);

                                                $transport = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Transporter'); // get transport id
                                                $tstr = str_replace(' ', '', $transport);
                                                $tarray = explode(',', $tstr);
                                                $transportID = array_map('trim', $tarray);

                                                $gst = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'GST'); // get gst id
                                                $gstr = str_replace(' ', '', $gst);
                                                $garray = explode(',', $gstr);
                                                $gstID = array_map('trim', $garray);

                                                $withdraw = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Withdraw'); // get Withdraw id
                                                $wstr = str_replace(' ', '', $withdraw);
                                                $warray = explode(',', $wstr);
                                                $withdrawID = array_map('trim', $warray);

                                                $collection = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Collection'); // get gst id
                                                $collectionr = str_replace(' ', '', $collection);
                                                $colarray = explode(',', $collectionr);
                                                $collectionID = array_map('trim', $colarray);

                                                $rent = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Rent'); // get gst id
                                                $rentr = str_replace(' ', '', $rent);
                                                $rarray = explode(',', $rentr);
                                                $rentID = array_map('trim', $rarray);

                                                $others = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Others'); // get gst id
                                                $othersr = str_replace(' ', '', $others);
                                                $oarray = explode(',', $othersr);
                                                $otherID = array_map('trim', $oarray);

                                                $optrpy = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'optrpy'); // get gst id
                                                $optr = str_replace(' ', '', $optrpy);
                                                $oparray = explode(',', $optr);
                                                $op = array_map('trim', $oparray);

                                                $charity = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'charity'); // get gst id
                                                $charityr = str_replace(' ', '', $charity);
                                                $charray = explode(',', $charityr);
                                                $chID = array_map('trim', $charray);
                                                
                                                $security = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Security'); // get gst id
                                                $securityr = str_replace(' ', '', $security);
                                                $securay = explode(',', $securityr);
                                                $securityID = array_map('trim', $securay);
                                                
                                                
                                                if (in_array($_SESSION['ERP_SESS_ID'], $supID)) { ?>
                                                    <option value="Supplier">Supplier</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $venID)) { ?>
                                                    <option value="Vendor">Vendor</option>
                                                    <option value="TestVendor">Test Vendor</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $transportID)) { ?>
                                                    <option value="Transporter">Transporter</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $gstID)) { ?>
                                                    <option value="GST">GST</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $withdrawID)) { ?>
                                                    <option value="Withdraw">Withdraw</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $collectionID)) { ?>
                                                    <option value="Collection">Collection</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $rentID)) { ?>
                                                    <option value="Rent">Rent</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $otherID)) { ?>
                                                    <option value="Others">Others</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $op)) { ?>
                                                    <option value="optrpy">Operator</option>
                                                <?php }
                                                if (in_array($_SESSION['ERP_SESS_ID'], $chID)) { ?>
                                                    <option value="charity">Charity</option>
                                                <?php }                                                 
                                                if (in_array($_SESSION['ERP_SESS_ID'], $securityID)) { ?>
                                                    <option value="Security">Security</option>
                                                <?php } ?>
                                                 <option value="pattycash">Petty Cash</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpayreqfor" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 12px;" id="payreqformsg"></strong>
                                    </div>
                                </div>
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
        if ((trnsctyp == "Vendor")) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/Vendor_payreq.php",
                data: {
                    type: trnsctyp
                },
                type: 'GET',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $('.select2').select2();
                    $("#paysbmt").css('display', 'block'); // Sreedhar 22-12-2023

                }
            });
        } else if ((trnsctyp == "TestVendor")) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/Vendor_payreq.php",
                data: {
                    type: trnsctyp
                },
                type: 'GET',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $('.select2').select2();
                    $("#paysbmt").css('display', 'block'); // Sreedhar 22-12-2023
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
        } else if (trnsctyp == 'Transporter') {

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

        } else if (trnsctyp == 'GST') {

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

        } else if (trnsctyp == 'Withdraw') {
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
        } else if (trnsctyp == 'Collection') {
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
        } else if (trnsctyp == 'Rent2') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/NewrentPayment/Newrent_payreq.php",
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
        } else if (trnsctyp == 'ARent') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/AdvanceRentPayment/AdvanceRent_payreq.php",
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
        } else if (trnsctyp == 'Others') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/other_payreq.php",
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
        } else if (trnsctyp == 'charity') {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/CharityPayReq/CharityPayReq.php",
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
        } else if (trnsctyp == 'internal_fund_ransfer') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/form.php",
                data: {
                    type: trnsctyp
                },
                success: function(response) {
                    var resp = $.trim(response);
                    $("#showForm").html(resp);
                    $("#paysbmt").css('display', 'block');
                    // Initialize Select2 again for the new elements
                    if ($.fn.select2) {
                        $("#showForm").find(".select2").select2({
                            width: '100%'
                        });
                    }
                }
            });

        } else if (trnsctyp == 'pattycash') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/patty_cash_request_raise.php",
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
                    $("#paysbmt").show(); // Show the submit button
                    $('.select2').select2(); // initialize select2
                }
            });

        } else if (trnsctyp == 'Security') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/securityPayment/security_payreq.php",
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
        } else {
            $("#showForm").html('');
            $("#paysbmt").css('display', 'none');
        }
    }
</script>
<?php if (isset($_GET['id'])) : ?>
    <script type="text/javascript">
        $(document).ready(function() {
            showPayReqForms();
        });
    </script>


    <!-- ----------Modified by Sreedhar Panigrahi  -->


    <!-- End of Sreedhar panigrahi modified -->
<?php endif; ?>