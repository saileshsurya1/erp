function toggleColumn(event) {
  let value = event.target.value;
  let status = event.target.checked;
  // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
  if (value == "all") {
    if (status) {
      $("#listing_tableID1 td, #listing_tableID1 th").show();
      $(".table_column_filter .toggles :checkbox").prop("checked", true);
    } else {
      $("#listing_tableID1 td, #listing_tableID1 th").hide();
      $(".table_column_filter .toggles :checkbox").prop("checked", false);
    }
    $("#listing_tableID1 td, #listing_tableID1 th").toggle(status);
  } else {
    $(
      "#listing_tableID1 td:nth-child(" +
        (th.indexOf(value) + 1) +
        "), #listing_tableID1 th:nth-child(" +
        (th.indexOf(value) + 1) +
        ")",
    ).toggle();
  }
  saveVisibleColumns();
}
//
function saveVisibleColumns() {
  let visible = $(".table_column_filter .toggles :checkbox:checked")
    .map(function () {
      return $(this).val();
    })
    .get();

  sessionStorage.setItem("visibleColumns", JSON.stringify(visible));
}
//
function applyColumnVisibility() {
  let savedColumns = JSON.parse(
    sessionStorage.getItem("visibleColumns") || "null",
  );
  if (!savedColumns) return;
  savedColumns = savedColumns.filter((col) => col !== "all");

  let th = $("#listing_tableID1 th")
    .map(function () {
      return $(this).text().trim();
    })
    .get();

  th.forEach(function (columnName, index) {
    let isVisible = savedColumns.includes(columnName);
    $(
      "#listing_tableID1 td:nth-child(" +
        (index + 1) +
        "), #listing_tableID1 th:nth-child(" +
        (index + 1) +
        ")",
    ).toggle(isVisible);
    $(
      '.table_column_filter .toggles :checkbox[value="' + columnName + '"]',
    ).prop("checked", isVisible);
  });
  if (savedColumns.length === th.length) {
    $('.table_column_filter .toggles :checkbox[value="all"]').prop(
      "checked",
      true,
    );
  } else {
    $('.table_column_filter .toggles :checkbox[value="all"]').prop(
      "checked",
      false,
    );
  }
}
//
function navPage(current) {
  $("li.page-item").removeClass("active");
  $("li.page-item")
    .find("[data-page_number='" + current + "']")
    .parent()
    .addClass("active");
  load_data(current);
}
//
function tabType(tab) {
  const $form = $("<form>", {
    action: baseUrl,
    method: "POST",
  });
  $("<input>", {
    type: "hidden",
    name: "tab",
    value: tab,
  }).appendTo($form);

  $("body").append($form);
  $form.submit();
}
function sorting(column) {
  const orderBy = {
    type: " ORDER BY g.subtypenm",
    bene_nm: " ORDER BY x.beneficiary_nm",
    bnk_nm: " ORDER BY b.bankname",
    acunt_num: " ORDER BY z.accnum",
    fbAcunt_num: " ORDER BY a.accntnum",
    brnhch_nm: " ORDER BY z.branch",
    ifsc: " ORDER BY z.ifsc",
    vacunt_num: " ORDER BY x.account_no",
    fullname: " ORDER BY m.fullname",
    crtd_on: " ORDER BY x.creation_on",
  };

  return orderBy[column] || " ORDER BY x.id";
}
//Modal Velidaiton And Bulk Insert
$("#bulk_submit").click(function () {
  let file = $("#bulk_excel")[0].files[0];

  // No file
  if (!file) {
    $("#bulkError_msg").text("Please select a file").removeClass("d-none");

    setTimeout(() => {
      $("#bulkError_msg").addClass("d-none");
    }, 4000);

    return;
  }

  let fileName = file.name.toLowerCase();

  // Invalid type
  if (!fileName.endsWith(".xls")) {
    $("#bulkError_msg").text("Only .xls files allowed").removeClass("d-none");

    setTimeout(() => {
      $("#bulkError_msg").addClass("d-none");
    }, 4000);

    return;
  }
  // Clear error
  $("#bulkError_msg").addClass("d-none");

  let formData = new FormData();
  formData.append("excel_file", file);
  formData.append("created_by", sessionid);
  formData.append("action", "bulk_import");

  $.ajax({
    url: "bulk_import.php",
    type: "POST",
    data: formData,
    dataType: "json",
    contentType: false,
    processData: false,

    beforeSend: function () {
      $("#bulk_submit").prop("disabled", true).text("Uploading...");
    },

    success: function (response) {
      // console.log(response.message);
      // Set icon & color based on status
      let icon = response.status === "success" ? "success" : "error";
      let color = response.status === "success" ? "#28a745" : "#dc3545";
      if (
        (typeof response === "object" &&
          response.status == "session_expired") ||
        (typeof response === "string" &&
          response.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }

      swal(
        {
          title: response.status === "success" ? "Bulk Import" : "Error",
          text: response.message || "No message received",
          type: icon,
          confirmButtonColor: color,
        },
        function () {
          if (response.status === "success") {
            location.reload();
          }
        },
      );
    },

    error: function (xhr) {
      console.log(xhr.responseText); // debug
      alert(xhr.responseText);
    },

    complete: function () {
      $("#bulk_submit").prop("disabled", false).text("Upload");
    },
  });
});

function bulkSearching(value) {
  if (value.toLowerCase() === "yes") {
    return 1;
  } else {
    return 0;
  }
}

// AJAX function to all activity
var module = "Master Data";
var sub_module = "Finance";
var sub_sub_module = "Virtual Account Addition";
function allActivity(action) {
  $.ajax({
    url: activity_url,
    method: "POST",
    data: {
      module: module,
      sub_module: sub_module,
      sub_sub_module: sub_sub_module,
      sub_sub_module2: sub_sub_module2,
      sts_dtls: action,
      module_dtls: module_dtls,
      ip_address: ip_address,
      sessionid: sessionid,
    },
    success: function (response) {
      if (
        (typeof response === "object" &&
          response.status == "session_expired") ||
        (typeof response === "string" &&
          response.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }
      console.log("All Activity:", response);
    },
    error: function (xhr, status, error) {
      console.error("Error in All Activity AJAX request:", error);
    },
  });
}

// List Page Searching
function addFilter(condition, value) {
  if (value !== "") {
    return ` AND ${condition} = '${value.replace(/'/g, "\\'")}'`;
  }
  return "";
}
