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
                min-width: 200px;
                padding: 10px 20px;
                border-radius: 10px;
                right: 0;
                box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
            }
            .dropdown_table1{
                right: 0;
                padding: 0;
                box-shadow: unset;
                border: unset;
                top: 60px;
                position: absolute;
                z-index: 9999;
                display: none;
            }   
            .dropdown_table1.open{
                display:block;
            }

            .listing_tableID th,
            .listing_tableID td {
                display: none;
            }

            .listing_tableID th.actv,
            .listing_tableID td.actv {
                display: table-cell;
            }
            .pagination > li {
	          float:left;
	          list-style-type: none;
	          cursor: pointer;
	        }
        </style>

        <title>Dashboard : Suryam Group</title>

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
                                                $query = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status` != '1'"));
                                            ?>
                                            <a href="#live" data-toggle="tab" aria-expanded="false" id="livetab">Live (<?= $query->total ?>)</a></li>
                                          <li class="">
                                            <?php 
                                                $cnclqry = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(*) as `total` FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status` = '1' AND `stage_no`='1'"));
                                            ?>
                                            <a href="#closed" data-toggle="tab" aria-expanded="false" id="closedtab">Closed(<?= $cnclqry->total ?>)</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Recruiter Management</h5>
                                        <marquee><p class="mb-0 text-danger">Recruiter Management || Recruiter Management</p></marquee>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="livedatapdfformat" data-placement="top" title="Download Live PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="closeddatapdfformat" data-placement="top" title="Download Closed PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" id="livedataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Live Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="closeddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Closed Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                            <a href="../new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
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
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="livetxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="livesearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="livesearchdept" class="form-control select2">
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
                                                                <select name="location" id="livesearchlocation" class="form-control select2">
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

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="livesearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn5" value="Search" id="livesearchbtn" class="btn btn-success">
                                                                     <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows2">
                                                                       <option value="10">10</option>
                                                                       <option value="25">25</option>
                                                                       <option value="50">50</option>
                                                                       <option value="100">100</option>
                                                                       <option value="200">200</option>
                                                                       <option value="5000">Show ALL Rows</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="search_input_live" onkeyup="FilterkeyWord_live_table()" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon mb-1" style="width: fit-content; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="dropdown_table1">
                                                                        <div class="toggles" id="chkboxDiv2">
                                                                           <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                            <label><span>Slno</span> <input type="checkbox" name="slnocol2"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno2" ></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle2"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol2"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry2"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde2"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce2"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol2"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol2"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol2"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn2"></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl3">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol3">Sl No</th>
                                                            <th class="text-center pi sorting jrno3">JR No</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center">Job Location</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center">No. Of Position Required</th>
                                                            <th class="text-center">No. Of Position Filled</th>
                                                            <th class="text-center">Req Status</th>
                                                            <th class="text-center">Recruiter</th>
                                                            <th class="text-center viewp sorting oprtn3">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="live_list_data_show">
                                                        <?php
                                                        $query3 = mysqli_query($con, "SELECT x.*,z.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y,`manpower_recruiter_assignment` z WHERE x.`dept_id` = y.`id` AND x.`id` = z.`manpwr_req_id` AND x.`apprv_status`='1' AND z.`cancel_aprval_status` != '1' GROUP BY z.`manpwr_req_id` ORDER BY x.`id` DESC");
                                                        
                                                        $k = 1;
                                                        while($fetch3 = mysqli_fetch_object($query3)) {
                                                            ?>
                                                            <tr> 
                                                                <td class="slnocol3"><?php echo $k; ?></td> 
                                                                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                                                                <td class="datecol3"> 
                                                                    <?php 
                                                                    $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
                                                                    ?>  
                                                                </td>
                                                                <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                                                                <td class="deptcol3">
                                                                    <?php
                                                                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                                                                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                                                                    echo $dept_ftch3->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="paygrde3">
                                                                    <?php
                                                                    $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                                                                    $lctn_ftch3 = mysqli_fetch_object($query11);
                                                                    echo $lctn_ftch3->lname; 
                                                                    ?>
                                                                </td>
                                                                <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                                                                <td class="paygrde3"><?php echo $fetch3->no_of_pos; ?></td>

                                                                <td class="paygrde3"><?php echo 'n/a'; ?></td>

                                                                <?php    
                                                                    $query = mysqli_query($con,"SELECT cancel_aprval_status FROM `manpower_recruiter_assignment`  WHERE manpwr_req_id=$fetch3->id");
                                                                    $fetch = mysqli_fetch_object($query);
                                                                ?> 

                                                                <td class="paygrde3" style="color:#004987;font-weight:bold;">
                                                                    <?php
                                                                        $stage_no = $fetch3->stage_no;
                                                                        $stat = $fetch3->cancel_aprval_status;
                                                                        $created_by = $fetch3->req_meb_id;
                                                                        $project_id = $subproj_id = $request_amount = '';
                                                                        if(($stat == '0' && $stage_no == '0')){
                                                                            $data = 'OPEN';
                                                                        }
                                                                        else if(($stat == '0') || ($stat == '2')){
                                                                            $url = 'hr/managemanpower_approvallist_new.php';
                                                                            $menuid = getMenuById($con,$url);// provide menu id
                                                                            $dept_id = getdeptid($con,$created_by);
                                                                            $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                                                                        }else{
                                                                            $data = statuswithother($con,'manpower_recruiter_assignment','reqst_by', $fetch3->reqst_by, $stat ,'approve_by');
                                                                        }
                                                                        echo $data;
                                                                    ?> 
                                                                </td>
                                                                <td>
                                                                    <?php 
                                                                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                                                        $empdtlsm = mysqli_fetch_object($rec); 
                                                                        echo $empdtlsm->name;
                                                                    ?>   
                                                                    </td>
                                                                <td class="oprtn3 text-center">
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_cancel_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_reassign_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ReAssign</b></a>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                            $k++; 
                                                        } ?>
                                                    </tbody>
                                                </table>

                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="rows_count">Showing 1 to 10 of 30 entries</div>
                                                </div>

                                                <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                                    <div class='pagination-container'>
                                                        <nav>
                                                            <ul class="pagination">
                                                                <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>
                                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                                <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                                <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                            </ul>
                                                        </nav>
                                                    </div>
                                               </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="closed">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="get" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="closedtxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="closedsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="closedsearchdept" class="form-control select2">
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
                                                                <select name="location" id="closedsearchlocation" class="form-control select2">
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

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="closedsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn5" value="Search" id="closedsearchbtn" class="btn btn-success">
                                                                     <a href="manpower_recruiter_management.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows2">
                                                                       <option value="10">10</option>
                                                                       <option value="25">25</option>
                                                                       <option value="50">50</option>
                                                                       <option value="100">100</option>
                                                                       <option value="200">200</option>
                                                                       <option value="5000">Show ALL Rows</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                    <input type="text" id="search_input_closed" onkeyup="FilterkeyWord_closed_table()" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon mb-1" style="width: fit-content; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="dropdown_table1">
                                                                        <div class="toggles" id="chkboxDiv2">
                                                                           <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                            <label><span>Slno</span> <input type="checkbox" name="slnocol2"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno2" ></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle2"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol2"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry2"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde2"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce2"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol2"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol2"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol2"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn2"></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl4">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol3">Sl No</th>
                                                            <th class="text-center pi sorting jrno3">JR No</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center">Job Location</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center">No. Of Position Required</th>
                                                            <th class="text-center">No. Of Position Filled</th>
                                                            <th class="text-center">Req Status</th>
                                                            <th class="text-center">Recruiter</th>
                                                            <th class="text-center viewp sorting oprtn4">Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="closed_list_data_show">
                                                        <?php
                                                        $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x, `manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`stage_no`='1' AND z.`cancel_aprval_status` = '1' ORDER BY x.`id` DESC");
                                                        
                                                        $k = 1;
                                                        while($fetch3 = mysqli_fetch_object($query3)) {
                                                            ?>
                                                            <tr> 
                                                                <td class="slnocol3"><?php echo $k; ?></td> 
                                                                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                                                                <td class="datecol3"> 
                                                                    <?php 
                                                                    $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on; 
                                                                    ?>  
                                                                </td>
                                                                <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                                                                <td class="deptcol3">
                                                                    <?php
                                                                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                                                                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                                                                    echo $dept_ftch3->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="paygrde3">
                                                                    <?php
                                                                    $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                                                                    $lctn_ftch3 = mysqli_fetch_object($query11);
                                                                    echo $lctn_ftch3->lname; 
                                                                    ?>
                                                                </td>
                                                                <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                                                                <td class="paygrde3"><?php echo $fetch3->no_of_pos; ?></td>

                                                                <td class="paygrde3"><?php echo 'n/a'; ?></td>

                                                                <td class="paygrde3" style="font-weight:bold;" ><?php echo 'COMPLETED'; ?></td>
                                                                <td>
                                                                    <?php 
                                                                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                                                        $empdtlsm = mysqli_fetch_object($rec); 
                                                                        echo $empdtlsm->name;
                                                                    ?>   
                                                                </td>
                                                                <td class="oprtn4 text-center">
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_cancel_manpwr_recruiter.php?id=<?php echo $fetch3->jrno; ?>&tabId=closedtab' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-info btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                            $k++; 
                                                            } ?>
                                                    </tbody>
                                                </table>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="rows_count">Showing 1 to 10 of 30 entries</div>
                                                </div>

                                                <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                                    <div class='pagination-container'>
                                                        <nav>
                                                            <ul class="pagination">
                                                                <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>
                                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                                <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                                <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                            </ul>
                                                        </nav>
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
       
        <center><?php require_once('../new_footer.php'); ?></center>

		<!-- live search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#livesearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var livetxtfrmdate1 = $("#livetxtfrmdate1").val();
                        var livesearchjob = $("#livesearchjob").val();
                        var livesearchdept = $("#livesearchdept").val();
                        var livesearchlocation = $("#livesearchlocation").val();
                        var livesearchexperience = $("#livesearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {my_action_live: "getliveFltrList",livetxtfrmdate1: livetxtfrmdate1,livesearchjob: livesearchjob,livesearchdept: livesearchdept,livesearchlocation: livesearchlocation,livesearchexperience: livesearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#live_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- live search tab filter end-->

        <!-- closed search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#closedsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var closedtxtfrmdate1 = $("#closedtxtfrmdate1").val();
                        var closedsearchjob = $("#closedsearchjob").val();
                        var closedsearchdept = $("#closedsearchdept").val();
                        var closedsearchlocation = $("#closedsearchlocation").val();
                        var closedsearchexperience = $("#closedsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {my_action_closed: "getclosedFltrList",closedtxtfrmdate1: closedtxtfrmdate1,closedsearchjob: closedsearchjob,closedsearchdept: closedsearchdept,closedsearchlocation: closedsearchlocation,closedsearchexperience: closedsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#closed_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- closed search tab filter end-->

        <script>
            //tooltip mouseover PDF xsl
            $(function () {
               $('[data-toggle="tooltip"]').tooltip()

               $('.timepkr').datetimepicker({
                    allowInputToggle: true,
                    showClose: true,
                    showClear: true,
                    showTodayButton: true,
                    format: "DD/MM/YYYY",
                    //format: "DD/MM/YYYY hh:mm:ss A",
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
            });
            //End tooltip mouseover PDF xsl

            // $("#data_Tbl").dataTable();
            $('.checkAll').change(function() {
                if (this.checked) {
                    $('.listing_tableID th, .listing_tableID td').addClass('actv');
                    $('.toggles :checkbox').prop('checked', true); 
                }
                else {
                    $('.listing_tableID th, .listing_tableID td').removeClass('actv');
                    $('.toggles :checkbox').prop('checked', false); 
                }
            });

            $(document).ready(function () {
                $('.listing_tableID th, .listing_tableID td').addClass('actv');
                $('.toggles :checkbox').prop('checked', true);
      
                let $form = $('.toggles');

                function toggleColumn(event) {
                    let $checkbox = $(event.target);
                    let value = $checkbox.val();
                    let $target = $(`.${value}`);
                    if ($checkbox.is(':checked')) {
                        $target.addClass('actv');
                    }
                    else {
                        $target.removeClass('actv');
                        $('.checkAll:checkbox').prop('checked', false);
                    }
                }
                $form.on('change', toggleColumn);
                    $('#closeddataexcelformat').hide();
                    $('#livedataexcelformat').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn3",
                            name: "Data",
                            filename: "live_data",
                        });
                        location.reload(true);
                    });

                    $('#closeddatapdfformat').hide();
                    $('#livedatapdfformat').click(function(){
                    $('.oprtn3').hide();

                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    location.reload(true);
                });


                $('#livetab').click(function(){
                    $('#livedataexcelformat').show();
                    $('#closeddataexcelformat').hide();
                    $('#livedataexcelformat').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn3",
                            name: "Data",
                            filename: "live_data",
                        });
                        location.reload(true);
                    });

                    $('#livedatapdfformat').show();
                    $('#closeddatapdfformat').hide();
                    $('#livedatapdfformat').click(function(){
                    $('.oprtn2').hide();

                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    location.reload(true);
                });
                });

                $('#closedtab').click(function() {
                    $('#closeddataexcelformat').show();
                    $('#livedataexcelformat').hide();
                    $('#closeddataexcelformat').click(function(){
                        $("#dataTbl4").table2excel({
                            exclude: ".oprtn4",
                            name: "Data",
                            filename: "closed_data",
                        });
                        location.reload(true);
                    });

                        $('#closeddatapdfformat').show();
                        $('#livedatapdfformat').hide();
                    $('#closeddatapdfformat').click(function(){
                        
                        $('.oprtn4').hide();
                        var divToPrint = document.getElementById("dataTbl4");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

            });

            $(".table_filtericon").click("on", function(){
                $(".dropdown_table1").toggleClass("open");
            });

            $(function (){
                var $chk2 = $("#chkboxDiv2 input:checkbox"); // cache the selector
                var $tbl2 = $("#dataTbl2");
             
                $chk2.prop('checked', true); // check all checkboxes when page loads
             
                $chk2.click(function () {
                    var colToHide2 = $tbl2.find("." + $(this).attr("name"));
                    $(colToHide2).toggle();
                });
            });

            $(function (){
                var $chk5 = $("#chkboxDiv5 input:checkbox"); // cache the selector
                var $tbl5 = $("#dataTbl5");
             
                $chk5.prop('checked', true); // check all checkboxes when page loads
             
                $chk5.click(function () {
                    var colToHide5 = $tbl5.find("." + $(this).attr("name"));
                    $(colToHide5).toggle();
                });
            });
        </script>

        <!-- live search type script -->
        <script type="text/javascript">
            // Approve Table search script
            function FilterkeyWord_live_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_live");
               var input_value = document.getElementById("search_input_live").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl3");
                  tr = table.getElementsByTagName("tr");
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

        <!-- closed search type script -->
        <script type="text/javascript">
            // Approve Table search script
            function FilterkeyWord_closed_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_closed");
               var input_value = document.getElementById("search_input_closed").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl4");
                  tr = table.getElementsByTagName("tr");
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
    </body>
</html>

