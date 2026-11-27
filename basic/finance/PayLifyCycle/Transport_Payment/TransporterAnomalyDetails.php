<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
?>

<title>Transporter Credit Limit Anomaly Details : Suryam Group</title>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];

$transporter_ID = isset($_GET['trns_id']) ? $_GET['trns_id'] : '';

if (!$transporter_ID) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}


$fetchSql = mysqli_query($con, "SELECT x.`transport_name`,x.`pan`,x.`transport_address`,x.`bilstate`,y.sname,x.`created_on` FROM `prj_transport` x INNER JOIN `prj_state` y ON(x.bilstate = y.id) WHERE x.id='$transporter_ID'");
$row = mysqli_fetch_object($fetchSql);
$transporter_name = $row->transport_name;
$transporter_pan = $row->pan;
$transporter_address = $row->transport_address;
$bilstate = $row->bilstate;
$sname = $row->sname;
$created_on = $row->created_on;

?>
<style>
    .wrapped-text {
        word-wrap: break-word;
        max-width: 200px;
    }

    .custom-tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #4a4a4a;
    }

    .custom-tooltip.bs-tooltip-top {
        background-color: #4a4a4a;
        color: #f1f1f1;
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 15px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    .custom-tooltip .tooltip-inner {
        background-color: transparent;
        /* Match tooltip background color */
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    Transporter Credit Limit Anomaly Details
                    <span class="float-right list_icon mt-1" style="display:inline-flex; gap:6px; align-items:center;">
                        <!-- <a class="btn btn-social-icon"
                            data-toggle="tooltip" data-placement="top"
                            data-original-title="Download PDF"
                            onclick="downloadReport(1);">
                            <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                        </a>
                        <a class="btn btn-social-icon"
                            data-toggle="tooltip" data-placement="top"
                            data-original-title="Download Excel"
                            onclick="downloadReport(2);">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                        </a> -->
                        <a href="#" onclick="history.back()">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1 " style="padding-left: 0px !important;">

                    <!-- Transporter Name -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-store"></i>
                        <label for="Vend_name">Transporter Name:</label>
                        <?php echo $transporter_name; ?>
                    </div>

                    <!-- PAN Number -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-id-card"></i>
                        <label for="project_name">PAN Number:</label>
                        <?php echo $transporter_pan; ?>
                    </div>

                    <!-- Transporter Address -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <label for="project_name">Address:</label>
                        <?php echo $transporter_address; ?>
                    </div>

                    <!-- Bill State -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-map-marker"></i>
                        <label for="project_name">Bill State:</label>
                        <?php echo $sname; ?>
                    </div>

                    <!-- Created On -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-calendar"></i>
                        <label for="project_name">Created On:</label>
                        <?php echo $created_on; ?>
                    </div>


                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Pending Payment Request</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy1">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Pending Journal Expense Request</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy2">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Pending Adjustment Invoice (Dr) Request</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy3">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Request Amount pending for Banking Import</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy4">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Request Amount pending for Assignment</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy5">

                </div>
            </div>
        </div>
        <!--  -->
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Direct Debit Pending Payment</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0  "   id="invdtlmodbdy6">

                </div>
            </div>
        </div>
        <!--  -->

        <input id="trnsprt_id" value="<?php echo $transporter_ID; ?>" type="hidden" />
    </section>
</div>
<script>
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, {
        customClass: 'custom-tooltip' // Add custom class
    }));

    $(document).ready(function() {
        invdtlmodbdy1('Pending Payment Requests', 'PR0243-S');
        invdtlmodbdy2('Pending Journal Expense', 'JEPR03-S');
        invdtlmodbdy3('Pending Adjustment Invoice', 'ADI03-S');
        invdtlmodbdy4('Pending Banking Import', 'PBNK-S');
        invdtlmodbdy5('Pending Payment Assign', 'PA01-S');
        invdtlmodbdy6('Direct Debit Pending Payment', 'DDP-S');

    });

    function invdtlmodbdy1(Types, category) {


        $("#invdtlmodbdy1").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter",

            },
            success: function(res) {
                $("#invdtlmodbdy1").html(res);
            }
        });
    }

    function invdtlmodbdy2(Types, category) {


        $("#invdtlmodbdy2").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead2").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter",

            },
            success: function(res) {
                $("#invdtlmodbdy2").html(res);
            }
        });
    }

    function invdtlmodbdy3(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter"
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function invdtlmodbdy4(Types, category) {


        $("#invdtlmodbdy4").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead4").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter"
            },
            success: function(res) {
                $("#invdtlmodbdy4").html(res);
            }
        });
    }

    function invdtlmodbdy5(Types, category) {


        $("#invdtlmodbdy5").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead5").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter"
            },
            success: function(res) {
                $("#invdtlmodbdy5").html(res);
            }
        });
    }

    function invdtlmodbdy6(Types, category) {


        $("#invdtlmodbdy6").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var transport_id = $('#trnsprt_id').val();

        //alert(splrnm);

        $("#invdtlmodhead6").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                trnsprt_id: transport_id,
                requestType: "Transporter"
            },
            success: function(res) {
                $("#invdtlmodbdy6").html(res);
            }
        });
    }

    function downloadReport(type) {
        var transport_id = $('#trnsprt_id').val();

        if (!transport_id) {
            alert('Transporter ID not found.');
            return;
        }

        var form = $('<form>', {
            method: 'POST',
            action: 'TransporterAnomalyDownload.php',
            target: type == 1 ? '_blank' : '_self'
        });

        var fields = {
            trnsprt_id: transport_id,
            type: type
        };

        $.each(fields, function(k, v) {
            form.append($('<input>', {
                type: 'hidden',
                name: k,
                value: v
            }));
        });

        $('body').append(form);
        form[0].submit();
        form.remove();
    }
</script>

<?php require_once('../../../new_footer.php'); ?>