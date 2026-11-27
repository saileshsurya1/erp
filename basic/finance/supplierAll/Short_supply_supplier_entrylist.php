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
# Page Name: Short Supply MRN Supplier Invoice . By Sreedhar Panigrahi
# About Page: This page is used for Short Supply MRN Supplier Invoice list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 03-03-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 03-03-2025
# Database Tables: 
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Sh.MRN Supplier Invoice: Suryam Group</title>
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
                <h4 class="alert-success my-1 p-1 text-center">Supplier Invoice For Short Supply MRN </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 pull-left px-2">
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
                            if (isset($ttype) && $ttype == "shrmns") {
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
                            if (isset($ttype) && $ttype == "hld") {
                                $hldbgc = '#007BFF; color:black';
                                $hldatv = 'active';
                            } else {
                                $hldbgc = 'white';
                                $hldatv = '';
                            }

                            $sljj = mysqli_query($con, "SELECT COUNT(x.id) as count FROM `prj_smrn` x INNER JOIN prj_mrn y on (x.ref_mrn_id = y.id)  WHERE x.smrn_status ='3' AND x.is_supplier_assign_smrn ='0' and y.mrn_status = '3' AND y.`is_supplier_assign`='1' ");
                            $result = mysqli_fetch_object($sljj);
                            $count = $result->count;

                            $allcount = $db->noofRecordcheck('id', "fin_inv_proc_supplier_SHMRN", '', '');
                            $apvatvCount = $db->noofRecordcheck('id', "fin_inv_proc_supplier_SHMRN", "status='1'", '');
                            $penatvCount = $db->noofRecordcheck('id', "fin_inv_proc_supplier_SHMRN", "status in ('0','2') ", '');
                            $rjatvCount = $db->noofRecordcheck('id', "fin_inv_proc_supplier_SHMRN", "status='6' ", '');
                            $hldatvCount = $db->noofRecordcheck('id', "fin_inv_proc_supplier_SHMRN", "status='4' ", '');
                            if ($apvatvCount == '') $apvatvCount = 0;
                            if ($penatvCount == '') $penatvCount = 0;
                            if ($rjatvCount == '') $rjatvCount = 0;
                            if ($hldatvCount == '') $hldatvCount = 0;
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $patv; ?>"><a href="Short_supply_supplier_entrylist.php?tpe=shrmns" style=" <?php echo  $bgc; ?>;border-bottom: none;"> Pending Sh.MRN For Inv <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="Short_supply_supplier_entrylist.php" style=" <?php echo  $bgc; ?>;border-bottom: none;"> All Sh. Supply Supplier Invoice <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $allcount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $apvatv; ?>"><a href="Short_supply_supplier_entrylist.php?tpe=apv" style=" <?php echo  $apvbgc; ?>;border-bottom: none;"> Approved <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $apvatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $penatv; ?>"><a href="Short_supply_supplier_entrylist.php?tpe=pen" style=" <?php echo  $penbgc; ?>;border-bottom: none;"> Approval Pending <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $penatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $rjatv; ?>"><a href="Short_supply_supplier_entrylist.php?tpe=rj" style=" <?php echo  $rjbgc; ?>;border-bottom: none;"> Rejected <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $rjatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hldatv; ?>"><a href="Short_supply_supplier_entrylist.php?tpe=hld" style=" <?php echo  $hldbgc; ?>;border-bottom: none;"> Hold <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $hldatvCount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-2 col-md-2 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <?php if ($ttype != "shrmns") { ?>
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
                                                
                                                <!--<div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">-->
                                                <!--    <div class="form-group mb-1">-->
                                                <!--        <select name="smrnId" id="smrnId" class="form-control select2" onChange="load_data('', 0,'1')">-->
                                                <!--            <option value="">Short Supply MRN Number</option>-->
                                                            <?php
                                                            // if (isset($ttype) && $ttype == "shrmns") {
                                                            //     $supquery = mysqli_query($con, " SELECT  DISTINCT x.id AS smrnId  FROM `prj_smrn` x  INNER JOIN `prj_mrn` y ON (x.ref_mrn_id = y.id)  WHERE y.mrn_status = '3'  AND x.smrn_status = '3' AND x.is_supplier_assign_smrn ='0' ORDER BY x.id");
                                                            // } else {
                                                            //     $supquery = mysqli_query($con, "SELECT DISTINCT a.smrn_id AS smrnId FROM `fin_inv_proc_supplier_SHMRN` a  WHERE a.id IS NOT NULL ORDER BY a.id DESC");
                                                            // }
                                                            // while ($res = mysqli_fetch_object($supquery)) {
                                                            //     $smrnId = $res->smrnId;
                                                            ?>
                                                                <!--<option value="<?php echo $smrnId; ?>"><?php echo $smrnId ?></option>-->
                                                            <?php //} ?>
                                                <!--        </select>-->
                                                <!--    </div>-->
                                                <!--</div>-->
                                                
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="inv_numb" id="inv_numb" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Invoice Number</option>
                                                            <?php
                                                            if (isset($ttype) && $ttype == "shrmns") {
                                                                $supquery = mysqli_query($con, " SELECT  DISTINCT y.inv_no AS invNo  FROM `prj_smrn` x  INNER JOIN `prj_mrn` y ON (x.ref_mrn_id = y.id)  WHERE y.mrn_status = '3'  AND x.smrn_status = '3' AND x.is_supplier_assign_smrn ='0' ORDER BY y.inv_no");
                                                            } else {
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT a.invNo FROM `fin_inv_proc_supplier_SHMRN` a  WHERE a.id IS NOT NULL ORDER BY a.invNo ASC");
                                                            }
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $invno = $res->invNo;
                                                            ?>
                                                                <option value="<?php echo $invno; ?>"><?php echo $invno ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="suplrName" id="suplrName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Supplier Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.supplier_name FROM `prj_supplier` a  WHERE a.id IS NOT NULL ORDER BY a.supplier_name ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $supplier_name = $res->supplier_name;
                                                                $supplier_nameID = $res->id; ?>
                                                                <option value="<?php echo $supplier_nameID; ?>"><?php echo $supplier_name ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="orgName" id="orgName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.organisation FROM `prj_organisation` a  WHERE a.id IS NOT NULL ORDER BY a.organisation ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $organisation = $res->organisation;
                                                                $organisationId = $res->id; ?>
                                                                <option value="<?php echo $organisationId; ?>"><?php echo $organisation ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="prjName" id="prjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.pname FROM `prj_project` a  WHERE a.id IS NOT NULL ORDER BY a.pname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $pname = $res->pname;
                                                                $pnameId = $res->id; ?>
                                                                <option value="<?php echo $pnameId; ?>"><?php echo $pname ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="spjName" id="spjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Sub-Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.spname FROM `prj_subproject` a  WHERE a.id IS NOT NULL ORDER BY a.spname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $spname = $res->spname;
                                                                $spnameId = $res->id; ?>
                                                                <option value="<?php echo $spnameId; ?>"><?php echo $spname ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="empName" id="empName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Created By</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.fullname FROM `mstr_emp` a  WHERE a.id IS NOT NULL ORDER BY a.fullname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $fullname = $res->fullname;
                                                                $fullnameId = $res->id; ?>
                                                                <option value="<?php echo $fullnameId; ?>"><?php echo $fullname ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php
                                                if (!isset($ttype) && $ttype != "shrmns") { ?>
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
                                                <? }else { ?>
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                        <div class="form-group mb-1">
                                                            <select name="PoNoStr" id="PoNoStr" class="form-control select2" onChange="load_data('', 0, '1')">
                                                                <option value=""> PO No </option>
                                                                <?php
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT po_no FROM `prj_po_order` ORDER BY po_no ASC");
                                                                while ($res = mysqli_fetch_object($supquery)) {
                                                                    $po_no = $res->po_no; ?>
                                                                    <option value="<?php echo $po_no; ?>"><?php echo $po_no ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <? } ?>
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
                                                                <option value="10">10</option>
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="100">100</option>
                                                                <option value="200">200</option>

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
                                                <!--<th id="SMRN" class="text-center fw-bold">SMRN No.</th>-->
                                                <th id="Invoice" class="text-center fw-bold">Invoice No.</th>
                                                <th id="POno" class="text-center fw-bold">PO No.</th>
                                                <th id="InvoiceDt" class="text-center fw-bold">Invoice Date.</th>
                                                <th id="DispatchDt" class="text-center fw-bold">Dispatch Date.</th>
                                                <th id="Supplier" class="text-center fw-bold">Supplier Name</th>
                                                <th id="Organisation" class="text-center fw-bold">Organisation Name</th>
                                                <th id="Project" class="text-center fw-bold">Project Name</th>
                                                <th id="Subprj" class="text-center fw-bold">Sub-Project Name</th>
                                                <th id="CreatedBy" class="text-center fw-bold">Created By</th>
                                                <th id="CreatedOn" class="text-center fw-bold">Created On</th>
                                                <th id="Status" class="text-center fw-bold">Status</th>
                                                <th id="StatusDtls" class="text-center fw-bold">Status Details</th>
                                                <th id="" class="text-center fw-bold" style="width: 150px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($ttype) && $ttype == "shrmns") {
                                                $query = "SELECT x.id AS smrnId, x.created_by, x.created_on, x.ref_mrn_id AS parentMRNid, x.is_supplier_assign_smrn AS ChildSupAssign, e.supplier_name, y.suplr_name_id, y.inv_no, y.is_supplier_assign AS ParentSupAssign, z.dispatch_date, z.invc_dte, z.org_name_id, z.prj_id, z.sp_id, a.organisation AS orgName, b.pname AS projectName, c.spname AS subProjectName, d.fullname AS createdByName, pp.po_no FROM `prj_smrn` x INNER JOIN `prj_mrn` y ON (x.ref_mrn_id = y.id) INNER JOIN `prj_dispatch` z ON ( y.inv_no = z.inv_no AND y.suplr_name_id = z.suplr_name_id AND y.ordr_dt = z.ordr_dte AND y.godwn_id = z.godwn_id ) INNER JOIN prj_dispatch_initial_po_material pp ON (z.unique_id = pp.unique_id) LEFT JOIN prj_supplier e ON (e.id = y.suplr_name_id) LEFT JOIN `prj_organisation` a ON z.org_name_id = a.id LEFT JOIN `prj_project` b ON z.prj_id = b.id LEFT JOIN `prj_subproject` c ON z.sp_id = c.id LEFT JOIN `mstr_emp` d ON x.created_by = d.id WHERE y.mrn_status = '3' AND x.smrn_status = '3' AND x.is_supplier_assign_smrn = '0' AND y.`is_supplier_assign`='1'";
                                            } else {
                                                $query = "SELECT x.is_tcs,x.po_no, x.tcs_types, x.tcs_prcnt, x.tcs_amount, x.suplr_inv_id,x.smrn_id,x.id, x.invNo,x.suplr_id,x.org_id,x.prj_id,x.sprj_id,x.smrn_dt,x.challan_dt,x.created_by,x.created_dt,x.status,x.stageNo,a.organisation,b.pname,c.spname,d.fullname, e.supplier_name FROM `fin_inv_proc_supplier_SHMRN` x LEFT JOIN prj_organisation a ON (x.org_id = a.id) LEFT JOIN prj_project b ON (x.prj_id = b.id) LEFT JOIN prj_subproject c ON (x.sprj_id = c.id) LEFT JOIN prj_supplier e ON (x.suplr_id = e.id) LEFT JOIN mstr_emp d ON (x.created_by = d.id)  WHERE x.id is NOT NULL ";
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

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLShMRN', window.location.href);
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
        <?php } else if ($ttype == 'rchk') { ?>
            query += " AND  x.status ='3' ";
        <?php } else if ($ttype == 'rj') { ?>
            query += " AND x.status ='6' "
        <?php } else if ($ttype == 'apv') { ?>
            query += " AND x.status ='1' "
        <?php } else if ($ttype == 'hld') { ?>
            query += " AND x.status ='4' "
        <?php }  ?>

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        // var smrnId = $("#smrnId").val();
        var inv_numb = $("#inv_numb").val();
        var org_name = $("#orgName").val();
        var suplrName = $("#suplrName").val();
        var prjName = $("#prjName").val();
        var spjName = $("#spjName").val();
        var empName = $("#empName").val();
        var altbsurch = $("#altbsurch").val();

        var statusF = $("#statusF").length ? $("#statusF").val() : "";
        var PoNoStr = $("#PoNoStr").length ? $("#PoNoStr").val() : "";


        if (fdate !== '' && todate !== '') {
            if (dk != 'shrmns') {
                query += " AND (x.challan_dt BETWEEN '" + fdate + "' AND '" + todate + "')";
            } else if (dk == 'shrmns') {
                query += " AND (z.invc_dte BETWEEN '" + fdate + "' AND '" + todate + "')";
            }
        } else if (fdate !== '') {
            if (dk != 'shrmns') {
                query += " AND x.challan_dt = '" + fdate + "'";
            } else if (dk == 'shrmns') {
                query += " AND z.invc_dte = '" + fdate + "'";
            }
        } else if (todate !== '') {
            if (dk != 'shrmns') {
                query += " AND x.challan_dt = '" + todate + "'";
            } else if (dk == 'shrmns') {
                query += " AND z.invc_dte = '" + todate + "'";
            }
        }
        if (inv_numb != '') {
            if (dk != 'shrmns') {
                query += " AND x.invNo = '" + inv_numb + "'";
            } else if (dk == 'shrmns') {
                query += " AND y.inv_no = '" + inv_numb + "'";
            }
        }
        
        // if (smrnId != '') {
        //     if (dk != 'shrmns') {
        //         query += " AND x.smrn_id = '" + smrnId + "'";
        //     } else if (dk == 'shrmns') {
        //         query += " AND x.id = '" + smrnId + "'";
        //     }
        // }
        
        if (org_name != '') {
            query += " AND a.`id` = " + org_name + "";
        }
        if (suplrName != '') {
            query += " AND e.`id` = '" + suplrName + "'";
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

        if (statusF != '' && dk == 'Alldata') {
            if (statusF == 0) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + statusF + "'";
            }
        }
        if (PoNoStr != '' && dk == 'shrmns') {
            query += " AND pp.po_no = '" + PoNoStr + "'";
        }


        if (altbsurch != "") {
            query += " AND (";

            if (dk != 'shrmns') {
                query += "  x.invNo LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.challan_dt, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.smrn_dt, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                    " OR e.supplier_name LIKE '%" + altbsurch + "%' " +
                    " OR a.organisation LIKE '%" + altbsurch + "%' " +
                    " OR b.pname LIKE '%" + altbsurch + "%' " +
                    " OR x.po_no LIKE '%" + altbsurch + "%' " +
                    " OR x.smrn_id LIKE '%" + altbsurch + "%' " +
                    " OR c.spname LIKE '%" + altbsurch + "%' " +
                    " OR d.fullname LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.created_dt, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            } else if (dk == 'shrmns') {
                query += " x.id LIKE '%" + altbsurch + "%' " +
                    " OR y.inv_no LIKE '%" + altbsurch + "%' " +
                    " OR e.supplier_name LIKE '%" + altbsurch + "%' " +
                    " OR a.organisation LIKE '%" + altbsurch + "%' " +
                    " OR b.pname LIKE '%" + altbsurch + "%' " +
                    " OR pp.po_no LIKE '%" + altbsurch + "%' " +
                    " OR c.spname LIKE '%" + altbsurch + "%' " +
                    " OR d.fullname LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(z.invc_dte, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(z.dispatch_date, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                    " OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%" + altbsurch + "%' ";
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
        }
        
        // else if (field == 'SMRN' && dk != 'shrmns') {
        //     query += " ORDER BY x.smrn_id ";
        // } else if (field == 'SMRN' && dk == 'shrmns') {
        //     query += " ORDER BY x.id ";
        // }
        
        else if (field == 'Invoice' && dk != 'shrmns') {
            query += " ORDER BY x.invNo ";
        }  else if (field == 'Invoice' && dk == 'shrmns') {
            query += " ORDER BY y.inv_no ";
        }
        
        else if (field == 'POno' && dk != 'shrmns') {
            query += " ORDER BY x.po_no ";
        } else if (field == 'POno' && dk == 'shrmns') {
            query += " ORDER BY pp.po_no ";
        }
        
        else if (field == 'InvoiceDt' && dk != 'shrmns') {
            query += " ORDER BY x.challan_dt ";
        } else if (field == 'InvoiceDt' && dk == 'shrmns') {
            query += " ORDER BY z.invc_dte ";
        }
        
        else if (field == 'DispatchDt' && dk != 'shrmns') {
            query += " ORDER BY x.smrn_dt ";
        } else if (field == 'DispatchDt' && dk == 'shrmns') {
            query += " ORDER BY z.dispatch_date ";
        }
        
        else if (field == 'Supplier') {
            query += " ORDER BY e.supplier_name ";
        } else if (field == 'Organisation') {
            query += " ORDER BY a.organisation ";
        } else if (field == 'Project') {
            query += " ORDER BY b.pname ";
        } else if (field == 'Subprj') {
            query += " ORDER BY c.spname ";
        } else if (field == 'CreatedBy') {
            query += " ORDER BY d.fullname ";
        }
        else if (field == 'CreatedOn' && dk != 'shrmns') {
            query += " ORDER BY x.created_dt ";
        } else if (field == 'CreatedOn' && dk == 'shrmns') {
            query += " ORDER BY x.created_on ";
        }
        
        else if (field == 'Status' && dk != 'shrmns') {
            query += " ORDER BY x.status ";
        } else if (field == 'Status' && dk == 'shrmns') {
            query += " ORDER BY x.id ";
        }
        
        else if (field == 'StatusDtls' && dk != 'shrmns') {
            query += " ORDER BY x.stageNO ";
        } else if (field == 'StatusDtls' && dk == 'shrmns') {
            query += " ORDER BY x.id ";
        }

        if (dk == 'shrmns') {
            query += " GROUP BY x.id, pp.po_no ";
        }
        query += sortby;
        if (caltype == '99' || caltype == '999') {
            $.ajax({
                url: "shortSupply_suplrExcelDown.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype,
                    pageNam: dk,
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Short Supply Supplier Invoice.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else if (caltype == '88') {
            var url = "shortSupply_suplrPDFDown.php?query=" + encodeURIComponent(query) + "&caltype=" + caltype + "&pageNam=" + dk;
            window.open(url, '_blank'); // Open in new tab
        } else {
            if (dk != 'shrmns') {
                dk = 'Alldata';
            }
            $.ajax({
                url: "ajax_smrnSupInvList.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,

                },
                beforeSend: function() {
                    // $("#loader").show();
                    $("tbody").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);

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
</script>