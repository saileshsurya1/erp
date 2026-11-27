<?php
require_once('index.php');
session_start();
//**********************************

$itemsbmt = $input_files->itemsbmt;
if (isset($itemsbmt)) {
    $unique_id = $input_files->unique;
    $id =$input_files->fetch_id;
  // echo "<pre>"; print_r($_POST);exit();
    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
//    $sessionid = $_SESSION['ERP_SESS_ID']; //will remove
    $sessionid = $input_files->created_by_id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$sessionid'";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
    
    $dpr_date = mysqli_real_escape_string($con, date('Y-m-d', strtotime($input_files->dprd)));
    $emp_name = mysqli_real_escape_string($con, $input_files->empnm);
    $emp_id = mysqli_real_escape_string($con, $input_files->emp_id);
    $punin = mysqli_real_escape_string($con, $input_files->punin);
    $punout = mysqli_real_escape_string($con, $input_files->punout);
    $remark = mysqli_real_escape_string($con, $input_files->itemmsg);
    $loc_type = mysqli_real_escape_string($con, $input_files->loc_type);
    
    //------------
    $sql_aa = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`emp_id`='$sessionid' AND x.`app_status`='1'");
    $fetch = mysqli_fetch_object($sql_aa);
    $role_id = $fetch->unique_id;
    //------------
    
    $created_on = date("Y-m-d H:i:s");
//    $createdby = $_SESSION['ERP_SESS_ID']; //will remove
    $createdby = $input_files->created_by_id;
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

     $notificationmsg = "DPR ".$unique_id. "is created by " . $created_by . "is waiting for 1st stage approval in your side."; //notification msg
    //=========Work Flow Notification============
    $fetchchk = mysqli_query($con, "SELECT dpr_date FROM `hr_emp_dpr` WHERE `emp_id` = '$emp_name' AND `dpr_date` = '$dpr_date' AND app_status!=6");
    $empchck = mysqli_num_rows($fetchchk);
    
    // new added
    $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$emp_name' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
    $otQry = mysqli_query($con, $otQry);
    $otQry = mysqli_fetch_object($otQry);
    $otornot = $otQry->otornot;
    if($otornot=='0' && $loc_type=='fact'){
        $loc_type = 'office';
    }
    // new added
    
            // echo "SKR : ".$empchck."---".$loc_type;
            // exit();
            
            
    // if ($empchck >0 OR $loc_type!='office') {
    if ($loc_type!='office') {
        $msg = "You are not an office employee on this date";
        $status = "500";
        /*if ($loc_type!='office') {
            $msg = "You are not an office employee on this date";
            $status = "500";
        } else {
            $msg = "You are Already applied on This Date.";
            $status = "600";
        }*/
        $result=["status"=>$status,"message"=>$msg];
        echo json_encode($result);
    } else {
        $sql_update = mysqli_query($con,"UPDATE hr_emp_dpr SET dpr_date = '$dpr_date',punch_in = '$punin',punch_out = '$punout',app_status = '0',stage = '0' WHERE id = '$id'");
        if ($sql_update) {
            $delete_query = mysqli_query($con, "DELETE FROM `hr_emp_dpr_details` WHERE `unique_id` = '$unique_id'");
            $des = $input_files->role_details;
            foreach ($des as $key => $value) {
                $desp = mysqli_real_escape_string($con, $des[$key]->des);
                $qty = mysqli_real_escape_string($con, $des[$key]->qty);
                $actqty = mysqli_real_escape_string($con, $des[$key]->actqty);
                $per = mysqli_real_escape_string($con, $des[$key]->per);
                $actper = mysqli_real_escape_string($con, $des[$key]->actper);
                $role = mysqli_real_escape_string($con, $des[$key]->role);
                $work_details = mysqli_real_escape_string($con, $des[$key]->work_des);

                $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_details(`work`,`qty`,`act_qty`,`percentage`,`act_percentage`,`role`,`work_details`,`unique_id`) VALUES('$desp','$qty','$actqty','$per','$actper','$role','$work_details','$unique_id')");
            }
            $delete_query1 = mysqli_query($con, "DELETE FROM `hr_emp_dpr_extra_work` WHERE `unique_id` = '$unique_id'");
            $exdes = $input_files->extra_work;
            
            $targetDir = "../../../hr/dpr_all/upload/dpr_attachment/";
            $file_name=[];
            for($a='0';$a<count($exdes);$a++){
                $exdesp = mysqli_real_escape_string($con, $exdes[$a]->workdes);
                $attachment = $exdes[$a]->attach_po;
                
                $insertFile = base64_decode($attachment[0]->file);
                $file_type = $attachment[0]->file_type;
                $file_name3File_a = time().$file_type;
                
                $file_name[] = $file_name3File;
                $file_name3File = $targetDir.$file_name3File_a;
                file_put_contents($file_name3File, $insertFile);
                
                $insertedFiles = !empty($file_name) ? implode(', ', $file_name) : '';
                //********new modified
                if($file_type=='' || $file_type==null || $file_type==undefined || $attachment=='' || $attachment==null || $attachment==undefined){
                    $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`unique_id`) VALUES('$exdesp','$unique_id')");
                }else{
                    $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$file_name3File_a','$unique_id')");
                }
                //********new modified
                // $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$insertedFiles','$unique')");
            }
            
            /*
            foreach ($exdes as $key => $value) {
                $exdesp = mysqli_real_escape_string($con, $exdes[$key]->workdes);
                
                
                $attachment = $exdes[$key]->attach_po;
                
                $targetDir = "../../../hr/dpr_all/upload/dpr_attachment/";
                $insertFile = base64_decode($attachment[0]->file);
                $file_type = $attachment[0]->file_type;
                $file_name3File = time().$file_type;
                
                $file_name[] = $file_name3File;
                $file_name3File = $targetDir.$file_name3File;
                file_put_contents($file_name3File, $insertFile);
                
                $insertedFiles = !empty($file_name) ? implode(', ', $file_name) : '';
                
                
                //********new modified
                if($file_type=='' || $file_type==null || $file_type==undefined || $attachment=='' || $attachment==null || $attachment==undefined){
                    $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`unique_id`) VALUES('$exdesp','$unique_id')");
                }else{
                    $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$file_name3File','$unique_id')");
                }
                //********new modified
                

                // $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$file_name3File','$unique_id')");
            }
            */
        }
        
        $sql2 = mysqli_query($con, "INSERT INTO `hr_emp_dpr_history`(`dpr_id`,`unique_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`,`stage_remark`)VALUES ('$id','$unique_id','$createdby','1','0','$created_on','$ip_address','$remark','Updated')");

        // saveNotice($con, $id, "DPR Details", '', "hr/dpr_all/approval_dpr.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

        $result=["status"=>"200","message"=>"DPR Updated Successfully."];
        echo json_encode($result);
  }
}

?>