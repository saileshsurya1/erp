<?php

require_once('../../auth.php');

require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
include_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";
?>



<?php

$created_by = $_SESSION['ERP_SESS_ID'];

$created_on = date("Y-m-d H:i:s");

$todaydate = date("Y-m-d");

$edt = date('d-m-Y');

$empid = $_SESSION['ERP_SESS_ID'];

$datetime = date('Y-m-d H:i:s');

$sq = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));

while ($rrs = mysqli_fetch_array($sq)) {

    $cnnn = $rrs['fullname'];
}



if (isset($_POST['submit'])) // Add query

{

    $lcnumid = mysqli_real_escape_string($con, $_POST['lcnumid']);              // lc number id

    $orgid = mysqli_real_escape_string($con, $_POST['orgid']);                  // orgid

    $prid = mysqli_real_escape_string($con, $_POST['pr_id']);
    $sprid = mysqli_real_escape_string($con, $_POST['spr_id']);

    $bnkid = mysqli_real_escape_string($con, $_POST['bnkid']);                  // bnkid

    $lcisuedt = mysqli_real_escape_string($con, $_POST['lcisuedt']);          // date

    $splrid = mysqli_real_escape_string($con, $_POST['splrid']);                // suplrid  

    $lcamnt = mysqli_real_escape_string($con, $_POST['lcamnt']); //  sd          // lcamntlimit  

    $totalinvcamnt = mysqli_real_escape_string($con, $_POST['totalinvcamnt']);

    $cday = mysqli_real_escape_string($con, $_POST['cday']);

    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);





    $insertsql = mysqli_query($con, "INSERT INTO `fin_lcasgn` (`lcnumid`, `orgid`,`pr_id`,`spr_id`, `bnkid`, `lcisuedt`, `splrid`, `dt`, `created_by`, `created_on`,`cday`,`current_stage`,`aprv_status`,`purpose`) VALUES ( '$lcnumid', '$orgid','$prid','$sprid', '$bnkid', '$lcisuedt', '$splrid', '$todaydate','$created_by', '$created_on', '$cday','0','0','$purpose')");



    $last_id = mysqli_insert_id($con);



    if ($insertsql) {

        if (isset($_POST['invoice_number'])) {

            foreach ($_POST['invoice_number'] as $key => $value) {

                $arr = explode('|', $value);

                $invc_chkbox = $arr[0]; // prj_dispatch_id
                $inv_no       = $arr[1]; // invoice no

                $invcamnt = $_POST['invcamnt'][$key]; // invc amnt
                $po_no = $_POST['po_no'][$key];
                $po_amnt = $_POST['po_amnt'][$key];
                $invoice_amnt = $_POST['invoice_amnt'][$key];

                if ($purpose == 'Supplier') {

                    // $dispatch_detail = mysqli_query($con, "SELECT id, inv_no, invc_dte, unique_id FROM `prj_dispatch` WHERE id='" . $invc_chkbox . "' AND `status`='1' ");
                    $dispatch_detail = mysqli_query($con, "SELECT DISTINCT Prj_dis.id, invS.challan_no AS inv_no, IPM.unique_id, Prj_dis.invc_dte FROM prj_dispatch_initial_po_material AS IPM INNER JOIN prj_dispatch AS Prj_dis ON IPM.unique_id = Prj_dis.unique_id INNER JOIN prj_mrn mrn ON (mrn.unique_id = IPM.unique_id) LEFT JOIN fin_inv_proc_supplier invS ON (invS.mrnid = mrn.id) LEFT JOIN fin_lcasgn_dtls AS lcasgn ON Prj_dis.inv_no = lcasgn.invcno AND IPM.unique_id = lcasgn.PO_uniq_id WHERE IPM.po_no = '$po_no' AND Prj_dis.id = '$invc_chkbox'");
                } else if ($purpose == 'Vendor') {
                    $dispatch_detail = mysqli_query($con, "SELECT DISTINCT jobO.id,Fin_voucher.invno AS inv_no,jobO.uniqval AS unique_id,jobO.jondt AS invc_dte FROM prj_joborder_req jobO LEFT JOIN fin_voucher Fin_voucher ON Fin_voucher.joborder = jobO.id WHERE jobO.id = '$invc_chkbox'");
                }
                $res_dispatch_detail = mysqli_fetch_object($dispatch_detail);

                $prj_dispatch_id = $res_dispatch_detail->id;
                $PO_unique_id = $res_dispatch_detail->unique_id;
                $inv_no = $res_dispatch_detail->inv_no;
                $inv_dt = $res_dispatch_detail->invc_dte;

                $insrt_dtl = mysqli_query($con, "INSERT INTO `fin_lcasgn_dtls` (`lcasgnid`, `prj_dispatch_id`, `invcno`,`po_no`,`invoice_amnt`,`po_amnt`, `invcdt`, `PO_uniq_id`, `invcamnt`, `entrydt`,`purpose`) VALUES ( '$last_id', '$invc_chkbox', '$inv_no','$po_no','$invoice_amnt','$po_amnt', '$inv_dt', '$PO_unique_id', '$invcamnt', '$todaydate','$purpose')");
            }
            if ($insrt_dtl) {

                $updtdys = mysqli_query($con, "UPDATE `fin_lcasgn` SET totalinvcamnt='$totalinvcamnt' WHERE id='$last_id'");

                $lcsqs = mysqli_query($con, "SELECT * FROM `fin_lce` WHERE id='$lcnumid'");

                $fetchlc = mysqli_fetch_object($lcsqs);

                $msg = "LC Assignment Insert Successfully...";
                $ip_address = $_SERVER['REMOTE_ADDR'];

                $insertsql = mysqli_query($con, "INSERT INTO fin_lcasgn_aprv (fin_lcasgn_id, aprv_status,stage_no,remark, aprver_id, msg,hold_days,hold_end_date,group_id,ip_address) VALUES ('$last_id','0','0','Raised','" . $_SESSION['ERP_SESS_ID'] . "','$msg','$hold_days','0000-00-00','1','$ip_address') ");


                $notmsg = "1st stage approval pending for LC Assignment of " . $_POST['bnknm'] . " " . $fetchlc->lcnum . " issued to " . $_POST['splrnm'];

                ///*******notification add*********///
                $menuurl = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
                $menuid = getMenuById($con, $menuurl);
                $empid = $_SESSION['ERP_SESS_ID'];
                $dept_id = getdeptid($con, $empid);
                $stage_no = '0';
                $status = '0';
                $reqamount = $invoice_amnt;
                $project_id = $prid;
                $subproj_id = $sprid;
                $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                $status_type = "Added";

                saveNotice($con, $last_id, "LC_Assignment", '0', $menuurl, $rate, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);

                $module = "Finance";
                $sub_module = "LC Processing";
                $sub_sub_module = "LC Statement";
                $sub_sub_sub_module = "LC Assignment";
                $sts_dtls = "Raised"; // put action status details 
                $module_dtls = "finance/LC_Processing/lcasgnlist.php";

                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $_SESSION['ERP_SESS_ID'], $sub_sub_module, $sub_sub_sub_module);

                //sendWfnotification($con, $notmsg, $last_id, "LC Assignment", $fetchlc->lcnum, "", "43", "finance/LC_Processing/lcasgnlist.php", $created_by);
                if ($updtdys) {
                    echo "<script>
                                window.location.href = 'lcasgnlist.php';
                        </script>";
                }
            } else {

                $msg = "LC Assignment Failed to Insert  ...";
            }
        }
    }
}


if (isset($_POST['update'])) // Add query

{

    $id = $_GET['id'];

    $lcnumid = mysqli_real_escape_string($con, $_POST['lcnumid']);

    $orgid = mysqli_real_escape_string($con, $_POST['orgid']);

    $prid = mysqli_real_escape_string($con, $_POST['pr_id']);
    $sprid = mysqli_real_escape_string($con, $_POST['spr_id']);

    $bnkid = mysqli_real_escape_string($con, $_POST['bnkid']);



    $lcisuedt = date('Y-m-d', strtotime($_POST['lcisuedt']));



    $splrid = mysqli_real_escape_string($con, $_POST['splrid']);

    $lcamnt = mysqli_real_escape_string($con, $_POST['lcamnt']);

    $totalinvcamnt = mysqli_real_escape_string($con, $_POST['totalinvcamnt']);

    $cday = mysqli_real_escape_string($con, $_POST['cday']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);



    $query = mysqli_query($con, "UPDATE `fin_lcasgn` SET lcnumid='$lcnumid' ,orgid='$orgid',pr_id = '$prid',spr_id = '$sprid' ,bnkid='$bnkid' ,lcisuedt='$lcisuedt', splrid='$splrid', cday='$cday', totalinvcamnt='$totalinvcamnt', aprv_status='0',current_stage = '0',purpose = '$purpose' WHERE id='$id'") or die(mysqli_error($con));



    $deletedata = mysqli_query($con, "DELETE FROM  fin_lcasgn_dtls WHERE `lcasgnid`='" . $_GET['id'] . "' ");

    if (isset($_POST['invoice_number'])) {

        foreach ($_POST['invoice_number'] as $key => $value) {

            $arr = explode('|', $value);

            $invc_chkbox = $arr[0]; // prj_dispatch_id
            $inv_no       = $arr[1]; // invoice no

            $invcamnt = $_POST['invcamnt'][$key];    // invc amnt
            $po_no = $_POST['po_no'][$key];
            $po_amnt = $_POST['po_amnt'][$key];
            $invoice_amnt = $_POST['invoice_amnt'][$key];

            // $dispatch_detail = mysqli_query($con, "SELECT id, inv_no, invc_dte, unique_id FROM `prj_dispatch` WHERE id='" . $invc_chkbox . "' AND `status`='1' ");

            if ($purpose == 'Supplier') {
                $dispatch_detail = mysqli_query($con, "SELECT DISTINCT Prj_dis.id, invS.challan_no AS inv_no, IPM.unique_id, Prj_dis.invc_dte FROM prj_dispatch_initial_po_material AS IPM INNER JOIN prj_dispatch AS Prj_dis ON IPM.unique_id = Prj_dis.unique_id INNER JOIN prj_mrn mrn ON (mrn.unique_id = IPM.unique_id) LEFT JOIN fin_inv_proc_supplier invS ON (invS.mrnid = mrn.id) LEFT JOIN fin_lcasgn_dtls AS lcasgn ON Prj_dis.inv_no = lcasgn.invcno AND IPM.unique_id = lcasgn.PO_uniq_id WHERE IPM.po_no = '$po_no' AND Prj_dis.id = '$invc_chkbox'");
            } else if ($purpose == 'Vendor') {
                $dispatch_detail = mysqli_query($con, "SELECT DISTINCT jobO.id,Fin_voucher.invno AS inv_no,jobO.uniqval AS unique_id,jobO.jondt AS invc_dte FROM prj_joborder_req jobO LEFT JOIN fin_voucher Fin_voucher ON Fin_voucher.joborder = jobO.id WHERE jobO.id = '$invc_chkbox'");
            }
            $res_dispatch_detail = mysqli_fetch_object($dispatch_detail);

            $prj_dispatch_id = $res_dispatch_detail->id;
            $PO_unique_id = $res_dispatch_detail->unique_id;
            $inv_no = $res_dispatch_detail->inv_no;
            $inv_dt = $res_dispatch_detail->invc_dte;

            $insrt_dtl = mysqli_query($con, "INSERT INTO `fin_lcasgn_dtls` (`lcasgnid`, `prj_dispatch_id`, `invcno`,`po_no`,`po_amnt`,`invoice_amnt`, `invcdt`, `PO_uniq_id`, `invcamnt`, `entrydt`) VALUES ( '" . $_GET['id'] . "', '" . $invc_chkbox . "', '" . $inv_no . "', '" . $po_no . "', '" . $invoice_amnt . "', '" . $po_amnt . "', '" . $inv_dt . "','" . $PO_unique_id . "', '" . $invcamnt . "', '" . $todaydate . "')");
        }
    }

    if ($query) {

        $asgn_msg_sql =  "UPDATE fin_lcasgn_aprv SET aprv_status ='94'  WHERE fin_lcasgn_id = '" . $_GET['id'] . "'";
        $sql_query5 = mysqli_query($con, $asgn_msg_sql);

        $lcsqs = mysqli_query($con, "SELECT * FROM `fin_lce` WHERE id='$lcnumid'");

        $fetchlc = mysqli_fetch_object($lcsqs);
        $msg = "LC Assignment Update Successfully...";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $insertsql = mysqli_query($con, "INSERT INTO fin_lcasgn_aprv (fin_lcasgn_id, aprv_status,stage_no,remark, aprver_id, msg,hold_days,hold_end_date,group_id,ip_address) VALUES ('" . $_GET['id'] . "','0','0','Update and Raised','" . $_SESSION['ERP_SESS_ID'] . "','$msg','$hold_days','0000-00-00','1','$ip_address') ");


        ///*******notification add*********///
        $menuurl = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
        $menuid = getMenuById($con, $menuurl);
        $empid = $_SESSION['ERP_SESS_ID'];
        $dept_id = getdeptid($con, $empid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $invoice_amnt;
        $project_id = $prid;
        $subproj_id = $sprid;
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
        $status_type = "Update";


        $notmsg = "1st stage approval pending for assignment of " . $_POST['bnknm'] . " " . $fetchlc->lcnum . " issued to " . $_POST['splrnm'];

        saveNotice($con, $_GET['id'], "LC_Assignment", '0', $menuurl, $rate, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $datetime);

        $module = "Finance";
        $sub_module = "LC Processing";
        $sub_sub_module = "LC Statement";
        $sub_sub_sub_module = "LC Assignment";
        $sts_dtls = "Update"; // put action status details 
        $module_dtls = "finance/LC_Processing/lcasgnlist.php";

        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $_SESSION['ERP_SESS_ID'], $sub_sub_module, $sub_sub_sub_module);
        echo "<script>
                window.location.href = 'lcasgnlist.php';
        </script>";
    } else {

        $msg = "LC Assignment Failed to Update  ...";
    }
}

?>
<title>LC Assignment : Suryam Group</title>



<!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE --------->

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                echo "Update LC Assignment Details ";
                                                            } else {
                                                                echo "LC Assignment Details Entry ";
                                                            } ?>
                    <span class="pull-right list_icon" style="font-size:25px" data-toggle="tooltip" data-placement="top" title="Back">
                        <a href="#" onclick="javascript:location.href ='lcasgnlist.php'"><i class="fa-1x fa-duotone fa-square-left"></i></a>
                    </span>
                    <span class="pull-right list_icon" style="margin-right: 10px; font-size:20px" data-toggle="tooltip" data-placement="top" title="Process Guide">
                        <a href="Lc_asgn_processGuide.php" target="_blank" class="process-btn">
                            <i class="fa-solid fa-circle-info"></i>
                        </a>
                    </span>
                </h4>
                <?php

                if (isset($msg)) {
                    echo "<b style=color:green;>" . $msg . "</b>";
                    echo "<br>";
                }

                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">

                        <br><br>
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <input type="hidden" name="rcrdid" id="rcrdid" value="<?php if (isset($_GET['id'])) {
                                                                                        echo $_GET['id'];
                                                                                    } ?>">

                            <input type="hidden" name="lceditid" id="lceditid" value="<?php if (isset($_GET['lcnumid'])) {
                                                                                            echo $_GET['lcnumid'];
                                                                                        } ?>">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Select LC Number :</label>

                                        <select name="lcnumid" id="lcnumid" class="form-control select2" onchange="clearInvoiceRows(); LCAsgnDetail();Invoice_PO_Detail('0');">
                                            <option value="">---Select LC Number---</option>

                                            <?php
                                            if (isset($_GET['id'])) {
                                                $edit_id = $_GET['id'];
                                                $edit_query = mysqli_query($con, "SELECT f.id,f.lcnum FROM `fin_lce` f INNER JOIN `fin_lcasgn` l ON l.`lcnumid`= f.`id` WHERE l.id = '$edit_id' ");
                                                while ($res_edit = mysqli_fetch_object($edit_query)) { ?>
                                                    <option value="<?php echo $res_edit->id; ?>" selected><?php echo $res_edit->lcnum; ?></option>
                                                <?php } ?>
                                                <?php
                                            } else {
                                                //$sqs = mysqli_query($con, "SELECT f.* FROM `fin_lce` f WHERE f.status = '1' AND f.aprv_status = '2' AND NOT EXISTS ( SELECT * FROM `fin_lcasgn` lcasgn WHERE lcasgn.lcnumid = f.id )") or die(mysqli_error($con));
                                                // $sqs = mysqli_query($con, "SELECT a.id, a.lcnum FROM fin_lce a INNER JOIN fin_lcr b ON a.lcrreqnum = b.id INNER JOIN fin_lcr_po_dtls c ON c.lcr_id = b.id INNER JOIN prj_po_order d ON d.id = c.po_no INNER JOIN fin_inv_proc_supplier e ON e.po_no = d.po_no LEFT JOIN fin_lcasgn f ON f.lcnumid = a.id WHERE a.status = '1' AND a.aprv_status = '2' AND f.lcnumid IS NULL GROUP BY a.lcnum") or die(mysqli_error($con));
                                                $sqs = mysqli_query($con, "SELECT a.id, a.lcnum FROM fin_lce a INNER JOIN fin_lcr b ON a.lcrreqnum = b.id INNER JOIN fin_lcr_po_dtls c ON c.lcr_id = b.id /* Supplier PO Join */ LEFT JOIN prj_po_order d1 ON d1.id = c.po_no AND b.purpose = 'Supplier' /* Vendor JO Join */ LEFT JOIN prj_joborder_req d2 ON d2.id = c.po_no AND b.purpose = 'Vendor' /* Supplier Invoice Check */ LEFT JOIN fin_inv_proc_supplier e ON e.po_no = d1.po_no AND b.purpose = 'Supplier' LEFT JOIN fin_lcasgn f ON f.lcnumid = a.id WHERE a.status = '1' AND a.aprv_status = '2' AND ( f.aprv_status != '6' OR f.lcnumid IS NULL ) GROUP BY a.lcnum") or die(mysqli_error($con));
                                                while ($rsm = mysqli_fetch_array($sqs)) {
                                                    $idds = $rsm['id'];
                                                    $lcnum = $rsm['lcnum'];
                                                    $selected = (isset($_GET['lcnumid']) && $idds == $_GET['lcnumid']) ? 'selected' : '';

                                                ?>
                                                    <option value="<?php echo htmlspecialchars($idds); ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($lcnum); ?></option>
                                            <?php }
                                            }
                                            ?>
                                        </select>
                                    </div>

                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Organisation</label>
                                        <div class="form-group">
                                            <input type="text" name="orgnm" id="orgnm" placeholder="Organisation Name Here" value="" class="form-control" readonly>

                                            <input type="hidden" name="orgid" id="orgid" placeholder="Organisation ID Here" value="" class="form-control" readonly>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Project</label>
                                        <div class="form-group">
                                            <input type="text" name="pname" id="pname" placeholder="pname Name Here" value="" class="form-control" readonly>

                                            <input type="hidden" name="pr_id" id="pr_id" placeholder="pr_id ID Here" value="" class="form-control" readonly>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Sub project</label>
                                        <div class="form-group">
                                            <input type="text" name="spname" id="spname" placeholder="spname Name Here" value="" class="form-control" readonly>

                                            <input type="hidden" name="spr_id" id="spr_id" placeholder="spr_id ID Here" value="" class="form-control" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="org">Bank :</label>

                                        <input type="text" name="bnknm" id="bnknm" placeholder="Bank Name Here" value="" class="form-control" readonly>

                                        <input type="hidden" name="bnkid" id="bnkid" placeholder="Bank ID Here" value="" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="org">Account Number</label>

                                        <input type="text" name="accnm" id="accnm" placeholder="Account Number Here" value="" class="form-control" readonly>

                                        <input type="hidden" name="accid" id="accid" placeholder="Account ID Here" value="" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="org">Credit Days</label>

                                        <input type="text" name="cday" id="cday" placeholder="Credit days Here" value="" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="org">LC Date (Issue Date):</label>

                                        <input type="text" name="lcisuedt" id="lcisuedt" placeholder="LC Date Here" value="" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="purpose">LC Party Purpose :</label>

                                        <input type="text" name="purpose" id="purpose" placeholder="LC Purpose" value="" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="ltr_ctg_nm">LC Party Name :</label>

                                        <input type="text" name="splrnm" id="splrnm" placeholder="LC Supplier Name" value="" class="form-control" readonly>

                                        <input type="hidden" name="splrid" id="splrid" placeholder="LC Supplier ID" value="" class="form-control">

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="ltr_ctg_nm">LC Amount :</label>

                                        <input type="text" name="lcamnt" id="lcamnt" placeholder="LC Amount Here" value="" class="form-control" readonly>

                                    </div>

                                </div>


                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="ltr_ctg_nm">LC Amount Before Used :</label>

                                        <input type="text" name="invcamntbfr" id="invcamntbfr" placeholder="LC Amount Already Used Here" value="<?php //if(isset($_GET['id'])){ echo $prvslcamnt; } 
                                                                                                                                                ?>" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="ltr_ctg_nm">LC Amount Balance After Used :</label>

                                        <input type="text" name="invcamntaftr" id="invcamntaftr" placeholder="Balance" value="<?php //if(isset($_GET['id'])){ echo $prvslcamnt; } 
                                                                                                                                ?>" class="form-control" readonly>

                                    </div>

                                </div>

                                <div class="col-lg-3">

                                    <div class="form-group">

                                        <label for="ltr_ctg_nm">LC Request Name :</label>

                                        <input type="text" name="lcr_no" id="lcr_no" placeholder="LC Request Name" value="" class="form-control" readonly>

                                        <input type="hidden" name="lcr_id" id="lcr_id" placeholder="LC Request ID" value="" class="form-control" readonly>

                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <table class="table table-bordered">

                                    <!--  -->

                                    <thead class="thead-dark">

                                        <tr>

                                            <th style="text-align: center;">Invoice Number</th>
                                            <th style="text-align: center;">Po No / Job Order No</th>
                                            <th style="text-align: center;">Po / Jo Amount</th>
                                            <th style="text-align: center;">Invoice Amount</th>
                                            <th style="text-align: center;">Date</th>
                                            <th style="text-align: center;">Request Amount</th>

                                        </tr>

                                    </thead>

                                    <tbody class="input_fields_wrap invoice_detail">

                                        <?php

                                        if (isset($_GET['id'])) {

                                            $t = 0;

                                            $sqlquery = mysqli_query($con, "SELECT lcasgn_dtls.lcasgnid, lcasgn_dtls.prj_dispatch_id, lcasgn_dtls.PO_uniq_id, lcasgn_dtls.invcamnt,lcasgn_dtls.po_no,lcasgn_dtls.po_amnt,lcasgn_dtls.invoice_amnt, lcasgn_dtls.invcno as inv_no, Prj_dis.invc_dte 

                                                FROM fin_lcasgn_dtls AS lcasgn_dtls

                                                LEFT JOIN `prj_dispatch` AS Prj_dis ON lcasgn_dtls.`prj_dispatch_id`=Prj_dis.`id`

                                                WHERE lcasgn_dtls.lcasgnid='" . $_GET['id'] . "' ");

                                            while ($data = mysqli_fetch_object($sqlquery)) {

                                        ?>

                                                <tr class="append" data-id="<?= $t ?>">

                                                    <td style="color: blue;" align="center">

                                                        <select class="form-control invoice_number select2" id="invoice_number_$t" name="invoice_number[]" onchange="inv_date(this.value,<?= $t; ?>);">

                                                            <option value="<?= $data->prj_dispatch_id; ?>"><?= $data->inv_no; ?></option>

                                                        </select>

                                                    </td>
                                                    <td style="color: blue;" align="center">

                                                        <input type="text" class="form-control" name="po_no[]" id='po_no<?= $t; ?>' value="<?= $data->po_no; ?>" placeholder="Enter po_no Here" readonly>

                                                    </td>
                                                    <td style="color: blue;" align="center">

                                                        <input type="text" class="form-control" name="po_amnt[]" id='po_amnt<?= $t; ?>' value="<?= $data->po_amnt; ?>" placeholder="Enter po_amnt Here" readonly>

                                                    </td>
                                                    <td style="color: blue;" align="center">

                                                        <input type="text" class="form-control" name="invoice_amnt[]" id='invoice_amnt<?= $t; ?>' value="<?= $data->invoice_amnt; ?>" placeholder="Enter invoice_amnt Here" readonly>

                                                    </td>

                                                    <td style="color: blue;" align="center">

                                                        <input type="text" class="form-control" name="invcdt[]" id='invcdt_<?= $t; ?>' value="<?= $data->invc_dte; ?>" placeholder="Enter Name Here" readonly>

                                                    </td>

                                                    <td style="color: blue;" align="center">

                                                        <input type="text" class="form-control persum" name="invcamnt[]" id='invcamnt_<?= $t; ?>' data-id='<?php echo $t; ?>' value="<?= $data->invcamnt; ?>" placeholder="Enter Name Here" onkeypress="return ssd(this, event);" readonly required>

                                                    </td>

                                                    <script type="text/javascript">
                                                        $("#invcamnt_<?php echo $t; ?>").change(function() {

                                                            ttlamnt();

                                                        });
                                                    </script>

                                                    <td style="color: blue;" align="center">

                                                        <?php

                                                        if ($t == 0) {

                                                        ?>

                                                            <a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button" onclick="return more_invoice_field();">+</a>

                                                        <?php

                                                        } else {

                                                        ?>

                                                            <a href="javascript:void(0);" class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</a>

                                                        <?php

                                                        }

                                                        ?>

                                                    </td>

                                                </tr>

                                            <?php

                                                $t++;
                                            }
                                        } else {

                                            ?>

                                            <tr class="append" data-id="0">

                                                <td style="color: blue;" align="center">

                                                    <select class="form-control invoice_number select2" id="invoice_number_0" name="invoice_number[]" onchange="inv_date(this.value,'0');">

                                                    </select>

                                                </td>

                                                <td style="color: blue;" align="center">

                                                    <input type="text" class="form-control" name="po_no[]" id="po_no_0" value="" placeholder="Enter Po No Here" readonly>

                                                </td>
                                                <td style="color: blue;" align="center">

                                                    <input type="text" class="form-control" name="po_amnt[]" id="po_amnt_0" value="" placeholder="Enter Po Amount Here" readonly>

                                                </td>
                                                <td style="color: blue;" align="center">

                                                    <input type="text" class="form-control" name="invoice_amnt[]" id="invoice_amnt_0" value="" placeholder="Enter Invoice Amount Here" readonly>

                                                </td>

                                                <td style="color: blue;" align="center">

                                                    <input type="text" class="form-control" name="invcdt[]" id="invcdt_0" value="" placeholder="Enter Date Here" readonly>

                                                </td>

                                                <td style="color: blue;" align="center">

                                                    <input type="text" class="form-control persum" name="invcamnt[]" id="invcamnt_0" placeholder="Enter Amount Here" onkeypress="return ssd(this, event);" readonly required>

                                                </td>


                                                <td style="color: blue;" align="center">

                                                    <a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button" onclick="return more_invoice_field();">+</a>

                                                </td>

                                            </tr>

                                        <?php

                                        }

                                        ?>

                                    </tbody>

                                    <tfoot>

                                        <td style="color:blue;" align="center" colspan="5">

                                            <label for="ltr_ctg_nm">Total :</label>

                                        </td>

                                        <td style="color:blue;" align="center">

                                            <input type="text" class="form-control" name="totalinvcamnt" id="totalinvcamnt" value="<?php //if(isset($_GET['id'])){ echo $fetcheddata->totalinvcamnt; } 
                                                                                                                                    ?>" placeholder="Total Amount Here" readonly>

                                        </td>

                                    </tfoot>

                                </table>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                echo "update";
                                                            } else {
                                                                echo "submit";
                                                            } ?>" id="<?php if (isset($_GET['id'])) {
                                                                            echo "update";
                                                                        } else {
                                                                            echo "submit";
                                                                        } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                            echo "UPDATE";
                                                                                        } else {
                                                                                            echo "SUBMIT";
                                                                                        } ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {

        $("#submit").click(function() {

            var lcnumid = $("#lcnumid").val();

            var orgnm = $("#orgnm").val();

            var orgid = $("#orgid").val();

            var bnknm = $("#bnknm").val();

            var bnkid = $("#bnkid").val();

            var accnm = $("#accnm").val();

            var accid = $("#accid").val();

            var lcisuedt = $("#lcisuedt").val();

            var splrnm = $("#splrnm").val();

            var lcamnt = parseFloat($("#lcamnt").val()) || 0;
            var totalinvcamnt = parseFloat($("#totalinvcamnt").val()) || 0;
            var invcamntbfr = parseFloat($("#invcamntbfr").val()) || 0;

            var sumttl = totalinvcamnt + invcamntbfr;
            var rqdta = lcamnt - invcamntbfr;




            if (lcnumid == '') {

                alert("Choose LC Number");

                $("#lcnumid").focus();

                return false;

            }

            if (orgnm == '') {

                alert("Organisation can not be empty ");

                $("#orgnm").focus();

                return false;

            }

            if (bnknm == '') {

                alert("Bank Name can not be empty.....");

                $("#bnknm").focus();

                return false;

            }

            if (accnm == '') {

                alert("Account Name can not be empty.......");

                $("#accnm").focus();

                return false;

            }

            if (lcisuedt == '') {

                alert("Date cannot be empty .......");

                $("#lcisuedt").focus();

                return false;

            }

            if (splrnm == '') {

                alert("Supplier Name can not be empty.......");

                $("#splrnm").focus();

                return false;

            }

            if (lcamnt == '') {

                alert("Amount can not be empty .......");

                $("#lcamnt").focus();

                return false;

            }

            if ((totalinvcamnt == '') || (totalinvcamnt == 0))

            {

                alert("Total Amount can not be empty.......");

                $("#totalinvcamnt").focus();

                return false;

            }

            // if (totalinvcamnt >= rqdta + 0.01) {

            //     alert("Total Amount should be less than " + rqdta);

            //     $("#totalinvcamnt").focus();

            //     return false;

            // }

            //ADDED DUE TO VALIDATION AS DISCUSSED WITH SUSHANT SIR
            // Validate all invoice_number[] selects 
            var invalidInvoice = false;
            $("select[name='invoice_number[]']").each(function() {
                if (!$(this).val()) {
                    alert("Please select Invoice!");
                    $(this).focus();
                    invalidInvoice = true;
                    return false; // Break loop
                }
            });
            if (invalidInvoice) return false;

            var invalidreqAmnt = false;

            $("input[name='invoice_amnt[]']").each(function(i) {
                var invoice = parseFloat($(this).val()) || 0;

                var reqAmnt = parseFloat($("input[name='invcamnt[]']").eq(i).val()) || 0;

                if (reqAmnt > invoice) {
                    $("input[name='invcamnt[]']").eq(i).focus();
                    alert("Request Amount Must be Less Than Invoice Amount!");
                    invalidreqAmnt = true;
                    return false; // break loop
                }
            });

            if (invalidreqAmnt) return false;

            return true;

        });



        $("#update").click(function() {





            var lcnumid = $("#lcnumid").val();

            var orgnm = $("#orgnm").val();

            var orgid = $("#orgid").val();

            var bnknm = $("#bnknm").val();

            var bnkid = $("#bnkid").val();

            var accnm = $("#accnm").val();

            var accid = $("#accid").val();

            var lcisuedt = $("#lcisuedt").val();

            var splrnm = $("#splrnm").val();

            var lcamnt = parseFloat($("#lcamnt").val()) || 0;
            var totalinvcamnt = parseFloat($("#totalinvcamnt").val()) || 0;
            var invcamntbfr = parseFloat($("#invcamntbfr").val()) || 0;

            var sumttl = totalinvcamnt + invcamntbfr;
            var rqdta = lcamnt - invcamntbfr;



            if (lcnumid == '') {

                alert("Choose LC Number");

                $("#lcnumid").focus();

                return false;

            }



            if (orgnm == '') {

                alert("Organisation can not be empty ");

                $("#orgnm").focus();

                return false;

            }



            if (bnknm == '') {

                alert("Bank Name can not be empty.....");

                $("#bnknm").focus();

                return false;

            }



            if (accnm == '') {

                alert("Account Name can not be empty.......");

                $("#accnm").focus();

                return false;

            }



            if (lcisuedt == '') {

                alert("Date cannot be empty .......");

                $("#lcisuedt").focus();

                return false;

            }

            if (splrnm == '') {

                alert("Supplier Name can not be empty.......");

                $("#splrnm").focus();

                return false;

            }

            if (lcamnt == '') {

                alert("Amount can not be empty .......");

                $("#lcamnt").focus();

                return false;

            }

            if ((totalinvcamnt == '') || (totalinvcamnt == 0)) {

                alert("Total Amount can not be empty.......");

                $("#totalinvcamnt").focus();

                return false;

            }

            // if (totalinvcamnt >= rqdta + 0.01) {

            //     alert("Total Amount should be less than " + rqdta);

            //     $("#totalinvcamnt").focus();

            //     return false;

            // }

            //ADDED DUE TO VALIDATION AS DISCUSSED WITH SUSHANT SIR
            // Validate all invoice_number[] selects 
            var invalidInvoice = false;
            $("select[name='invoice_number[]']").each(function() {
                if (!$(this).val()) {
                    alert("Please select Invoice!");
                    $(this).focus();
                    invalidInvoice = true;
                    return false; // Break loop
                }
            });
            if (invalidInvoice) return false;

            var invalidreqAmnt = false;

            $("input[name='invoice_amnt[]']").each(function(i) {
                var invoice = parseFloat($(this).val()) || 0;

                var reqAmnt = parseFloat($("input[name='invcamnt[]']").eq(i).val()) || 0;

                if (reqAmnt > invoice) {
                    $("input[name='invcamnt[]']").eq(i).focus();
                    alert("Request Amount Must be Less Than Invoice Amount!");
                    invalidreqAmnt = true;
                    return false; // break loop
                }
            });

            if (invalidreqAmnt) return false;

            return true;

        });



        LCAsgnDetail();

        Invoice_PO_Detail();

        ttlamnt();



    });



    function LCAsgnDetail()

    {

        var lcnumid = $("#lcnumid").val();

        var lceditid = $("#lceditid").val();

        var rcrdid = $("#rcrdid").val();

        if (lcnumid != '')

        {



            $.ajax(

                {

                    url: "ajax_LC_Processing/get_lcasgn_dtls.php",

                    data: {
                        lcnumid: lcnumid,
                        rcrdid: rcrdid,
                        lceditid: lceditid
                    },

                    dataType: "json",

                    type: 'POST',

                    beforeSend: function() {

                        // alert(this.data);return false;

                    },

                    success: function(data)

                    {

                        $.each(data.arr_lcasgn_dtls, function()

                            {

                                $('#orgnm').val(this.orgnm);

                                $('#orgid').val(this.orgid);

                                $('#pname').val(this.pname);

                                $('#pr_id').val(this.pid);


                                $('#spname').val(this.spname);

                                $('#spr_id').val(this.spid);



                                $('#bnknm').val(this.bnknm);

                                $('#bnkid').val(this.bnkid);



                                $('#accnm').val(this.accnm);

                                $('#accid').val(this.accid);



                                $('#cday').val(this.cday);

                                $('#lcisuedt').val(this.dte);



                                $('#splrnm').val(this.lcsplrnm);

                                $('#splrid').val(this.lcsplrid);



                                $('#lcamnt').val(this.amnt);

                                $('#invcamntbfr').val(this.amnt_before);



                                $('#lcr_no').val(this.lcreqName);

                                $('#lcr_id').val(this.lcreqID);
                                $('#purpose').val(this.party_purpose);


                            });

                        var lcamnt = parseFloat($("#lcamnt").val()) || 0;
                        var totalinvcamnt = parseFloat($("#totalinvcamnt").val()) || 0;
                        var invcamntbfr = parseFloat($("#invcamntbfr").val()) || 0;

                        var sumttl = totalinvcamnt + invcamntbfr;
                        var rqdta = lcamnt - invcamntbfr;
                        $("#invcamntaftr").val(rqdta);

                    }


                });



        } else

        {

            $('input[type="text"], input[type="hidden"]').val('');

        }



    }



    let i = $('.append:last').attr('data-id');

    function more_invoice_field()

    {

        i++;

        let more_invoice_html = '<tr class="append" data-id="' + i + '"> <td><select class="form-control invoice_number" id="invoice_number_' + i + '" name="invoice_number[]" onchange="inv_date(this.value,' + i + ');"></select></td> <td><input type="text" class="form-control" name="po_no[]" id="po_no_' + i + '" value="" placeholder="Enter PO No Here" readonly=""></td><td><input type="text" class="form-control" name="po_amnt[]" id="po_amnt_' + i + '" value="" placeholder="Enter PO Amount Here" readonly=""></td><td><input type="text" class="form-control" name="invoice_amnt[]" id="invoice_amnt_' + i + '" value="" placeholder="Enter Invoice Amount Here" readonly=""></td><td><input type="text" class="form-control" name="invcdt[]" id="invcdt_' + i + '" value="" placeholder="Enter Date Here" readonly=""></td> <td><input required="" type="text" class="form-control persum" name="invcamnt[]" id="invcamnt_' + i + '" placeholder="Enter Amount Here" onkeypress="return ssd(this, event);" readonly ></td> <td><a href="javascript:void(0);" class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;" >X</a></td> </tr>';



        $('.invoice_detail tr:last').after(more_invoice_html);


        $('#invoice_number_' + i).select2({
            placeholder: "Select Invoice",
            width: '100%'
        });



        $("#invcamnt_" + i).change(function() {

            ttlamnt();

        });



        Invoice_PO_Detail(i);

    }



    $(document).on("click", "#remove_field", function(e) { //user click on remove text 

        $(this).closest('tr').remove();

        ttlamnt();

    });



    function Invoice_PO_Detail(i)

    {
        var val_option = [];

        $('select[name="invoice_number[]"] option:selected').each(function() {

            val_option.push($(this).val());

        });



        let rcrdid = $('#rcrdid').val(); //for edit part



        let lcnumid = $('#lcnumid').val();



        if (lcnumid == undefined)

        {

            lcnumid = $('#lceditid').val(); //for edit part

        }



        if (i == undefined)

        {

            i = 0;

        }



        let invoice_option_html = '';



        $.ajax(

            {

                url: "ajax_LC_Processing/PO_invoice_dtls.php",

                data: {
                    lcnumid: lcnumid,
                    rcrdid: rcrdid
                },

                dataType: "json",

                type: 'POST',

                beforeSend: function() {

                    // alert(this.data);return false

                },

                success: function(qq)

                {

                    invoice_option_html += '<option value="">--SELECT INVOICE--</option>';

                    $.each(qq.invoice_option_arr, function(e, v)

                        {

                            if (this.nody == "1")

                            {



                                if ($.inArray(this.prj_dispatch_id, val_option) === -1)

                                {

                                    invoice_option_html += '<option value="' + this.prj_dispatch_id + '|' + this.inv_no + '">' + this.inv_no + '</option>';

                                } else

                                {

                                    $(this.prj_dispatch_id).remove();

                                }



                            }



                            if (this.nody == "0")

                            {

                                invoice_option_html += '<option value="">No Invoice Generated</option>';

                            }



                        });



                    if (qq.invoice_option_arr.length === 0)

                    {

                        invoice_option_html += '<option value="">NO INVOICE FOUND</option>';

                    }



                    $('.invoice_detail #invoice_number_' + i).html(invoice_option_html);



                }



            });

    }



    function inv_date(prj_disp_id, i)

    {

        // alert(inv_val);

        var purpose = $('#purpose').val();
        var arr = prj_disp_id.split('|');

        var prj_dispatch_id = arr[0];
        var inv_no = arr[1];

        $.ajax(

            {

                url: "ajax_LC_Processing/PO_invoice_date.php",

                data: {
                    prj_disp_id: prj_dispatch_id,
                    inv_no: inv_no,
                    purpose: purpose
                },

                dataType: "json",

                type: 'POST',

                beforeSend: function() {

                    // alert(this.data);return false;

                },

                success: function(qq)

                {

                    $.each(qq.invoice_date_arr, function()

                        {

                            if (this.nody == "1")

                            {

                                $('#invcdt_' + i).val(this.invc_dte);
                                $('#po_no_' + i).val(this.po_no);
                                $('#po_amnt_' + i).val(this.po_amnt);
                                $('#invoice_amnt_' + i).val(this.invoice_amnt);
                                $('#invcamnt_' + i).val(this.invoice_amnt);
                                ttlamnt();

                            }

                        });

                }



            });

    }
</script>



<script type="text/javascript">
    $(document).ready(function() {
        ttlamnt();
    });



    $(document).on('change', '.persum', function() {
        ttlamnt();
    });



    function ttlamnt()

    {

        var totalsum = 0;

        $(".persum").each(function()

            {

                totalsum += +$(this).val();
                //alert(totalsum);
            });

        var totalsum = totalsum.toFixed(2);

        $("#totalinvcamnt").val(totalsum);

    }
</script>



<script type="text/javascript">
    $(function() {

        $("#lcnumid").chosen();

    });



    function ssd(txt, evt) {

        var charCode = (evt.which) ? evt.which : evt.keyCode;

        if (charCode == 46) {

            //Check if the text already contains the . character

            if (txt.value.indexOf('.') === -1) {

                return true;

            } else {

                return false;

            }

        } else {

            if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;

        }

        return true;

    }


    function clearInvoiceRows() {
        // Remove all invoice rows except the first one (if you want to keep one empty row)
        $('.invoice_detail').empty();
        // Optionally, add a single empty row for user to start with
        let emptyRow = '<tr class="append" data-id="0">' +
            '<td style="color: blue;" align="center">' +
            '<select class="form-control invoice_number select2" id="invoice_number_0" name="invoice_number[]" onchange="inv_date(this.value,0);"></select>' +
            '</td>' +
            '<td style="color: blue;" align="center"><input type="text" class="form-control" name="po_no[]" id="po_no_0" value="" placeholder="Enter Po No Here" readonly></td>' +
            '<td style="color: blue;" align="center"><input type="text" class="form-control" name="po_amnt[]" id="po_amnt_0" value="" placeholder="Enter Po Amount Here" readonly></td>' +
            '<td style="color: blue;" align="center"><input type="text" class="form-control" name="invoice_amnt[]" id="invoice_amnt_0" value="" placeholder="Enter Invoice Amount Here" readonly></td>' +
            '<td style="color: blue;" align="center"><input type="text" class="form-control" name="invcdt[]" id="invcdt_0" value="" placeholder="Enter Date Here" readonly></td>' +
            '<td style="color: blue;" align="center"><input type="text" class="form-control persum" name="invcamnt[]" id="invcamnt_0" placeholder="Enter Amount Here" onkeypress="return ssd(this, event);" required readonly></td>' +
            '<td style="color: blue;" align="center"><a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button" onclick="return more_invoice_field();">+</a></td>' +
            '</tr>';
        $('.invoice_detail').append(emptyRow);
        $('#invoice_number_0').select2({
            placeholder: "Select Invoice",
            width: '100%'
        });
        ttlamnt();
    }
</script>