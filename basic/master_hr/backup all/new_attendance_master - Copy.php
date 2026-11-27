<?php 
      require_once('../auth.php');
      require_once('../config.php');
      include_once('../approvalmatrixfunction.php');
      require_once('../new_header.php');
 ?>
 <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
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
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
      }
      #listing_tableID th.actv,
      #listing_tableID td.actv {
      display: table-cell;
      }
      /**.table_column_filter */
      .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
      }
      .table_column_filter .toggles span {
      font-size: 12px;
      }
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
      @media (min-width: 320px) and (max-width: 767px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
      }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                            <?php
                            $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all'; // Default to 'all' if not set

                            $result_all = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`status` = '1' ORDER BY x.`id` DESC");
                            $total_results_all = mysqli_num_rows($result_all);
                            ?>

                            <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php" onclick="getPagination('1')" aria-expanded="true">All <span class="badge"><?php echo $total_results_all; ?></span></a>
                            </li>

                            <?php
                            $result_approve = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'");
                            $total_results_approve = mysqli_num_rows($result_approve);
                            ?>
                            <li class="<?php echo ($lo_type == 'approve') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php?lo_type=approve" onclick="getPagination('2')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results_approve; ?></span></a>
                            </li>
                            <?php
                            $result_reject = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'");
                            $total_results_reject = mysqli_num_rows($result_reject);
                            ?>
                            <li class="<?php echo ($lo_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php?lo_type=Reject" onclick="getPagination('3')" aria-expanded="false">Reject <span class="badge"><?php echo $total_results_reject; ?></span></a>
                            </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Holiday Master</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <input type="hidden" id="tabValue" value="" >
                           <input type="text" id="loc_id" value="<?php echo $_GET['loc']?>" >
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                           <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                           <a href="holiday_master.php" class="btn btn-primary btn-xs fw-bolder">Add Holidays</a>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... --> 
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name='colname' id="colname" class="form-control select2"  required>
                                                <option value="" >--Select--</option>
                                                <option value="date">Date</option>
                                                <option value="employee">Processed By</option>
                                                <option value="lname">Location Name</option>
                                                <option value="ltype">Location Type</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <span id="search_list">
                                             <input type='text' name='p_name' id="p_name" placeholder='Search on field' autocomplete='off' class="form-control" onkeyup="load_data(this.value)" required>

                                             </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="form-group input-group">
                                             <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                             <span class="input-group-btn">
                                             <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                             </button>
                                             </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                          <div class="mr-3">
                                              <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>

                                             <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                             </span>
                                             <div class="table_column_filter">
                                                <div class="toggles">
                                                   <label>
                                                   <input type="checkbox" value="all" >
                                                   <span>All</span>
                                                   </label>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </form>
                                <div class="form-row">
                                  <span id="lo_list">
                                  </span>   
                                </div>

                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                  
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th class="sorting">Slno</th>
                                                <th class="text-center sorting">Processed By</th>
                                                <th class="text-center sorting">YEAR</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">Created On</th>
                                                <th class="text-center sorting">Stage</th>
                                                <th class="text-center sorting">Action</th>
                                                <th class="text-center sorting">ADDITIONAL<p style="color:green;display:inline;">(*Additional Holiday)</p></th>

                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 
                                                 
                                            
                                                  
                                               if (isset($_GET['lo_type']) && $_GET['lo_type'] == 'approve') {

                                                     $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`office`='$loc_id' AND x.`created_by` = z.`id`"; 
                                                 } elseif ($_GET['lo_type'] == 'Reject') {
                                                      $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`office`='$loc_id' AND x.`created_by` = z.`id`"; 
                                                 }else{
                                                   $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`office`='1' AND x.`created_by` = z.`id`";  
                                                 }

                                            ?> 
                                            
                                          </tbody>
                                       </table>
                                       <div id="rows_count"></div>
                                    </div>
                                 </div>
                                
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../new_footer.php'); ?>
   <script>
              //tooltip mouseover PDF / xsl
              $(function () {
                 $('[data-toggle="tooltip"]').tooltip()
              });
              // Table column filter dynamic 
              $(document).ready(function () {
                //GET ALL COLUMN NAMES
                let th = $('#listing_tableID th').map(function () {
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
                      $('#listing_tableID td, #listing_tableID th').show();
                      $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                      $('#listing_tableID td, #listing_tableID th').hide();
                      $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tableID td, #listing_tableID th').toggle(status);
                  } else {
                    $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
              $(document).ready(function() {
            var loType = getParameterByName('lo_type') || 'all';
            var intValue = getTabValueBySoType(loType);
            
            getPagination(intValue);

            // Other code...

            function getPagination(intValue) {
                $("#tabValue").val(intValue);
                // Additional code related to pagination...
            }

            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            function getTabValueBySoType(loType) {
                switch (loType) {
                    case 'approve':
                        return '2';
                    case 'Reject':
                        return '3';
                    default:
                        return '1'; // Default to 'all'
                }
            }
        });

  </script>
   <script type="text/javascript">

      $('#excelbtn').click(function(){
                    $("#listing_tableID").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "Location_details_excel",
                    });
                });


      
      
      function downloadexcel_selected() {
           var tabValue  = $('#tabValue').val();
           var fromDate   = $("#from_date").val();
           var toDate     = $("#to_date").val();
           var colname   = $('#colname').val();
           var search    = $('#p_name').val();
           //alert(tabValue);
            window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_excel.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&colname=" + colname + "&search=" + search );
      }
      
      
      
      function downloadpdf() {
        var tabValue  = $('#tabValue').val();
        var fromDate   = $("#from_date").val();
        var toDate     = $("#to_date").val();
        var colname   = $('#colname').val();
        var search    = $('#p_name').val();
        //alert(tabValue);
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_pdf.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&colname=" + colname + "&search=" + search );
         console.log(tabValue);
      }
     
      $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'YYYY-MM-DD',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
   </script>
   <script type="text/javascript">
      $("#colname").change(function() {     
         var sub = $(this).val();
         //alert(sub);
         if(sub != "") {
           $.ajax({
             url:"<?php echo SITE_URL; ?>/basic/master_hr/location_column_search.php",
             data:{su_id:sub},
             type:'POST',
             beforeSend: function() {
                  $('#search_list').html('Loading...');
               },
             success:function(response) {
               var resp = $.trim(response);
               $("#search_list").html(resp);
               if(sub=='date'){
               $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
               }
              
             }
           });
         } 
      });
   </script>
  <script>
           function load_data(current, start) {
            // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);


         var loc_id=$("#loc").val();
 alert(loc_id);
        var fromDate = $("#from_date").val();
        var toDate = $("#to_date").val();
        var colname = $('#colname').val();
        var search = $('#p_name').val();
        
        var wherecon = "";

        if (fromDate != '' && toDate != '') {
            wherecon += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (colname == "date" && search != '') {
            wherecon += " AND Date(x.created_on) ='" + search + "' ";
        }

        if (colname == "employee" && search != '') {
            wherecon += " AND x.created_by ='" + search + "' ";
        }

        if (colname == "lname" && search != '') {
            wherecon += " AND x.lname ='" + search + "' ";
        }

        if (colname == "ltype" && search != '') {
            wherecon += " AND x.loc_type ='" + search + "' ";
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

        var orderby = " ORDER BY `lname`";
        var query = "<?php echo $res; ?>";
        query += wherecon;
        // query += orderby;
        // alert(query);
                $.ajax({
                    url:"get_table_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'Holiday',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        //console.log(data);
                        var obj = jQuery.parseJSON(data);
                        $('#all_data').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         } 
        $(document).ready(function(){
            load_data(); 
        });        
   </script>
   
   
  <script>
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

  </script>
<script>
    $(document).ready(function() {
      // alert("zdsgfdsf");
         var loc_id = "value"; 
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_hr/location_name_search.php",
            data: { loc_id: loc_id },
            type: 'POST',
            beforeSend: function() {
                $('#lo_list').html('Loading...');
            },
            success: function(response) {
                var resp = $.trim(response);
                $("#lo_list").html(resp);
            }
        });
    });
</script>













<!-- /////////////////////////////////17-01-2024 ///////////////////////// -->















<?php 
      require_once('../auth.php');
      require_once('../config.php');
      include_once('../approvalmatrixfunction.php');
      require_once('../new_header.php');
 ?>
 <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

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
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
      }
      #listing_tableID th.actv,
      #listing_tableID td.actv {
      display: table-cell;
      }
      /**.table_column_filter */
      .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
      }
      .table_column_filter .toggles span {
      font-size: 12px;
      }
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
    
      @media (min-width: 320px) and (max-width: 767px){
          #listing_tableID thead{
          position: sticky;
          top: 0px;
          z-index: 999;
          background: #f9f9f9;
          }
      }
  </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                            <?php
                            $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all'; // Default to 'all' if not set

                            $result_all = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`status` = '1' ORDER BY x.`id` DESC");
                            $total_results_all = mysqli_num_rows($result_all);
                            ?>

                            <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php" onclick="getPagination('1')" aria-expanded="true">All <span class="badge"><?php echo $total_results_all; ?></span></a>
                            </li>

                            <?php
                            $result_approve = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'");
                            $total_results_approve = mysqli_num_rows($result_approve);
                            ?>
                            <li class="<?php echo ($lo_type == 'approve') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php?lo_type=approve" onclick="getPagination('2')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results_approve; ?></span></a>
                            </li>
                            <?php
                            $result_reject = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'");
                            $total_results_reject = mysqli_num_rows($result_reject);
                            ?>
                            <li class="<?php echo ($lo_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="new_attendance_master.php?lo_type=Reject" onclick="getPagination('3')" aria-expanded="false">Reject <span class="badge"><?php echo $total_results_reject; ?></span></a>
                            </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Holiday Master</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <input type="hidden" id="tabValue" value="" >
                           <input type="text" id="loc_id" value="<?php echo $_GET['loc']?>" >
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                           <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                           <a href="holiday_master.php" class="btn btn-primary btn-xs fw-bolder">Add Holidays</a>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... --> 
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name='colname' id="colname" class="form-control select2"  required>
                                                <option value="" >--Select--</option>
                                                <option value="date">Date</option>
                                                <option value="employee">Processed By</option>
                                                <option value="lname">Location Name</option>
                                                <option value="ltype">Location Type</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <span id="search_list">
                                             <input type='text' name='p_name' id="p_name" placeholder='Search on field' autocomplete='off' class="form-control" onkeyup="load_data(this.value)" required>

                                             </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="form-group input-group">
                                             <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                             <span class="input-group-btn">
                                             <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                             </button>
                                             </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                          <div class="mr-3">
                                              <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>

                                             <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                             </span>
                                             <div class="table_column_filter">
                                                <div class="toggles">
                                                   <label>
                                                   <input type="checkbox" value="all" >
                                                   <span>All</span>
                                                   </label>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </form>
                                <div class="form-row">
                                  <span id="lo_list">
                                  </span>   
                                </div>

                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                  
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th class="sorting">Slno</th>
                                                <th class="text-center sorting">Processed By</th>
                                                <th class="text-center sorting">YEAR</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">Created On</th>
                                                <th class="text-center sorting">Stage</th>
                                                <th class="text-center sorting">Action</th>
                                                <th class="text-center sorting">ADDITIONAL<p style="color:green;display:inline;">(*Additional Holiday)</p></th>

                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 
                                                 
                                            
                                                  
                                               if (isset($_GET['lo_type']) && $_GET['lo_type'] == 'approve') {

                                                     $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`office`='$loc_id' AND x.`created_by` = z.`id`"; 
                                                 } elseif ($_GET['lo_type'] == 'Reject') {
                                                      $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`office`='$loc_id' AND x.`created_by` = z.`id`"; 
                                                 }else{
                                                   $res = "SELECT x.*, z.`fullname` FROM `hr_holidays` x,`mstr_emp` z WHERE x.`created_by` = z.`id`";  
                                                 }

                                            ?> 
                                            
                                          </tbody>
                                       </table>
                                       <div id="rows_count"></div>
                                    </div>
                                 </div>
                                
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../new_footer.php'); ?>

<!--  <script>
    var buttons = document.querySelectorAll('.button-pill');

    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
          
            this.classList.toggle('active');
            buttons.forEach(function(btn) {
                if (btn !== button) {
                    btn.classList.remove('active');
                }
            });
        });
    });
</script> -->
   <script>
              //tooltip mouseover PDF / xsl
              $(function () {
                 $('[data-toggle="tooltip"]').tooltip()
              });
              // Table column filter dynamic 
              $(document).ready(function () {
                //GET ALL COLUMN NAMES
                let th = $('#listing_tableID th').map(function () {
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
                      $('#listing_tableID td, #listing_tableID th').show();
                      $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                      $('#listing_tableID td, #listing_tableID th').hide();
                      $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tableID td, #listing_tableID th').toggle(status);
                  } else {
                    $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
              $(document).ready(function() {
            var loType = getParameterByName('lo_type') || 'all';
            var intValue = getTabValueBySoType(loType);
            
            getPagination(intValue);

            // Other code...

            function getPagination(intValue) {
                $("#tabValue").val(intValue);
                // Additional code related to pagination...
            }

            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            function getTabValueBySoType(loType) {
                switch (loType) {
                    case 'approve':
                        return '2';
                    case 'Reject':
                        return '3';
                    default:
                        return '1'; // Default to 'all'
                }
            }
        });

  </script>
   <script type="text/javascript">

      $('#excelbtn').click(function(){
          $("#listing_tableID").table2excel({
              exclude: ".oprtn",
              name: "Data",
              filename: "Location_details_excel",
          });
      });

      function downloadexcel_selected() {
           var tabValue  = $('#tabValue').val();
           var fromDate   = $("#from_date").val();
           var toDate     = $("#to_date").val();
           var colname   = $('#colname').val();
           var search    = $('#p_name').val();
           //alert(tabValue);
            window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_excel.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&colname=" + colname + "&search=" + search );
      }
      
      
      
      function downloadpdf() {
        var tabValue  = $('#tabValue').val();
        var fromDate   = $("#from_date").val();
        var toDate     = $("#to_date").val();
        var colname   = $('#colname').val();
        var search    = $('#p_name').val();
        //alert(tabValue);
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_pdf.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&colname=" + colname + "&search=" + search );
         console.log(tabValue);
      }
     
      $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'YYYY-MM-DD',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
   </script>
   <script type="text/javascript">
      $("#colname").change(function() {     
         var sub = $(this).val();
         //alert(sub);
         if(sub != "") {
           $.ajax({
             url:"<?php echo SITE_URL; ?>/basic/master_hr/location_column_search.php",
             data:{su_id:sub},
             type:'POST',
             beforeSend: function() {
                  $('#search_list').html('Loading...');
               },
             success:function(response) {
               var resp = $.trim(response);
               $("#search_list").html(resp);
               if(sub=='date'){
               $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
               }
              
             }
           });
         } 
      });
   </script>
  <script>
           function load_data(current, start , locId) {
            // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);


         // var loc_id=$(".loc").val();
        var loc_id = locId;
         // alert(loc_id);
        var fromDate = $("#from_date").val();
        var toDate = $("#to_date").val();
        var colname = $('#colname').val();
        var search = $('#p_name').val();
  
        var wherecon = "";

        if (loc_id != '' || loc_id == 0) {
            wherecon += " AND x.`office`='" + loc_id + "' ";
        }
        if (fromDate != '' && toDate != '') {
            wherecon += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (colname == "date" && search != '') {
            wherecon += " AND Date(x.created_on) ='" + search + "' ";
        }

        if (colname == "employee" && search != '') {
            wherecon += " AND x.created_by ='" + search + "' ";
        }

        if (colname == "lname" && search != '') {
            wherecon += " AND x.lname ='" + search + "' ";
        }

        if (colname == "ltype" && search != '') {
            wherecon += " AND x.loc_type ='" + search + "' ";
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

        var orderby = " ORDER BY `lname`";
        var query = "<?php echo $res; ?>";
        query += wherecon;
        // query += orderby;
          // alert(query);
                $.ajax({
                    url:"get_table_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'Holiday',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        //console.log(data);
                        var obj = jQuery.parseJSON(data);
                        $('#all_data').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         } 
        $(document).ready(function(){
              load_data();

              $(document).on('click', '.button-pill', function() {
                  var locId = $(this).data('loc-id');
                  load_data(0, undefined, locId);  
                  $(this).toggleClass('active');
                  $('.button-pill').not(this).removeClass('active');
              });

              // Trigger the click event on the first button
              $('.button-pill:first-child').trigger('click');
          });
      
   </script>
   
   
  <script>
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

  </script>

<script>
    $(document).ready(function() {
      // alert("zdsgfdsf");
         var loc_id = "value"; 
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_hr/location_name_search.php",
            data: { loc_id: loc_id },
            type: 'POST',
            beforeSend: function() {
                $('#lo_list').html('Loading...');
            },
            success: function(response) {
                var resp = $.trim(response);
                $("#lo_list").html(resp);
            }
        });
    });
</script>


              
            





              
            




