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
    let savedColumns = JSON.parse(sessionStorage.getItem("visibleColumns") || "null");

    if (!savedColumns) return;

    if (savedColumns.includes("all")) {
        $("#listing_tableID1 th, #listing_tableID1 td").show();
        $('.table_column_filter .toggles :checkbox').prop("checked", true);
        return;
    }

    savedColumns = savedColumns.filter(col => col !== "all");

    let $table = $("#listing_tableID1");

    $table.find("thead th").each(function (index) {
        let columnName = $(this).text().trim();
        let isVisible = savedColumns.includes(columnName);

        $(this).toggle(isVisible);
        $table.find("tbody tr").each(function () {
            $(this).children("td").eq(index).toggle(isVisible);
        });

        $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop("checked", isVisible);
    });

    $('.table_column_filter .toggles :checkbox[value="all"]').prop("checked", savedColumns.length === $table.find("thead th").length);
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
  return " ORDER BY " + column;
}

// AJAX function to all activity
let module = "Finance";
let sub_module = "All Security Type";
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

function getSubTypeValue(subType) {
    subType = subType.trim().toLowerCase();

    if (subType === "supplier") {
        return 1;
    }

    return "";
}

function showBGSkeleton(rows = 10, columns = 20) {
    let skeleton = '';

    for (let i = 0; i < rows; i++) {
        skeleton += '<tr class="bg-skeleton-row">';

        for (let j = 0; j < columns; j++) {
            skeleton += '<td><div class="bg-skeleton" style="width:' + (50 + Math.random() * 40) + '%"></div></td>';
        }

        skeleton += '</tr>';
    }

    $('tbody').html(skeleton);
}