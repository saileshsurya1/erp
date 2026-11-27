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
$pageApprv = $_POST['pageApprv'];
$tab_listdata = $_POST['tab_listdata'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['tab_listdata'] = $tab_listdata;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

  if ($pageName == "right_change") { 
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
        
        $req_no = $fetch->xtaskId;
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

      // $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 ORDER BY x.id DESC LIMIT 1");
      //   $qry1 = mysqli_fetch_object($qry);
      //   $coordinator = $qry1->fullname;

      $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 AND (x.messgae_by=74 OR x.messgae_by=545 OR x.messgae_by=579 OR x.messgae_by=809) ORDER BY x.id DESC");
        $qry1 = mysqli_fetch_object($qry);
        $coordinator = $qry1->fullname;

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

        if ($fetch->task_type == '8') {
            $taskType = "Approval Right Change";
        }else if ($fetch->task_type == '9') {
            $taskType = "Inputter Right Change";
        }else if ($fetch->task_type == '10') {
            $taskType = "Approval And Inputter Right Change";
        }

        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_rc_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

                $revw1 = mysqli_fetch_object($revw);
                if($revw1->task_id >=3664 ){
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
                    $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_rc_message WHERE task_id = $fetch->xid ");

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
        //For status
        $approval_qry = mysqli_query($con,"SELECT * FROM it_dev_rc_details WHERE task_id=$fetch->xid");
        $fetch_aprvl = mysqli_fetch_object($approval_qry);
        $empid     = $fetch_aprvl->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch_aprvl->stage;
        $appr_stat      = $fetch_aprvl->status;
        $url       = 'it_development/right_change/rc_approval_request.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "it_dev_rc_message"; // details table name
        $fieldname = "task_id"; // parent id column name in details table
        $refid     = $fetch_aprvl->task_id; // parent id of main table
        $refcolmn  = "status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($appr_stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
        }

        if ($appr_stat == 0 || $appr_stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $appr_stat, '','', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'it_dev_rc_message', 'task_id', $refid, $appr_stat, 'messgae_by');
        }
            //for status color...  
         $st_style = '';

            switch ($appr_stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($appr_stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }
        $status_all = '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl.'"><b>'.$data.'</b></span>';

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
        $st_style1 = '';
        if($appr_stat == 1){
            switch ($stat) {
                case '5':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '14':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '6':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '7':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '8':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '9':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '10':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '11':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '1':
                    $st_style1 .= '--bg-clr:  #1877F2;--font-clr-white-rglr:#00008B;--width100';
                    break;
                case '12':
                    $st_style1 .= '--bg-clr:  #FFD580;--font-clr-white-rglr:#FFA500;--width100';
                    break;
                case '13':
                    $st_style1 .= '--bg-clr:  #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
                    break;
                default:
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
    
                  //for stage color...  

            $stg_cl1 = '';
            switch ($stat) {
                case '5':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '14':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '7':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '8':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '9':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '10':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '11':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '1':
                    $stg_cl1 .= 'color:#00008B';
                    break;
                case '12':
                    $stg_cl1 .= 'color:#FFA500';
                    break;
                case '13':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                default:
                    $stg_cl1 .= 'color:#696cff';
                    break;
            }
        

        $status_all = '<span class="badgereview" style="'.$st_style1.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl1.'"><b>'.$data.'</b></span>';
    }

           //  $qry = mysqli_query($con, "SELECT task_id, status FROM it_dev_rc_details WHERE task_id=$fetch->xid");
           //  $qry1 = mysqli_fetch_object($qry);

           //  $name_qry = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN (1, 12, 42)");
           //  $emparray = [];

           //  while ($name_fetch = mysqli_fetch_object($name_qry)) {
           //      $emparray[] = $name_fetch->fullname;
           //  }

           //  if ($qry1->status == 0) {
           //      $fullname_string = implode(', ', $emparray);
           //      $app_status = '<span style="color:red; text-align:center;"> Pending With ' . $fullname_string . '</span>';
           //  }

           //  //if($qry1->status == 1){
                
           // // }
           //  else if($qry1->status == 6){
           //      $app_status = '<span style="color:red; text-align:center;"> Reject by ' . $name_fetch->fullname . '</span>';
           //  }else{
           //      $app_status = $data;
           //  }


        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        //$app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $action_html_all = '<button type="button" id='.$fetch->xid.' rechk= "0" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
        $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
        $action_edit_all = '<button type="button" id='.$fetch->xid.' st_dt='.$fromdate.' en_dt='.$todate.' class="btn btn-info btn-xs mb-1" data-toggle="modal" onClick="edit_date(this)" data-target="#editModal"><i class="fa-regular fa-pen-to-square"></i> Edit</button>';

       if($fetch->xstatus==5){
            $action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this.id)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
            $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
            $action_edit_all = '';
        }

        if($pageApprv == 'req_aprvl'){
            // $action_html_all = '<a href="../approvals/it_development/right_change/aprvl_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_html_all = '<a href="../../basic/it_development/right_change/rc_approval_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_view_all = '';
            $action_edit_all = '';
        }
        
        $arr_asset_all[] = array(
            "req_no" => $req_no,
            "req_by" => $req_by,  
            "req_dt" => $create,  
            "req_ty" => '<b>' .$taskType . '</b>', 
            "co_revw" => '<b>' .$co_revw . '</b>', 
            "module" => $module,  
            "submodule" => $submodule,  
            "developer" => $developer,
            "lead" => $reporter,
            "coordinator" => $coordinator,  
            "dev_assign" =>  '<center>'.$dev_assign . '</center>',
            "assgn_dt" => '<b>'.$fdate.'</b>',
            "solve_dt" => '<b>'.$tdate.'</b>',
            "status_all" => $status_all,
            "status_apprv" => $data_all,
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
                <td>' . $value['co_revw'] . '</td>
                <td>' . $value['module'] . '</td>
                <td>' . $value['submodule'] . '</td>
                <td>' . $value['developer'] . '</td>
                <td>' . $value['lead'] . '</td>
                <td>' . $value['coordinator'] . '</td>
                <td>' . $value['dev_assign'] . '</td>
                <td>'.$value['assgn_dt'].'</td>
                <td>'.$value['solve_dt'].'</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['status_apprv'].'</td>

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


  if ($pageName == "aprvl_right" && $tab_listdata == "pending_tab") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
        $approval_qry = mysqli_query($con,"SELECT * FROM it_dev_rc_details WHERE task_id=$fetch->xid");
            $fetch_aprvl = mysqli_fetch_object($approval_qry);
            $url = 'it_development/right_change/rc_approval_request.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch_aprvl->stage;
            $stat = $fetch_aprvl->status;
            $createddate = $fetch_aprvl->created_on;
            $created_by=$fetch_aprvl->created_by;
            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $stage_number = mysqli_num_rows($approval_sqrydtls1);
            if($stage_number==0){
                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                $dtls_emp_type = $getapproval_final->emp_type;
            }else{
                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapproval_emp=mysqli_fetch_object($approval_emp);
                $dtls_emp_type = $getapproval_emp->emp_type;

            }
            $dept_id=getdeptid($con,$created_by);
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
            $appr_arr=explode(",",$approvar);
            $emp_id = $_SESSION['ERP_SESS_ID'];
            if(in_array($emp_id,$appr_arr)){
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
        
        $req_no = $fetch->xtaskId;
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

      // $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 ORDER BY x.id DESC LIMIT 1");
      //   $qry1 = mysqli_fetch_object($qry);
      //   $coordinator = $qry1->fullname;

      $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 AND (x.messgae_by=74 OR x.messgae_by=545 OR x.messgae_by=579 OR x.messgae_by=809) ORDER BY x.id DESC");
        $qry1 = mysqli_fetch_object($qry);
        $coordinator = $qry1->fullname;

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

        if ($fetch->task_type == '8') {
            $taskType = "Approval Right Change";
        }else if ($fetch->task_type == '9') {
            $taskType = "Inputter Right Change";
        }else if ($fetch->task_type == '10') {
            $taskType = "Approval And Inputter Right Change";
        }

        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_rc_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

                $revw1 = mysqli_fetch_object($revw);
                if($revw1->task_id >=3664 ){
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
                    $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_rc_message WHERE task_id = $fetch->xid ");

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
        //For status
        $approval_qry = mysqli_query($con,"SELECT * FROM it_dev_rc_details WHERE task_id=$fetch->xid");
        $fetch_aprvl = mysqli_fetch_object($approval_qry);
        $empid     = $fetch_aprvl->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch_aprvl->stage;
        $appr_stat      = $fetch_aprvl->status;
        $url       = 'it_development/right_change/rc_approval_request.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "it_dev_rc_message"; // details table name
        $fieldname = "task_id"; // parent id column name in details table
        $refid     = $fetch_aprvl->task_id; // parent id of main table
        $refcolmn  = "status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($appr_stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
        }

        if ($appr_stat == 0 || $appr_stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $appr_stat, '','', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'it_dev_rc_message', 'task_id', $refid, $appr_stat, 'messgae_by');
        }
            //for status color...  
         $st_style = '';

            switch ($appr_stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($appr_stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }
        $status_all = '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl.'"><b>'.$data.'</b></span>';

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
        if($stat == 5 && $appr_stat == 1){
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
        $st_style1 = '';
        if($appr_stat == 1){
            switch ($stat) {
                case '5':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '14':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '6':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '7':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '8':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '9':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '10':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '11':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '1':
                    $st_style1 .= '--bg-clr:  #1877F2;--font-clr-white-rglr:#00008B;--width100';
                    break;
                case '12':
                    $st_style1 .= '--bg-clr:  #FFD580;--font-clr-white-rglr:#FFA500;--width100';
                    break;
                case '13':
                    $st_style1 .= '--bg-clr:  #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
                    break;
                default:
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
    
                  //for stage color...  

            $stg_cl1 = '';
            switch ($stat) {
                case '5':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '14':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '7':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '8':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '9':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '10':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '11':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '1':
                    $stg_cl1 .= 'color:#00008B';
                    break;
                case '12':
                    $stg_cl1 .= 'color:#FFA500';
                    break;
                case '13':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                default:
                    $stg_cl1 .= 'color:#696cff';
                    break;
            }
        

        $status_all = '<span class="badgereview" style="'.$st_style1.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl1.'"><b>'.$data.'</b></span>';
    }

           //  $qry = mysqli_query($con, "SELECT task_id, status FROM it_dev_rc_details WHERE task_id=$fetch->xid");
           //  $qry1 = mysqli_fetch_object($qry);

           //  $name_qry = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN (1, 12, 42)");
           //  $emparray = [];

           //  while ($name_fetch = mysqli_fetch_object($name_qry)) {
           //      $emparray[] = $name_fetch->fullname;
           //  }

           //  if ($qry1->status == 0) {
           //      $fullname_string = implode(', ', $emparray);
           //      $app_status = '<span style="color:red; text-align:center;"> Pending With ' . $fullname_string . '</span>';
           //  }

           //  //if($qry1->status == 1){
                
           // // }
           //  else if($qry1->status == 6){
           //      $app_status = '<span style="color:red; text-align:center;"> Reject by ' . $name_fetch->fullname . '</span>';
           //  }else{
           //      $app_status = $data;
           //  }


        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        //$app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $action_html_all = '<button type="button" id='.$fetch->xid.' rechk= "0" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
        $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
        $action_edit_all = '<button type="button" id='.$fetch->xid.' st_dt='.$fromdate.' en_dt='.$todate.' class="btn btn-info btn-xs mb-1" data-toggle="modal" onClick="edit_date(this)" data-target="#editModal"><i class="fa-regular fa-pen-to-square"></i> Edit</button>';

       if($fetch->xstatus==5){
            $action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this.id)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
            $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
            $action_edit_all = '';
        }

        if($pageApprv == 'req_aprvl'){
            // $action_html_all = '<a href="../approvals/it_development/right_change/aprvl_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_html_all = '<a href="../../basic/it_development/right_change/rc_approval_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_view_all = '';
            $action_edit_all = '';
        }
        
        $arr_asset_all[] = array(
            "req_no" => $req_no,
            "req_by" => $req_by,  
            "req_dt" => $create,  
            "req_ty" => '<b>' .$taskType . '</b>', 
            "co_revw" => '<b>' .$co_revw . '</b>', 
            "module" => $module,  
            "submodule" => $submodule,  
            "developer" => $developer,
            "lead" => $reporter,
            "coordinator" => $coordinator,  
            "dev_assign" =>  '<center>'.$dev_assign . '</center>',
            "assgn_dt" => '<b>'.$fdate.'</b>',
            "solve_dt" => '<b>'.$tdate.'</b>',
            "status_all" => $status_all,
            "status_apprv" => $data_all,
            "action_html_all" =>  $action_html_all,
            "action_view_all" =>  $action_view_all,
            "action_edit_all" =>  $action_edit_all,
        );

    }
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
                <td>' . $value['co_revw'] . '</td>
                <td>' . $value['module'] . '</td>
                <td>' . $value['submodule'] . '</td>
                <td>' . $value['developer'] . '</td>
                <td>' . $value['lead'] . '</td>
                <td>' . $value['coordinator'] . '</td>
                <td>' . $value['dev_assign'] . '</td>
                <td>'.$value['assgn_dt'].'</td>
                <td>'.$value['solve_dt'].'</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['status_apprv'].'</td>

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


  if ($pageName == "aprvl_right" && $tab_listdata == "hold_tab") { 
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
        
        $req_no = $fetch->xtaskId;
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

      // $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 ORDER BY x.id DESC LIMIT 1");
      //   $qry1 = mysqli_fetch_object($qry);
      //   $coordinator = $qry1->fullname;

      $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 AND (x.messgae_by=74 OR x.messgae_by=545 OR x.messgae_by=579 OR x.messgae_by=809) ORDER BY x.id DESC");
        $qry1 = mysqli_fetch_object($qry);
        $coordinator = $qry1->fullname;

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

        if ($fetch->task_type == '8') {
            $taskType = "Approval Right Change";
        }else if ($fetch->task_type == '9') {
            $taskType = "Inputter Right Change";
        }else if ($fetch->task_type == '10') {
            $taskType = "Approval And Inputter Right Change";
        }

        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_rc_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

                $revw1 = mysqli_fetch_object($revw);
                if($revw1->task_id >=3664 ){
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
                    $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_rc_message WHERE task_id = $fetch->xid ");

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
        //For status
        $approval_qry = mysqli_query($con,"SELECT * FROM it_dev_rc_details WHERE task_id=$fetch->xid");
        $fetch_aprvl = mysqli_fetch_object($approval_qry);
        $empid     = $fetch_aprvl->created_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch_aprvl->stage;
        $appr_stat      = $fetch_aprvl->status;
        $url       = 'it_development/right_change/rc_approval_request.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "it_dev_rc_message"; // details table name
        $fieldname = "task_id"; // parent id column name in details table
        $refid     = $fetch_aprvl->task_id; // parent id of main table
        $refcolmn  = "status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($appr_stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
        }

        if ($appr_stat == 0 || $appr_stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $appr_stat, '','', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'it_dev_rc_message', 'task_id', $refid, $appr_stat, 'messgae_by');
        }
            //for status color...  
         $st_style = '';

            switch ($appr_stat) {
                case '0':
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    break;
                case '6':
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    break;
                case '3':
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    break;
                case '1':
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                default:
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
                  //for stage color...  

            $stg_cl = '';
            switch ($appr_stat) {
                case '0':
                    $stg_cl .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl .= 'color:#ed063ed6';
                    break;
                case '3':
                    $stg_cl .= 'color:#a74402';
                    break;
                case '1':
                    $stg_cl .= 'color:#419f0f';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }
        $status_all = '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl.'"><b>'.$data.'</b></span>';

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
        if($stat == 5 && $appr_stat == 1){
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
        $st_style1 = '';
        if($appr_stat == 1){
            switch ($stat) {
                case '5':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '14':
                    $st_style1 .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#FF0000;--width100';
                    break;
                case '6':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '7':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '8':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '9':
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    break;
                case '10':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '11':
                    $st_style1 .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    break;
                case '1':
                    $st_style1 .= '--bg-clr:  #1877F2;--font-clr-white-rglr:#00008B;--width100';
                    break;
                case '12':
                    $st_style1 .= '--bg-clr:  #FFD580;--font-clr-white-rglr:#FFA500;--width100';
                    break;
                case '13':
                    $st_style1 .= '--bg-clr:  #ffcccb;--font-clr-white-rglr:#FF474C;--width100';
                    break;
                default:
                    $st_style1 .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
    
                  //for stage color...  

            $stg_cl1 = '';
            switch ($stat) {
                case '5':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '14':
                    $stg_cl1 .= 'color:#cf8e09';
                    break;
                case '6':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '7':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '8':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '9':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                case '10':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '11':
                    $stg_cl1 .= 'color:#419f0f';
                    break;
                case '1':
                    $stg_cl1 .= 'color:#00008B';
                    break;
                case '12':
                    $stg_cl1 .= 'color:#FFA500';
                    break;
                case '13':
                    $stg_cl1 .= 'color:#696cff';
                    break;
                default:
                    $stg_cl1 .= 'color:#696cff';
                    break;
            }
        

        $status_all = '<span class="badgereview" style="'.$st_style1.'"><b>'.$status.'</b></span>';
        $data_all = '<span class="" style="'.$stg_cl1.'"><b>'.$data.'</b></span>';
    }

           //  $qry = mysqli_query($con, "SELECT task_id, status FROM it_dev_rc_details WHERE task_id=$fetch->xid");
           //  $qry1 = mysqli_fetch_object($qry);

           //  $name_qry = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN (1, 12, 42)");
           //  $emparray = [];

           //  while ($name_fetch = mysqli_fetch_object($name_qry)) {
           //      $emparray[] = $name_fetch->fullname;
           //  }

           //  if ($qry1->status == 0) {
           //      $fullname_string = implode(', ', $emparray);
           //      $app_status = '<span style="color:red; text-align:center;"> Pending With ' . $fullname_string . '</span>';
           //  }

           //  //if($qry1->status == 1){
                
           // // }
           //  else if($qry1->status == 6){
           //      $app_status = '<span style="color:red; text-align:center;"> Reject by ' . $name_fetch->fullname . '</span>';
           //  }else{
           //      $app_status = $data;
           //  }


        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        //$app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $action_html_all = '<button type="button" id='.$fetch->xid.' rechk= "0" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
        $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
        $action_edit_all = '<button type="button" id='.$fetch->xid.' st_dt='.$fromdate.' en_dt='.$todate.' class="btn btn-info btn-xs mb-1" data-toggle="modal" onClick="edit_date(this)" data-target="#editModal"><i class="fa-regular fa-pen-to-square"></i> Edit</button>';

       if($fetch->xstatus==5){
            $action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this.id)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
            $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-regular fa-eye"></i> View</button></a>';
            $action_edit_all = '';
        }

        if($pageApprv == 'req_aprvl'){
            // $action_html_all = '<a href="../approvals/it_development/right_change/aprvl_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_html_all = '<a href="../../basic/it_development/right_change/rc_approval_view.php?id='.$fetch->xid.'&ex=1"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

            $action_view_all = '';
            $action_edit_all = '';
        }
        
        $arr_asset_all[] = array(
            "req_no" => $req_no,
            "req_by" => $req_by,  
            "req_dt" => $create,  
            "req_ty" => '<b>' .$taskType . '</b>', 
            "co_revw" => '<b>' .$co_revw . '</b>', 
            "module" => $module,  
            "submodule" => $submodule,  
            "developer" => $developer,
            "lead" => $reporter,
            "coordinator" => $coordinator,  
            "dev_assign" =>  '<center>'.$dev_assign . '</center>',
            "assgn_dt" => '<b>'.$fdate.'</b>',
            "solve_dt" => '<b>'.$tdate.'</b>',
            "status_all" => $status_all,
            "status_apprv" => $data_all,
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
                <td>' . $value['co_revw'] . '</td>
                <td>' . $value['module'] . '</td>
                <td>' . $value['submodule'] . '</td>
                <td>' . $value['developer'] . '</td>
                <td>' . $value['lead'] . '</td>
                <td>' . $value['coordinator'] . '</td>
                <td>' . $value['dev_assign'] . '</td>
                <td>'.$value['assgn_dt'].'</td>
                <td>'.$value['solve_dt'].'</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['status_apprv'].'</td>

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
        $req_no = $fetch->xtaskId;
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

      // $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 ORDER BY x.id DESC LIMIT 1");
      //   $qry1 = mysqli_fetch_object($qry);
      //   $coordinator = $qry1->fullname;

      $qry = mysqli_query($con,"SELECT x.task_id,x.messgae_by,x.action,y.id,y.fullname FROM it_dev_rc_message x,mstr_emp y WHERE x.task_id=$id AND x.messgae_by=y.id AND x.action!=0 AND (x.messgae_by=74 OR x.messgae_by=545 OR x.messgae_by=579 OR x.messgae_by=809) ORDER BY x.id DESC");
        $qry1 = mysqli_fetch_object($qry);
        $coordinator = $qry1->fullname;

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

        if ($fetch->task_type == '8') {
            $taskType = "Approval Right Change";
        }else if ($fetch->task_type == '9') {
            $taskType = "Inputter Right Change";
        }else if ($fetch->task_type == '10') {
            $taskType = "Approval And Inputter Right Change";
        }

        $revw1 = mysqli_query($con,"SELECT * FROM `it_dev_rc_message` WHERE `task_id` = $fetch->xid AND `messgae_by` NOT IN (74,545,579,809) AND `review` != 0 ORDER BY `id` DESC");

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

        $revw = mysqli_query($con,"SELECT id, task_id, status, messgae_by, action,review FROM it_dev_rc_message WHERE task_id = $fetch->xid AND messgae_by IN(74,545,579,809) AND status IN (6,7,8,9,11,12) ORDER BY `id` DESC");

            $revw1 = mysqli_fetch_object($revw);
            if($revw1->task_id >=3664 ){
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
                $revw = mysqli_query($con, "SELECT id, task_id, status, messgae_by, action FROM it_dev_rc_message WHERE task_id = $fetch->xid ");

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
        $dev_revw = mysqli_query($con,"SELECT id,review FROM it_dev_rc_message WHERE task_id=$fetch->xid ORDER BY id DESC LIMIT 1");
            $dev_revw_fetch = mysqli_fetch_object($dev_revw);
            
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
                    $stg_cl .= 'color:#cf8e09';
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
                    $stg_cl .= 'color:#e7e7ff';
                    break;
                default:
                    $stg_cl .= 'color:#696cff';
                    break;
            }

            $qry = mysqli_query($con, "SELECT task_id, status FROM it_dev_rc_details WHERE task_id=$fetch->xid");
            $qry1 = mysqli_fetch_object($qry);

            $name_qry = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN (1, 12, 42)");
            $emparray = [];

            while ($name_fetch = mysqli_fetch_object($name_qry)) {
                $emparray[] = $name_fetch->fullname;
            }

            if ($qry1->status == 0) {
                $fullname_string = implode(', ', $emparray);
                $app_status = '<span style="color:red; text-align:center;"> Pending With ' . $fullname_string . '</span>';
            }

            //if($qry1->status == 1){
                
           // }
            else if($qry1->status == 6){
                $app_status = '<span style="color:red; text-align:center;"> Reject by ' . $name_fetch->fullname . '</span>';
            }else{
                $app_status = $data;
            }


        $action_view_all = ''; // Initialize the variable
        $action_html_all = '';
        //$app_status = $fetch->status;
        $sessionid = $_SESSION['ERP_SESS_ID'];

        if ($fetch->xstatus == 10) { 
           //$action_html_all = '<button type="button" id='.$fetch->xid.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this.id)" data-target="#myModal"><i class="fa-solid fa-pen-to-square"></i> Action</button>';
           $action_html_all = '<button type="button" id="' . $fetch->xid . '" dev_revw="' . $dev_revw_fetch->review . '" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click(this)" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
           $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }

        if ($fetch->xstatus == 12) { 
           $action_html_all = '<button type="button" id='.$fetch->xid.' rechk= "13"class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click1(this.id)" data-target="#userModal"><i class="fa-solid fa-pen-to-square"></i> Action</button>';
           $action_view_all = '<a href="../../basic/it_development/right_change/rc_view.php?id='.$fetch->xid.'"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }


             if ($tab_listdata == 'pending_tab'){
                $arr_asset_all[] = array(
                    "req_no" => $req_no,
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
                    "solve_dt" => '<b>'.$tdate.'</b>',
                    "status_all" => '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                    "status_apprv" => '<span class="" style="'.$stg_cl.'"><b>'.$app_status.'</b></span>',
                    "action_html_all" =>  $action_html_all,
                    "action_view_all" =>  $action_view_all,
                );
                  $i++;

              }else {
                    $arr_asset_all[] = array(
                    "req_no" => $req_no,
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
                    "assgn_dt" => $fdate,
                    "solve_dt" => $tdate,
                    "status_all" => '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>',
                    "status_apprv" => '<span class="" style="'.$stg_cl.'"><b>'.$app_status.'</b></span>',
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
                <td>'.$value['assgn_dt'].'</td>
                <td>'.$value['solve_dt'].'</td>
                <td>'.$value['status_all'].'</td>
                <td>'.$value['status_apprv'].'</td>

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
