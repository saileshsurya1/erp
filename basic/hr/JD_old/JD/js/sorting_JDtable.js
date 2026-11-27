// for manage_jd.php page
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
  $('.table_column_filter .toggles').append(
      $.map(th, function (ele) {
          return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
      }).join('')
  );
  // CHECK ALL CHECKBOXES WHEN PAGE LOAD
  $('.table_column_filter .toggles :checkbox').prop('checked', true);

  let $form = $('.table_column_filter .toggles :checkbox');
  function toggleColumn(event) {
    let value = event.target.value;
    let status = event.target.checked;
    // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    if (value == 'all') {
      if (status){
        $('#allTbl td, #allTbl th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      } else {
        $('#allTbl td, #allTbl th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
      }
      $('#allTbl td, #allTbl th').toggle(status);
    } else {
      $('#allTbl td:nth-child(' + (th.indexOf(value) + 1) + '), #allTbl th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
  }
  $form.on('change', toggleColumn);
});

$(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
});
$(document).on('click',function(e){
    $(".table_column_filter").removeClass("open");
});
    // all tab sorting end 


//     // pending tab sorting start
        $(document).ready(function () {
            //GET PENDING COLUMN NAMES
            let th = $('#pendingTbl th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter1 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK PENDING CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter1 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter1 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#pendingTbl td, #pendingTbl th').show();
                    $('.table_column_filter1 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#pendingTbl td, #pendingTbl th').hide();
                    $('.table_column_filter1 .toggles :checkbox').prop('checked', false);
                  }
                  $('#pendingTbl td, #pendingTbl th').toggle(status);
                } else {
                  $('#pendingTbl td:nth-child(' + (th.indexOf(value) + 1) + '), #pendingTbl th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon1").click("on", function(){
            $(".table_column_filter1").toggleClass("open");
        });
        $(document).on('click',function(e){
    $(".table_column_filter1").removeClass("open");
});
//     // pending tab sorting end 


//     // approve tab sorting start
        $(document).ready(function () {
            //GET APPROVE COLUMN NAMES
            let th = $('#approveTbl th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter2 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK APPROVE CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter2 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter2 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#approveTbl td, #approveTbl th').show();
                    $('.table_column_filter2 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#approveTbl td, #approveTbl th').hide();
                    $('.table_column_filter2 .toggles :checkbox').prop('checked', false);
                  }
                  $('#approveTbl td, #approveTbl th').toggle(status);
                } else {
                  $('#approveTbl td:nth-child(' + (th.indexOf(value) + 1) + '), #approveTbl th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon2").click("on", function(){
            $(".table_column_filter2").toggleClass("open");
        });
        $(document).on('click',function(e){
    $(".table_column_filter2").removeClass("open");
});
//     // approve tab sorting end 


// // for pending_jd.php page

//     // all tab sorting start
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#allTbl2 th').map(function () {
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
                if (value == 'all') {
                  if (status){
                    $('#allTbl2 td, #allTbl2 th').show();
                    $('.table_column_filter3 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#allTbl2 td, #allTbl2 th').hide();
                    $('.table_column_filter3 .toggles :checkbox').prop('checked', false);
                  }
                  $('#allTbl2 td, #allTbl2 th').toggle(status);
                } else {
                  $('#allTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #allTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon3").click("on", function(){
            $(".table_column_filter3").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter3").removeClass("open");
        });
//     // all tab sorting end 


//     // pending tab sorting start
        $(document).ready(function () {
            //GET PENDING COLUMN NAMES
            let th = $('#pendingTbl2 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter4 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK PENDING CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter4 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter4 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#pendingTbl2 td, #pendingTbl2 th').show();
                    $('.table_column_filter4 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#pendingTbl2 td, #pendingTbl2 th').hide();
                    $('.table_column_filter4 .toggles :checkbox').prop('checked', false);
                  }
                  $('#pendingTbl2 td, #pendingTbl2 th').toggle(status);
                } else {
                  $('#pendingTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #pendingTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon4").click("on", function(){
            $(".table_column_filter4").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter4").removeClass("open");
        });
//     // pending tab sorting end 


//     // cancel tab sorting start
        $(document).ready(function () {
            //GET CANCEL COLUMN NAMES
            let th = $('#cancelTbl2 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter5 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK CANCEL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter5 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter5 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#cancelTbl2 td, #cancelTbl2 th').show();
                    $('.table_column_filter5 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#cancelTbl2 td, #cancelTbl2 th').hide();
                    $('.table_column_filter5 .toggles :checkbox').prop('checked', false);
                  }
                  $('#cancelTbl2 td, #cancelTbl2 th').toggle(status);
                } else {
                  $('#cancelTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #cancelTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon5").click("on", function(){
            $(".table_column_filter5").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter5").removeClass("open");
        });
//     // cancel tab sorting end 


//     // recheck tab sorting start
        $(document).ready(function () {
            //GET RECHECK COLUMN NAMES
            let th = $('#recheckTbl2 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter6 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK RECHECK CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter6 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter6 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#recheckTbl2 td, #recheckTbl2 th').show();
                    $('.table_column_filter6 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#recheckTbl2 td, #recheckTbl2 th').hide();
                    $('.table_column_filter6 .toggles :checkbox').prop('checked', false);
                  }
                  $('#recheckTbl2 td, #recheckTbl2 th').toggle(status);
                } else {
                  $('#recheckTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #recheckTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon6").click("on", function(){
            $(".table_column_filter6").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter6").removeClass("open");
        });
//     // recheck tab sorting end


// // for all_jd.php page

//     // all tab sorting start
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#allTbl3 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter7 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK ALL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter7 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter7 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#allTbl3 td, #allTbl3 th').show();
                    $('.table_column_filter7 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#allTbl3 td, #allTbl3 th').hide();
                    $('.table_column_filter7 .toggles :checkbox').prop('checked', false);
                  }
                  $('#allTbl3 td, #allTbl3 th').toggle(status);
                } else {
                  $('#allTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #allTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon7").click("on", function(){
            $(".table_column_filter7").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter7").removeClass("open");
        });
//     // all tab sorting end

//     // approve tab sorting start
        $(document).ready(function () {
            //GET APPROVE COLUMN NAMES
            let th = $('#approveTbl3 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter8 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK APPROVE CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter8 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter8 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#approveTbl3 td, #approveTbl3 th').show();
                    $('.table_column_filter8 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#approveTbl3 td, #approveTbl3 th').hide();
                    $('.table_column_filter8 .toggles :checkbox').prop('checked', false);
                  }
                  $('#approveTbl3 td, #approveTbl3 th').toggle(status);
                } else {
                  $('#approveTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #approveTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon8").click("on", function(){
            $(".table_column_filter8").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter8").removeClass("open");
        });
//     // approve tab sorting end

//     // pending tab sorting start
        $(document).ready(function () {
            //GET PENDING COLUMN NAMES
            let th = $('#pendingTbl3 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter9 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK PENDING CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter9 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter9 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                  if (status){
                    $('#pendingTbl3 td, #pendingTbl3 th').show();
                    $('.table_column_filter9 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#pendingTbl3 td, #pendingTbl3 th').hide();
                    $('.table_column_filter9 .toggles :checkbox').prop('checked', false);
                  }
                  $('#pendingTbl3 td, #pendingTbl3 th').toggle(status);
                } else {
                  $('#pendingTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #pendingTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon9").click("on", function(){
            $(".table_column_filter9").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter9").removeClass("open");
        });
//     // pending tab sorting end

//     // cancel tab sorting start
        $(document).ready(function () {
            //GET CANCEL COLUMN NAMES
            let th = $('#cancelTbl3 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter10 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK CANCEL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter10 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter10 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'cancel2') {
                  if (status){
                    $('#cancelTbl3 td, #cancelTbl3 th').show();
                    $('.table_column_filter10 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#cancelTbl3 td, #cancelTbl3 th').hide();
                    $('.table_column_filter10 .toggles :checkbox').prop('checked', false);
                  }
                  $('#cancelTbl3 td, #cancelTbl3 th').toggle(status);
                } else {
                  $('#cancelTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #cancelTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon10").click("on", function(){
            $(".table_column_filter10").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter10").removeClass("open");
        });
//     // cancel tab sorting end 

//     // recheck tab sorting start
        $(document).ready(function () {
            //GET RECHECK COLUMN NAMES
            let th = $('#recheckTbl3 th').map(function () {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter11 .toggles').append(
                $.map(th, function (ele) {
                    return `<label>
                        <input type="checkbox" id="${ele}" value="${ele}">
                        <span>${ele}</span>
                        </label>`;
                }).join('')
            );
            // CHECK RECHECK CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter11 .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter11 .toggles :checkbox');
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'recheck2') {
                  if (status){
                    $('#recheckTbl3 td, #recheckTbl3 th').show();
                    $('.table_column_filter11 .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#recheckTbl3 td, #recheckTbl3 th').hide();
                    $('.table_column_filter11 .toggles :checkbox').prop('checked', false);
                  }
                  $('#recheckTbl3 td, #recheckTbl3 th').toggle(status);
                } else {
                  $('#recheckTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #recheckTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
        $(".table_filtericon11").click("on", function(){
            $(".table_column_filter11").toggleClass("open");
        });
        $(document).on('click',function(e){
            $(".table_column_filter11").removeClass("open");
        });
//     // cancel tab sorting end