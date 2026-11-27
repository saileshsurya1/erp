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
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<title>Sh.MRN Supplier Invoice</title>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }

    /* #table-container {
        max-height: 350px;
        overflow-y: auto;
    } */

    .vlSp {
        vertical-align: middle !important;
    }

    .vlSpF {
        vertical-align: middle !important;
        padding: 2px 4px 2px 3px !important;
    }

    .overflowsp {
        max-height: 250px;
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
    
    $poid= $db->shownamefromidAlt('id','prj_po_order',"po_no='$po_no'");
    ?>

    <div id="page-wrapper" style="overflow: hidden !important;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center " style="margin-top:0px ;">Short Supply MRN Supplier Invoice
                    <span class="float-right list_icon mt-1">
                        <!--1= pdf download & 2= Excel-->
                        <a href="shorSupplyViewPagePDFdownload.php?smrn=<?Php echo $smrnID; ?>&parentMRN=<?php echo $parentMRNid; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
                        <a href="shorSupplyViewPageEXLdownload.php?smrn=<?Php echo $smrnID; ?>&parentMRN=<?php echo $parentMRNid; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a>
                        <a href="#" id="backButton" onclick="navigateBack()"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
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
                                <label for="invno">Main Invoice No.</label>
                                <!-- Sinvtable -->
                                <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $challan_no; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- based on the Sminvtable -->
                                <label for="dispdt">Invoice Date </label>
                                <input type="text" class="form-control" name="challan_dt" id="challan_dt" readonly autocomplete="off" value="<?php echo $challan_dt; ?>">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="suplnm">Supplier Name</label>
                                <!-- sinvTable -->
                                <input type="text" class="form-control" name="suplnm" id="suplnm" readonly autocomplete="off" value="<?php echo $supplier_name; ?>">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- based on prjSup -->
                                <label for="suplnm">Supplier Address.</label>
                                <input type="text" class="form-control" name="suplr_addr" id="suplr_addr" readonly autocomplete="off" value="<?php echo $suplr_addr; ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="suplnm">Supplier GST No.</label>
                                <!-- based on prjSup -->
                                <input type="text" class="form-control" name="suplr_gst" id="suplr_gst" readonly autocomplete="off" value="<?php echo $supl_gst; ?>">
                                <input type="hidden" id="suplr_st" value="<?= substr($supl_gst, 0, 2) ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="suplnm">Project Name</label>
                                <!-- sinvTable -->
                                <input type="text" class="form-control" name="prjName" id="prjName" readonly autocomplete="off" value="<?php echo $pname; ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="suplnm">Sub-Project Name</label>
                                <!-- sinvTable -->
                                <input type="text" class="form-control" name="spjname" id="spjname" readonly autocomplete="off" value="<?php echo $spname; ?>">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- based on the Sminvtable -->
                                <label for="invdt">Organisation Name </label>
                                <input type="text" class="form-control" name="orgName" id="orgName" autocomplete="off" value="<?php echo $organisation; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- based on the po address -->
                                <label for="trnsrefno">Organization Address.</label>
                                <input type="text" class="form-control" name="orgs_addr" id="orgs_addr" readonly autocomplete="off" value="<?php echo $fulladdr; ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- based on the po orgGst -->
                                <label for="trnsrefno">Organization GST No.</label>
                                <input type="text" class="form-control" name="orgs_gst" id="orgs_gst" readonly autocomplete="off" value="<?php echo $org_gst; ?>">
                                <input type="hidden" id="orgs_st" value="<?= substr($org_gst, 0, 2) ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- Do not know -->
                                <label for="trnsrefno">Transit Reference No.</label>
                                <input type="text" class="form-control" name="trnsrefno" id="trnsrefno" readonly placeholder="Transit reference no." autocomplete="off" value="<?php echo $unique_id; ?>">
                            </div>
                        </div>


                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- prj_smrn table -->
                                <label for="dispdt">Main MRN Date</label>
                                <input type="text" class="form-control" name="smrndt" id="smrndt" readonly autocomplete="off" value="<?php echo $Mainchallan_dt; ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- prj_smrn table -->
                                <label for="dispdt">Dispatch Date</label>
                                <input type="text" class="form-control" name="dispatchDt" id="dispatchDt" readonly autocomplete="off" value="<?php echo $Maindispatch_dt; ?>">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- fin_inv_proc_suppliertable table -->
                                <label for="invno">PO No.</label>
                                <input type="text" class="form-control" name="pono" id="pono" data-toggle="modal" data-target=".bd-example-modal-lg" onclick="openpomodal('<?php echo $poid; ?>')" placeholder="pono No......."  value="<?php echo $po_no; ?>" readonly style="cursor:pointer">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <!-- fin_inv_proc_suppliertable -->
                                <label for="trnsrefno">Attachment Doc.</label><br>
                                <?php
                                $filpath = "../../purchase/panel/mrn_acceptance_attachment/";
                                if ($mrn_attachment != '' && file_exists($filpath . $mrn_attachment)) { ?>

                                    <input type="hidden" name="voucher_doc" value="<?php echo $mrn_attachment; ?>">
                                    <a href="<?= $filpath . $mrn_attachment ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Download</a>
                                <?php } else {
                                    echo '<input type="button" class="btn btn-danger" value="Not Available">';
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
                    <label class="text-danger"> *** Orginal MRN Supplier Invoice with Matched Matrial Details. </label>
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

                                // $query = "SELECT x.* FROM fin_inv_proc_meterial x INNER JOIN fin_inv_proc_meterial_shmrn y ON (x.matrialId=y.matrial_id OR x.descp = y.descp) WHERE x.status = '1' AND x.inv_supplier_id = '$ParentMRNsInvId' AND x.qty_billed > 0";
                                $query = "SELECT x.* FROM fin_inv_proc_meterial x  WHERE x.status = '1' AND x.inv_supplier_id = '$ParentMRNsInvId' AND x.qty_billed > 0";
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
                                        <b>TCS Percentage : <?php echo ($is_tcs == '1') ? $db->formatIndianCurrencySP($tcsprcnt, 1) : '---' ?> %</b>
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
                                <th class="text-center"></th>
                                <th class="text-center">Value</th>
                                <th class="text-center">GST</th>
                                <?php if ($is_tcs == '1') {
                                    echo '<th class="text-center">TCS</th>';
                                } ?>
                                <th class="text-center">Total</th>
                            </tr>

                            <?php foreach ($rows as $label => $data) { ?>
                                <tr class="text-center">
                                    <td><b><?php echo $label; ?></b></td>
                                    <td><?php echo $db->formatIndianCurrencySP($data['val'], 1); ?></td>
                                    <td><?php echo $db->formatIndianCurrencySP($data['gst'], 1); ?></td>
                                    <?php if ($is_tcs == '1') {
                                        echo '<td>' . $db->formatIndianCurrencySP($data['tcs'], 1) . '</td>';
                                    } ?>
                                    <td><?php echo $db->formatIndianCurrencySP($data['tot'], 1); ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>

                    <?php
                    $query692 = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial_shmrn` WHERE shmrn_inv_id = '$ShupplyInvid'");
                    if (!$query692) {
                        die("Query Failed: " . mysqli_error($con));
                    }
                    ?>
                    <label class="text-danger" style="margin-top:5px"> *** Short Supply MRN Supplier Invoice. </label>
                    <div class="col-lg-12 p-0">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6" style="padding-left: 0px;">
                            <label for="invno">Short Supply Invoice No.</label>
                            <!-- Sinvtable -->
                            <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $invNo; ?>" readonly>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6">
                            <label for="invno">Short Supply MRN Date.</label>
                            <!-- Sinvtable -->
                            <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $shmrnCrDate; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-12 p-0">
                        <div class="table-responsive" style="margin-top:5px">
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
                                    <?php
                                    $totAmountWithoutGSt = 0;
                                    $gstTotalAmnt = 0;
                                    $withgstTotalAmnt = 0;
                                    while ($fet = mysqli_fetch_object($query692)) {
                                        $totAmountWithoutGSt += $fet->actual_total;
                                        $gstTotalAmnt += $fet->actual_totl_gstAmnt;
                                        $withgstTotalAmnt += $fet->actual_grandTotl; ?>
                                        <tr>
                                            <td class="text-center vlSp">
                                                <?php echo ($fet->type == '1') ? "Cr" : (($fet->type == '0') ? "Dr" : "--"); ?>

                                            </td>
                                            <td class="text-center vlSp">
                                                <?php echo htmlspecialchars(ucwords(strtolower($fet->descp))); ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php echo htmlspecialchars($fet->hsn); ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php echo htmlspecialchars($fet->uom); ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php echo htmlspecialchars($fet->actual_qty); ?>
                                            </td>
                                            <td class="text-right vlSp">
                                                <?php echo $db->formatIndianCurrencySP($fet->actual_rate, 1); ?>
                                            </td>
                                            <td class="text-right vlSp">
                                                <?php echo $db->formatIndianCurrencySP($fet->actual_total, 1); ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php if ($fet->actual_igst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'IGST@ ' . htmlspecialchars($fet->actual_igst) . ' %';
                                                } ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php if ($fet->actual_cgst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'CGST@ ' . htmlspecialchars($fet->actual_cgst) . ' %';
                                                } ?>
                                            </td>
                                            <td class="text-center vlSp">
                                                <?php if ($fet->actual_sgst == 0) {
                                                    echo '--';
                                                } else {
                                                    echo 'SGST@ ' . htmlspecialchars($fet->actual_sgst) . ' %';
                                                } ?>
                                            </td>
                                            <td class="text-right vlSp">
                                                <?php echo $db->formatIndianCurrencySP($fet->actual_totl_gstAmnt, 1); ?>
                                            </td>
                                            <td class="text-right vlSp">
                                                <?php echo $db->formatIndianCurrencySP($fet->actual_grandTotl, 1); ?>
                                            </td>
                                        </tr>
                                        <script>
                                            $(document).ready(function() {
                                                var shortMatrid = "<?php echo $fet->matrial_id; ?>";
                                                $("#row_" + shortMatrid).css("background-color", "burlywood"); // Apply red background
                                            });
                                        </script>
                                    <?php } ?>

                                </tbody>
                                <tfoot class="bg-dark">
                                    <tr>
                                        <td colspan="6" class="text-right"><strong>Grand Total:</strong></td>
                                        <td class="text-right"><strong id="totalAmount"><?php echo $db->formatIndianCurrencySP($totAmountWithoutGSt, 1); ?></strong></td>
                                        <td colspan="3" class="text-right"><strong>GST Total & Grand Total :</strong></td>
                                        <td class="text-right"><strong id="totalGSTAmount"><?php echo $db->formatIndianCurrencySP($gstTotalAmnt, 1); ?></strong></td>
                                        <td class="text-right"><strong id="grandTotal"><?php echo $db->formatIndianCurrencySP($withgstTotalAmnt, 1); ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" colspan="2">
                                            <b>Is TCS Applicable: <?php echo ($is_tcsShsupply == '1') ? 'Yes' : 'No'; ?></b>
                                            <input type="hidden" id="isTcs" name="isTcs" value="<?php echo $is_tcsShsupply; ?>">
                                        </td>
                                        <td class="text-center" colspan="4">
                                            <b>TCS Category : <?php if ($is_tcsShsupply == '1') {
                                                                    $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$tcs_typesShsupply'");
                                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                        echo $fthbms->subtypenm;
                                                                    }
                                                                } else {
                                                                    echo '----';
                                                                } ?> </b>
                                            <input type="hidden" id="tcsCategory" name="tcsCategory" value="<?php echo $tcs_typesShsupply; ?>">
                                        </td>
                                        <td class="text-center" colspan="2">
                                            <b>TCS Percentage : <?php echo ($is_tcsShsupply == '1') ? $tcs_prcntShsupply . '%'  : '---' ?> </b>
                                            <input type="hidden" id="tcsPercent" name="tcsPercent" value="<?php echo $tcs_prcntShsupply; ?>">
                                        </td>
                                        <td class="text-right" colspan="4">
                                            <b>TCS Value: <span id="tcsValueSw"><?php echo $db->formatIndianCurrencySP($tcs_amountShsupply, 1); ?></span></b>
                                            <input type="hidden" id="tcsValue" name="tcsValue" value="<?php echo $tcs_amountShsupply; ?>">
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="table-responsive" style="margin-top:7px">
                            <table class="table table-bordered" border="1" style="margin-bottom:3px">
                                <tr class="text-center bg-dark">
                                    <th class=""></th>
                                    <th class="text-center">Value</th>
                                    <th class="text-center">GST</th>
                                    <?php if ($is_tcsShsupply == '1') {
                                        echo '<th class="text-center">TCS</th>';
                                    } ?>
                                    <th class="text-center">Total</th>
                                </tr>
                                <tr class="text-center">
                                    <td><b>Short Supply Billed</b></td>
                                    <td><?php echo $db->formatIndianCurrencySP($totAmountWithoutGSt, 1); ?></td>
                                    <td><?php echo $db->formatIndianCurrencySP($gstTotalAmnt, 1); ?></td>
                                    <?php if ($is_tcsShsupply == '1') {
                                        echo '<td>' . $db->formatIndianCurrencySP($tcs_amountShsupply, 1) . '</td>';
                                        $GrandTotalofShmrnSupInvoice = $withgstTotalAmnt + $tcs_amountShsupply;
                                    }else {
                                        $GrandTotalofShmrnSupInvoice = $withgstTotalAmnt;
                                    } ?>
                                    <td><?php echo $db->formatIndianCurrencySP($GrandTotalofShmrnSupInvoice, 1); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-right text-danger" colspan="2" style="font-size: 15px;">
                                        Grand Total Invoice Value in Words
                                    </td>
                                    <td class="text-center text-danger" colspan="<?php echo ($is_tcsShsupply == 1) ? 3 : 2; ?>" style="font-size: 15px;">
                                        <?php echo $db->AmountInWords($GrandTotalofShmrnSupInvoice); ?>
                                    </td>

                                </tr>
                            </table>
                        </div>
                    </div>
                    <!-- Div 12 close -->
                </div>
                <!-- panel body close -->
            </div>
            <!-- panel close -->
        </div>

        <!-- approval history taril  -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
                <div class="panel-body" id="table-container" style="padding: 5px;">
                    <div class="table-responsive overflowsp"> <!-- <== added class here -->
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="text-center bg-dark vlSp">Sl.NO</th>
                                    <th class="text-center bg-dark vlSp">Stage Remark</th>
                                    <th class="text-center bg-dark vlSp">Action By</th>
                                    <th class="text-center bg-dark vlSp">Message/Instructions</th>
                                    <th class="text-center bg-dark vlSp">Date</th>
                                    <th class="text-center bg-dark vlSp">Time</th>
                                    <th class="text-center bg-dark vlSp">IP Address</th>
                                </tr>
                            </thead>
                            <tbody style="max-height: 250px; overflow-y: auto;">
                                <?php
                                $i = 1;
                                $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_inv_proc_supplier_history_shmrn` x LEFT JOIN mstr_emp y ON (x.created_by = y.id) WHERE shmrn_inv_id ='$ShupplyInvid' ORDER BY x.id ASC");
                                while ($getmsg = mysqli_fetch_object($msgqr)) {
                                    $approveTime = $getmsg->created_dt;
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    $newdate = date('d-m-Y', strtotime($approveTime));
                                ?>
                                    <tr>
                                        <td class="text-center vlSp"><?php echo $i; ?></td>
                                        <td class="text-center vlSp"><?php echo $getmsg->remark ?: 'Not Available'; ?></td>
                                        <td class="text-center vlSp"><?php echo $getmsg->fullname; ?></td>
                                        <td class="text-center vlSp"><?php echo $getmsg->descp; ?></td>
                                        <td class="text-center vlSp"><?php echo $newdate; ?></td>
                                        <td class="text-center vlSp"><?php echo $newapproveTime; ?></td>
                                        <td class="text-center vlSp"><?php echo $getmsg->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of histtory trail code -->

        <!-- Approval button sectoin -->
        <form action="" name='form' id="shmrnSupinvForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <input type="hidden" name="ShupplyInvid" value="<?php echo $ShupplyInvid; ?>">
            <input type="hidden" name="ParentMRNsInvId" value="<?php echo $ParentMRNsInvId; ?>">
            <input type="hidden" name="smrnID" value="<?php echo $smrnID; ?>">
            <input type="hidden" name="parentMRNid" value="<?php echo $parentMRNid; ?>">
            <?php
            $url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
            $menuid = getMenuById($con, $url);
            $gettable = 'fin_inv_proc_supplier_history_shmrn'; //refference table
            $colfield1 = 'shmrn_inv_id'; //refference table  ref_id column name
            $colfield2 = 'created_by'; //reffernece tbale column name
            $colfield3 = 'status'; //reffernce table status column name
            $stagenmHistrytble = 'stageNo';
            $deptid = getdeptid($con, $created_by);


            $approver =  checkbutton($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, $totinvoiceAmnt, $gettable, $colfield1, $ShupplyInvid, $colfield2, $colfield3, $created_by, $stagenmHistrytble, $org_idSHMRN);

            $approvers_array = explode(",", $approver);
            $cntapprvrs = count($approvers_array);

            // print_r($approvers_array);
            // echo "<br>";
            // echo $sessionid;
            ?>

            <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
                <div class="row">
                    <input type="hidden" name="invNum" id="invNum" value="<?php echo $invNo; ?>">
                    <input type="hidden" name="InvCreator" id="InvCreator" value="<?php echo $created_by; ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                    <input type="hidden" name="stageNo" id="stageNo" value="<?php echo $stageNo; ?>">
                    <input type="hidden" name="supInvId" id="supInvId" value="<?php echo $ShupplyInvid; ?>">
                    <input type="hidden" name="project" id="project" value="<?php echo $prj_id; ?>">
                    <input type="hidden" name="subproj" id="subproj" value="<?php echo $sprj_id; ?>">
                    <input type="hidden" name="totalInvAmount" id="totalInvAmount" value="<?php echo $totinvoiceAmnt; ?>">

                    <div class="panel panel-default" style="margin-bottom: 10px !important;">
                        <div class="panel-heading clearfix p-1 " style="background-color: #e1e0d1;">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                    ?>
                                        <ul class="nav nav-tabs ">
                                            <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>
                                            <!-- <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li> -->
                                            <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>
                                            <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                        <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>
                                            <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                        <?php } ?>
                                        </ul>

                                </div>
                            </div>

                        </div>

                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">

                                <div class="tab-content p-0" id="tab_cntent">
                                    <?php if ($status != 4) { ?>
                                        <div class="tab-pane fade active in" id="approvel-pills">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group" style="margin-bottom: 4px !important;">
                                                        <label for="approve">
                                                            <h5 class="fw-bolder m-0">Approver Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                    <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="tab-pane fade active in" id="release-pills">
                                            <div class="row">
                                                <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group" style="margin-bottom: 4px !important;">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Release Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                                <!-- </form> -->
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            <?php } ?>
        </form>
        <!-- End of approval button sectoin -->


    </div>
    
    <div class="modal fade bd-example-modal-lg" id='exampleModal' tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header d-flex justify-content-between align-items-center">
            <h4 class="text-danger w-100 text-center m-0">PO Details View</h4>

            <button type="button" class="btn btn-danger close position-absolute end-0 me-3" data-dismiss="modal" aria-label="Close">X</button>
          </div>
          <div class="modal-body">

          </div>
        </div>
      </div>
    </div>

</div>


<?php include('../../new_footer.php'); ?>



<script>
    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='form']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)

        formData.append('formType', FormType); // Append formType to the FormData

        $.ajax({
            url: 'apv_Update_handling.php', // URL to handle the form
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
            success: function(response) {
                if (typeof response === "string") {
                    response = JSON.parse(response);
                }
                if (response.status == 'success') {
                    alert(response.message);
                } else if (response.status == 'error') {
                    alert(`${response.message}, or contact our support team for assistance.`)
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
                location.reload();
            }
        });
    }

    function callme(type) {
        $.ajax({
            url: "modals.php",
            method: "POST",
            data: {
                type: type
            },
            success: function(data) {
                var $tabContent = $('#tab_cntent');
                $tabContent.empty();
                var obj = JSON.parse(data);
                $tabContent.html(obj['pgHtml']);
            }

        });
    }

    function aprve() {
        var msg = $('#appr_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Approve ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('ApproveSubmit')
        }
    }


    function cencel() {
        var msg = $('#cancel_rf').val().trim();
        if (msg === '') {
            $("#cancel_rf").css("border", 'red');
            $("#cancel_rf").css("border", "1px solid red");
            $('#cancel_rf').focus();
            alert('Please provide a reject reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Reject ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('CancelSubmit') // Submit the form if user confirms
        }
    }

    function reck() {
        var msg = $('#rechk_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#rechk_msg").css("border", 'red');
            $('#rechk_msg').css("border", "1px solid red");
            $('#rechk_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Recheck ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('RecheckSubmit')
        }
    }

    function hold() {
        var hold_days = $("#hold_days").val();
        var msg = $('#hold_msg').val().trim();
        if (hold_days == "") {
            $("#hold_days").css('border', '1px solid red');
            $("#hold_days").focus();
            return false;
        }
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Hold reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Hold ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('HoldSubmit') // Submit the form if user confirms
        }
    }

    function rels() {
        var msg = $('#release_msg').val().trim();
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Release reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Release ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('ReleaseSubmit') // Submit the form if user confirms
        }
    }

    function navigateBack(event) {
        event.preventDefault();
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
    }
    
    function openpomodal(poid){
        $.ajax({
             type: 'POST',
             url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
             data: { poid : poid },
             cache: false,
             success: function(html){
               $("#exampleModal").find(".modal-body").empty();
               $("#exampleModal").find(".modal-body").append(html);
           }
        });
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
</script>