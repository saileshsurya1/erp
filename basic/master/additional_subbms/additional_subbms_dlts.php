<?php
    require_once('../../config.php');
    
    //dynamic appraval Functionality
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address,$approved_by,$group_id,$prj_id,$subprj_id){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status',`$approved_by`='$sessionid' WHERE `id` = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);

                // Update supply and work master tables with status 4 (Hold)
                $sql_s = mysqli_query($con, "UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '$status' 
                WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");

                $sql_w = mysqli_query($con,"UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id  SET b.sec_stage_approve = '$status' WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");
            
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `stage`, `ip_address`, `hold_days`, `hold_end_date`,`group_id`,`project_id`,`sproject_id`) VALUES('$parent_id','$msg','$sessionid','$created_at','$status','$remark','$updatestage_no','$ip_address','$hold_days','$hold_end_date','$group_id','$prj_id','$subprj_id')"; 
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }
    function release_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$approved_by,$group_id,$prj_id,$subprj_id){
        $created_at = date('Y-m-d H:i:s');
        if($updatestage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', `sub_stage_no`='$updatestage_no',`$approved_by`='$sessionid' WHERE `id` = " . $parent_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2',`$approved_by`='$sessionid' WHERE `id` = " . $parent_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        if ($sqldt) {

            $release_status = 2;
            $sql_s = mysqli_query($con, "UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '$release_status' WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");

            $sql_w = mysqli_query($con,"UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id  SET b.sec_stage_approve = '$release_status' WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");


            $sql="INSERT INTO `$details_table`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `stage`, `ip_address`,`group_id`,`project_id`,`sproject_id`) VALUES ('$parent_id','$msg','$sessionid','$created_at','95','$remark','$updatestage_no','$ip_address','$group_id','$prj_id','$subprj_id')";
            $sql_query = mysqli_query($con, $sql);
               if($sql_query){
                $expnmsg_sql=  "UPDATE $details_table SET `status` ='96'  WHERE prjm_id = '".$parent_id."' AND `status`= '4'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);
                if($sql_query5){
                    return 1;
                }else{
                 return 2;
                }
            }
        }
    }
    function recheck_details($con,$parent_id,$approve,$main_table,$details_table, $status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$approved_by,$group_id,$prj_id,$subprj_id){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$status',`sub_stage_no`='$updatestage_no',`$approved_by`='$sessionid' WHERE `id` = " . $parent_id . " ";
        $sqldt = mysqli_query($con, $result);
        if($sqldt){

            $sql_s = mysqli_query($con, "UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id SET b.sec_stage_approve = '$status' 
            WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Supply'");

            $sql_w = mysqli_query($con,"UPDATE prj_sub_bms_rate b JOIN prj_manpower_tow_rate m ON b.sproject_id = m.sproject_id  SET b.sec_stage_approve = '$status' WHERE m.id = '$parent_id' AND b.sec_stage_approve NOT IN ('1','6') AND b.bms_type = 'Work'");

            $sql="INSERT INTO `$details_table`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `stage`, `ip_address`,`group_id`,`project_id`,`sproject_id`) VALUES ('$parent_id','$msg','$sessionid','$created_at','$status','$remark','$updatestage_no','$ip_address','$group_id','$prj_id','$subprj_id')";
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