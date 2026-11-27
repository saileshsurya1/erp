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
                                    <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                                        <ul class="nav nav-tabs">
                                          <?php 
                                                 $sessionid = $_SESSION['ERP_SESS_ID'];
                                                 $url = 'hr/managemanpower_approvallist_new.php';
                                                 $menuid = getMenuById($con,$url);
                                                 $totl = gettotal_pendingcount($con,'manpower_recruiter_assignment','cancel_aprval_status','stage_no',$menuid,'','reqst_by','mnpwr_recruiter_assn_hstry');
                                          ?>  
                                          <li class="active"><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab">My Pendings (<?php echo $totl[0]; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status`= '3' AND `approve_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" id="rechecktab">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $menuid = getMenuById($con,$url);
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `manpower_recruiter_assignment` WHERE `cancel_aprval_status`='4' AND `approve_by`='$sessionid'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 text-center">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Recruiter Cancel Management</h5>
                                        <marquee><p class="mb-0 text-danger">Recruiter Cancel Management || Recruiter Cancel Management</p></marquee>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="pendingdatapdfformat" data-placement="top" title="Download PDF Data"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" id="pendingdataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel Data"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                            <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                                           <!-- <a href="manpreq.php" class="btn btn-primary btn-xs fw-bolder">Form page</a> -->
                                            <a href="../new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="listing_reqtab2">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" id="cancelpendingtxtfrmdate1" name="txtfrmdate3" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="cancelpendingsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="cancelpendingsearchdept" class="form-control select2">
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
                                                                <select name="location" id="cancelpendingsearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="cancelpendingsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn3" id="cancelpendingsearchbtn" value="Search" class="btn btn-success">
                                                                     <a href="<?php $_SERVER['PHP_SELF']; ?>" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows3">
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
                                                                    <input type="text" id="search_input_approve" onkeyup="FilterkeyWord_approve_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv3">
                                                                           <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                            <label><span>Sl no</span> <input type="checkbox" name="slnocol3"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno3"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle3"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol3"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry3"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde3"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce3"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol3"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol3"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol3"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn3"></label>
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

                                                    <tbody id="cancel_pending_list_data_show">
                                                        <?php
                                                            $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND (z.`cancel_aprval_status`='0' OR z.`cancel_aprval_status`='2')");
                                                        
                                                            $k = 1;
                                                            while($fetch3 = mysqli_fetch_object($query3)) {
                                                                    $emp_id = $_SESSION['ERP_SESS_ID'];
                                                                    $stage_no = $fetch3->stage_no;
                                                                    $stat = $fetch3->cancel_aprval_status;
                                                                    $url = 'hr/managemanpower_approvallist_new.php';
                                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                                    $dept_id = getdeptid($con,$fetch3->req_meb_id);
                                                                    $prj_id = $subprj_id = $requestamt = '';
                                                                    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                                                                    $getapproval=mysqli_fetch_object($approval_sqry);
                                                                    $parent_id = $getapproval->id;
                                                                    $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                                    $stage_number = mysqli_num_rows($approval_sqrydtls1);
                                                                    
                                                                    if($stage_number==0){
                                                                        $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                                                                        $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                                                                        $dtls_emp_type = $getapproval_final->emp_type;
                                                                    }else{
                                                                        $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                                        $getapproval_emp=mysqli_fetch_object($approval_emp);
                                                                        $dtls_emp_type = $getapproval_emp->emp_type;
                                                                    }

                                                                    $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$fetch3->req_meb_id);
                                                                    $appr_arr=explode(",",$approvar);
                                                                    if(in_array($emp_id,$appr_arr)){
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

                                                                <td class="paygrde3" style="color:green;font-weight:bold;">
                                                                    <?php echo "IN PROGRESS"; ?>
                                                                </td>
                                                                <td>
                                                                    <?php 
                                                                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                                                        $empdtlsm = mysqli_fetch_object($rec); 
                                                                        echo $empdtlsm->name;
                                                                    ?>   
                                                                    </td>
                                                                <td class="oprtn3 text-center">
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                            }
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
                                        <div class="tab-pane fade" id="tab-info-recheck">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" id="cancelrechecktxtfrmdate1" name="txtfrmdate3" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="cancelrechecksearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="cancelrechecksearchdept" class="form-control select2">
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
                                                                <select name="location" id="cancelrechecksearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="cancelrechecksearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn3" id="cancelrechecksearchbtn" value="Search" class="btn btn-success">
                                                                     <a href="<?php $_SERVER['PHP_SELF']; ?>" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows3">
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
                                                                    <input type="text" id="search_input_approve" onkeyup="FilterkeyWord_approve_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv3">
                                                                           <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                            <label><span>Sl no</span> <input type="checkbox" name="slnocol3"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno3"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle3"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol3"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry3"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde3"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce3"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol3"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol3"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol3"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn3"></label>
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

                                                    <tbody id="cancel_recheck_list_data_show">
                                                        <?php
                                                            $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='3'");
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

                                                                <td class="paygrde3" style="color:green;font-weight:bold;">
                                                                    <?php echo "IN PROGRESS"; ?>
                                                                </td>
                                                                <td>
                                                                    <?php 
                                                                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                                                        $empdtlsm = mysqli_fetch_object($rec); 
                                                                        echo $empdtlsm->name;
                                                                    ?>   
                                                                    </td>
                                                                <td class="oprtn3 text-center">
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>&tabId=rechecktab' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                            }
                                                            $k++; 
                                                            ?>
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
                                        <div class="tab-pane fade" id="tab-info-hold">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" id="cancelholdtxtfrmdate1" name="txtfrmdate3" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="cancelholdsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="cancelholdsearchdept" class="form-control select2">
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
                                                                <select name="location" id="cancelholdsearchlocation" class="form-control select2">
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
                                                                   <input type="text" name="srcexperience" id="cancelholdsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn3" id="cancelholdsearchbtn" value="Search" class="btn btn-success">
                                                                     <a href="<?php $_SERVER['PHP_SELF']; ?>" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows3">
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
                                                                    <input type="text" id="search_input_approve" onkeyup="FilterkeyWord_approve_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv3">
                                                                           <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                            <label><span>Sl no</span> <input type="checkbox" name="slnocol3"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno3"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle3"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol3"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry3"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde3"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce3"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol3"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol3"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol3"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn3"></label>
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

                                                    <tbody id="cancel_hold_list_data_show">
                                                        <?php
                                                            $query3 = mysqli_query($con, "SELECT x.*,z.* FROM `hr_manpower_requisition` x,`manpower_recruiter_assignment` z WHERE  x.`id` = z.`manpwr_req_id` AND z.`cancel_aprval_status`='4'");
                                                        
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

                                                                <td class="paygrde3" style="color:green;font-weight:bold;">
                                                                    <?php echo "IN PROGRESS"; ?>
                                                                </td>
                                                                <td>
                                                                    <?php 
                                                                    $rec = mysqli_query($con, "SELECT y.id,y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fetch3->recruiter_id' UNION (SELECT y.id,x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch3->recruiter_id')");
                                                                        $empdtlsm = mysqli_fetch_object($rec); 
                                                                        echo $empdtlsm->name;
                                                                    ?>   
                                                                    </td>
                                                                <td class="oprtn3 text-center">
                                                                    <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_manage_cancel_assignment.php?id=<?php echo $fetch3->manpwr_req_id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                            }
                                                            $k++; 
                                                            ?>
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

		<!-- pending search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#cancelpendingsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var cancelpendingtxtfrmdate1 = $("#cancelpendingtxtfrmdate1").val();
                        var cancelpendingsearchjob = $("#cancelpendingsearchjob").val();
                        var cancelpendingsearchdept = $("#cancelpendingsearchdept").val();
                        var cancelpendingsearchlocation = $("#cancelpendingsearchlocation").val();
                        var cancelpendingsearchexperience = $("#cancelpendingsearchexperience").val();

                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {cancel_pending: "getCancelPendingFltrList",cancelpendingtxtfrmdate1: cancelpendingtxtfrmdate1,cancelpendingsearchjob: cancelpendingsearchjob,cancelpendingsearchdept: cancelpendingsearchdept,cancelpendingsearchlocation: cancelpendingsearchlocation,cancelpendingsearchexperience: cancelpendingsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#cancel_pending_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- pending search tab filter end-->

        <!-- recheck search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#cancelrechecksearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var cancelrechecktxtfrmdate1 = $("#cancelrechecktxtfrmdate1").val();
                        var cancelrechecksearchjob = $("#cancelrechecksearchjob").val();
                        var cancelrechecksearchdept = $("#cancelrechecksearchdept").val();
                        var cancelrechecksearchlocation = $("#cancelrechecksearchlocation").val();
                        var cancelrechecksearchexperience = $("#cancelrechecksearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {my_action_cancel_recheck: "getCancelRecheckFltrList",cancelrechecktxtfrmdate1: cancelrechecktxtfrmdate1,cancelrechecksearchjob: cancelrechecksearchjob,cancelrechecksearchdept: cancelrechecksearchdept,cancelrechecksearchlocation: cancelrechecksearchlocation,cancelrechecksearchexperience: cancelrechecksearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#cancel_recheck_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- recheck search tab filter end-->

        <!-- hold search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#cancelholdsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var cancelholdtxtfrmdate1 = $("#cancelholdtxtfrmdate1").val();
                        var cancelholdsearchjob = $("#cancelholdsearchjob").val();
                        var cancelholdsearchdept = $("#cancelholdsearchdept").val();
                        var cancelholdsearchlocation = $("#cancelholdsearchlocation").val();
                        var cancelholdsearchexperience = $("#cancelholdsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {my_action_cancel_hold: "getCancelHoldFltrList",cancelholdtxtfrmdate1: cancelholdtxtfrmdate1,cancelholdsearchjob: cancelholdsearchjob,cancelholdsearchdept: cancelholdsearchdept,cancelholdsearchlocation: cancelholdsearchlocation,cancelholdsearchexperience: cancelholdsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#cancel_hold_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- hold search tab filter end-->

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

                     $('#pendingdataexcelformat').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn3",
                            name: "Data",
                            filename: "manage_assignment_data",
                        });
                        location.reload(true);
                    });

                    $('#pendingdatapdfformat').click(function(){
                        $('.oprtn3').hide();

                        var divToPrint = document.getElementById("dataTbl3");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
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

        <!-- all search type script -->
        <script type="text/javascript">
            // Approve Table search script
            function FilterkeyWord_approve_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_approve");
               var input_value = document.getElementById("search_input_approve").value;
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
    </body>
</html>

