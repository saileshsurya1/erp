<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('RentEmiFinanceService.php');
include('OperatorEmiSimple.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// $rentEmiService = new RentEmiFinanceService($con);

include_once("../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "Reverse mapping";

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$msg = '';
$url = "finance/reverseMaping/OthpayReversemapList.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

// Submisison code with approval
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewInvEntry') {
    $requiredFields = ['payrqId', 'allpayid', 'otherPayid', 'pr_num', 'payreq_amt', 'organisation_id', 'prjid', 'subprj_id', 'othrhead', 'prtclrId', 'descpp'];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "Missing required field: $field"]);
            exit;
        }
    }

    $payrqId = $_POST['payrqId'];
    $allpayid = $_POST['allpayid'];
    $otherPayid = $_POST['otherPayid'];
    $pr_num = $_POST['pr_num'];
    $payreq_amt = $_POST['payreq_amt'];
    $organisation_id = $_POST['organisation_id'];
    $prjid = $_POST['prjid'];
    $subprj_id = $_POST['subprj_id'];
    $othrhead = $_POST['othrhead'];
    $prtclrId = $_POST['prtclrId'];
    $isRequired = $_POST['revMapreq'];
    $descpp = mysqli_real_escape_string($con, $_POST['descpp']);

    $stageNo = 0;
    $status = 0;
    $mapto_tbl = '';
    $mapto_colmn = '';
    $mappingTo_no = isset($_POST['mappingTo_no']) ? $_POST['mappingTo_no'] : '';


    if (!is_numeric($payrqId) || !is_numeric($allpayid) || !is_numeric($otherPayid) || !is_numeric($prjid) || !is_numeric($subprj_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID values.']);
        exit;
    }

    if ($isRequired != '0') {
        if ($othrhead == '2') {
            $mapto_tbl = 'prj_joborder_req';
            $mapto_colmn = 'jon';
            $mapto_no_value         = isset($_POST['jobodrval']) ? $_POST['jobodrval'] : '';
            $mapto_no_totpaid_value = isset($_POST['paidamt']) ? $_POST['paidamt'] : '';
            $mapto_no_tot_inproces  = isset($_POST['prosAmnt']) ? $_POST['prosAmnt'] : '';
            $mapto_no_Cl_blnc       = isset($_POST['amtpend']) ? $_POST['amtpend'] : '';
        } else if ($othrhead == '1') {
            $mapto_tbl = 'prj_po_order';
            $mapto_colmn = 'po_no';
            $mapto_no_value         = isset($_POST['poCash']) ? $_POST['poCash'] : '';
            $mapto_no_totpaid_value = isset($_POST['totPaidPO']) ? $_POST['totPaidPO'] : '';
            $mapto_no_tot_inproces  = isset($_POST['totInpPO']) ? $_POST['totInpPO'] : '';
            $mapto_no_Cl_blnc       = isset($_POST['poBalance']) ? $_POST['poBalance'] : '';
        } else if ($othrhead == '73') {

            $idList = implode(',', $mappingTo_no);
            $sql = " SELECT rent_code FROM rent_entry_details WHERE id IN ($idList) ";
            $result = mysqli_query($con, $sql);

            if (!$result) {
                throw new Exception('Error fetching rent_code: ' . mysqli_error($con));
            }

            $rentCodes = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rentCodes[] = $row['rent_code'];
            }

            if (empty($rentCodes)) {
                throw new Exception('No rent_code found for the selected Rent EMI records.');
            }

            $mappingTo_no = implode(',', $rentCodes);
            $mappingTo_no  = mysqli_real_escape_string($con, $mappingTo_no);
            $mapto_tbl = 'rent_entry_details';
            $mapto_colmn = 'rent_code';
        } else if ($othrhead == '160') {
            $optrCode = getOperatorCodeById($con, $prtclrId);
            if ($optrCode == '') {
                echo json_encode(['status' => 'error', 'msg' => '1', 'message' => 'Operator ID not found.']);
                exit;
            }
            $mappingTo_no = mysqli_real_escape_string($con, $optrCode);
            $mapto_tbl = 'fin_optr_emi_details';
            $mapto_colmn = 'optr_id';
        }
    }
    mysqli_begin_transaction($con);
    try {
        $sqlCheck = mysqli_query($con, "SELECT allpayid FROM fin_reversMappingsp WHERE allpayid = '$allpayid' AND status !='6' ");
        if (!$sqlCheck) {
            throw new Exception('Database error while checking reverse mapping.');
        }
        if (mysqli_num_rows($sqlCheck) > 0) {
            throw new Exception('This payment is already mapped and cannot be processed again.');
        }


        $mainTablequery = mysqli_query($con, "INSERT INTO `fin_reversMappingsp`(`payrqId`, `allpayid`, `otherPayid`, `pr_num`, `payreq_amt`, `organisation_id`, `prjid`, `subprj_id`, `othrhead`, `prtclrId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `status`, `stageNo`,`isRequired`, `createdBy`, `createdDt`) VALUES ('$payrqId','$allpayid','$otherPayid','$pr_num','$payreq_amt','$organisation_id','$prjid','$subprj_id','$othrhead','$prtclrId','$mapto_tbl','$mapto_colmn','$mappingTo_no','$status','$stageNo','$isRequired','$sessionid','$createdDateTime')");

        if (!$mainTablequery) {
            $errorMessage = mysqli_error($con);
            if (strpos($errorMessage, 'Duplicate entry') !== false) {
                $msg = 1;
                throw new Exception('This request is already mapped. Kindly refresh or go back.');
            } else {
                $msg = 5;
                throw new Exception('Error inserting into fin_reversMappingsp: ' . $errorMessage);
            }
        }

        $mainTablD = mysqli_insert_id($con);

        if ($isRequired != '0') {
            if ($othrhead == '2') {
                $revMpa_pr_num = 'RMJO' . $mainTablD . '-' . $pr_num;
            } else if ($othrhead == '1') {
                $revMpa_pr_num = 'RMPO' . $mainTablD . '-' . $pr_num;
            } else if ($othrhead == '73') {
                $revMpa_pr_num = 'RMRNT' . $mainTablD . '-' . $pr_num;
            } else if ($othrhead == '160') {
                $revMpa_pr_num = 'RMOP' . $mainTablD . '-' . $pr_num;
            }
            $statusNm = 'Request Raised';
        } else {
            $revMpa_pr_num = 'NOTREQ' . $mainTablD . '-' . $pr_num;
            $statusNm = 'Not required Request Raised';
        }

        $updateQuery = mysqli_query($con, "UPDATE `fin_reversMappingsp` SET `revmap_pr_num` = '$revMpa_pr_num' WHERE `id` = '$mainTablD'");
        if (!$updateQuery) {
            throw new Exception('Error updating revmap_pr_num: ' . mysqli_error($con));
        }

        if ($isRequired != '0') {

            if ($othrhead == '73') {

                if (isset($_POST['payments']) && is_array($_POST['payments'])) {

                    foreach ($_POST['payments'] as $id => $data) {

                        if (empty($data['checked'])) {
                            continue;
                        }

                        $RentEMicode_id = (int) $id;
                        $rentEmiCode   = $data['rent_emi_code'] ?? '';
                        $option        = $data['option'] ?? '';
                        $amountReq     = (float) ($data['amount'] ?? 0);

                        if ($RentEMicode_id == '' || $rentEmiCode == '') {
                            throw new Exception('Payment EMI code  is missing while form submission ');
                        }
                        if ($option === 'partial') {
                            $optionValue = 0;
                        } elseif ($option === 'full') {
                            $optionValue = 1;
                        } else {
                            throw new Exception('Payment option is missing for EMI code: ' . $rentEmiCode);
                        }

                        if ($amountReq <= 0) {
                            throw new Exception('Invalid amount for EMI code: ' . $rentEmiCode);
                        }


                        $mapto_tbl = 'rent_emi_details';
                        $mapto_colmn = 'rent_emi_code';

                        // Rent Payments EMI Value , EMI Presnet Balance, EMI Inprocess Value, EMI Paid Value Calculation Code Goes hear #Sree 03-01-2026
                        $summary = getInvoiceAndJoAmountsCashWise($con, $prtclrId, $rentEmiCode, $RentEMicode_id, '', '');

                        $tot_EMI_Value                = $summary['totalEmiValue'];
                        $AssignApvAmountRnetEMi       = $summary['AssignApvAmountRnetEMi'];
                        $TotRntCodeWiseImpsAmnt       = $summary['TotRntCodeWiseImpsAmnt'];
                        $emiBalance                   = $summary['balanceamntRentEmiWise'];


                        $tot = $TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi;
                        if ($tot > $tot_EMI_Value) {
                            throw new Exception('No EMI balance is available for EMI Code ' . $rentEmiCode . '. Total requested amount (' . number_format($tot, 2) . ') exceeds the total EMI value (' . number_format($tot_EMI_Value, 2) . ').');
                        }

                        if ($amountReq > $emiBalance) {
                            throw new Exception('Insufficient EMI balance for EMI Code ' . $rentEmiCode . '. Available balance is Rs. ' . number_format($emiBalance, 2) . ', but you are requesting Rs. ' . number_format($amountReq, 2) . '.');
                        }


                        $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `rentEmiType`, `mapto_no_value`, `mapto_no_totpaid_value`,`mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($mainTablD, '$mapto_tbl', '$mapto_colmn', '$rentEmiCode', '$optionValue', $tot_EMI_Value, $AssignApvAmountRnetEMi, $TotRntCodeWiseImpsAmnt,  $emiBalance, '$amountReq')");

                        if (!$dtls_tblquery) {
                            throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                        }
                    }
                } else {
                    throw new Exception('Payment details not provided or invalid.');
                }
            } else if ($othrhead == '160') {

                if (isset($_POST['payments']) && is_array($_POST['payments'])) {
                    $optrCode = getOperatorCodeById($con, $prtclrId);
                    $optrCodeEsc = mysqli_real_escape_string($con, $optrCode);
                    $selectedTotal = 0;
                    $selectedCount = 0;

                    foreach ($_POST['payments'] as $id => $data) {

                        if (empty($data['checked'])) {
                            continue;
                        }

                        $emiRowId  = (int)$id;
                        $option    = isset($data['option']) ? $data['option'] : '';
                        $amountReq = isset($data['amount']) ? (float)$data['amount'] : 0;

                        if ($option === 'partial') {
                            $optionValue = 0;
                        } elseif ($option === 'full') {
                            $optionValue = 1;
                        } else {
                            throw new Exception('Payment option is missing for selected Operator EMI.');
                        }

                        if ($amountReq <= 0) {
                            throw new Exception('Invalid amount for selected Operator EMI.');
                        }

                        $emiQ = mysqli_query($con, "SELECT * FROM fin_optr_emi_details WHERE id = '$emiRowId' AND optr_id = '$optrCodeEsc' AND status = '1' LIMIT 1");
                        if (!$emiQ || mysqli_num_rows($emiQ) == 0) {
                            throw new Exception('Operator EMI record not found.');
                        }
                        $emiRow = mysqli_fetch_assoc($emiQ);
                        $optrEmiCode = 'OPR_' . $emiRow['optr_id'] . '_' . $emiRow['payment_date'];

                        $summary = getOperatorEmiAmounts($con, $prtclrId, $optrCode, $optrEmiCode, $emiRow['month'], $emiRow['year'], $emiRow['total_emi'], '');

                        $tot_EMI_Value  = (float)$summary['total_emi'];
                        $paidAmt        = (float)$summary['paid_amt'];
                        $inprocessAmt   = (float)$summary['inprocess_amt'];
                        $emiBalance     = (float)$summary['balance_amt'];

                        if (($paidAmt + $inprocessAmt) > $tot_EMI_Value) {
                            throw new Exception('No EMI balance is available for ' . $optrEmiCode . '.');
                        }

                        if ($amountReq > ($emiBalance + 0.01)) {
                            throw new Exception('Insufficient EMI balance for ' . $optrEmiCode . '. Available balance is Rs. ' . number_format($emiBalance, 2) . ', but you are requesting Rs. ' . number_format($amountReq, 2) . '.');
                        }

                        $optrEmiCodeEsc = mysqli_real_escape_string($con, $optrEmiCode);
                        $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `rentEmiType`, `mapto_no_value`, `mapto_no_totpaid_value`, `mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($mainTablD, 'fin_optr_emi_details', 'optr_emi_code', '$optrEmiCodeEsc', '$optionValue', $tot_EMI_Value, $paidAmt, $inprocessAmt, $emiBalance, '$amountReq')");

                        if (!$dtls_tblquery) {
                            throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                        }

                        $selectedTotal += $amountReq;
                        $selectedCount++;
                    }

                    if ($selectedCount == 0) {
                        throw new Exception('Please select at least one Operator EMI.');
                    }

                    if (abs($selectedTotal - (float)$payreq_amt) > 0.01) {
                        throw new Exception('Total selected Operator EMI amount must equal the Reverse Mapping amount.');
                    }
                } else {
                    throw new Exception('Operator payment details not provided or invalid.');
                }
            } else {
                $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `mapto_no_value`, `mapto_no_totpaid_value`, `mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($mainTablD,'$mapto_tbl','$mapto_colmn','$mappingTo_no',$mapto_no_value,$mapto_no_totpaid_value,$mapto_no_tot_inproces,$mapto_no_Cl_blnc,'$payreq_amt')");

                if (!$dtls_tblquery) {
                    throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                }
            }
        }


        $Historyquery = mysqli_query($con, "INSERT INTO `fin_reversMappingsp_history`(`revmapId`, `status`, `stageNo`, `remark`, `descp`, `CreatedBy`, `createdDt`, `ip_address`) VALUES ('$mainTablD','$status','$stageNo','$statusNm','$descpp','$sessionid','$createdDateTime','$user_ip')");

        if (!$Historyquery) {
            throw new Exception('Error inserting into fin_reversMappingsp_history: ' . mysqli_error($con));
        }

        if ($isRequired == '0') {
            $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
            $menuid = getMenuById($con, $url);
            $isRequired = 99;

            // Attachment code goes hear 
            if (!empty($_FILES['attachment']['name']) && is_array($_FILES['attachment']['name'])) {

                $uploadedFiles = [];

                // 0. Create folder for this mainTablD if not exists
                $baseDir = __DIR__ . "/Uploads/" . $mainTablD;
                if (!is_dir($baseDir)) {
                    if (!mkdir($baseDir, 0777, true)) {
                        throw new Exception("Failed to create folder for ID $mainTablD");
                    }
                }

                foreach ($_FILES['attachment']['name'] as $fKey => $fileName) {
                    $fileTmp  = $_FILES['attachment']['tmp_name'][$fKey] ?? '';
                    $fileSize = $_FILES['attachment']['size'][$fKey] ?? 0;

                    // 1. Validate
                    if (!$fileName || $fileSize <= 0 || !is_uploaded_file($fileTmp)) {
                        throw new Exception("Empty or invalid file at key $fKey");
                    }

                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
                    if (!in_array($ext, $allowedExts)) {
                        throw new Exception("Invalid file type ($fileName)");
                    }
                    if ($fileSize > 4 * 1024 * 1024) {
                        throw new Exception("File too large ($fileName)");
                    }

                    // 2. Generate unique filename
                    $newfilename = "revmap_{$mainTablD}_" . uniqid() . "_{$fKey}.{$ext}";
                    $targetPath  = $baseDir . "/" . $newfilename;

                    // 3. Try compress/move
                    $moved = false;
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $image = ($ext === 'png') ? imagecreatefrompng($fileTmp) : imagecreatefromjpeg($fileTmp);
                        if ($image) {
                            $moved = imagejpeg($image, $targetPath, 40);
                            imagedestroy($image);
                        }
                    }
                    if (!$moved) {
                        $moved = move_uploaded_file($fileTmp, $targetPath);
                    }
                    if (!$moved) {
                        throw new Exception("File upload failed ($fileName)");
                    }

                    // Save path relative to Uploads folder (so you don’t store absolute path in DB)
                    $uploadedFiles[] = $newfilename;
                }

                // 4. Update DB with uploaded files (joined with # if multiple)
                $attachmentList = mysqli_real_escape_string($con, implode("#", $uploadedFiles));
                $updateSql = "UPDATE fin_reversMappingsp   SET attachment = '$attachmentList'   WHERE id = '$mainTablD'";
                if (!mysqli_query($con, $updateSql)) {
                    throw new Exception("Error updating attachment: " . mysqli_error($con));
                }

                mysqli_commit($con);
            } else {
                throw new Exception("No attachment uploaded for id $mainTablD");
            }
        }

        $UpdateQuery = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `rev_map_status`='$isRequired'  WHERE id='$allpayid'");

        if (!$UpdateQuery) {
            throw new Exception('Error inserting update fin_all_pay_request: ' . mysqli_error($con));
        }

        mysqli_commit($con);

        $main_table = "fin_reversMappingsp";
        $details_table = "fin_reversMappingsp_history";
        $refidcol = "revmapId";
        $approvercol = "CreatedBy";
        $approve_field = "status";


        $gettable = 'fin_reversMappingsp_history';
        $colfield1 = 'revmapId';
        $colfield2 = 'CreatedBy';
        $colfield3 = 'status';
        $stageColumnHistory = 'stageNo';

        if ($status == '1') {
            $notificationmsg = "Reverse Mapping Having Request number : $revMpa_pr_num is Final approved by: $Sessionname.";
            saveNotice($con, $pay_request_id, 'Reverse mapping', '', "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid", '', $notificationmsg, $sessionid, $sessionid, $createdDateTime);
        } else {
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $sessioniddeptid, $payreq_amt, $details_table, $refidcol, $mainTablD, $approvercol, $approve_field, $sessionid, 'stageNo', $organisation_id);

            $approverarray = array_filter(array_map('trim', explode(',', $approver)));

            for ($i = 0; $i < count($approverarray); $i++) {
                $approverValue = $approverarray[$i];
                $notificationmsg = "Reverse Mapping Having Request Number $revMpa_pr_num is Created by $Sessionname and is Pending For Verification from your side.";
                saveNotice($con, $mainTablD, 'Reverse Mapping', $revMpa_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$mainTablD", $payreq_amt, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
            }
        }
        $sub_sub_module  = "Other Payment Mapping";

        $module_dtls = "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$mainTablD";
        storeAllActivity($con, $module, $sub_module, $module_dtls, 'Raised', $user_ip, $sessionid, $sub_sub_module, "Pending For Mapping");

        echo json_encode(['status' => 'success', 'action' => '0', 'message' => 'Reverse Mapping Done successfully']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log($e->getMessage());
        echo json_encode(['status' => 'error', 'msg' => $msg, 'message' => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateInvEntry') {
    $requiredFields = ['payrqId', 'allpayid', 'otherPayid', 'pr_num', 'payreq_amt', 'organisation_id', 'prjid', 'subprj_id', 'othrhead', 'prtclrId', 'isRequired', 'descpp'];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || $_POST[$field] === '') {
            echo json_encode(['status' => 'error', 'message' => "Missing required field: $field"]);
            exit;
        }
    }

    $revmapId = $_POST['revmapId'];
    $payrqId = $_POST['payrqId'];
    $allpayid = $_POST['allpayid'];
    $otherPayid = $_POST['otherPayid'];
    $pr_num = $_POST['pr_num'];
    $revmap_pr_num = $_POST['revmap_pr_num'];
    $payreq_amt = $_POST['payreq_amt'];
    $organisation_id = $_POST['organisation_id'];
    $prjid = $_POST['prjid'];
    $subprj_id = $_POST['subprj_id'];
    $othrhead = $_POST['othrhead'];
    $prtclrId = $_POST['prtclrId'];
    $mappingTo_no = $_POST['mappingTo_no'];
    $isRequired = $_POST['isRequired'];
    $descpp = mysqli_real_escape_string($con, $_POST['descpp']);

    $stageNo = 0;
    $status = 0;
    $mapto_tbl = '';
    $mapto_colmn = '';

    if ($isRequired != '0') {
        if ($othrhead == '2') {
            $mapto_tbl = 'prj_joborder_req';
            $mapto_colmn = 'jon';
            $mapto_no_value         = isset($_POST['jobodrval']) ? $_POST['jobodrval'] : '';
            $mapto_no_totpaid_value = isset($_POST['paidamt']) ? $_POST['paidamt'] : '';
            $mapto_no_tot_inproces  = isset($_POST['prosAmnt']) ? $_POST['prosAmnt'] : '';
            $mapto_no_Cl_blnc       = isset($_POST['amtpend']) ? $_POST['amtpend'] : '';
        } else if ($othrhead == '1') {
            $mapto_tbl = 'prj_po_order';
            $mapto_colmn = 'po_no';
            $mapto_no_value         = isset($_POST['poCash']) ? $_POST['poCash'] : '';
            $mapto_no_totpaid_value = isset($_POST['totPaidPO']) ? $_POST['totPaidPO'] : '';
            $mapto_no_tot_inproces  = isset($_POST['totInpPO']) ? $_POST['totInpPO'] : '';
            $mapto_no_Cl_blnc       = isset($_POST['poBalance']) ? $_POST['poBalance'] : '';
        } else if ($othrhead == '73') {
            $idList = implode(',', $mappingTo_no);

            $sql = " SELECT rent_code FROM rent_entry_details WHERE id IN ($idList) ";

            $result = mysqli_query($con, $sql);

            if (!$result) {
                throw new Exception('Error fetching rent_code: ' . mysqli_error($con));
            }

            $rentCodes = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rentCodes[] = $row['rent_code'];
            }

            if (empty($rentCodes)) {
                throw new Exception('No rent_code found for the selected Rent EMI records.');
            }

            $mappingTo_no = implode(',', $rentCodes);

            $mappingTo_no  = mysqli_real_escape_string($con, $mappingTo_no);

            $mapto_tbl = 'rent_entry_details';
            $mapto_colmn = 'rent_code';
        } else if ($othrhead == '160') {
            $optrCode = getOperatorCodeById($con, $prtclrId);
            if ($optrCode == '') {
                echo json_encode(['status' => 'error', 'msg' => '1', 'message' => 'Operator ID not found.']);
                exit;
            }
            $mappingTo_no = mysqli_real_escape_string($con, $optrCode);
            $mapto_tbl = 'fin_optr_emi_details';
            $mapto_colmn = 'optr_id';
        }
    }

    if (!is_numeric($payrqId) || !is_numeric($allpayid) || !is_numeric($otherPayid) || !is_numeric($prjid) || !is_numeric($subprj_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID values.']);
        exit;
    }

    mysqli_begin_transaction($con);
    try {

        $updateMainTable = mysqli_query($con, " UPDATE `fin_reversMappingsp` SET   `othrhead` = '$othrhead', `prtclrId` = '$prtclrId', `mapto_tbl` = '$mapto_tbl', `mapto_colmn` = '$mapto_colmn', `mapto_no` = '$mappingTo_no', `status` = '$status', `stageNo` = '$stageNo' WHERE `id` = '$revmapId' ");

        if (!$updateMainTable) {
            throw new Exception('Error updating fin_reversMappingsp: ' . mysqli_error($con));
        }

        if ($isRequired != '0') {
            if ($othrhead == '73') {

                $updateDtlTable = mysqli_query($con, "DELETE FROM fin_reversMapping_dtlsp WHERE revmapId = '$revmapId'");
                if (!$updateDtlTable) {
                    throw new Exception('Error deleting from fin_reversMapping_dtlsp: ' . mysqli_error($con));
                }

                if (isset($_POST['payments']) && is_array($_POST['payments'])) {

                    foreach ($_POST['payments'] as $id => $data) {

                        if (empty($data['checked'])) {
                            continue;
                        }

                        $RentEMicode_id = (int) $id;
                        $rentEmiCode   = $data['rent_emi_code'] ?? '';
                        $option        = $data['option'] ?? '';
                        $amountReq     = (float) ($data['amount'] ?? 0);

                        if ($RentEMicode_id == '' || $rentEmiCode == '') {
                            throw new Exception('Payment EMI code  is missing while form submission ');
                        }
                        if ($option === 'partial') {
                            $optionValue = 0;
                        } elseif ($option === 'full') {
                            $optionValue = 1;
                        } else {
                            throw new Exception('Payment option is missing for EMI code: ' . $rentEmiCode);
                        }

                        if ($amountReq <= 0) {
                            throw new Exception('Invalid amount for EMI code: ' . $rentEmiCode);
                        }


                        $mapto_tbl = 'rent_emi_details';
                        $mapto_colmn = 'rent_emi_code';

                        // Rent Payments EMI Value , EMI Presnet Balance, EMI Inprocess Value, EMI Paid Value Calculation Code Goes hear #Sree 03-01-2026
                        $summary = getInvoiceAndJoAmountsCashWise($con, $prtclrId, $rentEmiCode, $RentEMicode_id, '', $revmapId);

                        $tot_EMI_Value                = $summary['totalEmiValue'];
                        $AssignApvAmountRnetEMi       = $summary['AssignApvAmountRnetEMi'];
                        $TotRntCodeWiseImpsAmnt       = $summary['TotRntCodeWiseImpsAmnt'];
                        $emiBalance                   = $summary['balanceamntRentEmiWise'];

                        $tot = $TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi;

                        if ($tot > $tot_EMI_Value) {
                            throw new Exception('No EMI balance is available for EMI Code ' . $rentEmiCode . '. Total requested amount (' . number_format($tot, 2) . ') exceeds the total EMI value (' . number_format($tot_EMI_Value, 2) . ').');
                        }

                        if ($amountReq > $emiBalance) {
                            throw new Exception('Insufficient EMI balance for EMI Code ' . $rentEmiCode . '. Available balance is Rs. ' . number_format($emiBalance, 2) . ', but you are requesting Rs. ' . number_format($amountReq, 2) . '.');
                        }

                        $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `rentEmiType`, `mapto_no_value`, `mapto_no_totpaid_value`,`mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($revmapId, '$mapto_tbl', '$mapto_colmn', '$rentEmiCode', '$optionValue', $tot_EMI_Value, $AssignApvAmountRnetEMi, $TotRntCodeWiseImpsAmnt,  $emiBalance, '$amountReq')");

                        if (!$dtls_tblquery) {
                            throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                        }
                    }
                } else {
                    throw new Exception('Payment details not provided or invalid.');
                }
            } else if ($othrhead == '160') {

                $updateDtlTable = mysqli_query($con, "DELETE FROM fin_reversMapping_dtlsp WHERE revmapId = '$revmapId'");
                if (!$updateDtlTable) {
                    throw new Exception('Error deleting from fin_reversMapping_dtlsp: ' . mysqli_error($con));
                }

                if (isset($_POST['payments']) && is_array($_POST['payments'])) {
                    $optrCode = getOperatorCodeById($con, $prtclrId);
                    $optrCodeEsc = mysqli_real_escape_string($con, $optrCode);
                    $selectedTotal = 0;
                    $selectedCount = 0;

                    foreach ($_POST['payments'] as $id => $data) {

                        if (empty($data['checked'])) {
                            continue;
                        }

                        $emiRowId  = (int)$id;
                        $option    = isset($data['option']) ? $data['option'] : '';
                        $amountReq = isset($data['amount']) ? (float)$data['amount'] : 0;

                        if ($option === 'partial') {
                            $optionValue = 0;
                        } elseif ($option === 'full') {
                            $optionValue = 1;
                        } else {
                            throw new Exception('Payment option is missing for selected Operator EMI.');
                        }

                        if ($amountReq <= 0) {
                            throw new Exception('Invalid amount for selected Operator EMI.');
                        }

                        $emiQ = mysqli_query($con, "SELECT * FROM fin_optr_emi_details WHERE id = '$emiRowId' AND optr_id = '$optrCodeEsc' AND status = '1' LIMIT 1");
                        if (!$emiQ || mysqli_num_rows($emiQ) == 0) {
                            throw new Exception('Operator EMI record not found.');
                        }
                        $emiRow = mysqli_fetch_assoc($emiQ);
                        $optrEmiCode = 'OPR_' . $emiRow['optr_id'] . '_' . $emiRow['payment_date'];

                        $summary = getOperatorEmiAmounts($con, $prtclrId, $optrCode, $optrEmiCode, $emiRow['month'], $emiRow['year'], $emiRow['total_emi'], $revmapId);

                        $tot_EMI_Value  = (float)$summary['total_emi'];
                        $paidAmt        = (float)$summary['paid_amt'];
                        $inprocessAmt   = (float)$summary['inprocess_amt'];
                        $emiBalance     = (float)$summary['balance_amt'];

                        if (($paidAmt + $inprocessAmt) > $tot_EMI_Value) {
                            throw new Exception('No EMI balance is available for ' . $optrEmiCode . '.');
                        }

                        if ($amountReq > ($emiBalance + 0.01)) {
                            throw new Exception('Insufficient EMI balance for ' . $optrEmiCode . '. Available balance is Rs. ' . number_format($emiBalance, 2) . ', but you are requesting Rs. ' . number_format($amountReq, 2) . '.');
                        }

                        $optrEmiCodeEsc = mysqli_real_escape_string($con, $optrEmiCode);
                        $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `rentEmiType`, `mapto_no_value`, `mapto_no_totpaid_value`, `mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($revmapId, 'fin_optr_emi_details', 'optr_emi_code', '$optrEmiCodeEsc', '$optionValue', $tot_EMI_Value, $paidAmt, $inprocessAmt, $emiBalance, '$amountReq')");

                        if (!$dtls_tblquery) {
                            throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                        }

                        $selectedTotal += $amountReq;
                        $selectedCount++;
                    }

                    if ($selectedCount == 0) {
                        throw new Exception('Please select at least one Operator EMI.');
                    }

                    if (abs($selectedTotal - (float)$payreq_amt) > 0.01) {
                        throw new Exception('Total selected Operator EMI amount must equal the Reverse Mapping amount.');
                    }
                } else {
                    throw new Exception('Operator payment details not provided or invalid.');
                }
            } else {
                $updateDtlTable = mysqli_query($con, "DELETE FROM `fin_reversMapping_dtlsp` WHERE `revmapId` = '$revmapId' ");

                if (!$updateDtlTable) {
                    throw new Exception('Error updating fin_reversMapping_dtlsp: ' . mysqli_error($con));
                }
                $dtls_tblquery = mysqli_query($con, "INSERT INTO `fin_reversMapping_dtlsp`(`revmapId`, `mapto_tbl`, `mapto_colmn`, `mapto_no`, `mapto_no_value`, `mapto_no_totpaid_value`, `mapto_no_tot_inproces`, `mapto_no_Cl_blnc`, `mapping_amount`) VALUES ($revmapId,'$mapto_tbl','$mapto_colmn','$mappingTo_no',$mapto_no_value,$mapto_no_totpaid_value,$mapto_no_tot_inproces,$mapto_no_Cl_blnc,'$payreq_amt')");

                if (!$dtls_tblquery) {
                    throw new Exception('Error inserting into fin_reversMapping_dtlsp: ' . mysqli_error($con));
                }
            }
        }

        $querydt3 = mysqli_query($con, "UPDATE fin_reversMappingsp_history SET status='94' WHERE revmapId='$revmapId'");
        if (!$querydt3) throw new Exception(mysqli_error($con));

        $Historyquery = mysqli_query($con, "INSERT INTO `fin_reversMappingsp_history`(`revmapId`, `status`, `stageNo`, `remark`, `descp`, `CreatedBy`, `createdDt`, `ip_address`) VALUES ('$revmapId','$status','$stageNo','Request Updated','$descpp','$sessionid','$createdDateTime','$user_ip')");

        if (!$Historyquery) {
            throw new Exception('Error inserting into fin_reversMappingsp_history: ' . mysqli_error($con));
        }

        if ($isRequired == '0') {
            $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
            $menuid = getMenuById($con, $url);

            // ---------------- ATTACHMENT HANDLING ----------------
            $folderPath = __DIR__ . "/Uploads/$revmapId/"; // absolute path for safety

            $presentFiles = [];
            $removed_files = [];

            // Handle removed_files (could be array or comma-separated)
            $removeFiles = $_POST['removed_files'] ?? [];
            if (is_array($removeFiles)) {
                $removed_files = $removeFiles;
            } elseif (!empty($removeFiles)) {
                $removed_files = array_filter(array_map('trim', explode(',', $removeFiles)));
            }

            // Fetch existing attachments from DB
            $sql = "SELECT attachment FROM fin_reversMappingsp WHERE id = '$revmapId'";
            $result = mysqli_query($con, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                if (!empty($row['attachment'])) {
                    $presentFiles = array_filter(array_map('trim', explode('#', $row['attachment'])));
                }
            }

            // Get kept (not removed) old files
            $tokeptfiles = array_diff($presentFiles, $removed_files);

            // Physically delete removed files (optional)
            foreach ($removed_files as $filePath) {
                $safeName = basename($filePath);
                $fullPath = $folderPath . $safeName;
                if (is_file($fullPath)) {
                    unlink($fullPath);
                }
            }

            // ---------------- FILE UPLOAD ----------------
            $uploadedFiles = [];

            if (!empty($_FILES['attachment']['name']) && is_array($_FILES['attachment']['name'])) {
                // Ensure upload folder exists
                if (!is_dir($folderPath)) {
                    if (!mkdir($folderPath, 0777, true)) {
                        throw new Exception("Failed to create upload folder for ID $revmapId");
                    }
                }

                foreach ($_FILES['attachment']['name'] as $fKey => $fileName) {
                    $fileTmp  = $_FILES['attachment']['tmp_name'][$fKey] ?? '';
                    $fileSize = $_FILES['attachment']['size'][$fKey] ?? 0;
                    $fileErr  = $_FILES['attachment']['error'][$fKey] ?? 0;

                    // Skip empty upload slots
                    if (empty($fileName)) continue;

                    // Validate error code first
                    if ($fileErr !== UPLOAD_ERR_OK) {
                        throw new Exception("Upload error (code $fileErr) for file: $fileName");
                    }

                    // Validate file data
                    if ($fileSize <= 0 || !is_uploaded_file($fileTmp)) {
                        throw new Exception("Empty or invalid file: $fileName");
                    }

                    // Check file extension
                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
                    if (!in_array($ext, $allowedExts)) {
                        throw new Exception("Invalid file type: $fileName");
                    }

                    // Check file size (limit = 4MB)
                    if ($fileSize > 4 * 1024 * 1024) {
                        throw new Exception("File too large: $fileName");
                    }

                    // Generate unique name
                    $newfilename = "revmap_{$revmapId}_" . uniqid() . "_{$fKey}.{$ext}";
                    $targetPath  = $folderPath . $newfilename;

                    // Try compress for images
                    $moved = false;
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $image = ($ext === 'png') ? @imagecreatefrompng($fileTmp) : @imagecreatefromjpeg($fileTmp);
                        if ($image) {
                            $moved = imagejpeg($image, $targetPath, 40);
                            imagedestroy($image);
                        }
                    }

                    // Fallback: normal move
                    if (!$moved) {
                        $moved = move_uploaded_file($fileTmp, $targetPath);
                    }

                    if (!$moved) {
                        throw new Exception("File upload failed for: $fileName");
                    }

                    $uploadedFiles[] = $newfilename;
                }
            }

            // ---------------- FINAL FILE LIST ----------------
            $finalPresentFiles = array_merge($tokeptfiles, $uploadedFiles);

            // Update DB with new attachment list
            $attachmentList = mysqli_real_escape_string($con, implode('#', $finalPresentFiles));
            $updateSql = "UPDATE fin_reversMappingsp SET attachment = '$attachmentList' WHERE id = '$revmapId'";
            if (!mysqli_query($con, $updateSql)) {
                throw new Exception("Error updating attachment: " . mysqli_error($con));
            }
        }


        $UpdateQuery = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `rev_map_status`='$isRequired'  WHERE id='$allpayid'");

        if (!$UpdateQuery) {
            throw new Exception('Error inserting update fin_all_pay_request: ' . mysqli_error($con));
        }


        $main_table = "fin_reversMappingsp";
        $details_table = "fin_reversMappingsp_history";
        $refidcol = "revmapId";
        $approvercol = "CreatedBy";
        $approve_field = "status";

        if ($status == '1') {
            $notificationmsg = "Reverse Mapping Having Request number : $revmap_pr_num is Final approved by: $Sessionname.";
            saveNotice($con, $pay_request_id, 'Reverse mapping', '', "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid", '', $notificationmsg, $sessionid, $sessionid, $createdDateTime);
        } else {
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $sessioniddeptid, $payreq_amt, $details_table, $refidcol, $revmapId, $approvercol, $approve_field, $sessionid, 'stageNo', $organisation_id);
            $approverarray = array_filter(array_map('trim', explode(',', $approver)));

            for ($i = 0; $i < count($approverarray); $i++) {
                $approverValue = $approverarray[$i];
                $notificationmsg = "Reverse Mapping Having Request Number $revmap_pr_num is Updated by $Sessionname and is Pending For Verification from your side.";
                saveNotice($con, $revmapId, 'Reverse Mapping', $revmap_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId", $payreq_amt, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
            }
        }
        mysqli_commit($con);
        if ($isRequired == '0') {
            foreach ($removed_files as $filePath) {
                $filePath = basename($filePath); // prevent directory traversal
                $fullPath = __DIR__ . '/Uploads/' . $filePath;
                if (is_file($fullPath)) {
                    unlink($fullPath);
                }
            }
        }
        $sub_sub_module  = "Other Payment Mapping";

        $module_dtls = "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId";
        storeAllActivity($con, $module, $sub_module, $module_dtls, 'Updated', $user_ip, $sessionid, $sub_sub_module, "All Mapped");

        echo json_encode(['status' => 'success', 'action' => '0', 'message' => 'Reverse Mapping request Detils Update successfully']);
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log($e->getMessage());
        echo json_encode(['status' => 'error', 'msg' => $msg, 'message' => $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['formType'] ?? '';

    $common_required_fields = [
        'revmapId' => 'Reverse Mapping ID is Required',
        'createdByID' => 'Created By ID is Required',
        'revmap_pr_num' => 'Request Number is Required',
        'organisation_id' => 'Organisation ID is Required',
        'prjid' => 'Project ID is Required',
        'subprj_id' => 'Subproject ID is Required',
        'Revmap_payreq_amt' => 'Request Amount is Required',
        'status' => 'Status is Required',
        'stageNo' => 'Stage Number is Required',
        'payrqId' => 'Payment Request ID is Required',
        'allpayid' => 'All Payment ID is Required',
    ];

    // All Activity Details | Santosh
    $previousPageURL = $_POST['previousPageURLs'] ?? '';
    $pageName        = basename(parse_url($previousPageURL, PHP_URL_PATH));
    if ($pageName == 'reverse_mapNotRqFormApvlList.php') {
        $sub_sub_module  = "Not Required Reverse Mapping Request Approval";
    } else if ($pageName == 'reverse_mapReport.php') {
        $sub_sub_module  = "Unmapped and Mapped Payments";
    } else if ($pageName == 'OthpayReversemapList.php') {
        $sub_sub_module  = "Unmapped Payments and My Mapped Payments";
    } else {
        $sub_sub_module  = "Reverse Mapping Request Approval";
    }
    // End

    if (in_array($formType, ['ApproveSubmit', 'CancelSubmit', 'RecheckSubmit', 'HoldSubmit', 'ReleaseSubmit'])) {
        foreach ($common_required_fields as $field => $label) {
            if (!isset($_POST[$field]) || $_POST[$field] === '') {
                echo json_encode(['status' => 'error', 'message' => "$label"]);
                exit();
            }
        }

        $revmapId = $_POST['revmapId'];
        $createdByID = $_POST['createdByID'];
        $revmap_pr_num = mysqli_real_escape_string($con, $_POST['revmap_pr_num']);
        $organisation_id = $_POST['organisation_id'];
        $prjid = $_POST['prjid'];
        $subprj_id = $_POST['subprj_id'];
        $Revmap_payreq_amt = $_POST['Revmap_payreq_amt'];
        $status = $_POST['status'];
        $stageNo = $_POST['stageNo'];
        $payrqId = $_POST['payrqId'];
        $allpayid = $_POST['allpayid'];
        $isRequired = $_POST['isRequired'];

        if ($isRequired == '0') {
            $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
            $menuid = getMenuById($con, $url);
        } else {
            $url = "finance/reverseMaping/OthpayReversemapList.php";
            $menuid = getMenuById($con, $url);
        }

        $InvCreatordeptid = getdeptid($con, $createdByID);

        $main_table = "fin_reversMappingsp";
        $details_table = "fin_reversMappingsp_history";
        $refidcol = "revmapId";
        $approvercol = "CreatedBy";
        $approve_field = "status";

        mysqli_begin_transaction($con);

        try {

            function handleReverseMapAction($con, $Revmap_payreq_amt, $main_table, $details_table, $refidcol, $revmapId, $stageNo, $presentStatus, $remark, $messageField, $sessionid, $createdDateTime, $user_ip, $revmap_pr_num, $Sessionname, $createdByID, $payrqId, $allpayid, $actionLabel, $sub_sub_module)
            {
                $descp = mysqli_real_escape_string($con, $_POST[$messageField]);

                $sqlCheck = mysqli_query($con, "SELECT status, stageNo FROM $main_table WHERE id='$revmapId'");
                if (!$sqlCheck) throw new Exception(mysqli_error($con));
                $row = mysqli_fetch_object($sqlCheck);

                if ($row->status == $presentStatus && $row->stageNo == $stageNo) {
                    throw new Exception('Unable to process your request! Multiple submission not allowed.');
                }

                if ($presentStatus == '95') {
                    if ($presentStatus == '95' && $stageNo != 0) $presentStatusMntbl = 2;
                    if ($presentStatus == '95' && $stageNo == 0) $presentStatusMntbl = 0;
                } else {
                    $presentStatusMntbl = $presentStatus;
                }

                $querydt = mysqli_query($con, "UPDATE $main_table SET status='$presentStatusMntbl', stageNo='$stageNo' WHERE id='$revmapId'");
                if (!$querydt) throw new Exception(mysqli_error($con));

                $hisquery = mysqli_query($con, "INSERT INTO $details_table ($refidcol, status, stageNo, remark, descp, CreatedBy, createdDt, ip_address) VALUES ('$revmapId','$presentStatus','$stageNo','$remark','$descp','$sessionid','$createdDateTime','$user_ip')");
                if (!$hisquery) throw new Exception(mysqli_error($con));

                $module          = "Finance";
                $sub_module      = "Reverse Mapping";

                $module_dtls = "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId";
                storeAllActivity($con, $module, $sub_module, $module_dtls, "$actionLabel", $user_ip, $sessionid, $sub_sub_module, "N/A");

                $notificationmsg = "Reverse Mapping having Request Number: $revmap_pr_num is $actionLabel by: $Sessionname.";
                saveNotice($con, $payrqId, 'Reverse mapping', $revmap_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId", $Revmap_payreq_amt, $notificationmsg, $createdByID, $sessionid, $createdDateTime);
            }

            switch ($formType) {
                case 'ApproveSubmit':
                    $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);
                    $resultdatas = getapprovaldetails($con, $menuid, $stageNo, $Revmap_payreq_amt, $revmapId, $status, $details_table, $refidcol, $approvercol, $approve_field);
                    list($nstatus, $custage, $apstatus, $remark, $apprvstageno) = $resultdatas;

                    if (in_array($row->status, ['1', '6', '3', '4'])) throw new Exception('Unable to process your request! Multiple submission not allowed.');

                    $timeLimit = date("Y-m-d H:i:s", strtotime("-3 minutes"));
                    $checkHistory = mysqli_query($con, "SELECT id FROM $details_table WHERE $refidcol = '$revmapId' AND status = '$apstatus' AND stageNo = '$apprvstageno' AND CreatedBy = '$sessionid' AND createdDt >= '$timeLimit'");
                    if (mysqli_num_rows($checkHistory) > 0) {
                        echo json_encode(['status' => 'skip', 'message' => 'Duplicate approval within 3 minutes not allowed.']);
                        exit;
                    }

                    $updateMain = mysqli_query($con, "UPDATE $main_table SET status='$nstatus', stageNo='$custage' WHERE id='$revmapId'");
                    if (!$updateMain) throw new Exception("Main table update failed: " . mysqli_error($con));

                    $insertHistory = mysqli_query($con, "INSERT INTO $details_table ($refidcol, status, stageNo, remark, descp, CreatedBy, createdDt, ip_address) VALUES ('$revmapId', '$apstatus', '$apprvstageno', '$remark', '$descp', '$sessionid', '$createdDateTime', '$user_ip')");
                    if (!$insertHistory) throw new Exception("History insert failed: " . mysqli_error($con));

                    if ($nstatus == '1') {
                        $notificationmsg = "Reverse Mapping Having Request number : $revmap_pr_num is Final approved by: $Sessionname.";
                        saveNotice($con, $payrqId, 'Reverse mapping', $revmap_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId", $Revmap_payreq_amt, $notificationmsg, $createdByID, $sessionid, $createdDateTime);

                        // All Activity Details | Santosh
                        $sts_dtls = "Final Approved"; // put action status details
                    } else {
                        $approver = checkbutton($con, $menuid, $custage, $nstatus, $prjid, $subprj_id, $InvCreatordeptid, $Revmap_payreq_amt, $details_table, $refidcol, $revmapId, $approvercol, $approve_field, $createdByID, 'stageNo', $organisation_id);
                        $approverarray = array_filter(array_map('trim', explode(',', $approver)));

                        for ($i = 0; $i < count($approverarray); $i++) {
                            $approverValue = $approverarray[$i];
                            $notificationmsg = "Reverse Mapping Having Request Number $revmap_pr_num is Approved by $Sessionname and is Pending For Verification from your side.";
                            saveNotice($con, $revmapId, 'Reverse Mapping', $revmap_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId", $Revmap_payreq_amt, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
                        }

                        // All Activity Details | Santosh
                        $sts_dtls = "Approved"; // put action status details
                    }

                    $module_dtls = "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, "N/A");

                    break;

                case 'CancelSubmit':
                    $presentStatus = 6;
                    $remark = "Rejected";
                    $_POST['cancel_rf'] = $_POST['cancel_rf'] ?? '';

                    if ($row->status == $presentStatus && $row->stageNo == $stageNo) {
                        throw new Exception('Unable to process your request! Multiple submission not allowed.');
                    }

                    $querydt = mysqli_query($con, "UPDATE `$main_table` SET `status`='$presentStatus', `stageNo`='$stageNo' WHERE `id`='$revmapId'");
                    if (!$querydt) throw new Exception("Update failed: " . mysqli_error($con));

                    $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);

                    $hisquery = mysqli_query($con, "INSERT INTO `$details_table` (`$refidcol`, `status`, `stageNo`, `remark`, `descp`, `CreatedBy`, `createdDt`, `ip_address`) 
                    VALUES ('$revmapId','$presentStatus','$stageNo','$remark','$descp','$sessionid','$createdDateTime','$user_ip')");
                    if (!$hisquery) throw new Exception("Insert history failed: " . mysqli_error($con));

                    $UpdateQuery = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `rev_map_status` = '0' WHERE `id` = '$allpayid'");
                    if (!$UpdateQuery) throw new Exception("Error updating fin_all_pay_request: " . mysqli_error($con));

                    $notificationmsg = "Reverse mapping having Request Number: $revmap_pr_num is Rejected by: $Sessionname.";
                    saveNotice($con, $payrqId, 'Reverse mapping', $revmap_pr_num, "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId", $Revmap_payreq_amt, $notificationmsg, $createdByID, $sessionid, $createdDateTime);

                    $module_dtls = "finance/reverseMaping/reverse_mapFormVw.php?payrq=$payrqId&allpay=$allpayid&revmpId=$revmapId";
                    storeAllActivity($con, $module, $sub_module, $module_dtls, "Cancelled", $user_ip, $sessionid, $sub_sub_module, "N/A");

                    break;

                case 'RecheckSubmit':
                    handleReverseMapAction($con, $Revmap_payreq_amt, $main_table, $details_table, $refidcol, $revmapId, $stageNo, 3, "Rechecked", 'rechk_msg', $sessionid, $createdDateTime, $user_ip, $revmap_pr_num, $Sessionname, $createdByID, $payrqId, $allpayid, 'Rechecked', $sub_sub_module);
                    break;

                case 'HoldSubmit':
                    handleReverseMapAction($con, $Revmap_payreq_amt, $main_table, $details_table, $refidcol, $revmapId, $stageNo, 4, "Holded", 'hold_msg', $sessionid, $createdDateTime, $user_ip, $revmap_pr_num, $Sessionname, $createdByID, $payrqId, $allpayid, 'put on Hold', $sub_sub_module);
                    break;

                case 'ReleaseSubmit':
                    handleReverseMapAction($con, $Revmap_payreq_amt, $main_table, $details_table, $refidcol, $revmapId, $stageNo, 95, "Released", 'release_msg', $sessionid, $createdDateTime, $user_ip, $revmap_pr_num, $Sessionname, $createdByID, $payrqId, $allpayid, 'Released', $sub_sub_module);
                    break;
            }

            mysqli_commit($con);
            echo json_encode(['status' => 'success', 'message' => "Reverse Mapping $formType successfully."]);
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
        }
    }
}

// For Other Dyanmic data getting code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'SelectOPtionFetch') {
    $headNm = $_POST['headNm'];
    $supquery = mysqli_query($con, "SELECT id, subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$headNm'");
    $lnkwith = $col_nm = '';

    if ($res = mysqli_fetch_object($supquery)) {
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;
    } ?>
    <div class="form-group mb-1">
        <select name="prtclrNm" id="prtclrNm" class="form-control select2" onChange="load_data('', 0, '1')">
            <option value="">Select Particular</option>
            <?php
            if (!empty($lnkwith) && !empty($col_nm)) {
                $query = mysqli_query($con, "SELECT id, `$col_nm` AS col_value FROM `$lnkwith` WHERE id IS NOT NULL ORDER BY `$col_nm` ASC");
                while ($res = mysqli_fetch_object($query)) {
                    echo "<option value='{$res->id}'>{$res->col_value}</option>";
                }
            } else {
                echo "<option value=''> -NA- </option>";
            }
            ?>
        </select>
    </div>
<?php
}

// Supplier PO wise Total value and cash value with Total  Inprocess amount and Paid Amount fethicng for calculation po wise balance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'fetchPODetailsAmont') {

    $response = [];
    $po_nm = mysqli_real_escape_string($con, $_POST['ponum']);
    $RevmapeditId = $_POST['RevmapeditId'] ?? '';
    $fetchExceptThisRevMap = ($RevmapeditId !== '') ? "AND id != '$RevmapeditId'" : '';

    $DirectPOEdit = $_POST['DirectPOEdit'] ?? '';
    $fetchExceptThisDpay = ($DirectPOEdit !== '') ? "AND id != '$DirectPOEdit'" : '';
    $payType = $_POST['payType'] ?? '';
    $fetchExceptThisDpay2 = ($payType === 'Debit to PO') ? "AND paymentType = '$payType'" : '';

    // Helper function
    function fetchSum(mysqli $con, string $query, string $field): float
    {
        if (!$res = mysqli_query($con, $query)) return 0;
        $row = mysqli_fetch_assoc($res);
        return isset($row[$field]) ? (float)$row[$field] : 0;
    }

    $query = "SELECT po.total_sum_all, org.organisation, org.id AS orgId, terms.lc_amnt, terms.chque_amnt FROM prj_po_order po JOIN pur_po_terms terms ON po.unique_id = terms.unique_id JOIN prj_organisation org ON org.id = po.org_id WHERE po.status = '1' AND po.po_acceptance_status = '1' AND po.po_no = '$po_nm' LIMIT 1";

    $po_details = mysqli_query($con, $query);

    if ($po_details && mysqli_num_rows($po_details) > 0) {
        $po = mysqli_fetch_object($po_details);
        $po_cash_Amount = (float)$po->total_sum_all - ((float)$po->chque_amnt + (float)$po->lc_amnt); // PO Cash value

        // Fetch amounts
        // ---------------------------------------------------Start of  Supplier Assignment & Reqeust part ------------------------------------
        function calculateAssignedAmounts($con, $po_nm)
        {
            $sql = "SELECT x.id AS EntId,  x.pr_paid_amnt AS PaidAmnt,   y.preqnum AS PayRequestNum, x.req_num as IndividualReqNumber,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM fin_payment_entry_supplier x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE  y.trnscto = 'Supplier' AND y.trnsc_type = 'Debit' AND x.ponum = '$po_nm' AND x.pr_numbr != '' AND (x.other_charges_id = '0' OR x.other_charges_id IS NULL) AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id";
            // echo $sql; echo "<hr>";
            $sqAssignEnt = mysqli_query($con, $sql);

            $amounts = [
                'AssignAllAmount' => 0.0,
                'AssignPendingAmount' => 0.0,
                'AssignApproevAmount' => 0.0
            ];
            $PaidAmnt = 0;
            if ($sqAssignEnt) {
                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                    $PaidAmnt = $res->PaidAmnt;
                    $PayRequestNum = $res->PayRequestNum;
                    $PayRequestId = $res->PayRequestId;
                    $AssignStatus = $res->pay_approval_stat;
                    $BankTranscDate = $res->BankTranscDate;

                    // Add to pending by default, unless it is an approved record
                    if ($AssignStatus != '2') {
                        $amounts['AssignPendingAmount'] += $PaidAmnt;
                    }
                    if ($AssignStatus == '2') {
                        $amounts['AssignApproevAmount'] += $PaidAmnt;
                    }
                    if ($BankTranscDate > '2024-01-01') {
                        // For approved payments, check if BankTranscDate and PayRequest conditions are met
                        if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                            $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' AND payreq_status = '1'";
                            $sqlCheckResult = mysqli_query($con, $sqlCheck);
                            if ($sqlCheckResult) {
                                while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                    $payreq_dt = $resCheck->payreq_dt;
                                    // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                    if ($payreq_dt > '2024-01-01') {
                                        $amounts['AssignAllAmount'] += $PaidAmnt;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            return $amounts;
        }
        // Assginment Supplier
        $supplierAmounts = calculateAssignedAmounts($con, $po_nm);
        $variablesSplrPOFiltr['AssignAllAmountSupplier'] = $supplierAmounts['AssignAllAmount'];
        $variablesSplrPOFiltr['AssignPendingAmountSupplier'] = $supplierAmounts['AssignPendingAmount'];
        $variablesSplrPOFiltr['AssignApproveAmountSupplier'] = $supplierAmounts['AssignApproevAmount'];

        //Reqeust Supplier
        $supplierReqPendingQ = mysqli_query($con, "SELECT SUM(x.payreq_amt) AS suplrReqPen FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier y ON (x.pay_request_id = y.payreq_id) WHERE x.payreq_status NOT IN ('1','6')  AND y.po_num='" . $po_nm . "'");
        $suplrReq34 = mysqli_fetch_object($supplierReqPendingQ);
        $variablesSplrPOFiltr['suplrReqPendingAmnt'] = (float)($suplrReq34->suplrReqPen ? $suplrReq34->suplrReqPen : 0);

        $supplierAllapvReq = mysqli_query($con, "SELECT SUM(x.payreq_amt) AS suplrReqAll FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier y ON (x.pay_request_id = y.payreq_id) WHERE x.payreq_status ='1'  AND y.po_num='" . $po_nm . "' AND x.payreq_dt > '2024-01-01'");
        $suplrReq347 = mysqli_fetch_object($supplierAllapvReq);
        $variablesSplrPOFiltr['suplrReqAllapvAmnt'] = (float)($suplrReq347->suplrReqAll ? $suplrReq347->suplrReqAll : 0);

        // -------------------------------------------------End of  Supplier Assignment & Reqeust part ------------------------------------



        // ---------------------------------------------------Start of  Reverse mapping part ------------------------------------// 
        $AssignPending_oth_amount = mysqli_query($con, "SELECT SUM(a.paid_othr_amt) AS oth_sum_pay FROM fin_payment_entry_others a INNER JOIN fin_payment_entry b ON a.payent_id = b.id INNER JOIN fin_reversMappingsp x ON x.payrqId = a.pay_rqst_id WHERE x.mapto_no = '" . $po_nm . "' AND b.pay_approval_stat IN ('0','1') AND x.status='1'");
        $AssignPending_oth_Amnt = mysqli_fetch_object($AssignPending_oth_amount); // After Revers mapping is approved then it will check as other paymetn entry  status 
        $variablesSplrPOFiltr['AssignPending_Oth'] = (float)(isset($AssignPending_oth_Amnt->oth_sum_pay) ? $AssignPending_oth_Amnt->oth_sum_pay : 0);

        $otherAssignAllAmount = mysqli_query($con, "SELECT b.preqnum AS PayRequestNum, a.pay_rqst_id AS PayRequestId, r.transac_amt as EntryAmount, b.pay_approval_stat  FROM fin_payment_entry_others a INNER JOIN fin_payment_entry b ON a.payent_id = b.id INNER JOIN fin_banking_imports r ON b.bnkimprt_id = r.id INNER JOIN fin_reversMappingsp c ON c.payrqId = a.pay_rqst_id  WHERE c.mapto_no = '" . $po_nm . "' AND b.pay_approval_stat NOT IN ('3','6') AND c.status ='1' AND r.transac_dt > '2024-01-01' GROUP BY b.id"); // After Revers mapping is approved then it will check as other paymetn request status 
        while ($res = mysqli_fetch_object($otherAssignAllAmount)) {
            $PaidAmnt = $res->EntryAmount;
            $PayRequestNum = $res->PayRequestNum;
            $PayRequestId = $res->PayRequestId;
            $AssignStatus = $res->pay_approval_stat;
            if ($AssignStatus == '2') {
                $variablesSplrPOFiltr['AssignApproveAmount_Oth'] += $PaidAmnt;
            }
            // For approved payments, check if BankTranscDate and PayRequest conditions are met
            if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE payreq_status = '1' AND  (pay_request_id = '$PayRequestId'  OR pr_num ='$PayRequestNum') ";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                if ($sqlCheckResult) {
                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                        $payreq_dt = $resCheck->payreq_dt;
                        // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                        if ($payreq_dt > '2024-01-01') {
                            $variablesSplrPOFiltr['AssignAllAmount_Oth'] += $PaidAmnt;
                        }
                    }
                }
            }
        }

        $revmapingInproc = mysqli_query($con, "SELECT sum(payreq_amt) as inprocRev FROM fin_reversMappingsp WHERE mapto_no='" . $po_nm . "' AND status NOT IN ('1','6') $fetchExceptThisRevMap"); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table AND (this is other payment reqeust data)
        $revMapinp = mysqli_fetch_object($revmapingInproc);
        $variablesSplrPOFiltr['RevmappingReqPending_Oth'] = (float)($revMapinp->inprocRev ? $revMapinp->inprocRev : 0);

        $revmapingApprove = mysqli_query($con, "SELECT sum(x.payreq_amt) as revApprove FROM fin_reversMappingsp x  INNER JOIN fin_all_pay_request y ON (x.allpayid = y.id) WHERE x.mapto_no='" . $po_nm . "' AND x.status ='1' AND y.payreq_dt > '2024-01-01' "); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table AND (this is other payment reqeust data)
        $revMapinp787 = mysqli_fetch_object($revmapingApprove);
        $variablesSplrPOFiltr['RevmappingReqApprove_Oth'] = (float)($revMapinp787->revApprove ? $revMapinp787->revApprove : 0);
        // -------------------------------------------------End of  Reverse mapping  part ------------------------------------



        // ---------------------------------------------------Start of  Direct Debit Payment part ------------------------------------// 
        $DirectDebitPOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentType_code IN ('1','2') AND paymentTypTo_no ='" . $po_nm . "' AND status NOT IN ('1','6') $fetchExceptThisDpay "); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table -25-06-2025
        $directDebitPO = mysqli_fetch_object($DirectDebitPOInvproc);
        $variablesSplrPOFiltr['DirectDebitReqstPendingPO'] = (float)($directDebitPO->reqAmount ? $directDebitPO->reqAmount : 0); // Sreedhar Direct debit PO 25-06-2025

        $DirectDebitPOpaid = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmountApv FROM `fin_direct_payments` WHERE paymentType_code IN ('1','2') AND paymentTypTo_no ='" . $po_nm . "' AND status ='1'"); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table -25-06-2025
        $directDebitPOapv = mysqli_fetch_object($DirectDebitPOpaid);
        $variablesSplrPOFiltr['DirectDebitReqstApprovePO']  = (float)($directDebitPOapv->reqAmountApv ? $directDebitPOapv->reqAmountApv : 0); // Sreedhar Direct debit PO 25-06-2025
        // -------------------------------------------------End of  Direct Debit Payment  part ------------------------------------



        $GrandTotalSupplierAssignmentApprove    = $variablesSplrPOFiltr['AssignApproveAmountSupplier'];   // Payment Reqeust Approve
        $GrandTotalRevmappingAssignmentApprove  = $variablesSplrPOFiltr['AssignApproveAmount_Oth'];   // Reversemapping  Reqeust Approve
        $GrandTotalDirectDebitReqeustApprove    = $variablesSplrPOFiltr['DirectDebitReqstApprovePO'];   // Direct Debit  Reqeust Approve AS this was not the part of ASsignment so it is reqeust approve is equal to Assignment aprove

        $GrandTotalSupplierReqeustPending       = $variablesSplrPOFiltr['suplrReqPendingAmnt'];   // Payment Reqeust Pending
        $GrandTotalRevmappingReqeustPending     = $variablesSplrPOFiltr['RevmappingReqPending_Oth'];   // Reversemapping  Reqeust Pending
        $GrandTotalDirectDebitReqeustPending    = $variablesSplrPOFiltr['DirectDebitReqstPendingPO'];   // Direct Debit  Reqeust Pending


        $GrandTotalSuplrReqAllapvAmnt           = $variablesSplrPOFiltr['suplrReqAllapvAmnt'];
        $GrandTotalRevmappingReqApprove_Oth     = $variablesSplrPOFiltr['RevmappingReqApprove_Oth'];


        $GrandTotalAssignmnet      = $variablesSplrPOFiltr['AssignAllAmountSupplier'] + $variablesSplrPOFiltr['AssignAllAmount_Oth'];  // In payment Entry table All data (suupplier & other-Revmaping)
        $GrandTotalPaymentAssignPending    = ($variablesSplrPOFiltr['AssignPendingAmountSupplier'] + $variablesSplrPOFiltr['AssignPending_Oth']);  // Payment Assignment Pending (payment entry in )
        $GrandTotalReqPendingPO  =  $GrandTotalSupplierReqeustPending + $GrandTotalRevmappingReqeustPending + $GrandTotalDirectDebitReqeustPending;


        $GrandTotalBankingImpPendingAmount = (($GrandTotalSuplrReqAllapvAmnt + $GrandTotalRevmappingReqApprove_Oth) - $GrandTotalAssignmnet);


        $GrandTotalPaidAmountAgainstPO = $GrandTotalSupplierAssignmentApprove + $GrandTotalRevmappingAssignmentApprove + $GrandTotalDirectDebitReqeustApprove;     //Total Paid Amount Against PO
        $GrandTotalInprocessAmountAgainstPO = ($GrandTotalReqPendingPO + $GrandTotalPaymentAssignPending + $GrandTotalBankingImpPendingAmount);                     // Total All type of Pending Against PO



        $POCloseingBalance = $po_cash_Amount - ($GrandTotalPaidAmountAgainstPO + $GrandTotalInprocessAmountAgainstPO);



        $response = [
            'organisation'      => $po->organisation,
            'orgId'             => $po->orgId,
            'total_sum_all'     => (float)$po->total_sum_all,
            'lc_amnt'           => (float)$po->lc_amnt,
            'chque_amnt'        => (float)$po->chque_amnt,
            'inprocess_amt'     => $GrandTotalInprocessAmountAgainstPO,
            'paid_amt'          => $GrandTotalPaidAmountAgainstPO,
            'po_cash_Amount'    => $po_cash_Amount,
            'POCloseingBalance' => $POCloseingBalance,
        ];
    } else {
        $response = [
            'organisation'      => '',
            'orgId'             => '',
            'total_sum_all'     => 0,
            'lc_amnt'           => 0,
            'chque_amnt'        => 0,
            'inprocess_amt'     => 0,
            'paid_amt'          => 0,
            'po_cash_Amount'    => 0,
            'POCloseingBalance' => 0,
        ];
    }

    echo json_encode($response);
    exit;
}

// Rent Emid details table with value code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getRentEmiDetails' && isset($_POST['rent_code_id'])) {

    $rent_code_id = trim($_POST['rent_code_id']);
    $whereCondition = "id IN ($rent_code_id)";

    $EditId = isset($_POST['EditId']) ? $_POST['EditId'] : '';
    $editDetails = [];
    if (!empty($_POST['EditId'])) {
        $EditId = $_POST['EditId'];
        $detailsEnt = mysqli_query($con, "SELECT x.*, y.id as rentEmiID FROM fin_reversMapping_dtlsp x  INNER JOIN rent_emi_details y ON (x.mapto_no = y.rent_emi_code) WHERE x.revmapId = '$EditId'");
        while ($result23 = mysqli_fetch_object($detailsEnt)) {
            $editDetails[$result23->rentEmiID] = [
                'type' => $result23->rentEmiType,
                'amount' => $result23->mapping_amount
            ];
        }
    }

    $getRentCodeQuery = mysqli_query($con, "SELECT id,rent_code,owner_id, unique_id FROM rent_entry_details WHERE $whereCondition");
    while ($codeRow = mysqli_fetch_assoc($getRentCodeQuery)) {

        $rent_code_id = $codeRow['id'];
        $rent_code = $codeRow['rent_code'];
        $unique_id = $codeRow['unique_id'];
        $RentVendor = $codeRow['owner_id'];

        $query = " SELECT * FROM rent_emi_details WHERE rent_code = '$rent_code' AND unique_id = '$unique_id' AND emi_Status IN ('0','2')";

        $result = mysqli_query($con, $query);

        while ($row = mysqli_fetch_assoc($result)) {


            $summary = getInvoiceAndJoAmountsCashWise($con, $RentVendor, $row['rent_emi_code'], $row['id'], '', $EditId);

            $tot_EMI_Value                = $summary['totalEmiValue'];
            $AssignApvAmountRnetEMi       = $summary['AssignApvAmountRnetEMi'];
            $TotRntCodeWiseImpsAmnt       = $summary['TotRntCodeWiseImpsAmnt'];
            $emiBalance                   = $summary['balanceamntRentEmiWise'];


            $hasEdit = isset($editDetails[$row['id']]);
            $checked = $hasEdit ? 'checked' : '';

            $fullChecked = ($hasEdit && $editDetails[$row['id']]['type'] == '1') ? 'checked' : '';
            $partialChecked = ($hasEdit && $editDetails[$row['id']]['type'] == '0') ? 'checked' : '';
            $amountVal = ($hasEdit && isset($editDetails[$row['id']]['amount'])) ? $editDetails[$row['id']]['amount'] : '';
            $readonly = ($partialChecked) ? '' : 'readonly';


            echo '
            <tr data-id="' . $row['id'] . '" data-rent-id="' . $rent_code_id . '">
                <td> <input type="checkbox" class="row-check" data-id="' . $row['id'] . '" name="payments[' . $row['id'] . '][checked]" ' . $checked . ' > </td>
                <td>' . $row['rent_emi_code'] . '<input type="hidden" name="payments[' . $row['id'] . '][rent_emi_code]" value="' . $row['rent_emi_code'] . '"></td>
                <td>' . $row['day'] . '-' . $row['month'] . '-' . $row['year'] . '</td>
                <td>' . $row['rent_type'] . '</td>
                <td>' . $row['purpose'] . '</td>
                <td class="rent-amount" data-full="' . $summary['totalEmiValue'] . '"> ' . number_format($summary['totalEmiValue'], 2) . ' </td>
                <td>' . number_format($summary['AssignApvAmountRnetEMi'], 2) . '</td>

                <td class="text-warning fw-bold cursor-pointer view-breakdown-btn" 
                    data-owner="' . htmlspecialchars($RentVendor) . '" 
                    data-emicode="' . htmlspecialchars($row['rent_emi_code']) . '" 
                    data-emiid="' . $row['id'] . '" 
                    data-editid="' . $EditId . '"
                    style="text-decoration: underline; text-underline-offset: 3px; cursor: pointer;"
                    title="Click to view breakdown">
                    ' . number_format($summary['TotRntCodeWiseImpsAmnt'], 2) . '
                </td>

                <td class="rent-amount-balane" data-full="' . $summary['balanceamntRentEmiWise'] . '"> ' . number_format($summary['balanceamntRentEmiWise'], 2) . ' </td> 
                <td>
                    <label> <input type="radio" class="payment-option" name="payments[' . $row['id'] . '][option]" value="full" data-id="' . $row['id'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $fullChecked . '> Full </label>
                    <label> <input type="radio" class="payment-option" name="payments[' . $row['id'] . '][option]" value="partial" data-id="' . $row['id'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $partialChecked . '> Partial </label>
                </td>
                <td> <input type="text" class="form-control payment-amount" name="payments[' . $row['id'] . '][amount]" data-id="' . $row['id'] . '" value="' . $amountVal . '" ' . $readonly . '> </td>
            </tr>';
        }
    }

    exit;
}

// Operator EMI details table for head_id = 160
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getOperatorEmiDetails' && isset($_POST['optr_code'])) {

    $optrCode = mysqli_real_escape_string($con, trim($_POST['optr_code']));
    $prtclrId = isset($_POST['prtclrId']) ? (int)$_POST['prtclrId'] : 0;
    $EditId   = isset($_POST['EditId']) ? trim($_POST['EditId']) : '';

    $editDetails = array();
    if ($EditId != '') {
        $EditIdInt = (int)$EditId;
        $detailsEnt = mysqli_query($con, "SELECT mapto_no, rentEmiType, mapping_amount FROM fin_reversMapping_dtlsp WHERE revmapId = '$EditIdInt'");
        if ($detailsEnt) {
            while ($resEdit = mysqli_fetch_assoc($detailsEnt)) {
                $editDetails[$resEdit['mapto_no']] = array(
                    'type' => $resEdit['rentEmiType'],
                    'amount' => $resEdit['mapping_amount']
                );
            }
        }
    }

    $query = "SELECT * FROM fin_optr_emi_details WHERE optr_id = '$optrCode' AND status = '1' AND paid_status IN ('0','2') ORDER BY payment_date ASC, id ASC";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $optrEmiCode = 'OPR_' . $row['optr_id'] . '_' . $row['payment_date'];
            $summary = getOperatorEmiAmounts($con, $prtclrId, $optrCode, $optrEmiCode, $row['month'], $row['year'], $row['total_emi'], $EditId);

            $monthName = date('F', mktime(0, 0, 0, (int)$row['month'], 1, (int)$row['year']));
            $monthYearLabel = $monthName . ' - ' . $row['year'];

            $hasEdit = isset($editDetails[$optrEmiCode]);
            $checked = $hasEdit ? 'checked' : '';
            $fullChecked = ($hasEdit && $editDetails[$optrEmiCode]['type'] == '1') ? 'checked' : '';
            $partialChecked = ($hasEdit && $editDetails[$optrEmiCode]['type'] == '0') ? 'checked' : '';
            $amountVal = ($hasEdit && isset($editDetails[$optrEmiCode]['amount'])) ? $editDetails[$optrEmiCode]['amount'] : '';
            $readonly = ($partialChecked != '') ? '' : 'readonly';

            echo '
            <tr data-id="' . $row['id'] . '" data-rent-id="' . htmlspecialchars($optrCode) . '">
                <td><input type="checkbox" class="row-check" data-id="' . $row['id'] . '" data-code="' . htmlspecialchars($optrEmiCode) . '" name="payments[' . $row['id'] . '][checked]" ' . $checked . '></td>
                <td>' . htmlspecialchars($optrEmiCode) . '<input type="hidden" name="payments[' . $row['id'] . '][optr_emi_code]" value="' . htmlspecialchars($optrEmiCode) . '"></td>
                <td>' . $row['day'] . '-' . $row['month'] . '-' . $row['year'] . '</td>
                <td>' . htmlspecialchars($row['payment_type']) . '</td>
                <td>' . htmlspecialchars($monthYearLabel) . '</td>
                <td class="rent-amount" data-full="' . $summary['total_emi'] . '">' . number_format($summary['total_emi'], 2) . '</td>
                <td>' . number_format($summary['paid_amt'], 2) . '</td>
                <td>' . number_format($summary['inprocess_amt'], 2) . '</td>
                <td class="rent-amount-balane" data-full="' . $summary['balance_amt'] . '">' . number_format($summary['balance_amt'], 2) . '</td>
                <td>
                    <label><input type="radio" class="payment-option" name="payments[' . $row['id'] . '][option]" value="full" data-id="' . $row['id'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $fullChecked . '> Full</label>
                    <label><input type="radio" class="payment-option" name="payments[' . $row['id'] . '][option]" value="partial" data-id="' . $row['id'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $partialChecked . '> Partial</label>
                </td>
                <td><input type="text" class="form-control payment-amount" name="payments[' . $row['id'] . '][amount]" data-id="' . $row['id'] . '" value="' . htmlspecialchars($amountVal) . '" ' . $readonly . '></td>
            </tr>';
        }
    } else {
        echo '<tr data-rent-id="' . htmlspecialchars($optrCode) . '"><td colspan="11" class="text-danger text-center fw-bolder">No pending EMI records found for this Operator.</td></tr>';
    }

    exit;
}

?>