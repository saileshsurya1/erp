<?php
    require_once('../../config.php'); 
    //manage Bank account function
    function checkbankacccount($con,$sessionid,$status){
        $apprvdcount = mysqli_query($con, "SELECT x.*,y.`lname`,m.`fullname`,z.`organisation`,b.`bankname` FROM `fin_bank` x,`fin_location` y,`mstr_emp` m,`prj_organisation` z,`fin_bankname` b WHERE x.`location`=y.`id` AND x.`created_by`=m.`id` AND x.`orgname`=z.`id` AND x.`nickname` = b.`id` AND x.`status`='".$status."' AND x.`created_by`= '" .$sessionid. "' ORDER BY x.`id` ASC");
        $apprvcount = mysqli_num_rows($apprvdcount);
        return $apprvcount;
    }

    function allbankaccccount($con){
        $detailscount = mysqli_query($con, "SELECT x.*,y.`lname`,m.`fullname`,z.`organisation`,b.`bankname` FROM `fin_bank` x,`fin_location` y,`mstr_emp` m,`prj_organisation` z,`fin_bankname` b WHERE x.`location`=y.`id` AND x.`created_by`=m.`id` AND x.`orgname`=z.`id` AND x.`nickname` = b.`id` AND x.`status` IN (0, 1, 2, 3, 4, 6) ORDER BY x.`id` ASC");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }

    function checkbankaccholdcount($con,$sessionid,$status){
        $holdcount = mysqli_query($con, "SELECT a.id,d.id,y.id,z.id,b.id, m.fullname as raiser,emp.fullname as approver FROM fin_bank as a LEFT JOIN fin_bank_history_details as d on a.id = d.parent_id LEFT JOIN fin_location as y on a.location = y.id LEFT JOIN prj_organisation as z on a.orgname = z.id LEFT JOIN prj_organisation as b on a.nickname = b.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '".$status."' AND a.approved_by  ='" . $sessionid . "' GROUP BY a.`id` ");
        $apprvcount = mysqli_num_rows($holdcount);
        return $apprvcount;
    }

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $hold_end_date = '0000-00-00';
        $hold_days ='0';
        if($main_table!= "" && $approve != ""){
            if($status == 1 || $status == 2 ){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no',approved_by = '$sessionid' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($status == 6){
                $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no',approved_by = '$sessionid' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`,`approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        //echo "INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status')";exit;
        //echo $parent_id;echo $approve;echo $main_table;echo $details_table;echo $status;echo $updatestage_no;echo $sessionid;echo $msg;echo $remark;exit;
        $created_at = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no', approved_by = '$sessionid' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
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
            $result = "UPDATE `$main_table` SET `$approve`='0', approved_by = '$sessionid' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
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
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no',approved_by = '$sessionid' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_at','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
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


    function getStatusForActionValue($con,$actionValue) {
        switch($actionValue) {
            case 'Reject':
                return 6;
                break ;
            case 'Release':
                return 2;
                break;
            case 'Recheck':
                return 3;
                break;
            case 'Hold':
                return 4;
                break;
            default:
                return 0; 
        }
    }
?>