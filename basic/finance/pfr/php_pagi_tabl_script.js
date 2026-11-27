// Table column filter dynamic
$(document).ready(function () {
  //GET ALL COLUMN NAMES
  let th = $("#sre_id th")
    .map(function () {
      return $(this).text();
    })
    .get();
  // APPEND COLUMN NAMES TO FILTER
  $(".table_column_filter .toggles").append(
    $.map(th, function (ele) {
      return `<label><input type="checkbox" value="${ele}"><span>${ele}</span></label>`;
    }).join("")
  );
  // CHECK ALL CHECKBOXES WHEN PAGE LOAD
  $(".table_column_filter .toggles :checkbox").prop("checked", true);

  let $form = $(".table_column_filter .toggles :checkbox");

  function toggleColumn(event) {
    let value = event.target.value;
    let status = event.target.checked;
    // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    if (value == "all") {
      if (status) {
        $("#sre_id td, #sre_id th").show();
        $(".table_column_filter .toggles :checkbox").prop("checked", true);
      } else {
        $("#sre_id td, #sre_id th").hide();
        $(".table_column_filter .toggles :checkbox").prop("checked", false);
      }
      $("#sre_id td, #sre_id th").toggle(status);
    } else {
      $(
        "#sre_id td:nth-child(" +
          (th.indexOf(value) + 1) +
          "), #sre_id th:nth-child(" +
          (th.indexOf(value) + 1) +
          ")"
      ).toggle();
    }
  }
  $form.on("change", toggleColumn);
});
$(".table_filtericon").click("on", function () {
  $(".table_column_filter").toggleClass("open");
});
function handleDateSelection() {
  var startDate = document.getElementById("fdate").value;
  var endDate = document.getElementById("todate").value;
  load_data("", 0);
}
function clearForm() {
      alert('dk')
      document.getElementById("fdate").value = "";
      document.getElementById("todate").value = "";
      document.getElementById("crname").selectedIndex = 0;
      document.getElementById("crname").dispatchEvent(new Event('change'));
      document.getElementById("pnam").selectedIndex = 0;
      document.getElementById("pnam").dispatchEvent(new Event('change'));
      document.getElementById("spnam").selectedIndex = 0;
      document.getElementById("spnam").dispatchEvent(new Event('change'));
      document.getElementById("reqby").selectedIndex = 0;
      document.getElementById("reqby").dispatchEvent(new Event('change'));
      document.getElementById("resperson").selectedIndex = 0;
      document.getElementById("resperson").dispatchEvent(new Event('change'));
      document.getElementById("reqnumber").selectedIndex = 0;
      document.getElementById("reqnumber").dispatchEvent(new Event('change'));
      document.getElementById("altbsurch").value = "";
      load_data('', 0);
     
    }
