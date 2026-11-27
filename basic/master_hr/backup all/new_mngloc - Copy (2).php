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
      .side {
        justify-content:end;
      }
      th#act {
          width: 7%;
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

                            $result_all = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` ORDER BY x.`id` DESC");
                            $total_results_all = mysqli_num_rows($result_all);
                            ?>

                            <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                                <a href="new_mngloc.php" onclick="getPagination('1')" aria-expanded="true">All <span class="badge"><?php echo $total_results_all; ?></span></a>
                            </li>

                            <?php
                            $result_approve = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'");
                            $total_results_approve = mysqli_num_rows($result_approve);
                            ?>
                            <li class="<?php echo ($lo_type == 'approve') ? 'active' : ''; ?>">
                                <a href="new_mngloc.php?lo_type=approve" onclick="getPagination('2')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results_approve; ?></span></a>
                            </li>
                            <?php
                            $result_reject = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'");
                            $total_results_reject = mysqli_num_rows($result_reject);
                            ?>
                            <li class="<?php echo ($lo_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="new_mngloc.php?lo_type=Reject" onclick="getPagination('3')" aria-expanded="false">Reject <span class="badge"><?php echo $total_results_reject; ?></span></a>
                            </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Manage Location</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <input type="hidden" id="tabValue" value="" >
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                           <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                           <a href="new_addloc.php" class="btn btn-primary btn-xs fw-bolder">Add Location</a>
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
                                             <select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---PROCESSED BY---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "'>" . $row1->fullname . "</option>";
                                                }
                                                ?>
                                            </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="p_name" id="L_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---LOCATION NAME---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->lname . "'>" . $row1->lname . "</option>";
                                                }
                                                ?>
                                            </select>     
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="p_name" id="LT_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---LOCATION TYPE---</option>
                                                <option value="office">Office</option>
                                                <option value="project">Project</option>
                                            </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="status" class="form-control select2"  id="status" onchange="load_data()">
                                              <option value=''>---STATUS---</option>
                                              <option value="'0','2','4'">Pending</option>
                                              <option value='1'>Approved</option>
                                              <option value='3'>Recheck</option>
                                              <option value='4'>Hold</option>
                                              <option value='6'>Cancel</option>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12">
                                          <div class="pull-right">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="id" class="sorting">Slno</th>
                                                <th id="p_by" class="text-center sorting">Processed By</th>
                                                <th id="L_n" class="text-center sorting">Location Name</th>
                                                <th id="L_t" class="text-center sorting">Location Type</th>
                                                <th id="sta" class="text-center sorting">Status</th>
                                                <th id="C_on" class="text-center sorting">Created On</th>
                                                <th id="stg" class="text-center sorting">Stage</th>
                                                <th id="act"  class="text-center sorting">Action</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 

                                             if (isset($_GET['lo_type']) && $_GET['lo_type'] == 'approve') {

                                                     $res= "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'";

                                                 } elseif ($_GET['lo_type'] == 'Reject') {
                                                      $res= "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'";
                                                 }else{
                                                    $res = "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`"; 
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


            function getPagination(intValue) {
                $("#tabValue").val(intValue);
               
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
            var fromDate = $("#from_date").val();
            var toDate = $("#to_date").val();
            var lname = $('#L_name').val();
            var Processed_by = $('#p_name').val();
            var loc_type = $('#LT_name').val();
            var status = $('#status').val();
           //alert(tabValue);
            window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_excel.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type + "&status=" + status );
      }
      
      
      
      function downloadpdf() {
        var tabValue  = $('#tabValue').val();
        var fromDate   = $("#from_date").val();
        var toDate     = $("#to_date").val();
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();
        //alert(tabValue);
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_hr/new_mngloc_pdf.php?tabValue=" + tabValue+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type + "&status=" + status  );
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
   
 <script>
      function load_data(current, start) {
            // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";

        var fromDate = $("#from_date").val();
        var toDate = $("#to_date").val();
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();

        // var wherecon = "";

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }

        if (Processed_by != '') {
            query += " AND x.created_by ='" + Processed_by + "' ";
        }

        if (lname != '') {
            query += " AND x.lname ='" + lname + "' ";
        }

        if (loc_type != '') {
            query += " AND x.loc_type ='" + loc_type + "' ";
        }
        // if (status != '') {
        //     // query += " AND x.app_status ='" + status + "' ";
        // }
        if (status !== '') {
            query += " AND x.`app_status` IN ("+ status +") ";
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

        var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
               } else{
                 sortby = " ORDER BY x.`id` DESC";
               }
               if(field=='p_by'){
                  query += " ORDER BY x.`created_by`";
               } 
               if(field=='L_n'){
                query += " ORDER BY x.`lname`";
               }
               if(field=='C_on'){
                  query += " ORDER BY x.`created_on`";
               }
               if(field=='L_t'){
                query += " ORDER BY x.`loc_type`";
               }
               if(field=='sta'){
                  query += " ORDER BY x.`app_status`";
               }
               if(field=='stg'){
                  query += " ORDER BY x.`stage`";
               }
               if(field=='id' || field=='act'){
                  query += " ORDER BY x.`id`";
               }

        query += sortby;
      
                $.ajax({
                    url:"get_table_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'lo_details',tab_ID:tab_ID,start:start},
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
            $('#listing_tableID th').addClass('sorting'); 
        });   
        $('#listing_tableID th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#listing_tableID th').removeClass('desc');
                   $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#listing_tableID th').removeClass('desc');
                    $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('desc');

                   
                }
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





