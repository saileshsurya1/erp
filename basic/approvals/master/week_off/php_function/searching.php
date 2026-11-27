<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../workflownotif.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('weekoff_emp_function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$correntDt = date('Y-m-d');


if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
    $moduleMenuTab = $action;
}


//****************Modal

if ($action=='orgNameFetch') {
    $qry = "SELECT id as orgId, organisation as orgName FROM `prj_organisation` WHERE `status`='1'";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res=[];
        while ($rows = mysqli_fetch_object($sqlQry)) {
            $res[]=$rows;
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}
if ($action=='empDetails') {
    $orgIds = $_REQUEST['orgId'];
    $empName = $_REQUEST['empName'];
    if($empName!='00'){
        $empChk = " AND y.fullname LIKE '%$empName%'";
    }else{
        $empChk = "";
    }
    $qry = "SELECT y.id as empID, y.fullname as empName, y.designation as desig, a.dept_name as deptname, b.lname as locname FROM hr_employee_service_register x, mstr_emp y, hr_department a, hr_location b WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.org_nm='$orgIds' $empChk AND x.department_id=a.id AND x.location_id=b.id AND (y.id NOT IN (SELECT emp FROM `fin_fnf`) OR y.id = (SELECT MAX(id) FROM `fin_fnf` WHERE closing_status!='5')) UNION (SELECT y.id as empID, y.fullname as empName, y.designation as desig, a.dept_name as deptname, b.lname as locname FROM hr_employee_service_register x, mstr_emp y, hr_department a, hr_location b WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.org_nm='$orgIds' $empChk AND x.department_id=a.id AND x.location_id=b.id AND (y.id NOT IN (SELECT emp FROM `fin_fnf`) OR y.id = (SELECT MAX(id) FROM `fin_fnf` WHERE closing_status!='5')))";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res=[];
        while ($rows = mysqli_fetch_object($sqlQry)) {
            $empIds = getEmpVls($con, $rows->empID);
            if ($empIds == 0) {
                $res[]=$rows;
            }
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}


if ($action=='empEditDetails') {
    $orgIds = $_REQUEST['orgId'];
    $requestNos = $_REQUEST['requestNos'];
    $empChk_a = getSubmitedEmpName($con,$requestNos);
    $res['empChk']=$empChk_a;
    $empName = $_REQUEST['empName'];
    if($empName!='00'){
        $empChk = " AND y.fullname LIKE '%$empName%'";
    }else{
        $empChk = "";
    }
    $qry = "SELECT y.id as empID, y.fullname as empName, y.designation as desig, a.dept_name as deptname, b.lname as locname FROM hr_employee_service_register x, mstr_emp y, hr_department a, hr_location b WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.org_nm='$orgIds' $empChk AND x.department_id=a.id AND x.location_id=b.id AND (y.id NOT IN (SELECT emp FROM `fin_fnf`) OR y.id = (SELECT MAX(id) FROM `fin_fnf` WHERE closing_status!='5')) UNION (SELECT y.id as empID, y.fullname as empName, y.designation as desig, a.dept_name as deptname, b.lname as locname FROM hr_employee_service_register x, mstr_emp y, hr_department a, hr_location b WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.org_nm='$orgIds' $empChk AND x.department_id=a.id AND x.location_id=b.id AND (y.id NOT IN (SELECT emp FROM `fin_fnf`) OR y.id = (SELECT MAX(id) FROM `fin_fnf` WHERE closing_status!='5')))";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res['allEmp']=[];
        while ($rows = mysqli_fetch_object($sqlQry)) {
            $res['allEmp'][]=$rows;
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}

if ($action=='allMyWeekOffBodyCheck') {
    $numAddWeekOffReq = $_REQUEST['num'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($action=='allMyPendingWeekOffBodyCheck') {
    $numAddWeekOffReq = $_REQUEST['num'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($action=='allWeekOffBodyCheck') {
    $numAddWeekOffReq = $_REQUEST['num'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($moduleMenuTab == 'allWeekOffBodyCheck' || $moduleMenuTab == 'allMyWeekOffBodyCheck' || $moduleMenuTab == 'allMyPendingWeekOffBodyCheck') {
    //************ //---Mandatory Start
    $searchAllVls = $_REQUEST['searchAllVls']; // Search in all columns.
    $num = $_REQUEST['num'];
    $rowsLmt = $_REQUEST['rows'];
    $rowsdata = explode('|', $rowsLmt);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;

    //-------Shorting
    $sortby = $_REQUEST['sortby'];
    $sortbyId = $_REQUEST['sortbyId'];
    if(!empty($sortby)){
        $orderBy = " ORDER BY ".$sortby." ".$sortbyId;
    }else{
        $orderBy = " ORDER BY id DESC";
    }
    //-------Shorting


    if ($moduleMenuTab == 'allWeekOffBodyCheck'){
        $createdBBy = "";
        if ($numAddWeekOffReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyWeekOffBodyCheck'){
        $createdBBy = " AND created_by='$sessionid'";
        if ($numAddWeekOffReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyPendingWeekOffBodyCheck') {
        if ($numAddWeekOffReq==1) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==2) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddWeekOffReq==3) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }
    }
    
    if($searchAllVls!='' && $searchAllVls!=NULL){
        $dateFrmt = date('y-m-d', strtotime($searchAllVls));
        $allClmSearch = " AND (request_no LIKE '%".$searchAllVls."%' OR created_on LIKE '%".$searchAllVls."%' OR created_by IN (SELECT id FROM mstr_emp WHERE fullname LIKE '%".$searchAllVls."%'))";
    }else{
        $allClmSearch = "";
    }

    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_weekoff WHERE created_on<>'0000-00-00 00:00:00' $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all = mysqli_num_rows($sql_count_allreq);

    $sql_count_allreq_a = mysqli_query($con,"SELECT * FROM hr_weekoff WHERE created_on<>'0000-00-00 00:00:00'  $allQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all_a = mysqli_num_rows($sql_count_allreq_a);

    
    // echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
    //************ //---Mandatory End
    //----will check
    $getAllWeekOffReqNoListFn = $_REQUEST['getAllWeekOffReqNoListFn'];
    if($getAllWeekOffReqNoListFn!='' && $getAllWeekOffReqNoListFn!=NULL && $getAllWeekOffReqNoListFn!=undefined){
        $limit = '';
    }
    //----will check

    $dprQry = mysqli_query($con,"SELECT * FROM hr_weekoff WHERE created_on<>'0000-00-00 00:00:00' $allQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy $limit");
    $dprQry_results = mysqli_num_rows($dprQry);
    // echo 'dprQry_results : '.$dprQry_results;
    // exit();
    if ($dprQry_results>0) {
        $counter=$start;
        $jsonData = [];
        while($rows=mysqli_fetch_object($dprQry)){
            $request_noss = $rows->request_no;
            $dprQry_aa = mysqli_query($con,"SELECT * FROM hr_weekoff_history WHERE request_no='$request_noss' ORDER BY id DESC LIMIT 1");
            $rows_aa=mysqli_fetch_object($dprQry_aa);
            $action_by_id = $rows_aa->action_by;
            $stageNo = $rows->stage;
            $statusVls = $rows->status;
            $createdBy = $rows->created_by;
            $departmentIds = getdeptid($con, $createdBy);
            //********Approved User Access
            // $getApproverList = getApproverList($con, $menuid, $stageNo);
            $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
            // if ($rows->created_by==$sessionid || $getApproverList==$sessionid) { // own with approver
            if($moduleMenuTab == 'allWeekOffBodyCheck'){
                $detailsOfUserWise = 0==0;
                $viewid = '1';
            }else if($moduleMenuTab == 'allMyWeekOffBodyCheck'){
                $detailsOfUserWise = $rows->created_by==$sessionid;
                $viewid = '2';
            }else if($moduleMenuTab == 'allMyPendingWeekOffBodyCheck'){
                if ($numAddWeekOffReq==2 || $numAddWeekOffReq==3) {
                    $detailsOfUserWise = $action_by_id==$sessionid;
                }else{
                    $detailsOfUserWise = $getApproverList==$sessionid;
                }
                // $detailsOfUserWise = $getApproverList==$sessionid;
                $viewid = '3';
            }
            // echo 'getApproverList888888888 : '.$action_by_id.'=='.$sessionid;
            // exit();

            if ($detailsOfUserWise) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $request_no = $rows->request_no;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y h:i:s', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            $created_by_name = created_by_nm_fn($con, $created_by);
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_weekoff_history', 'main_wo_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_weekoff_history WHERE main_wo_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_weekoff_history', 'main_wo_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $emp_rows_num=$rows->emp_list;

            $orgName = getOrgName($con,$rows->org_id);
            $jsonData[] = ['ids'=>$ids,'orgName'=>$orgName,'request_no'=>$request_no,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>$viewid,'created_by'=>$empid,'created_by_name'=>$created_by_name,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'count_all_a'=>$count_all_a,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            }
        }
    }else{
            $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}


if($action == 'allEmpInSingleCheck'){
    $mainIds = $_REQUEST['mainIds'];
    $getEmployeeDtls = getEmployeeDtls($con, $mainIds);
    echo json_encode($getEmployeeDtls);
}







if($action == 'getSingleWeekOffDetails'){
    $getIds = $_REQUEST['getIds'];
    $qry = "SELECT a.*,b.reason FROM hr_weekoff a, hr_weekoff_history b WHERE a.id='$getIds' AND a.id=b.main_wo_id";
    $dprQry = mysqli_query($con,$qry);
    $rows=mysqli_fetch_object($dprQry);
    $stageNo = $rows->stage;
    $statusVls = $rows->status;
    $createdBy = $rows->created_by;
    $departmentIds = getdeptid($con, $createdBy);
    $getEmployeeDtls = getEmployeeDtls($con, $getIds);
    // $action_by = getApproverList($con, $menuid, $rows->stage);
    $action_by = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
    $res[] = ['ids'=>$rows->id,'org_id'=>$rows->org_id,'requestNos'=>$rows->request_no,'getEmployeeDtls'=>$getEmployeeDtls,'menuid'=>$menuid,'stsVls'=>$rows->status,'stageNo'=>$rows->stage,'approver'=>$sessionid,'action_by'=>$action_by,'message'=>$rows->reason,'qry'=>$qry];
    echo json_encode($res);
}

if($action == 'getWeekOffTrailList'){
    $dprIds = $_REQUEST['dprIds'];
    $aprovQry = mysqli_query($con,"SELECT b.*,c.fullname FROM hr_dpr_emp_main_history b, mstr_emp c WHERE b.action_by=c.id AND b.main_dpr_id='$dprIds' ORDER BY b.id DESC");
    $aprovQry_results = mysqli_num_rows($aprovQry);
    if ($aprovQry_results>0) {
        $res = [];
        while($aprov_rows=mysqli_fetch_object($aprovQry)){
            if ($aprov_rows->status==0) {
                $color = 'orange';
                if($aprov_rows->remarks=='Request Update'){
                $color = '#db9514';
            }
            }else if ($aprov_rows->status==1) {
                $color = 'green';
            }else if ($aprov_rows->status==2) {
                $color = '#0b9574';
            }else if ($aprov_rows->status==3) {
                $color = '#404bf8';
            }else if ($aprov_rows->status==4) {
                $color = '#9615d3';
            }else if ($aprov_rows->status==6) {
                $color = 'red';
            }
            $created_on = date('d-m-Y h:i:s', strtotime($aprov_rows->created_on));
            $reason = $aprov_rows->reason;
            if($aprov_rows->reason==null){
                $reason='';
            }
            $res[] = ['remarks'=>$aprov_rows->remarks,'fullname'=>$aprov_rows->fullname,'created_on'=>$created_on,'reason'=>$reason,'ip_addr'=>$aprov_rows->ip_addr,'color'=>$color];
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}

if($action == 'getTrailList'){
    $weekOffIds = $_REQUEST['weekOffIds'];
    $aprovQry = mysqli_query($con,"SELECT b.*,c.fullname FROM hr_weekoff_history b, mstr_emp c WHERE b.action_by=c.id AND b.main_wo_id='$weekOffIds' ORDER BY b.id DESC");
    $aprovQry_results = mysqli_num_rows($aprovQry);
    if ($aprovQry_results>0) {
        $res = [];
        while($aprov_rows=mysqli_fetch_object($aprovQry)){
            if ($aprov_rows->status==0) {
                $color = 'orange';
                if($aprov_rows->remarks=='Request Update'){
                $color = '#db9514';
            }
            }else if ($aprov_rows->status==1) {
                $color = 'green';
            }else if ($aprov_rows->status==2) {
                $color = '#0b9574';
            }else if ($aprov_rows->status==3) {
                $color = '#404bf8';
            }else if ($aprov_rows->status==4) {
                $color = '#9615d3';
            }else if ($aprov_rows->status==6) {
                $color = 'red';
            }
            $created_on = date('d-m-Y h:i:s', strtotime($aprov_rows->created_on));
            $reason = $aprov_rows->reason;
            if($aprov_rows->reason==null){
                $reason='';
            }
            $res[] = ['remarks'=>$aprov_rows->remarks,'fullname'=>$aprov_rows->fullname,'created_on'=>$created_on,'reason'=>$reason,'ip_addr'=>$aprov_rows->ip_addr,'color'=>$color];
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}


if($action == 'approvalSectionButtonChk'){
    $sessionid = $_REQUEST['approver'];
    $stage_no = $_REQUEST['stageNo'];
    $stsVls = $_REQUEST['stsVls'];
    $empid = $_REQUEST['action_by'];
    //******************* */
    $deptid = getdeptid($con, $empid);
    $approver = checkbutton($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '',$gettable = '',$colfield1 = '',$refdata1 = '',$colfield2 = '',$colfield3 = '',$created_by='');
    $approvers_array = explode(",", $approver);
    $cntapprvrs = count($approvers_array);
    //******************* */
    $allApproveTabWithBtn = '0';
    $allApproveTab = '0';
    $releaseApproveTab = '0';
    $aprReChkHoldBtn = '0';
    $releaseBtn = '0';

    if (in_array($sessionid, $approvers_array) && ($stsVls == 0 || $stsVls == 2 || $stsVls == 4)) {
        $allApproveTabWithBtn = '1';
        if ($cntapprvrs != 0 && $stsVls != 1 && $stsVls != 6 && $stsVls != 4) {
            $allApproveTab = '1';
        }else if (in_array($sessionid, $approvers_array) && $stsVls == 4 && $stsVls != 6 && $cntapprvrs != 0) {
            $releaseApproveTab = '1';
        }
        //*************** */
        if ($stsVls != 4) {
            $aprReChkHoldBtn = '1';
        } else if ($stsVls == 4 ) {
            $releaseBtn = '1';
        }
    }
    $res[] = ['allApproveTabWithBtn'=>$allApproveTabWithBtn,'allApproveTab'=>$allApproveTab,'releaseApproveTab'=>$releaseApproveTab,'aprReChkHoldBtn'=>$aprReChkHoldBtn,'releaseBtn'=>$releaseBtn,'example'=>$stsVls];
    echo json_encode($res);
}


//-------------Approval Section
if ($action=='approvePending') {
    // $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_weekoff WHERE created_on<>'0000-00-00 00:00:00' AND status IN ('0','2','4')");
    // $count_all = mysqli_num_rows($sql_count_allreq);
    
    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_weekoff WHERE created_on<>'0000-00-00 00:00:00' AND status IN ('0','2','4') ORDER BY id DESC");
    $dprQry_results = mysqli_num_rows($sql_count_allreq);

    if ($dprQry_results>0) {
        $counter=0;
        $jsonData = [];
        while($rows=mysqli_fetch_object($sql_count_allreq)){
            $stageNo = $rows->stage;
            $statusVls = $rows->status;
            $createdBy = $rows->created_by;
            $departmentIds = getdeptid($con, $createdBy);
            //********Approved User Access
            // $getApproverList = getApproverList($con, $menuid, $stageNo);
            $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
            //********Approved User Access
            
            $viewid = '4';
    
            if ($getApproverList==$sessionid) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $request_no = $rows->request_no;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y h:i:s', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            $created_by_name = created_by_nm_fn($con, $created_by);
            
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_weekoff_history', 'main_wo_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_weekoff_history WHERE main_wo_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_weekoff_history', 'main_wo_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $emp_rows_num=$rows->emp_list;

            $orgName = getOrgName($con,$rows->org_id);
            $jsonData[] = ['ids'=>$ids,'orgName'=>$orgName,'request_no'=>$request_no,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>$viewid,'created_by'=>$empid,'created_by_name'=>$created_by_name,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'count_all_a'=>$count_all_a,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            }
        }
    }else{
        $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}
//-------------Approval Section


// -----------function Part
function getEmpVls($con, $empID){
    // $chkEmpId = "SELECT a.* FROM hr_weekoff_emp_list a WHERE a.emp_id!='$empID' OR (a.emp_id='$empID' AND a.request_no IN (SELECT b.request_no FROM hr_weekoff b WHERE b.status!='1'))";
    $chkEmpId = "SELECT a.* FROM hr_weekoff_emp_list a WHERE a.emp_id='$empID'";
    $chkEmpIdQry = mysqli_query($con, $chkEmpId);
    return mysqli_num_rows($chkEmpIdQry);
}

function getEmployeeDtls($con, $getIds){
    $weeOffQry = mysqli_query($con,"SELECT b.*,f.id as empIdsVls,f.fullname as empName,f.designation FROM hr_weekoff a, hr_weekoff_emp_list b, mstr_emp f WHERE a.id='$getIds' AND a.request_no=b.request_no AND b.emp_id=f.id");
    $jsonData = [];
    while($rows=mysqli_fetch_object($weeOffQry)){
        // $jsonData[] = $rows;
        $designation = getPosition($con,$rows->empIdsVls);
        $jsonData[] = ['empIdsVls'=>$rows->empIdsVls,'empName'=>$rows->empName,'designation'=>$designation,'week_day'=>$rows->week_day,'frm_dt'=>$rows->frm_dt,'to_dt'=>$rows->to_dt];
    }
    return $jsonData;
}
function getPosition($con,$empIdsVls){
    $weeOffQry = mysqli_query($con,"SELECT b.position FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$empIdsVls' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))");
    $rows=mysqli_fetch_object($weeOffQry);
    return $rows->position;
}
function getOrgName($con,$orgIds){
    $weeOffQry = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$orgIds'");
    $rows=mysqli_fetch_object($weeOffQry);
    return $rows->organisation;
}
function getSubmitedEmpName($con,$requestNos){
    $weeOffQry = mysqli_query($con,"SELECT * FROM hr_weekoff_emp_list WHERE request_no='$requestNos'");
    $vls=[];
    while($rows=mysqli_fetch_object($weeOffQry)){
        $vls[]=$rows;
    }
    return $vls;
}









// ******************************************* DPR Relax Start

if ($action=='getEmpListEdit') {
    $ids = $_POST['ids'];
    $qry = "SELECT a.*,b.fullname FROM hr_bonus_request_emp_edit a, mstr_emp b WHERE a.emp_id=b.id AND a.ed_br_id='$ids'";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res=[];
        while ($rows = mysqli_fetch_object($sqlQry)) {
            $res[]=$rows;
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}












// ************************************ New DPR_Relax **********************

if($action=='employeeListCheck'){
    $addDataVls = $_REQUEST['addDataVls'];
    // $qry = "SELECT `id`, `fullname` FROM `mstr_emp` WHERE `status`='1' ORDER BY fullname ASC";
    $qry = "SELECT `id`, `fullname` FROM `mstr_emp` WHERE `status`='1' AND `id` IN (SELECT mstr_emp_id FROM hr_attendance_mstr WHERE loc_type='office') ORDER BY fullname ASC";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res=[];
        while ($rows = mysqli_fetch_array($sqlQry)) {
            $empIds = $rows['id'];
            $qry_a = mysqli_query($con, "SELECT * FROM `hr_dpr_emp_list` WHERE `emp_id`='$empIds'");
            if (mysqli_num_rows($qry_a)==0) {
                $res[]=['ids'=>$rows['id'],'empName'=>mb_convert_encoding($rows['fullname'], 'UTF-8', 'UTF-8')];
            }else{
                $qry_b = mysqli_query($con, "SELECT a.*, b.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$empIds' AND a.main_request_no=b.request_no AND b.status='1' AND b.from_date<='$correntDt' AND b.last_relaxation_date>='$correntDt' ORDER BY a.id DESC LIMIT 1");
                if (mysqli_num_rows($qry_b)>0) {
                    $rows_b = mysqli_fetch_array($qry_b);
                    $main_request_no = $rows_b['main_request_no'];
                    $qry_c = mysqli_query($con, "SELECT a.*, b.* FROM hr_dpr_emp_list a, hr_dpr_emp_cancel b WHERE a.emp_id='$empIds' AND a.main_request_no='$main_request_no' AND a.cancel_request_no=b.cancel_request_no AND b.status='1' ORDER BY a.id DESC LIMIT 1");
                    if (mysqli_num_rows($qry_c)>0) {
                        $res[]=['ids'=>$rows['id'],'empName'=>mb_convert_encoding($rows['fullname'], 'UTF-8', 'UTF-8')];
                    }
                }else{
                    if($addDataVls=='0000'){ // ---- Doubt this condition
                        // $stsChk = " AND b.status IN ('0','6')";
                        $stsChk = "";
                    }else{
                        $stsChk = " AND b.status = '6'";
                    }
                    $qry_b = mysqli_query($con, "SELECT a.*, b.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$empIds' AND a.main_request_no=b.request_no $stsChk ORDER BY a.id DESC LIMIT 1");
                    if (mysqli_num_rows($qry_b)>0) {
                        $res[]=['ids'=>$rows['id'],'empName'=>mb_convert_encoding($rows['fullname'], 'UTF-8', 'UTF-8')];
                    }
                }
            }
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}

if($action=='createdByListCheck'){
    // $qry = "SELECT `id`, `fullname` FROM `mstr_emp` WHERE `status`='1' ORDER BY fullname ASC";
    $qry = "SELECT `id`, `fullname` FROM `mstr_emp` WHERE `status`='1' AND `id` IN (SELECT mstr_emp_id FROM hr_attendance_mstr WHERE loc_type='office') ORDER BY fullname ASC";
    $sqlQry = mysqli_query($con, $qry);
    if (mysqli_num_rows($sqlQry)>0) {
        $res=[];
        while ($rows = mysqli_fetch_array($sqlQry)) {
            $res[]=['ids'=>$rows['id'],'empName'=>mb_convert_encoding($rows['fullname'], 'UTF-8', 'UTF-8')];
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}

if($action=='singleEmpDetails'){
    $empIds = $_REQUEST['empIds'];
    $qry = "SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='".$empIds."'";
    $sqlQry = mysqli_query($con, $qry);
    $rows = mysqli_fetch_array($sqlQry);
    if ($rows['mstr_ref_id'] != 0) {
        $checkRef = "a.ref_id='".$rows['mstr_ref_id']."'";
    }else{
        $checkRef = "a.emp_name='$empIds'";
    }
    $qry_a = "SELECT a.position,b.id as lIds,b.lname,c.id as orgIds,c.organisation,d.id as deptIds,d.dept_name FROM hr_employee_service_register a, hr_location b, prj_organisation c, hr_department d WHERE a.location_id=b.id AND a.org_nm=c.id AND a.department_id=d.id AND $checkRef";
    $sqlQry_a = mysqli_query($con, $qry_a);
    $rows_a = mysqli_fetch_array($sqlQry_a);
    echo json_encode($rows_a);
}


if ($action=='allMyDprBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($action=='allMyPendingDprBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($action=='allDprBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    $srch_req_no = $_REQUEST['srch_req_no'];
    $createdBy = $_REQUEST['createdBy'];
    $statusVls = $_REQUEST['statusVls'];

    $allQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allQryVls .= "";
    }
    //-----------
    if (!empty($srch_req_no)) {
        $allQryVls .= " AND request_no='$srch_req_no'";
    }else{
        $allQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allQryVls .= " AND created_by='$createdBy'";
    }else{
        $allQryVls .= "";
    }
    if (empty($statusVls)) {
        $allQryVls .= "";
    }else if($statusVls!="'0','2'"){
        $allQryVls .= " AND status='$statusVls'";
    }else{
        $allQryVls .= " AND status IN ($statusVls)";
    }
}
if ($moduleMenuTab == 'allDprBodyCheck' || $moduleMenuTab == 'allMyDprBodyCheck' || $moduleMenuTab == 'allMyPendingDprBodyCheck') {
    //************ //---Mandatory Start
    $searchAllVls = $_REQUEST['searchAllVls']; // Search in all columns.
    $num = $_REQUEST['num'];
    $rowsLmt = $_REQUEST['rows'];
    $rowsdata = explode('|', $rowsLmt);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;

    //-------Shorting
    $sortby = $_REQUEST['sortby'];
    $sortbyId = $_REQUEST['sortbyId'];
    if(!empty($sortby)){
        $orderBy = " ORDER BY ".$sortby." ".$sortbyId;
    }else{
        $orderBy = " ORDER BY id DESC";
    }
    //-------Shorting


    if ($moduleMenuTab == 'allDprBodyCheck'){
        $createdBBy = "";
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyDprBodyCheck'){
        $createdBBy = " AND created_by='$sessionid'";
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyPendingDprBodyCheck') {
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }
    }
    
    if($searchAllVls!='' && $searchAllVls!=NULL){
        $dateFrmt = date('y-m-d', strtotime($searchAllVls));
        $allClmSearch = " AND (request_no LIKE '%".$searchAllVls."%' OR from_date LIKE '%".$dateFrmt."%' OR last_relaxation_date LIKE '%".$dateFrmt."%' OR created_on LIKE '%".$searchAllVls."%' OR created_by IN (SELECT id FROM mstr_emp WHERE fullname LIKE '%".$searchAllVls."%'))";
    }else{
        $allClmSearch = "";
    }

    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00' $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all = mysqli_num_rows($sql_count_allreq);

    $sql_count_allreq_a = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00'  $allQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all_a = mysqli_num_rows($sql_count_allreq_a);

    
    // echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
    //************ //---Mandatory End
    
    $getAllDprRelaxReqNoListFn = $_REQUEST['getAllDprRelaxReqNoListFn'];
    if($getAllDprRelaxReqNoListFn!='' && $getAllDprRelaxReqNoListFn!=NULL && $getAllDprRelaxReqNoListFn!=undefined){
        $limit = '';
    }
    $dprQry = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00' $allQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy $limit");
    $dprQry_results = mysqli_num_rows($dprQry);
    // echo 'dprQry_results : '.$dprQry_results;
    // exit();
    if ($dprQry_results>0) {
        $counter=$start;
        $jsonData = [];
        while($rows=mysqli_fetch_object($dprQry)){
            $request_noss = $rows->request_no;
            $dprQry_aa = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main_history WHERE request_no='$request_noss' ORDER BY id DESC LIMIT 1");
            $rows_aa=mysqli_fetch_object($dprQry_aa);
            $action_by_id = $rows_aa->action_by;
            $stageNo = $rows->stage;
            $statusVls = $rows->status;
            $createdBy = $rows->created_by;
            $departmentIds = getdeptid($con, $createdBy);
            //********Approved User Access
            // $getApproverList = getApproverList($con, $menuid, $stageNo);
            $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
            // if ($rows->created_by==$sessionid || $getApproverList==$sessionid) { // own with approver
            if($moduleMenuTab == 'allDprBodyCheck'){
                $detailsOfUserWise = 0==0;
                $viewid = '1';
            }else if($moduleMenuTab == 'allMyDprBodyCheck'){
                $detailsOfUserWise = $rows->created_by==$sessionid;
                $viewid = '2';
            }else if($moduleMenuTab == 'allMyPendingDprBodyCheck'){
                if ($numAddDPRReq==2 || $numAddDPRReq==3) {
                    $detailsOfUserWise = $action_by_id==$sessionid;
                }else{
                    $detailsOfUserWise = $getApproverList==$sessionid;
                }
                // $detailsOfUserWise = $getApproverList==$sessionid;
                $viewid = '3';
            }
            // echo 'getApproverList888888888 : '.$getApproverList;
            // exit();

            if ($detailsOfUserWise) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $request_no = $rows->request_no;
            $from_date = $rows->from_date;
            $last_relaxation_date = $rows->last_relaxation_date;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y h:i:s', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            $created_by_name = created_by_nm_fn($con, $created_by);
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_dpr_emp_main_history', 'main_dpr_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main_history WHERE main_dpr_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_dpr_emp_main_history', 'main_dpr_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $bnsQry_c = mysqli_query($con,"SELECT * FROM hr_dpr_emp_list WHERE main_request_no='$request_no'"); //*****New Added
            $emp_rows_num=mysqli_num_rows($bnsQry_c);

            $from_date = date('d-m-Y', strtotime($from_date));
            $last_relaxation_date = date('d-m-Y', strtotime($last_relaxation_date));
            
            $jsonData[] = ['ids'=>$ids,'request_no'=>$request_no,'from_date'=>$from_date,'last_relaxation_date'=>$last_relaxation_date,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>$viewid,'created_by'=>$empid,'created_by_name'=>$created_by_name,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'count_all_a'=>$count_all_a,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            }
        }
    }else{
            $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}


/*       Backup
if ($numAddDPRReq==1) {
    //************ //---Mandatory Start
    $num = $_REQUEST['num'];
    $rows = $_REQUEST['rows'];
    $rowsdata = explode('|', $rows);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;

    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'' $allQryVls ORDER BY id DESC");
    $count_all = mysqli_num_rows($sql_count_allreq);

    // echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
    //************ //---Mandatory End

    $dprQry = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main WHERE created_on<>'' $allQryVls ORDER BY id DESC");
    $dprQry_results = mysqli_num_rows($dprQry);
    // echo 'dprQry_results : '.$numAddDPRReq;
    // exit();
    if ($dprQry_results>0) {
        $counter=$start;
        $jsonData = [];
        while($rows=mysqli_fetch_object($dprQry)){
            $stageNo = $rows->stage;
            //********Approved User Access
            $getApproverList = getApproverList($con, $menuid, $stageNo);
            // if ($rows->created_by==$sessionid || $getApproverList==$sessionid) { // own with approver
            if ($rows->created_by==$sessionid) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $request_no = $rows->request_no;
            $from_date = $rows->from_date;
            $last_relaxation_date = $rows->last_relaxation_date;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_dpr_emp_main_history', 'main_dpr_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_dpr_emp_main_history WHERE main_dpr_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_dpr_emp_main_history', 'main_dpr_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $bnsQry_c = mysqli_query($con,"SELECT * FROM hr_dpr_emp_list WHERE main_request_no='$request_no'"); //*****New Added
            $emp_rows_num=mysqli_num_rows($bnsQry_c);
            
            $jsonData[] = ['ids'=>$ids,'request_no'=>$request_no,'from_date'=>$from_date,'last_relaxation_date'=>$last_relaxation_date,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>'1','created_by'=>$empid,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            
            }
        }
    }else{
            $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}
*/






if($action == 'getSingleDprDetails'){
    $getIds = $_REQUEST['getIds'];
    $cancelEditValues = $_REQUEST['cancelEditValues'];
    if($cancelEditValues==''){
        $cancelEditValues='0';
    }
    $vlsChk = $_REQUEST['vlsChk'];
    if($vlsChk=='Cancel'){
        if($cancelEditValues=='cancelEditValues' || $cancelEditValues=='cancelViewValues'){
            $qry = "SELECT a.* FROM hr_dpr_emp_cancel a, hr_dpr_emp_cancel_history b WHERE a.cancel_request_no='$getIds' AND a.id=b.cancel_dpr_id";
        }else{
            $qry = "SELECT a.* FROM hr_dpr_emp_main a, hr_dpr_emp_main_history b WHERE a.request_no='$getIds' AND a.id=b.main_dpr_id";
        }
    }else{
        $vlsChk=='0';
        $qry = "SELECT a.* FROM hr_dpr_emp_main a, hr_dpr_emp_main_history b WHERE a.id='$getIds' AND a.id=b.main_dpr_id";
    }
    $dprQry = mysqli_query($con,$qry);
    $rows=mysqli_fetch_object($dprQry);
    $fromDate = $rows->from_date;
    $stageNo = $rows->stage;
    $statusVls = $rows->status;
    $createdBy = $rows->created_by;
    $lastRelaxationDate = $rows->last_relaxation_date;
    $departmentIds = getdeptid($con, $createdBy);
    if($vlsChk=='Cancel'){
        $getIds = $rows->id;
        $qry_a = "SELECT * FROM hr_dpr_emp_main WHERE id='$getIds'";
        $dprQry_a = mysqli_query($con,$qry_a);
        $rows_a=mysqli_fetch_object($dprQry_a);
        $fromDate = $rows_a->from_date;
        $lastRelaxationDate = $rows_a->last_relaxation_date;
    }
    $getEmployeeDtls = getEmployeeDtls($con, $getIds, $vlsChk, $cancelEditValues);
    $getEmployeeActivSts = getEmployeeActiveStatus($con, $getIds);
    // $action_by = getApproverList($con, $menuid, $rows->stage);
    $action_by = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
    $res[] = ['ids'=>$rows->id,'requestNos'=>$rows->request_no,'from_date'=>$fromDate,'last_relaxation_date'=>$lastRelaxationDate,'getEmployeeDtls'=>$getEmployeeDtls,'menuid'=>$menuid,'stsVls'=>$rows->status,'stageNo'=>$rows->stage,'approver'=>$sessionid,'action_by'=>$action_by,'getEmployeeActivSts'=>$getEmployeeActivSts,'qry'=>$qry];
    echo json_encode($res);
}

/*
if($action == 'getDprRelaxReqNoListVls'){
    $dprQry = mysqli_query($con,"SELECT * FROM `hr_dpr_emp_main` WHERE `status`<>'1' ORDER BY id DESC"); //--Pending
    $jsonData = [];
    while($rows=mysqli_fetch_object($dprQry)){
        $jsonData[] = $rows;
    }
    echo json_encode($jsonData);
}
    */

if($action == 'getDprRelaxReqNoListVls'){
    $ids = $_REQUEST['ids'];
    $cnclReqNo = getCancelReqNoFn($con, $ids);
    // $dprQry = mysqli_query($con,"SELECT * FROM `hr_dpr_emp_main` WHERE `status`<>'1' ORDER BY id DESC"); //--Pending
    $dprQry = mysqli_query($con,"SELECT * FROM `hr_dpr_emp_main` WHERE `status`='1' ORDER BY id DESC"); //--Pending
    $jsonData = [];
    if($ids!='0'){
        $jsonData[] = $cnclReqNo;
    }
    while($rows=mysqli_fetch_object($dprQry)){
        $jsonData[] = $rows;
        // $jsonData[] = ['ff'=>$rows];
    }
    echo json_encode($jsonData);
}

if($action == 'getMainDprRelaxReqNoListVls'){
    $ids = $_REQUEST['ids'];
    $cnclReqNo = getCancelReqNoFn($con, $ids);
    // $dprQry = mysqli_query($con,"SELECT * FROM `hr_dpr_emp_main` WHERE `status`<>'1' ORDER BY id DESC"); //--Pending
    $dprQry = mysqli_query($con,"SELECT * FROM `hr_dpr_emp_main` WHERE 1 ORDER BY id DESC"); //--Pending
    $jsonData = [];
    if($ids!='0'){
        $jsonData[] = $cnclReqNo;
    }
    while($rows=mysqli_fetch_object($dprQry)){
        $jsonData[] = $rows;
        // $jsonData[] = ['ff'=>$rows];
    }
    echo json_encode($jsonData);
}

if ($action=='allMyDprCancelBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    // $cancel_request_no = $_REQUEST['cancel_request_no'];
    // $relaxation_request_no = $_REQUEST['relaxation_request_no'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    //-----------
    $cancel_req_no = $_REQUEST['cancel_req_no'];
    $relax_req_no = $_REQUEST['relax_req_no'];
    $createdBy = $_REQUEST['createdBy'];

    $allCancelQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allCancelQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allCancelQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    //-----------
    if (!empty($cancel_req_no)) {
        $allCancelQryVls .= " AND cancel_request_no='$cancel_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($relax_req_no)) {
        $allCancelQryVls .= " AND request_no='$relax_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allCancelQryVls .= " AND created_by='$createdBy'";
    }else{
        $allCancelQryVls .= "";
    }
}
if ($action=='allMyPendingDprCancelBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    //-----------
    $cancel_req_no = $_REQUEST['cancel_req_no'];
    $relax_req_no = $_REQUEST['relax_req_no'];
    $createdBy = $_REQUEST['createdBy'];

    $allCancelQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allCancelQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allCancelQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    //-----------
    if (!empty($cancel_req_no)) {
        $allCancelQryVls .= " AND cancel_request_no='$cancel_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($relax_req_no)) {
        $allCancelQryVls .= " AND request_no='$relax_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allCancelQryVls .= " AND created_by='$createdBy'";
    }else{
        $allCancelQryVls .= "";
    }
}
if ($action=='allDprCancelBodyCheck') {
    $numAddDPRReq = $_REQUEST['num'];
    $frm_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['to_date'];
    //-----------
    $cancel_req_no = $_REQUEST['cancel_req_no'];
    $relax_req_no = $_REQUEST['relax_req_no'];
    $createdBy = $_REQUEST['createdBy'];

    $allCancelQryVls = "";

    if (!empty($frm_date)) {
        if (!empty($to_date)) {
            $allCancelQryVls .= " AND DATE(created_on)>='$frm_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$frm_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($to_date)) {
        if (!empty($frm_date)) {
            $allCancelQryVls .= " AND DATE(created_on)<='$to_date'";
        }else{
            $allCancelQryVls .= " AND DATE(created_on)='$to_date'";
        }
    }else{
        $allCancelQryVls .= "";
    }
    //-----------
    if (!empty($cancel_req_no)) {
        $allCancelQryVls .= " AND cancel_request_no='$cancel_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($relax_req_no)) {
        $allCancelQryVls .= " AND request_no='$relax_req_no'";
    }else{
        $allCancelQryVls .= "";
    }
    if (!empty($createdBy)) {
        $allCancelQryVls .= " AND created_by='$createdBy'";
    }else{
        $allCancelQryVls .= "";
    }
}
if ($moduleMenuTab == 'allDprCancelBodyCheck' || $moduleMenuTab == 'allMyDprCancelBodyCheck' || $moduleMenuTab == 'allMyPendingDprCancelBodyCheck') {
    //************ //---Mandatory Start
    $searchAllVls = $_REQUEST['searchAllVls']; // Search in all columns.
    $num = $_REQUEST['num'];
    $rowsLmt = $_REQUEST['rows'];
    $rowsdata = explode('|', $rowsLmt);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;
    
    //-------Shorting
    $sortby = $_REQUEST['sortby'];
    $sortbyId = $_REQUEST['sortbyId'];
    if(!empty($sortby)){
        $orderBy = " ORDER BY ".$sortby." ".$sortbyId;
    }else{
        $orderBy = " ORDER BY id DESC";
    }
    //-------Shorting

    if ($moduleMenuTab == 'allDprCancelBodyCheck'){
        $createdBBy = "";
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyDprCancelBodyCheck'){
        $createdBBy = " AND created_by='$sessionid'";
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = "";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='1'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==4) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==5) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==6) {
            $detailsOfTabWise = " AND status='6'";
            $vlsChk = "1";
        }else{
            $detailsOfTabWise = "";
            $vlsChk = "0";
        }
    }else if ($moduleMenuTab == 'allMyPendingDprCancelBodyCheck') {
        if ($numAddDPRReq==1) {
            $detailsOfTabWise = " AND (status='2' OR status='0')";
            $vlsChk = "1";
        }else if ($numAddDPRReq==2) {
            $detailsOfTabWise = " AND status='3'";
            $vlsChk = "1";
        }else if ($numAddDPRReq==3) {
            $detailsOfTabWise = " AND status='4'";
            $vlsChk = "1";
        }
    }
    if($searchAllVls!='' && $searchAllVls!=NULL){
        $allClmSearch = " AND (cancel_request_no LIKE '%".$searchAllVls."%' OR request_no LIKE '%".$searchAllVls."%' OR created_on LIKE '%".$searchAllVls."%' OR created_by IN (SELECT id FROM mstr_emp WHERE fullname LIKE '%".$searchAllVls."%'))";
    }else{
        $allClmSearch = "";
    }

    $getAllDprRelaxCnclReqNoListFn = $_REQUEST['getAllDprRelaxCnclReqNoListFn'];
    if($getAllDprRelaxCnclReqNoListFn!='' && $getAllDprRelaxCnclReqNoListFn!=NULL && $getAllDprRelaxCnclReqNoListFn!=undefined){
        $limit = '';
    }
    

    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all = mysqli_num_rows($sql_count_allreq);

    
    $sql_count_allreq_a = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' $allCancelQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy");
    $count_all_a = mysqli_num_rows($sql_count_allreq_a);

    // echo '<input type="hidden" id="count_rows_'.$num.'" value="'."$count_all".'">';
    //************ //---Mandatory End

    $dprQry = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' $allCancelQryVls $detailsOfTabWise $createdBBy $allClmSearch $orderBy $limit");
    $dprQry_results = mysqli_num_rows($dprQry);
    // echo 'dprQry_results : '.$numAddDPRReq;
    // exit();
    if ($dprQry_results>0) {
        $counter=$start;
        $jsonData = [];
        while($rows=mysqli_fetch_object($dprQry)){
            $stageNo = $rows->stage;
            $statusVls = $rows->status;
            $createdBy = $rows->created_by;
            $departmentIds = getdeptid($con, $createdBy);
            //********Approved User Access
            // $getApproverList = getApproverList($con, $menuid, $stageNo);
            $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
            // if ($rows->created_by==$sessionid || $getApproverList==$sessionid) { // own with approver
            if($moduleMenuTab == 'allDprCancelBodyCheck'){
                $detailsOfUserWise = 0==0;
                $viewid = '1';
            }else if($moduleMenuTab == 'allMyDprCancelBodyCheck'){
                $detailsOfUserWise = $rows->created_by==$sessionid;
                $viewid = '2';
            }else if($moduleMenuTab == 'allMyPendingDprCancelBodyCheck'){
                $detailsOfUserWise = $getApproverList==$sessionid;
                $viewid = '3';
            }

            if ($detailsOfUserWise) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $cancel_request_no = $rows->cancel_request_no;
            $request_no = $rows->request_no;
            $from_date = $rows->from_date;
            $last_relaxation_date = $rows->last_relaxation_date;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y h:i:s', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_dpr_emp_cancel_history', 'cancel_dpr_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel_history WHERE cancel_dpr_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $empName = getEmpName($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_dpr_emp_cancel_history', 'cancel_dpr_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $bnsQry_c = mysqli_query($con,"SELECT * FROM hr_dpr_emp_list WHERE cancel_request_no='$cancel_request_no'"); //*****New Added
            $emp_rows_num=mysqli_num_rows($bnsQry_c);
            
            $jsonData[] = ['ids'=>$ids,'cancel_request_no'=>$cancel_request_no,'request_no'=>$request_no,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>$viewid,'created_by'=>$empid,'created_by_name'=>$empName,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'count_all_a'=>$count_all_a,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            }
        }
    }else{
            $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}

if($action == 'getCancelTrailList'){
    $dprIds = $_REQUEST['dprIds'];
    $aprovQry = mysqli_query($con,"SELECT b.*,c.fullname FROM hr_dpr_emp_cancel_history b, mstr_emp c WHERE b.action_by=c.id AND b.cancel_dpr_id='$dprIds' ORDER BY b.id DESC");
    $aprovQry_results = mysqli_num_rows($aprovQry);
    if ($aprovQry_results>0) {
        $res = [];
        while($aprov_rows=mysqli_fetch_object($aprovQry)){
            if ($aprov_rows->status==0) {
                $color = 'orange';
                if($aprov_rows->remarks=='Request Update'){
                $color = '#db9514';
            }
            }else if ($aprov_rows->status==1) {
                $color = 'green';
            }else if ($aprov_rows->status==2) {
                $color = '#0b9574';
            }else if ($aprov_rows->status==3) {
                $color = '#404bf8';
            }else if ($aprov_rows->status==4) {
                $color = '#9615d3';
            }else if ($aprov_rows->status==6) {
                $color = 'red';
            }
            $reason = $aprov_rows->reason;
            if($aprov_rows->reason==null){
                $reason='';
            }
            $created_on = date('d-m-Y h:i:s', strtotime($aprov_rows->created_on));
            $fullnameVls = $aprov_rows->fullname;
            if($aprov_rows->action_by == '0'){
                $aprovQry_a = mysqli_query($con,"SELECT b.*,c.fullname FROM hr_dpr_emp_cancel_history b, mstr_emp c WHERE b.created_by=c.id AND b.cancel_dpr_id='$dprIds' ORDER BY b.id DESC");
                $aprov_rows_a=mysqli_fetch_object($aprovQry_a);
                $fullnameVls = $aprov_rows_a->fullname;
            }

            $res[] = ['remarks'=>$aprov_rows->remarks,'fullname'=>$fullnameVls,'created_on'=>$created_on,'reason'=>$reason,'ip_addr'=>$aprov_rows->ip_addr,'color'=>$color];
        }
    }else{
        $res = '0';
    }
    echo json_encode($res);
}

//--------------------Approval Section


if ($action=='cancelPending') {
    $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' AND status IN ('2','4') ORDER BY id DESC");
    $dprQry_results = mysqli_num_rows($sql_count_allreq);
    if ($dprQry_results>0) {
        $counter=0;
        $jsonData = [];
        while($rows=mysqli_fetch_object($dprQry)){
            $stageNo = $rows->stage;
            $statusVls = $rows->status;
            $createdBy = $rows->created_by;
            $departmentIds = getdeptid($con, $createdBy);
            //********Approved User Access
            // $getApproverList = getApproverList($con, $menuid, $stageNo);
            $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls,'','',$departmentIds,'',$createdBy);
            
            $viewid = '4';

            if ($getApproverList==$sessionid) {
            //********Approved User Access
            $counter++;
            $ids = $rows->id;
            $cancel_request_no = $rows->cancel_request_no;
            $request_no = $rows->request_no;
            $from_date = $rows->from_date;
            $last_relaxation_date = $rows->last_relaxation_date;
            $getfield = "remarks"; //to fetch approved by id from details table
            $created_on = date('d-m-Y', strtotime($rows->created_on));
            $stsVls = $rows->status;
            $refcolmn = "status";
            $created_by = $rows->created_by;
            
            if($stsVls == '0'){
                  $status = 'Request Raised';
                  $stsColor = 'color:Orange';
            }else{
                $status =  getstatus($con, 'hr_dpr_emp_cancel_history', 'cancel_dpr_id', $ids, $getfield, $refcolmn);
                $stsColor = 'color:green';
            }

            $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_dpr_emp_cancel_history WHERE cancel_dpr_id='$ids' ORDER BY id DESC LIMIT 1"); //*****New Added
            $rows_b=mysqli_fetch_object($bnsQry_b);
            $stsDate = $rows_b->created_on;


            $empid = $rows->created_by;
            $deptid = getdeptid($con, $empid);
            $empName = getEmpName($con, $empid);
            $stage_no = $stageNo;

            if ($stsVls == 0 || $stsVls == 2) {
                $pendingData =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $pendingData = statuswithother($con, 'hr_dpr_emp_cancel_history', 'cancel_dpr_id', $ids, $stsVls, 'action_by');
                if($stsVls=='6'){
                    $color = 'color:Red';
                }else{
                    $color = 'color:Green';
                }
            }

            $bnsQry_c = mysqli_query($con,"SELECT * FROM hr_dpr_emp_list WHERE cancel_request_no='$cancel_request_no'"); //*****New Added
            $emp_rows_num=mysqli_num_rows($bnsQry_c);
            
            $jsonData[] = ['ids'=>$ids,'cancel_request_no'=>$cancel_request_no,'request_no'=>$request_no,'status'=>$status,'statusClr'=>$stsColor,'pendingData'=>$pendingData,'pendingDataColor'=>$color,'viewid'=>$viewid,'created_by'=>$empid,'created_by_name'=>$empName,'created_on'=>$created_on,'stsDate'=>$stsDate,'num'=>$num,'emp_rows_num'=>$emp_rows_num,'count_all'=>$count_all,'stsVls'=>$stsVls,'sessionid'=>$sessionid,'getApproverList'=>$getApproverList];
            }
        }
    }else{
            $jsonData = ['valueCheck'=>'0'];
    }
    echo json_encode($jsonData);
}





// ************************* Function Part
function getEmployeeDtls11($con, $getIds, $vlsChk='0', $cancelEditValues='0'){
    if($vlsChk=='withCancel'){
        $dprQry = mysqli_query($con,"SELECT b.*,c.*,d.*,e.*,f.id as empIdsVls,f.fullname as empName FROM hr_dpr_emp_cancel a, hr_dpr_emp_list b, hr_location c, prj_organisation d, hr_department e, mstr_emp f WHERE a.id='$getIds' AND a.cancel_request_no=b.cancel_request_no AND b.dept_id=e.id AND b.org_id=d.id AND b.loc_id=c.id AND b.emp_id=f.id");
    }else{
        if($cancelEditValues!='0'){
            $dprQry = mysqli_query($con,"SELECT b.*,c.*,d.*,e.*,f.id as empIdsVls,f.fullname as empName FROM hr_dpr_emp_cancel a, hr_dpr_emp_list b, hr_location c, prj_organisation d, hr_department e, mstr_emp f WHERE a.id='$getIds' AND a.cancel_request_no=b.cancel_request_no AND b.dept_id=e.id AND b.org_id=d.id AND b.loc_id=c.id AND b.emp_id=f.id");
        }else{
            $dprQry = mysqli_query($con,"SELECT b.*,c.*,d.*,e.*,f.id as empIdsVls,f.fullname as empName FROM hr_dpr_emp_main a, hr_dpr_emp_list b, hr_location c, prj_organisation d, hr_department e, mstr_emp f WHERE a.id='$getIds' AND a.request_no=b.main_request_no AND b.dept_id=e.id AND b.org_id=d.id AND b.loc_id=c.id AND b.emp_id=f.id");
        }
    }
    $jsonData = [];
    while($rows=mysqli_fetch_object($dprQry)){
        if($vlsChk=='Cancel'){
            if($cancelEditValues!='0'){$vls="";}else{$vls=" AND y.status<>'6'";}
            // $vls=" AND y.status<>'6'";
            $checkEmp = mysqli_query($con, "SELECT * FROM hr_dpr_emp_list x, hr_dpr_emp_cancel y WHERE x.emp_id='$rows->empIdsVls' AND x.cancel_created_on<>'0000-00-00 00:00:00' AND x.main_request_no='$rows->main_request_no' AND x.cancel_request_no=y.cancel_request_no $vls");
            // if(mysqli_num_rows($checkEmp)==0){
            //     $jsonData[] = $rows;
            // }
            if($cancelEditValues!='0'){
                if(mysqli_num_rows($checkEmp)>0){
                    $jsonData[] = $rows;
                }
            }else{
                if(mysqli_num_rows($checkEmp)==0){
                    $jsonData[] = $rows;
                }
            }
        }else{
            $jsonData[] = $rows;
        }
    }
    return $jsonData;
}
function getEmpName($con, $empid){
    $qry = mysqli_query($con,"SELECT a.fullname FROM mstr_emp a WHERE a.id='$empid'");
    $rows=mysqli_fetch_object($qry);
    return $rows->fullname;
}
function getCancelReqNoFn($con, $ids){
    $qry = mysqli_query($con,"SELECT a.request_no AS reqChk, a.cancel_request_no AS cnclReqChk, a.reason AS cnclReason FROM hr_dpr_emp_cancel a WHERE a.id='$ids'");
    $rows=mysqli_fetch_object($qry);
    return $rows;
}

function created_by_nm_fn($con, $created_by){
    $created_by_qry = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$created_by'");
    $row = mysqli_fetch_object($created_by_qry);
    return $row->fullname;
}

?>