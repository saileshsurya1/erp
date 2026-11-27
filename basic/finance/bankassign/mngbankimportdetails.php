<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once '../../new_header.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$sessionid = $_SESSION['ERP_SESS_ID'];
$getStatus = isset($_GET['sts']) ? $_GET['sts'] : '';
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="../DirectPayment/custome_sty_Srp.css">
<title>Import wise Report </title>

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

  #pro_id th {
    cursor: pointer;
  }

  #pro_id th.sorting:after,
  #pro_id th.sorting.asc:after,
  #pro_id th.sorting.desc:after {
    float: none;
    margin-left: 0.5em;
    font-family: "Font Awesome 6 Pro";
    color: rgba(50, 50, 50, .5);
  }

  #pro_id th.sorting:after {
    content: "\f0dc";
  }

  #pro_id th.sorting.asc:after {
    content: "\f0de";
  }

  #pro_id th.sorting.desc:after {
    content: "\f0dd";
  }

  #pro_id th.actv,
  #pro_id td.actv {
    display: table-cell;
    white-space: nowrap;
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

  .d-block {
    display: block;
  }

  .myD___Shakti {
    max-height: 50em !important;
    overflow: scroll !important;
  }



  /* width */
 .myD___Shakti::-webkit-scrollbar {
  width: 5px;
 }

    /* Track */
    .myD___Shakti::-webkit-scrollbar-track {
    background: #f1f1f1; 
    }
    
    /* Handle */
    .myD___Shakti::-webkit-scrollbar-thumb {
    background: #888; 
    }

    /* Handle on hover */
    .myD___Shakti::-webkit-scrollbar-thumb:hover {
    background: #555; 
    }

    .t1 {
        position: sticky;
        top: 0;
        z-index: 2;
    }
</style>

<div id="page-wrapper">
     <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> All Import Wise Report </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            $heading = "Report Include all upload records.";
                            if (!isset($_GET['tpe'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                                $statatv = "";
                                
                                if (isset($_GET['sts'])) {
                                    $bgc = '#007BFF; color:black';
                                    $atv = '';
                                    $statatv = 'active';
                                    $heading = "All Rejected Import Report";
                                }
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 "><a href="all_payment_assign_report.php" style="border-bottom: none;"> Reqeust </a></li>
                                <li class="p-1 pb-0 "><a href="Statement_payment_assign_report.php" style="border-bottom: none;"> Statement </a></li>

                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="mngbankimportdetails.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> All Import </a></li>
                                <li class="p-1 pb-0"><a href="request_wise_unassigned_report.php" style="border-bottom: none;"> Request Wise Unassigned  </a></li>
                                <li class="p-1 pb-0 <?php echo $statatv; ?>"><a href="mngbankimportdetails.php?sts=6" style="<?php echo  $bgc; ?>;border-bottom: none;"> Rejected Import </a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/unassignedlist.php"?>" style="border-bottom: none;" target="__blank"> Payment Unassigned List</a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/finalUnAssignPayments.php"?>" style="border-bottom: none;" target="__blank"> Final Payment Unassigned List</a></li>
                                  <!-- </span> -->
                            </ul>
                        </div>
                        <div class="col-lg-5 col-lg-5 col-sm-5">
                            <h5 class="alert-success my-1 p-1 pull-right"><span style="color: brown;"><?= $heading; ?></span></h5>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title="Download Documentation"
                                    href="download_import_report_documentation.php">
                                        <i class="fa-solid fa-book fa-lg" style="color:#2B579A;"></i>
                                </a>

                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download Normal Excel" onclick="downloadexcel_all()">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content p-2">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <input type="hidden" name="session_id" id="session_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" value="<?php echo date('Y-m-d', strtotime('-3 months')); ?>"/>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" value="<?php echo date('Y-m-d')?>"/>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="slctorg" id="slctorg" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php
                                                    $slctqry = mysqli_query($con, "SELECT y.`organisation`,y.`id` FROM `prj_organisation` y");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->id . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="req_no" class="form-control select2" id="req_no" onChange="load_data('', 0)">
                                                    <option value="">Request No</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT x.pr_num FROM fin_banking_imports as x WHERE x.pr_num!=''");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->pr_num; ?>">
                                                            <?php echo $fetchemprs->pr_num; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="account_no" class="form-control select2" id="account_no" onChange="load_data('', 0)">
                                                    <option value="">Account No</option>
                                                    <?php $fetchaccnt = mysqli_query($con, "SELECT DISTINCT x.accntnum FROM fin_bankaccount as x WHERE x.accntnum!=''");
                                                    while ($account = mysqli_fetch_object($fetchaccnt)) { ?>
                                                        <option value="<?php echo $account->accntnum; ?>">
                                                            <?php echo $account->accntnum; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="tranc_type" class="form-control select2" id="tranc_type" onChange="load_data('', 0)">
                                                    <option value="">Transact Type</option>
                                                    <option value="Credit">Credit</option>
                                                    <option value="Debit">Debit</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="payee_nm" class="form-control select2" id="payee_nm" onChange="load_data('', 0)">
                                                    <option value="">Payee Name</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.payee_name  FROM fin_banking_imports as f WHERE f.payee_name!=''");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->payee_name; ?>">
                                                            <?php echo $fetchemprs->payee_name; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="reference" class="form-control select2" id="reference" onChange="load_data('', 0)">
                                                    <option value="">Reference</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.reference FROM fin_banking_imports as f WHERE f.reference!=''");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->reference; ?>">
                                                            <?php echo $fetchemprs->reference; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows mb-1">
                                                <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                    <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                            echo "selected";
                                                                        } ?>>10
                                                    </option>
                                                    <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                            echo "selected";
                                                                        } ?>>25
                                                    </option>
                                                    <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                            echo "selected";
                                                                        } ?>>50
                                                    </option>
                                                    <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                            echo "selected";
                                                                        } ?>>100
                                                    </option>
                                                    <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                            echo "selected";
                                                                        } ?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                                <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-container table-responsive myD___Shakti">
                                    <table class="table table-striped table-bordered table-hover w-100 d-block maintable" id='pro_id'>
                                        <thead class="t1">
                                            <tr class="bg-dark">
                                                <th id="sl_no" class="text-center">Sl No</th>
                                                <th id="sl_no" class="text-center">Payment Mode</th>
                                                <th class="text-center" id="tranc_type">Transac Type</th>
                                                <th class="text-center" id="req_no_cnf">Transaction Date</th>
                                                <th class="text-center" id="prjname">Project Name</th>
                                                <th class="text-center" id="subprjname">Sub Project Name</th>
                                                <!-- <th class="text-center" id="">Transaction Date (in words)</th> -->
                                                <th class="text-center" id="req_no">PMT/Ref Number</th>
                                                <th class="text-center" id="req_no">Assign Request Number</th>
                                                <th class="text-center" id="req_no">Import Request Number</th>
                                                <th class="text-center" id="acc_nm">Bank Account Name</th>
                                                <!-- <th class="text-center" id="acc_no">Bank Account Number (assign)</th> -->
                                                <th class="text-center" id="acc_no">Bank Account Number (upload)</th>
                                                <th class="text-center" id="orgn">Transac For</th>
                                                <th class="text-center" id="tranc_amt">Transac Amount</th>
                                                <th class="text-center" id="payee_nm">Payee Name</th>
                                                <th class="text-center" id="desc">Description</th>
                                                <th class="text-center" id="ref">Reference</th>
                                                <th class="text-center" id="ref">Is Assign</th>
                                                <th class="text-center" id="orgn">Pending With</th>
                                                <th class="text-center" id="orgn">Organization</th>
                                                <th class="text-center" id="orgn">Bank Name</th>
                                                <th class="text-center" id="acc_nm">Alias Name</th>
                                                <th class="text-center" id="orgn">Account Description</th>
                                                <th class="text-center" id="req_no">Preview ID</th>
                                                <th class="text-center" id="req_no">Entry ID</th>
                                                <th class="text-center" id="req_no">Banking Import ID</th>
                                                <th class="text-center" id="req_no">Fin Bank ID</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        //$result1 = "SELECT x.*,y.`id` as entryid, y.`pmt_no`,y.`pay_approval_stat`,y.`trnscto`,y.`pay_approval_stat`,y.`bankacc_id`,y.`sec_apprv`,q.`organisation`,z.`accnm`,z.`accntnum`,z.`bnkname`,z.`accdesc` FROM fin_banking_imports x JOIN fin_payment_entry y ON x.id = y.bnkimprt_id JOIN fin_bankaccount z ON z.id = y.bankacc_id JOIN prj_organisation q ON q.id = y.orgnsn_name";
                                        //$result1 = "SELECT x.*,y.id AS entryid,y.pmt_no,y.pay_approval_stat,y.trnscto,y.bankacc_id,y.sec_apprv,y.payment_mode,y.preqnum as entryreq,q.organisation,z.accnm,z.accntnum,z.bnkname,z.accdesc FROM fin_banking_imports x JOIN fin_payment_entry y ON x.id = y.bnkimprt_id JOIN fin_bankaccount z ON z.id = y.bankacc_id JOIN prj_organisation q ON q.id = y.orgnsn_name";
                                        $result1 = "SELECT x.*,y.id AS entryid,  y.pmt_no,y.pay_approval_stat,y.trnscto,y.bankacc_id,y.sec_apprv,y.payment_mode,y.preqnum AS entryreq,q.organisation,  uba.accnm,uba.bnkname,uba.accdesc, uba.accntnum FROM fin_banking_imports x LEFT JOIN fin_payment_entry y ON x.id = y.bnkimprt_id LEFT JOIN fin_statement_preview sp ON (sp.id = x.preview_id) LEFT JOIN fin_bankaccount uba ON uba.id = CASE WHEN UPPER(y.payment_mode) = 'ONLINE' THEN y.bankacc_id ELSE sp.bnkacc_id END LEFT JOIN prj_organisation q ON q.id = sp.orgnstn_id WHERE ";
                                        
                                        ?>
                                        <tbody id="result1">
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count" style="margin-top: 10px;"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-heading -->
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

        var pgNm = "importbnk";
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        var sts = "<?php echo $getStatus; ?>";
        // alert(sts)
        if (sts == 6) {
            query += " x.is_pay_aprvd = '6'";
        }else{ 
            query += " x.is_pay_aprvd != '6'";
        }

        

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var req_no = $('#req_no').val();
        var account_no = $('#account_no').val();
        var tranc_type = $('#tranc_type').val();
        var orgnisation = $('#slctorg').val();
        var payee_nm = $('#payee_nm').val();
        var reference = $('#reference').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`transac_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`transac_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`transac_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`transac_dt` = '" + tdt + "'";
        }
        if (req_no != '') {
            query += " AND x.`pr_num` ='" + req_no + "' ";
        }
        if (account_no != '') {
            query += " AND uba.`accntnum`  ='" + account_no + "'";
        }
        if (tranc_type != '') {
            query += " AND x.`transac_type`  ='" + tranc_type + "'";
        }
        if (orgnisation != '') {
            query += " AND sp.orgnstn_id ='" + orgnisation + "'";
        }
        if (payee_nm != '') {
            query += " AND x.`payee_name` ='" + payee_nm + "'";
        }
        if (reference != '') {
            query += " AND x.`reference` ='" + reference + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`transac_dt` LIKE '%" + altbsurch + "%' OR x.`pr_num` LIKE '%" + altbsurch + "%' OR uba.`accntnum` LIKE '%" + altbsurch +
                "%' OR x.`transac_type` LIKE '%" + altbsurch + "%' OR q.`organisation` LIKE '%" + altbsurch +
                "%' OR x.`payee_name` LIKE '%" + altbsurch + "%' OR x.`reference` LIKE '%" + altbsurch + "%' OR uba.`accnm` LIKE '%" + altbsurch +
                "%')";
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
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'req_no') {
            query += " ORDER BY `x`.`pr_num` ";
        }
        if (field == 'req_no_cnf') {
            query += " ORDER BY `y`.`preqnum`";
        }
        if (field == 'acc_no') {
            query += " ORDER BY `uba`.`accntnum`";
        }
        if (field == 'acc_nm') {
            query += "ORDER BY `uba`.`accnm`";
        }
        if (field == 'tranc_type') {
            query += " ORDER BY `x`.`transac_type`";
        }
        if (field == 'tranc_amt') {
            query += " ORDER BY `x`.`transac_amt`";
        }
        if (field == 'payee_nm') {
            query += " ORDER BY `x`.`payee_name` ";
        }
        if (field == 'orgn') {
            query += " ORDER BY sp.orgnstn_id ";
        }
        if (field == 'desc') {
            query += " ORDER BY `x`.`dscrptn`";
        }
        if (field == 'ref') {
            query += " ORDER BY `x`.`reference`";
        }
        if (field == 'tr_dt') {
            query += " ORDER BY `x`.`transac_dt`";
        }
        if (field == 'cdt') {
            query += " ORDER BY `x`.`id`";
        }

        query += " GROUP  BY `x`.`id`";

        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_import_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pg_type: pg_type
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

    function downloadexcel_all() {
    
        var query = "<?php echo $result1; ?>";
        var sts = "<?php echo $getStatus; ?>";
        if (sts == 6) {
            query += " x.is_pay_aprvd = '6'";
        }else{ 
            query += " x.is_pay_aprvd != '6'";
        }
        // query += " x.is_pay_aprvd !=6";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var req_no = $('#req_no').val();
        var account_no = $('#account_no').val();
        var tranc_type = $('#tranc_type').val();
        var orgnisation = $('#slctorg').val();
        var payee_nm = $('#payee_nm').val();
        var reference = $('#reference').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`transac_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`transac_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`transac_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`transac_dt` = '" + tdt + "'";
        }
        if (req_no != '') {
            query += " AND x.`pr_num` ='" + req_no + "' ";
        }
        if (account_no != '') {
            query += " AND uba.`accntnum`  ='" + account_no + "'";
        }
        if (tranc_type != '') {
            query += " AND x.`transac_type`  ='" + tranc_type + "'";
        }
        if (orgnisation != '') {
            query += " AND sp.orgnstn_id ='" + orgnisation + "'";
        }
        if (payee_nm != '') {
            query += " AND x.`payee_name` ='" + payee_nm + "'";
        }
        if (reference != '') {
            query += " AND x.`reference` ='" + reference + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`transac_dt` LIKE '%" + altbsurch + "%' OR x.`pr_num` LIKE '%" + altbsurch + "%' OR uba.`accntnum` LIKE '%" + altbsurch +
                "%' OR x.`transac_type` LIKE '%" + altbsurch + "%' OR q.`organisation` LIKE '%" + altbsurch +
                "%' OR x.`payee_name` LIKE '%" + altbsurch + "%' OR x.`reference` LIKE '%" + altbsurch + "%' OR uba.`accnm` LIKE '%" + altbsurch +
                "%')";
        }
        query += " GROUP  BY `x`.`id`";
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/bankassign/all_import_downlaod_excel.php?query=" +
           query);
    }
</script>