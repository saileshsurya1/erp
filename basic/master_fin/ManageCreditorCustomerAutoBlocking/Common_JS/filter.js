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
  }).join("")
);

function saveVisibleColumns() {
  let visible = $(".table_column_filter .toggles :checkbox:checked")
    .map(function () {
      return $(this).val();
    })
    .get();

  sessionStorage.setItem("visibleColumns", JSON.stringify(visible));
}

function applyColumnVisibility() {
  let savedColumns = JSON.parse(
    sessionStorage.getItem("visibleColumns") || "null"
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
        ")"
    ).toggle(isVisible);
    $(
      '.table_column_filter .toggles :checkbox[value="' + columnName + '"]'
    ).prop("checked", isVisible);
  });
  if (savedColumns.length === th.length) {
    $('.table_column_filter .toggles :checkbox[value="all"]').prop(
      "checked",
      true
    );
  } else {
    $('.table_column_filter .toggles :checkbox[value="all"]').prop(
      "checked",
      false
    );
  }
}

// CHECK ALL CHECKBOXES WHEN PAGE LOAD
$(".table_column_filter .toggles :checkbox").prop("checked", true);
let $form = $(".table_column_filter .toggles :checkbox");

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
        ")"
    ).toggle();
  }
  saveVisibleColumns();
}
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
function navPage(current) {
  $("li.page-item").removeClass("active");
  $("li.page-item")
    .find("[data-page_number='" + current + "']")
    .parent()
    .addClass("active");
  load_data(current);
}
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


// RESET SESSION STORAGE AND RELOAD PAGE
$("#reset").click(function () {
  sessionStorage.clear();
  $.post(
    window.location.href,
    {
      reset: 1,
    },
    function () {
      const baseUrl = window.location.origin + window.location.pathname;
      window.location.href = baseUrl;
    }
  );
});
// end