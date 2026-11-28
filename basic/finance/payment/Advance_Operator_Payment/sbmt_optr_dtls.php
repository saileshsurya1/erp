<?php
require_once('../../../config.php');

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$all_pay_req_id ){
        $created_at = date('Y-m-d H:i:s');
        if($main_table!= "" && $approve != ""){
            $result = "UPDATE `$main_table` SET `$approve`='$status', current_aprvl_stage='$updatestage_no' WHERE pay_request_id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);

            if($sqldt){
                $sql="INSERT INTO `$details_table`( `payreqid`,`allpayreqid`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`ipaddress`) VALUES('$parent_id','$all_pay_req_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";
                
                $sql_query = mysqli_query($con, $sql);
                if ($sql_query) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
        
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address,$all_pay_req_id ){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE pay_request_id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `payreqid`,`allpayreqid`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`ipaddress`) VALUES('$parent_id','$all_pay_req_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status',',$ip_address')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$all_pay_req_id ){
        $created_at = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', current_aprvl_stage='$updatestage_no' WHERE pay_request_id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE `pay_request_id` = " . $parent_id . "";
        }
        $sqldt = mysqli_query($con, $result);
        if ($sqldt) {
            $sql="INSERT INTO `$details_table`( `payreqid`,`allpayreqid`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`ipaddress`) VALUES('$parent_id','$all_pay_req_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                return 1;
            }else{
                return 2;
            }
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$all_pay_req_id ){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',current_aprvl_stage='$updatestage_no' WHERE pay_request_id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        if($sqldt){
            $sql="INSERT INTO `$details_table`(`payreqid`,`allpayreqid`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`payreq_status`,`ipaddress`) VALUES('$parent_id','$all_pay_req_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$ip_address')";
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                return 1;
            }else{
                return 2;
            }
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

    function getUserIpAddr(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
?>