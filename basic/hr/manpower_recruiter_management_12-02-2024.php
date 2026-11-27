<?php 
	require_once('../auth.php'); 
	require_once('../new_header.php');
	include('../approvalmatrixfunction.php'); 
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<script>

  
</script>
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

        <title>Manpower Management : Suryam Group</title>

        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <div id="page-wrapper">
            <section class="top-sec animatePageIn" id="pageContent">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix p-0">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                    <ul class="nav nav-tabs">  
                                      <li class="active">
                                        <?php 
                                            $query = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `stage_no`<>'1' OR `cancel_aprval_status`<>'1'"));
                                        ?>
                                        <a href="#live" data-toggle="tab" aria-expanded="false" id="livetab" onclick="get_mnpwr_assndtls('live_tab');">Live (<?= $query->total ?>)</a></li>
                                      <li class="">
                                        <?php 
                                            $cnclqry = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status` = '1' AND `stage_no`='1'"));
                                        ?>
                                        <a href="#closed" data-toggle="tab" aria-expanded="false" id="closedtab" onclick="get_mnpwr_assndtls('close_tab');">Closed(<?= $cnclqry->total ?>)</a></li>
                                        <li class="">
                                        <?php 
                                            $cnclqry = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'"));
                                        ?>
                                        <a href="#assigntome" data-toggle="tab" aria-expanded="false" id="assigntometab" onclick="get_mnpwr_assndtls('assigntome_tab');">Assign To Me(<?= $cnclqry->total ?>)</a></li>
                                        <li class="">
                                        <?php 
                                            $rchkqry = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status` = 3 AND `recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'"));
                                        ?>
                                        <a href="#rechecktome" data-toggle="tab" aria-expanded="false" id="rechecktometab" onclick="get_mnpwr_assndtls('rechecktome_tab');">Recheck(<?= $rchkqry->total ?>)</a></li>
                                        <li class="">
                                        <?php 
                                            $holdqry = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status` = 4 AND `recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'"));
                                        ?>
                                        <a href="#holdtome" data-toggle="tab" aria-expanded="false" id="holdtometab" onclick="get_mnpwr_assndtls('holdtome_tab');">Hold(<?= $holdqry->total ?>)</a></li>
                                    </ul>
                                    <input type="hidden" name="alltabValue" id="alltabValue" value="">

                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                                    <h5 class="fw-bolder m-0 pt-1 text-center">Assign Recruiter Management</h5>
                                    <marquee><p class="mb-0 text-danger">Assign Recruiter Management || Assign Recruiter Management</p></marquee>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                    <div class="list_icon text-right mr-1">
                                        <a class="btn btn-social-icon" data-toggle="tooltip" id="livedatapdfformat" data-placement="top" title="Download Live PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                        <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="closeddatapdfformat" data-placement="top" title="Download Closed PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                        <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="assigneddatapdfformat" data-placement="top" title="Download Assigned PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                        <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="recheckdatapdfformat" data-placement="top" title="Download Recheck PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                        <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="holddatapdfformat" data-placement="top" title="Download Hold PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                                <!-- ==================== excel ===================== -->

                                        <a class="btn btn-social-icon" id="livedataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Live Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                        <a class="btn btn-social-icon" id="closeddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Closed Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                        <a class="btn btn-social-icon" id="assigneddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Assigned Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                        <a class="btn btn-social-icon" id="recheckdataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Recheck Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                        <a class="btn btn-social-icon" id="holddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Hold Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                        <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForManpAssign()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    </div>
                                </div>
                            </div>

                            <div class="panel-body p-0">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="live">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <form class="" name="search" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="live_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="From Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="live_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="live_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="live_tabsearchdept" class="form-control select2">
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
                                                                <select name="location" id="live_tabsearchlocation" class="form-control select2">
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
                                                                    <select name="rectr_id" id="live_tabrectr_id" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="live_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxlive_tabRows" onChange="get_mnpwr_assndtls('live_tab')">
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
                                                                    <input type="text" id="live_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('live_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 pull-right">

                                                                <div class="text-center pull-right">
                                                                    <input type="button" name="srcbtn" value="Search" id="live_tabsearchbtn" onclick="get_mnpwr_assndtls('live_tab','',0)" class="btn btn-success">
                                                                     <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="dropdown pull-left">
                                                                    <span class="table_filtericon_live_tab mb-1" onclick="column_sorting('live_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="fltr dropdown_table_live_tab">
                                                                        <div class="toggles" id="chkboxDiv_live_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100 live_tab_fltr_data" id="dataTbl1">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="sn sorting slnocol3">Sl No</th>
                                                        <th class="text-center pi sorting jrno3">JR No</th>
                                                        <th class="text-center viewp sorting datecol3">Date</th>
                                                        <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                        <th class="text-center rwqno sorting deptcol3">Department</th>
                                                        <th class="text-center sorting">Job Location</th>
                                                        <th class="text-center platform sorting exprnce3">Experience</th>
                                                        <th class="text-center sorting">No. Of Position Required</th>
                                                        <th class="text-center sorting">No. Of Position Filled</th>
                                                        <th class="text-center sorting">Req Status</th>
                                                        <th class="text-center sorting">Recruiter</th>
                                                        <th class="text-center viewp sorting oprtn">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="live_tab_data_show">
                                                    <?php
                                                        $live_query = "SELECT x.*, z.*,z.created_on AS req_date,y.dept_name FROM hr_manpower_requisition x JOIN hr_department y ON x.dept_id = y.id JOIN manpower_recruiter_assignment z ON x.id = z.manpwr_req_id WHERE x.apprv_status = '1'";
                                                    ?>
                                                </tbody>
                                            </table>

                                            <div class="rows_countlive_tab"></div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="closed">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <form class="" name="search" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate" id="close_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate" id="close_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="close_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="close_tabsearchdept" class="form-control select2">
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
                                                                <select name="location" id="close_tabsearchlocation" class="form-control select2">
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

                                                                    <select name="rectr_id" id="close_tabrectr_id" class="form-control select2">
                                                                      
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
                                                                   <input type="text" name="srcexperience" id="close_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="close_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('close_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>

                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxclose_tabRows" onChange="get_mnpwr_assndtls('close_tab')">
                                                                       <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                       <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                       <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                       <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                       <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                                   </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 pull-right">
                                                                <div class="text-center pull-right">
                                                                    <input type="button" name="srcbtn5" value="Search" id="close_tabsearchbtn" onclick="get_mnpwr_assndtls('close_tab','',0)" class="btn btn-success">
                                                                    <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="dropdown pull-left">
                                                                    <span class="table_filtericon_close_tab mb-1" onclick="column_sorting('close_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_close_tab">
                                                                        <div class="toggles" id="chkboxDiv_close_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100 close_tab_fltr_data" id="dataTbl2">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="sn sorting slnocol3">Sl No</th>
                                                        <th class="text-center pi sorting jrno3">JR No</th>
                                                        <th class="text-center viewp sorting datecol3">Date</th>
                                                        <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                        <th class="text-center rwqno sorting deptcol3">Department</th>
                                                        <th class="text-center sorting">Job Location</th>
                                                        <th class="text-center platform sorting exprnce3">Experience</th>
                                                        <th class="text-center sorting">No. Of Position Required</th>
                                                        <th class="text-center sorting">No. Of Position Filled</th>
                                                        <th class="text-center sorting">Req Status</th>
                                                        <th class="text-center sorting">Recruiter</th>
                                                        <th class="text-center viewp sorting oprtn">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="close_tab_data_show">
                                                    <?php
                                                        $close_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`stage_no`='1' AND z.`cancel_aprval_status` = '1'";
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div class="rows_countclose_tab"></div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="assigntome">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <form class="" name="search" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate" id="assigntome_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate" id="assigntome_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="assigntome_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="assigntome_tabsearchdept" class="form-control select2">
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
                                                                <select name="location" id="assigntome_tabsearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="assigntome_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxassigntome_tabRows" onChange="get_mnpwr_assndtls('assigntome_tab')">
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
                                                                    <input type="text" id="assigntome_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('assigntome_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 pull-right">
                                                                <div class="text-center pull-right">
                                                                    <input type="button" name="srcbtn5" value="Search" id="assigntome_tabsearchbtn" onclick="get_mnpwr_assndtls('assigntome_tab','',0)" class="btn btn-success">
                                                                     <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="dropdown pull-left">
                                                                    <span class="table_filtericon_assigntome_tab mb-1" onclick="column_sorting('assigntome_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_assigntome_tab">
                                                                        <div class="toggles" id="chkboxDiv_assigntome_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100 assigntome_tab_fltr_data" id="dataTbl3">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="sn sorting slnocol3">Sl No</th>
                                                        <th class="text-center pi sorting jrno3">JR No</th>
                                                        <th class="text-center viewp sorting datecol3">Date</th>
                                                        <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                        <th class="text-center rwqno sorting deptcol3">Department</th>
                                                        <th class="text-center sorting">Job Location</th>
                                                        <th class="text-center platform sorting exprnce3">Experience</th>
                                                        <th class="text-center sorting">No. Of Position Required</th>
                                                        <th class="text-center sorting">No. Of Position Filled</th>
                                                        <th class="text-center sorting">Req Status</th>
                                                        <th class="text-center sorting">Recruiter</th>
                                                        <th class="text-center viewp sorting oprtn">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="assigntome_tab_data_show">
                                                    <?php
                                                        $assigntome_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'";
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div class="rows_countassigntome_tab"></div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="rechecktome">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <form class="" name="search" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate" id="rechecktome_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate" id="rechecktome_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="rechecktome_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="rechecktome_tabsearchdept" class="form-control select2">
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
                                                                <select name="location" id="rechecktome_tabsearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="rechecktome_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxrechecktome_tabRows" onChange="get_mnpwr_assndtls('rechecktome_tab')">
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
                                                                    <input type="text" id="rechecktome_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('rechecktome_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 pull-right">
                                                                <div class="text-center pull-right">
                                                                    <input type="button" name="srcbtn5" value="Search" id="rechecktome_tabsearchbtn" onclick="get_mnpwr_assndtls('rechecktome_tab','',0)" class="btn btn-success">
                                                                     <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="dropdown pull-left">
                                                                    <span class="table_filtericon_rechecktome_tab mb-1" onclick="column_sorting('rechecktome_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_rechecktome_tab">
                                                                        <div class="toggles" id="chkboxDiv_rechecktome_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100 rechecktome_tab_fltr_data" id="dataTbl4">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="sn sorting slnocol3">Sl No</th>
                                                        <th class="text-center pi sorting jrno3">JR No</th>
                                                        <th class="text-center viewp sorting datecol3">Date</th>
                                                        <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                        <th class="text-center rwqno sorting deptcol3">Department</th>
                                                        <th class="text-center sorting">Job Location</th>
                                                        <th class="text-center platform sorting exprnce3">Experience</th>
                                                        <th class="text-center sorting">No. Of Position Required</th>
                                                        <th class="text-center sorting">No. Of Position Filled</th>
                                                        <th class="text-center sorting">Req Status</th>
                                                        <th class="text-center sorting">Recruiter</th>
                                                        <th class="text-center viewp sorting oprtn">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="rechecktome_tab_data_show">
                                                    <?php
                                                        $rechecktome_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status` = 3 AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'";
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div class="rows_countrechecktome_tab"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="tab-pane fade" id="holdtome">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <form class="" name="search" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="holdtome_tabtxtfrmdate" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="holdtome_tabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="holdtome_tabsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="holdtome_tabsearchdept" class="form-control select2">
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
                                                                <select name="location" id="holdtome_tabsearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="holdtome_tabsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxholdtome_tabRows" onChange="get_mnpwr_assndtls('holdtome_tab')">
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
                                                                    <input type="text" id="holdtome_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('holdtome_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 pull-right">
                                                                <div class="text-center pull-right">
                                                                    <input type="button" name="srcbtn" value="Search" id="holdtome_tabsearchbtn" onclick="get_mnpwr_assndtls('holdtome_tab','',0)" class="btn btn-success">
                                                                     <a href="manage_cancel_assignment.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="dropdown pull-left">
                                                                    <span class="table_filtericon_holdtome_tab mb-1" onclick="column_sorting('holdtome_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="fltr dropdown_table_holdtome_tab">
                                                                        <div class="toggles" id="chkboxDiv_holdtome_tab">
                                                                            <label> <input type="checkbox" name="checkAllbox" class="checkAll" value="all" ><span>All</span></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100 holdtome_tab_fltr_data" id="dataTbl5">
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

                                                <tbody id="holdtome_tab_data_show">
                                                    <?php
                                                        $holdtome_query = "SELECT x.*,z.*,z.created_on AS req_date FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status` = 4 AND z.`recruiter_id` = '".$_SESSION['ERP_SESS_ID']."'";
                                                    ?>
                                                </tbody>
                                            </table>

                                                <div class="rows_countholdtome_tab"></div>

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
                    if (tabId == 'live_tab') {
                      table = document.getElementById("dataTbl1");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'close_tab') {
                      table = document.getElementById("dataTbl2");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'assigntome_tab') {
                      table = document.getElementById("dataTbl3");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'rechecktome_tab') {
                      table = document.getElementById("dataTbl4");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'holdtome_tab') {
                      table = document.getElementById("dataTbl5");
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

        <script type="text/javascript">
            $(document).ready(function() {
                $('#livedataexcelformat').show();
                $('#closeddataexcelformat').hide();
                $('#assigneddataexcelformat').hide();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();

                $('#livedataexcelformat').unbind('click').click(function(){
                    $("#dataTbl1").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "live_data",
                    });
                });

                $('#livedatapdfformat').show();
                $('#closeddatapdfformat').hide();
                $('#assigneddatapdfformat').hide();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();

                $('#livedatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl1");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#livetab').click(function(){
                $('#livedataexcelformat').show();
                $('#closeddataexcelformat').hide();
                $('#assigneddataexcelformat').hide();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();

                $('#livedataexcelformat').unbind('click').click(function(){
                    $("#dataTbl1").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "live_data",
                    });
                });

                $('#livedatapdfformat').show();
                $('#closeddatapdfformat').hide();
                $('#assigneddatapdfformat').hide();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();

                $('#livedatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl1");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#closedtab').click(function() {
                $('#closeddataexcelformat').show();
                $('#livedataexcelformat').hide();
                $('#assigneddataexcelformat').hide();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();

                $('#closeddataexcelformat').unbind('click').click(function(){
                    $("#dataTbl2").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "closed_data",
                    });
                });

                $('#closeddatapdfformat').show();
                $('#livedatapdfformat').hide();
                $('#assigneddatapdfformat').hide();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();

                $('#closeddatapdfformat').unbind('click').click(function(){
                    
                    $('.oprtn').hide();
                    var divToPrint = document.getElementById("dataTbl2");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#assigntometab').click(function() {
                $('#closeddataexcelformat').hide();
                $('#livedataexcelformat').hide();
                $('#assigneddataexcelformat').show();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').hide();

                $('#assigneddataexcelformat').unbind('click').click(function(){
                    $("#dataTbl3").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "recruiter_assigned_datas",
                    });
                });

                $('#closeddatapdfformat').hide();
                $('#livedatapdfformat').hide();
                $('#assigneddatapdfformat').show();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').hide();

                $('#assigneddatapdfformat').unbind('click').click(function(){
                    
                    $('.oprtn').hide();
                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#rechecktometab').click(function() {
                $('#closeddataexcelformat').hide();
                $('#livedataexcelformat').hide();
                $('#assigneddataexcelformat').hide();
                $('#recheckdataexcelformat').show();
                $('#holddataexcelformat').hide();
                
                $('#recheckdataexcelformat').unbind('click').click(function(){

                    $("#dataTbl4").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "assigned_recruiter_recheck_datas",
                    });
                });

                $('#closeddatapdfformat').hide();
                $('#livedatapdfformat').hide();
                $('#assigneddatapdfformat').hide();
                $('#recheckdatapdfformat').show();
                $('#holddatapdfformat').hide();

                $('#recheckdatapdfformat').unbind('click').click(function(){
                    
                    $('.oprtn').hide();
                    var divToPrint = document.getElementById("dataTbl4");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });

            $('#holdtometab').click(function() {
                $('#closeddataexcelformat').hide();
                $('#livedataexcelformat').hide();
                $('#assigneddataexcelformat').hide();
                $('#recheckdataexcelformat').hide();
                $('#holddataexcelformat').show();
                
                $('#holddataexcelformat').unbind('click').click(function(){
                    $("#dataTbl5").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "assigned_recruiter_hold_datas",
                    });
                });

                $('#closeddatapdfformat').hide();
                $('#livedatapdfformat').hide();
                $('#assigneddatapdfformat').hide();
                $('#recheckdatapdfformat').hide();
                $('#holddatapdfformat').show();

                $('#holddatapdfformat').unbind('click').click(function(){
                    
                    $('.oprtn').hide();
                    var divToPrint = document.getElementById("dataTbl5");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                });
            });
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

            $(document).ready(function() { 
                tab_listdata = 'live_tab';
                $('#alltabValue').val(tab_listdata);
                get_mnpwr_assndtls(tab_listdata);
            });
            
            function get_mnpwr_assndtls(tab_listdata='',current, start){
                $('#alltabValue').val(tab_listdata);
                if(tab_listdata == ''){
                    var tab_listdata = $('#alltabValue').val();
                }
                
                $('.' + tab_listdata + '_fltr_data td, .' + tab_listdata + '_fltr_data th').show();
                $('.dropdown_table_' + tab_listdata + ' .toggles :checkbox').prop('checked', true);
                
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

                var query = "";

                if(tab_listdata == 'live_tab'){
                    query = "<?php echo $live_query; ?>";
                }else if(tab_listdata == 'close_tab'){
                    query = "<?php echo $close_query; ?>";
                }else if(tab_listdata == 'assigntome_tab'){
                    query = "<?php echo $assigntome_query; ?>";
                }else if(tab_listdata == 'rechecktome_tab'){
                    query = "<?php echo $rechecktome_query; ?>";
                }else if(tab_listdata == 'holdtome_tab'){
                    query = "<?php echo $holdtome_query; ?>";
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
               if(tab_listdata == 'live_tab'){
                  query += " GROUP BY z.manpwr_req_id";
               }
               query += orderby;

                $.ajax({
                    type: 'POST',
                    url: 'get_manpower_assign_data.php',
                    data: {action: "assn_mng",query:query,page:pgNo,limit:limit,start:start,pgDtls:tab_listdata},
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
              get_mnpwr_assndtls(tab_listdata,current);
            }
        </script>

        <!-- download excel for all data -->
        <script type="text/javascript">
            function excelWithAllForManpAssign(){
                var excId = document.querySelector('#alltabValue').value;
                window.location.href="manpower_recruiter_assignment_report.php?action="+excId;
            }
        </script>