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

        <title>Manpower Recruitment Raise : Suryam Group</title>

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
                                          <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" id="alltab" onclick="get_mnpwr_lstdtls('all_tab');">All</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='1' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-approved" data-toggle="tab" aria-expanded="false" id="approvedtab" onclick="get_mnpwr_lstdtls('aprv_tab');">Approved (<?php echo $total_results->status; ?>)</a>
                                          </li>
                                          <li class="">
                                            <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $url = 'hr/managemanpower_approvallist_new.php';
                                                $menuid = getMenuById($con,$url);
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='6' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-cancel" data-toggle="tab" aria-expanded="false" id="canceltab" onclick="get_mnpwr_lstdtls('cncl_tab');">Cancel (<?php echo $total_results->status; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`= '3' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                 $total_results = mysqli_fetch_object($result);
                                            ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" id="rechecktab" onclick="get_mnpwr_lstdtls('rchk_tab');">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $url = 'hr/managemanpower_approvallist_new.php';
                                                $menuid = getMenuById($con,$url);
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='4' AND `req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                             <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="get_mnpwr_lstdtls('hold_tab');">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                        <input type="hidden" name="alltabValue" id="alltabValue" value="">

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

                                            <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForManp()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                            <!-- <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a> -->
                                           <a href="manpreq.php" class="btn btn-primary btn-xs fw-bolder">Raise page</a>

                                           <!-- to push different dynamic input values based on tabs -->
                                           <input type="hidden" name="exc" value="" id="excID">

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
                                                                      <input type="text" name="frmdate" id="frmdate_all_tab" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="todate_all_tab" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob_all_tab" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept_all_tab" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc_all_tab" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience_all_tab" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="get_mnpwr_lstdtls('all_tab','',0)">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-info">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="maxRows" onChange="get_mnpwr_lstdtls('all_tab')">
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
                                                                      <input type="text" id="all_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('all_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_all_tab mb-1" onclick="column_sorting('all_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_all_tab">
                                                                        <div class="toggles" id="chkboxDiv_all_tab">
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
                                                <table class="table table-striped table-bordered table-hover w-100 all_tab_fltr_data" id="dataTbl1">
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
                                                                $all_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'";
                                                            ?>
                                                        </tbody>
                                                </table>
                                                <div class="rows_count"></div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab-info-approved">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="frmdate" id="frmdate_aprv_tab" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="todate_aprv_tab" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob_aprv_tab" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept_aprv_tab" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc_aprv_tab" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience_aprv_tab" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="get_mnpwr_lstdtls('aprv_tab','',0)">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-info">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="aprv_maxRows" onChange="get_mnpwr_lstdtls('aprv_tab')">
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
                                                                      <input type="text" id="aprv_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('aprv_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_aprv_tab mb-1" style="width: fit-content;  display: block;" data-toggle="dropdown" onclick="column_sorting('aprv_tab')" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_aprv_tab">
                                                                        <div class="toggles" id="chkboxDiv_aprv_tab">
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
                                                <table class="table table-striped table-bordered table-hover w-100 aprv_tab_fltr_data" id="dataTbl3">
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
                                                            <th class="text-center viewp sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="apprv_list_data_show">
                                                        <?php
                                                            $aprv_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='1' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'";
                                                        ?>
                                                    </tbody>
                                                </table>

                                                <div class="rows_count"></div>
                                                
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab-info-cancel">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="frmdate" id="frmdate_cncl_tab" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="todate_cncl_tab" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob_cncl_tab" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept_cncl_tab" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc_cncl_tab" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience_cncl_tab" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="get_mnpwr_lstdtls('cncl_tab','',0)">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-info">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="cncl_maxRows" onChange="get_mnpwr_lstdtls('cncl_tab')">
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
                                                                      <input type="text" id="cncl_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('cncl_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_cncl_tab mb-1" onclick="column_sorting('cncl_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_cncl_tab">
                                                                        <div class="toggles" id="chkboxDiv_cncl_tab">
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
                                                <table class="table table-striped table-bordered table-hover w-100  cncl_tab_fltr_data" id="dataTbl4">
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
                                                            <th class="text-center viewp sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="cancel_list_data_show">
                                                        <?php
                                                            $cncl_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='6' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'"; 
                                                        ?>
                                                    </tbody>
                                                </table>

                                                <div class="rows_count"></div>
                                                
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
                                                                      <input type="text" name="frmdate" id="frmdate_rchk_tab" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="todate_rchk_tab" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob_rchk_tab" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept_rchk_tab" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc_rchk_tab" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience_rchk_tab" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="get_mnpwr_lstdtls('rchk_tab','',0)">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-info">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="rchk_maxRows" onChange="get_mnpwr_lstdtls('rchk_tab')">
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
                                                                      <input type="text" id="rchk_tab_search_input_all" onkeyup="FilterkeyWord_alldata_table('rchk_tab')" placeholder="Search.." class="form-control">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="dropdown">
                                                                    <span class="table_filtericon_rchk_tab mb-1" onclick="column_sorting('rchk_tab')" style="width: fit-content;  display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>

                                                                    <div class="fltr dropdown_table_rchk_tab">
                                                                        <div class="toggles" id="chkboxDiv_rchk_tab">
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
                                                <table class="table table-striped table-bordered table-hover w-100 rchk_tab_fltr_data" id="dataTbl5">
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
                                                            <th class="text-center viewp sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="recheck_list_data_show">
                                                        <?php
                                                            $rchk_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3' AND x.`req_meb_id`= '" .$_SESSION['ERP_SESS_ID']. "'"; 
                                                        ?>
                                                    </tbody>
                                                </table>

                                                    <div class="rows_count"></div>
                                                
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="tab-info-hold">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <form class="" name="search" method="post" action="">
                                                        <div class="form-row">
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="frmdate" id="frmdate_hold_tab" class="form-control timepkr" placeholder="Form Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <div class="input-group">
                                                                      <input type="text" name="txttodate2" id="todate_hold_tab" class="form-control timepkr" value="" placeholder="To Date">
                                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcjobtitle" id="searchjob_hold_tab" placeholder="Job Title" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                    <select name="srcdepartment" id="searchdept_hold_tab" class="form-control select2">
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
                                                                   <input type="text" name="srcexpctc" id="searchexpctc_hold_tab" placeholder="Expected CTC" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                                <div class="form-group mb-1">
                                                                   <input type="text" name="srcexperience" id="searchexperience_hold_tab" placeholder="Experience" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="text-center">
                                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="get_mnpwr_lstdtls('hold_tab','',0)">
                                                                     <a href="managemanpower_approvallist_new.php" class="btn btn-info">      
                                                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                                   
                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                                <div class="num_rows">
                                                                    <!--Show Numbers Of Rows -->
                                                                    <select class="form-control" name="state" id="hold_maxRows" onChange="get_mnpwr_lstdtls('hold_tab')">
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
                                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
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
                                                <table class="table table-striped table-bordered table-hover w-100 hold_tab_fltr_data" id="dataTbl6">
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
                                                            <th class="text-center viewp sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="hold_list_data_show">
                                                        <?php
                                                            $hold_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4' AND x.`req_meb_id`='" . $_SESSION['ERP_SESS_ID'] . "'"; 
                                                        ?>
                                                    </tbody>
                                                </table>

                                                <div class="rows_count"></div>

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
                    if (tabId == 'all_tab') {
                      table = document.getElementById("dataTbl1");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'aprv_tab') {
                      table = document.getElementById("dataTbl3");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'cncl_tab') {
                      table = document.getElementById("dataTbl4");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'rchk_tab') {
                      table = document.getElementById("dataTbl5");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'hold_tab') {
                      table = document.getElementById("dataTbl6");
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

        <!-- for search & pagination start -->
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
                tab_listdata = 'all_tab';
                $('#alltabValue').val(tab_listdata);
                get_mnpwr_lstdtls(tab_listdata);
            });

            function get_mnpwr_lstdtls(tab_listdata='',current, start){
                $('#alltabValue').val(tab_listdata);
                if(tab_listdata == ''){
                    var tab_listdata = $('#alltabValue').val();
                }

                $('.'+tab_listdata+'_fltr_data td, .'+tab_listdata+'_fltr_data th').show();
                $('.dropdown_table_'+tab_listdata+' .toggles :checkbox').prop('checked', true);

                var query = "";  
                var orderby = " ORDER BY x.`created_on` DESC";
                var pgNo =  current; 
                var frmdate = $("#frmdate"+'_'+tab_listdata).val();
                var newfrmDate = convertDateFormat(frmdate);

                var todate = $("#todate"+'_'+tab_listdata).val();
                var newtoDate = convertDateFormat(todate);

                var searchjob = $("#searchjob"+'_'+tab_listdata).val();
                var searchdept = $("#searchdept"+'_'+tab_listdata).val();
                var searchexpctc = $("#searchexpctc"+'_'+tab_listdata).val();
                var searchexperience = $("#searchexperience"+'_'+tab_listdata).val();
                if(tab_listdata == 'all_tab'){
                    var limit = $('#maxRows').val();
                   query = "<?php echo $all_result; ?>";  
                } else if (tab_listdata == 'aprv_tab') {
                    var limit = $('#aprv_maxRows').val();
                   query = "<?php echo $aprv_result; ?>";
                } else if (tab_listdata == 'cncl_tab') {
                    var limit = $('#cncl_maxRows').val();
                   query = "<?php echo $cncl_result; ?>"; 
                } else if (tab_listdata == 'rchk_tab') {
                    var limit = $('#rchk_maxRows').val();
                   query = "<?php echo $rchk_result; ?>"; 
                } else if (tab_listdata == 'hold_tab') {
                    var limit = $('#hold_maxRows').val();
                   query = "<?php echo $hold_result; ?>";  
                }
               if(newfrmDate !== null && newtoDate !== null){
                  query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
               } else if(newfrmDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newfrmDate+'%'+"'";
               }else if(newtoDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newtoDate+'%'+"'";
               }
               if(searchjob!=''){
                  query += " AND x.`job_title` LIKE '"+'%'+searchjob+'%'+"'";
               } 
               if(searchdept!=''){
                query += " AND x.`dept_id`='"+searchdept+"'";
               }
               if(searchexpctc!=''){
                  query += " AND x.`expected_ctc` LIKE '"+'%'+searchexpctc+'%'+"'";
               }
               if(searchexperience!=''){
                  query += " AND x.`experience` LIKE '"+'%'+searchexperience+'%'+"'";
               }
               query += orderby;
                $.ajax({
                    type: 'POST',
                    url: 'get_manpower_data.php',
                    data: {action: tab_listdata,query:query,page:pgNo,limit:limit,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);

                        $('tbody').html(obj['tbl']);
                        $('.rows_count').html(obj['pgHtml']);
                    }
                });
            }
            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              var tab_listdata = $('#alltabValue').val();
              get_mnpwr_lstdtls(tab_listdata,current);
            }
        </script>
        <!-- for search & pagination end -->

        <!-- for pdf & excel script start -->
            <script type="text/javascript">
            let num = '';

                $(document).ready(function() {

                    num = $('input[name="exc"]').val('1').val(); // value set for excel

                    $('#dataexcelformat').unbind('click').click(function(){
                        $("#dataTbl1").table2excel({
                            exclude: ".oprtn",
                            name: "Data",
                            filename: "my_manpower_recruitment_all_data",
                        });
                    });

                    $('#datapdfformat').unbind('click').click(function(){
                        $('.oprtn').hide();

                        var divToPrint = document.getElementById("dataTbl1");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                    });

                    $('#alltab').click(function() {

                        num = $('input[name="exc"]').val('1').val(); // value set for excel

                        $('#dataexcelformat').show();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#dataexcelformat').unbind('click').click(function(){
                            $("#dataTbl1").table2excel({
                                exclude: ".oprtn",
                                name: "Data",
                                filename: "my_manpower_recruitment_all_data",
                            });
                        });

                        $('#datapdfformat').show();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                        $('#datapdfformat').unbind('click').click(function(){
                            
                            $('.oprtn').hide();
                            var divToPrint = document.getElementById("dataTbl1");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#approvedtab').click(function() {

                        num = $('input[name="exc"]').val('2').val(); // value set for excel

                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').show();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#apprvdataexcelformat').unbind('click').click(function(){
                            $("#dataTbl3").table2excel({
                                exclude: ".oprtn3",
                                name: "Data",
                                filename: "my_manpower_recruitment_approve_data",
                            });
                        });

                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').show();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                        $('#apprvdatapdfformat').unbind('click').click(function(){
                            $('.oprtn3').hide();
                            var divToPrint = document.getElementById("dataTbl3");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#canceltab').click(function() {

                        num = $('input[name="exc"]').val('3').val(); // value set for excel

                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').show();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#canceldataexcelformat').unbind('click').click(function(){
                            $("#dataTbl4").table2excel({
                                exclude: ".optrn4",
                                name: "Data",
                                filename: "my_manpower_recruitment_cancel_data",
                            });
                        });
                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').show();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').hide();
                        $('#canceldatapdfformat').unbind('click').click(function(){
                            $('.optrn4').hide();
                            var divToPrint = document.getElementById("dataTbl4");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#rechecktab').click(function() {

                        num = $('input[name="exc"]').val('4').val(); // value set for excel
                        
                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').show();
                        $('#holddataexcelformat').hide();
                        $('#recheckdataexcelformat').unbind('click').click(function(){
                            $("#dataTbl5").table2excel({
                                exclude: ".optr5",
                                name: "Data",
                                filename: "my_manpower_recruitment_recheck_data",
                            });
                        });
                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').show();
                        $('#holddatapdfformat').hide();
                        $('#recheckdatapdfformat').unbind('click').click(function(){
                            
                            $('.optr5').hide();
                            var divToPrint = document.getElementById("dataTbl5");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#holdtab').click(function() {

                        num = $('input[name="exc"]').val('5').val(); // value set for excel

                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').show();
                        $('#holddataexcelformat').unbind('click').click(function(){
                            $("#dataTbl6").table2excel({
                                exclude: ".optr6",
                                name: "Data",
                                filename: "my_manpower_recruitment_hold_data",
                            });
                        });

                        $('#datapdfformat').hide();
                        $('#apprvdatapdfformat').hide();
                        $('#canceldatapdfformat').hide();
                        $('#recheckdatapdfformat').hide();
                        $('#holddatapdfformat').show();
                        $('#holddatapdfformat').unbind('click').click(function(){
                            $('.optr6').hide();
                            var divToPrint = document.getElementById("dataTbl6");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                });
            </script>
        <!-- for pdf & excel script start -->

    <!-- download excel for all data -->
    <script type="text/javascript">
        function excelWithAllForManp(){
            var excId = document.querySelector('#excID').value;
            window.location.href="manpower_excel_report.php?action='mnpwr_raise'&exctabid="+excId;
        }
    </script>
