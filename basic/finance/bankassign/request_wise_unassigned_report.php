<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>
<title>Request Wise Unassigned Report</title>
<!-- <link rel="stylesheet" href="../payment/inbnk_fund_transefer/inf.css"> -->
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

    .custom-close-btn {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 20px;
        height: 20px;
        border: 1px solid #555;
        border-radius: 4px;
        background-color: #fff;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        z-index: 1056;
    }

    .custom-close-btn:hover {
        background-color: #f0f0f0;
        color: #000;
        border-color: #333;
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
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    .approver-column {
        white-space: normal;          
        word-break: break-word;       
        overflow-wrap: anywhere;      
        min-width: 160px;
        max-width: 240px;
        vertical-align: top;
    }
    .table {
        table-layout: auto;
        width: auto;
        min-width: 100%;
    }

    .table td.approver-column{
        white-space: normal !important;
        overflow-wrap: anywhere;
        word-break: normal;
        overflow: visible;   
        vertical-align: top;
        min-width: 160px;
        max-width: 240px;
    }
    
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> Reqeust Wise Unassigned Report </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">

                <div class="panel tabbed-panel panel-info">


                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 panel-title pull-left p-0">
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
                                <li class="p-1 pb-0"><a href="all_payment_assign_report.php" style="border-bottom: none;"> Request  </a></li>
                                <li class="p-1 pb-0 "><a href="Statement_payment_assign_report.php" style="border-bottom: none;"> Statement  </a></li>
                                <li class="p-1 pb-"><a href="mngbankimportdetails.php" style="border-bottom: none;"> All Import </a></li>
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="request_wise_unassigned_report.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> Request Wise Unassigned </a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/unassignedlist.php"?>" style="border-bottom: none;" target="__blank"> Payment Unassigned List</a></li>
                                <li class="p-1 pb-"><a href="<?= SITE_URL."/basic/finance/finReport/Payment_assign/finalUnAssignPayments.php"?>" style="border-bottom: none;" target="__blank"> Final Payment Unassigned List</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-lg-3 col-sm-3 col-xs-12 panel-title pull-left p-0">
                            <h5 class="alert-success my-1 p-1 pull-right"><span style="color: brown;">Unassigned Request</span></h5>
                        </div>

                        <div class=" col-lg-1 col-md-1 col-sm-1 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right">
                                <!--<a class="btn btn-social-icon"-->
                                <!--    data-toggle="tooltip"-->
                                <!--    data-placement="top"-->
                                <!--    title="Download Documentation"-->
                                <!--    href="download_allpaymentasgn_report_documentation.php">-->
                                <!--    <i class="fa-solid fa-book fa-lg" style="color:#2B579A;"></i>-->
                                <!--</a>-->
                                 <a onclick="openDownloadModal()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> 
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
                                                        <input type="date" name="from_date" class="form-control" id="from_date" value="<?php echo date('Y-m-d', strtotime('-3 months')) ?>" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control" id="to_date" value="<?php echo date('Y-m-d') ?>" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="tr_for" id="tr_for" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Select Transaction For</option>
                                                            <?php $fetchtr = mysqli_query($con, "SELECT DISTINCT trnscto FROM `fin_payment_entry` WHERE trnscto!=''");
                                                            while ($fetchtrs = mysqli_fetch_object($fetchtr)) { ?>
                                                                <option value="<?php echo $fetchtrs->trnscto; ?>"><?php echo $fetchtrs->trnscto; ?></option>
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
                                               
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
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
                                    <table class="table table-striped table-fixed thead table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark" style="top: 0px !important;">
                                            <tr>
                                                <th>SN</th>
                                                <th class="text-center sorting">Organization</th>
                                                <th class="text-center sorting">Transaction For</th>
                                                <th class="text-center sorting">Request Date</th>
                                                <th class="text-center sorting">Request No.</th>
                                                <th class="text-center sorting">Request By</th>
                                                <th class="text-center sorting">Payment To</th>
                                                <th class="text-center sorting">Request Amount</th>
                                                <th class="text-center sorting">Transaction Type</th>
                                                <th class="text-center sorting">Payment Mode</th>
                                                <th class="text-center sorting">Transaction Amount</th>
                                                <th class="text-center sorting">Paid Amount</th>
                                                <th class="text-center sorting">Assign Status</th>
                                                <th class="text-center sorting">Confiramation Details</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">Status Details</th>
                                                
                                                <th class="text-center sorting">Final Approval Date</th>

                                                <th class="text-center sorting">Request Project</th>
                                                <th class="text-center sorting">Request Sub Project</th>
                                                <!-- <th class="text-center sorting">Business Unit</th> -->
                                                <!-- <th class="text-center sorting">Request Order Number</th> -->
                                                <th class="text-center sorting">Statement Import Date</th>
                                                <th class="text-center sorting">Imported By</th>
                                                <th class="text-center sorting">Statement Approval Last Date</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // $result1 = "SELECT fpe.*, fbi.transac_dt, fbi.transac_amt, fbi.payee_name, fbi.account_num, fsp.bnkacc_id, fsp.orgnstn_id, fsp.upload_dt, fsp.upload_by FROM fin_payment_entry fpe LEFT JOIN fin_banking_imports fbi ON fpe.bnkimprt_id = fbi.id LEFT JOIN fin_statement_preview fsp ON fpe.statement_id = fsp.id WHERE fpe.status='1'"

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
</div>
<!-- /#wrapper -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<script type="text/javascript">
    $(document).ready(function() {
        $('#listing_tableID th').addClass('sorting');
        load_data();
    });
    $('#listing_tableID th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    let th = $('#listing_tableID th').map(function() {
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
                $('#listing_tableID td, #listing_tableID th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID td, #listing_tableID th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID td, #listing_tableID th').toggle(status);
        } else {
            $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function validateDates() {
        let fromDate = document.getElementById('from_date');
        let toDate = document.getElementById('to_date');

        // when from_date is picked, restrict to_date
        if (fromDate.value) {
            toDate.min = fromDate.value;
        } else {
            toDate.removeAttribute('min');
        }

        // when to_date is picked, restrict from_date
        if (toDate.value) {
            fromDate.max = toDate.value;
        } else {
            fromDate.removeAttribute('max');
        }

        // optional: reset invalid values automatically
        if (fromDate.value && toDate.value && fromDate.value > toDate.value) {
            toDate.value = fromDate.value;
        }
    }

    function srclear() {
        location.reload();
    }

    function handleDateSelection() {
        var startDate = $('#from_date').val();
        var endDate = $('#to_date').val();

        load_data('', 0, '1');
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var pgNm = "allassignedreport";
        if (start != "") {
            var start = 0;
        }

        console.log(`limit = ${limit}, start = ${start}`);
        var query = "";

        /** ---------- FILTERS ---------- **/
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tr_for = $.trim($('#tr_for').val() || '');
        var req_no = $.trim($('#req_no').val() || '');
        // var tr_type = $('#tr_type').val();
        // var p_mode = $('#p_mode').val();
        // var req_amt = $('#req_amt').val();
        var altbsurch = $('#altbsurch').val();

        // var is_approved = $('#is_approved').val();
        if (from_date != '') {
            query += " AND A.request_date >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND A.request_date <= '" + to_date + "'";
        }
        if (tr_for != '') {
            query += " AND A.request_for = '" + tr_for + "'";
        }
        if (req_no != '') {
            query += " AND A.request_no = '" + req_no + "'";
        }

        /** ---------- MASTER SEARCH ---------- **/
        if (altbsurch != '') {
            query += " AND (" +
                " A.request_no LIKE '%" + altbsurch + "%'" +
                " OR A.request_for LIKE '%" + altbsurch + "%'" +
                ")";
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
            sortby = " ORDER BY A.request_date DESC";
        }



        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_request_wise_unassigned_report.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                console.log(data);
                var obj = jQuery.parseJSON(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }

    /** ---------- EXCEL DOWNLOAD MODAL ---------- **/
    function openDownloadModal() {
        // Modal ko page ki current dates se prefill karo
        $('#modalFromDate').val($('#from_date').val());
        $('#modalToDate').val($('#to_date').val());
        $('#downloadModal').modal('show');
    }

    $('#confirmDownload').on('click', function() {
        var fromDate = $('#modalFromDate').val();
        var toDate   = $('#modalToDate').val();

        if (!fromDate || !toDate) {
            alert("Please select both From and To dates.");
            return;
        }

        var from = new Date(fromDate);
        var to   = new Date(toDate);

        if (to < from) {
            alert("To Date cannot be earlier than From Date.");
            return;
        }

        // 3 month limit: from date + 3 months se aage nahi hona chahiye
        var maxTo = new Date(from);
        maxTo.setMonth(maxTo.getMonth() + 3);
        if (to > maxTo) {
            alert("Please select a range of 3 months or less.");
            return;
        }

        $('#downloadModal').modal('hide');
        downloadexcel(fromDate, toDate);
    });

    function downloadexcel(fromDate, toDate) {
        var pgNm = "allpaymentassign";
        var query = "";

        /** ---------- FILTERS ---------- **/
        // Modal se aayi dates use karo, nahi to page ki dates
        var from_date = fromDate || $('#from_date').val();
        var to_date   = toDate   || $('#to_date').val();
        var tr_for = $.trim($('#tr_for').val() || '');
        var req_no = $.trim($('#req_no').val() || '');
        var altbsurch = $('#altbsurch').val();

        if (from_date != '') {
            query += " AND A.request_date >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND A.request_date <= '" + to_date + "'";
        }
        if (tr_for != '') {
            query += " AND A.request_for = '" + tr_for + "'";
        }
        if (req_no != '') {
            query += " AND A.request_no = '" + req_no + "'";
        }

        /** ---------- MASTER SEARCH ---------- **/
        if (altbsurch != '') {
            query += " AND (" +
                " A.request_no LIKE '%" + altbsurch + "%'" +
                " OR A.request_for LIKE '%" + altbsurch + "%'" +
                ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield  = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field  = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field  = descsortfield;
        } else {
            sortby = " ORDER BY A.request_date DESC";
        }
        query += sortby;

        $.ajax({
            url: "allunassignedExcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            beforeSend: function() {
                $("#loader").show();
            },
            success: function(data) {
                setTimeout(function() {
                    $("#loader").hide();
                }, 1000);
                var blob = new Blob([data], { type: 'text/csv' });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allpaymentassign.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
</script>