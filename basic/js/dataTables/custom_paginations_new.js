
// //======================================================================================
// # Module Name: Finance Module
// # Page Name: listing and sorting in script for finance module supplier
// # About Page: This page is used for PFR reports.
// # Creation By: Sreedhar Panigrahi
// # Creation Date: 6-10-2023
// # Modification By: Sreedhar Panigrahi
// # Modification Date: 
// # Linked Page(s): 
// # Database Tables: 
// //======================================================================================
$(document).ready(function() {  // on 1st time page load it will autmatically find the table id of 1st tab 
   var initialTable = $('table').first(); // Change this selector to match your specific table
    var initialTableId = initialTable.attr('id');
    //alert(initialTableId)
    getPagination_sree('#' + initialTableId);
    $('#maxRows').trigger('change');
});
function getPagination_sree(table) {
   $('#maxRows').on('change', function () {
      $('.pagination').html(''); 
      var trnum = 0; 
      var maxRows = parseInt($(this).val()); 

      var totalRows = $(table + ' tbody tr').length; // numbers of rows 
      $(table + ' tr:gt(0)').each(function () { 
         trnum++; // Start Counter 
         if (trnum > maxRows) { // if tr number gt maxRows
            $(this).hide(); // fade it out 
         }
         if (trnum <= maxRows) {
            $(this).show();
         } 
      }); 
      
      //$('.pagination').append('<li class="numeric first" data-page="1">\<span class="page-link">First</span>\</li>').show();
      if (totalRows > maxRows) { 
         var pagenum = Math.ceil(totalRows / maxRows); 
             
         for (var i = 1; i <= pagenum;) { // for each page append pagination li 
            $('.pagination1').append('<li class="numeric" data-page="' + i + '">\
                  <span>' + i++ + '<span class="sr-only">(current)</span></span>\
                </li>').hide();
         } 

       let page = parseInt($('.pagination1 li.active').attr('data-page'));
       if (!page) { page = 1;  }               
       var prev = page - 1;                         
       var first_number = prev + 1;                    
         var showing_limit = first_number + 2;           
       var next = showing_limit + 1;               
         var lastpage = pagenum;      
       var last_number = lastpage - 2;
        
      if(lastpage>1)
         {
         // Previous button
            if (page > 1)
            { 
               
               $('.pagination').append('<li data-page="'+prev+'" class="numeric">\<span class="page-link">« Previous</span>\</li>').show();
            }
            else
             {             
               
               $('.pagination').append('<li class="page-item disabled">\<span class="page-link">« Previous</span>\</li>').show();
             }
             
            if (page > last_number && last_number != 0)
            {
                 for(var i = last_number; i <= pagenum; i++)
               { 
               
                  $('.pagination').append('<li class="numeric" data-page="' + i + '">\
                    <span>' + i + '<span class="sr-only">(current)</span></span>\
                  </li>');
               }
            }
            else
              {  if(showing_limit < pagenum){ var g = showing_limit;} else{var g = pagenum;}
                   for(var i = first_number; i <= g; i++)
                    {
                     
                     $('.pagination').append('<li class="numeric" data-page="' + i + '">\
                       <span>' + i + '<span class="sr-only">(current)</span></span>\
                     </li>');
                 }
              }
        // Next button
        if (page < last_number)
        {            
         $('.pagination').append('<li class="numeric" data-page="'+next+'">\<span class="page-link">Next »</span>\</li>').show();
         
        }
        else
        {            
         $('.pagination').append('<li class="page-item disabled">\<span class="page-link">Next »</span>\</li>').show();
         
        }
    }
      $('.pagination [data-page="' + page + '"]').addClass('active'); 
      } 
     // $('.pagination').append('<li class="numeric last" data-page="' + pagenum + '">\<span class="page-link">Last</span>\</li>').show();
      showig_rows_count_sree(maxRows, 1, totalRows);
    
      $('.pagination li.numeric').on('click', function (e) {
         e.preventDefault();
         let pageNum = $(this).attr('data-page');
         let trIndex = 0;
       $('.pagination1 li').removeClass('active');
         $('.pagination li').removeClass('active');
       
       $('.pagination1 [data-page="' + pageNum + '"]').addClass('active');
         $(this).addClass('active');

       getPagination_sree(table);
       
       $('#maxRows').trigger('change');
         //SHOWING ROWS NUMBER OUT OF TOTAL
         showig_rows_count_sree(maxRows, pageNum, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL
         $(table + ' tr:gt(0)').each(function () { // each tr in table not the header
            trIndex++; // tr index counter 
            // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
            if (trIndex > (maxRows * pageNum) || trIndex <= ((maxRows * pageNum) - maxRows)) {
               $(this).hide();
            } else {
               $(this).show();
            } //else fade in 
         }); // end of for each tr in table
      });

      $('.pagination .prev').on('click', function (e) {
         e.preventDefault();
         let pageNum = parseInt($('.pagination li.active').attr('data-page'));       
         let trIndex = 0;
         if (pageNum <= 1) {
            pageNum = 1;
         } else {
            pageNum--;
         }
         $('.pagination li').removeClass('active');       
         $('.pagination [data-page="' + pageNum + '"]').addClass('active');
       
         //SHOWING ROWS NUMBER OUT OF TOTAL
         showig_rows_count_sree(maxRows, pageNum, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL
         $(table + ' tr:gt(0)').each(function () { // each tr in table not the header
            trIndex++; // tr index counter 
            // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
            if (trIndex > (maxRows * pageNum) || trIndex <= ((maxRows * pageNum) - maxRows)) {
               $(this).hide();
            } else {
               $(this).show();
            } //else fade in 
         }); // end of for each tr in table
      });
      $('.pagination .next').on('click', function (e) {
         e.preventDefault();
         let pageNum = parseInt($('.pagination li.active').attr('data-page'));       
         let trIndex = 0;
         if (pageNum >= pagenum) {
            pageNum = pagenum;
         } else {
            pageNum++;
         }      
         $('.pagination li').removeClass('active');       
         $('.pagination [data-page="' + pageNum + '"]').addClass('active');       
       
         //SHOWING ROWS NUMBER OUT OF TOTAL
         showig_rows_count_sree(maxRows, pageNum, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL
         $(table + ' tr:gt(0)').each(function () { // each tr in table not the header
            trIndex++; // tr index counter 
            // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
            if (trIndex > (maxRows * pageNum) || trIndex <= ((maxRows * pageNum) - maxRows)) {
               $(this).hide();
            } else {
               $(this).show();
            } //else fade in 
         }); // end of for each tr in table
      });
   });
}

//ROWS SHOWING FUNCTION
function showig_rows_count_sree(maxRows, pageNum, totalRows) {
   //Default rows showing
   var end_index = maxRows * pageNum;
   var start_index = ((maxRows * pageNum) - maxRows) + parseFloat(1);
   var string = 'Showing ' + start_index + ' to ' + end_index + ' of ' + totalRows + ' entries';
   $('.rows_count').html(string);
}

// All Table search script
function FilterkeyWord_all_table_sree(tablid,surchid) {
   var count = $('table').children('tbody').children('tr:first-child').children('td').length;
   var input, filter, table, tr, td, i;
   input = document.getElementById(surchid);
   var input_value = document.getElementById(surchid).value;
   filter = input.value.toLowerCase();
   if (input_value != '') {
      var table = document.getElementById(tablid);
      var tr = table.getElementsByTagName("tr");
      for (i = 1; i < tr.length; i++) {
         var flag = 0;
         for (j = 0; j < count; j++) {
            td = tr[i].getElementsByTagName("td")[j];
            if (td) {
               var td_text = td.innerHTML;
               if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                  flag = 1;
               } else {
               }
            }
         }
         if (flag == 1) {
            tr[i].style.display = "";

         } else {
            tr[i].style.display = "none";
         }
      }
     
   } else {
      //RESET TABLE
      $('#maxRows').trigger('change');
   }
   
}


// Sreedhar changed form the below part for sorting the data.. 
function getCellValue(row, index) {
   return $(row).find('td').eq(index).text();
}
var sortingOrder = [];
   $(document).ready(function () {
      $('th.sorting').click(function () {
          var table = $(this).closest('table');
          var tableId = table.attr('id');
         //  alert(tableId);
          var columnIndex = $(this).index();
          var sortOrder = $(this).data('sort-order') || 'asc';
          // Toggle sorting order by sreedhar
          if (sortOrder === 'asc') {
              $(this).data('sort-order', 'desc');
          } else {
              $(this).data('sort-order', 'asc');
          }
          var rows = table.find('tbody tr').toArray();
          rows.sort(function (a, b) {
              var keyA = getCellValue(a, columnIndex);
              var keyB = getCellValue(b, columnIndex);

              if ($.isNumeric(keyA) && $.isNumeric(keyB)) {
                  return sortOrder === 'asc' ? keyA - keyB : keyB - keyA;
              } else {
                  return sortOrder === 'asc' ? keyA.localeCompare(keyB) : keyB.localeCompare(keyA);
              }
          });
          table.find('tbody').empty();
          // Append sorted rows
          for (var i = 0; i < rows.length; i++) {
              table.find('tbody').append(rows[i]);
          }
          var maxRows = parseInt($('#maxRows').val());
          var totalRows = table.find('tbody tr').length;
          $('.pagination1 li').removeClass('active');
          $('.pagination1 [data-page="1"]').addClass('active');
          showig_rows_count_sree(maxRows, 1, totalRows);
          table.find('tbody tr').hide();
          table.find('tbody tr:lt(' + maxRows + ')').show();
          getPagination_sree('#'+tableId);
          $('#maxRows').trigger('change');
          table.scrollTop(0);
      });
  });