<?php
ob_start(); // Start output buffering BEFORE anything else
session_start();

if (headers_sent($file, $line)) {
    die("Headers already sent in $file on line $line");
}

require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
include('other_function.php');

$mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('<div style="text-align: center; font-weight: 500;"></div>');
$mpdf->setFooter('{PAGENO}');

$id = $_GET["view_id"];

$query = "SELECT z.payreqdt,z.empcode,z.payreqfor,z.created_on,x.bank_payment_sts,x.payreq_status,x.organisation_id,x.project_id,x.sub_prj,x.pr_num,x.payreq_by_id,f.*,y.id as empid 
FROM `fin_all_pay_request` x 
JOIN `fin_payment_request` z ON x.`pay_request_id` = z.`id` 
JOIN `fin_payment_request_others` f ON x.`pay_request_id` = f.`payreq_id` 
JOIN `mstr_emp` y ON z.`reqbyid` = y.`id` 
WHERE x.`pay_request_id` = '$id'";

$result = mysqli_query($con, $query); 
$fthpr = mysqli_fetch_object($result);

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
                            <th colspan='9' class="text-center">Others Details View</th>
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
                            <th colspan='9' class="text-center">Other Payment Request Details</th>  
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
                            <td><?php echo getDtls($con, 'organisation', 'prj_organisation', 'id', $fthpr->organisation_id); ?></td>
                            <td><?php echo $prjname = !empty($fthpr->prjid) ? getDtls($con, 'pname', 'prj_project', 'id', $fthpr->prjid) : "Not Available"; ?></td>
                            <td><?php echo $subprjname = !empty($fthpr->subprj_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fthpr->subprj_id) : "Not Available"; ?></td>
                            <td><?php echo getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fthpr->othrhead); ?></td>
                            <td><?php
                                  $othrhead = $fthpr->othrhead;
                                  $particular = $fthpr->prtclr;
                                  echo getpartynmFromotherhead($con, $othrhead,$particular);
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
$mpdf->Output('OtherDetails.pdf', 'D');
exit;
?>
