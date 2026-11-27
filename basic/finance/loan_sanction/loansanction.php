<?php
  error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
  require_once('../../auth.php');
  require_once('../../config.php');
  include('../../workflownotif.php');
  include_once('../../approvalmatrixfunction.php');


// Your code goes here...
?>
<?php require_once('../../new_header.php'); ?>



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
<title>Limit Sanction : Suryam Group</title>
<?php

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_loan_sanction";
$histrytable = "fin_loan_sanction_history_details";
$status = "finaldd_status";
$stage = "stage_no";
$created_by = "created_by";
$tblid = 'id';
$dtlsrefidcol = "loan_sanc_id";
$dtlsstatuscol = "check_status";
$dtlsapprovercol ="created_by";
$url = "finance/loan_sanction/loansanction.php";
$menuid = getMenuById($con, $url);
$emp_id = $sessionid;
$pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,'',$created_by,$histrytable, '','',$histrytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,'');

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type']?>">

                        <?php
                                    $allquery = mysqli_query($con,"SELECT id FROM fin_loan_sanction");
                                    $allrec = mysqli_num_rows($allquery);
                                    // $prsn_id = $_SESSION['ERP_SESS_ID'];
                                    $apprvquery = mysqli_query($con,"SELECT id FROM fin_loan_sanction WHERE `finaldd_status` = '1' ");
                                    $apprvrec = mysqli_num_rows($apprvquery);

                                    $holdquery = mysqli_query($con,"SELECT x.id, m.fullname, h.loan_sanc_id, h.check_status, h.created_by as hc_by ,y.id as orgs_id, y.organisation FROM fin_loan_sanction as x LEFT JOIN fin_loan_sanction_history_details as h ON x.id = h.loan_sanc_id LEFT JOIN mstr_emp as m on m.id = x.created_by INNER JOIN mstr_emp as emp on emp.id = h.created_by INNER JOIN prj_organisation y ON y.id = x.org_id WHERE h.check_status = '4' AND x.finaldd_status= '4' AND h.created_by ='" . $sessionid . "'");
                                    $holdrec = mysqli_num_rows($holdquery);

                                    $recheckquery = mysqli_query($con,"SELECT x.id FROM fin_loan_sanction x WHERE `finaldd_status`='3'");
                                    $rchkrec = mysqli_num_rows($recheckquery);

                                    $rejcquery = mysqli_query($con,"SELECT x.id FROM fin_loan_sanction x WHERE x.`finaldd_status` = '6'");
                                    $rejcrec = mysqli_num_rows($rejcquery);
                                    
                                ?>
                            <ul class="nav nav-tabs"  id="menu">
                                <li class="active" id="menu_all"><a href="loansanction.php?pg_type=all" class="btn btn-md" onclick="tabfunction('10')">All <span class="badge"><?php echo $allrec; ?></span></a></li>

                                <li class="" id="menu_apprv"><a href="loansanction.php?pg_type=approve" class="btn btn-md" onclick="tabfunction('1')">Approved <span class="badge">  <?php echo $apprvrec; ?></span></a></li>

                                <li class="" id="menu_pending"><a href="loansanction.php?pg_type=pending" class="btn btn-md" onclick="tabfunction('0')">My Pending <span class="badge"><?php   echo $pcount; ?></span></a></li>

                                <li class="" id="menu_hold"><a href="loansanction.php?pg_type=hold" class="btn btn-md" onclick="tabfunction('2')">My Hold <span class="badge"><?php echo $holdrec; ?>
                                </span></a></li>

                                <li class="" id="menu_cancel"><a href="loansanction.php?pg_type=reject" class="btn btn-md" onclick="tabfunction('3')">Reject <span class="badge"> <?php echo $rejcrec; ?></span></a></li>

                                <li class="" id="menu_recheck"><a href="loansanction.php?pg_type=recheck" class="btn btn-md" onclick="tabfunction('4')">Recheck <span class="badge"><?php echo $rchkrec; ?></span></a></li>
                            </ul>

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Loan Limit Sanction</h4>
                        </div>
                        <div lass="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_loansanction(<?php echo $sessionid; ?>);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addloanlimit.php" class="btn btn-primary btn-xs fw-bolder">Add loan sanction</a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>

                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <div class="row">
                                        <input type="hidden" id="currentstatus" value="">
                                        <input type="hidden" id="sess_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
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
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group ">
                                                <select name="slctorg" class="form-control select2" id="slctorg"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE `status` = '1'");
                                                    while ($fetchorg= mysqli_fetch_object($slctqry)) { ?>
                                                    <option value="<?php echo $fetchorg->id; ?>">
                                                        <?php echo $fetchorg->organisation; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="sanc_id" class="form-control select2" id="sanc_id" onChange="load_data('', 0)">
                                                    <option value="">Select Sanction Id</option>
                                                    <?php
                                                        $gtrntcd = mysqli_query($con, "SELECT `sanc_id` FROM `fin_loan_sanction` ORDER BY `sanc_id` ASC");
                                                        while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                        echo '<option value="'.$fthrntcd->sanc_id.'">'.$fthrntcd->sanc_id.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="letter_no" class="form-control select2" id="letter_no" onChange="load_data('', 0)">
                                                    <option value="">--Select Letter No--</option>
                                                    <?php
                                                        $gtreqby = mysqli_query($con, "SELECT letter_no FROM `fin_loan_sanction`");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                        echo '<option value="'.$fthtreqby->letter_no.'">'.$fthtreqby->letter_no.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="bank_type" class="form-control select2" id="bank_type" onChange="load_data('', 0)">
                                                    <option value="">Select Type</option>
                                                    <option value="Bank">Bank</option>
                                                    <option value="NBFC/Others">NBFC/Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select class="form-control select2" name="instnm" id="instnm" onChange="load_data('', 0)">
                                                    <option value="">Select FINANCIAL INST NAME</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="create_by" class="form-control select2" id="create_by" onChange="load_data('', 0)">
                                                    <option value="">Select Created By</option>
                                                    <?php
                                                        $gtcreby = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` where status = '1' ");
                                                        while ($fthtcreby = mysqli_fetch_object($gtcreby)) {
                                                        echo '<option value="'.$fthtcreby->fullname.'">'.$fthtcreby->fullname.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select id="brnch" name="brnch" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">--Select Branch--</option>
                                                    <?php
                                                        $gtreqby = mysqli_query($con, "SELECT DISTINCT branch_name FROM `fin_loan_sanction`");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                        echo '<option value="'.$fthtreqby->branch_name.'">'.$fthtreqby->branch_name.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="amnt" class="form-control select2" id="amnt" onChange="load_data('', 0)">
                                                    <option value="">Select Amount</option>
                                                    <?php
                                                        $gtreqby = mysqli_query($con, "SELECT DISTINCT sanc_amt FROM `fin_loan_sanction`");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                        echo '<option value="'.$fthtreqby->sanc_amt.'">'.$fthtreqby->sanc_amt.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <?php
                                        $tttype = $_GET['pg_type'] ;?>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="status" class="form-control select2" id="status"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Status</option>
                                                    <option value="0">Pending</option>
                                                    <option value="1">Approved</option>
                                                    <option value="4">Hold</option>
                                                    <option value="3">Recheck</option>
                                                    <option value="6">Reject</option>

                                                </select>

                                            </div>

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
                                        <div class="col-lg-1 col-md-1 col-sm-2 col-xs-6">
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
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                                            <a class="btn btn-bitbucket"
                                                    onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                            </a>
                                            <span class="pull-right table_filtericon"
                                                    style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control"
                                                        aria-hidden="true"></i>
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
                                <input id="query" type="hidden" />
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                            <th class="text-center" id="sl_no">Sl. No.</th>
                                            <th class="text-center" id="org">ORGANISATION</th>
                                            <th class="text-center" id="sanc_id">Sanction ID</th>
                                            <th class="text-center" id="ltr_no">LETTER NO</th>
                                            <th class="text-center" id="fin_inst_nm">FINANCIAL INST NAME</th>
                                            <th class="text-center" id="branch">BRANCH</th>
                                            <th class="text-center" id="fin_inst_type">FIN INST TYPE</th>
                                            <th class="text-center" id="amnt">SANC AMT</th>
                                            <th class="text-center" id="st_sanc">DT OF SANC</th>
                                            <th class="text-center" id="dt_exp">DT OF EXP</th>
                                            <th class="text-center" id="cby">Created BY</th>
                                            <th class="text-center" id="created_on">Created ON</th>
                                            <th class="text-center" id="status">STATUS</th>
                                            <th class="text-center" id="status_details">Status Details</th>
                                            <th class="text-center">OPERATIONS</th>
                                            </tr>
                                        </thead>

	
                                        <?php
                                            if($_GET['pg_type'] == 'approve') {
                                                $result1 = "SELECT x.*, y.id as orgs_id, y.organisation,m.fullname FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.`finaldd_status` = '1' ";
                                            } else if($_GET['pg_type'] == 'pending'){
                                                    $stats = "(x.`finaldd_status` = '0' OR x.`finaldd_status` = '2')";
                                                    $result1 = "SELECT x.*, y.id as orgs_id, y.organisation,m.fullname FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE $stats";
                                            }else if($_GET['pg_type'] == 'reject'){
                                                $result1 = "SELECT x.*, y.id as orgs_id, y.organisation,m.fullname FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.`finaldd_status` = '6' ";
                                            }else if($_GET['pg_type'] == 'recheck'){
                                                $result1 ="SELECT x.*, y.id as orgs_id, y.organisation,m.fullname FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.`finaldd_status` = '3'";
                                            }else if($_GET['pg_type'] == 'hold'){
                                                $result1 = "SELECT x.*, m.fullname, h.loan_sanc_id, h.check_status, h.created_by as hc_by ,y.id as orgs_id, y.organisation FROM fin_loan_sanction as x INNER JOIN fin_loan_sanction_history_details as h ON x.id = h.loan_sanc_id LEFT JOIN mstr_emp as m on m.id = x.created_by LEFT JOIN mstr_emp as emp on emp.id = h.created_by LEFT JOIN prj_organisation y ON y.id = x.org_id WHERE h.check_status = '4' AND x.finaldd_status= '4' AND h.created_by ='" . $sessionid . "' ";
                                            }
                                            else {
                                                $result1 = "SELECT x.*, m.fullname, y.id as orgs_id, y.organisation FROM `fin_loan_sanction` x LEFT JOIN prj_organisation y ON x.org_id = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.id != ''";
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
<!-- /#page-wrapper -->
<?php
  require_once('../../new_footer.php');
?>
<script>
$("#bank_type").change(function() {
var bank_type = $("#bank_type").val();
if (bank_type != '') {
    $.ajax({
        url: "bank_name.php",
        data: {
            btype: bank_type
        },
        type: 'POST',
        success: function(hulk) {
            var pd = $.trim(hulk);
            $("#instnm").html(pd);
        }
    });
}
})
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function() {

    var tab_link = window.location.href;
    var tab = tab_link.split('=')[1];
    if (tab == 'approve') {
        $('#menu_apprv').addClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');
        sessionStorage.setItem('current_status', 1);

    } else if (tab == 'pending') {
        sessionStorage.setItem('current_status', 0);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').addClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'reject') {
        sessionStorage.setItem('current_status', 6);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').addClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'recheck') {
        sessionStorage.setItem('current_status', 3);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').addClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'hold') {
        sessionStorage.setItem('current_status', 4);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').addClass('active');
    } else {
        sessionStorage.setItem('current_status', 10);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').addClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    }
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

    var pgNm = "loan_sanction";
    var pg_type = $('#pg_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";

    // Search panel section..............
    var sess_id = $('#sess_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var sanc_id = $('#sanc_id').val();
    var letter_no = $('#letter_no').val();
    var bank_type = $('#bank_type').val();
    var instnm = $('#instnm').val();
    var brnch = $('#brnch').val();
    var amnt = $('#amnt').val();
    var create_by = $('#create_by').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var pcount = "<?php echo $pcount;?>";


    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`do_sanc` AS DATE) >= '" + fdt + "' AND CAST(x.`do_exp` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`do_sanc` LIKE '%" + fdt + "%'";
    } else if (tdt != '') {
        query += " AND x.`do_exp` LIKE '%" + tdt + "%'";
    }
    if (org != '') {
        query += " AND x.`org_id`  ='" + org + "'";
    }
    if (sanc_id != '') {
        query += " AND x.`sanc_id`  ='" + sanc_id + "'";
    }
    if (letter_no != '') {
        query += " AND x.`letter_no`  ='" + letter_no + "'";
    }
    if (bank_type != '') {
        query += " AND x.`fin_inst_type`  ='" + bank_type + "'";
    }
    if (instnm != '') {
        query += " AND x.`bank_nbfc_id`  ='" + instnm + "'";
    }
    if (brnch != '') {
        query += " AND x.`branch_name`  ='" + brnch + "'";
    }
    if (amnt != '') {
        query += " AND x.`sanc_amt`  ='" + amnt + "'";
    }
    if (create_by != '') {
        query += " AND m.`fullname`  ='" + create_by + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`finaldd_status` ='" + 0 + "' OR x.`finaldd_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`finaldd_status` ='" + status + "' ";
        }
    }
    if (altbsurch != '') {
        query += " AND (x.`do_sanc` LIKE '%" + altbsurch + "%' OR  x.`do_exp` LIKE '%" + altbsurch +
            "%' OR x.`letter_no` LIKE '%" + altbsurch + "%' OR x.`branch_name` LIKE '%" + altbsurch +
            "%' OR x.`sanc_amt` LIKE '%" + altbsurch + "%' OR x.`sanc_id` LIKE '%" + altbsurch + "%' OR x.`fin_inst_type` LIKE '%" + altbsurch +
            "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = " ORDER BY x.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id` ";
    }
    if (field == 'sanc_id') {
        query += " ORDER BY x.`sanc_id` ";
    }
    if (field == 'ltr_no') {
        query += " ORDER BY x.`letter_no` ";
    }
    if (field == 'fin_inst_nm') {
        query += " ORDER BY x.`bank_nbfc_id` ";
    }
    if (field == 'fin_inst_type') {
        query += " ORDER BY x.`fin_inst_type` ";
    }
    if (field == 'branch') {
        query += " ORDER BY x.`branch_name` ";
    }
    if (field == 'amnt') {
        query += " ORDER BY x.`sanc_amt` ";
    }
    if (field == 'status') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'status_details') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'org') {
        query += " ORDER BY y.`organisation` ";
    }
    if (field == 'st_sanc') {
        query += " ORDER BY x.`do_sanc` ";
    }
    if (field == 'dt_exp') {
        query += " ORDER BY x.`do_exp` ";
    }
    if (field == 'cby') {
        query += " ORDER BY m.`fullname` ";
    }
    if (field == 'created_on') {
        query += " ORDER BY x.`id` ";
    }

    query += sortby;
    //console.log(query);
    $('#query').val(query);
    $.ajax({
        url: "get_loan_sanction_data.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
            pg_type: pg_type,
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
        }
    })
}

function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current,0);
}
$(document).ready(function() {
    load_data('',0);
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


</script>
<script type="text/javascript">

function downloadexcel() {
    var tabvalue = sessionStorage.getItem('current_status');
    var session_id = $('#session_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var sanc_id = $('#sanc_id').val();
    var letter_no = $('#letter_no').val();
    var bank_type = $('#bank_type').val();
    var instnm = $('#instnm').val();
    var brnch = $('#brnch').val();
    var amnt = $('#amnt').val();
    var create_by = $('#create_by').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var query = "<?php echo $result1;?>";
    if (tabvalue == '') {
        var tabid = '10';
    } else {
        var tabid = tabvalue;
    }
    
    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`do_sanc` AS DATE) >= '" + fdt + "' AND CAST(x.`do_exp` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`do_sanc` LIKE '%" + fdt + "%'";
    } else if (tdt != '') {
        query += " AND x.`do_exp` LIKE '%" + tdt + "%'";
    }
    if (org != '') {
        query += " AND x.`org_id`  ='" + org + "'";
    }
    if (sanc_id != '') {
        query += " AND x.`sanc_id`  ='" + sanc_id + "'";
    }
    if (letter_no != '') {
        query += " AND x.`letter_no`  ='" + letter_no + "'";
    }
    if (bank_type != '') {
        query += " AND x.`fin_inst_type`  ='" + bank_type + "'";
    }
    if (instnm != '') {
        query += " AND x.`bank_nbfc_id`  ='" + instnm + "'";
    }
    if (brnch != '') {
        query += " AND x.`branch_name`  ='" + brnch + "'";
    }
    if (amnt != '') {
        query += " AND x.`sanc_amt`  ='" + amnt + "'";
    }
    if (create_by != '') {
        query += " AND m.`fullname`  ='" + create_by + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`finaldd_status` ='" + 0 + "' OR x.`finaldd_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`finaldd_status` ='" + status + "' ";
        }
    }
    if (altbsurch != '') {
        query += " AND (x.`do_sanc` LIKE '%" + altbsurch + "%' OR  x.`do_exp` LIKE '%" + altbsurch +
            "%' OR x.`letter_no` LIKE '%" + altbsurch + "%' OR x.`branch_name` LIKE '%" + altbsurch +
            "%' OR x.`sanc_amt` LIKE '%" + altbsurch + "%' OR x.`fin_inst_type` LIKE '%" + altbsurch +
            "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = " ORDER BY x.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id` ";
    }
    if (field == 'sanc_id') {
        query += " ORDER BY x.`sanc_id` ";
    }
    if (field == 'ltr_no') {
        query += " ORDER BY x.`letter_no` ";
    }
    if (field == 'fin_inst_nm') {
        query += " ORDER BY x.`bank_nbfc_id` ";
    }
    if (field == 'fin_inst_type') {
        query += " ORDER BY x.`fin_inst_type` ";
    }
    if (field == 'branch') {
        query += " ORDER BY x.`branch_name` ";
    }
    if (field == 'amnt') {
        query += " ORDER BY x.`sanc_amt` ";
    }
    if (field == 'status') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'status_details') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'org') {
        query += " ORDER BY y.`organisation` ";
    }
    if (field == 'st_sanc') {
        query += " ORDER BY x.`do_sanc` ";
    }
    if (field == 'dt_exp') {
        query += " ORDER BY x.`do_exp` ";
    }
    if (field == 'cby') {
        query += " ORDER BY m.`fullname` ";
    }
    if (field == 'created_on') {
        query += " ORDER BY x.`id` ";
    }
    var pg_type = $('#pg_type').val();
    var sesid = $('#sess_id').val();
    query += sortby;

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/loan_sanction/loansanction_tab_excel.php?query=" + query +"&pg_type=" + pg_type +"&sesid=" + sesid);
}

function downloadexcel_all() {
    var tabvalue = sessionStorage.getItem('current_status');
    var session_id = $('#session_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var sanc_id = $('#sanc_id').val();
    var letter_no = $('#letter_no').val();
    var bank_type = $('#bank_type').val();
    var instnm = $('#instnm').val();
    var brnch = $('#brnch').val();
    var amnt = $('#amnt').val();
    var create_by = $('#create_by').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var query = "<?php echo $result1;?>";
    if (tabvalue == '') {
        var tabid = '10';
    } else {
        var tabid = tabvalue;
    }
    
    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`do_sanc` AS DATE) >= '" + fdt + "' AND CAST(x.`do_exp` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`do_sanc` LIKE '%" + fdt + "%'";
    } else if (tdt != '') {
        query += " AND x.`do_exp` LIKE '%" + tdt + "%'";
    }
    if (org != '') {
        query += " AND x.`org_id`  ='" + org + "'";
    }
    if (sanc_id != '') {
        query += " AND x.`sanc_id`  ='" + sanc_id + "'";
    }
    if (letter_no != '') {
        query += " AND x.`letter_no`  ='" + letter_no + "'";
    }
    if (bank_type != '') {
        query += " AND x.`fin_inst_type`  ='" + bank_type + "'";
    }
    if (instnm != '') {
        query += " AND x.`bank_nbfc_id`  ='" + instnm + "'";
    }
    if (brnch != '') {
        query += " AND x.`branch_name`  ='" + brnch + "'";
    }
    if (amnt != '') {
        query += " AND x.`sanc_amt`  ='" + amnt + "'";
    }
    if (create_by != '') {
        query += " AND m.`fullname`  ='" + create_by + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`finaldd_status` ='" + 0 + "' OR x.`finaldd_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`finaldd_status` ='" + status + "' ";
        }
    }
    if (altbsurch != '') {
        query += " AND (x.`do_sanc` LIKE '%" + altbsurch + "%' OR  x.`do_exp` LIKE '%" + altbsurch +
            "%' OR x.`letter_no` LIKE '%" + altbsurch + "%' OR x.`branch_name` LIKE '%" + altbsurch +
            "%' OR x.`sanc_amt` LIKE '%" + altbsurch + "%' OR x.`sanc_id` LIKE '%" + altbsurch + "%' OR x.`fin_inst_type` LIKE '%" + altbsurch +
            "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = " ORDER BY x.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id` ";
    }
    if (field == 'sanc_id') {
        query += " ORDER BY x.`sanc_id` ";
    }
    if (field == 'ltr_no') {
        query += " ORDER BY x.`letter_no` ";
    }
    if (field == 'fin_inst_nm') {
        query += " ORDER BY x.`bank_nbfc_id` ";
    }
    if (field == 'fin_inst_type') {
        query += " ORDER BY x.`fin_inst_type` ";
    }
    if (field == 'branch') {
        query += " ORDER BY x.`branch_name` ";
    }
    if (field == 'amnt') {
        query += " ORDER BY x.`sanc_amt` ";
    }
    if (field == 'status') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'status_details') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'org') {
        query += " ORDER BY y.`organisation` ";
    }
    if (field == 'st_sanc') {
        query += " ORDER BY x.`do_sanc` ";
    }
    if (field == 'dt_exp') {
        query += " ORDER BY x.`do_exp` ";
    }
    if (field == 'cby') {
        query += " ORDER BY m.`fullname` ";
    }
    if (field == 'created_on') {
        query += " ORDER BY x.`id` ";
    }
    var pg_type = $('#pg_type').val();
    var sesid = $('#sess_id').val();
    query += sortby;

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/loan_sanction/loansanction_all_excel.php?query=" + query +"&pg_type=" + pg_type +"&sesid=" + sesid);
}

</script>

<!-- Download PDF -->
<script>
    function downloadpdf_loansanction() {
    // Search panel section..............
    var query = "<?php echo $result1;?>";
    var sess_id = $('#sess_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var sanc_id = $('#sanc_id').val();
    var letter_no = $('#letter_no').val();
    var bank_type = $('#bank_type').val();
    var instnm = $('#instnm').val();
    var brnch = $('#brnch').val();
    var amnt = $('#amnt').val();
    var create_by = $('#create_by').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var pcount = "<?php echo $pcount;?>";


    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`do_sanc` AS DATE) >= '" + fdt + "' AND CAST(x.`do_exp` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`do_sanc` LIKE '%" + fdt + "%'";
    } else if (tdt != '') {
        query += " AND x.`do_exp` LIKE '%" + tdt + "%'";
    }
    if (org != '') {
        query += " AND x.`org_id`  ='" + org + "'";
    }
    if (sanc_id != '') {
        query += " AND x.`sanc_id`  ='" + sanc_id + "'";
    }
    if (letter_no != '') {
        query += " AND x.`letter_no`  ='" + letter_no + "'";
    }
    if (bank_type != '') {
        query += " AND x.`fin_inst_type`  ='" + bank_type + "'";
    }
    if (instnm != '') {
        query += " AND x.`bank_nbfc_id`  ='" + instnm + "'";
    }
    if (brnch != '') {
        query += " AND x.`branch_name`  ='" + brnch + "'";
    }
    if (amnt != '') {
        query += " AND x.`sanc_amt`  ='" + amnt + "'";
    }
    if (create_by != '') {
        query += " AND m.`fullname`  ='" + create_by + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`finaldd_status` ='" + 0 + "' OR x.`finaldd_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`finaldd_status` ='" + status + "' ";
        }
    }
    if (altbsurch != '') {
        query += " AND (x.`do_sanc` LIKE '%" + altbsurch + "%' OR  x.`do_exp` LIKE '%" + altbsurch +
            "%' OR x.`letter_no` LIKE '%" + altbsurch + "%' OR x.`branch_name` LIKE '%" + altbsurch +
            "%' OR x.`sanc_amt` LIKE '%" + altbsurch + "%' OR x.`sanc_id` LIKE '%" + altbsurch + "%' OR x.`fin_inst_type` LIKE '%" + altbsurch +
            "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = " ORDER BY x.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id` ";
    }
    if (field == 'sanc_id') {
        query += " ORDER BY x.`sanc_id` ";
    }
    if (field == 'ltr_no') {
        query += " ORDER BY x.`letter_no` ";
    }
    if (field == 'fin_inst_nm') {
        query += " ORDER BY x.`bank_nbfc_id` ";
    }
    if (field == 'fin_inst_type') {
        query += " ORDER BY x.`fin_inst_type` ";
    }
    if (field == 'branch') {
        query += " ORDER BY x.`branch_name` ";
    }
    if (field == 'amnt') {
        query += " ORDER BY x.`sanc_amt` ";
    }
    if (field == 'status') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'status_details') {
        query += " ORDER BY x.`finaldd_status` ";
    }
    if (field == 'org') {
        query += " ORDER BY y.`organisation` ";
    }
    if (field == 'st_sanc') {
        query += " ORDER BY x.`do_sanc` ";
    }
    if (field == 'dt_exp') {
        query += " ORDER BY x.`do_exp` ";
    }
    if (field == 'cby') {
        query += " ORDER BY m.`fullname` ";
    }
    if (field == 'created_on') {
        query += " ORDER BY x.`id` ";
    }
        query += sortby;

        window.location.href = 'limit_sanction_download_pdf.php?query=' + encodeURIComponent(query);

    }
</script>

<script>
    // Success message
    <?php if(isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?> 
        });
    <?php endif; ?>

    // Error message
    <?php if(isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>