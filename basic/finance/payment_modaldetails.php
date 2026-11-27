<?php
require_once('../config.php');
$paymentid = $_POST['paymentid'];
$suppliername = $_POST['suppliername'];
$requestamount = $_POST['requestamount'];
$accountnumber = $_POST['accountnumber'];
$bnkifsc = $_POST['bnkifsc'];
$bnkbranch = $_POST['bnkbranch'];
$bnkname = $_POST['bnkname'];
?>
  <div class="row">
    <div class="col-lg-1 col-md-1 col-sm-1"></div>
      <div class="col-lg-10 col-md-5 col-sm-5">
         <div class="panel panel-default">
             <div class="panel-heading">
                 <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
             </div>
             <!-- /.panel-heading -->
             <div class="panel-body">
                 <div class="form-group">
                     <label class="col-lg-4 mt-1">From Organisation</label>
                     <div class="col-lg-8 mb-1">
                        <select name="orgnist" id="orgnist" class="form-control">
                          <option value="">---Select---</option>
                          <?php
                              $sqlforg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                              while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                  echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                              }                        
                              ?>
                          </select>
                     </div>
                 </div>
                 <div class="form-group">
                     <label class="col-lg-4 mt-1">From Bank</label>
                     <div class="col-lg-8 mb-1">
                        <select name="bankname" id="bankname" class="form-control">
                          <option value="">---Select Bank Name</option>
                          <option value="1">Indusind bank</option>
                        </select>
                     </div>
                 </div>
                 <div class="form-group" id="debitdetails" style="display:none">
                     <label class="col-lg-4 mt-1">DebitAccount</label>
                     <div class="col-lg-8 mb-1">
                        <input class="form-control" value="" readonly id="debitaccount" type="text">
                        <input class="form-control" value="" id="customerid" type="hidden">
                     </div>
                 </div>
                  <div class="form-group">
                     <label class="col-lg-4 mt-1">To</label>
                     <div class="col-lg-8 mb-1">
                        <input class="form-control" type="text" value="<?php echo $suppliername; ?>" readonly id="tobeneficiary">
                     </div>
                 </div>
                  <div class="form-group">
                     <label class="col-lg-4 mt-1">Amount</label>
                     <div class="col-lg-8 mb-1">
                           <input class="form-control" value="<?php echo $requestamount; ?>" readonly id="toamount">
                     </div>
                 </div>
                  <div class="col-xs-6">
                     <h5>Account Number</h5>
                     <input class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
                  </div>
                  <div class="col-xs-6">
                     <h5>IFSC/SWIFT Code</h5>
                     <input class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
                  </div>
                  <div class="col-xs-6">
                     <h5>Bank Name</h5>
                     <input class="form-control" value="<?php echo $bnkname; ?>" readonly>
                  </div>
                  <div class="col-xs-6">
                     <h5>Branch Name</h5>
                     <input class="form-control" value="<?php echo $bnkbranch; ?>" readonly>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <h5>Transform Type</h5>
                    <div class="col-xs-6">
                     <input type ="radio" name="transfer_type" value ="NEFT" checked="">NEFT
                    </div>
                    <div class="col-xs-6">
                     <input type ="radio" name ="transfer_type" value ="IMPS" >IMPS
                    </div>
                  </div>
                  <div class="col-xs-6">
                     <input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal">
                  </div>
                  <div class="col-xs-6">
                     <input type="submit" name ="cancel" value="Cancel" class="form-control btn btn-sm btn-warning">
                  </div>
             </div>
             <!-- /.panel-body -->
         </div>
         <!-- /.panel -->
      </div>
    <div class="col-lg-1 col-md-1 col-sm-1"></div>
  </div>
  <!-- Modal -->
<script type="text/javascript">
  $(".proceedModal").click(function() {
    var orgnist = $('#orgnist').val();
    var bankname = $('#bankname').val();
    var debitaccount = $('#debitaccount').val();
    var customerid = $('#customerid').val();
    var tobeneficiary = $('#tobeneficiary').val();
    var toamount = $('#toamount').val();
    var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
    var toaccnumber = $('#toaccnumber').val();
    var toifsc = $('#toifsc').val();
    $.ajax({
       type: 'POST',
       url: "<?php echo SITE_URL; ?>/basic/finance/payment_confirmationdetails.php",
       data: { orgnist : orgnist,bankname : bankname,debitaccount : debitaccount,tobeneficiary : tobeneficiary,toamount:toamount,transfer_type:transfer_type,toifsc:toifsc,toaccnumber:toaccnumber,customerid:customerid},
       cache: false,
       beforeSend: function() {
          $('.loader').show(); // Assuming that you have some loader defined
       },
       success: function(html){
       $('#paymentopenmodal').modal('hide');
        $('#confirmationModal').modal('show');
       $("#confirmationModal").find(".confirmationModal-body").empty();
       $("#confirmationModal").find(".confirmationModal-body").append(html);
      },
    });
  });
  //
  $("#bankname").change(function(){
    var bankname = $('#bankname').val();
    if(bankname !='' && bankname == '1'){
      document.getElementById("debitdetails").style.display = "block";
      $('#debitaccount').val('259692205054');
      $('#customerid').val('53036446');
    }else{
      $('#debitaccount').val('');
      $('#customerid').val('');
    }
  });
</script>


