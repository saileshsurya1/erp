//tooltip mouseover PDF / xsl
$(function () {
   $('[data-toggle="tooltip"]').tooltip()
});

// Table column filter dynamic 

// for managemanpower_approvallist_new.php page start
    
    // for all tab start
        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#all_tab th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_all_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_all_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_all_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#all_tab td, #all_tab th').show();
                $('.table_column_filter_all_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#all_tab td, #all_tab th').hide();
                $('.table_column_filter_all_tab .toggles :checkbox').prop('checked', false);
              }
              $('#all_tab td, #all_tab th').toggle(status);
            } else {
              $('#all_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #all_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_all_tab").click("on", function(){
            $(".table_column_filter_all_tab").toggleClass("open");
        });
    // for all tab end

    // for approve tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#aprv_tab th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_aprv_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_aprv_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_aprv_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#aprv_tab td, #aprv_tab th').show();
                $('.table_column_filter_aprv_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#aprv_tab td, #aprv_tab th').hide();
                $('.table_column_filter_aprv_tab .toggles :checkbox').prop('checked', false);
              }
              $('#aprv_tab td, #aprv_tab th').toggle(status);
            } else {
              $('#aprv_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #aprv_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_aprv_tab").click("on", function(){
            $(".table_column_filter_aprv_tab").toggleClass("open");
        });

    // for approve tab end

    // for cancel tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#cncl_tab th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_cncl_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_cncl_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_cncl_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#cncl_tab td, #cncl_tab th').show();
                $('.table_column_filter_cncl_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#cncl_tab td, #cncl_tab th').hide();
                $('.table_column_filter_cncl_tab .toggles :checkbox').prop('checked', false);
              }
              $('#cncl_tab td, #cncl_tab th').toggle(status);
            } else {
              $('#cncl_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #cncl_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_cncl_tab").click("on", function(){
            $(".table_column_filter_cncl_tab").toggleClass("open");
        });

    // for cancel tab end

    // for recheck tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#rchk_tab th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_rchk_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_rchk_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_rchk_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#rchk_tab td, #rchk_tab th').show();
                $('.table_column_filter_rchk_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#rchk_tab td, #rchk_tab th').hide();
                $('.table_column_filter_rchk_tab .toggles :checkbox').prop('checked', false);
              }
              $('#rchk_tab td, #rchk_tab th').toggle(status);
            } else {
              $('#rchk_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #rchk_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_rchk_tab").click("on", function(){
            $(".table_column_filter_rchk_tab").toggleClass("open");
        });

    // for recheck tab end

    // for hold tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#hold_tab th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_hold_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_hold_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_hold_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#hold_tab td, #hold_tab th').show();
                $('.table_column_filter_hold_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#hold_tab td, #hold_tab th').hide();
                $('.table_column_filter_hold_tab .toggles :checkbox').prop('checked', false);
              }
              $('#hold_tab td, #hold_tab th').toggle(status);
            } else {
              $('#hold_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #hold_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_hold_tab").click("on", function(){
            $(".table_column_filter_hold_tab").toggleClass("open");
        });

    // for hold tab end

// for managemanpower_approvallist_new.php page end


// for mngmpwr_all_req.php page start

    // for all tab start
        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#alldataTbl1 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_all_tab2 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_all_tab2 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_all_tab2 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#alldataTbl1 td, #alldataTbl1 th').show();
                $('.table_column_filter_all_tab2 .toggles :checkbox').prop('checked', true);
              } else {
                $('#alldataTbl1 td, #alldataTbl1 th').hide();
                $('.table_column_filter_all_tab2 .toggles :checkbox').prop('checked', false);
              }
              $('#alldataTbl1 td, #alldataTbl1 th').toggle(status);
            } else {
              $('#alldataTbl1 td:nth-child(' + (th.indexOf(value) + 1) + '), #alldataTbl1 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_all_tab2").click("on", function(){
            $(".table_column_filter_all_tab2").toggleClass("open");
        });
    // for all tab end    

    // for aprv tab start
        $(document).ready(function () {
          //GET aprv COLUMN NAMES
          let th = $('#aprvdataTbl3 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_aprv_tab2 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK aprv CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_aprv_tab2 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_aprv_tab2 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'aprv') {
              if (status){
                $('#aprvdataTbl3 td, #aprvdataTbl3 th').show();
                $('.table_column_filter_aprv_tab2 .toggles :checkbox').prop('checked', true);
              } else {
                $('#aprvdataTbl3 td, #aprvdataTbl3 th').hide();
                $('.table_column_filter_aprv_tab2 .toggles :checkbox').prop('checked', false);
              }
              $('#aprvdataTbl3 td, #aprvdataTbl3 th').toggle(status);
            } else {
              $('#aprvdataTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #aprvdataTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_aprv_tab2").click("on", function(){
            $(".table_column_filter_aprv_tab2").toggleClass("open");
        });
    // for aprv tab end  

    // for cncl tab start
        $(document).ready(function () {
          //GET cncl COLUMN NAMES
          let th = $('#cncldataTbl4 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_cncl_tab2 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK cncl CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_cncl_tab2 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_cncl_tab2 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'cncl') {
              if (status){
                $('#cncldataTbl4 td, #cncldataTbl4 th').show();
                $('.table_column_filter_cncl_tab2 .toggles :checkbox').prop('checked', true);
              } else {
                $('#cncldataTbl4 td, #cncldataTbl4 th').hide();
                $('.table_column_filter_cncl_tab2 .toggles :checkbox').prop('checked', false);
              }
              $('#cncldataTbl4 td, #cncldataTbl4 th').toggle(status);
            } else {
              $('#cncldataTbl4 td:nth-child(' + (th.indexOf(value) + 1) + '), #cncldataTbl4 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_cncl_tab2").click("on", function(){
            $(".table_column_filter_cncl_tab2").toggleClass("open");
        });
    // for cncl tab end 

    // for recheck tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#recheckdataTbl5 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_rchk_tab2 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_rchk_tab2 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_rchk_tab2 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#recheckdataTbl5 td, #recheckdataTbl5 th').show();
                $('.table_column_filter_rchk_tab2 .toggles :checkbox').prop('checked', true);
              } else {
                $('#recheckdataTbl5 td, #recheckdataTbl5 th').hide();
                $('.table_column_filter_rchk_tab2 .toggles :checkbox').prop('checked', false);
              }
              $('#recheckdataTbl5 td, #recheckdataTbl5 th').toggle(status);
            } else {
              $('#recheckdataTbl5 td:nth-child(' + (th.indexOf(value) + 1) + '), #recheckdataTbl5 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_rchk_tab2").click("on", function(){
            $(".table_column_filter_rchk_tab2").toggleClass("open");
        });

    // for recheck tab end

    // for hold tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#holdTbl6 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_hold_tab2 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_hold_tab2 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_hold_tab2 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#holdTbl6 td, #holdTbl6 th').show();
                $('.table_column_filter_hold_tab2 .toggles :checkbox').prop('checked', true);
              } else {
                $('#holdTbl6 td, #holdTbl6 th').hide();
                $('.table_column_filter_hold_tab2 .toggles :checkbox').prop('checked', false);
              }
              $('#holdTbl6 td, #holdTbl6 th').toggle(status);
            } else {
              $('#holdTbl6 td:nth-child(' + (th.indexOf(value) + 1) + '), #holdTbl6 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_hold_tab2").click("on", function(){
            $(".table_column_filter_hold_tab2").toggleClass("open");
        });

    // for hold tab end

// for mngmpwr_all_req.php page end


// for mngmpwr_approve_new.php page start

    // for pending tab start
        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#dataTbl2 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_pending_tab .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_pending_tab .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_pending_tab .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#dataTbl2 td, #dataTbl2 th').show();
                $('.table_column_filter_pending_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl2 td, #dataTbl2 th').hide();
                $('.table_column_filter_pending_tab .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl2 td, #dataTbl2 th').toggle(status);
            } else {
              $('#dataTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_pending_tab").click("on", function(){
            $(".table_column_filter_pending_tab").toggleClass("open");
        });
    // for pending tab end

    // for recheck tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#dataTbl5 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_rchk_tab3 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_rchk_tab3 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_rchk_tab3 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#dataTbl5 td, #dataTbl5 th').show();
                $('.table_column_filter_rchk_tab3 .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl5 td, #dataTbl5 th').hide();
                $('.table_column_filter_rchk_tab3 .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl5 td, #dataTbl5 th').toggle(status);
            } else {
              $('#dataTbl5 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl5 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_rchk_tab3").click("on", function(){
            $(".table_column_filter_rchk_tab3").toggleClass("open");
        });

    // for recheck tab end

    // for hold tab start

        $(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#dataTbl6 th').map(function () {
              return $(this).text();
          }).get();
          // APPEND COLUMN NAMES TO FILTER
          $('.table_column_filter_hold_tab3 .toggles').append(
              $.map(th, function (ele) {
                  return `<label>
                              <input type="checkbox" id="${ele}" value="${ele}">
                              <span>${ele}</span>
                          </label>`;
              }).join('')
          );
          // CHECK ALL CHECKBOXES WHEN PAGE LOAD
          $('.table_column_filter_hold_tab3 .toggles :checkbox').prop('checked', true);

          let $form = $('.table_column_filter_hold_tab3 .toggles :checkbox');
          function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
              if (status){
                $('#dataTbl6 td, #dataTbl6 th').show();
                $('.table_column_filter_hold_tab3 .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl6 td, #dataTbl6 th').hide();
                $('.table_column_filter_hold_tab3 .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl6 td, #dataTbl6 th').toggle(status);
            } else {
              $('#dataTbl6 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl6 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_hold_tab3").click("on", function(){
            $(".table_column_filter_hold_tab3").toggleClass("open");
        });

    // for hold tab end

// for mngmpwr_approve_new.php page end
