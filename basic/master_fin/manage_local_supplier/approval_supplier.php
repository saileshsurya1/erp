<?php
    function approval_details($con,$supplier_id,$approve,$main_table,$details_table,$isapprove,$stage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        if($main_table!= "" && $approve != ""){
            if($isapprove == 1 || $isapprove == 2 ){
                $result = "UPDATE `$main_table` SET `$approve`='$isapprove', stage_no='$stage_no' WHERE id = " . $supplier_id . "";
                $sqldt = mysqli_query($con, $result);
            }else if($isapprove == 6){
                $result = "UPDATE `$main_table` SET `$approve`='$isapprove', stage_no='$stage_no' WHERE id = " . $supplier_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $sql="INSERT INTO `$details_table`(`supplier_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `status`) VALUES('$supplier_id','$msg','$created_at','$sessionid','$remark','$stage_no','$isapprove')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function hold_details($con,$supplier_id,$approve,$main_table,$details_table,$isapprove,$stage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date){
        $created_at = date('Y-m-d H:i:s');
        if($main_table != "" && $approve !=""){
            if($isapprove == 4){
                $result = "UPDATE `$main_table` SET `$approve`='$isapprove',stage_no='$stage_no' WHERE id = " . $supplier_id . "";
                $sqldt = mysqli_query($con, $result);
            }
        }
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql="INSERT INTO `fin_local_supplier_history_details`(`supplier_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `status`) VALUES('$supplier_id','$msg','$hold_days','$created_at','$sessionid','$remark','$stage_no','$hold_end_date','$isapprove')";
        $sql_query = mysqli_query($con, $sql);
        if ($sql_query) {
            return 1;
        } else {
            return 2;
        }
    }

    function release_details($con,$supplier_id,$approve,$main_table,$details_table,$isapprove,$stage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        if($stage_no ==0){
            $result = "UPDATE `$main_table` SET `$approve`='0', stage_no='$stage_no' WHERE id = " . $supplier_id . "";
        }else{
            $result = "UPDATE `$main_table` SET `$approve`='2' WHERE id = " . $supplier_id . "";	
        }
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`supplier_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `status`) VALUES('$supplier_id','$msg','$created_at','$sessionid','$remark','$stage_no','$isapprove')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }

    function recheck_details($con,$supplier_id,$approve,$main_table,$details_table,$isapprove,$updatestage_no,$sessionid,$msg,$remark){
        $created_at = date('Y-m-d H:i:s');
        $result = "UPDATE `$main_table` SET `$approve`='$isapprove',stage_no='$stage_no' WHERE id = " . $supplier_id . "";
        $sqldt = mysqli_query($con, $result);
        $sql="INSERT INTO `$details_table`(`supplier_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `status`) VALUES('$supplier_id','$msg','$created_at','$sessionid','$remark','$stage_no','$isapprove')";
        $sql_query = mysqli_query($con, $sql);
        if($sql_query){
            return 1;
        }else{
            return 2;
        }
    }
?>

