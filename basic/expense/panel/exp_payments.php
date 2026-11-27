<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');   
    include_once('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>
<title>Expense: Payment Approval: Suryam Group</title>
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
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>
<link rel="stylesheet" href="custome_sty_Srp.css">
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];    


   if(isset($_GET['id'])){
        $id = $_GET['id'];
        $status = $_GET['is_approve_show'];
        $pen="UPDATE ` exp_payment_request` SET `is_approve_show`='$status' WHERE `id`=".$id;
        $pensql = mysqli_query($con , $pen);
    }
    //$sessionid = $_SESSION['ERP_SESS_ID'];    
    $maintable = "exp_payment_request";
    $histrytable = "exp_pyrq_aprvl_rcrd";
    $status = "is_approve_show";
    $stage = "stg_count_progrs";
    $subprojectid = "sub_project_id";
    $projectid ="project_id";
    $created_by = "created_by";
    $typefield = "pay_type";
    $typevalue="Payment";
    $deptid = getdeptid($con, $created_by);
    $requestamt ="total_amount";

    $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
    $menuid = getMenuById($con, $url);
    //$pending_count = gettotal_pendingcount_paymentreqst($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable, '', '', " != 'Surya Infrastructure Pvt Ltd'");
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $approver_array=[];
    $employeeid = getapprover($con, $menuid, $stage, $status, $projectid, $subprojectid, $deptid, $requestamt, $created_by);
    $approver_array[] = $employeeid;

?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
    <div class="panel tabbed-panel panel-info">
        <div class="panel-heading clearfix p-0">
            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                <div class="list_icon text-right mt-1" id="currentstatus">
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_payreqbyme(<?php echo $sessionid;?>);" target="_blank" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                    <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> 
                </div>
            </div>
        </div>
        <input type="hidden" name="payment_type" id="payment_type" value="<?php echo $_GET['payment_type']?>">
        <div class="panel-body p-0">
            <div class="tab-content">
                <div class="tab-pane fade active in" id="alltab">
                    <div class="tab-pane fade active in" id="listing_reqtab">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="form-row">
                                    <input type="hidden" id="currentstatus" value="">
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="pname">Created From:</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" onChange="load_data('', 0)"/>
                                            <input type="hidden" name="rngid" id="rngid" value="<?php echo $_POST['atrg'];?>">
                                            <input type="hidden" name="statid" id="statid" value="<?php echo $_POST['stat'];?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="pname">Created To:</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="rqst_fr">Request For:</label>
                                            <select name="rqst_fr" id="rqst_fr" class="form-control select2" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select  Name--- </option>
                                                <?php                                            
                                                    $result = mysqli_query($con,"SELECT `id`,`fullname` FROM  `mstr_emp` WHERE `status`='1'  ORDER by `id` ASC");
                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="rqst_by">Request By:</label>
                                            <select class="form-control select2" name="rqst_by" id="rqst_by" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select Name---  </option>
                                                <?php
                                                $result =  mysqli_query($con, "SELECT `id`,`fullname` from  `mstr_emp` where `status`='1'  order by `id` ASC");
                                                while ($fetch = mysqli_fetch_object($result)) 
                                                {
                                                    echo '<option value="'.$fetch->id.'">'. $fetch->fullname.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>     
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="req_no">Req No:</label>
                                            <select class="form-control select2" name="req_no" id="req_no" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select req no---  </option>
                                                <?php
                                                $result =  mysqli_query($con, "SELECT `req_no` FROM `exp_payment_request` WHERE `status`='1' GROUP BY `req_no`");
                                                while ($fetch = mysqli_fetch_object($result)) 
                                                {
                                                    echo '<option value="'.$fetch->req_no.'">'. $fetch->req_no.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="pname">Project</label>
                                            <select class="form-control select2" name="pname" id="pname" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select Project---  </option>
                                                <?php
                                                $result =  mysqli_query($con, "SELECT y.`pname`, y.`id` FROM `exp_payment_request` x,`prj_project` y WHERE x.`project_id`=y.`id` AND  x.`status`='1' Group BY y.`pname`");
                                                while ($fetch = mysqli_fetch_object($result)) 
                                                {
                                                    echo '<option value="'.$fetch->pname.'">'. $fetch->pname.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>  
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="dept_name">Department</label>
                                            <select class="form-control select2" name="dept_name" id="dept_name" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select Dept ---  </option>
                                                <?php
                                                $result =  mysqli_query($con, "SELECT x.id, x.department_id, d.dept_name FROM hr_employee_service_register x, hr_department d WHERE  d.id= x.department_id Group BY d.`dept_name`" );
                                                

                                                while ($fetchdept = mysqli_fetch_object($result)) {
                                                    
                                                    echo '<option value="' . $fetchdept->dept_name . '">' . $fetchdept->dept_name . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>   
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="purpose">Purpose:</label>
                                            <select class="form-control select2" name="purpose" id="purpose" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select purpose---  </option>
                                                <?php
                                                $result =  mysqli_query($con, "SELECT `purpose` FROM `exp_payment_request` WHERE `status`='1' GROUP BY `purpose`");
                                                while ($fetch = mysqli_fetch_object($result)) 
                                                {
                                                    echo '<option value="'.$fetch->purpose.'">'. $fetch->purpose.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>       
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="orgname">Organisation:</label>
                                            <select class="form-control select2" name="orgname" id="orgname" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select Organisation---</option>
                                                <?php
                                                    $result =  mysqli_query($con,"SELECT x.`id`,x.`prj_org_id`,b.`organisation` FROM `exp_payment_request` x,`prj_organisation` b WHERE x.`prj_org_id`=b.`id` AND x.`status`IN (0, 1, 2, 3, 4, 6)AND b.`organisation` != 'Surya Infrastructure Pvt Ltd'  GROUP BY b.`organisation` DESC");
                                                    while ($fetch = mysqli_fetch_object($result)) 
                                                    {
                                                        echo '<option value="'.$fetch->organisation.'">'. $fetch->organisation.'</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>   
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="tamnt">Total amount:</label>
                                            <input type="text" class="form-control" id="searchTamnt" name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0)">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label for="status">Status:</label>
                                            <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value=""> ---Select Status---</option>
                                                <?php
                                                    $fetchsts = mysqli_query($con, "SELECT DISTINCT `is_approve_show` FROM exp_payment_request WHERE is_approve_show != 5  GROUP BY is_approve_show");
                                                    while ($fetchdapsts = mysqli_fetch_object($fetchsts))
                                                    {
                                                ?>
                                                    <?php
                                                        if($fetchdapsts->is_approve_show == 0){
                                                            $status =  "Request Raised";
                                                        }elseif ($fetchdapsts->is_approve_show == 2){
                                                            $status = "Pending";
                                                        }elseif ($fetchdapsts->is_approve_show == 1) {
                                                            $status = "Approved";
                                                        }elseif ($fetchdapsts->is_approve_show == 6) {
                                                            $status = "Reject";
                                                        }elseif($fetchdapsts->is_approve_show == 3){
                                                            $status = "Recheck";
                                                        }elseif($fetchdapsts->is_approve_show == 4){
                                                            $status = "Hold";
                                                        }
                                                    ?>
                                                    <option value="<?php echo $fetchdapsts->is_approve_show; ?>"><?php echo $status; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                        <div class="num_rows">
                                            <!--Show Numbers Of Rows -->
                                            <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <label for="pname">Search:</label>
                                        <div class="form-group input-group">
                                            <input type="text" name="altbsurch" id="altbsurch" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                        <div class="text-center">
                                            <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                        </div>
                                    </div>
                                    <div class="col-lg-9 col-md-9 col-sm-4 col-xs-12 mt-2">
                                        <div class="pull-right">
                                            <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                            <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                <thead>
                                    <tr class="bg-dark">
                                        <th class="text-center" id="slno">Sl No.</th>
                                        <th class="text-center" id="reqst_no">Request No.</th>
                                        <th class="text-center" id="fullname">Request By.</th>
                                        <th class="text-center" id="reqst_for">Request for.</th>
                                        <th class="text-center" id="tmtamt">Total amount</th>
                                        <th class="text-center" id="prjname">Project</th>
                                        <th class="text-center" id="orgname">Organisation</th>
                                        <th class="text-center" id="deptname">Department</th>
                                        <th class="text-center" id="purposeprj">Purpose</th>
                                        <th class="text-center" id="reqst_dt">Request Date</th>
                                        <th class="text-center" id="apstatus">Status</th>
                                        <th class="text-center" id="apsstatus">Status Details</th>
                                        <th class="text-center">Operation</th>
                                    </tr>
                                </thead>
                                <?php
                                    // if(isset($_POST['stat']) && isset($_POST['atrg'])) 
                                    // {
                                    //    $stat = mysqli_real_escape_string($con, $_POST['stat']);
                                    //    $atrg = mysqli_real_escape_string($con, $_POST['atrg']);
                                    //    if ($stat == "pending")
                                    //    {
                                    //       $paystat = "(x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6')";
                                    //    }
                                    //    else 
                                    //    {
                                    //       $paystat = "(x.`is_approve_show`='4' OR x.`is_approve_show`='5')";
                                    //    }
                                    
                                    //    if ($atrg == 0) {
                                    //       $paystat .= '';
                                    //    }
                                    //    else 
                                    //    {
                                    //       $amntrngqr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `id`='$atrg'");
                                    //       $amnt = mysqli_fetch_object($amntrngqr);
                                    //       $pyrq_minamt = $amnt->pyrq_minamt;
                                    //       $pyrq_maxamt = $amnt->pyrq_maxamt;
                                    //       if ($pyrq_maxamt == '')
                                    //       {
                                    //          $paystat .= 'AND x.`total_amount` > '.$pyrq_minamt;
                                    //       }
                                    //       else
                                    //       {
                                    //          $paystat .= ' AND (x.`total_amount` BETWEEN '.$pyrq_minamt.' AND '.$pyrq_maxamt.')';
                                    //       }
                                    //    }                                 		
                                    //    $result1 = "SELECT x.*, y.`pname`, d.`dept_name` FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z, `prj_project` y, `hr_department` d WHERE $paystat AND z.`pyrq_amtid`=x.`amt_range_id` AND  x.`project_id`=y.`id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND d.`id`=x.`dept_id` AND z.`pyrq_empnm`='$_SESSION[ERP_SESS_ID]'"; 
                                    // }   
                                    
                                    
                                    if (isset($_POST['stat']) && isset($_POST['atrg'])) {
                                        $stat = mysqli_real_escape_string($con, $_POST['stat']);
                                        $atrg = mysqli_real_escape_string($con, $_POST['atrg']);
                                        $paystat = "";

                                        if ($stat == "pending") {
                                            $paystat = "(x.is_approve_show = '2' OR x.is_approve_show = '0')";
                                        } else {
                                            $paystat = "AND x.`is_approve_show`='4' AND x.approved_by  ='" . $sessionid . "'";
                                        }

                                        if ($atrg != 0) {
                                            $amntrngqr = mysqli_query($con, "SELECT `pyrq_minamt`, `pyrq_maxamt` FROM `exp_pyrq_payaprv_amount` WHERE `id`='$atrg'");
                                            $amnt = mysqli_fetch_object($amntrngqr);
                                            $pyrq_minamt = $amnt->pyrq_minamt;
                                            $pyrq_maxamt = $amnt->pyrq_maxamt;
                                    
                                            if ($pyrq_maxamt == '') {
                                                $paystat .= ' AND x.`total_amount` > ' . $pyrq_minamt;
                                            } else {
                                                $paystat .= ' AND (x.`total_amount` BETWEEN ' . $pyrq_minamt . ' AND ' . $pyrq_maxamt . ')';
                                            }
                                        }
                                        if ($stat == "pending"){
                                            $result1 = "SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`,x. `credit_limit`, x.`project_id`,x. `sub_project_id`,x. `bill_milestone`,x. `dept_id`,x. `purpose`,x. `total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`, x.`nxt_aprvl_stage`, x.`is_approve_show`,x. `payment_status`,x. `created_by`,x. `created_on`, x.`status`,x. `bank_payment_sts`,x. `prj_org_id`,x. `pay_type`,x.approved_by , y.`pname`, d.`dept_name`,o.`organisation`, a.`fullname`FROM `exp_payment_request` x, `prj_project` y, `hr_department` d ,`prj_organisation` o,`mstr_emp` a WHERE $paystat  AND  x.`project_id`=y.`id` AND o.`organisation` != 'Surya Infrastructure Pvt Ltd'  AND d.`id`=x.`dept_id` AND x.`prj_org_id` = o.`id` AND x.`req_for` = a.`id` ";
                                        }else {
                                            $result1 = "SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`, x.`req_for_emp_code`, x.`dr_cr_balnc`,x. `credit_limit`, x.`project_id`,x. `sub_project_id`,x. `bill_milestone`,x. `dept_id`,x. `purpose`,x. `total_amount`, x.`amt_range_id`, x.`ttl_stg`, x.`stg_count_progrs`, x.`nxt_aprvl_stage`, x.`is_approve_show`,x. `payment_status`,x. `created_by`,x. `created_on`, x.`status`,x. `bank_payment_sts`,x. `prj_org_id`,x. `pay_type`,x.approved_by , a.`fullname`, b.`pname`,o.`organisation`,sp.spname,his.id AS detailsid,e.fullname AS crfullname,emp.fullname AS empfullname ,d.`dept_name` FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS his ON x.id = his.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = his.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id`  INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id`  INNER JOIN `hr_department` d ON x.`dept_id` = d.`id` WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd'  $paystat";
                                        }
                                        
                                    }     
                                ?>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div id="rows_count"></div>    
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
    //     // Table column filter dynamic             
    //     $(document).ready(function () {   
    //         //GET ALL COLUMN NAMES
    //         let th = $('#pro_id th').map(function () {
    //         return $(this).text();
    //     }).get();
    //       // APPEND COLUMN NAMES TO FILTER 
    //       $('.table_column_filter .toggles').append(
    //          $.map(th, function (ele) {
    //                return `<label>
    //                            <input type="checkbox" value="${ele}">
    //                            <span>${ele}</span>
    //                      </label>`;
    //          }).join('')
    //       );
    //       // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    //       $('.table_column_filter .toggles :checkbox').prop('checked', true);
    //       let $form = $('.table_column_filter .toggles :checkbox');
    //       function toggleColumn(event) {
    //          let value = event.target.value;
    //          let status = event.target.checked;
    //          // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    //          if (value == 'all') {
    //          if (status){
    //             $('#pro_id td, #pro_id th').show(); 
    //             $('.table_column_filter .toggles :checkbox').prop('checked', true);
    //          } else {
    //             $('#pro_id td, #pro_id th').hide();
    //             $('.table_column_filter .toggles :checkbox').prop('checked', false);
    //          }
    //          $('#pro_id td, #pro_id th').toggle(status);
    //          } else {
    //          $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    //          }
    //       }
    //       $form.on('change', toggleColumn);              
    //    });
    //       $(".table_filtericon").click("on", function(){
    //          $(".table_column_filter").toggleClass("open");
    //    }); 
    //    document.getElementById('searchTamnt').addEventListener('input', function() {
    //     // Get the search value
    //     var searchValue = this.value.toLowerCase();
    //     // Get all options in the select dropdown
    //     var options = document.getElementById('tamnt').options;
    //     // Iterate through each option and hide/show based on the search value
    //     for (var i = 0; i < options.length; i++) {
    //         var optionText = options[i].text.toLowerCase();
    //         var optionValue = options[i].value.toLowerCase();
    //         var option = options[i];
    //         if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
    //             option.style.display = 'block';
    //         } else {
    //             option.style.display = 'none';
    //         }
    //     }
    // });
    function FilterkeyWord_all_table(){
        // Count td if you want to search on all table instead of specific column
        var count = $('table').children('tbody').children('tr:first-child').children('td').length;
        // Declare variables
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != ''){
            var table = document.getElementById("pro_id");
            var tr = table.getElementsByTagName("tr");
            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++){
                var flag = 0;
                for (j = 0; j < count; j++){
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td){
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1){
                            flag = 1;
                        }else{
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1){
                    tr[i].style.display = "";
                }else{
                    tr[i].style.display = "none";
                }
            }
        }else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
    }
    $(document).ready(function(){
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function (){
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
        function toggleColumn(event){
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all'){
                if (status){
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                }else{
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            }else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function (menuItem){
        menuItem.addEventListener('click', function () {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function (item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
    document.getElementById('searchTamnt').addEventListener('input', function() {
        // Get the search value
        var searchValue = this.value.toLowerCase();
        // Get all options in the select dropdown
        var options = document.getElementById('tamnt').options;
        // Iterate through each option and hide/show based on the search value
        for (var i = 0; i < options.length; i++) {
            var optionText = options[i].text.toLowerCase();
            var optionValue = options[i].value.toLowerCase();
            var option = options[i];
            if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
</script>
<script>
    function load_data(current, start){
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "paymentappr"; 
        var payment_type = $('#payment_type').val();    
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>"; 
        var tab_tabid = '<?php if (isset($_POST['stat']) && !empty($_POST['stat'])){ echo $_POST['stat']; }else{ echo '';} ?>';
        // alert(tab_tabid);
        // Search panel section..............
        var fdt = $('#from_date').val();             
        var tdt = $('#to_date').val(); 
        var req_no = $('#req_no').val();        
        var rqst_fr = $('#rqst_fr').val();       
        var rqst_by = $('#rqst_by').val();  
        var pname = $('#pname').val();        
        var dept_name = $('#dept_name').val();
        var purpose = $('#purpose').val(); 
        var altbsurch = $('#altbsurch').val(); 
        var total_amount =  $('#searchTamnt').val();
        var orgname =$('#orgname').val();   
        var status = $('#status').val(); 
        //var pcount = "<?php echo $pcount;?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if( rqst_fr!=''){
            query += " AND x.`req_for` = '"+rqst_fr+"'";
        } 
        if( rqst_by!=''){
            query += " AND x.`req_by` = '"+rqst_by+"'";
        } 
        if( req_no!=''){
            query += " AND x.`req_no` = '"+req_no+"'";
        }
        if( pname!=''){
            query += " AND y.`pname` = '"+pname+"'";
        } 
        if( purpose!=''){
            query += " AND x.`purpose` = '"+purpose+"'";
        } 
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        } 
        if (dept_name != '') {       
            query += " AND d.`dept_name` = '" + dept_name + "'";
        } 
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +"%' OR x.`req_for` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" +  altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`is_approve_show` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch +"%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`req_by` LIKE '%" + altbsurch +"%' OR y.`pname` LIKE '%" + altbsurch + "%' OR d.`dept_name` LIKE '%" + altbsurch +
            "%' )";
        }        
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');  
        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        }else{         
            if(tab_tabid =="hold"){            
                sortby = "GROUP BY x.id ORDER BY x.`id` DESC ";
            }else if(tab_tabid=="pending"){
                sortby = "ORDER BY x.`id` DESC";
            }
            else{
                sortby = "ORDER BY x.`id` DESC";
            }           
        }
        // if(field =='slno'){
        //     query += " ORDER BY x.`id`";   
        // }
        // if(field=='reqst_for'){     
        //     query += " ORDER BY x.`req_for`";        
        // } 
        // if(field=='reqst_no'){     
        //     query += " ORDER BY x.`req_no`";        
        // } 
        // if(field=='prjname'){     
        //     query += " ORDER BY y.`pname`";        
        // } 
        // if(field == 'purposeprj'){
        //     query += " ORDER BY x.`purpose`"; 
        // } 
        // if(field == 'deptname'){
        //     query += " ORDER BY d.`dept_name`"; 
        // }
        // if (field == 'status') {
        //     query += " ORDER BY x.status";
        // }
        // if(field=='fullname'){
        //     query += " ORDER BY a.`fullname`";
        // }
        // if (field == 'apstatus') {
        //     query += " ORDER BY x.is_approve_show";
        // }
        // if (field == 'apsstatus') {
        //     query += " ORDER BY x.is_approve_show";
        // }
        // if (field == 'reqst_dt') {
        //     query += " ORDER BY x.req_time";
        // }
        // if (field == 'tmtamt') {
        //     query += " ORDER BY x.total_amount";
        // }
        // if (field == 'orgname') {
        //     query += " ORDER BY o.`organisation`";
        // }
        if (tab_tabid == "pending") {
            if (field == 'slno') {
                query += " ORDER BY x.`id`";   
            }
            if (field == 'reqst_for') {     
                query += " ORDER BY x.`req_for`";        
            } 
            if (field == 'reqst_no') {     
                query += " ORDER BY x.`req_no`";        
            } 
            if (field == 'prjname') {     
                query += " ORDER BY y.`pname`";        
            } 
            if (field == 'purposeprj') {
                query += " ORDER BY x.`purpose`"; 
            } 
            if (field == 'deptname') {
                query += " ORDER BY d.`dept_name`"; 
            }
            if (field == 'status') {
                query += " ORDER BY x.status";
            }
            if (field == 'fullname') {
                query += " ORDER BY a.`fullname`";
            }
            if (field == 'apstatus') {
                query += " ORDER BY x.is_approve_show";
            }
            if (field == 'apsstatus') {
                query += " ORDER BY x.is_approve_show";
            }
            if (field == 'reqst_dt') {
                query += " ORDER BY x.req_time";
            }
            if (field == 'tmtamt') {
                query += " ORDER BY x.total_amount";
            }
            if (field == 'orgname') {
                query += " ORDER BY o.`organisation`";
            }
        } else {
            if (field == 'slno') {
                query += " GROUP BY x.`id`";   
            }
            if (field == 'reqst_for') {     
                query += " GROUP BY x.`req_for`";        
            } 
            if (field == 'reqst_no') {     
                query += " GROUP BY x.`req_no`";        
            } 
            if (field == 'prjname') {     
                query += " GROUP BY y.`pname`";        
            } 
            if (field == 'purposeprj') {
                query += " GROUP BY x.`purpose`"; 
            } 
            if (field == 'deptname') {
                query += " GROUP BY d.`dept_name`"; 
            }
            if (field == 'status') {
                query += " GROUP BY x.status";
            }
            if (field == 'fullname') {
                query += " GROUP BY a.`fullname`";
            }
            if (field == 'apstatus') {
                query += " GROUP BY x.is_approve_show";
            }
            if (field == 'apsstatus') {
                query += " GROUP BY x.is_approve_show";
            }
            if (field == 'reqst_dt') {
                query += " GROUP BY x.req_time";
            }
            if (field == 'tmtamt') {
                query += " GROUP BY x.total_amount";
            }
            if (field == 'orgname') {
                query += " GROUP BY o.`organisation`";
            }
        }

        query += sortby;
        //alert(query);
        console.log(query);
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/expense/panel/get_all_data.php",
            method:"POST",                   
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                //payment_type: payment_type,
                //pcount: pcount,
                tab_tabid : tab_tabid
            },                   
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {                       
                var obj = jQuery.parseJSON(data);                           
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    //  live search of total amount 
    $('#searchTamnt').on('input', function() {
        var searchValue = $(this).val().toLowerCase();
        $('#pro_id tbody tr').each(function() {
            var totalAmount = $(this).find('td:eq(4)').text().toLowerCase();
            if (totalAmount.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
</script>

<script>
    // if(tabtype==""){tabtype='all'}
    // var tabvalue; 
    // if (tabtype == "") {
    //     tabvalue = 'all';
    // } else {
    //     tabvalue = tabtype;
    // }    
    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();       
        var rqst_fr = $('#rqst_fr').val();       
        var rqst_by = $('#rqst_by').val(); 
        var req_no = $('#req_no').val();   
        var rngid = $('#rngid').val();
        var statid = $('#statid').val(); 
        var tabvalue = $('#statid').val();
        var pname = $('#pname').val(); 
        var dept_name = $('#dept_name').val(); 
        var purpose = $('#purpose').val(); 
        var altbsurch = $('#altbsurch').val();        
        var total_amount =  $('#searchTamnt').val();
        var orgname =  $('#orgname').val();
        var status = $('#status').val();
        var empid = empid;         
        // var tabvalue = '<?php //if (isset($_POST['stat']) && !empty($_POST['stat'])){ echo $_POST['stat']; }else{ echo '';} ?>';
        // if (tabvalue == 'pending') {
        //     var tabid = 0;
        // }else{
        //     var tabid = tabvalue;
        //}


        //alert(tabvalue);          
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/payapprovalexcel.php?tabvalue=" + tabvalue + "&from_date=" + from_date + "&to_date=" + to_date + "&rqst_fr=" + rqst_fr + "&rqst_by=" + rqst_by + "&pname=" + pname + "&dept_name=" + dept_name + "&purpose=" + purpose + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&req_no=" + req_no + "&rngid=" + rngid + "&statid=" + statid + "&orgname=" + orgname + "&status=" + status +"&empid=" + empid);
    }
    function downloadexcel_all(empid){
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();       
        var rqst_fr = $('#rqst_fr').val();       
        var rqst_by = $('#rqst_by').val(); 
        var req_no = $('#req_no').val();   
        var rngid = $('#rngid').val();
        var statid = $('#statid').val(); 
        var tabvalue = $('#statid').val();
        var pname = $('#pname').val(); 
        var dept_name = $('#dept_name').val(); 
        var purpose = $('#purpose').val(); 
        var altbsurch = $('#altbsurch').val();        
        var total_amount =  $('#searchTamnt').val();
        var orgname =  $('#orgname').val();
        var status = $('#status').val();
        var empid = empid;             
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/payapprovalexcelAll.php?tabvalue=" + tabvalue + "&from_date=" + from_date + "&to_date=" + to_date + "&rqst_fr=" + rqst_fr + "&rqst_by=" + rqst_by + "&pname=" + pname + "&dept_name=" + dept_name + "&purpose=" + purpose + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&req_no=" + req_no + "&rngid=" + rngid + "&statid=" + statid + "&orgname=" + orgname + "&status=" + status +"&empid=" + empid); 
    }
</script>



<script>
    function downloadpdf_payreqbyme(empid){
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();       
        var rqst_fr = $('#rqst_fr').val();       
        var rqst_by = $('#rqst_by').val(); 
        var req_no = $('#req_no').val();   
        var rngid = $('#rngid').val();
        var statid = $('#statid').val(); 
        var tabvalue = $('#statid').val();
        var pname = $('#pname').val(); 
        var dept_name = $('#dept_name').val(); 
        var purpose = $('#purpose').val(); 
        var altbsurch = $('#altbsurch').val();        
        var total_amount =  $('#searchTamnt').val();
        var orgname =  $('#orgname').val();
        var status = $('#status').val();
        var empid = empid;             
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/exp_payments_downloadpdf.php?tabvalue=" + tabvalue + "&from_date=" + from_date + "&to_date=" + to_date + "&rqst_fr=" + rqst_fr + "&rqst_by=" + rqst_by + "&pname=" + pname + "&dept_name=" + dept_name + "&purpose=" + purpose + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&req_no=" + req_no + "&rngid=" + rngid + "&statid=" + statid + "&orgname=" + orgname + "&status=" + status +"&empid=" + empid);
    }
</script>