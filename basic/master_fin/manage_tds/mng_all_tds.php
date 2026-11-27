<?php
require_once ('../../auth.php');
require_once ('../../authadmin.php');
require_once ('../../config.php');
require_once ('../../new_header.php');
include_once('../../approvalmatrixfunction.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$empid = $_SESSION['ERP_SESS_ID'];
?>
<script>
$(document).ready(function() {
    startclock();
})
</script>

<style type="text/css">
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

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Manage All TDS : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <input type="hidden" 
                            name="page_type" 
                            id="page_type" 
                            value="all">

                             <?php
                                    $allquery = mysqli_query($con,"SELECT id FROM master_tds");
                                    $allrec = mysqli_num_rows($allquery);
                                    
                                ?>
                            <ul class="nav nav-tabs" id="menu">
                                <li class="active" id="menu_all"><a href="mng_tds_listing.php?page_type=all" class="btn btn-md" onclick="tabfunction('10')">All <span class="badge" id="all_count_badge"><?php echo $allrec; ?></span></a></li>
                            </ul>

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage ALL TDS</h4>
                        </div>
                        <div lass="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION['ERP_SESS_ID'];?>>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download PDF with all field"><i
                                        class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #ea5455;"></i></a>
                               
                                         <a href="mng_tds.php" class="btn btn-primary btn-xs fw-bolder" id="add_tds">Add TDS</a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <!--
                                    ------------------------------------------
                                    ***Filter section starts here***
                                    ------------------------------------------
                                    -->
                                    <div class="row">
                                        <input type="hidden" id="currentstatus" value="">
                                        <input type="hidden" id="sess_id" value="<?php echo $empid; ?>">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <select id="subtype" class="form-control" onchange="load_data('',0)">
                                                <option value="">Sub Type</option>
                                                <?php
                                                    $qry = mysqli_query($con, '
                                                    SELECT DISTINCT fin_grouping_subtype_id,subtypenm
                                                    FROM master_tds
                                                    ORDER BY subtypenm ASC
                                                    ');
                                                    while ($row = mysqli_fetch_assoc($qry)) {
                                                        echo '<option value="' . $row['fin_grouping_subtype_id'] . '">
                                                    ' . $row['subtypenm'] . '
                                                    </option>';
                                                    }
                                                    ?>
                                            </select>
                                        </div>

                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <select id="created_by" class="form-control" onchange="load_data('',0)">
                                                <option value="">Created By</option>
                                                <?php 
                                                $query = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status
                                                          FROM hr_employee_service_register x
                                                          JOIN mstr_emp y ON x.emp_name = y.id
                                                          JOIN hr_department d ON x.department_id = d.id
                                                          WHERE x.ref_id = 0 AND y.status = '1'
                                                          UNION
                                                          SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status
                                                          FROM hr_employee_service_register x
                                                          JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
                                                          JOIN hr_department d ON x.department_id = d.id
                                                          WHERE x.ref_id <> 0 AND y.status = '1'
                                                          ORDER BY id ASC";
                                                
                                                $sql = mysqli_query($con, $query);
                                                while ($data = mysqli_fetch_object($sql)) {
                                                    echo '<option value="' . $data->id . '">' . $data->name . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                                            <div class="num_rows">
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    
                                                    <option value="10"
                                                        <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200
                                                    </option>
                                                    <option value="500"
                                                        <?php if($_SESSION['maxRow']=='500'){echo "selected";}?>>ALL
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 d-flex align-items-center" style="gap:8px;">
                                            <!-- Reload Button -->
                                            <a class="btn btn-bitbucket"
                                            style="width:36px; height:34px; display:inline-flex; align-items:center; justify-content:center;"
                                            onclick="window.location.reload();">
                                                <i class="fa-duotone fa-arrows-rotate"></i>
                                            </a>
                                            <!-- Filter Icon -->
                                            <div class="dropdown" style="position: relative;">
                                                <span class="table_filtericon"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    style="cursor:pointer;">
                                                    <i class="fa fa-filter btn btn-success"
                                                    style="width:36px; height:34px; display:inline-flex; align-items:center; justify-content:center;"
                                                    aria-hidden="true"></i> 
                                                </span>
                                                <!-- Filter Dropdown -->
                                                <div class="table_column_filter dropdown-menu dropdown-menu-right p-3"
                                                    style="min-width:200px;">

                                                    <div class="toggles">
                                                        <label style="display:flex; align-items:center; gap:8px;">
                                                            <input type="checkbox" value="all">
                                                            <span>All</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--
                                    -----------------------------------------
                                    ***Filter section ends here***
                                    -----------------------------------------
                                    -->
                                </div>
                                <input id="query" type="hidden" />
                                <!--
                                ------------------------------------------------
                                ***Listing table section starts here***
                                ------------------------------------------------
                                -->
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                            <th class="text-center" id="sl_no">Sl. No.</th>
                                            <th class="text-center" id="subTypenm">Sub Type Name</th>
                                            <th class="text-center" id="remark">Remarks</th>
                                            <th class="text-center" id="c_by">Created By</th>
                                            <th class="text-center" id="cdate">Created On</th>
                                            <th class="text-center" id="status">Status</th>
                                            <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            $result1 = "SELECT x.*,a.`fullname` FROM master_tds x LEFT JOIN mstr_emp a ON x.`created_by` = a.`id`";
                                        ?>

                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <!--
                                ---------------------------------------------
                                ***Listing table section ends here***
                                ---------------------------------------------
                                -->
                                <!--
                                ---------------------------------------------
                                ***Pagination section starts here***
                                ---------------------------------------------
                                -->
                                <div id="rows_count"></div>
                                <!--
                                ---------------------------------------------
                                ***Pagination section ends here***
                                ---------------------------------------------
                                -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once ('../../new_footer.php'); ?>

<script>
window.load_data = window.load_data || function() {};
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function() {

    /*
    ---------------------------------------------
    ***Tab active status section starts here***
    ---------------------------------------------
    */
    $('#menu_all').addClass('active');
    sessionStorage.setItem('current_status', 10);
    /*
    ----------------------------------------------------
    ***Tab active status section ends here***
    ----------------------------------------------------
    */

    /*
    -----------------------------------------------------
    ***Column show hide filter section starts here***
    -----------------------------------------------------
    */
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
            $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(
                value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);
    /*
    -----------------------------------------------------
    ***Column show hide filter section ends here***
    -----------------------------------------------------
    */
});
$(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
});


function handleDateSelection() {
    var startDate = document.getElementById("from_date").value;
    var endDate = document.getElementById("to_date").value;
    load_data('', 0);
}

/*
-----------------------------------------------------
***Filter query and listing ajax section starts here***
-----------------------------------------------------
*/
function load_data(current, start) {
    var limit = $('#maxRows').val();

    $('#pro_id td, #pro_id th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var pgNm = "mngrent";
    var page_type = $('#page_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo addslashes($result1); ?> ";
    if (query.toLowerCase().indexOf('where') == -1) {
        query += " WHERE 1=1 ";
    }

    // Search panel section..............
    var sess_id = $('#sess_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var subtype = $('#subtype').val();
    var created_by = $('#created_by').val();
    var status = $('#status').val();
    var altbsurch = $('#altbsurch').val();
    var pcount = "<?php echo $pcount;?>";

    if (fdt != '' && tdt != '') {
    query += " AND DATE(x.`created_at`) >= '" + fdt + "' ";
    query += " AND DATE(x.`created_at`) <= '" + tdt + "' ";
    } 
    else if (fdt != '') {
        query += " AND DATE(x.`created_at`) >= '" + fdt + "' ";
    } 
    else if (tdt != '') {
        query += " AND DATE(x.`created_at`) <= '" + tdt + "' ";
    }
    if (subtype != '') {
        query += " AND x.`fin_grouping_subtype_id` = '" + subtype + "' ";
    }

    if (created_by != '') {
        query += " AND x.`created_by` = '" + created_by + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`aprvl_status` ='" + 0 + "' OR x.`aprvl_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`aprvl_status` ='" + status + "' ";
        }
    }
    
    if (altbsurch != '') {
    query += " AND (";
    query += " x.`subtypenm` LIKE '%" + altbsurch + "%'";
    query += " OR x.`remarks` LIKE '%" + altbsurch + "%'";
    query += " OR a.`fullname` LIKE '%" + altbsurch + "%'";
    query += ")";
}

    var sortby = "";
    var field = "";
    var ascsortfield = $(".asc").attr('id');
    var descsortfield = $(".desc").attr('id');

    if (ascsortfield) {
        sortby = " ASC";
        field = ascsortfield;
    } else if (descsortfield) {
        sortby = " DESC";
        field = descsortfield;
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id`" + sortby;
    } else if (field == 'cdate') {
        query += " ORDER BY x.`created_at`" + sortby;
    } else if (field == 'c_by') {
        query += " ORDER BY x.`created_by`" + sortby;
    } else if (field == 'status') {
        query += " ORDER BY x.`status`" + sortby;
    } else {
        query += " ORDER BY x.`id` DESC";
    }
    $('#query').val(query);
    $.ajax({
        url: "ajax_tdsData.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
            page_type: page_type,
            pcount: pcount
        },
        beforeSend: function() {
            $('tbody').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            var obj = jQuery.parseJSON(data);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
            if (obj['testOuput'] !== undefined) {
                $('#all_count_badge').text(obj['testOuput']);
            }
        }

    })
}
window.load_data = load_data;
/*
-----------------------------------------------------------
***Filter query and listing ajax section ends here***
-----------------------------------------------------------
*/
/*
-----------------------------------------------------------
***Pagination click section starts here***
-----------------------------------------------------------
*/
function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
}
/*
-----------------------------------------------------------
***Pagination click section ends here***
-----------------------------------------------------------
*/
$(document).ready(function() {
    $('.select2').select2();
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

function tabfunction(val) {
    var tabvalue = val;
    sessionStorage.setItem('current_status', tabvalue);
}

function updateStatusActive(id, status) {
    var newStatus = (status == 1) ? 0 : 1;
    var statusText = (newStatus == 1) ? 'Active' : 'In Active';

    if (confirm('Are you sure you want to change this TDS status to ' + statusText + '?')) {
        $.ajax({
            url: "ajax_tds_status_toggle.php",
            method: "POST",
            data: {
                id: id,
                status: newStatus
            },
            success: function(response) {
                if ($.trim(response) == 'success') {
                    alert('TDS status changed to ' + statusText + ' successfully.');
                    load_data();
                } else {
                    alert('Unable to update TDS status.');
                }
            }
        });
    }
}

</script>
<script type="text/javascript">

function downloadexcel() {
    var val = $('#page_type').val();
    var page_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();

    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_tds/mng_tds_listing_excel.php",
        method: "POST",
        data: {
            query: query,
            sesid: session_id,
            page_type:page_type
        },
        responseType: 'blob',
        success: function(data) {
            var blob = new Blob([data], {
                type: 'text/csv'
            });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'manage_TDS.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            allActivity("Download File");
        }
    });

}
function downloadexcel_all() {
    var val = $('#page_type').val();
    var page_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();

    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_tds/mng_tds_listing_all_excel.php",
        method: "POST",
        data: {
            query: query,
            sesid: session_id,
            page_type:page_type
        },
        responseType: 'blob',
        success: function(data) {
            var blob = new Blob([data], {
                type: 'text/csv'
            });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'manage_TDS_all_excel.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            allActivity("Download File");
        }
    });

}
function downloadpdf() {
    var val = $('#page_type').val();
    var page_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();
    submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/master_fin/manage_tds/mng_tds_listing_pdf.php", query, session_id, page_type);
    allActivity("Download File");
}
function downloadpdf_all() {
    var val = $('#page_type').val();
    var page_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();
    submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/master_fin/manage_tds/mng_tds_listing_all_pdf.php", query, session_id, page_type);
    allActivity("Download File");
}
function submitTdsDownloadForm(url, query, session_id, page_type) {
    var form = $('<form>', {
        method: 'POST',
        action: url,
        target: '_blank'
    });
    form.append($('<input>', {type: 'hidden', name: 'query', value: query}));
    form.append($('<input>', {type: 'hidden', name: 'sesid', value: session_id}));
    form.append($('<input>', {type: 'hidden', name: 'page_type', value: page_type}));
    $('body').append(form);
    form.submit();
    form.remove();
}
  var module          = "Master Data";
  var sub_module      = "Finance";
  var sub_sub_module  = "";
  var sub_sub_module2 = "";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
  var module_dtls     = "master_fin/manage_tds/mng_all_tds.php";
  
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
        console.log('All Activity logged:', response);
      },
      error: function (xhr, status, error) {
        console.error('Error in All Activity AJAX request:', error);
      }
    });
}

</script>