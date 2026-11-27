<?php header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once '../../approvalmatrixfunction.php';
include('../../workflownotif.php');
$data = json_decode(file_get_contents("php://input"));


// print_r($data);
//  echo json_encode($data);
// exit();

if(!empty($data->user_id) && !empty($data->auth)){   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    
    //$id = $data->data_id;
    $module = $data->module;
    $attach = $data->attach;
    
  
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
        if(!empty($data->itemsbmt)) {
          $countId = mysqli_query($con, "SELECT * FROM it_dev_task_create WHERE task_id LIKE 'COMP%' ORDER BY id DESC LIMIT 1");
          $getTaskId = mysqli_fetch_object($countId);

            if (mysqli_num_rows($countId) > 0) {
                $taskId = $getTaskId->task_id;
                $idd = str_replace("COMP", "", $taskId);
                $id = str_pad($idd + 1, 7, "0", STR_PAD_LEFT);
                $auto_task_id = 'COMP' . $id;
            } else {
                $auto_task_id = "COMP0000001";
            }
    
            $task_id = $auto_task_id;
            $reqby = $data->req_by;
            $created_on = date('Y-m-d H:i:s');
            $reqty = $data->reqty;
            
            //---------Sanjay
            switch ($reqty) {
             case 'New':
                 $reqty = "1";
                 break;
             case 'Modification':
                 $reqty = "2";
                 break;
             case 'Rectification':
                 $reqty = "3";
                 break;
             case 'Complain':
                 $reqty = "4";
                 break;
             case 'Issue':
                 $reqty = "5";
                 break;
             case 'Improvement':
                 $reqty = "6";
                 break;
             default:
                 $reqty = ""; // Optional: handle unexpected values
           }
            //---------Sanjay
            
            
            $module = $data->module;
            $sub_module = !empty($data->sub_module) ? $data->sub_module : 0;
            $s_sub_module = !empty($data->s_sub_module) ? $data->s_sub_module : 0;
            $ss_sub_module = !empty($data->ss_sub_module) ? $data->ss_sub_module : 0;
            $sss_sub_module = $data->sss_sub_module;
            $title = mysqli_real_escape_string($con, $data->title);
            $description = mysqli_real_escape_string($con, $data->description);
            $url = $data->url;
            $ip_addrs = $_SERVER['REMOTE_ADDR'];
            
            
            
            /*
            // File upload configuration
            $targetDir = "attcomplain/";
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'jfif', 'pdf', 'xlsx');
            
            $insertFile = [];
            if (!empty(array_filter($_FILES['file']['name']))) {
                foreach ($_FILES['file']['name'] as $key => $val) {
                    $fileName = basename($_FILES['file']['name'][$key]);
                    $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
        
                    // Generate a unique filename to avoid overwriting existing files
                    $file_name = uniqid() . '.' . $fileType;
        
                    if (in_array($fileType, $allowTypes)) {
                        if (move_uploaded_file($_FILES["file"]["tmp_name"][$key], $targetDir . $file_name)) {
                            $insertFile[] = $file_name;
                        } else {
                            echo "Error uploading file: " . $_FILES['file']['name'][$key];
                            exit;
                        }
                    } else {
                        echo "Invalid file type: " . $_FILES['file']['name'][$key];
                        exit;
                    }
                }
            }
            */


    //-----------------------
    // $targetDir = "attcomplain/";
    $targetDir = "../../it_development/erp_complain/attcomplain/";
    // $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/basic/it_development/erp_complain/attcomplain/";
    
    $file_name=[];
    for($a='0';$a<count($attach);$a++){
        $insertFile = base64_decode($attach[$a]->file);
        $file_type = $attach[$a]->file_type;
        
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

            // Start transaction
            mysqli_begin_transaction($con);
            try {
                // Insert into it_dev_task_create
                $insertqry = "INSERT INTO it_dev_task_create (task_id, title, description, attachment, url, assigned_by, assigned_to, reporter, task_type, status, type, modul, sub_modul, sub_sub_module, next_sub_module, created_on)
                              VALUES ('$task_id', '$title', '$description', '$insertedFiles', '$url', '$reqby', '0', '0', '$reqty', '5', '1', '$module', '$sub_module', '$s_sub_module', '$ss_sub_module', '$created_on')";
                $sqlqry = mysqli_query($con, $insertqry);
                $last_id = mysqli_insert_id($con);

                if (!$sqlqry) {
                    throw new Exception("Error inserting into it_dev_task_create: " . mysqli_error($con));
                }

                // Insert into it_dev_complain_details
                $query2 = "INSERT INTO it_dev_complain_details (task_id, flow_id, action, round, responsible_person, created_by, created_on, status) 
                           VALUES ('$last_id', '1', '0', '0', '0', '$reqby', '$created_on', '1')";
                $result2 = mysqli_query($con, $query2);

                if (!$result2) {
                    throw new Exception("Error inserting into it_dev_complain_details: " . mysqli_error($con));
                }

                // Insert into it_dev_complain_message
                $query3 = "INSERT INTO `it_dev_complain_message`(`task_id`, `flow_id`, `action`, `round`, `message`, `messgae_by`, `attachment`, `created_on`, `target_start`, `target_end`, `consumption_start`, `consumption_end`, `total_duration`, `total_consume_duration`, `status`, `ip_addrs`) VALUES ('$last_id', '1', '0', '0', '$description', '$reqby', '$insertedFiles', '$created_on','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','0000-00-00 00:00:00','','', '0', '$ip_addrs')";

                $result3 = mysqli_query($con, $query3);

                if (!$result3) {
                    throw new Exception("Error inserting into it_dev_complain_message: " . mysqli_error($con));
                }

                // Commit transaction
                mysqli_commit($con);
                // Notification and redirect
                $created_on = date('Y-m-d H:i:s');
                $page_url = "it_development/erp_complain/all_complain.php";
                $menuid = getMenuById($con, $page_url);
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $eqcr = "SELECT fullname FROM mstr_emp WHERE id = " . $_SESSION['ERP_SESS_ID'];
                $efqcr = mysqli_query($con, $eqcr);
                $egqcr = mysqli_fetch_object($efqcr);
                $created_by = $egqcr->fullname;
                $reciever = "74,545,579,809";
                $qry = mysqli_query($con, "SELECT task_id,task_type,created_on,modul,sub_modul,sub_sub_module FROM it_dev_task_create WHERE id = $last_id");
                $qry1 = mysqli_fetch_object($qry);
                $req_no = $qry1->task_id;

                switch ($qry1->task_type) {
                 case '1':
                     $taskType = "New";
                     break;
                 case '2':
                     $taskType = "Modification";
                     break;
                 case '3':
                     $taskType = "Rectification";
                     break;
                 case '4':
                     $taskType = "Complain";
                     break;
                 case '5':
                     $taskType = "Issue";
                     break;
                 case '6':
                     $taskType = "Improvement";
                     break;
                 default:
                     $taskType = "Unknown"; // Optional: handle unexpected values
                }

                $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$qry1->modul'");
                $ftchmod = mysqli_fetch_object($getmod);
                $module = $ftchmod->menu_nme;

                $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$qry1->sub_modul'");
                $ftchsubmod = mysqli_fetch_object($getsubmod);
                $submodule =  $ftchsubmod->menu_nme;

                $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$qry1->sub_sub_module'");
                $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
                $subsubmodule =  $ftchsubsubmod->menu_nme;

                $create = date('d-m-Y H:i:s A', strtotime($qry1->created_on));
                
                /*
                $telegram_msg .= "Request No.: <b>".$req_no."</b>\r\n";
                $telegram_msg .= "Complain Type: <b>".$taskType."</b> \r\n";
                $telegram_msg .= "Raised By: <b>".$created_by."</b> \r\n";
                $telegram_msg .= "Raised Date & Time: <b>".$create."</b> \r\n";
                $telegram_msg .= "Module: <b>".$module."</b> \r\n";
                $telegram_msg .= "Sub Module: <b>".$submodule."</b> \r\n";
                if($s_sub_module){
                $telegram_msg .= "Sub Sub Module: <b>".$subsubmodule."</b> \r\n";
                } 
                $telegram_msg .= "Status: <b>".Raised."</b> \r\n";
                $telegram_msg .= "Pending With: <b>".Coordinator."</b> \r\n";
                //$telegram_msg .= "[Kindly Login to ERP For More Details.]";
                $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                sendTelegram($telegram_msg);
                */
                
                // echo json_encode($data);
                // exit();

                $notificationmsg = "A new complain with request no. $req_no is created by $created_by and is waiting for action on your side.";
                saveNotice($con, $last_id, "ERP Complains", '', "it_development/erp_complain/not_assign_complain.php?id=$last_id&menuid=$menuid", '', $notificationmsg, $reciever, $sessionid, $created_on);
                $result['status'] = "200";
                $result['message'] = "Data Submited Successfully"; 
            } catch (Exception $e) {
                // Rollback transaction on error
                mysqli_rollback($con);
                $errormsg = "Failed to execute queries: " . $e->getMessage();
                $result['status'] = "201";
                $result['message'] = $errormsg; 
            }
            $result['status'] = "200";
            $result['message'] = "Data Submited Successfully"; 
}
        else{
        $result['status'] = "401";
        $result['message'] = "Post data not fetched.";    
        }
    }
    else{
        // http_response_code(401);
        $result['status'] = "402";
        $result['message'] = "Credential mis Matched.";    
    }
   }else{
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    }
 echo json_encode($result);
   ?>