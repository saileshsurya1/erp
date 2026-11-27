<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<?php include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../finance/pfr/dbFuncation.php');
$db = new dbFuncation($con);

$history = "-1";
$previous = $_GET['prv'];

//======================================================================================
# Module Name: Finance Module
# Page Name: supplier _invoice approve new page
# About Page: This page is used for DB  Functions.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 16-08-2023
# Linked Page(s): pfrrport.php,dbFuncations.php,util1.php
# Database Tables: fin_all_pay_request, fin_payment_request,fin_payment_request_other, etc
//======================================================================================

?>
<?php
$idd = $_GET['id'];
// $mrnid = $_GET['mrnid'];
// echo $mrnid;
$transit_ref_no = "";

$result = mysqli_query($con, "SELECT * FROM fin_inv_proc_supplier WHERE id='$idd'") or die(mysqli_error($con));
while ($fet = mysqli_fetch_object($result)) {
    $idm = $fet->id;
    $supinvstatus = $fet->status;
    // echo "<script>alert('$supinvstatus')</script>";
    // if ($supinvstatus == '3') {
    // 	header("location: vw_supplier.php?id=$idm&stat=3");
    // 	exit();
    // }
    $challan_no = $fet->challan_no;
    $suplr_id = $fet->suplr_id;
    $supres = mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE id='$suplr_id'");
    $suprec = mysqli_fetch_object($supres);
    $supplier_name = ucwords(strtolower($suprec->supplier_name));
    $po_no = $fet->po_no;
    $challan_dt = $fet->challan_dt;
    $transit_ref_no = $fet->transit_ref_no;
    $org_id = $fet->org_id;
    $dispatch_dt = $fet->dispatch_dt;
    $is_tcs = $fet->is_tcs;
    $subtypes = $fet->subtypes;
    $tcstot = $fet->tcstot;
    $tcsprcnt = $fet->tcsprcnt;
    $voucher_doc = $fet->voucher_doc;
    $descp_for_commercial = $fet->descp_for_commercial;
    $apv_status = $fet->apv_status;
    $curent_aprvl_stage = $fet->curent_aprvl_stage;
    $created_by = $fet->created_by;
    $created_by2 = $fet->created_by;
    $challan_dt = date('d-m-Y', strtotime($challan_dt));
    $dispatch_dt = date('d-m-Y', strtotime($dispatch_dt));
    $mrnid = $fet->mrnid;
}

//=============multiple po===========
$po_array = array();
$results1 = mysqli_query($con, "SELECT DISTINCT(po_no) FROM prj_dispatch_initial_po_material WHERE ref_inv_no='$challan_no' AND status='1' AND dispatched_qty>0") or die(mysqli_error($con));
while ($fet1 = mysqli_fetch_object($results1)) {
    $po_array[] = $fet1->po_no;
}
$po_string = implode(",", $po_array);

//=============multiple po===========

$material_name = "";
$hsn_code = "";
$trnst_uom = "";
$trnst_ordr_qty = "";
$trnst_dip_qty = "";

?>
<style type="text/css">
    table#aptbl>tbody>tr>td {
        padding: 2px;
    }

    .form-control {
        padding: 5px 2px;
    }
</style>
<script>
    $(document).ready(function() {
        startclock();
    });

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

<script>
    $(document).ready(function() {
        $("#save").click(function() {
            var descpu1 = $("#descpu1").val().trim();
            if (descpu1 === "") {
                alert('Please provide the Message !')
                $("#descpu1").css("border", 'red');
                $('#descpu1').css("border", "1px solid red");
                $('#descpu1').focus();
                return false;
            } else {
                return true;
            }


        });
        $("#recheck").click(function() {
            var descpu1 = $("#descpu1").val().trim();
            if (descpu1 === "") {
                alert('Please provide the Message !')
                $("#descpu1").css("border", 'red');
                $('#descpu1').css("border", "1px solid red");
                $('#descpu1').focus();
                return false;
            } else {
                return true;
            }


        });
    });
</script>

<script>
    function getTot(id) {


        var rate = document.getElementById('rate' + id).value;
        var trnst_ordr_qty = document.getElementById('trnst_ordr_qty' + id).value;

        var totss = parseInt(rate) * parseInt(trnst_ordr_qty);

        document.getElementById('tot' + id).value = totss;



    }
</script>
<style>
    .table-responsive {
        overflow-y: auto;
        max-height: 400px;
        border: 1px solid #dcd3d3;

    }

    .sticky-thead {
        position: sticky;
        top: -1px;
        z-index: 1;

    }


    /* for firefox and other bowser table border style  */
    table {
        width: 100%;
        /* text-align: center; */
        border-collapse: separate;
        /* Don't collapse */
        border-spacing: 0;
    }

    table th {
        /* Apply both top and bottom borders to the <th> */
        border-top: 2px solid;
        border-bottom: 2px solid;
        border-right: 2px solid;
        text-align: center;
    }

    table td {
        /* For cells, apply the border to one of each side only (right but not left, bottom but not top) */
        border-bottom: 2px solid;
        border-right: 2px solid;
    }

    table th:first-child,
    table td:first-child {
        border-left: 2px solid;
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: #e0cfb0;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        vertical-align: middle;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row ">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-2 fw-bolder text-center">Supplier Invoice Report
                    <span class="float-right list_icon " style="margin-top:2px">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>


        </div>
        <div class="row">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder border-bottom m-0">Supplier Details:</h5>
            </div>
            <div class="panel-body p-1" style="padding:0px">


                <form name="form" method="post" class="forms-sample">
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cmpny_nme">Challan No. : </label>
                                <?php echo  $challan_no ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="suplnm">Supplier Name</label>
                                <?php echo $supplier_name ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="ponm">P.O No.</label>
                                <?php echo $po_no ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="invdt">Challan Date</label>
                                <?php
                                $dt = new DateTime($challan_dt);
                                echo date_format($dt, 'd-M-Y') ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="trnsrefno">Transit Reference No.</label>
                                <?php echo $transit_ref_no ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dispdt">MRN Date</label>
                                <?php
                                $dt = new DateTime($dispatch_dt);
                                echo date_format($dt, 'd-M-Y') ?>
                            </div>
                        </div>
                        <?php if ($org_id != '') { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="dispdt">Organization</label>
                                    <?php
                                    $sqr = mysqli_query($con, "select * from prj_organisation where status='1' AND id=$org_id") or die(mysqli_error($con));
                                    while ($rrr = mysqli_fetch_object($sqr)) {
                                        $oid = $rrr->id;
                                        $organisation_nm = $rrr->organisation;
                                    }
                                    echo $organisation_nm ?>
                                </div>
                            </div>

                        <?php } else { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="dispdt">Organization</label>
                                    <?php echo "No Organisation Found"; ?>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dispdt">Attachment : </label>
                                <?php $filpath = "../../purchase/panel/mrn_acceptance_attachment/"; ?>
                                <?php if (!empty($voucher_doc)) : ?>
                                    <a href="<?= $filpath . $voucher_doc ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Voucher</a>
                                <?php else : ?>
                                    <span style="font-weight: 600; color: red;">Not found</span>
                                <?php endif; ?>
                            </div>

                        </div>



                    </div>
                </form>
            </div>
        </div>
        <div class="row pt-1">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Invoice Reports:</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1" style="padding:0px">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="bg-dark">
                            <tr class="bg-warning">
                                <th>Sl</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>HSN</th>
                                <th>UOM</th>
                                <th>QTY Process</th>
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
                        <?php
                        $i = 1;
                        $gsttot = 0;
                        $totam = 0;
                        $totacttotal = 0;
                        $totactgst = 0;
                        $totls = 0;
                        $igst = 0;
                        $cgst = 0;
                        $sgst = 0;
                        $qbilled_val = 0;
                        $qbilled_vals = 0;
                        $qactual_val = 0;
                        $qactual_vals = 0;
                        $qbilled_gst = 0;
                        $qbilled_gsts = 0;
                        $qactual_gsts = 0;
                        $gstotls = 0;
                        $otherdeduction = 0;

                        $sql = mysqli_query($con, "select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$idd' and qty_billed > '0'") or die(mysqli_error($con));
                        while ($row = mysqli_fetch_object($sql)) {
                            $rcid = $row->id;
                            $descp = $row->descp;
                            $type  = $row->type;
                            $hsn = $row->hsn;
                            $uom = $row->uom;
                            $qty_billed = $row->qty_billed;
                            $qty_actual = $row->qty_actual;
                            $rate = $row->rate;
                            $total = $row->total;
                            $acttotal = $qty_actual * $rate;
                            $totacttotal += $acttotal;
                            $igst = $row->igst;
                            $cgst = $row->cgst;
                            $sgst = $row->sgst;
                            $igstamnt = $row->igstamnt;
                            $cgstamnt = $row->cgstamnt;
                            $sgstamnt = $row->sgstamnt;
                            //$gstamnt = $row->gstamnt;   
                            $gstamntw = $row->gstamnt;
                            $totl = $row->totl;

                            if ($igst > 0) {
                                $totgst = $acttotal * $igst / 100;
                            } else if ($cgst > 0 && $sgst > 0) {
                                $totgst = $acttotal * ($cgst + $sgst) / 100;
                            } else $totgst = 0;

                            $totactgst += $totgst;

                            if (is_numeric($descp)) {

                                $sqlq = mysqli_query($con, "select * from fin_grouping_subtype where status='1' and id='$descp'") or die(mysqli_error($con));
                                while ($rowq = mysqli_fetch_object($sqlq)) {
                                    $descp = $rowq->subtypenm;
                                }
                            }

                            $gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
                            $gst_rate = $igst + $cgst + $sgst;


                            if ($type == 0) {
                                if ($igst != 0 || $cgst != 0 || $sgst != 0) {
                                    $totam -= $total;
                                    $totls -= $totl;
                                    $gstotls -= $gstamntw;
                                } else {
                                    $otherdeduction += $total;
                                }
                            } else if ($type == 1) {
                                $gstotls += $gstamntw;
                                $totam += $total;
                                $totls += $totl;
                            }



                        ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php if ($type == 1) {
                                            echo 'CR';
                                        } else if ($type == 0) {
                                            echo 'DR';
                                        }; ?></td>
                                    <td><?php echo $descp; ?></td>
                                    <td><?php echo $hsn; ?></td>
                                    <td><?php echo $uom; ?></td>
                                    <td><?php echo $qty_billed; ?></td>
                                    <td><?php echo $qty_actual; ?></td>
                                    <td><?php echo $rate; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $igst; ?></td>
                                    <td><?php echo $cgst; ?></td>
                                    <td><?php echo $sgst; ?></td>
                                    <td><?php echo $gstamnt; ?></td>
                                    <td><?php echo $totl; ?></td>
                                </tr>
                            </tbody>
                        <?php
                            $i++;
                        }
                        $totls -= $otherdeduction;
                        $netactualtotl = $totacttotal + $totactgst;
                        ?>
                        <tr>
                            <td style="text-align:right;" colspan="8"><b>Total Amount :- </b></td>
                            <td style="text-align:left;" colspan="1"><?php echo number_format($totam, 2); ?></td>
                            <td style="text-align:right;" colspan="3"><b>Grand Total & GST Total :- </b></td>
                            <td style="text-align:left;" colspan="1"><?php echo number_format($gstotls, 2); ?></td>
                            <td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="table-responsive">
                    <table width="100%" class="table table-striped table-bordered table-hover">
                        <tbody>
                            <tr>
                                <td> <b>Is TCS Applicable ?</b></td>
                                <td><b>
                                        <?php if ($is_tcs == '1') {
                                            echo 'Yes';
                                        } ?>
                                        <?php if ($is_tcs == '0') {
                                            echo 'No';
                                        } ?>
                                    </b>
                                </td>
                                <?php if ($is_tcs == '1') { ?>
                                    <td>
                                        <?php $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `id`= $subtypes AND `status`='1'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                            echo $fthbms->subtypenm;
                                        } ?>
                                    </td>
                                    <td><?= $tcsprcnt ?>%</td>
                                    <td><?php echo $tcstot; ?></td>
                                <?php } ?>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-striped table-bordered table-hover">
                        <thead class="bg-dark">
                            <tr style="background-color:#A5918C;">
                                <th width="20%" style="text-align:center;"></th>
                                <th width="20%" style="text-align:center;">Value</th>
                                <th width="20%" style="text-align:center;">GST</th>
                                <?php
                                if ($is_tcs == '1') {
                                ?>
                                    <th width="20%" style="text-align:center;">TCS</th>
                                <?php
                                }
                                ?>
                                <th width="20%" style="text-align:center;">Total</th>
                            </tr>
                        </thead>
                        <tbody style="text-align: right;">
                            <!-- Sreedhar code for the total ... old code is wrong  totaly -->
                            <?php
                            $billed_val = 0;
                            $billed_gst = 0;
                            $billed_tcs = 0;
                            $billed_tot = 0;
                            $actl_val = 0;
                            $actl_gst = 0;
                            $actl_tcs = 0;
                            $actl_tot = 0;
                            $diff_val = 0;
                            $diff_gst = 0;
                            $diff_tcs = 0;
                            $diff_tot = 0;

                            $sql346 = mysqli_query($con, "SELECT `id`, `sup_id`, `billed_val`, `billed_gst`, `billed_tcs`, `billed_tot`, `actl_val`, `actl_gst`, `actl_tcs`, `actl_tot`, `diff_val`, `diff_gst`, `diff_tcs`, `diff_tot`, `status` FROM `fin_inv_proc_supplier_tcs` WHERE sup_id = '$idd'");

                            if ($sql346 && mysqli_num_rows($sql346) > 0) {
                                while ($row = mysqli_fetch_object($sql346)) {
                                    $billed_val = $row->billed_val;
                                    $billed_gst = $row->billed_gst;
                                    $billed_tcs = $row->billed_tcs;
                                    $billed_tot = $row->billed_tot;
                                    $actl_val     = $row->actl_val;
                                    $actl_gst     = $row->actl_gst;
                                    $actl_tcs     = $row->actl_tcs;
                                    $actl_tot     = $row->actl_tot;
                                    $diff_val     = $row->diff_val;
                                    $diff_gst     = $row->diff_gst;
                                    $diff_tcs     = $row->diff_tcs;
                                    $diff_tot     = $row->diff_tot;
                                }
                            }
                            ?>
                            <tr>
                                <td style="text-align:center;"><b>Billed</b></td>
                                <td><?php echo number_format($billed_val, 2); ?></td>
                                <td><?php echo number_format($billed_gst, 2); ?></td>
                                <?php if ($is_tcs == '1') { ?>
                                    <td><?php echo number_format($billed_tcs, 2); ?></td>
                                <?php } ?>
                                <td><?php echo number_format($billed_tot, 2); ?></td>
                            </tr>
                            <tr>
                                <td style="text-align:center;"><b>Actual</b></td>
                                <td><?php echo number_format($actl_val, 2); ?></td>
                                <td><?php echo number_format($actl_gst, 2); ?></td>
                                <?php if ($is_tcs == '1') { ?>
                                    <td><?php echo number_format($actl_tcs, 2); ?></td>
                                <?php } ?>
                                <td><?php echo number_format($actl_tot, 2); ?></td>
                            </tr>
                            <tr>
                                <td style="text-align:center;"><b>Difference</b></td>
                                <td><?php echo number_format($diff_val, 2); ?></td>
                                <td><?php echo number_format($diff_gst, 2); ?></td>
                                <?php if ($is_tcs == '1') { ?>
                                    <td><?php echo number_format($diff_tcs, 2); ?></td>
                                <?php } ?>
                                <td><?php echo number_format($diff_tot, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval History:</h5>
            </div>
            <div class="panel-body p-1">
                <div class="table-responsive" style="height:200px">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr class="bg-success">
                                <th style="width: 73px;">Sl.NO</th>
                                <th>Status</th>
                                <th>By</th>
                                <th>Date</th>
                                <th>Remark</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <?php  //------------Sreedhar New Code for the approval msg history---------------
                        $sl = 1;
                        if ($descp_for_commercial != '') {
                        ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td>Initial Approved</td>
                                    <td>-------</td>
                                    <td>-----</td>
                                    <td>-----</td>
                                    <td><?php echo $descp_for_commercial; ?></td>
                                </tr>
                            <?php }
                        $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM fin_inv_proc_supplier_history b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.fin_inv_sup_id='$idd' AND b.mrn_id = '$mrnid' ORDER BY b.id");
                        $sl = 0;
                        while ($row4 = mysqli_fetch_assoc($getbmsqr)) {
                            $message = $row4['message'];
                            $created_at = $row4['created_at'];
                            $created_by =  $row4['created_by'];
                            $remarks = $row4['remarks'];
                            $act_status = $row4['act_status'];
                            if ($act_status == 1) {
                                $messg = "Finally Approved";
                                $color = "Green";
                            } else if ($act_status == 0) {
                                $messg =  "Raised";
                                $color = "#ffb019";
                            } else if ($act_status == 6) {
                                $messg = "Rejected";
                                $color = "darkred";
                            } else if ($act_status == 3) {
                                $messg = "Rechecked";
                                $color = "#fb506e";
                            } else {
                                $messg = "passed";
                                $color = "darkblue";
                            }
                            $sl++;
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td style="color:<?= $color ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td><?php echo $created_by_name = $db->getFullName('mstr_emp', "id=$created_by"); ?></td>
                                    <td><?php echo $created_at; ?></td>
                                    <td><?php echo $remarks; ?></td>
                                    <td><?php echo $message; ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                    </table>
                </div>
            </div>

        </div>

        <?php
        $url = "finance/supplierAll/mngsplrinvproc.php";
        $menuid = getMenuById($con, $url);
        $stage_no = $curent_aprvl_stage;
        $status = $apv_status;
        $deptid = getdeptid($con, $created_by2); // to get dept id
        $gettable = 'fin_inv_proc_supplier_history'; //refference table
        $colfield1 = 'fin_inv_sup_id'; //refference table  ref_id column name
        $refdata1 = $idd; //main table id
        $colfield2 = 'created_by'; //reffernece tbale column name
        $colfield3 = 'act_status'; //reffernce table status column name
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $stageColumnHistory= 'stage_no';
        $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id,$subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by2,$stageColumnHistory);
        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        ?>
        <div class="row">
            <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 && $status != 3) { ?>

                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">
                            <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                        </div>
                    </div>

                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                    <div class="tab-content p-0">
                        <?php if ($status != 4) { ?>
                            <div class="tab-pane fade active in" id="approvel-pills">
                                <div class="row">
                                    <form action="util_approve_supp.php" method="post" enctype="multipart/form-data" id="approveformdata">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="approve">
                                                    <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                </label>
                                                <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Message"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                            <input type="hidden" name="previous" value="<?php echo $previous; ?>" id="previous">
                                            <input type="hidden" name="sup_id" value="<?php echo $refdata1; ?>" id="sup_id">
                                            <input type="hidden" name="mrnid" value="<?php echo $mrnid; ?>" id="mrnid">
                                            <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                            <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                            <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                            <input type="hidden" name="creator" value="<?php echo $created_by2; ?>" id="creator">
                                            <button type="submit" name="approve_submit" id="approve_Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="reject-pills">
                                <form action="util_approve_supp.php" method="post" enctype="multipart/form-data" id="cancelformdata">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cancel_rf">
                                                    <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                </label>
                                                <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" placeholder="Message"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                            <input type="hidden" name="previous" value="<?php echo $previous; ?>" id="previous">
                                            <input type="hidden" name="sup_id" value="<?php echo $refdata1; ?>" id="sup_id">
                                            <input type="hidden" name="mrnid" value="<?php echo $mrnid; ?>" id="mrnid">
                                            <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                            <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                            <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                            <input type="hidden" name="creator" value="<?php echo $created_by2; ?>" id="creator">
                                            <button type="submit" name="cancel_submit" id="cancel_submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                    </div>
                </div>

        <?php }
                    } ?>
        </div>



    </section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script>
    $(document).ready(function() {
        $('#approve_Submit').on('click', function(event) {
            var msg = $('#appr_msg').val().trim();
            var sup_id = $("#sup_id").val();
            var menu_id = $("#menu_id").val();
            var status = $("#status").val();
            var stage_no = $("#stage_no").val();
            var creator = $("#creator").val();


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
                $("#approveformdata").submit();
            }

        });
        $('#cancel_submit').on('click', function(event) {
            var msg = $('#cancel_rf').val().trim();

            if (msg === '') {
                $("#cancel_rf").css("border", 'red');
                $("#cancel_rf").css("border", "1px solid red");
                $('#cancel_rf').focus();
                alert('Please provide a recheck reason.');
                return false;
            }

            var confirmAction = confirm("Are you sure you want to Recheck ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the form submission if user cancels
            } else {
                $('#cancelformdata').submit(); // Submit the form if user confirms
            }
        });


    });
</script>


<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);

        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });

    function navigateBack(event) {
        event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLsSupinv');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'supplier_entrylist.php';
            } else if ($previous == 'lst01') {
                $redirectUrl = 'supplierAll/supplier_entrylist.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'mngsplrinvproc.php?tab_type=pending';
            } else if ($previous == 'lst02') {
                $redirectUrl = 'supplierAll/mngsplrinvproc.php';
            } else if ($previous == 'lst3') { // not implemented in pending approval
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
</script>