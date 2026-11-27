$("#submit").click(function (e) {
  e.preventDefault();
  // Gather form data
  const subtype = $("#subtype").val();
  const beneficiary = $("#beneficiary").val();
  const beneficiary_nm =
    $("#beneficiary").find(":selected").data("benename") ?? "";
  const accunt_typ = $("#accunt_typ").val();
  const accunt_name = $("#accunt_name").val();
  const accunt_no = $("#accunt_no").val();
  const bnknm = $("#bnknm").val();
  const branchnam = $("#branchnam").val();
  const ifsc = $("#ifsc").val();
  // const accunt_num = $("#accunt_no").find(":selected").data("accuntnum");
  // const finAccunt_num = $("#finAccunt_num").val();
  const virtualAccount_no = $("#virtualAccount_no").val();
  const reenter_virtualAccount_no = $("#reenter_virtualAccount_no").val();
  const attch = $("#attmt").val();
  const old_attach = $("#old_attmt").val();
  const msg = $("#reqmsg").val();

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
  if (accunt_typ === "") {
    $("#accunt_typ_msg").html("Select The Bank Name!");
    $("#accunt_typ_error").show().delay(6000).fadeOut();
    $("#accunt_typ")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#accunt_typ")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return false;
  }

  // Account Number Validation
  if (accunt_name === "") {
    $("#accunt_name_msg").html("Account Number not available!");
    $("#accunt_name_error").show().delay(6000).fadeOut();
    $("#accunt_name")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#accunt_name")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return false;
  }

  if (accunt_no === "") {
    $("#accunt_no_msg").html("Account Number not available!");
    $("#accunt_no_error").show().delay(6000).fadeOut();
    $("#accunt_no")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  if (bnknm === "") {
    $("#bnknm_msg").html("Bank Name not available!");
    $("#bnknm_error").show().delay(6000).fadeOut();
    $("#bnknm")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  if (branchnam === "") {
    $("#branchnam_msg").html("Branch Name not available!");
    $("#branchnam_error").show().delay(6000).fadeOut();
    $("#branchnam")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  let ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
  if (ifsc != "" && !ifscRegex.test(ifsc)) {
    $("#ifsc_msg").html("Invalid IFSC Code");
    $("#ifsc_error").show().delay(6000).fadeOut();
    $("#ifsc")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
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
  formData.append("accunt_typ", accunt_typ);
  formData.append("accunt_name", accunt_name);
  formData.append("accunt_no", accunt_no);
  formData.append("bnknm", bnknm);
  formData.append("branchnam", branchnam);
  formData.append("ifsc", ifsc);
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
