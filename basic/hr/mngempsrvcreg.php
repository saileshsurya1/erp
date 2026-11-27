<?php
   require_once('../auth.php');
	require_once('../config.php');
	require_once('../new_header.php');
?>
	 <title>Manage Employee Service: Suryam Group</title>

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
        table th.sorting:after,
        table th.sorting.asc:after,
        table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
    }

    table th.sorting:after {
      content: "\f0dc";
    }

    table th.sorting.asc:after {
      content: "\f0de";
    }

    table th.sorting.desc:after {
      content: "\f0dd";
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
                                $emp_type = isset($_GET['emp_type']) ? $_GET['emp_type'] : 'current'; // Default to 'new' if not set
                                $result = mysqli_query($con,"SELECT * FROM (SELECT x.ref_id,x.employee_id as empcode,x.department_id,x.location_id,x.position,y.id,y.fullname as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.ref_id,x.employee_id as empcode,x.department_id,x.location_id,x.position,y.id,x.emp_name as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND a.id = x.department_id AND z.id = x.location_id) AS subquery_alias WHERE addnl_lst_wrking_dt='0000-00-00'");
                                $total_results = mysqli_num_rows($result);
                            ?>
                            <li class="<?php echo ($emp_type == 'current') ? 'active' : ''; ?>">
                                <a href="mngempsrvcreg.php" onclick="getPagination('current_tab')" aria-expanded="true">Current  <span class="badge"><?php echo $total_results; ?></span></a>
                            </li>
                            <?php
                               $result = mysqli_query($con,"SELECT * FROM (SELECT x.ref_id,x.employee_id as empcode,x.department_id,x.location_id,x.position,y.id,y.fullname as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.ref_id,x.employee_id as empcode,x.department_id,x.location_id,x.position,y.id,x.emp_name as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND a.id = x.department_id AND z.id = x.location_id) AS subquery_alias WHERE addnl_lst_wrking_dt!='0000-00-00'");
                                $total_results = mysqli_num_rows($result);
                            ?>
                            <li class="<?php echo ($emp_type == 'resigned') ? 'active' : ''; ?>">
                                <a href="mngempsrvcreg.php?emp_type=resigned" onclick="getPagination('resigned_tab')" aria-expanded="false">Resigned <span class="badge"><?php echo $total_results; ?></span></a>
                            </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center"> Manage Employee Service Register</h5>
                        <marquee><p class="mb-0 text-danger"> Manage Employee Service Register ||  Manage Employee Service Register</p></marquee>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="emp_type" id="emp_type" value="<?php echo $_GET['emp_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllEmployeeDetailData()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                           <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllEmployeeData()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                             <select name="searchempname" id="searchempname" class="form-control select2">
                                                <option value=""> -- Search Employee -- </option>
                                                <?php
                                                   $getEmpNames = mysqli_query($con, "SELECT y.fullname as name,x.addnl_lst_wrking_dt FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id UNION SELECT x.emp_name as name,x.addnl_lst_wrking_dt FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id");
                                                   while($fetchEmpDetails = mysqli_fetch_object($getEmpNames)){
                                                      $empname = $fetchEmpDetails->name;
                                                ?>
                                                <option value="<?=$empname;?>"> <?=$empname;?> </option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="empid" id="empid" placeholder="Emp ID" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srcdepartment" id="searchdept" class="form-control select2">
                                                <option value=""> -- Search Department -- </option>
                                                <?php
                                                $getDeptNames = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE `status`='1' ORDER BY dept_name");
                                                $numrows = mysqli_num_rows($getDeptNames);
                                                if($numrows > 0){
                                                    while($fetchDeptDetails = mysqli_fetch_object($getDeptNames)){
                                                        $deptid = $fetchDeptDetails->id;
                                                        $deptname = $fetchDeptDetails->dept_name;
                                                    ?>
                                                    <option value="<?=$deptid;?>"> <?=$deptname;?> </option>
                                                    <?php
                                                    }
                                                }?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <input type="text" name="searchposition" id="searchposition" placeholder="Position" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srclocation" id="searchlctn" class="form-control select2">
                                                <option value="">--Select Location--</option>
                                                  <?php
                                                    $lctn_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'");
                                                        while ($lctn_ftch = mysqli_fetch_object($lctn_qry)) {
                                                          echo '<option value="' . $lctn_ftch->id . '">' . $lctn_ftch->lname . '</option> ';
                                                    }
                                                  ?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="srcjobtitle" id="searchusername" placeholder="User Name" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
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
                                            <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                        <?php if(isset($_GET['emp_type'])){$tabb = 'resigned_tab';}else{$tabb = 'current_tab';} ?>

                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
   											            <th style="width:20px;" class="sorting" id="slnocol">Sl No</th>
                                                <th class="sorting" id="empnamecol">Employee Name</th>
                                                <th class="sorting" id="empdobcol">DOB</th>
                                                <th class="sorting" id="empcontactnocol">Contact No.</th>
                                                <th class="sorting" id="empmailidcol">Email ID</th>
   		                                       <th class="sorting" id="empctccol">CTC</th>
   		                                       <th class="sorting" id="empidcol">Employee ID</th>
   		                                       <th class="sorting" id="jdnocol">JD No</th>
   		                                       <th class="sorting" id="deptidcol">Department Name</th>
   		                                       <th class="sorting" id="positioncol">Position</th>
                                                <th class="sorting" id="locationcol">Location</th>
                                                <th class="sorting" id="joiningdatecol">Joining Date</th>
   		                                       <th class="sorting" id="resigndatecol">Resign Date</th>
   		                                       <th class="sorting" id="unamecol">Username</th>
   		                                       <th class="sorting text-center" id="oprtncol">Operations</th>
											            </tr>
                                          </thead>
                                          <tbody id="all_data">
                                             <?php
                                                if (isset($_GET['emp_type']) && $_GET['emp_type'] == 'resigned') {
                                               		$res = "SELECT * FROM (SELECT x.id as sid,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.employee_id as empcode,x.department_id,x.location_id,x.position,x.old_or_new,y.id,y.fullname as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.id as sid,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.employee_id as empcode,x.department_id,x.location_id,x.position,x.old_or_new,y.id,x.emp_name as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND a.id = x.department_id AND z.id = x.location_id) AS subquery_alias WHERE addnl_lst_wrking_dt!='0000-00-00'";
                                                }else{
                                                	$res = "SELECT * FROM (SELECT x.id as sid,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.employee_id as empcode,x.department_id,x.location_id,x.position,x.old_or_new,y.id,y.fullname as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.id as sid,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.employee_id as empcode,x.department_id,x.location_id,x.position,x.old_or_new,y.id,x.emp_name as name,y.uname,a.dept_name,x.addnl_lst_wrking_dt,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND a.id = x.department_id AND z.id = x.location_id) AS subquery_alias WHERE addnl_lst_wrking_dt='0000-00-00'";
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

            $(document).ready(function() {
	            var loType = getParameterByName('emp_type') || 'current';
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
	                    case 'resigned':
	                        return 'resigned_tab';
	                    default:
	                        return 'current_tab'; // Default to 'all'
	                }
	            }
	        });

    </script>

    <script>
        function load_data(current, start) {

                $('#listing_tableID td, #listing_tableID th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);

                var pgNo =  current;

                var searchempname = $("#searchempname").val();
                var empid = $("#empid").val();
                var searchdept = $("#searchdept").val();
                var searchposition = $("#searchposition").val();
                var searchlctn = $("#searchlctn").val();
                var searchusername = $("#searchusername").val();

                var search_input_all = $("#search_input_all").val();

                var limit = $('#maxRows').val();
                query = "<?php echo $res; ?>";
                var tab_ID = "<?php echo $tabb; ?>";
               if(searchempname!=''){
                  query += " AND `name` LIKE '%"+searchempname+"%'";
               }
               if(empid!=''){
                  query += " AND `empcode` LIKE '%"+empid+"%'";
               }
               if(searchdept!=''){
                query += " AND `department_id` = '"+searchdept+"'";
               }
               if(searchposition!=''){
                  query += " AND `position` LIKE '%"+searchposition+"%'";
               }
               if(searchlctn!=''){
                query += " AND `location_id` = '"+searchlctn+"'";
               }
               if(searchusername!=''){
                  query += " AND `uname` LIKE '%"+searchusername+"%'";
               }
               if(search_input_all!=''){
                  query += " AND (`name` LIKE '%" + search_input_all + "%' OR `empcode` LIKE '%" + search_input_all + "%' OR `dept_name` LIKE '%" + search_input_all + "%' OR `position` LIKE '%" + search_input_all + "%' OR `lname` LIKE '%" + search_input_all + "%' OR `uname` LIKE '%" + search_input_all + "%')";
               }

                var ascsortfield, descsortfield, sortby, field = '';
                ascsortfield = $(".asc").attr('id');
                descsortfield = $(".desc").attr('id');
                if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
                } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
                } else {
                  sortby = " ORDER BY `id` DESC ";
                }
                if(field=='slnocol'){
                  query += " ORDER BY `id`";
                }
                if(field=='empnamecol'){
                  query += " ORDER BY `name`";
                }
                if(field=='empdobcol'){
                  query += " ORDER BY `date_of_birth`";
                }
                if(field=='empcontactnocol'){
                  query += " ORDER BY `contact_no`";
                }
                if(field=='empmailidcol'){
                  query += " ORDER BY `mail_id`";
                }
                if(field=='empctccol'){
                  query += " ORDER BY `total_ctc`";
                }
                if(field=='empidcol'){
                  query += " ORDER BY `empcode`";
                }
                if(field=='jdnocol'){
                  query += " ORDER BY `id`";
                }
                if(field=='deptidcol'){
                  query += " ORDER BY `dept_name`";
                }
                if(field=='positioncol'){
                  query += " ORDER BY `position`";
                }
                if(field=='locationcol'){
                  query += " ORDER BY `lname`";
                }
                if(field=='joiningdatecol'){
                  query += " ORDER BY `date_of_joining`";
                }
                if(field=='resigndatecol'){
                  query += " ORDER BY `addnl_lst_wrking_dt`";
                }
                if(field=='unamecol'){
                  query += " ORDER BY `uname`";
                }
                if(field=='oprtncol'){
                  query += " ORDER BY `id`";
                }
                query += sortby;

                $.ajax({
                    url:"get_emp_srvc_rgstr_table_data.php",
                    method:"POST",
                    data:{query:query,page:pgNo,limit:limit,pageName:'srvc_emp_details',tab_ID:tab_ID,start:start},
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

<script type="text/javascript">
   function excelWithAllEmployeeData(){
      var tabid = $('#tabValue').val();
      window.location.href="employee_service_register_report.php?type="+tabid;
   }
   function excelWithAllEmployeeDetailData(){
      var tabid = $('#tabValue').val();
      window.location.href="employee_service_register_details_report.php?type="+tabid;
   }
</script>