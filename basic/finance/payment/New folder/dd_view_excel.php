<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/xampp/apache/logs/php_error.log');

try {
    require_once('../../../config.php');
    session_start();

    if(!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {
        throw new Exception("Session expired. Please login again.");
    }

    include_once('../../../approvalmatrixfunction.php');
    include('other_function.php');

header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
header("Content-Disposition: attachment; filename=DDDetails.xls");

$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT x.id AS all_pay_id, x.pay_request_id, x.payreq_dt AS payreqdt, x.request_for AS payreqfor, f.created_at AS created_on, x.bank_payment_sts, x.payreq_status, x.organisation_id, x.project_id, x.sub_prj, x.pr_num, x.payreq_by_id, f.*, y.id as empid
FROM `fin_all_pay_request` x
LEFT JOIN `fin_payment_request_dd` f ON x.`rqst_for_form_id` = f.`id`
LEFT JOIN `mstr_emp` y ON x.`payreq_by_id` = y.`id`
WHERE (x.`pay_request_id` = '$id' OR x.`id` = '$id' OR x.`rqst_for_form_id` = '$id') AND x.`request_for` IN ('DD', 'dd')";

$result = mysqli_query($con, $query);
if (!$result) {
    ob_end_clean();
    die("DD Excel SQL Error: " . mysqli_error($con));
}
$fthpr = mysqli_fetch_object($result);

if (!$fthpr) {
    ob_end_clean();
    die("No DD payment request data found.");
}

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid'
UNION
(SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
$getempcode = mysqli_fetch_object($getempcodedtls);
?>

<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='9' class="text-center">DD Details View</th>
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
            <th colspan='7' class="text-center">DD Payment Request Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Organization Name</th>
            <th>Project Name</th>
            <th>Sub Project Name</th>
            <th>DD Head</th>
            <th>Beneficiary Name</th>
            <th>Request Amount (In Words)</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php
                $orgid = $fthpr->organisation_id;
                $orgquery = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='$orgid'");
                $orgres = mysqli_fetch_object($orgquery);
                echo $orgres->organisation ? $orgres->organisation : "Not Available";
            ?></td>
            <td><?php
                $prjid = $fthpr->project_id;
                $prjquery = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='$prjid'");
                $prjres = mysqli_fetch_object($prjquery);
                echo $prjres->pname ? $prjres->pname : "Not Available";
            ?></td>
            <td><?php
                $subprjid = $fthpr->sub_prj;
                $subprjquery = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='$subprjid'");
                $subprjres = mysqli_fetch_object($subprjquery);
                echo $subprjres->spname ? $subprjres->spname : "Not Available";
            ?></td>
            <td><?php
                $ddheadid = $fthpr->dd_head;
                $ddheadquery = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='$ddheadid'");
                $ddheadres = mysqli_fetch_object($ddheadquery);
                echo $ddheadres->subtypenm ? $ddheadres->subtypenm : "Not Available";
            ?></td>
            <td><?php echo $fthpr->beneficiary_name ? $fthpr->beneficiary_name : "Not Available"; ?></td>
            <td><?php
                $amount = preg_replace("/[^0-9.]/", "", $fthpr->amount);
                $amountinwords = convertToIndianCurrency((float)$amount);
                echo $fthpr->amount . " (" . $amountinwords . " Only /-) ";
            ?></td>
            <td><?php echo $fthpr->remark ? $fthpr->remark : "Not Available"; ?></td>
        </tr>
    </tbody>
</table>

<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='7' class="text-center">Beneficiary Details</th>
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
        $details = array(
            'beneficiary_name' => 'Not Available',
            'subtype_name' => 'Not Available',
            'accunt_type' => 'Not Available',
            'account_no' => 'Not Available',
            'bankname' => 'Not Available',
            'ifsccode' => 'Not Available',
            'branchname' => 'Not Available'
        );
        $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$fthpr->dd_head'");
        if ($sql && mysqli_num_rows($sql) > 0) {
            $res = mysqli_fetch_object($sql);
            $lnkwith = $res->lnkwith;
            $col_nm = $res->col_nm;
            $prclrid = $fthpr->beneficiary_name;
            if (!empty($lnkwith) && !empty($col_nm) && !empty($prclrid)) {
                $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                    $bene_id = $fthprtclr->id;
                    $subtypes = getSubtypeIds($con, $lnkwith);
                    $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
                }
            }
        }
        ?>
        <tbody>
            <tr>
                <td class="clblue"><?php echo $details['beneficiary_name'];?></td>
                <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                <td class="clblue"><?php echo $details['account_no'];?></td>
                <td class="clblue"><?php echo $details['bankname'];?></td>
                <td class="clblue"><?php echo $details['ifsccode'];?></td>
                <td class="clblue"><?php echo $details['branchname'];?></td>
            </tr>
        </tbody>
    </tbody>
</table>

<?php
} catch (Exception $e) {
    header("Content-Type: text/plain");
    echo "Excel Generation Error: " . $e->getMessage();
    echo "\nFile: " . $e->getFile();
    echo "\nLine: " . $e->getLine();
    error_log("DD Excel Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    exit;
}
?>
