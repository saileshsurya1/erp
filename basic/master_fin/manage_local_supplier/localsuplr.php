<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php include_once('../../workflownotif.php'); ?>
<?php include_once('../../new_header.php'); ?>
<!-- Rashmi's Activity start -->
<?php include_once("../../erp_reports/all_activity/function.php"); ?>
<!-- Rashmi's Activity end -->
<?php
if (isset($_POST['cstmrsbmt'])) {

    $suplrtyp = mysqli_real_escape_string($con, $_POST['suplrtyp']);
    $salutation = mysqli_real_escape_string($con, $_POST['salutation']);
    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
    $prmcontnm = $salutation . " " . $prmcontact;
    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    if ($supplyplace == '') {
        $supplyplace = 0;
    } else {
        $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    }
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);
    if ($taxprefer == "Taxable") {
        $exmrsn = '';
    } else {
        $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    }

    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);

    $gstin_attach = $_FILES['gstin_attach']['name'];
    if ($gstin_attach != '') {
        $gstin_attach = date('dmYHis') . $gstin_attach;
    }

    $pan_attach = $_FILES['pan_attach']['name'];
    if ($gstin_attach != '') {
        $pan_attach = date('dmYHis') . $pan_attach;
    }

    $other_name = $_POST['other_name'];
    $empid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $isapprove = 0;
    $stage_no = 0;
    $query = "INSERT INTO `fin_local_supplier` (`suplrtyp`, `prmcontnm`, `companynm`, `cusmail`, `workph`, `mobileno`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `pan`, `gstin_attach`,`pan_attach`,`supplyplace`, `taxprefer`, `exmrsn`,`bilattn`, `bilcntry`, `biladd`, `bilcity`, `bilstate`, `bilzip`, `bilphone`, `bilfax`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`,  `created_by`, `created_on`,`isapprove`,`status`,`stage_no`) VALUES ('$suplrtyp', '$prmcontnm', '$companynm', '$cusmail', '$workph', '$mobileno', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$pan','$gstin_attach','$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilzip', '$bilphone', '$bilfax', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$empid', '$created_on','$isapprove' ,'1','$stage_no')";

    $sql = mysqli_query($con, $query);
    $suplr_id = mysqli_insert_id($con);
    if ($sql) {
        move_uploaded_file($_FILES['gstin_attach']['tmp_name'], 'customer_attach/' . $gstin_attach);
        move_uploaded_file($_FILES['pan_attach']['tmp_name'], 'customer_attach/' . $pan_attach);
        foreach ($other_name as $key => $other) {
            if ($other != '') {
                $document_name = $other;
                $doc_attach = $_FILES['other_attach']['name'][$key];
                $doc_attach_date = date('dmYHis') . $doc_attach;
                $sql_docs = "INSERT INTO `fin_local_supplier_otherdocs` (`suplr_id`,`document_name`,`doc_attach`,`status`) VALUES ('$suplr_id','$document_name','$doc_attach_date','1')";
                mysqli_query($con, $sql_docs);
                move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], 'customer_attach/' . $doc_attach_date);
            }
        }
        $message = "Supplier Details Added";
        $created_at = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = 0;
        $status = 0;
        $hold_days = 0;
        $remark = "Request Raised";
        $hold_end_date = date('Y-m-d');
        $history_query = "INSERT INTO `fin_local_supplier_history_details` (`supplier_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `status`) VALUES ('$suplr_id', '$message', '0', '$created_at', '$created_by', '$remark', '$stage_no', '$hold_end_date', '$status')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "master_fin/manage_local_supplier/mnglclsuplr.php";
            $menuid = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $isapprove = '0';
            $employeeid = getapprover($con, $menuid, $stage_no, $isapprove, "", "", $dept_id, "");
            $status_type = "Added";
            $last_id = '';
            $page_url = "master_fin/manage_local_supplier/mnglclsuplr.php";
            $notmsg = "Local Supplier Name: $prmcontact $status_type By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
            sendWfnotification($con, $notmsg, $last_id, "Local Supplier Details", '', '', $employeeid, $page_url, $created_by);
            //Rashmi's Activity start
            // ===========================================
            // ACTIVITY LOG 
            // ===========================================
            $module          = "Master Data";
            $sub_module      = "General";
            $sub_sub_module  = "Manage Local Supplier";
            $sub_sub_module2 = "Add Supplier Details";
            $sts_dtls        = "Created";
            $module_dtls     = "master_fin/manage_local_supplier/viewlocalsuplr.php?id=" . $suplr_id;
            $ip_address      = $_SERVER['REMOTE_ADDR'];
            $sessionid       = $_SESSION['ERP_SESS_ID'];
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity end
            /*notification */
            echo "<script>alert('Supplier Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='mnglclsuplr.php'";
            echo "</script>";
        } else {
            echo "<script>alert('Error inserting data into fin_local_supplier_history_details table.')</script>";
        }
    }
}
?>

<?php
if (isset($_POST['upcstmrsbmt'])) {
    $id = $_GET['id'];

    $suplrtyp = mysqli_real_escape_string($con, $_POST['suplrtyp']);
    $salutation = mysqli_real_escape_string($con, $_POST['salutation']);
    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
    $prmcontnm = $salutation . " " . $prmcontact;
    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);
    $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);

    $fetch2 = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id`=" . $id);
    $row1 = mysqli_fetch_array($fetch2);


    if ($_FILES['gstin_attach']['name'] == '') {
        $gstin_attach = mysqli_real_escape_string($con, $_POST['gstin_attach_old']);
    } else {
        $gstin_attach = $_FILES['gstin_attach']['name'];
        $gstin_attach = date('dmYHis') . $gstin_attach;
        move_uploaded_file($_FILES['gstin_attach']['tmp_name'], 'customer_attach/' . $gstin_attach);
    }

    if ($_FILES['pan_attach']['name'] == '') {
        $pan_attach = mysqli_real_escape_string($con, $_POST['pan_attach_old']);
    } else {
        $pan_attach = $_FILES['pan_attach']['name'];
        $pan_attach = $_FILES['pan_attach']['name'];
        $pan_attach = date('dmYHis') . $pan_attach;
        move_uploaded_file($_FILES['pan_attach']['tmp_name'], 'customer_attach/' . $pan_attach);
    }

    $up_local = "UPDATE `fin_local_supplier` SET `suplrtyp`='$suplrtyp', `prmcontnm`='$prmcontnm', `companynm`='$companynm', `cusmail`='$cusmail', `workph`='$workph', `mobileno`='$mobileno', `dsgntn`='$dsgntn', `dprtmnt`='$dprtmnt', `website`='$website', `gsttreat`='$gsttreat', `gstin`='$gstin', `pan`='$pan', `gstin_attach`='$gstin_attach',`pan_attach`='$pan_attach', `supplyplace`='$supplyplace', `taxprefer`='$taxprefer', `exmrsn`='$exmrsn', `bilattn`='$bilattn', `bilcntry`='$bilcntry', `biladd`='$biladd', `bilcity`='$bilcity', `bilstate`='$bilstate', `bilzip`='$bilzip', `bilphone`='$bilphone', `bilfax`='$bilfax', `shpattn`='$shpattn', `shpcntry`='$shpcntry', `shpadd`='$shpadd', `shpcity`='$shpcity', `shpstate`='$shpstate', `shpzip`='$shpzip', `shpphone`='$shpphone', `shpfax`='$shpfax', `isapprove`='0',`stage_no`='0' WHERE `id`=" . $id;

    $up_local_sql = mysqli_query($con, $up_local);

    $message = "Supplier Name: " . $prmcontnm . " updated successfully. ";
    $created_at = date("Y-m-d H:i:s");
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = '0';
    $status = '0';
    $supplier_id = $id;
    $remark = "Updated";
    $up_supplier_history_details = "INSERT INTO `fin_local_supplier_history_details` (`supplier_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`,  `status`) VALUES ('$supplier_id', '$message', '$created_at', '$created_by','$remark', '$stage_no', '$approve_status')";
    $up_supplier_history_details_sql = mysqli_query($con, $up_supplier_history_details);



    if ($up_local_sql && $up_supplier_history_details_sql) {

        $delquery = mysqli_query($con, "delete from `fin_local_supplier_otherdocs` WHERE `suplr_id`='$id'");
        if ($delquery) {
            $other_name = count($_POST['other_name']);

            for ($i = 0; $i < $other_name; $i++) {
                $other_name1 = mysqli_real_escape_string($con, $_POST['other_name'][$i]);
                if ($other_name1 != '') {
                    $shortnm = $_FILES['other_attach']['name'][$i];
                    if ($shortnm == '') {
                        if (isset($_POST['other_attach_new'][$i])) {
                            $inputattach =  mysqli_real_escape_string($con, $_POST['other_attach_new'][$i]);
                        } else {
                            $inputattach = '';
                        }
                        $appendentry = mysqli_query($con, "insert into fin_local_supplier_otherdocs(`suplr_id`,`document_name`,`doc_attach`,`status`) values ('$id','$other_name1','$inputattach','1')");
                    } else {
                        $tmpFilePath = $_FILES['other_attach']['tmp_name'][$i];
                        $shortname = date('dmYHis') . $_FILES['other_attach']['name'][$i];
                        $filePath = "customer_attach/" . $shortname;
                        move_uploaded_file($tmpFilePath, $filePath);
                        $appendentry = mysqli_query($con, "insert into fin_local_supplier_otherdocs(`suplr_id`,`document_name`,`doc_attach`,`status`) values ('$id','$other_name1','$shortname','1')");
                    }
                }
            }
        }

        ///*******notification add*********///
        $menuurl = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $menuid = getMenuById($con, $menuurl);
        $dept_id = getdeptid($con, $empid);
        $stage_no = '0';
        $isapprove = '0';
        $employeeid = getapprover($con, $menuid, $stage_no, $isapprove, "", "", $dept_id, "");
        $status_type = "Update";
        $last_id = '';
        $page_url = "master_fin/manage_local_supplier/mnglclsuplr.php";
        $notmsg = "Local Supplier Name: $prmcontact $status_type By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
        sendWfnotification($con, $notmsg, $last_id, "Local Supplier Details", '', '', $employeeid, $page_url, $created_by);
        /*notification */
        echo "<script>alert('Supplier Details Updated Successfully.')</script>";
        echo "<script>";
        echo "document.location='mnglclsuplr.php'";
        echo "</script>";
    }
}
?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>

<style>
    label.required::after {
        content: "*";
        color: #FF0000;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if (isset($_GET['id'])) {
                                    echo "Update Supplier Details";
                                } else {
                                    echo "Add Supplier Details";
                                } ?></h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if (isset($msg)) {
                echo "<i style=color:#33D15B;>" . $msg . "</i>";
            } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="suplrtyp">Supplier Type</label><br>
                                        <input type="radio" name="suplrtyp" id="suplrtyp" value="Business"
                                            <?php
                                            if (isset($_GET['id'])) {
                                                if ($row->suplrtyp == "Business") {
                                                    echo "checked";
                                                }
                                            } else {
                                                echo "checked";
                                            }
                                            ?>> Business &nbsp; &nbsp;
                                        <input type="radio" name="suplrtyp" id="suplrtyp" value="Individual"
                                            <?php
                                            if (isset($_GET['id'])) {
                                                if ($row->suplrtyp == "Individual") {
                                                    echo "checked";
                                                }
                                            }
                                            ?>> Individual
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group ">
                                        <label for="prmcontact" class="required">Primary Contact</label><br>
                                        <div class="row">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $contnm = $row->prmcontnm;
                                                $fnm = explode(" ", $contnm);
                                            }
                                            ?>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                <select class="form-control select2" name="salutation" id="salutation">

                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        echo "<option value='" . $fnm[0] . "." . "'>" . $fnm[0] . "." . "</option>";
                                                    }
                                                    ?>
                                                    <option value="">Select Salutation</option>
                                                    <option value="Mr.">Mr.</option>
                                                    <option value="Mrs.">Mrs.</option>
                                                    <option value="Ms.">Ms.</option>
                                                    <option value="Miss.">Miss.</option>
                                                    <option value="Dr.">Dr.</option>
                                                </select>
                                                <div class="col-md-12" id="errorsalutation" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 10px;" id="salutationmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Supplier" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $fnm[1];
                                                                                                                                                                    } ?>" autocomplete="off" style="margin-left: -25px;">
                                                <div class="col-md-12" id="errorprmcontact" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 10px;" id="prmcontactmsg"></strong>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="companynm" class="required">Company Name</label><br>
                                        <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) {
                                                                                                                            echo $row->companynm;
                                                                                                                        } ?>" placeholder="Name of The Company" autocomplete="off">
                                        <div class="col-md-12" id="errorcompanynm" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="companynmmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cusmail" class="required">Supplier Email</label><br>
                                        <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->cusmail;
                                                                                                                    } ?>" placeholder="Mail ID of The Supplier" autocomplete="off">
                                        <div class="col-md-12" id="errorcusmail" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="cusmailmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cusphone" class="required">Supplier Phone</label><br>
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->workph;
                                                                                                                            } ?>" placeholder="Work Phone" autocomplete="off">
                                                <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: -20px;">
                                                <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->mobileno;
                                                                                                                                } ?>" placeholder="Mobile" autocomplete="off">
                                                <div class="col-md-12" id="errormobileno" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 10px;" id="mobilenommsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dsgntn" class="required">Designation</label><br>
                                        <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->dsgntn;
                                                                                                                    } ?>" placeholder="Mention Designation" autocomplete="off">
                                        <div class="col-md-12" id="errordsgntn" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dsgntnmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dprtmnt" class="required">Department</label><br>
                                        <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->dprtmnt;
                                                                                                                    } ?>" placeholder="Department Name" autocomplete="off">
                                        <div class="col-md-12" id="errordprtmnt" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dprtmntmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="website" class="required">Website</label><br>
                                        <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->website;
                                                                                                                    } ?>" placeholder="www.websitename.com" autocomplete="off">
                                        <div class="col-md-12" id="errorwebsite" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="websitemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="panel panel-default" style="overflow: auto;">
                                        <div class="panel-body">
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                                                <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade in active" id="othrdtls">
                                                    <div class="othrcontent">
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="gsttreat" class="required"> GST Treatment </label><br>
                                                                <select class="form-control select2" name="gsttreat" id="gsttreat">
                                                                    <option value="">--- Select GST Treatment---</option>
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                                                                    }
                                                                    $master_type = "GSTTREATMENT";
                                                                    $gsttreat_sql = getmaster_typedetails($con, $master_type);
                                                                    while ($gsttreat_res = mysqli_fetch_array($gsttreat_sql)) { ?>
                                                                        <option value="<?php echo $gsttreat_res['mstr_type_value']; ?>"><?php echo $gsttreat_res['mstr_type_value']; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>

                                                                </select>
                                                                <div class="col-md-12" id="errorgsttreat" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gsttreatmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="supplyplace" class="required">Place Of Supply</label><br>
                                                                <select class="form-control select2" name="supplyplace" id="supplyplace">
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        $stid = $row->supplyplace;
                                                                        $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                                                                        $fthst = mysqli_fetch_object($splyqr);
                                                                        echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                    <option value="">--- Select ---</option>
                                                                    <?php
                                                                    $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                        echo "<option value='" . $fthplc->id . "'>" . $fthplc->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorsupplyplace" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="supplyplacemsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="taxprefer">Tax Preference</label><br>
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable"
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        if ($row->taxprefer == "Taxable") {
                                                                            echo "checked";
                                                                        }
                                                                    } else {
                                                                        echo "checked";
                                                                    }
                                                                    ?>> Taxable &nbsp; &nbsp;
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt"
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        if ($row->taxprefer == "Tax Exempt") {
                                                                            echo "checked";
                                                                        }
                                                                    }
                                                                    ?>> Tax Exempt
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="showReason" style="
                                                            <?php
                                                            if (isset($_GET['id'])) {
                                                                if ($row->taxprefer == "Taxable") {
                                                                    echo "display: none;";
                                                                }
                                                            } else {
                                                                echo "display: none;";
                                                            }
                                                            ?>">
                                                            <div class="form-group">
                                                                <label for="exmrsn">Exemption Reason</label><br>
                                                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $row->exmrsn;
                                                                                                                                            } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="gstin" class="required">GSTIN / UIN</label><br>
                                                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) {
                                                                                                                                            echo $row->gstin;
                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                <div class="col-md-12" id="errorgstinval" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gstinvalmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="gstin_attach">GSTIN Attachment</label><br>
                                                                <?php if (isset($_GET['id'])) { ?>
                                                                    <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">

                                                                    <input type="hidden" class="form-control" name="gstin_attach_old" id="gstin_attach_old" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->gstin_attach;
                                                                                                                                                                    } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                    <span><a href="downldfiles.php?download_file=<?php echo $row->gstin_attach; ?>"><?php echo $row->gstin_attach;  ?></a></span>
                                                                <?php       } else { ?>
                                                                    <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                <?php    } ?>
                                                                <span style="color: #008000;"> Only pdf, doc,png,jpg format upto 4mb files supported.</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="pan" class="required">PAN</label><br>
                                                                <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $row->pan;
                                                                                                                                    } ?>" placeholder="Provide PAN" autocomplete="off">
                                                                <div class="col-md-12" id="errorpan" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="panmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="pan_attach">Pan Attachment</label><br>
                                                                <?php if (isset($_GET['id'])) { ?>
                                                                    <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention PAN Attachment" autocomplete="off">

                                                                    <input type="hidden" class="form-control" name="pan_attach_old" id="pan_attach_old" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->pan_attach;
                                                                                                                                                                } ?>" placeholder="Mention PAN Attachment" autocomplete="off">
                                                                    <span><a href="downldfiles.php?download_file=<?php echo $row->pan_attach; ?>"><?php echo $row->pan_attach;  ?></a></span>
                                                                <?php       } else { ?>
                                                                    <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention PAN Attachment" autocomplete="off">
                                                                <?php         }  ?>
                                                                <span style="color: #008000;"> Only pdf, doc,png,jpg format upto 4mb files supported.</span>
                                                            </div>
                                                        </div>
                                                        <div class="input_fields_wrap">
                                                            <div class="col-lg-12">
                                                                <?php if (isset($_GET['id'])) {
                                                                    $attachother = mysqli_query($con, "SELECT * FROM `fin_local_supplier_otherdocs` WHERE `status`='1' and suplr_id='" . $_GET['id'] . "'");
                                                                    while ($fthother = mysqli_fetch_object($attachother)) {
                                                                ?>
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                            <div class="form-group">
                                                                                <label for="other_name">Other</label><br>
                                                                                <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $fthother->document_name;
                                                                                                                                                                    } ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                            <div class="form-group">
                                                                                <label for="other_attach">Other Attachment</label><br>
                                                                                <input type="file" class="form-control" name="other_attach[]" id="other_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                                <?php if (isset($_GET['id'])) { ?>
                                                                                    <br>
                                                                                    <input type="hidden" class="form-control" name="other_attach_new[]" id="other_attach_new" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                            echo $fthother->doc_attach;
                                                                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                                    <span><a href="downldfiles.php?download_file=<?php echo $fthother->doc_attach; ?>"><?php echo $fthother->doc_attach;  ?></a></span>
                                                                                    <span><?php  ?></span>
                                                                                <?php } ?>
                                                                            </div>
                                                                        </div>
                                                                        <div class="clearfix"></div>
                                                                <?php }
                                                                } ?>
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                        <label for="other_name">Other </label><br>
                                                                        <input type="text" class="form-control" name="other_name[]" id="other_name" placeholder="Enter Attachment Name" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                        <label for="other_attach">Other Attachment </label><br>
                                                                        <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="address">
                                                    <div class="adrs" style="margin-top: 10px;">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilattn" class="required">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilattn;
                                                                                                                                                    } ?>" placeholder="Billing Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilcntry" class="required">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="bilcntry" id="bilcntry" autocomplete="off">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $row->bilcntry . "'>" . $row->bilcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">---Select---</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcntrynmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="biladd" class="required">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo $row->biladd;
                                                                                                                                                                                                                            } ?></textarea>
                                                                        <div class="col-md-12" id="errorbiladd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="biladdmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilcity" class="required">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilstate" class="required">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="bilstate" id="bilstate" autocomplete="off">
                                                                            <?php
                                                                            $blstid = $row->bilstate;
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$blstid'");
                                                                            $fst = mysqli_fetch_object($sqr);
                                                                            echo "<option value='" . $fst->id . "'>" . $fst->sname . "</option>";
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilzip" class="required">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilzip;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilphone" class="required">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->bilphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="bilfax" class="required">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bilfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilfax" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilfaxmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpattn" class="required">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpattn;
                                                                                                                                                    } ?>" placeholder="Shipping Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpcntry" class="required">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="shpcntry" id="shpcntry">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $row->shpcntry . "'>" . $row->shpcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">---Select---</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcntrymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpadd" class="required">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo $row->shpadd;
                                                                                                                                                                                                                            } ?></textarea>
                                                                        <div class="col-md-12" id="errorshpadd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpaddmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpcity" class="required">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpstate" class="required">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="shpstate" id="shpstate" autocomplete="off">

                                                                            <?php
                                                                            $sid = $row->shpstate;
                                                                            $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$sid'");
                                                                            $fhst = mysqli_fetch_object($stateqr);

                                                                            echo "<option value='" . $fhst->id . "'>" . $fhst->sname . "</option>";
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpzip" class="required">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpzip;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpphone" class="required">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->shpphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-4">
                                                                        <label for="shpfax" class="required">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->shpfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                        echo "upcstmrsbmt";
                                                                    } else {
                                                                        echo "cstmrsbmt";
                                                                    } ?>" id="cstmrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                    echo "UPDATE";
                                                                                                                                                                                } else {
                                                                                                                                                                                    echo "ADD";
                                                                                                                                                                                } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/manage_local_supplier/js/mngsupplier.js"></script>