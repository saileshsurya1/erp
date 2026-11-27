<?php 
    include("../../auth.php"); 
    include("../../config.php"); 
?>
<!-- <link href="../../css/startmin.css" rel="stylesheet"> -->
<!-- fetch of Payments Against The Amount Range -->
<script type="text/javascript">
    function getPayments(status, amntrng) {
    //alert(status+amntrng);
        $.ajax({
            url:"exp_infrapayments.php",
            data:{stat:status, atrg:amntrng},
            type:'POST',
            success:function(response) {
                // alert(response);
                var resp = $.trim(response);
                $("#vwDtls").html(resp);
            }
        });
    }
</script>

<!-- End of fetching Payments Against The Amount Range -->
<?php
    if (isset($_POST['sts'])) {
        $stat = mysqli_real_escape_string($con, $_POST['sts']);
?>
<div id="<?php echo $stat; ?>" class="tab-pane fade in active">
    <div class="panel tabbed-panel panel-info">
        <div class="panel-heading clearfix p-0">
            <div class="pull-left">
                <ul class="nav nav-tabs">
                    <li><a data-toggle="tab" href="#<?php echo $stat.'_all'; ?>" onclick="getPayments('<?php echo $stat; ?>', 0)">All</a></li>
                    <!-- dynamic amount printed like rs.X - rs.Y  -->
                    <?php
                        $getamtqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `status`='1'");
                        while ($amtrng = mysqli_fetch_object($getamtqr)) {  
                    ?>
                    <li><a data-toggle="tab" href="#<?php echo $stat.'_'.$amtrng->id; ?>" onclick="getPayments('<?php echo $stat; ?>', <?php echo $amtrng->id; ?>)"><?php echo "&#x20B9; ".$amtrng->pyrq_minamt." - &#x20B9; ".$amtrng->pyrq_maxamt; ?></a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="panel-body p-0">
            <!-- Content As Per Nav Selection -->
            <div class="tab-content">                             
                <div id="<?php echo $stat.'_all'; ?>" class="tab-pane fade">
                    <h5><strong style="color: #d86311;"><?php if($stat=='pending') { echo "Pending"; } else { echo "Hold"; } ?> : All Payments </strong></h5>
                </div>
                <?php 
                    $amtqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `status`='1'");
                    while ($amt = mysqli_fetch_object($amtqr)) { 
                ?>
                <div id="<?php echo $stat.'_'.$amt->id; ?>" class="tab-pane fade">
                    <h5><strong style="color: #d86311;"><?php if($stat=='pending') { echo "Pending"; } else { echo "Hold"; } ?> : Payments Within <?php echo "&#x20B9; ".$amt->pyrq_minamt." - &#x20B9; ".$amt->pyrq_maxamt; ?></strong></h5>
                </div>
                <?php } ?>
                <div id="vwDtls"></div>          
            </div>
            <!-- End of Content As Per Nav Selection -->
        </div>
    </div>
</div>
<?php } ?>