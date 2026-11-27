<?php 
    require_once('../auth.php'); 
    require_once('../new_header.php');
    include('../approvalmatrixfunction.php'); 
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>


        <style type="text/css">
            .toggles {
              display: flex;
              flex-direction: column;
              position: absolute;
              background: #efefef;
              min-width: 150px;
              padding: 10px 20px;
              border-radius: 10px;
              box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
            }
            .fltr {
              position: absolute;
              z-index: 9999;
              display: none;
            }   
            .fltr.open{
              display:block;
            }
            .table th.actv,.table td.actv {
              display: table-cell;
            }
            .toggles input {
              margin: 0;
              margin-right: 10px;
            }
            .toggles span {
                font-size: 12px;
            }
        </style>

        <title>Manage Cancel Assignments : Suryam Group</title>

        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

            <div id="page-wrapper">
                <section class="top-sec animatePageIn" id="pageContent">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                                        <ul class="nav nav-tabs">
                                          <?php 
                                                 $url = 'hr/recruiter_assignment.php';
                                                 $menuid = getMenuById($con,$url);
                                                 $totl = gettotal_pendingcount($con,'manpower_recruiter_assignment','cancel_aprval_status','stage_no',$menuid,'','reqst_by','mnpwr_recruiter_assn_hstry');
                                          ?>  
                                          <li class="active"><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="get_mnpwr_cancel_assndtls('pending_tab');">My Pendings (<?php echo $totl[0]; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status`= '3' AND `cancel_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" id="rechecktab" onclick="get_mnpwr_cancel_assndtls('recheck_tab');">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status`='4' AND `approve_by`='$sessionid'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="get_mnpwr_cancel_assndtls('hold_tab');">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                        <input type="hidden" name="alltabValue" id="alltabValue" value="">

                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 text-center">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Recruiter Cancel Management</h5>
                                        <marquee><p class="mb-0 text-danger">Recruiter Cancel Management || Recruiter Cancel Management</p></marquee>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="pendingdatapdfformat" data-placement="top" title="Download Pending PDF Data"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="recheckdatapdfformat" data-placement="top" title="Download Recheck PDF Data"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="holddatapdfformat" data-placement="top" title="Download Hold PDF Data"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" id="pendingdataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Pending Excel Data"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="recheckdataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Recheck Excel Data"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="holddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Hold Excel Data"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel Data" onclick="excelWithAllForManpAssign()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="listing_reqtab2">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="get" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="pending_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="pending_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="pending_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="pending_tabsearchdept" class="form-control select2">
                                                                        <option value="">Department</option>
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

                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                              <div class="form-group">
                                                                <select name="location" id="pending_tabsearchlocation" class="form-control select2">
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

                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <select name="rectr_id" id="pending_tabrectr_id" class="form-control select2">
                                                                      <option value="">--Select Recruiter--</option>
                                                                      <?php
                                                                        $dept = mysqli_fetch_object(mysqli_query($con, "SELECT id,dept_name FROM hr_department WHERE dept_name='HR'"));
                                                                        $data = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept->id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept->id')");
                                                                        while ($dept_ftch = mysqli_fetch_object($data)) {
                                                                          echo '<option value="' . $dept_ftch->id . '">' . $dept_ftch->name . '</option>';
                                                                        }
                                                                      ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="pending_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" value="Search" id="pending_tabsearchbtn" onclick="get_mnpwr_cancel_assndtls('pending_tab','',0)" class="btn btn-success">
                                                                     <a href="manage_cancel_assignment.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxpending_tabRows" onChange="get_mnpwr_cancel_assndtls('pending_tab')">
                                                                       <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                       <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                       <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                       <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                       <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>                                                      
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="pending_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('pending_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 pull-right">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_pending_tab mb-1" onclick="column_sorting('pending_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="fltr dropdown_table_pending_tab">
                                                                        <div class="toggles" id="chkboxDiv_pending_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100 pending_tab_fltr_data" id="dataTbl1">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol3">Sl No</th>
                                                            <th class="text-center pi sorting jrno3">JR No</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center sorting">Job Location</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center sorting">No. Of Position Required</th>
                                                            <th class="text-center sorting">No. Of Position Filled</th>
                                                            <th class="text-center sorting">Req Status</th>
                                                            <th class="text-center sorting">Recruiter</th>
                                                            <th class="text-center viewp sorting oprtn">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="pending_tab_data_show">
                                                        <?php

                                                            $pending_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2') ";
                                                        ?>
                                                    </tbody>
                                                    
                                                </table>

                                                    <div class="rows_countpending_tab"></div>

                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="tab-info-recheck">
                                            <div class="panel-heading">
                                                <div class="row">
                                                   <form class="" name="search" method="get" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="recheck_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="recheck_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="recheck_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="recheck_tabsearchdept" class="form-control select2">
                                                                        <option value="">Department</option>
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

                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                              <div class="form-group">
                                                                <select name="location" id="recheck_tabsearchlocation" class="form-control select2">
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
                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <select name="rectr_id" id="recheck_tabrectr_id" class="form-control select2">
                                                                      <option value="">--Select Recruiter--</option>
                                                                      <?php
                                                                        $dept = mysqli_fetch_object(mysqli_query($con, "SELECT id,dept_name FROM hr_department WHERE dept_name='HR'"));
                                                                        $data = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept->id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept->id')");
                                                                        while ($dept_ftch = mysqli_fetch_object($data)) {
                                                                          echo '<option value="' . $dept_ftch->id . '">' . $dept_ftch->name . '</option>';
                                                                        }
                                                                      ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="recheck_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" value="Search" id="recheck_tabsearchbtn" onclick="get_mnpwr_cancel_assndtls('recheck_tab','',0)" class="btn btn-success">
                                                                     <a href="manage_cancel_assignment.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxrecheck_tabRows" onChange="get_mnpwr_cancel_assndtls('recheck_tab')">
                                                                       <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                       <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                       <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                       <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                       <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>                                                      
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="recheck_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('recheck_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 pull">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_recheck_tab mb-1" onclick="column_sorting('recheck_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="fltr dropdown_table_recheck_tab">
                                                                        <div class="toggles" id="chkboxDiv_recheck_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100 recheck_tab_fltr_data" id="dataTbl2">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol3">Sl No</th>
                                                            <th class="text-center pi sorting jrno3">JR No</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center sorting">Job Location</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center sorting">No. Of Position Required</th>
                                                            <th class="text-center sorting">No. Of Position Filled</th>
                                                            <th class="text-center sorting">Req Status</th>
                                                            <th class="text-center sorting">Recruiter</th>
                                                            <th class="text-center viewp sorting oprtn">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="recheck_tab_data_show">
                                                        <?php

                                                            $recheck_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='3' AND `cancel_by`= '" .$_SESSION['ERP_SESS_ID']. "'"; 
                                                        ?>
                                                        </tbody>
                                                    </table>

                                                    <div class="rows_countrecheck_tab"></div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="tab-info-hold">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="get" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="hold_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="hold_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="hold_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="hold_tabsearchdept" class="form-control select2">
                                                                        <option value="">Department</option>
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

                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                              <div class="form-group">
                                                                <select name="location" id="hold_tabsearchlocation" class="form-control select2">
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
                                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <select name="rectr_id" id="hold_tabrectr_id" class="form-control select2">
                                                                      <option value="">--Select Recruiter--</option>
                                                                      <?php
                                                                        $dept = mysqli_fetch_object(mysqli_query($con, "SELECT id,dept_name FROM hr_department WHERE dept_name='HR'"));
                                                                        $data = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept->id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept->id')");
                                                                        while ($dept_ftch = mysqli_fetch_object($data)) {
                                                                          echo '<option value="' . $dept_ftch->id . '">' . $dept_ftch->name . '</option>';
                                                                        }
                                                                      ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="hold_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" value="Search" id="hold_tabsearchbtn" onclick="get_mnpwr_cancel_assndtls('hold_tab','',0)" class="btn btn-success">
                                                                     <a href="manage_cancel_assignment.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxhold_tabRows" onChange="get_mnpwr_cancel_assndtls('hold_tab')">
                                                                       <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                       <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                       <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                       <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                       <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>                                                      
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="hold_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('hold_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 pull">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_hold_tab mb-1" onclick="column_sorting('hold_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="fltr dropdown_table_hold_tab">
                                                                        <div class="toggles" id="chkboxDiv_hold_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100 hold_tab_fltr_data" id="dataTbl3">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol3">Sl No</th>
                                                            <th class="text-center pi sorting jrno3">JR No</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center sorting">Job Location</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center sorting">No. Of Position Required</th>
                                                            <th class="text-center sorting">No. Of Position Filled</th>
                                                            <th class="text-center sorting">Req Status</th>
                                                            <th class="text-center sorting">Recruiter</th>
                                                            <th class="text-center viewp sorting oprtn">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="hold_tab_data_show">
                                                        <?php
                                                            $hold_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='4' AND z.`approve_by`='" .$_SESSION['ERP_SESS_ID']. "'";
                                                        ?>
                                                    </tbody>
                                                </table>

                                                    <div class="rows_counthold_tab"></div>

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
       
        <center><?php require_once('../new_footer.php'); ?></center>


        <script type="text/javascript">
            $(document).ready(function() {
                $('#pendingdataexcelformat').show();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();
                $('#pendingdataexcelformat').unbind('click').click(function(){
                    $("#dataTbl1").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "cancel_assignment_pending_data",
                    });
                });

                $('#pendingdatapdfformat').show();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();
                $('#pendingdatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl1");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#pendingtab').click(function(){
                $('#pendingdataexcelformat').show();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();
                $('#pendingdataexcelformat').unbind('click').click(function(){
                    $("#dataTbl1").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "cancel_assignment_pending_data",
                    });
                });

                $('#pendingdatapdfformat').show();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();
                $('#pendingdatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl1");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#rechecktab').click(function() {
                $('#pendingdataexcelformat').hide();
                $('#recheckdataexcelformat').show();
                $('#holddataexcelformat').hide();
                $('#recheckdataexcelformat').unbind('click').click(function(){
                    $("#dataTbl2").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "cancel_assignment_recheck_data",
                    });
                });

                $('#pendingdatapdfformat').hide();
                $('#recheckdatapdfformat').show();
                $('#holddatapdfformat').hide();
                $('#recheckdatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl2");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#holdtab').click(function() {
                $('#pendingdataexcelformat').hide();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').show();
                $('#holddataexcelformat').unbind('click').click(function(){
                    $("#dataTbl3").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "cancel_assignment_hold_data",
                    });
                });

                $('#pendingdatapdfformat').hide();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').show();
                $('#holddatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });
        </script>


        <!-- all search type script -->
        <script type="text/javascript">
            // All Table search script
            function FilterkeyWord_alldata_table(tabId) {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById(tabId+'_'+"search_input_all");
               var input_value = document.getElementById(tabId+'_'+"search_input_all").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                    if (tabId == 'pending_tab') {
                      table = document.getElementById("dataTbl1");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'recheck_tab') {
                      table = document.getElementById("dataTbl2");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'hold_tab') {
                      table = document.getElementById("dataTbl3");
                      tr = table.getElementsByTagName("tr"); 
                    } 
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

        <!-- table column sorting start -->
            <script>

                //tooltip mouseover PDF xsl
                $(function () {
                $('[data-toggle="tooltip"]').tooltip()
                });
                //End tooltip mouseover PDF xsl
                function column_sorting(tabId) {
                    $(document).ready(function () {
                        //GET ALL COLUMN NAMES
                        let th = $('.' + tabId + '_fltr_data th').map(function () {
                            return $(this).text();
                        }).get();

                        // APPEND COLUMN NAMES TO FILTER
                        $('.dropdown_table_' + tabId + ' .toggles').empty().append(
                            $.map(th, function (ele) {
                                return `<label>
                                        <input type="checkbox" id="${ele}" value="${ele}">
                                        <span>${ele}</span>
                                        </label>`;
                            }).join('')
                        );

                        $form = $('.dropdown_table_' + tabId + ' .toggles :checkbox');

                        function toggleColumn(event) {
                            let value = event.target.value;
                            let status = event.target.checked;

                            if (value == 'all') {
                                if (status) {
                                    $('.' + tabId + '_fltr_data td, .' + tabId + '_fltr_data th').show();
                                    $('.dropdown_table_' + tabId + ' .toggles :checkbox').prop('checked', true);
                                } else {
                                    $('.' + tabId + '_fltr_data td, .' + tabId + '_fltr_data th').hide();
                                    $('.dropdown_table_' + tabId + ' .toggles :checkbox').prop('checked', false);
                                }
                                $('.' + tabId + '_fltr_data td, .' + tabId + '_fltr_data th').toggle(status);
                            } else {
                                $('.' + tabId + '_fltr_data td:nth-child(' + (th.indexOf(value) + 1) + '), .' + tabId + '_fltr_data th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                            }
                        }

                        $form.off('change').on('change', toggleColumn);

                    });

                    $(".dropdown_table_" + tabId).toggleClass("open");

                    $(function () {
                        var $chk2 = $("#chkboxDiv_" + tabId + " input:checkbox");
                        var $tbl2 = $("." + tabId + "_fltr_data");
                        $chk2.prop('checked', true);

                        $chk2.off('click').on('click', function () {
                            var colToHide2 = $tbl2.find("." + $(this).attr("name"));
                            $(colToHide2).toggle();
                        });
                    });
                }

            </script>
        <!-- table column sorting end -->

        <script type="text/javascript">
            $(document).ready(function() { 
                tab_listdata = 'pending_tab';
                $('#alltabValue').val(tab_listdata);
                get_mnpwr_cancel_assndtls(tab_listdata);
            });
        
            function convertDateFormat(inputDate) {
                  // Split the input date into day, month, and year
                  var dateArray = inputDate.split('/');

                  // Create a new Date object using the components in the desired order (year, month - 1, day)
                  var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);

                  // Check if the date is valid
                  if (isNaN(formattedDate.getTime())) {
                    return null; // or handle accordingly based on your requirements
                  }

                  // Get the components of the formatted date
                  var year = formattedDate.getFullYear();
                  var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
                  var day = String(formattedDate.getDate()).padStart(2, '0');

                  // Concatenate the components in the desired format
                  var result = year + '-' + month + '-' + day;

                  return result;
            }

            function get_mnpwr_cancel_assndtls(tab_listdata='',current='', start=''){
                console.log(tab_listdata);
                $('#alltabValue').val(tab_listdata);
                if(tab_listdata == ''){
                    var tab_listdata = $('#alltabValue').val();
                }

                $('.' + tab_listdata + '_fltr_data td, .' + tab_listdata + '_fltr_data th').show();
                $('.dropdown_table_' + tab_listdata + ' .toggles :checkbox').prop('checked', true);
                
                var query = '';
                var orderby = " ORDER BY z.`created_on` DESC";
                var pgNo =  current; 

                var frmdate = $("#"+tab_listdata+"txtfrmdate").val();
                var newfrmDate = convertDateFormat(frmdate);
                var todate = $("#"+tab_listdata+"txttodate").val();
                var newtoDate = convertDateFormat(todate);

                var searchjob = $("#"+tab_listdata+"searchjob").val();
                var searchdept = $("#"+tab_listdata+"searchdept").val();
                var searchlocation = $("#"+tab_listdata+"searchlocation").val();
                var searchrectr_id = $("#"+tab_listdata+"rectr_id").val();

                var searchexperience = $("#"+tab_listdata+"searchexperience").val();
                var limit = $('#max'+tab_listdata+'Rows').val();

                if(tab_listdata == 'pending_tab'){
                   query = "<?php echo $pending_query; ?>"; 
                } else if (tab_listdata == 'recheck_tab') {
                   query = "<?php echo $recheck_query; ?>";
                } else if (tab_listdata == 'hold_tab') {
                   query = "<?php echo $hold_query; ?>"; 
                }
               if(newfrmDate !== null && newtoDate !== null){
                  query += " AND z.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
               } else if(newfrmDate !== null){
                  query += " AND z.`created_on` LIKE '"+'%'+newfrmDate+'%'+"'";
               } else if(newtoDate !== null){
                  query += " AND z.`created_on` LIKE '"+'%'+newtoDate+'%'+"'";
               }
               if(searchjob!=''){
                  query += " AND x.`job_title` LIKE '"+'%'+searchjob+'%'+"'";
               } 
               if(searchdept!=''){
                query += " AND x.`dept_id`='"+searchdept+"'";
               }
               if(searchlocation!=''){
                  query += " AND x.`location`='"+searchlocation+"'";
               }
               if(searchrectr_id != undefined && searchrectr_id!=''){
                  query += " AND z.`recruiter_id`='"+searchrectr_id+"'";
               }
               if(searchexperience!=''){
                  query += " AND x.`experience` LIKE '"+'%'+searchexperience+'%'+"'";
               }
               query += orderby;
                $.ajax({
                    type: 'POST',
                    url: 'get_manpower_assign_data.php',
                    data: {action: "assn_aprval",query:query,page:pgNo,limit:limit,start:start,pgDtls:tab_listdata},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);

                        $('#'+tab_listdata+'_data_show').html(obj['tbl']);
                        $('.rows_count'+tab_listdata).html(obj['pgHtml']);
                    }
                });
            }

            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              var tab_listdata = $('#alltabValue').val();
              get_mnpwr_cancel_assndtls(tab_listdata,current);
            }
        </script>

        <script type="text/javascript">
            function excelWithAllForManpAssign(){
                var excId = document.querySelector('#alltabValue').value;
                window.location.href="manpower_recruiter_assignment_report.php?action="+excId;
            }
        </script>