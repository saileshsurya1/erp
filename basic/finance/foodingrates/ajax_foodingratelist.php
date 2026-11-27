<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
if (!empty($_POST['action'])) {
  $action = $_POST['action'];
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$i = 0;
if ($action == 'listview') {
  $url = 'finance/foodingrates/mngfoodexpense.php';
  $menuid = getMenuById($con, $url); // provide menu id
  if (isset($_POST['tab_type']) && ($_POST['tab_type'] != '')) {
    $rechecktype = $_POST['tab_type'];
    if ($_POST['tab_type'] == 'all_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                              FROM `fin_food_expense_details` x
                              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                              LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                                ORDER BY x.`id` DESC");
    }
    if ($_POST['tab_type'] == 'mypending_list') {
      $stat = "(x.status='0' OR x.status='2')";
      $totalapprovalstage =  getTotalapprovalstage($con, $menuid);
      $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
      $res = mysqli_query($con, $sql);
      $stage_details = mysqli_fetch_object($res);
      $stage_no = $stage_details->stage_no;
      if ($stage_no == 0) {
        $stagevalue = $totalapprovalstage - 1;
        $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
              FROM `fin_food_expense_details` x
              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
              LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`                        
              WHERE $stat AND  (x.currentapprovalstage = '" . $stagevalue . "') or (x.currentapprovalstage > '" . $stagevalue . "' AND x.status='2') ORDER BY x.`id` DESC");
      } else {          
        $stagevalue = $stage_no - 1;
        $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
              FROM `fin_food_expense_details` x
              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
              LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
              WHERE $stat AND currentapprovalstage = '" . $stagevalue . "' ORDER BY x.`id` DESC");
      }
      //  echo $result;
    }
    if ($_POST['tab_type'] == 'approved_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                              FROM `fin_food_expense_details` x
                              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                            LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                               WHERE x.`status` = '1'  ORDER BY x.`id` DESC");
    }
    if ($_POST['tab_type'] == 'recheck_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                              FROM `fin_food_expense_details` x
                              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                            LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                               WHERE x.`status` = '3' AND x.created_by = '$sessionid'  ORDER BY x.`id` DESC");
    }
    if ($_POST['tab_type'] == 'cancel_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname`
                              FROM `fin_food_expense_details` x
                              LEFT JOIN `hr_location` y ON x.`location`=y.`id`
                              LEFT JOIN `prj_organisation` z ON x.`organization`=z.`id`
                            LEFT JOIN `mstr_emp` a ON x.`created_by`=a.`id`
                               WHERE x.`status` = '6' AND x.created_by = '$sessionid'  ORDER BY x.`id` DESC");
    }
  } else if (isset($_POST['parameter']) && $_POST['parameter'] != '') {
    $rechecktype = $_POST['parameter'];
    $whr_location = '';
    $whr_raisedon = '';
    $whr_raisedby = '';
    $whr_status = '';
    if (($_POST['location'] != '' || $_POST['raisedon'] != '' || $_POST['raisedby'] != '' || $_POST['status'] != '' || $_POST['parameter'] != '')) {
      if (isset($_POST['location']) && $_POST['location'] != '') {
        $location = $_POST['location'];
        $whr_location .= "AND x.`location` = '" . $location . "'";
      } else {
        $whr_location = '';
      }
      if (isset($_POST['raisedon']) && $_POST['raisedon'] != '') {
        $raisedon = $_POST['raisedon'];
        $whr_raisedon .= "AND CAST(x.`created_date` AS DATE) = '" . $raisedon . "'";
      } else {
        $whr_raisedon = '';
      }
      if (isset($_POST['raisedby']) && $_POST['raisedby'] != '') {
        $raisedby = $_POST['raisedby'];
        $whr_raisedby .= "AND x.`created_by` = '" . $raisedby . "'";
      } else {
        $whr_raisedby = '';
      }
      if (isset($_POST['status']) && $_POST['status'] != '') {
        $status = $_POST['status'];
        $whr_status .= "AND x.`status` = '" . $status . "'";
      } else {
        $whr_status = '';
      }
    }
    if ($_POST['parameter'] == 'all_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a  WHERE  x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id`  $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
    }
    if ($_POST['parameter'] == 'mypending_list') {
      $stat = "(x.status='0' OR x.status='2')";
      $totalapprovalstage =  getTotalapprovalstage($con, $menuid);
      $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
      $res = mysqli_query($con, $sql);
      $stage_details = mysqli_fetch_object($res);
      $stage_no = $stage_details->stage_no;
      if ($stage_no == 1) {
        $stagevalue = 0;
        $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a WHERE x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND   $stat AND currentapprovalstage = " . $stagevalue . " $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
      } elseif ($stage_no == 0) {
        $stagevalue = $totalapprovalstage - 1;
        $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a WHERE x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND  $stat AND  (x.currentapprovalstage = '" . $stagevalue . "') or (x.currentapprovalstage > '" . $stagevalue . "' AND x.status='2')  $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
      } else {
        $stagevalue = $stage_no - 1;
        $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a WHERE x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND  $stat AND currentapprovalstage = '" . $stagevalue . "' $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
      }
    }
    if ($_POST['parameter'] == 'approved_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a  WHERE  x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND x.status = '1'  $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
    }
    if ($_POST['parameter'] == 'recheck_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a  WHERE  x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND x.status = '3' $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
    }
    if ($_POST['parameter'] == 'cancel_list') {
      $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation`,a.`fullname` FROM `fin_food_expense_details` x , `hr_location` y,`prj_organisation` z ,`mstr_emp` a  WHERE  x.`location`= y.`id` AND x.`organization`=z.`id` AND x.`created_by`=a.`id` AND x.status = '6' $whr_location $whr_raisedon $whr_raisedby   ORDER BY x.`id` DESC");
    }
  }
  // if ($result->num_rows > 0) {
    while ($all_fetch = mysqli_fetch_object($result)) {
      $i++;
      if ($_POST['tab_type'] == 'mypending_list') {
        $foodid =  $all_fetch->id ;
      $approval_count = mysqli_query($con, "SELECT id  FROM fin_food_expense_approval_details WHERE food_rate_id = '$foodid' AND approved_by = '$sessionid' AND approved_status IN ('99','1','2')");
      if(mysqli_num_rows($approval_count) == 0){
      $stat = $all_fetch->status;
      $url = 'finance/foodingrates/mngfoodexpense.php';
      $menuid = getMenuById($con, $url); // provide menu id
      $stage_no = $all_fetch->currentapprovalstage;

      $request = '';
      $deptid = getdeptid($con, $sessionid);
      if($stat == '0'){
        $status = 'Request Raised';
        $color = 'color:Orange';
      }else{
        $table = "fin_food_expense_approval_details";//details table name
        $fieldname = "food_rate_id";// parent id coulmn name in details table
        $refid = $all_fetch->id;//parent id of main table
        $getfield ="remark";//to fetch approved by id from details table
        $refcolmn = "approved_status";
        $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
        if($stat == 1){
          $color = 'color:green';
        }
        if($stat == 2){
          $color = 'color:#14c7a4';
        }
        if($stat == 3){
          $color = 'color:purple';
        }
        if($stat == 6){
          $color = 'color:red';
        }
      }

      $table = "fin_food_expense_approval_details";//details table name
      $mainid = "id";
      $fieldname = "food_rate_id";// parent id coulmn name in details table
      $refid = $all_fetch->id;//parent id of main table
      $totamnt = $all_fetch->total_rate;//amount of main table
      $getfield ="approved_by";//to fetch approved by id from details table
      $crtedby = $all_fetch->created_by;//Created by id of main table
      $stagenocol = "apprvstage_no";
      $statuscol = "approved_status";
      $cretdeptid = getdeptid($con, $crtedby);
      $tblid = 'id';
  
      if($stat == 2 || $stat == 0){
        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $cretdeptid,$totamnt,$crtedby,$table,$fieldname,$getfield,$statuscol,$tblid,$refid);
      }else{
        $data =  statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
      }
      if ($rechecktype == 'recheck_list') {
        $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a><a href="editfoodexpns.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
      } else {
        $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '&menuid=' . $menuid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
      }

      /////// Approval Remark //////////
      $approval_remark = getapprovalremark($con,$menuid,$table,$refid,$stage_no,$fieldname,$stagenocol,$statuscol,$mainid);
      ///// Approval Remark //////////

      $foodingratelist_arr[] = array(
        "cont_num" => $i,
        "organisation" => $all_fetch->organisation,
        "location" => $all_fetch->lname,
        "raisedby" => $all_fetch->fullname,
        "raisedon" => $all_fetch->created_date,
        "amount" => $all_fetch->total_rate,
        "status" => '<span style=' . $color . '><b>' . $status . '</b></span>   ',
        "noofperson" => $all_fetch->no_of_person,
        "pendingwith" => $data,
        "approval_remark" => $approval_remark,
        "action_html" => $action,
      );
    }else{
      continue;
    }
  }else{
    
    $foodid =  $all_fetch->id ;
    $stat = $all_fetch->status;
    $url = 'finance/foodingrates/mngfoodexpense.php';
    $menuid = getMenuById($con, $url); // provide menu id
    $stage_no = $all_fetch->currentapprovalstage;

    $request = '';
    $deptid = getdeptid($con, $sessionid);
    if($stat == '0'){
      $status = 'Request Raised';
      $color = 'color:Orange';
    }else{
      $table = "fin_food_expense_approval_details";//details table name
      $fieldname = "food_rate_id";// parent id coulmn name in details table
      $refid = $all_fetch->id;//parent id of main table
      $getfield ="remark";//to fetch approved by id from details table
      $refcolmn = "approved_status";
      $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
      if($stat == 1){
        $color = 'color:green';
      }
      if($stat == 2){
        $color = 'color:#14c7a4';
      }
      if($stat == 3){
        $color = 'color:purple';
      }
      if($stat == 6){
        $color = 'color:red';
      }
    }

    $table = "fin_food_expense_approval_details";//details table name
    $mainid = "id";
    $fieldname = "food_rate_id";// parent id coulmn name in details table
    $refid = $all_fetch->id;//parent id of main table
      $totamnt = $all_fetch->total_rate;//amount of main table
    $getfield ="approved_by";//to fetch approved by id from details table
    $crtedby = $all_fetch->created_by;//Created by id of main table
    $stagenocol = "apprvstage_no";
    $statuscol = "approved_status";
    $cretdeptid = getdeptid($con, $crtedby);
    $tblid = 'id';

    if($stat == 2 || $stat == 0){
      $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $cretdeptid,$totamnt, $crtedby,$table,$fieldname,$getfield,$statuscol,$tblid,$refid);
    }else{
      $data =  statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
    }
    if ($rechecktype == 'recheck_list') {
      $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a><a href="editfoodexpns.php?id=' . $all_fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
    } else {
      $action = '<a href="food_expense_view.php?id=' . $all_fetch->id . '&menuid=' . $menuid . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
    }

    /////// Approval Remark //////////
    $approval_remark = getapprovalremark($con,$menuid,$table,$refid,$stage_no,$fieldname,$stagenocol,$statuscol,$mainid);
    ///// Approval Remark //////////

    $foodingratelist_arr[] = array(
      "cont_num" => $i,
      "organisation" => $all_fetch->organisation,
      "location" => $all_fetch->lname,
      "raisedby" => $all_fetch->fullname,
      "raisedon" => $all_fetch->created_date,
      "amount" => $all_fetch->total_rate,
      "status" => '<span style=' . $color . '><b>' . $status . '</b></span>   ',
      "noofperson" => $all_fetch->no_of_person,
      "pendingwith" => $data,
      "approval_remark" => $approval_remark,
      "action_html" => $action,
    );
  }
    }
  // }
  echo json_encode($foodingratelist_arr);
}
if ($action == 'approve') {
  $msg = $_REQUEST['message'];
  $apprdate = $_REQUEST['apprv_date'];
  $foodid = $_REQUEST['foodid'];
  $status = $_REQUEST['status'];
  $creator = $_REQUEST['creator'];
  $stage_no = $_REQUEST['custage'];
  $url = 'finance/foodingrates/mngfoodexpense.php';
  $menuid = getMenuById($con, $url);
  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];
  
  $table = "fin_food_expense_approval_details";//details table name
  $refidcol = "food_rate_id";// parent id coulmn name in details table
  $approvercol ="approved_by";//to fetch approved by id from details table
  $statuscol = "approved_status";

  $result = mysqli_query($con, "SELECT `status`,`currentapprovalstage`,`total_rate` FROM `fin_food_expense_details` WHERE `id`='" . $foodid . "'");
  $all_fetch = mysqli_fetch_object($result);
  $stat = $all_fetch->status;
  $stage_no = $all_fetch->currentapprovalstage;
  $request_amount = $all_fetch->total_rate;

  $custage = ($_REQUEST['custage'])+ 1 ;
  $apstatus = 1;

  $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$foodid,$status,$table,$refidcol,$approvercol,$statuscol);
  // print_r($resultdatas);
  $nstatus = $resultdatas[0];
  $custage = $resultdatas[1];
  $apstatus = $resultdatas[2];
  $remark = $resultdatas[3];
  $apprvstageno = $resultdatas[4];

  $eqcr = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  $querydt = "UPDATE `fin_food_expense_details` SET `status`='$nstatus',`currentapprovalstage` = '$custage' WHERE id = " . $foodid . "";
  $querydtpre = "UPDATE `fin_food_expense_details_prev` SET `status`='1' WHERE food_rate_id = " . $foodid . "";
  $sqldtpre = mysqli_query($con, $querydtpre);
  $sqldt = mysqli_query($con, $querydt);
  $query = "INSERT INTO `fin_food_expense_approval_details`(`food_rate_id`, `message`, `approval_date`, `approved_by`, `update_date`,`remark`,`apprvstage_no`,`approved_status`) VALUES ('$foodid','$msg','$apprdate','$sessionid','$created_on','$remark','$apprvstageno','$apstatus')";

  $sql = mysqli_query($con, $query);
  if ($sql) {
    $request = '';
    $deptid = getdeptid($con, $sessionid);
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '');
    $notificationmsg1 = "Food rate is approved by  :  " . $creatornm . " and pending for next satge approval."; //notification msg
    sendWfnotification($con, $notificationmsg1, $foodid, "FINANCE", '', '',  $employeeid, "finance/foodingrates/food_expense_view.php?id=" . $foodid . "&menuid=" . $menuid . "", $sessionid);
    echo 1;
  }
}

if ($action == 'recheck') {
   $msg = $_REQUEST['msg'];
  $foodid = $_REQUEST['foodid'];
  $stage_no = $_REQUEST['stageno'];
  $created_on = date('Y-m-d H:i:s');
  $status = '3';
  $url = 'finance/foodingrates/mngfoodexpense.php';
  $menuid = getMenuById($con, $url);

  $custage = ($_REQUEST['stageno']) + 1;
  // $array =  payliststatus($con,$menuid,$custage,$status,'');
  // $remark = $array[0];

  $result = mysqli_query($con, "SELECT created_by FROM `fin_food_expense_details` WHERE id = " . $foodid . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->created_by;
  $eqcr = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
   $querydt = "UPDATE `fin_food_expense_details` SET `status`='3' WHERE id = " . $foodid . "";
  $sqldt = mysqli_query($con, $querydt);
  $querydtpre = "UPDATE `fin_food_expense_details_prev` SET `status`='3' WHERE food_rate_id = " . $foodid . "";
  $sqldtpre = mysqli_query($con, $querydtpre);
  $query = "INSERT INTO `fin_food_expense_approval_details`(`food_rate_id`, `message`, `approval_date`, `approved_by`, `update_date`,`remark`,`apprvstage_no`,`approved_status`) VALUES ('$foodid','$msg','$created_on','$sessionid','$created_on','Recheck','$custage','3')";
  $sql = mysqli_query($con, $query);
  if ($sql) {
    $notificationmsg = "Food rate is sent for recheck by :  " . $creatornm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $foodid, "FINANCE", '', '',  $creator, "finance/foodingrates/food_expense_view.php?id=" . $foodid . "", $sessionid);
    echo 1;
  }
}

if ($action == 'cancel') {
  $msg = $_REQUEST['msg'];
  $foodid = $_REQUEST['foodid'];
  $stage_no = $_REQUEST['stageno'];
  $created_on = date('Y-m-d H:i:s');
  $status = '6';
  $url = 'finance/foodingrates/mngfoodexpense.php';
  $menuid = getMenuById($con, $url);

  $custage = ($_REQUEST['stageno']) + 1;
  // $array =  payliststatus($con,$menuid,$custage,$status,'');
  // $remark = $array[0];

  $result = mysqli_query($con, "SELECT created_by FROM `fin_food_expense_details` WHERE id = " . $foodid . "");
  $all_fetch = mysqli_fetch_object($result);
  $creator = $all_fetch->created_by;
  $eqcr = "SELECT fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  $querydt = "UPDATE `fin_food_expense_details` SET `status`='6' WHERE id = " . $foodid . "";
  $sqldt = mysqli_query($con, $querydt);
  $querydtpre = "UPDATE `fin_food_expense_details_prev` SET `status`='6' WHERE food_rate_id = " . $foodid . "";
  $sqldtpre = mysqli_query($con, $querydtpre);
  $query = "INSERT INTO `fin_food_expense_approval_details`(`food_rate_id`, `message`, `approval_date`, `approved_by`, `update_date`,`remark`,`apprvstage_no`,`approved_status`) VALUES ('$foodid','$msg','$created_on','$sessionid','$created_on','cancel','$custage','6')";
  $sql = mysqli_query($con, $query);
  if ($sql) {
    $notificationmsg = "Food rate is Cancelled by :  " . $creatornm . ""; //notification msg
    sendWfnotification($con, $notificationmsg, $foodid, "FINANCE", '', '',  $creator, "finance/foodingrates/food_expense_view.php?id=" . $foodid . "", $sessionid);
    echo 1;
  }
}
