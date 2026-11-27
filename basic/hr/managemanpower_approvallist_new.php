<?php require_once('../auth.php'); ?>
<?php require_once '../new_header.php' ?>
<!-- <script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script> -->
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php include('../approvalmatrixfunction.php'); ?>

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
                                          <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" id="alltab">All</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='1' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-approved" data-toggle="tab" aria-expanded="false" id="approvedtab">Approved (<?php echo $total_results->status; ?>)</a>
                                          </li>
                                          <li class="">
                                            <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $url = 'hr/managemanpower_approvallist_new.php';
                                                $menuid = getMenuById($con,$url);
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='6' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-cancel" data-toggle="tab" aria-expanded="false" id="canceltab">Cancel (<?php echo $total_results->status; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`= '3' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" id="rechecktab">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $url = 'hr/managemanpower_approvallist_new.php';
                                                $menuid = getMenuById($con,$url);
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='4' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                             <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">My Manpower Recruitment</h5>
                                        <marquee><p class="mb-0 text-danger">My Manpower Recruitment || My Manpower Recruitment</p></marquee>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">

                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="apprvdatapdfformat" data-placement="top" title="Download Approve PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="canceldatapdfformat" data-placement="top" title="Download Cancel PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="recheckdatapdfformat" data-placement="top" title="Download Recheck PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" style="display: none;" id="holddatapdfformat" data-placement="top" title="Download Hold PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>


                                            <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="apprvdataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with approve field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="canceldataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with cancel field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="recheckdataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with recheck field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="holddataexcelformat" style="display: none;" data-toggle="tooltip" data-placement="top" title="Download Excel with hold field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                            <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                                           <a href="manpreq.php" class="btn btn-primary btn-xs fw-bolder">Form page</a>
                                            <a href="../new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="tab-content">

                                        <div class="tab-pane fade active in" id="listing_reqtab">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate1" id="txtfrmdate1" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows1" id="maxRows">
                                                                       <option value="">Select</option>
                                                                       <option value="5000">ALL</option>
                                                                       <option value="10">10</option>
                                                                       <option value="25">25</option>
                                                                       <option value="50">50</option>
                                                                       <option value="100">100</option>
                                                                       <option value="200">200</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="form-group input-group">
                                                                      <input type="text" id="search_input_all" onkeyup="FilterkeyWord_alldata_table()" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="dropdown_table1">
                                                                        <div class="toggles" id="chkboxDiv1">
                                                                            <!-- <label><span>All</span> <input type="checkbox" name="checkAllbox" class="checkAll"></label> -->
                                                                            <label><span>Slno</span> <input type="checkbox" name="slnocol"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno" ></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jrtitle"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptcol"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrde"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnce"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstbycol"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="stscol"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="datecol"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="oprtn"></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div> 
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="dataTbl1">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="sn sorting slnocol">Sl No</th>
                                                            <th class="text-center pi sorting jrno">JR No</th>
                                                            <th class="invoicenum sorting jrtitle">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol">Department</th>
                                                            <th class="text-center piinvoicedate sorting categry">Category</th>
                                                            <th class="text-center status sorting paygrde">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnce">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstbycol">Request By</th>
                                                            <th class="text-center operations sorting stscol">Status</th>
                                                            <th class="text-center viewp sorting datecol">Date</th>
                                                            <th class="text-center viewp sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

    

                                                    <tbody id="all_list_data_show">
                                                        <?php
                                                            $sql1 = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'";
                                                            $query = mysqli_query($con, $sql1);
                                                        $i = 1;
                                                        while($fetch = mysqli_fetch_object($query))
                                                        {?>
                                                            <tr> 
                                                                <td class="slnocol"><?php echo $i; ?></td> 
                                                                <td class="jrno"><?php echo $fetch->jrno; ?></td>
                                                                <td class="jrtitle"><?php echo $fetch->job_title; ?></td>
                                                                <td class="deptcol">
                                                                    <?php 
                                                                    $dept_qry = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch->dept_id);
                                                                    $dept_ftch = mysqli_fetch_object($dept_qry);
                                                                    echo $dept_ftch->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="categry"><?php echo $fetch->indept_prom; ?></td>

                                                                <td class="paygrde"><?php echo $fetch->expected_ctc; ?></td>

                                                                <td class="exprnce"><?php echo $fetch->experience; ?></td>

                                                                <td class="rqstbycol">
                                                                    <?php
                                                                    $emp_qry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch->req_meb_id);
                                                                    $emp_ftch = mysqli_fetch_object($emp_qry);
                                                                    echo $emp_ftch->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="stscol">
                                                                    <?php
                                                                        $stage_no = $fetch->aprove_stage;
                                                                        $stat = $fetch->apprv_status;
                                                                        $created_by = $fetch->req_meb_id;
                                                                        $project_id='';
                                                                        $subproj_id='';
                                                                        $request_amount='';
                                                                        if(($stat == '0') || ($stat == '2')){
                                                                            $url = 'hr/managemanpower_approvallist_new.php';
                                                                            $menuid = getMenuById($con,$url);// provide menu id
                                                                            $dept_id = getdeptid($con,$created_by);
                                                                            $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                                                                        }else {
                                                                           $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch->id, $stat ,'message_by');
                                                                        }
                                                                         echo $data;
                                                                    ?> 
                                                                </td>

                                                                <td class="datecol"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="oprtn text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <?php if($fetch->apprv_status == 0 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                                                                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Edit</b></a>" ;
                                                                     }else if($fetch->apprv_status == 3 && $fetch->req_meb_id == $_SESSION['ERP_SESS_ID']){
                                                                     echo  "<a href='manpreq.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-success btn-xs'><b>Recheck</b></a>" ;
                                                                     }?>
                                                                </td>
                                                            </tr> 
                                                            <?php 
                                                            $i++;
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
                                                            </ul>
                                                        </nav>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab-info-approved">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate3" id="apprvtxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="apprvsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="apprvsearchdept" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="apprvsearchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="apprvsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn3" id="apprvsearchbtn" value="Search" class="btn btn-success">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-default">      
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
                                                            <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                            <th class="text-center rwqno sorting deptcol3">Department</th>
                                                            <th class="text-center piinvoicedate sorting categry3">Category</th>
                                                            <th class="text-center status sorting paygrde3">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstbycol3">Request By</th>
                                                            <th class="text-center operations sorting stscol3">Status</th>
                                                            <th class="text-center viewp sorting datecol3">Date</th>
                                                            <th class="text-center viewp sorting oprtn3">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="apprv_list_data_show">
                                                        <?php
                                                        $query3 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='1' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY id DESC"); //AND x.`aprove_stage`='2'
                                                        
                                                        $k = 1;
                                                        while($fetch3 = mysqli_fetch_object($query3)) {
                                                            ?>
                                                            <tr> 
                                                                <td class="slnocol3"><?php echo $k; ?></td> 
                                                                <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                                                                <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                                                                <td class="deptcol3">
                                                                    <?php
                                                                    $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                                                                    $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                                                                    echo $dept_ftch3->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="categry3"><?php echo $fetch3->indept_prom; ?></td>

                                                                <td class="paygrde3"><?php echo $fetch3->expected_ctc; ?></td>

                                                                <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                                                                <td class="rqstbycol3">
                                                                    <?php
                                                                    $emp_qry3 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch3->req_meb_id);
                                                                    $emp_ftch3 = mysqli_fetch_object($emp_qry3);
                                                                    echo $emp_ftch3->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="stscol3">
                                                                    <?php 
                                                                        $stage_no = $fetch3->aprove_stage;
                                                                        $stat = $fetch3->apprv_status;
                                                                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch3->id, $stat ,'message_by');
                                                                        echo $data;
                                                                    ?>  
                                                                </td>

                                                                <!-- <td><?php echo $fetch->apprv_status; ?></td> -->
                                                                <td class="datecol3"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="oprtn3 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch3->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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


                                        <div class="tab-pane fade" id="tab-info-cancel">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <!-- <label for="pname">Form Date</label> -->
                                                                    <div class="input-group">
                                                                      <input type="text" name="txtfrmdate4" id="canceltxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="cancelsearchjob" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="cancelsearchdept" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="cancelsearchexpctc" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="cancelsearchexperience" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="submit" name="srcbtn4" value="Search" id="cancelsearchbtn" class="btn btn-success">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-default">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="selnumrows4">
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
                                                                    <input type="text" id="search_input_cancel" onkeyup="FilterkeyWord_cancel_table()" placeholder="Search.." class="form-control">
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
                                                                        <div class="toggles" id="chkboxDiv4">
                                                                            <label><span>All</span> <input type="checkbox" name="slrno4"></label>
                                                                            <label><span>JR No</span> <input type="checkbox" name="jrno4"></label>
                                                                            <label><span>Job Title</span> <input type="checkbox" name="jobtitleno4"></label>
                                                                            <label><span>Department</span> <input type="checkbox" name="deptno4"></label>
                                                                            <label><span>Category</span> <input type="checkbox" name="categry4"></label>
                                                                            <label><span>Expected CTC</span> <input type="checkbox" name="paygrade4"></label>
                                                                            <label><span>Experience</span> <input type="checkbox" name="exprnc4"></label>
                                                                            <label><span>Request By</span> <input type="checkbox" name="rqstby4"></label>
                                                                            <label><span>Status</span> <input type="checkbox" name="sts4"></label>
                                                                            <label><span>Date</span> <input type="checkbox" name="dt4"></label>
                                                                            <label><span>Operation</span> <input type="checkbox" name="optrn4"></label>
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
                                                            <th class="sn sorting slrno4">Sl No</th>
                                                            <th class="text-center pi sorting jrno4">JR No</th>
                                                            <th class="invoicenum sorting jobtitleno4">Job Title</th>
                                                            <th class="text-center rwqno sorting deptno4">Department</th>
                                                            <th class="text-center piinvoicedate sorting categry4">Category</th>
                                                            <th class="text-center status sorting paygrade4">Expected CTC</th>
                                                            <th class="text-center platform sorting exprnc4">Experience (In Month)</th>
                                                            <th class="text-center engineversion sorting rqstby4">Request By</th>
                                                            <th class="text-center operations sorting sts4">Status</th>
                                                            <th class="text-center viewp sorting dt4">Date</th>
                                                            <th class="text-center viewp sorting optrn4">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="cancel_list_data_show">
                                                        <?php
                                                        $query4 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='6' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY id DESC"); 
                                                        $m = 1;
                                                        while($fetch4 = mysqli_fetch_object($query4)) {
                                                                $stage_no = $fetch4->aprove_stage;
                                                                $stat = $fetch4->apprv_status;
                                                            ?>
                                                            <tr> 
                                                                <td class="slrno4"><?php echo $m; ?></td> 
                                                                <td class="jrno4"><?php echo $fetch4->jrno; ?></td>
                                                                <td class="jobtitleno4"><?php echo $fetch4->job_title; ?></td>
                                                                <td class="deptno4">
                                                                    <?php 
                                                                    $dept_qry4 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch4->dept_id);
                                                                    $dept_ftch4 = mysqli_fetch_object($dept_qry4);
                                                                    echo $dept_ftch4->dept_name; 
                                                                    ?>
                                                                </td>

                                                                <td class="categry4"><?php echo $fetch4->indept_prom; ?></td>

                                                                <td class="paygrade4"><?php echo $fetch4->expected_ctc; ?></td>

                                                                <td class="exprnc4"><?php echo $fetch4->experience; ?></td>

                                                                <td class="rqstby4">
                                                                    <?php
                                                                    $emp_qry4 = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id=".$fetch4->req_meb_id);
                                                                    $emp_ftch4 = mysqli_fetch_object($emp_qry4);
                                                                    echo $emp_ftch4->fullname; 
                                                                    ?>
                                                                </td>

                                                                <td class="sts4">
                                                                    <?php 
                                                                        $stage_no = $fetch4->aprove_stage;
                                                                        $stat = $fetch4->apprv_status;
                                                                        $data = statuswithother($con, 'hr_manpowerreq_message','manpwr_id', $fetch4->id, $stat ,'message_by');
                                                                        echo $data;
                                                                    ?>  
                                                                </td>

                                                                <td class="dt4"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch4->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="optrn4 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch4->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                </td>
                                                            </tr> 
                                                            <?php 
                                                            $m++; 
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
                                                                      <input type="text" name="txtfrmdate5" id="rechecktxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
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
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-default">      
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
                                                        
                                                            $query5 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3' AND x.`req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "' ORDER BY id DESC"); 
                                                        
                                                            $n = 1;
                                                            while($fetch5 = mysqli_fetch_object($query5)){
                                                            $stage_no = $fetch5->aprove_stage;
                                                            $stat = $fetch5->apprv_status;
                                                            ?>
                                                            <tr> 
                                                                <td class="slno5"><?php echo $m; ?></td> 
                                                                <td class="jrno5"><?php echo $fetch5->jrno; ?></td>
                                                                <td class="jobtitle"><?php echo $fetch5->job_title; ?></td>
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
                                                                    <a href="viewmanp.php?id=<?php echo $fetch5->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <a href="manpreq.php?id=<?php echo $fetch5->id; ?>" style="text-decoration:none;border: 2px solid;" class="btn btn-secondary btn-xs"><b>Recheck</b></a>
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
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-default">      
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
                                                                            <label><span>Operation</span> <input type="checkbox" name="optr6"></label>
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
                                                            $query6 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY id DESC"); 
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
                                                                    $dept_qry6 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch6->dept_id);
                                                                    $dept_ftch6 = mysqli_fetch_object($dept_qry6);
                                                                    echo $dept_ftch6->dept_name; 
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

                                                                <!-- <td><?php echo $fetch->apprv_status; ?></td> -->
                                                                <td class="dt5"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch6->created_on)); echo $new_date_created_on ?></td>

                                                                <td class="optr6 text-center">
                                                                    <a href="viewmanp.php?id=<?php echo $fetch6->id; ?>&tabId=listing_reqtab" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <!-- <?php if($fetch->apprv_status !== 'Cancelled'){?>
                                                                    <a href="manpreq.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                    <?php }?> -->
                                                                    <?php 
                                                                    $hrID = array("215","1","74","2","312","24","12","449","577");

                                                                    if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
                                                                    { 
                                                                        if($fetch6->apprv_status == 'Pending') { 
                                                                        ?>
                                                                        <!-- <a href="manpreq_approval.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Approval</b></a> -->
                                                                        <?php 
                                                                        } 
                                                                    }?>

                                                                    <?php 
                                                                    if($fetch6->apprv_status == 'Cancelled'){?>
                                                                        <a href="#?id=<?php echo $fetch6->id; ?>" style="text-decoration:none;background-color:#70483c;color:white;" class="btn btn-secondary btn-xs" onClick="showMessage();"><b>Cancelled</b></a>  
                                                                    <?php 
                                                                    }?>
                                                                    <!-- <br>
                                                                    <div style="padding-top:2px;">

                                                                    <?php 
                                                                    $hrID = array("24","215","1","74","2","312","449","460","577");
                                                                    if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
                                                                        if($fetch1->apprv_status == 'Approved'){
                                                                            $a = mysqli_query($con, "SELECT * FROM `hr_job_description` WHERE mnpwr_req_id =". $fetch1->id);
                                                                            if(mysqli_num_rows($a) > 0){
                                                                            ?>
                                                                            <button class="btn btn-success" style="text-decoration:none;font-weight:700;" onClick="showMsg();">Job Description Added</button>
                                                                    <?php }
                                                                    else{?>
                                                                    <a href="jobdes.php?idc=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Add Job Description</b></a>
                                                                    <?php }}
                                                                    }?>
                                                                    </div> -->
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
       
        <center><?php require_once('../new_footer.php'); ?></center>

        <!-- all search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#Searchalldata').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var txtfrmdate1 = $("#txtfrmdate1").val();
                        var searchjob = $("#searchjob").val();
                        var searchdept = $("#searchdept").val();
                        var searchexpctc = $("#searchexpctc").val();
                        var searchexperience = $("#searchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {action: "getFltrList",txtfrmdate1: txtfrmdate1,searchjob: searchjob,searchdept: searchdept,searchexpctc: searchexpctc,searchexperience: searchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#all_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- all search tab filter end-->

        <!-- approve search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#apprvsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var apprvtxtfrmdate1 = $("#apprvtxtfrmdate1").val();
                        var apprvsearchjob = $("#apprvsearchjob").val();
                        var apprvsearchdept = $("#apprvsearchdept").val();
                        var apprvsearchexpctc = $("#apprvsearchexpctc").val();
                        var apprvsearchexperience = $("#apprvsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {action_approve: "getApprvFltrList",apprvtxtfrmdate1: apprvtxtfrmdate1,apprvsearchjob: apprvsearchjob,apprvsearchdept: apprvsearchdept,apprvsearchexpctc: apprvsearchexpctc,apprvsearchexperience: apprvsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#apprv_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- approve search tab filter end-->

        <!-- cancel search tab filter start-->
            <script>
                $(document).ready(function() {
                    $('#cancelsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var canceltxtfrmdate1 = $("#canceltxtfrmdate1").val();
                        var cancelsearchjob = $("#cancelsearchjob").val();
                        var cancelsearchdept = $("#cancelsearchdept").val();
                        var cancelsearchexpctc = $("#cancelsearchexpctc").val();
                        var cancelsearchexperience = $("#cancelsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_search_data.php',
                            data: {action_cancel: "getCancelFltrList",canceltxtfrmdate1: canceltxtfrmdate1,cancelsearchjob: cancelsearchjob,cancelsearchdept: cancelsearchdept,cancelsearchexpctc: cancelsearchexpctc,cancelsearchexperience: cancelsearchexperience},
                                success: function(response) {
                                console.log(response);
                                $('#cancel_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- cancel search tab filter end-->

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
                            data: {action_recheck: "getRecheckFltrList",rechecktxtfrmdate1: rechecktxtfrmdate1,rechecksearchjob: rechecksearchjob,rechecksearchdept: rechecksearchdept,rechecksearchexpctc: rechecksearchexpctc,rechecksearchexperience: rechecksearchexperience},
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
                            data: {action_hold: "getHoldFltrList",holdtxtfrmdate1: holdtxtfrmdate1,holdsearchjob: holdsearchjob,holdsearchdept: holdsearchdept,holdsearchexpctc: holdsearchexpctc,holdsearchexperience: holdsearchexperience},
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
                $('#dataexcelformat').click(function(){
                    $("#dataTbl1").table2excel({
                        exclude: ".oprtn",
                        name: "Data",
                        filename: "my_manpower_recruitment_all_data",
                    });
                    location.reload(true);
                });

                $('#datapdfformat').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl1");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    location.reload(true);
                });

                $('#alltab').click(function() {
                    $('#dataexcelformat').show();
                    $('#apprvdataexcelformat').hide();
                    $('#canceldataexcelformat').hide();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').hide();
                    $('#dataexcelformat').click(function(){
                        $("#dataTbl1").table2excel({
                            exclude: ".oprtn",
                            name: "Data",
                            filename: "my_manpower_recruitment_all_data",
                        });
                        location.reload(true);
                    });

                        $('#datapdfformat').show();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                    $('#datapdfformat').click(function(){
                        
                        $('.oprtn').hide();
                        var divToPrint = document.getElementById("dataTbl1");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

                $('#approvedtab').click(function() {
                    $('#dataexcelformat').hide();
                    $('#apprvdataexcelformat').show();
                    $('#canceldataexcelformat').hide();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').hide();
                    $('#apprvdataexcelformat').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn3",
                            name: "Data",
                            filename: "my_manpower_recruitment_approve_data",
                        });
                        location.reload(true);
                    });

                    $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').show();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                    $('#apprvdatapdfformat').click(function(){
                        $('.oprtn3').hide();
                        var divToPrint = document.getElementById("dataTbl3");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

                $('#canceltab').click(function() {
                    $('#dataexcelformat').hide();
                    $('#apprvdataexcelformat').hide();
                    $('#canceldataexcelformat').show();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').hide();
                    $('#canceldataexcelformat').click(function(){
                        $("#dataTbl4").table2excel({
                            exclude: ".optrn4",
                            name: "Data",
                            filename: "my_manpower_recruitment_cancel_data",
                        });
                        location.reload(true);
                    });
                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').show();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                    $('#canceldatapdfformat').click(function(){
                        $('.optrn4').hide();
                        var divToPrint = document.getElementById("dataTbl4");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                        location.reload(true);
                    });
                });

                $('#rechecktab').click(function() {
                    $('#dataexcelformat').hide();
                    $('#apprvdataexcelformat').hide();
                    $('#canceldataexcelformat').hide();
                    $('#recheckdataexcelformat').show();
                    $('#holddataexcelformat').hide();
                    $('#recheckdataexcelformat').click(function(){
                        $("#dataTbl5").table2excel({
                            exclude: ".optr5",
                            name: "Data",
                            filename: "my_manpower_recruitment_recheck_data",
                        });
                        location.reload(true);
                    });
                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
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
                    $('#dataexcelformat').hide();
                    $('#apprvdataexcelformat').hide();
                    $('#canceldataexcelformat').hide();
                    $('#recheckdataexcelformat').hide();
                    $('#holddataexcelformat').show();
                    $('#holddataexcelformat').click(function(){
                        $("#dataTbl6").table2excel({
                            exclude: ".optr6",
                            name: "Data",
                            filename: "my_manpower_recruitment_hold_data",
                        });
                        location.reload(true);
                    });

                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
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
                var $chk = $("#chkboxDiv1 input:checkbox"); // cache the selector
                var $tbl = $("#dataTbl1");
             
                $chk.prop('checked', true); // check all checkboxes when page loads
             
                $chk.click(function () {
                    var colToHide = $tbl.find("." + $(this).attr("name"));
                    $(colToHide).toggle();
                });
            });

            $(function (){
                var $chk3 = $("#chkboxDiv3 input:checkbox"); // cache the selector
                var $tbl3 = $("#dataTbl3");
             
                $chk3.prop('checked', true); // check all checkboxes when page loads
             
                $chk3.click(function () {
                    var colToHide3 = $tbl3.find("." + $(this).attr("name"));
                    $(colToHide3).toggle();
                });
            });

            $(function (){
                var $chk4 = $("#chkboxDiv4 input:checkbox"); // cache the selector
                var $tbl4 = $("#dataTbl4");
             
                $chk4.prop('checked', true); // check all checkboxes when page loads
             
                $chk4.click(function () {
                    var colToHide4 = $tbl4.find("." + $(this).attr("name"));
                    $(colToHide4).toggle();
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
            function FilterkeyWord_alldata_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_all");
               var input_value = document.getElementById("search_input_all").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl1");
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

            // Cancel Table search script
            function FilterkeyWord_cancel_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_cancel");
               var input_value = document.getElementById("search_input_cancel").value;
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

