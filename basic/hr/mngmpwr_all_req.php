<?php 
require_once('../auth.php');
require_once '../new_header.php';
include('../approvalmatrixfunction.php');
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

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
           .table_column_filter_all_tab2,
           .table_column_filter_aprv_tab2,
           .table_column_filter_cncl_tab2,
           .table_column_filter_rchk_tab2,
           .table_column_filter_hold_tab2
           {
               right: 0;
               padding: 0;
               box-shadow: unset;
               border: unset;
               top: 60px;
               position: absolute;
               z-index: 9999;
               display: none;
           }
           .table_column_filter_all_tab2.open,
           .table_column_filter_aprv_tab2.open,
           .table_column_filter_cncl_tab2.open,
           .table_column_filter_rchk_tab2.open,
           .table_column_filter_hold_tab2.open
           {
                display:block;
           }
           #alldataTbl1 th,
           #aprvdataTbl3 th,
           #cncldataTbl4 th,
           #recheckdataTbl5 th,
           #holdTbl6 th,
           #alldataTbl1 td,
           #aprvdataTbl3 td,
           #cncldataTbl4 td,
           #recheckdataTbl5 td,
           #holdTbl6 td 
           {
                white-space: nowrap;
           }

           #alldataTbl1 th.actv,#aprvdataTbl3 th.actv,#cncldataTbl4 th.actv,#recheckdataTbl5 th.actv,#holdTbl6 th.actv,
           #alldataTbl1 td.actv,#aprvdataTbl3 td.actv,#cncldataTbl4 td.actv,#recheckdataTbl5 td.actv,#holdTbl6 td.actv {
                display: table-cell; white-space: nowrap;
           }

           .table_column_filter_all_tab2 .toggles input,.table_column_filter_aprv_tab2 .toggles input,.table_column_filter_cncl_tab2 .toggles input,.table_column_filter_rchk_tab2 .toggles input,.table_column_filter_hold_tab2 .toggles input {
               margin: 0;
               margin-right: 10px;
           }

           .table_column_filter_all_tab2 .toggles span,.table_column_filter_aprv_tab2 .toggles span,.table_column_filter_cncl_tab2 .toggles,.table_column_filter_rchk_tab2 .toggles span,.table_column_filter_hold_tab2 .toggles span {
                font-size: 12px;
           }
           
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
           #alldataTbl1 thead, #aprvdataTbl3 thead, #cncldataTbl4 thead, #recheckdataTbl5 thead, #holdTbl6 thead{
                position: sticky;
                top: 50px;
                z-index: 999;
                background: #f9f9f9;
           }
           .table-responsive {
                overflow-x: unset;
           }
            @media (min-width: 320px) and (max-width: 767px){
                #alldataTbl1 thead, #aprvdataTbl3 thead, #cncldataTbl4 thead, #recheckdataTbl5 thead, #holdTbl6 thead{
                position: sticky;
                top: 0px;
                z-index: 999;
                background: #f9f9f9;
               }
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

            table th.actv,
            table td.actv {
              display: table-cell;
              white-space: nowrap;
           }

            table.table thead {
              position: sticky;
              top: 50px;
              z-index: 999;
              background: #e1e0e0;
            }
            .table-responsive {
              overflow-x: unset;
           }
        </style>

        <title>Manpower All List : Suryam Group</title>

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
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='1'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-approved" data-toggle="tab" aria-expanded="false" onclick="get_mnpwr_lstdtls('aprv_tab');" id="approvedtab">Approved (<?php echo $total_results->status; ?>)</a>
                                          </li>
                                          <li class="">
                                            <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $menuid = getMenuById($con,$url);
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='6'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-cancel" data-toggle="tab" aria-expanded="false" onclick="get_mnpwr_lstdtls('cncl_tab');" id="canceltab">Cancel (<?php echo $total_results->status; ?>)</a></li>
                                          <li class="">
                                            <?php
                                                 $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`= '3'");
                                                 $total_results = mysqli_fetch_object($result);
                                             ?>
                                            <a href="#tab-info-recheck" data-toggle="tab" aria-expanded="false" onclick="get_mnpwr_lstdtls('rchk_tab');" id="rechecktab">Recheck (<?php echo $total_results->status; ?>)</a></li>
                                            <li class="">
                                             <?php
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $menuid = getMenuById($con,$url);
                                                $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `hr_manpower_requisition` WHERE `apprv_status`='4'");
                                                $total_results = mysqli_fetch_object($result);
                                             ?>
                                             <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" onclick="get_mnpwr_lstdtls('hold_tab');" id="holdtab">Hold (<?php echo $total_results->status; ?>)</a>
                                            </li>
                                        </ul>
                                        <input type="hidden" name="alltabValue" id="alltabValue" value="">

                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">All Manpower Recruitment</h5>
                                        <marquee><p class="mb-0 text-danger">All Manpower Recruitments || All Manpower Recruitments</p></marquee>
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

                                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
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

                                                                   
                                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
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
                                                                    <span class="table_filtericon_all_tab2 mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="table_column_filter_all_tab2">
                                                                        <div class="toggles">
                                                                            <label>
                                                                                <input type="checkbox" value="all"><span>All</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div> 
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="alldataTbl1">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th id="slnocol" class="text-center sorting">Sl No</th>
                                                            <th id="jrno" class="text-center sorting">JR No</th>
                                                            <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                            <th id="deptcol" class="text-center sorting">Department</th>
                                                            <th id="categry" class="text-center sorting">Category</th>
                                                            <th id="exp_ctc" class="text-center sorting">Expected CTC</th>
                                                            <th id="exprnce" class="text-center sorting">Experience (In Month)</th>
                                                            <th id="rqstbycol" class="text-center sorting">Request By</th>
                                                            <th id="stscol" class="text-center sorting">Status</th>
                                                            <th id="datecol" class="text-center sorting">Date</th>
                                                            <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>
                                                        <tbody id="all_list_data_show">
                                                            <?php
                                                                $all_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`";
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
                                                                    <span class="table_filtericon_aprv_tab2 mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="table_column_filter_aprv_tab2">
                                                                        <div class="toggles">
                                                                            <label>
                                                                                <input type="checkbox" value="all"><span>All</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="aprvdataTbl3">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th id="slnocol" class="text-center sorting">Sl No</th>
                                                            <th id="jrno" class="text-center sorting">JR No</th>
                                                            <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                            <th id="deptcol" class="text-center sorting">Department</th>
                                                            <th id="categry" class="text-center sorting">Category</th>
                                                            <th id="exp_ctc" class="text-center sorting">Expected CTC</th>
                                                            <th id="exprnce" class="text-center sorting">Experience (In Month)</th>
                                                            <th id="rqstbycol" class="text-center sorting">Request By</th>
                                                            <th id="stscol" class="text-center sorting">Status</th>
                                                            <th id="datecol" class="text-center sorting">Date</th>
                                                            <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="apprv_list_data_show">
                                                        <?php
                                                            $aprv_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='1'";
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
                                                                    <span class="table_filtericon_cncl_tab2 mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="table_column_filter_cncl_tab2">
                                                                        <div class="toggles">
                                                                            <label>
                                                                                <input type="checkbox" value="all"><span>All</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="cncldataTbl4">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th id="slnocol" class="text-center sorting">Sl No</th>
                                                            <th id="jrno" class="text-center sorting">JR No</th>
                                                            <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                            <th id="deptcol" class="text-center sorting">Department</th>
                                                            <th id="categry" class="text-center sorting">Category</th>
                                                            <th id="exp_ctc" class="text-center sorting">Expected CTC</th>
                                                            <th id="exprnce" class="text-center sorting">Experience (In Month)</th>
                                                            <th id="rqstbycol" class="text-center sorting">Request By</th>
                                                            <th id="stscol" class="text-center sorting">Status</th>
                                                            <th id="datecol" class="text-center sorting">Date</th>
                                                            <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="cancel_list_data_show">
                                                        <?php
                                                            $cncl_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='6'"; 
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
                                                                    <span class="table_filtericon_rchk_tab2 mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="table_column_filter_rchk_tab2">
                                                                        <div class="toggles">
                                                                            <label>
                                                                                <input type="checkbox" value="all"><span>All</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="recheckdataTbl5">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th id="slnocol" class="text-center sorting">Sl No</th>
                                                            <th id="jrno" class="text-center sorting">JR No</th>
                                                            <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                            <th id="deptcol" class="text-center sorting">Department</th>
                                                            <th id="categry" class="text-center sorting">Category</th>
                                                            <th id="exp_ctc" class="text-center sorting">Expected CTC</th>
                                                            <th id="exprnce" class="text-center sorting">Experience (In Month)</th>
                                                            <th id="rqstbycol" class="text-center sorting">Request By</th>
                                                            <th id="stscol" class="text-center sorting">Status</th>
                                                            <th id="datecol" class="text-center sorting">Date</th>
                                                            <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="recheck_list_data_show">
                                                        <?php
                                                            $rchk_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='3'"; 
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
                                                                    <span class="table_filtericon_hold_tab2 mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                    </span>
                                                                    <div class="table_column_filter_hold_tab2">
                                                                        <div class="toggles">
                                                                            <label>
                                                                                <input type="checkbox" value="all"><span>All</span>
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover w-100" id="holdTbl6">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th id="slnocol" class="text-center sorting">Sl No</th>
                                                            <th id="jrno" class="text-center sorting">JR No</th>
                                                            <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                            <th id="deptcol" class="text-center sorting">Department</th>
                                                            <th id="categry" class="text-center sorting">Category</th>
                                                            <th id="exp_ctc" class="text-center sorting">Expected CTC</th>
                                                            <th id="exprnce" class="text-center sorting">Experience (In Month)</th>
                                                            <th id="rqstbycol" class="text-center sorting">Request By</th>
                                                            <th id="stscol" class="text-center sorting">Status</th>
                                                            <th id="datecol" class="text-center sorting">Date</th>
                                                            <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="hold_list_data_show">
                                                        <?php
                                                            $hold_result = "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.`apprv_status`='4'"; 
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
                      table = document.getElementById("alldataTbl1");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'aprv_tab') {
                      table = document.getElementById("aprvdataTbl3");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'cncl_tab') {
                      table = document.getElementById("cncldataTbl4");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'rchk_tab') {
                      table = document.getElementById("recheckdataTbl5");
                      tr = table.getElementsByTagName("tr"); 
                    } else if (tabId == 'hold_tab') {
                      table = document.getElementById("holdTbl6");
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

                    $('#alldataTbl1 td, #alldataTbl1 th').show();
                    $('.table_column_filter_all_tab2 .toggles :checkbox').prop('checked', true);

                    $('#aprvdataTbl3 td, #aprvdataTbl3 th').show();
                    $('.table_column_filter_aprv_tab2 .toggles :checkbox').prop('checked', true);

                    $('#cncldataTbl4 td, #cncldataTbl4 th').show();
                    $('.table_column_filter_cncl_tab2 .toggles :checkbox').prop('checked', true);

                    $('#recheckdataTbl5 td, #recheckdataTbl5 th').show();
                    $('.table_column_filter_rchk_tab2 .toggles :checkbox').prop('checked', true);

                    $('#holdTbl6 td, #holdTbl6 th').show();
                    $('.table_column_filter_hold_tab2 .toggles :checkbox').prop('checked', true);

                    var pgDtls = "all_list";
                    var query = "";  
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
                if(field=='jrno'){
                  query += " ORDER BY x.`jrno`";
                }
                if(field=='jrtitle'){
                  query += " ORDER BY x.`job_title`";
                }
                if(field=='deptcol'){
                  query += " ORDER BY x.`dept_id`";
                }
                if(field=='categry'){
                  query += " ORDER BY x.`indept_prom`";
                }
                if(field=='exp_ctc'){
                  query += " ORDER BY x.`expected_ctc`";
                }
                if(field=='exprnce'){
                  query += " ORDER BY x.`experience`";
                }
                if(field=='rqstbycol'){
                  query += " ORDER BY x.`req_meb_id`";
                }
                if(field=='datecol'){
                  query += " ORDER BY x.`created_on`";
                }
                if(field=='stscol'){
                  query += " ORDER BY x.`apprv_status`";
                }
                if(field=='oprtn'){
                  query += " ORDER BY x.`id`";
                }
                query += sortby;
                alert(query);
                    $.ajax({
                        type: 'POST',
                        url: 'get_manpower_data.php',
                        data: {action: tab_listdata,query:query,page:pgNo,limit:limit,start:start,pgDtls:pgDtls},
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
                $(document).ready(function() { 

                    $('#dataexcelformat').unbind('click').click(function(){
                        $("#alldataTbl1").table2excel({
                            exclude: ".oprtn",
                            name: "Data",
                            filename: "my_manpower_recruitment_all_data",
                        });
                    });

                    $('#datapdfformat').unbind('click').click(function(){
                        $('.oprtn').hide();

                        var divToPrint = document.getElementById("alldataTbl1");
                        newWin = window.open("");
                        newWin.document.write(divToPrint.outerHTML);
                        newWin.print();
                        newWin.close();
                    });

                    $('#alltab').click(function() {
                        $('#dataexcelformat').show();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#dataexcelformat').unbind('click').click(function(){
                            $("#alldataTbl1").table2excel({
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
                            var divToPrint = document.getElementById("alldataTbl1");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#approvedtab').click(function() {
                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').show();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#apprvdataexcelformat').unbind('click').click(function(){
                            $("#aprvdataTbl3").table2excel({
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
                            var divToPrint = document.getElementById("aprvdataTbl3");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#canceltab').click(function() {
                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').show();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').hide();
                        $('#canceldataexcelformat').unbind('click').click(function(){
                            $("#cncldataTbl4").table2excel({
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
                            var divToPrint = document.getElementById("cncldataTbl4");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#rechecktab').click(function() {
                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').show();
                        $('#holddataexcelformat').hide();
                        $('#recheckdataexcelformat').unbind('click').click(function(){
                            $("#recheckdataTbl5").table2excel({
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
                            var divToPrint = document.getElementById("recheckdataTbl5");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                    $('#holdtab').click(function() {
                        $('#dataexcelformat').hide();
                        $('#apprvdataexcelformat').hide();
                        $('#canceldataexcelformat').hide();
                        $('#recheckdataexcelformat').hide();
                        $('#holddataexcelformat').show();
                        $('#holddataexcelformat').unbind('click').click(function(){
                            $("#holdTbl6").table2excel({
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
                            var divToPrint = document.getElementById("holdTbl6");
                            newWin = window.open("");
                            newWin.document.write(divToPrint.outerHTML);
                            newWin.print();
                            newWin.close();
                        });
                    });

                });
            </script>
        <!-- for pdf & excel script start -->

<!-- <script src="sorting_manptable.js"></script> -->

        <!-- download excel for all data -->
        <script type="text/javascript">
            function excelWithAllForManp(){
                var excId = document.querySelector('#alltabValue').value;
                window.location.href="manpower_excel_report.php?action='mnpwr_all'&exctabid="+excId;
            }
        </script>
        <script type="text/javascript">
            $('table th').on("click", function () {
              if ($(this).hasClass("desc")) {
                 $('table th').removeClass('desc');
                 $('table th').removeClass('asc');
                 $(this).addClass('asc');
              } else {
                 $('table th').removeClass('desc');
                 $('table th').removeClass('asc');
                 $(this).addClass('desc');
              }
              var tab_listdata = $('#alltabValue').val();
              get_mnpwr_lstdtls(tab_listdata);
            });
        </script>
<script src="sorting_manptable.js"></script>
