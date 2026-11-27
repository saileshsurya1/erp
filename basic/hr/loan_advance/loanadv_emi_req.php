<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
 ?>  
 <?php
  //FOR COUNTING.....
     $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

     $all= mysqli_query($con, "SELECT SUM(amount_paid) as amount,my_details,update_on FROM `hr_advloan_emi_month_details` WHERE update_on !='0000-00-00 00:00:00' GROUP BY my_details");
     $tot_all = mysqli_num_rows($all);

  ?>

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
      max-height: 287px;
      overflow: auto;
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
     @media (min-width: 320px) and (max-width: 480px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
       .top-sec {
            margin-top: 30%;
        }
      }
      .side {
        display: flex; 
        justify-content: flex-end;
      }
      th#act {
          width: 7%;
      }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 px-2">
                        <ul class="nav nav-tabs" id="tab">
                          <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                              <a href="loan_listing_all_user.php?lo_type=all" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                          </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 text-center"><h4 class="my-1 p-1 ">Loan Advance EMI Request</h4></div>
                     <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                           <a href="emi_request_raise.php" class="btn btn-primary btn-xs fw-bolder">Loan EMI Raise</a>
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
                                             <select name="yearpicker" class="form-control select2" id="LT_name" onchange="load_data()">
                                                  <option value="">---YEAR---</option>
                                                  <script type="text/javascript">
                                                      for (i = 2000; i <= new Date().getFullYear() + 16; i++) {
                                                          $('#LT_name').append($('<option />').val(i).html(i));
                                                      }
                                                  </script>
                                              </select>  
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="status" class="form-control select2" id="status" onchange="load_data()">
                														    <option value=''>---MONTH---</option>
                														    <option value="01">January</option>
                														    <option value="02">February</option>
                														    <option value="03">March</option>
                														    <option value="04">April</option>
                														    <option value="05">May</option>
                														    <option value="06">June</option>
                														    <option value="07">July</option>
                														    <option value="08">August</option>
                														    <option value="09">September</option>
                														    <option value="10">October</option>
                														    <option value="11">November</option>
                														    <option value="12">December</option>
                														</select>

                                          </div>
                                       </div>
                                        <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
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
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-12 col-md-2 col-sm-6 col-xs-12">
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
                                                <th id="id" class="text-center sorting">SL.NO</th>
                                                 <th id="date" class="text-center sorting">DATE</th>
                                                 <th id="year" class="text-center sorting">YEAR</th>
                                                 <th id="month" class="text-center sorting">MONTH</th>
                                                <th id="amount" class="text-center sorting">AMOUNT</th>
                                                <th id="act" class="text-center sorting">ACTION</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 

                             						$res= "SELECT SUM(amount_paid) as amount,my_details,update_on FROM `hr_advloan_emi_month_details` WHERE update_on !='0000-00-00 00:00:00'";   
                                                 
                                            ?> 
                                          </tbody>
                                       </table>
                                    </div>
                                      <div id="rows_count"></div>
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
 <?php require_once('../../new_footer.php'); ?>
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
                  // $(".table_column_filter").removeClass("open");
              });     
  </script>
   <script type="text/javascript">

      function downloadexcel_all_selected() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lo_type = $('#lo_type').val();
        var month = $('#status').val();
        var year = $('#LT_name').val(); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/loan_advance/emi_request_excel.php?lo_type=" + lo_type+ "&fromDate=" + fromDate + "&toDate=" + toDate+ "&query=" + query+ "&month=" + month+ "&year=" + year);
      }

      function downloadpdf() {
         var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lo_type = $('#lo_type').val();
        var month = $('#status').val();
        var year = $('#LT_name').val(); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/loan_advance/emi_request_pdf.php?lo_type=" + lo_type+ "&fromDate=" + fromDate + "&toDate=" + toDate+ "&query=" + query+ "&month=" + month+ "&year=" + year);
      }
     
     $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'DD/MM/YYYY',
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

      function convertDateFormat(inputDate) {
          var dateArray = inputDate.split('/');
          var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
          if (isNaN(formattedDate.getTime())) {
             return '';
          }
          var year = formattedDate.getFullYear();
          var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
          var day = String(formattedDate.getDate()).padStart(2, '0');
          var result = year + '-' + month + '-' + day;
          return result;
        }
   </script>
   
  <script>
       function load_data(current, start) {
        // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var month = $('#status').val();
        var year = $('#LT_name').val();
        var pg_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(update_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (year != '') {
            query += " AND LEFT(my_details, 4) = '" + year + "' ";
        } 
        
        if (month != '') {
             query += " AND RIGHT(my_details, 2) = '" + month + "' ";
        }
        if (search_input_all !== '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(update_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }

           	const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

				if (!is_date && months.includes(search_input_all)) {
				    const key_val = ("0" + (months.indexOf(search_input_all) + 1)).slice(-2);
				    query += "AND RIGHT(my_details, 2) = '" + key_val + "' ";
				}else{
                query += " AND (RIGHT(my_details, 2) LIKE '%" + search_input_all + "%' || LEFT(my_details, 4) LIKE '%" + search_input_all + "%')";
            }
        }

        query += " GROUP BY my_details";
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#lo_type").val();

        var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
              
                if (ascsortfield) {
                    sortby = " ASC";
                    field = ascsortfield;
                } else if (descsortfield) {
                    sortby = " DESC";
                    field = descsortfield;
                } else {
                    sortby = " ORDER BY update_on DESC";
                }

                if (field == 'date') {
                    query += " ORDER BY update_on";
                }
                if (field == 'year') {
                    query += " ORDER BY LEFT(my_details, 4)";
                }
                if (field == 'month') {
                    query += " ORDER BY RIGHT(my_details, 2)";
                }
                  
                if (field == 'id' || field == 'act' || field == 'amount') {
                    query += " ORDER BY id";
                }
              

        query += sortby;
            // alert(query);

                $.ajax({
                    url:"loan_emi_request_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'loan_statement',tab_ID:tab_ID,start:start,pg_type:pg_type},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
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
    function monthDiff(d1, d2) {
        var months;
        months = (d2.getFullYear() - d1.getFullYear()) * 12;
        months -= d1.getMonth();
        months += d2.getMonth();
        return months <= 0 ? 0 : months;
    }

    function cal() {
    d1 = new Date($( "#datepicker1" ).val());
    d2 = new Date($( "#datepicker2").val());
        var months= monthDiff(d1, d2);
        
        var emi= ($( "#l_amount" ).val())/months;
      
         $("#emi").val(emi.toFixed());
         $("#month").val(months);

        
    }
  </script>
   
   






