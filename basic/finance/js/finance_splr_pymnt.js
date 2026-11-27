/* Add Page Form Validation */
$("#paysbmt").click(function () {
  var payreqfor = $("#payreqfor").val();
  var paytype = $("#paytype").val();
  var rqst_amt = $("#rqst_amt").val();
  var splrnm_nm = $("#splrnm").val();
  var prjct_nm = $("#prjctnm").val();
  var po_num = $("#po_num").val();
  var currency = $("#currency").val();
  var exchangerate = $("#exchangerate").val();

  if (payreqfor == "") {
    $("#payreqformsg")
      .next(".select2-container")
      .find(".select2-selection")
      .html("! Please Select The Payment Request For");
    $("#errorpayreqfor").show().delay(6000).fadeOut();
    $("#payreqfor").css("border", "1px solid #ec1313");
    $("#payreqfor").focus();
    return false;
  } else if (splrnm_nm == "") {
    $("#splrnm")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "2px solid #ec1313");
    $("#splrnmmsg").html("! Please Select The Supplier");
    $("#errorsplrnm").show().delay(8000).fadeOut();
    $("#splrnm").focus();
    return false;
  } else if (prjct_nm == "") {
    $("#prjctnm")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "2px solid #ec1313");
    $("#prjctnmmsg").html("! Please Select The Project");
    $("#errorprjctnm").show().delay(8000).fadeOut();
    $("#prjctnm").focus();
    return false;
  } else if (po_num == "") {
    $("#po_num")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "2px solid #ec1313");
    $("#po_nummsg").html("! Please Select The Po Number");
    $("#errorpo_num").show().delay(8000).fadeOut();
    $("#po_num").focus();
    return false;
  } else if (currency == "") {
    $("#currency_msg").html("! Please Select The Currency");
    $("#error_currency").show().delay(6000).fadeOut();
    $("#currency").next(".select2-container").find(".select2-selection").css("border", "2px solid #ec1313").focus().delay(6000).queue(function (next) { $(this).css("border", ""); next();});
    return false;
  } else if (currency != "INR" && exchangerate == "") {
    $("#exchangerate_msg").html("! Please Enter The Exchange Rate");
    $("#error_exchangerate").show().delay(6000).fadeOut();
    $("#exchangerate").css("border", "2px solid #ec1313").focus().delay(6000).queue(function(next) { $(this).css("border", ""); next(); });
    return false;
  } else {
    return true;
  }
});
/* show different request form as per request */
$("#payreqfor").change(function () {
  showPayReqForms();
});
//this code handles the F5/Ctrl+F5/Ctrl+R
var ctrlKeyDown = false;
$(document).ready(function () {
  $(document).on("keydown", keydown);
  $(document).on("keyup", keyup);
});

function keydown(e) {
  if (
    (e.which || e.keyCode) == 116 ||
    ((e.which || e.keyCode) == 82 && ctrlKeyDown)
  ) {
    // Pressing F5 or Ctrl+R
    e.preventDefault();
  } else if ((e.which || e.keyCode) == 17) {
    // Pressing  only Ctrl
    ctrlKeyDown = true;
  }
}

function keyup(e) {
  // Key up Ctrl
  if ((e.which || e.keyCode) == 17) ctrlKeyDown = false;
}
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
//Get Cr Limit & Project As Per Supplier Selection
$("#splrnm").change(function () {
  getCrPrj();
});
// show details on po number changes
$("#po_num").change(function () {
  showPR();
});
