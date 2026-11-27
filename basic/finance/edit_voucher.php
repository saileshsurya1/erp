<?php
require_once('../auth.php');
require_once('../config.php');
include('../workflownotif.php');
include('../approvalmatrixfunction.php');
include "dbFunctions.php";
include_once("../erp_reports/all_activity/function.php");
date_default_timezone_set('Asia/Kolkata');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$db = new Dbfunctions($con);

$referrer = basename($_SERVER['HTTP_REFERER']);
$edt = date('d-m-Y');

$empid = $_SESSION['ERP_SESS_ID'];

$sq = mysqli_query($con, "select * from mstr_emp where id='$empid'") or die(mysqli_error($con));

while ($rrs = mysqli_fetch_array($sq)) {

    $cnnn = $rrs['fullname'];
}

if (isset($_POST['submit'])) {

    $referrer = $_POST['referrer'];
    $created_on = date('Y-m-d H:i:s');
    $tds_created = date('Y-m-d');
    $editid = $_POST['editid'];

    $enteredby = $_POST['enteredby'];
    $ddt = date('Y-m-d', strtotime($_POST['ddt']));
    $empcode = $_POST['empcode'];
    $invtp = $_POST['invtp'];
    $invno = $_POST['invno'];
    $dtt = date('Y-m-d', strtotime($_POST['dtt']));
    $vendnm = $_POST['vendnm'];
    $pr_id = $_POST['pr_id'];
    $jobordr = $_POST['jobordr'];
    $org = $_POST['org'];

    $billstate = $_POST['billstate'];

    $descpp = $_POST['descpp'];
    $descpp = mysqli_real_escape_string($con, $descpp);
    $trs = $_POST['trs'];

    if ($trs != '') $istds = 1;
    else $istds = 0;

    // $tprs = $_POST['tprs'];
    // $trspamnt = $_POST['trspamnt'];

    $tprs = isset($_POST['tprs']) && $_POST['tprs'] !== '' ? $_POST['tprs'] : '0.00';
    $trspamnt = isset($_POST['trspamnt']) && $_POST['trspamnt'] !== '' ? $_POST['trspamnt'] : '0.00';

    if ($trs != '') {
        $query = mysqli_query($con, "UPDATE fin_voucher SET cdt='$ddt',empcode='$empcode',invtype='$invtp',invno='$invno',userdt='$dtt',vendornm='$vendnm',projnm='$pr_id',joborder='$jobordr',org='$org',totalamount='',billstate='$billstate',descpp='$descpp',descp_commer='',status='0',stageNo='0',is_tds='1',trs='$trs',tprs='$tprs',trspamnt='$trspamnt', updated='$created_on' WHERE id='$editid'") or die(mysqli_error($con));
        //$lid = mysqli_insert_id($con);
        $tdsid = $db->shownamefromidAlt("id", "vendor_tds", "voucher_id=$editid LIMIT 1");
        if ($tdsid != '') {
            $tdsquery = mysqli_query($con, "UPDATE vendor_tds SET trs='$trs',tprs='$tprs',trspamnt='$trspamnt',voucher_id='$editid',dt='$tds_created',org='$org',invno='$invno',trs_sub_id='$vendnm',created_by='$empcode' WHERE voucher_id='$editid'") or die(mysqli_error($con));
        } else {
            $tdsquery = mysqli_query($con, "INSERT INTO `vendor_tds` (trs,tprs,trspamnt,voucher_id,dt,org,invno,trs_sub_id,created_by) VALUES ('$trs','$tprs','$trspamnt','$editid','$tds_created','$org','$invno','$vendnm','$empcode')") or die(mysqli_error($con));
        }
    } else {

        $query = mysqli_query($con, "UPDATE fin_voucher SET cdt='$ddt',empcode='$empcode',invtype='$invtp',invno='$invno',userdt='$dtt',vendornm='$vendnm',projnm='$pr_id',joborder='$jobordr',org='$org',billstate='$billstate',descpp='$descpp',descp_commer='',status='0',stageNo='0',is_tds='0',trs='',tprs='0.00',trspamnt='0.00', updated='$created_on' WHERE id='$editid'") or die(mysqli_error($con));

        $tdsid = $db->shownamefromidAlt("id", "vendor_tds", "voucher_id=$editid LIMIT 1");

        if ($tdsid != '') {
            $tdsquery = mysqli_query($con, "DELETE FROM vendor_tds WHERE voucher_id='$editid'") or die(mysqli_error($con));
        }
    }
    if ($query) {
        $hisquery = mysqli_query($con, "INSERT INTO `fin_voucher_history` (voucher_id,status,remark,descp,created_by,created,appv_ip) VALUES ($editid, 0, 'Updated', '$descpp', '$empid','$created_on','$user_ip')") or die(mysqli_error($con));
        $delfinvchdtls = mysqli_query($con, "DELETE FROM fin_voucher_details WHERE voucher_id=$editid") or die(mysqli_error($con));
        $random = '2000' . $editid;
        $subprojs = count($_POST['subproj']);

        for ($i = 0; $i < $subprojs; $i++) {

            if (isset($_POST['subproj'][$i])) {
                $subproj = $_POST['subproj'][$i];
            } else {
                $subproj = "";
            }

            if (isset($_POST['bm'][$i])) {
                $bm = $_POST['bm'][$i];
            } else {
                $bm = 0;
            }

            if (isset($_POST['wnm'][$i])) {
                $wnm = mysqli_real_escape_string($con, $_POST['wnm'][$i]);
            } else {
                $wnm = 0;
            }

            if (isset($_POST['qty'][$i])) {
                $qty = $_POST['qty'][$i];
            } else {
                $qty = 0;
            }

            if (isset($_POST['rt'][$i])) {
                $rt = $_POST['rt'][$i];
            } else {
                $rt = 0;
            }

            if (isset($_POST['amnt'][$i])) {
                $amnt = $_POST['amnt'][$i];
            } else {
                $amnt = 0;
            }

            if (isset($_POST['igst'][$i])) {
                $igst = $_POST['igst'][$i];
            } else {
                $igst = 0;
            }

            if (isset($_POST['igstamnt'][$i])) {
                $igstamnt = $_POST['igstamnt'][$i];
            } else {
                $igstamnt = 0;
            }

            if (isset($_POST['sgst'][$i])) {
                $sgst = $_POST['sgst'][$i];
            } else {
                $sgst = 0;
            }

            if (isset($_POST['sgstamnt'][$i])) {
                $sgstamnt = $_POST['sgstamnt'][$i];
            } else {
                $sgstamnt = 0;
            }

            if (isset($_POST['cgst'][$i])) {
                $cgst = $_POST['cgst'][$i];
            } else {
                $cgst = 0;
            }

            if (isset($_POST['cgstamnt'][$i])) {
                $cgstamnt = $_POST['cgstamnt'][$i];
            } else {
                $cgstamnt = 0;
            }

            if (isset($_POST['totalamnt'][$i])) {
                $totalamnt = $_POST['totalamnt'][$i];
            } else {
                $totalamnt = 0;
            }
            $queryq = "INSERT INTO `fin_voucher_details` (voucher_id,voucher_uniqid,subproj,bm,wnm,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totl,date,created_by) VALUES ('$editid','$random','$subproj','$bm','$wnm','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totalamnt','$created_on','$empcode')";
            $sql = mysqli_query($con, $queryq) or die(mysqli_error($con));
        }

        $query = mysqli_query($con, "SELECT SUM(fvd.totl) AS total FROM fin_voucher_details fvd WHERE fvd.voucher_id = '$editid'");
        if ($row = mysqli_fetch_assoc($query)) {
            $voucher_tota = $row['total'];
            // $calculated_total = $trspamnt + $voucher_tota;
            $calculated_total =  $voucher_tota;
            $update_query = mysqli_query($con, " UPDATE fin_voucher SET totalamount = '$calculated_total' WHERE id = '$editid' ");
        } else {
            // $calculated_total = $trspamnt + $totaerManul;
            $calculated_total =  $totaerManul;
            $update_query = mysqli_query($con, " UPDATE fin_voucher SET totalamount = '$calculated_total' WHERE id = '$editid' ");
        }

        if (isset($_FILES) && $_FILES['attchfile']['name'] != '') {

            $file_tmp = $_FILES['attchfile']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['attchfile']['name'], PATHINFO_EXTENSION));

            if (!in_array($file_ext, ["jpeg", "jpg", "pdf", 'doc', 'docx', 'xml', 'csv', 'xls', 'xlsx', 'png'])) {
                throw new Exception("Invalid file type.");
            }

            if ($_FILES['attchfile']['size'] > 8242880) {
                throw new Exception('File size exceeds 6 MB.');
            }

            $dir = "vendor_voucher_upload/" . $editid;
            if (!file_exists($dir)) {
                mkdir($dir);
            }

            $new_file_name = uniqid("doc_", true) . "." . $file_ext;
            $path = $dir . "/" . $new_file_name;

            if (!move_uploaded_file($file_tmp, $path)) {
                throw new Exception("File upload failed.");
            }

            $path = mysqli_real_escape_string($con, $path);
            $squpdt = "UPDATE fin_voucher SET doc_path='$path' WHERE id='$editid'";
            if (!mysqli_query($con, $squpdt)) {
                die(mysqli_error($con));
            }
        }
    }
    if ($sql) {
        $url = "finance/VendorAll/VendorInvApv.php";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $empid);
        $approver = getapprover($con, $menuid, 0, 0, $pr_id, '', $deptid, '', $empid);

        $approverarray = [];
        if (strpos($approver, ',') !== false) {
            $approverarray = array_map('trim', explode(',', $approver));
        } else {
            $approverarray = array(trim($approver));
        }

        foreach ($approverarray as $approverValue) {
            $notificationmsg = " Vendor Invoice Updated. Having Request Number " . $random . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For Approval from your side ";
            saveNotice($con, $editid, "Vendor Invoice", $invno, "finance/vendoredit.php?id=$editid", $calculated_total, $notificationmsg, $approverValue, $empid, $created_on);
        }
        echo '<script type="text/javascript">
            alert("Vendor Voucher Updated Successfully");
            window.location.href = "../finance/VendorAll/VendorEntryList.php"; // Redirect to the specified URL
        </script>';
        
        //Rashmi || All activity start
        $module         = "Finance";
        $sub_module     = "Invoice Entry";
        $sub_sub_module  = "Vendor Invoice Entry";
        $sub_sub_module2 = "Edit Voucher entry";
        $sts_dtls        = "Updated"; 
        $module_dtls     = "finance/VendorAll/vw_voucher.php?vchr_id=$editid&prv=lst1";
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $empid, $sub_sub_module, $sub_sub_module2);
        //Rashmi || All activity end
        
        exit();
    } else {
        echo 'Some error pl check DEV_Sre';
        exit();
    }
}

if (isset($_GET['recheckid'])) {
    $recheckid = $_GET['recheckid'];
    $qry = mysqli_query($con, "SELECT * FROM fin_voucher where id=$recheckid") or die(mysqli_error($con));
    while ($vchr = mysqli_fetch_array($qry)) {
        $edit_status = $vchr['status'];
        $edit_uniqid = $vchr['uniqid'];
        $edit_userdt = $vchr['userdt'];
        $edit_userdt = date("d-m-Y", strtotime($edit_userdt));
        $edit_org = $vchr['org'];
        $edit_vendornm = $vchr['vendornm'];
        $edit_invno = $vchr['invno'];
        $edit_projnm = $vchr['projnm'];
        $edit_is_tds = $vchr['is_tds'];
        $edit_trs = $vchr['trs'];
        $edit_tprs = $vchr['tprs'];
        if ($edit_tprs <= 0) $edit_tprs = '';
        $edit_tprsamnt = $vchr['trspamnt'];
        $edit_descpp = $vchr['descpp'];
        $edit_joborder = $vchr['joborder'];
        $edit_billstate = $vchr['billstate'];
        $edit_doc_path = $vchr['doc_path'];
        if ($edit_doc_path != '') {
            $edit_doc_file_path = SITE_URL . "/basic/finance/" . $edit_doc_path;
        }
        $edit_gst_no = $db->shownamefromidAlt("gst_no", "pur_address", "sid=$edit_billstate AND org_id=$edit_org AND addrss_type='Billing Address' AND status='1'");
        $edit_vend_gst_no = $db->shownamefromidAlt("tin_no", "prj_vendor", "id=$edit_vendornm AND status='1'");
        $edit_vend_bilstate = $db->shownamefromidAlt("bilstate", "prj_vendor", "id=$edit_vendornm AND status='1' AND bilstate!=0");
        $edit_vend_sname = $db->shownamefromidAlt("sname", "prj_state", "id=$edit_vend_bilstate AND status='1'");

        $uniqval = $db->shownamefromidAlt("uniqval", "prj_joborder_req", "id='$edit_joborder' AND app_status='1'");

        $joborder_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "id='$edit_joborder' AND app_status='1'");

        $jon = $db->shownamefromidAlt("jon", "prj_joborder_req", "id='$edit_joborder' AND app_status='1'");

        if ($edit_billstate == $edit_vend_bilstate) {
            $gsttype = 2; //disable igst
        } else {
            $gsttype = 1; //disable cgst sgst
        }
        $vdqry = mysqli_query($con, "SELECT * FROM fin_voucher_details WHERE voucher_id=$recheckid") or die(mysqli_error($con));
    }
}

$matt = mysqli_query($con, "SELECT app_status FROM `prj_joborder_req` WHERE vendor='$edit_vendornm' AND  proj_id='$edit_projnm' $orgs AND jon!='' AND id='$edit_joborder'  AND jo_status=0");

while ($rowms = mysqli_fetch_object($matt)) {
    $app_status = $rowms->app_status;
}
if ($app_status == '55') {
    echo '<script type="text/javascript">
            alert("This is Blocked Job order You can not Raise or edit from now.");
            window.location.href = "../finance/VendorAll/VendorEntryList.php"; // Redirect to the specified URL
        </script>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Voucher : Suryam Group</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->

    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->

    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->

    <script src="../js/bootstrap.min.js"></script>

    <!-- DATETIMEPICKER CDNs -->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- DATETIMEPICKER CDNs -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    <link rel="shortcut icon" href="images/favicon.png" />
    <script type="text/javascript" src="../calendar/datepicker.js"></script>

    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />

    <!-- //Calendar -->
    <!-- select2 -->

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- select2 -->
    <!--Clock-->

    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
        $(document).ready(function() {

            startclock();

        });
    </script>

    <!-- SELECTIZE CDNs -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    <!-- SELECTIZE CDNs -->

    <script>
        if (window.history.replaceState) {

            window.history.replaceState(null, null, window.location.href);

        }
    </script>

    <script>
        function getorggst(stateid) {

            var org = $("#org").val();

            var billstate = $("#billstate").val();

            var vendnm = $("#vendnm").val();

            var vndrstateid = $("#vndrstateid").val();

            if (stateid != "") {

                $("#vendorsec").show();

                $.ajax({

                    url: "util3.php",

                    type: "POST",

                    data: {
                        action: "getorggst",
                        stateid: stateid,
                        org: org
                    },

                    success: function(res) {

                        var gst_no = JSON.parse(res);

                        $("#orggst").val(gst_no);
                        if (typeof vndrstateid !== 'undefined') {

                            if (vndrstateid == billstate) {

                                $("#gsttype").val(2);

                            } else {

                                $("#gsttype").val(1);

                            }

                            var gsttype = $("#gsttype").val();

                            $('#getdtll').load('getdtls_vendor.php?bst=' + billstate + '&vendnm=' + vendnm + '&gsttype=' + gsttype).fadeIn('fast');

                            $("#jobordr").val("");

                            $("#mat_dtl_div").hide();

                        }
                        $.ajax({

                            url: "util3.php",

                            type: "POST",

                            data: {
                                action: "getvendor",
                                stateid: stateid,
                                org: org
                            },

                            success: function(res) {

                                $("#vendnm").html(res);

                                $("#pr_id").html("<option value=''>Select Project</option>");

                                $("#jobordr").html("<option value=''>Select Job order</option>");

                            }

                        });
                    }

                });

            } else {

                resetvendmat();

            }

        }

        function resetvendmat() {

            $("#vendorsec").hide();

            $("#mat_dtl_div").hide();

            $("#orggst").val("");

            $("#vendnm").val("");

            $("#vndrstate").val("");

            $("#vndrstateid").val("");

            $("#vndrgst").val("");

            $("#invno").val("");

            $("#pr_id").val("");

            $("#pr_id").html("<option value=''>Select Project</option>");

            $("#jobordr").val("");

            $("#jobordr").html("<option value=''>Select Job Order</option>");

            $('#getdtll').load('getdtls_vendor.php').fadeIn('fast');

        }

        function resetmat() {

            $("#mat_dtl_div").hide();

            $("#vendnm").val("");

            $("#vndrstate").val("");

            $("#vndrstateid").val("");

            $("#vndrgst").val("");

            $("#invno").val("");

            $("#pr_id").val("");

            $("#pr_id").html("<option value=''>Select Project</option>");

            $("#jobordr").val("");

            $("#jobordr").html("<option value=''>Select Job Order</option>");

            var gsttype = $("#gsttype").val();

            $('#getdtll').load('getdtls_vendor.php?gsttype=' + gsttype).fadeIn('fast');

        }

        function bilstateLoad() {

            var org = document.getElementById('org').value;

            $('#loadbilstate').load('get_billing_state.php?org=' + org).fadeIn('fast');

            resetvendmat();

        }

        function projLoad(vendorid) {

            $("#mat_dtl_div").hide();

            var vv = document.getElementById('vendnm').value;

            //$('#loadproj').load('get_project.php?id='+vv).fadeIn('fast');

            if (vendorid != "") {

                $.ajax({

                    url: "util3.php",

                    type: "POST",

                    data: {
                        action: "getvenddtl",
                        vendorid: vendorid
                    },

                    success: function(res) {

                        var jsonarray = JSON.parse(res);

                        var gst_no = jsonarray["gst_no"];

                        var bilstate = jsonarray["bilstate"];

                        var sname = jsonarray["sname"];

                        $("#vndrstate").val(sname);

                        $("#vndrstateid").val(bilstate);

                        $("#vndrgst").val(gst_no);

                        if (bilstate > 0) {

                            $('#loadproj').load('get_project.php?id=' + vv).fadeIn('fast');

                            var orgbillstate = $("#billstate").val();

                            if (orgbillstate == bilstate) {

                                $("#gsttype").val(2);

                            } else {

                                $("#gsttype").val(1);

                            }

                        } else {

                            $("#pr_id").val("");

                            $("#pr_id").html("<option value=''>Select Project</option>");

                            $("#jobordr").val("");

                            $("#errormsg").html("! Please Select a Vendor with Billing State.");

                            $("#errordiv").show().delay(6000).fadeOut();

                        }

                        $("#jobordr").html("<option value=''>Select Job Order</option>");

                    }

                });

            } else {

                resetmat();

            }
        }

        function jobordLoad() {

            $("#mat_dtl_div").hide();

            getDtls();

            var org = document.getElementById('org').value;

            var vndr = document.getElementById('vendnm').value;

            var pr_id = document.getElementById('pr_id').value;
            var billstate = document.getElementById('billstate').value;
            var subprojstr = 1;


            if (org != "") {

                $('#loadjobord').load('get_joborder.php?vendnm=' + vndr + '&pjid=' + pr_id + '&org=' + org + '&subprojstr=' + subprojstr + '&billstate=' + billstate).fadeIn('fast');

            } else {

                $('#loadjobord').load('get_joborder.php?vendnm=' + vndr + '&pjid=' + pr_id + '&subprojstr=' + subprojstr + '&billstate=' + billstate).fadeIn('fast');

            }

        }

        function checkper() {

            var tprs = document.getElementById("tprs").value;

            var amt = document.getElementById("amt").value;

            var vas = (tprs * amt) / 100;

            document.getElementById("trspamnt").value = vas.toFixed(2);

        }

        function checkInv(invno) {

            var vendnm = $("#vendnm").val();

            if (invno != "") {

                $('#chkinvs').load('check_inv.php?invno=' + invno + '&vendnm=' + vendnm).fadeIn('fast');

            }

        }

        function chkvendor() {

            var vendnm = $("#vendnm").val();

            var vndrstateid = $("#vndrstateid").val();

            if (vendnm == "") {

                $("#invno").val("");

                $("#errormsg").html("! Please Select Vendor");

                $("#errordiv").show().delay(6000).fadeOut();

            } else if (vndrstateid == "") {

                $("#invno").val("");

                $("#errormsg").html("! Please Select a Vendor with Billing State.");

                $("#errordiv").show().delay(6000).fadeOut();

            } else {

                $("#errormsg").html("");

                $("#errordiv").show().delay(6000).fadeOut();

            }

        }

        function getDtls() {

            var billstate = "";

            var vendnm = "";

            billstate = document.getElementById('billstate').value;

            vendnm = document.getElementById('vendnm').value;

            var gsttype = $("#gsttype").val();

            if (billstate == "")

            {

                $('#getdtll').load('getdtls_vendor.php?gsttype=' + gsttype).fadeIn('fast');

            } else if (billstate != "")

            {

                $('#getdtll').load('getdtls_vendor.php?bst=' + billstate + '&vendnm=' + vendnm + '&gsttype=' + gsttype).fadeIn('fast');

            }

        }
        $(document).ready(function() {

            // invtp invno dtt billstate vendnm pr_id jobordr org 

            $("#submit").click(function() {
                var org = $("#org").val();
                //var attchfile = $("#attchfile").val(); 
                var fileSize = 0;
                var attchfile = $("#attchfile")[0]; // Get the input element
                if (attchfile.files && attchfile.files[0]) {
                    var fileName = attchfile.files[0].name; // Get the name of the selected file
                    var fileExtension = fileName.substr(fileName.lastIndexOf('.') + 1).toLowerCase(); // Get the file extension
                    //console.log(fileExtension);

                }
                var billstate = $("#billstate").val();
                var dtt = $("#dtt").val();
                var vendnm = $("#vendnm").val();
                var vndrstateid = $("#vndrstateid").val();
                var invno = $("#invno").val();
                var pr_id = $("#pr_id").val();
                var jobordr = $("#jobordr").val();
                var gsttype = $("#gsttype").val();
                var trs = $("#trs").val();
                var tprs = $("#tprs").val();
                var descpp = $("#descpp").val();
                var joborder_type = $("#joborder_type").val();
                var isdupmilstn = 0;
                var issubprjempty = 0;
                var isbmempty = 0;
                var isqtyempty = 0;
                var isqtyinvalid = 0;
                var isworkvalinvalid = 0;
                var isrtempty = 0;
                var isrtwrong = 0;
                var isigstempty = 0;
                var iscgstempty = 0;
                var issgstempty = 0;
                var regExp = /[a-zA-Z]/g;
                if (org == '') {
                    $("#errormsg").html("! Please Select Organization");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#org").focus();
                    return false;
                } else if (billstate == '') {
                    $("#errormsg").html("! Please Select Organization Billing State");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#billstate").focus();
                    return false;

                } else if (dtt == '') {
                    $("#errormsg").html("! Please Select Invoice Date");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#dtt").focus();
                    return false;
                } else if (vendnm == '') {
                    $("#errormsg").html("! Please Select Vendor");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#vendnm").focus();
                    return false;
                } else if (vndrstateid == '') {
                    $("#errormsg").html("! Please Select Vendor with Billing State");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#vendnm").focus();
                    return false;
                } else if (invno == '') {
                    $("#errormsg").html("! Please Enter Invoice Number");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#invno").focus();
                    return false;
                } else if (pr_id == '') {
                    $("#errormsg").html("! Please Select Project");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#pr_id").focus();
                    return false;
                } else if (jobordr == '') {
                    $("#errormsg").html("! Please Select Job Order");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#jobordr").focus();
                    return false;
                } else if (attchfile.files && attchfile.files[0] && fileExtension != 'pdf' && fileExtension != 'jpg' && fileExtension != 'jpeg') {
                    $("#errormsg").html("! Please attach PDF/JPG/JPEG Document only.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#attchfile").focus();
                    return false;

                } else if (attchfile.files && attchfile.files[0] && attchfile.files[0].size > 2097152) {
                    $("#errormsg").html("! Please attach Document with in 2MB.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#attchfile").focus();
                    return false;
                }
                var arr1 = [];

                $(".subproj").each(function(item) {
                    var bm = $(this).closest("tr").find('.bm').val();
                    var qty = $(this).closest("tr").find('.qty').val();
                    var totqnty = $(this).closest("tr").find('.totqnty').text();
                    var totalamnt = $(this).closest("tr").find('.totalamnt').val();
                    var totavwkval = $(this).closest("tr").find('.totavwkval').text();

                    //  alert("qty="+qty);
                    //  alert("totqnty="+totqnty);
                    var rt = $(this).closest("tr").find('.rt').val();
                    var bmrate = $(this).closest("tr").find('.bmrate').val();
                    //alert(bmrate);
                    var igst = $(this).closest("tr").find('.igst').val();
                    var cgst = $(this).closest("tr").find('.cgst').val();
                    var sgst = $(this).closest("tr").find('.sgst').val();
                    //console.log("bmrate="+bmrate);

                    //console.log("rt="+rt);
                    if (arr1.includes(bm)) {
                        $("#errormsg").html("! Please Don't select same milestone twice.");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.bm').focus();
                        isdupmilstn = Number(isdupmilstn + 1);
                        return false;
                    } else if ($(this).val() == "") {
                        $("#errormsg").html("! Please Select Sub Project");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).focus();
                        issubprjempty = Number(issubprjempty + 1);
                        return false;
                    } else if (bm == "") {
                        $("#errormsg").html("! Please Select B.M.");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.bm').focus();
                        isbmempty = Number(isbmempty + 1);
                        return false;
                    } else if (qty == "") {
                        $("#errormsg").html("! Please Enter Quantity");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.qty').focus();
                        isqtyempty = Number(isqtyempty + 1);
                        return false;
                    } else if (Number(qty) <= 0) {
                        $("#errormsg").html("! Please Enter Valid Quantity");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.qty').focus();
                        isqtyempty = Number(isqtyempty + 1);
                        return false;
                    } else if (joborder_type != 2 && Number(qty) > Number(totqnty)) {
                        $("#errormsg").html("! Please Enter Valid Quantity. Quantity entered exceeds the Available Quantity.");
                        $("#errordiv").show().delay(15000).fadeOut();
                        $(this).closest("tr").find('.qty').focus();
                        isqtyinvalid = Number(isqtyinvalid + 1);
                        return false;
                    } else if (rt == "") {
                        $("#errormsg").html("! Please Enter Rate");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.rt').focus();
                        isrtempty = Number(isrtempty + 1);
                        return false;
                    }

                    //else if(regExp.test(rt)){
                    else if (isNaN(+rt)) {

                        $("#errormsg").html("! Invalid Rate");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.rt').focus();
                        isrtwrong = Number(isrtwrong + 1);
                        return false;
                    } else if (Number(rt) > Number(bmrate)) {
                        //$(this).val(bmrate.toFixed());
                        $("#errormsg").html("! Rate must be less than or equal to " + bmrate);
                        $("#errordiv").show().delay(10000).fadeOut();
                        $(this).closest("tr").find('.rt').focus();
                        isrtwrong = Number(isrtwrong + 1);
                        return false;
                    } else if (gsttype == 1 && igst == "") {
                        $("#errormsg").html("! Please Select IGST");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.igst').focus();
                        isigstempty = Number(isigstempty + 1);
                        return false;
                    } else if (gsttype == 2 && cgst == "") {
                        $("#errormsg").html("! Please Select CGST");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.cgst').focus();
                        iscgstempty = Number(iscgstempty + 1);
                        return false;
                    } else if (gsttype == 2 && sgst == "") {
                        $("#errormsg").html("! Please Select SGST");
                        $("#errordiv").show().delay(6000).fadeOut();
                        $(this).closest("tr").find('.sgst').focus();
                        issgstempty = Number(issgstempty + 1);
                        return false;
                    } else if (Number(totalamnt) > Number(totavwkval)) {
                        $("#errormsg").html("! Total Amount & Work Value Mismatch.");
                        $("#errordiv").show().delay(15000).fadeOut();
                        $(this).closest("tr").find('.qty').focus();
                        isworkvalinvalid = Number(isworkvalinvalid + 1);
                        return false;
                    }
                    if (isdupmilstn == 0) {
                        arr1.push(bm);
                    }

                });
                if (issubprjempty > 0 || isbmempty > 0 || isqtyempty > 0 || isqtyinvalid > 0 || isworkvalinvalid > 0 || isrtempty > 0 || isrtwrong > 0 || isigstempty > 0 || iscgstempty > 0 || issgstempty > 0 || isdupmilstn > 0) {
                    return false;
                } else if (tprs != '' && tprs > 0 && trs == '') {
                    $("#errormsg").html("! Please Select TDS");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#trs").focus();
                    return false;
                } else if (trs != '' && tprs == '') {
                    $("#errormsg").html("! Please Enter TDS %");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#tprs").focus();
                    return false;
                } else if (descpp == '') {
                    $("#errormsg").html("! Please Select Description");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#descpp").focus();
                    return false;
                } else {
                    $("#submit").hide();
                    return true;
                }
            });

        });
        $(function() {

            $('#dtt').datetimepicker({
                format: 'DD-MM-YYYY'
            });

        });
    </script>

    <script>
    </script>



</head>

<body>

    <!-- <body onload="getDtls()"> -->

    <div id="wrapper" style="overflow: hidden;">

        <!-- Navigation -->

        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

            <?php require_once('../header.php'); // include Header Portion 
            ?>

            <?php require_once('../menu.php'); // include Menu Portion 
            ?>

        </nav>

        <div id="page-wrapper" style="background-color: white;">

            <section class="top-sec">

                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <h4 class="alert-success p-2 fw-bolder text-center">Edit Voucher Entry
                            <span class="float-right list_icon ">
                                <a href="#" class="btn btn-primary" onclick="javascript:history.go(-1)"><i class="fa-solid fa-arrow-left fa-sm"></i></a>
                            </span>
                        </h4>
                    </div>
                    <!--<div class="col-lg-11 col-md-11 col-sm-6 col-xs-6">-->

                    <!--	<h4 class="float-left"><b>Edit Voucher</b></h4>-->

                    <!--</div>-->

                    <!--<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6 pt-1"  align="right">-->
                    <!--	<a class="btn btn-warning" onClick='javascript:history.go(-1)' href="#"><i class="fa-solid fa-arrow-left fa-sm"></i></a>-->
                    <!--</div>-->

                </div>
                <div class="row">

                    <?php

                    if (isset($msg)) {
                        echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                        echo "<br>";
                    }

                    ?>

                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <div class="form-row">

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="org">Organization</label>

                                    <select name="org" id="org" class="form-control select2" onchange="bilstateLoad()">

                                        <option value="">---Select Org---</option>

                                        <?php

                                        $sqs = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));

                                        while ($rsm = mysqli_fetch_array($sqs)) {

                                            $idds = $rsm['id'];

                                            $organisation = $rsm['organisation'];

                                            if ($edit_org == $idds) $selt = "selected";

                                            else $selt = "";

                                        ?>

                                            <option value="<?php echo $idds; ?>" <?php echo $selt; ?>><?php echo $organisation; ?></option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="billstate">Billing State</label>

                                    <div id="loadbilstate">

                                        <?php

                                        $matt11 = "SELECT id,sname FROM prj_state WHERE id IN(SELECT sid FROM pur_address WHERE org_id=$edit_org AND status= '1' group by sid) AND status='1' ORDER BY sname ASC";

                                        $ftchmatt11 = mysqli_query($con, $matt11);

                                        ?>

                                        <!-- <select name="billstate" id="billstate" class="form-control" onchange="getDtls(),getSubProj()"> -->

                                        <select name="billstate" id="billstate" class="form-control select2" onchange="getorggst(this.value)">

                                            <option value="">--- Select ---</option>

                                            <?php while ($rec = mysqli_fetch_object($ftchmatt11)) {

                                                $id = $rec->id;

                                                $sname = $rec->sname;

                                                $sname = ucwords(strtolower($sname));

                                                if ($edit_billstate == $id) $selt = "selected";

                                                else $selt = "";

                                            ?>

                                                <option value="<?php echo $id; ?>" <?php echo $selt; ?>><?php echo $sname; ?></option>

                                            <?php } ?>

                                        </select>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="orggst">Organization GST</label>

                                    <div id="loadstategst">

                                        <input type="text" class="form-control" name="orggst" id="orggst" placeholder="GST No." readonly value="<?php echo $edit_gst_no; ?>">

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="invtp">Invoice Type</label>

                                    <input type="text" class="form-control" name="invtp" id="invtp" value="Vendor" readonly>

                                </div>

                            </div>

                            <div class="col-lg-1 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="dtt">Date</label>

                                    <input type="text" name="dtt" id="dtt" class="form-control" value="<?php echo $edit_userdt; ?>">

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="enteredby">Entered By</label>

                                    <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">

                                    <input type="hidden" name="ddt" id="ddt" value="<?php echo $edt; ?>" readonly>

                                    <input type="hidden" name="empcode" id="empcode" value="<?php echo $empid; ?>" readonly>

                                    <input type="hidden" name="gsttype" id="gsttype" value="" readonly>

                                </div>

                            </div>

                        </div>

                        <div class="form-row" id="vendorsec">

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="vendnm">Vendor Name</label>

                                    <select name="vendnm" id="vendnm" class="form-control select2" onchange="projLoad(this.value)">

                                        <?php $matt = "SELECT id AS vid,TRIM(vendor_name) AS vendor_name FROM prj_vendor WHERE id IN(SELECT vendor FROM prj_joborder_req WHERE app_status='1' AND orgn='$edit_org' AND (jo_status='0' OR jo_status='2') AND jon>0 GROUP BY vendor) AND bilstate>0 ORDER BY vendor_name ASC";

                                        $ftchmatt = mysqli_query($con, $matt);

                                        ?>

                                        <option value="">Select Vendor</option>

                                        <?php while ($rowmt = mysqli_fetch_object($ftchmatt)) {

                                            $vid = $rowmt->vid;

                                            $vendor_name = ucwords(strtolower($rowmt->vendor_name));

                                            if ($edit_vendornm == $vid) $selt = "selected";

                                            else $selt = "";

                                            echo "<option value='" . $vid . "' " . $selt . ">" . $vendor_name . "</option>";
                                        } ?>

                                    </select>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="vndrgst">Vendor State</label>

                                    <div id="loadvndrstate">

                                        <input type="text" class="form-control" name="vndrstate" id="vndrstate" placeholder="State" readonly value="<?php echo $edit_vend_sname; ?>">

                                        <input type="hidden" name="vndrstateid" id="vndrstateid" value="<?php echo $edit_vend_bilstate; ?>">

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="vndrgst">Vendor GST</label>

                                    <div id="loadvndrgst">

                                        <input type="text" class="form-control" name="vndrgst" id="vndrgst" placeholder="GST No." readonly value="<?php echo $edit_vend_gst_no; ?>">

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="invno">Invoice No.</label>

                                    <input type="text" name="invno" id="invno" class="form-control" autocomplete="off" onblur="checkInv(this.value)" onkeyup="chkvendor()" placeholder="Invoice No. ....." value="<?php echo $edit_invno; ?>">

                                </div>

                            </div>

                            <div class="col-lg-1 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="pr_id">Project Name</label>

                                    <div id="loadproj">

                                        <select name="pr_id" id="pr_id" class="form-control select2" onchange="jobordLoad()">

                                            <option value="">Select Project</option>

                                            <?php $sql_fetchs = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND (x.jo_status='0' OR x.jo_status='2') AND x.app_status ='1' AND x.block_req_raise !='1' AND x.`vendor`='$edit_vendornm' GROUP BY y.pname");

                                            while ($rowm = mysqli_fetch_object($sql_fetchs)) {

                                                $pjid = $rowm->pid;

                                                $pname = $rowm->pname;

                                                if ($edit_projnm == $pjid) $selt = "selected";

                                                else $selt = "";

                                            ?>

                                                <option value="<?php echo $pjid; ?>" <?php echo $selt; ?>><?php echo $pname; ?></option>

                                            <?php } ?>

                                        </select>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">

                                <div class="form-group">

                                    <label for="jobordr">Job Order</label>

                                    <div id="loadjobord">

                                        <select name="jobordr" id="jobordr" class="form-control select2">

                                            <option value="">Select Job-order</option>

                                            <?php

                                            //jo_status: 0=Active, 1=cancelled, 2=closed

                                            $matt = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE vendor='$edit_vendornm' AND  proj_id='$edit_projnm' $orgs AND jon !='' AND (jo_status='0' OR jo_status='2') AND app_status ='1' AND block_req_raise !='1'  ");

                                            while ($rowms = mysqli_fetch_object($matt)) {

                                                $joid = $rowms->id;

                                                $jon_job = $rowms->jon;

                                                if ($edit_joborder == $joid) $selt = "selected";

                                                else $selt = "";

                                            ?><option value="<?php echo $joid; ?>" <?php echo $selt; ?>><?php echo $jon_job; ?></option><?php

                                                                                                                                    } ?>

                                        </select>

                                    </div>

                                </div>

                                <input type="hidden" name="joborder_type" id="joborder_type" value="">

                            </div>

                        </div>
                        <div class="form-row">

                            <div id="mat_dtl_div">

                                <?php if (isset($edit_doc_file_path)) { ?>

                                    <div class="col-lg-3 col-md-3">

                                        <div class="form-group" style="padding-top:20px;">

                                            <a href="<?= $edit_doc_file_path ?>" style="font-weight: bold;text-decoration: none;" class="form-control text-primary2" target="_blank">Download Attachment </a>

                                        </div>

                                    </div>

                                <?php } ?>

                                <div class="col-lg-3 col-md-3">

                                    <div class="form-group">

                                        <label for="attchfile">Upload/Update Doc</label>

                                        <input type="file" name="attchfile" id="attchfile" class="btn btn-warning">

                                    </div>

                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12">

                                    <div id="chkinvs"></div>

                                    <div id="getdtll">

                                        <div class="table-responsive">

                                            <table id="aptbl" class="table table-bordered table-hover" style="width:130%;max-width:130%;">

                                                <thead>

                                                    <tr>

                                                        <th style="width:15%">Sub Proj</th>

                                                        <th style="width:6%">B.M.</th>

                                                        <th style="width:12%">W.Name</th>

                                                        <th style="width:7%">Qty</th>

                                                        <th style="width:7%">Rate</th>

                                                        <th style="width:8%">Amount</th>

                                                        <th style="width:8%">IGST</th>

                                                        <th style="width:8%">CGST</th>

                                                        <th style="width:8%">SGST</th>

                                                        <th style="width:8%">Gst Tot</th>

                                                        <th style="width:8%">Total</th>

                                                        <th style="width:5%">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    <?php

                                                    $alltotal = 0;

                                                    $allamnt = 0;

                                                    $counter = 0;

                                                    while ($vdrec = mysqli_fetch_array($vdqry)) {

                                                        $counter++;

                                                        $voucheerDetailsid = $vdrec['id'];

                                                        $subproj = $vdrec['subproj'];

                                                        $bm = $vdrec['bm'];

                                                        $wnm = $vdrec['wnm'];

                                                        $qty = $vdrec['qty'];

                                                        $rt = $vdrec['rt'];

                                                        $allamnt += $amnt = $vdrec['amnt'];

                                                        $igst = $vdrec['igst'];

                                                        $igstamnt = $vdrec['igstamnt'];

                                                        $cgst = $vdrec['cgst'];

                                                        $cgstamnt = $vdrec['cgstamnt'];

                                                        $sgst = $vdrec['sgst'];

                                                        $sgstamnt = $vdrec['sgstamnt'];

                                                        $alltotal += $totl = $vdrec['totl'];

                                                        $gstamnt = $igstamnt + $cgstamnt + $sgstamnt;

                                                        if ($gsttype == 1) {

                                                            $cgststyle = "style='pointer-events: none;' disabled";
                                                        } else $cgststyle = '';

                                                        if ($gsttype == 2) {

                                                            $igststyle = "style='pointer-events: none;' disabled";
                                                        } else $igststyle = '';
                                                        //=========getavlbleqnty========

                                                        //$bm = $_POST['bm'];

                                                        $jobordrid = $edit_joborder;


                                                        $uniqval = $db->shownamefromidAlt("uniqval", "prj_joborder_req", "id='$jobordrid' AND app_status='1'");
                                                        $joborder_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "id='$jobordrid' AND app_status='1'");
                                                        if ($joborder_type == 1 || $joborder_type == 4 || $joborder_type == 5 || $joborder_type == 7) { //normal and loose
                                                            $alias_name = $db->shownamefromidAlt("alias_name", "prj_sub_bms", "id=$bm");
                                                        } else {
                                                            $alias_name = $db->shownamefromidAlt("alias_name", "prj_sub_bms_rate", "id=$bm");
                                                        }

                                                        $availQnty = '';
                                                        if ($joborder_type != 2) {
                                                            $totqty = $db->shownamefromidAlt("sum(qty)", "prj_joborder_req_dtls", "sub_proj_id=$subproj AND bm=$bm AND uniqcode='$uniqval' AND status='1'");

                                                            $qty_invoiced = $db->shownamefromidAlt("sum(b.qty)", "fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id=b.voucher_id", "a.joborder=$jobordrid AND a.status!='6' AND b.subproj=$subproj AND b.bm=$bm AND a.invoice_from='0'");  // While Live hear invoice_form have to reove if vendor portal was not live. (Sree) 27-02-2025

                                                            $qty_invoiced_Vprtl = $db->shownamefromidAlt("sum(b.qty)", "fin_voucher_vportl a RIGHT JOIN fin_voucher_details_vportl b ON a.id=b.fin_voucher_id", "a.jo_id=$jobordrid  AND a.spj_id=$subproj AND b.bm=$bm AND a.status!='6' "); // While Live hear fin_voucher_vportl have to reove if vendor portal was not live. (Sree) 27-02-2025

                                                            if ($qty_invoiced == '' || $qty_invoiced == NULL || $qty_invoiced <= 0) $qty_invoiced = 0;
                                                            if ($qty_invoiced_Vprtl == '' || $qty_invoiced_Vprtl == NULL || $qty_invoiced_Vprtl <= 0) $qty_invoiced_Vprtl = 0;
                                                            $availQnty = $totqty - ($qty_invoiced + $qty_invoiced_Vprtl);
                                                        }
                                                        $availQnty += $qty;
                                                        //========avlbl work val========

                                                        $avwrkval = 0;
                                                        if ($joborder_type == 3 || $joborder_type == 6 || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate") || (($joborder_type == 4 || $joborder_type == 7) && $ptype == "Corporate")) { //Additional job order

                                                            $wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON  x.unique_id = y.unique_id WHERE x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND activity LIKE '%Completed%' AND y.app_status='1'");
                                                            $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                                                            $avwrkval = $wrkvalress['work_value'];
                                                            if (is_null($avwrkval)) {
                                                                $wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE  x.sub_prj_id=$subproj AND x.sub_work=$bm AND x.jo_no=$jon AND x.status='1' AND y.app_status='1'");
                                                                $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
                                                                $avwrkval = $wrkvalress2['work_value'];
                                                            }
                                                        } else {
                                                            // $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN ( SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id ) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = $subproj AND a.sub_work =$bm AND a.jo_no = $jon AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");
                                                            $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN prj_dpr_work b ON a.dprwrk_id = b.id WHERE a.sub_prj_id = '$subproj' AND a.sub_work ='$bm' AND a.jo_no = '$jon' AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");

                                                            $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                                                            $avwrkval = $wrkvalress['work_value'];
                                                        }
                                                        if (is_null($avwrkval)) $avwrkval = 0;
                                                        $wrkbal = 0;
                                                        $totvouchval = 0;
                                                        $totvouchval = $db->shownamefromidAlt("sum(a.totl)", "fin_voucher_details a LEFT JOIN fin_voucher b ON a.voucher_id=b.id", "a.subproj=$subproj AND a.bm=$bm AND b.joborder=$jobordrid AND b.status!='6' AND b.invoice_from='0' "); // While Live hear invoice_form have to reove if vendor portal was not live. (Sree) 27-02-2025

                                                        $totvouchval_Vprtl = $db->shownamefromidAlt("sum(b.total_amount)", "fin_voucher_details_vportl b LEFT JOIN fin_voucher_vportl a ON b.fin_voucher_id=a.id", "a.spj_id=$subproj AND b.bm=$bm AND a.jo_id=$jobordrid  AND a.status!='6'"); // While Live hear fin_voucher_vportl have to reove if vendor portal was not live. (Sree) 27-02-2025


                                                        if (is_null($totvouchval)) $totvouchval = 0;
                                                        if (is_null($totvouchval_Vprtl)) $totvouchval_Vprtl = 0;
                                                        $wrkbal = $avwrkval - ($totvouchval + $totvouchval_Vprtl);
                                                        $wrkbal += $totl;
                                                        $wrkbal = round($wrkbal, 2);

                                                        $ratecntqry = mysqli_query($con, "SELECT unit_price,gst_percent FROM prj_joborder_req_dtls WHERE sub_proj_id=$subproj AND bm=$bm AND uniqcode='$uniqval' AND status='1'");
                                                        while ($ratecntres = mysqli_fetch_assoc($ratecntqry)) {
                                                            $unit_price = $ratecntres['unit_price'];
                                                            $gst_percent = $ratecntres['gst_percent'];
                                                        }
                                                        $unit_price = number_format((float)$unit_price, 2, '.', '');

                                                    ?>

                                                        <tr class="acaclass">

                                                            <td>

                                                                <select name="subproj[]" class="subproj form-control" required>

                                                                    <?php

                                                                    $matts = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE id IN(SELECT sub_proj_id FROM `prj_joborder_req_dtls` WHERE uniqcode='$uniqval' AND `status`= '1')");

                                                                    ?><option value="">Select</option><?php

                                                                                                        while ($rowms = mysqli_fetch_object($matts)) {

                                                                                                            $spid = $rowms->id;

                                                                                                            $spname = $rowms->spname;

                                                                                                            if ($subproj == $spid) $selt = "selected";

                                                                                                            else $selt = "";

                                                                                                        ?><option value="<?php echo $spid; ?>" <?php echo $selt; ?>><?php echo $spname; ?></option><?php

                                                                                                                                                                                                } ?>

                                                                </select>

                                                            </td>

                                                            <td>

                                                                <select name="bm[]" class="bm form-control" required>

                                                                    <?php

                                                                    if ($joborder_type == 1 || $joborder_type == 4 || $joborder_type == 7 || $joborder_type == 5) { //normal and loose

                                                                        $matt = mysqli_query($con, "SELECT y.`sub_bms`, y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms` y WHERE x.`sub_proj_id` = '$subproj' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!=''");
                                                                    } else {

                                                                        $matt = mysqli_query($con, "SELECT y.`sub_bms`, y.`id` as bmid FROM `prj_joborder_req_dtls` x,`prj_sub_bms_rate` y WHERE x.`sub_proj_id` = '$subproj' AND x.`uniqcode`='$uniqval' AND x.`bm` = y.`id` AND y.`id`!=''"); //actual query

                                                                    }

                                                                    ?><option value="">Select B.M</option><?php

                                                                                                            while ($rowms = mysqli_fetch_object($matt)) {

                                                                                                                $bmid = $rowms->bmid;

                                                                                                                $sub_bms = $rowms->sub_bms;

                                                                                                                if ($bm == $bmid) $selt = "selected";

                                                                                                                else $selt = "";

                                                                                                            ?><option value="<?php echo $bmid; ?>" <?php echo $selt; ?>><?php echo $sub_bms; ?></option><?php } ?>

                                                                </select>

                                                            </td>

                                                            <td>

                                                                <input type="text" name="wnm[]" readonly class="wnm form-control" required value="<?php echo $wnm; ?>">

                                                            </td>

                                                            <td>

                                                                <input type="text" name="qty[]" class="qty form-control nodrop" onkeypress="return isNumberKey(event,this)" required autocomplete="off" style="display: inline;" value="<?php echo $qty; ?>">

                                                                <div style="display:inline;" class="avlblqnty">

                                                                    <strong>/ </strong><strong style='color:brown;' class='totqnty'><?php echo $availQnty; ?></strong>

                                                                </div>

                                                            </td>

                                                            <td>

                                                                <input type="text" name="rt[]" class="rt form-control nodrop" required autocomplete="off" value="<?php echo $rt; ?>">

                                                                <input type="hidden" name="bmrate[]" class="bmrate" value="<?php echo $unit_price; ?>">

                                                            </td>

                                                            <td><input type="text" readonly name="amnt[]" class="amnt form-control" value="<?php echo $amnt; ?>" required></td>

                                                            <td>

                                                                <select name="igst[]" class="igst form-control" <?= $igststyle; ?>>

                                                                    <option value="">Select</option>

                                                                    <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));

                                                                    while ($rsm = mysqli_fetch_array($sqs)) {

                                                                        $intstrate = $rsm['intstrate'];

                                                                        $gstslab = $rsm['gstslab'];

                                                                        $intstrate = (int)($intstrate);

                                                                        if ($gsttype == 1 && $intstrate == $igst) $selt = "selected";

                                                                        else $selt = "";

                                                                    ?><option value="<?php echo $intstrate; ?>" <?php echo $selt; ?>><?php echo $gstslab; ?></option><?php

                                                                                                                                                                    } ?>

                                                                </select>

                                                                <input type="hidden" name="igstamnt[]" class="igstamnt form-control" value="<?php echo $igstamnt; ?>">

                                                            </td>

                                                            <td>

                                                                <select name="cgst[]" class="cgst form-control" <?= $cgststyle; ?>>

                                                                    <option value="">Select</option>

                                                                    <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));

                                                                    while ($rsm = mysqli_fetch_array($sqs)) {

                                                                        $intstrate = $rsm['intstrate'];

                                                                        $gstslab = $rsm['gstslab'];

                                                                        if ($gsttype == 2 && $intstrate == $cgst) $selt = "selected";

                                                                        else $selt = "";

                                                                    ?><option value="<?php echo $intstrate; ?>" <?php echo $selt; ?>><?php echo $gstslab; ?></option>

                                                                    <?php } ?>

                                                                </select>

                                                                <input type="hidden" name="cgstamnt[]" class="cgstamnt form-control" value="<?php echo $cgstamnt; ?>">

                                                            </td>
                                                            <td>

                                                                <select name="sgst[]" class="sgst form-control" <?= $cgststyle; ?>>

                                                                    <option value="">Select</option>

                                                                    <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));

                                                                    while ($rsm = mysqli_fetch_array($sqs)) {

                                                                        $intstrate = $rsm['intstrate'];

                                                                        $gstslab = $rsm['gstslab'];

                                                                        if ($gsttype == 2 && $intstrate == $sgst) $selt = "selected";

                                                                        else $selt = "";

                                                                    ?><option value="<?php echo $intstrate; ?>" <?php echo $selt; ?>><?php echo $gstslab; ?></option>

                                                                    <?php } ?>

                                                                </select>

                                                                <input type="hidden" name="sgstamnt[]" class="sgstamnt form-control" value="<?php echo $sgstamnt; ?>">

                                                            </td>
                                                            <td><input type="text" name="gstamnt[]" class="gstamnt form-control" style="pointer-events:none;" readonly required value="<?php echo $gstamnt; ?>"></td>

                                                            <td>

                                                                <input type="text" name="totalamnt[]" class="totalamnt form-control" style="pointer-events:none;" readonly required value="<?php echo $totl; ?>">

                                                                <div style="display:inline;" class="avlblwrkval">

                                                                    <strong>/ </strong><strong style='color:brown;' class='totavwkval'><?php echo $wrkbal; ?></strong> (<?php echo $avwrkval; ?>-<?php echo $totvouchval; ?>)

                                                                </div>

                                                            </td>

                                                            <td class="change">

                                                                <?php if ($counter > 1) {

                                                                ?><button name="remove" class="btn btn-danger remove"><i class="fa fa-times" aria-hidden="true"></i></button><?php

                                                                                                                                                                            } else { ?>

                                                                    <button type="button" class="btn btn-primary addmore"><i class="fa fa-plus" aria-hidden="true"></i></button>

                                                                <?php } ?>

                                                            </td>

                                                        </tr>

                                                    <?php } ?>

                                                </tbody>

                                            </table>

                                        </div>

                                        <div>

                                            <table class="table mt-2 table-bordered table-hover">

                                                <tbody>

                                                    <tr>

                                                        <td colspan="2" style="text-align:right;width:43%"></td>

                                                        <td style="text-align:right;width:14%"><strong>Total Amount :</strong></td>

                                                        <td style="width:14%">

                                                            <input type="text" readonly class="form-control" name="amt" id="amt" value="<?php echo $allamnt; ?>">

                                                        </td>

                                                        <td colspan="2" style="text-align:right;width:14%"><strong>Grand Total :</strong></td>

                                                        <td style="width:15%">

                                                            <input type="text" readonly class="form-control" name="tam" id="tam" value="<?php echo $alltotal; ?>">

                                                        </td>

                                                    </tr>

                                                    <tr>

                                                        <td colspan="2" style="width:43%"></td>

                                                        <td colspan="3" style="width:32%">

                                                            <select name="trs" id="trs" class="form-control select2" onchange="tprsfunc()">

                                                                <option value="">Select TDS</option>

                                                                <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");

                                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {

                                                                    $tdsid = $fthbms->id;

                                                                    if ($edit_is_tds == 1 && $edit_trs == $tdsid) $selt = "selected";

                                                                    else $selt = "";

                                                                ?>

                                                                    <option value="<?php echo $fthbms->id; ?>" <?php echo $selt; ?>><?php echo $fthbms->subtypenm; ?></option>

                                                                <?php  } ?>

                                                            </select>

                                                        </td>

                                                        <td style="width:15%">

                                                            <input type="text" name="tprs" id="tprs" class="form-control" autocomplete="off" onkeyup="checkper()" placeholder="TDS Percentage" onkeypress="return isNumberKey2(event)" value="<?php echo $edit_tprs; ?>">

                                                        </td>

                                                        <td style="width:10%">

                                                            <input type="text" name="trspamnt" id="trspamnt" class="form-control" readonly placeholder="TDS Amount" value="<?php echo $edit_tprsamnt; ?>">

                                                        </td>

                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0px;">

                                            <div class="panel panel-default">

                                                <div class="panel-heading"><strong>Approval Trail</strong></div>

                                                <div class="panel-body" style="padding: 5px;">

                                                    <table class="table table-bordered" style="margin-bottom: 0px;">

                                                        <thead class="bg-dark">

                                                            <tr>

                                                                <th class="text-center">Status</th>
                                                                <th class="text-center">By</th>
                                                                <th class="text-center">Message/ Instruction</th>
                                                                <th class="text-center">Date</th>
                                                                <th class="text-center">Time</th>
                                                                <th class="text-center">I.P. Address</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php $getbmsqr = mysqli_query($con, "Select b.remark, b.descp, b.created_by, b.created,b.appv_ip, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by where b.voucher_id=$recheckid");

                                                            if (mysqli_num_rows($getbmsqr) > 0) {

                                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {

                                                                    $remark = $fthbms->remark;

                                                                    $fullname = $fthbms->fullname;

                                                                    $descp = $fthbms->descp;

                                                                    $appv_ip = $fthbms->appv_ip;

                                                                    $cret_date = date("d-m-Y", strtotime($fthbms->created));

                                                                    $cret_time = date("H:i a", strtotime($fthbms->created));

                                                            ?>

                                                                    <tr>

                                                                        <td><?php echo $remark; ?></td>

                                                                        <td><?php echo $fullname; ?></td>

                                                                        <td><?php echo $descp; ?></td>

                                                                        <td><?php echo $cret_date; ?></td>

                                                                        <td><?php echo $cret_time; ?></td>

                                                                        <td><?php echo $appv_ip; ?></td>

                                                                    </tr>

                                                                <?php }
                                                            } else {

                                                                ?><tr>
                                                                    <td colspan="5"><strong style="color:red;">! No Trail Found</strong></td>
                                                                </tr><?php

                                                                    } ?>

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                </div>

                                <div class="col-lg-12">

                                    <div class="form-group">

                                        <label for="descpp">Description.</label>

                                        <textarea name="descpp" id="descpp" class="form-control" placeholder="Description.." value="<?php echo $edit_descpp; ?>"></textarea>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="col-lg-10" style="padding: 5px;">

                                <div class="col-md-12" id="errordiv" style="display:none;" align="center">

                                    <strong style="color:red;font-size: 14px;" id="errormsg"></strong>

                                </div>

                            </div>

                            <div class="col-lg-2">

                                <div class="float-right">

                                    <input type="hidden" name="editid" value="<?php echo $recheckid; ?>">

                                    <input type="hidden" name="referrer" value="<?= $referrer ?>">

                                    <input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary fw-bolder">

                                </div>

                            </div>

                        </div>

                    </form>

                    <p style="padding-top:20px;">&nbsp;</p>

                    <!-- //Body Ends Here -->

                </div>

            </section>

        </div>

        <!-- /#page-wrapper -->

        <?php require_once('../footer.php'); ?>

    </div>

    <!-- /#wrapper -->

    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->

    <script src="../js/startmin.js"></script>

    <script>
        $('.select2').select2();

        function tprsfunc() {

            $("#tprs").val("");

            $("#trspamnt").val("");

        }

        function isNumberKey(evt, element) {

            var charCode = (evt.which) ? evt.which : event.keyCode

            if (charCode > 31 && (charCode < 48 || charCode > 57) && !(charCode == 46 || charCode == 8))

                return false;

            else {

                var len = $(element).val().length;

                var index = $(element).val().indexOf('.');

                if (index > 0 && charCode == 46) {

                    return false;

                }

                if (index > 0) {

                    var CharAfterdot = (len + 1) - index;

                    if (CharAfterdot > 6) {

                        return false;

                    }

                }
            }

            return true;

        }

        function isNumberKey2(evt) {

            var charCode = (evt.which) ? evt.which : event.keyCode;

            //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal

            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) //for allowing decimal

                return false;

            return true;

        }
        $(document).ready(function() {

            $(".addmore").unbind().click(function() { //for clicking only once

                var html = $(".acaclass").first().clone(true, true);

                $(html).find(".change").html('<button name="remove" class="btn btn-danger remove"><i class="fa fa-times" aria-hidden="true"></i></button>');

                $(html).find(".avlblwrkval").html('');

                $(html).find(".bm").html('<option value="">Select B.M</option>');

                resethtml(html);

                $(".acaclass").last().after(html);

            });
            $("body").on("click", ".remove", function() {

                var gsttype = '<?= $gsttype ?>';

                $(this).parents(".acaclass").remove();

                calculation(gsttype);

            });
            $('.nodrop').bind("cut copy paste drop", function(e) {

                e.preventDefault();

            });
            $(document).on('change', '.subproj', function() { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                var subproelmt = $(this);

                var subprjid = $(this).val();

                var jobordrid = $("#jobordr").val();

                $.ajax({

                    url: "util3.php",

                    type: "POST",

                    data: {
                        action: "getbm",
                        subprjid: subprjid,
                        jobordrid: jobordrid
                    },

                    success: function(res) {

                        subproelmt.closest("tr").find(".bm").html(res);

                        resetmat(subproelmt);

                        calculation(gsttype);

                    }

                });

            });

            //$(document).on('change', '.bm', function() { //for dynamic //getting called multiple times

            $(".bm").unbind().change(function() { //for clicking only once

                var gsttype = '<?= $gsttype ?>';

                var bmelmt = $(this);

                var bm = $(this).val();

                if (bm != '') {

                    var subproj = bmelmt.closest("tr").find(".subproj").val();

                    //console.log(subprjid);

                    var jobordrid = $("#jobordr").val();

                    var jon = $("#jobordr").find('option:selected').text();

                    $.ajax({

                        url: "util3.php",

                        type: "POST",

                        data: {
                            action: "getaliasnqnty",
                            bm: bm,
                            jobordrid: jobordrid,
                            jon: jon,
                            subproj: subproj
                        },

                        success: function(res) {

                            var jsonarray = JSON.parse(res);

                            var joborder_type = jsonarray["joborder_type"];

                            var alias_name = jsonarray["alias_name"];

                            var totqty = jsonarray["totqty"];

                            var avwrkval = jsonarray["avwrkval"];

                            var totwrkval = jsonarray["totwrkval"];

                            var totvouchval = jsonarray["totvouchval"];

                            $("#joborder_type").val(joborder_type);

                            bmelmt.closest("tr").find(".wnm").val(alias_name);
                            // console.log("bm="+bm);

                            // console.log("jon="+jon);

                            // console.log("subproj="+subproj);

                            // console.log("avwrkval="+avwrkval);
                            //=========Fixed Rate=======

                            var unit_price = jsonarray["unit_price"];

                            bmelmt.closest("tr").find('.rt').val(unit_price);

                            bmelmt.closest("tr").find('.bmrate').val(unit_price);

                            //bmelmt.closest("tr").find('.rt').attr('readonly', true);

                            //=========Fixed Rate=======
                            if (joborder_type != 2) {

                                bmelmt.closest("tr").find('.avlblqnty').html("<strong>/ </strong><strong style='color:brown;' class='totqnty'>" + totqty + "</strong>");

                                bmelmt.closest("tr").find('.avlblwrkval').html("<strong>/ </strong><strong style='color:brown;' class='totavwkval'>" + avwrkval + "</strong> (" + totwrkval + "-" + totvouchval + ")");

                                //bmelmt.closest("tr").find('.rt').val("");

                                bmelmt.closest("tr").find('.igst').val("");

                                bmelmt.closest("tr").find('.igstamnt').val(0);

                                bmelmt.closest("tr").find('.cgst').val("");

                                bmelmt.closest("tr").find('.cgstamnt').val(0);

                                bmelmt.closest("tr").find('.sgst').val("");

                                bmelmt.closest("tr").find('.sgstamnt').val(0);

                            } else {

                                bmelmt.closest("tr").find('.avlblqnty').html("");

                                bmelmt.closest("tr").find('.avlblwrkval').html("<strong>/ </strong><strong style='color:brown;' class='totavwkval'>" + avwrkval + "</strong> (" + totwrkval + "-" + totvouchval + ")");

                                var gst_percent = jsonarray["gst_percent"];

                                if (gsttype == 1) {

                                    bmelmt.closest("tr").find('.igst').val(gst_percent);

                                    bmelmt.closest("tr").find('.igst').attr('readonly', true);

                                    bmelmt.closest("tr").find('.igst').css('pointer-events', 'none');

                                    bmelmt.closest("tr").find('.cgst').val("");

                                    bmelmt.closest("tr").find('.cgstamnt').val(0);

                                    bmelmt.closest("tr").find('.sgst').val("");

                                    bmelmt.closest("tr").find('.sgstamnt').val(0);

                                } else if (gsttype == 2) {

                                    gst_percent = (parseFloat(gst_percent) / 2).toFixed(2);

                                    //alert(gst_percent);

                                    bmelmt.closest("tr").find('.cgst').val(gst_percent);

                                    bmelmt.closest("tr").find('.cgst').attr('readonly', true);

                                    bmelmt.closest("tr").find('.cgst').css('pointer-events', 'none');

                                    bmelmt.closest("tr").find('.sgst').val(gst_percent);

                                    bmelmt.closest("tr").find('.sgst').attr('readonly', true);

                                    bmelmt.closest("tr").find('.sgst').css('pointer-events', 'none');

                                    bmelmt.closest("tr").find('.igst').val("");

                                    bmelmt.closest("tr").find('.igstamnt').val(0);

                                }

                            }

                            bmelmt.closest("tr").find('.qty').val("");

                            //bmelmt.closest("tr").find('.rt').val("");

                            bmelmt.closest("tr").find('.amnt').val("");

                            // bmelmt.closest("tr").find('.igst').val("");

                            // bmelmt.closest("tr").find('.igstamnt').val(0);

                            // bmelmt.closest("tr").find('.cgst').val("");

                            // bmelmt.closest("tr").find('.cgstamnt').val(0);

                            // bmelmt.closest("tr").find('.sgst').val("");

                            // bmelmt.closest("tr").find('.sgstamnt').val(0);

                            bmelmt.closest("tr").find('.gstamnt').val("");

                            bmelmt.closest("tr").find('.totalamnt').val("");

                            //calculation(gsttype);

                        }

                    });

                } else {

                    resetmat(bmelmt);

                }
                calculation(gsttype);
            });
            $("#jobordr").change(function() {

                var jobordrid = $(this).val();

                if (jobordrid != '') {

                    $.ajax({

                        url: "util3.php",

                        type: "POST",

                        data: {
                            action: "getSubPrjfromJobordr",
                            jobordrid: jobordrid
                        },

                        success: function(res) {

                            $(".subproj").html(res);

                        }

                    });

                    $("#mat_dtl_div").show();

                } else {

                    $("#mat_dtl_div").hide();

                }

            });
            $(document).on('keyup', '.qty', function() { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                calculation(gsttype);

            });

            $(document).on('keyup', '.rt', function(evt) { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                calculation(gsttype);

            });

            $(document).on('change', '.igst', function() { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                calculation(gsttype);

            });

            $(document).on('change', '.cgst', function() { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                calculation(gsttype);

            });

            $(document).on('change', '.sgst', function() { //for dynamic

                var gsttype = '<?= $gsttype ?>';

                calculation(gsttype);

            });

        });

        function calculation(gsttype) {

            var totamnt = 0;

            var totamntincldgst = 0;

            $('.qty').each(function() {

                var qty = parseFloat($(this).val());

                var rt = parseFloat($(this).closest("tr").find(".rt").val());

                if (isNaN(qty)) qty = 0;

                if (isNaN(rt)) rt = 0;

                var amnt = parseFloat(qty * rt);

                $(this).closest("tr").find(".amnt").val(amnt.toFixed(2));

                totamnt += parseFloat(amnt);
                if (gsttype == 1) {

                    var igst = parseFloat($(this).closest("tr").find(".igst").val());

                    if (isNaN(igst)) igst = 0;

                    var gstamnt = parseFloat(igst * amnt / 100);

                    $(this).closest("tr").find(".igstamnt").val(gstamnt);

                } else {

                    var cgst = parseFloat($(this).closest("tr").find(".cgst").val());

                    if (isNaN(cgst)) cgst = 0;

                    var sgst = parseFloat($(this).closest("tr").find(".sgst").val());

                    if (isNaN(sgst)) sgst = 0;

                    var cgstamnt = parseFloat(cgst * amnt / 100);

                    var sgstamnt = parseFloat(sgst * amnt / 100);

                    var gstamnt = parseFloat(cgstamnt) + parseFloat(sgstamnt);

                    $(this).closest("tr").find(".cgstamnt").val(cgstamnt);

                    $(this).closest("tr").find(".sgstamnt").val(sgstamnt);

                }

                $(this).closest("tr").find(".gstamnt").val(gstamnt.toFixed(2));

                var amntincldgst = parseFloat(amnt) + parseFloat(gstamnt);

                $(this).closest("tr").find(".totalamnt").val(amntincldgst.toFixed(2));

                totamntincldgst += parseFloat(amntincldgst);

                //sum += parseFloat($(this).text());  // Or this.innerHTML, this.innerText

            });
            $("#amt").val(totamnt.toFixed(2));

            $("#tam").val(totamntincldgst.toFixed(2));

            checkper();
        }

        function resetmat(elemnt) {

            //elemnt.closest("tr").find('.wnm').val("");

            elemnt.parent().parent().find('.wnm').val("");

            elemnt.parent().parent().find('.qty').val("");

            elemnt.parent().parent().find('.avlblqnty').html("");

            elemnt.parent().parent().find('.rt').val("");

            elemnt.parent().parent().find('.amnt').val("");

            elemnt.parent().parent().find('.igst').val("");

            elemnt.parent().parent().find('.igstamnt').val(0);

            elemnt.parent().parent().find('.cgst').val("");

            elemnt.parent().parent().find('.cgstamnt').val(0);

            elemnt.parent().parent().find('.sgst').val("");

            elemnt.parent().parent().find('.sgstamnt').val(0);

            elemnt.parent().parent().find('.gstamnt').val("");

            elemnt.parent().parent().find('.totalamnt').val("");

        }

        function resethtml(html) {

            //elemnt.closest("tr").find('.wnm').val("");

            $(html).find('.subproj').val("");

            $(html).find('.wnm').val("");

            $(html).find('.qty').val("");

            $(html).find('.avlblqnty').html("");

            $(html).find('.rt').val("");

            $(html).find('.amnt').val("");

            $(html).find('.igst').val("");

            $(html).find('.igstamnt').val(0);

            $(html).find('.cgst').val("");

            $(html).find('.cgstamnt').val(0);

            $(html).find('.sgst').val("");

            $(html).find('.sgstamnt').val(0);

            $(html).find('.gstamnt').val("");

            $(html).find('.totalamnt').val("");

        }
    </script>

</body>

</html>