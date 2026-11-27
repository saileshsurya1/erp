<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->data_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->data_id; 
    $response=array();
    $response2=array();
  
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
       $ftchdtls = mysqli_query($con, "SELECT * FROM `it_dev_task_create` WHERE `id`=".$id );
       $ftchdtlsrs = mysqli_fetch_object($ftchdtls);
       $status = $ftchdtlsrs->status;

       $resultrs['req_no']= $ftchdtlsrs->task_id;
       
       //Request by name....
       $qryreqby = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$ftchdtlsrs->assigned_by");
                     $qryreqbyrs = mysqli_fetch_object($qryreqby);
       $resultrs['req_by']= $qryreqbyrs->fullname;
       $resultrs['req_dt']= date('d-m-Y H:i:s', strtotime($ftchdtlsrs->created_on));
        
       //Fetching task type....
       switch ($ftchdtlsrs->task_type) {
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
        $resultrs['req_typ']= $taskType;
        //Co-ordinator review details...
         $co_revw = "";
         $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action, review FROM it_dev_complain_message WHERE task_id = $ftchdtlsrs->id AND messgae_by IN (74, 545, 579, 809) AND status IN (6, 7, 8, 9, 11, 12) ORDER BY id DESC");

         $revw1 = mysqli_fetch_object($revw);

         if ($revw1 && $revw1->task_id > 250) {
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
                     $co_revw = "";
             }
         } else {
             $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_complain_message WHERE task_id = $ftchdtlsrs->id");

             while ($revw1 = mysqli_fetch_object($revw)) {
                 $msg_by = $revw1->messgae_by;
                 $co_or = array("74", "545", "579", "809");

                 if (in_array($msg_by, $co_or)) {
                     switch ($revw1->status) {
                         case '6':
                             $co_revw = "Issue";
                             break;
                         case '7':
                             $co_revw = "Requirement";
                             break;
                         case '8':
                             $co_revw = "Modification";
                             break;
                         case '9':
                             $co_revw = "Improvement";
                             break;
                         case '11':
                             $co_revw = ($revw1->action == '2') ? "User Issue" : "No Issue";
                             break;
                         default:
                             $co_revw = "";
                     }
                     break;
                 }
             }
         }
        $resultrs['coordnt_review']= $co_revw;
        
        //Developer review.....
        $revw1 = mysqli_query($con,"SELECT * FROM `it_dev_complain_message` WHERE `task_id` = $ftchdtlsrs->id AND `messgae_by` NOT IN (74,545,579,809) AND `review` != 0 ORDER BY `id` DESC");
                     
               $revw2 = mysqli_fetch_object($revw1);
                    switch ($revw2->review) {
                       case 1:
                           $de_revw = "No Issue";
                           break;
                       case 2:
                           $de_revw = "User Issue";
                           break;
                       case 3:
                           $de_revw = "Issue";
                           break;
                       case 4:
                           $de_revw = "Requirement";
                           break;
                       case 5:
                           $de_revw = "Modification";
                           break;
                       case 6:
                           $de_revw = "Improvement";
                           break;
                       default:
                           $de_revw = " ";
                    }
        $resultrs['dev_review']= $de_revw;
        
        //Fetch module name.....
        
        $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->modul'");
        if(mysqli_num_rows($getmod)>0){
            $module_id =  $ftchdtlsrs->modul; 
            $resultrs['module_id']= $module_id;
        }else{
            $resultrs['module_id']= "";
        }
        $ftchmod = mysqli_fetch_object($getmod);
        $module =  $ftchmod->menu_nme; 
        $resultrs['module']= $module;
        
        //Fetch submodule...
        $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->sub_modul'");
        if(mysqli_num_rows($getsubmod)>0){
            $sub_modul_id =  $ftchdtlsrs->sub_modul; 
            $resultrs['sub_modul_id']= $sub_modul_id;
        }else{
            $resultrs['sub_modul_id']= "";
        }
        $ftchsubmod = mysqli_fetch_object($getsubmod);
        $submodule =  $ftchsubmod->menu_nme; 
        $resultrs['submodule']= $submodule;
        
        //Fetch submodule....
        $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->sub_sub_module'");
        if(mysqli_num_rows($getsubsubmod)>0){
            $sub_sub_module_id =  $ftchdtlsrs->sub_sub_module;
            $resultrs['sub_sub_module_id']= $sub_sub_module_id;
        }else{
            $resultrs['sub_sub_module_id']= "";
        }
        $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
        $resultrs['subsubmodule']= $ftchsubsubmod->menu_nme;
        
        //Fetch nextsubmodule....
        $getnxtsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->next_sub_module'");
        if(mysqli_num_rows($getnxtsubmod)>0){
            $next_sub_module_id =  $ftchdtlsrs->next_sub_module;
            $resultrs['next_sub_module_id']= $next_sub_module_id;
        }else{
            $resultrs['next_sub_module_id']= "";
        }
        $getnxtsubmodrs = mysqli_fetch_object($getnxtsubmod);
        $resultrs['nxt_submodule']= $getnxtsubmodrs->menu_nme;
        
        //Fetch title...
         $resultrs['title']= $ftchdtlsrs->title;
        
        //Fetch description...
        $resultrs['description']= $ftchdtlsrs->description;
        
        //Fetch developer...
            if($ftchdtlsrs->assigned_to != 0){
            $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$ftchdtlsrs->id' AND x.assigned_to = y.id");
            $fetch_name = mysqli_fetch_object($query1);
            $developer = $fetch_name->fullname;
          }else{
            $developer = '';
          }
        $resultrs['developer']= $developer;
        
        //Fetch Lead...
         if($ftchdtlsrs->reporter != 0){
         $ftchlead = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$ftchdtlsrs->id' AND x.reporter = y.id");
         $ftchleadrs = mysqli_fetch_object($ftchlead);
         $reporter = $ftchleadrs->fullname;
         }else{
         $reporter = '';
         } 
        $resultrs['lead']= $reporter;
        
        //Coordinator Name...
        $coordfetch = mysqli_query($con, "SELECT x.task_id, x.messgae_by, x.status as xstatus, x.action, y.id, y.fullname 
                 FROM it_dev_complain_message x, mstr_emp y 
                 WHERE task_id = '$ftchdtlsrs->id' AND x.messgae_by = y.id 
                 ORDER BY x.id DESC");

                 $action = [1, 2, 3, 4, 5, 6, 9, 10, 11];
                 $coordinator = '';

                 while ($coordfetchrs = mysqli_fetch_object($coordfetch)) {
                   if (in_array($coordfetchrs->action, $action)) {
                       $coordinator = $coordfetchrs->fullname;
                       break;
                   }
                 }
        $resultrs['coordinator']= $coordinator;
        
        //Responsible person...
            $resperson = mysqli_query($con, "SELECT x.*,x.responsible_person,y.fullname FROM it_dev_complain_details x, mstr_emp y WHERE x.task_id = '$ftchdtlsrs->id' AND x.responsible_person != 0 AND x.responsible_person = y.id");

            $respersonrs = mysqli_fetch_object($resperson);
        $resultrs['responsibleperson']= $respersonrs->fullname;
        
        //assign to developer...
         if($ftchdtlsrs->status == '5'){
              $assigntodev = "No";
             }else if($ftchdtlsrstch->status == '11'){
              $assigntodev = "Not Required";
             }else{
              $assigntodev = "Yes";
             }
        $resultrs['assigntodev']= $assigntodev;
        
        //assign start date....
        if($ftchdtlsrs->exp_start_date != 0000-00-00){
           $assignstdt = date('d-m-Y H:i:s', strtotime($ftchdtlsrs->exp_start_date));
         }else{
           $assignstdt = '' ;
         }
        $resultrs['assignstrtdt']= $assignstdt;
        
        //assign end date...
        if($ftchdtlsrs->exp_end_date != 0000-00-00){
           $assignenddt = date('d-m-Y H:i:s', strtotime($ftchdtlsrs->exp_end_date));
         }else{
           $assignenddt = '' ;
         }
        $resultrs['assignenddt']= $assignenddt;
        
        //Star date.....    
         if($ftchdtlsrs->start_date != 0000-00-00){
           $startdate = date('d-m-Y H:i:s', strtotime($ftchdtlsrs->start_date));
         }else{
         echo $startdate = '' ;
         }
        $resultrs['startdate']= $startdate;
        
        //Status...
             $stat = $ftchdtlsrs->status;
             $statusLabels = [
                 1  => ['label' => 'Completed', 'color' => 'blue'],
                 2  => ['label' => 'Reassign', 'color' => 'green'],
                 6  => ['label' => 'Issue', 'color' => 'lightblue'],
                 7  => ['label' => 'Requirement', 'color' => 'lightblue'],
                 8  => ['label' => 'Modification', 'color' => 'lightblue'],
                 9  => ['label' => 'Improvement', 'color' => 'lightblue'],
                 10 => ['label' => 'Solved', 'color' => 'green'],
                 11 => ['label' => 'No Issue', 'color' => 'green'],
                 12 => ['label' => 'User Pending', 'color' => 'orange'],
                 13 => ['label' => 'Recheck', 'color' => 'darkred']
             ];

             $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : 'Pending Complain';
             $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : 'red';

        $resultrs['status']= $status;
        
        //URL....
        $resultrs['url']= $ftchdtlsrs->url;
        
        //Attachment....
        $resultrs['attach']= $ftchdtlsrs->attachment;

        array_push($response,$resultrs);
        
        //Action trails.......
        
        $query_action = mysqli_query($con,"SELECT x.*,x.attachment as xattach,z.*,z.message,z.messgae_by,z.status as zstatus,z.attachment as zattach,z.ip_addrs,z.created_on as zcreate FROM it_dev_task_create x,it_dev_complain_message z WHERE x.id = '$id' AND x.id = z.task_id ORDER BY z.id DESC");
            $i=1;
            while($fatchaction=mysqli_fetch_object($query_action)){
                $resultrs1['slno']=$i;
                //status....
                $stat1 = $fatchaction->status;
                   $statusLabelss = [
                       1  => ['label' => 'Completed', 'color' => 'blue'],
                       2  => ['label' => 'Reassign', 'color' => 'green'],
                       6  => ['label' => 'Issue', 'color' => 'lightblue'],
                       7  => ['label' => 'Requirement', 'color' => 'lightblue'],
                       8  => ['label' => 'Modification', 'color' => 'lightblue'],
                       9  => ['label' => 'Improvement', 'color' => 'lightblue'],
                       10 => ['label' => 'Solved', 'color' => 'green'],
                       11 => ['label' => 'No Issue', 'color' => 'green'],
                       12 => ['label' => 'Approved', 'color' => 'orange'],
                       13 => ['label' => 'Recheck', 'color' => 'darkred']
                   ];
                  $status = isset($statusLabelss[$stat1]) ? $statusLabelss[$stat1]['label'] : 'Raiser';
                  $color = isset($statusLabelss[$stat1]) ? $statusLabelss[$stat1]['color'] : 'red';
                  $resultrs1['action_status']=$status;
                                    
                 //Message by....
                   $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatchaction->messgae_by'");

                   $empdtlsm = mysqli_fetch_object($empdetailsm); 
                   $resultrs1['msgby']=$empdtlsm->fullname;
                   $resultrs1['dateandtime'] = date('d-m-Y H:i:s', strtotime($fatchaction->zcreate));
                   $resultrs1['message'] = $fatchaction->message;
                   $resultrs1['attachment2'] =$fatchaction->attachment;
                   
                   if($fatchaction->target_start!='0000-00-00 00:00:00') { 
                      $resultrs1['assignconsumptnstrt'] = date('d-m-Y H:i:s', strtotime($fatchaction->target_start)); 
                      $resultrs1['assignconsumptnend'] = date('d-m-Y H:i:s', strtotime($fatchaction->target_end));
                      $resultrs1['ttl_duration'] = $fatchaction->total_duration; 
                     } else if($fatchaction->consumption_start!='0000-00-00 00:00:00') {
                        $resultrs1['assignconsumptnstrt'] = date('d-m-Y H:i:s', strtotime($fatchaction->consumption_start)); 
                        $resultrs1['assignconsumptnend'] = date('d-m-Y H:i:s', strtotime($fatchaction->consumption_end)); 
                        $resultrs1['ttl_duration'] = $fatchaction->total_consume_duration;
                     } else{ 
                        $resultrs1['assignconsumptnstrt'] = ''; 
                        $resultrs1['assignconsumptnend'] = ''; 
                        $resultrs1['ttl_duration'] = '';
                       } 
                        $resultrs1['ipaddress'] = $fatchaction->ip_addrs;
                $i++; 
           array_push($response2,$resultrs1);
            }
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['view_details'] = $response;
        $result['actiontrail_details'] = $response2;
      
        //$result['query'] = $mtrqry;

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