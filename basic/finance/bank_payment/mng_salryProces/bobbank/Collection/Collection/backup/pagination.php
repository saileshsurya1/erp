$("#submit").click(function (e) {
  e.preventDefault();
  // Gather form data
  const subtype = $("#subtype").val();
  const statement_bene_name = $("#statement_bene_name").val();
  const accunt_no = $("#bene_account_number").val();
  const amount = $("#amount").val();
  const erp_bene_name = $("#erp_bene_name").val();
  const transaction_type = $("#transaction_type").val();
  const attch = $("#attmt").val();
  const old_attach = $("#old_attmt").val();
  const msg = $("#reqmsg").val();

  // === Validation ===
  if (subtype === "" /*|| subtype !== original_subtype*/) {
    $("#subtype_error").html("Invalid data detected.");
    $("#subtype_error").show().delay(6000).fadeOut();
    $("#subtype")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  // === Beneficiary Name ===
  if (statement_bene_name === "") {
    $("#statement_bene_name_error").html("Invalid data detected. ");
    $("#statement_bene_name_error").show().delay(6000).fadeOut();
    $("#statement_bene_name")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return;
  }

  // Account Number Validation
  if (accunt_no === "") {
    $("#bene_account_number_error").html("Please Enter Account Number!");
    $("#bene_account_number_error").show().delay(6000).fadeOut();
    $("#bene_account_number")
      .next(".select2-container")
      .find(".select2-selection")
      .css("border", "1px solid #ec1313");
    setTimeout(() => {
      $("#bene_account_number")
        .next(".select2-container")
        .find(".select2-selection")
        .css("border", "");
    }, 6000);
    return;
  }

  // Amount Validation
  if (amount === "" || amount !== original_amount) {
    $("#amount_error").html("Invalid data detected. Please refresh the page.");
    $("#amount_error").show().delay(6000).fadeOut();
    $("#amount")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // ERP Beneficiary Name Validation
  if (erp_bene_name === "") {
    $("#erp_bene_name_error").html("Invalid data detected.");
    $("#erp_bene_name_error").show().delay(6000).fadeOut();
    $("#erp_bene_name")
      .css("border", "1px solid #ec1313")
      .focus()
      .delay(6000)
      .queue(function (next) {
        $(this).css("border", "");
        next();
      });
    return false;
  }

  // ERP Beneficiary Name Validation
  if (transaction_type === "" || transaction_type !== original_trans_type) {
    $("#transaction_type_error").html(
      "Invalid data detected. Please refresh the page.",
    );
    $("#transaction_type_error").show().delay(6000).fadeOut();
    $("#transaction_type")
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

  // $("#submit").prop("disabled", true);
  const formData = new FormData();
  id ? formData.append("id", id) : "";
  const action = id ? "update" : "submit";
  !id ? formData.append("map_id", map_id) : "";

  // Basic Info
  formData.append("action", action);
  formData.append("created_by", created_by);
  formData.append("created_by_name", created_by_name);
  formData.append("subtype", subtype);
  formData.append("account_num_id", accunt_no);
  formData.append("erp_beneficiary_nm", erp_bene_name);
  formData.append("amount", original_amount);
  formData.append("original_trans_type", original_trans_type);

  // Beneficiary Name & Account Number for history table
  formData.append("original_accuntnum", original_accuntnum);
  formData.append("beneficiary_nm", original_statement_bene_name);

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
