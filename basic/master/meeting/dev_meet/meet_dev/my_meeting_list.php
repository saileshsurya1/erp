<?php
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
?>
<title>My Meeting Lists : Suryam Group</title>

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
    #listing_tableID tr td div{
       overflow-y: auto;
       overflow-x: hidden;
       max-height: 70px;
       overscroll-behavior: contain;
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
                            $meet_type = isset($_GET['meet_type']) ? $_GET['meet_type'] : 'all'; // Default to 'all' if not set
                            $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE created_by= '" .$_SESSION['ERP_SESS_ID']. "'");
                            $total_results = mysqli_fetch_object($result);
                            ?>

                            <li class="<?php echo ($meet_type == 'all') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php" onclick="getPagination('all_tab')" aria-expanded="true">All <span class="badge"><?php echo $total_results->status; ?></span> </a>
                            </li>
                            <?php
                              $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE created_by= '" .$_SESSION['ERP_SESS_ID']. "' AND (approval_status = '0' OR approval_status = '2')");
                              $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($meet_type == 'Pending') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php?meet_type=Pending" onclick="getPagination('pndng_tab')" aria-expanded="true">Pending <span class="badge"><?php echo $total_results->status; ?></span></a>
                            </li>
                            <?php
                              $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE approval_status = '1' AND created_by= '" .$_SESSION['ERP_SESS_ID']. "'");
                              $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($meet_type == 'approve') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php?meet_type=approve" onclick="getPagination('aprv_tab')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results->status; ?></span></a>
                            </li>
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE approval_status = '6' AND created_by= '" .$_SESSION['ERP_SESS_ID']. "'");
                                         $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($meet_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php?meet_type=Reject" onclick="getPagination('aprv_tab')" aria-expanded="true">Reject <span class="badge"><?php echo $total_results->status; ?></span></a>
                            </li>
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE approval_status = '3' AND created_by= '" .$_SESSION['ERP_SESS_ID']. "'");
                                         $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($meet_type == 'Recheck') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php?meet_type=Recheck" onclick="getPagination('rchk_tab')" aria-expanded="false">Recheck <span class="badge"><?php echo $total_results->status; ?></span></a>
                            </li>
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(*) as status FROM master_meeting WHERE approval_status = '4' AND created_by= '" .$_SESSION['ERP_SESS_ID']. "'");
                                        $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($meet_type == 'Hold') ? 'active' : ''; ?>">
                                <a href="my_meeting_list.php?meet_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="false">Hold <span class="badge"><?php echo $total_results->status; ?></span></a>
                            </li>

                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">My Meetings</h5>
                        <marquee><p class="mb-0 text-danger">My Meetings || My Meetings</p></marquee>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="meet_type" id="meet_type" value="<?php echo $_GET['meet_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllMeet()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                           <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with filter field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                           <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForMeet()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                           <a href="add_meeting.php" class="btn btn-primary btn-xs fw-bolder">ADD MEETING</a>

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
                                                <input type="text" name="frmdate" id="frmdate" class="form-control timepkr" placeholder="Form Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="txttodate2" id="todate" class="form-control timepkr" value="" placeholder="To Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="srcmeetid" id="searchmeet_id" class="form-control select2">
                                                <option value="">-- Select Meet No --</option>
                                                <?php
                                                $getmeetNo = mysqli_query($con, "SELECT meet_id FROM `master_meeting` WHERE `status`='1' ORDER BY meet_id");
                                                $numrows = mysqli_num_rows($getmeetNo);
                                                if($numrows > 0){
                                                    while($fetchmeetNoDetails = mysqli_fetch_object($getmeetNo)){
                                                        $meetno = $fetchmeetNoDetails->meet_id;
                                                    ?>
                                                    <option value="<?=$meetno;?>"> <?=$meetno;?> </option>
                                                    <?php
                                                    }
                                                }?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srcdepartment" id="searchmeettype" class="form-control select2">
                                                <option value="">-- Select Meet Type --</option>
                                                <?php
                                                $getmeetNames = mysqli_query($con, "SELECT id, meet_type FROM `master_meeting_type` WHERE `status`='1' ORDER BY meet_type");
                                                $numrows = mysqli_num_rows($getmeetNames);
                                                if($numrows > 0){
                                                    while($fetchmeetDetails = mysqli_fetch_object($getmeetNames)){
                                                        $meetid = $fetchmeetDetails->id;
                                                        $meetname = $fetchmeetDetails->meet_type;
                                                    ?>
                                                    <option value="<?=$meetid;?>"> <?=$meetname;?> </option>
                                                    <?php
                                                    }
                                                }?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srcdepartment" id="searchdept" class="form-control select2">
                                                <option value="">-- Search Department --</option>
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
                                            <select class="form-control select2" id="creator" name="creator">
                                                <option value=""> -- Created By -- </option>
                                                <?php
                                                   $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id))WHERE b.status='1'");
                                                   while($result = mysqli_fetch_object($employee)) {
                                                ?>
                                                   <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="meet_dt" id="meet_date" class="form-control timepkr" value="" placeholder="Search Meet Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select class="form-control select2" id="members" multiple name="members[]">
                                                <option value="" selected disabled> -- Select Employees -- </option>
                                                <?php
                                                   $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id))WHERE b.status='1'");
                                                   while($result = mysqli_fetch_object($employee)) {
                                                ?>
                                                   <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="dd_status" id="dd_status" class="form-control select2">
                                                <option value="">--Select status--</option>
                                                <option value="pending">Pending</option>
                                                <option value="01">Approve</option>
                                                <option value="03">Recheck</option>
                                                <option value="04">Hold</option>
                                                <option value="06">Reject</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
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
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="slnocol" class="text-center sorting">Sl No</th>
                                                <th id="sortmeetno" class="text-center sorting">Meet No</th>
                                                <th id="sortmeettype" class="text-center sorting">Meet Type</th>
                                                <th id="sortmember" class="text-center sorting">Participate Members</th>
                                                <th id="sortmeetdt" class="text-center sorting">Meet Date</th>
                                                <th id="sortcreateby" class="text-center sorting">Created By</th>
                                                <th id="sortdept" class="text-center sorting">Department Name</th>
                                                <th id="sortcreatedt" class="text-center sorting">Created Date</th>
                                                <th id="sortstatus" class="text-center sorting">Status Details</th>
                                                <th id="sortstage" class="text-center sorting">Status</th>
                                                <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php
                                                if (isset($_GET['meet_type']) && $_GET['meet_type'] == 'approve') {
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`approval_status`='1' AND x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                                } elseif ($_GET['meet_type'] == 'Pending') {
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE  x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "' AND (x.`approval_status`='0' OR x.`approval_status`='2')";
                                                } elseif ($_GET['meet_type'] == 'Reject') {
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`approval_status`='6' AND x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                                }elseif($_GET['meet_type'] == 'Recheck'){
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`approval_status`='3' AND x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                                }elseif($_GET['meet_type'] == 'Hold'){
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`approval_status`='4' AND x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                                }else{
                                                   $res = "SELECT x.*, y.`meet_type`,d.`dept_name`, z.`fullname` AS created_by_fullname, GROUP_CONCAT(DISTINCT m.`fullname` ORDER BY m.`fullname` SEPARATOR ',') AS member_fullnames FROM master_meeting x JOIN master_meeting_type y ON x.`meet_type` = y.`id` JOIN mstr_emp z ON x.`created_by` = z.`id` LEFT JOIN master_meeting_member a ON x.`meet_id` = a.`meeting_main_id` LEFT JOIN mstr_emp m ON a.`members` = m.`id` JOIN hr_department d ON x.`dept_name` = d.`id` WHERE x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "'";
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
      //   $(document).on('click',function(e){
      //       $(".table_column_filter").removeClass("open");
      //   });
      $(document).ready(function() {
         var loType = getParameterByName('meet_type') || 'all';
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
                  return 'aprv_tab';
               case 'Pending':
                  return 'pndng_tab';
               case 'Reject':
                  return 'cncl_tab';
               case 'Recheck':
                  return 'rchk_tab';
               case 'Hold':
                  return 'hold_tab';
               default:
                  return 'all_tab'; // Default to 'all'
            }
         }
      });
   </script>

   <script>
      function convertDateFormat(inputDate) {
        var dateArray = inputDate.split('/');
        var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
        if (isNaN(formattedDate.getTime())) {
          return null;
        }
        var year = formattedDate.getFullYear();
        var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
        var day = String(formattedDate.getDate()).padStart(2, '0');
        var result = year + '-' + month + '-' + day;
        return result;
      }
      function load_data(current, start) {

          $('#listing_tableID td, #listing_tableID th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);

          var pgNo =  current;
          var frmdate = $("#frmdate").val();
          var newfrmDate = convertDateFormat(frmdate);

          var todate = $("#todate").val();
          var newtoDate = convertDateFormat(todate);

          var meet_date = $("#meet_date").val();
          var newmeetDate = convertDateFormat(meet_date);

          var searchmeet_id = $("#searchmeet_id").val();
          var searchmeettype = $("#searchmeettype").val();
          var members = $("#members").val();
          var creator = $("#creator").val();
          var searchdept = $("#searchdept").val();
          var dd_status = $("#dd_status").val();
          var search_input_all = $("#search_input_all").val();

          var limit = $('#maxRows').val();
          query = "<?php echo $res; ?>";
          var tab_ID = $("#tabValue").val();

         if(newfrmDate !== null && newtoDate !== null){
            query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
         } else if(newfrmDate !== null){
            query += " AND x.`created_on` LIKE '%"+newfrmDate+"%'";
         }else if(newtoDate !== null){
            query += " AND x.`created_on` LIKE '%"+newtoDate+"%'";
         }
         if(newmeetDate !== null){
            query += " AND x.`meet_date` LIKE '%"+newmeetDate+"%'";
         }
         if(searchmeet_id!=''){
            query += " AND x.`meet_id`='"+searchmeet_id+"'";
         }
         if(searchmeettype!=''){
            query += " AND x.`meet_type`='"+searchmeettype+"'";
         }
         if(searchdept!=''){
            query += " AND x.`dept_name`='"+searchdept+"'";
         }
         if(creator!=''){
            query += " AND x.`created_by`='"+creator+"'";
         }
         if ($.trim(members) !== '') {
            query += " AND EXISTS ( SELECT 1 FROM master_meeting_member b WHERE b.meeting_main_id = x.meet_id AND FIND_IN_SET(b.members, '"+members+"') > 0 )";
         }

         if(dd_status){
             if(dd_status == 'pending'){
               query += " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
             }if(dd_status == '01'){
               query += " AND (x.`approval_status`='1')";
             }if(dd_status == '03'){
               query += " AND (x.`approval_status`='3')";
             }if(dd_status == '04'){
               query += " AND (x.`approval_status`='4')";
             }if(dd_status == '06'){
               query += " AND (x.`approval_status`='6')";
             }
         }
         if(search_input_all!='') {
            query += " AND (x.`meet_id` LIKE '%" + search_input_all + "%' OR y.`meet_type` LIKE '%" + search_input_all + "%' OR DATE_FORMAT(x.`meet_date`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR z.`fullname` LIKE '%" + search_input_all + "%' OR d.`dept_name` LIKE '%" + search_input_all + "%')";
         }
         var grpby = " GROUP BY x.`meet_id` ";
         query += grpby;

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
            sortby = " ORDER BY x.`created_on` DESC ";
          }

          if(field=='slnocol'){
            query += " ORDER BY x.`id`";
          }
          if(field=='sortmeetno'){
            query += " ORDER BY x.`meet_id`";
          }
          if(field=='sortmeettype'){
            query += " ORDER BY x.`meet_type`";
          }
          if(field=='sortmember'){
            query += " ORDER BY z.`fullname`";
          }
          if(field=='sortmeetdt'){
            query += " ORDER BY x.`meet_date`";
          }
          if(field=='sortcreateby'){
            query += " ORDER BY x.`created_by`";
          }
          if(field=='sortdept'){
            query += " ORDER BY d.`dept_name`";
          }
          if(field=='sortcreatedt'){
            query += " ORDER BY x.`created_on`";
          }
          if(field=='sortstatus'){
            query += " ORDER BY x.`approval_status`";
          }if(field=='sortstage'){
            query += " ORDER BY x.`approval_stage`";
          }
          if(field=='oprtn'){
            query += " ORDER BY x.`id`";
          }
          query += sortby;

          $.ajax({
              url:"get_meeting_data.php",
              method:"POST",
              data:{query:query,page:pgNo,limit:limit,pageName:'meet_details',tab_ID:tab_ID,start:start},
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
      function excelWithAllForMeet(){
         var query = "<?php echo $res; ?>";
         window.location.replace("<?php echo SITE_URL; ?>/basic/master/meeting/meeting_excel_report.php?query="+query);
      }
      function customExcel(){
         var frmdate = $("#frmdate").val();
         var newfrmDate = convertDateFormat(frmdate);
         var todate = $("#todate").val();
         var newtoDate = convertDateFormat(todate);
         var meet_date = $("#meet_date").val();
         var newmeetDate = convertDateFormat(meet_date);
         var searchmeet_id = $("#searchmeet_id").val();
         var searchmeettype = $("#searchmeettype").val();
         var creator = $("#creator").val();
         var dept = $("#searchdept").val();
         var members = $("#members").val();
         var dd_status = $("#dd_status").val();
         var query = "<?php echo $res; ?>";
         var search_input_all = $("#search_input_all").val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/master/meeting/meeting_excel_report.php?action='filter'&query="+query+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&meetDate="+newmeetDate+"&searchmeet_id="+searchmeet_id+"&searchmeettype="+searchmeettype+"&creator="+creator+"&dept="+dept+"&members="+members+"&dd_status="+dd_status+"&search_input_all="+search_input_all);
      }
      function pdfWithAllMeet(){
         var frmdate = $("#frmdate").val();
         var newfrmDate = convertDateFormat(frmdate);
         var todate = $("#todate").val();
         var newtoDate = convertDateFormat(todate);
         var meet_date = $("#meet_date").val();
         var newmeetDate = convertDateFormat(meet_date);
         var searchmeet_id = $("#searchmeet_id").val();
         var searchmeettype = $("#searchmeettype").val();
         var creator = $("#creator").val();
         var dept = $("#searchdept").val();
         var members = $("#members").val();
         var dd_status = $("#dd_status").val();
         var tab_ID = $("#tabValue").val();
         var query = "<?php echo $res; ?>";
         var search_input_all = $("#search_input_all").val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/master/meeting/meeting_pdf_report.php?action='filter'&query="+query+"&tab="+tab_ID+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&meetDate="+newmeetDate+"&searchmeet_id="+searchmeet_id+"&searchmeettype="+searchmeettype+"&creator="+creator+"&dept="+dept+"&members="+members+"&dd_status="+dd_status+"&search_input_all="+search_input_all);
      }
   </script>



