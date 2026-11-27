<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
?>


<div class="col-lg-12 col-md-12">
    <div class="ten-vertical">
        <ul class="nav nav-pills">
            <li onclick="callmebody('sup')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#supplier-req" role="tab"><span>Supplier Request</span><span class="badge"><?php echo getexpensetablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '0' AND request_for = 'Supplier'"); ?></span></a></li>

            <li onclick="callmebody('vend')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#vender-req" role="tab"><span>Vendor Request</span><span class="badge"><?php echo getexpensetablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '0' AND request_for = 'Vendor'"); ?></span></a></li>

            <li onclick="callmebody('trans')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#transport-req" role="tab"><span>Transport Request</span><span class="badge"><?php echo getexpensetablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '0' AND request_for = 'Transporter'"); ?></span></a></li>

            <li onclick="callmebody('othr')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#other-req" role="tab"><span>Other Request</span><span class="badge"><?php echo getexpensetablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '0' AND request_for = 'Others'"); ?></span></a></li>
        </ul>
    </div>
</div>
<div class="col-lg-12 col-md-12">
    <div class="tab-content p-0">
        <div class="tab-pane fade" id="supplier-req" role="tabpanel">
            <h5 class="bg-success p-1 text-center" id="heading">Supplier Payment Request</h5>
            <div class="table-responsive" id="table_1">
                
            </div>
        </div>
    </div>
</div>

<script>
    function callmebody(type){
        if(type == 'sup'){
            $("#heading").html('Supplier Payment Request');
        } else if (type == 'vend'){
            $("#heading").html('Vendor Payment Request');
        } else if (type == 'trans'){
            $("#heading").html('Transport Payment Request');
        } else if (type == 'othr'){
            $("#heading").html('Other Payment Request');
        }

        alert(type)
        
        $.ajax({
                url: "fin_paymnet_tablebody.php",
                method: "POST",
                data: {
                    body_type: type,
                },
                beforeSend: function() {
                    $('#table_1').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    $('#table_1').html(data);
                    $(".finpay").dataTable();
                    

                },
                error: function(xhr, status, error) {}

            })
    }

    $(document).ready(function() {
        $(".finpay").dataTable();
    });
</script>



