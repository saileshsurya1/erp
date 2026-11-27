<?php 
//include("../config.php");
require_once('../../auth.php');
require_once('../../config.php');
include('../conditionsformatrix.php');
include('../functions.php');
//session_start();
?>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Custom CSS -->
<link href="../../css/startmin.css" rel="stylesheet">
<!-- fetch of Payments Against The Amount Range -->

<script type="text/javascript">
  function getPayments(status, amntrng) {
//alert(status+amntrng);
    $.ajax({
      url:"finance/exp_payments.php",
      data:{stat:status, atrg:amntrng},
      type:'POST',
      success:function(response) {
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
  <div class="container-fluid">
  	<!-- Amount Navs -->
    <ul class="nav nav-tabs" style="font-weight: bolder;">
      <li><a data-toggle="tab" href="#<?php echo $stat.'_all'; ?>" onclick="getPayments('<?php echo $stat; ?>', 0)">All</a></li>
      <!-- dynamic amount printed like rs.X - rs.Y  -->
		<?php
			$getamtqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `status`='1'");
			while ($amtrng = mysqli_fetch_object($getamtqr)) {	?>
      <li><a data-toggle="tab" href="#<?php echo $stat.'_'.$amtrng->id; ?>" onclick="getPayments('<?php echo $stat; ?>', <?php echo $amtrng->id; ?>)"><?php echo "&#x20B9; ".$amtrng->pyrq_minamt." - &#x20B9; ".$amtrng->pyrq_maxamt; ?></a></li>
    <?php } ?>
    </ul>
    <!-- End of Amount Navs -->

    <!-- Content As Per Nav Selection -->
    <div class="tab-content">
      <div id="<?php echo $stat.'_all'; ?>" class="tab-pane fade">
        <h5><strong style="color: #d86311;"><?php if($stat=='pending') { echo "Pending"; } else { echo "Hold / Object"; } ?> : All Payments </strong></h5>
      </div>

    <?php	
      $amtqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `status`='1'");
			while ($amt = mysqli_fetch_object($amtqr)) { 
    ?>
      <div id="<?php echo $stat.'_'.$amt->id; ?>" class="tab-pane fade">
        <h5><strong style="color: #d86311;"><?php if($stat=='pending') { echo "Pending"; } else { echo "Hold / Object"; } ?> : Payments Within <?php echo "&#x20B9; ".$amt->pyrq_minamt." - &#x20B9; ".$amt->pyrq_maxamt; ?></strong></h5>
      </div>
    <?php } ?>

			<div id="vwDtls">
			</div>
    </div>
    <!-- End of Content As Per Nav Selection -->
  </div>
</div>
<?php } ?>