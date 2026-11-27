<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('../../reverseMaping/RentEmiFinanceService.php');

include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Advance Rent";


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

/* ================= HELPER ================= */
function runQuery($con, $sql, $msg = 'Database error')
{
      if (!mysqli_query($con, $sql)) {
            throw new Exception($msg . ' | ' . mysqli_error($con));
      }
      return true;
}

/* ================= INIT ================= */


$createdDate     = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip         = $_SERVER['REMOTE_ADDR'] ?? '';

$_SESSION['user_ip'] = $user_ip;

$sessionid   = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

$msg  = '';
$url  = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
$menuid = getMenuById($con, $url);
$sessioniddeptid = getdeptid($con, $sessionid);

/* ================= SUBMISSION ================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formType'] ?? '') === 'NewPayEntry') {

      mysqli_autocommit($con, false);
      mysqli_begin_transaction($con);

      try {

            /* ================= VALIDATION ================= */
            $requiredFields = ['empcode', 'OrgNmid', 'year', 'RentVendor', 'rntType', 'RntPurpose', 'grand_total', 'reqmsg'];
            foreach ($requiredFields as $field) {
                  if (!isset($_POST[$field]) || $_POST[$field] === '') {
                        throw new Exception("Missing required field: $field");
                  }
            }

            // $payreqfor   = $_POST['payreqfor'] ?? '';
            $Rent_pay_type = $_POST['Rent_pay_type']; // 1 : Advance Rent Payment , 0 : Normal Rent Payment
            $payreqfor   =  'Advance Rent';
            $empcode     = $_POST['empcode'];
            $OrgNmid     = $_POST['OrgNmid'];
            $year        = $_POST['year'];
            $RentVendor  = $_POST['RentVendor'];
            $rntType     = $_POST['rntType'];
            $prjIdOptnl       = $_POST['prjName'] ?? '';
            $RntPurpose  = $_POST['RntPurpose'];
            $grandTotal  = (float)$_POST['grand_total'];
            $reqmsg      = trim($_POST['reqmsg']);
            $descpp      = mysqli_real_escape_string($con, $reqmsg);

            $stageNo = 0;
            $status  = 0;

            /* ================= MASTER REQUEST ================= */
            runQuery($con, "INSERT INTO fin_payment_request(payreqdt,reqbyid,reqby,empcode,payreqfor,created_on,status)VALUES('$createdDate','$sessionid','$Sessionname','$empcode','$payreqfor','$createdDateTime','1')", "Failed to insert fin_payment_request");
            $last_payreq_id = mysqli_insert_id($con);

            /* ================= CONSOLIDATED REQUEST ================= */
            $reqNumber = '';
            $rnt_c = mysqli_query($con, "SELECT COUNT(id) as Count FROM `fin_payment_request_Advance_rent` ORDER BY `id` DESC LIMIT 1");
            if (mysqli_num_rows($rnt_c) > 0) {
                  $rnt = mysqli_fetch_object($rnt_c);
                  $Count = $rnt->Count;
                  $reqNumber = 'AdR/PR' . ($Count + 1);
            } else {
                  $reqNumber = 'AdR/PR1';
            }

            if ($reqNumber == '')  throw new Exception('Failed to generate Reqeust Number');
            if ($reqNumber) {
                  $sql_q = mysqli_query($con, "SELECT id FROM fin_payment_request_Advance_rent WHERE reqNumber='$reqNumber'");
                  if (mysqli_num_rows($rnt_c) > 0) {
                        $reqNumber = $reqNumber . '1';
                  }
            }

            runQuery($con, " INSERT INTO fin_all_pay_request (pay_request_id,organisation_id,payreq_by_id,is_multiple_prnum,  pr_num,payreq_dt,request_for,party_name, payreq_amt,amt_type,current_aprvl_stage,payreq_status,rev_map_status,payment_status,status) VALUES ('$last_payreq_id','$OrgNmid','$sessionid','0',  '$reqNumber','$createdDateTime','$payreqfor','$RentVendor', '$grandTotal','Credit','0','0','9','0','1')", "Failed to insert fin_all_pay_request");
            $last_all_pay_id = mysqli_insert_id($con);


            runQuery($con, "INSERT INTO `fin_payment_request_Advance_rent`(`payreqid`, `allpayid`, `reqNumber`, `rentVendor`, `orgId`, `prjId`, `paymentYear`, `rentType`, `rentPurpose`, `totalReqAmount`, `descp`, `Status`) VALUES ('$last_payreq_id','$last_all_pay_id','$reqNumber','$RentVendor','$OrgNmid', '$prjIdOptnl', '$year','$rntType','$RntPurpose','$grandTotal','$descpp','1')", " Failed to insert fin_payment_reqeust_Advance_rent");
            $fin_payment_request_Advance_rentId = mysqli_insert_id($con);


            /* ================= ATTACHMENTS (YOUR LOGIC RESTORED) ================= */
            $uploadDir = __DIR__ . "/../uploads/AdvanceRentPayment/$fin_payment_request_Advance_rentId/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $attachments = $_FILES['attachments'];

            if (!isset($attachments['name']) || count(array_filter($attachments['name'])) === 0) {
                  throw new Exception('No attachment found with this submission');
            } else {
                  foreach ($attachments['name'] as $i => $fileName) {
                        if (empty($fileName)) throw new Exception('Attachment Name issue');

                        $tmpName = $attachments['tmp_name'][$i];
                        $error   = $attachments['error'][$i];
                        $size    = $attachments['size'][$i];

                        if ($error !== UPLOAD_ERR_OK) {
                              throw new Exception('Upload error for file : ' . $fileName);
                        }

                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
                        if (!in_array($ext, $allowedExts)) {
                              throw new Exception('Invalid file type : ' . $fileName);
                        }

                        if ($size > (10 * 1024 * 1024)) {
                              throw new Exception('File too large (' . $size . ') : - ' . $fileName);
                        }

                        $newFileName = $last_payreq_id . "_Attachment_(" . $i . ")." . $ext;
                        $targetPath  = $uploadDir . $newFileName;

                        $moved = false;

                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                              if ($ext === 'png') {
                                    $image = @imagecreatefrompng($tmpName);
                              } else {
                                    $image = @imagecreatefromjpeg($tmpName);
                              }

                              if ($image !== false) {
                                    if ($ext === 'png') {
                                          $moved = imagepng($image, $targetPath, 6);
                                    } else {
                                          $moved = imagejpeg($image, $targetPath, 70);
                                    }
                                    imagedestroy($image);
                              }
                        }

                        if ($moved === false) {
                              if (!move_uploaded_file($tmpName, $targetPath)) {
                                    throw new Exception('File upload failed : ' . $fileName);
                              }
                              $moved = true;
                        }

                        if ($moved) {
                              $savedFiles[] = $newFileName;
                        }
                  }
            }
            $attachmentsStr = implode('#', $savedFiles);
            runQuery($con, "UPDATE fin_payment_request_Advance_rent SET attachment = '$attachmentsStr' WHERE id = '$fin_payment_request_Advance_rentId'", "Failed to UPdate fin_payment_request_Advance_rent");
            runQuery($con, "UPDATE fin_all_pay_request SET rqst_for_form_id = '$fin_payment_request_Advance_rentId' WHERE id = '$last_all_pay_id'", "Failed to UPdate fin_all_pay_request");



            /* ================= EMI DETAILS ================= */
            if (empty($_POST['payments']) || !is_array($_POST['payments'])) {
                  throw new Exception('Payment details not provided');
            }
            $totalReqstAmount = 0;


            foreach ($_POST['payments'] as $emiCodeId => $row) {

                  if (!isset($row['checked'])) continue;

                  $rent_code    = $row['rent_code'];
                  $rentEmiCode  = $row['rent_emi_code'];
                  $amountReq    = (float)$row['amount'];

                  if ($amountReq <= 0) {
                        throw new Exception("Invalid amount for EMI Code $rentEmiCode");
                  }

                  $optionValue = ($row['option'] === 'full') ? 1 : 0;

                  $summary = getInvoiceAndJoAmountsCashWise($con, $RentVendor, $rentEmiCode, $emiCodeId, '', '');

                  $tot_EMI_Value                = $summary['totalEmiValue'];
                  $AssignApvAmountRnetEMi       = $summary['AssignApvAmountRnetEMi'];
                  $TotRntCodeWiseImpsAmnt       = $summary['TotRntCodeWiseImpsAmnt'];
                  $emiBalance                   = $summary['balanceamntRentEmiWise'];
                  $tot = $TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi;
                  if ($tot > $tot_EMI_Value) {
                        throw new Exception('No EMI balance is available for EMI Code ' . $rentEmiCode . '. Total requested amount (' . number_format($tot, 2) . ') exceeds the total EMI value (' . number_format($tot_EMI_Value, 2) . ').');
                  }

                  if ($amountReq > $summary['balanceamntRentEmiWise']) {
                        throw new Exception("Insufficient EMI balance for $rentEmiCode");
                  }

                  // $paidAmountLatest = $TotRntCodeWiseImpsAmnt + $amountReq;
                  // $emi_Status = ($paidAmountLatest >= $summary['emi_total']) ? 3 : 2;
                  // $latestEmiBalance = $summary['totalEmiValue'] - $paidAmountLatest;

                  // runQuery($con, " UPDATE rent_emi_details SET paid_Amount='$paidAmountLatest', emi_blnce='$latestEmiBalance', emi_Status='$emi_Status' WHERE id='$emiCodeId' ", "Failed to update EMI details");



                  $sqlFetch = mysqli_query($con, "SELECT  x.id AS RentEntid,x.pymnt_dt, x.rent_end_dt, x.owner_id, x.prj_id, x.sp_id, x.rent_code, y.id AS EmiCodeId, y.rent_emi_code, y.day, y.month, y.year, y.tot_EMI_Value, a.pname, b.spname, f.companynm FROM rent_entry_details x INNER JOIN rent_emi_details y ON x.rent_code = y.rent_code LEFT JOIN prj_project a ON x.prj_id = a.id LEFT JOIN prj_subproject b ON x.sp_id = b.id LEFT JOIN prj_creditor f ON f.id = x.owner_id AND f.group_subtype = '73' WHERE y.id = '$emiCodeId'");

                  if (!$sqlFetch) {
                        throw new Exception('Failed to fetch rent entry details for EMI ID ' . $emiCodeId . ' | ' . mysqli_error($con));
                  }
                  while ($row = mysqli_fetch_assoc($sqlFetch)) {
                        $rent_code = $row['rent_code'];
                        $RentEntid = $row['RentEntid'];
                        $owner_id = $row['owner_id'];
                        $p_id = $row['prj_id'];
                        $sp_id = $row['sp_id'];
                        $day = $row['day'];
                        $month = $row['month'];
                        $year = $row['year'];
                        $day   = (int)$row['day'];
                        $month = (int)$row['month'];
                        $year  = (int)$row['year'];

                        $emiDate = sprintf('%04d-%02d-%02d', $year, $month, $day);

                        $pymnt_dt = $row['pymnt_dt'];
                        $diff = strtotime($row['rent_end_dt']) - strtotime($row['pymnt_dt']);
                        $rnt_pymnt_dt = ($diff < 30 * 86400) ? $row['pymnt_dt'] : date('Y-m-d', strtotime($row['pymnt_dt'] . ' +1 month'));
                        $dt_up = mysqli_query($con, "UPDATE `rent_entry_details` SET `pymnt_dt`='$rnt_pymnt_dt' WHERE `id`='$RentEntid' ");
                  }

                  runQuery($con, "INSERT INTO `fin_payment_request_Advance_rentdtls`(`allpayid`, `AdvnceRentPay`, `rentEntDtlsid`, `rentEmiDtlsId`, `rentCode`, `rentEmiCode`, `prjId`, `sprjId`, `TotalEmiAmount`, `paidAmount`, `inpAmount`, `paymentType`, `reqAmount`) VALUES ('$last_all_pay_id','$fin_payment_request_Advance_rentId','$RentEntid','$emiCodeId','$rent_code','$rentEmiCode','$p_id','$sp_id','$tot_EMI_Value','{$summary['AssignApvAmountRnetEMi']}','{$summary['TotRntCodeWiseImpsAmnt']}','$optionValue','$amountReq')", "Failed to insert EMI detail");

                  $totalReqstAmount += $amountReq;
            }

            /* ================= APPROVAL MESSAGE ================= */

            runQuery($con, "INSERT INTO fin_payreq_aprvl_msg(payreqid,allpayreqid,reqaprvlmsg,reqaprvstg,stage_remark, payreq_status,stat_msg_by,created_on,ipaddress)VALUES('$last_payreq_id','$last_all_pay_id','$descpp', '0','Raised','0','$sessionid','$createdDateTime','$user_ip') ", "Failed to insert approval message");
            $last_HISiD = mysqli_insert_id($con);

            /* ================= APPROVER ROUTING (YOUR LOGIC RESTORED) ================= */
            $approver = checkbutton($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $sessioniddeptid, $totalReqstAmount, 'fin_payreq_aprvl_msg', 'payreqid', $last_payreq_id, 'stat_msg_by', 'payreq_status', $sessionid, 'reqaprvstg', $OrgNmid, 'group_id', '1');
            $approverarray = array_filter(array_map('trim', explode(',', $approver)));

            foreach ($approverarray as $approverValue) {
                  $notificationmsg = "Rent Payment Request Having Request Number $reqNumber is Created by $Sessionname and is Pending For Verification from your side.";

                  saveNotice($con, $last_HISiD, 'Advance Rent Payment Request', $reqNumber, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$last_payreq_id&pvr=noti&allpayid=$last_all_pay_id", $totalReqstAmount, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
            }

            mysqli_commit($con);
            mysqli_autocommit($con, true);

            $module          = "Finance";
            $sub_module      = "Payment";
            $sub_sub_module  = " Advance Rent Payment";

            $module_dtls = "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$last_payreq_id&pvr=noti&allpayid=$last_all_pay_id";
            storeAllActivity($con, $module, $sub_module, $module_dtls, 'Created', $user_ip, $sessionid, $sub_sub_module, "$sub_module");

            echo json_encode(['status' => 'success', 'message' => 'Rent Payment Request Done successfully']);
      } catch (Exception $e) {

            mysqli_rollback($con);
            mysqli_autocommit($con, true);

            error_log($e->getMessage());
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
      }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formType'] ?? '') === 'UpdatePayEntry') {

      mysqli_autocommit($con, false);
      mysqli_begin_transaction($con);

      try {

            /* ================= VALIDATION ================= */
            $requiredFields = ['OrgNmid', 'year', 'RentVendor', 'rntType', 'RntPurpose', 'grand_total', 'reqmsg'];
            foreach ($requiredFields as $field) {
                  if (!isset($_POST[$field]) || $_POST[$field] === '') {
                        throw new Exception("Missing required field: $field");
                  }
            }


            $payreqid     = $_POST['payreqid'];
            $allpayid     = $_POST['allpayid'];
            $fin_payment_request_rentId = $_POST['RentrqstId'];
            // $payreqfor   = $_POST['payreqfor'] ?? '';
            $Rent_pay_type = $_POST['Rent_pay_type']; // 1 : Advance Rent Payment , 0 : Normal Rent Payment
            $payreqfor   =  'Advance Rent';
            $OrgNmid     = $_POST['OrgNmid'];
            $year        = $_POST['year'];
            $RentVendor  = $_POST['RentVendor'];
            $rntType     = $_POST['rntType'];
            $prjIdOptnl       = $_POST['prjName'] ?? '';
            $RntPurpose  = $_POST['RntPurpose'];
            $grandTotal  = (float)$_POST['grand_total'];
            $reqmsg      = trim($_POST['reqmsg']);
            $pr_num      = trim($_POST['pr_num']);
            $descpp      = mysqli_real_escape_string($con, $reqmsg);

            $stageNo = 0;
            $status  = 0;

            runQuery($con, "UPDATE fin_all_pay_request  SET organisation_id = '$OrgNmid',  payreq_amt = '$grandTotal', party_name = '$RentVendor',  payreq_status = '0',  payment_status = '0',  current_aprvl_stage = '0',  status = '1'  WHERE id = '$allpayid'",  "Failed to update fin_all_pay_request");


            runQuery($con, "UPDATE `fin_payment_request_Advance_rent`  SET `rentVendor` = '$RentVendor',  `orgId` = '$OrgNmid', `prjId` = '$prjIdOptnl',  `paymentYear` = '$year',  `rentType` = '$rntType',  `rentPurpose` = '$RntPurpose',  `totalReqAmount` = '$grandTotal',  `Status` = '1' WHERE `id` = '$fin_payment_request_rentId'",  "Failed to update fin_payment_request_Advance_rent");


            /* ================= ATTACHMENTS (YOUR LOGIC RESTORED) ================= */
            $newfiles = 0;


            $uploadDir = __DIR__ . "/../uploads/AdvanceRentPayment/$fin_payment_request_rentId/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $attachments = $_FILES['attachments'];

            if (!empty($_FILES['attachments']['name'][0]) || count(array_filter($attachments['name'])) != 0) {
                  $newfiles++;
                  foreach ($attachments['name'] as $i => $fileName) {
                        if (empty($fileName)) throw new Exception('Attachment Name issue');

                        $tmpName = $attachments['tmp_name'][$i];
                        $error   = $attachments['error'][$i];
                        $size    = $attachments['size'][$i];

                        if ($error !== UPLOAD_ERR_OK) {
                              throw new Exception('Upload error for file : ' . $fileName);
                        }

                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
                        if (!in_array($ext, $allowedExts)) {
                              throw new Exception('Invalid file type : ' . $fileName);
                        }

                        if ($size > (10 * 1024 * 1024)) {
                              throw new Exception('File too large (' . $size . ') : - ' . $fileName);
                        }

                        $newFileName = $payreqid . "_Attachment_(" . $i . ")." . $ext;
                        $targetPath  = $uploadDir . $newFileName;

                        $moved = false;

                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                              if ($ext === 'png') {
                                    $image = @imagecreatefrompng($tmpName);
                              } else {
                                    $image = @imagecreatefromjpeg($tmpName);
                              }

                              if ($image !== false) {
                                    if ($ext === 'png') {
                                          $moved = imagepng($image, $targetPath, 6);
                                    } else {
                                          $moved = imagejpeg($image, $targetPath, 70);
                                    }
                                    imagedestroy($image);
                              }
                        }

                        if ($moved === false) {
                              if (!move_uploaded_file($tmpName, $targetPath)) {
                                    throw new Exception('File upload failed : ' . $fileName);
                              }
                              $moved = true;
                        }

                        if ($moved) {
                              $savedFiles[] = $newFileName;
                        }
                  }
            }

            if ($newfiles > 0) {
                  $attachmentsStr = implode('#', $savedFiles);
                  $attachmentsStr = mysqli_real_escape_string($con, $attachmentsStr);

                  $sqlfetchattach = mysqli_query($con, "SELECT attachments FROM fin_payment_request_Advance_rent WHERE id='$fin_payment_request_rentId'");
                  $rowAttch = mysqli_fetch_object($sqlfetchattach);
                  $OldattachmentsArray = explode('#', $rowAttch->attachments);

                  runQuery($con, "UPDATE `fin_payment_request_Advance_rent`  SET `attachment` = '$attachmentsStr' WHERE `id` = '$fin_payment_request_rentId'",  "Failed to update fin_payment_request_Advance_rent");
            }


            /* ================= EMI DETAILS ================= */
            if (empty($_POST['payments']) || !is_array($_POST['payments'])) {
                  throw new Exception('Payment details not provided');
            }

            runQuery($con, "DELETE FROM fin_payment_request_Advance_rentdtls WHERE AdvnceRentPay='$fin_payment_request_rentId'", "Failed to Delete Old entries fin_payment_request_rent");

            $totalReqstAmount = 0;

            foreach ($_POST['payments'] as $emiCodeId => $row) {

                  if (!isset($row['checked'])) continue;

                  $rent_code    = $row['rent_code'];
                  $rentEmiCode  = $row['rent_emi_code'];
                  $amountReq    = (float)$row['amount'];

                  if ($amountReq <= 0) {
                        throw new Exception("Invalid amount for EMI Code $rentEmiCode");
                  }

                  $optionValue = ($row['option'] === 'full') ? 1 : 0;


                  $summary = getInvoiceAndJoAmountsCashWise($con, $RentVendor, $rentEmiCode, $emiCodeId, $payreqid, '');


                  $tot_EMI_Value                = $summary['totalEmiValue'];
                  $AssignApvAmountRnetEMi       = $summary['AssignApvAmountRnetEMi'];
                  $TotRntCodeWiseImpsAmnt       = $summary['TotRntCodeWiseImpsAmnt'];
                  $emiBalance                   = $summary['balanceamntRentEmiWise'];

                  $tot = $TotRntCodeWiseImpsAmnt + $AssignApvAmountRnetEMi;
                  if ($tot > $tot_EMI_Value) {
                        throw new Exception('No EMI balance is available for EMI Code ' . $rentEmiCode . '. Total requested amount (' . number_format($tot, 2) . ') exceeds the total EMI value (' . number_format($tot_EMI_Value, 2) . ').');
                  }

                  if ($amountReq > $emiBalance) {
                        throw new Exception("Insufficient EMI balance for $rentEmiCode");
                  }

                  // $paidAmountLatest = $TotRntCodeWiseImpsAmnt + $amountReq;
                  // $emi_Status = ($paidAmountLatest >= $summary['totalEmiValue']) ? 3 : 2;
                  // $latestEmiBalance = $summary['totalEmiValue'] - $paidAmountLatest;

                  // runQuery($con, " UPDATE rent_emi_details SET paid_Amount='$paidAmountLatest', emi_blnce='$latestEmiBalance', emi_Status='$emi_Status' WHERE id='$emiCodeId' ", "Failed to update EMI details");



                  $sqlFetch = mysqli_query($con, "SELECT  x.id AS RentEntid,x.pymnt_dt, x.rent_end_dt, x.owner_id, x.prj_id, x.sp_id, x.rent_code, y.id AS EmiCodeId, y.rent_emi_code, y.day, y.month, y.year, y.tot_EMI_Value, a.pname, b.spname, f.companynm FROM rent_entry_details x INNER JOIN rent_emi_details y ON x.rent_code = y.rent_code LEFT JOIN prj_project a ON x.prj_id = a.id LEFT JOIN prj_subproject b ON x.sp_id = b.id LEFT JOIN prj_creditor f ON f.id = x.owner_id AND f.group_subtype = '73' WHERE y.id = '$emiCodeId'");

                  if (!$sqlFetch) {
                        throw new Exception('Failed to fetch rent entry details for EMI ID ' . $emiCodeId . ' | ' . mysqli_error($con));
                  }
                  while ($row = mysqli_fetch_assoc($sqlFetch)) {
                        $rent_code = $row['rent_code'];
                        $RentEntid = $row['RentEntid'];
                        $owner_id = $row['owner_id'];
                        $p_id = $row['prj_id'];
                        $sp_id = $row['sp_id'];
                        $day = $row['day'];
                        $month = $row['month'];
                        $year = $row['year'];
                        $day   = (int)$row['day'];
                        $month = (int)$row['month'];
                        $year  = (int)$row['year'];

                        $emiDate = sprintf('%04d-%02d-%02d', $year, $month, $day);

                        $pymnt_dt = $row['pymnt_dt'];
                        $diff = strtotime($row['rent_end_dt']) - strtotime($row['pymnt_dt']);
                        $rnt_pymnt_dt = ($diff < 30 * 86400) ? $row['pymnt_dt'] : date('Y-m-d', strtotime($row['pymnt_dt'] . ' +1 month'));
                        $dt_up = mysqli_query($con, "UPDATE `rent_entry_details` SET `pymnt_dt`='$rnt_pymnt_dt' WHERE `id`='$RentEntid' ");
                  }

                  runQuery($con, "INSERT INTO `fin_payment_request_Advance_rentdtls`(`allpayid`, `AdvnceRentPay`, `rentEntDtlsid`, `rentEmiDtlsId`, `rentCode`, `rentEmiCode`, `prjId`, `sprjId`, `TotalEmiAmount`, `paidAmount`, `inpAmount`, `paymentType`, `reqAmount`) VALUES ('$allpayid','$fin_payment_request_rentId','$RentEntid','$emiCodeId','$rent_code','$rentEmiCode','$p_id','$sp_id','$tot_EMI_Value','{$summary['AssignApvAmountRnetEMi']}','{$summary['TotRntCodeWiseImpsAmnt']}','$optionValue','$amountReq')", "Failed to insert EMI detail");

                  $totalReqstAmount += $amountReq;
            }

            /* ================= APPROVAL MESSAGE ================= */
            runQuery($con, "INSERT INTO fin_payreq_aprvl_msg (payreqid,allpayreqid,reqaprvlmsg,reqaprvstg,stage_remark,payreq_status,stat_msg_by,created_on,ipaddress) VALUES ('$payreqid','$allpayid','$descpp','0','Updated','0','$sessionid','$createdDateTime','$user_ip')", "Failed to insert approval message");

            /* ================= APPROVER ROUTING ================= */
            $approver = checkbutton($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $sessioniddeptid, $totalReqstAmount, 'fin_payreq_aprvl_msg', 'payreqid', $payreqid, 'stat_msg_by', 'payreq_status', $sessionid, 'reqaprvstg', $OrgNmid, 'group_id', '1');

            $approverarray = array_filter(array_map('trim', explode(',', $approver)));

            foreach ($approverarray as $approverValue) {
                  $notificationmsg = "Advance Rent Payment Request Having Request Number $pr_num is Updated by $Sessionname and is Pending For Verification from your side.";

                  saveNotice($con, 'fin_all_pay_request', 'Advance Rent Payment Request', $pr_num, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqid&pvr=noti&allpayid=$allpayid", $totalReqstAmount, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
            }

            mysqli_commit($con);
            mysqli_autocommit($con, true);

            if (!empty($OldattachmentsArray) && is_array($OldattachmentsArray)) {
                  $uploadPath = __DIR__ . "/../uploads/rentpayment/";
                  foreach ($OldattachmentsArray as $oldFile) {

                        $oldFile = trim($oldFile);
                        if ($oldFile === '') {
                              continue;
                        }
                        $fullPath = $uploadPath . $oldFile;

                        if (file_exists($fullPath)) {
                              unlink($fullPath);
                        }
                  }
            }

            $module          = "Finance";
            $sub_module      = "Payment";
            $sub_sub_module  = " Advance Rent Payment";

            $module_dtls = "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$last_payreq_id&pvr=noti&allpayid=$last_all_pay_id";
            storeAllActivity($con, $module, $sub_module, $module_dtls, 'Updated', $user_ip, $sessionid, $sub_sub_module, "$sub_module");


            echo json_encode(['status' => 'success', 'message' => 'Advance Rent Payment Request Updated successfully']);
      } catch (Exception $e) {

            mysqli_rollback($con);
            mysqli_autocommit($con, true);

            error_log($e->getMessage());
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
      }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Approval Section Code (approve/reject/recheck/hold/release)
      $formType = $_POST['formType'] ?? '';

      $common_required_fields = [
            'actionType' => 'actionType is Required',
            'formType' => 'formType is Required',
            'payreqId' => 'payreqId is Required',
            'allpayId' => 'allpayId is Required',
            'payreqfor' => 'payreqfor is Required',
            'organisation_id' => 'organisation_id is Required',
            'pr_num' => 'pr_num is Required',
            'payreq_amt' => 'payreq_amt is Required',
            'stageNo' => 'stageNo is Required',
            'status' => 'status is Required',
            'CrbyId' => 'CrbyId is Required',
            'AdrentPayid' => 'AdrentPayid is Required',
      ];

      // Helper Function moved outside the try block for better performance
      function handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $allpayId, $payreqId, $stageNo, $presentStatus, $remark, $messageField, $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, $actionLabel)
      {
            $descp = mysqli_real_escape_string($con, $_POST[$messageField]);

            $sqlCheck = mysqli_query($con, "SELECT payreq_status, current_aprvl_stage FROM $main_table WHERE id='$allpayId'");
            if (!$sqlCheck) throw new Exception(mysqli_error($con));
            $row = mysqli_fetch_object($sqlCheck);

            if ($row->payreq_status == $presentStatus && $row->current_aprvl_stage == $stageNo) {
                  throw new Exception('Unable to process your request! Multiple submission not allowed.');
            }

            if ($presentStatus == '95') {
                  $presentStatusMntbl = ($presentStatus == '95' && $stageNo != 0) ? 2 : 0;
            } else {
                  $presentStatusMntbl = $presentStatus;
            }

            $querydt = mysqli_query($con, "UPDATE $main_table SET payreq_status='$presentStatusMntbl', current_aprvl_stage='$stageNo' WHERE id='$allpayId'");
            if (!$querydt) throw new Exception(mysqli_error($con));

            $insertHistory = mysqli_query($con, "INSERT INTO $details_table ($refidcol, allpayreqid,reqaprvlmsg,reqaprvstg,stage_remark, payreq_status,stat_msg_by,created_on,ipaddress) VALUES ('$payreqId', '$allpayId', '$descp', '$stageNo', '$remark', '$presentStatus', '$sessionid', '$createdDateTime', '$user_ip')");
            if (!$insertHistory) throw new Exception("History insert failed: " . mysqli_error($con));
            $last_HISiD = mysqli_insert_id($con);

            $notificationmsg = "Advance Rent Payment Request having Request Number: $reqNo is $actionLabel by: $Sessionname.";
            saveNotice($con, $last_HISiD, 'Direct Payment Request', $reqNo, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);

            $module          = "Finance";
            $sub_module      = "Payment";
            $sub_sub_module  = "Advance Rent Payment";

            $module_dtls = "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId";
            storeAllActivity($con, $module, $sub_module, $module_dtls, "$actionLabel", $user_ip, $sessionid, $sub_sub_module, "$sub_module");
      }

      if (in_array($formType, ['ApproveSubmit', 'CancelSubmit', 'RecheckSubmit', 'HoldSubmit', 'ReleaseSubmit'])) {
            foreach ($common_required_fields as $field => $label) {
                  if (!isset($_POST[$field]) || $_POST[$field] === '') {
                        echo json_encode(['status' => 'error', 'message' => "$label is missing in form submission."]);
                        exit();
                  }
            }

            $payreqId = $_POST['payreqId'];
            $allpayId = $_POST['allpayId'];
            $AdrentPayid = $_POST['AdrentPayid'];
            $CrbyId = $_POST['CrbyId'];
            $reqNo = mysqli_real_escape_string($con, $_POST['pr_num']);
            $orgId = $_POST['organisation_id'];
            $reqAmount = $_POST['payreq_amt'];
            $status = $_POST['status'];
            $stageNo = $_POST['stageNo'];
            $InvCreatordeptid = getdeptid($con, $CrbyId);

            $prjId = "";
            $sprjId = "";

            $main_table = "fin_all_pay_request";
            $details_table = "fin_payreq_aprvl_msg";
            $refidcol = "payreqid";
            $approvercol = "stat_msg_by";
            $approve_field = "payreq_status";

            mysqli_begin_transaction($con);


            try {
                  $sqlCheck = mysqli_query($con, "SELECT payreq_status, current_aprvl_stage FROM $main_table WHERE id='$allpayId'");
                  if (!$sqlCheck) throw new Exception(mysqli_error($con));
                  $row = mysqli_fetch_object($sqlCheck);

                  $formTypeAlert = '';
                  switch ($formType) {
                        case 'ApproveSubmit':
                              $descp = mysqli_real_escape_string($con, $_POST['appr_msg']);
                              $group_idFrmHis = getDbResult($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$payreqId' ORDER BY id DESC LIMIT 1");

                              $resultdatas = getapprovaldetails($con, $menuid, $stageNo, $reqAmount, $payreqId, $status, $details_table, $refidcol, $approvercol, $approve_field, $project_id = '', $subproj_id = '', $InvCreatordeptid, $CrbyId, $orgId, 'reqaprvstg', 'group_id', $group_idFrmHis);
                              list($nstatus, $custage, $apstatus, $remark, $apprvstageno, $grpcheck_id) = $resultdatas;

                              if (in_array($row->payreq_status, ['1', '6', '3', '4'])) throw new Exception('Unable to process your request! Multiple submission not allowed.');

                              $timeLimit = date("Y-m-d H:i:s", strtotime("-3 minutes"));
                              $checkHistory = mysqli_query($con, " SELECT id FROM $details_table WHERE $refidcol = '$payreqId' AND payreq_status = '$apstatus' AND reqaprvstg = '$apprvstageno' AND stat_msg_by = '$sessionid' AND created_on >= '$timeLimit' ");

                              if (mysqli_num_rows($checkHistory) > 0) {
                                    echo json_encode(['status' => 'skip', 'message' => 'Duplicate approval within 3 minutes not allowed.']);
                                    exit;
                              }

                              $updateMain = mysqli_query($con, "UPDATE $main_table SET payreq_status='$nstatus', current_aprvl_stage='$custage' WHERE id='$allpayId'");
                              if (!$updateMain) throw new Exception("Main table update failed: " . mysqli_error($con));

                              $insertHistory = mysqli_query($con, "INSERT INTO $details_table ($refidcol, allpayreqid,reqaprvlmsg,reqaprvstg,stage_remark, payreq_status,stat_msg_by,created_on,ipaddress,group_id) VALUES ('$payreqId', '$allpayId', '$descp', '$apprvstageno', '$remark', '$apstatus', '$sessionid', '$createdDateTime', '$user_ip',$grpcheck_id)");
                              if (!$insertHistory) throw new Exception("History insert failed: " . mysqli_error($con));
                              $last_HISiD = mysqli_insert_id($con);

                              if ($nstatus == '1') {
                                    $notificationmsg = "Advance Rent Payment Request Having Request number : $reqNo is Final approved by: $Sessionname.";
                                    saveNotice($con, $last_HISiD, 'Advance Rent Payment', $reqNo, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId", $reqAmount, $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
                              } else {
                                    $approver = checkbutton($con, $menuid, $custage, $nstatus, $prjId, $sprjId, $InvCreatordeptid, $reqAmount, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, 'stat_msg_by', 'payreq_status', $CrbyId, 'reqaprvstg', $orgId, 'group_id', $group_idFrmHis);
                                    $approverarray = array_filter(array_map('trim', explode(',', $approver)));
                                    foreach ($approverarray as $approverValue) {
                                          $notificationmsg = "Advance Rent Payment Payment Request Having Request Number $reqNo is Approved by $Sessionname and is Pending For Verification from your side.";
                                          saveNotice($con, $payreqId, 'Advance Rent Payment', $reqNo, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId", $reqAmount, $notificationmsg, $approverValue, $sessionid, $createdDateTime);
                                    }
                              }
                              $formTypeAlert = 'Approved';

                              $module          = "Finance";
                              $sub_module      = "Payment";
                              $sub_sub_module  = "Advance Rent Payment";

                              $module_dtls = "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId";
                              storeAllActivity($con, $module, $sub_module, $module_dtls, "$formTypeAlert", $user_ip, $sessionid, $sub_sub_module, "$sub_module");

                              break;

                        case 'CancelSubmit':
                              $presentStatus = 6;
                              $remark = "Rejected";
                              $_POST['cancel_rf'] = $_POST['cancel_rf'] ?? '';

                              if ($row->payreq_status == $presentStatus && $row->current_aprvl_stage == $stageNo) {
                                    throw new Exception('Unable to process your request! Multiple submission not allowed.');
                              }

                              $querydt = mysqli_query($con, "UPDATE `$main_table` SET `payreq_status` = '$presentStatus', `current_aprvl_stage` = '$stageNo' WHERE id = '$allpayId'");
                              if (!$querydt) throw new Exception("Query Failed: " . mysqli_error($con));

                              $descp = mysqli_real_escape_string($con, $_POST['cancel_rf']);
                              $insertHistory = mysqli_query($con, "INSERT INTO $details_table ($refidcol, allpayreqid,reqaprvlmsg,reqaprvstg,stage_remark, payreq_status,stat_msg_by,created_on,ipaddress) VALUES ('$payreqId', '$allpayId', '$descp', '$apprvstageno', '$remark', '$presentStatus', '$sessionid', '$createdDateTime', '$user_ip')");

                              if (!$insertHistory) throw new Exception("History insert failed: " . mysqli_error($con));
                              $last_HISiD = mysqli_insert_id($con);

                              $notificationmsg = "Advance Rent Payment Request having Request Number: $reqNo is Rejected by: $Sessionname.";
                              saveNotice($con, $last_HISiD, 'Advance Rent Payment Request', $reqNo, "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId", '', $notificationmsg, $CrbyId, $sessionid, $createdDateTime);
                              $formTypeAlert = 'Cancelled';

                              $module          = "Finance";
                              $sub_module      = "Payment";
                              $sub_sub_module  = "Advance Rent Payment";

                              $module_dtls = "finance/payment/AdvanceRentPayment/AdvanceRentPayment_view.php?id=$payreqId&pvr=noti&allpayid=$allpayId";
                              storeAllActivity($con, $module, $sub_module, $module_dtls, "$formTypeAlert", $user_ip, $sessionid, $sub_sub_module, "$sub_module");
                              break;

                        case 'RecheckSubmit':
                              handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $allpayId, $payreqId, $stageNo, 3, "Rechecked", 'rechk_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Rechecked');
                              $formTypeAlert = 'Rechecked';
                              break;

                        case 'HoldSubmit':
                              handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $allpayId, $payreqId, $stageNo, 4, "Holded", 'hold_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'put on Hold');
                              $formTypeAlert = 'Hold';
                              break;

                        case 'ReleaseSubmit':
                              handleDirectPaymentAction($con, $reqAmount, $main_table, $details_table, $refidcol, $allpayId, $payreqId, $stageNo, 95, "Released", 'release_msg', $sessionid, $createdDateTime, $user_ip, $reqNo, $Sessionname, $CrbyId, 'Released');
                              $formTypeAlert = 'Released';
                              break;
                  }

                  mysqli_commit($con);
                  echo json_encode(['status' => 'success', 'message' => "Advance Rent Payment Request $formTypeAlert successfully."]);
            } catch (Exception $e) {
                  mysqli_rollback($con);
                  echo json_encode(['status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()]);
            }
      }
}
