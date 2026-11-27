<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$tab_listdata = $_POST['tab_listdata'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['tab_listdata'] = $tab_listdata;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

  if ($pageName == "not_assign") { 
    if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        if($fetch->start_date == ''){
            $fromdt = $fetch->exp_start_date;
            $todt = $fetch->exp_end_date;

            $fdateTimeParts = explode(' ', $fromdt);
            $fdateParts = explode('-', $fdateTimeParts[0]); 
            $reversedDate = array_reverse($fdateParts);
            $ftimeParts = explode(':', $fdateTimeParts[1]);
            $fromdate = $reversedDate[0] . '-' . $reversedDate[1] . '-' . $reversedDate[2] . '/' . $ftimeParts[0] . ':' . $ftimeParts[1] . ':' . $ftimeParts[2];

            $tdateTimeParts = explode(' ', $todt);
            $tdateParts = explode('-', $tdateTimeParts[0]); 
            $reversedtDate = array_reverse($tdateParts);
            $ttimeParts = explode(':', $tdateTimeParts[1]);
            $todate = $reversedtDate[0] . '-' . $reversedtDate[1] . '-' . $reversedtDate[2] . '/' . $ttimeParts[0] . ':' . $ttimeParts[1] . ':' . $ttimeParts[2];
        }else{
            $fromdt = $fetch->start_date;
            $todt = $fetch->end_date;

            $fdateTimeParts = explode(' ', $fromdt);
            $fdateParts = explode('-', $fdateTimeParts[0]); 
            $reversedDate = array_reverse($fdateParts);
            $ftimeParts = explode(':', $fdateTimeParts[1]);
            $fromdate = $reversedDate[0] . '-' . $reversedDate[1] . '-' . $reversedDate[2] . '/' . $ftimeParts[0] . ':' . $ftimeParts[1] . ':' . $ftimeParts[2];

            $tdateTimeParts = explode(' ', $todt);
            $tdateParts = explode('-', $tdateTimeParts[0]); 
            $reversedtDate = array_reverse($tdateParts);
            $ttimeParts = explode(':', $tdateTimeParts[1]);
            $todate = $reversedtDate[0] . '-' . $reversedtDate[1] . '-' . $reversedtDate[2] . '/' . $ttimeParts[0] . ':' . $ttimeParts[1] . ':' . $ttimeParts[2];
        }

        $id = $fetch->xid;
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_by = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $req_by = $fetch_name->fullname;


        $id = $fetch->xid;
        if($fetch->assigned_to != 0){
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_to = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $developer = $fetch_name->fullname;
      }else{
        $developer = '';
      }

        $qry = mysqli_query($con, "SELECT x.task_id, x.messgae_by, x.status as xstatus, x.action, y.id, y.fullname 
                           FROM it_dev_complain_message x, mstr_emp y 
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

        $id = $fetch->xid;
        if($fetch->reporter != 0){
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.reporter = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $reporter = $fetch_name->fullname;
        }else{
        $reporter = '';
        }
       
        $create = date('d-m-Y H:i:s', strtotime($fetch->created_on));
       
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

      if($fetch->assigned_to == 0){
            $dev_assign = "NO";
        }else{
            $dev_assign ="YES";
        }

        if($fetch->task_type == '1') {
            $taskType = "New";
        } elseif ($fetch->task_type == '2') {
            $taskType = "Modification";
        } elseif ($fetch->task_type == '3') {
            $taskType = "Rectification";
        }
        elseif ($fetch->task_type == '4') {
            $taskType = "Complain";
        }
        elseif ($fetch->task_type == '5') {
            $taskType = "Issue";
        }
        elseif ($fetch->task_type == '6') {
            $taskType = "Improvement";
        }


    $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_complain_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

            $revw1 = mysqli_fetch_object($revw);
            if($revw1->task_id >= 250){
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
             }else{
                $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_complain_message WHERE task_id = $fetch->xid ");

                     while ($revw1 = mysqli_fetch_object($revw)) {
                          $msg_by = $revw1->messgae_by;
                         // if (in_array($msg_by, [74, 545, 579, 809])) {
                        $co_or = array("74","545","579","809");
                        if (in_array($msg_by, $co_or)) {
                             switch ($revw1->status) {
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
                                     $co_revw = ($revw1->action == '2') ? "User Issue" : "No Issue";
                                     break;
                             }
                         }
                     }
                }

        $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->modul'");
        $ftchmod = mysqli_fetch_object($getmod);
        $module = $ftchmod->menu_nme;

        $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->sub_modul'");
        $ftchsubmod = mysqli_fetch_object($getsubsubmod);
        $submodule =  $ftchsubmod->menu_nme;

        $name=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_to");
        $fullname = mysqli_fetch_object($name);

        $name1=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_by");
        $fullname1 = mysqli_fetch_object($name1);

        $stat = $fetch->xstatus;
        if($stat == 5){
            $status = 'PENDING';
            $data = 'Pending With Coordinator';
        }
        if($stat == 2){
            $status = 'INPROGRESS';
            $data = ' Pending With' .$fullname->fullname;        
        }
        if($stat == 6){
            $status = 'ISSUE';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 7){
            $status = 'Requirement';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 8){
            $status = 'Modification';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 9){
            $status = 'Improvement';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 10){
            $status = 'Solved';
            $data = ' Pending With' .$coordinator;
        }
        if($stat == 11){
            $status = 'No Issue';
            $data = '';
        }
        if($stat == 1){
            $status = 'Completed';
            $data = '';
        }
        if($stat == 12){
            $status = 'User Pend';
            $data = ' Pending With' .$fullname1->fullname;
        }
        if($stat == 13){
            $status = 'Recheck';
            $data = ' Pending With' .$fullname->fullname;
        }
        $st_style = '';

            switch ($stat) {
                case '5':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '7':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '8':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '9':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '10':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '11':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:  #1877F2;--font-clr-white-rglr:#00008B;--width100';
                    break;
                case '12':
                    $st_style .= '--bg-clr:  #FFD580;--font-clr-white-rglr:#FFA500;--width100';
                    break;
                case '13':
                    $st_style .= '--bg-clr:  #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($stat) {
                case '5':
                    $stg_cl .= 'color:#e3052e';
                    break;
                case '6':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '7':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '8':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '9':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '10':
                    $stg_cl .= 'color:#419f0f';
                    break;
                case '11':
                    $stg_cl .= 'color:#419f0f';
                    break;
                case '1':
                    $stg_cl .= 'color:#00008B';
                    break;
                case '12':
                    $stg_cl .= 'color:#FFA500';
                    break;
                case '13':
                    $stg_cl .= 'color:#b12b4a';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }


        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        $app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        
        $action_html_all = '<button type="button" id='.$fetch->xid.' rechk= "0" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
        $action_view_all = '<a href="../../basic/it_development/erp_complain/complain_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
        $action_edit_all = '<button type="button" id='.$fetch->xid.' st_dt='.$fromdate.' en_dt='.$todate.' class="btn btn-info btn-xs mb-1" data-toggle="modal" onClick="edit_date(this)" data-target="#editModal"><i class="fa-regular fa-pen-to-square"></i> Edit</button>';

       if($fetch->xstatus==5){
            $action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this.id)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
            $action_view_all = '<a href="../../basic/it_development/erp_complain/complain_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
            $action_edit_all = '';
        }

        
        $arr_asset_all[] = array(
            "req_no" => $fetch->xtaskId,
            "req_by" => $req_by,  
            "req_dt" => $create,  
            "req_ty" => '<b>' .$taskType . '</b>', 
            "de_revw" => '<b>' .$de_revw . '</b>', 
            "co_revw" => '<b>' .$co_revw . '</b>', 
            "module" => $module,  
            "submodule" => $submodule,  
            "developer" => $developer,
            "lead" => $reporter,
            "coordinator" => $coordinator,  
            "dev_assign" =>  '<center>'.$dev_assign . '</center>',
            "assgn_dt" => '<b>'.$fdate.'</b>',
            "solve_dt" => '<span style="color: '.$clr.';"><b>'.$tdate.'</b></span>',
            "status_all" => '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" =>  $action_html_all,
            "action_view_all" =>  $action_view_all,
            "action_edit_all" =>  $action_edit_all,
        );

    }
}  
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . $value['req_no'] . '</td>
                <td>' . $value['req_by'] . '</td>
                <td>' . $value['req_dt'] . '</td>
                <td>' . $value['req_ty'] . '</td>
                <td>' . $value['de_revw'] . '</td>
                <td>' . $value['co_revw'] . '</td>
                <td>' . $value['module'] . '</td>
                <td>' . $value['submodule'] . '</td>
                <td>' . $value['developer'] . '</td>
                <td>' . $value['lead'] . '</td>
                <td>' . $value['coordinator'] . '</td>
                <td>' . $value['dev_assign'] . '</td>
                <td style="width:50px;">'.$value['assgn_dt'].'</td>
                <td style="width:50px;">'.$value['solve_dt'].'</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['data_all'].'</td>
                <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_view_all']. '&nbsp' .$value['action_edit_all'].'</td>
                </tr>';
            }
            $ke++;
        }

       if($sl==0){
            $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
          }
    }else{
          $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
        }
  }



  if ($pageName == "pending_verify") {
      if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        $id = $fetch->xid;
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_by = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $req_by = $fetch_name->fullname;


        $id = $fetch->xid;
        if($fetch->assigned_to != 0){
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.assigned_to = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $developer = $fetch_name->fullname;
      }else{
        $developer = '';
      }
        
       $qry = mysqli_query($con, "SELECT x.task_id, x.messgae_by, x.status as xstatus, x.action, y.id, y.fullname 
                           FROM it_dev_complain_message x, mstr_emp y 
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

        $id = $fetch->xid;
        if($fetch->reporter != 0){
        $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM it_dev_task_create x, mstr_emp y WHERE x.id = '$id' AND x.reporter = y.id");
        $fetch_name = mysqli_fetch_object($query1);
        $reporter = $fetch_name->fullname;
        }else{
        $reporter = '';
        }
        
        $create = date('d-m-Y H:i:s', strtotime($fetch->created_on));
        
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

        if($fetch->assigned_to == 0){
            $dev_assign = "NO";
        }else{
            $dev_assign ="YES";
        }

        if($fetch->task_type == '1') {
            $taskType = "New";
        } elseif ($fetch->task_type == '2') {
            $taskType = "Modification";
        } elseif ($fetch->task_type == '3') {
            $taskType = "Rectification";
        }
        elseif ($fetch->task_type == '4') {
            $taskType = "Complain";
        }
        elseif ($fetch->task_type == '5') {
            $taskType = "Issue";
        }
        elseif ($fetch->task_type == '6') {
            $taskType = "Improvement";
        }

        $revw1 = mysqli_query($con,"SELECT * FROM `it_dev_complain_message` WHERE `task_id` = $fetch->xid AND `messgae_by` NOT IN (74,545,579,809) AND `review` != 0 ORDER BY `id` DESC");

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


        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_complain_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

            $revw1 = mysqli_fetch_object($revw);
            if($revw1->task_id >= 250){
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
             }else{
                $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_complain_message WHERE task_id = $fetch->xid ");

                     while ($revw1 = mysqli_fetch_object($revw)) {
                          $msg_by = $revw1->messgae_by;
                         // if (in_array($msg_by, [74, 545, 579, 809])) {
                        $co_or = array("74","545","579","809");
                        if (in_array($msg_by, $co_or)) {
                             switch ($revw1->status) {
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
                                     $co_revw = ($revw1->action == '2') ? "User Issue" : "No Issue";
                                     break;
                             }
                         }
                     }
                }

        $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->modul'");
        $ftchmod = mysqli_fetch_object($getmod);
        $module = $ftchmod->menu_nme;

        $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->sub_modul'");
        $ftchsubmod = mysqli_fetch_object($getsubsubmod);
        $submodule =  $ftchsubmod->menu_nme;

        $name=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_to");
        $fullname = mysqli_fetch_object($name);

        $name1=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_by");
        $fullname1 = mysqli_fetch_object($name1);

        $stat = $fetch->xstatus;
        if($stat == 5){
            $status = 'PENDING';
            $data = 'Pending With Coordinator';
        }
        if($stat == 2){
            $status = 'INPROGRESS';
            $data = ' Pending With' .$fullname->fullname;        
        }
        if($stat == 6){
            $status = 'ISSUE';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 7){
            $status = 'Requirement';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 8){
            $status = 'Modification';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 9){
            $status = 'Improvement';
            $data = ' Pending With' .$fullname->fullname;
        }
        if($stat == 10){
            $status = 'Solved';
            $data = ' Pending With' .$coordinator;
        }
        if($stat == 11){
            $status = 'No Issue';
            $data = '';
        }
        if($stat == 1){
            $status = 'Completed';
            $data = '';
        }
        if($stat == 12){
            $status = 'User Pend';
            $data = ' Pending With ' .$fullname1->fullname;
        }
        if($stat == 13){
            $status = 'Recheck';
            $data = ' Pending With' .$fullname->fullname;
        }
        $st_style = '';

            switch ($stat) {
                case '5':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '7':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '8':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '9':
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '10':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '11':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:  #1877F2;--font-clr-white-rglr:#00008B;--width100';
                    break;
                case '12':
                    $st_style .= '--bg-clr:  #FFD580;--font-clr-white-rglr:#FFA500;--width100';
                    break;
                case '13':
                    $st_style .= '--bg-clr:  #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($stat) {
                case '5':
                    $stg_cl .= 'color:#e3052e';
                    break;
                case '6':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '7':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '8':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '9':
                    $stg_cl .= 'color:#696cff';
                    break;
                case '10':
                    $stg_cl .= 'color:#419f0f';
                    break;
                case '11':
                    $stg_cl .= 'color:#419f0f';
                    break;
                case '1':
                    $stg_cl .= 'color:#00008B';
                    break;
                case '12':
                    $stg_cl .= 'color:#FFA500';
                    break;
                case '13':
                    $stg_cl .= 'color:#b12b4a';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }
        $dev_revw = mysqli_query($con,"SELECT id,review FROM it_dev_complain_message WHERE task_id=$fetch->xid AND review != 0 ORDER BY id DESC ");
        $dev_revw_fetch = mysqli_fetch_object($dev_revw);

        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        $app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        if ($fetch->xstatus == 10) { 
           $action_html_all = '<button type="button" id="' . $fetch->xid . '" dev_revw="' . $dev_revw_fetch->review . '" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
           $action_view_all = '<a href="../../basic/it_development/erp_complain/complain_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }

        if ($fetch->xstatus == 12) { 
           $action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click1(this.id)" data-target="#userModal"><i class="fa-solid fa-pen-to-square"></i> Action</button>';
           $action_view_all = '<a href="../../basic/it_development/erp_complain/complain_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }


             if ($tab_listdata == 'pending_tab'){
                $arr_asset_all[] = array(
                    "req_no" => $fetch->xtaskId,
                    "req_by" => $req_by,  
                    "req_dt" => $create,  
                    "req_ty" => '<b>' .$taskType . '</b>', 
                    "de_revw" => '<b>' .$de_revw . '</b>',
                    "co_revw" => '<b>' .$co_revw . '</b>',  
                    "module" => $module,  
                    "submodule" => $submodule,  
                    "developer" => $developer,
                    "lead" => $reporter,
                    "coordinator" => $coordinator,  
                    "dev_assign" =>  '<center>'.$dev_assign . '</center>',
                    "assgn_dt" => '<b>'.$fdate.'</b>',
                    "solve_dt" => '<span style="color: '.$clr.';"><b>'.$tdate.'</b></span>',
                    "status_all" => '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                    "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
                    "action_html_all" =>  $action_html_all,
                    "action_view_all" =>  $action_view_all,
                );
                  $i++;

              }else {
                    $arr_asset_all[] = array(
                        "req_no" => $fetch->xtaskId,
                        "req_by" => $req_by,  
                        "req_dt" => $create,  
                        "req_ty" => '<b>' .$taskType . '</b>', 
                        "de_revw" => '<b>' .$de_revw . '</b>',
                        "co_revw" => '<b>' .$co_revw . '</b>',  
                        "module" => $module,  
                        "submodule" => $submodule,  
                        "developer" => $developer,
                        "lead" => $reporter,
                        "coordinator" => $coordinator,  
                        "dev_assign" =>  '<center>'.$dev_assign . '</center>',
                        "assgn_dt" => '<b>'.$fdate.'</b>',
                        "solve_dt" => '<span style="color: '.$clr.';"><b>'.$tdate.'</b></span>',
                        "status_all" => '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                        "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
                        "action_html_all" =>  $action_html_all,
                        "action_view_all" =>  $action_view_all,
                    );
                    $i++;
                }

            }
          }

        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
          foreach ($arr_asset_all as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
              $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . $value['req_no'] . '</td>
                <td>' . $value['req_by'] . '</td>
                <td>' . $value['req_dt'] . '</td>
                <td>' . $value['req_ty'] . '</td>
                <td>' . $value['de_revw'] . '</td>
                <td>' . $value['co_revw'] . '</td>
                <td>' . $value['module'] . '</td>
                <td>' . $value['submodule'] . '</td>
                <td>' . $value['developer'] . '</td>
                <td>' . $value['lead'] . '</td>
                <td>' . $value['coordinator'] . '</td>
                <td>' . $value['dev_assign'] . '</td>
                <td style="width:50px;">'.$value['assgn_dt'].'</td>
                <td style="width:50px;">'.$value['solve_dt'].'</td>
                <td>' . $value['status_all'].'</td>
                <td>' . $value['data_all'].'</td>
                <td class="side">'.$value['action_html_all']. '&nbsp' .$value['action_view_all'].'</td>
                </tr>';
            }
            $ke++;
          }
          if($sl==0){
            $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
          } 
        }else{
          $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
        }
               
  }                             


   
//changes end here

$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
      
$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if($total_links > 4)
{
  if($page < 5)
  {
    for($count = 1; $count <= 5; $count++)
    {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
  else
  {
    $end_limit = $total_links - 5;
    if($page > $end_limit)
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $end_limit; $count <= $total_links; $count++)
      {
        $page_array[] = $count;
      }
    }
    else
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $page - 1; $count <= $page + 1; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
}
else
{
  for($count = 1; $count <= $total_links; $count++)
  {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++)
{ 
  if($page == $page_array[$count])
  {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
      ';
    }
  }  
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>
