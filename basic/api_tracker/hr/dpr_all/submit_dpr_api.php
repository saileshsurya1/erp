<?php
require_once('index.php');
session_start();
//**********************************

$itemsbmt = $input_files->itemsbmt;
if (isset($itemsbmt)) {
        /*
        $exdes = $input_files->extra_work;
            
            
        $testing=[]; // just Testing...
        foreach ($exdes as $key => $value) {
            $attachment = $exdes[$key]->attach_po;
            
            $insertFile = base64_decode($attachment[0]->file);
            $file_type = $attachment[0]->file_type;
            
            // $testing[]=['insertFile'=>$insertFile,'file_type'=>$file_type]; // just Testing...
            // $testing[]=['insertFile'=>$attachment[0]->file_type]; // just Testing...
            $testing[]=['file_type'=>$insertFile]; // just Testing...
        }
        
        echo json_encode($testing); // just Testing...
        exit();
        */
    //*************************************************
    
  // echo "<pre>"; print_r($_POST);exit();
    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    // $sessionid = $_SESSION['ERP_SESS_ID']; //will remove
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
    
    
    $sql_aa = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`emp_id`='$sessionid' AND x.`app_status`='1'");
    $fetch = mysqli_fetch_object($sql_aa);
    $role_id = $fetch->unique_id;
    
    $created_on = date("Y-m-d H:i:s");
//    $createdby = $_SESSION['ERP_SESS_ID']; //will remove
    $createdby = $input_files->created_by_id;
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

     // echo $emp_name."---".$emp_id."---".$punin."---".$punout."---".$role_id;exit();

        $countId = mysqli_query($con, "SELECT unique_id FROM hr_emp_dpr WHERE unique_id LIKE 'DPR%' ORDER BY id DESC LIMIT 1");
        $getunique_id = mysqli_fetch_object($countId);
        
        /*
        if (mysqli_num_rows($countId) > 0) {
            $unique_id = $getunique_id->unique_id;
            $idd = str_replace("DPR", "", $unique_id);
            $id = str_pad($idd + 1, 7, "0", STR_PAD_LEFT); // Adjust padding to match the required length
            $auto_task_id = 'DPR' . $id;
        } else {
            $auto_task_id = "DPR0000001";
        }
        */

    $auto_task_id = date('Y').''.date('m').''.date('d').''.date('H').''.date('i').''.date('s').''.$createdby;

    $unique = $auto_task_id;
    // echo $unique;exit();

     $notificationmsg = "DPR ".$unique. "is created by " . $created_by . "is waiting for 1st stage approval in your side."; //notification msg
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
    
    if ($empchck >0 OR $loc_type!='office') {

        if ($loc_type!='office') {
            $msg = "You are not an office employee on this date";
            $status = "500";
        } else {
            $msg = "You are Already applied on This Date.";
            $status = "600";
        }
      
    } else {
        $sql_insert = mysqli_query($con, "INSERT INTO hr_emp_dpr(unique_id,role_id,emp_id,employee_id,dpr_date,punch_in,punch_out,created_on,created_by,app_status,stage,status) VALUES('$unique','$role_id','$emp_name','$emp_id','$dpr_date','$punin','$punout','$created_on','$createdby','0','0','0')");
            $last_id = mysqli_insert_id($con);  

        if ($sql_insert) {

            /*
            // $des = $_POST['des']; //will remove
            $des = $input_files->des;
            foreach ($des as $key => $value) {
                $desp = mysqli_real_escape_string($con, $input_files->des[$key]);
                $qty = mysqli_real_escape_string($con, $input_files->qty[$key]);
                $actqty = mysqli_real_escape_string($con, $input_files->actqty[$key]);
                $per = mysqli_real_escape_string($con, $input_files->per[$key]);
                $actper = mysqli_real_escape_string($con, $input_files->actper[$key]);
                $role = mysqli_real_escape_string($con, $input_files->role[$key]);
                $work_details = mysqli_real_escape_string($con, $input_files->work_des[$key]);

                  $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_details(`work`,`qty`,`act_qty`,`percentage`,`act_percentage`,`role`,`work_details`,`unique_id`) VALUES('$desp','$qty','$actqty','$per','$actper','$role','$work_details','$unique')");
            }
            */
            $des = $input_files->role_details;
            foreach ($des as $key => $value) {
                $desp = mysqli_real_escape_string($con, $des[$key]->des);
                $qty = mysqli_real_escape_string($con, $des[$key]->qty);
                $actqty = mysqli_real_escape_string($con, $des[$key]->actqty);
                $per = mysqli_real_escape_string($con, $des[$key]->per);
                $actper = mysqli_real_escape_string($con, $des[$key]->actper);
                $role = mysqli_real_escape_string($con, $des[$key]->role);
                $work_details = mysqli_real_escape_string($con, $des[$key]->work_des);

                  $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_details(`work`,`qty`,`act_qty`,`percentage`,`act_percentage`,`role`,`work_details`,`unique_id`) VALUES('$desp','$qty','$actqty','$per','$actper','$role','$work_details','$unique')");
            }

            $exdes = $input_files->extra_work;
            
            /*
            foreach ($exdes as $key => $value) {
                // $exdesp = mysqli_real_escape_string($con, $input_files->exdes[$key]);
                $exdesp = mysqli_real_escape_string($con, $exdes[$key]->workdes);
                //---will check & update
                // $attach_po = ($_FILES['attach_po']['name'][$key])?time().$_FILES['attach_po']['name'][$key]:'';
                // move_uploaded_file($_FILES['attach_po']['tmp_name'][$key], '../../../upload/dpr_attachment/'.$attach_po);
                
                $attachment = $exdes[$key]->attach_po;
                
                $targetDir = "../../../upload/dpr_attachment/";
                $insertFile = base64_decode($attachment[0]->file);
                $file_type = $attachment[0]->file_type;
                
                $file_name3File = time().$file_type;
                
                // if($file_type=="img"){
                //     $file_name3File = time().$a.'.png';
                // }
                // if($file_type=="pdf"){
                //     $file_name3File = time().$a.'.pdf';
                // }
                // if($file_type=="docx"){
                //     $file_name3File = time().$a.'.docx';
                // }
                // if($file_type=="xlsx"){
                //     $file_name3File = time().$a.'.xlsx';
                // }
                
                $file_name[] = $file_name3File;
                $file_name3File = $targetDir.$file_name3File;
                file_put_contents($file_name3File, $insertFile);
                
                $insertedFiles = !empty($file_name) ? implode(', ', $file_name) : '';

                $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$insertedFiles','$unique')");
            }
            */
            
            $targetDir = "../../../hr/dpr_all/upload/dpr_attachment/";
            $file_name=[];
            for($a='0';$a<count($exdes);$a++){
                $exdesp = mysqli_real_escape_string($con, $exdes[$a]->workdes);
                $attachment = $exdes[$a]->attach_po;
                
                $insertFile = base64_decode($attachment[0]->file);
                $file_type = $attachment[0]->file_type;
                $file_name3File = time().$file_type;
                /*
                if($file_type=="img"){
                    // $file_name3File = $targetDir . time().$a.'.png'; 
                    $file_name3File = time().$a.'.png';
                }
                if($file_type=="pdf"){
                    // $file_name3File = $targetDir . time().$a.'.pdf'; 
                    $file_name3File = time().$a.'.pdf';
                }
                if($file_type=="docx"){
                    // $file_name3File = $targetDir . time().$a.'.docx'; 
                    $file_name3File = time().$a.'.docx';
                }
                if($file_type=="xlsx"){
                    // $file_name3File = $targetDir . time().$a.'.xlsx';
                    $file_name3File = time().$a.'.xlsx';
                }
                */
                $file_name[] = $file_name3File;
                $file_name3File = $targetDir.$file_name3File;
                file_put_contents($file_name3File, $insertFile);
                
                $insertedFiles = !empty($file_name) ? implode(', ', $file_name) : '';
                $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$insertedFiles','$unique')");
                unset($file_name);
            }

            $sql2 = mysqli_query($con, "INSERT INTO `hr_emp_dpr_history`(`dpr_id`,`unique_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`,`stage_remark`)VALUES ('$last_id','$unique','$createdby','1','0','$created_on','$ip_address','$remark','Request Raised')");

            // saveNotice($con, $last_id, "DPR Details", '', "hr/dpr_all/approval_dpr.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);
        }

        $result=["status"=>"200","message"=>"DPR Submmited Successfully."];
        echo json_encode($result);
  }
}

?>