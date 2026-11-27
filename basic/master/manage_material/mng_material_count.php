<?php
    require_once('../../config.php');
    //Manage Material Count 
    function checkmaterialcount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `prj_material` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '".$status."' AND x.`created_by`= '".$sessionid."' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function checkmaterialholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,e.fullname as raiser,emp.fullname as approver FROM prj_material as a LEFT JOIN prj_material_message_history as d on a.id = d.meterial_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.message_by WHERE a.status = '".$status."' AND d.message_by ='" . $sessionid . "'GROUP BY a.id DESC");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    function allmaterialcount($con){
        $detailscount = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `prj_material` x INNER JOIN `mstr_emp` z ON x.`created_by` = z.`id` WHERE x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    // All Approval Function Part (Approve,Reject,Hold,Release,Recheck)
    function approval_details($con,$meterial_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        //echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;exit;
        // echo "INSERT INTO `$details_table`( `meterial_id`, `message`, `created_on`, `message_by`, `remark`, `stage`,`approve_status`) VALUES('$meterial_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";exit;
        $created_on = date('Y-m-d H:i:s');
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $meterial_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $meterial_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `meterial_id`, `message`, `created_on`, `message_by`, `remark`, `stage`,`approve_status`) VALUES('$meterial_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$meterial_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        $created_on = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $meterial_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `meterial_id`, `message`, `hold_days`, `created_on`, `message_by`, `remark`, `stage`, `hold_end_date`, `approve_status`) VALUES('$meterial_id','$msg','$hold_days','$created_on','$sessionid','$remark','$updatestage_no','$hold_end_date','$status')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$meterial_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_on = date('Y-m-d H:i:s');
        if($stage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $meterial_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $meterial_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `meterial_id`, `message`, `created_on`, `message_by`, `remark`, `stage`, `approve_status`) VALUES('$meterial_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$meterial_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_on = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $meterial_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`meterial_id`, `message`, `created_on`, `message_by`, `remark`, `stage`, `approve_status`) VALUES('$meterial_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status')";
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