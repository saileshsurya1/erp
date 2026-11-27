//for column filteration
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

//for column filteration 
function saveVisibleColumns() {
    let visible = $(".table_column_filter .toggles :checkbox:checked")
        .map(function() {
            return $(this).val();
        })
        .get();

    sessionStorage.setItem("visibleColumns", JSON.stringify(visible));
}

// for column filteration 
function applyColumnVisibility() {
    let savedColumns = JSON.parse(sessionStorage.getItem("visibleColumns") || "null");

    if (!savedColumns) return;

    let $table = $("#listing_tableID1");
    let $checkboxes = $('.table_column_filter .toggles :checkbox');

    $table.find("thead th").each(function(index) {
        let columnName = $(this).text().trim();
        let isVisible = savedColumns.includes(columnName);

        $(this).toggle(isVisible);

        $table.find("tbody tr").each(function() {
            $(this).children("td").eq(index).toggle(isVisible);
        });

        $checkboxes.filter(function() {
            return $(this).val() === columnName;
        }).prop("checked", isVisible);
    });

    // Update All checkbox based on actual selected columns
    let totalColumns = $table.find("thead th").length;
    let selectedColumns = savedColumns.filter(col => col !== "all").length;

    $checkboxes.filter('[value="all"]').prop(
        "checked",
        selectedColumns === totalColumns
    );
}

// frontend pagination function
function navPage(current) {
  $("li.page-item").removeClass("active");
  $("li.page-item")
    .find("[data-page_number='" + current + "']")
    .parent()
    .addClass("active");
  load_data(current);
}

// for tabbing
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

// for list page sorting
function sorting(column) {
  return " ORDER BY " + column;
}

// AJAX function to all activity
let module = "Finance";
let sub_module = "Credit Limit";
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

// for skeleton buffering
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

// RESET SESSION STORAGE AND RELOAD PAGE FOR EVERY LISTING PAGE
const baseUrl = window.location.origin + window.location.pathname;
$("#reset").click(function () {
  $('tbody').append(`
            <div id="preloader-background">
                <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                <svg id="centre-logo" width="0.833in" height="0.931in">
                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="${logo_url}" />
                </svg>
            </div>
        `);
  sessionStorage.clear();
  $.post(
    window.location.href,
    {
      reset: 1,
    },
    function () {
      window.location.href = baseUrl;
    },
  );
});
// end

// FOR LIST PAGE ------------------------------- LIST PAGE PDF , EXCEL , ALL EXCEL ------------------------------------------------------------------//
//---------EXCEL-----------
function downloadexcel() {
  const query = globalQuery;
  $.ajax({
    url: excel_url,
    method: "POST",
    data: {
      query: query,
      pageName: pageName,
      tab: tab,
    },
    responseType: "blob",
    beforeSend: function() {
        $('tbody').append(`
            <div id="preloader-background">
                <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                <svg id="centre-logo" width="0.833in" height="0.931in">
                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="${logo_url}" />
                </svg>
            </div>
        `);
    },
    success: function (data) {
      var blob = new Blob([data], {
        type: "text/csv",
      });
      var link = document.createElement("a");
      link.href = window.URL.createObjectURL(blob);
      link.download = excel_name;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    },
    error: function (xhr, status, error) {
      console.error("Excel Download Error:", {
        status: status,
        error: error,
        response: xhr.responseText
      });
      alert("Failed to download Excel file. Please try again.");
    },
    complete: function () {
        $('#preloader-background').remove();
    }
  });
  allActivity("Excel Data");
}

//---------ALL EXCEL-----------
function downloadexcel_all() {
  const query = globalQuery;

  $.ajax({
    url: excel_url,
    method: "POST",
    data: {
      query: query,
      type: "all_excel",
      pageName: pageName,
      tab: tab,
    },
    responseType: "blob",
    beforeSend: function() {
        $('tbody').append(`
            <div id="preloader-background">
                <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                <svg id="centre-logo" width="0.833in" height="0.931in">
                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="${logo_url}" />
                </svg>
            </div>
        `);
    },
    success: function (data) {
      var blob = new Blob([data], {
        type: "text/csv",
      });
      var link = document.createElement("a");
      link.href = window.URL.createObjectURL(blob);
      link.download = allExcel_name;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    },
    error: function (xhr, status, error) {
      console.error("All Excel Download Error:", {
        status: status,
        error: error,
        response: xhr.responseText
      });
      alert("Failed to download all Excel data. Please try again.");
    },
    complete: function () {
        $('#preloader-background').remove();
    }
  });
  allActivity("All Excel Data");
}

//---------PDF-----------
function downloadpdf() {
  const query = globalQuery;
  const $form = $("<form>", {
    action: pdf_url,
    method: "POST",
    target: "_blank",
  });

  $("<input>", {
    type: "hidden",
    name: "query",
    value: query,
  }).appendTo($form);

  $("<input>", {
    type: "hidden",
    name: "tab",
    value: tab,
  }).appendTo($form);

  $("<input>", {
    type: "hidden",
    name: "pageName",
    value: pageName,
  }).appendTo($form);

  $("body").append($form);
  $form.submit();
  $form.remove();
  allActivity("PDF Data");
}
