function paymentDetailsfunction(reqid,reqfor,mode){
  $.ajax({
   type: 'POST',
   url: "requestdetails.php",
   data: { reqid : reqid,reqfor : reqfor,mode:mode},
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
       data: { paymentid : paymentid,suppliername : suppliername,requestamount : requestamount,accountnumber : accountnumber ,bnkifsc : bnkifsc,bnkbranch : bnkbranch,tablename:tablename,modulename:modulename,mode:'online' },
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


