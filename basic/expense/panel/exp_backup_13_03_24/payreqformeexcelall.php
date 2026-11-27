<?php
  require_once('../../config.php');
  $filename = 'payment_requestall.csv';
  $file = fopen($filename, 'w');
  $column_headers = array("Sl.No.", "Request By.", "Request No", "Request for.","Debit Credit Balance",  "Bill Milestone", "Total amount", "Request by Employee code", "Request For Employee Code", "Credit Limit", "Project Name", "Purpose", "Request Date", "Status", "Status Details");  
  fputcsv($file, $column_headers);
  $tabid = $_GET['id']; 
  $sessionid = $_GET['empid'];
  $statusMapping = array(                       
            '2' => 'Pending',
            '3' => 'approve',
            '6' => 'reject',
            '4' => 'hold',
            '5' => 'object'
          );
if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rqst_fr'] != '' || $_GET['rqst_by'] != '' || $_GET['req_no'] != '' || $_GET['searchTamnt'] != '' || $_GET['purpose'] != '' || $_GET['altbsurch'] != '')) {

    $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);   
    $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']); 
    $req_no = mysqli_real_escape_string($con, $_GET['req_no']);  
    $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);
    $purpose = mysqli_real_escape_string($con, $_GET['purpose']);
    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

  $query .= " AND (
    x.created_on LIKE '%" . $altbsurch . "%' OR
    x.created_on LIKE '%" . $altbsurch . "%' OR
    x.req_for LIKE '%" . $altbsurch . "%' OR
    x.total_amount LIKE '%" . $altbsurch . "%' OR    
    x.purpose LIKE '%" . $altbsurch . "%' OR
    x.req_no LIKE '%" . $altbsurch . "%' OR
    x.req_by LIKE '%" . $altbsurch . "%'
)";
    if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
    {  
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
    }else {
        $dates = "";
    }  
    if($tabid == '10'){      
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `exp_payment_request` x, `mstr_emp` y  WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%'  AND `req_no` LIKE '%$req_no%' AND `total_amount` LIKE '%$total_amount%' AND `purpose` LIKE '%$purpose%' AND x.`req_for`=y.`id` ".$dates." AND x.`is_approve_show` !='10' AND x.`req_for`='" . $sessionid . "' $query ORDER BY x.`req_no` ASC");      
    }else if($tabid == '6' || $tabid == '4'|| $tabid == '3'){
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `exp_payment_request` x, `mstr_emp` y  WHERE `req_for` LIKE '%$rqst_fr%'  AND `req_by` LIKE '%$rqst_by%'  AND `req_no` LIKE '%$req_no%' AND `total_amount` LIKE '%$total_amount%' AND `purpose` LIKE '%$purpose%' AND x.`req_for`=y.`id` ".$dates." AND x.`is_approve_show`='".$tabid."' AND x.`req_for`= '" . $sessionid . "' $query ORDER BY x.`req_no` ASC");
    }
    else{
        
        $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_by`='$sessionid' AND x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6' AND x.`is_approve_show` !='10'");  
    }
}else{  
  if($tabid == '10'){

    $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`purpose`, x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid'");
    }else if($tabid == '4'){    
      $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit` ,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`='4'");
    }else if($tabid == '6' ){
      $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`='6'");
    }else if($tabid == '3' ){
      $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`,x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`='3'");
    }else if($tabid == '5' ){
      $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`='5'");    
    }  
    else if($tabid == '2' ){
    $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6' AND x.`is_approve_show`!='3'");
  }else{
    
    $result = mysqli_query($con, "SELECT x.`id`,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`, x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.`created_on`, x.`dr_cr_balnc`, x.`bill_milestone`, x.`req_for_emp_code`, x.`credit_limit`,a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$sessionid' AND x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6' AND x.`is_approve_show` !='10'");    
  }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) 
{
    $Error_message = "NO RECORDS FOUND.";
}else {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $requestno=$fetch->req_no;
        $sqlqwerty=mysqli_query($con,"SELECT x.`fullname` from `mstr_emp` x ,`exp_payment_request` y where  x.`id`=y.`req_by` and y.`req_no`='$requestno'");
		$fetchqwerty=mysqli_fetch_object($sqlqwerty);     
        $stat = $fetch->is_approve_show;
        $status = '';
        if ($stat == 1) {
            $status .= "Request Raised";
        } else if ($stat == 2) {
            $status .= "Awaiting Approval";
        } else if ($stat == 3) {
            $status .= "Approved";
        } else if ($stat == 4) {
            $status .= "Hold";
        } else if ($stat == 5) {
            $status .= "Object";
        } else {
            $status .= "Reject";
        }
        $statusDetails = '';
        $expenditure = mysqli_query($con, "SELECT x.*, y.fullname FROM exp_pyrq_aprvl_rcrd x, mstr_emp y WHERE exp_pyrq_id='$fetch->id' AND x.aprvr_id=y.id ORDER BY x.id DESC LIMIT 1");
        $apprvrcd = mysqli_fetch_object($expenditure);
        if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
            $apprvchk = mysqli_query($con, "SELECT GROUP_CONCAT(x.fullname) AS frstemp, y.* FROM mstr_emp x, exp_pyrq_payaprv_emp y WHERE x.id IN(y.pyrq_empnm) AND pyrq_amtid='$fetch->amt_range_id' AND pyrq_stage='$fetch->nxt_aprvl_stage'");
            $apprvdata = mysqli_fetch_object($apprvchk);
            $statusDetails .= "Pending With " . $apprvdata->frstemp . "";
        } elseif ($fetch->is_approve_show == 3) {
            $statusDetails .= "Approved by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 4) {
            $statusDetails .= "Hold by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 5) {
            $statusDetails .= "Object by " . $apprvrcd->fullname . "";
        } elseif ($fetch->is_approve_show == 6) {
            $statusDetails .= "Reject by " . $apprvrcd->fullname . "";
        }
        $data = array(
            $i,
            $fetchqwerty->fullname,
            $fetch->req_no,            
            $fetch->fullname,
            $fetch->dr_cr_balnc,
            $fetch->bill_milestone,            
            $fetch->total_amount,
            $fetch->req_by_emp_code,
            $fetch->req_for_emp_code,
            $fetch->credit_limit,
            $fetch->pname,
            $fetch->purpose,
            $fetch->created_on,
            $status, $statusDetails
        );
       
        fputcsv($file, $data);
        $i++;
    }
}
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
?>