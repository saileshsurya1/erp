<?php include("../config.php"); ?>
<?php include('function.php'); ?>

<style type="text/css">
  .tabs-left {
    border-bottom: none;
    border-right: 1px solid #ddd;
  }

  .tabs-left>li {
    float: none;
    margin:0px;
  }

  .tabs-left>li.active>a,
  .tabs-left>li.active>a:hover,
  .tabs-left>li.active>a:focus {
    border-bottom-color: #ddd;
    border-right-color: transparent;
    background:#f90;
    border:none;
    border-radius:0px;
    margin:0px;
  }
  .nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
  }
  .tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
    border-bottom: 10px solid transparent;
    
    border-left: 10px solid #f90;
    display: block;
    width: 0;}
    .btn-xs {
    padding: 1px 5px;
    font-size: 12px;
    line-height: 1.5;
    border-radius: 3px;
    margin-right: 10px !important;
  }
</style>

<?php 
  if (isset($_POST['aprvtyps'])) {
    $aprvtyp = mysqli_real_escape_string($con, $_POST['aprvtyps']);
?>
  <div class="tab-pane" id="<?php echo $aprvtyp; ?>">
    <ul class="nav nav-tabs tabs-left sideways" style="font-weight: bolder;">
    <?php if($aprvtyp == "finpay") { ?>
      <li class="payreqforms" data-id=""><a href="#finpayreqall" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">All</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqsupplier" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Supplier</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqvendor" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Vendor</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqtransporter" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Transporter</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqgst" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">GST</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqwithdraw" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Withdraw</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqcollection" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Collection</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqrent" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Rent</a></li>
      <li class="payreqforms" data-id=""><a href="#finpayreqothers" data-toggle="tab" onclick="getAprvlPage('finpayreqall')">Others</a></li>
    <?php } else if($aprvtyp == "fincheque") { ?>
      <li class="chqprocforms" data-id=""><a href="#finchqreq" data-toggle="tab" onclick="getAprvlPage('finchqreq')">Cheque Request </a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqentry" data-toggle="tab" onclick="getAprvlPage('finchqentry')">Cheque Entry</a></li>
      <li class="chqprocforms" data-id=""><a href="#finchqasgn" data-toggle="tab" onclick="getAprvlPage('finchqasgn')">Cheque Assign</a></li>
    <?php } else if($aprvtyp == "finlc") {  ?>
      <li class="lcprocforms" data-id=""><a href="#finlcreq" data-toggle="tab" onclick="getAprvlPage('finlcreq')">LC Request</a></li>
      <li class="lcprocforms" data-id=""><a href="#finlcentry" data-toggle="tab" onclick="getAprvlPage('finlcentry')">LC Entry</a></li>
      <!-- <li class="lcprocforms" data-id=""><a href="#finlcasgn" data-toggle="tab" onclick="getAprvlPage('finlcasgn')">LC Assign</a></li> -->
    <?php } ?>
    </ul>
  </div>
<?php } ?>

<!-- Fetching of Approval Section (Pages) -->
<script type="text/javascript">
  function getAprvlPage(aprvtyp) {
    if (aprvtyp == 'finpayreqall') {
      $.ajax({
        url:"finance/payaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    } 

    else if (aprvtyp == 'finchqreq') {
      $.ajax({
        url:"finance/cheqrequests.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finchqentry') {
      $.ajax({
        url:"finance/issuedcheques.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finchqasgn') {
      $.ajax({
        url:"finance/assignedcheques.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finlcreq') {
      $.ajax({
        url:"finance/lcrequests.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

    else if (aprvtyp == 'finlcentry') {
      $.ajax({
        url:"finance/lcrentries.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
      });
    }

  }
</script>
<!-- End of Fetching of Approval Section (Pages) -->