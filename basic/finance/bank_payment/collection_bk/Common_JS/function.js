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
    subType: " ORDER BY x.sub_type",
    bene_nm: " ORDER BY x.beneficiary_nm",
    acunt_num: " ORDER BY y.account_no",
    amount: " ORDER BY x.amount",
    deposit_withdrawl: " ORDER BY x.trans_type",
    fullname: " ORDER BY m.fullname",
    crtd_on: " ORDER BY x.created_on",
  };

  return orderBy[column] || " ORDER BY x.id";
}

// AJAX function to all activity
var module = "Finance";
var sub_module = "Collection Statement";
var sub_sub_module = "Mapping Statement";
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
      console.log("All Activity:", response);
    },
    error: function (xhr, status, error) {
      console.error("Error in All Activity AJAX request:", error);
    },
  });
}

// List Page Searching
function addFilter(condition, value) {
    if (value !== '') {
        return ` AND ${condition} = '${value.replace(/'/g, "\\'")}'`;
    }
    return '';
}