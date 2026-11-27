
  $(document).ready(function() {
    var max_fields = 100;
    var wrapper1 = $("#flat");
    var wrapper2 = $("#percentage");
    var first_add_button = $("#first_add");
    var second_add_button = $("#second_add");
    var x1 = 1;
    var x2 = 1;

    // For Flat
    $(first_add_button).click(function(e) {
      e.preventDefault();
      if (x1 < max_fields) {
        x1++;
        $(wrapper1).append(`
                <div class="col-lg-12 f1">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="name">From Service Period</label>
                            <input type="text" name="from_service[]" onKeyPress="return validateNumber(event)" placeholder="From Service Period" class="form-control f1_sp" autocomplete="off">
                             <div id="f1_sperror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="f1_spMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="amount">To Service Period</label>
                            <input type="text" name="to_service[]" onKeyPress="return validateNumber(event)" placeholder="To Service Period" class="form-control f1_tsp" autocomplete="off">
                            <div id="f1_tsperror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="f1_tspMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="amount">Amount</label>
                            <input type="text" name="amt[]" onKeyPress="return validateNumber(event)" placeholder="Enter Amount" class="form-control amt" autocomplete="off">
                            <div id="amterror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="amtMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <label>Action</label><br>
                    <button class="btn btn-danger remove_problem" style="margin-top:5px;">X</button>
                </div>
            `);
      }
    });
    $(wrapper1).on("click", ".remove_problem", function(e) {
      e.preventDefault();
      $(this).closest(".col-lg-12").remove();
      x1--;
    });

    // For Percentage
    $(second_add_button).click(function(e) {
      e.preventDefault();
      if (x2 < max_fields) {
        x2++;
        $(wrapper2).append(`
                <div class="col-lg-12 f2">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="name">From Service Period</label>
                            <input type="text" name="from_service2[]" onKeyPress="return validateNumber(event)" placeholder="From Service Period" class="form-control f2_fsp" autocomplete="off">
                            <div id="f2_fsperror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="f2_fspMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="amount">To Service Period</label>
                            <input type="text" name="to_service2[]" onKeyPress="return validateNumber(event)" placeholder="To Service Period" class="form-control f2_tsp" autocomplete="off">
                            <div id="f2_tsperror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="f2_tspMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <span class="span">*</span>
                            <label for="amount">Percentage</label>
                            <input type="text" name="amt2[]" oninput="enforcePercentage(this)" placeholder="Enter %" class="form-control pct" autocomplete="off">
                            <div id="pcterror" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="pctMsg"></strong>
                            </div>
                        </div>
                    </div>
                    <label>Action</label><br>
                    <button class="btn btn-danger remove_problem" style="margin-top:5px;">X</button>
                </div>
            `);
      }
    });
    $(wrapper2).on("click", ".remove_problem", function(e) {
      e.preventDefault();
      $(this).closest(".col-lg-12").remove();
      x2--;
    });
  });
$(document).ready(function () {
  $("#crdtsbmt").on("click", function (e) {
    let valid = true;
    let msg = $("#mymsg").val().trim();

    if ($("#check_box1").is(":checked")) {
      $(".f1").each(function () {
        let fsp = $(this).find(".f1_sp").val().trim();
        let tsp = $(this).find(".f1_tsp").val().trim();
        let amt = $(this).find(".amt").val().trim();

        if (!fsp) {
          $(this).find("#f1_sperror").show().delay(6000).fadeOut();
          $(this).find("#f1_spMsg").text("From Service Period is required");
          $(this).find(".f1_sp").css("border", "1px solid red").focus();
          valid = false;
          return false;
        } else if (!tsp) {
          $(this).find("#f1_tsperror").show().delay(6000).fadeOut();
          $(this).find("#f1_tspMsg").text("To Service Period is required");
          $(this).find(".f1_tsp").css("border", "1px solid red").focus();
          valid = false;
          return false;
        } else if (!amt) {
          $(this).find("#amterror").show().delay(6000).fadeOut();
          $(this).find("#amtMsg").text("Amount is required");
          $(this).find(".amt").css("border", "1px solid red").focus();
          valid = false;
          return false;
        }
      });

      if (!valid) {
        e.preventDefault();
        return;
      }
    } else {
      $(".f2").each(function () {
        let fsp = $(this).find(".f2_fsp").val().trim();
        let tsp = $(this).find(".f2_tsp").val().trim();
        let pct = $(this).find(".pct").val().trim();

        if (!fsp) {
          $(this).find("#f2_fsperror").show().delay(6000).fadeOut();
          $(this).find("#f2_fspMsg").text("From Service Period is required");
          $(this).find(".f2_fsp").css("border", "1px solid red").focus();
          valid = false;
          return false;
        } else if (!tsp) {
          $(this).find("#f2_tsperror").show().delay(6000).fadeOut();
          $(this).find("#f2_tspMsg").text("To Service Period is required");
          $(this).find(".f2_tsp").css("border", "1px solid red").focus();
          valid = false;
          return false;
        } else if (!pct) {
          $(this).find("#pcterror").show().delay(6000).fadeOut();
          $(this).find("#pctMsg").text("Percentage is required");
          $(this).find(".pct").css("border", "1px solid red").focus();
          valid = false;
          return false;
        } else if (pct < 0 || pct > 100) {
          $(this).find("#pcterror").show().delay(6000).fadeOut();
          $(this).find("#pctMsg").text("Percentage must be between 0 and 100");
          $(this).find(".pct").css("border", "1px solid red").focus();
          valid = false;
          return false;
        }
      });

      if (!valid) {
        e.preventDefault();
      }
    }
    if (valid) {
      if (!msg) {
        $("#errormymsg").html("! Please enter a message");
        $("#mymsgerror").show().delay(6000).fadeOut();
        $("#mymsg").css("border", "1px solid #ec1313");
        $("#mymsg").focus();
        valid = false;
      }
      if (!valid) {
        e.preventDefault();
      }
    }
  });
});
$(document).on("click", ".remove_edit", function(e) {
    e.preventDefault();
    $(this).closest(".edit").remove();
});
$(function () {
  $('input[type="checkbox"]').on("click", function (e) {
    if ($(this).is(":checked") === false) {
      e.preventDefault();
      return;
    }
    $('input[type="checkbox"]').not(this).prop("checked", false);

    if ($("#check_box1").is(":checked")) {
      $("#flat").show();
      $("#percentage").hide();
    }
    if ($("#check_box2").is(":checked")) {
      $("#flat").hide();
      $("#percentage").show();
    }
  });
});
function enforcePercentage(input) {
  let val = input.value.replace(/[^0-9.]/g, "");
  const regex = /^(\d{1,2}(\.\d{0,2})?|100(\.0{0,2})?)?$/;

  if (regex.test(val)) {
    input.value = val;
  } else {
    input.value = val.slice(0, -1);
  }
}

function validateNumber(event) {
  var key = window.event ? event.keyCode : event.which;
  if (event.keyCode === 8 || event.keyCode === 46) {
    return true;
  } else if (key < 48 || key > 57) {
    return false;
  } else {
    return true;
  }
}
$("#service_period").keypress(function (evt) {
  evt = evt ? evt : window.event;
  var charCode = evt.which ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf(".") != -1) {
    return false;
  } else if (
    charCode > 31 &&
    charCode != 46 &&
    (charCode < 48 || charCode > 57)
  ) {
    return false;
  }
  return true;
});

$("#sp").keypress(function (evt) {
  evt = evt ? evt : window.event;
  var charCode = evt.which ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf(".") != -1) {
    return false;
  } else if (
    charCode > 31 &&
    charCode != 46 &&
    (charCode < 48 || charCode > 57)
  ) {
    return false;
  }
  return true;
});

$(document).ready(function () {
  $("#suplr_id").change(function () {
    var suplr_id = $(this).val();
    if (suplr_id != "") {
      $.ajax({
        url: "getjo_no.php",
        data: {
          s_id: suplr_id,
        },
        type: "POST",
        success: function (response) {
          var resp = $.trim(response);
          $("#po_no").html(resp);
        },
      });
    }
  });

  $("#po_no").change(function () {
    var po_no = $(this).val();
    if (po_no != "") {
      $.ajax({
        url: "getjo_vlu.php",
        data: {
          po: po_no,
        },
        type: "POST",
        success: function (response) {
          var resp = $.trim(response);
          $("#po_value").val(resp);
        },
      });
    }
  });
});

$(function () {
  $("#datepicker").datepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-100:+0",
    dateFormat: "dd MM yy",
  });
});
