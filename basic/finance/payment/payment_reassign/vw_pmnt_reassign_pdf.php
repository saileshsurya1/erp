<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('<div style="text-align: center; font-weight: 600;"><h2 colspan="16" align="center">View Reassign Payment Request</h2></div>');
$mpdf->setFooter('{PAGENO}');

$id = $_GET['id'];

$result1 = mysqli_query($con, "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`id`= '$id'");

$html = '';

while ($fetch = mysqli_fetch_object($result1)) {
    ob_start();

    $dts = $fetch->created_on;
    $datefomat = getdateformat($con); //D-M-Y
    $dtsl = date($datefomat, strtotime($dts));
    $dtntm = explode(" ", $dts);

    $apprvdt = $fetch->apprvd_dt;
    $datefomat = getdateformat($con); //D-M-Y
    $dtt = date($datefomat, strtotime($apprvdt));
    $dtntm1 = explode(" ", $apprvdt);

    $assgndt = $fetch->assgn_dt;
    $datefomat = getdateformat($con); //D-M-Y
    $assign_dt = date($datefomat, strtotime($assgndt));

    $paydt = $fetch->payreq_dt;
    $datefomat = getdateformat($con); //D-M-Y
    $payrq_dt = date($datefomat, strtotime($paydt));

    $req_amt_words = 'INR' . $fetch->reqst_amnt . ' (' . convertToIndianCurrency((float)preg_replace("/[^0-9.]/", "", $fetch->reqst_amnt)) . ' Only /-)';
    $asg_amt_words = 'INR' . $fetch->assgn_amnt . ' (' . convertToIndianCurrency((float)preg_replace("/[^0-9.]/", "", $fetch->assgn_amnt)) . ' Only /-)';

    $request_to = 'Not Available';
    if ($fetch->request_for == 'Supplier') $request_to = $fetch->supplier_name;
    elseif ($fetch->request_for == 'Vendor') $request_to = $fetch->vendor_name;
    elseif ($fetch->request_for == 'Transporter') $request_to = $fetch->transport_name;
    elseif (!empty($fetch->companynm)) $request_to = $fetch->companynm;

?>
    <div class="panel">
    <div class="panel-heading">Basic Details</div>
    <table class="panel-body">
            <tr>
                <td style="padding:6px 8px;"><strong>Request Date:</strong> <?php echo $dtsl . " " . $dtntm[1] ?></td>
                <td style="padding:6px 8px;"><strong>Employee Code:</strong> <?php echo $fetch->emp_code ?></td>
                <td style="padding:6px 8px;"><strong>Payment Request For:</strong> <?php echo $fetch->request_for ?></td>
            </tr>
            <tr>
                <td style="padding:6px 8px;"><strong>Request Number:</strong> <?php echo $fetch->request_no ?></td>
                <td style="padding:6px 8px;"><strong>Request To:</strong> <?php echo $request_to ?></td>
                <td style="padding:6px 8px;"><strong>Request Amount (In Words):</strong> <?php echo $req_amt_words ?></td>
            </tr>
            <tr>
                <td style="padding:6px 8px;"><strong>Project Name:</strong> <?php echo $fetch->pname ?></td>
                <td style="padding:6px 8px;"><strong>Sub Project Name:</strong> <?php echo $fetch->spname ?></td>
                <td style="padding:6px 8px;"><strong>Organization Name:</strong> <?php echo $fetch->organisation ?></td>
            </tr>
            <tr>
                <td style="padding:6px 8px;"><strong>Order Number:</strong> <?php echo $fetch->order_num ?></td>
                <td style="padding:6px 8px;"><strong>Assign Date:</strong> <?php echo $assign_dt ?></td>
                <td style="padding:6px 8px;"><strong>Bank Account Name:</strong> <?php echo $fetch->accnm ?></td>
            </tr>
            <tr>
                <td style="padding:6px 8px;"><strong>Assign Amount:</strong> <?php echo $asg_amt_words ?></td>
                <td style="padding:6px 8px;"><strong>Created By:</strong> <?php echo getAllemployeedetails($con, $fetch->request_by, true) ?></td>
                <td style="padding:6px 8px;"><strong>Created On:</strong> <?php echo $payrq_dt ?></td>
            </tr>
            <tr>
                <td style="padding:6px 8px;"><strong>Message:</strong> <?php echo $fetch->message ?></td>
            </tr>
        </table>
    </div>
<?php

    $html .= ob_get_clean();
}

$prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname  FROM `fin_payment_reassgn_hstry_dtls` x INNER JOIN `mstr_emp` y ON x.`approve_by`= y.`id` WHERE x.`payment_id` = " . $id . " ORDER BY x.`id` DESC");

if (mysqli_num_rows($prtyhistry) > 0) {
    ob_start();
?>
    <div class="dtls_hdng">Approval Trail</div>
<table class="approval-trail">
    <thead>
            <tr>
                <th width="5%">Sl.No</th>
                <th width="15%">Stage Remark</th>
                <th width="25%">Action By</th>
                <th width="15%">Message</th>
                <th width="20%">Date & Time</th>
                <th width="20%">IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $i = 1;
            while ($row = mysqli_fetch_object($prtyhistry)) {
                $apprvdt = $row->created_on;
                $datefomat = getdateformat($con);
                $dtt = date($datefomat, strtotime($apprvdt));
                $dtntm1 = explode(" ", $apprvdt);

            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row->remarks; ?></td>
                    <td><?php echo getAllemployeedetails($con, $row->approve_by, true); ?></td>
                    <td><?php echo $row->message; ?></td>
                    <td><?php echo $dtt . " " . $dtntm1[1]; ?></td>
                    <td><?php echo $row->ip_address; ?></td>
                </tr>
            <?php
            }

            ?>
        </tbody>
    </table>
<?php
    $html .= ob_get_clean();
}

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    .panel { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
    .panel-heading { background: #f2f2f2; padding: 5px; font-weight: bold; }
    .panel-body { font-size: 12px; }
    .row div { margin-bottom: 6px; }
    .dtls_hdng{ background:#f1f1f1; padding:8px; font-weight:bold; font-size:14px; }
    .approval-trail td {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: center;   /* 👈 center align all data */
        vertical-align: middle;
    }
    
    .approval-trail th {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: center;   /* 👈 headings also centered */
        background: #eee;
    }
    
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('View Reassign Payment Request.pdf', 'D');
exit;
