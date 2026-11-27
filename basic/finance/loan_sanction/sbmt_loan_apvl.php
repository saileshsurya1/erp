<?php
    require_once('../../config.php'); 

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address){
        $created_at = date('Y-m-d H:i:s');

        if($main_table!= "" && $approve != ""){
           $result = "UPDATE `$main_table` SET `$approve`='$status', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);

            if($sqldt){
                $sql="INSERT INTO `$details_table`( `loan_sanc_id`,`check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`,`hold_end_date`,`ip_address`,`created_on`) VALUES('$parent_id','$status','$msg','$updatestage_no','$remark','0','$sessionid','0','0000-00-00','$ip_address','$created_at')";
                
                $sql_query = mysqli_query($con, $sql);
                if ($sql_query) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
        
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`(`loan_sanc_id`,`check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`,`hold_end_date`,`ip_address`,`created_on`) VALUES('$parent_id','$status','$msg','$updatestage_no','$remark','0','$sessionid','0','0000-00-00','$ip_address','$created_at')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address){
        $created_at = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";
        }
        $sqldts = mysqli_query($con, $result);
        if($sqldts){
            if($updatestage_no ==0){
            $sql="INSERT INTO `$details_table`( `loan_sanc_id`,`check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`,`hold_end_date`,`ip_address`,`created_on`) VALUES('$parent_id','0','$msg','$updatestage_no','$remark','0','$sessionid','0','0000-00-00','$ip_address','$created_at')";

            }else{
            $sql="INSERT INTO `$details_table`( `loan_sanc_id`,`check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`,`hold_end_date`,`ip_address`,`created_on`) VALUES('$parent_id','$status','$msg','$updatestage_no','$remark','0','$sessionid','0','0000-00-00','$ip_address','$created_at')";
            }
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                    return 1;
            }else{
                return 2;
            }
        }
    }

    function recheck_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',stage_no='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`loan_sanc_id`,`check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`,`hold_end_date`,`ip_address`,`created_on`) VALUES('$parent_id','$status','$msg','$updatestage_no','$remark','0','$sessionid','0','0000-00-00','$ip_address','$created_at')";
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
