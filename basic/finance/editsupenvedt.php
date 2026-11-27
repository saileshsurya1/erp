<?php
// require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
include('../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: pfrreport.php
# About Page: This page is used for PFR reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 
# Linked Page(s): 
# Database Tables: 
//======================================================================================

$empid = $_SESSION['ERP_SESS_ID'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$mrnid = $_GET['mrnid'];

$result22 = mysqli_query($con, "SELECT id,is_tcs,subtypes,tcsprcnt,challan_no,challan_dt FROM fin_inv_proc_supplier WHERE mrnid='$mrnid'") or die(mysqli_error($con));
while ($fet = mysqli_fetch_object($result22)) {
    $idd = $fet->id;
    $challan_noeditd = $fet->challan_no;
    $challan_dtedit = $fet->challan_dt;
    $challan_dtedit = date('Y-m-d', strtotime($challan_dtedit));
    $is_tcs = $fet->is_tcs;
    $subtypes = $fet->subtypes;
    $tcsprcnt = $fet->tcsprcnt;
}


$result = mysqli_query($con, "SELECT x.*, x.`unique_id` as `uiq`, y.`inventory_name`, z.`supplier_name`,z.`sup_tin_no`,a.`invc_dte`,a.`dispatch_date`,a.`unique_id`, a.org_name_id as org_id, a.bill_addrss_id as `blst` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`inv_no` = a.`inv_no` AND x.`godwn_id` = a.`godwn_id` AND x.`suplr_name_id` = a.`suplr_name_id` AND x.`status`='1' AND x.`id`='$mrnid'") or die(mysqli_error($con));

while ($fet = mysqli_fetch_object($result)) {

    $idm = $fet->id;
    $supplier_name = $fet->supplier_name;
    $suplr_name_id = $fet->suplr_name_id;
    $challan_no = $fet->inv_no;
    $challan_dt = $fet->invc_dte;
    $dispatch_dt = $fet->dispatch_date;
    $mrn_dte = $fet->mrn_dte;
    $unique_id = $fet->unique_id;
    $uiq = $fet->uiq;
    $orgnstn = $fet->org_id;
    $blst = $fet->blst;
    $sup_tin_no = $fet->sup_tin_no;
    $mrn_attachment = $fet->mrn_attachment;
    $challan_dt = date('d-m-Y', strtotime($challan_dt));
    $mrn_dte = date('d-m-Y', strtotime($mrn_dte));
}

$pos_no = "";
//=============multiple po===========
$po_array = array();
$results1 = mysqli_query($con, "SELECT DISTINCT(po_no) FROM prj_dispatch_initial_po_material WHERE ref_inv_no='$challan_no' AND status='1' AND dispatched_qty>0 AND modl_id IN(SELECT mrn_matid FROM prj_mrn_material_received WHERE unique_id IN(SELECT id FROM prj_mrn WHERE suplr_name_id=$suplr_name_id AND inv_no='$challan_no' AND status='1' AND is_cancel='0' AND is_supplier_assign='1'))") or die(mysqli_error($con));
while ($fet1 = mysqli_fetch_object($results1)) {
    $po_array[] = trim($fet1->po_no);
}
$po_string = implode(",", $po_array);
$po_string = trim($po_string);
$pos_no = $po_array[0];
//=============multiple po===========


$supl_gst = "";
$org_gst = "";
$addrs_1 = "";
$addrs_2 = "";
$addrs_3 = "";

$qry0 = mysqli_query($con, "SELECT sup_tin_no,supplier_address FROM prj_supplier WHERE id=$suplr_name_id") or die(mysqli_error($con));
while ($qry0res = mysqli_fetch_object($qry0)) {
    $supl_gst = $qry0res->sup_tin_no;
    $suplr_addr = $qry0res->supplier_address;
}
$gstt = mysqli_query($con, "SELECT x.*,y.gst_no as org_gst, y.addrs_1 as addr_1, y.addrs_2 as addr_2, y.addrs_3 as addr_3 FROM prj_po_order x, pur_address y WHERE x.bill_addrss_id = y.id AND x.po_no = '$pos_no'") or die(mysqli_error($con));
while ($fe = mysqli_fetch_object($gstt)) {
    $org_gst = $fe->org_gst;
    $addrs_1 = $fe->addr_1;
    $addrs_2 = $fe->addr_2;
    $addrs_3 = $fe->addr_3;
    $fulladdr = $addrs_1 . ' , ' . $addrs_2 . ' , ' . $addrs_3;
}


$supl_gsts = substr($supl_gst, 0, 2);
$org_gsts = substr($org_gst, 0, 2);
$igt = "";
$csgt = "";

if ($org_gsts != $supl_gsts) {
    $igt = 'disabled="disabled";';
} else {
    $csgt = 'disabled="disabled";';
}

$material_name = "";
$hsn_code = "";
$trnst_uom = "";
$trnst_ordr_qty = "";
$trnst_dip_qty = "";


$sqw = mysqli_query($con, "SELECT x.*,y.`material_name`,y.`hsn_code` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`='$mrnid'") or die(mysqli_error($con));
$totcntw = mysqli_num_rows($sqw);

if (isset($_POST['save'])) // Add query
{

    // invno suplr_id ponm invdt trnsrefno dispdt org
    // echo"<pre>";print_r($_POST);echo"</pre>";exit();


    $unique_id = $_POST['unique_id'];
    $uiq = $_POST['uiq'];
    $mrnid = $_POST['mrnid'];
    $challan_no = $_POST['invno'];
    $suplr_id = $_POST['suplr_id'];
    $po_no = $_POST['ponm'];
    $challan_dt = $_POST['invdt'];
    $transit_ref_no = $_POST['trnsrefno'];
    $dispatch_dt = $_POST['dispdt'];
    $descp = $_POST['descpu'];
    $empid = $_SESSION['ERP_SESS_ID'];
    $org = $_POST['org'];
    $istcs = $_POST['istcs'];
    $subtypes = $_POST['subtypes'];
    $tcsprcnt = $_POST['tcsprcnt'];
    $tcstot = $_POST['tcstot'];
    $tam = $_POST['tam'];


    $amtms = $_POST['amtms'];

    $voucher_doc = $_POST['voucher_doc'];
    $forfilemove = $_FILES['voucher_in'];

    $bil_amnt = $_POST['amtms'];    // Billed total value wihout gst
    $bil_gst = $_POST['qtybill_gst'];  // Billed total GST
    $bil_tcs = $_POST['bil_tcs'];   // 	Billed TCS VALUE
    $bil_tots = $_POST['bil_Gtot_val'];  // Billed Total wih gst and tcs
    $act_amnt = $_POST['actul_val'];   // Acutal total value without GST
    $act_gst = $_POST['actulTot_gst'];  // Actual gst amount 
    $act_tcs = $_POST['actual_tcs']; //Actual TCS value
    $act_tots = $_POST['Actual_tot_val']; //Actual Total amount with GST & Va
    $dif_amnt = $_POST['diffr'];    //differ total amount without gst
    $dif_gst = $_POST['diffr_gst']; // differe gst amount
    $dif_tcs = $_POST['diffr_tcs']; // differ tcs amount 
    $dif_tot = $_POST['diffr_gst_tot']; // differ total amount wiht gst and tcs


    if (!empty($forfilemove['name'])) {
        $uploadDir = '../purchase/panel/mrn_acceptance_attachment/';
        $originalExtension = pathinfo($_FILES['voucher_in']['name'], PATHINFO_EXTENSION);
        $timestamp = date("Y-m-d_H-i-s");
        $filenameInDatabase = $timestamp = date("YmdHis") . '.' . $originalExtension;
        $uploadedFile = $uploadDir . $timestamp;
        if (move_uploaded_file($_FILES['voucher_in']['tmp_name'], $uploadedFile)) {
            $voucher_doc = $filenameInDatabase;
        } else {
            echo "Error uploading file.";
            exit();
        }
        $update = mysqli_query($con, "UPDATE prj_mrn SET `mrn_attachment` = '$voucher_doc' WHERE id='$mrnid'");
    }

    if ($istcs == '1') {
        $subtypes = $_POST['subtypes'];
        $tcsprcnt = $_POST['tcsprcnt'];
        $tcstot = $_POST['tcstot'];
    } else {
        $subtypes = "";
        $tcsprcnt = 0;
        $tcstot = 0;
    }

    $challan_dt = date('Y-m-d', strtotime($challan_dt));
    $dispatch_dt = date('Y-m-d', strtotime($dispatch_dt));
    $created_on = date('Y-m-d H:i:s');
    $created_on1 = date('Y-m-d');

    $insqry = mysqli_query($con, "UPDATE fin_inv_proc_supplier SET challan_no= '$challan_no', voucher_doc = '$voucher_doc', challan_dt = '$challan_dt',apv_status=0,curent_aprvl_stage=0,created_by = '$empid',created_on = '$created_on',status = '1',is_tcs = '$istcs',subtypes = '$subtypes',tcsprcnt = '$tcsprcnt',tcstot = '$tcstot' WHERE mrnid = '$mrnid'") or die(mysqli_error($con));


    $getid = mysqli_query($con, "SELECT id FROM `fin_inv_proc_supplier` WHERE `mrnid` = '$mrnid'");
    while ($res = mysqli_fetch_object($getid)) {
        $lastid = $res->id;
    }

    $delete1 = mysqli_query($con, "DELETE FROM `fin_inv_proc_meterial` WHERE `inv_supplier_id` = '$lastid'");


    $his_dynamic = mysqli_query($con, "INSERT INTO `fin_inv_proc_supplier_history`(`fin_inv_sup_id`, `mrn_id`, `message`,  `created_at`, `created_by`, `remarks`, `stage_no`, `act_status`) VALUES ('$lastid','$mrnid','$descp','$created_on','$empid','Updated','0','0')");


    $mcnt = count($_POST['material_name']);
    for ($i = 0; $i < $mcnt; $i++) {

        if (isset($_POST['material_name'][$i])) {
            $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
        } else {
            $material_name = "";
        }
        if (isset($_POST['type2'][$i])) {
            $type = mysqli_real_escape_string($con, $_POST['type2'][$i]);
            if ($type == 'Cr') $type = 1;
            else if ($type == 'Dr') $type = 0;
        } else {
            $type = "";
        }

        if (isset($_POST['hsn_code'][$i])) {
            $hsn_code = mysqli_real_escape_string($con, $_POST['hsn_code'][$i]);
        } else {
            $hsn_code = 0;
        }
        if (isset($_POST['trnst_uom'][$i])) {
            $trnst_uom = mysqli_real_escape_string($con, $_POST['trnst_uom'][$i]);
        } else {
            $trnst_uom = 0;
        }
        if (isset($_POST['trnst_ordr_qty'][$i])) {
            $trnst_ordr_qty = mysqli_real_escape_string($con, $_POST['trnst_ordr_qty'][$i]);
        } else {
            $trnst_ordr_qty = 0;
        }
        if (isset($_POST['trnst_dip_qty'][$i])) {
            $trnst_dip_qty = mysqli_real_escape_string($con, $_POST['trnst_dip_qty'][$i]);
        } else {
            $trnst_dip_qty = 0;
        }
        if (isset($_POST['rt'][$i])) {
            $rt = mysqli_real_escape_string($con, $_POST['rt'][$i]);
        } else {
            $rt = 0;
        }
        if (isset($_POST['amnt'][$i])) {
            $amnt = mysqli_real_escape_string($con, $_POST['amnt'][$i]);
        } else {
            $amnt = 0;
        }
        if (isset($_POST['amntss'][$i])) {
            $amntss = mysqli_real_escape_string($con, $_POST['amntss'][$i]);
        } else {
            $amntss = 0;
        }
        if (isset($_POST['igst'][$i])) {
            $igst = mysqli_real_escape_string($con, $_POST['igst'][$i]);
        } else {
            $igst = 0;
        }
        if (isset($_POST['igstamnt'][$i])) {
            $igstamnt = mysqli_real_escape_string($con, $_POST['igstamnt'][$i]);
        } else {
            $igstamnt = 0;
        }
        if (isset($_POST['igstamnt_actl'][$i])) {
            $igstamnt_actl = mysqli_real_escape_string($con, $_POST['igstamnt_actl'][$i]);
        } else {
            $igstamnt_actl = 0;
        }
        if (isset($_POST['sgst'][$i])) {
            $sgst = mysqli_real_escape_string($con, $_POST['sgst'][$i]);
        } else {
            $sgst = 0;
        }
        if (isset($_POST['sgstamnt'][$i])) {
            $sgstamnt = mysqli_real_escape_string($con, $_POST['sgstamnt'][$i]);
        } else {
            $sgstamnt = 0;
        }
        if (isset($_POST['sgstamnt_actl'][$i])) {
            $sgstamnt_actl = mysqli_real_escape_string($con, $_POST['sgstamnt_actl'][$i]);
        } else {
            $sgstamnt_actl = 0;
        }
        if (isset($_POST['cgst'][$i])) {
            $cgst = mysqli_real_escape_string($con, $_POST['cgst'][$i]);
        } else {
            $cgst = 0;
        }
        if (isset($_POST['cgstamnt'][$i])) {
            $cgstamnt = mysqli_real_escape_string($con, $_POST['cgstamnt'][$i]);
        } else {
            $cgstamnt = 0;
        }
        if (isset($_POST['cgstamnt_actl'][$i])) {
            $cgstamnt_actl = mysqli_real_escape_string($con, $_POST['cgstamnt_actl'][$i]);
        } else {
            $cgstamnt_actl = 0;
        }
        if (isset($_POST['gstamnt'][$i])) {
            $gstamnt = mysqli_real_escape_string($con, $_POST['gstamnt'][$i]);
        } else {
            $gstamnt = 0;
        }
        if (isset($_POST['gstamnt_actl'][$i])) {
            $gstamnt_actl = mysqli_real_escape_string($con, $_POST['gstamnt_actl'][$i]);
        } else {
            $gstamnt_actl = 0;
        }
        if (isset($_POST['totalamnt'][$i])) {
            $totalamnt = mysqli_real_escape_string($con, $_POST['totalamnt'][$i]);
        } else {
            $totalamnt = 0;
        }
        if (isset($_POST['totalamntss'][$i])) {
            $totalamntss = mysqli_real_escape_string($con, $_POST['totalamntss'][$i]);
        } else {
            $totalamntss = 0;
        }


        $query = "INSERT INTO `fin_inv_proc_meterial` (`inv_supplier_id`, `descp`,`type`, `hsn`, `uom`, `qty_billed`, `qty_actual`, `rate`, `total`,`igst`,`igstamnt`,`cgst`,`cgstamnt`,`sgst`,`sgstamnt`,`gstamnt`,`totl`, `created_by`, `created_on`, `status`) VALUES ('$lastid','$material_name','$type','$hsn_code','$trnst_uom','$trnst_ordr_qty','$trnst_dip_qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$gstamnt','$totalamnt','$empid','$created_on','1')";

        $sql = mysqli_query($con, $query) or die(mysqli_error($con));
    }




    $delete1 = mysqli_query($con, "DELETE FROM `fin_inv_proc_supplier_tcs` WHERE `sup_id` = '$lastid'");

    $quq = "INSERT INTO `fin_inv_proc_supplier_tcs` (sup_id, billed_val, billed_gst, billed_tcs, billed_tot, actl_val, actl_gst, actl_tcs, actl_tot, diff_val, diff_gst, diff_tcs, diff_tot) VALUES ('$lastid', '$bil_amnt', '$bil_gst', '$bil_tcs', '$bil_tots', '$act_amnt', '$act_gst', '$act_tcs', '$act_tots', '$dif_amnt', '$dif_gst', '$dif_tcs', '$dif_tot')";

    $srq = mysqli_query($con, $quq) or die(mysqli_error($con));




    if ($insqry) {
        //=========Work Flow Notification============
        $created_on = date('Y-m-d H:i:s');
        $url = "finance/supplierAll/mngsplrinvproc.php";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $sessionid);
        $requestdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` =$sessionid");
        $requestrecord = mysqli_fetch_assoc($requestdetails);
        $creatornm = $requestrecord['fullname'];
        $employeeid = getapprover($con, $menuid, 0, 0, '', '', $deptid, '', $sessionid);
        $notificationmsg = " Supplier Invoice Created   by :  " . $creatornm . " and pending for Approval from your side. "; //notification msg to next apprver
        sendWfnotification($con, $notificationmsg, $lastid, "Supplier Invoice", '', '', $employeeid, "finance/supplierAll/supenvedt_fin.php?id=$lastid", $sessionid);
        //=========Work Flow Notification============

?>
        <script>
            alert('Assign Successfully .......');
            document.location = "supplierAll/supplier_entrylist.php?tab_type=reject";
        </script>
<?php

    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Invoice Details : Suryam Group</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <link href="../css/timeline.css" rel="stylesheet">

    <link href="../css/startmin.css" rel="stylesheet">

    <link href="../css/morris.css" rel="stylesheet">

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <script src="../js/jquery.min.js"></script>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            startclock();
        });

        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        setInterval(function() {
            //getTcs();   
        }, 2000);
    </script>

    <script>
        function callme() {
            var attachInput = document.getElementById('voucher_in');
            var attachvalue = attachInput.files;
            $("#voucher_input").val(attachvalue);
        }

        function validateform() {

            var invno = $("#invno").val();
            var invdt = $("#invdt").val();
            var istcs = $("#istcs").val();
            var subtypes = $("#subtypes").val();
            var tcsprcnt = $("#tcsprcnt").val();
            var descpu = $("#descpu").val();
            var suplr_st = $("#suplr_st").val();
            var orgs_st = $("#orgs_st").val();
            var material_name = $("#material_name").val();
            var hsn_code = $("#hsn_code").val();
            var trnst_uom = $("#trnst_uom").val();
            var trnst_ordr_qty = $("#trnst_ordr_qty").val();
            var trnst_dip_qty = $("#trnst_dip_qty").val();
            var ismatt = '';
            var gsttype = '';
            var isrtempty = '';
            var isrtinvalid = 0;
            var isigstempty = '';
            var iscgstempty = '';
            var issgstempty = '';
            if (suplr_st == orgs_st) {
                gsttype = 2;
            } else {
                gsttype = 1;
            }

            if (invno == "") {
                $("#invno").focus();
                $("#errorMsg").html("Challan No. Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (invdt == "") {
                $("#invdt").focus();
                $("#errorMsg").html("Challan Date Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            }
            debugger;
            $(".material_name").each(function(item) {
                ismatt = 1;
                var material_name = $(this).val();
                var hsn_code = $(this).parent().parent().find('.hsn_code').val();
                var trnst_uom = $(this).parent().parent().find('.trnst_uom').val();
                var trnst_ordr_qty = $(this).parent().parent().find('.trnst_ordr_qty').val();
                var trnst_dip_qty = $(this).parent().parent().find('.trnst_dip_qty').val();
                var rt = $(this).parent().parent().find('.rt').val();
                var igst = $(this).parent().parent().find('.igst').val();
                var cgst = $(this).parent().parent().find('.cgst').val();
                var sgst = $(this).parent().parent().find('.sgst').val();
                if (material_name == "") {
                    $('select[name="material_name[]"]').select2('focus');
                    $('select[name="material_name[]"]').select2('open');
                    $("#errorMsg").html("! Material Name Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (hsn_code == "") {
                    $("#errorMsg").html("! HSN Code Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.hsn_code').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_uom == "") {
                    $("#errorMsg").html("! UOM Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_uom').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_ordr_qty == "") {
                    $("#errorMsg").html("! Quantity Billed Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_ordr_qty').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_dip_qty == "") {
                    $("#errorMsg").html("! Quantity Actual Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_dip_qty').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (rt == "") {
                    $("#errorMsg").html("! Rate is Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.rt').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (isNaN(rt)) {
                    $("#errorMsg").html("! Rate is Invalid");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.rt').focus();
                    isrtinvalid = Number(isrtinvalid + 1);
                    return false;
                } else if (gsttype == 1 && igst == "") {
                    $("#errorMsg").html("! IGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.igst').focus();
                    isigstempty = Number(isigstempty + 1);
                    return false;
                } else if (gsttype == 2 && cgst == "") {
                    $("#errorMsg").html("! CGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.cgst').focus();
                    iscgstempty = Number(iscgstempty + 1);
                    return false;
                } else if (gsttype == 2 && sgst == "") {
                    $("#errorMsg").html("! SGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.sgst').focus();
                    issgstempty = Number(issgstempty + 1);
                    return false;
                }
            });

            if (isrtempty > 0 || isrtinvalid > 0 || isigstempty > 0 || iscgstempty > 0 || issgstempty > 0) {
                return false;
            } else if (ismatt == "") {
                $("#errorMsg").html("! Material Details Required");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == "") {
                $("#istcs").focus();
                $("#errorMsg").html("TCS Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == 1 && subtypes == "") {
                $("#subtypes").focus();
                $("#errorMsg").html("TCS Head Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == 1 && tcsprcnt == "") {
                $("#tcsprcnt").focus();
                $("#errorMsg").html("TCS % Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (descpu == "") {
                $("#descpu").focus();
                $("#errorMsg").html("Description Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else {
                $("#errorMsg").html("");
                $("#errorDiv").hide();
                return true;
            }
        }

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) //for allowing decimal
                return false;
            return true;
        }
    </script>

    <script>
        function getTot(id) {
            var rate = document.getElementById('rate' + id).value;
            var trnst_ordr_qty = document.getElementById('trnst_ordr_qty' + id).value;
            var totss = parseFloat(rate) * parseFloat(trnst_ordr_qty);
            document.getElementById('tot' + id).value = totss;

        }
    </script>

</head>

<body onload="getValues()">
    <script>
        $(document).ready(function() {
            var max_fields = 100;
            var wrapper = $("#aptbl");
            var add_button = $("#addrem");
            var x = 1;
            var dynamicid = 0;
            // Function to handle adding new rows
            $(add_button).click(function(e) {
                e.preventDefault();
                if (x < max_fields) {
                    x++;

                    var newRow = `<tr>
				<td>
					<select class="form-control select2 type" name="type2[]" id="type${dynamicid}" onchange="getValues()">
						<option value="1">Cr</option>
						<option value="0">Dr</option>
					</select>
				</td>
                    <td>
                        <select name="material_name[]" class="material_name form-control select2">
                            <option value="">---Select---</option>
                            <?php
                            $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype` where `status`='1'");
                            while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                echo '<option value="' . $fthbms->subtypenm . '">' . $fthbms->subtypenm . '</option>';
                            }
                            ?>
                        </select>
                    </td>
                    <td><input type="text" name="hsn_code[]" class="hsn_code form-control"></td>
                    <td><input type="text" name="trnst_uom[]" class="trnst_uom form-control"></td>
                    <td><input type="text" name="trnst_ordr_qty[]" class="trnst_ordr_qty form-control" onkeyup="getValues()" onkeypress="return isNumberKey(event)"></td>
                    <td><input type="text" name="trnst_dip_qty[]" class="trnst_dip_qty form-control" onkeyup="getValues()" onkeypress="return isNumberKey(event)"></td>
                    <td><input type="text" name="rt[]" class="rt form-control" onkeyup="getValues()" onkeypress="return isNumberKey(event)"></td>
                    <td><input type="text" name="amnt[]" id="amnt${dynamicid}" class="form-control" readonly><input type="hidden" name="amntss[]" id="amntss" class="form-control"></td>
                    <td>
                        <select name="igst[]" class="igst form-control" <?php echo $csgt; ?> onchange="getgValues()">
                            <option value="">Select</option>
                            <?php
                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'");
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                echo '<option value="' . $rsm['intstrate'] . '">' . $rsm['gstslab'] . '</option>';
                            }
                            ?>
                        </select>
				<input type="hidden" name="igstamnt[]" value="" >
                    </td>
                   
                    <td>
                        <select name="cgst[]" class="cgst form-control" <?php echo $igt; ?> onchange="getgValues()">
                            <option value="">Select</option>
                            <?php
                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'");
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                echo '<option value="' . $rsm['intstrate'] . '">' . $rsm['gstslab'] . '</option>';
                            }
                            ?>
                        </select>
				<input type="hidden" name="cgstamnt[]" value="" >
                    </td>
                  
                    <td>
                        <select name="sgst[]" class="sgst form-control" <?php echo $igt; ?> onchange="getgValues()">
                            <option value="">Select</option>
                            <?php
                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'");
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                echo '<option value="' . $rsm['intstrate'] . '">' . $rsm['gstslab'] . '</option>';
                            }
                            ?>
                        </select>
				<input type="hidden" name="sgstamnt[]" value="" >
                    </td>
                    
                    <td><input type="text" name="gstamnt[]" id="gstamnt${dynamicid}" class="form-control" style="pointer-events:none;" readonly></td>
                    <td><input type="text" name="totalamnt[]" id="totalamnt${dynamicid}" class="form-control" style="pointer-events:none;" readonly>
				<input type="hidden" name="totalamntss[]" id="totalamntss${dynamicid}" class="form-control" style="pointer-events:none;" readonly>
			  </td>
                    <td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td>
                </tr>`;

                    $(wrapper).append(newRow);
                    $(".select2").select2();
                } else {
                    alert('Maximum ' + max_fields + ' groups are allowed.');
                }
            });

            $(wrapper).on("click", ".remove_field", function(e) {
                e.preventDefault();
                $(this).parent().remove();
                x--;
                getValues();
            });
            $(wrapper).on("keydown", "input", function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                }
            });

            $('.select2').select2();

            $('#istcs').change(function() {
                var itv = $('#istcs').val();
                var tcstot = $('#tcstot').val();
                var tam = $('#tam').val();
                if (itv == 1) {
                    $('#tcstable').show();
                    $('.choice').show();
                    // getTcs();
                    getValues();
                } else if (itv == 0) {
                    $('#tcstable').hide();
                    $('.choice').hide();
                    $("#tam").val(tam - tcstot);
                    getValues();
                } else {
                    $("#tam").val(tam);
                }
            });
        });

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) // Allow decimal point (.)
                return false;
            return true;
        }
    </script>
    <script>
        function validateform() {
            var invno = $("#invno").val();
            var invdt = $("#invdt").val();
            var istcs = $("#istcs").val();
            var subtypes = $("#subtypes").val();
            var tcsprcnt = $("#tcsprcnt").val();
            var descpu = $("#descpu").val();
            var suplr_st = $("#suplr_st").val();
            var orgs_st = $("#orgs_st").val();
            var material_name = $("#material_name").val();
            var hsn_code = $("#hsn_code").val();
            var trnst_uom = $("#trnst_uom").val();
            var trnst_ordr_qty = $("#trnst_ordr_qty").val();
            var trnst_dip_qty = $("#trnst_dip_qty").val();
            var ismatt = '';
            var gsttype = '';
            var isrtempty = '';
            var isrtinvalid = 0;
            var isigstempty = '';
            var iscgstempty = '';
            var issgstempty = '';
            if (suplr_st == orgs_st) {
                gsttype = 2;
            } else {
                gsttype = 1;
            }

            if (invno == "") {
                $("#invno").focus();
                $("#errorMsg").html("Challan No. Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (invdt == "") {
                $("#invdt").focus();
                $("#errorMsg").html("Challan Date Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            }
            debugger;
            $(".material_name").each(function(item) {
                ismatt = 1;
                var material_name = $(this).val();
                var hsn_code = $(this).parent().parent().find('.hsn_code').val();
                var trnst_uom = $(this).parent().parent().find('.trnst_uom').val();
                var trnst_ordr_qty = $(this).parent().parent().find('.trnst_ordr_qty').val();
                var trnst_dip_qty = $(this).parent().parent().find('.trnst_dip_qty').val();
                var rt = $(this).parent().parent().find('.rt').val();
                var igst = $(this).parent().parent().find('.igst').val();
                var cgst = $(this).parent().parent().find('.cgst').val();
                var sgst = $(this).parent().parent().find('.sgst').val();
                if (material_name == "") {
                    $("#errorMsg").html("! Material Name Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $('select[name="material_name[]"]').select2('focus');
                    $('select[name="material_name[]"]').select2('open');
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (hsn_code == "") {
                    $("#errorMsg").html("! HSN Code Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.hsn_code').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_uom == "") {
                    $("#errorMsg").html("! UOM Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_uom').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_ordr_qty == "") {
                    $("#errorMsg").html("! Quantity Billed Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_ordr_qty').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (trnst_dip_qty == "") {
                    $("#errorMsg").html("! Quantity Actual Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.trnst_dip_qty').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (rt == "") {
                    $("#errorMsg").html("! Rate is Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.rt').focus();
                    isrtempty = Number(isrtempty + 1);
                    return false;
                } else if (isNaN(rt)) {
                    $("#errorMsg").html("! Rate is Invalid");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.rt').focus();
                    isrtinvalid = Number(isrtinvalid + 1);
                    return false;
                } else if (gsttype == 1 && igst == "") {
                    $("#errorMsg").html("! IGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.igst').focus();
                    isigstempty = Number(isigstempty + 1);
                    return false;
                } else if (gsttype == 2 && cgst == "") {
                    $("#errorMsg").html("! CGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.cgst').focus();
                    iscgstempty = Number(iscgstempty + 1);
                    return false;
                } else if (gsttype == 2 && sgst == "") {
                    $("#errorMsg").html("! SGST Required");
                    $("#errorDiv").show().delay(6000).fadeOut();
                    $(this).parent().parent().find('.sgst').focus();
                    issgstempty = Number(issgstempty + 1);
                    return false;
                }
            });

            if (isrtempty > 0 || isrtinvalid > 0 || isigstempty > 0 || iscgstempty > 0 || issgstempty > 0) {
                return false;
            } else if (ismatt == "") {
                $("#errorMsg").html("! Material Details Required");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == "") {
                $("#istcs").focus();
                $("#errorMsg").html("TCS Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == 1 && subtypes == "") {
                $("#subtypes").focus();
                $('select[name="subtypes"]').select2('open');
                $("#errorMsg").html("TCS Head Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (istcs == 1 && tcsprcnt == "") {
                $("#tcsprcnt").focus();
                $("#errorMsg").html("TCS % Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else if (descpu == "") {
                $("#descpu").focus();
                $("#errorMsg").html("Description Required.");
                $("#errorDiv").show().delay(5000).fadeOut();
                return false;
            } else {
                $("#errorMsg").html("");
                $("#errorDiv").hide();
                $(".select2").prop('disabled', false);
                return true;
            }
        }

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) //for allowing decimal
                return false;
            return true;
        }
    </script>
    <script>
        $(document).ready(function() {
            var itv = <?php echo $is_tcs; ?>;
            if (itv == 1) {
                $('#tcstable').show();
                $('.choice').show();
                //getTcs();
            }

            function goBack() {
                window.location.href = 'supplier_entrylist.php';
            }

        })
    </script>


    <div id="wrapper" style="overflow: hidden;">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php');
            ?>
        </nav>
        <div id="">
            <div class="row">
                <div class="col-lg-12" style="margin-bottom:60px;">
                </div>
            </div>

            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <!-- /.row -->
                <div class="row" style="margin: auto;">
                    <div class="col-lg-12">
                        <span style="float:right;">
                            <a href="../finance/supplierAll/supplier_entrylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                        </span>
                        <?php if (isset($msg)) {
                            echo "<i style=color:#33D15B;>" . $msg . "</i>";
                        } ?>


                        <legend>
                            <h5><b style="color: #0e6b6b;">Supplier:</b></h5>
                        </legend>

                        <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $unique_id; ?>">
                        <input type="hidden" name="uiq" id="uiq" value="<?php echo $uiq; ?>">
                        <input type="hidden" name="mrnid" id="mrnid" value="<?php echo $mrnid; ?>">

                        <div class="row" style="margin-top: 20px;">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="invno">Challan No.</label>
                                    <input type="text" class="form-control" name="invno" id="invno" placeholder="Challan No......." autocomplete="off" value="<?php echo $challan_noeditd; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="suplnm">Supplier Name</label>
                                    <input type="hidden" name="suplr_id" id="suplr_id" value="<?php echo $suplr_name_id; ?>">
                                    <input type="text" class="form-control" name="suplnm" id="suplnm" readonly autocomplete="off" value="<?php echo $supplier_name; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="suplnm">Supplier Address.</label>
                                    <input type="text" class="form-control" name="suplr_addr" id="suplr_addr" readonly autocomplete="off" value="<?php echo $suplr_addr; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="suplnm">Supplier GST No.</label>
                                    <input type="text" class="form-control" name="suplr_gst" id="suplr_gst" readonly autocomplete="off" value="<?php echo $supl_gst; ?>">
                                    <input type="hidden" id="suplr_st" value="<?= substr($supl_gst, 0, 2) ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="ponm">P.O No.</label>
                                    <input type="text" class="form-control" name="ponm" id="ponm" readonly placeholder="P.O No. ......." autocomplete="off" value="<?php echo $po_string; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="invdt">Challan Date</label>
                                    <input type="date" class="form-control" name="invdt" id="invdt" placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo $challan_dtedit; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="trnsrefno">Transit Reference No.</label>
                                    <input type="text" class="form-control" name="trnsrefno" id="trnsrefno" readonly placeholder="Transit reference no." autocomplete="off" value="">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="dispdt">MRN Date</label>
                                    <input type="text" class="form-control" name="dispdt" id="dispdt" readonly placeholder="DD/MM/YYYY" autocomplete="off" value="<?php echo $mrn_dte; ?>">
                                </div>
                            </div>


                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="dispdt">Organization</label>
                                    <select name="org" id="org" class="form-control" style="pointer-events:none;" readonly>
                                        <option value="">-- Select Organization --</option>
                                        <?php
                                        $sqr = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));
                                        while ($rrr = mysqli_fetch_object($sqr)) {
                                            $oid = $rrr->id;
                                            $organisation_nm = $rrr->organisation;
                                        ?>
                                            <option value="<?php echo $oid; ?>" <?php if ($oid == $orgnstn) {
                                                                                    echo 'selected';
                                                                                } ?>><?php echo $organisation_nm; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="trnsrefno">Organization Address.</label>
                                    <input type="text" class="form-control" name="orgs_addr" id="orgs_addr" readonly autocomplete="off" value="<?php echo $fulladdr; ?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="trnsrefno">Organization GST No.</label>
                                    <input type="text" class="form-control" name="orgs_gst" id="orgs_gst" readonly autocomplete="off" value="<?php echo $org_gst; ?>">
                                    <input type="hidden" id="orgs_st" value="<?= substr($org_gst, 0, 2) ?>">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="form-group" style="text-align:right;">
                    <div class="col-lg-12 mb-2">
                        <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary" value="+ Add">
                    </div>
                </div>


                <div class="row" style="margin: auto;">
                    <div class="col-lg-12">
                        <table id="aptbl" width="100%" class="table table-bordered " border="1">
                            <tr>
                                <th>Type</th>
                                <th width="16%">Description</th>
                                <th width="5%">HSN Code</th>
                                <th width="5%">UOM</th>
                                <th width="7%">QTY Billed</th>
                                <th width="7%">QTY Actual</th>
                                <th width="7%">Rate</th>
                                <th width="6%">Amount</th>
                                <th width="8%">IGST</th>
                                <th width="8%">CGST</th>
                                <th width="8%">SGST</th>
                                <th width="7%">GST Amount</th>
                                <th width="7%">Total</th>
                                <th width="3%">Action</th>
                            </tr>

                            <?php
                            $amntt = 0;
                            $totalamnts = 0;
                            $gsttot = 0;
                            $totbillgstamnt = 0;
                            $actgst = 0;
                            $actualval = 0;
                            $sq = mysqli_query($con, "SELECT * FROM fin_inv_proc_meterial WHERE inv_supplier_id = '$idd' AND status='1'") or die(mysqli_error($con));
                            $totcnt = mysqli_num_rows($sq);
                            for ($i = 0; $i < $totcnt; $i++) {
                                $fet = mysqli_fetch_object($sq);
                                $mattype = 0;
                                $matexit = 0;
                                $type = $fet->type;

                                $material_name = $fet->descp;
                                $material_name1 = ucwords(strtolower($material_name));
                                $hsn_code = $fet->hsn;
                                $trnst_uom = $fet->uom;
                                $trnst_ordr_qty = $fet->qty_billed;
                                $trnst_dip_qty = $fet->qty_actual;
                                $rate = $fet->rate;
                                $amnt = $fet->total;
                                $amnt = number_format((float)$amnt, 2, '.', '');
                                $igst = $fet->igst;
                                $cgst = $fet->cgst;
                                $sgst = $fet->sgst;
                                $igstamnt = $fet->igstamnt;
                                $cgstamnt = $fet->cgstamnt;
                                $sgstamnt = $fet->sgstamnt;
                                $totbillgstamnt += $gstamnt = $fet->gstamnt;
                                $totl = $fet->totl;
                                $amntt = $amntt + $amnt;
                                $amntt = number_format((float)$amntt, 2, '.', '');
                                if ($type == 0) {
                                    $cr = '';
                                    $dr = 'selected';
                                    $a = 'Dr';
                                    $totalamnts = $totalamnts - $totl;
                                } else {
                                    $cr = 'selected';
                                    $dr = '';
                                    $a = 'Cr';
                                }
                                $totalamnts = $totalamnts + $totl;

                                $totalamnts = number_format((float)$totalamnts, 2, '.', '');
                                $gsttot = $igstamnt + $cgstamnt + $sgstamnt;
                                $actval = $trnst_dip_qty * $rate;
                                $actgstcent = $igst + $cgst + $sgst;
                                $actgst += $actval * $actgstcent / 100;
                                $actualval += $actval;

                                $material_name = mysqli_real_escape_string($con, $material_name);

                                $sqi = mysqli_query($con, "SELECT x.*, 
                                           y.mrnid as supmrnid, 
                                           y.id as invoicid, 
                                           s.material_name,
                                           u.descp  
                                    FROM prj_mrn_material_received x 
                                    LEFT JOIN prj_material s ON x.mrn_matid = s.id 
                                    LEFT JOIN fin_inv_proc_supplier y ON y.mrnid = x.unique_id 
                                    LEFT JOIN fin_inv_proc_meterial u ON y.id = u.inv_supplier_id AND u.descp = s.material_name 
                                    WHERE u.descp = \"$material_name\" AND y.id = \"$idd\" ");

                                $matexit = mysqli_num_rows($sqi);
                                if ($matexit == 0) {
                                    $mattype = 1;
                                } else {
                                    $mattype = 0;
                                } //mattype  = 1 mens it is newly added 

                            ?>
                                <tr class="calculate_row">
                                    <td>
                                        <?php if ($mattype == 0) { ?>
                                            <input type="text" class="form-control" name="type2[]" id="type<?php echo $i; ?>" onchange="getValues()" style="pointer-events:none;" value="<?php echo $a; ?>" readonly autocomplete="off">
                                        <?php  } else { ?>
                                            <select class="form-control select2 type" name="type2[]" id="type<?php echo $i; ?>" onchange="getValues()">
                                                <option value="1" <?php echo $cr; ?>>Cr</option>
                                                <option value="0" <?php echo $dr; ?>>Dr</option>
                                            </select>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($mattype == 0) { ?>
                                            <input type="hidden" id="ismatt" value="1">
                                            <input type="text" name="material_name[]" class="material_name form-control" style="pointer-events:none;" value="<?php echo $material_name1 ?>" readonly autocomplete="off">
                                        <?php  } else { ?>
                                            <input type="hidden" id="ismatt" value="1">
                                            <select name="material_name[]" class="material_name form-control select2">
                                                <option value="">---Select---</option>
                                                <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    $subtypenm = $fthbms->subtypenm;
                                                ?>
                                                    <option value="<?php echo $subtypenm; ?>" <?php if ($subtypenm == $material_name) echo 'selected' ?>><?php echo $subtypenm; ?></option>
                                                <?php } ?>
                                            </select>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <input type="text" name="hsn_code[]" required class="hsn_code form-control" value="<?php echo $hsn_code; ?>" <?php if ($mattype == 0) {
                                                                                                                                                            echo 'readonly';
                                                                                                                                                        } ?> autocomplete="off">
                                    </td>
                                    <td>
                                        <input type="text" name="trnst_uom[]" required class="trnst_uom form-control" value="<?php echo $trnst_uom; ?>" <?php if ($mattype == 0) {
                                                                                                                                                            echo 'readonly';
                                                                                                                                                        } ?> autocomplete="off">
                                    </td>

                                    <td>
                                        <input type="text" name="trnst_ordr_qty[]" required class="trnst_ordr_qty form-control" value="<?php echo $trnst_ordr_qty; ?>" onKeyPress="return isNumberKey(event)" onkeyup="getValues()" <?php if ($mattype == 0) {
                                                                                                                                                                                                                                        echo 'readonly';
                                                                                                                                                                                                                                    } ?> autocomplete="off">
                                    </td>

                                    <td>
                                        <input type="text" name="trnst_dip_qty[]" required class="trnst_dip_qty form-control" value="<?php echo $trnst_dip_qty; ?>" onKeyPress="return isNumberKey(event)" onkeyup="getValues()" <?php if ($mattype == 0) {
                                                                                                                                                                                                                                        echo 'readonly';
                                                                                                                                                                                                                                    } ?> autocomplete="off">
                                    </td>

                                    <td>
                                        <input type="text" name="rt[]" required class="rt form-control" value="<?php echo $rate ?>" onKeyPress="return isNumberKey(event)" onkeyup="getValues()" autocomplete="off">
                                    </td>

                                    <td>
                                        <input type="text" name="amnt[]" id="amnt<?php echo $i; ?>" value="<?php echo $amnt; ?>" required class="form-control" readonly autocomplete="off">
                                        <input type="hidden" name="amntss[]" id="amntss<?php echo $i; ?>" value="<?php //echo $amnt; 
                                                                                                                    ?>" class="form-control">

                                    </td>

                                    <td>
                                        <select name="igst[]" class="igst form-control" <?php echo $csgt; ?> onchange="getgValues()">
                                            <option value="">Select</option>
                                            <?php
                                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $intstrate = $rsm['intstrate'];

                                                $gstslab = $rsm['gstslab'];
                                                $intstrate = (int)($intstrate);
                                                echo '<option value="' . $intstrate . '" ' . (strval($intstrate) == $igst ? 'selected' : '') . '>' . $gstslab . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="igstamnt[]" value=" <?php echo $igstamnt; ?>">
                                    </td>

                                    <td>
                                        <select name="cgst[]" class="cgst form-control" <?php echo $igt; ?> onchange="getgValues()">
                                            <option value="">Select</option>
                                            <?php
                                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $intstrate = $rsm['intstrate'];
                                                $gstslab = $rsm['gstslab'];
                                                echo '<option value="' . $intstrate . '" ' . (($intstrate) == $cgst ? 'selected' : '') . '>' . $gstslab . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="cgstamnt[]" value=" <?php echo $cgstamnt; ?>">
                                    </td>

                                    <td>
                                        <select name="sgst[]" class="sgst form-control" <?php echo $igt; ?> onchange="getgValues()">
                                            <option value="">Select</option>
                                            <?php
                                            $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $intstrate = $rsm['intstrate'];
                                                $gstslab = $rsm['gstslab'];

                                                echo '<option value="' . $intstrate . '" ' . (($intstrate) == $sgst ? 'selected' : '') . '>' . $gstslab . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="sgstamnt[]" value=" <?php echo $sgstamnt; ?>">
                                    </td>

                                    <td>
                                        <input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;" value="<?php echo $gstamnt; ?>" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="totalamnt[]" id="totalamnt<?php echo $i; ?>" class="form-control" style="pointer-events:none;" value="<?php echo $totl; ?>" readonly>
                                        <input type="hidden" name="totalamntss[]" id="totalamntss<?php echo $i; ?>" class="form-control" style="pointer-events:none;" value="<?php echo $totl; ?>">
                                    </td>
                                    <td class="remove_notneed">
                                        <?php if ($mattype == 1) { ?>
                                            <button class="btn btn-xs btn-danger" style="margin-top: 5px;" onclick="removeTableRow(this)">X</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php
                            }

                            ?>
                            <input type="hidden" name="totcnt" id="totcnt" value="<?php echo $totcnt; ?>">
                        </table>
                        <table width="100%" class="table table-bordered" border="1">
                            <tr>
                                <td>
                                    <div class="row">

                                        <div class="form-group">
                                            <label for="istcs" class="col-sm-2 control-label" style="text-align:left;">Is TCS applicable:</label>
                                            <div class="col-sm-4" style="padding-right:200px;">
                                                <div class="input-group">
                                                    <select class="form-control" name="istcs" id="istcs" required>
                                                        <option value="">---Select---</option>
                                                        <option value="1" <?php if ($is_tcs == '1') echo 'selected'; ?>>Yes</option>
                                                        <option value="0" <?php if ($is_tcs == '0') echo 'selected'; ?>>No</option>
                                                    </select>

                                                    <div class="input-group-addon"><i class="ti-user"></i></div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="col-lg-4 d-flex">
                                                    <?php
                                                    $filpath = "../purchase/panel/mrn_acceptance_attachment/"; ?>

                                                    <label>Attachment : </label> <a href="<?= $filpath . $mrn_attachment ?>" target="_blank" style="font-weight: 600;text-decoration: none;color: brown;"> Voucher</a>
                                                </div>
                                                <div class="col-lg-8 d-flex">
                                                    <label for="" style="margin-right: 12px;">Update Attachment : </label>
                                                    <input type="hidden" name="voucher_doc" id="voucher_input" value="<?php echo $mrn_attachment; ?>">
                                                    <input class="" type="file" name="voucher_in" id="voucher_in" onchange="callme()" accept="image/*,application/pdf">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <table width="100%" id="tcstable" class="table table-bordered" border="1" style="display:none;">
                            <tr>
                                <td width="30%">
                                    <select name="subtypes" id="subtypes" class="form-control select2">
                                        <option value="">---Select---</option>
                                        <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                            $id = $fthbms->id;
                                            $value = $fthbms->subtypenm;
                                            echo '<option value="' . $id . '" ' . (($id == $subtypes) ? 'selected' : '') . '>' . $value . '</option>';
                                        }
                                        ?>
                                    </select>
                                </td>
                                <td width="30%">
                                    <input type="text" name="tcsprcnt" id="tcsprcnt" value="<?php echo $tcsprcnt ?>" required class="form-control" onKeyPress="return isNumberKey(event)" onkeyup="getValues()">
                                </td>
                                <td width="30%">
                                    <input type="text" name="tcstot" id="tcstot" required class="form-control" readonly>
                                </td>
                            </tr>
                        </table>
                        <table width="100%" class="table table-bordered" border="1">
                            <tr>
                                <td width="30" style="text-align:right;">Total Amount :</td>
                                <td width="20">
                                    <div>
                                        <input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>">
                                        <input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>">
                                    </div>
                                </td>
                                <td width="30" style="text-align:right;">Grand Total :</td>
                                <td width="20">
                                    <div>
                                        <input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>">
                                        <input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tamps" id="tamps">
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <table width="100%" class="table table-bordered " border="1">
                            <?php
                            $sqlquery = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier_tcs` WHERE `sup_id` = '$idd'");
                            if ($sqlquery) {
                                $row = mysqli_fetch_object($sqlquery);
                                if ($row) {
                                    $billed_val = $row->billed_val;
                                    $billed_gst = $row->billed_gst;
                                    $billed_tcs = $row->billed_tcs;
                                    $billed_tot = $row->billed_tot;
                                    $actl_val = $row->actl_val;
                                    $actl_gst = $row->actl_gst;
                                    $actl_tcs = $row->actl_tcs;
                                    $actl_tot = $row->actl_tot;
                                    $diff_val = $row->diff_val;
                                    $diff_gst = $row->diff_gst;
                                    $diff_tcs = $row->diff_tcs;
                                    $diff_tot = $row->diff_tot;
                                }
                            }

                            ?>
                            <tr style="background-color:#A5918C;">
                                <th width="20%" style="text-align:center;"></th>
                                <th width="20%" style="text-align:center;">Value</th>
                                <th width="20%" style="text-align:center;">GST</th>
                                <th width="20%" style="text-align:center;display:none;" class="choice">TCS</th>
                                <th width="20%" style="text-align:center;">Total</th>
                            </tr>
                            <tr>
                                <td style="text-align:center;"><b>Billed</b></td>
                                <td style="text-align:center;"><span id="amtms"><?php echo $billed_val; ?></span><input type="hidden" name="amtms" id="Bamtm" value="<?php echo $billed_val; ?>"></td>
                                <td style="text-align:center;"><span id="qtyBill_gst"><?php echo $billed_gst; ?></span><input type="hidden" name="qtybill_gst" id="qtyact_gstId" value="<?php echo $billed_gst; ?>"></td>
                                <td style="text-align:center;display:none;" class="choice"><span id="bil_tcs"><?php //echo $billed_tcs; 
                                                                                                                ?></span><input type="hidden" name="bil_tcs" id="bil_tcsId" value="<?php echo $billed_tcs; ?>"></td>
                                <td style="text-align:center;"><span id="bil_Gtot_val"><?php echo $billed_tot; ?></span><input type="hidden" name="bil_Gtot_val" id="bil_Gtot_valID" value="<?php echo $billed_tot; ?>"></td>
                            </tr>
                            <tr>
                                <td style="text-align:center;"><b>Actual</b></td>
                                <td style="text-align:center;"><span id="actul_val"><?php echo $actl_val; ?></span><input type="hidden" name="actul_val" id="actul_valID" value="<?php echo $actl_val; ?>"></td>
                                <td style="text-align:center;"><span id="actulTot_gst"><?php echo $actl_gst; ?></span><input type="hidden" name="actulTot_gst" id="actulTot_gstID" value="<?php echo $actl_gst; ?>"></td>
                                <td style="text-align:center;display:none;" class="choice"><span id="actual_tcs"><?php //echo $actl_tcs; 
                                                                                                                    ?></span><input type="hidden" name="actual_tcs" id="actual_tcsID" value="<?php echo $actl_tcs; ?>"></td>
                                <td style="text-align:center;"><span id="Actual_tot_val"><?php echo $actl_tot; ?></span><input type="hidden" name="Actual_tot_val" id="Actual_tot_valID" value="<?php echo $actl_tot; ?>"></td>

                            </tr>
                            <tr>
                                <td style="text-align:center;"><b>Difference</b></td>
                                <td style="text-align:center;"><span id="diffr"><?php echo $diff_val; ?></span><input type="hidden" name="diffr" id="diffrID" value="<?php echo $diff_val; ?>"></td>
                                <td style="text-align:center;"><span id="diffr_gst"><?php echo $diff_gst; ?></span><input type="hidden" name="diffr_gst" id="diffr_gstID" value="<?php echo $diff_gst; ?>"></td>
                                <td style="text-align:center;display:none;" class="choice"><?php //echo $diff_tcs; 
                                                                                            ?><span id="diffr_tcs"></span><input type="hidden" name="diffr_tcs" id="diffr_tcsID" value="<?php echo $diff_tcs; ?>"></td>
                                <td style="text-align:center;"><span id="diffr_gst_tot"><?php echo $diff_tot; ?></span><input type="hidden" name="diffr_gst_tot" id="diffr_gst_totID" value="<?php echo $diff_tot; ?>"></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="dispdt">Remarks:</label>
                        <textarea name="descpu" id="descpu" rows="2" class="form-control" style="resize: none;"></textarea>
                    </div>
                </div>
                <div class="row" style="margin: auto;">
                    <div class="col-lg-11">
                        <div class="form-group" id="errorDiv" style="display:none;margin-top:20px;" align="right">
                            <strong id="errorMsg" style="color:red;font-size: 14px;"></strong>
                        </div>
                    </div>
                    <div class="col-lg-1 mb-2">
                        <div class="form-group">
                            <input type="submit" name="save" id="save" value="SAVE" onclick="return validateform()" class="btn btn-success mr-2" style="margin-top: 15px; float: right;font-weight: 600;">
                        </div>
                    </div>
                </div>

            </form>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading" style="background-color:#e9f1ff;"><strong>Approval Trail</strong></div>
                    <div class="panel-body" style="padding: 5px;">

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

                            $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM fin_inv_proc_supplier_history b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.fin_inv_sup_id=
						'$idd' AND b.mrn_id = $mrnid ORDER BY `b`.`id` ASC");
                            $sl = 0;
                            while ($row4 = mysqli_fetch_assoc($getbmsqr)) {
                                $message = $row4['message'];
                                $created_at = $row4['created_at'];
                                $created_by =  $row4['created_by'];
                                $row = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id=$created_by");
                                $res = mysqli_fetch_assoc($row);
                                $createdName = $res['fullname'];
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
                                        <td><?php echo $createdName; ?></td>
                                        <td><?php echo $created_at; ?></td>
                                        <td><?php echo $remarks; ?></td>
                                        <td><?php echo $message; ?></td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                        </table>

                    </div>
                </div>
            </div> <!--------------------------- End of Sreedhar code for the approval msg history ----------->

        </div>

        <?php require_once('../footer.php'); ?>
    </div>

    <script src="../js/metisMenu.min.js"></script>

    <script src="../js/startmin.js"></script>

    <script>
        function removeTableRow(button) { // this is for the remove or delete extra added newly 
            var row = button.closest('tr');
            row.remove();
            getgValues(), getTcs()
        }
    </script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });

        function getValues() {
            $('#aptbl tr').each(function() {
                var trnst_ordr_qty = parseFloat($(this).find('input[name="trnst_ordr_qty[]"]').val()) || 0;
                var trnst_dip_qty = parseFloat($(this).find('input[name="trnst_dip_qty[]"]').val()) || 0;
                var rate = parseFloat($(this).find('input[name="rt[]"]').val()) || 0;

                var amnt = trnst_ordr_qty * rate;
                $(this).find('input[name="amnt[]"]').val(amnt.toFixed(2));

                var amntss = trnst_dip_qty * rate;
                $(this).find('input[name="amntss[]"]').val(amntss.toFixed(2));
            });

            // Call getgValues to update GST and total amounts
            getgValues();
        }

        function getgValues() {
            var totamt = 0;
            var totamt_ss = 0;
            var totamts = 0;
            var totamtsm = 0;
            var totamts_bill = 0;
            var qtyactgst = 0;
            var qtyactgst_actl = 0;

            var otherdeductionGst = 0;
            var otherdeductionBilTot = 0;
            var otherdeductionActTot = 0;

            var wtogstBilledTotVal = 0;
            var wtogstActualTotVal = 0;

            var taxable_bil_value = 0;
            var bill_gst_val = 0;
            var grand_tot_bil = 0;

            var taxable_actual_value = 0;
            var actual_gst_val = 0;
            var grand_tot_actual = 0;

            var taxable_diff_value = 0;
            var grand_tot_GSTdiffer = 0;
            var grand_tot_differ = 0;

            var igstamnts_actl = 0;
            var cgstamnts_actl = 0;
            var sgstamnts_actl = 0;
            var totalActualGst = 0;

            var igstamnts = 0;
            var cgstamnts = 0;
            var sgstamnts = 0;
            var TotalBil_gstamnt = 0;

            $('#aptbl tr').each(function() {
                // Find relevant input fields within the current row
                var trnst_ordr_qty = parseFloat($(this).find('input[name="trnst_ordr_qty[]"]').val()) || 0;
                var trnst_dip_qty = parseFloat($(this).find('input[name="trnst_dip_qty[]"]').val()) || 0;
                var rate = parseFloat($(this).find('input[name="rt[]"]').val()) || 0;

                // Calculate amount based on billed quantity and rate
                var amnt = trnst_ordr_qty * rate;
                $(this).find('input[name="amnt[]"]').val(amnt.toFixed(2));

                // Calculate amount based on actual quantity and rate
                var amntss = trnst_dip_qty * rate;
                $(this).find('input[name="amntss[]"]').val(amntss.toFixed(2));

                // Get type value for current row

                var selectElement = $(this).find('select[name="type2[]"]');
                if (selectElement.length > 0) {
                    var type = selectElement.val();
                } else {
                    var inputElement = $(this).find('input[name="type2[]"]');
                    if (inputElement.length > 0) {
                        var type = inputElement.val();
                    }
                }


                // Calculate GST for IGST, CGST, SGST
                var igsts = parseFloat($(this).find('select[name="igst[]"]').val()) || 0;
                var cgsts = parseFloat($(this).find('select[name="cgst[]"]').val()) || 0;
                var sgsts = parseFloat($(this).find('select[name="sgst[]"]').val()) || 0;

                // Calculate IGST amount and update corresponding input field
                igstamnts = amnt * (igsts / 100);
                $(this).find('input[name="igstamnt[]"]').val(igstamnts.toFixed(2));

                // Calculate CGST amount and update corresponding input field
                cgstamnts = amnt * (cgsts / 100);
                $(this).find('input[name="cgstamnt[]"]').val(cgstamnts.toFixed(2));

                // Calculate SGST amount and update corresponding input field
                sgstamnts = amnt * (sgsts / 100);
                $(this).find('input[name="sgstamnt[]"]').val(sgstamnts.toFixed(2));

                // Calculate total GST amount and update corresponding input field
                TotalBil_gstamnt = igstamnts + cgstamnts + sgstamnts;
                $(this).find('input[name="gstamnt[]"]').val(TotalBil_gstamnt.toFixed(2));


                igstamnts_actl = amntss * (igsts / 100);
                cgstamnts_actl = amntss * (cgsts / 100);
                sgstamnts_actl = amntss * (sgsts / 100);
                // Calculate total GST actual amount and update corresponding input field
                var totalActualGst = igstamnts_actl + cgstamnts_actl + sgstamnts_actl;

                if (type == '1' || type == 'Cr') {
                    // Adjust totals based on type
                    taxable_bil_value += amnt
                    wtogstBilledTotVal += amnt

                    taxable_actual_value += amntss
                    wtogstActualTotVal += amntss

                    bill_gst_val += TotalBil_gstamnt
                    actual_gst_val += totalActualGst


                } else if (type == '0') {

                    if (igsts != 0 || cgsts != 0 || sgsts != 0) {

                        taxable_bil_value -= amnt
                        wtogstBilledTotVal -= amnt

                        taxable_actual_value -= amntss
                        wtogstActualTotVal -= amntss

                        bill_gst_val -= TotalBil_gstamnt
                        actual_gst_val -= totalActualGst

                    } else {
                        otherdeductionBilTot += amnt
                        otherdeductionActTot += amntss
                    }
                }
                // Calculate total amount including GST and update corresponding row input field
                var totalBillamount = (amnt + TotalBil_gstamnt);
                $(this).find('input[name="totalamnt[]"]').val(totalBillamount.toFixed(2));

                // Calculate total amount including GST for actual and update corresponding row input field
                var totActualAmount = (amntss + totalActualGst);
                $(this).find('input[name="totalamntss[]"]').val(totActualAmount.toFixed(2));
            });
            grand_tot_bil += (taxable_bil_value + bill_gst_val)
            grand_tot_actual += (taxable_actual_value + actual_gst_val)

            taxable_diff_value += (taxable_bil_value - taxable_actual_value)
            grand_tot_differ += (grand_tot_bil - grand_tot_actual)
            grand_tot_GSTdiffer += (bill_gst_val - actual_gst_val)

            grand_tot_bil -= otherdeductionBilTot
            grand_tot_actual -= otherdeductionActTot
            // Update total amounts and fields outside the loop


            $('#amtms').text(taxable_bil_value.toFixed(2)); // BILLED TOTAL AMOUNT Without GST
            $('#amt').val(taxable_bil_value.toFixed(2)); // BILLED TOTAL AMOUNT Without GST
            $('#Bamtm').val(taxable_bil_value.toFixed(2)); // BILLED TOTAL AMOUNT Without GST

            $('#qtyBill_gst').text(bill_gst_val.toFixed(2)); // Billed GST
            $('#qtyact_gstId').val(bill_gst_val.toFixed(2)); // Billed GST

            $('#tam').val((grand_tot_bil).toFixed(2)); // Grand total with GST BILLED VALUE (INVOICE)

            $('#amtm').val(taxable_actual_value.toFixed(2)); // Actual TOTAL AMOUNT Without GST
            $('#tamps').val((grand_tot_actual).toFixed(2)); // Grand total with GST BILLED VALUE (INVOICE)

            $('#actulTot_gst').text(actual_gst_val.toFixed(2)); // Actual GST
            $('#actulTot_gstID').val(actual_gst_val.toFixed(2)); // Actual GST

            $('#actul_val').text(taxable_actual_value.toFixed(2)); // Actual total value without GST
            $('#actul_valID').val(taxable_actual_value.toFixed(2)); // Actual total value without GST

            $('#diffr').text((taxable_diff_value).toFixed(2)); // Differ Total without GST
            $('#diffrID').val((taxable_diff_value).toFixed(2)); // Differ Total without GST

            $('#diffr_gst').text((grand_tot_GSTdiffer).toFixed(2));
            $('#diffr_gstID').val((grand_tot_GSTdiffer).toFixed(2));

            $('#Actual_tot_val').text((grand_tot_actual).toFixed(2));
            $('#Actual_tot_valID').val((grand_tot_actual).toFixed(2));

            $('#bil_Gtot_val').text((grand_tot_bil).toFixed(2));
            $('#bil_Gtot_valID').val((grand_tot_bil).toFixed(2));

            $('#diffr_gst_tot').text((grand_tot_differ).toFixed(2));
            $('#diffr_gst_totID').val((grand_tot_differ).toFixed(2));

            var istcs = parseInt($('#istcs').val()) || 0; // TCS Applicable (1 for Yes, 0 for No)
            if (istcs === 1) {
                getTcs(otherdeductionBilTot, otherdeductionActTot);
            }
        }

        function getTcs(otherdeductionBilTot, otherdeductionActTot) {
            var amtms = parseFloat($('#amtms').text()) || 0; // Billed total Amount
            var qtyBill_gst = parseFloat($('#qtyBill_gst').text()) || 0; // Billed total GST Amount
            var totalWithGstB = (amtms + qtyBill_gst); // Billed total GST Amount


            var actul_val = parseFloat($('#actul_val').text()) || 0; // Actual total Amount
            var actulTot_gst = parseFloat($('#actulTot_gst').text()) || 0; // Actual GST Amount
            var totalWithGstA = (actul_val + actulTot_gst); // Actual GST Amount

            var tcsprcnt = parseFloat($('#tcsprcnt').val()) || 0;
            var istcs = parseInt($('#istcs').val()) || 0; // TCS Applicable (1 for Yes, 0 for No)

            var vallls = 0;
            var vallls2 = 0;

            // Calculate TCS amount based on billed amount and percentage
            vallls = totalWithGstB * tcsprcnt / 100;
            vallls2 = totalWithGstA * tcsprcnt / 100;


            // Update TCS total display
            $('#tcstot').val(vallls.toFixed(2)); // Display TCS amount

            if (istcs === 1) {
                var grandtotalBilValWithTCs = (vallls + totalWithGstB) - (otherdeductionBilTot);
                var grandtotalActValWithTCs = (vallls2 + totalWithGstA) - (otherdeductionActTot);


                $('#bil_Gtot_val').text((grandtotalBilValWithTCs).toFixed(2));
                $('#bil_Gtot_valID').val((grandtotalBilValWithTCs).toFixed(2));

                $('#Actual_tot_val').text((grandtotalActValWithTCs).toFixed(2));
                $('#Actual_tot_valID').val((grandtotalActValWithTCs).toFixed(2));
                // If TCS is applicable, update grand total and related fields

                $('#tam').val(grandtotalBilValWithTCs.toFixed(3)); // Update Billed Grand Total
                $('#tamps').val(grandtotalActValWithTCs.toFixed(3)); // Update Actual Grand Total

                // Update text fields for TCS values
                $('#bil_tcs').text(vallls.toFixed(3)); // Billed TCS amount
                $('#bil_tcsId').val(vallls.toFixed(3)); // Billed TCS amount

                $('#actual_tcs').text(vallls2.toFixed(3)); // Actual TCS amount
                $('#actual_tcsID').val(vallls2.toFixed(3)); // Actual TCS amount

                // Calculate and update difference with TCS
                var diffGstTot = parseFloat($('#bil_Gtot_val').text()) - parseFloat($('#Actual_tot_val').text());
                $('#diffr_gst_tot').text(diffGstTot.toFixed(2));
                $('#diffr_gst_totID').val(diffGstTot.toFixed(2));
                $('#diffr_tcs').text((vallls - vallls2).toFixed(2)); // Difference in TCS
                $('#diffr_tcsID').val((vallls - vallls2).toFixed(2)); // Difference in TCS
            } else {

                $('#bil_tcs').text('0.000'); // Billed TCS amount
                $('#bil_tcsId').val('0.000'); // Billed TCS amount

                $('#actual_tcs').text('0.000'); // Actual TCS amount
                $('#actual_tcsID').val('0.000'); // Actual TCS amount

                // Calculate and update difference without TCS
                var diffGstTot = parseFloat($('#bil_Gtot_val').text()) - parseFloat($('#Actual_tot_val').text());
                $('#diffr_gst_tot').text(diffGstTot.toFixed(2));
                $('#diffr_gst_totID').val(diffGstTot.toFixed(2));
                $('#diffr_tcs').text('0.000'); // Difference in TCS
                $('#diffr_tcsID').val('0.000'); // Difference in TCS
            }
        }
    </script>

</body>

</html>