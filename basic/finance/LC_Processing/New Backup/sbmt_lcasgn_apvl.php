<?php
    require_once('../../config.php'); 

    //dynamic appraval Functionality
    function approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address,$hstatus,$hstage,$apprvgroupid){
        $created_at = date('Y-m-d H:i:s');

        if($main_table!= "" && $approve != ""){
            $result = "UPDATE `$main_table` SET `$approve`='$status', current_stage='$updatestage_no' WHERE id = " . $parent_id . "";
            $sqldt = mysqli_query($con, $result);

            if($sqldt){
                $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='$status' WHERE lcasgnid = " . $parent_id . "";
                $sql_updte_query = mysqli_query($con, $updte_query);
                
                $sql="INSERT INTO `$details_table`( `fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$hstage','0000-00-00','$hstatus','$apprvgroupid','$ip_address')";
                
                $sql_query = mysqli_query($con, $sql);
                if ($sql_query) {
                    return 1;
                } else {
                    return 2;
                }
            }
        }
        
    }
    function hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$ip_address,$group_id){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($status == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$status' WHERE id = " . $parent_id . "";
                $sqldt = mysqli_query($con, $result);
                $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='$status' WHERE lcasgnid = " . $parent_id . "";
                $sql_updte_query = mysqli_query($con, $updte_query);
            }
        }
        $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='$status' WHERE lcasgnid = " . $parent_id . "";
        $sql_updte_query = mysqli_query($con, $updte_query);
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `$details_table`( `fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','$hold_days','$created_at','$sessionid','$remark','$updatestage_no','$hold_end_date','$status','$group_id','$ip_address')";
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
            $result = "UPDATE `$main_table` SET `$approve`='0', current_stage='$updatestage_no' WHERE id = " . $parent_id . "";
            $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='0' WHERE lcasgnid = " . $parent_id . "";
            
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $parent_id . "";	
            $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='2' WHERE lcasgnid = " . $parent_id . "";
            
        }
        $sqldt = mysqli_query($con, $result);
        $sql_updte_query = mysqli_query($con, $updte_query);
        if($sqldt){
            if($updatestage_no ==0){
                if($is_parallel == '1'){
                    $sql="INSERT INTO `$details_table`(`fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
                }else{
                    $sql="INSERT INTO `$details_table`(`fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
                }
            }else{
                if($is_parallel == '1'){
                    $sql="INSERT INTO `$details_table`( `fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
                }else{
                    $sql="INSERT INTO `$details_table`(`fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','95','$group_id','$ip_address')";
                }

            }
            $sql_query = mysqli_query($con, $sql);
            if($sql_query){
                $expnmsg_sql=  "UPDATE $details_table SET aprv_status ='96'  WHERE fin_lcasgn_id = '".$parent_id."' AND aprv_status= 4";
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
        $result = "UPDATE `$main_table` SET `$approve`='$status',current_stage='$updatestage_no' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $result);
        $updte_query = "UPDATE fin_lcasgn_dtls SET `aprv_status`='$status' WHERE lcasgnid = " . $parent_id . "";
        $sql_updte_query = mysqli_query($con, $updte_query);
        $sql="INSERT INTO `$details_table`(`fin_lcasgn_id`,`msg`, `hold_days`, `update_on`, `aprver_id`, `remark`, `stage_no`,`hold_end_date`,`aprv_status`,`group_id`,`ip_address`) VALUES('$parent_id','$msg','0','$created_at','$sessionid','$remark','$updatestage_no','0000-00-00','$status','$group_id','$ip_address')";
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

?>