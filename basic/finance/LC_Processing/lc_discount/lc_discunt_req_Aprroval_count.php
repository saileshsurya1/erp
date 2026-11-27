<?php
    require_once('../../../config.php'); 

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$hstatus,$hstage,$group_id){
        $created_at = date('Y-m-d H:i:s');

        if($main_table!= "" && $approve != ""){
            $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no',approved_by='$sessionid' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);

            if($sqldt){

                //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','$hstatus','$hstage','0','$sessionid','$msg','$created_at','$remark','$ip_address')";
                $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','$hstatus','$sessionid','$msg','$remark','$hstage','$ip_address','$created_at','$group_id')";
                
                $sql_query = mysqli_query($con, $sql);
                if ($sql_query) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
        
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address,$group_id){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',approved_by='$sessionid' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`, `hold_days`, `hold_end_date`) VALUES ('$parent_id','$status','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address','$hold_days','$hold_end_date')";

        $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `hold_days`, `hold_end_date`, `group_id`) VALUES ('$parent_id','$status','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$hold_days','$hold_end_date','$group_id')";
      
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$is_parallel,$group_id){
        $created_at = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no',approved_by='$sessionid' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2',approved_by='$sessionid' WHERE id = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        if($sqldt){
            if($updatestage_no ==0){
                if($is_parallel == '1'){

                    //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address')";

                    $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','95','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$group_id')";
                }else{
                    //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address')";

                    $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','95','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$group_id')";
                }
            }else{
                if($is_parallel == '1'){

                    //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address')";

                    $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','95','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$group_id')";

                }else{
                    //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','95','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address')";

                    $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','95','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$group_id')"; 
                }

            }
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                $expnmsg_sql=  "UPDATE $details_table SET status ='96'  WHERE lc_discunt_id = '".$parent_id."' AND status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                if($sql_query5){
                    return 1;
                }else{
                 return 2;
                }
            }
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$group_id){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no',approved_by='$sessionid' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);

        //$sql="INSERT INTO `$details_table`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$parent_id','$status','$updatestage_no','0','$sessionid','$msg','$created_at','$remark','$ip_address')";

        $sql="INSERT INTO `$details_table`(`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`, `approve_dt`, `group_id`) VALUES ('$parent_id','$status','$sessionid','$msg','$remark','$updatestage_no','$ip_address','$created_at','$group_id')";

        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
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