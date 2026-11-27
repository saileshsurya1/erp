<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
error_reporting(E_ALL);
// echoo "ss";
ini_set('display_errors', 0);
include('payment_ajax.php');
?>
<title>Payment Approval</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<?php
$requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : 'HR';
$sessionid = $_SESSION['ERP_SESS_ID'];
$requestTypes = ['Supplier', 'Vendor', 'Transporter', 'Rent', 'Operator', 'Others', 'Expense', 'HR', 'Arrear_Assignment', 'IFT', 'FNF'];
$pendingCounts = array_fill_keys($requestTypes, 0);

$canaraBankAccounts = ['125002084639', '120001274405', '120000122419', '7413761290'];
$canaraAccList = "'" . implode("','", $canaraBankAccounts) . "'";
$bobAccountNumbers = "'61500200000013','61500500000028'";
$axisAccountNumber = "'920030057733759'";
$indusindAccountNumber = "'259692205054','650014140074','650014137098'";

$fst_appvr_cond = '';
$sec_appvr_cond = '';

if ($canaraAccList) {
    $fst_appvr_cond .= "(x.`debit_account` IN ($canaraAccList) AND x.`batch_steps`='2' AND x.`IBLRefNo` IS NOT NULL AND x.`IBLRefNo`!='' AND x.`bankRef` IS NOT NULL AND x.`bankRef`!='')";
    $sec_appvr_cond .= "(x.`debit_account` IN ($canaraAccList) AND x.`batch_steps`!='2' AND x.`IBLRefNo` IS NOT NULL AND x.`IBLRefNo`!='')";
}
if ($bobAccountNumbers) {
    $fst_appvr_cond .= ($fst_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($bobAccountNumbers) AND x.`status_code` IS NULL AND x.`status_description` IS NULL AND x.`IBLRefNo`!='')";
    $sec_appvr_cond .= ($sec_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($bobAccountNumbers) AND x.`status_code` IS NOT NULL AND x.`IBLRefNo`!='')";
}
if ($axisAccountNumber) {
    $fst_appvr_cond .= ($fst_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($axisAccountNumber) AND x.`status_code` IS NULL AND x.`status_description` IS NULL)";
    $sec_appvr_cond .= ($sec_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($axisAccountNumber) AND x.`status_code`='PENDING' AND x.`IBLRefNo`!='')";
}
if ($indusindAccountNumber) {
    $fst_appvr_cond .= ($fst_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($indusindAccountNumber) AND x.`status_code` IS NULL AND x.`status_description` IS NULL AND x.`IBLRefNo`!='')";
    $sec_appvr_cond .= ($sec_appvr_cond ? " OR " : "") . "(x.`debit_account` IN ($indusindAccountNumber) AND x.`status_code` IS NOT NULL AND x.`IBLRefNo`!='')";
}

$fst_appvr_cond = "($fst_appvr_cond)";
$sec_appvr_cond = "($sec_appvr_cond)";

foreach ($requestTypes as $type) {
    $query = '';
    if ($sessionid == '42') {
        $query = "SELECT COUNT(x.id) AS count FROM `fin_online_payment_details` x WHERE x.`request_for`='$type' AND x.`expire_status`='0' AND $sec_appvr_cond";
    } elseif ($sessionid == '43' || $sessionid == '520') {
        $query = "SELECT COUNT(x.id) AS count FROM `fin_online_payment_details` x WHERE x.`request_for`='$type' AND x.`expire_status`='0' AND $fst_appvr_cond";
    }
    if (!empty(trim($query))) {
        $result = mysqli_query($con, $query);
        if ($result === false) {
            die("Query Error: " . mysqli_error($con) . "<br>Query: " . $query);
        }
        $row = mysqli_fetch_assoc($result);
        $pendingCounts[$type] = $row['count'] ?? 0;
    } else {
        $pendingCounts[$type] = 0;
    }
}

$supplierpending = $pendingCounts['Supplier'] ?? 0;
$vendorpending = $pendingCounts['Vendor'] ?? 0;
$transpending = $pendingCounts['Transporter'] ?? 0;
$rentpending = $pendingCounts['Rent'] ?? 0;
$operatorpending = $pendingCounts['Operator'] ?? 0;
$otherspending = $pendingCounts['Others'] ?? 0;
$expensepending = $pendingCounts['Expense'] ?? 0;
$iftpending = $pendingCounts['IFT'] ?? 0;
$hrpending = $pendingCounts['HR'] ?? 0;
$Arrearpending = $pendingCounts['Arrear_Assignment'] ?? 0;
$fnfpending = $pendingCounts['FNF'] ?? 0;

$condition = "AND x.`expire_status`='0'";
$query = '';
if ($sessionid == '42') {
    $query = "SELECT x.bene_ficiary_account_number,x.request_number,x.debit_account,x.bene_ficiary_name FROM `fin_online_payment_details` x WHERE x.`request_for`='" . $requestfor . "' $condition AND $sec_appvr_cond";
} elseif ($sessionid == '43' || $sessionid == '520') {
    $query = "SELECT x.bene_ficiary_account_number,x.request_number,x.debit_account,x.bene_ficiary_name FROM `fin_online_payment_details` x WHERE x.`request_for`='" . $requestfor . "' $condition AND $fst_appvr_cond";
}
$all_data = [];
if (!empty(trim($query))) {
    $fetch_data = mysqli_query($con, $query);
    if (!$fetch_data) {
        die("SQL Error: " . mysqli_error($con));
    }
    while ($row = mysqli_fetch_object($fetch_data)) {
        $all_data[] = $row;
    }
}

$baseQuery = '';
if ($sessionid == '42') {
    $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM fin_online_payment_details x LEFT JOIN prj_organisation y ON x.organisation_id=y.id LEFT JOIN mstr_emp z ON x.request_by=z.id WHERE x.`request_for`='" . $requestfor . "' $condition AND $sec_appvr_cond";
} elseif ($sessionid == '43' || $sessionid == '520') {
    $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM fin_online_payment_details x LEFT JOIN prj_organisation y ON x.organisation_id=y.id LEFT JOIN mstr_emp z ON x.request_by=z.id WHERE x.`request_for`='" . $requestfor . "' $condition AND $fst_appvr_cond";
}
?>
<style>
    .redcls {
        color: blue;
        font-weight: 800px
    }

    #listing_tableID thead {
        position: sticky;
        top: -1px;
        z-index: 999;
        background: #f9f9f9
    }

    #listing_reqtab .table-responsive {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 500px
    }

    .toast-title {
        font-size: 14px
    }

    .toast-message {
        font-size: 13px
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($requestfor == 'Supplier') { ?>active<?php } ?>"><a
                                        href="#listing_reqtab" data-toggle="tab" aria-expanded="true"
                                        onclick="addToUrl('Supplier')">Supplier<span class="redcls">
                                            <?php echo "(" . $supplierpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Vendor') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false" onclick="addToUrl('Vendor')">Vendor<span
                                            class="redcls"> <?php echo "(" . $vendorpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Transporter') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false"
                                        onclick="addToUrl('Transporter')">Transporter<span class="redcls">
                                            <?php echo "(" . $transpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Rent') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false" onclick="addToUrl('Rent')">Rent<span
                                            class="redcls"> <?php echo "(" . $rentpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Operator') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false"
                                        onclick="addToUrl('Operator')">Operator<span class="redcls">
                                            <?php echo "(" . $operatorpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Others') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false" onclick="addToUrl('Others')">Others<span
                                            class="redcls"> <?php echo "(" . $otherspending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Expense') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false"
                                        onclick="addToUrl('Expense')">Expense<span class="redcls">
                                            <?php echo "(" . $expensepending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'HR') { ?>active<?php } ?>"><a href="#" data-toggle="tab"
                                        aria-expanded="false" onclick="addToUrl('HR')">HR<span class="redcls">
                                            <?php echo "(" . $hrpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'Arrear_Assignment') { ?>active<?php } ?>"><a href="#"
                                        data-toggle="tab" aria-expanded="false"
                                        onclick="addToUrl('Arrear_Assignment')">Arrear<span class="redcls">
                                            <?php echo "(" . $Arrearpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'IFT') { ?>active<?php } ?>"><a href="#" data-toggle="tab"
                                        aria-expanded="false" onclick="addToUrl('IFT')">Internal Fund Transfer<span
                                            class="redcls"> <?php echo "(" . $iftpending . ")"; ?></span></a></li>
                                <li class="<?php if ($requestfor == 'FNF') { ?>active<?php } ?>"><a href="#" data-toggle="tab"
                                        aria-expanded="false" onclick="addToUrl('FNF')">FNF<span class="redcls">
                                            <?php echo "(" . $fnfpending . ")"; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Online Payment Approval</h5>
                            <h5 class="fw-bolder m-0 pt-1 text-center" id="alertBox" style="display:none;"></h5>
                            <marquee>
                                <p class="mb-0 text-danger">Net Banking Online Payment Approval</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1"></div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo htmlspecialchars($requestfor); ?>" id="requestfor"
                                type="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name"
                                                            class="form-control select2" onChange="load_data('',0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php
                                                            $fetchemp = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE status='1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>">
                                                                    <?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="req_num" id="req_num" class="form-control select2"
                                                            onChange="load_data('',0)">
                                                            <option value="">Request Number</option>
                                                            <?php
                                                            $unique_req_num = [];
                                                            foreach ($all_data as $row1) {
                                                                if ($row1->request_number != '' && !in_array($row1->request_number, $unique_req_num)) {
                                                                    $unique_req_num[] = $row1->request_number;
                                                                    echo '<option value="' . $row1->request_number . '">' . $row1->request_number . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_num" id="ben_acc_num"
                                                            class="form-control select2" onChange="load_data('',0)">
                                                            <option value="">Beneficiary Account</option>
                                                            <?php
                                                            $unique_ben_acc = [];
                                                            foreach ($all_data as $rowf) {
                                                                if ($rowf->bene_ficiary_account_number != '' && !in_array($rowf->bene_ficiary_account_number, $unique_ben_acc)) {
                                                                    $unique_ben_acc[] = $rowf->bene_ficiary_account_number;
                                                                    echo '<option value="' . $rowf->bene_ficiary_account_number . '">' . $rowf->bene_ficiary_account_number . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_nm" id="ben_acc_nm"
                                                            class="form-control select2" onChange="load_data('',0)">
                                                            <option value="">Beneficiary Name</option>
                                                            <?php
                                                            $unique_ben_name = [];
                                                            foreach ($all_data as $rowbenm) {
                                                                if ($rowbenm->bene_ficiary_name != '' && !in_array($rowbenm->bene_ficiary_name, $unique_ben_name)) {
                                                                    $unique_ben_name[] = $rowbenm->bene_ficiary_name;
                                                                    echo '<option value="' . $rowbenm->bene_ficiary_name . '">' . $rowbenm->bene_ficiary_name . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dem_acc" id="dem_acc" class="form-control select2"
                                                            onChange="load_data('',0)">
                                                            <option value="">Demat Account</option>
                                                            <?php
                                                            $unique_dem_acc = [];
                                                            foreach ($all_data as $row3) {
                                                                if ($row3->debit_account != '' && !in_array($row3->debit_account, $unique_dem_acc)) {
                                                                    $unique_dem_acc[] = $row3->debit_account;
                                                                    echo '<option value="' . $row3->debit_account . '">' . $row3->debit_account . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch"
                                                            class="form-control" placeholder="Search"
                                                            onkeyup="load_data('',0)">
                                                        <span class="input-group-btn"><button class="btn btn-default"
                                                                type="button" onClick="load_data('',0)"><i
                                                                    class="fa-duotone fa-magnifying-glass"></i></button></span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <select class="form-control" name="state" id="maxRows"
                                                            onChange="load_data('',0)">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_approval.php?requestfor=Supplier"
                                                            class="btn" onClick="history.go(0);">Refresh Page</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100 text-nowrap"
                                        id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Organization Name</th>
                                                <th class="text-center sorting">Request Number</th>
                                                <th class="text-center sorting">Request To/For</th>
                                                <th class="text-center sorting">Request BY</th>
                                                <th class="text-center sorting">Request Date</th>
                                                <th class="text-center sorting">Request Amount</th>
                                                <th class="text-center sorting">Beneficiary Name</th>
                                                <th class="text-center sorting">Beneficiary Account</th>
                                                <th class="text-center sorting">Demant Account</th>
                                                <th class="text-center sorting">Customer Refnum</th>
                                                <th class="text-center sorting">Transaction Date</th>
                                                <th class="text-center sorting">IBLRefNo</th>
                                                <th class="text-center sorting">Status Code</th>
                                                <th class="text-center sorting">Status Description</th>
                                                <th class="text-center sorting">Payment Mode</th>
                                                <th class="text-center sorting">Payment By</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    <div id="rows_count"></div>
                                </div>
                            </div>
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

<script type="text/javascript">
    $(document).ready(function () {
        $('#req_num').select2();
        $('#listing_tableID th').addClass('sorting');
        load_data('', 0);
    });

    $('#listing_tableID th').on("click", function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data('', 0);
    });

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var pgNm = "successpaymentlist";
        if (start != "") {
            start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $baseQuery; ?>";
        var requestfor = $('#requestfor').val();
        var org_name = $('#org_name').val();
        var req_num = $('#req_num').val();
        var ben_acc_num = $('#ben_acc_num').val();
        var ben_acc_nm = $('#ben_acc_nm').val();
        var dem_acc = $('#dem_acc').val();
        var altbsurch = $('#altbsurch').val();

        if (org_name != '') {
            query += " AND organisation_id='" + org_name + "'";
        }
        if (req_num != '') {
            query += " AND request_number like '" + req_num + "'";
        }
        if (ben_acc_num != '') {
            query += " AND bene_ficiary_account_number like '" + ben_acc_num + "'";
        }
        if (dem_acc != '') {
            query += " AND debit_account like '" + dem_acc + "'";
        }
        if (ben_acc_nm != '') {
            query += " AND bene_ficiary_name like '" + ben_acc_nm + "'";
        }
        if (altbsurch != '') {
            query += " AND (request_number LIKE '%" + altbsurch + "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch + "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date,'%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date,'%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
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
        } else {
            sortby = " ORDER BY id DESC";
        }

        query += sortby;
        console.log(query);

        let req_url;
        if (requestfor == 'IFT') {
            req_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Inft/get_data__approvallist.php";
        } else {
            req_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/get_data__approvallist.php";
        }

        $.ajax({
            url: req_url,
            method: "POST",
            data: {query: query, page: current, limit: limit, pageName: pgNm, start: start, requestfor: requestfor},
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"/></svg></div>');
            },
            success: function (data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    function addToUrl(requestfor) {
        let url = new URL(window.location.href);
        url.searchParams.set('requestfor', requestfor);
        window.location.href = url.toString();
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const tables = document.querySelectorAll("#listing_tableID,#listing_vendor,#listing_transport,#listing_rent,#listing_operator,#listing_others");
        tables.forEach((table) => {
            const thead = table.querySelector("thead");
            if (thead) {
                const tableContainer = table.closest(".table-responsive");
                if (tableContainer) {
                    tableContainer.addEventListener("scroll", function () {
                        thead.style.position = "sticky";
                        thead.style.top = "0";
                        thead.style.zIndex = "999";
                        thead.style.background = "#f9f9f9";
                    });
                }
            }
        });
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>