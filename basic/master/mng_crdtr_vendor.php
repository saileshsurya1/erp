<?php
require_once('../../auth.php');
require_once('../../new_header.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');

if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $vendor_status = $_GET['vendor_status'];
    $by_id = $_SESSION['ERP_SESS_ID'];
    $del = "UPDATE `prj_vendor` SET `vendor_status`='$vendor_status',`vendor_status_by`='$by_id' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "prj_vendor";
$histrytable = "prj_creditor_history_details";
$status = "vendor_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/creditor/mngcreditor.php";
$menuid = getMenuById($con, $url);

//for pending count
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<title>Manage Creditor : Suryam Group</title>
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

    #pro_id th {
        cursor: pointer;
    }

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
        content: "\f0dc";
    }

    #pro_id th.sorting.asc:after {
        content: "\f0de";

    }

    #pro_id th.sorting.desc:after {
        content: "\f0dd";

    }

    #pro_id th.actv,
    #pro_id td.actv {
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

    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <ul class="nav nav-tabs">
                                <li class=""><a href="../creditor/mngcreditor.php" class="btn btn-default btn-md active" style="margin-bottom: 5px;">Supplier</a></li>
                                <li class="active"><a href="../creditor/mng_crdtr_vendor.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Vendor</a></li>
                                <li class=""><a href="../creditor/mng_crdtr_transport.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Transport</a></li>
                                <li class=""><a href="../creditor/mng_crdtr_other.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Others</a></li>
                            </ul>
                        </div>
                        <?php if (!(isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['vendr_type'])) && $_GET['vendr_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo  $atv; ?>"><a href="mng_crdtr_vendor.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, $maintable); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="mng_crdtr_vendor.php?vendr_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkvendorcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mng_crdtr_vendor.php?vendr_type=pending" onclick="tabfunction('0')">pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="mng_crdtr_vendor.php?vendr_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkvendorcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mng_crdtr_vendor.php?vendr_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkvendorholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mng_crdtr_vendor.php?vendr_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkvendorcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="vendr_type" id="vendr_type" value="<?php echo $_GET['vendr_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Manage Creditor</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Manage Creditor Listing Manage Creditor Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel(<?php echo $sessionid; ?>)"></i></a>
                                <a href="add_creditor.php" class="btn btn-primary btn-xs fw-bolder">ADD CREDITOR</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" onChange="load_data('', 0)" />
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                                </div>
                                            </div>
                                            <!-- Primary Contact -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <label for="Primary Contact"><b>Primary Contact:</b></label>
                                                <div class="form-group">
                                                    <select name="contact_name" id="contact_name" class="form-control" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Primary Contact ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`= '1' GROUP BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {

                                                            echo '<option value="' . $fetch->contact_name . '">' . $fetch->contact_name . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Company Name -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="Company Name"><b>Company Name:</b></label>
                                                    <select class="form-control " name="vendor_name" id="vendor_name" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">-- Select Company Name --</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`= '1' GROUP BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->vendor_name . '">' . $fetch->vendor_name . '</option>';
                                                        }

                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Sub-Type -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="Sub Type"><b>Sub Type :</b></label>
                                                    <select class="form-control" name="subtypenm" id="subtypenm" onChange="load_data('', 0)">
                                                        <option value="">--- Select Sub Type---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            $select = '';
                                                            echo "<option value='" . $fetch->id . "'" . $select . ">" . $fetch->subtypenm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Work phone -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="Work Phone"><b>Work Phone :</b></label>
                                                    <select name="vendor_contact" id="vendor_contact" class="form-control" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`= '1' GROUP BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->vendor_contact . '">' . $fetch->vendor_contact . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- GST Treatment -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="gsttreat"><b>GST Treatment :</b></label>
                                                    <select class="form-control" name="gsttreat" id="gsttreat" onChange="load_data('', 0)">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            echo "<option value='" . $fetch->id . "'>" . $fetch->gsttreat . "</option>";
                                                        }
                                                        ?>
                                                        <option value="">--- Select GST Treatment---</option>
                                                        <option value="Registered Business - Regular">Registered Business - Regular</option>
                                                        <option value="Registered Business - Composition">Registered Business - Composition</option>
                                                        <option value="Unregistered Business">Unregistered Business</option>
                                                        <option value="Consumer">Consumer</option>
                                                        <option value="Overseas">Overseas</option>
                                                        <option value="Special Economic Zone">Special Economic Zone</option>
                                                        <option value="Deemed Export">Deemed Export</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Created By -->
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="fullname"><b>Created By :</b></label>
                                                    <select name="fullname" id="fullname" class="form-control" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select name ---</option>
                                                        <?php $result = mysqli_query($con, "SELECT DISTINCT x.created_by AS createBy, m.id, m.fullname FROM prj_vendor as x INNER JOIN mstr_emp as m on x.created_by = m.id");
                                                        while ($fetch = mysqli_fetch_object($result)) { ?>
                                                            <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="mr-3">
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
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr style=" background-color:#ADD8E6;">
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="prmry_cntct">Primary Contact</th>
                                                <th class="text-center" id="cmpny_name">Company Name</th>
                                                <th class="text-center" id="subtype">Sub Type</th>
                                                <th class="text-center" id="wrkphone">Work Phone</th>
                                                <th class="text-center" id="gsttrmnt">GST Treatment</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="crtd_on">Created On</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['vendr_type']) && $_GET['vendr_type'] == 'approve') {
                                                $result1 = "SELECT x.*, y.`subtypenm`, m.fullname as raiser FROM `prj_vendor` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id WHERE x.`vendor_status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['vendr_type'] == 'pending') {
                                                $result1 = "SELECT x.*, y.`subtypenm`, m.fullname as raiser FROM `prj_vendor` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id WHERE x.`vendor_status` = '2' OR x.vendor_status = '0' ";
                                            } else if ($_GET['vendr_type'] == 'reject') {
                                                $result1 = "SELECT x.*, y.`subtypenm`, m.fullname as raiser FROM `prj_vendor` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id WHERE x.`vendor_status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['vendr_type'] == 'hold') {
                                                $result1 = "SELECT x.*, y.`subtypenm`, d.`parent_id`, e.`fullname` as raiser, emp.fullname as approver FROM prj_vendor as x LEFT JOIN prj_creditor_history_details as d on x.id = d.parent_id LEFT JOIN mstr_emp as e ON e.`id` = x.`created_by` LEFT JOIN mstr_emp as emp on emp.`id` = d.`created_by` LEFT JOIN `fin_grouping_subtype` AS y ON x.group_subtype = y.id WHERE x.`vendor_status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                            } else if ($_GET['vendr_type'] == 'recheck') {
                                                $result1 = "SELECT x.*, y.`subtypenm`, m.fullname as raiser FROM `prj_vendor` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id WHERE x.`vendor_status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else {
                                                $result1 = "SELECT x.*, y.`subtypenm`, m.fullname as raiser FROM `prj_vendor` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id WHERE x.`status` = '1'";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                            </div>
                        </div>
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

        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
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
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function clearForm() {
        // Clear date input fields
        document.getElementById("from_date").value = "";
        document.getElementById("to_date").value = "";
        document.getElementById("altbsurch").value = "";

        // Reset select dropdowns to their default value (index 0) and trigger change event
        document.getElementById("fullname").selectedIndex = 0;
        document.getElementById("fullname").dispatchEvent(new Event('change'));

        document.getElementById("contact_name").selectedIndex = 0;
        document.getElementById("contact_name").dispatchEvent(new Event('change'));

        document.getElementById("vendor_name").selectedIndex = 0;
        document.getElementById("vendor_name").dispatchEvent(new Event('change'));

        document.getElementById("subtypenm").selectedIndex = 0;
        document.getElementById("subtypenm").dispatchEvent(new Event('change'));

        document.getElementById("vendor_contact").selectedIndex = 0;
        document.getElementById("vendor_contact").dispatchEvent(new Event('change'));

        document.getElementById("gsttreat").selectedIndex = 0;
        document.getElementById("gsttreat").dispatchEvent(new Event('change'));

        document.getElementById("position").value = "";
        load_data('', 0);

        var vendr_type = <?php echo json_encode($vendr_type); ?>;
        statusfun(vendr_type);
    }

    function statusfun(status_value) {
        if (status_value === 'approve') {
            document.getElementById("status").selectedIndex = 1;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (status_value === 'pending') {
            document.getElementById("status").selectedIndex = 0;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (status_value === 'reject') {
            document.getElementById("status").selectedIndex = 6;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (status_value === 'hold') {
            document.getElementById("status").selectedIndex = 4;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (status_value === 'recheck') {
            document.getElementById("status").selectedIndex = 3;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
    }

    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "mng_crdtr_vendor";
        var vendr_type = $('#vendr_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var contact_name = $('#contact_name').val();
        var vendor_name = $('#vendor_name').val();
        var subtypenm = $('#subtypenm').val();
        var vendor_contact = $('#vendor_contact').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (contact_name != '') {
            query += " AND x.`contact_name` ='" + contact_name + "' ";
        }
        if (vendor_name != '') {
            query += " AND x.`vendor_name` = '" + vendor_name + "'";
        }
        if (subtypenm != '') {
            query += " AND x.`group_subtype`  ='" + subtypenm + "'";
        }
        if (vendor_contact != '') {
            query += " AND x.`vendor_contact`  ='" + vendor_contact + "'";
        }
        if (gsttreat != '') {
            query += " AND x.`gsttreat`  ='" + gsttreat + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            query += " AND x.`vendor_status` ='" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR x.`contact_name` LIKE '%" + altbsurch +
                "%' OR x.`vendor_name` LIKE '%" + altbsurch + "%' OR x.`group_subtype` LIKE '%" + altbsurch +
                "%' OR x.`vendor_contact` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`vendor_status` LIKE '%" + altbsurch + "%' )";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            if (vendr_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (vendr_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'prmry_cntct') {
            query += " ORDER BY `x`.`contact_name` ";
        }
        if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`vendor_name`";
        }
        if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        }
        if (field == 'wrkphone') {
            query += " ORDER BY `x`.`vendor_contact`";
        }
        if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'crtd_on') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`vendor_status`";
        }
        query += sortby;
        $.ajax({
            url: "get_vendor_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                vendr_type: vendr_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {

                var obj = jQuery.parseJSON(data);
                console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var contact_name = $('#contact_name').val();
        var vendor_name = $('#vendor_name').val();
        var subtypenm = $('#subtypenm').val();
        var vendor_contact = $('#vendor_contact').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#vendr_type').val();
        var altbsurch = $('#altbsurch').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
            var tabid = 1;
        } else if (tabvalue == 'pending') {
            var tabid = 0;
        } else if (tabvalue == 'reject') {
            var tabid = 6;
        } else if (tabvalue == 'hold') {
            var tabid = 4;
        } else if (tabvalue == 'recheck') {
            var tabid = 3;
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/creditor/excels/mng_crdtr_vendor_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&contact_name=" + contact_name + "&vendor_name=" + vendor_name + "&subtypenm=" + subtypenm + "&vendor_contact=" + vendor_contact + "&gsttreat=" + gsttreat + "&fullname=" + fullname + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }

    function downloadexcel_all(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var contact_name = $('#contact_name').val();
        var vendor_name = $('#vendor_name').val();
        var subtypenm = $('#subtypenm').val();
        var vendor_contact = $('#vendor_contact').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#vendr_type').val();
        var altbsurch = $('#altbsurch').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
            var tabid = 1;
        } else if (tabvalue == 'pending') {
            var tabid = 0;
        } else if (tabvalue == 'reject') {
            var tabid = 6;
        } else if (tabvalue == 'hold') {
            var tabid = 4;
        } else if (tabvalue == 'recheck') {
            var tabid = 3;
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/creditor/excels/mng_crdtr_vendor_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&contact_name=" + contact_name + "&vendor_name=" + vendor_name + "&subtypenm=" + subtypenm + "&vendor_contact=" + vendor_contact + "&gsttreat=" + gsttreat + "&fullname=" + fullname + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }
    $(document).ready(function() {
        $('#contact_name,#vendor_name,#subtypenm,#vendor_contact,#gsttreat,#fullname').select2();
    });
</script>