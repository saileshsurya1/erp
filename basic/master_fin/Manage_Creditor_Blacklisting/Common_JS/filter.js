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
$("#listing_tableID1 th").on("click", function () {
  if ($(this).hasClass("desc")) {
    $("#listing_tableID1 th").removeClass("desc");
    $("#listing_tableID1 th").removeClass("asc");
    $(this).addClass("asc");
  } else {
    $("#listing_tableID1 th").removeClass("desc");
    $("#listing_tableID1 th").removeClass("asc");
    $(this).addClass("desc");
  }
  load_data();
});
//END PAGINATION

// RESET SESSION STORAGE AND RELOAD PAGE FOR EVERY LISTING PAGE
const baseUrl = window.location.origin + window.location.pathname;
$("#reset").click(function () {
  sessionStorage.clear();
  $.post(
    window.location.href,
    {
      reset: 1,
    },
    function () {
      window.location.href = baseUrl + "?type=" + Type_Value;
    },
  );
});
// end
// FOR LIST PAGE --------------------------- ALL CREDITOR BLOCKING / BLACKLISTING TABS ----------------------------------
function tabAllType(mainTab, tab = "") {
  let type = mainTab ?? "supplier";
  const $form = $("<form>", {
    action: baseUrl + "?type=" + Type_Value,
    method: "POST",
  });

  $("<input>", {
    type: "hidden",
    name: "main_tab",
    value: type,
  }).appendTo($form);

  if (tab !== "") {
    $("<input>", {
      type: "hidden",
      name: "tab",
      value: tab,
    }).appendTo($form);
  }

  $("body").append($form);
  $form.submit();
}
// END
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
      type: Type_Value,
    },
    responseType: "blob",
    success: function (data) {
      if (
        (typeof data === "object" && data.status == "session_expired") ||
        (typeof data === "string" &&
          data.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }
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
      pageName: pageName,
      tab: tab,
      type: Type_Value,
      excelType: "allExcel",
    },
    responseType: "blob",
    success: function (data) {
      if (
        (typeof data === "object" && data.status == "session_expired") ||
        (typeof data === "string" &&
          data.indexOf('"status":"session_expired"') !== -1)
      ) {
        window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
        return;
      }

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

  $("<input>", {
    type: "hidden",
    name: "typeText",
    value: Type_Text,
  }).appendTo($form);

  $("<input>", {
    type: "hidden",
    name: "type",
    value: Type_Value,
  }).appendTo($form);

  $("body").append($form);
  $form.submit();
  $form.remove();
  allActivity("PDF Data");
}
// END
