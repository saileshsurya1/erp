<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
?>
<?php
    $menulink_url = 'master/manage_location/manage_village/village_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Village All List</title>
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

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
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

    @media (min-width: 320px) and (max-width: 480px) {
        #listing_tableID thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }

        .top-sec {
            margin-top: 30%;
        }
    }
    
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">All Village List</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                            $val_tab_list = $_GET['tab_list'];
                            if ($val_tab_list != '') {
                                if ($val_tab_list == 'pending_tab') $acive_class1 = 'active';
                                else $acive_class1 = '';
                                if ($val_tab_list == 'approval_tab') $acive_class2 = 'active';
                                else $acive_class2 = '';
                                if ($val_tab_list == 'recheck_tab') $acive_class3 = 'active';
                                else $acive_class3 = '';
                                if ($val_tab_list == 'reject_tab') $acive_class4 = 'active';
                                else $acive_class4 = '';
                                if ($val_tab_list == 'hold_tab') $acive_class5 = 'active';
                                else $acive_class5 = '';
                            } else {
                                $acive_class = 'active';
                            }
                            
                            ////-all-///
                            $all_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10'");

                            ///-pending-///        
                            $pend_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' AND x.`status` IN ('0','2')");

                            //-approval-//
                            $apvl_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' AND x.`status` = '1'");

                            ///-rechek-///
                            $rechk_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' AND x.`status` = '3'");

                            /////-reject-///
                            $rejct_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' AND x.`status` = '6'");

                            /////-Hold-///
                            $hold_cunt = mysqli_query($con, "SELECT x.id,x.sid,x.did,x.bid,x.villagename,g.gpname,b.blockname,x.created_on,x.created_by,x.status,x.approval_by,x.stage_no,y.sname,z.distname,m.fullname FROM prj_village x INNER JOIN prj_gpanchayat g ON g.id = x.gid INNER JOIN  prj_block b ON b.id = x.bid INNER JOIN prj_state y ON y.id = x.sid INNER JOIN prj_district z ON z.id = x.did INNER JOIN mstr_emp m ON x.created_by = m.id  WHERE x.status != '10' AND x.`status` = '4'");

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $acive_class ?>">
                                    <a href="village_all_list.php">ALL <span id="all_tab" class="badge badge-light"><?php echo $all_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?php echo $acive_class1 ?>">
                                    <a href="village_all_list.php?tab_list=<?php echo 'pending_tab'; ?>">Pending <span id="pending_tab" class="badge badge-light"><?php echo $pend_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?php echo $acive_class2 ?>">
                                    <a href="village_all_list.php?tab_list=<?php echo 'approval_tab'; ?>">Approved <span id="approval_tab" class="badge badge-light"><?php echo $apvl_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?php echo $acive_class3 ?>">
                                    <a href="village_all_list.php?tab_list=<?php echo 'recheck_tab'; ?>">Recheck <span id="recheck_tab" class="badge badge-light"><?php echo $rechk_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?php echo $acive_class5 ?>">
                                    <a href="village_all_list.php?tab_list=<?php echo 'hold_tab'; ?>">Hold <span id="hold_tab" class="badge badge-light"><?php echo $hold_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?php echo $acive_class4 ?>">
                                    <a href="village_all_list.php?tab_list=<?php echo 'reject_tab'; ?>">Reject <span id="reject_tab" class="badge badge-light"><?php echo $rejct_cunt->num_rows; ?></span></a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>"> <!--menu-->
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span>
                            </div>
                        </div> 
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="from_date" class="form-control" id="from_date" value="" onchange="load_data('',0);" onkeydown="return false;">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="to_date" class="form-control" id="to_date" value="" onchange="load_data('',0);" onkeydown="return false;">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="st_nm" id="st_nm" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getst = mysqli_query($con, "SELECT id,sname FROM prj_state GROUP BY sname");
                                                echo "<option value='' >--Select State Name--</option>";
                                                if ($getst->num_rows > 0) {
                                                    while ($ftch_st = $getst->fetch_object()) {
                                                        echo "<option value='" . $ftch_st->id . "'>" . $ftch_st->sname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="did" id="did" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getdt = mysqli_query($con, "SELECT id,distname FROM prj_district GROUP BY distname");
                                                echo "<option value='' >--Select District Name--</option>";
                                                if ($getdt->num_rows > 0) {
                                                    while ($ftch_dt = $getdt->fetch_object()) {
                                                        echo "<option value='" . $ftch_dt->id . "'>" . $ftch_dt->distname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="bid" id="bid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getbk = mysqli_query($con, "SELECT id,blockname FROM prj_block GROUP BY blockname");
                                                echo "<option value='' >--Select Block Name--</option>";
                                                if ($getbk->num_rows > 0) {
                                                    while ($ftch_bk = $getbk->fetch_object()) {
                                                        echo "<option value='" . $ftch_bk->id . "'>" . $ftch_bk->blockname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="gp" id="gp" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getgp = mysqli_query($con, "SELECT id,gpname FROM prj_gpanchayat GROUP BY gpname");
                                                echo "<option value='' >--Select Gramapanchayat Name--</option>";
                                                if ($getgp->num_rows > 0) {
                                                    while ($ftch_gp = $getgp->fetch_object()) {
                                                        echo "<option value='" . $ftch_gp->id . "'>" . $ftch_gp->gpname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="vlg" id="vlg" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getvl = mysqli_query($con, "SELECT id,villagename FROM prj_village GROUP BY villagename");
                                                echo "<option value='' >--Select Village Name--</option>";
                                                if ($getvl->num_rows > 0) {
                                                    while ($ftch_vl = $getvl->fetch_object()) {
                                                        echo "<option value='" . $ftch_vl->villagename . "'>" . $ftch_vl->villagename . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="uid" id="uid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getui = mysqli_query($con, "SELECT id,unique_id FROM prj_village WHERE unique_id!='' AND unique_id IS NOT NULL");
                                                echo "<option value='' >--Select Unique Id--</option>";
                                                if ($getui->num_rows > 0) {
                                                    while ($ftch_ui = $getui->fetch_object()) {
                                                        echo "<option value='" . $ftch_ui->id . "'>" . $ftch_ui->unique_id . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="createby" id="createby" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">--- Select Created By ---</option>
                                            <?php echo getallEmployeeselectOption($con); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <!-- <label>Status :</label> -->
                                        <select name="sts" id="sts" class="form-control select2" onchange="load_data('',0);">
                                            <?php if (
                                            $val_tab_list == 'pending_tab' ||
                                            $val_tab_list == 'approval_tab' ||
                                            $val_tab_list == 'reject_tab' ||
                                            $val_tab_list == 'recheck_tab' ||
                                            $val_tab_list == 'hold_tab'
                                            ) { ?>
                                            <option value="">--Select--</option>
                                            <?php } else { ?>
                                            <option value="">All Status</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="6">Rejected</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary " type="button">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="500">ALL (Max 500)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-2 col-sm-3 col-xs-6">
                                    <div class="pull-right ">
                                        <a class="btn btn-bitbucket mr-2 pull-left" id="refresh" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="x.id"class="text-center sorting">Sl.NO</th>
                                                <th id="y.sname" class="text-center sorting">State Name</th>
                                                <th id="z.distname" class="text-center sorting">District Name</th>
                                                <th id="b.blockname" class="text-center sorting">Block Name</th>
                                                <th id="g.gpname" class="text-center sorting">Gramapanchayat Name</th>
                                                <th id="x.villagename" class="text-center sorting">Village Name</th>
                                                <th id="x.id" class="text-center sorting">Unique Id</th>
                                                <th id="x.created_by" class="text-center sorting">Created By</th>
                                                <th id="x.created_on" class="text-center sorting">Creation On</th>
                                                <th id="x.id" class="text-center sorting">Status</th>
                                                <th id="x.id" class="text-center sorting">Pending With</th>
                                                <th id="x.id" class="text-center sorting">Stage Remark</th>
                                                <th id="x.id"class="text-center sorting">Operations</th>
                                                <input type="hidden" id="col" name="col" value="">
                                                <input type="hidden" id="ord" name="ord" value="desc">
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="rows_count"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(function() {
        $('#from_date').on('change', function() {
            var from = $(this).val();
            $('#to_date').attr('min', from);
        });

        $('#to_date').on('change', function() {
            var to = $(this).val();
            $('#from_date').attr('max', to);
        });
    });
</script>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
<script>
    $(document).ready(function(){
       
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function (){
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
           $.map(th, function (ele) {
               return `<label>
                           <input type="checkbox" value="${ele}">
                           <span>${ele}</span>
                       </label>`;
           }).join('')
        );

        // Function to save visible columns to sessionStorage
        function saveVisibleColumns() {
            let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            sessionStorage.setItem('visible_col', JSON.stringify(visible));
        }

        // Function to apply column visibility from sessionStorage
        function applyColumnVisibility() {
            let savedColumns = JSON.parse(sessionStorage.getItem('visible_col') || 'null');
            if (!savedColumns) {
                // If no saved state, check all checkboxes by default
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
                return;
            }
            
            savedColumns = savedColumns.filter(col => col !== "all");

            let th = $('#listing_tableID th').map(function() {
                return $(this).text().trim();
            }).get();

            th.forEach(function(columnName, index) {
                let isVisible = savedColumns.includes(columnName);
                $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')')
                    .toggle(isVisible);
                $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
            });
            
            if (savedColumns.length === th.length) {
                $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
            } else {
                $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
            }
        }

        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        let savedState = sessionStorage.getItem('visible_col');
        if (!savedState) {
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
        }
        let $form = $('.table_column_filter .toggles :checkbox');
        function toggleColumn(event){
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all'){
                if (status){
                    $('#listing_tableID td, #listing_tableID th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                }else{
                    $('#listing_tableID td, #listing_tableID th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tableID td, #listing_tableID th').toggle(status);
            }else {
                $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
            saveVisibleColumns();
        }
        $form.on('change', toggleColumn);
        
        // Apply saved column visibility on page load
        applyColumnVisibility();

        // Reset button click handler
        $('#refresh').on('click', function() {
            // Clear column visibility from sessionStorage
            sessionStorage.removeItem('visible_col');
            
            // Show all columns
            $('#listing_tableID td, #listing_tableID th').show();
            
            // Check all checkboxes
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            
            // Reload the page to reset all filters
            window.location.reload();
        });
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function (menuItem){
        menuItem.addEventListener('click', function () {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function (item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
</script>
<script>
    $('#listing_tableID th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#listing_tableID th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#listing_tableID th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#listing_tableID th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });

    function load_data(current ='', start ='') {
        localStorage.setItem("current", current);
        localStorage.setItem("start", start);
        var limit = $('#maxRows').val();
        var state = $('#st_nm').val();
        var dist = $('#did').val();
        var block = $('#bid').val();
        var gp = $('#gp').val();
        var vlg = $('#vlg').val();
        var uid = $('#uid').val();
        var createby = $('#createby').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";
        var menuid = $('#menuid').val();
        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }

        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        let reloadCount = localStorage.getItem("reloadCount") || 0;
        $.ajax({
            url: "village_all_list_ajax.php",
            method: "POST",
            data: {
                action: "vlg_all",
                page: current,
                limit: limit,
                start: start,
                sts: sts,
                state: state,
                dist: dist,
                block: block,
                gp: gp,
                vlg: vlg,
                uid: uid,
                createby: createby,
                col: col,
                ord: ord,
                searchall: searchall,
                from_dt: from_dt,
                to_dt: to_dt,
                tab_listdata: tab_listdata,
                menuid: menuid
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tableID tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                // Reapply column visibility after loading new data
                applyColumnVisibility();

                // Convert count to number
                reloadCount = parseInt(reloadCount);

                //  Reload only once
                if (reloadCount < 1) {
                    $('tbody').html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px"
                                    xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                    localStorage.setItem("reloadCount", reloadCount + 1);
                    setTimeout(() => {
                        let st = localStorage.getItem("start");
                        let cr = localStorage.getItem("current");
                        load_data(cr, st);
                        // Remove AFTER using
                        localStorage.removeItem("start");
                        localStorage.removeItem("current");
                    }, 1000);
                    //alert("Hi");
                } else {
                    // Reset the count so next time it can reload again
                    localStorage.removeItem("reloadCount");
                    localStorage.removeItem("start");
                    localStorage.removeItem("current");
                }
            }
        });
    }

    // Function to apply column visibility (needs to be accessible globally)
    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visible_col') || 'null');
        if (!savedColumns) return;
        
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#listing_tableID th').map(function() {
            return $(this).text().trim();
        }).get();

        th.forEach(function(columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        $('#listing_tableID th').addClass('sorting');            

    });

    var tab_listdata = "<?php echo isset($_GET['tab_list']) ? $val_tab_list : ''; ?>";
    var module_dtls = "";

    if (tab_listdata === "pending_tab") {
        module_dtls = "master/manage_location/manage_village/village_all_list.php?tab_list=pending_tab";
    }
    else if (tab_listdata === "approval_tab") {
        module_dtls = "master/manage_location/manage_village/village_all_list.php?tab_list=approval_tab";
    }
    else if (tab_listdata === "recheck_tab") {
        module_dtls = "master/manage_location/manage_village/village_all_list.php?tab_list=recheck_tab";
    }
    else if (tab_listdata === "hold_tab") {
        module_dtls = "master/manage_location/manage_village/village_all_list.php?tab_list=hold_tab";
    }
    else if (tab_listdata === "reject_tab") {
        module_dtls = "master/manage_location/manage_village/village_all_list.php?tab_list=reject_tab";
    }
    else {
        module_dtls = "master/manage_location/manage_village/village_all_list.php";
    }

    var module = "Master Data";
    var sub_module = "Project";
    var sub_sub_module = "Village";
    var sub_sub_module2 = "All Village List";
    var sts_dtls = "Download Excel/PDF";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
</script>
<script>
    function download_excelpdf(option) {
        var state = $('#st_nm').val();
        var dist = $('#did').val();
        var block = $('#bid').val();
        var gp = $('#gp').val();
        var vlg = $('#vlg').val();
        var uid = $('#uid').val();
        var createby = $('#createby').val();
        var sts = $('#sts').val();
        var searchall = $('#search_input_all').val();
        var menuid = $('#menuid').val();
        
        var tab_listdata= "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo '';}?>";

        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        if(option == 1){
            var vlg_all = 'vlg_all';
            window.location.replace("village_all_pdf.php?action=" + vlg_all + "&state=" + state + "&dist=" + dist + "&block=" + block + "&gp=" + gp + "&vlg=" + vlg + "&uid=" + uid + "&createby=" + createby +  "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            allActivity('PDF Data');
        }
        if(option == 2){
            var vlg_all = 'vlg_all';
            window.location.replace("village_all_excel.php?action=" + vlg_all + "&state=" + state + "&dist=" + dist + "&block=" + block + "&gp=" + gp + "&vlg=" + vlg + "&uid=" + uid +  "&createby=" + createby +  "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            allActivity('Excel Data');
        }
        
    }
    // AJAX function to all activity
    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function (response) {
                console.log('All Activity:', response);
            },
            error: function (xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
</script>