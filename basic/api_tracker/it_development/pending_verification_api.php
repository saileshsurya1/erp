<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    $comp_response=array();
    $user_id = $data->user_id;
    $auth = $data->auth;
    $complain_typev = $data->complain_type;
    $complain_type = isset($complain_typev) ? $complain_typev : 'coordinator';

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        $assetID = ["74", "545", "579", "809"];
          if ($complain_type == 'user') {
                   $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by,d.action as action_type FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='12' AND x.assigned_by=$user_id";

             }else if (in_array($user_id, $assetID)) {
                   $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by,d.action as action_type FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='10'"; 

             }
            //  echo $res;
            //  exit();
            $resexe = mysqli_query($con,$res);
          $i=0;
          $idsChk=[];
          while($fetch=mysqli_fetch_object($resexe))
              {
                  $i++;
                   $id = $fetch->xid;
                   if(!in_array($id,$idsChk)){
                    //reqby....
                    $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_by = y.id");
                    $fetch_name = mysqli_fetch_object($query1);
                    $req_by = $fetch_name->fullname;
                    $req_by_id = $fetch_name->assigned_by; // New Added
                    $action_type = $fetch->action_type; // New Added


                    //developer....
                    if($fetch->assigned_to != 0){
                    $query2 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_to = y.id");
                    $fetch_name2 = mysqli_fetch_object($query2);
                    $developer = $fetch_name2->fullname;
                      }else{
                        $developer = '';
                      }

                    //repoter.....
                    if($fetch->reporter != 0){
                    $query3 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.reporter = y.id");
                    $fetch_name3 = mysqli_fetch_object($query3);
                    $reporter = $fetch_name3->fullname;
                    }else{
                    $reporter = '';
                    }
                    //Coordinator....
                       $qry = mysqli_query($con, "SELECT x.task_id, x.messgae_by, x.status as xstatus, x.action, y.id, y.fullname FROM it_dev_complain_message x, mstr_emp y 
                           WHERE task_id = $id AND x.messgae_by = y.id 
                           ORDER BY x.id DESC");
                        $action = [1, 2, 3, 4, 5, 6, 9, 10, 11];
                        $coordinator = '';
                        while ($qry1 = mysqli_fetch_object($qry)) {
                            if (in_array($qry1->action, $action)) {
                                $coordinator = $qry1->fullname;
                                break;
                            }
                        }
                 //created date
                $create = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                //Assign dt and solve dt...
                if($fetch->exp_start_date != 0000-00-00 && $fetch->start_date == NULL){
                $fdate = date('d-m-Y H:i:s', strtotime($fetch->exp_start_date));
                $tdate = '';
                }else if($fetch->exp_start_date == NULL && $fetch->start_date == NULL){
                $fdate = '';
                $tdate = '';
                }else{
                $fdate = date('d-m-Y H:i:s', strtotime($fetch->exp_start_date));
                $tdate = date('d-m-Y H:i:s', strtotime($fetch->start_date));
                }
                //Dev assign or not...
                if($fetch->assigned_to == 0){
                    $dev_assign = "NO";
                }else{
                    $dev_assign ="YES";
                }
                 //Task type.....
                 switch ($fetch->task_type) {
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
              
            //Fetching developer review...
            $drevw = mysqli_query($con,"SELECT * FROM `it_dev_complain_message` WHERE `task_id` = '$id' AND `messgae_by` NOT IN (74,545,579,809) AND `review` != 0 ORDER BY `id` DESC");

                $drevwrs = mysqli_fetch_object($drevw);
                     switch ($drevwrs->review) {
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

            //Fetching coordinator review...
            $crevw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_complain_message WHERE task_id = '$id' AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

                $crevwrs = mysqli_fetch_object($crevw);
                if($crevwrs->task_id >=250){
                     switch ($crevwrs->review) {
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
                 }else{
                    $crevw1 = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_complain_message WHERE task_id = '$id' ");

                         while ($crevw1rs = mysqli_fetch_object($crevw1)) {
                              $msg_by = $crevw1rs->messgae_by;
                             // if (in_array($msg_by, [74, 545, 579, 809])) {
                            $co_or = array("74","545","579","809");
                            if (in_array($msg_by, $co_or)) {
                                 switch ($crevw1rs->status) {
                                     case '6':
                                         $co_revw = "Issue";
                                         break;
                                     case '0':
                                         $co_revw = '';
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
                                         $co_revw = ($crevw1rs->action == '2') ? "User Issue" : "No Issue";
                                         break;
                                 }
                             }
                         }
                    }

            //Fetching Menu Name....
            $getmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->modul'");
            $ftchmod = mysqli_fetch_object($getmod);
            $module = $ftchmod->menu_nme;
            
            //Fetching SubMenu Name....
            $getsubsubmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->sub_modul'");
            $ftchsubmod = mysqli_fetch_object($getsubsubmod);
            $submodule =  $ftchsubmod->menu_nme;
            
            //Fetching assign to fullname
            $name=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_to");
            $fullname = mysqli_fetch_object($name);
            
            //Fetching assigned by fullname...
            $name1=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_by");
            $fullname1 = mysqli_fetch_object($name1);
             
            //Fetching status,data,style and stage color.
            $stat = $fetch->xstatus;
            $status = '';
            $data = '';
            $st_style = '';
            $stg_cl = '';

            switch ($stat) {
    case 1:
        $status = 'Completed';
        $data = '';
        break;

    case 2:
        $status = 'INPROGRESS';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 5:
        $status = 'PENDING';
        $data = 'Pending With Coordinator';
        break;

    case 6:
        $status = 'ISSUE';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 7:
        $status = 'Requirement';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 8:
        $status = 'Modification';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 9:
        $status = 'Improvement';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 10:
        $status = 'Solved';
        $data = 'Pending With ' . $coordinator;
        break;

    case 11:
        $status = 'No Issue';
        $data = '';
        break;

    case 12:
        $status = 'User Pend';
        $data = 'Pending With ' . $fullname1->fullname;
        break;

    case 13:
        $status = 'Recheck';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    default:
        $status = 'Unknown';
        $data = 'Status Unknown';
        break;
}

            $action_edit_all = ''; // Initialize the variable
            $action_html_all = '';
            //Approval status.... 
            $app_status = $fetch->status;
            //$sessionid = $_SESSION['ERP_SESS_ID'];

        if ($fetch->xstatus == 10) { 
           $action_html_all = 'Action with dev review';
        }

        if ($fetch->xstatus == 12) { 
           $action_html_all = 'Action';
        }
              $action_view_all = 'View';

                    $result2['sl_no.']=$i;
                    $result2['buttonid']=$id;
                    $result2['taskid']=$fetch->xtaskId;
                    $result2['reqby']=$req_by;
                    $result2['reqby_id'] = $req_by_id; // New Added
                    $result2['action_type'] = $action_type; // New Added
                    $result2['reqdt']=$create;
                    $result2['userrequire']=$taskType;
                    $result2['de_rvw']=$de_revw;
                    $result2['co_rvw']=$co_revw;
                    $result2['module']=$module;
                    $result2['submodule']=$submodule;
                    $result2['developer']=$developer;
                    $result2['lead']=$reporter;
                    $result2['coordinator']=$coordinator;
                    $result2['dev_assign']=$dev_assign;
                    $result2['assgn_dt']=$fdate;
                    $result2['solve_dt']=$tdate;
                    $result2['status_all']=$status;
                    $result2['data_all']=$data;
                    $result2['action_view_all']=$action_view_all;
                    $result2['action_all']=$action_html_all;
                    array_push($comp_response,$result2);
                    
                    array_push($idsChk,$id);
                   }
                    
              }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $comp_response;
        //$result['query'] = $sql;

    }else{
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