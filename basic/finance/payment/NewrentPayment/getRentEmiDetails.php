<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../reverseMaping/RentEmiFinanceService.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');

$user_ip = $_SERVER['REMOTE_ADDR'] ?? '';
$_SESSION['user_ip'] = $user_ip;

$sessionid   = $_SESSION['ERP_SESS_ID'] ?? '';
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'] ?? '';
$msg = '';

/* ============================
   Rent EMI details fetch
===============================*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getRentEmiDetails') {

    $OrgNmid    = $_POST['OrgNmid'] ?? '';
    $payType    = $_POST['payType'] ?? '';
    $year       = $_POST['year'] ?? '';
    $rntType    = $_POST['rntType'] ?? '';
    $RntPurpose = $_POST['RntPurpose'] ?? '';
    $projectId  = $_POST['projectId'] ?? '';

    // Normalize Edit ID parsing
    $postedEditId = $_POST['EditId'] ?? '';
    
    if($projectId !=''){
        $statusCondtionPrj = " AND x.prj_id = '$projectId'";
    }else {
        $statusCondtionPrj = '';
    }
    

    $editDetails = [];
    $statusCondtion = " AND y.emi_Status IN ('0','2') ";

    // Variables specifically for the Math function exclusions
    $excludePayReqId = '';
    $excludeRevMapId = '';

    if ($payType == 'AdvanceRentpay') {
        $RentVendor = $_POST['RentVendor'] ?? '';
        $extraCondtion = " AND x.owner_id    = '$RentVendor' ";

        if (!empty($postedEditId)) {
            // Note: In Advance Rent, x.allpayid links to fin_all_pay_request.id
            $allpayid = $_POST['allpayid'] ?? '';
            $excludePayReqId = $postedEditId; // Passed to Math function

            $detailsEnt = mysqli_query($con, "SELECT x.id, x.rentEmiCode, x.paymentType, x.reqAmount, y.id AS rentEmiID FROM fin_payment_request_Advance_rentdtls x  INNER JOIN rent_emi_details y ON (x.rentEmiDtlsId = y.id ) WHERE x.allpayid = '$allpayid'"); //OR x.rentEmiCode = y.rent_emi_code

            while ($result23 = mysqli_fetch_object($detailsEnt)) {
                $editDetails[$result23->rentEmiID] = [
                    'type'   => $result23->paymentType,
                    'amount' => $result23->reqAmount
                ];
            }
            $statusCondtion = " AND y.emi_Status IN ('0','2','3') ";
        }
    } else if ($payType == 'Rentpay') {
        $month      = $_POST['month'] ?? '';
        $extraCondtion = " AND y.month    = '$month' ";

        if (!empty($postedEditId)) {
            $excludePayReqId = $postedEditId; // Passed to Math function

            $detailsEnt = mysqli_query($con, "SELECT x.id, x.rent_emi_code, x.paymentType, x.rate, y.id as rentEmiID FROM `fin_payment_request_rent_details` x  INNER JOIN rent_emi_details y ON (x.rentEmiDtlsId = y.id) WHERE x.payreq_id = '$postedEditId' "); // OR x.rent_emi_code = y.rent_emi_code

            while ($result23 = mysqli_fetch_object($detailsEnt)) {
                $editDetails[$result23->rentEmiID] = [
                    'type' => $result23->paymentType,
                    'amount' => $result23->rate,
                ];
            }
            $statusCondtion = " AND y.emi_Status IN ('0','2','3') ";
        }
    } else {
        echo 'Invalid Request';
        exit;
    }

    $query = "SELECT x.id AS RentEntid, x.owner_id, x.prj_id, x.sp_id, x.rent_code,  y.id AS EmiCodeId, y.rent_emi_code, y.day, y.month, y.year, y.tot_EMI_Value, y.emi_Status,  a.pname, b.spname, f.companynm
              FROM rent_entry_details x
              INNER JOIN rent_emi_details y ON x.unique_id = y.unique_id
              LEFT JOIN prj_project a ON x.prj_id = a.id
              LEFT JOIN prj_subproject b ON x.sp_id = b.id
              LEFT JOIN prj_creditor f ON f.id = x.owner_id AND f.group_subtype = '73'
              WHERE x.org_id = '$OrgNmid'
                AND y.year = '$year'
                $extraCondtion
                AND x.requirement = '$rntType'
                AND x.purpose = '$RntPurpose'
                AND x.is_renew = '0'
                AND x.ent_status = '1'
                $statusCondtionPrj
                $statusCondtion
              ORDER BY y.month ASC";
           

    $result = mysqli_query($con, $query);

    $result = mysqli_query($con, $query);

    if (!$result) {
        echo '<tr><td colspan="12" class="text-danger text-center">Query Error: ' . mysqli_error($con) . '</td></tr>';
        exit;
    }
    
    if (mysqli_num_rows($result) == 0) {
        echo '<tr><td colspan="12" class="text-center text-danger"><strong>No data found.</strong></td></tr>';
        exit;
    }

    while ($row = mysqli_fetch_assoc($result)) {

        $emiId      = $row['EmiCodeId'];
        $emi_Status = $row['emi_Status'];
        $owner_id   = $row['owner_id'];

        if ($emi_Status == '3' && !isset($editDetails[$emiId])) {
            continue;
        }

        // ==========================================
        // CALL THE MATH FUNCTION 
        // Notice the correct parameter order: $con, $clientId, $rentEmiCode, $rentEmiId, $payReqEditId, $revMapEditId
        // ==========================================
        $summary = getInvoiceAndJoAmountsCashWise($con, $owner_id, $row['rent_emi_code'], $emiId, $excludePayReqId, $excludeRevMapId);

        $hasEdit        = isset($editDetails[$emiId]);
        $checked        = $hasEdit ? 'checked' : '';
        $fullChecked    = ($hasEdit && $editDetails[$emiId]['type'] == '1') ? 'checked' : '';
        $partialChecked = ($hasEdit && $editDetails[$emiId]['type'] == '0') ? 'checked' : '';
        $amountVal      = ($hasEdit && isset($editDetails[$emiId]['amount'])) ? $editDetails[$emiId]['amount'] : '';
        $readonly       = ($partialChecked) ? '' : 'readonly';

        $monthNum  = $row['month'];
        $dateObj   = DateTime::createFromFormat('!m', $monthNum);
        $monthName = $dateObj ? $dateObj->format('F') : $monthNum; // Fallback just in case

        echo '<tr data-id="' . $emiId . '">';
        echo '  <td><input type="checkbox" class="row-check" data-id="' . $emiId . '" name="payments[' . $emiId . '][checked]" ' . $checked . '></td>';

        echo '  <td>' . htmlspecialchars($row['rent_code']) . '
                    <input type="hidden" name="payments[' . $emiId . '][rent_code]" value="' . htmlspecialchars($row['rent_code']) . '">
                </td>';

        echo '  <td>' . htmlspecialchars($row['rent_emi_code']) . '
                    <input type="hidden" name="payments[' . $emiId . '][rent_emi_code]" value="' . htmlspecialchars($row['rent_emi_code']) . '">
                </td>';

        if ($payType == 'AdvanceRentpay') {
            echo '<td>' . htmlspecialchars($monthName) . '</td>';
        } else if ($payType == 'Rentpay') {
            echo '<td>' . htmlspecialchars($row['day'] . '-' . $row['month'] . '-' . $row['year']) . '</td>';
            echo '<td>' . htmlspecialchars($row['companynm'] ?? '') . '</td>';
        }

        echo '  <td>' . htmlspecialchars($row['pname'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['spname'] ?? '') . '</td>

                <td class="rent-amount text-primary fw-bold" data-full="' . $summary['totalEmiValue'] . '">' . number_format($summary['totalEmiValue'], 2) . '</td>
                <td class="text-success">' . number_format($summary['AssignApvAmountRnetEMi'], 2) . '</td>
                
                <td class="text-warning fw-bold cursor-pointer view-breakdown-btn" 
                    data-owner="' . htmlspecialchars($owner_id) . '" 
                    data-emicode="' . htmlspecialchars($row['rent_emi_code']) . '" 
                    data-emiid="' . $emiId . '" 
                    data-editid="' . $excludePayReqId . '"
                    style="text-decoration: underline; text-underline-offset: 3px; cursor: pointer;"
                    title="Click to view breakdown">
                    ' . number_format($summary['TotRntCodeWiseImpsAmnt'], 2) . '
                </td>

                <td class="rent-amount-balance text-danger fw-bold" data-full="' . $summary['balanceamntRentEmiWise'] . '">' . number_format($summary['balanceamntRentEmiWise'], 2) . '</td>

                <td>
                    <label>
                        <input type="radio" class="payment-option" name="payments[' . $emiId . '][option]" value="full" data-id="' . $emiId . '" ' . ($checked ? '' : 'disabled') . ' ' . $fullChecked . '> Full
                    </label>
                    <label>
                        <input type="radio" class="payment-option" name="payments[' . $emiId . '][option]" value="partial" data-id="' . $emiId . '" ' . ($checked ? '' : 'disabled') . ' ' . $partialChecked . '> Partial
                    </label>
                </td>

                <td>
                    <input type="text" class="form-control payment-amount" name="payments[' . $emiId . '][amount]" data-id="' . $emiId . '" value="' . $amountVal . '" ' . $readonly . '>
                    <small class="text-danger error-msg" id="err-payment-amount-' . $emiId . '"></small>
                </td>
            </tr>';
    }

    exit;
}
