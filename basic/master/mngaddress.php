<?php require_once('../auth.php'); ?>
<!-- authadmin.php Set This Page For Only Admin Accessible -->

<?php require_once('../config.php');
require_once('../approvalmatrixfunction.php');
require_once('../new_header.php'); ?>


<?php
$menulink_url = 'master/approve_mngaddress.php';
$menuid = getMenuById($con, $menulink_url);// provide menu id
// echo $menuid;
// exit;
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Manage Address : Suryam Group</title>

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

    table th.sorting:after,
    table th.sorting.asc:after,
    table th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    table th.sorting:after {
        content: "\f0dc";
    }

    table th.sorting.asc:after {
        content: "\f0de";
    }

    table th.sorting.desc:after {
        content: "\f0dd";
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

    .pagination1>span>a {
        position: relative;
        float: left;
        padding: 6px 12px;
        margin-left: -1px;
        line-height: 1.42857143;
        color: #337ab7;
        text-decoration: none;
        background-color: #fff;
        border: 1px solid #ddd;
        cursor: pointer;
    }

    .pagination1>span>a:focus,
    .pagination1>span>a:hover {
        color: #23527c;
        background-color: #eee;
        border-color: #ddd
    }

    .pagination1>span>a.active,
    .pagination1>span>a.active:focus,
    .pagination1>span>a.active:hover {
        z-index: 2;
        color: #fff;
        cursor: default;
        background-color: #337ab7;
        border-color: #337ab7
    }

    /*table sticky Deenabandhu*/
    table thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    .table-responsive {
        overflow-x: unset;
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

    .side {
        display: flex;
        justify-content: flex-end;
    }

    th#act {
        width: 7%;
    }
</style>


<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 px-2">
                            <?php
                            $val_tab_list = $_GET['tab_list'];
                            if ($val_tab_list != '') {
                                if ($val_tab_list == 'pending_tab')
                                    $acive_class1 = 'active';
                                else
                                    $acive_class1 = '';
                                if ($val_tab_list == 'approval_tab')
                                    $acive_class2 = 'active';
                                else
                                    $acive_class2 = '';
                                if ($val_tab_list == 'recheck_tab')
                                    $acive_class3 = 'active';
                                else
                                    $acive_class3 = '';
                                if ($val_tab_list == 'reject_tab')
                                    $acive_class4 = 'active';
                                else
                                    $acive_class4 = '';
                                if ($val_tab_list == 'hold_tab')
                                    $acive_class5 = 'active';
                                else
                                    $acive_class5 = '';
                            } else {
                                $acive_class = 'active';
                            }

                            // Use tend_searching table for all queries as per new logic
                            
                            // Get current user id from session
                            $current_user_id = $_SESSION['ERP_SESS_ID'];

                            $all_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE created_by = '$current_user_id'
                                ");

                            // Pending: final_approval = 0 or 2
                            $pend_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE final_approval IN ('0','2')
                                AND created_by = '$current_user_id'
                                ");

                            // Approved: final_approval = 1
                            $apvl_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE final_approval = '1'
                                AND created_by = '$current_user_id'
                                ");

                            // Recheck: final_approval = 3
                            $rechk_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE final_approval = '3'
                                AND created_by = '$current_user_id'
                                ");

                            // Hold: final_approval = 4
                            $hold_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE final_approval = '4'
                                AND created_by = '$current_user_id'
                                ");

                            // Reject: final_approval = 6
                            $rejct_cunt = mysqli_query($con, "
                                SELECT id 
                                FROM pur_address 
                                WHERE final_approval = '6'
                                AND created_by = '$current_user_id'
                            ");
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?= $acive_class ?>">
                                    <a href="mngaddress.php">ALL <span id="all_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($all_cunt)); ?></span></a>
                                </li>
                                <li class="<?= $acive_class1 ?>">
                                    <a href="mngaddress.php?tab_list=<?php echo 'pending_tab'; ?>">Pending <span
                                            id="pending_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($pend_cunt)); ?></span></a>
                                </li>
                                <li class="<?= $acive_class2 ?>">
                                    <a href="mngaddress.php?tab_list=<?php echo 'approval_tab'; ?>">Approved <span
                                            id="approval_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($apvl_cunt)); ?></span></a>
                                </li>
                                <li class="<?= $acive_class3 ?>">
                                    <a href="mngaddress.php?tab_list=<?php echo 'recheck_tab'; ?>">Recheck <span
                                            id="recheck_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($rechk_cunt)); ?></span></a>
                                </li>
                                <li class="<?= $acive_class5 ?>">
                                    <a href="mngaddress.php?tab_list=<?php echo 'hold_tab'; ?>">Hold <span id="hold_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($hold_cunt)); ?></span></a>
                                </li>
                                <li class="<?= $acive_class4 ?>">
                                    <a href="mngaddress.php?tab_list=<?php echo 'reject_tab'; ?>">Reject <span
                                            id="reject_tab"
                                            class="badge badge-light"><?= count(mysqli_fetch_all($rejct_cunt)); ?></span></a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>"> <!--menu-->
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 panel-title p-0">
                            <h4 class="fw-bolder m-0 pt-1 text-center">MANAGE ADDRESS</h4>

                        </div>
                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">

                                <span>
                                    <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip"
                                        data-placement="top" title="" data-original-title="Download PDF"
                                        onclick="download_excel(1);"><i class="fa-sharp fa-file-pdf fa-md"
                                            style="color: #c12f2f;"></i></a>

                                    <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip"
                                        data-placement="top" title="" onclick="download_excel(2);"
                                        data-original-title="Download Excel"><i class="fa-sharp fa-file-excel fa-md"
                                            style="color: #28c76f;"></i></a>

                                    <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip"
                                        data-placement="top" title="" onclick="download_excel(3);"
                                        data-original-title="Download Excel All"><i class="fa-sharp fa-file-excel fa-md"
                                            style="color: #28c76f;"></i></a>
                                </span>
                                <span><button onClick='javascript:location.href="addaddress.php"'
                                        class="btn btn-primary btn-xs fw-bolder" style="font-weight: bold;">ADD
                                        ADDRESS</button></span>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="panel-heading">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="from_date" class="form-control" id="from_date"
                                                value="" placeholder="From Date" onblur="load_data('',0);"
                                                onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')"
                                                autocomplete="off">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"
                                                    style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value=""
                                                placeholder="To Date" onblur="load_data('',0);"
                                                onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')"
                                                autocomplete="off">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"
                                                    style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="unique_id" id="unique_id" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">--Select Request No--</option>
                                            <?php $uniq = mysqli_query($con, "SELECT `id` ,`unique_id` FROM `pur_address` where unique_id is not null ORDER by id DESC");
                                            while ($rowfforg = mysqli_fetch_object($uniq)) {
                                                echo "<option value='" . $rowfforg->unique_id . "'>" . $rowfforg->unique_id . "</option>";
                                            } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="created_by_emp" id="created_by_emp" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">Created By</option>
                                            <?php echo getallEmployeeselectOption($con);
                                            /*$fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                               while($fetchemprs = mysqli_fetch_object($fetchemp))
                                               { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                            <?php }*/ ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="org_id" id="org_id" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">--Select Organisation--</option>
                                            <?php $orgn = mysqli_query($con, "SELECT id , organisation FROM `prj_organisation` WHERE `status` = '1' ");
                                            while ($roworg = mysqli_fetch_object($orgn)) {
                                                echo "<option value='" . $roworg->id . "'>" . $roworg->organisation . "</option>";
                                            } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="addrss_type" id="addrss_type" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">--Select Addres Type--</option>
                                            <option value="Billing Address">Billing Address</option>
                                            <option value="Shipping Address">Shipping Address</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sid" id="sid" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">--Select State--</option>
                                            <?php
                                            $prjqry = "SELECT id, sname FROM `prj_state` where `status`='1' ORDER BY `id`";
                                            $fetprjqry = mysqli_query($con, $prjqry);

                                            while ($getprj = mysqli_fetch_object($fetprjqry)) {
                                                echo '<option value="' . $getprj->id . '">' . $getprj->sname . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="did" class="form-control select2" id="did"
                                            onchange="load_data('',0);">
                                            <option value="">--Select District--</option>
                                            <?php
                                            $prjqry = "SELECT id , distname FROM `prj_district` where `status`='1' ORDER BY `id`";
                                            $fetprjqry = mysqli_query($con, $prjqry);

                                            while ($getprj = mysqli_fetch_object($fetprjqry)) {
                                                echo '<option value="' . $getprj->id . '">' . $getprj->distname . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="gst" class="form-control select2" id="gst"
                                            onchange="load_data('',0);">
                                            <option value="">--Select GST--</option>
                                            <?php
                                            // echo "SELECT id , gst_no FROM `pur_address ` where `status`='1' ORDER BY `id`";
                                            // exit;/
                                            $prjqry = "SELECT id , gst_no FROM `pur_address` ORDER BY `id`";
                                            $fetprjqry = mysqli_query($con, $prjqry);

                                            while ($getprj = mysqli_fetch_object($fetprjqry)) {
                                                echo '<option value="' . $getprj->gst_no . '">' . $getprj->gst_no . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sts" id="sts" class="form-control select2"
                                            onchange="load_data('',0);">
                                            <option value="">All Status</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="6">Rejected</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                        </select>
                                    </div>
                                </div>



                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all"
                                            onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>



                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <!--Show Numbers Of Rows -->
                                        <select class="form-control select2 " name="state" id="maxRows"
                                            onChange="load_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-1 pull-left"
                                            onclick="window.location.reload();"><i
                                                class="fa-duotone fa-arrows-rotate"></i></a>
                                        <span class="pull-left table_filtericon"
                                            style="width: fit-content; margin-left: auto; display: block;"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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

                        <div class="panel-body p-0" id="resultDetails">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th id="x.id" class="text-center sorting">SL. NO</th>
                                                    <th id="x.created_on" class="text-center sorting">CREATED ON</th>
                                                    <th id="x.unique_id" class="text-center sorting">Request No</th>
                                                    <th id="b.fullname" class="text-center sorting">CREATED BY</th>
                                                    <th id="a.organisation" class="text-center sorting">ORGANISATION
                                                    </th>
                                                    <th id="x.addrss_type" class="text-center sorting">ADDRESS TYPE</th>
                                                    <th id="y.sname" class="text-center sorting">STATE NAME</th>
                                                    <th id="z.distname" class="text-center sorting">DIST NAME</th>
                                                    <th id="x.gst_no" class="text-center sorting">GST NO.</th>
                                                    <th id="x.id" class="text-center sorting">STATUS</th>
                                                    <th id="x.id" class="text-center sorting">PENDING WITH</th>
                                                    <th id="x.id" class="text-center sorting">ACTION</th>
                                                    <input type="hidden" id="col" name="col" value="">
                                                    <input type="hidden" id="ord" name="ord" value="desc">
                                                </tr>
                                            </thead>
                                            <tbody>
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
        </div>
    </section>
</div>

<?php require_once('../new_footer.php'); ?>
<script>
    $('#from_date,#to_date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD/MM/YYYY',
        icons: {
            time: 'fa-sharp fa-solid fa-alarm-clock',
            date: 'fa-duotone fa-trash-can',
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-chevron-up',
            clear: 'fa fa-trash',
            close: 'fa fa-close'
        },
    });

    $('#from_date').on('dp.change', function (e) {
        var toPicker = $('#to_date').data('DateTimePicker');
        var toDate = toPicker.date();

        // store current value
        var currentTo = toDate ? toDate.clone() : null;

        // set minDate
        toPicker.minDate(e.date);

        // restore previous value if it was empty
        if (!currentTo) {
            toPicker.clear();
        }
    });

    $('#to_date').on('dp.change', function (e) {
        var fromPicker = $('#from_date').data('DateTimePicker');
        var fromDate = fromPicker.date();

        var currentFrom = fromDate ? fromDate.clone() : null;

        fromPicker.maxDate(e.date);

        if (!currentFrom) {
            fromPicker.clear();
        }
    });
</script>

<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script>
    // Table column filter dynamic             
    $(document).ready(function () {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function () {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO filterR
        $('.table_column_filter .toggles').append(
            $.map(th, function (ele) {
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
                    $('#listing_tableID td, #listing_tableID th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listing_tableID td, #listing_tableID th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tableID td, #listing_tableID th').toggle(status);
            } else {
                $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);

    });
    $(".table_filtericon").click("on", function () {
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    $('#listing_tableID th.sorting').on("click", function () {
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

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var sts = $('#sts').val();
        var gst = $('#gst').val();
        var did = $('#did').val();
        var sid = $('#sid').val();
        var addrss_type = $('#addrss_type').val();
        var org_id = $('#org_id').val();
        var page_name = "manage_address_user";
        var created_by = $('#created_by_emp').val();
        var unique_id = $('#unique_id').val();
        // var userpage = "userpage"

        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
            echo $val_tab_list;
        } else {
            echo '';
        } ?>";
        // console.log("State: " + tender);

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

        // console.log("From Date: " + from_dt);
        // console.log("To Date: " + to_dt);

        $.ajax({
            url: "manage_address_ajax.php",
            method: "POST",
            data: {
                action: "mngaddress",
                page: current,
                limit: limit,
                start: start,
                col: col,
                ord: ord,
                searchall: searchall,
                from_dt: from_dt,
                to_dt: to_dt,
                sts: sts,
                gst: gst,
                did: did,
                sid: sid,
                addrss_type: addrss_type,
                org_id: org_id,
                page_name: page_name,
                created_by: created_by,
                unique_id: unique_id,
                tab_listdata: tab_listdata
            },
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
                // console.log(data);
                // return false;

                var obj = jQuery.parseJSON(data);
                $('#listing_tableID tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#total_entries').html(obj['total']);

                // alert(data);
                // alert(data);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function () {
        load_data();
        $('#listing_tableID th');
        $('table th').addClass('text-center text-uppercase');

    });
</script>

<script>

    


    function download_excel(option) {
        var limit = $('#maxRows').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var sts = $('#sts').val();
        var gst = $('#gst').val();
        var did = $('#did').val();
        var sid = $('#sid').val();
        var addrss_type = $('#addrss_type').val();
        var org_id = $('#org_id').val();
        var page_name = "manage_address_user";
        var menuid = $('#menuid').val();
        var created_by = $('#created_by_emp').val();
        var unique_id = $('#unique_id').val();


        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
            echo $val_tab_list;
        } else {
            echo '';
        } ?>";
        // console.log("State: " + tender);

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

        var manage_address = 'manage_address_user';

        if (option == 1) {
            window.location.replace("manage_Address_user_pdf.php?action=" + manage_address +
                "&limit=" + limit +
                "&col=" + col +
                "&ord=" + ord +
                "&searchall=" + searchall +
                "&from_dt=" + from_dt +
                "&menuid=" + menuid +
                "&tab_listdata=" + tab_listdata +
                "&gst=" + gst +
                "&did=" + did +
                "&sid=" + sid +
                "&addrss_type=" + addrss_type +
                "&org_id=" + org_id +
                "&to_dt=" + to_dt +
                "&created_by=" + created_by +
                "&unique_id=" + unique_id +
                "&page_name=" + page_name +
                "&sts=" + sts);
            allActivity('PDF Data');

        }
        else if (option == 2) {
            window.location.replace("manage_Address_user_excel.php?action=" + manage_address +
                "&limit=" + limit +
                "&col=" + col +
                "&ord=" + ord +
                "&searchall=" + searchall +
                "&from_dt=" + from_dt +
                "&menuid=" + menuid +
                "&tab_listdata=" + tab_listdata +
                "&gst=" + gst +
                "&did=" + did +
                "&sid=" + sid +
                "&addrss_type=" + addrss_type +
                "&org_id=" + org_id +
                "&to_dt=" + to_dt +
                "&created_by=" + created_by +
                "&page_name=" + page_name +
                "&unique_id=" + unique_id +
                "&sts=" + sts);
            allActivity('Excel Data');
        }
        else if (option == 3) {
            window.location.replace("manage_Address_user_excel_all.php?action=" + manage_address +
                "&limit=" + limit +
                "&col=" + col +
                "&ord=" + ord +
                "&searchall=" + searchall +
                "&from_dt=" + from_dt +
                "&menuid=" + menuid +
                "&tab_listdata=" + tab_listdata +
                "&gst=" + gst +
                "&did=" + did +
                "&sid=" + sid +
                "&addrss_type=" + addrss_type +
                "&org_id=" + org_id +
                "&to_dt=" + to_dt +
                "&sts=" + sts +
                "&unique_id=" + unique_id +
                "&created_by=" + created_by +
                "&page_name=" + page_name);

            allActivity('Excel All Data');
        }
    }
    
    
    var module = "Master data";
    var sub_module = "Purchase";
    var sub_sub_module = "Manage Address";
    var sub_sub_module2 = "Manage Address User";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "master/mngaddress.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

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
         success: function(response) {
            console.log('All Activity:', response);
         },
         error: function(xhr, status, error) {
            console.error('Error in All Activity AJAX request:', error);
         }
      });
   }
</script>