// New Listing page table pagination Date-12/05/23
getPagination('#listing_tableID');
$('#maxRows').trigger('change');
function getPagination(table) {
   $('#maxRows').on('change', function () {
      $('.pagination').html(''); // reset pagination div
      var trnum = 0; // reset tr counter 
      var maxRows = parseInt($(this).val()); // get Max Rows from select option

      var totalRows = $(table + ' tbody tr').length; // numbers of rows 
      $(table + ' tr:gt(0)').each(function () { // each TR in  table and not the header
         trnum++; // Start Counter 
         if (trnum > maxRows) { // if tr number gt maxRows
            $(this).hide(); // fade it out 
         }
         if (trnum <= maxRows) {
            $(this).show();
         } // else fade in Important in case if it ..
      }); //  was fade out to fade it in 
      if (totalRows > maxRows) { // if tr total rows gt max rows option
         var pagenum = Math.ceil(totalRows / maxRows); // ceil total(rows/maxrows) to get ..
             
         // add previous and next btn
         //$('.pagination').append('<li data-page="prev" class="page-item">\<span class="page-link prev"> Previous</span>\</li>').show();
         //  numbers of pages 
         for (var i = 1; i <= pagenum;) { // for each page append pagination li 
            $('.pagination1').append('<li class="numeric" data-page="' + i + '">\
                  <span>' + i++ + '<span class="sr-only">(current)</span></span>\
                </li>').hide();
         } // end for i 
         // add last and first btn
         //$('.pagination').append('<li data-page="next" class="page-item">\<span class="page-link next"> Next</span>\</li>').show();
       let page = parseInt($('.pagination1 li.active').attr('data-page'));
       
      
       if (!page) { page = 1;  }               // If no page var is given, default to 1.
       var prev = page - 1;                          // Previous page is page - 1 
       var first_number = prev + 1;                    // Mid Portion 
         var showing_limit = first_number + 2;           // Pagination 
       var next = showing_limit + 1;               // Next page is page + 1
         var lastpage = pagenum;      // Lastpage is = total pages / items per page, rounded up.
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
      } // end if row count > max rows
      //$('.pagination li:nth-child(2)').addClass('active'); // add active class to the first li 
      //$('.pagination .prev').addClass('disabled'); // disable prev btn
      //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
      showig_rows_count(maxRows, 1, totalRows);
      //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
      $('.pagination li.numeric').on('click', function (e) {
         e.preventDefault();
         let pageNum = $(this).attr('data-page');
         let trIndex = 0;
       $('.pagination1 li').removeClass('active');
         $('.pagination li').removeClass('active');
       
       $('.pagination1 [data-page="' + pageNum + '"]').addClass('active');
         $(this).addClass('active');
       getPagination('#listing_tableID');
       $('#maxRows').trigger('change');
         //SHOWING ROWS NUMBER OUT OF TOTAL
         showig_rows_count(maxRows, pageNum, totalRows);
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
         showig_rows_count(maxRows, pageNum, totalRows);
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
         showig_rows_count(maxRows, pageNum, totalRows);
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
function showig_rows_count(maxRows, pageNum, totalRows) {
   //Default rows showing
   var end_index = maxRows * pageNum;
   var start_index = ((maxRows * pageNum) - maxRows) + parseFloat(1);
   var string = 'Showing ' + start_index + ' to ' + end_index + ' of ' + totalRows + ' entries';
   $('.rows_count').html(string);
}

// All Table search script
function FilterkeyWord_all_table() {
   // Count td if you want to search on all table instead of specific column
   var count = $('table').children('tbody').children('tr:first-child').children('td').length;
   // Declare variables
   var input, filter, table, tr, td, i;
   input = document.getElementById("search_input_all");
   var input_value = document.getElementById("search_input_all").value;
   filter = input.value.toLowerCase();
   if (input_value != '') {
      var table = document.getElementById("listing_tableID");
      var tr = table.getElementsByTagName("tr");
      // Loop through all table rows, and hide those who don't match the search query
      for (i = 1; i < tr.length; i++) {
         var flag = 0;
         for (j = 0; j < count; j++) {
            td = tr[i].getElementsByTagName("td")[j];
            if (td) {
               var td_text = td.innerHTML;
               if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                  //var td_text = td.innerHTML;  
                  //td.innerHTML = 'shaban';
                  flag = 1;
               } else {
                  //DO NOTHING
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

// Sorting data
$('.sorting').click(function () {
   var table = $(this).parents('table').eq(0)
   console.log(table);
   var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
   this.asc = !this.asc
   if (!this.asc) {
      rows = rows.reverse()
   }
   for (var i = 0; i < rows.length; i++) {
      table.append(rows[i])
   }
})
function comparer(index) {
   return function (a, b) {
      var valA = getCellValue(a, index), valB = getCellValue(b, index)
      return $.isNumeric(valA) && $.isNumeric(valB) ?
         valA - valB : valA.localeCompare(valB)
   }
}
function getCellValue(row, index) {
   return $(row).children('td').eq(index).html()
}


//End New Listing page table pagination Date-12/05/23