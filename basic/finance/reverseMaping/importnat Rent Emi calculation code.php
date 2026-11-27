$sqlReversmapping = mysqli_query($con, "SELECT x.mapping_amount as ReqStNumber,y.id, y.revmapId,y.mapto_no, y.mapping_amount, x.status FROM `fin_reversMapping_dtlsp` y INNER JOIN fin_reversMappingsp x ON (x.id = y.revmapId) WHERE x.isRequired = '1' AND x.othrhead ='73' AND y.mapto_no='$mappingTo_no' AND x.status != '' ");


<!-- This is Rent EMI based on code importnat one -->

SELECT x.payreq_id, x.rent_emi_code, x.rnt_rqst_num as IndividualReqNum, x.rate, y.pr_num, y.payreq_status FROM `fin_payment_request_rent_details` x INNER JOIN fin_all_pay_request y ON (x.payreq_id = y.pay_request_id) WHERE y.request_for = 'Rent';

$sqlRentEMIChek = "SELECT  id, rent_emi_code, tot_EMI_Value FROM rent_emi_details WHERE emi_Status != '3' AND rent_emi_code = '$mappingTo_no' LIMIT 1 ";
$res = mysqli_query($con, $sqlRentEMIChek);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);

    $tot_EMI_Value  = $row['tot_EMI_Value'];
} else {
    throw new Exception('There is No EMI found based on this EMI Code : ' . $mappingTo_no);
}


$sqlReversmapping = "SELECT SUM(CASE WHEN x.status IN (0,2,3,4,1) THEN y.mapping_amount ELSE 0 END) AS total_requested, SUM(CASE WHEN x.status = 1 THEN y.mapping_amount ELSE 0 END) AS approved_amount, SUM(CASE WHEN x.status IN (0,2,3,4) THEN y.mapping_amount ELSE 0 END) AS pending_amount FROM fin_reversMapping_dtlsp y INNER JOIN fin_reversMappingsp x ON x.id = y.revmapId WHERE  x.isRequired = '1' AND x.othrhead = '73' AND y.mapto_no = '$mappingTo_no' AND x.status != 6 ";

$result = mysqli_query($con, $sqlReversmapping);
$row = mysqli_fetch_assoc($result);

$total_requested_Revmaping = $row['total_requested'] ?? 0;
$approved_amount_Revmaping = $row['approved_amount'] ?? 0;
$pending_amount_Revmaping  = $row['pending_amount'] ?? 0;

$sqlRentPayreq = "SELECT SUM(CASE WHEN y.payreq_status IN (0,2,3,4,1) THEN x.rate ELSE 0 END) AS total_requested, SUM(CASE WHEN y.payreq_status = 1 THEN x.rate ELSE 0 END) AS approved_amount, SUM(CASE WHEN y.payreq_status IN (0,2,3,4) THEN x.rate ELSE 0 END) AS pending_amount FROM fin_payment_request_rent_details x INNER JOIN fin_all_pay_request y  ON x.payreq_id = y.pay_request_id WHERE  y.request_for = 'Rent' AND x.rent_emi_code = '$mappingTo_no' AND y.payreq_status != 6 ";

$result = mysqli_query($con, $sqlRentPayreq);
$row = mysqli_fetch_assoc($result);

$total_requested_RentPay = $row['total_requested'] ?? 0;
$approved_amount_RentPay = $row['approved_amount'] ?? 0;
$pending_amount_RentPay  = $row['pending_amount'] ?? 0;


$totalApprovedAgainstRentEmi = $total_requested_RentPay + $total_requested_Revmaping; // This is Always we need aginst one Rent EMI Code
$totalPendingAgainstRentEmi = $total_requested_RentPay + $total_requested_Revmaping; // This is Always we need aginst one Rent EMI Code
$totalRequestAgainstRentEmi = $total_requested_RentPay + $total_requested_Revmaping; // This is Always we need aginst one Rent EMI Code
$emiBalance = $tot_EMI_Value - $totalRequestAgainstRentEmi; // This is Always we need aginst one Rent EMI Code
<!-- Emd of rent emi code hear  -->


                        $sqlOtherRentVendor = "
SELECT
    SUM(CASE WHEN y.payreq_status IN (0,2,3,4,1) THEN x.reqst_amt ELSE 0 END) AS total_requested,
    SUM(CASE WHEN y.payreq_status = 1 THEN x.reqst_amt ELSE 0 END) AS approved_amount,
    SUM(CASE WHEN y.payreq_status IN (0,2,3,4) THEN x.reqst_amt ELSE 0 END) AS pending_amount
FROM fin_payment_request_others x
INNER JOIN fin_all_pay_request y 
    ON x.payreq_id = y.pay_request_id
WHERE 
    y.request_for = 'Others'
    AND y.rev_map_status = '0'
    AND x.othrhead = '$othrhead'
    AND y.payreq_status != 6
";

$result = mysqli_query($con, $sqlOtherRentVendor);
$row = mysqli_fetch_assoc($result);

$total_requested = $row['total_requested'] ?? 0;
$approved_amount = $row['approved_amount'] ?? 0;
$pending_amount  = $row['pending_amount'] ?? 0;