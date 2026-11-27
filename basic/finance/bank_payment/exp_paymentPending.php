<?php
require_once('../../auth.php');
require_once('../../config.php');
// require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
$seesionid = $_SESSION['ERP_SESS_ID'];
?>



<div class="col-lg-12 col-md-12">
    <div class="ten-vertical">
        <ul class="nav nav-pills">
            <li><a href="payment_pending.php?ttsub=exp" class="btn-vertical" data-toggle="pill" data-target="#expense-req" role="tab"><span>Expense Request</span><span class="badge"><?php echo getexpensetablecount($con, 'exp_payment_request', "is_approve_show = '3' AND payment_status != '1'"); ?></span></a></li>
        </ul>
    </div>
</div>
<div class="col-lg-12 col-md-12">
    <div class="tab-content p-0">
        <div class="tab-pane fade" id="expense-req" role="tabpanel">
            <h5 class="bg-success p-1 text-center">Expense Approved Payment Request</h5>
            <div class="col-lg-12 col-md-12 col-xs-12">
                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                    <div class="num_rows">
                        <select class="form-control" name="state" id="maxRows" onChange="fetch_body()">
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
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="exppay" style="width: 100%;">
                    <thead style="background-color: #9c9c9c;">
                        <tr>
                            <th id="sln" class="text-center">Sl No</th>
                            <th id="reqno" class="text-center">Request No</th>
                            <th id="reqby" class="text-center">Request By</th>
                            <th id="reqf" class="text-center">Request for</th>
                            <th id="totam" class="text-center">Total Amount</th>
                            <th id="purp" class="text-center">Purpose</th>
                            <th id="reqd" class="text-center">Request Date</th>
                            <th id="trdt" class="text-center">Transaction Date</th>
                            <th id="payf" class="text-center">Payment From </th>
                            <th id="paym" class="text-center">Payment Mode</th>
                            <th id="pays" class="text-center">Payment Status</th>
                            <th id="op" class="text-center">Operations</th>
                        </tr>
                    </thead>
                    <?php

                    $result = mysqli_query($con, "SELECT x.`id` as mainid,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,b.`pname`,x.`payment_status` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' AND x.`is_approve_show` = '3' AND x.`payment_status` != '1' ");
                    ?>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="col-lg-12 mt-1" id="rows_count"></div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function() {
        fetch_body();

    });

    function fetch_body(current, start) {
        var limit = $('#maxRows').val();

        <?php if (isset($_GET['ttsub']) && ($_GET['ttsub'] == 'exp')) { ?>
            var pgNm = "exp";
        <?php } ?>

        var query = "<?php echo $result; ?>";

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
            sortby = "ORDER BY `x`.`id` DESC ";
        }
        // if (field == 'sln') {
        //     query += " ORDER BY `s`.`organisation` ";
        // }
        // if (field == 'reqno') {
        //     query += " ORDER BY `x`.`payreqfor`";
        // }
        // if (field == 'reqby') {
        //     query += " ORDER BY `z`.`pr_num`";
        // }
        // if (field == 'reqf') {
        //     query += "ORDER BY `x`.`payreqdt`";
        // }
        // if (field == 'totam') {
        //     query += " ORDER BY `z`.`payreq_amt`";
        // }
        // if (field == 'purp') {
        //     query += " ORDER BY `y`.`fullname`";
        // }
        // if (field == 'reqd') {
        //     query += " ORDER BY `x`.`id` ";
        // }
        // if (field == 'trdt') {
        //     query += " ORDER BY `x`.`id` ";
        // }
        // if (field == 'payf') {
        //     query += " ORDER BY `z`.`payreq_status`";
        // }
        // if (field == 'paym') {
        //     query += " ORDER BY `z`.`payreq_status`";
        // }
        // if (field == 'pays') {
        //     query += " ORDER BY `z`.`payreq_status`";
        // }
        // if (field == 'op') {
        //     query += " ORDER BY `z`.`payreq_status`";
        // }
        query += sortby;

        console.log(query);
        $.ajax({
            url: "get_data_allpending.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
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
        fetch_body(current);
    }
    $(document).ready(function() {
        fetch_body();
        $('#exppay th').addClass('sorting');
    });
    $('#exppay th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#exppay th').removeClass('desc');
            $('#exppay th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#exppay th').removeClass('desc');
            $('#exppay th').removeClass('asc');
            $(this).addClass('desc');
        }
        fetch_body();
    });
</script>