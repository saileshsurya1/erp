<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../authadmin.php'); // Set This Page For Only Admin Accessible 
require_once('../../../config.php');
require_once '../../../new_header.php';
//include('payfunction.php');
error_reporting(0);
global $con;
$requestfor = '';
?>
<title>Internal Fund Transfer</title>

<style>
    #listing_reqtab .table-responsive {
        overflow-x: auto;
    }

    #listing_tableID thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Internal Fund Transfer</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Internal Fund Transfer Pending Payment</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <label for="pname">Assigned To</label> -->
                                                        <select name="prj_project" class="form-control select2" id="prj_project" onChange="load_data('', 0)">
                                                            <option value="">Select Project</option>
                                                            <?php $fetchpro = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE status = '1'");
                                                            while ($fetchprjproject = mysqli_fetch_object($fetchpro)) { ?>
                                                                <option value="<?php echo $fetchprjproject->id; ?>"><?php echo $fetchprjproject->pname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="sub_project" id="sub_project" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Sub Project name</option>
                                                            <?php $fetchsubpro = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE status = '1'");
                                                            while ($fetchprjsubproject = mysqli_fetch_object($fetchsubpro)) { ?>
                                                                <option value="<?php echo $fetchprjsubproject->id; ?>"><?php echo $fetchprjsubproject->spname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <label for="pname">Assigned To</label> -->
                                                        <select name="req_no" class="form-control select2" id="req_no" onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php $fetchreq_no = mysqli_query($con, "SELECT id, request_num FROM `internal_fund_transfer` WHERE approval_status = '1' AND payment_status = '0'");
                                                            while ($fetchreqno_res = mysqli_fetch_object($fetchreq_no)) { ?>
                                                                <option value="<?php echo $fetchreqno_res->id; ?>"><?php echo $fetchreqno_res->request_num; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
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
                                                        <a href="payment_pending.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-condensed table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>SN</th>
                                                <th id="req_no" class="text-center sorting">Request No</th>
                                                <th id="from_prj" class="text-center sorting">From Project</th>
                                                <th id="from_sbprj" class="text-center sorting">From Sub Project</th>
                                                <th id="from_org" class="text-center sorting">From Organization</th>
                                                <th id="from_type" class="text-center sorting">From Type</th>
                                                <th id="from_bnk" class="text-center sorting">From Bank Name</th>
                                                <th id="from_mainbnk" class="text-center sorting">From Main Bank Name</th>
                                                <th id="from_bnk_acc" class="text-center sorting">From Account Name</th>
                                                <th id="from_bnk_accno" class="text-center sorting">From Account Number</th>
                                                <th id="to_prj" class="text-center sorting">To Project</th>
                                                <th id="to_sbprj" class="text-center sorting">To Sub Project</th>
                                                <th id="to_org" class="text-center sorting">To Organization</th>
                                                <th id="to_type" class="text-center sorting">To Type</th>
                                                <th id="to_bnk" class="text-center sorting">To Bank Name</th>
                                                <th id="to_mainbnk" class="text-center sorting">To Main Bank Name</th>
                                                <th id="to_bnk_acc" class="text-center sorting">To Account Name</th>
                                                <th id="to_bnk_accno" class="text-center sorting">To Account Number</th>
                                                <th id="trnsf_amt" class="text-center sorting">Transfer Amount</th>
                                                <th id="res_prsn" class="text-center sorting">Respnsible Person</th>
                                                <th id="created_by" class="text-center sorting">Created By</th>
                                                <th id="date" class="text-center sorting">Creation Date</th>
                                                <th class="text-center">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.payment_type,x.created_by,x.created_at,x.status,x.approval_status,x.current_aprvl_stage,x.banking_status,x.banking_approval_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id AS from_org_id,fromd.bank_id AS from_bank_id,fromd.bank_name_id AS from_bank_name_id,fromd.acc_name_id AS from_acc_name_id,fromd.acc_number  AS from_acc_number,fromd.account_type AS from_account_type,fromd.avail_bal AS from_avail_bal,tod.prjId AS to_project_id,tod.subprjId      AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.bank_name_id  AS to_bank_name_id,tod.acc_name_id  AS to_acc_name_id,tod.acc_number AS to_acc_number,tod.account_type AS to_account_type,tod.avail_bal AS to_avail_bal FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM'LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE x.status = '1' AND x.approval_status = '1' AND x.payment_status = 0 AND x.banking_status = 0";
                                            ?>
                                        </tbody>
                                    </table>
                                    <div id="rows_count"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Modal Start -->
    <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" style="width: 50%;"> <!-- Set the width as per your requirement -->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body payment_details_body">
                    <div class="loader">
                        Please wait, Your request is processing.....
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body paymentmodal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title  text-center">Payment Alert</h4>
                </div>
                <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal -->
    <div class="modal fade" id="confirmationModal" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center">Confirmation</h4>
                </div>
                <div class="modal-body confirmationModal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal end -->
    <!-- Reject modal end -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="rejct_modlBody">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Reject modal end -->
    <!-- Modal End -->
</div>
<?php require_once('../../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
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

    function load_data(current, start) {
        // alert('ok loading..........');
        var limit = $('#maxRows').val();
        var pgNm = "iftreq";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        // var query = "<?php echo $query; ?>";
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var req_no = $('#req_no').val();

        var ascsortfield, ascsortfield = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        // console.log(query);
        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                // query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                org_name: org_name,
                prj_project: prj_project,
                sub_project: sub_project,
                req_no: req_no,
                ascsortfield: ascsortfield,
                descsortfield: descsortfield,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                // console.log(obj['tbl']);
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

    function downloadexcel_all() {
        var pgNm = "iftreq";
        var query = "<?php echo $query; ?>";
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var req_no = $('#req_no').val();

        // console.log(`Org: ${org_name}, Project: ${prj_project}, Subproject: ${sub_project}, Request No: ${req_no}`);
        // return false;
        // Organization filter
        if (org_name != '') {
            query += " AND (fromd.org_id = '" + org_name + "' OR tod.org_id = '" + org_name + "')";
        }
        // Project filter
        if (prj_project != '') {
            query += " AND (fromd.prjId = '" + prj_project + "' OR tod.prjId = '" + prj_project + "')";
        }
        // Subproject filter
        if (sub_project != '') {
            query += " AND (fromd.subprjId = '" + sub_project + "' OR tod.subprjId = '" + sub_project + "')";
        }
        // Request No filter
        if (req_no != '') {
            query += " AND x.id = '" + req_no + "'";
        }

        // console.log(`Final Query: ${query}`);
        // return false;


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
            sortby = " ORDER BY id DESC";
        }
        query += sortby;
        $.ajax({
            url: "inftexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Internal_Fund_Transfer.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>
<!-- script to disable right click -->
<script>
    // document.addEventListener("contextmenu", function(event) {
    //     event.preventDefault();
    // });
</script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        load_data();
        const tables = document.querySelectorAll(
            "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
        );

        tables.forEach((table) => {
            const thead = table.querySelector("thead");

            if (thead) {
                const tableContainer = table.closest(".table-responsive");

                tableContainer.addEventListener("scroll", function() {
                    let scrollTop = tableContainer.scrollTop;
                    thead.style.position = "sticky";
                    thead.style.top = "0"; // Stick to the top of the container
                    thead.style.zIndex = "999";
                    thead.style.background = "#f9f9f9"; // Ensure visibility
                });
            }
        });
    });

    function addToUrl(requestfor) {
        let url = new URL(window.location.href);
        url.searchParams.set('requestfor', requestfor);
        window.location.href = url.toString(); // Reloads the page with updated URL
    }

    function paymentDetailsfunction(reqid, reqfor, mode, currentmonth = '', reqNumber) {
        $.ajax({
            type: 'POST',
            url: 'Checkpayments.php',
            data: {
                action: 'checkPaymentStatus',
                rqNumber: reqNumber,
                reqfor: reqfor
            },
            cache: false,
            success: function(response) {
                // Trim any accidental whitespace
                var trimmedresponse = $.trim(response);

                // Handle numeric and error cases
                if (trimmedresponse === '0') {
                    // alert(reqfor)
                    // Not paid — proceed to show payment details
                    let req_url = '<?php echo SITE_URL; ?>/basic/finance/bank_payment/Inft/iftrequestdetails.php';

                    $.ajax({
                        type: 'POST',
                        url: req_url,
                        data: {
                            reqid: reqid,
                            reqfor: reqfor,
                            mode: mode,
                            current_month: currentmonth
                        },
                        cache: false,
                        success: function(html) {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(html);
                        },
                        error: function() {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(
                                "<h4 class='text-danger'>Error loading payment details. Please try again.</h4>"
                            );
                        }
                    });
                } else if (parseInt(trimmedresponse) > 0) {
                    // Already paid
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-warning'>This payment request is already paid!<br>Please check the report and refresh the page.</h4><center>"
                    );
                    // Optional auto-refresh after 3 sec
                    setTimeout(() => location.reload(), 3000);
                } else {
                    // Error
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-danger'>There was an error while checking payment status. Please contact support.</h4><center>"
                    );
                }
            },
            error: function() {
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
                );
            }
        });
    }

    //IFT Payment Function Created By Alok ---------------------------------
    function iftPaymentFunction(paymentid, req_number, orgname, requestamount, accountnumber, bnkifsc, bnkaccname, bnkbranch, tablename, modulename, fromaccount_no, fromorgnameid, frombanknameid, fromaccname, frombnkname, frombankid) {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Inft/ift_payment_modaldetails.php",
            data: {
                paymentid: paymentid,
                req_number: req_number,
                orgname: orgname,
                requestamount: requestamount,
                accountnumber: accountnumber,
                bnkifsc: bnkifsc,
                bnkbranch: bnkbranch,
                bnkaccname: bnkaccname,
                tablename: tablename,
                modulename: modulename,
                mode: 'online',
                fromaccount_no: fromaccount_no,
                fromorgnameid: fromorgnameid,
                frombanknameid: frombanknameid,
                fromaccname: fromaccname,
                frombnkname: frombnkname,
                frombankid: frombankid,
            },
            cache: false,

            success: function(res) {
                console.log($('#paymentopenmodal').hasClass('show'));
                // return false;
                // alert(res);
                if (res == 0) {
                    $('#paymentopenmodal').modal('hide');
                    // alert('Bank Account Number ('+ fromaccount_no +') is not mapping with API')
                    $('#errorid').html('Bank Account Number (' + fromaccount_no + ') is not mapping with API');
                    // Hide after 5 seconds
                    setTimeout(function() {
                        $('#errorid').fadeOut(function() {
                            $(this).html('').show();
                        });
                    }, 3000);
                    return false;
                } else {
                    $('#payment_request_details').modal('hide');
                    $('#paymentopenmodal').modal('show');
                    $("#paymentopenmodal").find(".paymentmodal-body").empty();
                    $("#paymentopenmodal").find(".paymentmodal-body").append(res);
                }

            },
            error: function(xhr, status, err) {
                console.log('AJAX ERROR:', xhr.status, xhr.responseText, err);
            }
        });
    }
    //IFT Payment Function Created By Alok ---------------------------------
</script>