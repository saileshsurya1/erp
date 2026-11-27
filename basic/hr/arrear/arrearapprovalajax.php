<?php 

require_once('../../config.php');

require_once('../../auth.php');

include_once('../../workflownotif.php');include('../../approvalmatrixfunction.php');

if ($_POST['action'] == 'approved') {

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];
   
   $dep_id = $_POST['dep_id'];

   $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

   $getapproval=mysqli_fetch_object($approval_sqry);

   $parent_id = $getapproval->id;

   $financial_status = $getapproval->financial_status;

   $cash_range = $getapproval->cash_range_req;

   if($financial_status == '0'){

	   $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

	   $stage_count = mysqli_num_rows($approval_sqrydtls); 

	   $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

   }else if($financial_status == '1' && $cash_range == '1'){

		$amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

		$amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

		$request_amount = $amount_data->payreq_amt;

		$approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

		$stage_count = mysqli_num_rows($approval_sqrydtls); 

		$getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

	}

    $newstage = $getapproval_emp->stage_no;//stage number
    
    $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 

	$stageremarks=mysqli_fetch_object($remarksdetails);

	$stage_remarks = $stageremarks->remarks;

    // if ($stage_count == 0) {

    //      $payreq_status = 1;

    // }else{

    //     $payreq_status = 2;

    // }

  

    	if ($stage_count == '0') {

           $updstat = mysqli_query($con, "UPDATE `hr_arrear_enrty` SET `stage_no` = '11',`status`='1' WHERE `id`='$id'");
           
           $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `emp_id`, `status`, `stage_no`,`message`,`stage_remark`,`created_on`) VALUES ('$id', '$stat_msg_by', '1', '$newstage','$reqaprvlmsg','$stage_remarks', '$created_on')");
          
          $sql_lb = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id` = '".$id."'");
           
          $lb_data = mysqli_fetch_object($sql_lb);
           
          $emp_id = $lb_data->emp_id;
           
          $year = $lb_data->year;
           
          $month = $lb_data->month;
           
          $old_lb = $lb_data->l_adjast;

           
          $l_month = date('m', strtotime(date("$year-$month")." +1 month"));
           
          $qry_emp = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$emp_id' 
                                      UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$emp_id');");
                                      $afmstrdata = mysqli_fetch_object($qry_emp);
                                       
        $empid = $afmstrdata->empID;
        
        $qry_leave_opblns = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND YEAR(per_month_1st_date) = '$year' AND MONTH(per_month_1st_date) = '$l_month'");
        $lvfopblns = mysqli_fetch_object($qry_leave_opblns);
        $op_blns = $lvfopblns->monthly_ob;
        
        $lb = $op_blns - $old_lb;
        
          $uplb = mysqli_query($con, "UPDATE `hr_add_monthly_leave` SET `monthly_ob` = '$lb' WHERE `emp_id`='$empid' AND YEAR(per_month_1st_date) = '$year' AND MONTH(per_month_1st_date) = '$l_month'");

        

		}else{

           $updstat = mysqli_query($con, "UPDATE `hr_arrear_enrty` SET  `stage_no` = '".$newstage."', `status`='2' WHERE `id`='$id'");
           
             $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `emp_id`, `status`, `stage_no`,`message`,`stage_remark`,`created_on`) VALUES ('$id', '$stat_msg_by', '2', '$newstage','$reqaprvlmsg','$stage_remarks', '$created_on')");

        }

	        if($updstat){

	            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id` = '".$id."'");

		     	$final_req = mysqli_fetch_object($vendordetails);

		     	if($final_req->status == 1){

		     		$employeeid = $final_req->emp_id;

		            $last_id = $final_req->id;

		            $notificationmsg = "Arrear Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

		            sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$employeeid,"hr/arrear/mngarrear.php",'');

		     	}elseif($final_req->status == 2){

		     		$url = 'hr/arrear/mngarrear.php';

		            $menuid = getMenuById($con,$url);

		            $status = $final_req->status;
		            
		            $created_by = $final_req->created_by;

		            $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$dep_id,$created_by);

		            $last_id = $final_req->id;

	            	$notificationmsg = "Arrear Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";

		            sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$employeeid,"hr/arrear/mngarrear.php",'');

		     	}

		     	echo 1;


    	}

}
if ($_POST['action'] == 'hold') {
    
     $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];
    
      $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `emp_id`, `status`, `stage_no`,`message`,`created_on`) VALUES ('$id', '$stat_msg_by', '4', '$stageno','$reqaprvlmsg', '$created_on')");
      
      if($sql) {

		$fnlstat = mysqli_query($con, "UPDATE `hr_arrear_enrty` SET `status`='4' WHERE `id`='".$id."'");

        $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_message` WHERE `arrear_id` = '".$id."' AND `status` = '4'");

        $final_req = mysqli_fetch_object($supplierdetails);

        $last_id = $final_req->id;

        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_id."'");

        $empdtls = mysqli_fetch_object($empdetails);

        $empname = $empdtls->fullname;//Action Done by this person

        $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `pay_request_id`='".$id."'");

        $requestby = mysqli_fetch_object($requestbydtls);

        $requestbyid = $requestby->payreq_by_id;//created by this person

        /*notification */

        	$notificationmsg = "Arrear is Hold by ".$empname;

			sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$requestbyid,"hr/arrear/mngarrear.php",'');
}

}
if ($_POST['action'] == 'reject') {

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 5;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_arrear_enrty` SET `status`='6' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `emp_id`, `status`, `stage_no`,`message`,`created_on`) VALUES ('$id', '$stat_msg_by', '6', '$stageno','$reqaprvlmsg', '$created_on')");

   if($sql) {

	       /*notification*/

	       $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_message` WHERE `arrear_id` = '".$id."' AND `status` = '6'");

	       $final_req = mysqli_fetch_object($supplierdetails);

	       $last_id = $final_req->id;

	       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_id."'");

	       $empdtls = mysqli_fetch_object($empdetails);

	       $empname = $empdtls->fullname;//Action Done by this person

	       $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id`='".$id."'");

	       $requestby = mysqli_fetch_object($requestbydtls);

	       $requestbyid = $requestby->emp_id;//created by this person

	       $notificationmsg = "Arrear is Rejected by ".$empname;

	       sendWfnotification($con,$notificationmsg,$last_id,"arrear",'','',$requestbyid,"hr/arrear/mngarrear.php",'');

	       echo 1;

	   	}


}
if ($_POST['action'] == 'recheck') {

   $id = $_POST['id'];//payment request id

   $reqaprvlmsg =$_POST['reqaprvlmsg'];

   $status = $_POST['status'];

   $stat_msg_by = $_SESSION['ERP_SESS_ID'];

   $stageno = $_POST['stageno'];

   $created_on = date('Y-m-d H:i:s');

   $menuid = $_POST['menuid'];

   $payreq_status = 3;
   
   $fnlstat = mysqli_query($con, "UPDATE `hr_arrear_enrty` SET `status`='3' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `emp_id`, `status`, `stage_no`,`message`,`created_on`) VALUES ('$id', '$stat_msg_by', '3', '$stageno','$reqaprvlmsg', '$created_on')");

   if($sql) {

	       /*notification*/

	       $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_arrear_message` WHERE `arrear_id` = '".$id."' AND `status` = '3'");

	       $final_req = mysqli_fetch_object($supplierdetails);

	       $last_id = $final_req->id;

	       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_id."'");

	       $empdtls = mysqli_fetch_object($empdetails);

	       $empname = $empdtls->fullname;//Action Done by this person

	       $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id`='".$id."'");

	       $requestby = mysqli_fetch_object($requestbydtls);

	       $requestbyid = $requestby->emp_id;//created by this person

	       $notificationmsg = "Arrear is Recheck by ".$empname;

	       sendWfnotification($con,$notificationmsg,$last_id,"Arrear",'','',$requestbyid,"hr/arrear/mngarrear.php",'');

	       echo 1;

	   	}


}

?>