<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
       date_default_timezone_set("Asia/Kolkata"); 
      require_once('../../new_header.php');
 ?>  
 <?php
  //FOR COUNTING.....
     $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

     $all= mysqli_query($con, "SELECT w.*,y.`fullname`,x.lname,x.loc_type,o.id AS org_id,o.organisation FROM `hr_employee_service_register` w, `hr_location` x, `mstr_emp` y, `prj_organisation` o WHERE x.`id` = w.`location_id` AND w.`org_nm` = o.`id` AND w.`emp_srvc_reg_update` = '1' AND w.`status` = '1' AND o.`status` = '1' AND o.`id` != 0 AND ((w.`ref_id` = 0 AND w.`emp_name` = y.`id`) OR (w.`ref_id` <> 0 AND y.`mstr_ref_id` = w.`ref_id`))");
     $tot_all = mysqli_num_rows($all);
  ?>
  <?php 
     $sql = mysqli_query($con,"SELECT x.`strated_from`, y.`per_month` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id  ORDER BY `strated_from` DESC LIMIT 1;");
      $res = mysqli_fetch_object($sql);
      $cdate = date("d-m-Y");
      $gt_mnth=date('m', strtotime($cdate));

        if($gt_mnth<=3) {
          $gt_yearzz = date('Y', strtotime($cdate));
          $gt_year=$gt_yearzz-1;
        }else{
          $gt_year=date('Y', strtotime($cdate));  
        }

      $gt_date = $gt_year."-04-01";
      $act_date = date("d-m-Y",strtotime($gt_date));
      $gt_year = date('Y', strtotime($act_date))."<br>";

        if((($gt_year+1)%4) == 0){
          $effectiveDate = strtotime("+365 days", strtotime($act_date));//leap year
        }else if((($gt_year+1)%4) != 0) {
          $effectiveDate = strtotime("+364 days", strtotime($act_date));//not a leap year 
        }
  ?>
  
   <style type="text/css">
        #listing_tableID thead{
          position: sticky;
          top: 0px;
        }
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
      .yranimate {
      background-color: white;
      animation-name: example;
      animation-duration: 2s;
      }
     #tab-info-1 .table-responsive {
        overflow-x: auto;
      }

   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                          <li class="<?php echo ($lo_type == 'all') ? 'active' : ''; ?>">
                              <a href="leave_rpt.php?lo_type=all" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                          </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Leave sheet Report</h5>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                           <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                       <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">YEAR START :</b><b style="font-size:15px;color:#2e6da4;"><?php echo date("d-m-Y", strtotime($act_date));?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">YEAR END :</b><b style="font-size:15px;color:#2e6da4;"><?php echo date("d-m-Y",$effectiveDate);?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">LEAVE PER MONTH :</b><b style="font-size:15px;color:#2e6da4;"><?php echo $res->per_month;?></b>
                                            </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                                          <div class="form-group">
                                             <div class="strtdate"><b style="font-size:12px;">TODAY'S DATE :</b><b style="font-size:15px;color:#2e6da4;"><?php echo date('d-m-Y');?></b>
                                            </div>
                                          </div>
                                       </div>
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
                                                <option value=''>---NAME---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "-".$row1->mstr_ref_id."'>" . $row1->fullname . "</option>";
                                                }
                                                ?>
                                            </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="yearpicker" class="form-control select2" id="EP_ID" onchange="load_data()">
                                                  <option value=''>---EMP ID---</option>
                                                    <?php
                                                    $sql1 = "SELECT employee_id FROM hr_employee_service_register WHERE `employee_id` !='' ORDER BY id DESC";
                                                    $res1 = mysqli_query($con, $sql1);

                                                    while ($row1 = mysqli_fetch_object($res1)) {
                                                        echo "<option value='" . $row1->employee_id . "'>" . $row1->employee_id . "</option>";
                                                    }
                                                    ?>
                                              </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="o_name" id="o_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---ORGANISATION---</option>
                                                <?php
                                                $sql1 = "SELECT id,organisation FROM prj_organisation WHERE `status`='1' AND `id` != 0";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "'>" . $row1->organisation . "</option>";
                                                }
                                                ?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="p_name" id="L_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---LOCATION---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `hr_location` WHERE `app_status`='1' ORDER BY `lname`";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "'>" . $row1->lname . "</option>";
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 pull-right">
                                        <div class="form-group mb-1">
                                              <?php
                                              //in case if start year is april(financial year) else start year is january, else as entered
                                              if (date('m') > 3) {
                                                $year = date('Y')."-".(date('Y') +1);
                                              }
                                              else {
                                                $year = (date('Y')-1)."-".date('Y');
                                              }
                                              // echo "<b>" .$year. "</b>"; // 2015-2016
                                              ?>
                                              <input type="text" id="year" value="<?php echo 'YEAR:'.$year ?>" class="form-control" style="font-weight: bold;" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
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
                                       <div class="col-lg-4 col-md-8 col-sm-6 col-xs-12">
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
                                                <th id="id" class="text-center sorting">Sl.no</th>
                                                <th id="p_by" class="text-center sorting">Name</th>
                                                <th id="e_c" class="text-center sorting">Emp Id</th>
                                                <th id="o_g" class="text-center sorting">Organisation</th>
                                                <th id="l_n" class="text-center sorting">Location</th>
                                                <th id="l_t" class="text-center sorting">Loc type</th>
                                                <th id="j_d" class="text-center sorting">Joining Date</th>
                                                <th id="s_m" class="text-center sorting">Leave Started Month/th>
                                                <th id="l_m" class="text-center sorting">Leave for Months</th>
                                                <th id="p_l" class="text-center sorting"> Previous Year Leave</th>
                                                <th id="c_l" class="text-center sorting">Current Year Leave</th>
                                                <th id="od" class="text-center sorting">OD Leave</th>
                                                <th id="t_d" class="text-center sorting">Total Leave as on Date</th>
                                                <th id="h_l" class="text-center sorting">Halfday Leave</th>
                                                <th id="f_ly" class="text-center sorting">Fullday Leave</th>
                                                <th id="a_o" class="text-center sorting">Additional Off</th>
                                                <th id="tk_l" class="text-center sorting">Leave Taken as on Date</th>
                                                <th id="lv_b" class="text-center sorting">Leave Balance as on Date</th>
                                                <th id="act" class="text-center sorting">Operation</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 

                                            $res= "SELECT w.*,y.`fullname`,x.lname,x.loc_type,o.id AS org_id,o.organisation FROM `hr_employee_service_register` w, `hr_location` x, `mstr_emp` y, `prj_organisation` o WHERE x.`id` = w.`location_id` AND w.`org_nm` = o.`id` AND w.`emp_srvc_reg_update` = '1' AND w.`status` = '1' AND o.`status` = '1' AND o.`id` != 0 AND ((w.`ref_id` = 0 AND w.`emp_name` = y.`id`) OR (w.`ref_id` <> 0 AND y.`mstr_ref_id` = w.`ref_id`))";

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

      function downloadexcel_selected() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var org = $('#o_name').val();
        var ep_id = $('#EP_ID').val();
        var loc_type = $('#LT_name').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_report_excel.php?lo_type="+ lo_type+ "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type + "&org=" + org + "&ep_id=" + ep_id+ "&query=" + query+"&search_input_all=" + search_input_all+"&fromDate=" + fromDate+"&toDate=" + toDate);
      }

      function downloadexcel_all_selected() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var org = $('#o_name').val();
        var ep_id = $('#EP_ID').val();
        var loc_type = $('#LT_name').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_report_all_excel.php?lo_type="+ lo_type+ "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type + "&org=" + org + "&ep_id=" + ep_id+ "&query=" + query+"&search_input_all=" + search_input_all+"&fromDate=" + fromDate+"&toDate=" + toDate);
      }

      function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var org = $('#o_name').val();
        var ep_id = $('#EP_ID').val();
        var loc_type = $('#LT_name').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_report_all_pdf.php?lo_type="+ lo_type+ "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type + "&org=" + org + "&ep_id=" + ep_id+ "&query=" + query+"&search_input_all=" + search_input_all+"&fromDate=" + fromDate+"&toDate=" + toDate);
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
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var org = $('#o_name').val();
        var ep_id = $('#EP_ID').val();
        var loc_type = $('#LT_name').val();
        var pg_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();

        if (Processed_by != '') {
            var aa = Processed_by.split('-');
            var ids = aa[0];
            var ref_ids = aa[1];
            query += " AND ((w.`ref_id` = 0 AND w.`emp_name` = "+ids+") OR (w.`ref_id` <> 0 AND w.`ref_id` = "+ref_ids+"))";

            // query += " AND emp_name ='" + Processed_by + "' ";
        }
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(w.date_of_joining) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (org != '') {
            query += " AND o.id ='" + org + "' ";
        }
        if (ep_id != '') {
            query += " AND employee_id ='" + ep_id + "' ";
        }
        if (lname != '') {
            query += " AND x.id ='" + lname + "' ";
        }
        if (loc_type != '') {
            query += " AND x.loc_type ='" + loc_type + "' ";
        }
        
        if (search_input_all !== '') {

          var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(w.date_of_joining) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }

            if (!is_date) {
               query += " AND (x.`loc_type` LIKE '%" + search_input_all + "%' || x.`lname` LIKE '%" + search_input_all + "%' || w.id LIKE '%" + search_input_all + "%'|| y.`fullname` LIKE '%" + search_input_all + "%'|| employee_id LIKE '%" + search_input_all + "%'|| organisation LIKE '%" + search_input_all + "%')";
            } 
        }

        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#lo_type").val();

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (pg_type != 'my_pending') {
            if (ascsortfield) {
                sortby = " ASC";
                field = ascsortfield;
            } else if (descsortfield) {
                sortby = " DESC";
                field = descsortfield;
            } else {
                sortby = " ORDER BY y.`fullname` ASC";
            }

            if (field == 'p_by') {
                query += " ORDER BY y.`fullname`";
            }
            if (field == 'l_n') {
                query += " ORDER BY x.`lname`";
            }
            if (field == 'l_t') {
                query += " ORDER BY x.`loc_type`";
            }
            if (field == 'j_d') {
                query += " ORDER BY date_of_joining";
            }
            if (field == 'e_c') {
                query += " ORDER BY employee_id";
            }
            if (field == 'o_g') {
                query += " ORDER BY organisation";
            }
            const validFields = ['id', 's_m', 'l_m', 'p_l', 'c_l', 'od', 't_d', 'h_l', 'f_ly', 'a_o', 'tk_l', 'act', 'lv_b'];

            if (validFields.includes(field)) {
                query += " ORDER BY w.`id`";
            }
        } else {
            sortby = "";
        }

        query += sortby;
        

        $.ajax({
            url: "leave_report_pagination.php",
            method: "POST",
            data: {query: query, page: pgNo, limit: limit, pageName: 'lv_report', tab_ID: tab_ID, start: start, pg_type: pg_type},
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function () {
        load_data();
        $('#listing_tableID th').addClass('sorting');
    });
    $('#listing_tableID th').on("click", function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>

   
   






