<?php
require_once('../../config.php');
include('payfunction.php');
$paymentid = $_POST['paymentid'];// for expense row id, for finanace req id
$suppliername = $_POST['suppliername'];
$requestamount = $_POST['requestamount'];
$accountnumber = $_POST['accountnumber'];
$bnkifsc = $_POST['bnkifsc'];
$bnkbranch = $_POST['bnkbranch'];
$bnkname = $_POST['bnkname'];
$tablename = $_POST['tablename'];
$modulename = $_POST['modulename'];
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
                       <label class="col-lg-4 mt-1">From Organisation </label>
                       <div class="col-lg-8 mb-1">
                         <input  value="<?php echo $paymentid?>" id="paymentid" type="hidden">
                         <input  value="<?php echo $tablename?>" id="tablename" type="hidden">
                         <input  value="<?php echo $modulename?>" id="modulename" type="hidden">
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
                       <div class="col-md-8" id="errororgnist" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="orgnistmsg"></strong>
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
                       <div class="col-md-8" id="errorbankname" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="banknamemsg"></strong>
                        </div>
                   </div>
                   <div class="form-group" id="debitdetails" style="display:none">
                       <label class="col-lg-4 mt-1">DebitAccount</label>
                       <div class="col-lg-8 mb-1">
                          <input class="form-control" value="" readonly id="debitaccount" type="text">
                          <input class="form-control" value="" id="customerid" type="hidden">
                       </div>
                       <div class="col-md-8" id="errordebitaccount" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="debitaccountmsg"></strong>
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
                       <div class="col-md-8" id="errortoamount" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="toamountmsg"></strong>
                        </div>
                   </div>
                    <div class="col-xs-6">
                       <h5>Account Number</h5>
                       <input class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
                       <div class="col-md-6" id="errortoaccnumber" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="toaccnumbermsg"></strong>
                        </div>
                    </div>
                    <div class="col-xs-6">
                       <h5>IFSC/SWIFT Code</h5>
                       <input class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
                       <div class="col-xs-6" id="errortoifsc" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="toifscmsg"></strong>
                        </div>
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
    var parameter = 'online';
    var paymentid = $('#paymentid').val();//record id
    var tablename = $('#tablename').val();
    var modulename =  $('#modulename').val();
    if(orgnist == ''){
      $("#orgnistmsg").html("! Please Select Organisation Name");
      $("#errororgnist").show().delay(1000).fadeOut();
      $('#orgnist').css("border","1px solid #ec1313");
      $('#orgnist').focus();
      return false;
    }else if(bankname == ''){
      $("#banknamemsg").html("! Please Select Bank Name");
      $("#errorbankname").show().delay(1000).fadeOut();
      $('#bankname').css("border","1px solid #ec1313");
      $('#bankname').focus();
      return false;
    }else if(debitaccount == ''){
      $("#debitaccountmsg").html("! Debit Account is Required");
      $("#errordebitaccount").show().delay(1000).fadeOut();
      $('#debitaccount').css("border","1px solid #ec1313");
      $('#debitaccount').focus();
      return false;
    }else if(toaccnumber == ''){
      $("#toaccnumbermsg").html("! Account Number Is Required");
      $("#errortoaccnumber").show().delay(1000).fadeOut();
      $('#toaccnumber').css("border","1px solid #ec1313");
      $('#toaccnumber').focus();
      return false;
    }else if(toifsc == ''){
      $("#toifscmsg").html("! Account IFSC Is Required");
      $("#errortoifsc").show().delay(1000).fadeOut();
      $('#toifsc').css("border","1px solid #ec1313");
      $('#toifsc').focus();
      return false;
    }else{
      $.ajax({
         type: 'POST',
         url: "<?php echo SITE_URL; ?>/basic/finance/payment/payment_online_submit.php",
         data: { orgnist : orgnist,bankname : bankname,debitaccount : debitaccount,tobeneficiary : tobeneficiary,toamount:toamount,transfer_type:transfer_type,toifsc:toifsc,toaccnumber:toaccnumber,customerid:customerid,parameter:parameter,paymentid:paymentid,tablename:tablename,modulename:modulename},
         cache: false,
         beforeSend: function() {
            $('.loader').show(); // Assuming that you have some loader defined
         },
         success: function(response){
          var data = jQuery.parseJSON(response);
          if(data['result'] == '1'){
            var lastinsertid = data['insertid'];
            $.ajax({
             type: 'POST',
             url: "<?php echo SITE_URL; ?>/basic/finance/payment/payment_confirmationdetails.php",
             data: { orgnist : orgnist,bankname : bankname,debitaccount : debitaccount,tobeneficiary : tobeneficiary,toamount:toamount,transfer_type:transfer_type,toifsc:toifsc,toaccnumber:toaccnumber,customerid:customerid,lastinsertid:lastinsertid,paymentid:paymentid},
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
          }else if(data['result'] == 2){
            $('#paymentopenmodal').modal('hide');
            alert('Please Try Again !Payment is Unsuccessful');
          }
        },
      });
    }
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


