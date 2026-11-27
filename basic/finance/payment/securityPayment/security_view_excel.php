<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include('other_function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$id = filter_input(INPUT_GET, 'view_id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Invalid payment request ID.');
}
$query = "SELECT z.payreqdt,z.empcode,z.payreqfor,z.created_on,x.bank_payment_sts,x.payreq_status,x.organisation_id,x.pr_num,x.payreq_by_id,a.organisation,b.pname,c.spname, e.subtypenm,f.*,y.id as empid 
    FROM `fin_all_pay_request` x 
    JOIN `fin_payment_request` z ON x.`pay_request_id` = z.`id` 
    JOIN `prj_organisation` a ON x.`organisation_id` = a.`id` 
    JOIN `prj_project` b ON x.`project_id` = b.`id` 
    JOIN `prj_subproject` c ON x.`sub_prj` = c.`id` 
    JOIN `fin_payment_request_others` f ON x.`pay_request_id` = f.`payreq_id` 
    JOIN `fin_grouping_subtype` e ON f.`othrhead` = e.`id` 
    JOIN `mstr_emp` y ON z.`reqbyid` = y.`id` 
    WHERE x.`pay_request_id` = '$id'";

$result = mysqli_query($con, $query);
if (!$result) {
    http_response_code(500);
    exit('Unable to load payment request: ' . mysqli_error($con));
}
$fthpr = mysqli_fetch_object($result);
if (!$fthpr) {
    http_response_code(404);
    exit('Payment request not found.');
}

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
$getempcode = mysqli_fetch_object($getempcodedtls);
$filename = "SecurityDetails.xls";
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header("Content-Disposition: attachment; filename=\"$filename\"");
?>

<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='9' class="text-center">Security Details View</th>
        </tr>
        <tr>
            <th colspan='9' class="text-center">Basic</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Request No</th>
            <th>Request Date</th>
            <th>Employee Code </th>
            <th>Payment Request For</th>
            <th>Created On</th>
            <th>Request By</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo $fthpr->pr_num; ?></td>
            <td><?php
                $reqdt = $fthpr->payreqdt;
                $con_datefomat = getdateformat($con); // D-M-Y
                $con_dt = date($con_datefomat, strtotime($reqdt));
                echo $con_dt;
                ?></td>
            <td><?php echo $getempcode->empcode ? $getempcode->empcode : "Not Available"; ?></td>
            <td><?php echo $fthpr->payreqfor; ?></td>
            <td><?php
                $approveTime = $fthpr->created_on;
                $newapproveTime = date('h:i:s', strtotime($approveTime));
                $con_datefomat = getdateformat($con); // D-M-Y
                $con_dt = date($con_datefomat, strtotime($approveTime));
                echo $con_dt . " " . $newapproveTime;
                ?></td>
            <td><?php echo getemployeedetails($con, $fthpr->payreq_by_id); ?></td>
        </tr>
    </tbody>
</table>


<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='8' class="text-center">Security Payment Request Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Organization Name</th>
            <th>Project Name</th>
            <th>Sub Project Name</th>
            <th>Head</th>
            <th>Payment to be Credit to</th>
            <th>Responsible Person</th>
            <th>PFR Completion Time</th>
            <th>Request Amount (In Words)</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo $fthpr->organisation; ?></td>
            <td><?php echo $fthpr->pname; ?></td>
            <td><?php echo $fthpr->spname; ?></td>
            <td><?php echo $fthpr->subtypenm; ?></td>
            <td><?php
                $othrhead = $fthpr->othrhead;
                $particular = $fthpr->prtclr;
                echo getpartynmFromotherhead($con, $othrhead, $particular);
                ?></td>
            <td><?php echo getemployeedetails($con, $fthpr->res_person); ?></td>
            <td><?php
                $con_datefomat = getdateformat($con); // D-M-Y
                $con_dt = date($con_datefomat, strtotime($fthpr->pfr_comp_time));
                echo $con_dt;
                ?></td>
            <td><?php
                $amount = preg_replace("/[^0-9.]/", "", $fthpr->reqst_amt);
                $amountinwords = convertToIndianCurrency((float)$amount);
                echo $fthpr->reqst_amt . " (" . $amountinwords . " Only /-) ";
                ?></td>
            <td><?php echo $fthpr->reqmsg; ?></td>
        </tr>
    </tbody>
</table>

<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='11' class="text-center">Beneficiary Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Beneficiary Name</th>
            <th>Sub Type</th>
            <th>Account Type</th>
            <th>Account Number</th>
            <th>Bank Name</th>
            <th>IFSC/SWIFT Code</th>
            <th>Branch Name</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$fthpr->othrhead'");
        $res = mysqli_fetch_object($sql);
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;
        $prclrid = $fthpr->prtclr;
        $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
        $fthprtclr = mysqli_fetch_object($gtprtclr);
        $bene_id = $fthprtclr->id;
        $subtypes = getSubtypeIds($con, $lnkwith);
        $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
        ?>
        <tr>
            <td class="clblue"><?php echo $details['beneficiary_name']; ?></td>
            <td class="clblue"><?php echo $details['subtype_name']; ?></td>
            <td class="clblue"><?php echo $details['accunt_type']; ?></td>
            <td class="clblue"><?php echo $details['account_no']; ?></td>
            <td class="clblue"><?php echo $details['bankname']; ?></td>
            <td class="clblue"><?php echo $details['ifsccode']; ?></td>
            <td class="clblue"><?php echo $details['branchname']; ?></td>
        </tr>
    </tbody>
</table>