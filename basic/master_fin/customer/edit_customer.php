<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');
include_once("../../erp_reports/all_activity/function.php");

$id = $_GET['id'];
$fetch = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`=" . $id);
$row = mysqli_fetch_object($fetch);

if (isset($_POST['upcstmrsbmt'])) // Update query
{
    $fincust_id = $_GET['id'];
    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);
    $salutation = mysqli_real_escape_string($con, $_POST['salutation']);
    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
    $prmcontnm = $salutation . " " . $prmcontact;
    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);
    if ($taxprefer == "Taxable") {
        $exmrsn = '';
    } else {
        $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    }
    $opnbal = '0.00';
    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
    $contsalute = mysqli_real_escape_string($con, $_POST['contsalute']);
    $contnm = mysqli_real_escape_string($con, $_POST['contnm']);
    $conprsnm = $contsalute . " " . $contnm;
    $contmail = mysqli_real_escape_string($con, $_POST['contmail']);
    $contphn = mysqli_real_escape_string($con, $_POST['contphn']);
    $contmob = mysqli_real_escape_string($con, $_POST['contmob']);

    // if ($_FILES['gstin_attach']['name'] != '') {
    //     $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
    //     $gstin_attach = time() . rand(1000, 9999) . '.' . $extq;
    //     $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], '../customer_attach/' . $gstin_attach);
    // } else {
    //     $gstin_attach = '';
    // }
    // if ($_FILES['pan_attach']['name'] != '') {
    //     $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
    //     $pan_attach = time() . rand(1000, 9999) . '.' . $extn;
    //     $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], '../customer_attach/' . $pan_attach);
    // } else {
    //     $pan_attach = '';
    // }

    $pan_or_tan_prefer = mysqli_real_escape_string($con, $_POST['pan_or_tan_prefer']);
    if (strtolower($pan_or_tan_prefer) == "tan") {
        $pan_or_tan_prefer = '1';
    } else {
        $pan_or_tan_prefer = '0';
    }

    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $tan = mysqli_real_escape_string($con, $_POST['tan']);
    $other_name = $_POST['other_name'];
    $stage_no = 0;
    $page = "mngcustomer.php";
    $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);
    $cust_status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $url = "master_fin/customer/mngcustomer.php";
    $menuid = getMenuById($con, $url);
    $fetch2 = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`=" . $id);
    $row1 = mysqli_fetch_array($fetch2);
    $gstin_attach = ($_FILES['gstin_attach']['name']) ? $_FILES['gstin_attach']['name'] : $row1['gstin_attach'];
    $pan_attach = ($_FILES['pan_attach']['name']) ? $_FILES['pan_attach']['name'] : $row1['pan_attach'];
    $other_name = $_POST['other_name'];
    $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);
    $othrattach_id = $_POST['othrattach_id'];
    $stage_no = 0;
    $cust_status = 0;
    $hold_days = '0';
    $created_by = $_SESSION['ERP_SESS_ID'];
    $message = "Customer is updated and pending for Approval in your side. ";
    $remark = "Request updated";
    $stage_no = '0';
    $hold_end_date = '0000-00-00';
    $act_status = '0';
    $created_at = date("Y-m-d H:i:s");
    $ip_address = $_SERVER['REMOTE_ADDR'];

    // Transaction method start--------------------------------------------------------
    $uploadedFiles = array();
    $oldFilesToDelete = array();

    mysqli_begin_transaction($con);

    try {
        // GSTIN Attachment
        if (
            isset($_FILES['gstin_attach']) &&
            $_FILES['gstin_attach']['name'] != ''
        ) {
            $uploadResult = uploadCustomerAttachment(
                $_FILES['gstin_attach'],
                __DIR__ . '/../customer_attach/',
                array('jpg', 'jpeg', 'png', 'pdf')
            );

            if (!$uploadResult['status']) {
                throw new Exception(
                    'GSTIN Attachment: ' . $uploadResult['error']
                );
            }

            // New file
            $gstin_attach = $uploadResult['filename'];
            $uploadedFiles[] =
                __DIR__ . '/../customer_attach/' . $gstin_attach;

            if ($row1['gstin_attach'] != '') {
                $oldFilesToDelete[] =
                    __DIR__ . '/../customer_attach/' . $row1['gstin_attach'];
            }
        } else {
            $gstin_attach = $row1['gstin_attach'];
        }

        // PAN/TAN Attachment
        if (
            isset($_FILES['pan_attach']) &&
            $_FILES['pan_attach']['name'] != ''
        ) {

            $uploadResult = uploadCustomerAttachment(
                $_FILES['pan_attach'],
                __DIR__ . '/../customer_attach/',
                array('jpg', 'jpeg', 'png', 'pdf')
            );

            if (!$uploadResult['status']) {
                throw new Exception(
                    'PAN/TAN Attachment: ' . $uploadResult['error']
                );
            }

            // New file
            $pan_attach = $uploadResult['filename'];
            $uploadedFiles[] =
                __DIR__ . '/../customer_attach/' . $pan_attach;

            if ($row1['pan_attach'] != '') {
                $oldFilesToDelete[] =
                    __DIR__ . '/../customer_attach/' . $row1['pan_attach'];
            }
        } else {
            $pan_attach = $row1['pan_attach'];
        }


        $up = "UPDATE `fin_customers` SET `group_type`='$group_type',`group_subtype`='$group_subtype',`cstmrtype`='$cstmrtype', `prmcontnm`='$prmcontnm', `companynm`='$companynm', `cusmail`='$cusmail', `workph`='$workph', `mobileno`='$mobileno', `dsgntn`='$dsgntn', `dprtmnt`='$dprtmnt', `website`='$website', `gsttreat`='$gsttreat', `gstin`='$gstin', `pan_or_tan_prefer`='$pan_or_tan_prefer', `pan`='$pan', `tan`='$tan', `gstin_attach`='$gstin_attach', `pan_attach`='$pan_attach', `supplyplace`='$supplyplace', `taxprefer`='$taxprefer', `exmrsn`='$exmrsn', `opnbal`='$opnbal', `bilattn`='$bilattn', `bilcntry`='$bilcntry', `biladd`='$biladd', `bilcity`='$bilcity', `bilstate`='$bilstate', `bilzip`='$bilzip', `bilphone`='$bilphone', `bilfax`='$bilfax', `shpattn`='$shpattn', `shpcntry`='$shpcntry', `shpadd`='$shpadd', `shpcity`='$shpcity', `shpstate`='$shpstate', `shpzip`='$shpzip', `shpphone`='$shpphone', `shpfax`='$shpfax', `conprsnm`='$conprsnm', `contmail`='$contmail', `contphn`='$contphn', `contmob`='$contmob', `created_by`='$sessionid', `created_on`='$created_on', `cust_status`='$cust_status', `stage_no`='$stage_no' WHERE `id`=" . $id;
        $upsql = mysqli_query($con, $up);

        if (!$upsql) {
            throw new Exception(
                'Customer update database error: ' . mysqli_error($con)
            );
        }

        $customer_id = mysqli_insert_id($con);
        $updt_history_query = "INSERT INTO `fin_customers_history_details`(`fin_cust_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `ip_address`) VALUES ('$fincust_id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$ip_address')";
        $updt_history_sql = mysqli_query($con, $updt_history_query);

        if (!$updt_history_sql) {
            throw new Exception(
                'Customer history database error: ' . mysqli_error($con)
            );
        }
        if ($upsql && $updt_history_sql) {
            // bank detals
            $accunt_type     = mysqli_real_escape_string($con, $_POST['accunt_type']);
            if ($accunt_type == 'Domestic') {
                $account_no  = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
                $banknm      = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
                $branchnam   = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
                $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
                $swift_code  = '';
            } else {
                $account_no  = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
                $banknm      = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
                $branchnam   = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
                $domtic_ifsc = '';
                $swift_code  = mysqli_real_escape_string($con, $_POST['swift_code']);
            }


            // if (isset($_POST['bnkdtls_attch'])) {
            //     $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME);
            //     $bnkext = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION);
            //     $bnkdtls_attch = $bnkfile . '-' . time() . '.' . $bnkext;
            //     move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], 'Bank_Attach/' . $bnkdtls_attch);
            // } else {
            //     $bnkdtls_attch = $_POST['old_bnkdtls_attch'];
            // }
            // if (isset($_POST['bhimscrnshot_attch'])) {
            //     $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME);
            //     $bhim_ext = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION);
            //     $bhimscrnshot_attch = $bhim_file . '-' . time() . '.' . $bhim_ext;
            //     move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], 'Bank_Attach/' . $bhimscrnshot_attch);
            // } else {
            //     $bhimscrnshot_attch = $_POST['old_bhimscrnshot_attch'];
            // }

            //---CHEQUE BOOK API Attachment
            //if (isset($_POST['chqbook_attch'])) {
            // if (!empty($_FILES['chqbook_attch']['name'])){
            //     $chqbook_file = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_FILENAME);
            //     $chqbook_ext  = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_EXTENSION);
            //     $chqbook_attch_dtls = $chqbook_file . '-' . time() . '.' . $chqbook_ext;
            //     move_uploaded_file($_FILES["chqbook_attch"]["tmp_name"], 'chqbook_attachmnt/' . $chqbook_attch_dtls);
            // } else {
            //     $chqbook_attch_dtls = $_POST['old_chqbook_attch'];
            // }

            // Bank Details Attachment
            if (
                isset($_FILES['bnkdtls_attch']) &&
                $_FILES['bnkdtls_attch']['name'] != ''
            ) {
                $uploadResult = uploadCustomerAttachment(
                    $_FILES['bnkdtls_attch'],
                    __DIR__ . '/Bank_Attach/',
                    array('jpg', 'jpeg', 'png')
                );

                if (!$uploadResult['status']) {
                    throw new Exception(
                        'Bank Details Attachment: ' . $uploadResult['error']
                    );
                }

                $bnkdtls_attch = $uploadResult['filename'];

                $uploadedFiles[] =
                    __DIR__ . '/Bank_Attach/' . $bnkdtls_attch;

                if ($_POST['old_bnkdtls_attch'] != '') {
                    $oldFilesToDelete[] =
                        __DIR__ . '/Bank_Attach/' .
                        $_POST['old_bnkdtls_attch'];
                }
            } else {
                $bnkdtls_attch = $_POST['old_bnkdtls_attch'];
            }

            // BHIM Screenshot Attachment
            if (
                isset($_FILES['bhimscrnshot_attch']) &&
                $_FILES['bhimscrnshot_attch']['name'] != ''
            ) {
                $uploadResult = uploadCustomerAttachment(
                    $_FILES['bhimscrnshot_attch'],
                    __DIR__ . '/Bank_Attach/',
                    array('jpg', 'jpeg', 'png')
                );

                if (!$uploadResult['status']) {
                    throw new Exception(
                        'BHIM Screenshot Attachment: ' . $uploadResult['error']
                    );
                }

                $bhimscrnshot_attch = $uploadResult['filename'];

                $uploadedFiles[] =
                    __DIR__ . '/Bank_Attach/' . $bhimscrnshot_attch;

                if ($_POST['old_bhimscrnshot_attch'] != '') {
                    $oldFilesToDelete[] =
                        __DIR__ . '/Bank_Attach/' .
                        $_POST['old_bhimscrnshot_attch'];
                }
            } else {
                $bhimscrnshot_attch = $_POST['old_bhimscrnshot_attch'];
            }

            //---CHEQUE BOOK  Attachment
            //if (isset($_POST['chqbook_attch'])) {

            if (
                isset($_FILES['chqbook_attch']) &&
                $_FILES['chqbook_attch']['name'] != ''
            ) {
                $uploadResult = uploadCustomerAttachment(
                    $_FILES['chqbook_attch'],
                    __DIR__ . '/chqbook_attachmnt/',
                    array('jpg', 'jpeg', 'png')
                );

                if (!$uploadResult['status']) {
                    throw new Exception(
                        'Cheque Book Attachment: ' . $uploadResult['error']
                    );
                }

                $chqbook_attch_dtls = $uploadResult['filename'];

                $uploadedFiles[] =
                    __DIR__ . '/chqbook_attachmnt/' .
                    $chqbook_attch_dtls;

                if ($_POST['old_chqbook_attch'] != '') {
                    $oldFilesToDelete[] =
                        __DIR__ . '/chqbook_attachmnt/' .
                        $_POST['old_chqbook_attch'];
                }
            } else {
                $chqbook_attch_dtls = $_POST['old_chqbook_attch'];
            }


            $verifyStatus = mysqli_real_escape_string($con, $_POST['apiAttachVerifi']);
            $verifyReason = mysqli_real_escape_string($con, $_POST['apiAttachVerifiMsg']);

            $reqmsg          = mysqli_real_escape_string($con, $_POST['reqmsg']);

            $subtype_query   = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id` = '$group_subtype'");
            $subtype_name    = mysqli_fetch_object($subtype_query);

            if (!$subtype_name) {
                throw new Exception('Subtype details not found.');
            }

            $bank_query = "UPDATE `creditor_bank_details` set `subtype` = '$group_subtype', `subtype_name` ='$subtype_name->subtypenm' , `accunt_type` = '$accunt_type', `account_no` = '$account_no', `banknm` = '$banknm', `branchnam` ='$branchnam' , `domtic_ifsc` ='$domtic_ifsc' , `swift_code` ='$swift_code', `bnkdtls_attch` = '$bnkdtls_attch', `bhimscrnshot_attch` = '$bhimscrnshot_attch', `chqbook_attch`='$chqbook_attch_dtls', `verifyStatus`='$verifyStatus', `verifyReason`='$verifyReason', `reqmsg` = '$reqmsg', `created_by` = '$created_by' WHERE `parent_id` = '$id'";
            $bank_sql = mysqli_query($con, $bank_query);

            if (!$bank_sql) {
                throw new Exception(
                    'Bank details database error: ' . mysqli_error($con)
                );
            }
            //end
            // move_uploaded_file($_FILES['gstin_attach']['tmp_name'], '../customer_attach/' . $gstin_attach);
            // move_uploaded_file($_FILES['pan_attach']['tmp_name'], '../customer_attach/' . $pan_attach);
            foreach ($other_name as $key => $other) {
                if ($other != '') {
                    $othrattachid = $othrattach_id[$key];
                    if ($othrattachid) {
                        $fetch22 = mysqli_query($con, "SELECT `id`,`customer_id`, `document_name`, `doc_attach`, `status` FROM `fin_customer_otherdocs` WHERE `id`=" . $othrattachid);
                        $row12 = mysqli_fetch_array($fetch22);
                        if (!$fetch22) {
                            throw new Exception(
                                'Other Attachment fetch error: ' .
                                    mysqli_error($con)
                            );
                        }
                        $document_name = $other;
                        $doc_attach = ($_FILES['other_attach']['name'][$key]) ? $_FILES['other_attach']['name'][$key] : $row12['doc_attach'];

                        if (
                            isset($_FILES['other_attach']['name'][$key]) &&
                            $_FILES['other_attach']['name'][$key] != ''
                        ) {
                            $otherFile = array(
                                'name' => $_FILES['other_attach']['name'][$key],
                                'type' => $_FILES['other_attach']['type'][$key],
                                'tmp_name' => $_FILES['other_attach']['tmp_name'][$key],
                                'error' => $_FILES['other_attach']['error'][$key],
                                'size' => $_FILES['other_attach']['size'][$key]
                            );

                            $uploadResult = uploadCustomerAttachment(
                                $otherFile,
                                __DIR__ . '/../customer_attach/',
                                array('jpg', 'jpeg', 'png', 'pdf')
                            );

                            if (!$uploadResult['status']) {
                                throw new Exception(
                                    'Other Attachment (' . ($key + 1) . '): ' .
                                        $uploadResult['error']
                                );
                            }

                            $doc_attach = $uploadResult['filename'];

                            $uploadedFiles[] =
                                __DIR__ . '/../customer_attach/' . $doc_attach;

                            if ($row12['doc_attach'] != '') {
                                $oldFilesToDelete[] =
                                    __DIR__ . '/../customer_attach/' .
                                    $row12['doc_attach'];
                            }
                        }

                        $sql_docs = "UPDATE `fin_customer_otherdocs` SET `document_name`='$document_name',`doc_attach`='$doc_attach' WHERE id='$othrattachid'";
                        $sql_docs_result = mysqli_query($con, $sql_docs);
                        if (!$sql_docs_result) {
                            throw new Exception(
                                'Other Attachment database error: ' .
                                    mysqli_error($con)
                            );
                        }
                        // move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], '../customer_attach/' . $doc_attach);
                    } else {
                        $document_name = $other;
                        $doc_attach = $_FILES['other_attach']['name'][$key];
                        if (
                            !isset($_FILES['other_attach']['name'][$key]) ||
                            $_FILES['other_attach']['name'][$key] == ''
                        ) {
                            throw new Exception(
                                'Other Attachment (' . ($key + 1) .
                                    '): Please select a file.'
                            );
                        }

                        $otherFile = array(
                            'name' => $_FILES['other_attach']['name'][$key],
                            'type' => $_FILES['other_attach']['type'][$key],
                            'tmp_name' => $_FILES['other_attach']['tmp_name'][$key],
                            'error' => $_FILES['other_attach']['error'][$key],
                            'size' => $_FILES['other_attach']['size'][$key]
                        );

                        $uploadResult = uploadCustomerAttachment(
                            $otherFile,
                            __DIR__ . '/../customer_attach/',
                            array('jpg', 'jpeg', 'png', 'pdf')
                        );

                        if (!$uploadResult['status']) {
                            throw new Exception(
                                'Other Attachment (' . ($key + 1) . '): ' .
                                    $uploadResult['error']
                            );
                        }

                        $doc_attach = $uploadResult['filename'];

                        $uploadedFiles[] =
                            __DIR__ . '/../customer_attach/' . $doc_attach;
                        $sql_docs = "INSERT INTO `fin_customer_otherdocs` (`customer_id`,`document_name`,`doc_attach`,`status`) VALUES ('$id','$document_name','$doc_attach','1')";
                        $sql_docs_result = mysqli_query($con, $sql_docs);

                        if (!$sql_docs_result) {
                            throw new Exception(
                                'Other Attachment database error: ' .
                                    mysqli_error($con)
                            );
                        }
                        // move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], '../customer_attach/' . $doc_attach);
                    }
                }
            }
            $id = $_GET['id'];
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master_fin/customer/mngcustomer.php";
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $creat_by = '';
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $creat_by);
            $notificationmsg = "New Customer is Updated  by :  " . $created_by . " and pending for Approval. "; //notification msg
            saveNotice($con, $id, "Manage Customer", $req_no, $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);


            // ============ Activity Santosh =============
            $module          = "Master Data";
            $sub_module      = "General";
            $sub_sub_module  = "Manage Customers";
            $sub_sub_module2 = "Update Customer Details";
            $sts_dtls        = "Updated"; // put action status details
            $module_dtls     = "master_fin/customer/vwcustomer.php?id=" . $fincust_id;
            $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            //=========Work Flow Notification============
            mysqli_commit($con);

            foreach ($oldFilesToDelete as $oldFile) {
                if (
                    file_exists($oldFile) &&
                    !in_array($oldFile, $uploadedFiles, true)
                ) {
                    @unlink($oldFile);
                }
            }
            echo "<script>alert('Customer Details Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mngcustomer.php'";
            echo "</script>";
        }
    } catch (Throwable $e) {

        mysqli_rollback($con);

        foreach ($uploadedFiles as $uploadedFile) {
            if (file_exists($uploadedFile)) {
                @unlink($uploadedFile);
            }
        }

        error_log(
            'Customer update attachment/transaction error: ' .
                $e->getMessage()
        );

        $msg = $e->getMessage();
    }
}
?>
<style>
    .required::after {
        content: '*';
        color: red;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 40px;
        /* space for eye icon */
    }

    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
    }

    .toggle-eye:hover {
        color: #000;
    }

    .masked-input {
        -webkit-text-security: disc;
        text-security: disc;
        /* fallback */
    }

    .verify-row {
        transition: all 0.4s ease;
    }

    .verify-row.removing {
        opacity: 0;
        transform: translateX(-20px);
    }

    .badge {
        font-size: 11px;
    }

    .premium-modal {
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    #verifyList {
        margin-top: 10px;
    }

    .verify-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px;
        margin-bottom: 8px;
        border-radius: 6px;
        background: #f8f9fb;
        transition: all 0.3s ease;
    }

    .verify-row.success {
        background: #eafaf1;
    }

    .verify-row.error {
        background: #fdecea;
    }

    .file-name {
        font-weight: 500;
        color: #333;
    }

    .status-label {
        font-weight: 600;
    }

    .status-loading {
        color: #f0ad4e;
    }

    .status-success {
        color: #28a745;
    }

    .status-error {
        color: #dc3545;
    }

    #finalStatus {
        margin-top: 15px;
        font-size: 15px;
        font-weight: 600;
    }
</style>
<title><?php if (isset($_GET['id'])) {
            echo "Update Customer Details";
        } ?> : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <h4 class="text-center fw-bolder">
                                <?php if (isset($_GET['id'])) {
                                    echo "Update Customer Details";
                                } else {
                                    echo "Add Customer Details";
                                } ?>
                            </h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right mt-1">
                            <div class="list_icon text-right mt-1">
                                <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->

                    <!-- /.row -->
                    <?php if (isset($msg)) {
                        echo "<i style=color:#33D15B;>" . $msg . "</i>";
                    } ?>
                    <div class="panel-body p-0">
                        <div class="row">
                            <form name="form" id="customer_form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cstmrtype">Type </label><br>
                                                    <select class="form-control " name="group_type" readonly>
                                                        <?php
                                                        $plcqr = mysqli_query($con, "SELECT `id`,`typenm`,`status` FROM `fin_grouping_type` WHERE `status`='1' and id='5'");
                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            $select = '';
                                                            if ($row->group_type == $fthplc->id) {
                                                                $select = 'selected';
                                                            }
                                                            echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->typenm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cstmrtype" class="required"> SubType</label><br>
                                                    <select class="form-control select2" name="group_subtype" id="group_subtype">
                                                        <option value="">--- Select ---</option>
                                                        <?php
                                                        $plcqr = mysqli_query($con, "SELECT `id`,`undergrp`,`grptypnm`,`status`,`subtypenm` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            if ($row->group_subtype == $fthplc->id) {
                                                                $select = 'selected';
                                                            } else {
                                                                $select = '';
                                                            }
                                                            echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errorgroup_subtype" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="group_subtypemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cstmrtype">Customer Type</label><br>
                                                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Business" <?php
                                                                                                                            if (isset($_GET['id'])) {
                                                                                                                                if ($row->cstmrtype == "Business") {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            } else {
                                                                                                                                echo "checked";
                                                                                                                            }
                                                                                                                            ?>> Business &nbsp; &nbsp;
                                                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual" <?php
                                                                                                                            if (isset($_GET['id'])) {
                                                                                                                                if ($row->cstmrtype == "Individual") {
                                                                                                                                    echo "checked";
                                                                                                                                }
                                                                                                                            }
                                                                                                                            ?>> Individual
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="companynm" class="required">Company Name</label><br>
                                                    <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->companynm;
                                                                                                                                    } ?>" placeholder="Name of The Company" autocomplete="off">
                                                    <div class="col-md-12" id="errorcompanynm" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="companynmmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="prmcontact" class="required">Primary Contact</label><br>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $contnm = $row->prmcontnm;
                                                        $fnm = explode(". ", $contnm);
                                                    }
                                                    ?>
                                                    <select class="form-control select2" name="salutation" id="salutation">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            echo "<option value='" . $fnm[0] . "." . "'>" . $fnm[0] . "." . "</option>";
                                                        }
                                                        $master_type = "SALUTATION";
                                                        $saluation_sql = getmaster_typedetails($con, $master_type);

                                                        while ($saluation_res = mysqli_fetch_array($saluation_sql)) { ?>
                                                            <option value="<?php echo $saluation_res['mstr_type_value']; ?>"><?php echo $saluation_res['mstr_type_value']; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errorsalutation" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="salutationmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-0 mt-3">
                                                    <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                            echo $row->prmcontnm;
                                                                                                                                                                        } ?>" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errorprmcontact" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 10px;" id="prmcontactmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="cusmail" class="required">Customer Email</label><br>
                                                    <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->cusmail;
                                                                                                                                } ?>" placeholder="Mail ID of The Customer" autocomplete="off">
                                                    <div class="col-md-12" id="errorcusmail" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="cusmailmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cusphone" class="required">Customer Phone</label><br>
                                                    <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->workph;
                                                                                                                                } ?>" placeholder="Work Phone" autocomplete="off">
                                                    <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cusphone">Additional Phone</label><br>

                                                    <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->mobileno;
                                                                                                                                    } ?>" placeholder="Mobile" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dsgntn" class="required">Designation</label><br>
                                                    <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->dsgntn;
                                                                                                                                } ?>" placeholder="Mention Designation" autocomplete="off">
                                                    <div class="col-md-12" id="errordsgntn" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="dsgntnmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dprtmnt" class="required">Department</label><br>
                                                    <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->dprtmnt;
                                                                                                                                } ?>" placeholder="Department Name" autocomplete="off">
                                                    <div class="col-md-12" id="errordprtmnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="dprtmntmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="website">Website</label><br>
                                                    <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->website;
                                                                                                                                } ?>" placeholder="www.websitename.com" autocomplete="off">
                                                    <div class="col-md-12" id="errorwebsite" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="websitemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row" style="margin-top: 10px;">
                                        <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12">
                                            <!-- /.panel-heading -->
                                            <!-- Nav tabs -->
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                                                <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                                                <li><a href="#bank" data-toggle="tab">Bank Details</a></li>
                                            </ul>
                                            <!-- Tab panes -->
                                            <div class="tab-content">
                                                <div class="tab-pane fade in active" id="othrdtls">
                                                    <div class="othrcontent" style="margin-top: 10px;">
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="gsttreat" class="required">GST Treatment</label><br>
                                                                <select class="form-control select2" name="gsttreat" id="gsttreat">
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                                                                    }
                                                                    $master_type = "GSTTREATMENT";
                                                                    $gsttreat_sql = getmaster_typedetails($con, $master_type);
                                                                    while ($gsttreat_res = mysqli_fetch_array($gsttreat_sql)) { ?>
                                                                        <option value="<?php echo $gsttreat_res['mstr_type_value']; ?>"><?php echo $gsttreat_res['mstr_type_value']; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorgsttreat" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gsttreatmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="supplyplace" class="required">Place Of Supply</label><br>
                                                                <select class="form-control select2" name="supplyplace" id="supplyplace">
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        $stid = $row->supplyplace;
                                                                        $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                                                                        $fthst = mysqli_fetch_object($splyqr);
                                                                        echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                    <option value="">--- Select ---</option>
                                                                    <?php
                                                                    $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                        echo "<option value='" . $fthplc->id . "'>" . $fthplc->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorsupplyplace" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="supplyplacemsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="taxprefer">Tax Preference</label><br>
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" <?php
                                                                                                                                    if (isset($_GET['id'])) {
                                                                                                                                        if ($row->taxprefer == "Taxable") {
                                                                                                                                            echo "checked";
                                                                                                                                        }
                                                                                                                                    }
                                                                                                                                    ?>> Taxable &nbsp; &nbsp;
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt" <?php
                                                                                                                                        if (isset($_GET['id'])) {
                                                                                                                                            if ($row->taxprefer == "Tax Exempt") {
                                                                                                                                                echo "checked";
                                                                                                                                            }
                                                                                                                                        } else {
                                                                                                                                            echo "checked";
                                                                                                                                        }
                                                                                                                                        ?>> Tax Exempt
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showReason" value="
                                                                                                                                        <?php
                                                                                                                                        if (isset($_GET['id'])) {
                                                                                                                                            if ($row->taxprefer == "Taxable") {
                                                                                                                                                echo "display: none;";
                                                                                                                                            }
                                                                                                                                        } else {
                                                                                                                                            echo "display: none;";
                                                                                                                                        }
                                                                                                                                        ?>">
                                                            <div class="form-group">
                                                                <label for="exmrsn" class="required">Exemption Reason</label><br>
                                                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $row->exmrsn;
                                                                                                                                            } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                                                                <div class="col-md-12" id="errorexmrsn" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="exmrsnmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="gstin">GSTIN / UIN</label><br>
                                                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) {
                                                                                                                                            echo $row->gstin;
                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                <input type="hidden" name="gstinval" id="gstinval" value="">
                                                                <div class="col-md-12" id="errorgstinval" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gstinvalmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="gstin_attach">GSTIN Attachment</label><br>
                                                                <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->gstin_attach;
                                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                <?php if (isset($_GET['id'])) { ?>
                                                                    <br>
                                                                    <span><a href="../customer_attach/<?php echo $row->gstin_attach;  ?>" target="_blank"><?php echo $row->gstin_attach;  ?></a></span>
                                                                <?php } ?>
                                                                <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.Only Pdf File size must be less than 3 MB.</span>
                                                                <div class="col-md-12" id="errorgstinattach" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gstinmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="pan_or_tan_prefer">PAN/TAN Preference</label><br>
                                                                <input type="hidden" id="getradiopantanval" value="0">
                                                                <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Pan" <?php if (isset($_GET['id'])) {
                                                                                                                                                    if ($row->pan_or_tan_prefer == "0") {
                                                                                                                                                        echo "checked";
                                                                                                                                                    }
                                                                                                                                                } else {
                                                                                                                                                    echo "checked";
                                                                                                                                                } ?>> Pan &nbsp; &nbsp;
                                                                <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Tan" <?php if (isset($_GET['id'])) {
                                                                                                                                                    if ($row->pan_or_tan_prefer == "1") {
                                                                                                                                                        echo "checked";
                                                                                                                                                    }
                                                                                                                                                } else {
                                                                                                                                                    echo "checked";
                                                                                                                                                } ?>> Tan
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showpan" style="display: none;">
                                                            <div class="form-group">
                                                                <label for="pan">PAN</label><br>
                                                                <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->pan;
                                                                                                                                    } ?>" placeholder="Provide PAN" autocomplete="off">
                                                                <input type="hidden" name="gstinval" id="gstinval" value="">
                                                                <div class="col-md-12" id="errorpan" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="panmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showtan" style="display: none;">
                                                            <div class="form-group">
                                                                <label for="gstin">TAN</label><br>
                                                                <input type="text" class="form-control" name="tan" id="tan" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->tan;
                                                                                                                                    } ?>" placeholder="Provide TAN" autocomplete="off">
                                                                <input type="hidden" name="tanval" id="tanval" value="">
                                                                <div class="col-md-12" id="errortan" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="tanmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label for="pan_attach">Pan Attachment</label><br>
                                                                <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->pan_attach;
                                                                                                                                                    } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                <?php if (isset($_GET['id'])) { ?>
                                                                    <br>
                                                                    <span><a href="../customer_attach/<?php echo $row->pan_attach;  ?>" target="_blank"><?php echo $row->pan_attach;  ?></a></span>
                                                                <?php } ?>
                                                                 <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.Only Pdf File size must be less than 3 MB.</span>
                                                                <div class="col-md-12" id="errorpan_attach" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="pan_tan_attachmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="input_fields_wrap">
                                                            <div class="col-lg-12">
                                                                <?php if (isset($_GET['id'])) {
                                                                    $attachother = mysqli_query($con, "SELECT * FROM `fin_customer_otherdocs` WHERE `status`='1' and customer_id='" . $_GET['id'] . "'");
                                                                    while ($fthother = mysqli_fetch_object($attachother)) {
                                                                ?>
                                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                            <div class="form-group">
                                                                                <label for="other_name">Other</label><br>
                                                                                <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $fthother->document_name;
                                                                                                                                                                    } ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                            <div class="form-group">
                                                                                <label for="other_attach">Other Attachment</label><br>
                                                                                <input type="file" class="form-control" name="other_attach[]" id="other_attach" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                            echo $fthother->doc_attach;
                                                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                                <?php if (isset($_GET['id'])) { ?>
                                                                                    <br>
                                                                                    <span><a href="../customer_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"><?php echo $fthother->doc_attach;  ?></a></span>
                                                                                <?php } ?>
                                                                                 <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed. Only Pdf File size must be less than 3 MB.</span> 
                                                                                <input type="hidden" name="othrattach_id[]" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $fthother->id;
                                                                                                                                    } ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="clearfix"></div>
                                                                    <?php }
                                                                    $k = 1;
                                                                    while ($fthother = mysqli_fetch_object($attachother)) { ?>
                                                                        <div class="col-lg-12" id="append">
                                                                            <div class="row" id="rmvbm<?php echo $k; ?>">
                                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                                    <div class="form-group">
                                                                                        <label for="other_name">Other</label><br>
                                                                                        <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                echo $fthother->document_name;
                                                                                                                                                                            } ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                                    <div class="form-group">
                                                                                        <label for="other_attach">Other Attachment</label><br>
                                                                                        <input type="file" class="form-control" name="other_attach[]" id="other_attach" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                    echo $fthother->doc_attach;
                                                                                                                                                                                } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                                        <?php if (isset($_GET['id'])) { ?>
                                                                                            <br>
                                                                                            <span><a href="../customer_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"><?php echo $fthother->doc_attach;  ?></a></span>
                                                                                        <?php } ?>
                                                                                        <input type="hidden" name="othrattach_id[]" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fthother->id;
                                                                                                                                            } ?>">
                                                                                        <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed. Only Pdf File size must be less than 3 MB.</span>                                                   
                                                                                    </div>
                                                                                </div>
                                                                                <?php if ($k > 1) { ?>
                                                                                    <button type="button" class="btn btn-danger btn-xs remove_field" onclick="rmve(<?php echo $k; ?>)" style="margin-top:3px;">X</button>
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                <?php $k++;
                                                                    }
                                                                } ?>

                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                    <div class="form-group">
                                                                        <label for="other_name">Other</label><br>
                                                                        <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $fthother->document_name;
                                                                                                                                                            } ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                    <div class="form-group">
                                                                        <label for="other_attach">Other Attachment</label><br>
                                                                        <input type="file" class="form-control" name="other_attach[]" id="other_attach" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $fthother->doc_attach;
                                                                                                                                                                } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                        <?php if (isset($_GET['id'])) { ?>
                                                                            <br>
                                                                            <span><a href="../customer_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"><?php echo $fthother->doc_attach;  ?></a></span>
                                                                        <?php } ?>
                                                                        <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed. Only Pdf File size must be less than 3 MB.</span>
                                                                        <input type="hidden" name="othrattach_id[]" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $fthother->id;
                                                                                                                            } ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="address">
                                                    <div class="adrs" style="margin-top: 10px;">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilattn" class="required">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilattn;
                                                                                                                                                    } ?>" placeholder="Billing Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilcntry" class="required">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control" name="bilcntry" id="bilcntry">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $row->bilcntry . "'>" . $row->bilcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                            <option value="UK">UK</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcntrynmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="biladd" class="required">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo $row->biladd;
                                                                                                                                                                                                                            } ?></textarea>
                                                                        <div class="col-md-12" id="errorbiladd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="biladdmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilcity" class="required">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilstate" class="required">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control" name="bilstate" id="bilstate">
                                                                            <?php
                                                                            $blstid = $row->bilstate;
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$blstid'");
                                                                            $fst = mysqli_fetch_object($sqr);
                                                                            echo "<option value='" . $fst->id . "'>" . $fst->sname . "</option>";
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilzip" class="required">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilzip;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilphone" class="required">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->bilphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilfax">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpattn" class="required">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpattn;
                                                                                                                                                    } ?>" placeholder="Shipping Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpcntry" class="required">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control" name="shpcntry" id="shpcntry">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $row->shpcntry . "'>" . $row->shpcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                            <option value="UK">UK</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcntrymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpadd" class="required">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;">
                                                                <?php if (isset($_GET['id'])) {
                                                                    echo $row->shpadd;
                                                                } ?>
                                                            </textarea>
                                                                        <div class="col-md-12" id="errorshpadd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpaddmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpcity" class="required">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpstate" class="required">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control" name="shpstate" id="shpstate">
                                                                            <?php
                                                                            $sid = $row->shpstate;
                                                                            $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$sid'");
                                                                            $fhst = mysqli_fetch_object($stateqr);

                                                                            echo "<option value='" . $fhst->id . "'>" . $fhst->sname . "</option>";
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpzip" class="required">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpzip;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpphone" class="required">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->shpphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpfax" class="required">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Bank Details Santosh 15-09-2025 -->
                                                <?php $bank_sql = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE `parent_id` = '$id'");
                                                $row = mysqli_fetch_object($bank_sql) ?>
                                                <div class="tab-pane fade in" id="bank">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="accunt_type" class="required">Account Type</label>
                                                                <select class="form-control select2" name="accunt_type" id="accunt_type">
                                                                    <option value="">-- Select Account Type --</option>
                                                                    <option value="Domestic" <?= ($row->accunt_type == "Domestic") ? "selected" : ""; ?>>Domestic</option>
                                                                    <option value="International" <?= ($row->accunt_type == "International") ? "selected" : ""; ?>>International</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group imgDiv">
                                                                <label for="bnkdtls_attch" class="required">Passbook Details</label>
                                                                <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                                                <input type="hidden" name="old_bnkdtls_attch" id="old_bnkdtls_attch" value="<?= htmlspecialchars($row->bnkdtls_attch); ?>" class="form-control">
                                                                <span><a href="Bank_Attach/<?= $row->bnkdtls_attch;  ?>" target="_blank"><?= $row->bnkdtls_attch;  ?></a></span>
                                                                <label style="font-size:10px;" class="text-primary">(Upload
                                                                    passbook front page )Only JPG,JPEG,PNG Image
                                                                    allowed. Only Pdf File size must be less than 3 MB.</label>
                                                                <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group imgDiv">
                                                                <label for="chqbook_attch">Cheque Book</label>
                                                                <input type="file" name="chqbook_attch" id="chqbook_attch" class="form-control chqbook_attch" autocomplete="off" accept=".jpg, .jpeg, .png">
                                                                <input type="hidden" name="old_chqbook_attch" id="old_chqbook_attch" value="<?= htmlspecialchars($row->chqbook_attch); ?>" class="form-control">

                                                                <input type="hidden" name="apiAttachVerifi" id="apiAttachVerifi" value="<?php echo $row->verifyStatus; ?>">
                                                                <input type="hidden" name="apiAttachVerifiMsg" id="apiAttachVerifiMsg" value="<?php echo $row->verifyReason; ?>">
                                                                <small class="text-danger error-msg" id="err-apiAttachVerifi0"></small>

                                                                <span data-toggle="tooltip" data-placement="top" <?php if ($row->verifyStatus == 1): ?> title="✔ Verified" style="cursor:pointer;" <?php elseif ($row->verifyStatus == 2): ?> title="✘ Unverified: <?= htmlspecialchars($row->verifyReason); ?>" style="cursor:pointer;" <?php endif; ?>>
                                                                    <a href="chqbook_attachmnt/<?= htmlspecialchars($row->chqbook_attch); ?>" target="_blank"><?= $row->chqbook_attch;  ?></a>
                                                                </span>
                                                                <label style="font-size:10px;" class="text-primary">(Upload cheque
                                                                    book front page )Only JPG,JPEG,PNG Image
                                                                    allowed. Only Pdf File size must be less than 3 MB.</label>
                                                                <div class="col-md-12" id="errorchqbook_attch" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="chqbook_attchmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group imgDiv">
                                                                <label for="bhimscrnshot_attch" class="required">Bhim Screenshot</label>
                                                                <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png"><input type="hidden" name="old_bhimscrnshot_attch" id="old_bhimscrnshot_attch" value="<?= htmlspecialchars($row->bhimscrnshot_attch); ?>">
                                                                <span>
                                                                    <a href="Bank_Attach/<?= htmlspecialchars($row->bhimscrnshot_attch); ?>" target="_blank"><?= htmlspecialchars($row->bhimscrnshot_attch); ?></a>
                                                                </span>
                                                                <label style="font-size:10px; display: block;" class="text-primary">
                                                                    (Only JPG, JPEG, PNG images allowed. Only Pdf File size must be less than 3 MB.)
                                                                </label>
                                                                <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" style="display:<?= ($row->accunt_type == 'Domestic') ? 'block' : 'none'; ?>">
                                                        <div class="form-row">
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_account_no" class="required">Account
                                                                        Number</label>
                                                                    <div class="password-wrapper">
                                                                        <input type="text" class="form-control numbr masked-input" name="domtic_account_no" id="domtic_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?= ($row->accunt_type == "Domestic") ? $row->account_no : ''; ?>">
                                                                        <span class="toggle-eye toggleaccunt">
                                                                            <i class="fa fa-eye eye"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="reenter_account_no" class="required">Re enter Account
                                                                        Number</label>
                                                                    <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?= ($row->accunt_type == "Domestic") ? $row->account_no : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                                                <div class="form-group">
                                                                    <label for="domtic_ifsc" class="required">IFSC Code</label>
                                                                    <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" autocomplete="off" onkeyup="this.value = this.value.toUpperCase();" value="<?= ($row->accunt_type == "Domestic") ? $row->domtic_ifsc : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_banknm" class="required">Bank Name</label>
                                                                    <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off" onkeyup="this.value = this.value.toUpperCase();" value="<?= ($row->accunt_type == "Domestic") ? $row->banknm : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_branchnam" class="required">Branch Name</label>
                                                                    <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" autocomplete="off" onkeyup="this.value = this.value.toUpperCase();" value="<?= ($row->accunt_type == "Domestic") ? $row->branchnam : ''; ?>">
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls" style="display:<?= ($row->accunt_type == 'International') ? 'block' : 'none'; ?>">
                                                        <div class="form-row">
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_account_no" class="required">Account
                                                                        Number</label>
                                                                    <div class="password-wrapper">
                                                                        <input type="text" class="form-control masked-input" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" onkeyup="this.value=this.value.toUpperCase()" value="<?= ($row->accunt_type == "International") ? $row->account_no : ''; ?>" maxlength="34">
                                                                        <span class="toggle-eye toggleaccunt">
                                                                            <i class="fa fa-eye eye"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="reenter_intrnal_account_no" class="required">Re enter
                                                                        Account Number</label>
                                                                    <input type="text" class="form-control" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" onkeyup="this.value=this.value.toUpperCase()" value="<?= ($row->accunt_type == "International") ? $row->account_no : ''; ?>" maxlength="34">
                                                                </div>
                                                                <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                                                <div class="form-group">
                                                                    <label for="swift_code" class="required">SWIFT Code</label>
                                                                    <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" autocomplete="off" maxlength='11' onkeyup="this.value = this.value.toUpperCase();" value="<?= ($row->accunt_type == "International") ? $row->swift_code : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorswift_code" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="swift_codemsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_banknm" class="required">Bank Name</label>
                                                                    <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off" onkeyup="this.value = this.value.toUpperCase();" value="<?= ($row->accunt_type == "International") ? $row->banknm : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_branchnam" class="required">Branch Name</label>
                                                                    <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" autocomplete="off" onkeyup="this.value = this.value.toUpperCase().replace(/[^A-Z0-9\s]/g, '');" pattern="[A-Za-z0-9\s]+" value="<?= ($row->accunt_type == "International") ? $row->branchnam : ''; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="reqmsg" class="required">Message/Remarks</label>
                                                            <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?= htmlspecialchars($row->reqmsg) ?? ''; ?></textarea>
                                                            <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Of Bank Details -->
                                            </div>
                                        </div>
                                        <!-- /.panel -->
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                        <div class="form-group">
                                            <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                            echo "upcstmrsbmt";
                                                                        } ?>" id="upcstmrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                            echo "UPDATE";
                                                                                                        } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">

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
    <!-- //Body Ends Here -->
    <!-- Attachment modal -->
    <div class="modal fade" id="verifyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog premium-modal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="Modal_title">Attachment Verification</h4>
                </div>
                <div class="modal-body">
                    <div class="progress" style="height: 10px; margin-bottom: 20px;">
                        <div id="verifyProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" style="width: 0%;"></div>
                    </div>
                    <div id="verifyList"></div>
                    <div id="finalStatus" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="RemoveInvalidBtn" style="display:none;">Remove Invalid</button>
                    <button type="button" class="btn btn-primary" id="SubmitAllBtn" style="display:none;">Submit</button>
                    <button type="button" class="btn btn-default" id="CloseModal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<input type="hidden" id="id" value="<?= $_GET['id'] ?>">
<?php
require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/customer/js/upmngcustomer.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/customer/js/common_file_validation.js"></script>
<script>
    // Form Validation
    $(document).ready(function() {
        $("#upcstmrsbmt").click(function() {
            var group_subtype = $("#group_subtype").val();
            var salutation = $("#salutation").val();
            var prmcontact = $("#prmcontact").val();
            var companynm = $("#companynm").val();
            var cusmail = $("#cusmail").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var workph = $("#workph").val();
            var dsgntn = $("#dsgntn").val();
            var dprtmnt = $("#dprtmnt").val();
            var gsttreat = $("#gsttreat").val();
            //var gstin = $("#gstinvalue").val();
            //var pan = $("#pan").val();
            var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
            var tan = $("#tan").val();
            var regex_tan = /^[A-Z]{4}\d{5}[A-Z]{1}$/;
            var supplyplace = $("#supplyplace").val();
            var exmrsn = $("#exmrsn").val();
            var bilattn = $("#bilattn").val();
            var bilcntry = $("#bilcntry").val();
            var biladd = $("#biladd").val();
            var bilcity = $("#bilcity").val();
            var bilstate = $("#bilstate").val();
            var bilzip = $("#bilzip").val();
            var isValidZip = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
            var bilphone = $("#bilphone").val();
            var shpattn = $("#shpattn").val();
            var shpcntry = $("#shpcntry").val();
            var shpadd = $("#shpadd").val();
            var shpcity = $("#shpcity").val();
            var shpstate = $("#shpstate").val();
            var shpzip = $("#shpzip").val();
            var shpphone = $("#shpphone").val();
            var taxprefer = $('#taxprefer:checked').val();
            var getradioval = $("#getradioval").val();
            var getradiopantanval = $("#getradiopantanval").val();
            var exmrsnval = $("#exmrsn").val();
            var gstin_val = $("#gstin").val();
            var pan_val = $("#pan").val();
            var tan_val = $("#tan").val();
            var gstin_attach = $("#gstin_attach").val();
            var pan_attach = $("#pan_attach").val();
            // BANK Details Santosh 15-09-2025 
            var accunt_type = $("#accunt_type").val();
            var domtic_account_no = $("#domtic_account_no").val();
            var domtic_banknm = $("#domtic_banknm").val();
            var domtic_branchnam = $("#domtic_branchnam").val();
            var domtic_ifsc = $("#domtic_ifsc").val();
            var intrntnal_account_no = $("#intrntnal_account_no").val();
            var ibanRegex = /^([A-Z]{2}[0-9]{2})(?: ?[A-Z0-9]){11,30}$/;
            intrntnal_account_no = intrntnal_account_no.trim().replace(/\s+/g, '');
            var intrntnal_banknm = $("#intrntnal_banknm").val();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val();
            var swift_code = $("#swift_code").val();
            var bnkdtls_attch = $("#bnkdtls_attch").val();
            var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
            var old_bnkdtls_attch = $("#old_bnkdtls_attch").val();
            var old_bhimscrnshot_attch = $("#old_bhimscrnshot_attch").val();
            var reqmsg = $("#reqmsg").val();
            var domtic_reaccount_no = $("#reenter_account_no").val();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();

           
            // End

            if (!validateAttachment('bnkdtls_attch','Passbook Details Attachment',['jpg', 'jpeg', 'png'],3)) {
                return false;
            }
            if (!validateAttachment('bhimscrnshot_attch','BHIM Screenshot',['jpg', 'jpeg', 'png'],3)) {
                return false;
            }
            if (!validateAttachment('chqbook_attch','Cheque Book Attachment',['jpg', 'jpeg', 'png'],3)) {
                return false;
            }

            if (group_subtype == '') {
                $("#group_subtypemsg").html("! Select The Group Sub type For Customer");
                $("#errorgroup_subtype").show().delay(6000).fadeOut();
                $('#group_subtype').css("border", "1px solid #ec1313");
                $("#group_subtype").delay(5000).css("border", "1px solid #ccc");
                $('#group_subtype').focus();
                return false;
            } else if (companynm == '') {
                $("#companynmmsg").html("! Mention The Company Name");
                $("#errorcompanynm").show().delay(6000).fadeOut();
                $('#companynm').css("border", "1px solid #ec1313");
                $("#companynm").delay(5000).css("border", "1px solid #ccc");
                $('#companynm').focus();
                return false;
            } else if (prmcontact == '') {
                $("#prmcontactmsg").html("! Mention The Primary Contact Name");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $("#prmcontact").delay(5000).css("border", "1px solid #ccc");
                $('#prmcontact').focus();
                return false;
            } else if (prmcontact == '' && !isNaN(prmcontact)) {
                $("#prmcontactmsg").html("! The Primary Contact Name should be in letters");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $("#prmcontact").delay(5000).css("border", "1px solid #ccc");
                $('#prmcontact').focus();
                return false;
            } else if (cusmail == '') {
                $("#cusmailmsg").html("! Mention The email");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $("#cusmail").delay(5000).css("border", "1px solid #ccc");
                $('#cusmail').focus();
                return false;
            } else if (cusmail != '' && !re.test(cusmail)) {
                $("#cusmailmsg").html("! invalid email id");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $("#cusmail").delay(5000).css("border", "1px solid #ccc");
                $('#cusmail').focus();
                return false;
            } else if (workph == '') {
                $("#workphmmsg").html("!Provide The Work Phone Number");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $("#workph").delay(5000).css("border", "1px solid #ccc");
                $('#workph').focus();
                return false;
            } else if (workph != '' && isNaN(workph)) {
                $("#workphmmsg").html("!The Work Phone Number should be in digits only");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $("#workph").delay(5000).css("border", "1px solid #ccc");
                $('#workph').focus();
                return false;
            } else if (dsgntn == '') {
                $("#dsgntnmsg").html("!Provide The designation");
                $("#errordsgntn").show().delay(6000).fadeOut();
                $('#dsgntn').css("border", "1px solid #ec1313");
                $("#dsgntn").delay(5000).css("border", "1px solid #ccc");
                $('#dsgntn').focus();
                return false;
            } else if (dprtmnt == '') {
                $("#dprtmntmsg").html("!Provide The department");
                $("#errordprtmnt").show().delay(6000).fadeOut();
                $('#dprtmnt').css("border", "1px solid #ec1313");
                $("#dprtmnt").delay(5000).css("border", "1px solid #ccc");
                $('#dprtmnt').focus();
                return false;
            } else if (supplyplace == '') {
                $("#supplyplacemsg").html("!Select The supply place");
                $("#errorsupplyplace").show().delay(6000).fadeOut();
                $('#supplyplace').css("border", "1px solid #ec1313");
                $("#supplyplace").delay(5000).css("border", "1px solid #ccc");
                $('#supplyplace').focus();
                return false;
            } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_val == '') {
                $("#gstinvalmsg").html("! Mention GSTIN / UIN");
                $("#errorgstinval").show().delay(6000).fadeOut();
                $('#gstin').css("border", "1px solid #ec1313");
                $('#gstin').focus();
                return false;
            } else if (getradioval == '2' && exmrsnval == '') {
                $("#exmrsnmsg").html("! Mention Exemption Reason");
                $("#errorexmrsn").show().delay(6000).fadeOut();
                $('#exmrsnval').css("border", "1px solid #ec1313");
                $('#exmrsnval').focus();
                return false;
            } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_attach == '') {
                $("#gstinmsg").html("! Attach The GSTIN / UIN");
                $("#errorgstinattach").show().delay(6000).fadeOut();
                $('#gstin_attach').css("border", "1px solid #ec1313");
                $('#gstin_attach').focus();
                return false;
            }
            else if (!validateAttachment('gstin_attach','GSTIN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
                return false;
            }
            else if (getradiopantanval == '0' && gsttreat != 'Unregistered Business' && pan_val == '') {
                $("#panmsg").html("!Mention the PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            } else if (getradiopantanval == '0' && gsttreat != 'Unregistered Business' && !regex.test(pan_val)) {
                $("#panmsg").html("!Incorrect PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            } else if (getradiopantanval != '0' && gsttreat != 'Unregistered Business' && tan_val == '') {
                $("#tanmsg").html("!Mention the TAN");
                $("#errortan").show().delay(6000).fadeOut();
                $('#tan').css("border", "1px solid #ec1313");
                $('#tan').focus();
                return false;
            } else if (getradiopantanval != '0' && gsttreat != 'Unregistered Business' && !regex_tan.test(tan_val)) {
                $("#tanmsg").html("!Incorrect TAN");
                $("#errortan").show().delay(6000).fadeOut();
                $('#tan').css("border", "1px solid #ec1313");
                $('#tan').focus();
                return false;
            } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && pan_attach == '') {
                $("#pan_tan_attachmsg").html("! Please upload the PAN/TAN attachment file");
                $("#errorpan_attach").show().delay(6000).fadeOut();
                $('#pan_attach').css("border", "1px solid #ec1313");
                $('#pan_attach').focus();
                return false;
            }
            else if (!validateAttachment('pan_attach','PAN/TAN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
                return false;
            }
            else if (!validateOtherAttachments(3)) {
                return false;
            }
            else if (bilattn == '') {
                alert("Please Move to next Tab!");
                $("#bilattnmsg").html("!Mention The Billing Attention");
                $("#errorbilattn").show().delay(6000).fadeOut();
                $('#bilattn').css("border", "1px solid #ec1313");
                $("#bilattn").delay(5000).css("border", "1px solid #ccc");
                $('#bilattn').focus();
                return false;
            } else if (bilcntry == '') {
                $("#bilcntrynmsg").html("!Mention The Billing Country Name");
                $("#errorbilcntry").show().delay(6000).fadeOut();
                $('#bilcntry').css("border", "1px solid #ec1313");
                $("#bilcntry").delay(5000).css("border", "1px solid #ccc");
                $('#bilcntry').focus();
                return false;
            }
            if (biladd == '') {
                $("#biladdmsg").html("!Mention The Billing Address");
                $("#errorbiladd").show().delay(6000).fadeOut();
                $('#biladd').css("border", "1px solid #ec1313");
                $("#biladd").delay(5000).css("border", "1px solid #ccc");
                $('#biladd').focus();
                return false;
            } else if (bilcity == '') {
                $("#bilcitymsg").html("!Mention The Billing City");
                $("#errorbilcity").show().delay(6000).fadeOut();
                $('#bilcity').css("border", "1px solid #ec1313");
                $("#bilcity").delay(5000).css("border", "1px solid #ccc");
                $('#bilcity').focus();
                return false;
            } else if (bilstate == '') {
                $("#bilstatemsg").html("!Mention The Billing State");
                $("#errorbilstate").show().delay(6000).fadeOut();
                $('#bilstate').css("border", "1px solid #ec1313");
                $("#bilstate").delay(5000).css("border", "1px solid #ccc");
                $('#bilstate').focus();
                return false;
            } else if (bilzip == '') {
                $("#bilzipmsg").html("!Mention The Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $("#bilzip").delay(5000).css("border", "1px solid #ccc");
                $('#bilzip').focus();
                return false;
            } else if (bilcntry != 'UK' && !isValidZip.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            } else if (bilcntry == 'UK' && !isVldUK.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            } else if (bilphone == '') {
                $("#bilphonemsg").html("!Mention The Billing Phone Number");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $("#bilphone").delay(5000).css("border", "1px solid #ccc");
                $('#bilphone').focus();
                return false;
            } else if (isNaN(bilphone)) {
                $("#bilphonemsg").html("!The Phone Number should be in digits only");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $("#bilphone").delay(5000).css("border", "1px solid #ccc");
                $('#bilphone').focus();
                return false;
            } else if (shpattn == '') {
                $("#shpattnmsg").html("!Mention The Shipping Attention");
                $("#errorshpattn").show().delay(6000).fadeOut();
                $('#shpattn').css("border", "1px solid #ec1313");
                $("#shpattn").delay(5000).css("border", "1px solid #ccc");
                $('#shpattn').focus();
                return false;
            } else if (shpcntry == '') {
                $("#shpcntrymsg").html("!Mention The Shipping Country");
                $("#errorshpcntry").show().delay(6000).fadeOut();
                $('#shpcntry').css("border", "1px solid #ec1313");
                $("#shpcntry").delay(5000).css("border", "1px solid #ccc");
                $('#shpcntry').focus();
                return false;
            } else if (shpadd == '') {
                $("#shpaddmsg").html("!Mention The Shipping Address");
                $("#errorshpadd").show().delay(6000).fadeOut();
                $('#shpadd').css("border", "1px solid #ec1313");
                $("#shpadd").delay(5000).css("border", "1px solid #ccc");
                $('#shpadd').focus();
                return false;
            } else if (shpcity == '') {
                $("#shpcitymsg").html("!Mention The Shipping City");
                $("#errorshpcity").show().delay(6000).fadeOut();
                $('#shpcity').css("border", "1px solid #ec1313");
                $("#shpcity").delay(5000).css("border", "1px solid #ccc");
                $('#shpcity').focus();
                return false;
            } else if (shpstate == '') {
                $("#shpstatemsg").html("!Mention The Shipping State!");
                $("#errorshpstate").show().delay(6000).fadeOut();
                $('#shpstate').css("border", "1px solid #ec1313");
                $("#shpstate").delay(5000).css("border", "1px solid #ccc");
                $('#shpstate').focus();
                return false;
            } else if (shpzip == '') {
                $("#shpzipmsg").html("!Mention The Zip Code");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $("#shpzip").delay(5000).css("border", "1px solid #ccc");
                $('#shpzip').focus();
                return false;
            } else if (shpcntry != 'UK' && !isValidZipshpzp.test(shpzip)) {
                $("#shpzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            } else if (shpcntry == 'UK' && !isVldUKshpzp.test(shpzip)) {
                $("#shpzipmsg").html("!Write The Correct Zip Code");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            } else if (shpphone == '') {
                $("#shpphonemsg").html("!Mention The Shipping Attention");
                $("#errorshpphone").show().delay(6000).fadeOut();
                $('#shpphone').css("border", "1px solid #ec1313");
                $("#shpphone").delay(5000).css("border", "1px solid #ccc");
                $('#shpphone').focus();
                return false;
            } else if (accunt_type === '') {
                $('a[href="#bank"]').tab('show');
                $('#accunt_typemsg').html('Select The Account Type!');
                $("#erroraccunt_type").show().delay(6000).fadeOut();
                $('#accunt_type').next('.select2-container').find('.select2-selection').css("border", "1px solid #ec1313");
                setTimeout(function() {
                    $('#accunt_type').next('.select2-container').find('.select2-selection').css("border", "");
                }, 6000);
                return false;
            } else if (bnkdtls_attch == '' && old_bnkdtls_attch == '') {
                $('a[href="#bank"]').tab('show');
                $('#bnkdtls_attchmsg').html('Provide Bank Details Attachment!');
                $("#errorbnkdtls_attch").show().delay(6000).fadeOut();
                $('#bnkdtls_attch').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            
            else if (bhimscrnshot_attch == '' && old_bhimscrnshot_attch == '') {
                $('a[href="#bank"]').tab('show');
                $('#bhimscrnshot_attchmsg').html('Provide Bhim Screenshot Attachment!');
                $("#errorbhimscrnshot_attch").show().delay(6000).fadeOut();
                $('#bhimscrnshot_attch').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            
            
            else if (accunt_type === 'Domestic') {
                if (domtic_account_no === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#domtic_account_nomsg').html('Enter the Account Number!');
                    $("#errordomtic_account_no").show().delay(6000).fadeOut();
                    $('#domtic_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;

                } else if (domtic_account_no.length < 9) {
                    $('a[href="#bank"]').tab('show');
                    $('#domtic_account_nomsg').html('Account number must be at least 9 digits long.');
                    $("#errordomtic_account_no").show().delay(6000).fadeOut();
                    $('#domtic_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;

                } else if (domtic_reaccount_no === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#reenter_account_nomsg').html('Re-enter the Account Number!');
                    $("#errorreenter_account_no").show().delay(6000).fadeOut();
                    $('#reenter_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;

                } else if (domtic_reaccount_no !== domtic_account_no) {
                    $('a[href="#bank"]').tab('show');
                    $('#reenter_account_nomsg').html('Account number and Re-enter account number do not match!');
                    $("#errorreenter_account_no").show().delay(6000).fadeOut();
                    $('#reenter_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;

                } else if (domtic_ifsc === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#domtic_ifscmsg').html('Enter the IFSC Code!');
                    $("#errordomtic_ifsc").show().delay(6000).fadeOut();
                    $('#domtic_ifsc').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
                if (domtic_ifsc != '') {
                    let ifsc = domtic_ifsc.toUpperCase().trim();
                    $('#domtic_ifsc').val(ifsc);

                    const isValidIFSC = /^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifsc);
                    if (!isValidIFSC) {
                        $('a[href="#bank"]').tab('show');
                        $('#domtic_ifscmsg').html('Enter a valid IFSC Code!');
                        $("#errordomtic_ifsc").show().delay(6000).fadeOut();
                        $('#domtic_ifsc').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                            $(this).css("border", "");
                            next();
                        });
                        return false;
                    }
                }
                if (domtic_banknm === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#domtic_banknmmsg').html('Enter The Bank Name!');
                    $("#errordomtic_banknm").show().delay(6000).fadeOut();
                    $('#domtic_banknm').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (domtic_branchnam === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#domtic_branchnammsg').html('Enter The Branch Name!');
                    $("#errordomtic_branchnam").show().delay(6000).fadeOut();
                    $('#domtic_branchnam').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
            } else if (accunt_type === 'International') {
                if (intrntnal_account_no === '' || !ibanRegex.test(intrntnal_account_no)) {
                    $('a[href="#bank"]').tab('show');
                    $('#intrntnal_account_nomsg').html('Enter a valid International Account Number (IBAN format)!');
                    $("#errorintrntnal_account_no").show().delay(6000).fadeOut();
                    $('#intrntnal_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (intrntnal_reaccount_no === '' || intrntnal_reaccount_no !== intrntnal_account_no) {
                    $('a[href="#bank"]').tab('show');
                    $('#reenter_intrnal_account_nomsg').html('Re-entered account number does not match!');
                    $("#errorreenter_intrnal_account_no").show().delay(6000).fadeOut();
                    $('#reenter_intrnal_account_no').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (swift_code === '') {
                    $('a[href="#bank"]').tab('show');
                    $('#swift_codemsg').html('Enter the SWIFT Code!');
                    $("#errorswift_code").show().delay(6000).fadeOut();
                    $('#swift_code').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (swift_code != '') {
                    let swift = swift_code.toUpperCase().trim();
                    $('#swift_code').val(swift);
                    const isValidSWIFT = /^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(swift);
                    if (!isValidSWIFT) {
                        $('#swift_codemsg').html('Enter a valid SWIFT Code!');
                        $("#errorswift_code").show().delay(6000).fadeOut();
                        $('#swift_code').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                            $(this).css("border", "");
                            next();
                        });
                        return false;
                    }
                }
                if (intrntnal_banknm == '') {
                    $('a[href="#bank"]').tab('show');
                    $('#intrntnal_banknmmsg').html('Enter The Bank Name !');
                    $("#errorintrntnal_banknm").show().delay(6000).fadeOut();;
                    $('#intrntnal_banknm').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                } else if (intrntnal_branchnam == '') {
                    $('a[href="#bank"]').tab('show');
                    $('#intrntnal_branchnammsg').html('Enter The Branch Name !');
                    $("#errorintrntnal_branchnam").show().delay(6000).fadeOut();;
                    $('#intrntnal_branchnam').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
            }
            if (reqmsg === '') {
                $('a[href="#bank"]').tab('show');
                $('#reqmsgmsg').html('Enter Message Or Remarks!');
                $("#errorreqmsg").show().delay(6000).fadeOut();
                $('#reqmsg').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
            return true;
        });
    });
    // Bank Details Santosh 15-09-2025 
    $(document).ready(function() {
        $("#accunt_type").change(function() {
            var accunt_type = $(this).val();

            $("#domesticdtls, #internationaldtls").hide();

            if (accunt_type === "Domestic") {
                $("#domesticdtls").show();
            } else if (accunt_type === "International") {
                $("#internationaldtls").show();
            }
        });
        // Account Number & Reaccount Number Olny Input Number
        $('.numbr').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        // If Already Account Registered Check
        $("#intrntnal_account_no,#domtic_account_no").on('blur', function() {
            var account_numbr = $(this).val().trim();
            var id = $('#id').val();
            if (account_numbr != '') {
                $.ajax({
                    url: 'get_account_no.php',
                    type: 'POST',
                    data: {
                        action: "check_accuntno_onEdit",
                        id: id,
                        account_numbr: account_numbr
                    },
                    success: function(response) {
                        if (response == 1) {
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg").html(
                                "! Sorry.. Account Number Not Available");

                            $("#errordomtic_account_no,#errorintrntnal_account_no").show()
                                .delay(6000).fadeOut();
                            $('#upcstmrsbmt').prop('disabled', true);
                        } else if (response == 0) {
                            acunt_num = true;
                            $('#upcstmrsbmt').prop('disabled', false);
                            $("#errordomtic_account_no,#errorintrntnal_account_no").hide();
                        }
                    }
                });
            } else {
                $("#intrntnal_account_no,#domtic_account_no").val('');
            }
        });
        // $('#domtic_ifsc').on('blur', function() {
        //     let ifsc = $(this).val().trim();
        //     $.ajax({
        //         url: 'https://ifsc.razorpay.com/' + ifsc,
        //         method: 'GET',
        //         success: function(response) {
        //             if (response && response.BANK) {
        //                 $('#domtic_banknm').val(response.BANK);
        //                 $('#domtic_branchnam').val(response.BRANCH);
        //                 $('#domtic_ifsc').css("border", "1px solid #28a745");
        //                 setTimeout(function() {
        //                     $('#domtic_ifsc').css("border", "");
        //                 }, 6000);
        //             }
        //         },
        //         error: function() {
        //             console.warn("IFSC API failed, fallback to manual entry");
        //         }
        //     });
        // });

    });
    // End
    // Function to check if PAN field is not empty
    function isPANNotEmpty() {
        var panValue = document.getElementById("pan").value;
        return panValue.trim() !== "";
    }

    // Function to check if TAN field is not empty
    function isTANNotEmpty() {
        var tanValue = document.getElementById("tan").value;
        return tanValue.trim() !== "";
    }

    // Function to clear the other field if one field is not empty
    function clearOtherField(fieldId) {
        var otherFieldId = fieldId === "pan" ? "tan" : "pan";
        var otherFieldValue = document.getElementById(otherFieldId).value;

        if (otherFieldValue.trim() !== "") {
            document.getElementById(otherFieldId).value = "";
        }
    }

    // Function to handle input event on PAN field
    function handlePANInput() {
        if (isPANNotEmpty()) {
            clearOtherField("pan");
        }
    }

    // Function to handle input event on TAN field
    function handleTANInput() {
        if (isTANNotEmpty()) {
            clearOtherField("tan");
        }
    }

    // Attach event listeners to input fields
    document.getElementById("pan").addEventListener("input", handlePANInput);
    document.getElementById("tan").addEventListener("input", handleTANInput);

    $(document).ready(function() {
        document.getElementById("showReason").style.display = 'none'
        $("input[type='radio']").change(function() {
            if ($(this).val() == "Tax Exempt") {
                document.getElementById("getradioval").value = "2";
                document.getElementById("showReason").style.display = 'block'
                document.getElementById("showtaxemptn").style.display = 'none'
            }

            if ($(this).val() == "Taxable") {
                document.getElementById("getradioval").value = "1";
                document.getElementById("showReason").style.display = 'none'
                document.getElementById("showtaxemptn").style.display = 'block'
            }
        });
    });

    $(document).ready(function() {
        $("input[name='pan_or_tan_prefer']").change(function() {
            if ($(this).val() == "Pan") {
                $("#showpan").show();
                $("#showtan").hide();
                $("#getradiopantanval").val(0);
            } else if ($(this).val() == "Tan") {
                $("#showpan").hide();
                $("#showtan").show();
                $("#getradiopantanval").val(1);
            }
        });
        $("input[name='pan_or_tan_prefer']:checked").trigger("change");
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group">        <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
            }
        });
        $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).parent('#append').remove();
            x--;
        })
    });

    function getShipDtls() {

        var bilattn = document.getElementById("bilattn");
        var shpattn = document.getElementById("shpattn");
        var attn = bilattn.value;
        shpattn.value = attn;

        var bilcntry = document.getElementById("bilcntry");
        var shpcntry = document.getElementById("shpcntry");
        var cntry = bilcntry.value;
        shpcntry.value = cntry;

        var biladd = document.getElementById("biladd");
        var shpadd = document.getElementById("shpadd");
        var addrs = biladd.value;
        shpadd.value = addrs;

        var bilcity = document.getElementById("bilcity");
        var shpcity = document.getElementById("shpcity");
        var city = bilcity.value;
        shpcity.value = city;

        var bilstate = document.getElementById("bilstate");
        var shpstate = document.getElementById("shpstate");
        var state = bilstate.value;
        shpstate.value = state;

        var bilzip = document.getElementById("bilzip");
        var shpzip = document.getElementById("shpzip");
        var zip = bilzip.value;
        shpzip.value = zip;

        var bilphone = document.getElementById("bilphone");
        var shpphone = document.getElementById("shpphone");
        var phone = bilphone.value;
        shpphone.value = phone;

        var bilfax = document.getElementById("bilfax");
        var shpfax = document.getElementById("shpfax");
        var fax = bilfax.value;
        shpfax.value = fax;
    }

    // to remove required class from label
    $("#gsttreat").change(function() { // 1st way
        if ($('#gsttreat').val() == 'Unregistered Business') {
            $('#gstlabel').removeClass('required');
        } else {
            $('#gstlabel').addClass('required');
        }
    });
    // function to show the account number
    $('.toggleaccunt').on('click', function() {
        const wrapper = $(this).closest('.password-wrapper');
        const input = wrapper.find('input');
        const icon = $(this).find('.eye');

        if (input.hasClass('masked-input')) {
            input.removeClass('masked-input');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.addClass('masked-input');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
</script>
<!-- Attachmetn AI verificaiton script -->
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
    $(document).on("change", ".chqbook_attch", function() {
        let input = this;
        let files = Array.from(input.files);

        let match = input.id.match(/\d+/);
        let rowIndex = match ? match[0] : "";

        let hiddenField = $("#apiAttachVerifi" + rowIndex);
        let messageField = $("#apiAttachVerifiMsg" + rowIndex);
        let badge = $("#fileCount" + rowIndex);

        if (!files.length) {
            hiddenField.val(0);
            messageField.val("");
            badge.hide();
            return;
        }

        // --- API Configuration ---
        var ApiLink = "https://sieplindia.co.in/test_api/cheque_val_log/extract.php";
        var apiKey = "teamndisuryainternational019283";
        var needsVerification = true;

        // --- UI Reset ---
        $("#verifyList").html("");
        $("#finalStatus").hide().html("");
        $("#RemoveInvalidBtn, #SubmitAllBtn").hide();
        $("#verifyProgressBar").css("width", "0%").removeClass("progress-bar-success progress-bar-danger");

        $("#verifyModal").modal({
            backdrop: 'static',
            keyboard: false
        });

        $("#CloseModal").prop("disabled", true).html('<i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Verifying...');

        let totalFiles = files.length;
        let completed = 0;
        let individualStatuses = [];
        let individualMessages = [];

        files.forEach((file, index) => {
            $("#verifyList").append(`
                <div class="verify-row" id="file_row_${index}">
                    <span class="file-name">${file.name}</span>
                    <span class="status-label status-loading" id="status_${index}">
                        <i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Waiting
                    </span>
                </div>
            `);
        });

        function verifyFile(index) {
            if (index >= totalFiles) {
                finalizeUI();
                return;
            }

            let formData = new FormData();
            formData.append('image', files[index]);

            fetch(ApiLink, {
                    method: "POST",
                    headers: {
                        "x-api-key": apiKey
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    //--- Check if the API returned SUCCESS or VALID
                    let isSuccess = (data.status === "SUCCESS" || data.status === "VALID");
                    let msg = isSuccess ? "Verified" : (data.message || "Invalid Item");

                    individualStatuses[index] = isSuccess ? 1 : 2;
                    individualMessages[index] = msg.replace(/[|]/g, '-');

                    if (isSuccess) {
                        $(`#file_row_${index}`).addClass("success");
                        $(`#status_${index}`).removeClass("status-loading").addClass("status-success").html("Verified");
                    } else {
                        $(`#file_row_${index}`).addClass("error");
                        $(`#status_${index}`).removeClass("status-loading").addClass("status-error").html(individualMessages[index]);
                    }
                })
                .catch(() => {
                    individualStatuses[index] = 2;
                    individualMessages[index] = "Connection Error";
                    $(`#file_row_${index}`).addClass("error");
                    $(`#status_${index}`).html("Error");
                })
                .finally(() => {
                    completed++;
                    $("#verifyProgressBar").css("width", Math.round((completed / totalFiles) * 100) + "%");
                    verifyFile(index + 1);
                });
        }

        function finalizeUI() {
            hiddenField.val(individualStatuses.join(','));
            messageField.val(individualMessages.join('|'));
            $("#finalStatus").fadeIn();
            $("#CloseModal").prop("disabled", false).show().html("Close");

            if (individualStatuses.every(s => s === 1)) {
                $("#verifyProgressBar").addClass("progress-bar-success");
                $("#finalStatus").html("All attachments verified.");
            } else {
                $("#verifyProgressBar").addClass("progress-bar-danger");
                $("#finalStatus").html("Verification Completed. Check results.");
            }
            $("#SubmitAllBtn, #RemoveInvalidBtn").show();
        }

        // --- BUTTON HANDLERS  ---

        // Remove Invalid Button
        $("#RemoveInvalidBtn").off("click").on("click", function() {
            let dt = new DataTransfer();
            let newStatuses = [];
            let newMessages = [];

            individualStatuses.forEach((s, i) => {
                if (s === 1) {
                    dt.items.add(files[i]);
                    newStatuses.push(1);
                    newMessages.push(individualMessages[i]);
                }
            });

            input.files = dt.files; //--- Update the file input
            hiddenField.val(newStatuses.join(','));
            messageField.val(newMessages.join('|'));

            //--- Update badge text if you have one
            if (badge.length) badge.text(input.files.length + " Files").show();

            $("#verifyModal").modal("hide");
        });

        //--- Submit Button
        $("#SubmitAllBtn").off("click").on("click", function() {
            if (badge.length) badge.text(input.files.length + " Files").show();
            $("#verifyModal").modal("hide");
        });
        verifyFile(0);
    });
    //---Close 
    $(document).on("click", "#CloseModal", function() {
        $("#chqbook_attch").val("");
        $("#apiAttachVerifi0").val("0");
        $("#apiAttachVerifiMsg0").val("Not Found");
        $("#fileCount0").hide();
        $("#verifyModal").modal("hide");
    });
</script>