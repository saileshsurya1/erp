<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}
// Function to get name from table
function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}

$directPayId = $_GET['id'];

// Fetch main data
$vnqr = mysqli_query($con, "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname  FROM `fin_direct_payments` x  INNER JOIN mstr_emp a ON (x.createdBy = a.id)  INNER JOIN prj_organisation b ON (x.orgId = b.id)  INNER JOIN prj_project c ON (x.prjid = c.id)  INNER JOIN prj_subproject d ON (x.sprjid= d.id)  WHERE x.id ='$directPayId'");

$fetchDirectPay = mysqli_fetch_object($vnqr);

$DirectId = $fetchDirectPay->DirectId;
$paymentType = $fetchDirectPay->paymentType;
$paymentType_code = $fetchDirectPay->paymentType_code;
$createdDt = $fetchDirectPay->createdDt;
$reqNo = $fetchDirectPay->reqNo;
$reqAmount = $fetchDirectPay->reqAmount;
$status = $fetchDirectPay->status;
$stageNo = $fetchDirectPay->stageNo;
$fullname = $fetchDirectPay->fullname;
$organisation = $fetchDirectPay->organisation;
$pname = $fetchDirectPay->pname;
$spname = $fetchDirectPay->spname;

$headName = shownamefromidAlt($con, 'subtypenm', 'fin_grouping_subtype', "id=" . $fetchDirectPay->paymentLdrHdId);
$col_nm = shownamefromidAlt($con, 'col_nm', 'fin_grouping_subtype', "id=" . $fetchDirectPay->paymentLdrHdId);
$partcularNm = shownamefromidAlt($con, "$col_nm", $fetchDirectPay->paymentLedgerTo, "id=" . $fetchDirectPay->paymentLedgerTo_no);

if ($paymentType_code == '1' || $paymentType_code == '2') { // Not used this in feature may be reuired to use this 
    $paymentToNo = 'PO-' . $paymentTypTo_no;
} else if ($paymentType_code == '3' || $paymentType_code == '4') {
    $paymentToNo = 'JO-' . $paymentTypTo_no;
}

$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $CrbyId);

$statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');
if ($status == 0 || $status == 2) {
    $data =  payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo');
} else {
    $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
}

// CSV Header
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=payment_request_$reqNo.csv");

$output = fopen("php://output", "w");

// Section 1: Payment Request Info
fputcsv($output, ["Payment Request Details"]);
fputcsv($output, []);
fputcsv($output, ["Payment Request No.", $reqNo]);
fputcsv($output, ["Payment Type", $paymentType]);
fputcsv($output, ["Request Amount", $reqAmount]);
fputcsv($output, ["Request By", $fullname]);
fputcsv($output, ["Created On", $createdDt]);
fputcsv($output, ["Organisation Name", $organisation]);
fputcsv($output, ["Project Name", $pname]);
fputcsv($output, ["Sub-Project Name", $spname]);
fputcsv($output, ["Head Name", $headName]);
fputcsv($output, ["Payment To", $partcularNm]);

if ($paymentType_code == '5') {
    $sqlDtls = mysqli_query($con, "SELECT y.fullname,x.pfr_comp_date FROM `fin_direct_payments_dtls` x INNER JOIN mstr_emp y ON(x.pfr_res_prsn = y.id) WHERE x.directPayid='$directPayId'");
    $rowDtsl = mysqli_fetch_object($sqlDtls);
    $responsiblePersion = $rowDtsl->fullname;
    $pfr_comp_date = $rowDtsl->pfr_comp_date;

    fputcsv($output, ["Responsible Person", $responsiblePersion]);
    fputcsv($output, ["Transction Date", date('d-m-Y', strtotime($pfr_comp_date))]);
}
fputcsv($output, ["Status", $statusNM]);
fputcsv($output, ["Status", $data]);

fputcsv($output, []);
fputcsv($output, []);

// Section 2: Request Details Report
fputcsv($output, ["Payment Request Details Report"]);

if (in_array($paymentType_code, ['1', '2', '3', '4'])) {
    fputcsv($output, ["Sl.NO", "$paymentType Number", "$paymentType Cash Amount", "In-process Amount", "Paid Amount", "Balance Amount", "Request Amount"]);
    $i = 1;
    $directPayDetilsQ = mysqli_query($con, "SELECT * FROM `fin_direct_payments_dtls` WHERE directPayid = '$DirectId'");
    while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
        fputcsv($output, [
            $i,
            "PO/JO-" . $row87->paymentTypTo_no_val,
            $row87->paymentTypTo_no_val,
            $row87->paymentTypTo_no_Inprocs,
            $row87->paymentTypTo_no_paid,
            $row87->paymentTypTo_no_blnc,
            $row87->reqAmount
        ]);
        $i++;
    }
} else if ($paymentType_code == '5') {
    fputcsv($output, ["Sl.NO", "Head Type", "$paymentType Name", "Request Amount"]);
    fputcsv($output, [1, $headName, $partcularNm, $reqAmount]);
}
fputcsv($output, []);

// Section 3: Approval Trail
fputcsv($output, ["Approval Trail"]);
fputcsv($output, ["Sl.NO", "Stage Remark", "Action By", "Message/Instructions", "Date", "Time", "IP Address"]);

$i = 1;
$revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_direct_payments_his` x, `mstr_emp` y 
    WHERE x.`createdBy`=y.`id` AND x.`directPayid`='$DirectId' ORDER BY x.id DESC");
while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
    $approveTime = $row89->createdDt;
    fputcsv($output, [
        $i,
        $row89->dynamicRemark ? $row89->dynamicRemark : 'Not Available',
        $row89->fullname,
        $row89->message,
        date('d-m-Y', strtotime($approveTime)),
        date('h:i A', strtotime($approveTime)),
        $row89->ip_address
    ]);
    $i++;
}

fclose($output);
exit;
