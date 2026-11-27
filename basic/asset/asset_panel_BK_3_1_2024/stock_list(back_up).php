<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   ?>
<?php require_once '../../new_header.php';?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<!-- <script>
   $(document).ready(function() { 
   $('#all_request_table').DataTable();
   $('#pending_table').DataTable();
   $('#approve_table').DataTable();
   $('#cancel_table').DataTable();
   $('#recheck_table').DataTable();
   $('#hold_table').DataTable();
   })
</script> -->
<style type="text/css">
   .toggles {
   display: flex;
   flex-direction: column;
   position: absolute;
   background: #efefef;
   min-width: 200px;
   padding: 10px 20px;
   border-radius: 10px;
   right: 0;
   box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
   }
   .dropdown-menu{
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   }   
   #listing_tableID th,
   #listing_tableID td {
   display: none;
   }
   #listing_tableID th.actv,
   #listing_tableID td.actv {
   display: table-cell;
   }
   #listing_tableID thead {
   position: inherit;
   }
   .table-responsive {
   overflow-x: auto!important;
   }
</style>

<div id="page-wrapper">
<section class="top-sec" id="pageContent">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
         <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
               <form method="post" id="excelpdfrm">
                  <input type="hidden" name="action" id="axntype" value="lcreport">
                  <input type="hidden" id="type" name="type" value="">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2" >
                     <ul class="nav nav-tabs" id="tab">
                        
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Stock List View</h4>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                        <a href="add_stock_entry.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                        <!-- <a href="hr_wfh_reconcile_form.php" class="btn btn-primary btn-xs fw-bolder">Reconcile</a> -->
                     </div>
                  </div>
               </form>
            </div>
            <div class="panel-body p-0" id="resultDetails">
               <div class="tab-content">
                  <div class="tab-pane fade active in" id="tab-info-3">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100 table-one tabid" id="pending_table">
                           <thead class="bg-dark">
                              <tr> 
                                 <th>Slno</th>
                                 <th>Asset No</th>
                                 <th>Serial No</th>
                                 <th>Name Of Asset</th>
                                 <th>Category</th>
                                 <th>Sub-Category</th>
                                 <th> Date Of Purchase</th>
                                 <th> Supplier</th>
                                 <th> Invoice No</th>
                                 <th> QTY</th>
                                 <th>Item Sub Type</th>
                                 <th> Current Location</th>
                                 <th> Used By</th>
                                 <th> From Date</th>
                                 <th>Approval Status</th>
                                 <th>Status</th>
                                 <th>Operations</th> 
                               </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php');?>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
   // $("#data_Tbl").dataTable();
    $('.checkAll').change(function() {
         if (this.checked) {
             $('#listing_tableID th, #listing_tableID td').addClass('actv');
             $('.toggles :checkbox').prop('checked', false);
             
         } else {
             $('#listing_tableID th, #listing_tableID td').removeClass('actv');
             $('.toggles :checkbox').prop('checked', true); 
         }
     });
     $(document).ready(function () {
        getPagination(1);
         $('#listing_tableID th, #listing_tableID td').addClass('actv');
         $('.toggles :checkbox').prop('checked', true);
         let $form = $('.toggles');
         function toggleColumn(event) {
             let $checkbox = $(event.target);
             let value = $checkbox.val();
             let $target = $(`.${value}`);
             if ($checkbox.is(':checked')) {
                 $target.addClass('actv');
             } else {
                 $target.removeClass('actv');
                 $('.checkAll:checkbox').prop('checked', false);
             }
         }
         $form.on('change', toggleColumn);
     });
</script>
<script>
   getPagination('#listing_tableID');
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
            //  numbers of pages 
            for (var i = 1; i <= pagenum;) { // for each page append pagination li 
               $('.pagination').append('<li data-page="' + i + '">\
                     <span>' + i++ + '<span class="sr-only">(current)</span></span>\
                   </li>').show();
            } // end for i 
         } // end if row count > max rows
         $('.pagination li:first-child').addClass('active'); // add active class to the first li 
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         showig_rows_count(maxRows, 1, totalRows);
         //SHOWING ROWS NUMBER OUT OF TOTAL DEFAULT
         $('.pagination li').on('click', function (e) {
            e.preventDefault();
            var pageNum = $(this).attr('data-page');
            var trIndex = 0;
            $('.pagination li').removeClass('active');
            $(this).addClass('active');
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
   function FilterkeyWord_all_table() {
      //alert('hi');
      // Count td if you want to search on all table instead of specific column
      var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
      // Declare variables
      var input, filter, table, tr, td, i;
      input = document.getElementById("search_input_all");
      var input_value = document.getElementById("search_input_all").value;
      filter = input.value.toLowerCase();
      if (input_value != '') {
         table = document.getElementById("listing_tableID");
         tr = table.getElementsByTagName("tr");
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
</script>
   <!-- <script>
      // $(document).ready(function() {
      //      $('#all_request_table,#approve_table,#pending_table,#cancel_table,#recheck_table').DataTable({
      //          "aaSorting": []
      //      });
      //  });
      $('#excelbtn').click(function(){
         var tabValue = $('#tabValue').val();
         //alert(tabValue);
         if(tabValue == 1){
            $("#all_request_table").table2excel({
               filename: "Asset_item_list(all)_excel",
               extend: 'csv'
            });
         }else if(tabValue == 3){
            $("#pending_table").table2excel({
               filename: "Asset_item_list(approved)_excel",
               extend: 'csv'
            });
         }else if(tabValue == 5){
            $("#recheck_table").table2excel({
               filename: "Asset_item_list(pending)_excel",
               extend: 'csv'
            });
         }else if(tabValue == 6){
            $("#hold_table").table2excel({
               filename: "Asset_item_list(reject)_excel",
               extend: 'csv'
            });
         }
         });
      function getPagination(intValue) {
         $("#tabValue").val(intValue);
         }
         function downloadexcel_all() {
           var tabValue = $('#tabValue').val();
           //alert(tabValue);
           var alltabId = 1;
            window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/asset_list_excel.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
       }
       function downloadpdf_all() {
           var tabValue = $('#tabValue').val();
           var alltabId = 1;
            window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/asset_list_pdf.php?tabValue=" + tabValue+ "&alltabId=" + 1  );
       }
       function myFunction(intValue = '') {
       if (intValue == '') {
           var intValue = $("#tabValue").val();
       }
       var fromDate    = $("#from_date").val();
       var toDate      = $("#to_date").val();
       var asetname  = $("#asetname").val();
       var subtype   = $('#subtype').val();
       var itemtype  = $('#itemtype').val();
       var usertype  = $('#usertype').val();
       var status    = $('#status ').val();
      
       //$("#tabValue").val(intValue);
       var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&asetname=' + asetname + '&subtype=' + subtype + '&itemtype=' + itemtype + '&usertype=' + usertype + '&status=' + status;
      // alert(itemtype);  
       $.ajax({
           type: "POST",
           url: "asset_list_filter.php",
           //data:dataString,
           data:{intValue:intValue,fromDate:fromDate,toDate:toDate,asetname:asetname,subtype:subtype,itemtype:itemtype,usertype:usertype,status:status},
           success: function(data) {
               //console.log(data);
               $('#resultDetails').html(data);
           }
       });
      }
   </script> -->