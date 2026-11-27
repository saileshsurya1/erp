<?php
require_once('index.php');
session_start();
require_once('function.php');
	if(isset($input_files->edit_id))
	{
        $edit_id = $input_files->edit_id;
    }
    if(isset($input_files->req_no))
    {
        $req_no = $input_files->req_no;
    }
    if(isset($input_files->uniq))
    {
   		$uniq = $input_files->uniq;
   	}
    if(isset($input_files->user_id))
    {
   		$sesid = $input_files->user_id;
   	}

    // $sql_select = mysqli_query($con, "SELECT * FROM hr_leave_cancel WHERE lv_app_req='$req_no'");
    //     $slt_rows = mysqli_fetch_object($sql_select);
    //     $unique = $slt_rows->unique_id;

//******************

   	if(isset($edit_id)){
        $sql_check_emp = mysqli_query($con,"SELECT y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND x.lv_app_req='$req_no' GROUP BY y.dated");
   	}else{
    	$sql_check_emp = mysqli_query($con,"SELECT y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND x.lv_app_req='$req_no' GROUP BY y.dated");
    }
    if(mysqli_num_rows($sql_check_emp) > 0 ){
       	$emp = array();
       	while ($fetch_emp = mysqli_fetch_object($sql_check_emp)) {
        	$dated = $fetch_emp->dated;
           	$emp[] = $dated;
       	}
    }else{
    	$emp[] = 0;
    }

    $sql = mysqli_query($con,"SELECT x.created_by,x.first_approve_status,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$sesid' AND first_approve_status !='6' AND x.req_no='$req_no' GROUP BY y.dated");
    $rsss='';
    $fetch1 = [];
	$ftchatdmonthrs1=[];
    while($fetch = mysqli_fetch_object($sql)){
	   	$result = dynamicAccess($con, $sesid);
	   	$ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE l_id='$result[6]' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
	   	$ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
	   	$ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

	   	if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
	    {
	   		$month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
		   	$date = new DateTime($month);
		   	$date->modify('last day of this month');
		   	$ldt1 = $date->format('Y-m-d');
		   	$ldt = $ldt1;
	    }
	   	else{
	   		$ldt = '2020-12-31'; //disabled or enabled  // this
	    }
	    if($fetch->dated<=$ldt){
	        $actn = 'disabled';
       	}
       	else{
           	$actn = '';
       	}

       	$ldt;  // this
       	$dated = $fetch->dated; // this
       	$first_approve_status = $fetch->first_approve_status; // this

       	if(isset($edit_id)){ // this
	       	$sql_checkbox = mysqli_query($con, "SELECT * FROM `hr_chk_lv_cancel` WHERE dated='$fetch->dated' AND unique_id='$uniq' AND cl_lv_app_req='$req_no'");
	        $rowCheck = mysqli_num_rows($sql_checkbox);
	    }
	   // $fetch1[] = $fetch;
	   
	   
	   
	   
	   
	   
	    $fetch1[] = ['created_by'=>$fetch->created_by, 'first_approve_status'=>$fetch->first_approve_status, 'id'=>$fetch->id, 'dated'=>$fetch->dated, 'fullday'=>$fetch->fullday, 'first_half'=>$fetch->first_half, 'second_half'=>$fetch->second_half, 'unique_id'=>$fetch->unique_id, 'cancel_status'=>$fetch->cancel_status, 'rowCheck'=>$rowCheck, 'actn'=>$actn, 'ftchatdmonthrs'=>$ftchatdmonthrs];
    }
	$rsss=["status"=>"200","message"=>"Credential Matched",'lvdata'=>$fetch1,'empDt'=>$emp];
    echo json_encode($rsss);

?>