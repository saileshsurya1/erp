<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   error_reporting(E_ERROR | E_PARSE);
   require_once('../../new_header.php');
?>
<?php
  $LastMonth = date('n') - 1;
  $currentYear = date('Y');
  if ($LastMonth == 0) {
      $LastMonth = 12;
  }
  $LastMonth = str_pad($LastMonth, 2, '0', STR_PAD_LEFT);
?>
<title>Manual Punching Report</title>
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
    <section class="top-sec animatePageIn" id="pageContent">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
          <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
              <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>   
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <h5 class="fw-bolder m-0 pt-1 text-center">Top Manual Puncher's Report</h5>
                      <marquee><p class="mb-0 text-danger">Top Manual Puncher's Report</p></marquee>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right mr-1">
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexl_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>                           
                    </div>
                  </div>
              </div>
              <div class="panel-body p-0">
                <div class="tab-content">
                  <div class="tab-pane fade active in" id="listing_reqtab">
                    <div class="panel-heading">
                      <div class="row">
                       <form class="" name="search" method="get" action="">
                          <div class="form-row">
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1 slt_field">
                                <select name="yearpicker" class="form-control select2" id="yearpicker" onchange="load_data()">
                                  <option value="">--SELECT YEAR--</option>
                                  <script type="text/javascript">
                                      for (i = new Date().getFullYear(); i > 2000; i--) {
                                          var selected = '';
                                          if (i === <?php echo $currentYear; ?>) { selected = "selected" }
                                          document.write('<option ' + selected + ' value="' + i + '">' + i + '</option>');
                                      }
                                  </script>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1 slt_field">
                                <select name="monthpicker" class="form-control select2" id="monthpicker" onchange="load_data()">
                                  <option value="">--SELECT MONTH--</option>
                                  <option value="01" <?php if($LastMonth == '01') { echo "selected"; } ?>>January</option>
                                  <option value="02" <?php if($LastMonth == '02') { echo "selected"; } ?>>February</option>
                                  <option value="03" <?php if($LastMonth == '03') { echo "selected"; } ?>>March</option>
                                  <option value="04" <?php if($LastMonth == '04') { echo "selected"; } ?>>April</option>
                                  <option value="05" <?php if($LastMonth == '05') { echo "selected"; } ?>>May</option>
                                  <option value="06" <?php if($LastMonth == '06') { echo "selected"; } ?>>June</option>
                                  <option value="07" <?php if($LastMonth == '07') { echo "selected"; } ?>>July</option>
                                  <option value="08" <?php if($LastMonth == '08') { echo "selected"; } ?>>August</option>
                                  <option value="09" <?php if($LastMonth == '09') { echo "selected"; } ?>>September</option>
                                  <option value="10" <?php if($LastMonth == '10') { echo "selected"; } ?>>October</option>
                                  <option value="11" <?php if($LastMonth == '11') { echo "selected"; } ?>>November</option>
                                  <option value="12" <?php if($LastMonth == '12') { echo "selected"; } ?>>December</option>    
                                </select>
                              </div>
                            </div>
                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group mb-1">
                                  <select name="emp_name" class="form-control select2" id="emp_name" onchange="load_data('',0)">
                                    <option value="" selected="selected">--SELECT EMPLOYEE--</option>
                                    <?php 
                                        $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                        while($fetchemprs = mysqli_fetch_object($fetchemp)) { 
                                    ?>
                                    <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                    <?php } ?>
                                  </select>
                               </div>
                             </div>
                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">
                                  <select name="dept" class="form-control select2" id="dept" onchange="load_data('',0)">
                                      <option value="" selected="selected">--SELECT DEPARTMENT--</option>
                                      <?php 
                                          $fetchdept = mysqli_query($con,"SELECT `id`,`dept_name` FROM `hr_department` WHERE `status`='1' "); 
                                          while($fetchdeptrs = mysqli_fetch_object($fetchdept)) { 
                                      ?>
                                      <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->dept_name; ?></option>   
                                      <?php } ?>
                                  </select>
                                </div>
                             </div>
                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group mb-1">
                                 <select name="dept_head" class="form-control select2" id="dept_head" onchange="load_data('',0)">
                                    <option value="" selected="selected">--SELECT DEPARTMENT HEAD--</option>
                                    <?php 
                                        $fetchdept_name = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                        while($fetchdept_namers = mysqli_fetch_object($fetchdept_name)) {
                                    ?>
                                    <option value="<?php echo $fetchdept_namers->id; ?>" ><?php echo $fetchdept_namers->fullname; ?></option>
                                          
                                    <?php } ?>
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
                                   <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                      <option value="10">10</option>
                                      <option value="25">25</option>
                                      <option value="50">50</option>
                                      <option value="100">100</option>
                                      <option value="200">200</option>
                                      <option value="5000">Show ALL Rows</option>
                                   </select>
                                </div>
                             </div>
                             <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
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
                      <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="tab-info-1">
                              <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                    <thead class="bg-dark">
                                      <tr>
                                        <th id="id" class="sorting">SL NO</th>
                                        <th id="year" class="text-center sorting">MONTH/YEAR</th>
                                        <th id="name" class="text-center sorting">NAME</th>
                                        <th id="dep" class="text-center sorting">DEPARTMENT</th>
                                        <th id="d_h" class="text-center sorting">DEPARTMENT HEAD</th>
                                        <th id="in_time" class="text-center sorting">NO OF IN TIMES</th>
                                        <th id="ot_time" class="text-center sorting">NO OF OUT TIMES</th>
                                        <th id="all_time" class="text-center sorting">NO OF TIMES</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <?php                                     
                                        $mnth = date('m');
                                        $yr = date('Y');

                                        $res = "SELECT a.* FROM (SELECT x.*,y.`fullname`,d.`fullname` as dh_name, z.`dept_name`, k.dept_head, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE in_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) as intmecunt, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE out_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) as outmecunt FROM `hr_attendance_mstr` x, `mstr_emp` y, `mstr_emp` d, `hr_department` z, `hr_employee_service_register` k WHERE x.`mstr_emp_id`= y.`id` AND k.`dept_head`= d.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`= k.`id` AND (`in_status`='2' OR `out_status`='2') ";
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
          </div>
        </div>
      </div>
    </section>
</div>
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
  //Pdfdownload....
    function downloadpdf_all() {
      var query = "<?php echo $res; ?>";
      var pg_type ="all";
      var emp_name = $('#emp_name').val();
      var dept = $('#dept').val();
      var dept_head = $('#dept_head').val();
      var year = $('#yearpicker').val();
      var month = $('#monthpicker').val();
      var search_input_all = $('#search_input_all').val().trim();
      window.location.replace("<?php echo SITE_URL; ?>/basic/hr/top_punchers/download_topmanualpunch_pdf.php?query=" + query+ "&emp_name=" +emp_name+ "&dept=" +dept+ "&dept_head=" +dept_head + "&year=" +year+ "&month=" +month+ "&search_input_all=" +search_input_all);
    }
    //Excel download...
    function downloadexl_all() {
      var query = "<?php echo $res; ?>";
      var pg_type ="all";
      var emp_name = $('#emp_name').val();
      var dept = $('#dept').val();
      var dept_head = $('#dept_head').val();
      var year = $('#yearpicker').val();
      var month = $('#monthpicker').val();
      var search_input_all = $('#search_input_all').val().trim();
      window.location.replace("<?php echo SITE_URL; ?>/basic/hr/top_punchers/download_topmanualpunch_allexcl.php?query=" + query+ "&emp_name=" +emp_name+ "&dept=" +dept+ "&dept_head=" +dept_head + "&year=" +year+ "&month=" +month+ "&search_input_all=" +search_input_all);
    }
     
   </script>
   
  <script>
    function load_data(current, start) {
        // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var pg_type ="all";
        var emp_name = $('#emp_name').val();
        var dept = $('#dept').val();
        var dept_head = $('#dept_head').val();
        var year = $('#yearpicker').val();
        var month = $('#monthpicker').val();
        var search_input_all = $('#search_input_all').val().trim();
        if(month!='') {
        query += " AND MONTH(x.pdate)='"+month+"'";
        } 
        if(year!='') {
        query +="  AND YEAR(x.pdate)='"+year+"' ";
        } 
        if(emp_name!='') {
        query += " AND x.`mstr_emp_id`='"+emp_name+"'";
        } 
        if(dept!='') {
            query += " AND x.`dept`='"+dept+"'";
        }
        if(dept_head!='') {
            query += " AND k.`dept_head`='"+dept_head+"'";
        }

        if (search_input_all !== '') {
          query += " AND (y.fullname LIKE '%" + search_input_all + "%' || dept_name LIKE '%" + search_input_all + "%' || d.`fullname` LIKE '%" + search_input_all + "%')";
        }

        query += " GROUP BY y.fullname) as a";

        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = "all";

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
                  sortby = " ORDER BY (a.outmecunt + a.intmecunt) DESC";
              }
              if (field == 'name') {
                  query += " ORDER BY fullname";
              }
              if (field == 'dep') {
                  query += " ORDER BY dept_name";
              }
              if (field == 'd_h') {
                  query += " ORDER BY dh_name";
              }
              if (field == 'in_time') {
                  query += " ORDER BY a.intmecunt";
              }
              if (field == 'ot_time') {
                  query += " ORDER BY a.outmecunt";
              }
              if (field == 'all_time') {
                  query += " ORDER BY (a.outmecunt + a.intmecunt)";
              }
              if (field == 'id' || field == 'year') {
                  query += " ORDER BY (a.outmecunt + a.intmecunt)";
              }
          
          query += sortby;
          // alert(query);  
          $.ajax({
              url:"get_top10_punch_data.php",
              method:"POST",                   
              data:{query:query,page:pgNo,limit:limit,pageName:'manualinout',tab_ID:tab_ID,start:start,pg_type:pg_type},
              beforeSend: function() {
                  $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
              },                    
              success:function(data)
              {
                  var obj = jQuery.parseJSON(data);
                  $('tbody').html(obj['tbl']);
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

