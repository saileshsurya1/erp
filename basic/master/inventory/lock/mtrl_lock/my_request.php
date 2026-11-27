<?php
    require_once('../../../../auth.php'); 
    require_once('../../../../config.php');
    require_once '../../../../new_header.php'; 
    include_once('../../../../approvalmatrixfunction.php');
    include_once('mtrl_lock_count_function.php');
?>

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title>My Request : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">
<style>
    #alltab .table-responsive {
        overflow-x: auto !important;
    }

    #pro_id thead {
        position: sticky;
        top: 0px;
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

    #tab_head {
        max-height: 500px;
        overflow-y: auto;
    }

</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success p-3 fw-bolder text-center">My Material Lock Request</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php
                                    if (!(isset($_GET['my_req_type'])) && $_GET['my_req_type'] == ""){
                                    $atv = 'active';
                                    }else $atv = "";
                                    if ((isset($_GET['my_req_type'])) && $_GET['my_req_type'] == "pending") {
                                    $pntv = 'active';
                                    }else $pntv = "";
                                    if ((isset($_GET['my_req_type'])) && $_GET['my_req_type'] == "approved") {
                                    $aptv = 'active';
                                    }else $aptv = "";
                                    if ((isset($_GET['my_req_type'])) && $_GET['my_req_type'] == "recheck") {
                                    $rctv = 'active';
                                    }else $rctv = "";
                                    if ((isset($_GET['my_req_type'])) && $_GET['my_req_type'] == "hold") {
                                    $hltv = 'active';
                                    }else $hltv = "";
                                    if ((isset($_GET['my_req_type'])) && $_GET['my_req_type'] == "rejected") {
                                    $rjtv = 'active';
                                    } else $rjtv = "";
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="my_request.php" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = myRequest($con, $sessionid, "all"); ?></span></a></li>
                                <li class="<?php echo  $pntv; ?>"><a href="my_request.php?my_req_type=pending" onclick="tabfunction('10')">Pending <span class="badge"><?php echo $count = myRequest($con, $sessionid, "pending"); ?></span></a></li>
                                <li class="<?php echo  $aptv; ?>"><a href="my_request.php?my_req_type=approved" onclick="tabfunction('10')">Approved <span class="badge"><?php echo $count = myRequest($con, $sessionid, "approved"); ?></span></a></li>
                                <li class="<?php echo  $rctv; ?>"><a href="my_request.php?my_req_type=recheck" onclick="tabfunction('10')">Recheck <span class="badge"><?php echo $count = myRequest($con, $sessionid, "recheck"); ?></span></a></li>
                                <li class="<?php echo  $hltv; ?>"><a href="my_request.php?my_req_type=hold" onclick="tabfunction('10')">Hold <span class="badge"><?php echo $count = myRequest($con, $sessionid, "hold"); ?></span></a></li>
                                <li class="<?php echo $rjtv; ?>"><a href="my_request.php?my_req_type=rejected" onclick="tabfunction('0')">Rejected <span class="badge"><?php echo myRequest($con, $sessionid, "rejected"); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="my_req" id="my_req" value="<?php echo $_GET['my_req'] ?>">
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <button onclick="javascript:location.href='add_mtrl_lock.php'" class="btn btn-success btn-xs fw-bolder">ADD MATERIAL LOCK</button>
                                <a onclick="downloadfile(1)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadfile(2);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <!-- <a onclick="downloadfile(3)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div id="listing_reqtab">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date"   onChange="load_data('', 0)" onkeydown="return false"/>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" onkeydown="return false;" onpaste="return false;"/>
                                                    </div>  
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="unq_id" class="form-control select2" id="unq_id" onChange="load_data('', 0)">
                                                            <option value="">Select Unique ID</option>
                                                            <?php
                                                                $mtrl_qry2 = mysqli_query($con,"SELECT unq_id FROM invt_mtrl_lock");
                                                                while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                    echo "<option value='".$mat->unq_id."'>".$mat->unq_id."</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="mtrl_nm" class="form-control select2" id="mtrl_nm" onChange="load_data('', 0)">
                                                            <option value="">Select Material</option>
                                                            <?php
                                                                $mtrl_qry2 = mysqli_query($con,"SELECT m.id, m.material_name FROM prj_material m WHERE m.status='1'");
                                                                while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                    echo "<option value='".$mat->id."'>".$mat->material_name."</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="hsn" class="form-control select2" id="hsn" onChange="load_data('', 0)">
                                                            <option value="">Select HSN</option>
                                                            <?php
                                                                $mtrl_qry2 = mysqli_query($con,"SELECT DISTINCT `hsn_code` FROM `invt_mtrl_lock`");
                                                                while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                    echo "<option value='".$mat->hsn_code."'>".$mat->hsn_code."</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="uom" class="form-control select2" id="uom" onChange="load_data('', 0)">
                                                            <option value="">Select UOM</option>
                                                            <?php
                                                                $mtrl_qry2 = mysqli_query($con,"SELECT `name` FROM `target_mstr_uom`");
                                                                while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                    echo "<option value='".$mat->name."'>".$mat->name."</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="req_prsn" id="req_prsn" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Created By--- </option>
                                                            <?php
                                                                $query = "SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 UNION SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 ORDER BY id ASC";
                                                                $result = mysqli_query($con, $query);
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    $details = $fetch->name;
                                                                    if (!empty($fetch->dept_name) && !empty($fetch->position) && !empty($fetch->employee_id)) {
                                                                        $details .= ' (' . $fetch->dept_name . ', ' . $fetch->position . ', ' . $fetch->employee_id . ')';
                                                                    }
                                                                    if ($fetch->status == '0') {
                                                                        $details .= ' (Resigned)';
                                                                    }
                                                            ?>
                                                                <option value="<?=$fetch->id?>"><?=$details?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="status" id="status" class="form-control select2" onchange="load_data('', 0)">
                                                            <option value="">All Status</option>
                                                            <option value="0,2">Pending</option>
                                                            <option value="1">Approved</option>
                                                            <option value="3">Recheck</option>
                                                            <option value="4">Hold</option>
                                                            <option value="6">Rejected</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="load_data()" placeholder="Search.." class="form-control">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" >10</option>
                                                            <option value="25" >25</option>
                                                            <option value="50" >50</option>
                                                            <option value="100">100</option>
                                                            <option value="200" >200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="pull-right form-group">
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
                                    <div class="table-responsive" id="tab_head">
                                        <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center" >Sl No.</th>
                                                    <th class="text-center" id="unq_id">Unique ID</th>
                                                    <th class="text-center" id="mtrl_nm">Material Name</th>
                                                    <th class="text-center" id="hsn">HSN Code</th>
                                                    <th class="text-center" id="uom">UOM</th>
                                                    <th class="text-center" id="eff_dt">Effective Date</th>
                                                    <th class="text-center" id="crt_prsn">Created By</th>
                                                    <th class="text-center" id="crt_on">Created On</th>
                                                    <th class="text-center" id="status">Active/In-active Status</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" id="status">Pending With</th>
                                                    <th class="text-center" id="status">Stage Remark</th>
                                                    <th class="text-center">Operation</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $result1 = "SELECT x.*, y.fullname, m.material_name FROM invt_mtrl_lock x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN prj_material m ON x.mtrl_name = m.id WHERE x.created_by = '$sessionid'";
                                                if(isset($_GET['my_req_type']) && $_GET['my_req_type'] == 'pending'){
                                                    $result1 .= " AND x.status IN(0,2)";
                                                }
                                                else if($_GET['my_req_type'] == 'approved'){
                                                    $result1 .= " AND x.status = 1";
                                                }
                                                else if($_GET['my_req_type'] == 'recheck'){
                                                    $result1 .= " AND x.status = 3";
                                                }
                                                else if($_GET['my_req_type'] == 'hold'){
                                                    $result1 .= " AND x.status = 4";
                                                }
                                                else if($_GET['my_req_type'] == 'rejected'){
                                                    $result1 .= " AND x.status = 6";
                                                }else{
                                                    $result1;
                                                }
                                            ?>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <br>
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
<?php require_once('../../../../new_footer.php'); ?>

<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fromDate = document.getElementById("from_date");
        const toDate = document.getElementById("to_date");
        const today = new Date().toISOString().split('T')[0];
        fromDate.max = today;
        toDate.max = today;

        fromDate.addEventListener("change", function() {
            const fromVal = fromDate.value;
            if (fromVal) {
                toDate.min = fromVal;
                if (toDate.value && toDate.value < fromVal) toDate.value = fromVal;
            } else {
                toDate.removeAttribute("min");
            }
        });

        toDate.addEventListener("change", function() {
            const toVal = toDate.value;
            if (toVal) {
                fromDate.max = toVal > today ? today : toVal;
                if (fromDate.value && fromDate.value > toVal) fromDate.value = toVal;
            } else {
                fromDate.max = today;
            }
        });
    });
</script>

<script>
    // GET ALL COLUMN NAMES
    let th = $('#pro_id th').map(function () {
        return $(this).text();
    }).get();

    // APPEND COLUMN NAMES TO FILTER
    let thElements = $('#pro_id th');
    $('.table_column_filter .toggles').append(
        $.map(th, function (ele, index) {
            let isTempClass = thElements.eq(index).hasClass('temp');
            return `<label>
                <input type="checkbox" value="${ele}" ${isTempClass ? '' : 'checked'}>
                <span>${ele}</span>
            </label>`;
        }).join('')
    );

    function saveVisibleColumns() {
        let visible = $('.table_column_filter .toggles :checkbox:checked').map(function () {
            return $(this).val();
        }).get();

        sessionStorage.setItem('myreq_manpwr_asign_visibleColumns', JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('myreq_manpwr_asign_visibleColumns') || 'null');
        if (!savedColumns) return;
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#pro_id th').map(function () {
            return $(this).text().trim();
        }).get();

        th.forEach(function (columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#pro_id td:nth-child(' + (index + 1) + '), #pro_id th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
            $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
        });

        if (savedColumns.length === th.length) {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
        } else {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
        }
    }

    // CHECK ALL CHECKBOXES WHEN PAGE LOAD (except temp class)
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
        saveVisibleColumns();
    }

    $form.on('change', toggleColumn);

    $(".table_filtericon").click("on", function () {
        $(".table_column_filter").toggleClass("open");
    });

    $(document).on("click", function (event) {
        var trigger = $(".table_filtericon");
        var panel = $(".table_column_filter");
        if (!trigger.is(event.target) && trigger.has(event.target).length === 0 &&
            !panel.is(event.target) && panel.has(event.target).length === 0) {
            panel.removeClass("open");
        }
    });

    // Apply saved column visibility on page load
    applyColumnVisibility();
</script>

<script>
    function load_data(current='', start=''){
        localStorage.setItem("current", current);
        localStorage.setItem("start", start);

        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "invt_my_mtrl_lock";
        if(start != ""){
            var start = "<?php echo $_SESSION['pgNumIMMLK']; ?>";
        } 
        var query = <?php echo json_encode($result1); ?>;
        var matrlMyreqType = "<?php echo isset($_GET['my_req_type']) ? $_GET['my_req_type'] : ''; ?>";
        var ltr_tab = (matrlMyreqType === 'pending') ? 'pending' :
                        (matrlMyreqType === 'approved') ? 'approved' :
                        (matrlMyreqType === 'recheck') ? 'recheck' :
                        (matrlMyreqType === 'hold') ? 'hold' :
                        (matrlMyreqType === 'rejected') ? 'rejected' :
                        (matrlMyreqType === '') ? 'myrequst' :
                        'other';
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var unq_id = $('#unq_id').val();
        var mtrl_nm = $('#mtrl_nm').val();
        var hsn = $('#hsn').val();
        var uom = $('#uom').val();
        var req_prsn = $('#req_prsn').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();
        if(fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if(fdt != '') {
            var today = new Date().toISOString().slice(0, 10);
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + today + "'";
        } else if(tdt != '') {
            query += " AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        if(unq_id != '') {
            query += " AND x.unq_id = '" + unq_id + "'";
        }
        if(mtrl_nm != '') {
            query += " AND x.mtrl_name = '" + mtrl_nm + "'";
        }
        if(hsn != '') {
            query += " AND x.hsn_code = '" + hsn + "'";
        }
        if(uom != '') {
            query += " AND x.uom = '" + uom + "'";
        }
        if(req_prsn != '') {
            query += " AND x.created_by = '" + req_prsn + "'";
        }
        if (status != '') {
            if (status == "all") {
                query += " AND 1=1";
            } else if (status.indexOf(',') !== -1) {
                // for values like "0,2" or "1,11"
                query += " AND x.status IN (" + status + ")";
            } else {
                // for single values
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            var possibleFormats = [
                'D/M/YYYY', 'D-M-YYYY', 'DD/MM/YYYY', 'DD-MM-YYYY',
                'YYYY-MM-DD', 'YYYY/MM/DD',
                'D/M/YYYY HH:mm', 'D-M-YYYY HH:mm', 'YYYY-MM-DD HH:mm',
                'D/M/YYYY HH:mm:ss', 'D-M-YYYY HH:mm:ss', 'YYYY-MM-DD HH:mm:ss', 'HH:mm:ss'
            ];
            var isDate = false;
            for (var i = 0; i < possibleFormats.length; i++) {
                var date = moment(altbsurch, possibleFormats[i], true);
                if (date.isValid()) {
                    if (altbsurch.includes(':') && altbsurch.includes('-')) {
                        var formattedDateTime = date.format('YYYY-MM-DD HH:mm:ss');
                        query += " AND x.created_on = '" + formattedDateTime + "'";
                    } else if (altbsurch.includes(':')) {
                        var formattedTime = date.format('HH:mm:ss');
                        query += " AND SUBSTRING(x.created_on, 12, 8) = '" + formattedTime + "'";
                    } else {
                        var formattedDate = date.format('YYYY-MM-DD');
                        query += " AND (DATE(x.created_on) = '" + formattedDate + "'" +
                                " OR DATE(x.eff_date) = '" + formattedDate + "')";
                    }
                    isDate = true;
                    break;
                }
            }

            if (!isDate) {
                var dayMatch = altbsurch.match(/^([0-2]?[0-9]|3[0-1])$/);
                var monthMatch = altbsurch.match(/^(0?[1-9]|1[0-2])$/);
                var yearMatch = altbsurch.match(/^(19|20)\d{2}$/);

                if (yearMatch) {
                    query += " AND (YEAR(x.created_on) = '" + altbsurch + "'" +
                            " OR YEAR(x.eff_date) = '" + altbsurch + "')";
                    isDate = true;
                } else if (monthMatch) {
                    query += " AND (MONTH(x.created_on) = '" + parseInt(altbsurch) + "'";
                            " OR MONTH(x.eff_date) = '" + month + "')";
                    isDate = true;
                } else if (dayMatch) {
                    query += " AND (DAY(x.created_on) = '" + parseInt(altbsurch) + "'";
                            " OR DAY(x.eff_date) = '" + day + "')";
                    isDate = true;
                }
            }

            if (!isDate) {
                query += " AND (m.material_name LIKE '%" + altbsurch + "%' " +
                            "OR x.unq_id LIKE '%" + altbsurch + "%' " +
                            "OR x.hsn_code LIKE '%" + altbsurch + "%' " +
                            "OR x.uom LIKE '%" + altbsurch + "%' " +     
                            "OR y.fullname LIKE '%" + altbsurch + "%')";
            }
        }
        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.created_on DESC";
        }
        if(field == 'unq_id'){
            query += " ORDER BY x.id";
        }
        if(field == 'mtrl_nm'){
            query += " ORDER BY m.material_name";
        }
        if(field == 'hsn'){
            query += " ORDER BY x.hsn_code";
        }
        if(field == 'uom'){
            query += " ORDER BY x.uom";
        }
        if(field == 'eff_dt'){
            query += " ORDER BY x.eff_date";
        }
        if(field == 'crt_prsn'){
            query += " ORDER BY y.fullname";
        }
        if(field == 'crt_on'){
            query += " ORDER BY x.created_on";
        }
        if(field == 'status'){
            query += " ORDER BY x.status";
        }
        query += sortby;
        //console.log(query);
        let reloadCount = localStorage.getItem("reloadCount") || 0;
        $.ajax({
            url: "get_my_request.php",
            method: "POST",                   
            data: {query: query, page: current, limit: limit, pageName: pgNm, start: start, ltr_tab: ltr_tab},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success: function(data) {
                var obj = jQuery.parseJSON(data);         
               // console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#modals_container').html(obj['modals']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
                // Convert count to number
                reloadCount = parseInt(reloadCount);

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
                        localStorage.removeItem("start");
                        localStorage.removeItem("current");
                    }, 1000);
                } else {
                    localStorage.removeItem("reloadCount");
                    localStorage.removeItem("start");
                    localStorage.removeItem("current");
                }
            }
        })
    }
    function navPage(current){
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function(){
        load_data(); 
        $('#pro_id th[id]').addClass('sorting');            
    });

    $('#pro_id th[id]').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else{
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc'); 
        }
        load_data();                                                                                                                                   
    });
</script>

<script>
    var module_dtls = '';
    var matrlMyreqType = "<?php echo isset($_GET['my_req_type']) ? $_GET['my_req_type'] : ''; ?>";
    var ltr_tab = (matrlMyreqType === 'pending') ? 'pending' :
                    (matrlMyreqType === 'approved') ? 'approved' :
                    (matrlMyreqType === 'recheck') ? 'recheck' :
                    (matrlMyreqType === 'hold') ? 'hold' :
                    (matrlMyreqType === 'rejected') ? 'rejected' :
                    (matrlMyreqType === '') ? 'myrequst' :
                    'other';
    if(ltr_tab == 'pending'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php?my_req_type=pending";
    }
    else if(ltr_tab == 'approved'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php?my_req_type=approved";
    }
    else if(ltr_tab == 'recheck'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php?my_req_type=recheck";
    }
    else if(ltr_tab == 'hold'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php?my_req_type=hold";
    }
    else if(ltr_tab == 'rejected'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php?my_req_type=rejected";
    }
    else if(ltr_tab == 'myrequst'){
        module_dtls = "master/inventory/lock/mtrl_lock/my_request.php";
    }
    var module = "Master Data";
    var sub_module = "Inventory";
    var sub_sub_module = "Lock";
    var sub_sub_module2 = "Material Lock/My Request"; 
    var sts_dtls = "Download Excel/PDF";
    //var module_dtls = "project/panel/matrl_myreq.php";
    var sessionid = "<?php echo $sessionid; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
    function downloadfile(val) {
        var query = "<?php echo $result1;?>";
        var matrlMyreqType = "<?php echo isset($_GET['my_req_type']) ? $_GET['my_req_type'] : ''; ?>";
        var ltr_tab = (matrlMyreqType === 'pending') ? 'pending' :
                        (matrlMyreqType === 'approved') ? 'approved' :
                        (matrlMyreqType === 'recheck') ? 'recheck' :
                        (matrlMyreqType === 'hold') ? 'hold' :
                        (matrlMyreqType === 'rejected') ? 'rejected' :
                        (matrlMyreqType === '') ? 'myrequst' :
                        'other';
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var unq_id = $('#unq_id').val();
        var mtrl_nm = $('#mtrl_nm').val();
        var hsn = $('#hsn').val();
        var uom = $('#uom').val();
        var req_prsn = $('#req_prsn').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();
        if(fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if(fdt != '') {
            var today = new Date().toISOString().slice(0, 10);
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + today + "'";
        } else if(tdt != '') {
            query += " AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        if(unq_id != '') {
            query += " AND x.unq_id = '" + unq_id + "'";
        }
        if(mtrl_nm != '') {
            query += " AND x.mtrl_name = '" + mtrl_nm + "'";
        }
        if(hsn != '') {
            query += " AND x.hsn_code = '" + hsn + "'";
        }
        if(uom != '') {
            query += " AND x.uom = '" + uom + "'";
        }
        if(req_prsn != '') {
            query += " AND x.created_by = '" + req_prsn + "'";
        }
        if (status != '') {
            if (status == "all") {
                query += " AND 1=1";
            } else if (status.indexOf(',') !== -1) {
                // for values like "0,2" or "1,11"
                query += " AND x.status IN (" + status + ")";
            } else {
                // for single values
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            var possibleFormats = [
                'D/M/YYYY', 'D-M-YYYY', 'DD/MM/YYYY', 'DD-MM-YYYY',
                'YYYY-MM-DD', 'YYYY/MM/DD',
                'D/M/YYYY HH:mm', 'D-M-YYYY HH:mm', 'YYYY-MM-DD HH:mm',
                'D/M/YYYY HH:mm:ss', 'D-M-YYYY HH:mm:ss', 'YYYY-MM-DD HH:mm:ss', 'HH:mm:ss'
            ];
            var isDate = false;
            for (var i = 0; i < possibleFormats.length; i++) {
                var date = moment(altbsurch, possibleFormats[i], true);
                if (date.isValid()) {
                    if (altbsurch.includes(':') && altbsurch.includes('-')) {
                        var formattedDateTime = date.format('YYYY-MM-DD HH:mm:ss');
                        query += " AND x.created_on = '" + formattedDateTime + "'";
                    } else if (altbsurch.includes(':')) {
                        var formattedTime = date.format('HH:mm:ss');
                        query += " AND SUBSTRING(x.created_on, 12, 8) = '" + formattedTime + "'";
                    } else {
                        var formattedDate = date.format('YYYY-MM-DD');
                        query += " AND (DATE(x.created_on) = '" + formattedDate + "'" +
                                " OR DATE(x.eff_date) = '" + formattedDate + "')";
                    }
                    isDate = true;
                    break;
                }
            }

            if (!isDate) {
                var dayMatch = altbsurch.match(/^([0-2]?[0-9]|3[0-1])$/);
                var monthMatch = altbsurch.match(/^(0?[1-9]|1[0-2])$/);
                var yearMatch = altbsurch.match(/^(19|20)\d{2}$/);

                if (yearMatch) {
                    query += " AND (YEAR(x.created_on) = '" + altbsurch + "'" +
                            " OR YEAR(x.eff_date) = '" + altbsurch + "')";
                    isDate = true;
                } else if (monthMatch) {
                    query += " AND (MONTH(x.created_on) = '" + parseInt(altbsurch) + "'";
                            " OR MONTH(x.eff_date) = '" + month + "')";
                    isDate = true;
                } else if (dayMatch) {
                    query += " AND (DAY(x.created_on) = '" + parseInt(altbsurch) + "'";
                            " OR DAY(x.eff_date) = '" + day + "')";
                    isDate = true;
                }
            }

            if (!isDate) {
                query += " AND (m.material_name LIKE '%" + altbsurch + "%' " +
                            "OR x.unq_id LIKE '%" + altbsurch + "%' " +
                            "OR x.hsn_code LIKE '%" + altbsurch + "%' " +
                            "OR x.uom LIKE '%" + altbsurch + "%' " +     
                            "OR y.fullname LIKE '%" + altbsurch + "%')";
            }
        }
        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.created_on DESC";
        }
        if(field == 'unq_id'){
            query += " ORDER BY x.id";
        }
        if(field == 'mtrl_nm'){
            query += " ORDER BY m.material_name";
        }
        if(field == 'hsn'){
            query += " ORDER BY x.hsn_code";
        }
        if(field == 'uom'){
            query += " ORDER BY x.uom";
        }
        if(field == 'eff_dt'){
            query += " ORDER BY x.eff_date";
        }
        if(field == 'crt_prsn'){
            query += " ORDER BY y.fullname";
        }
        if(field == 'crt_on'){
            query += " ORDER BY x.created_on";
        }
        if(field == 'status'){
            query += " ORDER BY x.status";
        }
        query += sortby;
        if (val == 1){
            $.ajax({
                url: "download_mtrl_lock_excel.php",
                method: "POST",
                data: {
                    query: query
                },
                success: function(data) {
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Material Lock My Request Excel.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
            allActivity('Excel Data');
        }
        // else if(val == 3){
        //     $.ajax({
        //         url: "download_mtrl_lock_excel_all.php",
        //         method: "POST",
        //         data: {
        //             query: query
        //         },
        //         success: function(data) {
        //             var blob = new Blob([data], {
        //                 type: 'text/csv'
        //             });
        //             var link = document.createElement('a');
        //             link.href = window.URL.createObjectURL(blob);
        //             link.download = 'Material Lock My Request All Excel.csv';
        //             document.body.appendChild(link);
        //             link.click();
        //             document.body.removeChild(link);
        //         }
        //     })
        //     allActivity('All Excel Data');
        // }
        else if(val == 2){
            value = 1;
            window.location.href = 'download_mtrl_lock_pdf.php?query=' + encodeURIComponent(query)  + '&value=' + encodeURIComponent(value);
            allActivity('PDF Data');
        }
    }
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