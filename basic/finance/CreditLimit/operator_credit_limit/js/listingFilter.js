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
