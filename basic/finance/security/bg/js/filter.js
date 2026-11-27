// For Filtration Start GET ALL COLUMN NAMES
let th = $("#listing_tableID1 th")
  .map(function () {
    return $(this).text();
  })
  .get();
// APPEND COLUMN NAMES TO FILTER
$(".table_column_filter .toggles").append(
  $.map(th, function (ele) {
    return `<label>
                                <input type="checkbox" value="${ele}">
                                <span>${ele}</span>
                            </label>`;
  }).join(""),
);

// CHECK ALL CHECKBOXES WHEN PAGE LOAD
$(".table_column_filter .toggles :checkbox").prop("checked", true);
let $form = $(".table_column_filter .toggles :checkbox");
//
$form.on("change", toggleColumn);
$(".table_filtericon").click("on", function () {
  $(".table_column_filter").toggleClass("open");
});
$(document).on("click", function (event) {
  var trigger = $(".table_filtericon");
  var panel = $(".table_column_filter");
  if (
    !trigger.is(event.target) &&
    trigger.has(event.target).length === 0 &&
    !panel.is(event.target) &&
    panel.has(event.target).length === 0
  ) {
    panel.removeClass("open");
  }
});
applyColumnVisibility();
// End

// For Pagination Santosh 10/07/2025
$("#listing_tableID1 th[data-field]").on("click", function () {
  if ($(this).hasClass("desc")) {
    $("#listing_tableID1 th[data-field]").removeClass("desc");
    $("#listing_tableID1 th[data-field]").removeClass("asc");
    $(this).addClass("asc");
  } else {
    $("#listing_tableID1 th[data-field]").removeClass("desc");
    $("#listing_tableID1 th[data-field]").removeClass("asc");
    $(this).addClass("desc");
  }
  load_data();
});
//END PAGINATION

// RESET SESSION STORAGE AND RELOAD PAGE FOR EVERY LISTING PAGE
const baseUrl = window.location.origin + window.location.pathname;
$("#reset").click(function () {
  showBGSkeleton(10, 20);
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
      type: "all_excel",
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
