/* Add Page Form Validation */
$("#paysbmt").click(function(){
  var payreqfor = $("#payreqfor").val();
  var paytype = $("#paytype").val();
  var rqst_amt = $("#rqst_amt").val();
  if(payreqfor =='') {
     $("#payreqformsg").html("! Please Select The Payment Request For");
     $("#errorpayreqfor").show().delay(6000).fadeOut();
     $('#payreqfor').css("border","1px solid #ec1313");
     $('#payreqfor').focus();
     return false;
  }else {
    return true;
  }
});
/* show different request form as per request */
$("#payreqfor").change(function (){
  showPayReqForms();
});
//this code handles the F5/Ctrl+F5/Ctrl+R
var ctrlKeyDown = false;
$(document).ready(function(){    
  $(document).on("keydown", keydown);
  $(document).on("keyup", keyup);
});

function keydown(e) { 
if ((e.which || e.keyCode) == 116 || ((e.which || e.keyCode) == 82 && ctrlKeyDown)) {
 // Pressing F5 or Ctrl+R
 e.preventDefault();
} else if ((e.which || e.keyCode) == 17) {
 // Pressing  only Ctrl
 ctrlKeyDown = true;
}
};

function keyup(e){
// Key up Ctrl
if ((e.which || e.keyCode) == 17) 
 ctrlKeyDown = false;
};
// only numeric 
function isNumber(evt) {
    var theEvent = evt || window.event;
    var key = theEvent.keyCode || theEvent.which;
    var exclusions = [8, 46];
    if (exclusions.indexOf(key) > -1) {
        return;
    }
    key = String.fromCharCode(key);
    var regex = /[0-9]|\./;
    if (!regex.test(key)) {
        theEvent.returnValue = false;
        if (theEvent.preventDefault) theEvent.preventDefault();
    }
}
//for selectize
$('#splrnm').selectize({
  sortField: 'text'
});
//Get Cr Limit & Project As Per Supplier Selection 
$("#splrnm").change(function(){
  getCrPrj();
});
// show details on po number changes 
$("#po_num").change(function(){
  showPR();
});