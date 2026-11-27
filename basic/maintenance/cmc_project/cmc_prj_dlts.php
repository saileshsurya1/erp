<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');
    include_once "../../erp_reports/all_activity/function.php";

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $deptid = getdeptid($con, $sessionid);
    $created_on = date('Y-m-d H:i:s');

    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];

    // ==================== ACCEPT FORM SUBMISSION ====================
    if(isset($_POST['itemsbmt'])) {
        $flagg = 'RemarkData_' . $_POST['flag_id'];
        $total = count($_POST['acpt']);
        $update_datess = isset($_POST[$flagg]) ? $_POST[$flagg] : '';
        $p_id = $_POST['p_id'];
        $s_id = $_POST['s_id'];
        
        for($x = 0; $x < $total; $x++) {
            $habitat = $_POST['habitat'][$x];
            $date = $_POST['udate'][$x];
            $raise = $_POST['uraise'][$x];
            $unique = $_POST['unique'][$x];
            $accept = isset($_POST['acpt'][$x]) ? $_POST['acpt'][$x] : 0;
            $review = isset($_POST['review'][$x]) ? $_POST['review'][$x] : 0;
            $update_date = date('Y-m-d');
            $comment = mysqli_real_escape_string($con, $_POST['comment'][$x]);
            
            if(!empty($accept) || !empty($review)) {
                $approve = mysqli_query($con, "INSERT INTO `main_accept` 
                    (`p_id`, `s_id`, `habitat`, `raise_date`, `raised`, `unique_id`, 
                     `accept`, `review`, `comment`, `update_date`, `omdate`, `status`) 
                    VALUES 
                    ('$p_id', '$s_id', '$habitat', '$date', '$raise', '$unique', 
                     '$accept', '$review', '$comment', '$update_date', '$update_datess', '1')");
                
                $module = "Maintenance";
                $sub_module = "CMC Project Accepted";
                $sts_dtls = "Raised";
                $module_dtls = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            }
        }
        
        if(isset($approve) && $approve) {
            $message = "CMC accepted";
            echo "<script>
                alert('$message');
                window.location.href='cmc_prj_dlts.php?pid=$p_id&sub_id=$s_id&message=" . urlencode($message) . "';
            </script>";
            exit;
        }
    }

    $test = "
            SELECT 
                a.orgn_name        AS organisation_id,
                a.project_name     AS project_id,
                c.sp_name          AS subprj_id,
                po.organisation    AS organisation,
                pr.pname           AS pname,
                ps.spname          AS spname
            FROM prj_order a
            LEFT JOIN prj_order_add b 
                ON b.unique_id = a.unique_id
            LEFT JOIN prj_order_details c 
                ON c.unique_id = a.unique_id
            LEFT JOIN prj_project pr 
                ON pr.id = a.project_name
            LEFT JOIN prj_subproject ps 
                ON ps.id = c.sp_name
            LEFT JOIN prj_organisation po
                ON po.id = a.orgn_name
            WHERE pr.ptype = 'EPC'
            AND pr.status = '1'
            AND ps.status = '1'
            AND a.project_name = '$prj_id'
            AND c.sp_name = '$subprj_id'

            UNION ALL

            SELECT 
                x.organisation     AS organisation_id,
                x.project_id       AS project_id,
                x.subprj_id        AS subprj_id,
                o.organisation     AS organisation,
                p.pname            AS pname,
                sp.spname          AS spname
            FROM main_prj_add x
            LEFT JOIN prj_project p 
                ON p.id = x.project_id
            LEFT JOIN prj_subproject sp 
                ON sp.id = x.subprj_id
            LEFT JOIN prj_organisation o 
                ON o.id = x.organisation
            WHERE p.ptype = 'EPC'
            AND p.status = '1'
            AND sp.status = '1'
            AND x.project_id = '$prj_id'
            AND x.subprj_id = '$subprj_id'
            ";

    $result = mysqli_query($con,$test);
    $fetch = mysqli_fetch_object($result);
    $main_id = $fetch->id ?? '';
    $org_id = $fetch->organisation_id ?? '';
    $prjct_id = $fetch->project_id ?? '';
    $subprjct_id = $fetch->subprj_id ?? '';
    $org_nm = $fetch->organisation ?? '';
    $prj_nm = $fetch->pname ?? '';
    $sprj_nm = $fetch->spname ?? '';

    // Get CMC valuation data
    $cmc = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id` = '$prj_id' AND `subprj_id` = '$subprj_id' AND status='1' AND approve_status ='1'");
    $fetch_cmc = mysqli_num_rows($cmc) > 0 ? mysqli_fetch_object($cmc) : null;
    $cmc_val = '';
    $mode = '';
?>
<title>CMC Maintenance Details </title>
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
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
        font-size: 12px;
    }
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
        padding: 5px;
        top: 26px;
    }
    .dropdown-filter-content div {
        margin: 5px;
    }
    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }
    .dropdown-filter-content div.dropdown-filter-sort {
        padding: 5px 0;
    }
    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }
    .dropdown-filter-content div.dropdown-filter-sort span {
        margin: 5px;
        color: #000000;
    }
    .pagination > li {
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
    .side {
        display: flex; 
        justify-content: flex-end;
    }
    th#act {
        width: 7%;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-2 text-center">CMC Maintenance Details
                    <span class="pull-right">
                        <a href="cmc_addunit.php?pid=<?php echo $prj_id;?>&sub_id=<?php echo $subprj_id;?>" class="btn btn-success btn-xs fw-bolder mb-1">Add Unit</a>
                        <a href="cmc_prj.php"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Organisation :</strong></label>
                        <?php echo $org_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Project :</strong></label>
                        <?php echo $prj_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Sub-project :</strong></label>
                        <?php echo $sprj_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>CMC per :</strong></label>
                        <?php
                            if(mysqli_num_rows($cmc) > 0){
                                echo $cmc_val = $fetch_cmc->main_time;
                            }else{
                                $cmcper = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$prj_id' AND `subprj_id` = '$subprj_id' AND status='1'");
                                if(mysqli_num_rows($cmcper)>0){
                                    $fetch_per = mysqli_fetch_object($cmcper);
                                    echo $cmc_val = $fetch_per->main_time;
                                }else{
                                    $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id' AND status='1'");
                                    if(mysqli_num_rows($fetch)>0){
                                        $fetch_per = mysqli_fetch_object($fetch);
                                        echo $cmc_val = $fetch_per->cmc_per;
                                    }else{
                                        echo $cmc_val = '';
                                    }
                                }
                            }
                        ?>
                        <input type="hidden" name="cmc_per" id="cmc_per" value="<?php if($cmc_val != ''){echo $cmc_val;} ?>">
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Mode :</strong></label>
                        <?php 
                            if(mysqli_num_rows($cmc) > 0) {
                                echo $mode = $fetch_cmc->select_main_mode;
                            }else{
                                $cmcmode = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$prj_id' AND `subprj_id` = '$subprj_id' AND status='1'");
                                if(mysqli_num_rows($cmcmode)>0){
                                    $fetch_mode = mysqli_fetch_object($cmcmode);
                                    echo $mode = $fetch_mode->select_main_mode;
                                }else{
                                    $fetch_mode_add = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id' AND status='1'");
                                    if(mysqli_num_rows($fetch_mode_add)>0){
                                        $fetch_mode_obj = mysqli_fetch_object($fetch_mode_add);
                                        echo $mode = $fetch_mode_obj->mode;
                                    }else{
                                        echo $mode = '';
                                    }
                                }
                            } 
                        ?>
                        <input type="hidden" name="mode" id="mode" value="<?php if($mode != ''){echo $mode;} ?>">
                    </div>
                </div>
            </div>

            <!-- FIX BUG 6: Hidden inputs moved OUT of <tr>, placed before the table -->
            <input type="hidden" id="col" name="col" value="">
            <input type="hidden" id="ord" name="ord" value="desc">

            <div class="tab-content">
                <div class="panel-heading clearfix p-0">
                    <div class="form-row">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                                <select name="st" id="st" class="form-control select2" onchange="load_data('',0);">
                                    <?php
                                        $getst = mysqli_query($con, "SELECT id,sname FROM prj_state WHERE `status` = '1'");
                                        echo "<option value=''>--Select State--</option>";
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
                                <select name="dist" id="dist" class="form-control select2" onchange="load_data('',0);">
                                    <?php
                                        $getdist = mysqli_query($con, "SELECT id,distname FROM prj_district WHERE `status` = '1'");
                                        echo "<option value=''>--Select District--</option>";
                                        if ($getdist->num_rows > 0) {
                                            while ($ftch_dist = $getdist->fetch_object()) {
                                                echo "<option value='" . $ftch_dist->id . "'>" . $ftch_dist->distname . "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                                <select name="blk" id="blk" class="form-control select2" onchange="load_data('',0);">
                                    <?php
                                        $getblk = mysqli_query($con, "SELECT id,blockname FROM prj_block WHERE `status` = '1'");
                                        echo "<option value=''>--Select Block--</option>";
                                        if ($getblk->num_rows > 0) {
                                            while ($ftch_blk = $getblk->fetch_object()) {
                                                echo "<option value='" . $ftch_blk->id . "'>" . $ftch_blk->blockname . "</option>";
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
                                        $getgp = mysqli_query($con, "SELECT id,gpname FROM prj_gpanchayat WHERE `status` = '1'");
                                        echo "<option value=''>--Select Gramapanchayat--</option>";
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
                                <select name="vill" id="vill" class="form-control select2" onchange="load_data('',0);">
                                    <?php
                                        $getvill = mysqli_query($con, "SELECT id,villagename FROM prj_village WHERE `status` = '1'");
                                        echo "<option value=''>--Select Village--</option>";
                                        if ($getvill->num_rows > 0) {
                                            while ($ftch_vill = $getvill->fetch_object()) {
                                                echo "<option value='" . $ftch_vill->id . "'>" . $ftch_vill->villagename . "</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="input-group mb-1 custom-search-form">
                                <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button">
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
                        <div class="col-lg-10 col-md-4 col-sm-4 col-xs-4">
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
            <div class="panel-body p-0" id="resultDetails">
                <div class="tab-content">
                    <div class="tab-pane fade active in" id="tab-info-1">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100" id="listing_tableID">
                                <thead class="bg-dark">
                                    <tr>
                                        <!-- FIX BUG 3: Each th now has a UNIQUE id matching the subquery alias -->
                                        <th id="t.id"            class="text-center sorting">Sl.NO</th>
                                        <th id="t.satate_id"     class="text-center sorting">State</th>
                                        <th id="t.district_id"   class="text-center sorting">District</th>
                                        <th id="t.block_id"      class="text-center sorting">Block</th>
                                        <th id="t.gp_id"         class="text-center sorting">Gramapanchayat</th>
                                        <th id="t.village_id"    class="text-center sorting">Village</th>
                                        <th id="t.habitat_name"  class="text-center sorting">Habitat</th>
                                        <th id="t.unit"          class="text-center sorting">Unit</th>
                                        <th id="t.complete_date" class="text-center">Complete Date</th>
                                        <th id="t.raised"        class="text-center">Raised</th>
                                        <th id="t.accept"        class="text-center">Accept</th>
                                        <th id="t.pending"       class="text-center">Pending</th>
                                        <th id="t.status"        class="text-center">Status</th>
                                        <th id="t.om_start"      class="text-center">O&amp;M Start Date</th>
                                        <th id="t.acpt_btn"      class="text-center">Acpt</th>
                                        <th id="t.test_btn"      class="text-center">Testing</th>
                                        <th id="t.ops_btn"       class="text-center">Operations</th>
                                        <!-- FIX BUG 6: hidden inputs removed from here, placed above the table -->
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
        </div>
    </section>

    <!-- Accept Modal -->
    <div class="modal fade" id="acceptModal" tabindex="-1" role="dialog">
        <!-- Content loaded via AJAX -->
    </div>

    <!-- Assignment Modal -->
    <div class="modal fade" id="assignmentModal" tabindex="-1" role="dialog">
        <!-- Content loaded via AJAX -->
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>

<!-- =====================================================================
     SCRIPT 1 — Event handlers, validation, column-filter IIFE
     FIX BUG 1: Proper semicolon separation between document.ready and IIFE
     FIX BUG 2: Removed the duplicate load_data() — it is called ONCE here
     ===================================================================== -->
<script>
(function($) {
    // ==================== DOCUMENT READY ====================
    $(document).ready(function() {

        // Initial data load — only place load_data() is called on boot
        load_data();

        // ==================== ACCEPT BUTTON CLICK HANDLER ====================
        $(document).on('click', '.acpt-btn', function(e) {
            e.preventDefault();                         // safety

            var rowId   = $(this).data('row-id');
            var habitat = $(this).data('habitat');
            var distId  = $(this).data('dist');
            var blkId   = $(this).data('blk');
            var gpId    = $(this).data('gp');
            var vlgId   = $(this).data('vlg');
            var prjId   = '<?php echo intval($prj_id); ?>';
            var subprjId= '<?php echo intval($subprj_id); ?>';

            // Show spinner immediately
            $('#acceptModal').html(
                '<div class="modal-dialog">' +
                '<div class="modal-content">' +
                '<div class="modal-body text-center">' +
                '<i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading...</p>' +
                '</div></div></div>'
            ).modal('show');

            // Load accept form via AJAX
            $.ajax({
                url: 'load_accept_form.php',
                method: 'POST',
                data: {
                    row_id:    rowId,
                    habitat:   habitat,
                    prj_id:    prjId,
                    subprj_id: subprjId,
                    dist_id:   distId,
                    blk_id:    blkId,
                    gp_id:     gpId,
                    vlg_id:    vlgId
                },
                success: function(response) {
                    $('#acceptModal').html(response);
                    // Re-show in case modal was already open (replace content)
                    if(!$('#acceptModal').hasClass('in') && !$('#acceptModal').hasClass('show')) {
                        $('#acceptModal').modal('show');
                    }
                },
                error: function(xhr, status, error) {
                    $('#acceptModal').modal('hide');
                    alert('Error loading accept form. Please try again.\n' + status + ': ' + error);
                }
            });
        });

        // ==================== ASSIGNMENT BUTTON CLICK HANDLER ====================
        $(document).on('click', '.assign-btn', function(e) {
            e.preventDefault();

            // Check CMC valuation first
            var cmcValue = $('#cmc_per').val();
            var modeVal  = $('#mode').val();

            if(cmcValue === '' || modeVal === '') {
                alert("First Give Valuation Of Respective Project");
                return false;
            }

            var rowId   = $(this).data('row-id');
            var habitat = $(this).data('habitat');
            var distId  = $(this).data('dist');
            var blkId   = $(this).data('blk');
            var gpId    = $(this).data('gp');
            var vlgId   = $(this).data('vlg');
            var prjId   = '<?php echo intval($prj_id); ?>';
            var subprjId= '<?php echo intval($subprj_id); ?>';

            // Show spinner
            $('#assignmentModal').html(
                '<div class="modal-dialog">' +
                '<div class="modal-content">' +
                '<div class="modal-body text-center">' +
                '<i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading...</p>' +
                '</div></div></div>'
            ).modal('show');

            $.ajax({
                url: 'load_assignment_form.php',
                method: 'POST',
                data: {
                    row_id:    rowId,
                    habitat:   habitat,
                    prj_id:    prjId,
                    subprj_id: subprjId,
                    dist_id:   distId,
                    blk_id:    blkId,
                    gp_id:     gpId,
                    vlg_id:    vlgId
                },
                success: function(response) {
                    $('#assignmentModal').html(response);
                    if(!$('#assignmentModal').hasClass('in') && !$('#assignmentModal').hasClass('show')) {
                        $('#assignmentModal').modal('show');
                    }
                },
                error: function(xhr, status, error) {
                    $('#assignmentModal').modal('hide');
                    alert('Error loading assignment form. Please try again.\n' + status + ': ' + error);
                }
            });
        });

        // ============================================================
        // NOTE: The old "ACCEPT INPUT VALIDATION", "REVIEW INPUT
        // VALIDATION", and "checkOMDateTrigger" blocks have been
        // removed — they referenced IDs that do not exist on this page.
        // The modal (load_accept_form.php) contains its own correct
        // validation with properly namespaced IDs.
        // ============================================================

        // ==================== TESTING ASSIGNMENT FORM VALIDATION ====================
        $(document).on('click', '#testsbmt', function(e) {
            var projectType     = $('#type_project').val();
            var testPeriodically= $('#periodically_test').val();
            var assignedPerson  = $('#person_assigned').val();
            var mode            = $('#mode_test').val();
            var initialMonth    = $('#1st_month').val();

            // Reset all borders first
            $('#type_project, #periodically_test, #person_assigned, #mode_test, #1st_month')
                .css("border", "1px solid #D3D3D3");

            if(!projectType || projectType == '0') {
                $('#type_project').css("border", "2px solid #ec1313");
                alert("Please provide project type");
                $('#type_project').focus();
                return false;
            }
            if(!testPeriodically || testPeriodically == '0') {
                $('#periodically_test').css("border", "2px solid #ec1313");
                alert("Please provide maintenance required");
                $('#periodically_test').focus();
                return false;
            }
            if(!assignedPerson || assignedPerson == '0') {
                $('#person_assigned').css("border", "2px solid #ec1313");
                alert("Provide operator name");
                $('#person_assigned').focus();
                return false;
            }
            if(!mode || mode == '0') {
                $('#mode_test').css("border", "2px solid #ec1313");
                alert("Provide mode");
                $('#mode_test').focus();
                return false;
            }
            if(!initialMonth) {
                $('#1st_month').css("border", "2px solid #ec1313");
                alert("Select date");
                $('#1st_month').focus();
                return false;
            }
            return true;
        });

        // ==================== BACKWASH ASSIGNMENT FORM VALIDATION ====================
        $(document).on('click', '#washsbmt', function(e) {
            var testPeriodically = $('#main_periodic').val();
            var assignedPerson   = $('#person_operating').val();
            var mode             = $('#mode_back_wash').val();
            var weekday          = $('#weekday').val();

            // Reset all borders first
            $('#main_periodic, #person_operating, #mode_back_wash, #weekday')
                .css("border", "1px solid #D3D3D3");

            if(!testPeriodically || testPeriodically == '0') {
                $('#main_periodic').css("border", "2px solid #ec1313");
                alert("Please provide maintenance required");
                $('#main_periodic').focus();
                return false;
            }
            if(!assignedPerson || assignedPerson == '0') {
                $('#person_operating').css("border", "2px solid #ec1313");
                alert("Provide operator name");
                $('#person_operating').focus();
                return false;
            }
            if(!mode || mode == '0') {
                $('#mode_back_wash').css("border", "2px solid #ec1313");
                alert("Provide mode");
                $('#mode_back_wash').focus();
                return false;
            }
            if(!weekday) {
                $('#weekday').css("border", "2px solid #ec1313");
                alert("Select week");
                $('#weekday').focus();
                return false;
            }
            return true;
        });

    }); // ← end of $(document).ready — note the clean semicolon

    // ==================== NUMBER VALIDATION (global helper) ====================
    // Still called via onkeypress="return validateNumber(event)" in modals
    window.validateNumber = function(event) {
        var key = window.event ? event.keyCode : event.which;
        if (event.keyCode === 8 || event.keyCode === 46) {   // Backspace / Delete
            return true;
        } else if (key < 48 || key > 57) {                   // not 0-9
            return false;
        }
        return true;
    };

})(jQuery);  // ← end of outer IIFE that wraps everything; jQuery passed as $

// ==================== COLUMN FILTER IIFE ====================
// FIX BUG 1: This is now a completely separate, clean IIFE — no longer
// glued to the closing of document.ready.
(function() {
    var th = $('#listing_tableID th').map(function() {
        return $(this).text();
    }).get();

    // Append column-name checkboxes to the filter panel
    $('.table_column_filter .toggles').append(
        $.map(th, function(ele) {
            return '<label>' +
                       '<input type="checkbox" value="' + ele + '">' +
                       '<span>' + ele + '</span>' +
                   '</label>';
        }).join('')
    );

    // Check all checkboxes on page load
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        var value  = event.target.value;
        var status = event.target.checked;

        if (value === 'all') {
            $('#listing_tableID td, #listing_tableID th').toggle(status);
            $('.table_column_filter .toggles :checkbox').prop('checked', status);
        } else {
            var idx = th.indexOf(value) + 1;   // 1-based
            $('#listing_tableID td:nth-child(' + idx + '), ' +
              '#listing_tableID th:nth-child(' + idx + ')').toggle();
        }
    }

    $form.on('change', toggleColumn);
})();

// Filter icon toggle
$(".table_filtericon").on("click", function() {
    $(".table_column_filter").toggleClass("open");
});
</script>

<!-- =====================================================================
     SCRIPT 2 — Sorting + load_data + pagination
     FIX BUG 2: Removed the second $(document).ready that called
     load_data() again. load_data() is already called once in Script 1.
     ===================================================================== -->
<script>
// ==================== COLUMN SORT ====================
$('#listing_tableID th.sorting').on("click", function() {
    var currentCol = $('#col').val();

    // Reset all header sort classes
    $('#listing_tableID th').removeClass('desc asc');

    var newCol = $(this).attr("id");
    var newOrd;

    if (currentCol === newCol) {
        // Same column clicked → toggle direction
        newOrd = $(this).hasClass('asc') ? 'desc' : 'asc';
        // Note: we already stripped classes above, so check the stored ord instead
        newOrd = ($('#ord').val() === 'asc') ? 'desc' : 'asc';
    } else {
        // Different column → default to asc
        newOrd = 'asc';
    }

    $(this).addClass(newOrd);
    $('#col').val(newCol);
    $('#ord').val(newOrd);

    load_data();
});

// ==================== LOAD DATA (AJAX) ====================
function load_data(current, start) {
    var limit     = $('#maxRows').val();
    var state     = $('#st').val();
    var dist      = $('#dist').val();
    var block     = $('#blk').val();
    var gp        = $('#gp').val();
    var vlg       = $('#vill').val();
    var col       = $('#col').val();
    var ord       = $('#ord').val();
    var searchall = $('#search_input_all').val();

    var prj_id    = '<?php echo intval($prj_id); ?>';
    var subprj_id = '<?php echo intval($subprj_id); ?>';

    $.ajax({
        url: "cmc_prj_dlts_ajax.php",
        method: "POST",
        data: {
            action:    "prj_dlts",
            page:      current || '',
            limit:     limit,
            start:     start || '',
            state:     state,
            dist:      dist,
            block:     block,
            gp:        gp,
            vlg:       vlg,
            col:       col,
            ord:       ord,
            searchall: searchall,
            prj_id:    prj_id,
            subprj_id: subprj_id
        },
        beforeSend: function() {
            $('#listing_tableID tbody').html(
                '<tr><td colspan="17" class="text-center">' +
                '<div id="preloader-background">' +
                '<div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>' +
                '<svg id="centre-logo" width="0.833in" height="0.931in">' +
                '<image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />' +
                '</svg></div>' +
                '</td></tr>'
            );
        },
        success: function(data) {
            var obj = jQuery.parseJSON(data);
            $('#listing_tableID tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
        },
        error: function(xhr, status, error) {
            $('#listing_tableID tbody').html(
                '<tr><td colspan="17" class="text-center text-danger">AJAX Error: ' + status + '</td></tr>'
            );
        }
    });
}

// ==================== PAGINATION ====================
function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
}

// FIX BUG 2: No second document.ready calling load_data() here.
// The single load_data() call lives in Script 1's document.ready.
</script>