<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "LC_Assignment_" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

$lcnumid = $_GET['lcnumid'];
$ids     = $_GET['id'];

// ── Main LC + Assignment header data ────────────────────────────────────────
$query = mysqli_query($con,
    "SELECT a.*, b.`lcnum`, b.`orgid`, b.`amnt`, b.`issudt`, b.`issuebank`, b.`limits_type`,
            c.`organisation`,
            d.`fin_lclimit_id`, d.`limits`, d.`account_no`, d.`fin_bankacc_id`, d.`sanc_id_name`,
            e.`sanc_id`, e.`fin_inst_type`, e.`bank_nbfc_id`,
            f.`supplier_name`
     FROM `fin_lcasgn` a
     LEFT JOIN `fin_lce`              b ON a.`lcnumid`         = b.`id`
     LEFT JOIN `prj_organisation`     c ON b.`orgid`           = c.`id`
     LEFT JOIN `lclimitentry_type`    d ON (b.`issuebank`      = d.`fin_lclimit_id` AND b.`limits_type` = d.`limits`)
     LEFT JOIN `fin_loan_sanction`    e ON d.`sanc_id_name`    = e.`sanc_id`
     LEFT JOIN `prj_supplier`         f ON b.`partyid`         = f.`id`
     WHERE e.`finaldd_status`='1'
       AND a.`lcnumid` = '$lcnumid'
       AND a.`id`      = '$ids'
     ORDER BY a.`id` DESC");

$fd = mysqli_fetch_object($query);

// Bank / NBFC name
if ($fd->fin_inst_type == 'NBFC/Others') {
    $r = mysqli_fetch_object(mysqli_query($con,
        "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=" . $fd->bank_nbfc_id . " AND `status`='1'"));
    $institutename = $r->nbfcname;
}
if ($fd->fin_inst_type == 'Bank') {
    $r = mysqli_fetch_object(mysqli_query($con,
        "SELECT bankname FROM `fin_bankname` WHERE `id`=" . $fd->bank_nbfc_id));
    $institutename = $r->bankname;
}

// Account number
if ($fd->account_no != '') {
    $account_no = $fd->account_no;
} else {
    $r2 = mysqli_fetch_object(mysqli_query($con,
        "SELECT accnm, accntnum FROM `fin_bankaccount`
         WHERE orgid='" . $fd->orgid . "' AND id='" . $fd->fin_bankacc_id . "' AND `status`='1'
         ORDER BY `accnm` ASC"));
    $account_no = $r2->accntnum . "(" . $r2->accnm . ")";
}

// Date formatting helper (reuse the DB format setting)
function fmtDate($con, $dateStr) {
    if (empty($dateStr) || $dateStr == '0000-00-00') return 'N/A';
    $fmt = getdateformat($con);
    return date($fmt, strtotime($dateStr));
}
?>
<html>
<head><meta charset="UTF-8"></head>
<body>
<table border="1" cellpadding="4" cellspacing="0"
       style="border-collapse:collapse; font-family:Arial; font-size:12px;" width="100%">

    <!-- Title -->
    <tr>
        <th colspan="10"
            style="background-color:#2c3e50; color:#fff; font-size:14px; text-align:center; padding:8px;">
            LC Assignment – View Details
        </th>
    </tr>

    <!-- Header fields -->
    <tr>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">Bank Name</td>
        <td colspan="3"><?php echo htmlspecialchars($institutename); ?></td>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">Account Number</td>
        <td colspan="3"><?php echo htmlspecialchars($account_no); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">LC Number</td>
        <td colspan="3"><?php echo htmlspecialchars($fd->lcnum); ?></td>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">Loan Type</td>
        <td colspan="3"><?php echo htmlspecialchars($fd->limits); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">LC Entry Amount (₹)</td>
        <td colspan="3">
            <?php echo number_format($fd->amnt, 2); ?>
            <span style="color:red; font-size:10px;">
                (<?php echo convertToIndianCurrency($fd->amnt); ?> Only)
            </span>
        </td>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">LC Date</td>
        <td colspan="3"><?php echo fmtDate($con, $fd->issudt); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">Supplier</td>
        <td colspan="3"><?php echo htmlspecialchars($fd->supplier_name); ?></td>
        <td colspan="2" style="font-weight:bold; background:#f2f2f2;">Organisation</td>
        <td colspan="3"><?php echo htmlspecialchars($fd->organisation); ?></td>
    </tr>

    <!-- Spacer -->
    <tr><td colspan="10" style="padding:4px;"></td></tr>

    <!-- Invoice Details heading -->
    <tr>
        <th colspan="10"
            style="background-color:#2c3e50; color:#fff; text-align:center; padding:6px;">
            Invoice Details
        </th>
    </tr>

    <!-- Invoice table header -->
    <tr style="background-color:#4a6fa5; color:#fff; text-align:center; font-weight:bold;">
        <td>Sl No.</td>
        <td>Invoice Number (PO No.)</td>
        <td>LC Discount No.</td>
        <td>PO No.</td>
        <td>PO Amount (₹)</td>
        <td>Invoice Amount (₹)</td>
        <td>Invoice Date</td>
        <td>Request Amount (₹)</td>
        <td>Entered On</td>
        <td>Created By</td>
    </tr>

    <?php
    $sqlquery = mysqli_query($con,
        "SELECT x.*, y.`lcnumid`, y.`created_on`, y.`created_by`, z.`fullname`,
                y.`aprv_status` AS asgn_sts
         FROM `fin_lcasgn_dtls` AS x
         LEFT JOIN `fin_lcasgn`  AS y ON x.`lcasgnid` = y.`id`
         LEFT JOIN `mstr_emp`    AS z ON y.`created_by` = z.`id`
         WHERE y.`lcnumid` = '$lcnumid'
           AND x.`lcasgnid` = '$ids'
         ORDER BY x.`id` DESC");

    $sl       = 1;
    $ttlreq   = 0;

    if (mysqli_num_rows($sqlquery) > 0) {
        while ($data = mysqli_fetch_object($sqlquery)) {

            // Invoice / PO lookup
            $inv = mysqli_fetch_object(mysqli_query($con,
                "SELECT Prj_dis.id, invS.po_no, invS.challan_no AS inv_no,
                        IPM.unique_id, Prj_dis.invc_dte
                 FROM prj_dispatch_initial_po_material AS IPM
                 INNER JOIN prj_dispatch           AS Prj_dis ON IPM.unique_id   = Prj_dis.unique_id
                 INNER JOIN prj_mrn                mrn        ON mrn.unique_id   = IPM.unique_id
                 LEFT  JOIN fin_inv_proc_supplier  invS       ON invS.mrnid      = mrn.id
                 LEFT  JOIN fin_lcasgn_dtls        AS lcasgn  ON Prj_dis.inv_no  = lcasgn.invcno
                                                              AND IPM.unique_id   = lcasgn.PO_uniq_id
                 WHERE IPM.unique_id   = '" . $data->PO_uniq_id . "'
                   AND Prj_dis.id      = '" . $data->prj_dispatch_id . "'"));

            // LC Discount number
            $lcdiscnt = mysqli_fetch_object(mysqli_query($con,
                "SELECT a.lcd_uniqueId
                 FROM `fin_lc_discunt` a
                 INNER JOIN fin_lc_discunt_invcdtls b ON a.id = b.lc_discunt_id
                 WHERE a.`lc_no_id`    = '" . $data->lcnumid . "'
                   AND b.`invcamnt`    = '" . $data->invcamnt . "'
                   AND a.aproval_status = '1'"));

            $lcd_no = ($data->asgn_sts == '2') ? $lcdiscnt->lcd_uniqueId : '-- NA --';

            $ttlreq += floatval($data->invcamnt);
            ?>
            <tr style="text-align:center;">
                <td><?php echo $sl++; ?></td>
                <td>
                    <?php echo htmlspecialchars($inv->inv_no); ?>
                    <br><span style="color:blue;">(<?php echo htmlspecialchars($inv->po_no); ?>)</span>
                </td>
                <td><?php echo htmlspecialchars($lcd_no); ?></td>
                <td><?php echo htmlspecialchars($data->po_no); ?></td>
                <td><?php echo number_format($data->po_amnt, 2); ?></td>
                <td>
                    <?php echo number_format($data->invoice_amnt, 2); ?>
                    <br><span style="color:red; font-size:10px;">
                        (<?php echo convertToIndianCurrency($data->invoice_amnt); ?> Only)
                    </span>
                </td>
                <td><?php echo fmtDate($con, $inv->invc_dte); ?></td>
                <td>
                    <?php echo number_format($data->invcamnt, 2); ?>
                    <br><span style="color:red; font-size:10px;">
                        (<?php echo convertToIndianCurrency($data->invcamnt); ?> Only)
                    </span>
                </td>
                <td><?php echo htmlspecialchars($data->created_on); ?></td>
                <td><?php echo htmlspecialchars($data->fullname); ?></td>
            </tr>
            <?php
        }

        // Total row
        ?>
        <tr style="font-weight:bold; background-color:#f2f2f2; text-align:center;">
            <td colspan="7" style="text-align:right;">Total Request Amount:</td>
            <td colspan="3">
                ₹ <?php echo number_format($ttlreq, 2); ?>
                <span style="color:red; font-size:10px;">
                    (<?php echo convertToIndianCurrency($ttlreq); ?> Only)
                </span>
            </td>
        </tr>
        <?php
    } else { ?>
        <tr>
            <td colspan="10" style="text-align:center; color:red;">No Records Found</td>
        </tr>
    <?php } ?>

    <!-- Spacer -->
    <tr><td colspan="10" style="padding:4px;"></td></tr>

    <!-- Approval Trail -->
    <?php
    $fdhistry = mysqli_query($con,
        "SELECT * FROM `fin_lcasgn_aprv` WHERE `fin_lcasgn_id` = '$ids' ORDER BY `id` ASC");

    if (mysqli_num_rows($fdhistry) > 0) { ?>
        <tr>
            <th colspan="10"
                style="background-color:#2c3e50; color:#fff; text-align:center; padding:6px;">
                Approval Trail
            </th>
        </tr>
        <tr style="background-color:#4a6fa5; color:#fff; font-weight:bold; text-align:center;">
            <td>Sl. No.</td>
            <td colspan="2">Status</td>
            <td colspan="2">Action By</td>
            <td colspan="2">Message</td>
            <td colspan="2">Date &amp; Time</td>
            <td>IP Address</td>
        </tr>
        <?php
        $i = 1;
        while ($row = mysqli_fetch_object($fdhistry)) {
            $emp = mysqli_fetch_object(mysqli_query($con,
                "SELECT fullname FROM mstr_emp WHERE id = " . intval($row->aprver_id)));

            $created_on  = $row->update_on;
            $fmt         = getdateformat($con);
            $dt_fmt      = date($fmt, strtotime($created_on));
            $time_part   = explode(" ", $created_on)[1] ?? '';
            ?>
            <tr style="text-align:center;">
                <td><?php echo $i++; ?></td>
                <td colspan="2"><?php echo $row->remark ?: 'Not Available'; ?></td>
                <td colspan="2"><?php echo htmlspecialchars($emp->fullname); ?></td>
                <td colspan="2"><?php echo $row->msg ?: 'Not Available'; ?></td>
                <td colspan="2"><?php echo $dt_fmt . ' ' . $time_part; ?></td>
                <td><?php echo $row->ip_address ?: 'Not Available'; ?></td>
            </tr>
        <?php } ?>
    <?php } ?>

</table>
</body>
</html>