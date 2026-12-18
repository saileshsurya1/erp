<?php
require_once('../../auth.php');
   require_once('../../config.php'); 
 
   function allrentcount($con){
        $detailscount = mysqli_query($con, "SELECT x.id FROM `rent_entry_details` x WHERE x.`is_renew` = '0' ");
        $allcount = mysqli_num_rows($detailscount);
        return $allcount;
    }
function checkrentcount($con,$sessionid,$status){
    $holdcount = mysqli_query($con, "SELECT x.id FROM `rent_entry_details` x WHERE x.`is_renew`='0' AND x.`ent_status`= '".$status."' ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

function check_reject_rentcount($con,$sessionid,$status){
    $holdcount = mysqli_query($con, "SELECT x.id FROM `rent_entry_details` x WHERE x.`is_renew`='0' AND x.`ent_status`= '".$status."' ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function check_recheck_rentcount($con,$sessionid,$status){
    $holdcount = mysqli_query($con, "SELECT x.id FROM `rent_entry_details` x WHERE x.`is_renew`='0' AND x.`ent_status`= '".$status."' ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}
function check_hold_rentcount($con,$sessionid,$status){
    $holdcount = mysqli_query($con, "SELECT x.id , h.parent_id as foreingid, h.approve_status, h.created_by as hc_by FROM `rent_entry_details` x INNER JOIN rent_details_approval_history as h ON x.id = h.parent_id WHERE x.`is_renew`='0' AND x.`ent_status`= '".$status."' AND h.approve_status = '".$status."' AND h.created_by ='" . $sessionid . " ' ");
    $apprvcount = mysqli_num_rows($holdcount);
    return $apprvcount;
}

function pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by){
    $datefomat = getdateformat($con); //D-M-Y
    $dts = date($datefomat, strtotime($createddate));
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

function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address){
    $created_on = date('Y-m-d H:i:s');
    if($main_table != "" && $approve !=""){
        if($status == 4){
            $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
    $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
  $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_on','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$ip_address')";
   
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
}
function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address){
    $created_on = date('Y-m-d H:i:s');
    if($stage_no ==0){
        $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    }else{
        $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";  
    }
    $sqldt = mysqli_query($con, $result);
    $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if($sql_query){
        return 1;
    }else{
        return 2;
    }
}
function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark, $ip_address){

    $created_on = date('Y-m-d H:i:s');
    $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
    $sqldt = mysqli_query($con, $result);
    $sql="INSERT INTO `$details_table`(`parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if($sql_query){
        return 1;
    }else{
        return 2;
    }
}

function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark, $ip_address){
    $created_on = date('Y-m-d H:i:s');

    if($main_table!= "" && $approve != ""){
        if($status == 1 || $status == 2 ){
            $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }else if($status == 6){
            $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
        }
    }
     $sql="INSERT INTO `$details_table`( `parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`,`approve_status`,`ip_address`) VALUES('$parent_id','$msg','$created_on','$sessionid','$remark','$updatestage_no','$status','$ip_address')";
    $sql_query = mysqli_query($con, $sql);
    if ($sql_query) {
        return 1;
    } else {
        return 2;
    }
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