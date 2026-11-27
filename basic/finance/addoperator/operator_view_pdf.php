<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
include_once('operatorajax.php');
$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);  // L - landscape, P - portrait

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
   
</div>');
$mpdf->setFooter('{PAGENO}');
$sessionid = $_SESSION['ERP_SESS_ID'];
// if(isset($_GET['view_id']) && $_GET['view_id']!=""){
//     $rowid = base64_decode($_GET['view_id']); 
// }

if (isset($_GET['oprtr_id']) && $_GET['oprtr_id'] != "") {
    $optrid = base64_decode($_GET['oprtr_id']);
}
$con_datefomat = getdateformat($con); // D-M-Y
$query1 = "SELECT * FROM `prj_optr_master` WHERE status='1' AND operatorid='$optrid'";
$results1 = mysqli_query($con, $query1);
$num_rows1 = mysqli_num_rows($results1);
if ($num_rows1 > 0) {
    while ($arrOptrMaster = mysqli_fetch_object($results1)) {
        $operatorname = $arrOptrMaster->operatorname;
        $fathername = $arrOptrMaster->operatorfathername;
        $dob = date($con_datefomat, strtotime($arrOptrMaster->operatordob));
        $contactno = $arrOptrMaster->operatorcontact;
        $address = $arrOptrMaster->operatoraddrs;
        $message = $arrOptrMaster->operatormsg;
        $created_by = $arrOptrMaster->enteredby;
        $created_on = date($con_datefomat, strtotime($arrOptrMaster->createdon)) . " " . date('h:i:s', strtotime($arrOptrMaster->createdon));
    }
}
# Project Datas
$query2 = "SELECT * FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";

$results2 = mysqli_query($con, $query2);
$num_rows2 = mysqli_num_rows($results2);
if ($num_rows2 > 0) {
    while ($arrProjectMaster = mysqli_fetch_object($results2)) {
        $query3 = mysqli_query($con, "SELECT id FROM `prj_order_add` WHERE id='$arrProjectMaster->habitatid'");
        $habitat_id = mysqli_fetch_object($query3);
        $org = getDtls($con, 'organisation', 'prj_organisation', 'id', $arrProjectMaster->orgid);
        $projname = getDtls($con, 'pname', 'prj_project', 'id', $arrProjectMaster->prjid);
        $subprojname = getDtls($con, 'spname', 'prj_subproject', 'id', $arrProjectMaster->subprjid);
        $statename = getDtls($con, 'sname', 'prj_state', 'id', $arrProjectMaster->stateid);
        $districtname = getDtls($con, 'distname', 'prj_district', 'id', $arrProjectMaster->distid);
        $blockname = getDtls($con, 'blockname', 'prj_block', 'id', $arrProjectMaster->blockid);
        $gpname = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $arrProjectMaster->gpid);
        $villagename = getDtls($con, 'villagename', 'prj_village', 'id', $arrProjectMaster->villageid);
        $habitatname = getHabitatName($habitat_id->id, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid);
        //for Total Unit Assign & Available
        $unitdata = getTotalUnitAssignAvailable($con, $arrProjectMaster->prjid, $arrProjectMaster->subprjid, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid, $arrProjectMaster->gpid, $arrProjectMaster->villageid, $arrProjectMaster->habitatid);


        $unit = $arrProjectMaster->unitid;
        $unithandover = $arrProjectMaster->unithandover;
        $unitassigned = $arrProjectMaster->unitassigned;
        $agreementdoc = $arrProjectMaster->agrmnt;
        $fromdate = date($con_datefomat, strtotime($arrProjectMaster->fromdate));
        $todate = date($con_datefomat, strtotime($arrProjectMaster->todate));
    }
}
# Bank Datas
$query3 = "SELECT * FROM `prj_optr_bankdetails` WHERE optrid='$optrid'";
$results3 = mysqli_query($con, $query3);
$num_rows3 = mysqli_num_rows($results3);
if ($num_rows3 > 0) {
    while ($arrBankMaster = mysqli_fetch_object($results3)) {
        $subtypes = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $arrBankMaster->subtype);
        $acctype = $arrBankMaster->accunt_type;
        $banknm = $arrBankMaster->bankname;
        $branchnm = $arrBankMaster->branchnam;
        $paymode = $arrBankMaster->paymentmode;
        $aadharno = base64_decode($arrBankMaster->aadharno);
        $panno = base64_decode($arrBankMaster->pan);
        $bankname = $arrBankMaster->bankname;
        $accntno = base64_decode($arrBankMaster->bankaccntno);
        $bankifsc = $arrBankMaster->bankifsc;
        $benefname = $arrBankMaster->beneficiaryname;
        $relationship = $arrBankMaster->relationship;
        $attachmentdoc = $arrBankMaster->attachment;
        $bankdtlsattachmentdoc = $arrBankMaster->bankdetails_attach;
        $bhimscrnshotattachmentdoc = $arrBankMaster->bhimscrnshot_attch;
    }
}
?>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <!--Basic Details-->
            <table>
                <thead class="bg-dark">
                    <tr>
                        <th colspan='9' class="text-center headclr">Operator Details View</th>
                    </tr>
                    <tr>
                        <th colspan='8' class="text-center clr">Basic Information</th>
                    </tr>
                    <tr style="background-color: #e9ecef;">
                        <th>Operator Name</th>
                        <th>Father's Name</th>
                        <th>Date of Birth</th>
                        <th>Contact No</th>
                        <th>Permanent Address</th>
                        <th>Message</th>
                        <th>Created By</th>
                        <th>Cretaed On</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $operatorname; ?></td>
                        <td><?php echo $fathername; ?></td>
                        <td><?php echo $dob; ?></td>
                        <td><?php echo $contactno; ?></td>
                        <td><?php echo $address; ?></td>
                        <td><?php echo $message; ?></td>
                        <td><?php echo getemployeedetails($con, $created_by); ?></td>
                        <td><?php echo $created_on; ?></td>
                    </tr>
                </tbody>
            </table>

            <table>
                <thead class="bg-dark">
                    <tr>
                        <th colspan='14' class="text-center clr">Professional Information</th>
                    </tr>
                    <tr style="background-color: #e9ecef;">
                        <th>Organisation</th>
                        <th>Project Name</th>
                        <th>Sub Project</th>
                        <th>State </th>
                        <th>District </th>
                        <th>Block </th>
                        <th>GP </th>
                        <th>Village </th>
                        <th>Habitat </th>
                        <th>Unit </th>
                        <td>Unit Handover</td>
                        <td>Unit Assigned</td>
                        <td>Total Unit Assigned</td>
                        <td>Unit Available</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $org; ?></td>
                        <td><?php echo $projname; ?></td>
                        <td><?php echo $subprojname; ?></td>
                        <td><?php echo $statename; ?></td>
                        <td><?php echo $districtname; ?></td>
                        <td><?php echo $blockname; ?></td>
                        <td><?php echo $gpname; ?></td>
                        <td><?php echo $villagename; ?></td>
                        <td><?php echo $habitatname; ?></td>
                        <td><?php echo $unit; ?></td>
                        <td><?php echo $unithandover; ?></td>
                        <td><?php echo $unitassigned; ?> </td>
                        <td><?php echo $unitdata['totalUnitassgn']; ?></td>
                        <td><?php echo $unitdata['totalUnitavlble']; ?> </td>
                    </tr>
                </tbody>
            </table>

            <table>
                <thead class="bg-dark">
                    <tr>
                        <th colspan='5' class="text-center clr">Other Information</th>
                    </tr>
                    <tr style="background-color: #e9ecef;">
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Payment Mode</th>
                        <th>Aadhar No</th>
                        <th>PAN </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $fromdate; ?></td>
                        <td><?php echo $todate; ?></td>
                        <td><?php echo $paymode; ?></td>
                        <td><?php echo $aadharno; ?></td>
                        <td><?php echo $panno; ?></td>
                    </tr>
                </tbody>
            </table>

            <table>
                <thead class="bg-dark">
                    <tr>
                        <th colspan='8' class="text-center clr">Bank Details Information</th>
                    </tr>
                    <tr style="background-color: #e9ecef;">
                        <th>SubTypes</th>
                        <th>Benificiary Name</th>
                        <th>Account Type</th>
                        <th>Bank A/C</th>
                        <th>Bank Name </th>
                        <th>Branch Name</th>
                        <th><?php if ($acctype == 'Domestic') { ?>IFSC : <?php } else { ?>SWIFT CODE:<?php } ?></th>
                        <th>Relationship</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $subtypes; ?></td>
                        <td><?php echo $benefname; ?></td>
                        <td><?php echo $acctype; ?></td>
                        <td><?php echo $accntno; ?></td>
                        <td><?php echo $banknm; ?></td>
                        <td><?php echo $branchnm; ?></td>
                        <td><?php echo $bankifsc; ?></td>
                        <td><?php echo $relationship; ?></td>
                    </tr>
                </tbody>
            </table>

            <table>
                <tr>
                    <th colspan='5' class="text-center clr">Payment Details</th>
                </tr>
                <thead>
                    <tr>
                        <th>Sl</th>
                        <th>Payments for the Month</th>
                        <th>Payment Rate</th>
                        <th>Payment Status</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <?php
                $sqlfordate = "SELECT prjid, subprjid, fromdate, todate FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";
                $paydates = mysqli_query($con, $sqlfordate);
                $totalrows = mysqli_num_rows($paydates);
                if ($totalrows > 0) {
                    $paystartdate = mysqli_fetch_object($paydates);

                    $projectid = $paystartdate->prjid;
                    $subprojectid = $paystartdate->subprjid;

                    $fromdate = $paystartdate->fromdate;
                    $todate = $paystartdate->todate;

                    $ts1 = strtotime($fromdate);
                    $ts2 = strtotime($todate);

                    $year1 = date('Y', $ts1);
                    $year2 = date('Y', $ts2);

                    $month1 = date('m', $ts1);
                    $month2 = date('m', $ts2);

                    $totalmonths = (($year2 - $year1) * 12) + ($month2 - $month1);
                }
                $optr_rate = "";

                $sql2 = "SELECT optrrate FROM `prj_optr_rate` WHERE operatorid='$optrid' AND projectid='$projectid' AND subprojectid='$subprojectid' AND status='1'";

                $fetchrate2 = mysqli_query($con, $sql2);
                $total2 = mysqli_num_rows($fetchrate2);
                if ($total2 == 1) {
                    $optrratedate2 = mysqli_fetch_object($fetchrate2);
                    $optr_rate = $optrratedate2->optrrate;
                    $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
                    $allpaymntdate = optrPaymentDate($optrid);
                } else {
                    $optr_rate = 0;
                    $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
                    if ($totpaidmonth == "" || $totpaidmonth == null || $totpaidmonth == 0) {
                        $totpaidmonth = 0;
                    }
                } ?>
                <tbody>
                    <?php
                    $nextmonth = "";
                    $month = array('01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dec');
                    for ($i = 1; $i <= $totalmonths + 1; $i++) { ?>
                        <tr style="font-weight:bold;" class="text-primary">
                            <td><?php echo $i; ?></td>

                            <td>
                                <?php
                                if ($i == 1) {
                                    $PaymentMonth = $fromdate;
                                    $formateddate = explode("-", $fromdate);
                                    $yearname = $formateddate[0];
                                    $monthname = $month[$formateddate[1]];
                                }
                                if ($i != 1) {
                                    $PaymentMonth = date('Y-m-d', strtotime('+1 month', strtotime($nextmonth)));
                                    $formateddate = explode("-", $PaymentMonth);
                                    $yearname = $formateddate[0];
                                    $monthname = $month[$formateddate[1]];
                                }
                                echo $monthname . "-" . $yearname;
                                ?>
                            </td>

                            <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $optr_rate; ?></td>

                            <td>
                                <?php
                                if ($totpaidmonth > 0) {
                                    for ($j = 1; $j <= $totpaidmonth; $j++) {
                                        if ($i == $j) {
                                            echo "<span style='color:#3fe13f; font-weight:bold'> PAID </span>";
                                        }
                                    }
                                } ?>
                            </td>

                            <td>
                                <?php
                                if ($totpaidmonth > 0 && $i <= $totpaidmonth) {
                                    foreach ($allpaymntdate[$i - 1] as $datas) {
                                        echo $paymentDate = $datas;
                                    }
                                } ?>
                            </td>
                        </tr>
                    <?php
                        $nextmonth = $PaymentMonth;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}
/* Common Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px; /* Space between tables */
    }

    table th, table td {
        border: 1px solid #dee2e6;
        text-align: center;
        padding: 10px;
    }

    table th.clr{
        background-color: #e9ecef;
    }
    table th.headclr{
        background-color: #9aa7b5;
    }

    /* Light Gray Background for Specific Rows */
    tr[style="background-color: #e9ecef;"] th {
        background-color: #e9ecef;
        color: #333;
    }

    /* Center Text for Header Rows */
    th[colspan="6"].text-center {
        text-align: center;
        background-color: #495057;
        color: white;
        font-size: 1.1em;
    }

    /* Set Equal Heights */
    td {
        vertical-align: middle;
    }

    /* Add Space Between Tables */
    table + table {
        margin-top: 20px;
    }</style>';
$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Operator Details.pdf', 'D');
exit;
?>