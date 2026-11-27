<?php include("../../../config.php"); ?>
<?php
if (isset($_POST['subprjid']) && isset($_POST['bmsid']) && isset($_POST['joucd']) && isset($_POST['jobodrnum'])) {

    $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
    $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
    $joucd = mysqli_real_escape_string($con, $_POST['joucd']);
    $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);

    $wrkvalqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$subprjid' AND `bm`='$bmsid' AND `uniqcode`='$joucd'");
    if (mysqli_num_rows($wrkvalqr) > 0) {
        while ($fthwrkval = mysqli_fetch_object($wrkvalqr)) {
            /*$inprocessamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."'");*/

            // Sreedhar Modified One 18-09-2024
            $sqVendReq = mysqli_query($con, "  SELECT SUM(CASE WHEN x.payreq_status = '1' THEN x.payreq_amt ELSE 0 END) AS ReqApvAmountVend, SUM(CASE WHEN x.payreq_status NOT IN ('1','6') THEN x.payreq_amt ELSE 0 END) AS ReqPendingAmountVend FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id INNER JOIN fin_payment_request_vendor_subprj z ON (z.payreqid = x.pay_request_id)  WHERE  x.request_for LIKE 'Vendor' AND z.subprjid = '" . $subprjid . "' AND z.bmsid = '" . $bmsid . "' AND y.jobodrnum = '" . $jobodrnum . "' "); // # Pending & Approved (Payment Request ) type == Vendor    // Sreedhar Modified One
            if ($sqVendReq) {
                $res = mysqli_fetch_object($sqVendReq);
                $paidvalue = $res->ReqApvAmountVend ?: '0.0';
                $processamnt = $res->ReqPendingAmountVend ?: '0.0';
            }

            $jobordetype = mysqli_query($con, "SELECT joborder_type FROM prj_joborder_req where uniqval = '" . $joucd . "' and jon = '" . $jobodrnum . "'");
            $jobordetyp = mysqli_fetch_object($jobordetype);


            $work = $fthwrkval->work_descp;
            $totalamt = $fthwrkval->total;
            $balance = $totalamt - ($processamnt + $paidvalue);

            $paidvalue = number_format($paidvalue, 2, '.', ''); // sreedhar modified one
            $processamnt = number_format($processamnt, 2, '.', ''); // sreedhar modified one
            $balance = number_format($balance, 2, '.', ''); // sreedhar modified one
            $totalamt = number_format($totalamt, 2, '.', ''); // sreedhar modified one
            //echo $work."#".$totalamt."#".$processamnt."#".$paidvalue."#".$balance."#".$availableqty;

            echo $work . "#" . $totalamt . "#" . $processamnt . "#" . $paidvalue . "#" . $balance;
        }
    }
}
?>