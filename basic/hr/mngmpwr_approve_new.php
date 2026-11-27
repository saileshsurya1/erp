<?php require_once('../auth.php'); ?>
<?php require_once '../new_header.php' ?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php include('../approvalmatrixfunction.php'); ?>


<!-- status changed from 5 to 6 everywhere -->
<?php
    if(isset($_POST['approvedata1'])){
        $id = $_POST['approve1_id'];
        $message = mysqli_real_escape_string($con, $_POST['message']);

        $created_on = date('Y-m-d H:i:s');

        $user_id = $_SESSION['ERP_SESS_ID'];

        $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET aprove_stage = '1' WHERE jrno =".$id);
        $query1 = "INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',1)";
        $sql = mysqli_query($con, $query1);
    }
?>

<?php
if(isset($_POST['approvedata']))
{
    $id = $_POST['approve_id'];
    $approval = '1';
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $created_on = date('Y-m-d H:i:s');
    $user_id = $_SESSION['ERP_SESS_ID'];
    
    $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '$approval' WHERE jrno =".$id);
    $query1 = "INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id',2)";
    $sql = mysqli_query($con, $query1);
    
    if($upqry){
   
        $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = '1'"); 
           if($approval == '1'){
           //include_once('telegram/tlgrm_apprv_req.php');
        }

        $msg = "Manpower Requisition Request is Approved";
        // header("Location:mngmpwr_approve.php");
        //header("refresh:1;url=mngapproveod.php");
    }
}?>

<?php
if(isset($_POST['rejectdata']))
{
    $id = $_POST['reject_id'];
    $approval = '6';
   
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $created_on = date('Y-m-d H:i:s');
   
    $user_id = $_SESSION['ERP_SESS_ID'];
   
    $dept_qry = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE jrno =".$id);
    $dept_ftch = mysqli_fetch_object($dept_qry);
    $status_stage1 = $dept_ftch->aprove_stage; 
    $status_stage = $dept_ftch->apprv_status; 
    if($status_stage1 == ''){
        $stage = 1;
    }
    else if($status_stage1 == 1){
        $stage = 2;
    }
    
    $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '$approval' WHERE jrno=".$id);
    $query1 = "INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
    $sql = mysqli_query($con, $query1);
    if($upqry)
    {
        $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = '6'"); 
        if($approval == '6'){
            //include_once('telegram/tlgrm_apprv_req.php');
        }
        $msg = "Manpower Requisition Request is Cancelled";
        // header("Location:mngmpwr_approve.php");
       //header("refresh:1;url=mngapproveod.php");
    }
}
?>

<?php
if(isset($_POST['recheckdata']))
{
    $id = $_POST['recheck_id'];
    $approval = '3';
    $message = mysqli_real_escape_string($con , $_POST['message']);
    $created_on = date('Y-m-d H:i:s');
    $user_id = $_SESSION['ERP_SESS_ID'];
   
    $dept_qry = mysqli_query($con, "SELECT * FROM hr_manpower_requisition WHERE jrno =".$id);
    $dept_ftch = mysqli_fetch_object($dept_qry);
    $status_stage1 = $dept_ftch->aprove_stage; 
    $status_stage = $dept_ftch->apprv_status; 
    if($status_stage1 == ''){
        $stage = 1;
    }
    else if($status_stage1 == 1){
        $stage = 2;
    }
    
    $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET apprv_status = '$approval' WHERE jrno=".$id);
    $query1 = "INSERT INTO hr_manpowerreq_message (manpwr_id,massages,created_on,message_by,stage) VALUES ('$id','$message','$created_on','$user_id','$stage')";
    $sql = mysqli_query($con, $query1);

    if($upqry){
        $upqry = mysqli_query($con, "UPDATE hr_manpower_requisition SET is_job_des_added = 'Pending' WHERE jrno=".$id." AND `apprv_status` = '3'"); 
        if($approval == '3'){
            //include_once('telegram/tlgrm_apprv_req.php');
        }
        $msg = "Manpower Requisition Request is Rechecked";
        // header("Location:mngmpwr_approve.php");
        //header("refresh:1;url=mngapproveod.php");
    }
}?>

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
                                                 $totl = gettotal_pendingcount($con,'hr_manpower_requisition','apprv_status','aprove_stage',$menuid,'','req_meb_id','hr_manpowerreq_message');
                                            ?>
                                          <li class="active"><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab">My Pendings (<?php echo $totl[0]; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`= '3' AND `approve_by`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" id="rechecktab">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $menuid = getMenuById($con,$url);
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='4' AND `approve_by`='$sessionid'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Manpower Recruitment Approval</h5>
                                        <marquee><p class="mb-0 text-danger">Manpower Recruitment Approval || Manpower Recruitment Approval</p></marquee>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="pendingdatapdfformat" data-placement="top" title="Download Pending PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="recheckdatapdfformat" data-placement="top" title="Download Recheck PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="holddatapdfformat" data-placement="top" title="Download Hold PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>


                                            <a class="btn btn-social-icon" id="pendingdataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with pending field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="recheckdataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with recheck field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="holddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with hold field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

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
                                                    <form class="" name="search" method="get" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate2" id="pendingtxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="pendingsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="pendingsearchdept" class="form-control select2">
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

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexpctc" id="pendingsearchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="pendingsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn5" value="Search" id="pendingsearchbtn" class="btn btn-success">
                                                                     <a href="mngmpwr_approve_new.php" class="btn btn-default">      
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
                                                                    <input type="text" id="search_input_pending" onkeyup="FilterkeyWord_pending_table()" placeholder="Search.." class="form-control">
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
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl2">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol2">Sl No</th>
                                                            <th class="text-center pi sorting jrno2">JR No</th>
                                                            <th class="invoicenum sorting jrtitle2">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol2">Department</th>
                                                            <th class="text-center piinvoicedate sorting categry2">Category</th>
                                                            <th class="text-center status sorting paygrde2">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnce2">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstbycol2">Request By</th>
                                                            <th class="text-center operations sorting stscol2">Status</th>
                                                            <th class="text-center viewp sorting datecol2">Date</th>
                                                            <th class="text-center viewp sorting oprtn2">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="pending_list_data_show">
                                                        <?php
                                                        $query1 = mysqli_query($con, "SELECT * FROM `hr_manpower_requisition` where `apprv_status`='0' OR `apprv_status`='2' ORDER BY id DESC");
                                                        $numchk=mysqli_num_rows($query1);
                                                        $j = 1;
                                                        while($fetch1 = mysqli_fetch_object($query1))
                                                        {
                                                            $stage_no=$fetch1->aprove_stage;
                                                            $stat = $fetch1->apprv_status;
                                                            $createddate = $fetch1->created_on;
                                                            $created_by=$fetch1->req_meb_id;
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
                                                            $dept_id=getdeptid($con,$created_by);
                                                            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                                                            $appr_arr=explode(",",$approvar);
                                                            $emp_id = $_SESSION['ERP_SESS_ID'];
                                                            if(in_array($emp_id,$appr_arr)){
                                                           
                                                        ?>
                                                            <tr> 
                                                                <td class="slnocol2"><?php echo $j; ?></td> 
                                                                <td class="jrno2"><?php echo $fetch1->jrno; ?></td>
                                                                <td class="jrtitle2"><?php echo $fetch1->job_title; ?></td>
                                                                <td class="deptcol2">
                                                                    <?php 
                                                                    $dept_qry1 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch1->dept_id);
                                                                    $dept_ftch1 = mysqli_fetch_object($dept_qry1);
                                                                    echo $dept_ftch1->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="categry2"><?php echo $fetch1->indept_prom; ?></td>

                                                                <td class="paygrde2"><?php echo $fetch1->expected_ctc; ?></td>

                                                                <td class="exprnce2"><?php echo $fetch1->experience; ?></td>

                                                                <td class="rqstbycol2">
                                                                    <?php
                                                                    $emp_qry1 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch1->req_meb_id);
                                                                    $emp_ftch1 = mysqli_fetch_object($emp_qry1);
                                                                    echo $emp_ftch1->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="stscol2">
                                                                    <?php
                                                                        $stage_no = $fetch1->aprove_stage;
                                                                        $stat = $fetch1->apprv_status;
                                                                        if(($stat == '0') || ($stat != '6')){
                                                                        $url = 'hr/managemanpower_approvallist_new.php';
                                                                        $menuid = getMenuById($con,$url);// provide menu id
                                                                        $dept_id = getdeptid($con,$_SESSION['ERP_SESS_ID']);
                                                                        $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id='',$subproj_id='',$dept_id,$request_amount='',$fetch1->req_meb_id);
                                                                        echo $data;
                                                                        }else if($stat == '1'){
                                                                           $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch1->id, $stat ,'message_by');
                                                                           echo $data;
                                                                        }

                                                                    ?>
                                                                </td>

                                                                <td class="datecol2"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch1->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="oprtn2 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr> 
                                                            <?php 
                                                           }
                                                            $j++; 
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
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate5"  id="rechecktxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="rechecksearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="rechecksearchdept" class="form-control select2">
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

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexpctc" id="rechecksearchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="rechecksearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn5" value="Search" id="rechecksearchbtn" class="btn btn-success">
                                                                     <a href="mngmpwr_approve_new.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows5">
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
                                                                    <input type="text" id="search_input_recheck" onkeyup="FilterkeyWord_recheck_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv5">
                                                                            <label><span>All</span> <input type="checkbox" name="slno5"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno5"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jobtitle5"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptno5"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="ctgry5"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrd5"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnc5"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstdby5"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="sts5"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="dt5"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="optr5"></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl5">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slno5">Sl</th>
                                                            <th class="text-center pi sorting jrno5">JR No</th>
                                                            <th class="invoicenum sorting jobtitle5">Job Title</th>
                                                            <th class="text-center rwqno sorting deptno5">Department</th>
                                                            <th class="text-center piinvoicedate sorting ctgry5">Category</th>
                                                            <th class="text-center status sorting paygrd5">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnc5">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstdby5">Request By</th>
                                                            <th class="text-center operations sorting sts5">Status</th>
                                                            <th class="text-center viewp sorting dt5">Date</th>
                                                            <th class="text-center viewp sorting optr5">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="recheck_list_data_show">
                                                        <?php
                                                            $query5 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3' AND x.`approve_by`= '" .$_SESSION['ERP_SESS_ID']. "' ORDER BY id DESC"); 
                                                            $n = 1;
                                                            while($fetch5 = mysqli_fetch_object($query5)){
                                                            $stage_no = $fetch5->aprove_stage;
                                                            $stat = $fetch5->apprv_status;
                                                            ?>
                                                            <tr> 
                                                                <td class="slno5"><?php echo $m; ?></td> 
                                                                <td class="jrno5"><?php echo $fetch5->jrno; ?></td>
                                                                <td class="jobtitle5"><?php echo $fetch5->job_title; ?></td>
                                                                <td class="deptno5">
                                                                    <?php 
                                                                    $dept_qry5 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch5->dept_id);
                                                                    $dept_ftch5 = mysqli_fetch_object($dept_qry5);
                                                                    echo $dept_ftch5->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="ctgry5"><?php echo $fetch5->indept_prom; ?></td>

                                                                <td class="paygrd5"><?php echo $fetch5->expected_ctc; ?></td>

                                                                <td class="exprnc5"><?php echo $fetch5->experience; ?></td>

                                                                <td class="rqstdby5">
                                                                    <?php
                                                                    $emp_qry5 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch5->req_meb_id);
                                                                    $emp_ftch5 = mysqli_fetch_object($emp_qry5);
                                                                    echo $emp_ftch5->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="sts5">
                                                                    <?php 
                                                                        $stage_no = $fetch5->aprove_stage;
                                                                        $stat = $fetch5->apprv_status;
                                                                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch5->id, $stat ,'message_by');
                                                                           echo $data;
                                                                    ?>   
                                                                </td>

                                                                <td class="dt5"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch5->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="optr5 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch5->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <?php if ($fetch5->req_meb_id == $_SESSION['ERP_SESS_ID'] ) { ?>
                                                                        <a href="manpreq.php?id=<?php echo $fetch5->id; ?>" style="text-decoration:none;border: 2px solid;" class="btn btn-secondary btn-xs"><b>Recheck</b></a>
                                                                   <?php } ?>
                                                                    
                                                                </td>
                                                            </tr> 
                                                            <?php 
                                                            $n++; 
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

                                        <div class="tab-pane fade" id="tab-info-hold">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate5" id="holdtxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="holdsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="holdsearchdept" class="form-control select2">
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

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexpctc" id="holdsearchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="holdsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn6" id="holdsearchbtn" value="Search" class="btn btn-success">
                                                                     <a href="mngmpwr_approve_new.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows5">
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
                                                                    <input type="text" id="search_input_hold" onkeyup="FilterkeyWord_hold_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv5">
                                                                            <label><span>All</span> <input type="checkbox" name="slno5"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno5"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jobtitle5"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptno5"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="ctgry5"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrd5"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnc5"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstdby5"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="sts5"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="dt5"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="optr5"></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl6">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slno5">Sl</th>
                                                            <th class="text-center pi sorting jrno5">JR No</th>
                                                            <th class="invoicenum sorting jobtitle5">Job Title</th>
                                                            <th class="text-center rwqno sorting deptno5">Department</th>
                                                            <th class="text-center piinvoicedate sorting ctgry5">Category</th>
                                                            <th class="text-center status sorting paygrd5">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnc5">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstdby5">Request By</th>
                                                            <th class="text-center operations sorting sts5">Status</th>
                                                            <th class="text-center viewp sorting dt5">Date</th>
                                                            <th class="text-center viewp sorting optr6">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="hold_list_data_show">
                                                        <?php
                                                        $sessionid = $_SESSION['ERP_SESS_ID'];
                                                        $query6 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4' AND `approve_by`='$sessionid' ORDER BY id DESC"); 
                                                        $n = 1;
                                                        while($fetch6 = mysqli_fetch_object($query6)){
                                                                $stage_no = $fetch6->aprove_stage;
                                                                $stat = $fetch6->apprv_status;
                                                               
                                                            ?>
                                                            <tr> 
                                                                <td class="slno5"><?php echo $m; ?></td> 
                                                                <td class="jrno5"><?php echo $fetch6->jrno; ?></td>
                                                                <td class="jobtitle5"><?php echo $fetch6->job_title; ?></td>
                                                                <td class="deptno5">
                                                                    <?php 
                                                                    $dept_qry5 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch6->dept_id);
                                                                    $dept_ftch5 = mysqli_fetch_object($dept_qry5);
                                                                    echo $dept_ftch5->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="ctgry5"><?php echo $fetch6->indept_prom; ?></td>

                                                                <td class="paygrd5"><?php echo $fetch6->expected_ctc; ?></td>

                                                                <td class="exprnc5"><?php echo $fetch6->experience; ?></td>

                                                                <td class="rqstdby5">
                                                                    <?php
                                                                    $emp_qry5 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch6->req_meb_id);
                                                                    $emp_ftch5 = mysqli_fetch_object($emp_qry5);
                                                                    echo $emp_ftch5->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="sts5">
                                                                    <?php 
                                                                        $stage_no = $fetch6->aprove_stage;
                                                                        $stat = $fetch6->apprv_status;
                                                                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch6->id, $stat ,'message_by');
                                                                           echo $data;
                                                                    ?>   
                                                                </td>

                                                                <td class="dt5"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch6->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="optr6 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch6->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr> 
                                                            <?php 
                                                            $n++; 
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
            <?php //require_once('../footer.php'); ?>
       
        <center><?php require_once('../new_footer.php'); ?></center>

        <!-- pending search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#pendingsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var pendingtxtfrmdate1 = $("#pendingtxtfrmdate1").val();
                        var pendingsearchjob = $("#pendingsearchjob").val();
                        var pendingsearchdept = $("#pendingsearchdept").val();
                        var pendingsearchexpctc = $("#pendingsearchexpctc").val();
                        var pendingsearchexperience = $("#pendingsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {my_action_pending: "getPendingFltrList",pendingtxtfrmdate1: pendingtxtfrmdate1,pendingsearchjob: pendingsearchjob,pendingsearchdept: pendingsearchdept,pendingsearchexpctc: pendingsearchexpctc,pendingsearchexperience: pendingsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#pending_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- pending search tab filter end-->

        <!-- recheck search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#rechecksearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var rechecktxtfrmdate1 = $("#rechecktxtfrmdate1").val();
                        var rechecksearchjob = $("#rechecksearchjob").val();
                        var rechecksearchdept = $("#rechecksearchdept").val();
                        var rechecksearchexpctc = $("#rechecksearchexpctc").val();
                        var rechecksearchexperience = $("#rechecksearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {my_action_recheck: "getRecheckFltrList",rechecktxtfrmdate1: rechecktxtfrmdate1,rechecksearchjob: rechecksearchjob,rechecksearchdept: rechecksearchdept,rechecksearchexpctc: rechecksearchexpctc,rechecksearchexperience: rechecksearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#recheck_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- recheck search tab filter end-->

        <!-- hold search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#holdsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var holdtxtfrmdate1 = $("#holdtxtfrmdate1").val();
                        var holdsearchjob = $("#holdsearchjob").val();
                        var holdsearchdept = $("#holdsearchdept").val();
                        var holdsearchexpctc = $("#holdsearchexpctc").val();
                        var holdsearchexperience = $("#holdsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {my_action_hold: "getHoldFltrList",holdtxtfrmdate1: holdtxtfrmdate1,holdsearchjob: holdsearchjob,holdsearchdept: holdsearchdept,holdsearchexpctc: holdsearchexpctc,holdsearchexperience: holdsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#hold_list_data_show').html(response);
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

                    $('#pendingdataexcelformat').show();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').hide();
                    $('#pendingdataexcelformat').click(function(){
                        $("#dataTbl2").table2excel({
                            exclude: ".oprtn2",
                            name: "Data",
                            filename: "manpower_recruitment_approval_pending_data",
                        });
                        location.reload(true);
                    });

                        $('#pendingdatapdfformat').show();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                $('#pendingdatapdfformat').click(function(){
                    $('.oprtn2').hide();

                    var divToPrint = document.getElementById("dataTbl2");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    location.reload(true);
                });

                $('#pendingtab').click(function() {
                    $('#pendingdataexcelformat').show();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').hide();
                    $('#pendingdataexcelformat').click(function(){
                        $("#dataTbl2").table2excel({
                            exclude: ".oprtn2",
                            name: "Data",
                            filename: "manpower_recruitment_approval_pending_data",
                        });
                        location.reload(true);
                    });

                        $('#pendingdatapdfformat').show();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                    $('#pendingdatapdfformat').click(function(){
                        
                        $('.oprtn2').hide();
                        var divToPrint = document.getElementById("dataTbl2");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

                $('#rechecktab').click(function() {
                    $('#pendingdataexcelformat').hide();
                    $('#recheckdataexcelformat').show();
                    $('#holddataexcelformat').hide();
                    $('#recheckdataexcelformat').click(function(){
                        $("#dataTbl5").table2excel({
                            exclude: ".optr5",
                            name: "Data",
                            filename: "all_manpower_recruitment_recheck_data",
                        });
                        location.reload(true);
                    });
                        $('#pendingdatapdfformat').hide();
                        $('#recheckdatapdfformat').show();
                        $('#holddatapdfformat').hide();
                    $('#recheckdatapdfformat').click(function(){
                        
                        $('.optr5').hide();
                        var divToPrint = document.getElementById("dataTbl5");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

                $('#holdtab').click(function() {
                    $('#pendingdataexcelformat').hide();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').show();
                    $('#holddataexcelformat').click(function(){
                        $("#dataTbl6").table2excel({
                            exclude: ".optr6",
                            name: "Data",
                            filename: "all_manpower_recruitment_hold_data",
                        });
                        location.reload(true);
                    });

                        $('#pendingdatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').show();
                    $('#holddatapdfformat').click(function(){
                        $('.optr6').hide();
                        var divToPrint = document.getElementById("dataTbl6");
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

        <!-- all search type script -->
        <script type="text/javascript">
            // All Table search script
           

            // Pending Table search script
            function FilterkeyWord_pending_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_pending");
               var input_value = document.getElementById("search_input_pending").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl2");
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

            // Recheck Table search script
            function FilterkeyWord_recheck_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_recheck");
               var input_value = document.getElementById("search_input_recheck").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl5");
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

            // Hold Table search script
            function FilterkeyWord_hold_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_hold");
               var input_value = document.getElementById("search_input_hold").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl6");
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

