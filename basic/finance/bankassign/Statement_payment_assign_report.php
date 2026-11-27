<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php';
// $db = new Dbfun($con);
$ttype = isset($_GET['tpe']) ? $_GET['tpe'] : 'Alldata';
//======================================================================================
# Module Name: Finance Module
# Page Name: All Payment Assign Report : Suryam Group  . By Sreedhar Panigrahi
# About Page: This page is used for All Payment Assign Report : Suryam Group  list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 30-10-2025
# Modification By: 
# Modification Date:
# Database Tables: 
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];

if(isset($_REQUEST['fdate'])){
    $from_date = $_REQUEST['fdate'];
}else{
    $from_date = date('Y-m-d', strtotime('-3 months')); 
}

if(isset($_REQUEST['edate'])){
    $to_date = $_REQUEST['edate'];
}else{
    $to_date = date('Y-m-d'); 
}




?>
<title>Statement Wise Report</title>
<link rel="stylesheet" href="../DirectPayment/custome_sty_Srp.css">
<style type="text/css">
    .vlnSp {
        vertical-align: middle !important;
    }

    .fixed-table-container {
        max-height: 500px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .fixed-table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .fixed-table-container thead {
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        /* Horizontal center alignment */
        vertical-align: middle;
        /* Vertical center alignment */
        padding: 10px;
        /* Adds spacing */
        border: 1px solid #ddd;
        /* Optional: Adds border */
    }
 #loader {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.6); /* Overlay */
    z-index: 99999;
    cursor: wait;
}

#loader .spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 50px;
    height: 50px;
    margin-top: -25px;
    margin-left: -25px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #007bff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    100% {
        transform: rotate(360deg);
    }
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
    
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> All Payment Statement Wise Report </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tpe'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 "><a href="all_payment_assign_report.php" style="border-bottom: none;"> Reqeust </a></li>
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="Statement_payment_assign_report.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> Statement </a></li>
                    
                                <li class="p-1 pb-0"><a href="mngbankimportdetails.php" style="border-bottom: none;"> All Import </a></li>
                                <li class="p-1 pb-0"><a href="request_wise_unassigned_report.php" style="border-bottom: none;"> Request Wise Unassigned </a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/unassignedlist.php"?>" style="border-bottom: none;" target="__blank"> Payment Unassigned List</a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/finalUnAssignPayments.php"?>" style="border-bottom: none;" target="__blank"> Final Payment Unassigned List</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-5 col-lg-5 col-sm-5">
                            <h5 class="alert-success my-1 p-1 pull-right"><span style="color: brown;">Implemented end-to-end tracking from the initial stage through the Ledger Link process.</span></h5>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title="Download Documentation"
                                    href="download_statement_report_documentation.php">
                                        <i class="fa-solid fa-book fa-lg" style="color:#2B579A;"></i>
                                    </a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download Normal Excel" onclick="openDownloadModal(99)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a>

                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="<?php echo date('Y-m-d', strtotime('-3 months')); ?>" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="<?php echo date('Y-m-d')?>" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="utr_trn_no" id="utr_trn_no" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select UTR / Transaction Number</option>
                                                            <?php 
                                                            // $fetch_utr = mysqli_query($con, "SELECT x.id as bnkimpid, y.payment_mode, CASE WHEN y.payment_mode = 'offline' THEN x.reference WHEN y.payment_mode = 'online' THEN IFNULL(opd.IBLRefNo, 'Not Available') ELSE x.reference END AS final_reference_no FROM `fin_banking_imports` x INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) LEFT JOIN fin_statement_preview z ON (z.id = y.statement_id) LEFT JOIN fin_online_payment_details opd ON (opd.customer_refnum = y.pmt_no) WHERE x.id IS NOT NULL GROUP BY x.id ORDER BY x.id ASC");

                                                            /*$dateCondition = " AND DATE(x.transac_dt) BETWEEN '$from_date' AND '$to_date'";

                                                            $fetch_utr = mysqli_query($con, "SELECT x.id as bnkimpid, y.payment_mode FROM `fin_banking_imports` x INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) WHERE x.id IS NOT NULL $dateCondition GROUP BY x.id ORDER BY x.id ASC");
                                                            while ($fetch_utrs = mysqli_fetch_object($fetch_utr)) { ?>
                                                                <option value="<?php echo $fetch_utrs->bnkimpid; ?>"><?php echo $fetch_utrs->bnkimpid; ?></option>
                                                            <?php } */?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="pmt_num" id="pmt_num" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select PMT Number</option>
                                                            <?php $fetch_pmt = mysqli_query($con, "SELECT x.id as bnkimpid, y.pmt_no FROM `fin_banking_imports` x INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) LEFT JOIN fin_statement_preview z ON (z.id = y.statement_id) WHERE x.id IS NOT NULL AND y.pmt_no IS NOT NULL ORDER BY y.pmt_no ASC");
                                                            while ($fetch_pmts = mysqli_fetch_object($fetch_pmt)) { ?>
                                                                <option value="<?php echo $fetch_pmts->pmt_no; ?>"><?php echo $fetch_pmts->pmt_no; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="tr_for" id="tr_for" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <!--<option value="">Select Transaction For</option>-->
                                                            <option value="">Select Payment For</option>
                                                            <?php $fetchtr = mysqli_query($con, "SELECT DISTINCT trnscto FROM fin_payment_entry WHERE trnscto!='' ORDER BY trnscto ASC;");
                                                            while ($fetchtrs = mysqli_fetch_object($fetchtr)) { ?>
                                                                <option value="<?php echo $fetchtrs->trnscto; ?>"><?php echo $fetchtrs->trnscto; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="org_for" id="org_for" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <!--<option value="">Select Transaction For</option>-->
                                                            <option value="">Select Organisation For</option>
                                                            <?php $fetchtrorg = mysqli_query($con, "SELECT y.organisation,y.id FROM fin_payment_entry x LEFT JOIN prj_organisation y ON x.orgnsn_name=y.id GROUP BY x.orgnsn_name ORDER BY orgnsn_name ASC;");
                                                            while ($fetchtorg = mysqli_fetch_object($fetchtrorg)) { ?>
                                                                <option value="<?php echo $fetchtorg->id; ?>"><?php echo $fetchtorg->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="acc_nou" id="acc_nou" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Account No.</option>
                                                            <?php $fetcrn1 = mysqli_query($con, "SELECT DISTINCT(account_num) as account_num FROM `fin_banking_imports` WHERE account_num!='' ORDER BY id DESC");
                                                            while ($fetcrns2 = mysqli_fetch_object($fetcrn1)) { ?>
                                                                <option value="<?php echo $fetcrns2->account_num; ?>"><?php echo $fetcrns2->account_num; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="req_no" id="req_no" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Request No.</option>
                                                            <?php $fetcrn = mysqli_query($con, "SELECT DISTINCT preqnum FROM `fin_payment_entry` WHERE preqnum!='' AND preqnum!='-'");
                                                            while ($fetcrns = mysqli_fetch_object($fetcrn)) { ?>
                                                                <option value="<?php echo $fetcrns->preqnum; ?>"><?php echo $fetcrns->preqnum; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="tr_type" id="tr_type" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Transaction Type</option>
                                                            <option value="Debit">Debit</option>
                                                            <option value="Credit">Credit</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="p_mode" id="p_mode" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Payment Mode</option>
                                                            <option value="online">Online</option>
                                                            <option value="offline">offline</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="req_amt" id="req_amt" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Request Amount </option>
                                                            <?php $fetchtr = mysqli_query($con, "SELECT DISTINCT transac_amt FROM `fin_banking_imports` WHERE is_pay_asgnd = '1'");
                                                            while ($fetchtrs = mysqli_fetch_object($fetchtr)) { ?>
                                                                <option value="<?php echo $fetchtrs->transac_amt; ?>"><?php echo $fetchtrs->transac_amt; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" fdprocessedid="p4wxmr">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button" fdprocessedid="gzf47j">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 pull-right">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                        <div class="text-center">
                                                            <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0">
                                                        <div class="num_rows ">
                                                            <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
                                                                <option value="10"> 10 </option>
                                                                <option value="25"> 25 </option>
                                                                <option value="50"> 50 </option>
                                                                <option value="100"> 100 </option>
                                                                <option value="200"> 200 </option>
                                                                <option value="500"> All (Max 500) </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>



                                <div class="table-responsive fixed-table-container">
                                    <table class="table table-striped table-bordered table-fixed thead table-hover w-100" id="directPayment" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center vlnSp" id="sl"> Sl. No</th>
                                                <th class="text-center vlnSp" id="utrNo"> UTR / Transaction Number</th>
                                                <th class="text-center vlnSp" id="pmtno"> PMT Number / Customer Refno</th>
                                                <th class="text-center vlnSp">Account Number</th>
                                                <!--<th class="text-center vlnSp" id="pmntRef"> Payment Referance</th>-->
                                                <th class="text-center vlnSp" id="payMod">Payment Mode</th>
                                                <th class="text-center vlnSp" id="RqNo"> Payment For / Head</th>
                                                <th class="text-center vlnSp" id="org"> Assign Request Numebr</th>
                                                <th class="text-center vlnSp" id="org"> Organiation Name</th>

                                                <th class="text-center vlnSp">Assign Credit To / Person</th>
                                                <th class="text-center vlnSp" id="pnm"> Assign Project</th>
                                                <th class="text-center vlnSp" id="spnm"> Assign Sub-Project</th>
                                                <th class="text-center vlnSp">Assign Order Number (PO/JO)/ Instrument No</th>
                                                <th class="text-center vlnSp">Assign Amount</th>
                                                <th class="text-center vlnSp">Transction Type</th>
                                                <th class="text-center vlnSp">Transction Date</th>
                                                <!-- <th class="text-center vlnSp">Statement Import Date</th>
                                                <th class="text-center vlnSp">Imported By</th>

                                                <th class="text-center vlnSp">Statement Approval Last Date</th>
                                                <th class="text-center vlnSp">Payment Assign By</th>
                                                <th class="text-center vlnSp">Confiramation status</th>
                                                <th class="text-center vlnSp">Confiramation Status Details</th>-->

                                                <th class="text-center vlnSp">Payment Reqeust By</th>
                                                <th class="text-center vlnSp">Request Date</th>
                                                <th class="text-center vlnSp">Request Approval Date</th>
                                                <th class="text-center vlnSp">Request Amount</th>
                                                <th class="text-center vlnSp">Request For</th>
                                                <th class="text-center vlnSp">Request Order Number</th>
                                                <th class="text-center vlnSp">Request Project</th>
                                                <th class="text-center vlnSp">Request Sub-project</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            /*$query = "SELECT x.id as bnkimpid, x.transac_dt, x.account_num, x.transac_type, x.transac_amt, x.reference, y.preqnum as ReqAssignNum, z.orgnstn_id,z.upload_dt,z.upload_by, m.fullname as Uupload_byName, y.* FROM `fin_banking_imports` x INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) LEFT JOIN fin_statement_preview z ON (z.id= y.statement_id) LEFT JOIN mstr_emp m ON (m.id = z.upload_by) WHERE x.id IS NOT NULL ";*/

                                            // $query = "SELECT x.id as bnkimpid, x.transac_dt, x.account_num, x.transac_type, x.transac_amt, x.reference, y.preqnum as ReqAssignNum, z.orgnstn_id, z.upload_dt, z.upload_by, m.fullname as Uupload_byName, y.*, y.payment_mode, CASE WHEN y.payment_mode = 'offline' THEN x.reference WHEN y.payment_mode = 'online' THEN IFNULL(opd.IBLRefNo, 'Not Available') ELSE x.reference END AS final_reference_no FROM `fin_banking_imports` x  INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) LEFT JOIN fin_statement_preview z ON (z.id = y.statement_id) LEFT JOIN mstr_emp m ON (m.id = z.upload_by)  WHERE x.id IS NOT NULL";
                                            $query = "SELECT x.id as bnkimpid, x.transac_dt, x.account_num, x.transac_amt, x.reference, x.dscrptn, y.preqnum as ReqAssignNum, z.orgnstn_id, z.upload_dt, z.upload_by, y.* FROM `fin_banking_imports` x INNER JOIN fin_payment_entry y ON (x.id = y.bnkimprt_id) LEFT JOIN fin_statement_preview z ON (z.id = y.statement_id) WHERE x.id IS NOT NULL AND y.pay_approval_stat='2'"

                                            ?>

                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count" style="margin-top:10px"></div>
                                </div>



                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </section>
    <div id="loader"><div class="spinner"></div></div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Account Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="exampleModal_body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalMain" tabindex="-1" aria-labelledby="approvalTrailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light position-relative">
                <h5 class="modal-title">Import Approval Trail</h5>
                <!-- Custom close button -->
                <button type="button" class="custom-close-btn" data-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body p-3" id="approvalTrailBody">
                <div class="text-center text-muted py-4">
                    <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Download Date Range Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="downloadModalLabel">Select Date Range (Max 3 Months)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="downloadForm">
                    <div class="form-group">
                        <label for="modalFromDate">From Date</label>
                        <input type="date" class="form-control" id="modalFromDate" required>
                    </div>
                    <div class="form-group">
                        <label for="modalToDate">To Date</label>
                        <input type="date" class="form-control" id="modalToDate" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmDownload">Download</button>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../new_footer.php'); ?>
<!-- Script for the Filter button cilck to show the table column -->

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        let th = $('#directPayment th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#directPayment td, #directPayment th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#directPayment td, #directPayment th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#directPayment td, #directPayment th').toggle(status);
            } else {
                $('#directPayment td:nth-child(' + (th.indexOf(value) + 1) + '), #directPayment th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var selectedCalType = null;

    function openDownloadModal(caltype) {
        selectedCalType = caltype;
        $('#downloadModal').modal('show');
    }

    $('#confirmDownload').on('click', function() {
        var fromDate = $('#modalFromDate').val();
        var toDate = $('#modalToDate').val();

        if (!fromDate || !toDate) {
            alert("Please select both From and To dates.");
            return;
        }

        const from = new Date(fromDate);
        const to = new Date(toDate);

        // Ensure to >= from
        if (to < from) {
            alert("To Date cannot be earlier than From Date.");
            return;
        }

        // Validate 3-month limit
        const monthDiff = (to.getFullYear() - from.getFullYear()) * 12 + (to.getMonth() - from.getMonth());
        if (monthDiff > 3) {
            alert("Please select a range of 3 months or less.");
            return;
        }

        // All good, trigger download
        $('#downloadModal').modal('hide');
        load_data('', '', selectedCalType, fromDate, toDate);
    });



    var dk = "<?php echo $_GET['tpe'] ?>";
    if (dk == '') {
        dk = 'Alldata';
    }


    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                load_data(current, start, typeS);
            }
        }
    }

    function srclear() {
        location.reload();
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '1');
        getUtrNumber(startDate, endDate);
    }

    function getUtrNumber(startDate, endDate){
        // alert(`startDate = ${startDate} , endDate = ${endDate}`);
        $('#utr_trn_no').html('');
        $.ajax({
            url:"ajax_payAssignVsPayreq.php",
            type:'post',
            data:{action:'getUtrNumberDtls',startDate:startDate, endDate:endDate},
            success:function(res){
                console.log(res);
                // return false;
                $('#utr_trn_no').html(res);
            }
        })
    }

    function load_data(current, start, srp, fromDate = '', toDate = '') {
        
        // alert('test');
        if (typeof current === 'undefined' || current === '') {
            current = 1;
        }
        var utr_trn_no = $('#utr_trn_no').val();
        // alert(utr_trn_no);

        var caltype = srp;
        var limit = $('#maxRows').val();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = " <?php echo $query; ?> ";

        // use modal-provided date if available, otherwise default page inputs
        var from_date = fromDate || $('#fdate').val();
        var to_date = toDate || $('#todate').val();
        

        // alert(`from_date - ${from_date} and to_date - ${to_date}`);
        

         var pmt_num = $.trim($('#pmt_num').val() || '');
        var tr_for = $.trim($('#tr_for').val() || '');
        var org_for = $.trim($('#org_for').val() || '');
        var req_no = $.trim($('#req_no').val() || '');
        var acc_nou = $.trim($('#acc_nou').val() || '');
        var tr_type = $.trim($('#tr_type').val() || '');
        var p_mode = $.trim($('#p_mode').val() || '');
        var req_amt = $('#req_amt').val();
        var search_input_all = $('#search_input_all').val();

        // Apply filters
        if (from_date !== '') {
            query += " AND DATE(x.transac_dt) >= '" + from_date + "'";
        }
        if (to_date !== '') {
            query += " AND DATE(x.transac_dt) <= '" + to_date + "'";
        }
        if (utr_trn_no !== '' && utr_trn_no != null) {
            query += " AND x.id = '" + utr_trn_no + "'";
        }
        if (pmt_num !== '') {
            query += " AND y.pmt_no = '" + pmt_num + "'";
        }
        if (tr_for !== '') {
            query += " AND y.trnscto = '" + tr_for + "'";
        }
        if (org_for !== '') {
            query += " AND y.orgnsn_name = '" + org_for + "'";
        }
        if (req_no !== '') {
            query += " AND y.preqnum = '" + req_no + "'";
        }
        if (acc_nou !== '') {
            query += " AND x.account_num = '" + acc_nou + "'";
        }
        if (tr_type !== '') {
            query += " AND y.trnsc_type = '" + tr_type + "'";
        }
        if (p_mode !== '') {
            query += " AND y.payment_mode = '" + p_mode + "'";
        }
        if (req_amt !== '') {
            query += " AND x.transac_amt = '" + req_amt + "'";
        }
        
        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                     query += " AND ( (DATE(x.transac_dt) = '" + search_input_all1 + "' " +
                     " OR DATE(z.upload_dt) = '" + search_input_all1 + "') )";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND ( " +
                    " y.pmt_no LIKE '%" + search_input_all + "%' OR " +
                    " y.trnscto LIKE '%" + search_input_all + "%' OR " +
                    " x.account_num LIKE '%" + search_input_all + "%' OR " +
                    " x.transac_amt LIKE '%" + search_input_all + "%' OR " +
                    " y.preqnum LIKE '%" + search_input_all + "%' OR " +
                    " x.transac_type LIKE '%" + search_input_all + "%' OR " +
                    " y.payment_mode LIKE '%" + search_input_all + "%'" +
                    " )";
            }
        }


       query += " ORDER BY x.id DESC ";
       console.log(query);

        // ---------------------------
        // ✅ Export: Excel (99 / 999)
        // ---------------------------
        if (caltype == '99' || caltype == '999') {
            // alert(caltype);
            $.ajax({
                url: "downEXLPaymentAssignBasis.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype,
                    pageNam: dk,
                    returntype: 'lst1'
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                     console.log(data);
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Payment_Assignment_Wise_Report.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });

            // ---------------------------
            // ✅ Export: PDF (88)
            // ---------------------------
        } else if (caltype == '88') {
            var url = "downPDFPaymentAssignBasis.php?query=" + encodeURIComponent(query) +
                "&caltype=" + encodeURIComponent(caltype) +
                "&pageNam=" + encodeURIComponent(dk) +
                "&headType=" + encodeURIComponent("Payment Assignment Wise Report");
            window.open(url, '_blank');

            // ---------------------------
            // ✅ Normal Pagination / Table Load
            // ---------------------------
        } else {
            $.ajax({
                url: "ajax_payAssignVsPayreq.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,
                    returntype: 'lst1'
                },
                beforeSend: function() {
                    $("tbody").html(`
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="../../settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
                },
                success: function(data) {
                    console.log(data);
                    // return false;
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            });
        }
    }


    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        // alert('dkd');
        var startDate = '<?php echo $from_date?>';
        var endDate = '<?php echo $to_date?>';
        getUtrNumber(startDate, endDate);
        load_data();
        // $('#directPayment th').addClass('sorting');
        $(document).on('change', '#nm', function() {
            load_data('', 0, '1');
        });
    });

    // $('#directPayment th').on("click", function() {
    //     if ($(this).hasClass("desc")) {
    //         $('#directPayment th').removeClass('desc');
    //         $('#directPayment th').removeClass('asc');
    //         $(this).addClass('asc');
    //     } else {
    //         $('#directPayment th').removeClass('desc');
    //         $('#directPayment th').removeClass('asc');
    //         $(this).addClass('desc');
    //     }
    //     load_data();
    // });
    
    //--Account details 
    /*function Get_accountDetails(account_num){
        $('#modalMain').modal('show');
        $('#approvalTrailBody').html(`
        <div class="text-center text-muted py-4">
          <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
          <p class="mt-2">Loading...</p>
        </div>`);
        
        $.ajax({
            url: 'fetch_AccountDetails.php',
            type: 'POST',
            data: {
                action:"AccountDetails",
                account_num: account_num
            },
            success: function(response) {
                $('#exampleModal_body').html(response);
            },
            error: function() {
                $('#exampleModal_body').html(`
                <div class="alert alert-danger text-center mb-0">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Error loading approval trail. Please try again.
                </div>
            `);
            }
        });
        
    }*/
</script>
<script>
$(document).on('click', '.view-btn', function () {

    var account_num = $(this).data('account');
    var bnkimpid    = $(this).data('id');

    Get_accountDetails(account_num, bnkimpid);
});

function Get_accountDetails(account_num, bnkimpid) {

    $('#exampleModal').modal('show');

    $('#exampleModal_body').html(`
        <div class="text-center text-muted py-4">
            <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2">Loading...</p>
        </div>
    `);

    $.ajax({
        url: 'fetch_AccountDetails.php',
        type: 'POST',
        data: {
            action: "AccountDetails",
            account_num: account_num,
            bnkimpid: bnkimpid
        },
        success: function(response) {
            $('#exampleModal_body').html(response);
        },
        error: function() {
            $('#exampleModal_body').html(`
                <div class="alert alert-danger text-center mb-0">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Error loading details. Please try again.
                </div>
            `);
        }
    });
}
</script>
