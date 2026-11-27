<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once '../../approvalmatrixfunction.php';
include('../../workflownotif.php');
 
$data = json_decode(file_get_contents("php://input"));


// echo json_encode($data);
// exit();


/*function sendTelegram($msg) {
		$token = "1340113387:AAHXD7WvzBMxZjPD0E0L5TezAvZbsguzytM";
	    $chatID = "-1001428967421"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($msg)."&parse_mode=html";
		$curl = curl_init(); // Get cURL resource
		$optArray = array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true
		);
		curl_setopt_array($curl, $optArray);
		$resp = curl_exec($curl); // Send the request & save response to $resp
		curl_close($curl); // Close request to clear up some resources
	}*/
if(!empty($data->user_id) && !empty($data->auth)){ 
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $action_type = $data->type; 
    $response=array();
    
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
        $comp_id =$data->id;
        $reqby        = $data->req_by;
        $created_on     = date('Y-m-d H:i:s');
        $reqty        = $data->reqty;
        //$msg        = $_POST['msg'];
        $msg        = mysqli_real_escape_string($con,$data->msg);
        $msg_by    = $data->user_id;
        $resp      = $data->resp;
        $respdev  = $data->respdev;
        $leadname = $data->leadname;
        $fdate = $data->fdate;
        $tdate = $data->tdate;
        $developerschedule = $data->developerschedule;
        $leadschedule = $data->leadschedule;
        $flow_id = $data->flow_id;
        $action    = $data->type;
        $ip_addrs     = $_SERVER['REMOTE_ADDR'];
    
        $attachment = $data->attach;
        
        /*
        $targetDir = "attcomplain/";
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'jfif', 'pdf', 'xlsx');
        $errorUpload = [];
        $errorUploadType = [];
    
        $insertFile = [];
       
        foreach ($attachment as $key => $fileData) {
             
            $decodedFile = base64_decode($fileData->file); // Decode Base64 content
            
            $fileType = strtolower($fileData->file_type); // Extract file type
            
            $uniqueName = time() . rand(10000, 99999) .'' .$key. '.' . $fileType;
            $targetFilePath = $targetDir . $uniqueName;
    
            // Validate file type
            if (in_array($fileType, $allowTypes)) {
               if (file_put_contents($targetFilePath, $decodedFile)) {
                    $insertFile[] = $uniqueName; // Store saved file name
                } else {
                    $errorUpload[] = "Failed to save file: $uniqueName.";
                }
            } else {
                $errorUploadType[] = "Invalid file type in API response.";
            }
        }
        if (!$insertFile === 0) {
          $insertedFiles = implode(', ', $insertFile);
        }else{
           $insertedFiles =''; 
        }
        //$insertedFiles = !empty($insertFile) ? implode(', ', $insertFile) : '';
        */
        
        //-----------------------
    // $targetDir = "attcomplain/";
    $targetDir = "../../it_development/erp_complain/attcomplain/";
    $file_name=[];
    for($a='0';$a<count($attachment);$a++){
        $insertFile = base64_decode($attachment[$a]->file);
        $file_type = $attachment[$a]->file_type;
        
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
        $file_name[] = $file_name3File;
        $file_name3File = $targetDir.$file_name3File;
        file_put_contents($file_name3File, $insertFile);
    }
    //-----------------------
    $insertedFiles = !empty($file_name) ? implode(', ', $file_name) : '';
    
       if($action == 12){
        mysqli_begin_transaction($con);
        try {
         $updateqry = "UPDATE it_dev_task_create SET status = '1' WHERE id=$comp_id";  
        if (!mysqli_query($con, $updateqry)) {
            throw new Exception("Error updating it_dev_task_create: " . mysqli_error($con));
        }
    
        $query2 = "INSERT INTO `it_dev_complain_details`(`task_id`, `flow_id`, `action`, `round`,`responsible_person`, `created_by`, `created_on`, `status`) VALUES ('$comp_id', '5', '12', '0', '0','$msg_by','$created_on','1')"; 
        if (!mysqli_query($con, $query2)) {
            throw new Exception("Error updating it_dev_complain_details: " . mysqli_error($con));
        }
    
        $query3 = "INSERT INTO `it_dev_complain_message`(`task_id`, `flow_id`, `action`, `round`, `message`, `messgae_by`,`attachment`, `created_on`, `target_start`, `target_end`, `consumption_start`, `consumption_end`, `total_duration`, `total_consume_duration`, `status`, `ip_addrs`)  VALUES ('$comp_id', '5', '12', '0', '$msg','$msg_by','$insertedFiles','$created_on','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','','','1','$ip_addrs')"; 
    
        if (!mysqli_query($con, $query3)) {
            throw new Exception("Error updating it_dev_complain_message: " . mysqli_error($con));
        }
    
        mysqli_commit($con);
        $created_on = date('Y-m-d H:i:s');
        $page_url = "it_development/erp_complain/all_complain.php";
        $menuid = getMenuById($con,$page_url);
        $sessionid      = $user_id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $user_id . ""; 
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $reciever = "74,545,579,809"; 
        $qry = mysqli_query($con,"SELECT id,task_id,task_type,assigned_to FROM it_dev_task_create WHERE id = $comp_id");
        $qry1 = mysqli_fetch_object($qry);
        $req_no = $qry1->task_id;
        //$reciever = $qry1->assigned_by;
    
        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_complain_message WHERE task_id = $qry1->id AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");
    
                $revw1 = mysqli_fetch_object($revw);
                     switch ($revw1->review) {
                        case 1:
                            $co_revw = "No Issue";
                            break;
                        case 2:
                            $co_revw = "User Issue";
                            break;
                        case 3:
                            $co_revw = "Issue";
                            break;
                        case 4:
                            $co_revw = "Requirement";
                            break;
                        case 5:
                            $co_revw = "Modification";
                            break;
                        case 6:
                            $co_revw = "Improvement";
                            break;
                        default:
                            $co_revw = " ";
                     }
    
        $assgn_to = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$qry1->assigned_to");
        $assgn_name = mysqli_fetch_object($assgn_to);
        $action_by = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$user_id");
        $action_by_name = mysqli_fetch_object($action_by);
        
        $create = date('d-m-Y H:i:s A', strtotime($created_on));
    
        $telegram_msg .= "Request No.: <b>".$req_no."</b>\r\n";
        $telegram_msg .= "Complain Type: <b>".$co_revw."</b> \r\n";
        $telegram_msg .= "Action By: <b>".$action_by_name->fullname."</b> \r\n";
        $telegram_msg .= "Action Date & Time: <b>".$create."</b> \r\n";
        $telegram_msg .= "Assigned To: <b>".$assgn_name->fullname."</b> \r\n";
        $telegram_msg .= "Status: <b>".Completed."</b> \r\n";
        $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
        //sendTelegram($telegram_msg);
    
        $notificationmsg = "A new Complain with request no. ".$req_no." is completed now!!" ;
        saveNotice($con, $comp_id,"ERP Complains", '', "it_development/erp_complain/all_complain.php?id=" . $comp_id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
        
            $msg = 'Saved Successfully';
            $result['status'] = "200";
            $result['message'] = "Credential Matched.";
            $result['act_status'] = $msg;
        } catch (Exception $e) {
                mysqli_rollback($con);
                $msg= "Failed to execute queries: " . $e->getMessage();
                $result['message'] = "Error Message.";
                $result['act_status'] = $msg;
            }
       }
    
       if($action == 13){
        mysqli_begin_transaction($con);
        try {
        $updateqry = "UPDATE it_dev_task_create SET status = '13' WHERE id=$comp_id";
        if (!mysqli_query($con, $updateqry)) {
            throw new Exception("Error updating it_dev_task_create: " . mysqli_error($con));
        }
        
    
        $query2 = "INSERT INTO `it_dev_complain_details`(`task_id`, `flow_id`, `action`, `round`,`responsible_person`, `created_by`, `created_on`, `status`) VALUES ('$comp_id', '5', '13', '0', '0','$msg_by','$created_on','1')";
        if (!mysqli_query($con, $query2)) {
            throw new Exception("Error updating it_dev_complain_details: " . mysqli_error($con));
        }
    
        $query3 = "INSERT INTO `it_dev_complain_message`(`task_id`, `flow_id`, `action`, `round`, `message`, `messgae_by`,`attachment`, `created_on`, `target_start`, `target_end`, `consumption_start`, `consumption_end`, `total_duration`, `total_consume_duration`, `status`, `ip_addrs`)  VALUES ('$comp_id', '5', '13', '0', '$msg','$msg_by','$insertedFiles','$created_on','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','','','13','$ip_addrs')";
    
        if (!mysqli_query($con, $query3)) {
            throw new Exception("Error updating it_dev_complain_message: " . mysqli_error($con));
        }
    
       
        mysqli_commit($con);
        $created_on = date('Y-m-d H:i:s');
        $page_url = "it_development/erp_complain/all_complain.php";
        $menuid = getMenuById($con,$page_url);
        $sessionid      = $user_id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $user_id . ""; 
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $qry = mysqli_query($con,"SELECT id,task_id,assigned_to,task_type FROM it_dev_task_create WHERE id = $comp_id");
        $qry1 = mysqli_fetch_object($qry);
        $req_no = $qry1->task_id;
        $reciever = $qry1->assigned_to;
        $assgn_dev = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE id = $reciever");
        $assgn_dev1 = mysqli_fetch_object($assgn_dev);
    
        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_complain_message WHERE task_id = $qry1->id AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");
    
                $revw1 = mysqli_fetch_object($revw);
                     switch ($revw1->review) {
                        case 1:
                            $co_revw = "No Issue";
                            break;
                        case 2:
                            $co_revw = "User Issue";
                            break;
                        case 3:
                            $co_revw = "Issue";
                            break;
                        case 4:
                            $co_revw = "Requirement";
                            break;
                        case 5:
                            $co_revw = "Modification";
                            break;
                        case 6:
                            $co_revw = "Improvement";
                            break;
                        default:
                            $co_revw = " ";
                     }
        
        $create = date('d-m-Y H:i:s A', strtotime($created_on));
        $action_by2 = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$user_id");
        $action_by_name2 = mysqli_fetch_object($action_by2);
        $telegram_msg .= "Request No.: <b>".$req_no."</b>\r\n";
        $telegram_msg .= "Complain Type: <b>".$co_revw."</b> \r\n";
        $telegram_msg .= "Action By: <b>".$action_by_name2->fullname."</b> \r\n";
        $telegram_msg .= "Action Date & Time: <b>".$create."</b> \r\n";
        $telegram_msg .= "Status: <b>".Recheck."</b> \r\n";
        $telegram_msg .= "Pending With: <b>".$assgn_dev1->fullname."</b> \r\n";
        $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
        //sendTelegram($telegram_msg);
    
        $notificationmsg = "A new Complain with request no. ".$req_no." is not completed plz recheck it again" ;
        
         saveNotice($con, $comp_id,"ERP Complains", '', "it_development/erp_complain/my_complain.phpcomplain_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);
            $msg = 'Saved Successfully';
           $result['status'] = "200";
            $result['message'] = "Credential Matched.";
            $result['act_status'] = $msg;
        } catch (Exception $e) {
                mysqli_rollback($con);
                $msg = "Failed to execute queries: " . $e->getMessage();
                $result['message'] = "Error Message.";
                $result['act_status'] = $msg;
            }
       }
        
    }
    else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>