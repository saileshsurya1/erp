<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

?>


<title>Project Payment Lifecycle Management : Suryam Group</title>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];

$project_ID = isset($_GET['prj_id']) ? $_GET['prj_id'] : '';

if (!$project_ID) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}

$fetchSql = mysqli_query($con, "SELECT x.`pname`,x.`ptype`,y.`organisation` FROM `prj_project` x INNER JOIN `prj_organisation` y ON (x.ptype_org = y.id) WHERE x.id='$project_ID'");
$row = mysqli_fetch_object($fetchSql);
$project_name = $row->pname;
$org = $row->pname;
$ptype = $row->ptype;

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
                    Project Payment Lifecycle Management
                    <span class="float-right list_icon mt-1" style="display:inline-flex; gap:6px; align-items:center;">
                        <a class="btn btn-social-icon"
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
                        </a>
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

                    <!-- project Name -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-store"></i>
                        <label for="Vend_name">Project Name:</label>
                        <input id="prjctnm" value="<?php echo $project_ID; ?>" type="hidden" />
                        <?php echo $project_name; ?>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-store"></i>
                        <label for="Vend_name">Organisation Name:</label>
                        <?php echo $org; ?>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-store"></i>
                        <label for="Vend_name">Project Type:</label>
                        <?php echo $ptype; ?>
                    </div>

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;  justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Pending Payment Request Details</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 "  id="invdtlmodbdy1">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;  justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Pending Cheque Request</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 "  id="invdtlmodbdy2">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;  justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Cheque Requests Approved but Cheques Not Yet Issued</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 "  id="invdtlmodbdy3">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;  justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Request Amount pending for Banking Import</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" id="invdtlmodbdy4">

                </div>
            </div>
        </div>
        <!--  -->
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;  justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Total Request Amount pending for Assignment</h5>

            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0"  id="invdtlmodbdy5">

                </div>
            </div>
        </div>
        <!--  -->


    </section>
</div>
<script>
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, {
        customClass: 'custom-tooltip' // Add custom class
    }));

    $(document).ready(function() {
        invdtlmodbdy1('Pending Payment Requests', 'PR0243-SP');
        invdtlmodbdy2('Pending Cheque Requests', 'CR0999-SP');
        invdtlmodbdy3('Cheque Requests Approved but Cheques Not Yet Issued', 'CR01-SP');
        invdtlmodbdy4('Pending Banking Import', 'PBNK-SP');
        invdtlmodbdy5('Pending Assignment', 'PA01-SP');

    });

    function invdtlmodbdy1(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#prjctnm').val();

        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy1").html(res);
            }
        });
    }

    function invdtlmodbdy2(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#prjctnm').val();

        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy2").html(res);
            }
        });
    }

    function invdtlmodbdy3(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#prjctnm').val();

        //alert(splrnm);

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function invdtlmodbdy4(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#prjctnm').val();

        //alert(splrnm);

        $("#invdtlmodhead4").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy4").html(res);
            }
        });
    }

    function invdtlmodbdy5(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var p_no = $('#prjctnm').val();

        //alert(splrnm);

        $("#invdtlmodhead5").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,

            },
            success: function(res) {
                $("#invdtlmodbdy5").html(res);
            }
        });
    }
    
    function downloadReport(type) {
        var prj_id = $('#prjctnm').val();
     
        if (!prj_id) {
            alert('Project ID not found.');
            return;
        }
     
        var form = $('<form>', {
            method : 'POST',
            action : 'project_anomaly_download.php',
            target : type == 1 ? '_blank' : '_self'
        });
     
        var fields = {
            prj_id : prj_id,
            type   : type
        };
     
        $.each(fields, function(k, v) {
            form.append($('<input>', { type: 'hidden', name: k, value: v }));
        });
     
        $('body').append(form);
        form[0].submit();
        form.remove();
    }
</script>

<?php require_once('../../../new_footer.php'); ?>