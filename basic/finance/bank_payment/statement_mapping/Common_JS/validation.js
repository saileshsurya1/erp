$("#submit").click(function (e) {
  e.preventDefault();
  // Gather form data
  const subtype = $("#subtype").val();
  const beneficiary = $("#beneficiary").val();
  const accunt_num = $("#bf_accunt_num_hidd").val();
  const demat_acuntNo = $("#demat_acuntNo_hid").val();
  const org = $("#org").val();
  const prj = $("#prj").val();
  const subprj = $("#subprj").val();
  const txn_id = $("#txn_id").val();
  const txn_date = $("#txn_date").val();
  const pstd_date = $("#pstd_date").val();
  const txn_type = $("#txn_type").val();
  const attch = $("#attmt").val();
  const old_attach = $("#old_attmt").val();
  const msg = $("#reqmsg").val();

  // === Validation ===
  if (subtype === "") {
    $("#subtype_error").html("Please Choose SubType");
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

  // === Beneficiary Name ===
  if (beneficiary === "") {
    $("#beneficiary_error").html("Please Choose Beneficiary");
    $("#beneficiary_error").show().delay(6000).fadeOut();
    $("#beneficiary")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#beneficiary")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // Account Number Validation
  if (accunt_num === "") {
    $("#accunt_num_error").html("Account number not Available in this Beneficiary");
    $("#accunt_num_error").show().delay(6000).fadeOut();
    $("#bf_accunt_num")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  // === Organisation ===
  if (org === "") {
    $("#org_error").html("Please Choose Organisation");
    $("#org_error").show().delay(6000).fadeOut();
    $("#org")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#org")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // === Project ===
  if (prj === "") {
    $("#prj_error").html("Please Choose Project");
    $("#prj_error").show().delay(6000).fadeOut();
    $("#prj")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#prj")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // === Sub project ===
  if (subprj === "") {
    $("#subprj_error").html("Please Choose Sub-Project");
    $("#subprj_error").show().delay(6000).fadeOut();
    $("#subprj")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#subprj")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }
  
  if (txn_id === "") {
    $("#txn_id_error").html("Invalid data detected");
    $("#txn_id_error").show().delay(6000).fadeOut();
    $("#txn_id")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  if (txn_date === "") {
    $("#txn_date_error").html("Invalid data detected");
    $("#txn_date_error").show().delay(6000).fadeOut();
    $("#txn_date")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  if (pstd_date === "") {
    $("#pstd_date_error").html("Invalid data detected");
    $("#pstd_date_error").show().delay(6000).fadeOut();
    $("#pstd_date")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  if (txn_date === "") {
    $("#txn_date_error").html("Invalid data detected");
    $("#txn_date_error").show().delay(6000).fadeOut();
    $("#txn_date")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  if (txn_type === "") {
    $("#txn_type_error").html("Invalid data detected");
    $("#txn_type_error").show().delay(6000).fadeOut();
    $("#txn_type")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  // Attachment Validation
  if (attch === "" && old_attach === "") {
    $("#attmt_error").html("Provide The Attachment!");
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
    $("#reqmsg_error").html("Please Enter Message");
    $("#reqmsg_error").show().delay(6000).fadeOut();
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

  // $("#submit").prop("disabled", true);
  const formData = new FormData();

  const action = id ? "update" : "submit";

  // Edit ID
  if (id) {
    formData.append("id", id);
  } else {
    formData.append("map_id", map_id);
  }

  // Action
  formData.append("action", action);

  // User details
  formData.append("created_by", created_by);
  formData.append("created_by_name", created_by_name);

  // SubType and Beneficiary
  formData.append("subtype", subtype);
  formData.append("beneficiary_id", beneficiary);

  // Account details
  formData.append("bf_accunt_num", accunt_num);
  formData.append("demat_acuntNo_hid", demat_acuntNo);

  // Transaction details
  formData.append("txn_id", txn_id);
  formData.append("txn_date", txn_date);
  formData.append("pstd_date", pstd_date);
  formData.append("txn_type", txn_type);

  // organisation and project , sub-project details
  formData.append("org_id", org);
  formData.append("prj_id", prj);
  formData.append("subprj_id", subprj);


  // Add these values if required by the backend
  formData.append("cheque_no", $("#cheque_no").val());
  formData.append("credit_amt", $("#credit_amt").val());
  formData.append("debit_amt", $("#debit_amt").val());
  formData.append("txn_balance", $("#txn_balance").val());
  formData.append("txn_desc", $("#txn_desc").val());

  // Message
  formData.append("msg", msg);

  // Attachment
  const attachmentFile = $("#attmt")[0].files[0];

  if (attachmentFile) {
    formData.append("attmt", attachmentFile);
  } else {
    formData.append("old_attach", old_attach);
  }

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
            window.location.replace("my_statement.php");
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
      $("#submit").prop("disabled", false);
      swal({
        title: "Error!",
        text:
          data.message ||
          "Failed to connect to the server. Please try again later.",
        type: "error",
        confirmButtonColor: "#dc3545",
      });
      $("#submit").prop("disabled", false);
    })
    .finally(() => {
      $("#bulk_submit").prop("disabled", false).text("Upload");
    });
});
