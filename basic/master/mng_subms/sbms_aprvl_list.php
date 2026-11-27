<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval
?>
<?php
    $menulink_url = 'master/mng_subms/sbms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'hold_tab')$acive_class1 = 'active';
        else $acive_class1 = '';
        if ($val_tab_list == 'recheck_tab') $acive_class3 = 'active';
        else $acive_class3 = '';
    }else{
        $acive_class = 'active';
    }

    //---Pending Count 
    $sql = "SELECT s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d on d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

    if ($stage_no == 0) {

        if ($prllel_id == '1') {
            $stagevalue = $totalapprovalstage - 1;
            $wherecon1 .= " AND s.`sec_stage_approve` IN ('0','2') AND (x.sub_stage_no = '" . $stagevalue . "' OR x.sub_stage_no < '" . $stagevalue . "')";
        } else {
            $wherecon1 .= " AND s.`sec_stage_approve` IN ('0','2') ";
        }
    } else {
        if ($prllel_id == '1') {
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            $wherecon1 .= " AND s.`sec_stage_approve` IN ('0','2') ";
        } else {
            $wherecon1 .= " AND s.`sec_stage_approve` IN ('0','2') ";
        }
    }
    $test ="SELECT x.*,s.sec_stage_approve FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN prj_sub_bms s ON s.sproject_id = x.sproject_id WHERE p.`ptype` IN ('EPC', 'Corporate', 'RESCO','Powerplant') AND x.status = '1' AND x.sec_stage_approve='1' $wherecon1  GROUP BY x.id  ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetch = mysqli_fetch_object($result)) {
        $main_id = $fetch->id;
        $org_id = $fetch->org_id;
        $prj_id = $fetch ->project_id;
        $sprj_id = $fetch ->sproject_id;
        $created_by = $fetch->created_by;
        $created_bynm = getAllemployeedetails($con, $created_by);
        $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
        $approve_status = $fetch->sub_sec_stage_approve;
        $stage_no = $fetch->sub_stage_no;

        $histrytable = "prj_subbms_aprrove"; //- history table 
        $history_fornid = "prjmp_id";
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "stage"; //- history table stage no
        $request_amount = "";
        $main_id_name = 'id';
        $group_id_name = "group_id";
        $maintable = "prj_manpower_tow";
        $maintable_status = "sub_sec_stage_approve";
        $maintable_stage = "sub_stage_no"; // main table stage

        $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, 'group_id', $histrytable, $where);
        $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);
        $deptid = getdeptid($con, $created_by);
        
        $approver_dtls = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id,$sprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org_id, $group_id_name, $group_id);
        $approvers_array = explode(",", $approver_dtls);
        if (in_array($sessionid, $approvers_array)) {
            $pend_cunt++;
        }
    }

    //--for hold
    $hold    = mysqli_query($con, " SELECT id FROM `prj_manpower_tow` WHERE `sub_sec_stage_approve`='4' AND sub_approval_by='$sessionid' ");

    
    $tot_hold    = mysqli_num_rows($hold);

    ///-rechek-///
    $rechk = mysqli_query($con, "SELECT id FROM prj_manpower_tow  WHERE  sub_approval_by ='$sessionid'  AND `sub_sec_stage_approve` = '3'");
    $tot_rechk    = mysqli_num_rows($rechk);
?>
<title>Sub BMS Approval List</title>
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
                <h4 class="alert-success my-1 p-1 text-center">Sub BMS Approval List</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li class="<?php echo $acive_class ?>">
                                    <a href="sbms_aprvl_list.php" aria-expanded="true">Pending <span class="badge"><?php echo $pend_cunt; ?></span></a>
                                </li>
                                    <li class="<?php echo $acive_class1?>">
                                    <a href="sbms_aprvl_list.php?tab_list=<?php echo 'hold_tab';?>" aria-expanded="true">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                                </li>
                                </li>
                                    <li class="<?php echo $acive_class3?>">
                                    <a href="sbms_aprvl_list.php?tab_list=<?php echo 'recheck_tab';?>" aria-expanded="true">Recheck <span class="badge"><?php echo $tot_rechk; ?></span></a>
                                </li>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>"> <!--menu-->    
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(3)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span>
                            </div>
                        </div> 
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="from_date" class="form-control" id="from_date" value="" onchange="load_data('',0);">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" name="to_date" class="form-control" id="to_date" value="" onchange="load_data('',0);">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="reqn" id="reqn" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getreq = mysqli_query($con, "SELECT id,`req_no` FROM prj_manpower_tow GROUP BY `req_no`");
                                                echo "<option value='' >--Select Request Number--</option>";
                                                if ($getreq->num_rows > 0) {
                                                    while ($ftch_req = $getreq->fetch_object()) {
                                                        echo "<option value='" . $ftch_req->id . "'>" . $ftch_req->req_no . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="orgid" id="orgid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getorg = mysqli_query($con, "SELECT id,`organisation` FROM prj_organisation GROUP BY `organisation`");
                                                echo "<option value='' >--Select Organisation Name--</option>";
                                                if ($getorg->num_rows > 0) {
                                                    while ($ftch_org = $getorg->fetch_object()) {
                                                        echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="pid" id="pid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getprj = mysqli_query($con, "SELECT id,`pname` FROM prj_project GROUP BY `pname`");
                                                echo "<option value='' >--Select Project Name--</option>";
                                                if ($getprj->num_rows > 0) {
                                                    while ($ftch_prj = $getprj->fetch_object()) {
                                                        echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="spid" id="spid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getsp = mysqli_query($con, "SELECT id,`spname` FROM prj_subproject GROUP BY `spname`");
                                                echo "<option value='' >--Select Subproject Name--</option>";
                                                if ($getsp->num_rows > 0) {
                                                    while ($ftch_sp = $getsp->fetch_object()) {
                                                        echo "<option value='" . $ftch_sp->id . "'>" . $ftch_sp->spname . "</option>";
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
                                            <option value="">--Select--</option>
                                            <option value="0">Pending</option>
                                            <option value="4">Hold</option>
                                            <option value="3">Recheck</option>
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
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="pull-right ">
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
                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="x.id"class="text-center sorting">Sl.NO</th>
                                                <th id="x.req_no"class="text-center sorting">Request No</th>
                                                <th id="o.organisation" class="text-center sorting">Organisation Name</th>
                                                <th id="p.pname" class="text-center sorting">Project Name</th>
                                                <th id="sp.spname" class="text-center sorting">Subproject Name </th>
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
<?php require_once('../../new_footer.php'); ?>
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
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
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
        }
        $form.on('change', toggleColumn);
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
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var org = $('#orgid').val();
        var req = $('#reqn').val();
        var project = $('#pid').val();
        var subproject = $('#spid').val();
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
            url: "sbms_aprvl_list_ajax.php",
            method: "POST",
            data: {
                action: "sbms_aprvl",
                page: current,
                limit: limit,
                start: start,
                sts: sts,
                req: req,
                org: org,
                project: project,
                subproject: subproject,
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
        module_dtls = "master/mng_subms/sbms_aprvl_list.php?tab_list=pending_tab";
    }
    else if (tab_listdata === "approval_tab") {
        module_dtls = "master/mng_subms/sbms_aprvl_list.php?tab_list=approval_tab";
    }
    else if (tab_listdata === "recheck_tab") {
        module_dtls = "master/mng_subms/sbms_aprvl_list.php?tab_list=recheck_tab";
    }
    else if (tab_listdata === "hold_tab") {
        module_dtls = "master/mng_subms/sbms_aprvl_list.php?tab_list=hold_tab";
    }
    else if (tab_listdata === "reject_tab") {
        module_dtls = "master/mng_subms/sbms_aprvl_list.php?tab_list=reject_tab";
    }
    else {
        module_dtls = "master/mng_subms/sbms_aprvl_list.php";
    }

    var module = "Master Data";
    var sub_module = "Project";
    var sub_sub_module = "Sub BMS";
    var sub_sub_module2 = "Approval Sub BMS List";
    var sts_dtls = "Download Excel/PDF";
    var sessionid = "<?php echo  $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo  $_SERVER['REMOTE_ADDR']; ?>";
</script>
<script>
    function download_excelpdf(option) {
        var req = $('#reqn').val();
        var org = $('#orgid').val();
        var project = $('#pid').val();
        var subproject = $('#spid').val();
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
            var sbms_aprvl = 'sbms_aprvl';
            window.location.replace("sbms_aprvl_pdf.php?action=" + sbms_aprvl + "&req=" + req + "&org=" + org + "&project=" + project + "&subproject=" + subproject + "&createby=" + createby + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            allActivity('PDF Data');
        }
        if(option == 2){
            var sbms_aprvl = 'sbms_aprvl';
            window.location.replace("sbms_aprvl_excel.php?action=" + sbms_aprvl + "&req=" + req + "&org=" + org + "&project=" + project + "&subproject=" + subproject + "&createby=" + createby + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
            allActivity('Excel Data');
        }
        if(option == 3){
            var sbms_aprvl = 'sbms_aprvl';
            window.location.replace("sbms_aprvl_all_excel.php?action=" + sbms_aprvl + "&req=" + req + "&org=" + org + "&project=" + project + "&subproject=" + subproject + "&createby=" + createby + "&searchall=" + searchall + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata+ "&menuid=" + menuid);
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

