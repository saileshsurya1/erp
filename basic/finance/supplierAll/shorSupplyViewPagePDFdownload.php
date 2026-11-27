<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

$parentMRNid = isset($_GET['parentMRN']) ? $_GET['parentMRN'] : '';
if (isset($_GET['smrn'])) {
    $smrnID = $_GET['smrn'];
    $shmrnCrDate = '';
    $sqlsmrn = mysqli_query($con, "SELECT * FROM prj_smrn WHERE id='$smrnID'");
    while ($row3 = mysqli_fetch_object($sqlsmrn)) {
        $shmrnCrDate = date('d-m-Y', strtotime($row3->created_on));
    }

    // Fetch Parent Invoice Details
    $invQueryDt = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `mrnid`='$parentMRNid'");
    $invFetch = mysqli_fetch_object($invQueryDt);
    if ($invFetch) {
        $mymrn = $invFetch->mrnid;
        $ParentMRNsInvId = $invFetch->id;
        $org_id = $invFetch->org_id;
        $po_no = $invFetch->po_no;
        $userdt = $invFetch->created_on;
        $suplr_id = $invFetch->suplr_id;
        $Mainchallan_dt = $invFetch->challan_dt;
        $Mainchallan_dt = date('d-m-Y', strtotime($Mainchallan_dt));
        $Maindispatch_dt = $invFetch->challan_dt;
        $Maindispatch_dt = date('d-m-Y', strtotime($Maindispatch_dt));
        $challan_no = $invFetch->challan_no;
        $dispatch_dt = $invFetch->dispatch_dt;
        $is_tcs = $invFetch->is_tcs;
        $subtypes = $invFetch->subtypes;
        $tcstot = $invFetch->tcstot;
        $tcsprcnt = $invFetch->tcsprcnt;
        $mrn_attachment = $invFetch->voucher_doc;
    }
    // Fetch short supply Invoice Details
    $invQueryDt2 = mysqli_query($con, "SELECT  x.suplr_inv_id, x.smrn_id, x.id, x.totinvoiceAmnt, x.invNo, x.suplr_id, x.org_id, x.prj_id, x.sprj_id, x.smrn_dt, x.challan_dt, x.created_by, x.created_dt, x.status, x.stageNo,  x.is_tcs,x.tcs_types, x.tcs_prcnt, x.tcs_amount, a.organisation, b.pname, c.spname, d.fullname, e.supplier_name FROM `fin_inv_proc_supplier_SHMRN` x LEFT JOIN prj_organisation a ON (x.org_id = a.id) LEFT JOIN prj_project b ON (x.prj_id = b.id) LEFT JOIN prj_subproject c ON (x.sprj_id = c.id) LEFT JOIN prj_supplier e ON (x.suplr_id = e.id) LEFT JOIN mstr_emp d ON (x.created_by = d.id)  WHERE x.smrn_id = '$smrnID'");
    $invFetch2 = mysqli_fetch_object($invQueryDt2);
    if ($invFetch2) {
        $ShupplyInvid = $invFetch2->id;
        $invNo = $invFetch2->invNo;
        $suplr_id = $invFetch2->suplr_id;
        $org_idSHMRN = $invFetch2->org_id;
        $prj_id = $invFetch2->prj_id;
        $sprj_id = $invFetch2->sprj_id;
        $smrn_dt = $invFetch2->smrn_dt;
        $smrn_dt = date('d-m-Y', strtotime($smrn_dt));
        $challan_dt = $invFetch2->challan_dt;
        $challan_dt = date('d-m-Y', strtotime($challan_dt));
        $status = $invFetch2->status;
        $stageNo = $invFetch2->stageNo;
        $created_by = $invFetch2->created_by;
        $totinvoiceAmnt = $invFetch2->totinvoiceAmnt;
        $organisation = $invFetch2->organisation;
        $pname = $invFetch2->pname;
        $spname = $invFetch2->spname;
        $supplier_name = $invFetch2->supplier_name;
        $is_tcsShsupply = $invFetch2->is_tcs;
        $tcs_typesShsupply = $invFetch2->tcs_types;
        $tcs_prcntShsupply = $invFetch2->tcs_prcnt;
        $tcs_amountShsupply = $invFetch2->tcs_amount ? $invFetch2->tcs_amount : 0;
        $supl_gst = $suplr_addr = "";
        $qry0 = mysqli_query($con, "SELECT sup_tin_no, supplier_address FROM prj_supplier WHERE id='$suplr_id'");
        $qry0res = mysqli_fetch_object($qry0);
        if ($qry0res) {
            $supl_gst = $qry0res->sup_tin_no;
            $suplr_addr = $qry0res->supplier_address;
        }
    }

    // Fetch MRN Details
    $query = "SELECT  a.`unique_id` FROM `prj_mrn` x JOIN `prj_dispatch` a ON x.`inv_no` = a.`inv_no` WHERE x.`status` = '1' AND x.`id` = '$mymrn'";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $fet = mysqli_fetch_object($result);
    if ($fet) {
        $unique_id = $fet->unique_id; // transit referance number : as per the manage mrn view page 
    }

    $po_array = array();
    $po_qry = mysqli_query($con, "SELECT DISTINCT( y.`ref_po_no`) AS ref_po_no FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$challan_no' AND x.`suplr_name_id` = '$suplr_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
    while ($ft_po = mysqli_fetch_object($po_qry)) {
        $po_array[] = trim($ft_po->ref_po_no);
    }
    $po_string = trim(implode(",", $po_array));
    $pos_no = isset($po_array[0]) ? $po_array[0] : "";

    $org_gst = $addrs_1 = $addrs_2 = $addrs_3 = "";

    $gstQuery = "SELECT y.gst_no as org_gst, y.addrs_1, y.addrs_2, y.addrs_3 FROM prj_po_order x JOIN pur_address y ON x.bill_addrss_id = y.id WHERE x.po_no = '$po_no'";

    $gstt = mysqli_query($con, $gstQuery);
    $fe = mysqli_fetch_object($gstt);
    if ($fe) {
        $org_gst = $fe->org_gst;
        $addrs_1 = $fe->addrs_1;
        $addrs_2 = $fe->addrs_2;
        $addrs_3 = $fe->addrs_3;
    }

    $fulladdr = trim("$addrs_1, $addrs_2, $addrs_3");
}

$mpdf = new mPDF('c', 'A4-L', 7, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Short Supply MRN Supplier Invoice</h2>');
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

            <table border="1" cellspacing="0" cellpadding="6" width="100%">
                <tr>
                    <td width="50%" valign="top">
                        <strong>Main Invoice No.:</strong> <?php echo $challan_no; ?><br>
                        <strong>Invoice Date:</strong> <?php echo $challan_dt; ?><br>
                        <strong>Supplier Name:</strong> <?php echo $supplier_name; ?><br>
                        <strong>Supplier Address:</strong> <?php echo $suplr_addr; ?><br>
                        <strong>Supplier GST No.:</strong> <?php echo $supl_gst; ?><br>
                        <strong>Project Name:</strong> <?php echo $pname; ?><br>
                        <strong>Sub-Project Name:</strong> <?php echo $spname; ?><br>
                    </td>
                    <td width="50%" valign="top">
                        <strong>Organisation Name:</strong> <?php echo $organisation; ?><br>
                        <strong>Organisation Address:</strong> <?php echo $fulladdr; ?><br>
                        <strong>Organisation GST No.:</strong> <?php echo $org_gst; ?><br>
                        <strong>Transit Reference No.:</strong> <?php echo $unique_id; ?><br>
                        <strong>Main MRN Date:</strong> <?php echo $Mainchallan_dt; ?><br>
                        <strong>PO No.:</strong> <?php echo $po_no; ?><br>
                    </td>
                </tr>
            </table>
            <h3> Particular Details </h3>
            <h4>Orginal MRN Supplier Invoice with Matched Matrial Details</h4>
            <table border="1" cellspacing="0" cellpadding="4" width="100%" style="border-collapse: collapse; font-size: 12px;">
                <thead style="background-color: #ccc; font-weight: bold;">
                    <tr>
                        <th>Sl</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>HSN</th>
                        <th>UOM</th>
                        <th>QTY Billed</th>
                        <th>QTY Actual</th>
                        <th>Rate</th>
                        <th>Amount</th>
                        <th>IGST (%)</th>
                        <th>CGST (%)</th>
                        <th>SGST (%)</th>
                        <th>GST Amount</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $totacttotal = $totactgst = $totam = $totls = $gstotls = $otherdeduction = 0;

                    $query = "SELECT * FROM fin_inv_proc_meterial WHERE status = '1' AND inv_supplier_id = '$ParentMRNsInvId' AND qty_billed > 0";
                    $sql = mysqli_query($con, $query) or die(mysqli_error($con));

                    while ($row = mysqli_fetch_object($sql)) {
                        $acttotal = $row->qty_actual * $row->rate;
                        $totacttotal += $acttotal;

                        $Min_mrnmatrialId = mysqli_real_escape_string($con, $Min_mrnmatrialId);
                        $Min_mrnDescp = mysqli_real_escape_string($con, $Min_mrnDescp);
                        $ParentMRNsInvId = mysqli_real_escape_string($con, $ParentMRNsInvId);
                        $ShupplyInvid = mysqli_real_escape_string($con, $ShupplyInvid);

                        // Query to check if this material/description exists in archived SHMRN
                        $sqlCheckOld = mysqli_query($con, "SELECT x.type, x.matrial_id, x.descp, y.suplr_inv_id FROM fin_inv_proc_meterial_shmrn x INNER JOIN fin_inv_proc_supplier_SHMRN y ON x.shmrn_inv_id = y.id WHERE y.suplr_inv_id = '$ParentMRNsInvId' AND y.id = '$ShupplyInvid' AND (x.matrial_id = '$Min_mrnmatrialId' OR x.descp = '$Min_mrnDescp') ") or die(mysqli_error($con));

                        // Apply background color if match found
                        $backColorDgn = '';
                        if ($shmrnChckrow = mysqli_fetch_object($sqlCheckOld)) {
                            $backColorDgn = 'style="background-color:pink"';
                        }

                        // GST Calculation
                        if ($row->igst > 0) {
                            $totgst = ($acttotal * $row->igst) / 100;
                        } elseif ($row->cgst > 0 && $row->sgst > 0) {
                            $totgst = ($acttotal * ($row->cgst + $row->sgst)) / 100;
                        } else {
                            $totgst = 0;
                        }
                        $totactgst += $totgst;

                        // Fetch description if numeric
                        if (is_numeric($row->descp)) {
                            $sqlq = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE status = '1' AND id = '$row->descp'") or die(mysqli_error($con));
                            if ($rowq = mysqli_fetch_object($sqlq)) {
                                $row->descp = $rowq->subtypenm;
                            }
                        }

                        $gstamnt = $row->igstamnt + $row->cgstamnt + $row->sgstamnt;
                        $gstotls += $row->gstamnt;
                        $gst_rate = $row->igst + $row->cgst + $row->sgst;

                        // Type-based calculations
                        if ($row->type == 0) {
                            if ($row->igst != 0 || $row->cgst != 0 || $row->sgst != 0) {
                                $totam -= $row->total;
                                $totls -= $row->totl;
                                $gstotls -= $row->gstamnt;
                            } else {
                                $otherdeduction += $row->total;
                            }
                        } else {
                            $totam += $row->total;
                            $totls += $row->totl;
                        }


                    ?>
                        <tr <?Php echo $backColorDgn; ?>>
                            <td align="center"><?php echo $i++; ?></td>
                            <td align="center"><?php echo ($row->type == 1) ? 'CR' : 'DR'; ?></td>
                            <td><?php echo htmlspecialchars($row->descp); ?></td>
                            <td align="center"><?php echo htmlspecialchars($row->hsn); ?></td>
                            <td align="center"><?php echo htmlspecialchars($row->uom); ?></td>
                            <td align="center"><?php echo $row->qty_billed; ?></td>
                            <td align="center"><?php echo $row->qty_actual; ?></td>
                            <td align="right"><?php echo $row->rate; ?></td>
                            <td align="right"><?php echo $row->total; ?></td>
                            <td align="center"><?php echo $row->igst; ?></td>
                            <td align="center"><?php echo $row->cgst; ?></td>
                            <td align="center"><?php echo $row->sgst; ?></td>
                            <td align="right"><?php echo $gstamnt; ?></td>
                            <td align="right"><?php echo $row->totl; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight:bold;">
                        <td colspan="8" align="right">Total Amount:</td>
                        <td align="right"><?php echo $totam; ?></td>
                        <td colspan="3" align="right">GST Total & Grand Total:</td>
                        <td align="right"><?php echo $gstotls; ?></td>
                        <td align="right"><?php echo $totls; ?></td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Is TCS Applicable:</strong> <?php echo ($is_tcs == '1') ? 'Yes' : 'No'; ?></td>
                        <td colspan="4"><strong>TCS Category:</strong>
                            <?php
                            if ($is_tcs == '1') {
                                $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE status = '1' AND id='$subtypes'");
                                if ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                    echo $fthbms->subtypenm;
                                }
                            } else {
                                echo '----';
                            }
                            ?>
                        </td>
                        <td colspan="4"><strong>TCS Percentage:</strong> <?php echo ($is_tcs == '1') ? $tcsprcnt : '---'; ?> %</td>
                        <td colspan="4" align="right"><strong>TCS Value:</strong> <?php echo $tcstot; ?></td>
                    </tr>
                </tfoot>
            </table>
            <?php
            // Initialize variables
            $billed = $actual = $diff = ['val' => 0, 'gst' => 0, 'tcs' => 0, 'tot' => 0];

            // Fetch data
            $sql = "SELECT billed_val, billed_gst, billed_tcs, billed_tot, actl_val, actl_gst, actl_tcs, actl_tot, diff_val, diff_gst, diff_tcs, diff_tot FROM fin_inv_proc_supplier_tcs WHERE status='1' AND sup_id='$ParentMRNsInvId'";

            $sqz = mysqli_query($con, $sql) or die(mysqli_error($con));

            if ($rz = mysqli_fetch_assoc($sqz)) {
                $billed = [
                    'val' => $rz['billed_val'],
                    'gst' => $rz['billed_gst'],
                    'tcs' => $rz['billed_tcs'],
                    'tot' => $rz['billed_tot']
                ];
                $actual = [
                    'val' => $rz['actl_val'],
                    'gst' => $rz['actl_gst'],
                    'tcs' => $rz['actl_tcs'],
                    'tot' => $rz['actl_tot']
                ];
                $diff = [
                    'val' => $rz['diff_val'],
                    'gst' => $rz['diff_gst'],
                    'tcs' => $rz['diff_tcs'],
                    'tot' => $rz['diff_tot']
                ];
            }

            // Labels for rows
            $rows = [
                'Billed' => $billed,
                'Actual' => $actual,
                'Difference' => $diff
            ];
            ?>
            <table class="table table-bordered" border="1" style="margin-bottom:3px; width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background-color:#343a40; color:white; text-align:center;">
                        <th></th>
                        <th>Value</th>
                        <th>GST</th>
                        <?php if ($is_tcs == '1') { ?>
                            <th>TCS</th>
                        <?php } ?>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $label => $data) { ?>
                        <tr style="text-align:center;">
                            <td><b><?php echo $label; ?></b></td>
                            <td><?php echo $data['val']; ?></td>
                            <td><?php echo $data['gst']; ?></td>
                            <?php if ($is_tcs == '1') { ?>
                                <td><?php echo $data['tcs']; ?></td>
                            <?php } ?>
                            <td><?php echo $data['tot']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <h4>Short Supply MRN Supplier Invoice.</h4>
            <?php
            $query692 = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial_shmrn` WHERE shmrn_inv_id = '$ShupplyInvid'");
            if (!$query692) {
                die("Query Failed: " . mysqli_error($con));
            }
            ?>
            <table>


                <tr>
                    <td>
                        Short Supply Invoice No : <?php echo $invNo; ?>
                    </td>
                    <td>
                        Short Supply MRN Date. : <?PHP echo $shmrnCrDate; ?>
                    </td>
                </tr>
            </table>
            <table border="1" style="margin-bottom:3px; width:100%; border-collapse:collapse; font-size:12px;">
                <thead style="background-color:#28a745; color:white; text-align:center;">
                    <tr>
                        <th>Type</th>
                        <th>Material Name</th>
                        <th>HSN Code</th>
                        <th>UOM</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Amount</th>
                        <th>IGST</th>
                        <th>CGST</th>
                        <th>SGST</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totAmountWithoutGSt = 0;
                    $gstTotalAmnt = 0;
                    $withgstTotalAmnt = 0;
                    while ($fet = mysqli_fetch_object($query692)) {
                        $totAmountWithoutGSt += $fet->actual_total;
                        $gstTotalAmnt += $fet->actual_totl_gstAmnt;
                        $withgstTotalAmnt += $fet->actual_grandTotl; ?>
                        <tr style="text-align:center;">
                            <td><?php echo ($fet->type == '1') ? "Cr" : (($fet->type == '0') ? "Dr" : "--"); ?></td>
                            <td><?php echo htmlspecialchars(ucwords(strtolower($fet->descp))); ?></td>
                            <td><?php echo htmlspecialchars($fet->hsn); ?></td>
                            <td><?php echo htmlspecialchars($fet->uom); ?></td>
                            <td><?php echo htmlspecialchars($fet->actual_qty); ?></td>
                            <td style="text-align:right;"><?php echo $fet->actual_rate; ?></td>
                            <td style="text-align:right;"><?php echo $fet->actual_total; ?></td>
                            <td>
                                <?php echo ($fet->actual_igst == 0) ? '--' : 'IGST@ ' . htmlspecialchars($fet->actual_igst) . ' %'; ?>
                            </td>
                            <td>
                                <?php echo ($fet->actual_cgst == 0) ? '--' : 'CGST@ ' . htmlspecialchars($fet->actual_cgst) . ' %'; ?>
                            </td>
                            <td>
                                <?php echo ($fet->actual_sgst == 0) ? '--' : 'SGST@ ' . htmlspecialchars($fet->actual_sgst) . ' %'; ?>
                            </td>
                            <td style="text-align:right;"><?php echo $fet->actual_totl_gstAmnt; ?></td>
                            <td style="text-align:right;"><?php echo $fet->actual_grandTotl; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot style="background-color:#343a40; color:white;">
                    <tr>
                        <td colspan="6" style="text-align:right;"><strong>Grand Total:</strong></td>
                        <td style="text-align:right;"><strong><?php echo $totAmountWithoutGSt; ?></strong></td>
                        <td colspan="3" style="text-align:right;"><strong>GST Total & Grand Total:</strong></td>
                        <td style="text-align:right;"><strong><?php echo $gstTotalAmnt; ?></strong></td>
                        <td style="text-align:right;"><strong><?php echo $withgstTotalAmnt; ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:center;">
                            <strong>Is TCS Applicable: <?php echo ($is_tcsShsupply == '1') ? 'Yes' : 'No'; ?></strong>
                        </td>
                        <td colspan="4" style="text-align:center;">
                            <strong>
                                TCS Category:
                                <?php
                                if ($is_tcsShsupply == '1') {
                                    $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND id='$tcs_typesShsupply'");
                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                        echo $fthbms->subtypenm;
                                    }
                                } else {
                                    echo '----';
                                }
                                ?>
                            </strong>
                        </td>
                        <td colspan="2" style="text-align:center;">
                            <strong>TCS Percentage: <?php echo ($is_tcsShsupply == '1') ? $tcs_prcntShsupply . '%' : '---'; ?></strong>
                        </td>
                        <td colspan="4" style="text-align:right;">
                            <strong>TCS Value: <?php echo $tcs_amountShsupply; ?></strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
            <table class="table table-bordered" border="1" style="margin-bottom:3px">
                <tr class="text-center bg-dark">
                    <th></th>
                    <th class="text-center">Value</th>
                    <th class="text-center">GST</th>
                    <?php if ($is_tcsShsupply == '1'): ?>
                        <th class="text-center">TCS</th>
                    <?php endif; ?>
                    <th class="text-center">Total</th>
                </tr>
                <?php
                $GrandTotalofShmrnSupInvoice = $withgstTotalAmnt;
                if ($is_tcsShsupply == '1') {
                    $GrandTotalofShmrnSupInvoice += $tcs_amountShsupply;
                }
                ?>
                <tr class="text-center">
                    <td><strong>Short Supply Billed</strong></td>
                    <td><?php echo $totAmountWithoutGSt; ?></td>
                    <td><?php echo $gstTotalAmnt; ?></td>
                    <?php if ($is_tcsShsupply == '1'): ?>
                        <td><?php echo $tcs_amountShsupply; ?></td>
                    <?php endif; ?>
                    <td><?php echo $GrandTotalofShmrnSupInvoice; ?></td>
                </tr>

            </table>
            <h4>Short Supply Supplier Invoice Approval Trail.</h4>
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
                    $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_inv_proc_supplier_history_shmrn` x LEFT JOIN mstr_emp y ON (x.created_by = y.id) WHERE shmrn_inv_id ='$ShupplyInvid' ORDER BY x.id ASC");
                    while ($getmsg = mysqli_fetch_object($msgqr)) {
                        $approveTime = $getmsg->created_dt;
                        $newapproveTime = date('h:i A', strtotime($approveTime));
                        $newdate = date('d-m-Y', strtotime($approveTime));
                    ?>
                        <tr style="text-align: center;">
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($getmsg->remark ?: 'Not Available'); ?></td>
                            <td><?php echo htmlspecialchars($getmsg->fullname); ?></td>
                            <td><?php echo htmlspecialchars($getmsg->descp); ?></td>
                            <td><?php echo $newdate; ?></td>
                            <td><?php echo $newapproveTime; ?></td>
                            <td><?php echo htmlspecialchars($getmsg->ip_address); ?></td>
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
$mpdf->Output('Short_Supply Supplier Invoice' . '.pdf', 'i');
exit();
?>