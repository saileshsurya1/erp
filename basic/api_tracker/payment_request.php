<?php error_reporting(E_ERROR | E_PARSE);?>
<?php
	//Include database connection details
	require_once('../config.php');

	$response=array();

  ################### Insert payment request ###############################
  if($_REQUEST["flag"]=="add_payment_request"){

  	$ch = curl_init();
  	$json = file_get_contents("php://input");
  	$encodeddt=json_decode($json);
  	$auth_key = $encodeddt->auth_key;
  	require_once('checkautharr.php');   //Auth key check exist or not

   $current_date = date("Y-m-d H:i:s");
   $acfrmno = $encodeddt->user_id;
   $createdby = $encodeddt->user_id;
   //$acfrmno = $encodeddt->req_by_emp_code;
   $actoname = $encodeddt->req_for_empnm;
   $actono = $encodeddt->req_for_emp_code;
   $dt = $encodeddt->dt;
   $dbtcdtblnc = $encodeddt->dbtcdtblnc;
   $crdlmt = $encodeddt->crdlmt;
   $projectnmid = $encodeddt->projectnmid;
   $subproject = $encodeddt->subproject;
   $bmsnm = $encodeddt->bmsnm;      $deptid = $encodeddt->deptid;
   $purpose = $encodeddt->purpose;
   $total_amount = $encodeddt->total_amount;

    if($actono=='NA'){
      $actono=0;
    }
    if($dbtcdtblnc==''){
      $dbtcdtblnc='0';
    }
    $prrecd=mysqli_query($con,"SELECT req_no FROM exp_payment_request WHERE status='1' ORDER BY id DESC limit 1");
    $cntrd=mysqli_num_rows($prrecd);
    if($cntrd>0)
    {
      $rqnodata=mysqli_fetch_object($prrecd);
      $pr_reqno = $rqnodata->req_no;
      $get=explode("R",$pr_reqno);
      $incr=$get[1]+1;
      $str='E/PR';
      $str.=$incr;
      $rqno=$str;
    }
    else{
     $rqno='E/PR1';
   }
   $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `pyrq_maxamt`>=$total_amount LIMIT 1 ");
   $total_results = mysqli_num_rows($cnt_stg_qr);

   if($total_results > 0) {
    $totalstg = mysqli_fetch_object($cnt_stg_qr);
    $amtrng_id = $totalstg->id;
    $total_aprv_stg = $totalstg->pyrq_total_stage;
    $datamove="INSERT INTO `exp_payment_request` (`req_by`, `req_by_emp_code`, `req_no`, `req_time`, `req_for`, `req_for_emp_code`, `dr_cr_balnc`, `credit_limit`, `project_id`, `sub_project_id`, `bill_milestone`, `dept_id`, `purpose`, `total_amount`, `amt_range_id`, `ttl_stg`, `stg_count_progrs`, `nxt_aprvl_stage`, `is_approve_show`, `created_by`, `created_on`, `status`) VALUES ('$createdby', '$acfrmno', '$rqno', '$dt', '$actoname', '$actono', '$dbtcdtblnc', '$crdlmt', '$projectnmid', '$subproject', '$bmsnm', '$deptid', '$purpose', '$total_amount', '$amtrng_id', '$total_aprv_stg', '0', '1', '1', '$createdby', '$current_date', '1')";
    $dataquery=mysqli_query($con,$datamove);
    $last_id = mysqli_insert_id($con);

    if($dataquery) {
      $userid = $rqno;
      $expdata = "SELECT * FROM `exp_payment_request` where `id`=$last_id";
      $expquery = mysqli_query($con,$expdata);
      $expcnt = mysqli_num_rows($expquery);
      $dataexpquery = mysqli_fetch_object($expquery);
      $exp_id = $dataexpquery->id;
      $request = $encodeddt->expenditureData;
     // print_r($request);
      for($i = 0; $i < count($request); $i++)
      {
        $amount = $request[$i]->amount;
        $desc = $request[$i]->des;
          $expappendsql="INSERT INTO `exp_expenditure` (`payreq_id`, `description`, `amount`) VALUES ('$exp_id', '$desc', '$amount')";
          $sql2 = mysqli_query($con, $expappendsql);
      }
        
  		$response['status'] = 'success';
  			$response['message'] = "Payment request done Successfully";

  		}else{
  		   $response['status'] = 'failed';
  		  $response['message'] = 'Payment request failed Successfully';
  		}
      
    }
    echo  json_encode($response);
  }

  ################### View payment request ###############################
  if($_REQUEST["flag"]=="view_payment_request"){
    require_once('checkauth.php');   //Auth key check exist or not
    $response=array();
    $response1=array();
    $response2=array();
    $id=$_POST['id'];
    $query = mysqli_query($con,"SELECT x.*, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a, `prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`id`='$id'");
    if(mysqli_num_rows($query) > 0) {
      $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x, `exp_payment_request` y where x.id=y.req_by and y.id='$id'");
      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
      $fetch = mysqli_fetch_object($query); 
      $stat = $fetch->is_approve_show;
      $subprojectid=$fetch->sub_project_id;
      if($subprojectid == 0){ 
      $subprj ="NA";
      } else { 
      $sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= '$subprojectid'");
      $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);
        $subprj = $fetchsubprojnm->spname;
      }
      $billmilestoneid=$fetch->bill_milestone;
      if($billmilestoneid==0) { 
        $bilmilstn = "NA";
      } else {  
        $sqlbill=mysqli_query($con,"SELECT `sub_bms` FROM `prj_sub_bms` WHERE `id`= '$billmilestoneid'");
        $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
        $bilmilstn = $fetchbillmilestone->sub_bms;
      }      if ($fetch->dept_id!="0") {     $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");	        $fetchdptnm = mysqli_fetch_object($dptnmquery);        $department = $fetchdptnm->dept_name;    }else{      $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");        $fetchdept = mysqli_fetch_object($deptquery);        $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");        $fetchdptnm = mysqli_fetch_object($dptnmquery);        $department = $fetchdptnm->dept_name;    }
      if ($stat == 1) {
        $status = "Request Raised";
      }
      else if ($stat == 2) {
        $status = "Awaiting Approval";
      }
      else if ($stat == 3) {
        $status = "Approved";
      }
      else if ($stat == 4) {
        $status = "Hold";
      }
      else if ($stat == 5) {
        $status = "Object";
      }
      else {
        $status = "Reject";
      } 
      if ($stat == 1) { 
        $editable =1;
      }else{
        $editable =0;
      }
      $expenditure = mysqli_query($con,"SELECT * from exp_expenditure where payreq_id='$id' ");
      while($expendituredata = mysqli_fetch_object($expenditure)) {
        $response['id']= $expendituredata->id;
        $response['description']= $expendituredata->description;
        $response['amount']= $expendituredata->amount;
        $records[] = $response;
      }
      $expenditureaprv = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$id'  and x.`aprvr_id`=y.`id` order by x.`created_on`");
      $cont=mysqli_num_rows($expenditureaprv);
      if($cont>0){
        while($expenditureaprvdata = mysqli_fetch_object($expenditureaprv)) { 
          $response2['aprvl_stg']= $expenditureaprvdata->aprvl_stg;
          $response2['action']= $expenditureaprvdata->action;
          $response2['action_by']= $expenditureaprvdata->fullname;
          $response2['aprvl_msg']= $expenditureaprvdata->aprvl_msg;
          $records2[] = $response2;
        }
      }else{
        $records2=[];
      }
      if ($fetch->project_id=="") {
        $prjid = "NA";
      }else{
        $prjid = $fetch->project_id;
      }
      if ($fetch->sub_project_id=="") {
        $subprjid = "NA";
      }else{
        $subprjid = $fetch->sub_project_id;
      }
      if ($fetch->bill_milestone=="") {
        $bmsid = "NA";
      }else{
        $bmsid = $fetch->bill_milestone;
      }
     $journal_list = array("ExpId" =>$fetch->id,"RequestNo" =>$fetch->req_no,"RequestBy" => $fetchqwerty->fullname,"RequestbyEmployeeCode" =>$fetch->req_by_emp_code,"RequestTime" =>$fetch->created_on,"RequestForId" =>$fetch->req_for,"RequestFor" =>$fetch->fullname,"RequestForEmployeeCode" =>$fetch->req_for_emp_code,"DebitCreditBalance" =>$fetch->dr_cr_balnc,"CreditLimit" =>$fetch->credit_limit,"ProjectId" =>$prjid,"Projectname" =>$fetch->pname,"SubProjectId" =>$subprjid,"SubProjectName" =>$subprj,"BMSId" =>$bmsid,"BillMilestone" =>$bilmilstn,"DepartmentId" =>$fetch->dept_id,"Department" =>$department,"Purpose" =>$fetch->purpose,"TotalAmount" =>$fetch->total_amount,"Status" =>$status,"EditExpense" =>$editable,"ExpenseInfo" =>$records,"Expenseapprv" =>$records2);
      $new = array_merge($journal_list,$records,$records2);
      $response1['status']='success';
      $response1['journal_data']=$journal_list;
    }else{
      $response1['status'] = 'failed';
      $response1['message'] = 'User Data not found';
    }
    echo  json_encode($response1);
  }

  ################### Update payment request ###############################
  if($_REQUEST["flag"]=="update_payment_request"){
    $ch = curl_init();
    $json = file_get_contents("php://input");
    $encodeddt=json_decode($json);
    $auth_key = $encodeddt->auth_key;
    require_once('checkautharr.php');   //Auth key check exist or not
   $current_date = date("Y-m-d H:i:s");
   $id = $encodeddt->id;
   $acfrmno = $encodeddt->user_id;
   $createdby = $encodeddt->user_id;
   $acfrmno = $encodeddt->req_by_emp_code;
   $actoname = $encodeddt->req_for_empnm;
   $actono = $encodeddt->req_for_emp_code;
   $dt = $encodeddt->dt;
   $dbtcdtblnc = $encodeddt->dbtcdtblnc;
   $crdlmt = $encodeddt->crdlmt;
   $projectnmid = $encodeddt->projectnm;
   $subproject = $encodeddt->subproject;
   $bmsnm = $encodeddt->bmsnm;      $deptid = $encodeddt->deptid;	
   $purpose = $encodeddt->purpose;
   $total_amount = $encodeddt->total_amount;

    $cnt_stg_qr = mysqli_query($con, "SELECT * FROM `exp_pyrq_payaprv_amount` WHERE `pyrq_maxamt`>=$total_amount LIMIT 1 ");
    $total_results = mysqli_num_rows($cnt_stg_qr);
    if($total_results>0) {
      $totalstg = mysqli_fetch_object($cnt_stg_qr);
      $amtrng_id = $totalstg->id;
      $total_aprv_stg = $totalstg->pyrq_total_stage;

      $datamove="UPDATE exp_payment_request SET `req_time`='$dt', `dr_cr_balnc` = '$dbtcdtblnc', `credit_limit` = '$crdlmt ', `project_id` = '$projectnmid' , `sub_project_id` ='$subproject',   `bill_milestone` ='$bmsnm',   `dept_id` ='$deptid', `purpose`='$purpose',`total_amount`='$total_amount', `ttl_stg`='$total_aprv_stg'  ,  `amt_range_id` = '$amtrng_id' WHERE `id`='$id'";
      $dataquery=mysqli_query($con,$datamove);
      if($dataquery)
      {
        $sqlmove="SELECT * from exp_payment_request WHERE `id`='$id'";
        $sqlquery=mysqli_query($con,$sqlmove);
        $expenseid=mysqli_fetch_object($sqlquery);
        $delexpenditure="DELETE from `exp_expenditure` WHERE `payreq_id`='$id'";
        $delquery=mysqli_query($con,$delexpenditure);
        $request = $encodeddt->expenditureData;
        if($delquery)
        {
          $des = count($request);
          if($des>0){
            for($i = 0; $i < count($request); $i++)
            {
              $amount = $request[$i]->amount;
              $desc = $request[$i]->des;
              $expappendsql="INSERT INTO `exp_expenditure` (`payreq_id`, `description`, `amount`) VALUES ('$id', '$desc', '$amount')";
              $sql2 = mysqli_query($con, $expappendsql);
            }
          } 
        }
      }
        $response['status'] = 'success';
        $response['message'] = "Payment request done Successfully";
      }else{
        $response['status'] = 'failed';
        $response['message'] = 'Payment request failed Successfully';
    }
    echo json_encode($response);
  }
  ################### payment request by me list ###############################
  if($_REQUEST["flag"]=="by_me_payment_request"){
  require_once('checkauth.php');   //Auth key check exist or not
  $response=array();
  $response1=array();
  $enteredid = $_POST['user_id'];

  $result1 = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`, a.`fullname`, b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_by`='$enteredid'  AND x.`status`='1' order by x.`id` desc");
  $total_results = mysqli_num_rows($result1); 
  if($total_results > 0) 
  { 
    while($fetch=mysqli_fetch_object($result1))
    {
      $stat = $fetch->is_approve_show;
      if ($stat == 1) {
        $status = "Request Raised";
      }
      else if ($stat == 2) {
        $status = "Awaiting Approval";
      }
      else if ($stat == 3) {
        $status = "Approved";
      }
      else if ($stat == 4) {
        $status = "Hold";
      }
      else if ($stat == 5) {
        $status = "Object";
      }
      else {
        $status = "Reject";
      }  
      if ($stat == 1) { 
        $editable =1;
      }else{
        $editable =0;
      }
      if ($fetch->dept_id!="0") {
       $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
      }else{
        $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");

          $fetchdept = mysqli_fetch_object($deptquery);
          $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
      }
      $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$enteredid' and status='1'");
      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
      $journal_list = array("ExpId" => $fetch->id,"RequestNo" => $fetch->req_no,"RequestBy" => $fetchqwerty->fullname, "Requestfor" =>$fetch->fullname, "Project" => $fetch->pname,"Department" =>$department, "Total_Amount" => $fetch->total_amount, "Purpose" =>$fetch->purpose, "RequestDate" => $fetch->created_on, "Status" => $status, "EditExpense" => $editable);
      array_push($response,$journal_list);
    }
    $response1['status']='success';
    $response1['journal_list']=$response;
  }
  else{
    $response1['status'] = 'failed';
    $response1['message'] = 'Record not found';
  }
  echo json_encode($response1);
}

  ################### payment request for me list ###############################
  if($_REQUEST["flag"]=="for_me_payment_request"){
    require_once('checkauth.php');   //Auth key check exist or not
    $response=array();
    $response1=array();
    $enteredid = $_POST['user_id'];
    $result1 = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,   a.`fullname`,    b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$enteredid'  AND x.`status`='1'  order by x.`id` desc");
    $total_results = mysqli_num_rows($result1); 
    if($total_results > 0) 
    { 
      while($fetch=mysqli_fetch_object($result1))
      {
        $stat = $fetch->is_approve_show;
        if ($stat == 1) {
          $status = "Request Raised";
        }
        else if ($stat == 2) {
          $status = "Awaiting Approval";
        }
        else if ($stat == 3) {
          $status = "Approved";
        }
        else if ($stat == 4) {
          $status = "Hold";
        }
        else if ($stat == 5) {
          $status = "Object";
        }
        else {
          $status = "Reject";
        }  
        if ($stat == 1) { 
          $editable =1;
        }else{
          $editable =0;
        }
        if ($fetch->dept_id!="0") {
         $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
            $fetchdptnm = mysqli_fetch_object($dptnmquery);
            $department = $fetchdptnm->dept_name;
        }else{
          $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");

            $fetchdept = mysqli_fetch_object($deptquery);
            $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
            $fetchdptnm = mysqli_fetch_object($dptnmquery);
            $department = $fetchdptnm->dept_name;
        }
        $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->req_by' and status='1'");
        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        $journal_list = array("ExpId" => $fetch->id,"RequestNo" => $fetch->req_no,"RequestBy" => $fetchqwerty->fullname, "Requestfor" =>$fetch->fullname, "Project" => $fetch->pname,"Department" =>$department, "Total_Amount" => $fetch->total_amount, "Purpose" =>$fetch->purpose, "RequestDate" => $fetch->created_on, "Status" => $status, "EditExpense" => $editable);
        array_push($response,$journal_list);
      }
      $response1['status']='success';
      $response1['journal_list']=$response;
    }
    else{
      $response1['status'] = 'failed';
      $response1['message'] = 'Record not found';
    }
    echo json_encode($response1);
  }

  ################### All payment request list ###############################
  if($_REQUEST["flag"]=="all_payment_request"){
  require_once('checkauth.php');   //Auth key check exist or not
  $response=array();
  $response1=array();

  $result1 = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' order by x.`id` desc");
  $total_results = mysqli_num_rows($result1); 
  if($total_results > 0) 
  { 
    while($fetch=mysqli_fetch_object($result1))
    {
      $stat = $fetch->is_approve_show;
      if ($stat == 1) {
        $status = "Request Raised";
      }
      else if ($stat == 2) {
        $status = "Awaiting Approval";
      }
      else if ($stat == 3) {
        $status = "Approved";
      }
      else if ($stat == 4) {
        $status = "Hold";
      }
      else if ($stat == 5) {
        $status = "Object";
      }
      else {
        $status = "Reject";
      }  
      if ($stat == 1) { 
        $editable =1;
      }else{
        $editable =0;
      }
      if ($fetch->dept_id!="0") {
       $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
      }else{
        $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");
          $fetchdept = mysqli_fetch_object($deptquery);
          $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
      }
      $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$enteredid' and status='1'");
      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
      $journal_list = array("ExpId" => $fetch->id,"RequestNo" => $fetch->req_no,"RequestBy" => $fetchqwerty->fullname, "Requestfor" =>$fetch->fullname, "Project" => $fetch->pname,"Department" =>$department, "Total_Amount" => $fetch->total_amount, "Purpose" =>$fetch->purpose, "RequestDate" => $fetch->created_on, "Status" => $status, "EditExpense" => $editable);
      array_push($response,$journal_list);
    }
    $response1['status']='success';
    $response1['journal_list']=$response;
  }
  else{
    $response1['status'] = 'failed';
    $response1['message'] = 'Record not found';
  }
  echo json_encode($response1);
}
if($_REQUEST["flag"]=="debit_creadit_bal"){
  require_once('checkauth.php');   //Auth key check exist or not
  include "dbFunctions.php";
  $db = new Dbfunctions($con);
  $cust_id=$_POST['user_id'];
  $fmdate = $_POST['frm_dt'];
  $todate = $_POST['to_dt'];
  $orgnsid = $_POST['org_id'];
  if ($fmdate=="NA") {
    $from_date="";
  }else{
    $from_date=$_POST['frm_dt'];
  }
  if ($todate=="NA") {
    $to_date= date("d-m-Y");
  }else{
    $to_date=$_POST['to_dt'];
  }
  if ($orgnsid=="NA") {
    $orgns= "1000";
  }else{
    $orgns=$_POST['org_id'];
  }
  $en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
  $ledgdtls=json_decode($en_ledgdtls,true);
  echo json_encode($ledgdtls);
}

if($_REQUEST["flag"]=="my_statement"){
  $response1=array();
  require_once('checkauth.php');   //Auth key check exist or not
  include "dbFunctions.php";
  $db = new Dbfunctions($con);
  $us_type = "4";
  $custid = $_POST['user_id'];
  $fmdate = $_POST['frm_dt'];
  $fdts=date("Y-m-d",strtotime($fmdate));
  $todate = $_POST['to_dt'];
  $tdts=date("Y-m-d",strtotime($todate));
  $orgns = $_POST['org_id'];
  if(isset($custid) && $custid!="")$idstmt="AND id=$custid";
  else $idstmt="";

  if($orgns==1000){
    $orgstmt1="";
    $orgstmt2="";
    $orgstmt6="";
    $orgstmt4="";
    $orgstmt5="";
    $orgnname="All";
  }else{
    $orgstmt1="AND b.org_id=$orgns";
    $orgstmt2="AND organisation=$orgns";
    $orgstmt4="AND orgnsn=$orgns";
    $orgstmt5="AND f.orgnsn_name=$orgns";
    $orgstmt6="AND d.organisation=$orgns";
    $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
  }
  $custqry=$db->getRecordsfromDatabase("id,fullname,contact","mstr_emp","id IN(SELECT employee_name FROM exp_journal_entry WHERE finl_aprvl='1' $orgstmt2 
    UNION 
    SELECT seltypname FROM fin_opening_balance WHERE opnbalfor=78 $orgstmt4
    UNION 
    SELECT c.expense_reasons_subgroup FROM exp_journal_expenditure c INNER JOIN exp_journal_entry d ON c.journal_id=d.id WHERE d.finl_aprvl='1' $orgstmt6 AND c.expense_reasons=78
    UNION 
    SELECT a.nm FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON a.adj_id=b.id WHERE a.status='1' AND a.inv_typ=78 $orgstmt1
    UNION 
    SELECT e.expns_for FROM fin_payment_entry_expense e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Expense' $orgstmt5 AND f.pay_approval_stat='2'
    UNION 
    SELECT e.particlr FROM fin_payment_entry_others e INNER JOIN fin_payment_entry f ON e.payent_id=f.id WHERE f.trnscto='Others' $orgstmt5 AND f.pay_approval_stat='2' AND e.othrhd=78
  ) $idstmt","fullname ASC","");
  $credcnt=$custqry->num_rows;

  if($credcnt>0){
    $all_obamnt=0;
    $all_dramnt=0;
    $all_cramnt=0;
    $all_cbamnt=0;
      while($custrec=$custqry->fetch_assoc()){
        $id=$custrec['id'];
        $en_ledgdtls=$db->getEmpLedgerstatement($fdts,$tdts,$orgns,$id);
        $ledgdtls=json_decode($en_ledgdtls,true);
        $all_obamnt+=$opnbalamt=$ledgdtls['ob'];        
        $totdebamnt=0;
        $totcredamnt=0;
        if(isset($ledgdtls['filter_ledg_array'])){
          $filter_ledg_array=$ledgdtls['filter_ledg_array'];
          foreach($filter_ledg_array as $fla){
            $totdebamnt+=$fla['dr'];
            $totcredamnt+=$fla['cr'];
          }
        }
        $all_dramnt+=$totdebamnt;
        $all_cramnt+=$totcredamnt;                

        $fullname=$custrec['fullname'];
        $contact =$custrec['contact'];
        $fullname=ucwords(strtolower($fullname));
        $gstin=$custrec['gstin'];
        $all_cbamnt+=$balance=$opnbalamt+$totcredamnt-$totdebamnt;
        $totdebamnt=number_format((float)$totdebamnt, 2, '.', '');
        $totcredamnt=number_format((float)$totcredamnt, 2, '.', '');
        $balance=number_format((float)$balance, 2, '.', ''); 
      }
      $all_obamnt=number_format((float)$all_obamnt, 2, '.', '');
      $all_dramnt=number_format((float)$all_dramnt, 2, '.', '');
      $all_cramnt=number_format((float)$all_cramnt, 2, '.', '');
      $all_cbamnt=number_format((float)$all_cbamnt, 2, '.', '');

      $legdgerlst = array("Orgnm" => $orgnname,"EmployeeName" => $fullname,"Contact" => $contact,"OpeningBalance" => $opnbalamt, "TotalDebit" =>$totdebamnt, "TotalCredit" => $totcredamnt, "ClosingBalance" =>$balance);
      $response1['status']='success';
      $response1['legdgerlst']=$legdgerlst;
        }else{

    $response1['status']='notfound';
        }
  echo json_encode($response1);
}

  ################### payment request previous record history ###############################
  if($_REQUEST["flag"]=="payment_request_hstr"){
    require_once('checkauth.php');   //Auth key check exist or not
    $response=array();
    $response1=array();
    $enteredid = $_POST['user_id'];
    $result1 = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,   a.`fullname`,    b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`='$enteredid'  AND x.`status`='1'  order by x.`id` desc");
    $total_results = mysqli_num_rows($result1); 
    if($total_results > 0) 
    { 
      while($fetch=mysqli_fetch_object($result1))
      {
        $stat = $fetch->is_approve_show;
        if ($stat == 1) {
          $status = "Request Raised";
        }
        else if ($stat == 2) {
          $status = "Awaiting Approval";
        }
        else if ($stat == 3) {
          $status = "Approved";
        }
        else if ($stat == 4) {
          $status = "Hold";
        }
        else if ($stat == 5) {
          $status = "Object";
        }
        else {
          $status = "Reject";
        }  
        if ($stat == 1) { 
          $editable =1;
        }else{
          $editable =0;
        }
        if ($fetch->dept_id!="0") {
          $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetch->dept_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
        }else{
          $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");

          $fetchdept = mysqli_fetch_object($deptquery);
          $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
          $fetchdptnm = mysqli_fetch_object($dptnmquery);
          $department = $fetchdptnm->dept_name;
        }
        $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->req_by' and status='1'");
        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        $journal_list = array("ExpId" => $fetch->id,"RequestNo" => $fetch->req_no,"RequestBy" => $fetchqwerty->fullname, "Requestfor" =>$fetch->fullname, "Project" => $fetch->pname,"Department" =>$department, "Total_Amount" => $fetch->total_amount, "Purpose" =>$fetch->purpose, "RequestDate" => $fetch->created_on, "Status" => $status, "EditExpense" => $editable);
        array_push($response,$journal_list);
      }
      $response1['status']='success';
      $response1['journal_list']=$response;
    }
    else{
      $response1['status'] = 'failed'; 
      $response1['message'] = 'Record not found';
    }
    echo json_encode($response1);
  }
  ################### payment request Debit credit balance ###############################
  if($_REQUEST["flag"]=="pay_req_open_debitcredi_bal"){
    require_once('checkauth.php');   //Auth key check exist or not
    include "dbFunctions.php";
    $db = new Dbfunctions($con);
    $response=array();
    $cust_id = $_POST['user_id'];
    $sql = "SELECT emplr_amount from prj_credit_lmt_empl where emplr_id=$cust_id";
    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) 
    {
      $row = mysqli_fetch_object($res);
      $crdlmt = $row->emplr_amount;   
    }else{
      $crdlmt = "0.00";
    }

    //echo json_encode($crdlmt);
  $sql = "SELECT opnbalamt from fin_opening_balance WHERE seltypname=$cust_id";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
    $opnbal = $row->opnbalamt;   
  }else{
    $opnbal = "NA";
  }
  $from_date="";
  $to_date= date("Y-m-d");
  $orgns="1000";
  $cust_id=$_POST['user_id'];
  $fmfd=date("d-m-Y",strtotime($from_date));
  $fmtd=date("d-m-Y",strtotime($to_date));
  //echo"<br>from_date=".$from_date;
  //==============use function=========
    $en_ledgdtls=$db->getEmpLedgerstatement($fmfd,$fmtd,$orgns,$cust_id);
    $ledgdtls=json_decode($en_ledgdtls,true);
    $fromdate=$ledgdtls['fromdate'];
    $todate=$ledgdtls['todate'];
    $organisation=$ledgdtls['organisation'];
    $companynm=$ledgdtls['companynm'];
    $ob=$ledgdtls['ob'];

    if(isset($ledgdtls['filter_ledg_array'])){
      $filter_ledg_array=$ledgdtls['filter_ledg_array'];    
    }
    if(count($filter_ledg_array)>0){
     // echo "1";
      $sl=0;
      $all_dr=0;
      $all_cr=0;
      $all_bal=0;
        foreach ($filter_ledg_array as $key => $custrec) {
          $type=$custrec['type'];
          $id=$custrec['id'];
          $invoice_no=$custrec['invoice_no'];
           if($type==6 || $type==5 || $type==3 || $type==2){
            $particular_name=$custrec['particular_name'];
            $reference=$invoice_no;
          }else{
            $particular_name=$invoice_no;
            $reference='';
          }
          $all_dr+=$dr=$custrec['dr'];
          if($dr=="")$dr='0.00';
          $all_cr+=$cr=$custrec['cr'];
          if($cr=="")$cr='0.00';
          $all_bal+=$bal=$custrec['bal'];
          $dr=number_format((float)$dr, 2, '.', '');
          $cr=number_format((float)$cr, 2, '.', '');
          $bal=number_format((float)$bal, 2, '.', '');
          $createddate=$custrec['createddate'];
          $createddate=date("d-m-Y",strtotime($createddate));
          $sl++;
          if($type==7){ 
          }else{
           } 
        }
        $all_dr=number_format((float)$all_dr, 2, '.', '');
        $all_cr=number_format((float)$all_cr, 2, '.', '');
        $all_bal=number_format((float)$all_bal, 2, '.', '');
       }else{
       // echo "2";
        $bal="0.00";
       }
       $response['opening_bal']=$opnbal;
       $response['deb_cre_bal']=$bal;
    echo json_encode($response);
  }

  if($_REQUEST["flag"]=="my_ledger"){
    $response=array();
    require_once('checkauth.php');   //Auth key check exist or not
    include "dbFunctions.php";
    $db = new Dbfunctions($con);
    
    $from_date=$_POST['from_date'];
    $to_date= $_POST['to_date'];
    $orgns=$_POST['orgns'];
    $cust_id=$_POST['cust_id'];

    $fmfd=date("d-m-Y",strtotime($from_date));
    $fmtd=date("d-m-Y",strtotime($to_date));
    //echo"<br>from_date=".$from_date;
    //==============use function=========
    $en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls=json_decode($en_ledgdtls,true);
    
    $fromdate=$ledgdtls['fromdate'];
    $todate=$ledgdtls['todate'];
    $organisation=$ledgdtls['organisation'];
    $companynm=$ledgdtls['empnm'];
    $ob=$ledgdtls['ob'];
    if(isset($ledgdtls['filter_ledg_array'])){
      $filter_ledg_array=$ledgdtls['filter_ledg_array'];    
    }
    if(count($filter_ledg_array)>0){
    $sl=0;
    $all_dr=0;
    $all_cr=0;
    $all_bal=0;
      foreach ($filter_ledg_array as $key => $custrec) {
        $type=$custrec['type'];
        $id=$custrec['id'];
        $invoice_no=$custrec['invoice_no'];
        if($type==6 || $type==5 || $type==3 || $type==2){
          $particular_name=$custrec['particular_name'];
          $reference=$invoice_no;
        }else{
          $particular_name=$invoice_no;
          $reference='';
        }
        $all_dr+=$dr=$custrec['dr'];
        if($dr=="")$dr='0.00';
        $all_cr+=$cr=$custrec['cr'];
        if($cr=="")$cr='0.00';
        $all_bal+=$bal=$custrec['bal'];
        $dr=number_format((float)$dr, 2, '.', '');
        $cr=number_format((float)$cr, 2, '.', '');
        $bal=number_format((float)$bal, 2, '.', '');
        $createddate=$custrec['createddate'];
        $createddate=date("d-m-Y",strtotime($createddate));
        $ledger_list = array("Date" => $createddate,"Reference" => $reference,"Particulars" => $particular_name, "Dr" =>$dr, "Cr" => $cr,"Balance" =>$bal);

      array_push($response,$ledger_list);
        $sl++;
        $all_dr=number_format((float)$all_dr, 2, '.', '');
        $all_cr=number_format((float)$all_cr, 2, '.', '');
        $all_bal=number_format((float)$all_bal, 2, '.', '');
     // print_r($ledger_list);
     } 
    }
	
		if ($all_dr="null") {
		  $all_dr = 0;
		}else{
		  $all_dr = $all_dr;
		}
		if ($all_cr="null") {
		  $all_cr = 0;
		}else{
		  $all_cr = $all_cr;
		}
		if ($all_bal="null") {
		  $all_bal = 0;
		}else{
		  $all_bal = $all_bal;
		}
      $ledger_dtls = array("EmployeeName" => $companynm,"Organisation" => $organisation,"TotDr" => $all_dr,"TotCr" => $all_cr,"TotBal" => $all_bal,"filter_ledg_array" => $response); 
     // array_push($response,$ledger_dtls);
      $response['status']='success';
      $response['ledger_dtls']=$response;
  
        echo  json_encode($ledger_dtls);
  }
?>