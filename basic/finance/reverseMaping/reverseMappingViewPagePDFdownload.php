<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


if (session_id() == "") {
    session_start();
}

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

$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['payrq']) && isset($_GET['allpay']) && isset($_GET['revmpId'])) {
    $payrqId = $_GET['payrq'];
    $allpayid = $_GET['allpay'];
    $revmpId_get = $_GET['revmpId'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}



$headtype = shownamefromidAlt($con, 'othrhead', 'fin_payment_request_others', "payreq_id='$payrqId'");
if ($headtype == '2') {
    $sub_table = 'prj_vendor';
    $columnNm = 'vendor_name';
    $toShow = 'Vendor Name';
    $toShow2 = 'Job Order No.';
} else if ($headtype == '1') {
    $sub_table = 'prj_supplier';
    $columnNm = 'supplier_name';
    $toShow = 'Supplier Name';
    $toShow2 = 'PO Number';
} else if ($headtype == '73') {
    $sub_table = 'prj_creditor';
    $columnNm = 'companynm';
    $toShow = 'Rent Vendor';
    $toShow2 = 'Rent EMI Code';
} else if ($headtype == '160') {
    $sub_table = 'prj_optr_master';
    $columnNm = 'operatorname';
    $toShow = 'Operator Name';
    $toShow2 = 'Operator EMI Code';
}


$vnqr = mysqli_query($con, " SELECT x.id AS allpayid, x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.payreq_dt, x.payreq_amt, x.current_aprvl_stage, x.payreq_status, y.id AS otherPayid, y.othrhead, y.prjid, y.subprj_id, y.prtclr, y.res_person, y.pfr_comp_time, y.attachments, y.reqmsg, a.organisation, b.pname, c.spname, d.fullname , e.subtypenm, f.$columnNm FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN $sub_table f ON (y.prtclr = f.id) LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id WHERE x.payreq_status = '1' AND y.othrhead='$headtype' AND x.id ='$allpayid'  AND x.pay_request_id = '$payrqId'");

$fthvndrs = mysqli_fetch_object($vnqr);

$organisation_id = $fthvndrs->organisation_id;
$payreq_by_id = $fthvndrs->payreq_by_id;
$pr_num = $fthvndrs->pr_num;
$payreq_dt = $fthvndrs->payreq_dt;
$created_on = date('d-m-Y', strtotime($payreq_dt));
$payreq_amt = $fthvndrs->payreq_amt;
$res_person = $fthvndrs->res_person;
$pfr_comp_time = $fthvndrs->pfr_comp_time;
$attachments = $fthvndrs->attachments;
$reqmsg = $fthvndrs->reqmsg;
$organisation = $fthvndrs->organisation;
if ($organisation == '') $organisation = 'Not Available';
$pname = $fthvndrs->pname;
$spname = $fthvndrs->spname;
$fullname = $fthvndrs->fullname;
$subtypenm = $fthvndrs->subtypenm;
$particularName = $fthvndrs->$columnNm;
$respersonName = shownamefromidAlt($con, "fullname", "mstr_emp", "id=$res_person");
$pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));

// fetching part end hear

$mpdf = new mPDF('c', 'A4', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader("<h2 align='center'> Reverse Mapping (" . $subtypenm . ") Other Payment Request </h2>");

$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();

$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);
?>
<style>
    /* Updated CSS without variables */
    table {
        width: 100%;
    }

    th {
        background-color: #f9f9f9;
    }

    h2,
    h4 {
        color: darkred;
        padding: 2px;
    }

    h3 {
        padding: 2px;
    }



    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    th {
        background-color: #d7d7d7;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <h3>Other Payment Request Details </h3>
            <table border="1" cellspacing="0" cellpadding="6" width="100%">
                <tr>
                    <td width="50%" valign="top">
                        <strong>Payment Request No.:</strong> <?php echo $pr_num; ?><br>
                        <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                        <strong>Request By:</strong> <?php echo $fullname; ?><br>
                        <strong>Created On:</strong> <?php echo $created_on; ?><br>
                        <strong>Organisation Name:</strong> <?php echo $organisation; ?><br>
                        <strong>Project Name:</strong> <?php echo $pname; ?><br>
                        <strong>Sub-Project Name:</strong> <?php echo $spname; ?><br>
                    </td>
                    <td width="50%" valign="top">
                        <strong>PFR Responsible Person:</strong> <?php echo $respersonName; ?><br>
                        <strong>PFR Completion Time:</strong> <?php echo $pfr_comp_time; ?><br>
                        <strong>Head Name:</strong> <?php echo $subtypenm; ?><br>
                        <strong>Particular Name:</strong> <?php echo $particularName; ?><br>
                    </td>
                </tr>
            </table>

            <h4>Other Payment Request Approval Trail</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: center;">
                        <th>Sl.NO</th>
                        <th>Stage Remark</th>
                        <th>Action By</th>
                        <th>Message/Instructions</th>
                        <th>Date</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payrqId' ORDER BY x.id ASC");
                    while ($getmsg = mysqli_fetch_object($msgqr)) {
                        $approveTime = $getmsg->created_on;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date('d-m-Y', strtotime($approveTime)); ?>
                        <tr style="text-align: center;">
                            <td><?php echo $i; ?></td>
                            <td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark : 'Not Available'; ?></td>
                            <td><?php echo $getmsg->fullname; ?></td>
                            <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                            <td><?php echo $newdate; ?></td>
                            <td><?php echo $newapproveTime; ?></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>


            <?php
            $sqlREvmap = mysqli_query($con, "SELECT x.id AS revmapId,x.payrqId,x.allpayid,x.otherPayid,x.isRequired,x.revmap_pr_num,x.payreq_amt,x.organisation_id,x.prjid,x.subprj_id,x.status,x.stageNo,x.createdBy,x.createdDt,x.othrhead,x.prtclrId,x.mapto_no,  d.fullname,f.$columnNm FROM `fin_reversMappingsp` x  LEFT JOIN $sub_table f ON (x.prtclrId = f.id) LEFT JOIN mstr_emp d ON x.createdBy = d.id WHERE x.id='$revmpId_get' AND  x.allpayid = '$allpayid' AND x.payrqId ='$payrqId'");
            if ($sqlREvmap) {
                $rowRevmap = mysqli_fetch_object($sqlREvmap);
                $revmapId = $rowRevmap->revmapId;
                $payrqId = $rowRevmap->payrqId;
                $allpayid = $rowRevmap->allpayid;
                $otherPayid = $rowRevmap->otherPayid;
                $revmap_pr_num = $rowRevmap->revmap_pr_num;
                $payreq_amt = $rowRevmap->payreq_amt;
                $organisation_id = $rowRevmap->organisation_id;
                $prjid = $rowRevmap->prjid;
                $subprj_id = $rowRevmap->subprj_id;
                $status = $rowRevmap->status;
                $stageNo = $rowRevmap->stageNo;
                $createdBy = $rowRevmap->createdBy;
                $createdDt = $rowRevmap->createdDt;
                $createdDt = date("d-m-Y H:i:s", strtotime($createdDt));
                $othrhead = $rowRevmap->othrhead;
                $particularNameRevmap = $fthvndrs->$columnNm;
                $prtclrId = $rowRevmap->prtclrId;
                $mapto_no = $rowRevmap->mapto_no;
                $fullname = $rowRevmap->fullname;
                $isRequired = $rowRevmap->isRequired;
            } ?>

            <h3> Reverse Mapping <?php if ($isRequired == '0') echo 'Not required' ?> Request Details</h3>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <tr style="background-color:rgb(105, 112, 92) !important; color: white !important; ">
                    <td style="font-weight: bold;">
                        Request No: <?php echo $revmap_pr_num; ?><br>
                        Created By: <?php echo $fullname; ?><br>
                        Created On: <?php echo $createdDt; ?>
                    </td>
                    <td style="font-weight: bold;">
                        Reverse Mapping <?php if ($isRequired == '0')  echo 'Not required'; ?> Amount: <?php echo $payreq_amt; ?><br>
                        <?php echo $toShow; ?>: <?php echo $particularName; ?><br>
                        <?php if ($isRequired == '0') { ?>
                            <strong style="color: #9d0202;"> Reason of Reverse mapping Not Required : </strong> <?php echo shownamefromidAlt($con, 'descp', 'fin_reversMappingsp_history', "revmapId='$revmapId' AND CreatedBy='$createdBy' AND status='0' ORDER BY id DESC LIMIT 1");; ?>
                        <?php } ?>
                    </td>
                </tr>
            </table>

            <?php if ($isRequired != '0') { ?>
                <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                    <thead>
                        <!-- Column headers -->
                        <tr style="background-color: #343a40; color: white; text-align: center;">
                            <th><?php echo $toShow2; ?></th>
                            <th><?php echo $toShow2; ?> Value</th>
                            <th>Total Paid</th>
                            <th>Total Inprocess</th>
                            <th>Balance</th>
                            <?php if ($headtype == '73' || $headtype == '160') { ?>
                                <th>Payment Type</th>
                            <?php } ?>
                            <th>Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sqlDetls = mysqli_query($con, "SELECT * FROM `fin_reversMapping_dtlsp` WHERE revmapId ='$revmpId_get'");
                        if ($sqlDetls) {
                            while ($rowRevmapdtls = mysqli_fetch_object($sqlDetls)) {
                                $mapto_no = $rowRevmapdtls->mapto_no;
                                $mapto_no_value = $rowRevmapdtls->mapto_no_value;
                                $mapto_no_totpaid_value = $rowRevmapdtls->mapto_no_totpaid_value;
                                $mapto_no_tot_inproces = $rowRevmapdtls->mapto_no_tot_inproces;
                                $mapto_no_Cl_blnc = $rowRevmapdtls->mapto_no_Cl_blnc;
                                $mapping_amount = $rowRevmapdtls->mapping_amount;
                                $rentEmiType = $rowRevmapdtls->rentEmiType;
                                $PaymentType = ($rentEmiType == '1') ? 'Full' : 'Partial'; ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $mapto_no; ?></td>
                                    <td style="text-align: center;"><?php echo $mapto_no_value; ?></td>
                                    <td style="text-align: center;"><?php echo $mapto_no_totpaid_value; ?></td>
                                    <td style="text-align: center;"><?php echo $mapto_no_tot_inproces; ?></td>
                                    <td style="text-align: center;"><?php echo $mapto_no_Cl_blnc; ?></td>
                                    <?php if ($headtype == '73' || $headtype == '160') { ?>
                                        <td style="text-align: center;"><?php echo $PaymentType; ?></td>
                                    <?php } ?>
                                    <td style="text-align: center;"><?php echo $mapping_amount; ?></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align: right; font-weight: bold; color: red;">Grand Total Mapping Amount</td>
                            <td style="font-weight: bold; color: red;"><?php echo $mapping_amount; ?></td>
                        </tr>
                    </tfoot>
                </table>
            <?php } ?>
            <h4>Reverse Mapping Approval Trail</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: center;">
                        <th>Sl.NO</th>
                        <th>Stage Remark</th>
                        <th>Action By</th>
                        <th>Message/Instructions</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_reversMappingsp_history` x, `mstr_emp` y WHERE x.`CreatedBy`=y.`id` AND x.`revmapId`='$revmapId' ORDER BY x.id ASC");
                    while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                        $approveTime = $row89->createdDt;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date('d-m-Y', strtotime($approveTime)); ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row89->remark ? $row89->remark : 'Not Available'; ?></td>
                            <td><?php echo $row89->fullname; ?></td>
                            <td><?php echo $row89->descp; ?></td>
                            <td><?php echo $newdate; ?></td>
                            <td><?php echo $newapproveTime; ?></td>
                            <td><?php echo $row89->ip_address; ?></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Short_Supply Supplier Invoice' . '.pdf', 'd');
exit();
?>