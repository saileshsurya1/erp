// for manpower_recruiter_management.php page satrt

	// for live tab start
		$(function () {
		    $('[data-toggle="tooltip"]').tooltip()
		});
		$(document).ready(function () {
		    //GET ALL COLUMN NAMES
		    let th = $('#dataTbl1 th').map(function () {
		          return $(this).text();
		    }).get();
		    // APPEND COLUMN NAMES TO FILTER
		    $('.table_column_filter_live_tab .toggles').append(
		        $.map(th, function (ele) {
		            return `<label>
		                <input type="checkbox" id="${ele}" value="${ele}">
		                <span>${ele}</span>
		                </label>`;
		        }).join('')
		    );
		    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
		    $('.table_column_filter_live_tab .toggles :checkbox').prop('checked', true);

		    let $form = $('.table_column_filter_live_tab .toggles :checkbox');
		    function toggleColumn(event) {
		        let value = event.target.value;
		        let status = event.target.checked;
		        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
		        if (value == 'all') {
		          if (status){
		            $('#dataTbl1 td, #dataTbl1 th').show();
		            $('.table_column_filter_live_tab .toggles :checkbox').prop('checked', true);
		          } else {
		            $('#dataTbl1 td, #dataTbl1 th').hide();
		            $('.table_column_filter_live_tab .toggles :checkbox').prop('checked', false);
		          }
		          $('#dataTbl1 td, #dataTbl1 th').toggle(status);
		        } else {
		          $('#dataTbl1 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl1 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
		        }
		    }
		    $form.on('change', toggleColumn);
		});
		$(".table_filtericon_live_tab").click("on", function(){
		    $(".table_column_filter_live_tab").toggleClass("open");
		});
	// for live tab end

	// for close tab start
		$(function () {
		    $('[data-toggle="tooltip"]').tooltip()
		});
		$(document).ready(function () {
		    //GET ALL COLUMN NAMES
		    let th = $('#dataTbl2 th').map(function () {
		          return $(this).text();
		    }).get();
		    // APPEND COLUMN NAMES TO FILTER
		    $('.table_column_filter_close_tab .toggles').append(
		        $.map(th, function (ele) {
		            return `<label>
		                <input type="checkbox" id="${ele}" value="${ele}">
		                <span>${ele}</span>
		                </label>`;
		        }).join('')
		    );
		    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
		    $('.table_column_filter_close_tab .toggles :checkbox').prop('checked', true);

		    let $form = $('.table_column_filter_close_tab .toggles :checkbox');
		    function toggleColumn(event) {
		        let value = event.target.value;
		        let status = event.target.checked;
		        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
		        if (value == 'all') {
		          if (status){
		            $('#dataTbl2 td, #dataTbl2 th').show();
		            $('.table_column_filter_close_tab .toggles :checkbox').prop('checked', true);
		          } else {
		            $('#dataTbl2 td, #dataTbl2 th').hide();
		            $('.table_column_filter_close_tab .toggles :checkbox').prop('checked', false);
		          }
		          $('#dataTbl2 td, #dataTbl2 th').toggle(status);
		        } else {
		          $('#dataTbl2 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl2 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
		        }
		    }
		    $form.on('change', toggleColumn);
		});
		$(".table_filtericon_close_tab").click("on", function(){
		    $(".table_column_filter_close_tab").toggleClass("open");
		});
	// for close tab end

	// for assigntome tab start
		$(function () {
		    $('[data-toggle="tooltip"]').tooltip()
		});
		$(document).ready(function () {
		    //GET ALL COLUMN NAMES
		    let th = $('#dataTbl3 th').map(function () {
		          return $(this).text();
		    }).get();
		    // APPEND COLUMN NAMES TO FILTER
		    $('.table_column_filter_assigntome_tab .toggles').append(
		        $.map(th, function (ele) {
		            return `<label>
		                <input type="checkbox" id="${ele}" value="${ele}">
		                <span>${ele}</span>
		                </label>`;
		        }).join('')
		    );
		    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
		    $('.table_column_filter_assigntome_tab .toggles :checkbox').prop('checked', true);

		    let $form = $('.table_column_filter_assigntome_tab .toggles :checkbox');
		    function toggleColumn(event) {
		        let value = event.target.value;
		        let status = event.target.checked;
		        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
		        if (value == 'all') {
		          if (status){
		            $('#dataTbl3 td, #dataTbl3 th').show();
		            $('.table_column_filter_assigntome_tab .toggles :checkbox').prop('checked', true);
		          } else {
		            $('#dataTbl3 td, #dataTbl3 th').hide();
		            $('.table_column_filter_assigntome_tab .toggles :checkbox').prop('checked', false);
		          }
		          $('#dataTbl3 td, #dataTbl3 th').toggle(status);
		        } else {
		          $('#dataTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
		        }
		    }
		    $form.on('change', toggleColumn);
		});
		$(".table_filtericon_assigntome_tab").click("on", function(){
		    $(".table_column_filter_assigntome_tab").toggleClass("open");
		});
	// for assigntome tab end

	// for rechecktome tab start
		$(function () {
		    $('[data-toggle="tooltip"]').tooltip()
		});
		$(document).ready(function () {
		    //GET ALL COLUMN NAMES
		    let th = $('#dataTbl4 th').map(function () {
		          return $(this).text();
		    }).get();
		    // APPEND COLUMN NAMES TO FILTER
		    $('.table_column_filter_rechecktome_tab .toggles').append(
		        $.map(th, function (ele) {
		            return `<label>
		                <input type="checkbox" id="${ele}" value="${ele}">
		                <span>${ele}</span>
		                </label>`;
		        }).join('')
		    );
		    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
		    $('.table_column_filter_rechecktome_tab .toggles :checkbox').prop('checked', true);

		    let $form = $('.table_column_filter_rechecktome_tab .toggles :checkbox');
		    function toggleColumn(event) {
		        let value = event.target.value;
		        let status = event.target.checked;
		        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
		        if (value == 'all') {
		          if (status){
		            $('#dataTbl4 td, #dataTbl4 th').show();
		            $('.table_column_filter_rechecktome_tab .toggles :checkbox').prop('checked', true);
		          } else {
		            $('#dataTbl4 td, #dataTbl4 th').hide();
		            $('.table_column_filter_rechecktome_tab .toggles :checkbox').prop('checked', false);
		          }
		          $('#dataTbl4 td, #dataTbl4 th').toggle(status);
		        } else {
		          $('#dataTbl4 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl4 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
		        }
		    }
		    $form.on('change', toggleColumn);
		});
		$(".table_filtericon_rechecktome_tab").click("on", function(){
		    $(".table_column_filter_rechecktome_tab").toggleClass("open");
		});
	// for rechecktome tab end

	// for holdtome tab start
		$(function () {
		    $('[data-toggle="tooltip"]').tooltip()
		});
		$(document).ready(function () {
		    //GET ALL COLUMN NAMES
		    let th = $('#dataTbl5 th').map(function () {
		          return $(this).text();
		    }).get();
		    // APPEND COLUMN NAMES TO FILTER
		    $('.table_column_filter_holdtome_tab .toggles').append(
		        $.map(th, function (ele) {
		            return `<label>
		                <input type="checkbox" id="${ele}" value="${ele}">
		                <span>${ele}</span>
		                </label>`;
		        }).join('')
		    );
		    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
		    $('.table_column_filter_holdtome_tab .toggles :checkbox').prop('checked', true);

		    let $form = $('.table_column_filter_holdtome_tab .toggles :checkbox');
		    function toggleColumn(event) {
		        let value = event.target.value;
		        let status = event.target.checked;
		        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
		        if (value == 'all') {
		          if (status){
		            $('#dataTbl5 td, #dataTbl5 th').show();
		            $('.table_column_filter_holdtome_tab .toggles :checkbox').prop('checked', true);
		          } else {
		            $('#dataTbl5 td, #dataTbl5 th').hide();
		            $('.table_column_filter_holdtome_tab .toggles :checkbox').prop('checked', false);
		          }
		          $('#dataTbl5 td, #dataTbl5 th').toggle(status);
		        } else {
		          $('#dataTbl5 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl5 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
		        }
		    }
		    $form.on('change', toggleColumn);
		});
		$(".table_filtericon_holdtome_tab").click("on", function(){
		    $(".table_column_filter_holdtome_tab").toggleClass("open");
		});
	// for holdtome tab end

// for manpower_recruiter_management.php page end

// for manage_cancel_assignment.php page start

	// for pending tab start
		$(document).ready(function () {
          //GET ALL COLUMN NAMES
          let th = $('#dataTbl6 th').map(function () {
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
                $('#dataTbl6 td, #dataTbl6 th').show();
                $('.table_column_filter_pending_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl6 td, #dataTbl6 th').hide();
                $('.table_column_filter_pending_tab .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl6 td, #dataTbl6 th').toggle(status);
            } else {
              $('#dataTbl6 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl6 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
          let th = $('#dataTbl7 th').map(function () {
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
                $('#dataTbl7 td, #dataTbl7 th').show();
                $('.table_column_filter_rchk_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl7 td, #dataTbl7 th').hide();
                $('.table_column_filter_rchk_tab .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl7 td, #dataTbl7 th').toggle(status);
            } else {
              $('#dataTbl7 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl7 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
          let th = $('#dataTbl8 th').map(function () {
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
                $('#dataTbl8 td, #dataTbl8 th').show();
                $('.table_column_filter_hold_tab .toggles :checkbox').prop('checked', true);
              } else {
                $('#dataTbl8 td, #dataTbl8 th').hide();
                $('.table_column_filter_hold_tab .toggles :checkbox').prop('checked', false);
              }
              $('#dataTbl8 td, #dataTbl8 th').toggle(status);
            } else {
              $('#dataTbl8 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl8 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
          }
          $form.on('change', toggleColumn);
        });

        $(".table_filtericon_hold_tab").click("on", function(){
            $(".table_column_filter_hold_tab").toggleClass("open");
        });

    // for hold tab end
    
// for manage_cancel_assignment.php page end
