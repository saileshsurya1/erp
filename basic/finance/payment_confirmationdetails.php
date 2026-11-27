<?php
  require_once('../config.php');
  $orgnist = $_POST['orgnist'];
  $bankname = $_POST['bankname']; 
  $debitaccount = $_POST['debitaccount'];
  $customerid = $_POST['customerid'];
  $tobeneficiary = $_POST['tobeneficiary'];
  $toamount = $_POST['toamount'];
  $transfer_type = $_POST['transfer_type'];
  $toaccnumber = $_POST['toaccnumber'];
  $toifsc = $_POST['toifsc'];
  // get organization name 
  $getorgdetails = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id = '".$orgnist."'");
  $getorgname = mysqli_fetch_object($getorgdetails);
  $organizationname = $getorgname->organisation;
  // get bank name 
  $bankname = 'Indusind bank';
  $customerrefnum = substr(str_shuffle("0123456789"), 0, 12);
?>
<div class="row" style="padding-left: 15px">
   <div class="col-lg-6">
      <h5 class="fw-bolder">From</h5>
      <h5 class="fw-bolder">Bank Name</h5>
      <h5 class="fw-bolder">Account Number</h5>
      <h5 class="fw-bolder">Transaction type</h5>
      <h5 class="fw-bolder">To Account</h5>
      <h5 class="fw-bolder">Amount</h5>
      <h5 class="fw-bolder">Account Number</h5>
      <h5 class="fw-bolder">Ifsc Code</h5>
   </div>
   <div class="col-lg-6">
      <h5><?php echo $organizationname; ?></h5>
      <h5><?php echo $bankname; ?></h5>
      <h5><?php echo $debitaccount; ?></h5>
      <h5><?php echo $transfer_type; ?></h5>
      <h5><?php echo $tobeneficiary; ?></h5>
      <h5><?php echo $toamount ? $toamount:'NA'; ?></h5>
      <h5><?php echo $toaccnumber ? $toaccnumber:'NA'; ?></h5>
      <h5><?php echo $toifsc ? $toifsc:'NA'; ?></h5>
      <button type="button" class="btn btn-outline btn-primary" onclick="transactionfunction('<?php echo $debitaccount;?>','<?php echo $customerid;?>','<?php echo $toaccnumber;?>','<?php echo $toifsc;?>','<?php echo $customerrefnum;?>');">Confirmation & proceed</button>
   </div>
</div>
       
<script type="text/javascript">
  function transactionfunction(debitac,customerid,toaccnumber,toifsc,customerrefnum){
    var debitac = debitac;
    var customerid = customerid;
    var toaccnumber = toaccnumber;
    var toifsc = toifsc;
    var customerrefnum = customerrefnum;
    $.ajax({
       type: 'POST',
       url: "<?php echo SITE_URL; ?>/basic/finance/Api/transaction.php",
       data: { debitac : debitac,customerid:customerid,toaccnumber:toaccnumber,toifsc:toifsc,customerrefnum:customerrefnum},
       cache: false,
       beforeSend: function() {
          $('.loader').show(); // Assuming that you have some loader defined
       },
       success: function(response){
        var data = jQuery.parseJSON(response);
        if(data['STATUSCODE'] == 'R000'){
          var iblrefno = data['IBLREFNO'];
          var customerid = customerid;
          //alert(iblrefno);
          $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Api/gettransactionresponse.php",
            type: "POST",
            data: {
                customerid:customerid,iblrefno:iblrefno,
            },
            success: function (response1) {
              var data = jQuery.parseJSON(response1);
              if(data['STATUSCODE'] == 'PV'){
                alert(data['STATUSDESC']);
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }else{
                alert(data['STATUSDESC']);
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }
            }
          });
        }else if(data['STATUSCODE'] == 'R005'){
          alert('please try again!');
        }
      },
    });
  }
</script>


