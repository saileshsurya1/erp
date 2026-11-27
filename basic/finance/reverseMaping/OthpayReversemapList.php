<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
require_once '../../new_header.php';
$db = new Dbfun($con);
$ttype = $_GET['tpe'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Orher payment REquest reverse mapping  . By Sreedhar Panigrahi
# About Page: This page is used for Orher payment REquest reverse mapping  list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 01-04-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 01-04-2025
# Database Tables: 
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Reverse Mapping: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    .vlnSp {
        vertical-align: middle !important;
    }

    #ShmrnSupInvList thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #ShmrnSupInvList thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> Unmapped Payments and My Mapped Payments </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-11 col-md-11 col-sm-12 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tpe'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "rvmpF") {
                                $pgc = '#007BFF; color:black';
                                $patv = 'active';
                            } else {
                                $pgc = 'white ';
                                $patv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "apv") {
                                $apvbgc = '#007BFF; color:black';
                                $apvatv = 'active';
                            } else {
                                $apvbgc = 'white';
                                $apvatv = '';
                            }
                            if (isset($ttype) && $ttype == "pen") {
                                $penbgc = '#007BFF; color:black';
                                $penatv = 'active';
                            } else {
                                $penatv = 'white';
                                $penatv = '';
                            }
                            if (isset($ttype) && $ttype == "rj") {
                                $rjbgc = '#007BFF; color:black';
                                $rjatv = 'active';
                            } else {
                                $rjbgc = 'white';
                                $rjatv = '';
                            }
                            if (isset($ttype) && $ttype == "rck") {
                                $rcbgc = '#007BFF; color:black';
                                $rctv = 'active';
                            } else {
                                $rcbgc = 'white';
                                $rctv = '';
                            }
                            if (isset($ttype) && $ttype == "hld") {
                                $hldbgc = '#007BFF; color:black';
                                $hldatv = 'active';
                            } else {
                                $hldbgc = 'white';
                                $hldatv = '';
                            }
                            if (isset($ttype) && $ttype == "natv") {
                                $ntqgc = '#007BFF; color:black';
                                $ntqatv = 'active';
                            } else {
                                $ntqgc = 'white';
                                $ntqatv = '';
                            }

                            $sljj = mysqli_query($con, "SELECT count(x.id) countop FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status = '1' AND x.rev_map_status ='0' AND y.othrhead IN ('1','2','73') ");   // 73  = Rent is removed as testing not done
                            $result = mysqli_fetch_object($sljj);
                            $count = $result->countop;

                            $allcount = $db->noofRecordcheck('id', "fin_reversMappingsp", "  createdBy='$sessionid' AND isRequired = '1'", '');
                            $allNtqcount = $db->noofRecordcheck('id', "fin_reversMappingsp", "  createdBy='$sessionid' AND isRequired = '0'", '');
                            $apvatvCount = $db->noofRecordcheck('id', "fin_reversMappingsp", "status='1' AND createdBy='$sessionid' ", '');
                            $penatvCount = $db->noofRecordcheck('id', "fin_reversMappingsp", "status in ('0','2') AND createdBy='$sessionid' ", '');
                            $rjatvCount = $db->noofRecordcheck('id', "fin_reversMappingsp", "status='6' AND createdBy='$sessionid' ", '');
                            $hldatvCount = $db->noofRecordcheck('id', "fin_reversMappingsp", "status='4' AND createdBy='$sessionid' ", '');
                            $rcvCount = $db->noofRecordcheck('id', "fin_reversMappingsp", "status='3' AND createdBy='$sessionid' ", '');
                            if ($allcount == '') $allcount = 0;
                            if ($allNtqcount == '') $allNtqcount = 0;
                            if ($apvatvCount == '') $apvatvCount = 0;
                            if ($penatvCount == '') $penatvCount = 0;
                            if ($rjatvCount == '') $rjatvCount = 0;
                            if ($hldatvCount == '') $hldatvCount = 0;
                            if ($rcvCount == '') $rcvCount = 0;
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $patv; ?>"><a href="OthpayReversemapList.php?tpe=rvmpF" style="<?php echo  $pgc; ?>;border-bottom: none;"> Pending for Mapping <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="OthpayReversemapList.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> All Mapped <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $allcount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $ntqatv; ?>"><a href="OthpayReversemapList.php?tpe=natv" style="<?php echo  $ntqgc; ?>;border-bottom: none;"> All Mapping Not Required <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $allNtqcount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $apvatv; ?>"><a href="OthpayReversemapList.php?tpe=apv" style="<?php echo  $apvbgc; ?>;border-bottom: none;"> Approved <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $apvatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $penatv; ?>"><a href="OthpayReversemapList.php?tpe=pen" style="<?php echo  $penbgc; ?>;border-bottom: none;"> Approval Pending <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $penatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $rctv; ?>"><a href="OthpayReversemapList.php?tpe=rck" style="<?php echo  $rcbgc; ?>;border-bottom: none;"> Recheck <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $rcvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $rjatv; ?>"><a href="OthpayReversemapList.php?tpe=rj" style="<?php echo  $rjbgc; ?>;border-bottom: none;"> Rejected <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $rjatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hldatv; ?>"><a href="OthpayReversemapList.php?tpe=hld" style="<?php echo  $hldbgc; ?>;border-bottom: none;"> Hold <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $hldatvCount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-1 col-md-1 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <?php if ($ttype != "rvmpF") { ?>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download All Excel" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <?php } ?>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="inv_numb" id="inv_numb" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Request Number</option>
                                                            <?php
                                                            if (isset($ttype) && $ttype == "rvmpF") {
                                                                $supquery = mysqli_query($con, "SELECT x.pr_num FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status = '1' AND x.rev_map_status ='0' AND y.othrhead IN ('1','2','73') ORDER BY x.pr_num"); // 73  = Rent is removed as testing not done
                                                            } else {
                                                                // $supquery = mysqli_query($con, "SELECT DISTINCT a.revmap_pr_num AS pr_num FROM `fin_reversMappingsp` a  WHERE a.id IS NOT NULL ORDER BY a.revmap_pr_num ASC");
                                                                $supquery = mysqli_query($con, "SELECT x.pr_num FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status = '1'  AND y.othrhead IN ('1','2','73') ORDER BY x.pr_num"); // 73  = Rent is removed as testing not done
                                                            }
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $pr_num = $res->pr_num;
                                                            ?>
                                                                <option value="<?php echo $pr_num; ?>"><?php echo $pr_num; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="reqAmount" id="reqAmount" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Request Amount</option>
                                                            <?php
                                                            if (isset($ttype) && $ttype == "rvmpF") {
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT(x.payreq_amt) AS payreq_amt FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status = '1' AND x.rev_map_status ='0' AND y.othrhead IN ('1','2','73') ORDER BY x.payreq_amt"); // 73  = Rent is removed as testing not done
                                                            } else {
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT a.payreq_amt AS payreq_amt FROM `fin_reversMappingsp` a  WHERE a.id IS NOT NULL ORDER BY a.payreq_amt ASC");
                                                            }
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $payreq_amt = $res->payreq_amt;
                                                            ?>
                                                                <option value="<?php echo $payreq_amt; ?>"><?php echo $payreq_amt; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="orgName" id="orgName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.organisation FROM `prj_organisation` a  WHERE status='1' AND a.id IS NOT NULL ORDER BY a.organisation ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $organisation = $res->organisation;
                                                                $organisationId = $res->id; ?>
                                                                <option value="<?php echo $organisationId; ?>"><?php echo $organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="prjName" id="prjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.pname FROM `prj_project` a  WHERE status='1' AND  a.id IS NOT NULL ORDER BY a.pname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $pname = $res->pname;
                                                                $pnameId = $res->id; ?>
                                                                <option value="<?php echo $pnameId; ?>"><?php echo $pname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="spjName" id="spjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Sub-Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.spname FROM `prj_subproject` a  WHERE status='1' AND  a.id IS NOT NULL ORDER BY a.spname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $spname = $res->spname;
                                                                $spnameId = $res->id; ?>
                                                                <option value="<?php echo $spnameId; ?>"><?php echo $spname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="empName" id="empName" class="form-control select2" onChange="load_data('', 0,'1')" <?php if ($ttype != "rvmpF") echo 'disabled'; ?>>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.fullname FROM `mstr_emp` a WHERE a.id IS NOT NULL ORDER BY a.fullname ASC");
                                                            if ($ttype == "rvmpF") echo '<option value=""> Created By </option>';
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $fullname = $res->fullname;
                                                                $fullnameId = $res->id;
                                                                $selected = ($fullnameId == $sessionid && $ttype != "rvmpF") ? 'selected' : ''; ?>
                                                                <option value="<?php echo $fullnameId; ?>" <?php echo $selected; ?>><?php echo $fullname; ?></option>
                                                            <?php } ?>
                                                        </select>

                                                    </div>
                                                </div>
                                                <?php
                                                if (!isset($ttype) && $ttype != "rvmpF") { ?>
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                        <div class="form-group mb-1">
                                                            <?php
                                                            $statusOptions = [
                                                                "pen" => ["value" => "0", "label" => "Pending"],
                                                                "apv" => ["value" => "1", "label" => "Approved"],
                                                                "rhk" => ["value" => "3", "label" => "Rechecked"],
                                                                "hld" => ["value" => "4", "label" => "Hold"],
                                                                "rjd" => ["value" => "6", "label" => "Rejected"],
                                                            ];
                                                            $selectedType = $_GET['tpe'] ? $_GET['tpe'] : '';
                                                            ?>
                                                            <select name="statusF" id="statusF" class="form-control select2" onChange="load_data('', 0, '1')">
                                                                <option value="">Approval Status</option>
                                                                <?php foreach ($statusOptions as $key => $option): ?>
                                                                    <option value="<?php echo $option['value']; ?>" <?php echo ($selectedType === $key) ? 'selected' : ''; ?>> - <?php echo $option['label']; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php } ?>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="headNm" id="headNm" class="form-control select2" onChange="load_data('', 0,'1'); fetchSelectBOx();">
                                                            <option value="">Select Head</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE id IS NOT NULL ORDER BY subtypenm ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                echo "<option value='{$res->id}'>{$res->subtypenm}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="loadSelectBox"></div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="ResempName" id="ResempName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Responsible Persion </option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.fullname FROM `mstr_emp` a  WHERE a.id IS NOT NULL ORDER BY a.fullname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $fullname = $res->fullname;
                                                                $fullnameId = $res->id; ?>
                                                                <option value="<?php echo $fullnameId; ?>"><?php echo $fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php if ($ttype != "rvmpF") { ?>
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                        <div class="form-group mb-1">
                                                            <select name="maptoNo" id="maptoNo" class="form-control select2" onChange="load_data('', 0, '1')">
                                                                <option value="">Mapping to (PO/JO/Rent)</option>
                                                                <?php
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT (mapto_no) AS mapToNo,mapto_colmn FROM `fin_reversMappingsp` ORDER BY mapto_colmn ASC");
                                                                while ($res = mysqli_fetch_object($supquery)) {
                                                                    $mapToNo = $res->mapToNo;
                                                                    $maptoNoShow = '';
                                                                    $mapto_colmn = $res->mapto_colmn;
                                                                    if ($mapto_colmn == 'jon') $maptoNoShow = 'JO- ' . $mapToNo;
                                                                    if ($mapto_colmn == 'po_no') $maptoNoShow = 'PO- ' . $mapToNo;
                                                                    if ($mapto_colmn == 'rent_code') $maptoNoShow = $mapToNo; ?>

                                                                    <option value="<?php echo $mapToNo; ?>"> <?php echo $maptoNoShow; ?></option>
                                                                <?php }; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <?php } ?>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                        <div class="text-center">
                                                            <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                            </span>
                                                            <div class="table_column_filter">
                                                                <div class="toggles">
                                                                    <label>
                                                                        <input type="checkbox" value="all">
                                                                        <span>All</span>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0">
                                                        <div class="num_rows ">
                                                            <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
                                                                <option value="10"> 10 </option>
                                                                <option value="25"> 25 </option>
                                                                <option value="50"> 50 </option>
                                                                <option value="100"> 100 </option>
                                                                <option value="200"> 200 </option>
                                                                <option value="500"> All (Max 500) </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="ShmrnSupInvList" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="id" class="text-center fw-bold">S/N</th>

                                                <?php if ($ttype != "rvmpF") { ?>
                                                    <th id="MainreqNo" class="text-center fw-bold">Req. Number</th>
                                                    <th id="reqNo" class="text-center fw-bold">Rev. mapping No.</th>
                                                <?php } else { ?>
                                                    <th id="reqNo" class="text-center fw-bold">Req. Number</th>
                                                <?php } ?>
                                                <th id="reqDt" class="text-center fw-bold">Request Date</th>
                                                <th id="reqAmnt" class="text-center fw-bold">Request Amount</th>
                                                <th id="org" class="text-center fw-bold">Organisation</th>
                                                <th id="prjNm" class="text-center fw-bold">Project Name</th>
                                                <th id="sbprjNm" class="text-center fw-bold">Sub-Project Name</th>
                                                <th id="headNmclm" class="text-center fw-bold">Head Name</th>
                                                <th id="" class="text-center fw-bold">Particular Name</th>
                                                <th id="resP" class="text-center fw-bold">Responsible Person</th>
                                                <th id="" class="text-center fw-bold">JO/PO/RNT- Number</th>
                                                <th id="crby" class="text-center fw-bold"> Created By</th>
                                                <th id="sts" class="text-center fw-bold">Status</th>
                                                <th id="stsdtls" class="text-center fw-bold">Status Details</th>
                                                <th id="" class="text-center fw-bold" style="width: 150px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($ttype) && $ttype == "rvmpF") {
                                                $query = "SELECT x.id AS allpayid, x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.payreq_dt, x.payreq_amt, x.current_aprvl_stage, x.payreq_status, y.id AS otherPayid, y.othrhead, y.prjid, y.subprj_id, y.prtclr, y.res_person, y.pfr_comp_time, y.attachments, y.reqmsg, a.organisation, b.pname, c.spname, d.fullname , e.subtypenm,e.lnkwith,e.col_nm, q.fullname as RespersonName FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id LEFT JOIN mstr_emp q ON (y.res_person = q.id) WHERE x.payreq_status = '1'AND x.rev_map_status ='0' AND y.othrhead IN ('1','2','73') ";
                                            } else {
                                                $query = "SELECT x.pr_num, x.id AS revmapId,x.payrqId,x.allpayid,x.isRequired, x.otherPayid,x.revmap_pr_num,x.payreq_amt,x.organisation_id,x.prjid,x.subprj_id,x.status,x.stageNo,x.createdBy,x.createdDt,x.prtclrId,x.mapto_no,x.othrhead, a.organisation, b.pname, c.spname, o.res_person, d.fullname , e.subtypenm,e.lnkwith,e.col_nm, q.fullname as RespersonName FROM `fin_reversMappingsp` x LEFT JOIN fin_payment_request_others o ON (x.otherPayid = o.id) LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON x.prjid = b.id LEFT JOIN prj_subproject c ON x.subprj_id = c.id LEFT JOIN mstr_emp d ON x.createdBy = d.id LEFT JOIN fin_grouping_subtype e ON x.othrhead = e.id LEFT JOIN mstr_emp q ON (o.res_person = q.id) WHERE x.id !='' AND x.createdBy='$sessionid' ";
                                            }
                                            ?>
                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count" style="margin-top:10px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="loader" style="display:none">
        <div id="preloader-background">
            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
            </svg>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>


<!--This is did Commented becuase for now this is did erp globaly #sre-->
<?php //require_once('../SecurityPurposeScript.php'); 
?>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        let th = $('#ShmrnSupInvList th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#ShmrnSupInvList td, #ShmrnSupInvList th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#ShmrnSupInvList td, #ShmrnSupInvList th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#ShmrnSupInvList td, #ShmrnSupInvList th').toggle(status);
            } else {
                $('#ShmrnSupInvList td:nth-child(' + (th.indexOf(value) + 1) + '), #ShmrnSupInvList th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    var dk = "<?php echo $_GET['tpe'] ?>";
    if (dk == '') {
        dk = 'Alldata';
    }

    function fetchSelectBOx() {
        var headNm = $("#headNm").val();
        if (headNm !== '') {
            $.ajax({
                url: "revSmapingSubmission_hendlingSp.php",
                method: "POST",
                data: {
                    action: 'SelectOPtionFetch',
                    headNm: headNm
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    if ((typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    setTimeout(function() {
                        $("#loader").hide();
                        $("#loadSelectBox").html(data);
                        $(".select2").select2();
                    }, 1000);
                }
            });
        } else {
            $("#loadSelectBox").html('');
        }
    }


    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLrevMap', window.location.href);
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                load_data(current, start, typeS);
            }
        }
    }

    function srclear() {
        location.reload();
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '1');
    }

    function load_data(current, start, srp) {
        var caltype = srp;
        var limit = $('#maxRows').val();
        $('#sRiD td, #sRiD th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = " <?php echo $query; ?> ";


        <?php if ($ttype == 'pen') { ?>
            query += " AND (x.status ='0' OR x.status ='2') "
        <?php } else if ($ttype == 'rck') { ?>
            query += " AND  x.status ='3' ";
        <?php } else if ($ttype == 'rj') { ?>
            query += " AND x.status ='6' "
        <?php } else if ($ttype == 'apv') { ?>
            query += " AND x.status ='1' "
        <?php } else if ($ttype == 'hld') { ?>
            query += " AND x.status ='4' "
        <?php } else if ($ttype == 'natv') { ?>
            query += " AND x.isRequired  ='0' "
        <?php } else if (!isset($_GET['tpe'])) { ?>
            query += " AND x.isRequired  ='1' "
        <?php }  ?>

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        var inv_numb = $("#inv_numb").val();
        var org_name = $("#orgName").val();
        var prjName = $("#prjName").val();
        var spjName = $("#spjName").val();
        var empName = $("#empName").val();
        var headNm = $("#headNm").val();
        var ResempName = $("#ResempName").val();
        var reqAmount = $("#reqAmount").val();
        if ($('#prtclrNm').length) {
            var prtclrNm = $("#prtclrNm").val();
        }
        if ($('#maptoNo').length) {
            var maptoNo = $("#maptoNo").val();
        }
        var altbsurch = $("#altbsurch").val();

        var statusF = $("#statusF").length ? $("#statusF").val() : "";


        if (fdate !== '' && todate !== '') {
            if (dk != 'rvmpF') {
                query += " AND (DATE(x.createdDt) BETWEEN '" + fdate + "' AND '" + todate + "')";
            } else if (dk == 'rvmpF') {
                query += " AND (x.payreq_dt BETWEEN '" + fdate + "' AND '" + todate + "')";
            }
        } else if (fdate !== '') {
            if (dk != 'rvmpF') {
                query += " AND DATE(x.createdDt) = '" + fdate + "'";
            } else if (dk == 'rvmpF') {
                query += " AND x.payreq_dt = '" + fdate + "'";
            }
        } else if (todate !== '') {
            if (dk != 'rvmpF') {
                query += " AND DATE(x.createdDt) = '" + todate + "'";
            } else if (dk == 'rvmpF') {
                query += " AND x.payreq_dt = '" + todate + "'";
            }
        }
        if (inv_numb != '') {
            query += " AND x.pr_num = '" + inv_numb + "'";
        }
        if (reqAmount != '') {
            query += " AND x.payreq_amt = '" + reqAmount + "'";
        }
        if (org_name != '') {
            query += " AND a.`id` = " + org_name + "";
        }

        if (prjName != '') {
            query += " AND b.`id` = '" + prjName + "'";
        }
        if (spjName != '') {
            query += " AND c.`id` = '" + spjName + "'";
        }
        if (empName != '') {
            query += " AND d.`id` = '" + empName + "'";
        }

        if (headNm != '') {
            query += " AND e.`id` = '" + headNm + "'";
        }
        if (ResempName != '') {
            query += " AND q.`id` = '" + ResempName + "'";
        }

        if (($('#prtclrNm').length) && prtclrNm != '') {
            if (dk != 'rvmpF') {
                query += " AND x.prtclrId = '" + prtclrNm + "'";
            } else if (dk == 'rvmpF') {
                query += " AND y.prtclr = '" + prtclrNm + "'";
            }
        }
        if (($('#maptoNo').length) && maptoNo != '') {
            if (dk != 'rvmpF') {
                query += " AND x.mapto_no = '" + maptoNo + "'";
            }
        }

        if (statusF != '' && dk == 'Alldata') {
            if (statusF == 0) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + statusF + "'";
            }
        }


        if (altbsurch != "") {
            query += " AND (";

            if (dk == 'rvmpF') {
                query += " x.pr_num LIKE '%" + altbsurch + "%' " +
                    " OR a.organisation LIKE '%" + altbsurch + "%' " +
                    " OR e.subtypenm LIKE '%" + altbsurch + "%' " +
                    " OR x.payreq_amt LIKE '%" + altbsurch + "%' " +
                    " OR b.pname LIKE '%" + altbsurch + "%' " +
                    " OR c.spname LIKE '%" + altbsurch + "%' " +
                    " OR d.fullname LIKE '%" + altbsurch + "%' " +
                    " OR q.fullname LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.payreq_dt, '%d-%m-%Y') LIKE '%" + altbsurch + "%' ";
            } else if (dk != 'rvmpF') {
                altbsurch = cleanString(altbsurch);

                function cleanString(inputString) {
                    let match = inputString.match(/^(JO|PO)-(.*)$/i);
                    if (match) {
                        return match[2];
                    }
                    return inputString;
                }
                query += " x.revmap_pr_num  LIKE '%" + altbsurch + "%' " +
                    " OR a.organisation LIKE '%" + altbsurch + "%' " +
                    " OR e.subtypenm LIKE '%" + altbsurch + "%' " +
                    " OR x.payreq_amt LIKE '%" + altbsurch + "%' " +
                    " OR x.mapto_no LIKE '%" + altbsurch + "%' " +
                    " OR x.pr_num LIKE '%" + altbsurch + "%' " +
                    " OR b.pname LIKE '%" + altbsurch + "%' " +
                    " OR c.spname LIKE '%" + altbsurch + "%' " +
                    " OR d.fullname LIKE '%" + altbsurch + "%' " +
                    " OR q.fullname LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.createdDt, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            }

            query += ")";
        }



        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.id DESC ";
        }
        if (field == 'id') {
            query += " ORDER BY x.id ";
        } else if (field == 'reqNo' && dk != 'rvmpF') {
            query += " ORDER BY x.revmap_pr_num ";
        } else if (field == 'reqNo' && dk == 'rvmpF') {
            query += " ORDER BY x.pr_num ";
        } else if (field == 'MainreqNo' && dk != 'rvmpF') {
            query += " ORDER BY x.pr_num ";
        } else if (field == 'reqDt' && dk == 'rvmpF') {
            query += " ORDER BY x.payreq_dt ";
        } else if (field == 'reqDt' && dk != 'rvmpF') {
            query += " ORDER BY x.createdDt ";
        } else if (field == 'reqAmnt') {
            query += " ORDER BY x.payreq_amt ";
        } else if (field == 'org') {
            query += " ORDER BY a.organisation ";
        } else if (field == 'prjNm') {
            query += " ORDER BY b.pname ";
        } else if (field == 'sbprjNm') {
            query += " ORDER BY c.spname ";
        } else if (field == 'headNmclm') {
            query += " ORDER BY e.subtypenm ";
        } else if (field == 'resP') {
            query += " ORDER BY q.fullname ";
        } else if (field == 'sts' && dk == 'rvmpF') {
            query += " ORDER BY x.id ";
        } else if (field == 'sts' && dk != 'rvmpF') {
            query += " ORDER BY x.status ";
        } else if (field == 'stsdtls' && dk != 'rvmpF') {
            query += " ORDER BY x.stageNo ";
        } else if (field == 'stsdtls' && dk == 'rvmpF') {
            query += " ORDER BY x.id ";
        }

        query += sortby;
        if (caltype == '99' || caltype == '999') {
            // All Activity | Santosh
            if (caltype == '99')
                allActivity("Excel Data");
            if (caltype == '999')
                allActivity("All Excel Data");

            $.ajax({
                url: "downExlRevmapingPayreq.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype,
                    pageNam: dk
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    if ((typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'revMappingList.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else if (caltype == '88') {
            var url = "downPDFRevmapingPayreq.php?query=" + encodeURIComponent(query) + "&caltype=" + caltype + "&pageNam=" + dk;
            window.open(url, '_blank'); // Open in new tab
            // All Activity | Santosh
            allActivity("PDF Data");
        } else {
            if (dk != 'rvmpF') {
                dk = 'Alldata';
            }
            $.ajax({
                url: "ajax_revMapingData.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,
                    extraDtls: ''
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    if ((typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 2000);
                }
            })
        }

    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        // alert('dkd');
        load_data();
        $('#ShmrnSupInvList th').addClass('sorting');
        $(document).on('change', '#nm', function() {
            load_data('', 0, '1');
        });
    });

    $('#ShmrnSupInvList th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#ShmrnSupInvList th').removeClass('desc');
            $('#ShmrnSupInvList th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#ShmrnSupInvList th').removeClass('desc');
            $('#ShmrnSupInvList th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    /* All Activity | Santosh */
    var module = "Finance";
    var sub_module = "Reverse Mapping";
    var sub_sub_module = "Other Payment Mapping";
    var sub_sub_module2 = "Unmapped Payments and My Mapped Payments";
    var module_dtls = "finance/reverseMaping/reverse_mapFormApvlList.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid,
            },
            success: function(response) {
                console.log("All Activity:", response);
            },
            error: function(xhr, status, error) {
                console.error("Error in All Activity AJAX request:", error);
            },
        });
    }
    /* End */
</script>