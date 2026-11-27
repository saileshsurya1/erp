<?php require_once('../../auth.php'); 
 require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
require_once('../../config.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


$ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';
?>
<title>Payment Confirmation : Suryam Group</title>
<link rel="stylesheet" type="text/css" href="list.css">

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            if (!isset($_GET['tab_type'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "hld") {
                                $hgc = '#007BFF; color:black';
                                $hatv = 'active';
                            } else {
                                $hgc = 'white ';
                                $hatv = '';
                            }
                            $url = "finance/bankassign/confirmation_approval.php";
                            $menuid = getMenuById($con, $url);
                            $table = 'fin_payment_entry';  // main table
                            $field = 'confirmation_status'; // main table approval status filed name
                            $field2 = 'confirmation_stage'; // main table curent approval status filed name
                            $crt_empid = 'frst_apprv';  // creator employee id   // not necessarily
                            $historytable = 'payment_assign_cnfm_htry';  // history table name 
                            $typefield = 'pay_approval_stat';
                            $typevalue = '1';
                            $sub_prjvar = '';
                            $dtlsrefidcol = "parent_id";
                            $dtlsstatuscol = "status";
                            $dtlsapprovercol = "stat_msg_by";
                            $tblid = 'id';
                            $amntfield = "";
                            $stageColNmHistory = "aprvstg";
                            $orgid_nm = '';
                            $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgid_nm);
                            $count = $ld[0];
                            $sql = "SELECT z.* FROM fin_payment_entry z LEFT JOIN payment_assign_cnfm_htry a ON (a.parent_id = z.id)  WHERE z.confirmation_status = '4' AND a.stat_msg_by = '$sessionid' AND a.status='4'";
                            $res3 = mysqli_query($con, $sql);
                            $Hldcount = mysqli_num_rows($res3);
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="confirmation_approval.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hatv; ?>"><a href="confirmation_approval.php?tab_type=hld" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Payment Confirmation</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Payment Confirmation</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right">
                                <a onclick="downloadexcel()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #f33c09ff;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <label for="pname">Transaction From: </label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                                <!-- <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <label for="pname">Transaction To: </label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div> -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Account Name</label>
                                                        <select name="accnm" id="accnm" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $bnk_qry = mysqli_query($con, "SELECT DISTINCT accnm,id FROM fin_bankaccount WHERE `status`='1'");
                                                            while ($bnk_rlt = mysqli_fetch_object($bnk_qry)) {
                                                                echo '<option value="' . $bnk_rlt->id . '">' . $bnk_rlt->accnm . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Organisation</label>
                                                        <select name="orgna" id="orgna" class="form-control select2" onchange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $orgqry = mysqli_query($con,"SELECT id, organisation FROM prj_organisation WHERE status = '1' ORDER BY organisation ASC");
                                                            while ($org = mysqli_fetch_object($orgqry)) {
                                                                echo '<option value="' . $org->id . '">' . htmlspecialchars($org->organisation). '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Request For</label>
                                                        <select name="req_for" id="req_for" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $req_for = "SELECT DISTINCT `trnscto` FROM `fin_payment_entry` WHERE pay_approval_stat = '1' ORDER by `trnscto` desc";
                                                            $ftcreq_for = mysqli_query($con, $req_for);
                                                            while ($getreq_for = mysqli_fetch_object($ftcreq_for)) {
                                                                echo '<option value="' . $getreq_for->trnscto . '">' . $getreq_for->trnscto . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Request Number</label>
                                                        <select name="req_num" id="req_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $req_num = "SELECT DISTINCT `preqnum` FROM `fin_payment_entry` WHERE pay_approval_stat = '1' ORDER by `preqnum` desc";
                                                            $ftcreq_num = mysqli_query($con, $req_num);
                                                            while ($getreq_num = mysqli_fetch_object($ftcreq_num)) {
                                                                echo '<option value="' . $getreq_num->preqnum . '">' . $getreq_num->preqnum . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="reference">Bank Reference</label>
                                                        <select name="reference" id="reference" class="form-control select2" onchange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $bankrefqry = mysqli_query($con, "SELECT DISTINCT reference FROM fin_banking_imports WHERE reference IS NOT NULL AND reference != '' ORDER BY reference DESC");
                                                            while ($bankref = mysqli_fetch_object($bankrefqry)) {
                                                                echo '<option value="' . htmlspecialchars($bankref->reference) . '">' . htmlspecialchars($bankref->reference) . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Payee Name</label>
                                                        <select name="payee_name" id="payee_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $dptqry = "SELECT DISTINCT `payee_name` FROM `fin_banking_imports` ORDER by `payee_name` desc";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $getdptj->payee_name . '">' . $getdptj->payee_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Account Number</label>
                                                        <select name="account_num" id="account_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $dptqry = "SELECT DISTINCT `account_num` FROM `fin_banking_imports` ORDER by `account_num` desc";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $getdptj->account_num . '">' . $getdptj->account_num . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Transaction Type</label>
                                                        <select name="transac_type" id="transac_type" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <option value="Debit">Debit</option>
                                                            <option value="Credit">Credit </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Deposit/Withdrawal Amount</label>
                                                        <select name="transac_amt" id="transac_amt" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select --</option>
                                                            <?php
                                                            $amtqry = "SELECT DISTINCT `transac_amt` FROM `fin_banking_imports`";
                                                            $fetamtqry = mysqli_query($con, $amtqry);
                                                            while ($getamt = mysqli_fetch_object($fetamtqry)) {
                                                                echo '<option value="' . $getamt->transac_amt . '">' . $getamt->transac_amt . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="pname">Search </label>
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="num_rows mb-1 mt-2">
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
                                                <div class="col-lg-12 col-md-2 col-sm-6 col-xs-6">
                                                    <div class="num_rows mb-1 pull-right mt-2">
                                                        <a href="confirmation_approval.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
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
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="cnfrmPays">
                                        <thead class="bg-dark">
                                            <tr class="bg-dark">
                                                <th id="sl_no">#</th>
                                                <th class="text-center" id="org">Organisation</th>
                                                <th class="text-center" id="accnm">Account Name</th>
                                                <th class="text-center" id="acc_no">Account No</th>
                                                <th class="text-center" id="transac_dt">Transaction Date</th>
                                                <th class="text-center" id="bank_ref">Bank Reference</th>
                                                <th class="text-center" id="req_for">Request For</th>
                                                <th class="text-center" id="pr_no">Request No</th>
                                                <th class="text-center" id="desc">Description</th>
                                                <th class="text-center" id="pyee_nm">Sub Type</th>
                                                <th class="text-center" id="pyee_nm">Payee Name</th>
                                                
                                                <th class="text-center" id="transac_type">Transaction Type</th>
                                                <th class="text-center" id="deposits">Deposits</th>
                                                <th class="text-center" id="withdrawal">Withdrawals</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!(isset($_GET['tab_type']))) {
                                                $stats = "(x.`confirmation_status` = '0' OR x.`confirmation_status` = '2')";
                                                $url = "finance/bankassign/confirmation_approval.php";
                                                $menuid = getMenuById($con, $url);

                                                $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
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
                                                        $result1 = "SELECT x.*, x.id AS payentid, y.*, y.id AS bnkimpid, z.*, a.fullname,po.organisation FROM fin_payment_entry x LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id LEFT JOIN fin_statement_preview z ON x.statement_id = z.id LEFT JOIN mstr_emp a ON x.frst_apprv = a.id JOIN prj_organisation po ON po.id = x.orgnsn_name WHERE x.pay_approval_stat = '1' AND $stats AND  (x.confirmation_stage = '" . $stagevalue . "' OR x.confirmation_stage < '" . $stagevalue . "')";
                                                    } else {
                                                        $result1 = "SELECT x.*, x.id AS payentid, y.*, y.id AS bnkimpid, z.*, a.fullname,po.organisation FROM fin_payment_entry x LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id LEFT JOIN fin_statement_preview z ON x.statement_id = z.id LEFT JOIN mstr_emp a ON x.frst_apprv = a.id LEFT JOIN prj_organisation po ON po.id = x.orgnsn_name WHERE x.pay_approval_stat = '1' AND $stats";
                                                    }
                                                } else {
                                                    if ($prllel_id == '1') {
                                                        $result1 = "SELECT x.*, x.id AS payentid, y.*, y.id AS bnkimpid, z.*, a.fullname,po.organisation  FROM fin_payment_entry x LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id LEFT JOIN fin_statement_preview z ON x.statement_id = z.id LEFT JOIN mstr_emp a ON x.frst_apprv = a.id LEFT JOIN prj_organisation po ON po.id = x.orgnsn_name WHERE x.pay_approval_stat = '1' AND $stats";
                                                    } else {
                                                        $result1 = "SELECT x.*, x.id AS payentid, y.*, y.id AS bnkimpid, z.*, a.fullname,po.organisation  FROM fin_payment_entry x LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id LEFT JOIN fin_statement_preview z ON x.statement_id = z.id LEFT JOIN mstr_emp a ON x.frst_apprv = a.id LEFT JOIN prj_organisation po ON po.id = x.orgnsn_name WHERE x.pay_approval_stat = '1' AND $stats";
                                                    }
                                                }
                                            } else if ($ttype == 'hld') {
                                                $result1 = "SELECT x.*, x.id AS payentid, y.*, y.id AS bnkimpid, z.*, a.fullname,po.organisation  FROM fin_payment_entry x LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id LEFT JOIN fin_statement_preview z ON x.statement_id = z.id LEFT JOIN prj_organisation po ON po.id = x.orgnsn_name LEFT JOIN payment_assign_cnfm_htry cnhis ON cnhis.parent_id = x.id LEFT JOIN mstr_emp a ON x.frst_apprv = a.id WHERE x.pay_approval_stat = '1' AND x.`confirmation_status` = '4' AND cnhis.stat_msg_by = '$sessionid' AND cnhis.status='4'";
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
<?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#cnfrmPays th').addClass('sorting');
        load_data();
    });
    $('#cnfrmPays th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#cnfrmPays th').removeClass('desc');
            $('#cnfrmPays th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#cnfrmPays th').removeClass('desc');
            $('#cnfrmPays th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    let th = $('#cnfrmPays th').map(function() {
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
                $('#cnfrmPays td, #cnfrmPays th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#cnfrmPays td, #cnfrmPays th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#cnfrmPays td, #cnfrmPays th').toggle(status);
        } else {
            $('#cnfrmPays td:nth-child(' + (th.indexOf(value) + 1) + '), #cnfrmPays th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all'
        }
        var pgNm = "PendingConfirmation";
        if (start != "") {
            var start = 0;
        }
        var query = "<?php echo $result1; ?>";
        var from_date    = $('#from_date').val();
       // var to_date    = $('#to_date').val();
        var payee_name   = $('#payee_name').val();
        var altbsurch    = $('#altbsurch').val();
        var transac_type = $('#transac_type').val();
        var account_num  = $('#account_num').val();
        var req_for      = $('#req_for').val();
        var req_num      = $('#req_num').val();
        var transac_amt  = $('#transac_amt').val();
        var accnm        = $('#accnm').val();
        var orgna        = $('#orgna').val();
        var reference    = $('#reference').val();
        
        if (from_date != '') {
            query += " AND DATE(y.`transac_dt`) = '" + from_date + "'";
        }
       
        if (payee_name != '') {
            query += " AND y.`payee_name` = '" + payee_name + "'";
        }
        if (orgna != '') {
            query += " AND x.`orgnsn_name` = '" + orgna + "'";
        }
        if (reference != '') {
            query += " AND y.`reference` = '" + reference + "'";
        }
        if (altbsurch != '') {
            query += " AND (y.`transac_dt` LIKE '%" + altbsurch + "%' " +
                "OR y.`payee_name` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_type` LIKE '%" + altbsurch + "%' " +
                "OR y.`account_num` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_amt` LIKE '%" + altbsurch + "%' " +
                "OR x.`trnscto` LIKE '%" + altbsurch + "%' " +
                "OR y.`pr_num` LIKE '%" + altbsurch + "%' " +
                "OR x.`preqnum` LIKE '%" + altbsurch + "%' " +
                "OR po.`organisation` LIKE '%" + altbsurch + "%' " +
                "OR y.`reference` LIKE '%" + altbsurch + "%' " +
                "OR y.`dscrptn` LIKE '%" + altbsurch + "%')"; 
        }
        if (transac_type != '') {
            query += " AND y.`transac_type` ='" + transac_type + "' ";
        }
        if (account_num != '') {
            query += " AND y.`account_num` ='" + account_num + "' ";
        }
        if (req_for != '') {
            query += " AND x.`trnscto` = '" + req_for + "'";
        }
        if (req_num != '') {
            query += " AND x.`preqnum` = '" + req_num + "'";
        }
        if (transac_amt != '') {
            query += " AND y.`transac_amt` = '" + transac_amt + "'";
        }
        if (accnm != '') {
            query += " AND x.`bankacc_id` = '" + accnm + "'";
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
            sortby = "ORDER BY y.`transac_dt` Desc";
        }
        if (field == 'sl_no') {
            query += " ORDER BY `y`.`id` ";
        }
        if (field == 'transac_dt') {
            query += " ORDER BY `y`.`transac_dt` ";
        }
        if (field == 'pr_no') {
            query += " ORDER BY `y`.`pr_num`";
        }
        if (field == 'pyee_nm') {
            query += " ORDER BY `y`.`payee_name`";
        }
        if (field == 'acc_no') {
            query += "ORDER BY `y`.`account_num`";
        }
        if (field == 'transac_type') {
            query += " ORDER BY `y`.`transac_type`";
        }
        if (field == 'deposits') {
            query += " ORDER BY `y`.`transac_amt`";
        }
        if (field == 'withdrawal') {
            query += " ORDER BY `y`.`transac_amt` ";
        }
        if (field == 'req_for') {
            query += " ORDER BY `x`.`trnscto` ";
        }
        if (field == 'accnm') {
            query += " ORDER BY `x`.`bankacc_id` ";
        }
        if (field == 'org') {
            query += " ORDER BY `po`.`organisation` ";
        }
        if (field == 'bank_ref') {
            query += " ORDER BY `y`.`reference` ";
        }
        if (field == 'desc') {
            query += " ORDER BY `y`.`dscrptn` ";
        }
        query += sortby;
        // alert(query);
        $.ajax({
            url: "pending_getmngoverview.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                tabName: ttype
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                // alert(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                //console.log(obj['tbl']);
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
    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        //var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }
    function downloadexcel() {
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all'
        }
        var pgNm         = "PendingConfirmation";
        var query        = "<?php echo $result1; ?>";
        var from_date    = $('#from_date').val();
        // var to_date   = $('#to_date').val();
        var payee_name   = $('#payee_name').val();
        var altbsurch    = $('#altbsurch').val();
        var transac_type = $('#transac_type').val();
        var account_num  = $('#account_num').val();
        var req_for      = $('#req_for').val();
        var req_num      = $('#req_num').val();
        var transac_amt  = $('#transac_amt').val();
        var accnm        = $('#accnm').val();
        var orgna        = $('#orgna').val();
        var reference    = $('#reference').val();

        if (from_date != '') {
            query += " AND DATE(y.`transac_dt`) = '" + from_date + "'";
        } 
       
        if (payee_name != '') {
            query += " AND y.`payee_name` = '" + payee_name + "'";
        }
        if (orgna != '') {
            query += " AND x.`orgnsn_name` = '" + orgna + "'";
        }
        if (reference != '') {
            query += " AND y.`reference` = '" + reference + "'";
        }
        if (altbsurch != '') {
            query += " AND (y.`transac_dt` LIKE '%" + altbsurch + "%' " +
                "OR y.`payee_name` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_type` LIKE '%" + altbsurch + "%' " +
                "OR y.`account_num` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_amt` LIKE '%" + altbsurch + "%' " +
                "OR x.`trnscto` LIKE '%" + altbsurch + "%' " +
                "OR y.`pr_num` LIKE '%" + altbsurch + "%' " +
                "OR x.`preqnum` LIKE '%" + altbsurch + "%' " +
                "OR po.`organisation` LIKE '%" + altbsurch + "%' " +
                "OR y.`reference` LIKE '%" + altbsurch + "%' " +
                "OR y.`dscrptn` LIKE '%" + altbsurch + "%')";
        }
        if (transac_type != '') {
            query += " AND y.`transac_type` ='" + transac_type + "' ";
        }
        if (account_num != '') {
            query += " AND y.`account_num` ='" + account_num + "' ";
        }
        if (req_for != '') {
            query += " AND x.`trnscto` = '" + req_for + "'";
        }
        if (req_num != '') {
            query += " AND x.`preqnum` = '" + req_num + "'";
        }
        if (transac_amt != '') {
            query += " AND y.`transac_amt` = '" + transac_amt + "'";
        }
        if (accnm != '') {
            query += " AND x.`bankacc_id` = '" + accnm + "'";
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
            sortby = "ORDER BY y.`transac_dt` Desc";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `y`.`id` ";
        }
        if (field == 'transac_dt') {
            query += " ORDER BY `y`.`transac_dt` ";
        }
        if (field == 'pr_no') {
            query += " ORDER BY `y`.`pr_num`";
        }
        if (field == 'pyee_nm') {
            query += " ORDER BY `y`.`payee_name`";
        }
        if (field == 'acc_no') {
            query += "ORDER BY `y`.`account_num`";
        }
        if (field == 'transac_type') {
            query += " ORDER BY `y`.`transac_type`";
        }
        if (field == 'deposits') {
            query += " ORDER BY `y`.`transac_amt`";
        }
        if (field == 'withdrawal') {
            query += " ORDER BY `y`.`transac_amt` ";
        }
        if (field == 'org') {
            query += " ORDER BY `po`.`organisation` ";
        }
        if (field == 'bank_ref') {
            query += " ORDER BY `y`.`reference` ";
        }
        if (field == 'desc') {
            query += " ORDER BY `y`.`dscrptn` ";
        }

        query += sortby;
        $.ajax({
            url: "pending_confirmation_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                tabName: ttype
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'pendingConfirmation.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf() {
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all'
        }
        var pgNm = "PendingConfirmation";
        var query        = "<?php echo $result1; ?>";
        var from_date    = $('#from_date').val();
        // var to_date      = $('#to_date').val();
        var payee_name   = $('#payee_name').val();
        var altbsurch    = $('#altbsurch').val();
        var transac_type = $('#transac_type').val();
        var account_num  = $('#account_num').val();
        var req_for      = $('#req_for').val();
        var req_num      = $('#req_num').val();
        var transac_amt  = $('#transac_amt').val();
        var accnm        = $('#accnm').val();
        var orgna        = $('#orgna').val();
        var reference    = $('#reference').val();

        if (from_date != '') {
            query += " AND DATE(y.`transac_dt`) = '" + from_date + "'";
        }
        if (payee_name != '') {
            query += " AND y.`payee_name` = '" + payee_name + "'";
        }
        if (orgna != '') {
            query += " AND x.`orgnsn_name` = '" + orgna + "'";
        }
        if (reference != '') {
            query += " AND y.`reference` = '" + reference + "'";
        }
        if (altbsurch != '') {
            query += " AND (y.`transac_dt` LIKE '%" + altbsurch + "%' " +
                "OR y.`payee_name` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_type` LIKE '%" + altbsurch + "%' " +
                "OR y.`account_num` LIKE '%" + altbsurch + "%' " +
                "OR y.`transac_amt` LIKE '%" + altbsurch + "%' " +
                "OR x.`trnscto` LIKE '%" + altbsurch + "%' " +
                "OR y.`pr_num` LIKE '%" + altbsurch + "%' " +
                "OR x.`preqnum` LIKE '%" + altbsurch + "%' " + 
                "OR po.`organisation` LIKE '%" + altbsurch + "%' " +
                "OR y.`reference` LIKE '%" + altbsurch + "%' " +
                "OR y.`dscrptn` LIKE '%" + altbsurch + "%')";
        }
        if (transac_type != '') {
            query += " AND y.`transac_type` ='" + transac_type + "' ";
        }
        if (account_num != '') {
            query += " AND y.`account_num` ='" + account_num + "' ";
        }
        if (req_for != '') {
            query += " AND x.`trnscto` = '" + req_for + "'";
        }
        if (req_num != '') {
            query += " AND x.`preqnum` = '" + req_num + "'";
        }
        if (transac_amt != '') {
            query += " AND y.`transac_amt` = '" + transac_amt + "'";
        }
        if (accnm != '') {
            query += " AND x.`bankacc_id` = '" + accnm + "'";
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
            sortby = "ORDER BY y.`transac_dt` Desc";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `y`.`id` ";
        }
        if (field == 'transac_dt') {
            query += " ORDER BY `y`.`transac_dt` ";
        }
        if (field == 'pr_no') {
            query += " ORDER BY `y`.`pr_num`";
        }
        if (field == 'pyee_nm') {
            query += " ORDER BY `y`.`payee_name`";
        }
        if (field == 'acc_no') {
            query += "ORDER BY `y`.`account_num`";
        }
        if (field == 'transac_type') {
            query += " ORDER BY `y`.`transac_type`";
        }
        if (field == 'deposits') {
            query += " ORDER BY `y`.`transac_amt`";
        }
        if (field == 'withdrawal') {
            query += " ORDER BY `y`.`transac_amt` ";
        }

        if (field == 'org') {
            query += " ORDER BY `po`.`organisation` ";
        }

        if (field == 'bank_ref') {
            query += " ORDER BY `y`.`reference` ";
        }
        if (field == 'desc') {
            query += " ORDER BY `y`.`dscrptn` ";
        }

        query += sortby;

        // Trigger PDF download via POST (invisible form method)
        var form = $('<form>', {
            method: 'POST',
            action: 'pending_confiramtion_pdf.php',
            target: '_blank'
        });

        form.append($('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'tabname',
            value: ttype
        }));
        $('body').append(form);
        form.submit();
        form.remove();
    }
</script>