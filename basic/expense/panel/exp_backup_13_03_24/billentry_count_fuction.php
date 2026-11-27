<?php
   require_once('../../config.php'); 
    //manage state count function
    function checkbillcount($con,$sessionid,$status){
       
        $apprvdcount = mysqli_query($con, "SELECT x.*,m.`fullname`, y.`organisation` FROM `exp_suplr_bill_entry` x,`prj_organisation` y, `mstr_emp` m WHERE x.`created_by`=m.`id` AND y.`id`= x.`orgid` AND x.`created_by`= '".$sessionid."' AND x.`status`= '".$status."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;        
    }

  
    function countAllRecords($con) {
        $countQuery = "SELECT COUNT(*) as count FROM `exp_suplr_bill_entry` x, `mstr_emp` m, `prj_organisation` y WHERE x.`created_by` = m.`id` AND y.`id` = x.`orgid`";
        $countResult = mysqli_query($con, $countQuery);
        $countArray = mysqli_fetch_assoc($countResult);
        $count = $countArray['count'];
        return $count;
    }
   
    
    function checkmanageholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,e.fullname as raiser,emp.fullname as approver 
        FROM exp_suplr_bill_entry as a 
        LEFT JOIN exp_suplr_bill_entry_history_table as d on a.id = d.parent_id 
        LEFT JOIN mstr_emp as e on e.id = a.created_by 
        LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
        WHERE a.status = '".$status."' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }
    

   

    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($main_table!= "" && $approve != ""){
            $result = "UPDATE `$main_table` SET `$approve`='".$status."', stage_no='".$updatestage_no."' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`,`created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES('$parent_id','$msg','0' ,'$created_at','$sessionid','$remark','$updatestage_no', '0000-00-00','$status', '$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        //echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;exit;
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status', '$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($stage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`,`created_at`, `created_by`, `remark`, `stage_no`, `approve_status`, `hold_end_date`, `ip_address`) VALUES('$parent_id','$msg','0', '$created_at','$sessionid','$remark','$updatestage_no','$status', '0000-00-00', '$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`parent_id`, `message`, `hold_days`,`created_at`, `created_by`, `remark`, `stage_no`, `approve_status`, `hold_end_date`, `ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','$status', '0000-00-00', '$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }
    function pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by){
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
        $stage_number = mysqli_num_rows($approval_sqrydtls1);
        if($stage_number==0){
            $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
            $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
            $dtls_emp_type = $getapproval_final->emp_type;
        }else{
            $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $getapproval_emp=mysqli_fetch_object($approval_emp);
            $dtls_emp_type = $getapproval_emp->emp_type;
        }
        $dept_id=getdeptid($con,$created_by);
        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
        $appr_arr=explode(",",$approvar);
        return $appr_arr;
    }
        

?>