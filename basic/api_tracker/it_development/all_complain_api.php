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
    $complain_type = isset($complain_typev) ? $complain_typev : 'all'; // Default to 'all' if not set
    $response=array();
    $response1=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
          if ($complain_type == 'pending') {
                 $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status ='2' OR x.status ='13') ORDER BY x.id DESC";

             } elseif ($complain_type == 'solve') {
                  $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 and x.status ='10' ORDER BY x.id DESC";

             }elseif ($complain_type == 'noissue') {
                  $res= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 and x.status ='11' ORDER BY x.id DESC";
             }else{
                $res="SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by,d.status as dstatus FROM it_dev_task_create as x  LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 ORDER BY x.id DESC";
            }
            $ueryexecute = mysqli_query($con,$res);
          $i=1;
          $xtaskId = [];
          while($fetch=mysqli_fetch_object($ueryexecute))
              {
                  
                   $id = $fetch->xid;
                    $query1 = mysqli_query($con, "SELECT y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_by = y.id");
                    $fetch_namee = mysqli_fetch_object($query1);
                    $req_by = $fetch_namee->fullname;

                    if($fetch->assigned_to != 0){
                    $query2 = mysqli_query($con, "SELECT y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_to = y.id");
                    $fetch_name2 = mysqli_fetch_object($query2);
                    $developer = $fetch_name2->fullname;
                      }else{
                        $developer = '';
                      }

                    if($fetch->reporter != 0){
                    $query3 = mysqli_query($con, "SELECT y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.reporter = y.id");
                    $fetch_name3 = mysqli_fetch_object($query3);
                    $reporter = $fetch_name3->fullname;
                    }else{
                    $reporter = '';
                    }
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
                 //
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
            if($fetch->modul){
            $getmod = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE status='1' AND id = '$fetch->modul'");
            $ftchmod = mysqli_fetch_object($getmod);
            $module = $ftchmod->menu_nme;
            }else{
                $module = '';
            }
            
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
        $st_style = '--bg-clr: #1877F2;--font-clr-white-rglr:#00008B;--width100';
        $stg_cl = 'color:#00008B';
        break;

    case 2:
        $status = 'INPROGRESS';
        $data = 'Pending With ' . $fullname->fullname;
        break;

    case 5:
        $status = 'PENDING';
        $data = 'Pending With Coordinator';
        $st_style = '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
        $stg_cl = 'color:#e3052e';
        break;

    case 6:
        $status = 'ISSUE';
        $data = 'Pending With ' . $fullname->fullname;
        $st_style = '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        $stg_cl = 'color:#696cff';
        break;

    case 7:
        $status = 'Requirement';
        $data = 'Pending With ' . $fullname->fullname;
        $st_style = '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        $stg_cl = 'color:#696cff';
        break;

    case 8:
        $status = 'Modification';
        $data = 'Pending With ' . $fullname->fullname;
        $st_style = '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        $stg_cl = 'color:#696cff';
        break;

    case 9:
        $status = 'Improvement';
        $data = 'Pending With ' . $fullname->fullname;
        $st_style = '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        $stg_cl = 'color:#696cff';
        break;

    case 10:
        $status = 'Solved';
        $data = 'Pending With ' . $coordinator;
        $st_style = '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
        $stg_cl = 'color:#419f0f';
        break;

    case 11:
        $status = 'No Issue';
        $data = '';
        $st_style = '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
        $stg_cl = 'color:#419f0f';
        break;

    case 12:
        $status = 'User Pend';
        $data = 'Pending With ' . $fullname1->fullname;
        $st_style = '--bg-clr: #FFD580;--font-clr-white-rglr:#FFA500;--width100';
        $stg_cl = 'color:#FFA500';
        break;

    case 13:
        $status = 'Recheck';
        $data = 'Pending With ' . $fullname->fullname;
        $st_style = '--bg-clr: #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
        $stg_cl = 'color:#b12b4a';
        break;

    default:
        $status = 'Unknown';
        $data = 'Status Unknown';
        $st_style = '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
        $stg_cl = 'color:#696cff';
        break;
}

            $action_edit_all = ''; // Initialize the variable
            $action_html_all = '';
            //Approval status.... 
            $app_status = $fetch->status;
            //$sessionid = $_SESSION['ERP_SESS_ID'];

        if($fetch->xstatus == 5 && $fetch->assigned_by == $user_id){
            $action_edit_all = 'Edit(with edit_view_id)';
        }
        
                    $action_html_all = 'View(with edit_view_id)';
                    $result2['sl_no.']=$i;
                    $result2['taskid']=$fetch->xtaskId;
                    $result2['reqby']=$req_by;
                    $result2['userrequire']=$taskType;
                    $result2['create_dt']=$create;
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
                    $result2['action_html_all']=$action_html_all;
                    $result2['action_edit_all']=$action_edit_all;
                    $result2['user_id']=$user_id;
                    $result2['edit_view_id']=$id;
                    
                    if(!in_array($fetch->xtaskId, $xtaskId)){
                        $i++;
                        $xtaskId[] = $fetch->xtaskId;
                        array_push($response,$result2);
                    }
                    // array_push($response,$result2);

              }
                    $result['status'] = "200";
                    $result['message'] = "Credential Matched.";
                    $result['data_details'] = $response;
                    
        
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