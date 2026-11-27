<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php'); 
    include_once('mng_dynamic_approvl_count.php');
?>
<title>Manage Sub Group Creation: Suryam Group</title>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_subgroup";
    $histrytable = "prj_subgroup_message_history";
    $status = "status";
    $stage = "stage_no";
    $message_by = "message_by";
    $url = "master/manage_group/mngsubgroupcreate.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $message_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<link href="<?php echo SITE_URL; ?>/basic/master/manage_group/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php 
                                    if (!(isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "") { 
                                        $atv = 'active';
                                    } else $atv = "";
                                    if ((isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "approve") {
                                        $aatv = 'active';
                                    } else $aatv = "";
                                    if ((isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['subgroup_type'])) && $_GET['subgroup_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                ?>
                                <li class="<?php echo $atv; ?>"><a href="mngsubgroupcreate.php" >All <span class="badge" ><?php echo $count = allsubgroupcount($con); ?></span> </a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mngsubgroupcreate.php?subgroup_type=approve">Approved <span class="badge"><?php echo $count =  checksubgroupcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mngsubgroupcreate.php?subgroup_type=pending">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="mngsubgroupcreate.php?subgroup_type=reject">Reject <span class="badge"><?php echo $count =  checksubgroupcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mngsubgroupcreate.php?subgroup_type=hold" >Hold <span class="badge"><?php echo $count = checksubgroupholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mngsubgroupcreate.php?subgroup_type=recheck">Recheck <span class="badge"><?php echo $count =  checksubgroupcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="subgroup_type" id="subgroup_type" value="<?php echo $_GET['subgroup_type']?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Sub Group Creation</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addsubgroup.php" class="btn btn-primary btn-xs fw-bolder">Add Sub Group</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="subgroup_nm">Sub Group Name:</label>
                                                    <select name="subgroup_nm" id="subgroup_nm" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Sub Group Name--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT `name` FROM `prj_subgroup` ORDER BY `name` ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->name . '">' . $fetch->name . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="under">Under Name:</label>
                                                    <select name="under" id="under" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Group Name--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT pc.name AS group_name, ps.group_id FROM prj_group pc INNER JOIN prj_subgroup ps ON pc.id = ps.group_id  GROUP BY pc.name ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->group_name . '">' . $fetch->group_name . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="code">Sub Group Code:</label>
                                                    <select name="code" id="code" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Sub Group Code--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT `code` FROM `prj_subgroup` ORDER BY id ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->code . '">' . $fetch->code . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Created By:</label>
                                                    <select class="form-control select2" name="fullname" id="fullname">
                                                        <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `prj_subgroup` x,`mstr_emp` z WHERE x.`created_by`=z.`id`  GROUP BY z.`fullname`");
                                                            while ($fetch = mysqli_fetch_object($result)) 
                                                            {
                                                                echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div> 
                                        </div>
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                    <input type="checkbox" value="all" >
                                                                    <span>All</span>
                                                                </label>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center" id="subgrpname">Sub Group Name</th>
                                                <th class="text-center" id="subgrpname_under">Under</th>
                                                <th class="text-center" id="subgrpname_code">Sub Group Code</th>
                                                <th class="text-center">Created on</th>
                                                <th class="text-center" id="fullname"> Created By </th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center"> Approval Status Details</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            if(isset($_GET['subgroup_type']) && $_GET['subgroup_type'] == 'approve'){
                                                $result1 = "SELECT x.*, m.fullname,s.name AS sub_name FROM `prj_subgroup` x INNER JOIN `prj_group` s ON x.`group_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['subgroup_type'] == 'pending'){
                                                $result1 = "SELECT x.*, m.fullname,s.name AS sub_name FROM `prj_subgroup` x INNER JOIN `prj_group` s ON x.`group_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE (x.status = '2' OR x.status = '0')";
                                            }else if($_GET['subgroup_type'] == 'reject'){
                                                $result1 = "SELECT x.*,m.fullname,s.name AS sub_name FROM `prj_subgroup` x INNER JOIN `prj_group` s ON x.`group_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['subgroup_type'] == 'hold'){
                                                $result1 = "SELECT a.*,d.id as detailsid,s.name AS sub_name,e.fullname as fullname,d.message_by as mesg_emp FROM prj_subgroup as a LEFT JOIN prj_subgroup_message_history as d on a.id = d.parent_id LEFT JOIN prj_group as s on s.id = a.group_id LEFT JOIN mstr_emp as e on e.id = a.created_by WHERE a.status = '4' AND d.approve_status = '4' AND d.message_by ='" . $sessionid . "'";
                                            }else if($_GET['subgroup_type'] == 'recheck'){
                                                $result1 = "SELECT x.*, m.fullname,s.name AS sub_name FROM `prj_subgroup` x INNER JOIN `prj_group` s ON x.`group_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                            }else{
                                                $result1 = "SELECT x.*,m.fullname,s.name AS sub_name FROM `prj_subgroup` x INNER JOIN `prj_group` s ON x.`group_id` = s.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` AND x.`status`!='10' ";
                                            }
                                        ?>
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
    </section>
</div>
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
</script>
<script>
    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mngsubgroup";
        var subgroup_type = $('#subgroup_type').val();
        
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var subgroup_nm = $('#subgroup_nm').val();
        var under = $('#under').val();
        var code = $('#code').val();
        var fullname = $('#fullname').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (subgroup_nm != '') {
            query += " AND x.`name` = '" + subgroup_nm + "'";
        }
        if (under != '') {
            query += " AND s.`name` = '" + under + "'";
        }
        if (code != '') {
            query += " AND x.`code` = '" + code + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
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
            if (subgroup_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (subgroup_type == "pending") {
                sortby = " ORDER BY `id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }

        }

        if (field == 'subgrpname') {
            query += " ORDER BY x.`name`";
        }
        if (field == 'subgrpname_under') {
            query += " ORDER BY s.`name`";
        }
        if (field == 'subgrpname_code') {
            query += " ORDER BY x.`code`";
        }
        if (field == 'fullname') {
            query += " ORDER BY x.`created_by`";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url: "mng_subgrp_filter.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                subgroup_type: subgroup_type,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //alert(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                console.log(obj['tbl']);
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
</script>
<script>
    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = sessionStorage.getItem('current_status');
        var subgroup_nm = $('#subgroup_nm').val();
        var under = $('#under').val();
        var code = $('#code').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#subgroup_type').val();
        var empid = empid;
        
        if (tabvalue == '') {
            var tabid = 'all';
        } else if (tabvalue == 'approve') {
            var tabid = 'approve';
        }else if (tabvalue == 'pending') {
            var tabid = 'pending';
        }else if (tabvalue == 'reject') {
            var tabid = 'reject';
        }else if (tabvalue == 'hold') {
            var tabid = 'hold';
        }else if (tabvalue == 'recheck') {
            var tabid = 'recheck';
        }else{
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_group/mngsubgrp_download_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&subgroup_nm=" + subgroup_nm +"&under=" + under +"&code=" + code + "&fullname=" + fullname +"&empid=" + empid);
    }

    function downloadexcel_all(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = sessionStorage.getItem('current_status');
        var subgroup_nm = $('#subgroup_nm').val();
        var under = $('#under').val();
        var code = $('#code').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#subgroup_type').val();
        var empid = empid;
        
        if (tabvalue == '') {
            var tabid = 'all';
        } else if (tabvalue == 'approve') {
            var tabid = 'approve';
        }else if (tabvalue == 'pending') {
            var tabid = 'pending';
        }else if (tabvalue == 'reject') {
            var tabid = 'reject';
        }else if (tabvalue == 'hold') {
            var tabid = 'hold';
        }else if (tabvalue == 'recheck') {
            var tabid = 'recheck';
        }else{
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_group/mngsubgrp_download_with_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&subgroup_nm=" + subgroup_nm +"&under=" + under +"&code=" + code + "&fullname=" + fullname +"&empid=" + empid);
    }
</script>


