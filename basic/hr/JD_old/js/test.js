// for pending_jd.php page
$(function () {
 $('[data-toggle="tooltip"]').tooltip()
});
    // all tab sorting start
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#allTbl th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter3 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK ALL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter3 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter3 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all2') {
                  if (status){
                    $('#allTbl td, #allTbl th').show();
                    $('.table_column_filter3 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#allTbl td, #allTbl th').hide();
                    $('.table_column_filter3 .toggles :checkbox').prop('checked', false);
                  }
                  $('#allTbl td, #allTbl th').toggle(status);
                } else {
                  $('#allTbl td:nth-child(' + (th.indexOf(value) + 1) + '), #allTbl th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon3").click("on", function(){
            $(".table_column_filter3").toggleClass("open");
        });
    // all tab sorting end 



