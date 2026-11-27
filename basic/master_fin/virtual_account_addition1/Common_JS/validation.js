$("#submit").click(function (e) {
  e.preventDefault();
  // Gather form data
  const subtype = $("#subtype").val();
  const beneficiary = $("#beneficiary").val();
  const beneficiary_nm =
    $("#beneficiary").find(":selected").data("benename") ?? "";
  const bank_name = $("#bank_name").val();
  const accuntno_id = $("#accunt_no").val();
  const accunt_num = $("#accunt_no").find(":selected").data("accuntnum");
  const finAccunt_num = $("#finAccunt_num").val();
  const virtualAccount_no = $("#virtualAccount_no").val().trim();
  const reenter_virtualAccount_no = $("#reenter_virtualAccount_no").val();
  const attch = $("#attmt").val();
  const old_attach = $("#old_attmt").val();
  const msg = $("#reqmsg").val();
  const prefix = $("#prefix").val().trim();

  // === Validation ===
  if (subtype === "") {
    $("#subtype_msg").html("Please Choose SubType");
    $("#subtype_error").show().delay(6000).fadeOut();
    $("#subtype")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#subtype")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // Beneficiary Validation
  if (beneficiary === "") {
    $("#beneficiary_msg").html("Please Enter Beneficiary");
    $("#beneficiary_error").show().delay(6000).fadeOut();
    $("#beneficiary")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#creditor")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // Bank Name Validation
  if (bank_name === "") {
    $("#bank_name_msg").html("Select The Bank Name!");
    $("#bank_name_error").show().delay(6000).fadeOut();
    $("#bank_name")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#bank_name")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return false;
  }

  // Account Number Validation
  if (accuntno_id === "") {
    $("#accunt_no_msg").html("Select Account Number!");
    $("#accunt_no_error").show().delay(6000).fadeOut();
    $("#accunt_no")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#accunt_no")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return false;
  }

  if (accunt_num != finAccunt_num) {
    $("#accunt_no_msg").html(
      "Account Number & Financial Account Number should be same!",
    );
    $("#accunt_no_error").show().delay(6000).fadeOut();

    $("#accunt_no")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");

    setTimeout(() => {
      $("#accunt_no")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);

    return false;
  }

  // Virtual Account Number Validation
  if (virtualAccount_no === "") {
    $("#virtualAccount_nomsg").html("Enter the Virtual Account Number!");
    $("#error_virtualAccount_no").show().delay(6000).fadeOut();
    $("#virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  if (!virtualAccount_no.startsWith(prefix)) {
    $("#virtualAccount_nomsg").html(
      "Virtual Account Number must start with Prefix : " + prefix,
    );
    $("#error_virtualAccount_no").show().delay(6000).fadeOut();
    $("#virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // Virtual Account & Account Number Should Not Be Same
  if (virtualAccount_no == accunt_num) {
    $("#virtualAccount_nomsg").html(
      "Virtual Account number and Account number should not be same!",
    );
    $("#error_virtualAccount_no").show().delay(6000).fadeOut();
    $("#virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // Check Virtual Number Is Alphanumeric Or Not
  if (virtualAccount_no !== "" && /\s/.test(virtualAccount_no)) {
    $("#virtualAccount_nomsg").html("Space is not allowed!");
    $("#error_virtualAccount_no").show().delay(6000).fadeOut();

    $("#virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });

    return false;
  }

  // Checck Virtual Account Number Is Less Than 9 Or Not
  if (virtualAccount_no.length < 9) {
    $("#virtualAccount_nomsg").html(
      "Virtual Account number must be at least 9 digits long.",
    );
    $("#error_virtualAccount_no").show().delay(6000).fadeOut();
    $("#virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  //Re Enter Virtual Account Number
  if (reenter_virtualAccount_no === "") {
    $("#re_virtualAccount_nomsg").html("Re-enter the Virtual Account Number!");
    $("#errorRe_virtualAccount_no").show().delay(6000).fadeOut();
    $("#reenter_virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // Virtual Account Number And Re Enter Virtual Account Number Same Or Not
  if (virtualAccount_no !== reenter_virtualAccount_no) {
    $("#re_virtualAccount_nomsg").html(
      "Virtual Account number and Re-enter Virtual account number do not match!",
    );
    $("#errorRe_virtualAccount_no").show().delay(6000).fadeOut();
    $("#reenter_virtualAccount_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // Attachment Validation
  if (attch === "" && old_attach === "") {
    $("#attmt_msg").html("Provide The Attachment!");
    $("#attmt_error").show().delay(6000).fadeOut();
    $("#attmt")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // Message Validation
  if (msg === "") {
    $("#reqmsgmsg").html("Please Enter Message");
    $("#errorreqmsg").show().delay(6000).fadeOut();
    $("#reqmsg")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  $("#submit").prop("disabled", true);
  const formData = new FormData();
  id ? formData.append("id", id) : "";
  const action = id ? "update" : "submit";

  // Basic Info
  formData.append("action", action);
  formData.append("created_by", created_by);
  formData.append("created_by_name", created_by_name);
  formData.append("subtype_id", subtype);
  formData.append("beneficiary", beneficiary);
  formData.append("beneficiary_nm", beneficiary_nm);
  formData.append("bank_name", bank_name);
  formData.append("accunt_no", accuntno_id);
  formData.append("accunt_num", accunt_num);
  formData.append("finAccunt_num", finAccunt_num);
  formData.append("prefix", prefix);
  formData.append("virtualAccount_no", virtualAccount_no);
  formData.append("reenter_virtualAccount_no", reenter_virtualAccount_no);

  // Attachments (IMPORTANT)
  if ($("#attmt")[0].files[0]) {
    formData.append("attmt", $("#attmt")[0].files[0]);
  } else {
    formData.append("old_attach", old_attach);
  }

  // Message
  formData.append("msg", msg);

  fetch(SITE_URL, {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (
        (typeof data === "object" && data.status == "session_expired") ||
        (typeof data === "string" &&
          data.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }

      if (data.status === "success" || data.status === "update") {
        $("#submit")
          .prop("disabled", true)
          .removeClass("btn-success")
          .addClass("bg-dark");
        let message = {
          success: [" Added Successfully!", "#28a745"],
          update: [" Updated Successfully!", "#007bff"],
        };
        swal(
          {
            title: "Success!",
            text: "Request Number : " + data.req_no + message[data.status][0],
            type: "success",
            confirmButtonColor: message[data.status][1],
          },
          function () {
            window.location.replace("my_virtual_account.php");
          },
        );
      } else {
        $("#submit").prop("disabled", false);
        swal({
          title: data.message,
          text: data.error || "Something went wrong!",
          type: "error",
          confirmButtonColor: "#dc3545",
        });
        console.error(
          "Error Details:",
          data.error || "No additional error information provided.",
        );
      }
    })
    .catch((err) => {
      console.error("Fetch Error:", err);

      swal({
        title: "Error!",
        text: "Failed to connect to the server. Please try again later.",
        type: "error",
        confirmButtonColor: "#dc3545",
      });

      $("#submit").prop("disabled", false);
    })
    .finally(() => {
      $("#bulk_submit").prop("disabled", false).text("Upload");
    });
});

$("#prefix_submit").click(function () {
  const bank_id = $("#bank_name").val();
  const accuntno_id = $("#accunt_no").val();
  const accunt_num = $("#accunt_no").find(":selected").data("accuntnum");
  const finaccunt_num = $("#finAccunt_num").val();
  const branchnam = $("#branchnam").val();
  const ifsc = $("#ifsc").val();
  const prefix = $("#prefix").val();

  let valid = true;

  if (bank_id == "") {
    valid &= validateField(
      "#bank_name",
      "#bank_name_error",
      "#bank_name_msg",
      "! Please select a bank name",
      true,
    );
  }

  if (bank_id != "") {
    if (accuntno_id == "") {
      valid &= validateField(
        "#accunt_no",
        "#accunt_no_error",
        "#accunt_no_msg",
        "! Please select an account number",
        true,
      );
    }
  }

  // only validate readonly fields if account selected
  if (accuntno_id != "") {
    if (accunt_num != finaccunt_num) {
      $("#finaccunt_no_error").show();

      $("#finAccunt_num").css("border", "1px solid #ec1313");

      $("#finaccunt_no_msg").text(
        "Account Number & Financial Account Number should be same!",
      );

      setTimeout(function () {
        $("#finaccunt_no_error").hide();

        $("#finAccunt_num").css("border", "");

        $("#finaccunt_no_msg").text("");
      }, 6000);

      valid = false;
    }

    if (finaccunt_num == "") {
      valid &= validateField(
        "#finAccunt_num",
        "#finaccunt_no_error",
        "#finaccunt_no_msg",
        "! Selected account does not have a finance account number",
        true,
      );
    }

    if (branchnam == "") {
      valid &= validateField(
        "#branchnam",
        "#errordomtic_branchnam",
        "#domtic_branchnammsg",
        "! Selected account does not have a branch name",
        true,
      );
    }

    if (ifsc == "") {
      valid &= validateField(
        "#ifsc",
        "#errordomtic_ifsc",
        "#domtic_ifscmsg",
        "! Selected account does not have an IFSC code",
        true,
      );
    }

    let ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
    if (ifsc != "" && !ifscRegex.test(ifsc)) {
      $("#errordomtic_ifsc").show();

      $("#ifsc").css("border", "1px solid #ec1313");

      $("#domtic_ifscmsg").text("Invalid IFSC Code");

      setTimeout(function () {
        $("#errordomtic_ifsc").hide();

        $("#ifsc").css("border", "");

        $("#domtic_ifscmsg").text("");
      }, 6000);

      valid = false;
    }

    if (prefix == "") {
      valid &= validateField(
        "#prefix",
        "#error_prefix",
        "#prefixmsg",
        "! Please enter a prefix",
        true,
      );
    }
  }

  if (!valid) {
    return false;
  }

  $("#prefix_submit").prop("disabled", true);
  const formData = new FormData();
  const action = "prefix_submit";

  // Basic Info
  formData.append("action", action);
  formData.append("created_by", created_by);
  formData.append("created_by_name", created_by_name);
  formData.append("bank_id", bank_id);
  formData.append("accuntno_id", accuntno_id);
  formData.append("accunt_num", accunt_num);
  formData.append("finaccunt_num", finaccunt_num);
  formData.append("prefix", prefix);

  fetch(SITE_URL, {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (
        (typeof data === "object" && data.status == "session_expired") ||
        (typeof data === "string" &&
          data.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }

      if (data.status === "success" || data.status === "update") {
        $("#prefix_submit")
          .prop("disabled", true)
          .removeClass("btn-success")
          .addClass("bg-dark");
        let message = {
          success: [" Added Successfully!", "#28a745"],
          update: [" Updated Successfully!", "#007bff"],
        };
        swal(
          {
            title: "Success!",
            text: "Request Number : " + data.req_no + message[data.status][0],
            type: "success",
            confirmButtonColor: message[data.status][1],
          },
          function () {
            window.location.replace("virtual_account_prefix.php");
          },
        );
      } else {
        $("#prefix_submit").prop("disabled", false);
        swal({
          title: data.message,
          text: data.error || "Something went wrong!",
          type: "error",
          confirmButtonColor: "#dc3545",
        });
        console.error(
          "Error Details:",
          data.error || "No additional error information provided.",
        );
      }
    })
    .catch((err) => {
      console.error("Fetch Error:", err);

      swal({
        title: "Error!",
        text: "Failed to connect to the server. Please try again later.",
        type: "error",
        confirmButtonColor: "#dc3545",
      });

      $("#prefix_submit").prop("disabled", false);
    })
    .finally(() => {
      $("#prefix_submit").prop("disabled", false).text("Upload");
    });
});

// ================= COMMON FIELD VALIDATION FOR PREFIX =================
function validateField(
  selector,
  errorBox,
  errorMsg,
  message,
  showTimeout = false,
) {
  let value = $(selector).val();

  if (value == "" || value == null) {
    $(errorMsg).html(message);
    $(errorBox).show();
    $(selector)
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    $(selector).css("border", "1px solid #ec1313");

    // Only on submit click
    if (showTimeout) {
      setTimeout(() => {
        $(errorBox).hide();
        $(selector)
          .next(".select2-container")
          .find(".select2-selection")
          .css("border", "");
        $(selector).css("border", "");
      }, 6000);
    } else {
      $("#prefix_submit").hide();
    }

    return false;
  } else {
    $(errorBox).hide();
    $("#prefix_submit").show();
    $(selector)
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "");
    $(selector).css("border", "");
    return true;
  }
}
