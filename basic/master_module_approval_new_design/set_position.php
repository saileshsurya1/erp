<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
// include('mng_function.php');

// if (isset($_GET['id'])) // Status query
// {
//     $id = $_GET['id'];
//     $cust_status = $_GET['cust_status'];
//     $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
//     $delsql = mysqli_query($con, $del);
// }

// $sessionid = $_SESSION['ERP_SESS_ID'];
// $maintable = "fin_customers";
// $histrytable = "fin_customers_history_details";
// $status = "cust_status";
// $stage = "stage_no";master_module_approval
// $created_by = "created_by";
// $url = "master_fin/customer/mngcustomer.php";
// $menuid = getMenuById($con, $url);
// $sub_prjvar='';
// $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable);
// if ($pending_count[0] > 0) {
//     $pcount = $pending_count[0];
// } else {
//     $pcount = 0;
// }
?>
<link href="<?php echo SITE_URL; ?>/basic/master_module_approval/css/moduleapproval.css" rel="stylesheet">
<title>Position Listing : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">

                    <!-- Alert on Insert-->
                    <?php if (isset($_GET['existmsg'])) { ?>
                        <script>
                            swal.fire({
                                title: "Saved Successfully",
                                text: "You clicked the button!",
                                icon: "success"
                            });
                        </script>
                    <?php } ?>
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['cust_type'])) && $_GET['cust_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "zonal_head") {
                            $zhtv = 'active';
                        } else $zhtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "dept_head") {
                            $dpatv = 'active';
                        } else $dpatv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "verti_head") {
                            $vrhtv = 'active';
                        } else $vrhtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "prj_mngr") {
                            $prmtv = 'active';
                        } else $prmtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "prj_ichrg") {
                            $prjtv = 'active';
                        } else $prjtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "reprt_auth") {
                            $reptv = 'active';
                        } else $reptv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "seg_mngr") {
                            $segtv = 'active';
                        } else $segtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "fact_mngr") {
                            $factv = 'active';
                        } else $factv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php" >Business Head</a></li>
                                <li class="<?php echo $zhtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=zonal_head" >Zonal Head</a></li>
                                <li class="<?php echo $dpatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=dept_head" >Department Head</a></li>
                                <li class="<?php echo $vrhtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=verti_head" >Vertical Head</a></li>
                                <li class="<?php echo $prmtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=prj_mngr" >Project Manager</a></li>
                                <li class="<?php echo $prjtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=prj_ichrg" >Project Incharge</a></li>
                                <li class="<?php echo $reptv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=reprt_auth" >Reporting Authority</a></li>
                                <li class="<?php echo $segtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=seg_mngr" >segment manager</a></li>
                                <li class="<?php echo $factv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position.php?cust_type=fact_mngr" >factory manager</a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="cust_type" id="cust_type" value="<?php if(isset($_GET['cust_type'])){ echo $_GET['cust_type'];} else {echo 'bsns_head';}   ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Position Listing</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Position Listing Position Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <!-- <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master_module_approval/set_position_add.php" class="btn btn-primary btn-xs fw-bolder">set position head</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">

                                            <?php
                                            if (!isset($_GET['cust_type'])) {
                                            ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="Primary Contact"><b>Select Business Unit:</b></label>
                                                    <div class="form-group">
                                                        <select name="unit_name" id="unit_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Business Unit-- </option>
                                                            <?php
                                                            $bsns_unit = mysqli_query($con, "SELECT id,unit_name FROM module_bsns_unit ");
                                                            while ($getdptj = mysqli_fetch_object($bsns_unit)) {
                                                                echo '<option value="' . $getdptj->id . '">' . $getdptj->unit_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?php if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Company Name"><b>Select Zone:</b></label>
                                                        <select name="zone_name" id="zone_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Zone-- </option>
                                                            <?php
                                                            $zone = mysqli_query($con, "SELECT id,zone_name FROM module_zone ");
                                                            while ($getdptjz = mysqli_fetch_object($zone)) {
                                                                echo '<option value="' . $getdptjz->id . '">' . $getdptjz->zone_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } else if ($_GET['cust_type'] == 'dept_head' || $_GET['cust_type'] == 'verti_head') { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Sub Type"><b>Select Department :</b></label>
                                                        <select name="dept_name" id="dept_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Department-- </option>
                                                            <?php
                                                            $dept = mysqli_query($con, "SELECT id,dept_name FROM `hr_department` ");
                                                            while ($fthplc = mysqli_fetch_object($dept)) {
                                                                echo "<option value='" . $fthplc->id . "'>" . $fthplc->dept_name . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } else if ($_GET['cust_type'] == 'prj_mngr' || $_GET['cust_type'] == 'prj_ichrg' || $_GET['cust_type'] == 'seg_mngr' || $_GET['cust_type'] == 'fact_mngr') { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Work Phone"><b>Select Project :</b></label>
                                                        <select name="pname" id="pname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Project ---</option>
                                                            <?php
                                                            $prj = mysqli_query($con, "SELECT id,pname FROM prj_project ");
                                                            while ($fetch = mysqli_fetch_object($prj)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Work Phone"><b>Select Sub Project :</b></label>
                                                        <select name="spname" id="spname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Sub Project ---</option>
                                                            <?php
                                                            $sub_prj = mysqli_query($con, "SELECT id,spname FROM prj_subproject ");
                                                            while ($fetch = mysqli_fetch_object($sub_prj)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php }  ?>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Select Emoloyee :</b></label>
                                                    <select name="empnm" id="empnm" class="form-control" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Emoloyee ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` ");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstrsearch()">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onkeyup="mstrsearch()"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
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
                                            <div class="col-lg-12 col-md-2 col-sm-2 col-xs-6 mt-2">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive" id="listing_reqtab ">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <?php
                                            if (!isset($_GET['cust_type'])) {
                                            ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Business Unit</th>
                                                    <th>Business Head</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } ?>
                                            <?php if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Zone</th>
                                                    <th>Zonal Head</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'dept_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Department</th>
                                                    <th>Department Head</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'verti_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Department</th>
                                                    <th>Vertical Head</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'prj_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Project</th>
                                                    <th>Sub-Project</th>
                                                    <th>Project Manager</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'prj_ichrg') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Project</th>
                                                    <th>Sub-Project</th>
                                                    <th>Project Incharge</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'reprt_auth') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Department</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'seg_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Segment</th>
                                                    <th>segment manger</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'fact_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th>Sl.NO</th>
                                                    <th>Project</th>
                                                    <th>Sub-Project</th>
                                                    <th>factory manger</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php }  ?>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'bsns_head') {
                                            $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'BH' AND status = '1'  ORDER BY id DESC";
                                            if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'ZH' AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'dept_head') {
                                                $result1 =  "SELECT * FROM `module_set_position` WHERE abbreviation = 'DH' AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'verti_head') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'VH' AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'prj_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'PM'  AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'prj_ichrg') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'PI'  AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'reprt_auth') {
                                                $result1 = "SELECT * FROM `module_set_reporting_auth` WHERE abbreviation = 'RA' AND status = '1'ORDER BY id DESC ";
                                            } else if ($_GET['cust_type'] == 'seg_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'SM' AND status = '1' ORDER BY id DESC";
                                            } else if ($_GET['cust_type'] == 'fact_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'FM' AND status = '1' ORDER BY id DESC";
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
<?php require_once('../new_footer.php'); ?>

<script>
    $(document).ready(function() {

        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 2);
        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 6);
        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 8);
        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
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


    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "setposition";
        var cust_type = $('#cust_type').val();
        if (cust_type == "") {
        var cust_type = 'bsns_head';
        } 
// alert(cust_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        //  var prmcontnm = $('#prmcontnm').val();
        //  var companynm = $('#companynm').val();
        var unit_name = $('#unit_name').val();
        if (cust_type == 'zonal_head') {
            var zone_name = $('#zone_name').val();
            if (zone_name != '') {
                query += " AND position = '" + zone_name + "'";
            }
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
            if (dept_name != '') {
                query += " AND position  ='" + dept_name + "'";
            }
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
            if (pname != '') {
                query += " AND position  ='" + pname + "'";
            }
            if (spname != '') {
                query += " AND position  ='" + spname + "'";
            }
        }
        var empnm = $('#empnm').val();
        var altbsurch = $('#altbsurch').val();
        if (cust_type == 'bsns_head') {
            if (unit_name != '') {
                query += " AND position ='" + unit_name + "' ";
            }
        }
        if (empnm != '') {
            query += " AND head_name  ='" + empnm + "'";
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
         } 
        //  if (field == 'sl_no') {
        //      query += " ORDER BY `id` ";
        //  }
        //  if (field == 'prmry_cntct') {
        //      query += " ORDER BY `x`.`prmcontnm` ";
        //  }
        //  if (field == 'cmpny_name') {
        //      query += " ORDER BY `x`.`companynm`";
        //  }
        //  if (field == 'subtype') {
        //      query += " ORDER BY `x`.`group_subtype`";
        //  }
        //  if (field == 'wrkphone') {
        //      query += " ORDER BY `x`.`workph`";
        //  }
        //  if (field == 'gsttrmnt') {
        //      query += " ORDER BY `x`.`gsttreat`";
        //  }
        //  if (field == 'gstinn') {
        //      query += " ORDER BY `x`.`gstin`";
        //  }
        //  if (field == 'fullnme') {
        //      query += " ORDER BY `x`.`created_by` ";
        //  }
        //  if (field == 'from_date') {
        //      query += " ORDER BY `x`.`created_on` ";
        //  }
        //  if (field == 'stts') {
        //      query += " ORDER BY `x`.`cust_status`";
        //  }
        //  query += sortby;
        $.ajax({
            url: "get_setposition_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                cust_type: cust_type,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                // console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function mstrsearch() {
        var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            table = document.getElementById("pro_id");
            tr = table.getElementsByTagName("tr");

            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                var flag = 0;
                for (j = 0; j < count; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                            flag = 1;
                        } else {
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        } else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        // tabfunction();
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

    function downloadexcel() {
        var tabvalue = sessionStorage.getItem('current_status');
        var cust_type = $('#cust_type').val();
        var sessid = $('#session_id').val();

        if (cust_type == 'bsns_head') {
            var unit_name = $('#unit_name').val();
        }else{
            var unit_name =  "";
        }
        if (cust_type == 'zonal_head') {
            var zone_name = $('#zone_name').val();
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
        }else{
            var zone_name =  "";
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
        }else{
            var pname =  "";
            var spname =  "";
        }
        var empnm = $('#empnm').val();


        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_module_approval/mngposition_excel.php?id=" + tabid + "&cust_type=" + cust_type + "&unit_name=" + unit_name + "&zone_name=" + zone_name + "&dept_name=" + dept_name + "&pname=" + pname + "&spname=" + spname + "&empnm=" + empnm + "&sessid=" + sessid + "&altbsurch=" + altbsurch);
    }

    function downloadexcel_all() {
        // var tabvalue = sessionStorage.getItem('current_status'); 
        var cust_type = $('#cust_type').val();
        var sessid = $('#session_id').val();
        if (cust_type = 'zonal_head') {
            var zone_name = $('#zone_name').val();
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
        }
        var empnm = $('#empnm').val();
        if (cust_type == '') {
            var unit_name = $('#unit_name').val();
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_module_approval/mngposition_all_excel.php?cust_type=" + cust_type + "&unit_name=" + unit_name + "&zone_name=" + zone_name + "&dept_name=" + dept_name + "&pname=" + pname + "&spname=" + spname + "&empnm=" + empnm + "&sessid=" + sessid + "&altbsurch=" + altbsurch);
    }
    $(document).ready(function() {
        $('#unit_name,#zone_name,#dept_name,#pname,#spname,#empnm').select2();
    });

    // function tabfunction(tabid) {
    //   var tabid = tabid;
    //   if (tabid == '0'){
    //     $("#bsns_head").show();
    //   }
    //   if (tabid == '1'){
    //     $("#zonal_head").show();
    //     $("#bsns_head").hide();
    //   }
    //   if (tabid == '2'){
    //     $("#dept_head").show();
    //   }
    //   if (tabid == '3'){
    //     $("#dept_head").show();
    //   }
    //   if (tabid == '4'){
    //     $("#verti_head").show();
    //   }
    //   if (tabid == '5'){
    //     $("#prj_mngr").show();
    //   }
    //   if (tabid == '6'){
    //     $("#prj_ichrg").show();
    //   }
    //   if (tabid == '7'){
    //     $("#reprt_auth").show();
    //   }
    // }
</script>