<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/xampp/apache/logs/php_error.log');

if (ob_get_contents()) ob_end_clean();
ob_start();
session_start();

if (headers_sent($file, $line)) {
    die("Headers already sent in $file on line $line");
}

try {
    require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
//include('other_function.php');

    $id = $_GET["view_id"] ?? null;
    if (!$id) {
        throw new Exception("Missing view_id parameter");
    }

    $mpdf = new \Mpdf\Mpdf([
        'orientation' => 'L',
        'format' => 'A4',
        'default_font_size' => 11,
        'default_font' => 'Calibri',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_header' => 5,
        'margin_footer' => 5
    ]);
    $mpdf->SetHTMLHeader('<div style="text-align: center; font-weight: 500;"></div>');
    $mpdf->setFooter('{PAGENO}');

    $query = "SELECT x.id AS all_pay_id, x.pay_request_id, x.payreq_dt AS payreqdt, x.request_for AS payreqfor, x.created_on, x.bank_payment_sts, x.payreq_status, x.organisation_id, x.project_id, x.sub_prj, x.pr_num, x.payreq_by_id, f.*, y.id as empid
    FROM `fin_all_pay_request` x 
    LEFT JOIN `fin_payment_request_dd` f ON x.`rqst_for_form_id` = f.`id`
    LEFT JOIN `mstr_emp` y ON x.`payreq_by_id` = y.`id`
    WHERE (x.`pay_request_id` = '$id' OR x.`id` = '$id' OR x.`rqst_for_form_id` = '$id') AND x.`request_for` IN ('DD', 'dd')";

    $result = mysqli_query($con, $query); 
    if (!$result) {
        throw new Exception("DD PDF SQL Error: " . mysqli_error($con));
    }
    $fthpr = mysqli_fetch_object($result);

    if (!$fthpr) {
        throw new Exception("No DD payment request data found for view_id: $id");
    }

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' 
UNION 
(SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
$getempcode = mysqli_fetch_object($getempcodedtls);
?>

<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table> 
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

                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan='9' class="text-center">DD Payment Request Details</th>  
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Organization Name</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>Head</th>
                            <th>Payment to be Credit to</th>
                            <th>Payable Branch</th>
                            <th>Request Amount (In Words)</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo getDtls($con, 'organisation', 'prj_organisation', 'id', $fthpr->organisation_id); ?></td>
                            <td><?php echo !empty($fthpr->project) ? getDtls($con, 'pname', 'prj_project', 'id', $fthpr->project) : "Not Available"; ?></td>
                            <td><?php echo !empty($fthpr->sub_project) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fthpr->sub_project) : "Not Available"; ?></td>
                            <td><?php echo getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fthpr->dd_head); ?></td>
                            <td><?php
                                  $othrhead = $fthpr->dd_head;
                                  $particular = $fthpr->beneficiary_name;
                                  echo getpartynmFromotherhead($con, $othrhead,$particular);
                                ?></td>
                            <td><?php echo !empty($fthpr->payable_branch) ? $fthpr->payable_branch : "Not Available"; ?></td>
                            <td><?php
                                $amount = preg_replace("/[^0-9.]/", "", $fthpr->amount);
                                $amountinwords = convertToIndianCurrency((float)$amount);
                                echo $fthpr->amount . " (" . $amountinwords . " Only /-) ";
                            ?></td>
                            <td><?php echo !empty($fthpr->remark) ? $fthpr->remark : "Not Available"; ?></td>
                        </tr>
                    </tbody>
                </table>

                <table>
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
        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean();

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '
<style>
    .table td, .table th { font-size: 11px; }
    .bordn { border-bottom: none; }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    table th, table td {
        border: 1px solid #dee2e6;
        text-align: center;
        padding: 10px;
    }
    tr[style="background-color: #e9ecef;"] th {
        background-color: #e9ecef;
        color: #333;
    }
    th[colspan="6"].text-center {
        text-align: center;
        background-color: #495057;
        color: white;
        font-size: 1.1em;
    }
    td { vertical-align: middle; }
    table + table { margin-top: 20px; }
</style>
';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('DDDetails.pdf', 'D');
exit;

} catch (Exception $e) {
    http_response_code(500);
    echo "<h3>Error generating DD PDF:</h3>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    if ($e->getPrevious()) {
        echo "<p><strong>Previous Error:</strong> " . htmlspecialchars($e->getPrevious()->getMessage()) . "</p>";
    }
    error_log("DD PDF Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    exit;
}
?>
