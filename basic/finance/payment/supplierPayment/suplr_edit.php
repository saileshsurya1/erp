<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('payfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
require_once('../../../new_header.php');
?>

<?php
if (isset($_POST['uppaysbmt'])) // Update query
{
    $splr_id = $_GET['id'];
    $reqbyid = $_SESSION['ERP_SESS_ID'];
    $reqby = $_SESSION['ERP_SESS_FULLNAME'];
    $empcode = mysqli_real_escape_string($con, $_POST['empcode']);
    $payreqdt = date('Y-m-d H:i:s');
    $payreqfor = mysqli_real_escape_string($con, $_POST['payreqfor']);

    $up = mysqli_query($con, "UPDATE `fin_payment_request` SET `payreqfor`='$payreqfor' WHERE `id`='$splr_id'");

    if ($up) {
        //////////////////////////// Start of Update of Supplier Details ////////////////////////////
        if ($payreqfor == "Supplier") {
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

            $ipaddress = $_SERVER['REMOTE_ADDR'];
            $bankdetails_arr = array("acc_type" => $_POST['acc_type'], "acc_number" => $_POST['acc_number'], "bnk_name" => $_POST['bnk_name'], "bnk_ifsc" => $_POST['bnk_ifsc'], "bnk_brnc" => $_POST['bnk_brnc']);
            $bank_str = serialize($bankdetails_arr);
            // Santosh 04-09-2026
            mysqli_begin_transaction($con);

            try {

                // Deleting previous records from foreign key connected tables
                $delete_supplier = mysqli_query($con, "DELETE FROM `fin_payment_request_supplier` WHERE `payreq_id`='$splr_id'");
                if (!$delete_supplier) {
                    throw new Exception("Delete Supplier Record Failed");
                }

                $delete_supplier_pr = mysqli_query($con, "DELETE FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$splr_id'");
                if (!$delete_supplier_pr) {
                    throw new Exception("Delete Supplier PR Records Failed");
                }

                $delete_supplier_transport = mysqli_query($con, "DELETE FROM `fin_payment_request_supplier_transport` WHERE `payreq_id`='$splr_id'");
                if (!$delete_supplier_transport) {
                    throw new Exception("Delete Supplier Transportation Records Failed");
                }

                //$delete_supplier_allPayreq = mysqli_query($con, "DELETE FROM `fin_all_pay_request` WHERE `pay_request_id`='$splr_id'");

                // Santosh 14-07-2026
                $currency     = mysqli_real_escape_string($con, $_POST['currency']);
                $exchangerate = mysqli_real_escape_string($con, !empty($_POST['exchangerate']) ? $_POST['exchangerate'] : '1');
                $po_balance   = mysqli_real_escape_string($con, $_POST['po_balance']);

                if (empty($currency)) {
                    throw new Exception("Currency cannot be empty.");
                }

                $splrinqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier` (`payreq_id`, `splrnm`, `dcbal`, `crlim`, `prjctnm`,`sprjctnm`,`prj_id`,`sprj_id`,`prj_value_amnt`,`prj_credit_lmt_amnt`,`prj_drCr_blnc_amnt`,`prj_inprcs_amnt`,`prj_blnc_amnt`, `po_num`, `podt`, `poamt`,`currency_cd`,`ex_rate`,`po_balance`,`lcamt`,`chequeamt`,`creditamt`, `trnsprtamt`, `inspcamt`, `total_pramt`, `ttl_reqamt`, `ttl_paid_amt`, `ttl_balance`, `ttl_trns_amt`,`po_paid`,`po_inprocess`,`balance`,`po_req_amnt`,`inprocessAmntS`,`balnceAmntSuplr`, `final_req_amt`, `reqmsg`, `status`,`beneficiary_details`) VALUES ('$splr_id', '$splrnm', '$dcbal', '$crlim', '$prjctnm','$sprjctnm','$project_id','$subproject_id','$subprj_value','$SprjCrL','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue_SW', '$po_num', '$podt', '$poamt','$currency','$exchangerate','$po_balance','$lcamt','$chequeamt','$creditamt', '$trnsprtamt', '$inspcamt', '$total_pramt', '$ttl_reqamt', '$ttl_paid_amt', '$ttl_balance', '$ttl_trns_amt','$po_paid','$po_inprocess','$balance','$po_req_amnt','$inprocessAmntS','$balance_amount', '$final_req_amt', '$reqmsg', '1','$bank_str')");

                if (!$splrinqr) {
                    throw new Exception("Supplier Insert Failed");
                }

                $last_splr_req_id = mysqli_insert_id($con);

                $sprqr = mysqli_query($con, "SELECT `sreqnum` FROM `fin_payment_request_supplier_pr` ORDER BY `id` DESC LIMIT 1");
                if (!$sprqr) {
                    throw new Exception("Get Supplier PR Number Failed");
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
                 * Santosh 03-09-2026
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
                        // Santosh
                        $req_amt += (float) $reqamt;

                        $prinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_pr` (`payreq_id`, `splr_req_id`, `sreqnum`, `po_num`, `prnum`, `subprj`, `subprjid`, `bmsnm`, `pramt`, `reqamt`,`process_amt`, `paid_amt`, `remain_bal`) VALUES ('$splr_id', '$last_splr_req_id', '$sreqnum', '$po_num', '$prnum', '$subprj', '$subprjid', '$bmsnm', '$pramt', '$reqamt','$pr_process_amt', '$paid_amt', '$remain_bal')");

                        if (!$prinsqr) {
                            throw new Exception("PR Insert Failed at Iteration " . ($i + 1));
                        }

                        $rnums[] = $sreqnum;
                        $sbprjs[] = $subprj;
                        $tbms[] = $bmsnm;

                        $snmbr++;
                    } else {
                    }
                }

                // Santosh | 04-09-2026
                $updateReqAmt = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `req_amt` = '$req_amt' WHERE `id` = '$last_splr_req_id'");

                if (!$updateReqAmt) {
                    throw new Exception("Request Amount UPDATE failed | Error");
                }

                // Transportation Details Insertion
                $stprqr = mysqli_query($con, "SELECT `streqnum` FROM `fin_payment_request_supplier_transport` ORDER BY `id` DESC LIMIT 1");
                if (!$stprqr) {
                    throw new Exception("Get Transportation Request Number Failed");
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

                        $trnsinsqr = mysqli_query($con, "INSERT INTO `fin_payment_request_supplier_transport` (`payreq_id`, `splr_req_id`, `streqnum`, `trns_rsn`, `trans_req`, `po_num`) VALUES ('$splr_id', '$last_splr_req_id', '$streqnum', '$trns_rsn', '$trans_req', '$po_num')");

                        if (!$trnsinsqr) {
                            throw new Exception("Transportation Insert Failed at Iteration " . ($j + 1));
                        }

                        $streqs[] = $streqnum;
                        $stnmbr++;
                    } else {
                    }
                }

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
                $currency = getDtls($con, 'currency', 'prj_po_order', 'po_no', $po_num); // get organisation id

                $uploadDir = "../uploads/supplierpayment/"; // Directory to store files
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
                } else {
                    // No new file uploaded — keep old attachments
                    if (!empty($_POST['old_attach'])) {
                        // old_attach may come as a single string, so split if needed
                        $uploadedFiles = explode(",", $_POST['old_attach']);
                    }
                }
                // Convert uploaded file names to a comma-separated string
                $attachments = implode(",", $uploadedFiles);

                $last_pr_qry = mysqli_query($con, "SELECT `id`,`pr_num` FROM `fin_all_pay_request` WHERE request_for = 'Supplier' AND pay_request_id = $splr_id ");
                if (!$last_pr_qry) {
                    throw new Exception("Get Existing All Payment Request Failed");
                }

                $get_last_pr = mysqli_fetch_object($last_pr_qry);
                $req_no_suplr = $get_last_pr->pr_num;
                $last_all_pay_id = $get_last_pr->id;

                // if ($last_id_qry && mysqli_num_rows($last_id_qry) >= 1) {
                // $get_last_id = mysqli_fetch_object($last_id_qry);
                // $suplr_id = $get_last_id->id + 1;
                // } else {
                // $suplr_id = 1;
                // }

                // $rand_numb = rand(10, 99); // Random 2-digit number
                // $req_no_suplr = 'SPR/' . $suplr_id . $rand_numb;

                // $saprvlqr = mysqli_query($con, "INSERT INTO `fin_all_pay_request` (`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `payreq_dt`, `request_for`, `rqst_for_form_id`, `party_name`, `order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`, `payreq_status`, `payment_status`, `current_aprvl_stage`, `status`, `currency`,`attachments`) VALUES ('$organisation_id', '$reqbyid', '$mltpr_cnt', '$payreqdt', '$payreqfor', '$last_splr_req_id', '$splrnm', '$prnum','$prjctnm', '$sprjctnm', '$allbms', '$final_req_amt', '', 'Credit', '0', '0', '0', '1', '$currency','$attachments')");

                $saprvlqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `organisation_id` = '$organisation_id', `payreq_by_id` = '$reqbyid', `is_multiple_prnum` = '$mltpr_cnt', `payreq_dt` = '$payreqdt', `request_for` = '$payreqfor', `rqst_for_form_id` = '$last_splr_req_id', `party_name` = '$splrnm', `order_num` = '$prnum', `project_id` = '$prjctnm', `sub_prj` = '$sprjctnm', `bms` = '$allbms', `payreq_amt` = '$final_req_amt', `amt_range_id` = '', `amt_type` = 'Credit', `payreq_status` = '0', `payment_status` = '0', `current_aprvl_stage` = '0', `status` = '1', `attachments` = '$attachments' WHERE `pay_request_id` = '$splr_id' AND id = '$last_all_pay_id' ");
                if (!$saprvlqr) {
                    throw new Exception("All Payment Request Update Failed");
                }

                $msg_suplr = "Supplier: $req_no_suplr Has Been Updated Successfully.";

                $expnmsg_sql =  "UPDATE fin_payreq_aprvl_msg SET payreq_status ='94'  WHERE payreqid = '" . $splr_id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                if (!$sql_query5) {
                    throw new Exception("History Approval Status Update Failed");
                }

                $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`, `payreq_status`, `stat_msg_by`, `created_on`, `ipaddress`,`group_id`) VALUES ('$splr_id', '$last_all_pay_id', '$msg_suplr', '0', 'Update and Raised', '0', '$reqbyid', '$payreqdt', '$ipaddress','1')";
                $insertAprvl = mysqli_query($con, $insertAprvlQry);

                if (!$insertAprvl) {
                    throw new Exception("History Approval Message Insert Failed");
                }

                /* Notification */
                $last_hist_all_pay_id = mysqli_insert_id($con);
                $res = mysqli_query($con, "SELECT `id` FROM prj_subproject WHERE pid = '" . $prjctnm . "' ");
                $subprojectdetails = mysqli_fetch_object($res);
                $subprojectid = $subprojectdetails->id; // get subproject id for notification
                $deptid = getdeptid($con, $reqbyid);
                $stage_no = 0;
                $status = 0;
                $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjctnm, $sprjctnm, $deptid, $final_req_amt, $reqbyid);
                $last_id = $last_splr_req_id;
                $notificationmsg = "Payment Request for Supplier having Request Amount: RS $final_req_amt Update By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
                sendWfnotification($con, $notificationmsg, $last_id, "Supplier", '', '', $employeeid, "finance/payapproval_supplier.php", '');
                /* Notification */
                $module = "Finance";
                $sub_module = "Payment";
                $sub_sub_module = "Payment Approvals";
                $sub_sub_sub_module = "Supplier";
                $sts_dtls = "Update"; // put action status details
                $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $splr_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);

                mysqli_commit($con);
                echo '<script>
                            swal({
                                title: "Success!",
                                text: "Payment Request for Supplier Update Successfully",
                                icon: "success",
                                confirmButtonColor: "#077017"
                            }, function () {
                                window.location.replace("../mngmypayreq.php");
                            });
                        </script>';
            } catch (Exception $e) {
                // ================= ROLLBACK =================
                mysqli_rollback($con);
                echo '<script>
                            swal({
                                title: "Error!",
                                text: ' . json_encode($e->getMessage()) . ',
                                icon: "error",
                                confirmButtonColor: "#d33"
                            }, function () {
                                window.location.replace("../mngmypayreq.php");
                            });
                        </script>';
            }
        }
        //////////////////////////// End of Update of Supplier Details ////////////////////////////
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
                                                                                                                            echo $ecd = $fthecd->emp_cre_id;
                                                                                                                        } else {
                                                                                                                            echo $ecd;
                                                                                                                        } ?>" readonly>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Type</label>
                                        <select class="form-control" name="emergency" id="emergency" <?php echo isset($_GET['id']) ? 'style="pointer-events: none; background-color: #e9ecef;"' : '' ?>>
                                            <?php if (isset($_GET['id'])) {
                                                $emerg = $row->emergency_pay;
                                            } else {
                                                $emerg = '';
                                            } ?>
                                            <option value="">---Select---</option>
                                            <option value="0" <?php echo ($emerg == '0') ? 'selected' : ''; ?>>Normal Payment</option>
                                            <option value="1" <?php echo ($emerg == '1') ? 'selected' : ''; ?>>Urgent Payment (Urgent Payment without Credit Limit.)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="payreqfor">Payment Request For</label>
                                        <select class="form-control" name="payreqfor" id="payreqfor">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo "<option value='$row->payreqfor'>" . $row->payreqfor . "</option>";
                                            } else {
                                            ?>
                                                <option value="">--- Select Payment Request For ---</option>
                                                <?php
                                                $supplier = getDtls($con, 'employees', 'fin_payment_access', 'payment', 'Supplier'); // get supplier id
                                                $str = str_replace(' ', '', $supplier);
                                                $array = explode(',', $str);
                                                $supID = array_map('trim', $array);

                                                if (in_array($_SESSION['ERP_SESS_ID'], $supID)) { ?>
                                                    <option value="Supplier">Supplier</option>
                                                <?php } ?>
                                            <?php } ?>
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
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_splr_pymnt.js"></script>
<!-- Form fetching according to the dropdown selection -->
<script>
    function showPayReqForms() {
        var trnsctyp = $("#payreqfor").val();
        if (trnsctyp == 'Supplier') { //-added by puja 02-08-2024 start

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_payreq_edit.php",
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

        } //-added by puja 02-08-2024 end

    }
</script>
<?php if (isset($_GET['id'])) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            showPayReqForms();
        });
    </script>
<?php } ?>
<!-- End of form fetching according to the dropdown selection -->