function paymentDetailsfunction(reqid,reqfor,mode,currentmont=''){
  $.ajax({
   type: 'POST',
   url: "requestdetails.php",
   data: { reqid : reqid,reqfor : reqfor,mode:mode,current_month:currentmont},
   cache: false,
   success: function(html){
     $('#payment_request_details').modal('show');
     $("#payment_request_details").find(".payment_details_body").empty();
     $("#payment_request_details").find(".payment_details_body").append(html);
   },
  });
}
function paymentfunction(paymentid,suppliername,requestamount,accountnumber,bnkifsc,bnkname,bnkbranch,tablename,modulename){
  $.ajax({
       type: 'POST',
       url: "payment_modaldetails.php",
       data: { paymentid : paymentid,suppliername : suppliername,requestamount : requestamount,accountnumber : accountnumber ,bnkifsc : bnkifsc,bnkbranch : bnkbranch,bankname:bnkname,tablename:tablename,modulename:modulename,mode:'online' },
       cache: false,
       beforeSend: function() {
          $('.loader').show(); // Assuming that you have some loader defined
       },
       success: function(html){
      $('#payment_request_details').modal('hide');
       $('#paymentopenmodal').modal('show');
       $("#paymentopenmodal").find(".paymentmodal-body").empty();
       $("#paymentopenmodal").find(".paymentmodal-body").append(html);
       },
    });
}
function alertfunction(){
  e.preventDefault();
 $('#paymentalertmodal').modal('show');
}

function sendOTP(beneficiaryname,amount) {
  $(".error").html("").hide();
  var number = '9078084119';
  var beneficiaryname = beneficiaryname;
  var amount = amount;
  if (number.length == 10 && number != null && amount !='' && beneficiaryname !='') {
    var input = {
      "mobile_number" : number,
      "beneficiaryname" : beneficiaryname,
      "amount" : amount,
      "action" : "send_otp"
    };
    $.ajax({
      url : 'controller.php',
      type : 'POST',
      data : input,
      success : function(response) {
        var result = JSON.parse(response);
        var status = result['status'];
        if(status = 'success'){

        }else{
          alert();
        }
        //$(".container").html(response);
      }
    });
  } else {
    $(".error").html('Please enter a valid number!')
    $(".error").show().delay(1000).fadeOut();
  }
}


