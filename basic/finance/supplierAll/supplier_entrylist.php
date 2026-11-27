<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../dbFun.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php';

$db = new Dbfun($con);

//======================================================================================
# Module Name: Finance Module
# Page Name: Supplier Entry List. 
# About Page: This page is used for All payment request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 20-09-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): Supplier_entry_ajax.php
# Database Tables: 
//======================================================================================

$empids = $_SESSION['ERP_SESS_ID'];

$edt = date('Y-m-d');

// Code by Sreedhar Modified code for new formated supplier invooice generation 
$sql = mysqli_query($con, "SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='10' UNION (SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='10')");  // This query for the only Department  type == 10

$sql2 = mysqli_query($con, "SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep, z.dept_name,u.lname,u.loc_type FROM hr_employee_service_register x, mstr_emp y , hr_department z, hr_location u WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND z.id = x.department_id AND x.department_id='6' AND u.id= x.location_id AND u.loc_type='office' UNION (SELECT y.id as ref_id, y.fullname as emp_name ,x.department_id as dep, z.dept_name,u.lname,u.loc_type FROM hr_employee_service_register x, mstr_emp y , hr_department z , hr_location u WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND u.id= x.location_id AND y.status='1' AND z.id = x.department_id AND x.department_id='6' AND u.loc_type='office') "); // This query for the only Department  type == 6 with office employee
$fin_ids = array();
if (mysqli_num_rows($sql) > 0) {
    while ($row = mysqli_fetch_assoc($sql)) {
        $ref_id = $row['ref_id'];
        $emp_name = $row['emp_name'];
        if ($ref_id == 0) {
            $fin_ids[] = $emp_name;
        } else {
            $fin_ids[] = $ref_id;
        }
    }
}
if (mysqli_num_rows($sql2) > 0) {
    while ($row = mysqli_fetch_assoc($sql2)) {
        $ref_id = $row['ref_id'];
        $emp_name = $row['emp_name'];
        if ($ref_id == 0) {
            $fin_ids[] = $emp_name;
        } else {
            $fin_ids[] = $ref_id;
        }
    }
}
$fin_ids[] = 853;
$fin_ids[] = 776;
$fin_ids[] = 769;
$fin_ids[] = 948;
$fin_ids[] = 564;
$fin_ids[] = 664;  //Sreedhar for testing excess
$fin_ids[] = 272;  //Amit Amit Baral added 27-07-2024 by  
$fin_ids[] = 320;  //Pritiranjan added 27-07-2024 by  
$fin_ids[] = 544;  //Soudamini added 27-07-2024 by  

//print_r($fin_ids);


// end of tthe code by sreedhar or new formated supplier invoice generated
?>
<?php $ttype = $_GET['tab_type']; ?>
<title>Supplier Voucher Entry: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    /* #sre_id th,
                #sre_id td {
                    white-space: nowrap;
                } */
    #sre_id th.sorting:after,
    #sre_id th.sorting.asc:after,
    #sre_id th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    #sre_id th.sorting:after {
        content: "\f0dc";
    }

    #sre_id th.sorting.asc:after {
        content: "\f0de";

    }

    #sre_id th.sorting.desc:after {
        content: "\f0dd";

    }

    #sre_id th.actv,
    #sre_id td.actv {
        display: table-cell;
        white-space: nowrap;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }
    .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
        vertical-align:middle !important;
    }
</style>


<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center "> SUPPLIER INVOICES</h4>

            </div>
        </div>
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">

                    <div class="panel-heading clearfix p-0" style="background-color: #ffefef;border-color: #cacaca;">
                        <?php if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                            $bgc = '#007BFF';
                            $tc = 'white';
                            $atv = 'active';
                        } else {
                            $bgc = 'white';
                            $tc = '#007BFF';
                            $atv = "";
                        } ?>
                        <?php if ((isset($_GET['tab_type'])) && $_GET['tab_type'] == "pending") {
                            $pgc = '#ffcc09';
                            $ptc = 'black';
                            $patv = 'active';
                        } else {
                            $pgc = 'white';
                            $ptc = '#ffcc09';
                            $patv = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                            $abgc = '#28A745';
                            $atc = 'white';
                            $eatv = 'active';
                        } else {
                            $abgc = 'white';
                            $atc = '#28A745';
                            $eatv = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "reject") {
                            $rbgc = '#DC3545';
                            $ratc = 'white';
                            $ratv = 'active';
                        } else {
                            $rbgc = 'white';
                            $ratc = '#DC3545';
                            $ratv = "";
                        } ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <a href="supplier_entrylist.php?tab_type=pending" style="border: 1px solid #ffcc09; background-color: <?php echo $pgc; ?>; color: <?php echo $ptc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $patv; ?>">Pending <span class="badge badge-pill badge-primary sriTotCntp"></span> </a>
                            <a href="supplier_entrylist.php?tab_type=reject" style="border: 1px solid #DC3545; background-color: <?php echo $rbgc; ?>; color: <?php echo $ratc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $ratv; ?>">Rechecked <span class="badge badge-pill badge-primary sriTotCntr"></span> </a>
                            <a href="supplier_entrylist.php?tab_type=apprv" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>">Completed <span class="badge badge-pill badge-primary sriTotCntc"></span> </a>
                            <a href="supplier_entrylist.php" style="border: 1px solid #007BFF; background-color:<?php echo $bgc ?> ; color: <?php echo $tc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">All Report <span class="badge badge-pill badge-primary sriTotCnta"></span></a>
                        </div>


                    </div>

                    <div class="panel-heading clearfix" style="background-color: #fff9f9;">
                        <div class="form-row">
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="form-group">
                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="form-group">
                                        <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="sup_name" id="sup_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Select Supplier</option>
                                        <?php
                                        $supquery = mysqli_query($con, "SELECT DISTINCT b.id,b.supplier_name FROM  prj_supplier b  WHERE b.sup_status='1' ORDER BY b.id DESC");
                                        while ($res = mysqli_fetch_object($supquery)) {
                                            $suplr_name_id = $res->id;
                                            $supplier_name = $res->supplier_name;
                                        ?>
                                            <option value="<?php echo $suplr_name_id; ?>"><?php echo $supplier_name ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Select Organisation</option>

                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Invoice Number</option>
                                        <?php if (!(isset($_GET['tab_type'])) || ($_GET['tab_type'] == "apprv") || ($_GET['tab_type'] == "reject")) {
                                            $fetchdept = mysqli_query($con, "SELECT DISTINCT challan_no as inv_no FROM `fin_inv_proc_supplier` ");
                                        } else {
                                            $fetchdept = mysqli_query($con, "SELECT x.inv_no FROM prj_mrn x where x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' ");
                                        }

                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {

                                            $prnums =  $fetchdeptrs->inv_no;


                                        ?>
                                            <option value="<?php echo $prnums; ?>"><?php echo $prnums; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <?php if ($ttype != 'pending') { ?>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="tot_Amount" id="tot_Amount" class="form-control select2" onChange="load_data('', 0)">
                                            <option value="">Invoice Amount</option>
                                            <?php
                                            $fetchdept = mysqli_query($con, "SELECT DISTINCT billed_tot FROM `fin_inv_proc_supplier_tcs` ORDER BY `fin_inv_proc_supplier_tcs`.`billed_tot` ASC  ");
                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                $totAmount =  $fetchdeptrs->billed_tot;
                                            ?>
                                                <option value="<?php echo $totAmount; ?>"><?php echo $totAmount; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="po_number" id="po_number" class="form-control select2" onChange="load_data('', 0)">
                                            <option value="">PO Numbers</option>
                                            <?php
                                            $fetchdept = mysqli_query($con, "SELECT DISTINCT po_no FROM `fin_inv_proc_supplier` ORDER BY `fin_inv_proc_supplier`.`po_no` ASC  ");
                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                $po_no =  $fetchdeptrs->po_no;
                                            ?>
                                                <option value="<?php echo $po_no; ?>"><?php echo $po_no; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="status" id="status" class="form-control select2" <?php if (isset($_GET['tab_type'])) {
                                                                                                            echo 'disabled';
                                                                                                        } ?> onChange="load_data('', 0)">
                                            <option value="">Approval Status</option>
                                            <option value="2">Approve Pending</option>
                                            <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                    echo 'selected';
                                                                } ?>>Approved</option>
                                            <option value="3" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'reject') {
                                                                    echo 'selected';
                                                                } ?>>Reject</option>
                                        </select>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group input-group ">
                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3 mt-1">
                                <div class="num_rows">
                                    <!--Show Numbers Of Rows -->
                                    <select class="form-control" name="state" id="maxRows" onChange="load_data(1,'')">
                                        <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                echo "selected";
                                                            } ?>>10</option>
                                        <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                echo "selected";
                                                            } ?>>25</option>
                                        <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                echo "selected";
                                                            } ?>>50</option>
                                        <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                echo "selected";
                                                            } ?>>100</option>
                                        <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                echo "selected";
                                                            } ?>>200</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                    <div class="text-center">
                                        <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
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
                                <?php if ($ttype == 'pending') { ?>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" onclick="excel('99')">
                                                <i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <?php if ($ttype != 'pending') { ?>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 panel-title pull-right p-0">
                                    <div class="list_icon text-right mr-1">
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" onclick="excel('99')">
                                            <i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" onclick="excel('909')">
                                            <i class="fa-solid fa-file-excel fa-lg" style="color: red;"></i></a>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>

                    <!-- /.panel-heading -->
                    <div class="panel-body p-1">
                        <div class="table-responsive custom-scrollbar" style="max-height:539px;">
                            <table class="table table-striped table-bordered table-hover w-100" id='sre_id' style="overflow-x:auto;">
                                <thead style="background-color: antiquewhite; position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th id="qid">#</th>
                                        <th id="supplier" class="text-center">Supplier</th>
                                        <th id="rNumber" class="text-center pi ">Invoice Number</th>
                                        <?php if ($ttype != 'pending') { ?>
                                            <th id="pnumber" class="text-center pnumber ">PO Number</th>
                                        <?php } ?>
                                        <th id="rDate" class="text-center invoicenum ">Invoice Date</th>
                                        <th id="org" class="text-center piinvoicedate ">Organisation</th>
                                        <th id="Disptch" class="text-center status ">Dispatch Date</th>
                                        <?php if ($ttype != 'pending') { ?>
                                            <th id="tAmount" class="text-center status ">Total Amount</th>
                                        <?php } ?>
                                        <th id="status" class="text-center operations ">Status</th>
                                        <?php if ($ttype != 'pending') {
                                            echo '<th id="dStatus" class="text-center viewp ">Status Details</th>';
                                            echo '<th id="flpd" class="text-center viewp ">Final Approve Dt.</th>';
                                        } ?>
                                        <th id="oper">Operations</th>
                                    </tr>
                                </thead>

                                <?php
                                $_GET['tab_type'];

                                ?>
                                <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) {
                                    $avq = $result1 = "SELECT u.billed_tot,x.*, b.organisation,z.supplier_name FROM fin_inv_proc_supplier x LEFT JOIN fin_inv_proc_supplier_tcs u ON(u.sup_id = x.id) LEFT JOIN prj_organisation b ON (x.org_id=b.id ) LEFT JOIN prj_supplier z ON (x.suplr_id = z.id) WHERE x.apv_status=1 ";
                                } else if (!(isset($_GET['tab_type']))) {
                                    $aq = $result1 = "SELECT u.billed_tot,x.*, b.organisation,z.supplier_name FROM fin_inv_proc_supplier x LEFT JOIN fin_inv_proc_supplier_tcs u ON(u.sup_id = x.id) LEFT JOIN prj_organisation b ON (x.org_id=b.id ) LEFT JOIN prj_supplier z ON (x.suplr_id = z.id) WHERE x.apv_status IS NOT NULL ";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) {
                                    $rjq = $result1 = "SELECT w.billed_tot, d.status,d.apv_status,d.id as pid,d.po_no, d.created_by as creator,x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, a.org_name_id as orgnstn, a.bill_addrss_id as billaddr,c.organisation FROM prj_mrn x LEFT JOIN fin_inv_proc_supplier d ON (x.id= d.mrnid) LEFT JOIN fin_inv_proc_supplier_tcs w ON(w.sup_id =d.id) LEFT JOIN prj_inventory y ON (x.godwn_id=y.id) LEFT JOIN prj_supplier z ON (x.suplr_name_id = z.id) LEFT JOIN prj_dispatch a ON (x.inv_no = a.inv_no AND x.godwn_id = a.godwn_id) LEFT JOIN prj_organisation c ON (a.org_name_id=c.id) WHERE (d.apv_status=3) AND a.status='1'  ";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'pending')) {
                                    $pnq = $result1 = "SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, a.org_name_id as orgnstn, a.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND x.suplr_name_id = a.suplr_name_id AND x.ordr_dt = a.ordr_dte AND x.godwn_id = a.godwn_id AND a.org_name_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND a.status='1' AND x.status = '1' ";
                                } ?>

                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                        <div class="col-lg-12" id="rows_count" style="margin-top:10px"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!--panel panel-default-->
            </div>
            <!--col-lg-12 col-md-12 -->
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
    // Table column filter dynamic             
    $(document).ready(function() {

        //GET ALL COLUMN NAMES
        let th = $('#sre_id th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
                if (status) {
                    $('#sre_id td, #sre_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#sre_id td, #sre_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#sre_id td, #sre_id th').toggle(status);
            } else {
                $('#sre_id td:nth-child(' + (th.indexOf(value) + 1) + '), #sre_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);

    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
    if (ttype == "") {
        ttype = 'all'
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLsSupinv', window.location.href);
    }

    function clearForm() {
        // document.getElementById("fdate").value = "";
        // document.getElementById("todate").value = "";
        // document.getElementById("sup_name").selectedIndex = 0;
        // document.getElementById("sup_name").dispatchEvent(new Event('change'));
        // document.getElementById("org_name").selectedIndex = 0;
        // document.getElementById("org_name").dispatchEvent(new Event('change'));
        // document.getElementById("r_number").selectedIndex = 0;
        // document.getElementById("r_number").dispatchEvent(new Event('change'));
        // document.getElementById("tot_Amount").selectedIndex = 0;
        // document.getElementById("tot_Amount").dispatchEvent(new Event('change'));
        // document.getElementById("po_number").selectedIndex = 0;
        // document.getElementById("po_number").dispatchEvent(new Event('change'));
        // document.getElementById("status").selectedIndex = 0;
        // document.getElementById("status").dispatchEvent(new Event('change'));
        // document.getElementById("altbsurch").value = "";
        // load_data('', 0);
        // var ttype = <?php //echo json_encode($ttype); 
                        ?>;
        // statusfun(ttype);

        // #Sreedhar I have did this for the Call pagination with resenting all selected filed reseting wihout website Reload but curnetly thiss need to update more so i have did comment  on  09-01-2025


        window.location.reload();
    }

    function statusfun(sri) {
        if (sri === 'apprv') {
            document.getElementById("status").selectedIndex = 1;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (sri === 'reject') {
            document.getElementById("status").selectedIndex = 2;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (sri === '') {
            document.getElementById("status").selectedIndex = 0;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#sre_id td, #sre_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        <?php if ($ttype == 'apprv') { ?>
            var pgNm = "av";
        <?php } else if ($ttype == 'reject') { ?>
            var pgNm = "rt";
        <?php } else if ($ttype == 'pending') { ?>
            var pgNm = "png"
        <?php } else { ?>
            var pgNm = "al"
        <?php } ?>

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();

        var tdt = $('#todate').val();
        var sup_name = $('#sup_name').val();
        var org_name = $('#org_name').val();
        var r_number = $('#r_number').val();
        var altbsurch = $('#altbsurch').val();
        var tot_Amount = $('#tot_Amount').val();
        var status = $('#status').val();
        var po_number = $('#po_number').val();

        if (ttype == 'pending') {
            if (fdt != '' && tdt != '') {
                query += " AND `a`.`invc_dte` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `a`.`invc_dte` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `a`.`invc_dte` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_name_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND c.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`inv_no` LIKE '" + r_number + "'";
            }

            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`mrn_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`invc_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR c.organisation LIKE '%" + altbsurch + "%' OR x.`inv_no` LIKE '%" + altbsurch + "%' )";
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
                sortby = "ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`inv_no` ";
            }
            if (field == 'rDate') {
                query += " ORDER BY `a`.`invc_dte` ";
            }
            if (field == 'org') {
                query += "   ORDER BY `c`.`organisation`  ";
            }
            if (field == 'Disptch') {
                query += "    ORDER BY `x`.`mrn_dte`   ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'reject') {
            if (fdt != '' && tdt != '') {
                query += " AND `a`.`invc_dte` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `a`.`invc_dte` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `a`.`invc_dte` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_name_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND c.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`inv_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND w.billed_tot ='" + tot_Amount + "'";
            }
            if (po_number != '') {
                query += " AND d.po_no ='" + po_number + "'";
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`mrn_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`invc_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR c.organisation LIKE '%" + altbsurch + "%' OR x.`inv_no` LIKE '%" + altbsurch + "%' OR w.billed_tot LIKE '%" + altbsurch + " OR d.po_no LIKE '%" + altbsurch + "%' )";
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
                sortby = "ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += "    ORDER BY `x`.`inv_no`  ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `d`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `a`.`invc_dte` ";
            }
            if (field == 'org') {
                query += " ORDER BY `c`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`mrn_dte` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'apprv') {
            // alert('approv')
            if (fdt != '' && tdt != '') {
                query += " AND `x`.`challan_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `x`.`challan_dt` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `x`.`challan_dt` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND b.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`challan_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND u.`billed_tot` = '" + tot_Amount + "'";
            }
            if (po_number != '') {
                query += " AND x.`po_no` = '" + po_number + "'";
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`dispatch_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`challan_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.organisation LIKE '%" + altbsurch + "%' OR x.`challan_no` LIKE '%" + altbsurch + "%' OR u.`billed_tot` LIKE '%" + altbsurch + "%' OR x.po_no LIKE '%" + altbsurch + "%' )";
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
                sortby = " ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`challan_no` ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `x`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `x`.`challan_dt` ";
            }
            if (field == 'org') {
                query += "  ORDER BY `b`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`dispatch_dt` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'all') {

            if (fdt != '' && tdt != '') {
                query += " AND `x`.`challan_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `x`.`challan_dt` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `x`.`challan_dt` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND b.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`challan_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND u.`billed_tot` = '" + tot_Amount + "'";
            }
            if (po_number != '') {
                query += " AND x.`po_no` = '" + po_number + "'";
            }
            if (status != '') {
                if (status == 2) {
                    query += " AND (x.`apv_status` LIKE '" + status + "' OR x.`apv_status` LIKE '0')";
                } else {
                    query += " AND x.`apv_status` LIKE '" + status + "'";
                }
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`dispatch_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`challan_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.organisation LIKE '%" + altbsurch + "%' OR x.`challan_no` LIKE '%" + altbsurch + "%' OR u.`billed_tot` LIKE '%" + altbsurch + "%' OR x.`po_no` LIKE '%" + altbsurch + "%')";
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
                sortby = " ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`challan_no` ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `x`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `x`.`challan_dt` ";
            }
            if (field == 'org') {
                query += "  ORDER BY `b`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`dispatch_dt` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        query += sortby;
        var avq = "SELECT x.*, b.organisation,z.supplier_name FROM fin_inv_proc_supplier x LEFT JOIN prj_organisation b ON (x.org_id=b.id ) LEFT JOIN prj_supplier z ON (x.suplr_id = z.id) WHERE x.apv_status=1";
        var aq = "SELECT x.*, b.organisation,z.supplier_name FROM fin_inv_proc_supplier x LEFT JOIN prj_organisation b ON (x.org_id=b.id ) LEFT JOIN prj_supplier z ON (x.suplr_id = z.id) WHERE x.apv_status IS NOT NULL";
        var rjq = "SELECT d.status,d.apv_status,d.id as pid,x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, a.org_name_id as orgnstn, a.bill_addrss_id as billaddr,c.organisation FROM prj_mrn x LEFT JOIN fin_inv_proc_supplier d ON (x.id= d.mrnid) LEFT JOIN prj_inventory y ON (x.godwn_id=y.id) LEFT JOIN prj_supplier z ON (x.suplr_name_id = z.id) LEFT JOIN prj_dispatch a ON (x.inv_no = a.inv_no AND x.godwn_id = a.godwn_id) LEFT JOIN prj_organisation c ON (a.org_name_id=c.id) WHERE (d.apv_status=3)  AND x.status='1'";
        var pnq = "SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, a.org_name_id as orgnstn, a.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND x.suplr_name_id = a.suplr_name_id AND x.ordr_dt = a.ordr_dte AND x.godwn_id = a.godwn_id AND a.org_name_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND a.status='1' AND x.status = '1' ";

        $.ajax({
            url: "get_supinvoice_data_entry.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                avq: avq,
                aq: aq,
                rjq: rjq,
                pnq: pnq
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('.sriTotCntp').html(obj['sri_cntp']);
                $('.sriTotCntr').html(obj['sri_cntr']);
                $('.sriTotCntc').html(obj['sri_cntc']);
                $('.sriTotCnta').html(obj['sri_cnta']);
            }
        })
    }


    function excel(ExcelType) {
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var sup_name = $('#sup_name').val();
        var org_name = $('#org_name').val();
        var r_number = $('#r_number').val();
        var altbsurch = $('#altbsurch').val();
        var tot_Amount = $('#tot_Amount').val();
        var po_number = $('#po_number').val();
        var status = $('#status').val();
        if (ttype == 'pending') {
            if (fdt != '' && tdt != '') {
                query += " AND `a`.`invc_dte` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `a`.`invc_dte` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `a`.`invc_dte` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_name_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND c.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`inv_no` LIKE '" + r_number + "'";
            }

            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`mrn_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`invc_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR c.organisation LIKE '%" + altbsurch + "%' OR x.`inv_no` LIKE '%" + altbsurch + "%'  )";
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
                sortby = "ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`inv_no` ";
            }
            if (field == 'rDate') {
                query += " ORDER BY `a`.`invc_dte` ";
            }
            if (field == 'org') {
                query += "   ORDER BY `c`.`organisation`  ";
            }
            if (field == 'Disptch') {
                query += "    ORDER BY `x`.`mrn_dte`   ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'reject') {
            if (fdt != '' && tdt != '') {
                query += " AND `a`.`invc_dte` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `a`.`invc_dte` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `a`.`invc_dte` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_name_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND c.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`inv_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND w.billed_tot LIKE '" + tot_Amount + "'";
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`mrn_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`invc_dte`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR c.organisation LIKE '%" + altbsurch + "%' OR x.`inv_no` LIKE '%" + altbsurch + "%' )";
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
                sortby = "ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += "    ORDER BY `x`.`inv_no`  ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `d`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `a`.`invc_dte` ";
            }
            if (field == 'org') {
                query += " ORDER BY `c`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`mrn_dte` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'apprv') {
            // alert('approv')
            if (fdt != '' && tdt != '') {
                query += " AND `x`.`challan_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `x`.`challan_dt` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `x`.`challan_dt` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND b.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`challan_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND u.`billed_tot` = '" + tot_Amount + "'";
            }
            if (po_number != '') {
                query += " AND x.`po_no` = '" + po_number + "'";
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`dispatch_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`challan_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.organisation LIKE '%" + altbsurch + "%' OR x.`challan_no` LIKE '%" + altbsurch + "%' OR u.`billed_tot` LIKE '%" + altbsurch + "%' OR x.`po_no` LIKE '%" + altbsurch + "%')";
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
                sortby = " ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`challan_no` ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `x`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `x`.`challan_dt` ";
            }
            if (field == 'org') {
                query += "  ORDER BY `b`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`dispatch_dt` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        if (ttype == 'all') {
            // alert('approv')
            if (fdt != '' && tdt != '') {
                query += " AND `x`.`challan_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND `x`.`challan_dt` = '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND `x`.`challan_dt` = '" + tdt + "' ";
            }
            if (sup_name != '') {
                query += " AND x.`suplr_id` ='" + sup_name + "' ";
            }
            if (org_name != '') {
                query += " AND b.`id`='" + org_name + "' ";
            }
            if (r_number != '') {
                query += " AND x.`challan_no` LIKE '" + r_number + "'";
            }
            if (tot_Amount != '') {
                query += " AND u.`billed_tot` = '" + tot_Amount + "'";
            }
            if (po_number != '') {
                query += " AND x.`po_no` = '" + po_number + "'";
            }
            if (status != '') {
                query += " AND x.`apv_status` LIKE '" + status + "'";
            }
            if (altbsurch != '') {
                query += " AND (DATE_FORMAT(x.`dispatch_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.supplier_name LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`challan_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.organisation LIKE '%" + altbsurch + "%' OR x.`challan_no` LIKE '%" + altbsurch + "%' OR u.`billed_tot` LIKE '%" + altbsurch + "%' OR x.`po_no` LIKE '%" + altbsurch + "%')";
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
                sortby = " ORDER BY `x`.`id` DESC ";
            }

            if (field == 'supplier') {
                query += "  ORDER BY `z`.`supplier_name` ";
            }
            if (field == 'rNumber') {
                query += " ORDER BY `x`.`challan_no` ";
            }
            if (field == 'pnumber') {
                query += "    ORDER BY `x`.`po_no`  ";
            }
            if (field == 'rDate') {
                query += "  ORDER BY `x`.`challan_dt` ";
            }
            if (field == 'org') {
                query += "  ORDER BY `b`.`organisation` ";
            }
            if (field == 'Disptch') {
                query += "  ORDER BY `x`.`dispatch_dt` ";
            }
            if (field == 'oper') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'dStatus') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'status') {
                query += " ORDER BY `x`.`id` ";
            }
            if (field == 'qid') {
                query += " ORDER BY `x`.`id` ";
            }
        }
        query += sortby;
        //alert(query)
        //alert(ttype)
        $.ajax({
            url: "exl_dwn_supinv.php",
            method: "POST",
            data: {
                query: query,
                pageName: ttype,
                downldType: ExcelType
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: "application/vnd.ms-excel"
                });
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement("a");
                a.href = url;
                a.download = "supplier_invoice_list.xls";
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
            },
            error: function(xhr, status, error) {}

        })
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        // alert('dkd');
        load_data('', 0);
        $('#sre_id th').addClass('sorting');
    });
    $('#sre_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#sre_id th').removeClass('desc');
            $('#sre_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#sre_id th').removeClass('desc');
            $('#sre_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data(1, 0);
    });
</script>