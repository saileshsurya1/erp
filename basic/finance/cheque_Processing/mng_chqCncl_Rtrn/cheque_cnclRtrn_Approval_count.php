<?php
    require_once('../../../config.php'); 

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$hstatus,$hstage,$htype){
        $created_at = date('Y-m-d H:i:s');

        if($main_table!= "" && $approve != ""){
            $result = "UPDATE `$main_table` SET `$approve`='$status', canclRetrn_stage_no='$updatestage_no',canclRetrn_aprovBy='$sessionid' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);
            if($sqldt){

                $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$parent_id','$htype','$hstatus','$sessionid','$msg','$created_at','$hstage','$remark','$ip_address')"; 
                
                $sql_query = mysqli_query($con, $sql);
                if ($sql_query) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
        
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address,$htype){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',canclRetrn_aprovBy='$sessionid' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        
        $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`,`hold_days`,`hold_end_date`) VALUES ('$parent_id','$htype','$status','$sessionid','$msg','$created_at','$updatestage_no','$remark','$ip_address','$hold_days','$hold_end_date')";
        
        //$sql="INSERT INTO `$details_table`(`chq_issue_id`, `aprvr_stg`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`, `hold_days`, `hold_end_date`) VALUES ('$parent_id','$status','$updatestage_no','$sessionid','$msg','$created_at','$remark','$ip_address','$hold_days','$hold_end_date')";
      
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$is_parallel,$htype){
        $created_at = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', canclRetrn_stage_no='$updatestage_no',canclRetrn_aprovBy='$sessionid' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2',canclRetrn_aprovBy='$sessionid' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        if($sqldt){
            if($updatestage_no ==0){
                if($is_parallel == '1'){
                    
                    $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$parent_id','$htype','95','$sessionid','$msg','$created_at','$updatestage_no','$remark','$ip_address')";

                    //$sql="INSERT INTO `$details_table`(`chq_issue_id`, `aprvr_stg`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','$sessionid','$msg','$created_at','$remark','$ip_address')";
                }else{

                    $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$parent_id','$htype','95','$sessionid','$msg','$created_at','$updatestage_no','$remark','$ip_address')";

                    //$sql="INSERT INTO `$details_table`(`chq_issue_id`, `aprvr_stg`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','$sessionid','$msg','$created_at','$remark','$ip_address')";
                }
            }else{
                if($is_parallel == '1'){
                    $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$parent_id','$htype','95','$sessionid','$msg','$created_at','$updatestage_no','$remark','$ip_address')";

                    //$sql="INSERT INTO `$details_table`(`chq_issue_id`, `aprvr_stg`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','$sessionid','$msg','$created_at','$remark','$ip_address')";

                }else{
                    $sql="INSERT INTO `$details_table`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$parent_id','$htype','95','$sessionid','$msg','$created_at','$updatestage_no','$remark','$ip_address')";

                    //$sql="INSERT INTO `$details_table`(`chq_issue_id`, `aprvr_stg`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','$sessionid','$msg','$created_at','$remark','$ip_address')";
                }

            }
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                $expnmsg_sql=  "UPDATE $details_table SET aprvr_status ='96'  WHERE chq_issue_id = '".$parent_id."' AND aprvr_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                if($sql_query5){
                    return 1;
                }else{
                 return 2;
                }
            }
        }
    }

    function getStatusForActionValue($con,$actionValue,$stage_no) {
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