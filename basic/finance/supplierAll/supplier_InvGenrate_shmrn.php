<?php
require_once('../../auth.php');
require_once('../../config.php');
setlocale(LC_MONETARY, 'en_IN');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
include('../dbFunctions.php');
$db = new Dbfunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

?>
<title>Sh.MRN Supplier Invoice</title>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .vlSp {
        vertical-align: middle !important;
    }

    .vlSpF {
        vertical-align: middle !important;
        padding: 2px 4px 2px 3px !important;
    }

    .overflowsp {
        max-height: 350px;
        overflow-y: auto;
        position: relative;
    }

    /*Ensure table layout is stable */
    .overflowsp table {
        width: 100%;
        border-collapse: collapse;
    }

    /*Fix thead */
    .overflowsp thead {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    /*Fix tfoot */
    .overflowsp tfoot {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 10;
    }

    /*Add box-shadow to separate head & foot visually */
    .overflowsp thead th,
    .overflowsp tfoot td {
        box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1);
    }

    /*Optional: Prevent text from wrapping */
    .overflowsp th,
    .overflowsp td {
        white-space: nowrap;
    }
    .text-danger {
        font-size: small;
    }
</style>


<div id="wrapper">
    <?php
    $previous = isset($_GET['prv']) ? $_GET['prv'] : ''; // Avoid undefined index warning
    $parentMRNid = isset($_GET['parentMRN']) ? $_GET['parentMRN'] : ''; // Default parentMRNid
    // $parentMRNid = 4401; // Default parentMRNid

    if (isset($_GET['smrn'])) {
        $smrnID = $_GET['smrn'];
        $shmrnCrDate = '';
        $sqlsmrn = mysqli_query($con, "SELECT * FROM prj_smrn WHERE id='$smrnID'");
        while ($row3 = mysqli_fetch_object($sqlsmrn)) {
            $shmrnCrDate = date('d-m-Y', strtotime($row3->created_on));
        }

        // Fetch Parent MRN Invoice ID securely
        $ParentMRNsInvId = $db->shownamefromidAlt("id", "fin_inv_proc_supplier", "mrnid='$parentMRNid'");

        // Fetch Invoice Details
        $invQueryDt = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$ParentMRNsInvId'");
        $invFetch = mysqli_fetch_object($invQueryDt);

        if ($invFetch) {
            $mymrn = $invFetch->mrnid;
            $idp = $invFetch->id;
            $org_id = $invFetch->org_id;
            $invno = $invFetch->challan_no;
            $po_no = $invFetch->po_no;
            $userdt = $invFetch->created_on;
            $suplr_id = $invFetch->suplr_id;
            $challan_dt = $invFetch->challan_dt;
            $dispatch_dt1 = date('d-m-Y', strtotime($invFetch->dispatch_date));
            $is_tcs = $invFetch->is_tcs;
            $subtypes = $invFetch->subtypes;
            $tcstot = $invFetch->tcstot;
            $tcsprcnt = $invFetch->tcsprcnt;
            $created = $invFetch->created_by;
            $status = $invFetch->status;
            $descp_commer = $invFetch->descp_for_commercial;
            $descp_finance = $invFetch->descp_for_finance;
            $modify_dt_commer = $invFetch->descp_commer_dt;
            $modify_dt_financ = $invFetch->descp_finance_dt;
            $modify_by_finance = $invFetch->modify_by_finance;
            $voucher_doc = $invFetch->voucher_doc;
        }

        // Fetch MRN Details
        $query = "SELECT x.*, x.`unique_id` as `uiq`, y.`inventory_name`, z.`supplier_name`, z.`sup_tin_no`,  a.`invc_dte`, a.`dispatch_date`, a.`unique_id`, a.org_name_id as org_id,  a.bill_addrss_id as `blst` ,a.prj_id, a.sp_id FROM prj_mrn x JOIN prj_dispatch a ON x.inv_no = a.inv_no AND x.ordr_dt = a.ordr_dte AND x.suplr_name_id = a.suplr_name_id JOIN prj_inventory y ON x.godwn_id = y.id JOIN prj_supplier z ON x.suplr_name_id = z.id  WHERE x.`status` = '1' AND x.`id` = '$parentMRNid'";

        $result = mysqli_query($con, $query) or die(mysqli_error($con));
        $fet = mysqli_fetch_object($result);

        if ($fet) {
            $idm = $fet->id;
            $supplier_name = $fet->supplier_name;
            $suplr_name_id = $fet->suplr_name_id;
            $challan_no = $fet->inv_no;
            $challan_dt = date('d-m-Y', strtotime($fet->invc_dte));
            $dispatch_dt = date('d-m-Y', strtotime($fet->dispatch_date));
            $mrn_dte = date('d-m-Y', strtotime($fet->mrn_dte));
            $unique_id = $fet->unique_id; // transit referance number : as per the manage mrn view page 
            $uiq = $fet->uiq;
            $prj_id = $fet->prj_id;
            $sp_id = $fet->sp_id;
            $orgnstn = $fet->org_id;
            $Orgname = $db->shownamefromidAlt("organisation", "prj_organisation", "id='$orgnstn'");
            $blst = $fet->blst;
            $sup_tin_no = $fet->sup_tin_no;
            $mrn_attachment = $fet->mrn_attachment;
        }
    }

    $po_array = array();
    $po_qry = mysqli_query($con, "SELECT DISTINCT( y.`ref_po_no`) AS ref_po_no FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$challan_no' AND x.`suplr_name_id` = '$suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
    while ($ft_po = mysqli_fetch_object($po_qry)) {
        $po_array[] = trim($ft_po->ref_po_no);
    }
    $po_string = trim(implode(",", $po_array));
    $pos_no = isset($po_array[0]) ? $po_array[0] : "";


    // Fetch Supplier GST & Address
    $supl_gst = $suplr_addr = "";
    $qry0 = mysqli_query($con, "SELECT sup_tin_no, supplier_address FROM prj_supplier WHERE id='$suplr_name_id'");
    $qry0res = mysqli_fetch_object($qry0);
    if ($qry0res) {
    $supl_gst = $qry0res->sup_tin_no;
    $suplr_addr = $qry0res->supplier_address;
    }

    // Fetch Organization GST & Address
    $org_gst = $addrs_1 = $addrs_2 = $addrs_3 = "";
    $gstQuery = "SELECT y.gst_no as org_gst, y.addrs_1, y.addrs_2, y.addrs_3 FROM prj_po_order x JOIN pur_address y ON x.bill_addrss_id = y.id WHERE x.po_no = '$pos_no'";

    $gstt = mysqli_query($con, $gstQuery);
    $fe = mysqli_fetch_object($gstt);
    if ($fe) {
    $org_gst = $fe->org_gst;
    $addrs_1 = $fe->addrs_1;
    $addrs_2 = $fe->addrs_2;
    $addrs_3 = $fe->addrs_3;
    }

    $fulladdr = trim("$addrs_1, $addrs_2, $addrs_3");

    // GST Calculation Logic
    $supl_gsts = substr($supl_gst, 0, 2);
    $org_gsts = substr($org_gst, 0, 2);
    $igt = ($org_gsts != $supl_gsts) ? 'disabled="disabled"' : '';
    $csgt = ($org_gsts == $supl_gsts) ? 'disabled="disabled"' : '';

    ?>



    <div id="page-wrapper" style="overflow: hidden !important;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center " style="margin-top:0px ;">Short Supply MRN Supplier Invoice
                    <span class="float-right list_icon mt-1">
                        <a href="#" id="backButton" onclick="navigateBack()"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <form action="" id="shmrnSupinvForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <input type="hidden" name="parentMRNid" value="<?php echo $parentMRNid; ?>">
            <input type="hidden" name="ParentMRNsInvId" value="<?php echo $ParentMRNsInvId; ?>">
            <input type="hidden" name="smrnID" value="<?php echo $smrnID; ?>">
            <input type="hidden" name="prj_id" value="<?php echo $prj_id; ?>">
            <input type="hidden" name="sprj_id" value="<?php echo $sp_id; ?>">
            <div class="row"><!-- /.Request Details -->
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                        </h5>
                    </div>
                    <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="invno">Challan No.</label>
                                    <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $challan_no; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="suplnm">Supplier Name</label>
                                    <input type="hidden" name="suplr_id" id="suplr_id" value="<?php echo $suplr_name_id; ?>">
                                    <input type="text" class="form-control" name="suplnm" id="suplnm" readonly autocomplete="off" value="<?php echo $supplier_name; ?>">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="suplnm">Supplier Address.</label>
                                    <input type="text" class="form-control" name="suplr_addr" id="suplr_addr" readonly autocomplete="off" value="<?php echo $suplr_addr; ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="suplnm">Supplier GST No.</label>
                                    <input type="text" class="form-control" name="suplr_gst" id="suplr_gst" readonly autocomplete="off" value="<?php echo $supl_gst; ?>">
                                    <input type="hidden" id="suplr_st" value="<?= substr($supl_gst, 0, 2) ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="trnsrefno">Transit Reference No.</label>
                                    <input type="text" class="form-control" name="trnsrefno" id="trnsrefno" readonly placeholder="Transit reference no." autocomplete="off" value="<?php echo $unique_id; ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="dispdt">Invoice Date </label>
                                    <!-- INVOICE DATEN  -->
                                    <input type="text" class="form-control" name="challan_dt" id="challan_dt" readonly autocomplete="off" value="<?php echo $challan_dt; ?>">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="invdt">Organisation Name </label>
                                    <input type="text" class="form-control" name="orgName" id="orgName" autocomplete="off" value="<?php echo $Orgname; ?>" readonly>
                                    <input type="hidden" class="form-control" name="org_id" id="org_id" autocomplete="off" value="<?php echo $org_id; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="trnsrefno">Organization Address.</label>
                                    <input type="text" class="form-control" name="orgs_addr" id="orgs_addr" readonly autocomplete="off" value="<?php echo $fulladdr; ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="trnsrefno">Organization GST No.</label>
                                    <input type="text" class="form-control" name="orgs_gst" id="orgs_gst" readonly autocomplete="off" value="<?php echo $org_gst; ?>">
                                    <input type="hidden" id="orgs_st" value="<?= substr($org_gst, 0, 2) ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="dispdt">Short Supply MRN Date</label>
                                    <input type="text" class="form-control" name="smrndt" id="smrndt" readonly autocomplete="off" value="<?php echo $shmrnCrDate; ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="dispdt">Dispatch Date</label>
                                    <input type="text" class="form-control" name="dispatchdt" id="dispatchdt" readonly autocomplete="off" value="<?php echo $dispatch_dt1; ?>">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="invno">PO No.</label>
                                    <input type="text" class="form-control" name="pono" id="pono" placeholder="pono No......." autocomplete="off" value="<?php echo $po_string; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label for="trnsrefno">Attachment Doc.</label><br>
                                    <?php
                                    $filpath = "../../purchase/panel/mrn_acceptance_attachment/";
                                    if ($mrn_attachment != '' && file_exists($filpath . $mrn_attachment)) { ?>

                                        <input type="hidden" name="voucher_doc" value="<?php echo $mrn_attachment; ?>">
                                        <a href="<?= $filpath . $mrn_attachment ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Download</a>
                                    <?php } else {
                                        echo '<input type="button" class="btn btn-danger" value="Not Found">';
                                    } ?>
                                </div>
                            </div>

                        </div>
                        <!-- Div 12 close -->
                    </div>
                    <!-- panel body close -->
                </div>
                <!-- panel close -->
            </div>
            <!-- Row Closed -->
            <div class="row"><!-- /.Request Items Details -->
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Particular Details
                        </h5>
                    </div>
                    <div class="panel-body" style="padding:5px !important">
                        <label class="text-danger"> *** Orginal MRN Supplier Invoice. </label>
                        <div class="table-responsive overflowsp">
                            <table class="table table-bordered table-hover overflowsp" style="margin-bottom:3px">
                                <thead class="bg-dark">
                                    <tr>
                                        <th class="text-center vlSp">Sl</th>
                                        <th class="text-center vlSp">Type</th>
                                        <th class="text-center vlSp">Description</th>
                                        <th class="text-center vlSp">HSN</th>
                                        <th class="text-center vlSp">UOM</th>
                                        <th class="text-center vlSp">QTY Billed</th>
                                        <th class="text-center vlSp">QTY Actual</th>
                                        <th class="text-center vlSp">Rate</th>
                                        <th class="text-center vlSp">Amount</th>
                                        <th class="text-center vlSp">IGST (%)</th>
                                        <th class="text-center vlSp">CGST (%)</th>
                                        <th class="text-center vlSp">SGST (%)</th>
                                        <th class="text-center vlSp">GST Amount</th>
                                        <th class="text-center vlSp">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="ParentMrnMatrilTbody">
                                    <?php
                                    $i = 1;
                                    $totacttotal = $totactgst = $totam = $totls = $gstotls = $otherdeduction = 0;

                                    $query = "SELECT * FROM fin_inv_proc_meterial WHERE status = '1' AND inv_supplier_id = '$ParentMRNsInvId' AND qty_billed > 0";
                                    $sql = mysqli_query($con, $query) or die(mysqli_error($con));

                                    while ($row = mysqli_fetch_object($sql)) {
                                        $acttotal = $row->qty_actual * $row->rate;
                                        $totacttotal += $acttotal;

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
                                        <tr id="row_<?php echo $row->matrialId; ?>">
                                            <td class="text-center vlSp"><?php echo $i++; ?></td>
                                            <td class="text-center vlSp"><?php echo ($row->type == 1) ? 'CR' : 'DR'; ?></td>
                                            <td class="text-center vlSp"><?php echo htmlspecialchars($row->descp); ?></td>
                                            <td class="text-center vlSp"><?php echo htmlspecialchars($row->hsn); ?></td>
                                            <td class="text-center vlSp"><?php echo htmlspecialchars($row->uom); ?></td>
                                            <td class="text-center vlSp"><?php echo $row->qty_billed; ?></td>
                                            <td class="text-center vlSp"><?php echo $row->qty_actual; ?></td>
                                            <td class="text-right vlSp"><?php echo $db->formatIndianCurrencySP($row->rate, '1'); ?></td>
                                            <td class="text-right vlSp"><?php echo $db->formatIndianCurrencySP($row->total, '1'); ?></td>
                                            <td class="text-center vlSp"><?php echo $row->igst; ?></td>
                                            <td class="text-center vlSp"><?php echo $row->cgst; ?></td>
                                            <td class="text-center vlSp"><?php echo $row->sgst; ?></td>
                                            <td class="text-right vlSp"><?php echo $db->formatIndianCurrencySP($gstamnt, '1'); ?></td>
                                            <td class="text-right vlSp"><?php echo $db->formatIndianCurrencySP($row->totl, '1'); ?></td>
                                        </tr>
                                    <?php
                                    }

                                    // Final calculations
                                    $netactualtotl = $totacttotal + $totactgst;
                                    $totls -= $otherdeduction;
                                    ?>
                                </tbody>

                                <tfoot class="bg-dark">
                                    <tr>
                                        <td style="text-align:right;" colspan="8"><b>Total Amount :- </b></td>
                                        <td style="text-align:right;"><b><?php echo $db->formatIndianCurrencySP($totam, '1'); ?></b></td>
                                        <td style="text-align:right;" colspan="3"><b>GST Total & Grand Total :- </b></td>
                                        <td style="text-align:right;"><b><?php echo $db->formatIndianCurrencySP($gstotls, '1'); ?></b></td>
                                        <td style="text-align:right;"><b><?php echo $db->formatIndianCurrencySP($totls, '1'); ?></b></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" colspan="2">
                                            <b>Is TCS Applicable: <?php echo ($is_tcs == '1') ? 'Yes' : 'No'; ?></b>
                                        </td>
                                        <td class="text-center" colspan="4">
                                            <b>TCS Category : <?php if ($is_tcs == '1') {
                                                                    $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
                                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                        echo $fthbms->subtypenm;
                                                                    }
                                                                } else {
                                                                    echo '----';
                                                                } ?> </b>
                                        </td>
                                        <td class="text-center" colspan="4">
                                            <b>TCS Percentage : <?php echo ($is_tcs == '1') ? number_format($tcsprcnt, 2) : '---' ?> %</b>
                                        </td>
                                        <td class="text-right" colspan="4">
                                            <b>TCS Value: <?php echo $db->formatIndianCurrencySP($tcstot, '1'); ?></b>
                                        </td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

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

                        <div class="table-responsive" style="margin-top:7px">
                            <table class="table table-bordered" border="1" style="margin-bottom:3px">
                                <tr class="text-center bg-dark">
                                    <th class=""></th>
                                    <th class="text-center">Value</th>
                                    <th class="">GST</th>
                                    <?php if ($is_tcs == '1') {
                                        echo '<th>TCS</th>';
                                    } ?>
                                    <th class="">Total</th>
                                </tr>

                                <?php foreach ($rows as $label => $data) { ?>
                                    <tr class="text-center">
                                        <td><b><?php echo $label; ?></b></td>
                                        <td><?php echo number_format($data['val'], 2); ?></td>
                                        <td><?php echo number_format($data['gst'], 2); ?></td>
                                        <?php if ($is_tcs == '1') {
                                            echo '<td>' . number_format($data['tcs'], 2) . '</td>';
                                        } ?>
                                        <td><?php echo number_format($data['tot'], 2); ?></td>
                                    </tr>
                                <?php } ?>
                            </table>
                        </div>

                        <?php
                        $query692 = mysqli_query($con, "SELECT x.*, y.id AS matId, y.material_name, y.hsn_code, IFNULL(f.rate, 0) AS ParentMRNinvMatrial_rate,  IFNULL(f.igst, 0) AS ParentMRNinvMatrial_igst,  IFNULL(f.cgst, 0) AS ParentMRNinvMatrial_cgst,  IFNULL(f.sgst, 0) AS ParentMRNinvMatrial_sgst  FROM prj_smrn_material_received x INNER JOIN prj_material y ON x.smrn_matid = y.id INNER JOIN prj_smrn z ON z.unique_id = x.unique_id LEFT JOIN fin_inv_proc_meterial f ON f.inv_supplier_id = '$ParentMRNsInvId' AND f.matrialId = y.id AND f.descp = y.material_name WHERE z.id = '$smrnID'  AND x.smrn_qty_recv > 0");
                        if (!$query692) {
                            die("Query Failed: " . mysqli_error($con));
                        }
                        ?>
                        <div class="table-responsive" style="margin-top:5px">
                            <label class="text-danger"> *** Short Supply MRN Supplier Invoice. </label>
                            <table class="table table-bordered table-hover" style="margin-bottom:3px">
                                <thead class="bg-success">
                                    <tr>
                                        <th class="text-center">Type</th>
                                        <th class="text-center">Material Name</th>
                                        <th class="text-center">HSN Code</th>
                                        <th class="text-center">UOM</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Rate</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-center">IGST</th>
                                        <th class="text-center">CGST</th>
                                        <th class="text-center">SGST</th>
                                        <th class="text-center">GST Amount</th>
                                        <th class="text-center">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody id='ShortMatrialTbody'>
                                    <?php while ($fet = mysqli_fetch_object($query692)) {

                                    ?>
                                        <tr>
                                            <td class="text-center vlSpF">
                                                Cr
                                                <input type="hidden" name="type[]" value="1">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars(ucwords(strtolower($fet->material_name))); ?>
                                                <input type="hidden" name="material_name[]" value="<?php echo htmlspecialchars($fet->material_name); ?>">
                                                <input type="hidden" name="material_nameID[]" value="<?php echo $fet->matId; ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet->hsn_code); ?>
                                                <input type="hidden" name="hsn_code[]" value="<?php echo htmlspecialchars($fet->hsn_code); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet->smrn_uom); ?>
                                                <input type="hidden" name="material_uom[]" value="<?php echo htmlspecialchars($fet->smrn_uom); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet->smrn_qty_recv); ?>
                                                <input type="hidden" name="actul_qty[]" value="<?php echo htmlspecialchars($fet->smrn_qty_recv); ?>">
                                            </td>
                                            <td class="text-left vlSpF">
                                                <input type="text" name="rt[]" class="rt form-control"
                                                    value="<?php echo htmlspecialchars($fet->ParentMRNinvMatrial_rate); ?>"
                                                    readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-left vlSpF">
                                                <input type="text" name="amnt[]" value="0.00" class="form-control" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php if ($fet->ParentMRNinvMatrial_igst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'IGST@ ' . htmlspecialchars($fet->ParentMRNinvMatrial_igst) . ' %';
                                                } ?>
                                                <input type="hidden" name="igst[]" value="<?php echo htmlspecialchars($fet->ParentMRNinvMatrial_igst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php if ($fet->ParentMRNinvMatrial_cgst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'CGST@ ' . htmlspecialchars($fet->ParentMRNinvMatrial_cgst) . ' %';
                                                } ?>
                                                <input type="hidden" name="cgst[]" value="<?php echo htmlspecialchars($fet->ParentMRNinvMatrial_cgst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php if ($fet->ParentMRNinvMatrial_sgst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'SGST@ ' . htmlspecialchars($fet->ParentMRNinvMatrial_sgst) . ' %';
                                                } ?>
                                                <input type="hidden" name="sgst[]" value="<?php echo htmlspecialchars($fet->ParentMRNinvMatrial_sgst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <input type="text" name="gstamnt[]" class="form-control" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <input type="text" name="totalamnt[]" class="form-control" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                        </tr>
                                        <script>
                                            $(document).ready(function () {
                                                var shortMatrid = "<?php echo $fet->matId; ?>";
                                                var rowElement = $("#row_" + shortMatrid);
                                        
                                                if (rowElement.length > 0) {
                                                    rowElement.css("background-color", "burlywood");
                                                } else {
                                                    $("#submit").prop('disabled', true);
                                                    $("#submit").css('display', 'none');
                                                    alert("In the Main Supplier Invoice-- Short supply MRN's Material Not found Or You have not Generated Main Supplier Invoice. Please Generate that first. Currently you can't Generate Short Supply Supplier Invoice!");
                                                    window.location.href = 'Short_supply_supplier_entrylist.php?tpe=shrmns';
                                                }
                                            });
                                        </script>


                                    <?php }
                                    $sql2 = mysqli_query($con, "SELECT * FROM fin_inv_proc_meterial  WHERE status='1'  AND inv_supplier_id='3447'  AND qty_billed > '0'  AND type='0'");

                                    if (!$sql2) {
                                        die("Query Failed: " . mysqli_error($con));
                                    }

                                    while ($fet2 = mysqli_fetch_object($sql2)) { ?>

                                        <tr>
                                            <td class="text-center vlSpF">
                                                DR
                                                <input type="hidden" name="type[]" value="<?php echo $fet2->type; ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars(ucwords(strtolower($fet2->descp))); ?>
                                                <input type="hidden" name="material_name[]" value="<?php echo htmlspecialchars($fet2->descp); ?>">
                                                <input type="hidden" name="material_nameID[]" value="<?php echo $fet2->matrialId; ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet2->hsn); ?>
                                                <input type="hidden" name="hsn_code[]" value="<?php echo htmlspecialchars($fet2->hsn); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet2->uom); ?>
                                                <input type="hidden" name="material_uom[]" value="<?php echo htmlspecialchars($fet2->uom); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo htmlspecialchars($fet2->qty_actual); ?>
                                                <input type="hidden" name="actul_qty[]" value="<?php echo htmlspecialchars($fet2->qty_actual); ?>">
                                            </td>
                                            <td class="text-left vlSpF">
                                                <input type="text" name="rt[]" class="rt form-control"
                                                    value="<?php echo htmlspecialchars($fet2->rate); ?>"
                                                    readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-left vlSpF">
                                                <input type="text" name="amnt[]" value="<?php echo $fet2->total; ?>" class="form-control" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo ($fet2->igst == 0) ? '--' : 'IGST@ ' . htmlspecialchars($fet2->igst) . ' %'; ?>
                                                <input type="hidden" name="igst[]" value="<?php echo htmlspecialchars($fet2->igst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo ($fet2->cgst == 0) ? '--' : 'CGST@ ' . htmlspecialchars($fet2->cgst) . ' %'; ?>
                                                <input type="hidden" name="cgst[]" value="<?php echo htmlspecialchars($fet2->cgst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <?php echo ($fet2->sgst == 0) ? '--' : 'SGST@ ' . htmlspecialchars($fet2->sgst) . ' %'; ?>
                                                <input type="hidden" name="sgst[]" value="<?php echo htmlspecialchars($fet2->sgst); ?>">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <input type="text" name="gstamnt[]" class="form-control" value="<?php echo $fet2->gstamnt; ?>" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                            <td class="text-center vlSpF">
                                                <input type="text" name="totalamnt[]" value="<?php echo $fet2->totl; ?>" class="form-control" readonly style="pointer-events:none; text-align:right;">
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <td colspan="6" class="text-right"><strong>Grand Total:</strong></td>
                                        <td class="text-right"><strong id="totalAmount">0.00</strong></td>
                                        <td colspan="3" class="text-right"><strong>Total GST :</strong></td>
                                        <td class="text-right"><strong id="totalGSTAmount">0.00</strong></td>
                                        <td class="text-right"><strong id="grandTotal">0.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" colspan="2">
                                            <b>Is TCS Applicable: <?php echo ($is_tcs == '1') ? 'Yes' : 'No'; ?></b>
                                            <input type="hidden" id="isTcs" name="isTcs" value="<?php echo $is_tcs; ?>">
                                        </td>
                                        <td class="text-center" colspan="4">
                                            <b>TCS Category : <?php if ($is_tcs == '1') {
                                                                    $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
                                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                        echo $fthbms->subtypenm;
                                                                    }
                                                                } else {
                                                                    echo '----';
                                                                } ?> </b>
                                            <input type="hidden" id="tcsCategory" name="tcsCategory" value="<?php echo $subtypes; ?>">
                                        </td>
                                        <td class="text-center" colspan="2">
                                            <b>TCS Percentage : <?php echo ($is_tcs == '1') ? number_format($tcsprcnt, 2) . '%'  : '---' ?> </b>
                                            <input type="hidden" id="tcsPercent" name="tcsPercent" value="<?php echo $tcsprcnt; ?>">
                                        </td>
                                        <td class="text-right" colspan="4">
                                            <b>TCS Value: <span id="tcsValueSw"></span></b>
                                            <input type="hidden" id="tcsValue" name="tcsValue" value="">
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- Div 12 close -->
                    </div>
                    <!-- panel body close -->
                </div>
                <!-- panel close -->
            </div>

            <div class="row"><!-- /.Request Items Details -->
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-body" style="padding:5px !important">
                        <div class="col-lg-12">
                            <label class="text-danger"> *** Please check the quantity and rate of all short-supply MRN items against the original supplier invoice items. Matched items are marked. If there is any difference in the rate, do not submit the invoice . </label>
                            <div class="form-group">
                                <label for="descpp">Description.</label>
                                <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="" id="errordiv">
                                <span id="errormsg" class="text-danger"></span>
                            </div>
                            <input type="submit" name="Submit" id="submit" value="Submit" class="btn btn-primary" style="float:right;font-weight: 600;">
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>

</div>


<?php include('../../new_footer.php'); ?>



<script>
    $(document).ready(function() {
        function calculateTotals() {
            let totalAmount = 0,
                totalGSTAmount = 0,
                grandTotal = 0;

            $("#ShortMatrialTbody tr").each(function() {
                let qty = parseFloat($(this).find("input[name='actul_qty[]']").val()) || 0;
                let rate = parseFloat($(this).find("input[name='rt[]']").val()) || 0;
                let amount = qty * rate;
                $(this).find("input[name='amnt[]']").val(amount.toFixed(2));

                let igst = parseFloat($(this).find("input[name='igst[]']").val()) || 0;
                let cgst = parseFloat($(this).find("input[name='cgst[]']").val()) || 0;
                let sgst = parseFloat($(this).find("input[name='sgst[]']").val()) || 0;

                let gstAmount = (amount * (igst + cgst + sgst)) / 100;
                $(this).find("input[name='gstamnt[]']").val(gstAmount.toFixed(2));

                let totalRowAmount = amount + gstAmount;
                $(this).find("input[name='totalamnt[]']").val(totalRowAmount.toFixed(2));

                totalAmount += amount;
                totalGSTAmount += gstAmount;
                grandTotal += totalRowAmount;
            });
            var istcs = $("#isTcs").val();
            var tcsPercent = $("#tcsPercent").val();
            var tcsValue = 0;
            if (istcs == 1) {
                tcsValue = grandTotal * (tcsPercent / 100)
            }
            $("#totalAmount").text(totalAmount.toFixed(2));
            $("#totalGSTAmount").text(totalGSTAmount.toFixed(2));
            $("#grandTotal").text(grandTotal.toFixed(2));
            $("#tcsValueSw").text(tcsValue.toFixed(2));
            $("#tcsValue").val(tcsValue.toFixed(2));
        }

        calculateTotals();

        $("input[name='actul_qty[]'], input[name='rt[]']").on("input", function() {
            calculateTotals();
        });
    });

    function navigateBack(event) {
        event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLShMRN');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'Short_supply_supplier_entrylist.php?tpe=shrmn';
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
</script>

<!-- submit Script section -->
<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });

    var isSubmitting = false;

    function disableSubmitButton() {
        $("#submit").prop('disabled', true); // Disable the submit button
    }

    function enableSubmitButton() {
        $("#submit").prop('disabled', false); // Enable the submit button
    }

    function showError(msg) {
        $("#errormsg").text(msg).show();
        $("#errordiv").show().delay(6000).fadeOut();
        enableSubmitButton(); // Re-enable submit button if there's an error
    }
    $("#submit").click(function(event) {
        event.preventDefault();
        var formType = $(this).val();
        if (isSubmitting) {
            return false; // Exit if already submitting
        }
        var formValid = true; // Assume the form is valid at the start
        var detailstableValidation = 1; // Assume the Details table form is valid at the start

        if (formType == 'UpdateInvEntry') {
            var status = $("#status").val();
            var stageNo = $("#stageNo").val();
            if ((status == 0 && stageNo == 0) || (status == 3)) {
                formValid = true;
            } else {
                alert("This Finance Invoice present Unable to Update or Edidt !")
                formValid = false;
                return false;
            }
        }
        var descp = $("#descpp").val();
        if (descp === '') {
            showError("! Description Required.");
            $("#descpp").focus();
            return false;
        }


        if (!formValid) {
            enableSubmitButton();
            return false;
        }

        // Form is valid, proceed with submission
        isSubmitting = true; // Lock submission
        disableSubmitButton(); // Disable the submit button

        // Prepare FormData for AJAX submission
        var formData = new FormData($("#shmrnSupinvForm")[0]);
        if ($("#submit").val() == 'UpdateForm') {
            formData.append('formType', 'UpdateInvEntry'); // Append formType to the FormData
        } else {
            formData.append('formType', 'NewInvEntry'); // Append formType to the FormData
        }

        $.ajax({
            url: "shmrnSupInvoiceSubmission.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                setTimeout(function() {
                    $("#loader").hide();
                }, 1500);
                if (typeof response === "string") {
                    response = JSON.parse(response); // Parse the JSON response if it's a string
                }
                if (response.status == 'success') {
                    alert(response.message);
                } else if (response.status == 'error') {
                    alert('An error occurred while processing your request! Please clear your browser history and try again, or contact our support team for assistance.');
                    console.log(response.message);
                }
                var previousPageURLs = sessionStorage.getItem('previousPageURLShMRN');
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    <?php
                    $redirectUrl = '';
                    if ($previous == 'lst1') {
                        $redirectUrl = 'Short_supply_supplier_entrylist.php?tpe=shrmns';
                    } else if ($previous == 'lst2') {
                        $redirectUrl = 'Short_supply_supplier_apvlist.php';
                    } else {
                        $redirectUrl = SITE_URL . "/basic/index.php";
                    }
                    echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                    ?>
                }
            },
            error: function(error) {
                console.error('Error submitting form:', error); // Log errors if any
                alert("There was an error submitting the form.");
            }
        });
    });
</script>