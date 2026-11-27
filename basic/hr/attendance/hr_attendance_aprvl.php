<?php
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
      $lstmnthdt =(new DateTime('first day of last month'))->format('Y-m-d');
 ?>

    <title>Attendance Approval Pending Lists : Suryam Group</title>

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
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                $menuurl='hr/attendance/hr_attendance_aprvl.php';
                                $menuid=getMenuById($con,$menuurl);
                                $attnce_type = isset($_GET['attnce_type']) ? $_GET['attnce_type'] : 'all'; // Default to 'all' if not set

                                $query = "SELECT m.*, z.dept_name, y.fullname, k.reporting_person, p.organisation FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '" . $_SESSION['ERP_SESS_ID'] . "' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND (((m.in_status='2' AND (m.in_app_status='0' OR m.in_app_status='2')) AND ((m.out_status ='1' OR m.out_status = '2' OR m.out_status='0') AND (m.out_app_status = '8' OR m.out_app_status = '0' OR m.out_app_status = '1')) ) OR (((m.in_status ='1' OR m.in_status = '2' OR m.in_status='0') AND (m.in_app_status = '8' OR m.in_app_status = '0' OR m.in_app_status = '1')) AND (m.out_status='2' AND (m.out_app_status='0' OR m.out_app_status='2')))) ORDER BY m.`pdate` DESC";

                                 $result = mysqli_query($con,$query);
                                 $cntapprvrs = 0;

                                 while($fetchp=mysqli_fetch_object($result)){
                                    if($fetchp->in_status == '2' && ($fetchp->out_status == '2')){
                                       if ($fetchp->in_status == '2' && ($fetchp->in_app_status == '8' || $fetchp->in_app_status == '1')){
                                          $stat = $fetchp->out_app_status;
                                          $stage = $fetchp->out_stage;
                                       } elseif ($fetchp->in_status == '2' && ($fetchp->in_app_status != '8' || $fetchp->in_app_status != '1')){
                                          $stat = $fetchp->in_app_status;
                                          $stage = $fetchp->in_stage;
                                       }
                                    } elseif ($fetchp->in_status == '2' && ($fetchp->in_app_status != '')) {
                                       $stat = $fetchp->in_app_status;
                                       $stage = $fetchp->in_stage;
                                    } elseif ($fetchp->out_status == '2' && ($fetchp->out_app_status != '')) {
                                       $stat = $fetchp->out_app_status;
                                       $stage = $fetchp->out_stage;
                                    }
                                    $raised_by = $fetchp->mstr_emp_id;
                                    $deptid = getdeptid($con, $raised_by);
                                    $prj_id=$subprj_id=$requestamt='';

                                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                                    $getapproval = mysqli_fetch_object($approval_sqry);
                                    $parent_id = $getapproval->id;
                           
                                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
                                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                                    $empdtls = [];

                                    if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                                       $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$raised_by' AND y.`auth_dept`='$deptid'");
                                       $emplid = [];
                                       foreach($splrsql as $value) {
                                          $emplid[] = $value['auth_emp_id'];
                                       }
                           
                                       if (in_array(1, $emplid)) {
                                          array_push($emplid, 42);
                                       }
                           
                                       $employeeid = implode(",", $emplid);
                                       $empdtls = explode(',', $employeeid);
                     
                                    } elseif (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type !== 'RA') {

                                       $action_button_show = checkbutton($con,$menuid,$stage,$stat,'','',$deptid,'','','','','','',$raised_by);

                                       $empdtls = explode(',',$action_button_show);
                                    } else {

                                       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                                       $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                                       $dtlsparentid = $getapprovaldtls->id;
                                       $employeeid = [];
                                       if($getapprovaldtls->emp_type == 'IN'){
                     
                                       $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                     
                                       $emplid = array();
                     
                                       while ($row = mysqli_fetch_object($approval_empdtls)) {
                                          $emplid[] = $row->emp_id;
                                       }
                     
                                       $employeeid[] = implode(",", $emplid);
                     
                                       }else{
                                       $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$raised_by);    
                                       }
                                       if($getapprovaldtls->emp_type == 'RA' ){
                                          if (in_array(1, $employeeid)) {
                                             array_push($employeeid, 42);
                                          }
                                          $employees = implode(",", $employeeid);
                                          $empdtls = explode(',', $employees);
                                       } else { 
                                          $employees = implode(",", $employeeid);
                                          $empdtls = explode(',', $employees);
                                       }
                                    }
                                   
                                    if (in_array($sessionid, $empdtls) && ($stat == 0 || $stat == 2)) {
                                     $cntapprvrs ++;
                                    }
                                 }

                            ?>
                            <li class="<?php echo ($attnce_type == 'all') ? 'active' : ''; ?>">
                                <a href="hr_attendance_aprvl.php" onclick="getPagination('pending_tab')" aria-expanded="true">Pending <span class="badge"><?php echo $cntapprvrs; ?></a>
                            </li>
                            <?php
                                 $total1 = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) AS ttl1 FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.in_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "' AND ((m.`in_status`='2') AND (m.`in_app_status`='3'))"));
                                 $total2 = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) AS ttl2 FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.out_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "' AND ((m.`out_status`='2') AND (m.`out_app_status`='3'))"));
                                 $total = $total1->ttl1+$total2->ttl2;

                            ?>
                            <li class="<?php echo ($attnce_type == 'Recheck') ? 'active' : ''; ?>">
                                <a href="hr_attendance_aprvl.php?attnce_type=Recheck" onclick="getPagination('rchk_tab')" aria-expanded="false">Recheck <span class="badge"><?php echo $total; ?></span></a>
                            </li>
                            <?php
                              $total1 = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) AS ttl1 FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.in_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "' AND ((m.`in_status`='2') AND (m.`in_app_status`='4'))"));
                                 $total2 = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) AS ttl2 FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND m.out_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "' AND ((m.`out_status`='2') AND (m.`out_app_status`='4'))"));
                                 $total = $total1->ttl1+$total2->ttl2;
                            ?>
                            <li class="<?php echo ($attnce_type == 'Hold') ? 'active' : ''; ?>">
                                <a href="hr_attendance_aprvl.php?attnce_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="false">Hold <span class="badge"><?php echo $total; ?></span></a>
                            </li>
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Attendance Pending Approval</h5>
                        <marquee><p class="mb-0 text-danger">Attendance Pending Approval || Attendance Pending Approval</p></marquee>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="attnce_type" id="attnce_type" value="<?php echo $_GET['attnce_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllManual()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                           <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with filter field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                           <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForManual()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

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
                                             <select name="srcorg" id="searchorg" class="form-control select2">
                                                <option value="">-- Search Organization --</option>
                                                <?php
                                                $getOrgNames = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY organisation");
                                                $numrows = mysqli_num_rows($getOrgNames);
                                                if ($numrows > 0) {
                                                   while ($fetchOrgDetails = mysqli_fetch_object($getOrgNames)) {
                                                      $orgid = $fetchOrgDetails->id;
                                                      $orgname = $fetchOrgDetails->organisation;
                                                ?>
                                                      <option value="<?= $orgid; ?>"> <?= $orgname; ?> </option>
                                                <?php
                                                   }
                                                } ?>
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
                                       <div class="col-lg-10 col-md-8 col-sm-6 col-xs-12">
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
                                       <?php if(!isset($_GET['attnce_type'])){$tabb = 'pending_tab';}?>
                                       <?php if(isset($_GET['attnce_type']) && $_GET['attnce_type'] == 'Recheck'){$tabb = 'rchk_tab';} ?>
                                       <?php if(isset($_GET['attnce_type']) && $_GET['attnce_type'] == 'Hold'){$tabb = 'hold_tab';}?>
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="slnocol" class="text-center sorting">Sl No</th>
                                                <th id="type" class="text-center sorting">Type</th>
                                                <th id="datecol" class="text-center sorting">Applied Date</th>
                                                <th id="raiser" class="text-center sorting">Raised By</th>
                                                <th id="dept" class="text-center sorting">Department</th>
                                                <th id="org" class="text-center sorting">Organization</th>
                                                <th id="time" class="text-center sorting">IN/OUT Time</th>
                                                <th id="app_time" class="text-center sorting">Created On</th>
                                                <th id="stscol" class="text-center sorting">Status Details</th>
                                                <th id="stage" class="text-center sorting">Status</th>
                                                <th id="oprtn" class="text-center sorting">Action</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                             <?php
                                                if(isset($_GET['attnce_type']) && $_GET['attnce_type'] == 'Recheck'){
                                                   $res = "SELECT m.*, z.`dept_name`, y.`fullname`, k.`reporting_person`, p.`organisation`,x.`od_in_time`,x.`od_out_time` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND ((m.`in_status`='2' AND (m.`in_app_status`='3' AND m.in_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "')) OR ((m.`out_status`='2' AND (m.`out_app_status`='3' AND m.out_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "'))))";
                                                }elseif($_GET['attnce_type'] == 'Hold'){
                                                   $res = "SELECT m.*, z.`dept_name`, y.`fullname`, k.`reporting_person`, p.`organisation`,x.`od_in_time`,x.`od_out_time` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND ((m.`in_status`='2' AND (m.`in_app_status`='4' AND m.in_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "')) OR ((m.`out_status`='2' AND (m.`out_app_status`='4' AND m.out_approve_by = '" . $_SESSION['ERP_SESS_ID'] . "'))))";
                                                }else{

                                                   $res = "SELECT m.*, z.dept_name, y.fullname, k.reporting_person, p.organisation,x.`od_in_time`,x.`od_out_time` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '" . $_SESSION['ERP_SESS_ID'] . "' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND (((m.in_status='2' AND (m.in_app_status='0' OR m.in_app_status='2')) AND ((m.out_status ='1' OR m.out_status = '2' OR m.out_status='0') AND (m.out_app_status = '8' OR m.out_app_status = '0' OR m.out_app_status = '1')) ) OR (((m.in_status ='1' OR m.in_status = '2' OR m.in_status='0') AND (m.in_app_status = '8' OR m.in_app_status = '0' OR m.in_app_status = '1')) AND (m.out_status='2' AND (m.out_app_status='0' OR m.out_app_status='2'))))";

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
              $(document).ready(function() {
            var loType = getParameterByName('attnce_type') || 'all';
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
                    case 'Recheck':
                        return 'rchk_tab';
                    case 'Hold':
                        return 'hold_tab';
                    default:
                        return 'pending_tab'; // Default to 'all'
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
            var searchdept = $("#searchdept").val();
            var creator = $("#creator").val();
            var searchorg = $("#searchorg").val();
            var search_input_all = $("#search_input_all").val();

            var limit = $('#maxRows').val();
            query = "<?php echo $res; ?>";
            var tab_ID = $("#tabValue").val();

            if(newfrmDate !== null && newtoDate !== null){
               query += " AND m.`pdate` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
            } else if(newfrmDate !== null){
               query += " AND x.`pdate` LIKE '%"+newfrmDate+"%'";
            }else if(newtoDate !== null){
               query += " AND m.`pdate` LIKE '%"+newtoDate+"%'";
            }
            if(searchdept!=''){
               query += " AND x.`dept`='"+searchdept+"'";
            }

            if(creator!=''){
               query += " AND m.`mstr_emp_id`='"+creator+"'";
            }
            if (searchorg != '') {
               query += " AND p.`id`='" + searchorg + "'";
            }
            if(search_input_all!='') {
               query += " AND (DATE_FORMAT(m.`pdate`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR y.`fullname` LIKE '%" + search_input_all + "%' OR z.`dept_name` LIKE '%" + search_input_all + "%' OR p.`organisation` LIKE '%" + search_input_all + "%')";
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
               sortby = " ORDER BY m.created_on DESC ";
             }

             if(field=='slnocol'){
               query += " ORDER BY m.`id`";
             }
             if(field=='type'){
               query += " ORDER BY m.`id`";
             }
             if(field=='datecol'){
               query += " ORDER BY m.`pdate`";
             }
             if(field=='raiser'){
               query += " ORDER BY y.`fullname`";
             }
             if(field=='dept'){
               query += " ORDER BY z.`dept_name`";
             }
             if (field == 'org') {
               query += " ORDER BY p.`organisation`";
             }
             if(field=='app_time'){
               query += " ORDER BY m.`created_on`";
             }
             if(field=='time'){
               query += " ORDER BY m.`created_on`";
             }
             if(field=='stscol'){
               query += " ORDER BY m.`id`";
             }
             if(field=='stage'){
               query += " ORDER BY m.`id`";
             }
             if(field=='oprtn'){
               query += " ORDER BY m.`id`";
             }

             query += sortby;

             $.ajax({
                 url:"get_hr_attendance_data.php",
                 method:"POST",
                 data:{query:query,page:pgNo,limit:limit,pageName:'approve_details',tab_ID:tab_ID,start:start},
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
      function excelWithAllForManual(){
         var query = "<?php echo $res; ?>";
         var tab_ID = $("#tabValue").val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/hr/attendance/manual_attendance_excel_report.php?query="+query+"&tab="+tab_ID);
      }
      function customExcel(){
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);
        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);
        if(newfrmDate == null){
            newfrmDate = '';
        }
        if(newtoDate == null){
            newtoDate = '';
        }
        var dept = $("#searchdept").val();
        var creator = $("#creator").val();
        var searchorg = $("#searchorg").val();
        var search_input_all = $("#search_input_all").val();
        query = "<?php echo $res; ?>";
        var tab_ID = $("#tabValue").val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/attendance/manual_attendance_excel_report.php?action='filter'&query="+query+"&tab="+tab_ID+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&creator="+creator+"&dept="+dept+"&searchorg="+searchorg+"&search_input_all="+search_input_all);
      }
      function pdfWithAllManual(){
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);
        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);
        if(newfrmDate == null){
            newfrmDate = '';
        }
        if(newtoDate == null){
            newtoDate = '';
        }
        var dept = $("#searchdept").val();
        var creator = $("#creator").val();
        var searchorg = $("#searchorg").val();
        var search_input_all = $("#search_input_all").val();
        query = "<?php echo $res; ?>";
        var tab_ID = $("#tabValue").val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/attendance/manual_attendance_pdf_report.php?action='filter'&query="+query+"&tab="+tab_ID+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&creator="+creator+"&dept="+dept+"&searchorg="+searchorg+"&search_input_all="+search_input_all);
      }
   </script>



